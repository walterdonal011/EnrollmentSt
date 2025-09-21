<?php
session_start();
require_once '../db/connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    // Test database connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Test if we can query the enrollment_sections table
    $test_query = "SELECT COUNT(*) as count FROM enrollment_sections WHERE is_active = 1";
    $test_result = $conn->query($test_query);
    
    if (!$test_result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $count = $test_result->fetch_assoc()['count'];
    
    // Test if we can query the enrollment_subjects table
    $test_query2 = "SELECT COUNT(*) as count FROM enrollment_subjects";
    $test_result2 = $conn->query($test_query2);
    
    if (!$test_result2) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $count2 = $test_result2->fetch_assoc()['count'];
    
    // Test if we can query the approved_students table
    $test_query3 = "SELECT COUNT(*) as count FROM approved_students";
    $test_result3 = $conn->query($test_query3);
    
    if (!$test_result3) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $count3 = $test_result3->fetch_assoc()['count'];
    
    echo json_encode([
        'success' => true,
        'message' => 'Database connection and queries working',
        'enrollment_sections_count' => $count,
        'enrollment_subjects_count' => $count2,
        'approved_students_count' => $count3,
        'session_data' => [
            'admission_logged_in' => isset($_SESSION['admission_logged_in']) ? $_SESSION['admission_logged_in'] : 'not set',
            'is_student' => isset($_SESSION['is_student']) ? $_SESSION['is_student'] : 'not set',
            'admission_user_id' => isset($_SESSION['admission_user_id']) ? $_SESSION['admission_user_id'] : 'not set'
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'session_data' => [
            'admission_logged_in' => isset($_SESSION['admission_logged_in']) ? $_SESSION['admission_logged_in'] : 'not set',
            'is_student' => isset($_SESSION['is_student']) ? $_SESSION['is_student'] : 'not set',
            'admission_user_id' => isset($_SESSION['admission_user_id']) ? $_SESSION['admission_user_id'] : 'not set'
        ]
    ]);
}

$conn->close();
?>

