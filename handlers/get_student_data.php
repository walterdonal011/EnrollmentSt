<?php
session_start();
require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !isset($_SESSION['is_student']) || $_SESSION['is_student'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

try {
    $student_id = $_SESSION['admission_user_id'];
    
    // Get student information
    $stmt = $conn->prepare("
        SELECT 
            au.first_name,
            au.middle_name,
            au.last_name,
            au.suffix,
            au.email,
            app.cellphone,
            app.gender,
            app.address,
            ast.student_id as student_number,
            ast.student_type
        FROM admission_users au
        INNER JOIN approved_students ast ON au.id = ast.admission_user_id
        LEFT JOIN applicants app ON au.id = app.user_id
        WHERE au.id = ?
    ");
    
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Student not found');
    }
    
    $student = $result->fetch_assoc();
    
    // Format student name
    $family_name = $student['last_name'];
    $given_name = $student['first_name'];
    $middle_name = $student['middle_name'] ?: '';
    
    // Format address
    $address = $student['address'] ?: 'Not specified';
    
    // Format contact number
    $contact_no = $student['cellphone'] ?: 'Not specified';
    
    // Format gender
    $gender = $student['gender'] ?: 'Not specified';
    
    // Format grade level
    $grade_level = $student['student_type'] === 'freshman' ? '1st Year' : 'Based on placement';
    
    echo json_encode([
        'success' => true,
        'student' => [
            'student_number' => $student['student_number'],
            'family_name' => $family_name,
            'given_name' => $given_name,
            'middle_name' => $middle_name,
            'address' => $address,
            'contact_no' => $contact_no,
            'gender' => $gender,
            'email' => $student['email']
        ],
        'academic' => [
            'course_code' => 'BSIT',
            'grade_level' => $grade_level,
            'semester' => '1st Semester',
            'school_year' => '2024-2025'
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>

