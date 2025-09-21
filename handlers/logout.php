<?php
session_start();

// Store current user's session data before logout
if (isset($_SESSION['admission_user_id'])) {
    $user_id = $_SESSION['admission_user_id'];
    
    // Check if user has database record before saving session data
    require_once '../db/connection.php';
    $stmt_applicant = $conn->prepare("SELECT id FROM applicants WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt_applicant->bind_param("i", $user_id);
    $stmt_applicant->execute();
    $result_applicant = $stmt_applicant->get_result();
    $has_database_record = $result_applicant->num_rows > 0;
    $stmt_applicant->close();
    
    // Only save session data if user has database record (returning user)
    if ($has_database_record) {
        error_log("Logout: User " . $user_id . " has database record - saving session data");
        // Store user's progress in a separate session variable
        $user_session_data = [];
        $session_keys_to_preserve = [
            'reg_desired_course', 'reg_last_name', 'reg_first_name', 'reg_middle_name', 'reg_suffix',
            'reg_address', 'reg_zip', 'reg_region', 'reg_province', 'reg_city', 'reg_barangay',
            'reg_landline', 'reg_cellphone', 'reg_gender', 'reg_civil_status', 'reg_nationality',
            'reg_birthdate', 'reg_birthplace', 'reg_email', 'reg_religion', 'primary_school',
            'primary_year', 'secondary_school', 'secondary_year', 'tertiary_school', 'tertiary_year',
            'tertiary_course', 'educational_plan', 'academic_achievement', 'is_working', 'work_position',
            'work_shifts', 'employer', 'is_ncst_student', 'siblings', 'is_ncst_employee', 'relationship',
            'father_family_name', 'father_given_name', 'father_middle_name', 'father_deceased',
            'father_address', 'father_landline', 'father_mobile_no', 'father_occupation',
            'mother_family_name', 'mother_given_name', 'mother_middle_name', 'mother_deceased',
            'mother_maiden_family_name', 'mother_maiden_middle_name', 'mother_address', 'mother_landline',
            'mother_mobile_no', 'mother_occupation', 'guardian_family_name', 'guardian_given_name',
            'guardian_middle_name', 'guardian_address', 'guardian_landline', 'guardian_mobile_no',
            'guardian_occupation', 'guardian_relationship', 'source',             'is_transferee', 'is_als_graduate',
            'is_dts_student', 'is_cross_enrollee', 'is_foreign_student',
            'applicant_inserted', 'applicant_id'
        ];
        
        foreach ($session_keys_to_preserve as $key) {
            if (isset($_SESSION[$key])) {
                $user_session_data[$key] = $_SESSION[$key];
            }
        }
        
        // Store the user's session data with their user ID as key
        $_SESSION['user_' . $user_id . '_saved_data'] = $user_session_data;
        
        // Store the current step if available
        if (isset($_SESSION['registration_session_user_id']) && $_SESSION['registration_session_user_id'] == $user_id) {
            // Determine current step based on session indicators
            $current_step = 'college-req'; // default
            
            // Check if we can determine the current step from session or other indicators
            if (isset($_SESSION['applicant_inserted']) && $_SESSION['applicant_inserted']) {
                // User has submitted application, likely at pending approval
                $current_step = 'pending-approval';
            } elseif (isset($_SESSION['reg_last_name']) && !empty($_SESSION['reg_last_name'])) {
                // User has form data but hasn't submitted, likely at validation or documents
                $current_step = 'validation';
            }
            
            // Also check if there's a URL parameter indicating the current step
            if (isset($_GET['step'])) {
                $current_step = $_GET['step'];
            }
            
            $_SESSION['user_' . $user_id . '_current_step'] = $current_step;
            error_log("Logout: Saved step '" . $current_step . "' for user " . $user_id);
        }
    } else {
        error_log("Logout: User " . $user_id . " has no database record - not saving session data");
    }
}

// Get portal type before clearing session
$portal_type = $_SESSION['portal_type'] ?? '';

// Clear current session data but keep the saved user data
$current_user_id = $_SESSION['admission_user_id'] ?? null;
$saved_data = $_SESSION['user_' . $current_user_id . '_saved_data'] ?? [];
$saved_step = $_SESSION['user_' . $current_user_id . '_current_step'] ?? null;

// Destroy current session
session_unset();
session_destroy();

// Start new session and restore the saved data
session_start();
if (!empty($saved_data)) {
    $_SESSION['user_' . $current_user_id . '_saved_data'] = $saved_data;
}
if ($saved_step) {
    $_SESSION['user_' . $current_user_id . '_current_step'] = $saved_step;
}

// Redirect to appropriate login page based on portal type
switch ($portal_type) {
    case 'admin':
    case 'treasury':
    case 'registrar':
    case 'student':
        header('Location: ../Pages/portal_login.php?msg=logged_out');
        break;
    case 'admission':
    default:
        header('Location: ../Pages/admission_login.php?msg=logged_out');
        break;
}
exit;
?> 