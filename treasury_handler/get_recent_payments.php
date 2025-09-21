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
    
    // Get recent payments with approved student information
    $sql = "SELECT 
                sp.id,
                sp.receipt_number,
                sp.amount,
                sp.payment_method,
                sp.payment_date,
                sp.status,
                sp.remarks,
                CONCAT(au.first_name, ' ', au.middle_name, ' ', au.last_name, ' ', au.suffix) as student_name,
                ast.student_id
            FROM student_payments sp
            JOIN approved_students ast ON sp.student_id = ast.id
            LEFT JOIN admission_users au ON ast.admission_user_id = au.id
            ORDER BY sp.payment_date DESC 
            LIMIT 10";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format dates and add additional info
    foreach ($payments as &$payment) {
        $payment['formatted_date'] = date('M d, Y', strtotime($payment['payment_date']));
        $payment['formatted_amount'] = '₱' . number_format($payment['amount'], 2);
        $payment['student_name'] = trim($payment['student_name']); // Clean up the name
    }
    
    echo json_encode(['success' => true, 'payments' => $payments]);
    
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 