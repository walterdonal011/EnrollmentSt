<?php
// Ensure no output before JSON response
ob_start();

// Set error handling to catch all errors
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Function to return JSON response and exit
function returnJsonResponse($success, $message, $data = null, $debug = null) {
    // Clear any output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Set JSON content type
    header('Content-Type: application/json');
    
    // Return JSON response
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'debug' => $debug
    ]);
    exit();
}

try {
    session_start();
    require_once '../db/connection.php';

    // Check if user is treasury
    if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
        returnJsonResponse(false, 'Unauthorized access');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Check for JSON decode errors
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error: " . json_last_error_msg());
            
            // Fallback: try to get data from POST if JSON fails
            if (!empty($_POST)) {
                error_log("Falling back to POST data");
                $input = $_POST;
            } else {
                returnJsonResponse(false, 'Invalid JSON data received: ' . json_last_error_msg(), null, [
                    'raw_input' => file_get_contents('php://input'),
                    'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'NOT SET',
                    'json_error' => json_last_error_msg()
                ]);
            }
        }
        
        // If input is still empty, try POST as last resort
        if (empty($input)) {
            error_log("Input is empty, trying POST data");
            $input = $_POST;
        }
        
        // Final check: if input is still empty or null
        if (empty($input) || $input === null) {
            error_log("No input data received at all");
            returnJsonResponse(false, 'No data received from the request', null, [
                'raw_input' => file_get_contents('php://input'),
                'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'NOT SET',
                'post_data' => $_POST,
                'input' => $input
            ]);
        }
        
        // Debug logging - log everything we receive
        error_log("=== PHP BACKEND DEBUG ===");
        error_log("Request method: " . $_SERVER['REQUEST_METHOD']);
        error_log("Content-Type: " . ($_SERVER['CONTENT_TYPE'] ?? 'NOT SET'));
        error_log("Raw input: " . file_get_contents('php://input'));
        error_log("JSON decode result: " . print_r($input, true));
        error_log("POST data: " . print_r($_POST, true));
        error_log("=== END PHP BACKEND DEBUG ===");
        
        $studentId = $input['studentId'] ?? '';
        $paymentAmount = $input['paymentAmount'] ?? 0;
        $paymentMethod = $input['paymentMethod'] ?? '';
        $paymentType = $input['paymentType'] ?? '';
        $remainingBalance = $input['remainingBalance'] ?? 0;
        
        // Debug logging
        error_log("Parsed values - studentId: $studentId, paymentAmount: $paymentAmount, paymentMethod: $paymentMethod, paymentType: $paymentType");
        
        // More specific validation with better error messages
        $errors = [];
        
        if (empty($studentId)) {
            $errors[] = 'Student ID is required';
        }
        
        if (empty($paymentAmount) || $paymentAmount <= 0) {
            $errors[] = 'Payment amount must be greater than 0';
        }
        
        if (empty($paymentMethod)) {
            $errors[] = 'Payment method is required';
        }
        
        if (empty($paymentType)) {
            $errors[] = 'Payment type is required';
        }
        
        // If there are validation errors, return them
        if (!empty($errors)) {
            returnJsonResponse(false, 'Validation failed: ' . implode(', ', $errors), null, [
                'studentId' => $studentId,
                'paymentAmount' => $paymentAmount,
                'paymentMethod' => $paymentMethod,
                'paymentType' => $paymentType,
                'errors' => $errors
            ]);
        }
        
        try {
            // Debug database connection
            error_log("Attempting database connection to: $host, database: $dbname, user: $username");
            
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            error_log("Database connection successful");
            
            // Start transaction
            $pdo->beginTransaction();
            
            // Get student and enrollment information
            $studentQuery = "SELECT ast.id, ast.student_id, ast.admission_user_id, 
                                   au.first_name, au.last_name, au.middle_name,
                                   ec.id as enrollment_id, ec.total_fee, ec.payment_status,
                                   ec.tuition_fee, ec.laboratory_fee, ec.miscellaneous_fee, ec.installment_charge
                            FROM approved_students ast
                            LEFT JOIN admission_users au ON ast.admission_user_id = au.id
                            LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                            WHERE ast.id = ? OR ast.student_id = ?";
            
            $stmt = $pdo->prepare($studentQuery);
            $stmt->execute([$studentId, $studentId]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$student) {
                $pdo->rollBack();
                returnJsonResponse(false, 'Student not found');
            }
            
            if (!$student['enrollment_id']) {
                $pdo->rollBack();
                returnJsonResponse(false, 'Student has no enrollment record');
            }
            
            // Calculate total fee based on payment type
            $totalFee = 0;
            if ($paymentType === 'full') {
                $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'];
            } else if ($paymentType === 'installment') {
                $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'] + $student['installment_charge'];
            }
            
            // Check if payment amount is valid
            if ($paymentType === 'installment' && $paymentAmount < 3000) {
                $pdo->rollBack();
                returnJsonResponse(false, 'Minimum payment for installment is ₱3,000.00');
            }
            
            if ($paymentAmount > $totalFee) {
                $pdo->rollBack();
                returnJsonResponse(false, 'Payment amount cannot exceed total fee');
            }
            
            // Generate receipt number
            $receiptNumber = 'RCP-' . date('Ymd') . '-' . str_pad($student['id'], 4, '0', STR_PAD_LEFT) . '-' . time();
            
            // Determine payment status
            $paymentStatus = 'completed'; // The actual payment is always completed
            
            // Insert payment record into treasury_payments
            $insertPaymentSql = "INSERT INTO treasury_payments 
                                (enrollment_id, student_number, payment_type, payment_amount, 
                                 payment_status, payment_method, transaction_reference, payment_date,
                                 installment_number, total_installments, notes, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, NOW())";
            
            $installmentNumber = 1; // For now, assume this is the first installment
            $totalInstallments = ($paymentType === 'installment' && $remainingBalance > 0) ? 2 : 1; // Will be calculated based on remaining balance
            $notes = "Payment processed by treasury. " . ($remainingBalance > 0 ? "Remaining balance: ₱" . number_format($remainingBalance, 2) : "Payment completed.");
            
            $stmt = $pdo->prepare($insertPaymentSql);
            $stmt->execute([
                $student['enrollment_id'],
                $student['student_id'],
                $paymentType,
                $paymentAmount,
                $paymentStatus,
                $paymentMethod,
                $receiptNumber,
                $installmentNumber,
                $totalInstallments,
                $notes
            ]);
            
            $paymentId = $pdo->lastInsertId();
            
            // Update enrollment certificate payment status
            $updateEnrollmentSql = "UPDATE enrollment_certificates 
                                   SET payment_status = ?, updated_at = NOW() 
                                   WHERE id = ?";
            
            $stmt = $pdo->prepare($updateEnrollmentSql);
            $stmt->execute([$paymentStatus, $student['enrollment_id']]);
            
            // If this is an installment payment with remaining balance, create a pending payment record for the remaining amount
            if ($paymentType === 'installment' && $remainingBalance > 0) {
                $insertRemainingSql = "INSERT INTO treasury_payments 
                                      (enrollment_id, student_number, payment_type, payment_amount, 
                                       payment_status, payment_method, transaction_reference, payment_date,
                                       installment_number, total_installments, notes, due_date, created_at) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, DATE_ADD(NOW(), INTERVAL 30 DAY), NOW())";
                
                $remainingNotes = "Remaining balance from installment payment. Due in 30 days.";
                
                $stmt = $pdo->prepare($insertRemainingSql);
                $stmt->execute([
                    $student['enrollment_id'],
                    $student['student_id'],
                    'installment',
                    $remainingBalance,
                    'pending',
                    $paymentMethod,
                    'PENDING-' . $receiptNumber,
                    2, // Second installment
                    $totalInstallments,
                    $remainingNotes
                ]);
            }
            
            // Generate receipt data
            $receiptData = [
                'payment_id' => $paymentId,
                'receipt_number' => $receiptNumber,
                'student_name' => $student['first_name'] . ' ' . $student['last_name'],
                'student_id' => $student['student_id'],
                'payment_amount' => $paymentAmount,
                'payment_method' => $paymentMethod,
                'payment_type' => $paymentType,
                'payment_date' => date('Y-m-d H:i:s'),
                'remaining_balance' => $remainingBalance,
                'total_fee' => $totalFee,
                'fee_breakdown' => [
                    'tuition_fee' => $student['tuition_fee'],
                    'laboratory_fee' => $student['laboratory_fee'],
                    'miscellaneous_fee' => $student['miscellaneous_fee'],
                    'installment_charge' => $student['installment_charge']
                ]
            ];
            
            // Commit transaction
            $pdo->commit();
            
            // Return success response with receipt data
            returnJsonResponse(true, 'Payment processed successfully', [
                'transaction' => [
                    'id' => $paymentId,
                    'receipt_number' => $receiptNumber,
                    'payment_amount' => $paymentAmount,
                    'payment_type' => $paymentType,
                    'remaining_balance' => $remainingBalance,
                    'payment_status' => $paymentStatus,
                    'receipt_data' => $receiptData
                ]
            ]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Payment processing error: " . $e->getMessage());
            returnJsonResponse(false, 'Failed to process payment: ' . $e->getMessage());
        }
    } else {
        returnJsonResponse(false, 'Invalid request method');
    }
} catch (Exception $e) {
    error_log("Unexpected error in process_payment.php: " . $e->getMessage());
    returnJsonResponse(false, 'An unexpected error occurred: ' . $e->getMessage());
}
?> 