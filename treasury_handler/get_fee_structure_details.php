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
    
    if (empty($structureId)) {
        echo json_encode(['success' => false, 'message' => 'Structure ID is required']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get fee structure details
        $sql = "SELECT 
                    id,
                    course_name,
                    year_level,
                    tuition_fee,
                    miscellaneous_fee,
                    laboratory_fee,
                    total_fee,
                    status,
                    description,
                    created_at,
                    updated_at
                FROM fee_structures 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$structureId]);
        $structure = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$structure) {
            echo json_encode(['success' => false, 'message' => 'Fee structure not found']);
            exit();
        }
        
        echo json_encode(['success' => true, 'structure' => $structure]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 