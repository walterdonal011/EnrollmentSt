<?php
session_start();
require_once '../db/connection.php';

$user_id = $_SESSION['admission_user_id'] ?? null;
if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'No user ID']);
    exit;
}

// Get applicant record with full name and enrollee type from applicants table
$stmt = $conn->prepare('SELECT a.id AS applicant_id, a.desired_course, a.created_at, a.is_transferee, a.first_name, a.middle_name, a.last_name, a.suffix, au.status, au.email, au.document_status, au.notification FROM applicants a JOIN admission_users au ON a.user_id = au.id WHERE a.user_id = ? ORDER BY a.id DESC LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    // Determine enrollee type
    $enrollee_type = 'Freshman'; // Default
    if ($row['is_transferee'] == 1) {
        $enrollee_type = 'Transferee';
    }
    
    $row['enrollee_type'] = $enrollee_type;
    
    // Use status as the enrollment status for display
    $row['enrollment_status'] = $row['status'];
    
    echo json_encode(['success' => true, 'application' => $row]);
} else {
    echo json_encode(['success' => false, 'error' => 'No application found']);
} 