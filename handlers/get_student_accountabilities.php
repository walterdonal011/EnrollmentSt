<?php
session_start();
require_once '../db/connection.php';

// Check if user is student
if (!isset($_SESSION['is_student']) || $_SESSION['is_student'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

$studentId = $_SESSION['admission_user_id'] ?? '';

if (empty($studentId)) {
    echo json_encode(['success' => false, 'message' => 'Student ID not found']);
    exit();
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get student information and enrollment details
    $studentQuery = "SELECT ast.id, ast.student_id, ast.admission_user_id,
                            ec.id as enrollment_id, ec.total_fee, ec.payment_status,
                            ec.tuition_fee, ec.laboratory_fee, ec.miscellaneous_fee, 
                            ec.installment_charge, ec.enrollment_date, ec.section_code,
                            c.course_name, ec.year_level
                     FROM approved_students ast
                     LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                     LEFT JOIN courses c ON ec.course_code = c.course_code
                     WHERE ast.admission_user_id = ?";
    
    $stmt = $pdo->prepare($studentQuery);
    $stmt->execute([$studentId]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug logging
    error_log("Accountabilities Debug - Looking for student with admission_user_id: $studentId");
    error_log("Student found: " . ($student ? 'YES' : 'NO'));
    if ($student) {
        error_log("Student details - ID: {$student['id']}, Student ID: {$student['student_id']}, Enrollment ID: {$student['enrollment_id']}");
    }
    
    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit();
    }
    
    // Get payment history and remaining balance
    $paymentsQuery = "SELECT tp.*, 
                             CASE 
                                 WHEN tp.payment_status = 'completed' THEN 'Paid'
                                 WHEN tp.payment_status = 'pending' AND tp.transaction_reference LIKE 'PENDING-%' THEN 'Pending'
                                 WHEN tp.payment_status = 'pending' THEN 'Paid'
                                 WHEN tp.payment_status = 'failed' THEN 'Failed'
                                 WHEN tp.payment_status = 'cancelled' THEN 'Cancelled'
                                 WHEN tp.payment_status = '' OR tp.payment_status IS NULL THEN 'Paid'
                                 ELSE tp.payment_status
                             END as status_display
                      FROM treasury_payments tp
                      WHERE tp.enrollment_id = ?
                      ORDER BY tp.created_at DESC";
    
    $stmt = $pdo->prepare($paymentsQuery);
    $stmt->execute([$student['enrollment_id']]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Debug logging for payments
    error_log("Accountabilities Debug - Looking for payments with enrollment_id: {$student['enrollment_id']}");
    error_log("Payments found: " . count($payments));
    foreach ($payments as $index => $payment) {
        error_log("Payment $index: Amount: {$payment['payment_amount']}, Status: {$payment['payment_status']}, Type: {$payment['payment_type']}");
    }
    
    // Calculate totals
    $totalPaid = 0;
    $totalPending = 0;
    $remainingBalance = 0;
    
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
    
    // Debug logging
    error_log("Accountabilities Debug - Student ID: $studentId");
    error_log("Total payments found: " . count($payments));
    error_log("Total paid: $totalPaid");
    error_log("Total pending: $totalPending");
    error_log("Payment status: " . $student['payment_status']);
    
    // Calculate remaining balance based on payment type
    $totalFee = 0;
    
    // Check if student has installment payments
    $hasInstallmentPayments = false;
    foreach ($payments as $payment) {
        if ($payment['payment_type'] === 'installment') {
            $hasInstallmentPayments = true;
            break;
        }
    }
    
    // Always calculate total fee based on payment type
    if ($hasInstallmentPayments) {
        $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'] + $student['installment_charge'];
    } else {
        $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'];
    }
    
    $remainingBalance = max(0, $totalFee - $totalPaid);
    
    // Prepare response data
    $accountabilities = [
        'student_info' => [
            'student_id' => $student['student_id'],
            'course' => $student['course_name'],
            'year_level' => $student['year_level'],
            'enrollment_date' => $student['enrollment_date'],
            'section_code' => $student['section_code']
        ],
        'financial_summary' => [
            'total_fee' => $totalFee,
            'total_paid' => $totalPaid,
            'remaining_balance' => $remainingBalance,
            'payment_status' => $student['payment_status']
        ],
        'payment_history' => $payments,
        'fee_breakdown' => [
            'tuition_fee' => $student['tuition_fee'],
            'laboratory_fee' => $student['laboratory_fee'],
            'miscellaneous_fee' => $student['miscellaneous_fee'],
            'installment_charge' => $student['installment_charge']
        ]
    ];
    
    echo json_encode([
        'success' => true,
        'data' => $accountabilities
    ]);
    
} catch (Exception $e) {
    error_log("Error fetching student accountabilities: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch accountabilities: ' . $e->getMessage()
    ]);
}
?>
