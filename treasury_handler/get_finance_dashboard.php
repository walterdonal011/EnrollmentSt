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
        exit();
    }

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get total revenue from payments
    $totalRevenueSql = "SELECT COALESCE(SUM(amount), 0) as total_revenue FROM student_payments WHERE status = 'Paid'";
    $stmt = $pdo->prepare($totalRevenueSql);
    $stmt->execute();
    $totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'];
    
    // Get total payments count
    $totalPaymentsSql = "SELECT COUNT(*) as total_payments FROM student_payments";
    $stmt = $pdo->prepare($totalPaymentsSql);
    $stmt->execute();
    $totalPayments = $stmt->fetch(PDO::FETCH_ASSOC)['total_payments'];
    
    // Get pending payments count
    $pendingPaymentsSql = "SELECT COUNT(*) as pending_payments FROM student_payments WHERE status = 'Pending'";
    $stmt = $pdo->prepare($pendingPaymentsSql);
    $stmt->execute();
    $pendingPayments = $stmt->fetch(PDO::FETCH_ASSOC)['pending_payments'];
    
    // Get total discounts
    $totalDiscountsSql = "SELECT COALESCE(SUM(discount_amount), 0) as total_discounts FROM student_discounts WHERE status = 'Applied'";
    $stmt = $pdo->prepare($totalDiscountsSql);
    $stmt->execute();
    $totalDiscounts = $stmt->fetch(PDO::FETCH_ASSOC)['total_discounts'];
    
    // Get monthly revenue (current month)
    $monthlyRevenueSql = "SELECT COALESCE(SUM(amount), 0) as monthly_revenue FROM student_payments 
                         WHERE status = 'Paid' AND MONTH(payment_date) = MONTH(CURRENT_DATE()) 
                         AND YEAR(payment_date) = YEAR(CURRENT_DATE())";
    $stmt = $pdo->prepare($monthlyRevenueSql);
    $stmt->execute();
    $monthlyRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['monthly_revenue'];
    
    // Set outstanding balance to 0 since we removed assessments
    $outstandingBalance = 0;
    
    $dashboard = [
        'total_revenue' => (float)$totalRevenue,
        'total_payments' => (int)$totalPayments,
        'pending_payments' => (int)$pendingPayments,
        'total_discounts' => (float)$totalDiscounts,
        'monthly_revenue' => (float)$monthlyRevenue,
        'outstanding_balance' => (float)$outstandingBalance
    ];
    
    echo json_encode(['success' => true, 'dashboard' => $dashboard]);
    
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 