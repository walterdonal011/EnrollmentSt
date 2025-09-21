<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchType = $_POST['searchType'] ?? '';
    $searchValue = $_POST['searchValue'] ?? '';
    
    if (empty($searchValue)) {
        echo json_encode(['success' => false, 'message' => 'Search value is required']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $sql = "SELECT 
                    ast.id,
                    ast.admission_user_id as user_id,
                    au.first_name,
                    au.middle_name,
                    au.last_name,
                    au.email,
                    ast.course,
                    ast.year_level,
                    ast.status,
                    ast.tuition_status as payment_status
                FROM approved_students ast
                LEFT JOIN admission_users au ON ast.admission_user_id = au.id
                WHERE 1=1";
        
        $params = [];
        
        switch ($searchType) {
            case 'student_id':
                $sql .= " AND ast.student_id LIKE ?";
                $params[] = "%$searchValue%";
                break;
            case 'email':
                $sql .= " AND au.email LIKE ?";
                $params[] = "%$searchValue%";
                break;
            default:
                $sql .= " AND (ast.student_id LIKE ? OR au.email LIKE ?)";
                $params[] = "%$searchValue%";
                $params[] = "%$searchValue%";
        }
        
        $sql .= " ORDER BY au.last_name, au.first_name LIMIT 50";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'students' => $students]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 