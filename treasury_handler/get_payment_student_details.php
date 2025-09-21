<?php
// Suppress error output to prevent HTML in JSON response
error_reporting(0);
ini_set('display_errors', 0);

// Set JSON content type header
header('Content-Type: application/json');

session_start();

try {
    require_once '../db/connection.php';
    
    // Check if user is treasury
    if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $studentId = $_GET['id'] ?? '';
    
    if (empty($studentId)) {
        echo json_encode(['success' => false, 'message' => 'Student ID is required']);
        exit;
    }
    
    try {
        // Get approved student information with enrollment details
        $stmt = $conn->prepare("
            SELECT 
                ast.*,
                au.first_name, 
                au.middle_name, 
                au.last_name, 
                au.suffix, 
                au.email, 
                au.status,
                c.course_name as enrollment_course,
                ec.year_level as enrollment_year_level,
                ec.enrollment_date,
                ec.total_units,
                ec.tuition_fee,
                ec.laboratory_fee,
                ec.miscellaneous_fee,
                ec.installment_charge,
                ec.total_fee,
                ec.id as enrollment_id
            FROM approved_students ast 
            LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
            LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
            LEFT JOIN courses c ON ec.course_code = c.course_code
            WHERE ast.id = ?
            ORDER BY ec.enrollment_date DESC
            LIMIT 1
        ");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Student not found']);
            exit;
        }
        
        $student = $result->fetch_assoc();
        
        // Get payment history to calculate remaining balance
        $paymentsQuery = "SELECT tp.payment_amount, tp.payment_status, tp.payment_type, tp.transaction_reference
                          FROM treasury_payments tp
                          WHERE tp.enrollment_id = ?
                          ORDER BY tp.created_at DESC";
        
        $stmt = $conn->prepare($paymentsQuery);
        $stmt->bind_param("i", $student['enrollment_id']);
        $stmt->execute();
        $paymentsResult = $stmt->get_result();
        $payments = $paymentsResult->fetch_all(MYSQLI_ASSOC);
        
        // Calculate total paid amount using the same logic as accountabilities
        $totalPaid = 0;
        $totalPending = 0;
        
        foreach ($payments as $payment) {
            if ($payment['payment_status'] === 'completed') {
                $totalPaid += $payment['payment_amount'];
            } elseif ($payment['payment_status'] === 'pending') {
                // Check if this is a remaining balance payment (starts with PENDING-)
                if (strpos($payment['transaction_reference'], 'PENDING-') === 0) {
                    $totalPending += $payment['payment_amount'];
                } else {
                    // This is an actual payment that was processed, treat as completed
                    $totalPaid += $payment['payment_amount'];
                }
            }
            // Note: Empty payment_status should be treated as completed (legacy data)
            elseif (empty($payment['payment_status']) && $payment['payment_amount'] > 0) {
                $totalPaid += $payment['payment_amount'];
            }
        }
        
        // Calculate remaining balance based on payment type
        $totalFee = 0;
        $hasInstallmentPayments = false;
        
        // Check if student has any installment payments (including pending ones)
        foreach ($payments as $payment) {
            if ($payment['payment_type'] === 'installment') {
                $hasInstallmentPayments = true;
                break;
            }
        }
        
        if ($hasInstallmentPayments) {
            $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'] + $student['installment_charge'];
        } else {
            $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'];
        }
        
        $remainingBalance = max(0, $totalFee - $totalPaid);
        
        // Format student data
        $studentData = [
            'id' => $student['id'],
            'full_name' => trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name'] . ' ' . $student['suffix']),
            'student_id' => $student['student_id'],
            'email' => $student['email'],
            'course' => $student['enrollment_course'] ?? 'Not Enrolled',
            'year_level' => $student['enrollment_year_level'] ?? 'Not Enrolled',
            'status' => $student['status'] ?? 'Active',
            'contact_number' => $student['contact_number'] ?? '',
            'enrollment_date' => $student['enrollment_date'] ? date('F j, Y', strtotime($student['enrollment_date'])) : 'Not Enrolled',
            'address' => $student['address'] ?? '',
            'birth_date' => $student['birth_date'] ?? '',
            'gender' => $student['gender'] ?? '',
            'nationality' => $student['nationality'] ?? '',
            'religion' => $student['religion'] ?? '',
            'total_units' => $student['total_units'] ?? 0,
            'tuition_fee' => floatval($student['tuition_fee'] ?? 0),
            'laboratory_fee' => floatval($student['laboratory_fee'] ?? 0),
            'miscellaneous_fee' => floatval($student['miscellaneous_fee'] ?? 0),
            'installment_charge' => floatval($student['installment_charge'] ?? 0),
            'total_fee' => floatval($student['total_fee'] ?? 0),
            'total_paid' => $totalPaid,
            'remaining_balance' => $remainingBalance
        ];
        
        echo json_encode([
            'success' => true,
            'student' => $studentData
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 