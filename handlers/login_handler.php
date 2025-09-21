<?php
// Suppress error output to prevent HTML in JSON response
error_reporting(0);
ini_set('display_errors', 0);

// Set JSON content type header
header('Content-Type: application/json');

session_start();

// Check database connection
try {
require_once '../db/connection.php';
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
} catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
        'message' => 'Database connection error: ' . $e->getMessage()
        ]);
        exit;
    }
    
// Get login data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validate input
if (empty($email) || empty($password)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please provide both email and password.'
    ]);
    exit;
}

// Clear any existing session data
$session_keys_to_clear = [
    'admission_user_id', 'admission_email', 'admission_name', 'admission_logged_in',
    'is_admin', 'is_staff', 'is_registrar', 'staff_department', 'staff_position',
    'registrar_department', 'registrar_position', 'portal_type'
];

foreach ($session_keys_to_clear as $key) {
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

// Check if email exists in admission_users table (admission portal users only)
try {
    $stmt = $conn->prepare("SELECT id, email, first_name, last_name, password FROM admission_users WHERE email = ?");
    if (!$stmt) {
        throw new Exception('User query preparation failed: ' . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}
    
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password using password_verify for hashed passwords
    if (password_verify($password, $user['password'])) {
        // Clear any existing session data
        $session_keys_to_clear = [
            'admission_user_id', 'admission_email', 'admission_name', 'admission_logged_in',
            'is_admin', 'is_staff', 'is_registrar', 'staff_department', 'staff_position',
            'registrar_department', 'registrar_position', 'portal_type'
        ];
        
        foreach ($session_keys_to_clear as $key) {
            if (isset($_SESSION[$key])) {
                unset($_SESSION[$key]);
            }
        }
        
        // Set admission user-specific session data
        $_SESSION['admission_user_id'] = $user['id'];
        $_SESSION['admission_email'] = $user['email'];
        $_SESSION['admission_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['admission_logged_in'] = true;
        $_SESSION['portal_type'] = 'admission'; // Add portal type identifier
        
        // Get full user data including middle name and suffix for registration form
        try {
            $stmt_user_data = $conn->prepare("SELECT first_name, middle_name, last_name, suffix, email FROM admission_users WHERE id = ?");
            if ($stmt_user_data) {
                $stmt_user_data->bind_param("i", $user['id']);
                $stmt_user_data->execute();
                $result_user_data = $stmt_user_data->get_result();
                if ($result_user_data->num_rows > 0) {
                    $user_data = $result_user_data->fetch_assoc();
                    // Store name data in session for use in admission.php registration form
                    $_SESSION['reg_first_name'] = $user_data['first_name'];
                    $_SESSION['reg_middle_name'] = $user_data['middle_name'];
                    $_SESSION['reg_last_name'] = $user_data['last_name'];
                    $_SESSION['reg_suffix'] = $user_data['suffix'];
                    $_SESSION['reg_email'] = $user_data['email'];
                    
                    // Debug: Log the stored session data
                    error_log("Login Handler: Stored name data in session for user " . $user['id'] . ":");
                    error_log("  reg_first_name = " . $user_data['first_name']);
                    error_log("  reg_middle_name = " . $user_data['middle_name']);
                    error_log("  reg_last_name = " . $user_data['last_name']);
                    error_log("  reg_suffix = " . $user_data['suffix']);
                }
                $stmt_user_data->close();
            }
        } catch (Exception $e) {
            // If there's an error getting user data, continue without it
            error_log("Error getting user data for registration form: " . $e->getMessage());
        }
        
        // Debug: Log all session variables before database check
        error_log("Login: Session variables before database check for user " . $user['id'] . ":");
        foreach ($_SESSION as $key => $value) {
            if (strpos($key, 'reg_') === 0 || strpos($key, 'applicant_') === 0) {
                error_log("  " . $key . " = " . (is_array($value) ? 'array' : $value));
            }
        }
        
        // Check if user has existing data in applicants table
        try {
            $stmt_applicant = $conn->prepare("SELECT * FROM applicants WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
            if (!$stmt_applicant) {
                throw new Exception('Applicant query preparation failed: ' . $conn->error);
            }
            $stmt_applicant->bind_param("i", $user['id']);
            $stmt_applicant->execute();
            $result_applicant = $stmt_applicant->get_result();
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ]);
            exit;
        }
        
        if ($result_applicant->num_rows > 0) {
            $applicant = $result_applicant->fetch_assoc();
            
            // Store name data before clearing session data
            $preserved_name_data = [
                'reg_first_name' => $_SESSION['reg_first_name'] ?? '',
                'reg_middle_name' => $_SESSION['reg_middle_name'] ?? '',
                'reg_last_name' => $_SESSION['reg_last_name'] ?? '',
                'reg_suffix' => $_SESSION['reg_suffix'] ?? '',
                'reg_email' => $_SESSION['reg_email'] ?? ''
            ];
            
            // Clear any existing registration session data
            $session_keys_to_clear = [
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
            
            foreach ($session_keys_to_clear as $key) {
                if (isset($_SESSION[$key])) {
                    unset($_SESSION[$key]);
                }
            }
            
            // Restore name data after clearing
            foreach ($preserved_name_data as $key => $value) {
                if (!empty($value)) {
                    $_SESSION[$key] = $value;
                }
            }
            
            // Debug: Log all session variables after clearing
            error_log("Login: Session variables after clearing for user " . $user['id'] . ":");
            foreach ($_SESSION as $key => $value) {
                if (strpos($key, 'reg_') === 0 || strpos($key, 'applicant_') === 0) {
                    error_log("  " . $key . " = " . (is_array($value) ? 'array' : $value));
                }
            }
        }
        
        $stmt_applicant->close();
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Login successful! Redirecting to admission portal...',
            'redirect' => '../Pages/admission.php'
        ]);
        $stmt->close();
        exit;
    }
}
$stmt->close();

// Invalid credentials
echo json_encode([
    'status' => 'error',
    'message' => 'Invalid email or password. Please use the portal login for staff accounts.'
]);
?> 