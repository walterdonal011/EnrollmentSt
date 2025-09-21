<?php
require_once '../db/connection.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'User ID is required']);
    exit;
}

$userId = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT u.id, u.username, u.role_id, u.updated_at, 
                                  au.first_name, au.last_name, au.middle_name, au.suffix, 
                                  au.email, au.status AS admission_status
                           FROM users u
                           LEFT JOIN admission_users au ON au.id = u.student_id
                           WHERE u.id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['error' => 'User not found']);
        exit;
    }
    
    // Map role_id to user type (2 => registrar, 3 => treasury)
    $roleMap = [1 => 'admin', 2 => 'registrar', 3 => 'treasury'];
    $userType = $roleMap[$user['role_id']] ?? 'registrar';
    
    // Prepare response data
    $response = [
        'id' => $user['id'],
        'userType' => $userType,
        'firstName' => $user['first_name'] ?? '',
        'lastName' => $user['last_name'] ?? '',
        'middleName' => $user['middle_name'] ?? '',
        'suffix' => $user['suffix'] ?? '',
        'email' => $user['email'] ?? $user['username'],
        'status' => $user['admission_status'] ?? 'active',
        'username' => $user['username']
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?> 