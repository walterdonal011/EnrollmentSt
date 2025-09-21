<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !$_SESSION['admission_logged_in'] || !isset($_SESSION['is_student']) || !$_SESSION['is_student']) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access'
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid input data'
    ]);
    exit;
}

$currentPassword = $input['currentPassword'] ?? '';
$newPassword = $input['newPassword'] ?? '';

// Validate input
if (empty($currentPassword) || empty($newPassword)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'All fields are required'
    ]);
    exit;
}

// Enhanced password validation
$errors = [];
if (strlen($newPassword) < 8) {
    $errors[] = 'Password must be at least 8 characters long.';
}
if (!preg_match('/[!@#$%^&*(),.?":{}|<>_-]/', $newPassword)) {
    $errors[] = 'Password must contain at least one special character.';
}
if (!preg_match('/[A-Z]/', $newPassword)) {
    $errors[] = 'Password must contain at least one uppercase letter.';
}
if (!preg_match('/[a-z]/', $newPassword)) {
    $errors[] = 'Password must contain at least one lowercase letter.';
}
if (!preg_match('/[0-9]/', $newPassword)) {
    $errors[] = 'Password must contain at least one number.';
}

if (!empty($errors)) {
    echo json_encode([
        'status' => 'error',
        'message' => implode(' ', $errors)
    ]);
    exit;
}

// Database connection
require_once '../db/connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Get student information from approved_students table
    $stmt = $conn->prepare("
        SELECT ast.id, ast.default_password, ast.admission_user_id
        FROM approved_students ast
        WHERE ast.admission_user_id = ? AND ast.status = 'active'
    ");
    
    if (!$stmt) {
        throw new Exception('Query preparation failed: ' . $conn->error);
    }
    
    $stmt->bind_param("i", $_SESSION['admission_user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows !== 1) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Student not found'
        ]);
        exit;
    }
    
    $student = $result->fetch_assoc();
    
    // Debug logging
    error_log("Password change attempt - User ID: " . $_SESSION['admission_user_id']);
    error_log("Current password provided: " . $currentPassword);
    error_log("Stored default_password: " . $student['default_password']);
    
    // Check if current password matches the stored default_password in approved_students
    if ($currentPassword !== $student['default_password']) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Current password is incorrect'
        ]);
        exit;
    }
    
    // Update password in approved_students table (default_password field)
    $updateStmt = $conn->prepare("UPDATE approved_students SET default_password = ? WHERE admission_user_id = ?");
    if (!$updateStmt) {
        throw new Exception('Update query preparation failed: ' . $conn->error);
    }
    
    $updateStmt->bind_param("si", $newPassword, $_SESSION['admission_user_id']);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update password: ' . $updateStmt->error);
    }
    
    // Debug logging for successful update
    error_log("Password updated successfully for User ID: " . $_SESSION['admission_user_id']);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Password changed successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
