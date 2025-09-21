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
        'message' => 'User not authenticated',
    ]);
    exit;
}

try {
    $studentId = $_SESSION['student_id'];
    
    // Check if student already has an enrollment (pending, approved, or rejected)
    $checkQuery = "SELECT ec.id, ec.section_code, ec.enrollment_date, ec.total_units, ec.status, ec.payment_status, ec.created_at,
                          es.section_name, es.schedule_type
                   FROM enrollment_certificates ec 
                   INNER JOIN approved_students aps ON ec.student_id = aps.id 
                   LEFT JOIN enrollment_sections es ON ec.section_code = es.section_code
                   WHERE aps.student_id = ? 
                   ORDER BY CASE ec.status
                              WHEN 'pending' THEN 1
                              WHEN 'approved' THEN 2
                              WHEN 'rejected' THEN 3
                              ELSE 4
                            END ASC,
                            ec.created_at DESC
                   LIMIT 1";
    
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $studentId);
    $checkStmt->execute();
    $existingEnrollment = $checkStmt->get_result()->fetch_assoc();
    
    if ($existingEnrollment) {
        $status = $existingEnrollment['status'];
        $paymentStatus = $existingEnrollment['payment_status'] ?? 'unpaid';
        $statusText = '';
        $icon = '';
        $canProceed = false;
        
        switch ($status) {
            case 'pending':
                $statusText = 'Your pre-enrollment is pending approval from staff/admin.';
                $icon = 'info';
                $canProceed = false;
                break;
            case 'approved':
                // Check if payment has been made
                $paymentResult = checkPaymentStatus($studentId, $existingEnrollment['id']);
                if ($paymentStatus === 'paid' || $paymentResult['has_payment']) {
                    $statusText = 'Your enrollment is confirmed. Payment has been verified. You can view your certificate.';
                    $icon = 'success';
                    $canProceed = true; // proceed shows certificate
                    $paymentStatus = 'paid';
                } else {
                    $statusText = 'Your pre-enrollment has been approved! Please complete payment to proceed with enrollment.';
                    $icon = 'warning';
                    $canProceed = true; // proceed triggers payment flow
                }
                break;
            case 'rejected':
                $statusText = 'Your pre-enrollment has been rejected. Please contact the administration for more information.';
                $icon = 'error';
                $canProceed = false;
                break;
            default:
                $statusText = 'Your enrollment status is: ' . ucfirst($status);
                $icon = 'info';
                $canProceed = false;
        }
        
        echo json_encode([
            'success' => true,
            'has_enrollment' => true,
            'enrollment' => [
                'id' => $existingEnrollment['id'],
                'section_code' => $existingEnrollment['section_code'],
                'section_name' => $existingEnrollment['section_name'],
                'schedule_type' => $existingEnrollment['schedule_type'],
                'enrollment_date' => $existingEnrollment['enrollment_date'],
                'total_units' => $existingEnrollment['total_units'],
                'status' => $status,
                'payment_status' => $paymentStatus,
                'status_text' => $statusText,
                'icon' => $icon,
                'can_proceed' => $canProceed,
                'created_at' => $existingEnrollment['created_at']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'has_enrollment' => false
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error checking enrollment: ' . $e->getMessage()
    ]);
}

/**
 * Check payment status for the enrollment
 * This function will be integrated with the treasury system
 */
function checkPaymentStatus($studentId, $enrollmentId) {
    global $conn;
    
    $paymentQuery = "SELECT COUNT(*) as payment_count 
                     FROM treasury_payments 
                     WHERE student_number = ? AND enrollment_id = ? AND payment_status = 'completed'";
    
    try {
        $paymentStmt = $conn->prepare($paymentQuery);
        $paymentStmt->bind_param("si", $studentId, $enrollmentId);
        $paymentStmt->execute();
        $result = $paymentStmt->get_result()->fetch_assoc();
        
        return [
            'has_payment' => $result['payment_count'] > 0,
            'payment_count' => (int)($result['payment_count'] ?? 0)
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
