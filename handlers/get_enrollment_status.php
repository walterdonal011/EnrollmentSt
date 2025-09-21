<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !$_SESSION['admission_logged_in'] || !isset($_SESSION['is_student']) || !$_SESSION['is_student']) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access'
    ]);
    exit;
}

require_once '../db/connection.php';

try {
    $student_id = $_SESSION['admission_user_id'];
    
    error_log("Checking enrollment status for student ID: " . $student_id);
    
    // Check if student has any enrollment
    $stmt = $conn->prepare("
        SELECT ec.id, ec.status, ec.payment_status, ec.enrollment_date, ec.section_code
        FROM enrollment_certificates ec
        INNER JOIN approved_students aps ON ec.student_id = aps.id
        WHERE aps.admission_user_id = ?
        ORDER BY ec.enrollment_date DESC
        LIMIT 1
    ");
    
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    error_log("Query executed, found " . $result->num_rows . " rows");
    
    if ($result->num_rows > 0) {
        $enrollment = $result->fetch_assoc();
        error_log("Enrollment data: " . json_encode($enrollment));
        echo json_encode([
            'status' => 'success',
            'enrollment' => $enrollment
        ]);
    } else {
        // No enrollment found
        error_log("No enrollment found for student ID: " . $student_id);
        echo json_encode([
            'status' => 'success',
            'enrollment' => null
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
