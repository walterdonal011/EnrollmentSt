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
    
    if (empty($studentId)) {
        echo json_encode(['success' => false, 'message' => 'Student ID is required']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get approved student basic information
        $studentSql = "SELECT 
                        ast.id,
                        ast.student_id,
                        ast.admission_user_id as user_id,
                        au.first_name,
                        au.middle_name,
                        au.last_name,
                        au.suffix,
                        ast.course,
                        ast.year_level,
                        ast.contact_number as phone,
                        ast.created_at as enrollment_date,
                        au.email,
                        ast.status,
                        ast.tuition_status,
                        ast.document_status
                    FROM approved_students ast
                    LEFT JOIN admission_users au ON ast.admission_user_id = au.id
                    WHERE ast.id = ?";
        
        $stmt = $pdo->prepare($studentSql);
        $stmt->execute([$studentId]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            echo json_encode(['success' => false, 'message' => 'Student not found']);
            exit();
        }
        
        // Format full name
        $student['full_name'] = trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name'] . ' ' . $student['suffix']);
        $student['student_id'] = $student['student_id'] ?? 'N/A';
        $student['year_level'] = $student['year_level'] ?? '1st Year';
        
        // Initialize empty payments array since we removed assessments
        $payments = [];
        
        // Get uploaded documents
        $documentsSql = "SELECT 
                            id,
                            document_type,
                            description,
                            file_name,
                            file_path,
                            upload_date,
                            verified,
                            verified_by,
                            verified_date
                        FROM applicant_documents
                        WHERE applicant_id = ?
                        ORDER BY upload_date DESC";
        
        $stmt = $pdo->prepare($documentsSql);
        $stmt->execute([$studentId]);
        $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Set default payment status since we removed assessments
        $student['payment_status'] = 'Unpaid';
        
        echo json_encode([
            'success' => true, 
            'student' => $student,
            'payments' => $payments,
            'documents' => $documents
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 