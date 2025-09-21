<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admission_user_id']) || !isset($_SESSION['student_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'User not authenticated'
    ]);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$enrollmentId = $input['enrollment_id'] ?? null;

if (!$enrollmentId) {
    echo json_encode([
        'success' => false,
        'message' => 'Enrollment ID is required'
    ]);
    exit;
}

try {
    $studentId = $_SESSION['student_id'];
    
    // First, verify that this enrollment belongs to the current student and is approved or active
    $verifyQuery = "SELECT ec.id, ec.section_code, ec.status, ec.student_id, ec.total_fee,
                           aps.student_id as student_number
                   FROM enrollment_certificates ec 
                   INNER JOIN approved_students aps ON ec.student_id = aps.id 
                   WHERE ec.id = ? AND aps.student_id = ? AND (ec.status = 'approved' OR ec.status = 'active')";
    
    $verifyStmt = $conn->prepare($verifyQuery);
    $verifyStmt->bind_param("is", $enrollmentId, $studentId);
    $verifyStmt->execute();
    $enrollment = $verifyStmt->get_result()->fetch_assoc();
    
    if (!$enrollment) {
        echo json_encode([
            'success' => false,
            'message' => 'Enrollment not found or not approved'
        ]);
        exit;
    }
    
    // If status is already 'active', check payment status and handle accordingly
    if ($enrollment['status'] === 'active') {
        $paymentStatus = checkPaymentStatus($enrollment['student_number'], $enrollmentId);
        
        if ($paymentStatus['has_payment']) {
            // Already paid and active - show current status
            echo json_encode([
                'success' => true,
                'message' => 'You are already enrolled and payment is verified.',
                'enrollment_id' => $enrollmentId,
                'section_code' => $enrollment['section_code'],
                'payment_verified' => true,
                'already_active' => true
            ]);
        } else {
            // Active but payment not verified - redirect to payment
            echo json_encode([
                'success' => false,
                'message' => 'Payment verification required',
                'redirect_to_payment' => true,
                'enrollment_id' => $enrollmentId,
                'total_fee' => $enrollment['total_fee'],
                'payment_url' => '../treasury/payment.php?enrollment_id=' . $enrollmentId
            ]);
        }
        exit;
    }
    
    // Check if payment has been made (this will be integrated with treasury system)
    $paymentStatus = checkPaymentStatus($enrollment['student_number'], $enrollmentId);
    
    if ($paymentStatus['has_payment']) {
        // Payment has been made, mark payment as verified; keep status as approved
        $updateQuery = "UPDATE enrollment_certificates 
                       SET payment_status = 'paid', 
                           payment_verified_at = NOW(),
                           updated_at = NOW()
                       WHERE id = ?";
        
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("i", $enrollmentId);
        
        if ($updateStmt->execute()) {
            // Log the enrollment payment verification
            $logQuery = "INSERT INTO enrollment_logs (enrollment_id, action, status, notes, created_at) 
                         VALUES (?, 'final_enrollment', 'paid', 'Payment verified - enrollment completed', NOW())";
            $logStmt = $conn->prepare($logQuery);
            $logStmt->bind_param("i", $enrollmentId);
            $logStmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Payment verified. You are now enrolled.',
                'enrollment_id' => $enrollmentId,
                'section_code' => $enrollment['section_code'],
                'payment_verified' => true,
                'already_active' => true
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update enrollment payment status'
            ]);
        }
    } else {
        // No payment made yet, redirect to treasury payment
        echo json_encode([
            'success' => false,
            'message' => 'Payment required before enrollment',
            'redirect_to_payment' => true,
            'enrollment_id' => $enrollmentId,
            'total_fee' => $enrollment['total_fee'],
            'payment_url' => '../treasury/payment.php?enrollment_id=' . $enrollmentId
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error processing enrollment: ' . $e->getMessage()
    ]);
}

/**
 * Check payment status for the enrollment
 * This function will be integrated with the treasury system
 */
function checkPaymentStatus($studentNumber, $enrollmentId) {
    global $conn;
    
    // TODO: Integrate with treasury system to check actual payment status
    // For now, we'll check if there's any payment record in the treasury tables
    
    $paymentQuery = "SELECT COUNT(*) as payment_count 
                     FROM treasury_payments 
                     WHERE student_number = ? AND enrollment_id = ? AND payment_status = 'completed'";
    
    try {
        $paymentStmt = $conn->prepare($paymentQuery);
        $paymentStmt->bind_param("si", $studentNumber, $enrollmentId);
        $paymentStmt->execute();
        $result = $paymentStmt->get_result()->fetch_assoc();
        
        return [
            'has_payment' => $result['payment_count'] > 0,
            'payment_count' => $result['payment_count']
        ];
    } catch (Exception $e) {
        // If treasury tables don't exist yet, return false
        return [
            'has_payment' => false,
            'payment_count' => 0,
            'error' => 'Treasury system not yet integrated'
        ];
    }
}

$conn->close();
?>
