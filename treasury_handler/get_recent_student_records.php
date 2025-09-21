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
    
    // Get recent approved student records
    $sql = "SELECT 
                ast.id,
                ast.student_id,
                au.first_name,
                au.middle_name,
                au.last_name,
                au.suffix,
                au.email,
                ast.course,
                ast.year_level,
                ast.status,
                ast.created_at as enrollment_date,
                ast.created_at,
                ast.updated_at
            FROM approved_students ast
            LEFT JOIN admission_users au ON ast.admission_user_id = au.id
            ORDER BY ast.updated_at DESC, ast.created_at DESC 
            LIMIT 10";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format dates and add additional info
    foreach ($records as &$record) {
        $fullName = trim($record['first_name'] . ' ' . $record['middle_name'] . ' ' . $record['last_name'] . ' ' . $record['suffix']);
        $record['full_name'] = $fullName;
        $record['formatted_date'] = date('M d, Y', strtotime($record['updated_at'] ?: $record['created_at']));
    }
    
    echo json_encode(['success' => true, 'records' => $records]);
    
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 