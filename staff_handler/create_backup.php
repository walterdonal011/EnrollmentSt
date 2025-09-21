<?php
session_start();
require_once '../db/connection.php';

// Check if user is staff
if (!isset($_SESSION['is_staff']) || $_SESSION['is_staff'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $backupType = $input['backupType'] ?? 'full';
    $includeFiles = $input['includeFiles'] ?? false;
    $includeDatabase = $input['includeDatabase'] ?? false;
    
    try {
        // Create backup directory if it doesn't exist
        $backupDir = '../backups/';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d_H-i-s');
        $backupFilename = "backup_{$backupType}_{$timestamp}.zip";
        $backupPath = $backupDir . $backupFilename;
        
        // Create ZIP archive
        $zip = new ZipArchive();
        if ($zip->open($backupPath, ZipArchive::CREATE) !== TRUE) {
            echo json_encode(['success' => false, 'message' => 'Failed to create backup archive']);
            exit;
        }
        
        // Add database backup if requested
        if ($includeDatabase) {
            // Create database backup
            $dbBackupFilename = "database_{$timestamp}.sql";
            $dbBackupPath = $backupDir . $dbBackupFilename;
            
            // Get database configuration
            $host = 'localhost';
            $username = 'root';
            $password = '';
            $database = 'enrollment_db';
            
            // Create database dump
            $command = "mysqldump --host={$host} --user={$username} --password={$password} {$database} > {$dbBackupPath}";
            exec($command, $output, $returnCode);
            
            if ($returnCode === 0 && file_exists($dbBackupPath)) {
                $zip->addFile($dbBackupPath, $dbBackupFilename);
            }
        }
        
        // Add files if requested
        if ($includeFiles) {
            $filesToBackup = [
                '../uploads/',
                '../Images/',
                '../requirements_demo/'
            ];
            
            foreach ($filesToBackup as $filePath) {
                if (is_dir($filePath)) {
                    addFolderToZip($zip, $filePath, basename($filePath));
                }
            }
        }
        
        $zip->close();
        
        // Clean up temporary database file
        if ($includeDatabase && file_exists($dbBackupPath)) {
            unlink($dbBackupPath);
        }
        
        // Record backup in database
        recordBackup($backupFilename, $backupType, $includeFiles, $includeDatabase);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Backup created successfully',
            'downloadUrl' => "../staff_handler/download_backup.php?file=" . urlencode($backupFilename)
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Backup error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

// Helper function to add folder to ZIP
function addFolderToZip($zip, $folderPath, $folderName) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folderPath),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    
    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = $folderName . '/' . substr($filePath, strlen($folderPath));
            $zip->addFile($filePath, $relativePath);
        }
    }
}

// Helper function to record backup in database
function recordBackup($filename, $type, $includeFiles, $includeDatabase) {
    global $conn;
    
    try {
        // Create backup_history table if it doesn't exist
        $createTableSQL = "CREATE TABLE IF NOT EXISTS backup_history (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL,
            backup_type VARCHAR(50) NOT NULL,
            include_files BOOLEAN DEFAULT FALSE,
            include_database BOOLEAN DEFAULT FALSE,
            file_size BIGINT,
            created_by VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        $conn->query($createTableSQL);
        
        $fileSize = file_exists('../backups/' . $filename) ? filesize('../backups/' . $filename) : 0;
        
        $stmt = $conn->prepare("INSERT INTO backup_history 
            (filename, backup_type, include_files, include_database, file_size, created_by) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", 
            $filename, 
            $type, 
            $includeFiles, 
            $includeDatabase, 
            $fileSize, 
            $_SESSION['admission_email']
        );
        $stmt->execute();
        
    } catch (Exception $e) {
        // Log error but don't fail the backup
        error_log("Failed to record backup: " . $e->getMessage());
    }
}
?> 