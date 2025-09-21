<?php
session_start();
require_once '../db/connection.php';

// Check if user is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Check if backup_history table exists
        $checkTableSQL = "SHOW TABLES LIKE 'backup_history'";
        $tableResult = $conn->query($checkTableSQL);
        
        if ($tableResult->num_rows === 0) {
            // Table doesn't exist, return empty array
            echo json_encode([
                'success' => true,
                'backups' => []
            ]);
            exit;
        }
        
        // Get backup history
        $stmt = $conn->prepare("SELECT 
            id, 
            filename, 
            backup_type, 
            include_files, 
            include_database, 
            file_size, 
            created_by, 
            created_at 
            FROM backup_history 
            ORDER BY created_at DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        
        $backups = [];
        while ($row = $result->fetch_assoc()) {
            $backups[] = [
                'id' => $row['id'],
                'filename' => $row['filename'],
                'type' => $row['backup_type'],
                'includeFiles' => (bool)$row['include_files'],
                'includeDatabase' => (bool)$row['include_database'],
                'size' => formatFileSize($row['file_size']),
                'createdBy' => $row['created_by'],
                'createdAt' => $row['created_at']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'backups' => $backups
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

// Helper function to format file size
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        return $bytes . ' bytes';
    } elseif ($bytes == 1) {
        return $bytes . ' byte';
    } else {
        return '0 bytes';
    }
}
?> 