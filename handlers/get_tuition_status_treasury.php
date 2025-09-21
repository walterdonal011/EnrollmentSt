<?php
session_start();
require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admission_user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit();
}

$user_id = $_SESSION['admission_user_id'];

try {
    // Get applicant ID
    $stmt = $conn->prepare("SELECT id FROM applicants WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'No applicant record found']);
        exit();
    }
    
    $applicant = $result->fetch_assoc();
    $applicant_id = $applicant['id'];
    
    // Get tuition status from admission_users table
    $stmt = $conn->prepare("SELECT tuition_status FROM admission_users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'User not found']);
        exit();
    }
    
    $user_data = $result->fetch_assoc();
    $tuition_status = $user_data['tuition_status'];
    
    // Determine status based on tuition_status column
    $all_paid = ($tuition_status === 'paid');
    $partial_paid = ($tuition_status === 'partially_paid');
    
    echo json_encode([
        'success' => true,
        'tuition_status' => $tuition_status,
        'all_paid' => $all_paid,
        'partial_paid' => $partial_paid
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?> 