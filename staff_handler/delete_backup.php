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
    $backupId = $input['backupId'] ?? '';
    
    if (empty($backupId)) {
        echo json_encode(['success' => false, 'message' => 'Backup ID is required']);
        exit;
    }
    
    try {
        // Get backup information from database
        $stmt = $conn->prepare("SELECT filename FROM backup_history WHERE id = ?");
        $stmt->bind_param("i", $backupId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Backup not found']);
            exit;
        }
        
        $row = $result->fetch_assoc();
        $filename = $row['filename'];
        
        // Delete file from filesystem
        $backupPath = '../backups/' . $filename;
        if (file_exists($backupPath)) {
            if (!unlink($backupPath)) {
                echo json_encode(['success' => false, 'message' => 'Failed to delete backup file']);
                exit;
            }
        }
        
        // Delete record from database
        $deleteStmt = $conn->prepare("DELETE FROM backup_history WHERE id = ?");
        $deleteStmt->bind_param("i", $backupId);
        
        if ($deleteStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Backup deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete backup record']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Delete error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 