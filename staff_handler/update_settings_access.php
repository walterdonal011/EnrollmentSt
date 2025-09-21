<?php
session_start();
require_once '../db/connection.php';

// Check if user is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $input['currentPassword'] ?? '';
    $newPassword = $input['newPassword'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    try {
        // Verify current password
        $stmt = $conn->prepare("SELECT password FROM staff_users WHERE email = ?");
        $stmt->bind_param("s", $_SESSION['admission_email']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit;
        }
        
        $user = $result->fetch_assoc();
        
        // Verify current password
        if (!password_verify($currentPassword, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
            exit;
        }
        
        // Hash new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password
        $updateStmt = $conn->prepare("UPDATE staff_users SET password = ?, updated_at = NOW() WHERE email = ?");
        $updateStmt->bind_param("ss", $hashedPassword, $_SESSION['admission_email']);
        
        if ($updateStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Settings access updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update settings access']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 