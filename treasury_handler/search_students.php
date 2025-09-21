<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchTerm = $input['searchTerm'] ?? '';
    $searchType = $input['searchType'] ?? 'name';
    
    if (empty($searchTerm)) {
        echo json_encode(['success' => false, 'message' => 'Search term is required']);
        exit;
    }
    
    try {
        // Build search query based on search type
        $searchQuery = '';
        $params = [];
        
        switch ($searchType) {
            case 'email':
                $searchQuery = "SELECT ast.*, au.email, au.status as enrollment_status 
                               FROM approved_students ast 
                               LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
                               WHERE au.email LIKE ?";
                $params = ["%{$searchTerm}%"];
                break;
                
            case 'student_id':
                // Search by actual student ID
                $searchQuery = "SELECT ast.*, au.email, au.status as enrollment_status 
                               FROM approved_students ast 
                               LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
                               WHERE ast.student_id LIKE ?";
                $params = ["%{$searchTerm}%"];
                break;
                
            default:
                $searchQuery = "SELECT ast.*, au.email, au.status as enrollment_status 
                               FROM approved_students ast 
                               LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
                               WHERE au.email LIKE ? OR ast.student_id LIKE ?";
                $searchParam = "%{$searchTerm}%";
                $params = [$searchParam, $searchParam];
        }
        
        $stmt = $conn->prepare($searchQuery);
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = [
                'id' => $row['id'],
                'user_id' => $row['admission_user_id'],
                'full_name' => trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']),
                'student_id' => $row['student_id'], // Use actual student ID
                'email' => $row['email'],
                'course' => $row['course'],
                'year_level' => $row['year_level'] ?? '1st Year',
                'status' => $row['enrollment_status'] ?? 'Active',
                'contact_number' => $row['contact_number'] ?? '',
                'enrollment_date' => $row['created_at']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'students' => $students
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 