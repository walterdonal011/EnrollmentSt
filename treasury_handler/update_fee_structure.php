<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $structureId = $_POST['structure_id'] ?? '';
    $courseName = $_POST['course_name'] ?? '';
    $yearLevel = $_POST['year_level'] ?? '';
    $tuitionFee = $_POST['tuition_fee'] ?? 0;
    $miscellaneousFee = $_POST['miscellaneous_fee'] ?? 0;
    $laboratoryFee = $_POST['laboratory_fee'] ?? 0;
    $status = $_POST['status'] ?? 'Active';
    $description = $_POST['description'] ?? '';
    
    if (empty($structureId) || empty($courseName) || empty($yearLevel)) {
        echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Calculate total fee
        $totalFee = (float)$tuitionFee + (float)$miscellaneousFee + (float)$laboratoryFee;
        
        // Update fee structure
        $sql = "UPDATE fee_structures 
                SET course_name = ?, 
                    year_level = ?, 
                    tuition_fee = ?, 
                    miscellaneous_fee = ?, 
                    laboratory_fee = ?, 
                    total_fee = ?, 
                    status = ?, 
                    description = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $courseName,
            $yearLevel,
            $tuitionFee,
            $miscellaneousFee,
            $laboratoryFee,
            $totalFee,
            $status,
            $description,
            $structureId
        ]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Fee structure updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No changes made or structure not found']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 