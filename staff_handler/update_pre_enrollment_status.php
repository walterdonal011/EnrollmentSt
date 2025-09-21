<?php
header('Content-Type: application/json');
require_once '../db/connection.php';
require_once '../handlers/staff_session_check.php';

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$certificateId = $input['certificate_id'] ?? null;
$status = $input['status'] ?? null; // 'approved' or 'rejected'

if (!$certificateId || !$status) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required parameters'
    ]);
    exit;
}

if (!in_array($status, ['approved', 'rejected'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid status. Must be "approved" or "rejected"'
    ]);
    exit;
}

try {
    // Update the enrollment certificate status
    $updateQuery = "UPDATE enrollment_certificates SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("si", $status, $certificateId);
    
    if ($stmt->execute()) {
        // Get the student information for notification
        $studentQuery = "SELECT 
                            ec.student_id,
                            au.first_name,
                            au.last_name,
                            au.email,
                            au.id as user_id,
                            aps.student_id as student_number,
                            ec.section_code,
                            ec.academic_year
                         FROM enrollment_certificates ec
                         INNER JOIN approved_students aps ON ec.student_id = aps.id
                         INNER JOIN admission_users au ON aps.admission_user_id = au.id
                         WHERE ec.id = ?";
        
        $studentStmt = $conn->prepare($studentQuery);
        $studentStmt->bind_param("i", $certificateId);
        $studentStmt->execute();
        $studentResult = $studentStmt->get_result();
        $studentData = $studentResult->fetch_assoc();
        
        if ($studentData) {
            // Update notification in admission_users table
            $notificationText = $status === 'approved' 
                ? "Your pre-enrollment for section {$studentData['section_code']} has been approved."
                : "Your pre-enrollment for section {$studentData['section_code']} has been rejected. Please contact the enrollment office.";
            
            $notificationQuery = "UPDATE admission_users SET notification = ? WHERE id = ?";
            $notificationStmt = $conn->prepare($notificationQuery);
            $notificationStmt->bind_param("si", $notificationText, $studentData['user_id']);
            $notificationStmt->execute();
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Pre-enrollment status updated successfully',
            'status' => $status,
            'student_data' => $studentData
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update pre-enrollment status'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
