<?php
session_start();
require_once '../db/connection.php';

    // Check if user is treasury
    if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Check if student_payments table exists
        $checkTableSQL = "SHOW TABLES LIKE 'student_payments'";
        $tableResult = $conn->query($checkTableSQL);
        
        $transactions = [];
        
        if ($tableResult->num_rows > 0) {
            // Get recent payments with student and receipt information
            $stmt = $conn->prepare("
                SELECT 
                    sp.id,
                    sp.payment_amount,
                    sp.payment_method,
                    sp.payment_reference,
                    sp.status,
                    sp.processed_at,
                    au.first_name,
                    au.middle_name,
                    au.last_name,
                    au.student_id,
                    au.course,
                    au.year_level,
                    pr.receipt_number
                FROM student_payments sp
                JOIN admission_users au ON sp.student_id = au.id
                LEFT JOIN payment_receipts pr ON sp.id = pr.payment_id
                ORDER BY sp.processed_at DESC
                LIMIT 10
            ");
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                $transactions[] = [
                    'id' => $row['id'],
                    'student_name' => trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']),
                    'student_id' => $row['student_id'],
                    'course' => $row['course'],
                    'year_level' => $row['year_level'],
                    'payment_amount' => $row['payment_amount'],
                    'payment_method' => $row['payment_method'],
                    'payment_reference' => $row['payment_reference'],
                    'status' => $row['status'],
                    'transaction_date' => date('M j, Y g:i A', strtotime($row['processed_at'])),
                    'receipt_number' => $row['receipt_number'] ?? 'No Receipt'
                ];
            }
        } else {
            // If no payments table, get recent assessments
            $checkAssessmentsTableSQL = "SHOW TABLES LIKE 'student_assessments'";
            $assessmentsTableResult = $conn->query($checkAssessmentsTableSQL);
            
            if ($assessmentsTableResult->num_rows > 0) {
                $stmt = $conn->prepare("
                    SELECT 
                        sa.id,
                        sa.total_amount as payment_amount,
                        sa.assessment_type as payment_method,
                        sa.status,
                        sa.generated_at as processed_at,
                        au.first_name,
                        au.middle_name,
                        au.last_name,
                        au.student_id,
                        au.course,
                        au.year_level
                    FROM student_assessments sa
                    JOIN admission_users au ON sa.student_id = au.id
                    ORDER BY sa.generated_at DESC
                    LIMIT 10
                ");
                $stmt->execute();
                $result = $stmt->get_result();
                
                while ($row = $result->fetch_assoc()) {
                    $transactions[] = [
                        'id' => $row['id'],
                        'student_name' => trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']),
                        'student_id' => $row['student_id'],
                        'course' => $row['course'],
                        'year_level' => $row['year_level'],
                        'payment_amount' => $row['payment_amount'],
                        'payment_method' => $row['payment_method'],
                        'payment_reference' => 'Assessment',
                        'status' => $row['status'],
                        'transaction_date' => date('M j, Y g:i A', strtotime($row['processed_at'])),
                        'receipt_number' => 'Assessment Only'
                    ];
                }
            }
        }
        
        echo json_encode([
            'success' => true,
            'transactions' => $transactions
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 