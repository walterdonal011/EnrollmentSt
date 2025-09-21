<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db/connection.php';

header('Content-Type: application/json');

// This endpoint can be called by the treasury system to verify payment
// For security, you might want to add API key authentication

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Required parameters
$enrollmentId = $input['enrollment_id'] ?? null;
$studentNumber = $input['student_number'] ?? null;
$paymentAmount = $input['payment_amount'] ?? null;
$paymentType = $input['payment_type'] ?? null; // 'full_payment' or 'installment'
$transactionReference = $input['transaction_reference'] ?? null;
$paymentStatus = $input['payment_status'] ?? 'completed'; // 'completed', 'pending', 'failed'

if (!$enrollmentId || !$studentNumber || !$paymentAmount) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required parameters: enrollment_id, student_number, payment_amount'
    ]);
    exit;
}

try {
    // Verify the enrollment exists and belongs to the student
    $verifyQuery = "SELECT ec.id, ec.section_code, ec.total_fee, ec.payment_status,
                           aps.student_id as student_number
                   FROM enrollment_certificates ec 
                   INNER JOIN approved_students aps ON ec.student_id = aps.id 
                   WHERE ec.id = ? AND aps.student_id = ? AND ec.status = 'approved'";
    
    $verifyStmt = $conn->prepare($verifyQuery);
    $verifyStmt->bind_param("is", $enrollmentId, $studentNumber);
    $verifyStmt->execute();
    $enrollment = $verifyStmt->get_result()->fetch_assoc();
    
    if (!$enrollment) {
        echo json_encode([
            'success' => false,
            'message' => 'Enrollment not found or not approved'
        ]);
        exit;
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert payment record
        $paymentQuery = "INSERT INTO treasury_payments (
            enrollment_id, student_number, payment_type, payment_amount, 
            payment_status, transaction_reference, payment_date
        ) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $paymentStmt = $conn->prepare($paymentQuery);
        $paymentStmt->bind_param("issdss", 
            $enrollmentId, $studentNumber, $paymentType, $paymentAmount, 
            $paymentStatus, $transactionReference);
        
        $paymentStmt->execute();
        $paymentId = $conn->insert_id;
        
        // Check if this completes the payment
        $totalPaidQuery = "SELECT SUM(payment_amount) as total_paid 
                          FROM treasury_payments 
                          WHERE enrollment_id = ? AND payment_status = 'completed'";
        
        $totalPaidStmt = $conn->prepare($totalPaidQuery);
        $totalPaidStmt->bind_param("i", $enrollmentId);
        $totalPaidStmt->execute();
        $totalPaid = $totalPaidStmt->get_result()->fetch_assoc();
        
        $totalPaidAmount = $totalPaid['total_paid'] ?? 0;
        $totalFee = $enrollment['total_fee'];
        
        // Determine payment status
        $newPaymentStatus = 'unpaid';
        if ($totalPaidAmount >= $totalFee) {
            $newPaymentStatus = 'paid';
        } elseif ($totalPaidAmount > 0) {
            $newPaymentStatus = 'partial';
        }
        
        // Update enrollment payment status
        $updateEnrollmentQuery = "UPDATE enrollment_certificates 
                                 SET payment_status = ?, 
                                     payment_verified_at = NOW(),
                                     updated_at = NOW()
                                 WHERE id = ?";
        
        $updateEnrollmentStmt = $conn->prepare($updateEnrollmentQuery);
        $updateEnrollmentStmt->bind_param("si", $newPaymentStatus, $enrollmentId);
        $updateEnrollmentStmt->execute();
        
        // If payment is complete, do not change ec.status to 'active' anymore; 'approved' + paid signifies enrolled
        if ($newPaymentStatus === 'paid') {
            // Log the enrollment completion (paid)
            $logQuery = "INSERT INTO enrollment_logs (enrollment_id, action, status, notes, created_at) 
                         VALUES (?, 'payment_verified', 'paid', 'Payment completed - enrollment confirmed', NOW())";
            $logStmt = $conn->prepare($logQuery);
            $logStmt->bind_param("i", $enrollmentId);
            $logStmt->execute();
        }
        
        // Log the payment verification
        $logQuery = "INSERT INTO enrollment_logs (enrollment_id, action, status, notes, created_at) 
                     VALUES (?, 'payment_verification', ?, ?, NOW())";
        $logStmt = $conn->prepare($logQuery);
        $logNotes = "Payment verified: ₱{$paymentAmount} ({$paymentType}) - Total paid: ₱{$totalPaidAmount}";
        $logStmt->bind_param("iss", $enrollmentId, $paymentStatus, $logNotes);
        $logStmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Payment verified successfully',
            'payment_id' => $paymentId,
            'enrollment_id' => $enrollmentId,
            'total_paid' => $totalPaidAmount,
            'total_fee' => $totalFee,
            'payment_status' => $newPaymentStatus,
            'enrollment_status' => $newPaymentStatus === 'paid' ? 'active' : 'approved',
            'is_fully_paid' => $newPaymentStatus === 'paid'
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error verifying payment: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
