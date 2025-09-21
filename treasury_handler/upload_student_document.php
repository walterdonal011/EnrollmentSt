<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $documentType = $_POST['document_type'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if (empty($studentId) || empty($documentType)) {
        echo json_encode(['success' => false, 'message' => 'Student ID and document type are required']);
        exit();
    }
    
    // Check if file was uploaded
    if (!isset($_FILES['document_file']) || $_FILES['document_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Please select a file to upload']);
        exit();
    }
    
    $file = $_FILES['document_file'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmpName = $file['tmp_name'];
    $fileType = $file['type'];
    
    // Validate file size (5MB max)
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    if ($fileSize > $maxFileSize) {
        echo json_encode(['success' => false, 'message' => 'File size must be less than 5MB']);
        exit();
    }
    
    // Validate file type
    $allowedTypes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/jpg',
        'image/png'
    ];
    
    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Allowed: PDF, DOC, DOCX, JPG, JPEG, PNG']);
        exit();
    }
    
    // Get file extension
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file extension']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if student exists
        $checkStudentSql = "SELECT id FROM students WHERE id = ?";
        $stmt = $pdo->prepare($checkStudentSql);
        $stmt->execute([$studentId]);
        
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Student not found']);
            exit();
        }
        
        // Create uploads directory if it doesn't exist
        $uploadDir = '../uploads/student_documents/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $filePath = $uploadDir . $uniqueFileName;
        
        // Move uploaded file
        if (!move_uploaded_file($fileTmpName, $filePath)) {
            echo json_encode(['success' => false, 'message' => 'Failed to save file']);
            exit();
        }
        
        // Create student_documents table if it doesn't exist
        $createTableSql = "CREATE TABLE IF NOT EXISTS student_documents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            document_type VARCHAR(100) NOT NULL,
            description TEXT,
            file_name VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_size INT NOT NULL,
            upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            verified BOOLEAN DEFAULT FALSE,
            verified_by VARCHAR(100),
            verified_date TIMESTAMP NULL,
            uploaded_by VARCHAR(100) NOT NULL,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
        )";
        
        $pdo->exec($createTableSql);
        
        // Insert document record
        $insertSql = "INSERT INTO student_documents 
                        (student_id, document_type, description, file_name, file_path, file_size, uploaded_by) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($insertSql);
        $stmt->execute([
            $studentId,
            $documentType,
            $description,
            $fileName,
            $filePath,
            $fileSize,
            $_SESSION['admission_name'] ?? 'Registrar'
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Document uploaded successfully']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 