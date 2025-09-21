<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$studentId = $_GET['studentId'] ?? '';

if (empty($studentId)) {
    echo json_encode(['success' => false, 'message' => 'Student ID is required']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get student information with enrollment details
    $studentQuery = "SELECT ast.id, ast.student_id, ast.admission_user_id, 
                            au.first_name, au.last_name, au.middle_name,
                            ec.id as enrollment_id, ec.total_fee, ec.payment_status,
                            ec.tuition_fee, ec.laboratory_fee, ec.miscellaneous_fee, 
                            ec.installment_charge, ec.enrollment_date, ec.section_code,
                            ec.total_units, c.course_name, ec.year_level
                     FROM approved_students ast
                     LEFT JOIN admission_users au ON ast.admission_user_id = au.id
                     LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                     LEFT JOIN courses c ON ec.course_code = c.course_code
                     WHERE ast.id = ? OR ast.student_id = ?";
    
    $stmt = $pdo->prepare($studentQuery);
    $stmt->execute([$studentId, $studentId]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit;
    }
    
    // Get payment history to calculate remaining balance
    $paymentsQuery = "SELECT tp.payment_amount, tp.payment_status, tp.payment_type, tp.transaction_reference
                      FROM treasury_payments tp
                      WHERE tp.enrollment_id = ?
                      ORDER BY tp.created_at DESC";
    
    $stmt = $pdo->prepare($paymentsQuery);
    $stmt->execute([$student['enrollment_id']]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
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
    $hasInstallmentPayments = false;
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
    
    // Prepare student data
    $studentData = [
        'id' => $student['id'],
        'student_id' => $student['student_id'],
        'full_name' => trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']),
        'course' => $student['course_name'],
        'year_level' => $student['year_level'],
        'enrollment_date' => $student['enrollment_date'],
        'section_code' => $student['section_code'],
        'total_units' => $student['total_units'],
        'tuition_fee' => $student['tuition_fee'],
        'laboratory_fee' => $student['laboratory_fee'],
        'miscellaneous_fee' => $student['miscellaneous_fee'],
        'installment_charge' => $student['installment_charge'],
        'total_fee' => $totalFee,
        'total_paid' => $totalPaid,
        'remaining_balance' => $remainingBalance,
        'payment_status' => $student['payment_status']
    ];
    
    echo json_encode([
        'success' => true,
        'student' => $studentData
    ]);
    
} catch (Exception $e) {
    error_log("Error fetching student details: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch student details: ' . $e->getMessage()
    ]);
}
?>
