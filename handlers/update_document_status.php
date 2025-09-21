<?php
session_start();
require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in (for admin/registrar access)
if (!isset($_SESSION['admission_user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit();
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit();
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['user_id']) || !isset($input['document_status'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit();
}

$user_id = intval($input['user_id']);
$document_status = $input['document_status'];

// Validate document status
$valid_statuses = ['pending', 'verified', 'rejected', 'partially_verified'];
if (!in_array($document_status, $valid_statuses)) {
    echo json_encode(['success' => false, 'error' => 'Invalid document status']);
    exit();
}

try {
    // Update document status in admission_users table
    $stmt = $conn->prepare("UPDATE admission_users SET document_status = ? WHERE id = ?");
    $stmt->bind_param("si", $document_status, $user_id);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Document status updated successfully',
            'user_id' => $user_id,
            'document_status' => $document_status
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'User not found or no changes made']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?> 