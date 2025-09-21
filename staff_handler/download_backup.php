<?php
session_start();
require_once '../db/connection.php';

// Check if user is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    http_response_code(403);
    echo 'Unauthorized access';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filename = $_GET['file'] ?? '';
    $backupId = $_GET['id'] ?? '';
    
    if (empty($filename) && empty($backupId)) {
        http_response_code(400);
        echo 'No file specified';
        exit;
    }
    
    try {
        // If backup ID is provided, get filename from database
        if (!empty($backupId)) {
            $stmt = $conn->prepare("SELECT filename FROM backup_history WHERE id = ?");
            $stmt->bind_param("i", $backupId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                http_response_code(404);
                echo 'Backup not found';
                exit;
            }
            
            $row = $result->fetch_assoc();
            $filename = $row['filename'];
        }
        
        // Validate filename to prevent directory traversal
        $filename = basename($filename);
        $backupPath = '../backups/' . $filename;
        
        if (!file_exists($backupPath)) {
            http_response_code(404);
            echo 'Backup file not found';
            exit;
        }
        
        // Set headers for file download
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($backupPath));
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: 0');
        
        // Output file
        readfile($backupPath);
        exit;
        
    } catch (Exception $e) {
        http_response_code(500);
        echo 'Download error: ' . $e->getMessage();
    }
} else {
    http_response_code(405);
    echo 'Method not allowed';
}
?> 