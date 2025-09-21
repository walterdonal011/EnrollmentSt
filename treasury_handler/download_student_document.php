<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    http_response_code(403);
    echo 'Unauthorized access';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $documentId = $_GET['document_id'] ?? '';
    
    if (empty($documentId)) {
        http_response_code(400);
        echo 'Document ID is required';
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get document information
        $sql = "SELECT 
                    sd.id,
                    sd.file_name,
                    sd.file_path,
                    sd.file_size,
                    sd.document_type,
                    s.student_id,
                    s.first_name,
                    s.last_name
                FROM student_documents sd
                JOIN students s ON sd.student_id = s.id
                WHERE sd.id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$documentId]);
        $document = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$document) {
            http_response_code(404);
            echo 'Document not found';
            exit();
        }
        
        $filePath = $document['file_path'];
        $fileName = $document['file_name'];
        
        // Check if file exists
        if (!file_exists($filePath)) {
            http_response_code(404);
            echo 'File not found on server';
            exit();
        }
        
        // Get file extension
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Set appropriate content type
        $contentTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png'
        ];
        
        $contentType = $contentTypes[$fileExtension] ?? 'application/octet-stream';
        
        // Set headers for file download
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Output file content
        readfile($filePath);
        exit();
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo 'Database error: ' . $e->getMessage();
    }
} else {
    http_response_code(405);
    echo 'Method not allowed';
}
?> 