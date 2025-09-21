<?php
session_start();
require_once '../db/connection.php';

    // Check if user is treasury
    if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $today = date('Y-m-d');
        $reportData = [
            'date' => $today,
            'total_payments' => 0,
            'total_revenue' => 0,
            'payment_methods' => [],
            'transactions' => []
        ];
        
        // Check if student_payments table exists
        $checkTableSQL = "SHOW TABLES LIKE 'student_payments'";
        $tableResult = $conn->query($checkTableSQL);
        
        if ($tableResult->num_rows > 0) {
            // Get today's payments
            $stmt = $conn->prepare("
                SELECT 
                    sp.id,
                    sp.payment_amount,
                    sp.payment_method,
                    sp.payment_reference,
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
                WHERE DATE(sp.processed_at) = CURDATE() AND sp.status = 'completed'
                ORDER BY sp.processed_at DESC
            ");
            $stmt->execute();
            $result = $stmt->get_result();
            
            $reportData['total_payments'] = $result->num_rows;
            
            while ($row = $result->fetch_assoc()) {
                $reportData['total_revenue'] += $row['payment_amount'];
                
                // Count payment methods
                $method = $row['payment_method'];
                if (!isset($reportData['payment_methods'][$method])) {
                    $reportData['payment_methods'][$method] = 0;
                }
                $reportData['payment_methods'][$method]++;
                
                // Add transaction details
                $reportData['transactions'][] = [
                    'receipt_number' => $row['receipt_number'] ?? 'No Receipt',
                    'student_name' => trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']),
                    'student_id' => $row['student_id'],
                    'course' => $row['course'],
                    'payment_amount' => $row['payment_amount'],
                    'payment_method' => $row['payment_method'],
                    'payment_reference' => $row['payment_reference'],
                    'processed_at' => date('g:i A', strtotime($row['processed_at']))
                ];
            }
        }
        
        // Generate report filename
        $reportFilename = 'daily_report_' . $today . '.json';
        $reportPath = '../reports/' . $reportFilename;
        
        // Create reports directory if it doesn't exist
        if (!is_dir('../reports')) {
            mkdir('../reports', 0755, true);
        }
        
        // Save report to file
        file_put_contents($reportPath, json_encode($reportData, JSON_PRETTY_PRINT));
        
        echo json_encode([
            'success' => true,
            'message' => 'Daily report generated successfully',
            'report' => $reportData,
            'downloadUrl' => '../reports/' . $reportFilename
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Report generation error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 