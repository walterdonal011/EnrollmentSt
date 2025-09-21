<?php
require_once '../db/connection.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['admission_user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = $_SESSION['admission_user_id'];
    $debug = $_GET['debug'] ?? false;
    
    try {
        // Check if user has been approved or documents are verified
        $stmt = $conn->prepare("SELECT status, document_status FROM admission_users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            exit();
        }
        
        $user = $result->fetch_assoc();
        
        // Debug information
        error_log("User ID: $user_id, Status: " . $user['status'] . ", Document Status: " . $user['document_status']);
        
        // If debug mode, reset notification
        if ($debug) {
            $stmt = $conn->prepare("UPDATE admission_users SET notification = NULL WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
        }
        
        // Check if user has been approved
        if ($user['status'] === 'approved') {
            // Get student credentials
            $stmt = $conn->prepare("SELECT student_id, default_password FROM approved_students WHERE admission_user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $credentials = $result->fetch_assoc();
                
                // Check if notification has been shown
                $stmt = $conn->prepare("SELECT notification FROM admission_users WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $notification_result = $stmt->get_result();
                $notification_data = $notification_result->fetch_assoc();
                
                // Show modal if debug mode OR if notification hasn't been shown
                if ($debug || ($notification_data['notification'] !== 'approval_shown' && $notification_data['notification'] !== 'documents_verified_shown')) {
                    // Mark as shown so it doesn't show again (only if not in debug mode)
                    if (!$debug) {
                        $stmt = $conn->prepare("UPDATE admission_users SET notification = 'approval_shown' WHERE id = ?");
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                    }
                    
                    echo json_encode([
                        'success' => true,
                        'approved' => true,
                        'documents_verified' => false,
                        'student_id' => $credentials['student_id'],
                        'default_password' => $credentials['default_password']
                    ]);
                } else {
                    echo json_encode([
                        'success' => true,
                        'approved' => true,
                        'documents_verified' => false,
                        'already_shown' => true
                    ]);
                }
            } else {
                // User is approved but no credentials exist - generate them
                $stmt = $conn->prepare("SELECT a.first_name, a.last_name, a.middle_name, a.suffix, a.desired_course, a.is_transferee FROM applicants a WHERE a.user_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $applicant = $result->fetch_assoc();
                    
                    // Generate student ID and default password
                    $student_id = generateStudentId();
                    $default_password = strtoupper($applicant['last_name']); // Use surname in all caps
                    
                    // Determine student type: if transferee is checked, they're a transferee, otherwise freshman
                    $student_type = ($applicant['is_transferee'] == 1) ? 'transferee' : 'freshman';
                    
                    // Insert into approved_students table
                    $stmt = $conn->prepare("INSERT INTO approved_students (admission_user_id, student_id, default_password, student_type, approved_at, status) VALUES (?, ?, ?, ?, NOW(), 'active')");
                    $stmt->bind_param("issis", $user_id, $student_id, $default_password, $student_type);
                    $stmt->execute();
                    
                    // Check if notification has been shown
                    $stmt = $conn->prepare("SELECT notification FROM admission_users WHERE id = ?");
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $notification_result = $stmt->get_result();
                    $notification_data = $notification_result->fetch_assoc();
                    
                    // Show modal if debug mode OR if notification hasn't been shown
                    if ($debug || ($notification_data['notification'] !== 'approval_shown' && $notification_data['notification'] !== 'documents_verified_shown')) {
                        // Mark as shown so it doesn't show again (only if not in debug mode)
                        if (!$debug) {
                            $stmt = $conn->prepare("UPDATE admission_users SET notification = 'approval_shown' WHERE id = ?");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                        }
                        
                        echo json_encode([
                            'success' => true,
                            'approved' => true,
                            'documents_verified' => false,
                            'student_id' => $student_id,
                            'default_password' => $default_password,
                            'applicant_name' => $applicant['first_name'] . ' ' . $applicant['last_name'],
                            'course' => $applicant['desired_course']
                        ]);
                    } else {
                        echo json_encode([
                            'success' => true,
                            'approved' => true,
                            'documents_verified' => false,
                            'already_shown' => true
                        ]);
                    }
                } else {
                    echo json_encode([
                        'success' => true,
                        'approved' => true,
                        'documents_verified' => false,
                        'student_id' => null,
                        'default_password' => null
                    ]);
                }
            }
        } 
        // Check if documents are verified but application is still pending
        elseif ($user['document_status'] === 'verified' && $user['status'] === 'pending') {
            // Get applicant information
            $stmt = $conn->prepare("SELECT a.first_name, a.last_name, a.middle_name, a.suffix, a.desired_course, a.is_transferee FROM applicants a WHERE a.user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $applicant = $result->fetch_assoc();
                
                // Generate student ID and default password
                $student_id = generateStudentId();
                $default_password = strtoupper($applicant['last_name']); // Use surname in all caps
                
                // Determine student type: if transferee is checked, they're a transferee, otherwise freshman
                $student_type = ($applicant['is_transferee'] == 1) ? 'transferee' : 'freshman';
                
                // Insert into approved_students table
                $stmt = $conn->prepare("INSERT INTO approved_students (admission_user_id, student_id, default_password, student_type, approved_at, status) VALUES (?, ?, ?, ?, NOW(), 'active')");
                $stmt->bind_param("issis", $user_id, $student_id, $default_password, $student_type);
                $stmt->execute();
                
                // Update admission_users status to approved
                $stmt = $conn->prepare("UPDATE admission_users SET status = 'approved', notification = 'documents_verified_shown' WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                
                echo json_encode([
                    'success' => true,
                    'approved' => true,
                    'documents_verified' => true,
                    'student_id' => $student_id,
                    'default_password' => $default_password,
                    'applicant_name' => $applicant['first_name'] . ' ' . $applicant['last_name'],
                    'course' => $applicant['desired_course']
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'approved' => false,
                    'documents_verified' => false
                ]);
            }
        } else {
            echo json_encode([
                'success' => true,
                'approved' => false,
                'documents_verified' => false
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    
    $conn->close();
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

// Function to generate student ID
function generateStudentId() {
    global $conn;
    $year = date('Y');
    
    // Find the highest student ID number for this year
    $stmt = $conn->prepare("SELECT student_id FROM approved_students WHERE student_id LIKE ? ORDER BY student_id DESC LIMIT 1");
    $year_pattern = $year . '-%';
    $stmt->bind_param("s", $year_pattern);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $last_id = $result->fetch_assoc()['student_id'];
        // Extract the number part and increment it
        $parts = explode('-', $last_id);
        $last_number = intval($parts[1]);
        $next_number = $last_number + 1;
    } else {
        // First student of the year
        $next_number = 1;
    }
    
    // Format as YYYY-XXXXX (5 digits with leading zeros)
    return $year . '-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
}
?> 