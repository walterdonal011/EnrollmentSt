<?php
require_once '../db/connection.php';
require_once 'session_check.php';

// Check if user is admin or registrar
if ((!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) && 
    (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true)) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['document_id']) || !isset($input['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$document_id = intval($input['document_id']);
$action = $input['action'];
$remarks = isset($input['remarks']) ? $input['remarks'] : null;

if ($document_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid document ID']);
    exit;
}

try {
    if ($action === 'verify') {
        $stmt = $conn->prepare('UPDATE applicant_documents SET status = "verified", remarks = ? WHERE id = ?');
        $stmt->bind_param('si', $remarks, $document_id);
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare('UPDATE applicant_documents SET status = "rejected", remarks = ? WHERE id = ?');
        $stmt->bind_param('si', $remarks, $document_id);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit;
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Document status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update document status']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?> 