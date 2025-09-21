<?php
// Suppress error output to prevent HTML in JSON response
error_reporting(0);
ini_set('display_errors', 0);

// Set JSON content type header
header('Content-Type: application/json');

session_start();

try {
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
            case 'student_id':
                $searchQuery = "SELECT ast.*, au.first_name, au.middle_name, au.last_name, au.suffix, au.email,
                                      c.course_name, ec.year_level, ec.enrollment_date
                               FROM approved_students ast 
                               LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
                               LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                               LEFT JOIN courses c ON ec.course_code = c.course_code
                               WHERE ast.student_id LIKE ? AND ast.status = 'active'";
                $params = ["%{$searchTerm}%"];
                break;
                
            case 'name':
                $searchQuery = "SELECT ast.*, au.first_name, au.middle_name, au.last_name, au.suffix, au.email,
                                      c.course_name, ec.year_level, ec.enrollment_date
                               FROM approved_students ast 
                               LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
                               LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                               LEFT JOIN courses c ON ec.course_code = c.course_code
                               WHERE (au.first_name LIKE ? OR au.last_name LIKE ? OR CONCAT(au.first_name, ' ', au.last_name) LIKE ?) 
                               AND ast.status = 'active'";
                $searchParam = "%{$searchTerm}%";
                $params = [$searchParam, $searchParam, $searchParam];
                break;
                
            default:
                $searchQuery = "SELECT ast.*, au.first_name, au.middle_name, au.last_name, au.suffix, au.email,
                                      c.course_name, ec.year_level, ec.enrollment_date
                               FROM approved_students ast 
                               LEFT JOIN admission_users au ON ast.admission_user_id = au.id 
                               LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                               LEFT JOIN courses c ON ec.course_code = c.course_code
                               WHERE (ast.student_id LIKE ? OR au.first_name LIKE ? OR au.last_name LIKE ?) 
                               AND ast.status = 'active'";
                $searchParam = "%{$searchTerm}%";
                $params = [$searchParam, $searchParam, $searchParam];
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
                'full_name' => trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name'] . ' ' . $row['suffix']),
                'student_id' => $row['student_id'],
                'email' => $row['email'],
                'course' => $row['course_name'] ?? 'Not Enrolled',
                'year_level' => $row['year_level'] ?? 'Not Enrolled',
                'status' => $row['status'] ?? 'Active',
                'contact_number' => $row['contact_number'] ?? '',
                'enrollment_date' => $row['enrollment_date'] ? date('F j, Y', strtotime($row['enrollment_date'])) : 'Not Enrolled',
                'tuition_status' => $row['tuition_status'] ?? 'unpaid',
                'document_status' => $row['document_status'] ?? 'pending'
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
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 