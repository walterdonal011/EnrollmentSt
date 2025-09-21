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
        
        $statistics = [
            'totalPayments' => 0,
            'totalRevenue' => 0,
            'pendingPayments' => 0,
            'todayRevenue' => 0
        ];
        
        if ($tableResult->num_rows > 0) {
            // Get total payments
            $totalPaymentsStmt = $conn->prepare("SELECT COUNT(*) as total FROM student_payments WHERE status = 'completed'");
            $totalPaymentsStmt->execute();
            $totalPaymentsResult = $totalPaymentsStmt->get_result();
            $statistics['totalPayments'] = $totalPaymentsResult->fetch_assoc()['total'];
            
            // Get total revenue
            $totalRevenueStmt = $conn->prepare("SELECT SUM(payment_amount) as total FROM student_payments WHERE status = 'completed'");
            $totalRevenueStmt->execute();
            $totalRevenueResult = $totalRevenueStmt->get_result();
            $statistics['totalRevenue'] = $totalRevenueResult->fetch_assoc()['total'] ?? 0;
            
            // Set pending payments to 0 since we removed assessments
            $statistics['pendingPayments'] = 0;
            
            // Get today's revenue
            $todayRevenueStmt = $conn->prepare("SELECT SUM(payment_amount) as total FROM student_payments WHERE status = 'completed' AND DATE(processed_at) = CURDATE()");
            $todayRevenueStmt->execute();
            $todayRevenueResult = $todayRevenueStmt->get_result();
            $statistics['todayRevenue'] = $todayRevenueResult->fetch_assoc()['total'] ?? 0;
        }
        
        echo json_encode([
            'success' => true,
            'statistics' => $statistics
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 