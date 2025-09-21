<?php
header('Content-Type: application/json');
require_once '../db/connection.php';
require_once 'session_check.php';

// Check if user is admin or registrar
if ((!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) && 
    (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true)) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Include the student ID generation functions
require_once 'generate_student_id.php';

function generateRandomPassword($length = 10) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['user_id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}
$user_id = intval($data['user_id']);
$status = $data['status'];
$reason = isset($data['reason']) ? trim($data['reason']) : null;
$allowed = ['pending', 'approved', 'rejected'];
if (!in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status.']);
    exit;
}

// Update applicant status
$stmt = $conn->prepare('UPDATE admission_users SET status = ? WHERE id = ?');
$stmt->bind_param('si', $status, $user_id);
$success = $stmt->execute();
$stmt->close();

$student_id = null;
$default_password = null;

if ($success && $status === 'approved') {
    // Get applicant details first to get the surname and check if transferee
    $get = $conn->prepare('SELECT au.email, au.first_name, au.last_name, a.is_transferee FROM admission_users au LEFT JOIN applicants a ON au.id = a.user_id WHERE au.id = ?');
    $get->bind_param('i', $user_id);
    $get->execute();
    $result = $get->get_result();
    $applicant = $result->fetch_assoc();
    $get->close();
    
    // Generate student ID and default password using surname
    $student_id = generateStudentId();
    $default_password = generateDefaultPassword($applicant['last_name']);
    
    // Determine student type: if transferee is checked, they're a transferee, otherwise freshman
    $student_type = ($applicant['is_transferee'] == 1) ? 'transferee' : 'freshman';
    
    // Create approved student record
    $stmt = $conn->prepare('INSERT INTO approved_students (admission_user_id, student_id, default_password, student_type, approved_by) VALUES (?, ?, ?, ?, ?)');
    $approved_by = $_SESSION['admission_user_id'] ?? null;
    $stmt->bind_param('issis', $user_id, $student_id, $default_password, $student_type, $approved_by);
    $stmt->execute();
    $stmt->close();
    
    // Update notification field to trigger modal in admission portal
    $stmt = $conn->prepare('UPDATE admission_users SET notification = NULL WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->close();
    
    if ($applicant) {
        // Send email notification
        $subject = 'NCST Application Approved - Student ID Generated';
        $message = "Hello " . $applicant['first_name'] . " " . $applicant['last_name'] . ",\n\n";
        $message .= "Congratulations! Your application has been approved!\n\n";
        $message .= "Your Student ID: " . $student_id . "\n";
        $message .= "Default Password: " . $default_password . "\n\n";
        $message .= "Please keep these credentials safe. You will need them to access the student portal.\n\n";
        $message .= "You will be required to change your password on first login.\n\n";
        $message .= "Best regards,\nNCST Admissions Office";
        
        $headers = 'From: noreply@ncst.edu.ph' . "\r\n" .
                   'Reply-To: noreply@ncst.edu.ph' . "\r\n" .
                   'X-Mailer: PHP/' . phpversion();
        
        @mail($applicant['email'], $subject, $message, $headers);
    }
}

// If rejected, store the rejection reason to show in the admission portal
if ($success && $status === 'rejected') {
    if ($reason && $reason !== '') {
        // Save to a simple notifications table or directly to admission_users.notification
        // Create notifications table if used elsewhere; here we reuse admission_users.notification as JSON
        $get = $conn->prepare('SELECT notification FROM admission_users WHERE id = ?');
        $get->bind_param('i', $user_id);
        $get->execute();
        $res = $get->get_result();
        $current = $res && ($row = $res->fetch_assoc()) ? $row['notification'] : null;
        $get->close();

        $payload = [
            'type' => 'application_rejected',
            'message' => 'Your application was rejected.',
            'reason' => $reason,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        $json = json_encode($payload);
        $upd = $conn->prepare('UPDATE admission_users SET notification = ? WHERE id = ?');
        $upd->bind_param('si', $json, $user_id);
        $upd->execute();
        $upd->close();
    }

    // Optionally, email the reason
    $get2 = $conn->prepare('SELECT email, first_name, last_name FROM admission_users WHERE id = ?');
    $get2->bind_param('i', $user_id);
    $get2->execute();
    $rs = $get2->get_result();
    $u = $rs->fetch_assoc();
    $get2->close();
    if ($u && !empty($u['email'])) {
        $subject = 'NCST Application Rejected';
        $msg = "Hello {$u['first_name']} {$u['last_name']},\n\n" .
               "We regret to inform you that your application has been rejected.\n\n" .
               ( $reason ? ("Reason: " . $reason . "\n\n") : '' ) .
               "You may contact Admissions for further assistance.\n\nBest regards,\nNCST Admissions Office";
        $headers = 'From: noreply@ncst.edu.ph' . "\r\n" . 'Reply-To: noreply@ncst.edu.ph' . "\r\n" . 'X-Mailer: PHP/' . phpversion();
        @mail($u['email'], $subject, $msg, $headers);
    }
}

if ($success) {
    $response = [
        'success' => true, 
        'message' => 'Status updated successfully.',
        'student_id' => $student_id,
        'default_password' => $default_password
    ];
    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
}
$conn->close(); 