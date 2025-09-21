<?php
require_once '../handlers/admission_session_check.php';

// Debug: Log all session variables at page load
error_log("Admission page load - User ID: " . ($_SESSION['admission_user_id'] ?? 'unknown'));
error_log("Admission page load - Session variables:");
foreach ($_SESSION as $key => $value) {
    if (strpos($key, 'reg_') === 0 || strpos($key, 'applicant_') === 0) {
        error_log("  " . $key . " = " . (is_array($value) ? 'array' : $value));
    }
}

// Function to clear registration session data
function clearRegistrationSessionData() {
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
        'guardian_occupation', 'guardian_relationship', 'source',         'is_transferee', 'is_als_graduate',
        'is_dts_student', 'is_cross_enrollee', 'is_foreign_student',
        'applicant_inserted', 'applicant_id'
    ];
    
    foreach ($session_keys_to_clear as $key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
}

// Function to safely get session value
function getSessionValue($key, $default = '') {
    $value = $_SESSION[$key] ?? $default;
    // Debug: Log when session values are accessed
    if (strpos($key, 'reg_') === 0 && !empty($value)) {
        error_log("getSessionValue: " . $key . " = " . $value . " for user " . ($_SESSION['admission_user_id'] ?? 'unknown'));
    }
    return $value;
}

    // Track the current user's session
    if (!isset($_SESSION['registration_session_user_id'])) {
      $_SESSION['registration_session_user_id'] = $_SESSION['admission_user_id'];
    }
    
    // Check if user has existing data in database and determine their current step
    require_once '../db/connection.php';
    $stmt_applicant = $conn->prepare("SELECT id, created_at FROM applicants WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt_applicant->bind_param("i", $_SESSION['admission_user_id']);
    $stmt_applicant->execute();
    $result_applicant = $stmt_applicant->get_result();
    $has_database_record = $result_applicant->num_rows > 0;
    
    // Determine user's current step based on database data
    $user_current_step = 'college'; // default step
    if ($has_database_record) {
        $applicant_data = $result_applicant->fetch_assoc();
        // If user has applicant record, they should be at step 3 (pending approval)
        $user_current_step = 'pending-approval';
    }
    $stmt_applicant->close();
    
    // Check if returning user should be redirected to their last step
    $user_step_key = 'user_' . $_SESSION['admission_user_id'] . '_current_step';
    // Only consider it "saved data" if there's more than just name data (indicating actual form submission)
    $has_saved_data = (isset($_SESSION['reg_last_name']) || isset($_SESSION['reg_first_name'])) && 
                      (isset($_SESSION['reg_address']) || isset($_SESSION['reg_desired_course']) || isset($_SESSION['reg_gender']));
    $is_returning_user = isset($_SESSION['registration_session_user_id']) && 
                        $_SESSION['registration_session_user_id'] == $_SESSION['admission_user_id'];
    
    // Check if user has any saved session data (including step data)
    $has_any_saved_data = $has_saved_data || isset($_SESSION[$user_step_key]);
    
    // Debug information
    error_log("Debug - User ID: " . $_SESSION['admission_user_id']);
    error_log("Debug - Has database record: " . ($has_database_record ? 'true' : 'false'));
    error_log("Debug - Has saved data: " . ($has_saved_data ? 'true' : 'false'));
    error_log("Debug - Has any saved data: " . ($has_any_saved_data ? 'true' : 'false'));
    error_log("Debug - Is returning user: " . ($is_returning_user ? 'true' : 'false'));
    error_log("Debug - Has step key: " . (isset($_SESSION[$user_step_key]) ? 'true' : 'false'));
    if (isset($_SESSION[$user_step_key])) {
        error_log("Debug - Step value: " . $_SESSION[$user_step_key]);
    }
    
    // For debugging - only restore step if this is actually a returning user with data
    $should_restore_step = false; // Default to false for new users
    
    // Determine if we should restore step or use database-determined step
    $should_restore_step = false;
    $final_step = 'college'; // default step
    
    if ($has_database_record) {
        // User has database record - use the determined step from database
        $final_step = $user_current_step;
        error_log("Debug - Using database-determined step: " . $final_step);
    } elseif (isset($_SESSION[$user_step_key]) && 
              $has_any_saved_data && 
              $is_returning_user && 
              !isset($_GET['step'])) {
        // User has session data but no database record - restore from session
        $should_restore_step = true;
        $final_step = $_SESSION[$user_step_key];
        error_log("Debug - Step restoration enabled from session: " . $final_step);
    } else {
        error_log("Debug - Using default step: " . $final_step);
    }
    
    // Special case: If user just submitted registration form, they should go to validation step
    if (isset($_POST['step']) && $_POST['step'] === 'registration') {
        error_log("Debug - Registration form submitted, user should go to validation step");
        $should_restore_step = false; // Don't restore step, let form submission handle it
    }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step']) && $_POST['step'] === 'registration') {
  unset($_SESSION['applicant_inserted']);
  
  // Save the current step for this user
  $_SESSION['user_' . $_SESSION['admission_user_id'] . '_current_step'] = 'registration';
  // Save registration form data to session
  $_SESSION['reg_desired_course'] = $_POST['desired_course'] ?? '';
  $_SESSION['reg_last_name'] = $_POST['last_name'] ?? '';
  $_SESSION['reg_first_name'] = $_POST['first_name'] ?? '';
  $_SESSION['reg_middle_name'] = $_POST['middle_name'] ?? '';
  $_SESSION['reg_suffix'] = $_POST['suffix'] ?? '';
  $_SESSION['reg_address'] = $_POST['address'] ?? '';
  $_SESSION['reg_zip'] = $_POST['zip'] ?? '';
  $_SESSION['reg_region'] = $_POST['region'] ?? '';
  $_SESSION['reg_province'] = $_POST['province'] ?? '';
  $_SESSION['reg_city'] = $_POST['city'] ?? '';
  $_SESSION['reg_barangay'] = $_POST['barangay'] ?? '';
  $_SESSION['reg_landline'] = $_POST['landline'] ?? '';
  $_SESSION['reg_cellphone'] = $_POST['cellphone'] ?? '';
  $_SESSION['reg_gender'] = $_POST['gender'] ?? '';
  $_SESSION['reg_civil_status'] = $_POST['civil_status'] ?? '';
  $_SESSION['reg_nationality'] = $_POST['nationality'] ?? '';
  $_SESSION['reg_birthdate'] = $_POST['birthdate'] ?? '';
  $_SESSION['reg_birthplace'] = $_POST['birthplace'] ?? '';
  $_SESSION['reg_email'] = $_POST['email'] ?? '';
  $_SESSION['reg_religion'] = $_POST['religion'] ?? '';
  // Educational Information
  $_SESSION['primary_school'] = $_POST['primary_school'] ?? '';
  $_SESSION['primary_year'] = $_POST['primary_year'] ?? '';
  $_SESSION['secondary_school'] = $_POST['secondary_school'] ?? '';
  $_SESSION['secondary_year'] = $_POST['secondary_year'] ?? '';
  $_SESSION['tertiary_school'] = $_POST['tertiary_school'] ?? '';
  $_SESSION['tertiary_year'] = $_POST['tertiary_year'] ?? '';
  $_SESSION['tertiary_course'] = $_POST['tertiary_course'] ?? '';
  $_SESSION['educational_plan'] = $_POST['educational_plan'] ?? '';
  $_SESSION['academic_achievement'] = $_POST['academic_achievement'] ?? '';
  // Add more fields as needed for all sections
  // Work Information
  $_SESSION['is_working'] = isset($_POST['is_working']) ? 'on' : 'off';
  $_SESSION['work_position'] = $_POST['work_position'] ?? '';
  $_SESSION['work_shifts'] = $_POST['work_shifts'] ?? '';
  $_SESSION['employer'] = $_POST['employer'] ?? '';
  // Family Connected to NCST
  $_SESSION['is_ncst_student'] = $_POST['is_ncst_student'] ?? '';
  $_SESSION['siblings'] = $_POST['siblings'] ?? '';
  $_SESSION['is_ncst_employee'] = $_POST['is_ncst_employee'] ?? '';
  $_SESSION['relationship'] = $_POST['relationship'] ?? '';
  // Father Information
  $_SESSION['father_family_name'] = $_POST['father_family_name'] ?? '';
  $_SESSION['father_given_name'] = $_POST['father_given_name'] ?? '';
  $_SESSION['father_middle_name'] = $_POST['father_middle_name'] ?? '';
  $_SESSION['father_deceased'] = $_POST['father_deceased'] ?? '';
  $_SESSION['father_address'] = $_POST['father_address'] ?? '';
  $_SESSION['father_landline'] = $_POST['father_landline'] ?? '';
  $_SESSION['father_mobile_no'] = $_POST['father_mobile_no'] ?? '';
  $_SESSION['father_occupation'] = $_POST['father_occupation'] ?? '';
  // Mother Information
  $_SESSION['mother_family_name'] = $_POST['mother_family_name'] ?? '';
  $_SESSION['mother_given_name'] = $_POST['mother_given_name'] ?? '';
  $_SESSION['mother_middle_name'] = $_POST['mother_middle_name'] ?? '';
  $_SESSION['mother_deceased'] = $_POST['mother_deceased'] ?? '';
  $_SESSION['mother_maiden_family_name'] = $_POST['mother_maiden_family_name'] ?? '';
  $_SESSION['mother_maiden_middle_name'] = $_POST['mother_maiden_middle_name'] ?? '';
  $_SESSION['mother_address'] = $_POST['mother_address'] ?? '';
  $_SESSION['mother_landline'] = $_POST['mother_landline'] ?? '';
  $_SESSION['mother_mobile_no'] = $_POST['mother_mobile_no'] ?? '';
  $_SESSION['mother_occupation'] = $_POST['mother_occupation'] ?? '';
  // Guardian Information
  $_SESSION['guardian_family_name'] = $_POST['guardian_family_name'] ?? '';
  $_SESSION['guardian_given_name'] = $_POST['guardian_given_name'] ?? '';
  $_SESSION['guardian_middle_name'] = $_POST['guardian_middle_name'] ?? '';
  $_SESSION['guardian_address'] = $_POST['guardian_address'] ?? '';
  $_SESSION['guardian_landline'] = $_POST['guardian_landline'] ?? '';
  $_SESSION['guardian_mobile_no'] = $_POST['guardian_mobile_no'] ?? '';
  $_SESSION['guardian_occupation'] = $_POST['guardian_occupation'] ?? '';
  $_SESSION['guardian_relationship'] = $_POST['guardian_relationship'] ?? '';
  // Source
  $_SESSION['source'] = $_POST['source'] ?? '';
  
  // Additional form fields
  $_SESSION['is_transferee'] = isset($_POST['is_transferee']) ? 'on' : 'off';
  $_SESSION['is_als_graduate'] = isset($_POST['is_als_graduate']) ? 'on' : 'off';
  $_SESSION['is_dts_student'] = isset($_POST['is_dts_student']) ? 'on' : 'off';
  $_SESSION['is_cross_enrollee'] = isset($_POST['is_cross_enrollee']) ? 'on' : 'off';
  $_SESSION['is_foreign_student'] = isset($_POST['is_foreign_student']) ? 'on' : 'off';
  
  // Redirect to validation step after successful form submission
  header('Location: admission.php?step=validation');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step']) && $_POST['step'] === 'proceed_to_approval') {
  // Save the current step for this user
  $_SESSION['user_' . $_SESSION['admission_user_id'] . '_current_step'] = 'pending-approval';
  
  // Prevent duplicate insert on refresh
  if (!empty($_SESSION['applicant_inserted'])) {
    // Already inserted, skip DB insert
    // Optionally, redirect to pending approval step or just continue
    header('Location: admission.php?step=pending-approval');
    exit();
  } else {
    require_once '../db/connection.php';
    if (!isset($_SESSION['admission_user_id']) || !$_SESSION['admission_user_id']) {
        echo '<div style="color:red;">User not logged in. Please log in again.</div>';
        exit();
    }
    $user_id = $_SESSION['admission_user_id'];
    // Insert into applicants
    $stmt = $conn->prepare("INSERT INTO applicants (user_id, desired_course, last_name, first_name, middle_name, suffix, address, zip, region, province, city, barangay, landline, cellphone, gender, civil_status, nationality, birthdate, birthplace, email, religion, is_transferee, is_als_graduate, is_dts_student, is_cross_enrollee, is_foreign_student) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Applicants Prepare failed: ' . $conn->error . '</div>'; exit(); }
    $is_transferee = (isset($_SESSION['is_transferee']) && $_SESSION['is_transferee'] == 'on') ? 1 : 0;
    $is_als_graduate = (isset($_SESSION['is_als_graduate']) && $_SESSION['is_als_graduate'] == 'on') ? 1 : 0;
    $is_dts_student = (isset($_SESSION['is_dts_student']) && $_SESSION['is_dts_student'] == 'on') ? 1 : 0;
    $is_cross_enrollee = (isset($_SESSION['is_cross_enrollee']) && $_SESSION['is_cross_enrollee'] == 'on') ? 1 : 0;
    $is_foreign_student = (isset($_SESSION['is_foreign_student']) && $_SESSION['is_foreign_student'] == 'on') ? 1 : 0;
    // Debug: Print type string length and variable count
    $type_string = 'isssssssssssssssssssssssss'; // 26 characters
    $bind_vars = [
        $user_id,
        $_SESSION['reg_desired_course'],
        $_SESSION['reg_last_name'],
        $_SESSION['reg_first_name'],
        $_SESSION['reg_middle_name'],
        $_SESSION['reg_suffix'],
        $_SESSION['reg_address'],
        $_SESSION['reg_zip'],
        $_SESSION['reg_region'],
        $_SESSION['reg_province'],
        $_SESSION['reg_city'],
        $_SESSION['reg_barangay'],
        $_SESSION['reg_landline'],
        $_SESSION['reg_cellphone'],
        $_SESSION['reg_gender'],
        $_SESSION['reg_civil_status'],
        $_SESSION['reg_nationality'],
        $_SESSION['reg_birthdate'],
        $_SESSION['reg_birthplace'],
        $_SESSION['reg_email'],
        $_SESSION['reg_religion'],
        $is_transferee,
        $is_als_graduate,
        $is_dts_student,
        $is_cross_enrollee,
        $is_foreign_student
    ];
    $stmt->bind_param($type_string,
        $user_id,
        $_SESSION['reg_desired_course'],
        $_SESSION['reg_last_name'],
        $_SESSION['reg_first_name'],
        $_SESSION['reg_middle_name'],
        $_SESSION['reg_suffix'],
        $_SESSION['reg_address'],
        $_SESSION['reg_zip'],
        $_SESSION['reg_region'],
        $_SESSION['reg_province'],
        $_SESSION['reg_city'],
        $_SESSION['reg_barangay'],
        $_SESSION['reg_landline'],
        $_SESSION['reg_cellphone'],
        $_SESSION['reg_gender'],
        $_SESSION['reg_civil_status'],
        $_SESSION['reg_nationality'],
        $_SESSION['reg_birthdate'],
        $_SESSION['reg_birthplace'],
        $_SESSION['reg_email'],
        $_SESSION['reg_religion'],
        $is_transferee,
        $is_als_graduate,
        $is_dts_student,
        $is_cross_enrollee,
        $is_foreign_student
    );
    if (!$stmt->execute()) { echo '<div style="color:red;">Applicants Execute failed: ' . $stmt->error . '</div>'; exit(); }
    $applicant_id = $conn->insert_id;
    $_SESSION['applicant_id'] = $applicant_id;
    $stmt->close();

    // Insert education (primary, secondary, tertiary)
    $edu = [
        ['primary', $_SESSION['primary_school'], $_SESSION['primary_year'], null],
        ['secondary', $_SESSION['secondary_school'], $_SESSION['secondary_year'], null],
        ['tertiary', $_SESSION['tertiary_school'], $_SESSION['tertiary_year'], $_SESSION['tertiary_course']]
    ];
    $stmt = $conn->prepare("INSERT INTO applicant_education (applicant_id, level, school_name, year_graduated, course) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Education Prepare failed: ' . $conn->error . '</div>'; exit(); }
    foreach ($edu as $e) {
        $stmt->bind_param('issss', $applicant_id, $e[0], $e[1], $e[2], $e[3]);
        if (!$stmt->execute()) { echo '<div style="color:red;">Education Execute failed: ' . $stmt->error . '</div>'; exit(); }
    }
    $stmt->close();

    // Insert educational plan
    $stmt = $conn->prepare("INSERT INTO applicant_educational_plan (applicant_id, plan_name, academic_achievement) VALUES (?, ?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Plan Prepare failed: ' . $conn->error . '</div>'; exit(); }
    $stmt->bind_param('iss', $applicant_id, $_SESSION['educational_plan'], $_SESSION['academic_achievement']);
    if (!$stmt->execute()) { echo '<div style="color:red;">Plan Execute failed: ' . $stmt->error . '</div>'; exit(); }
    $stmt->close();

    // Insert work info
    $stmt = $conn->prepare("INSERT INTO applicant_work (applicant_id, is_working, work_position, work_shifts, employer) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Work Prepare failed: ' . $conn->error . '</div>'; exit(); }
    $is_working = (isset($_SESSION['is_working']) && $_SESSION['is_working'] == 'on') ? 1 : 0;
    $work_shifts = (isset($_SESSION['work_shifts']) && $_SESSION['work_shifts'] == 'on') ? 1 : 0;
    $stmt->bind_param('iisis', $applicant_id, $is_working, $_SESSION['work_position'], $work_shifts, $_SESSION['employer']);
    if (!$stmt->execute()) { echo '<div style="color:red;">Work Execute failed: ' . $stmt->error . '</div>'; exit(); }
    $stmt->close();

    // Insert family NCST info
    $stmt = $conn->prepare("INSERT INTO applicant_family_ncst (applicant_id, is_ncst_student, siblings, is_ncst_employee, relationship) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Family Prepare failed: ' . $conn->error . '</div>'; exit(); }
    $is_ncst_student = (isset($_SESSION['is_ncst_student']) && $_SESSION['is_ncst_student'] == 'on') ? 1 : 0;
    $is_ncst_employee = (isset($_SESSION['is_ncst_employee']) && $_SESSION['is_ncst_employee'] == 'on') ? 1 : 0;
    $siblings = isset($_SESSION['siblings']) ? $_SESSION['siblings'] : 0;
    $relationship = isset($_SESSION['relationship']) ? $_SESSION['relationship'] : '';
    $stmt->bind_param('iiiss', $applicant_id, $is_ncst_student, $siblings, $is_ncst_employee, $relationship);
    if (!$stmt->execute()) { echo '<div style="color:red;">Family Execute failed: ' . $stmt->error . '</div>'; exit(); }
    $stmt->close();

    // Insert parent/guardian info
    $parents = [
        ['father', $_SESSION['father_family_name'], $_SESSION['father_given_name'], $_SESSION['father_middle_name'], ($_SESSION['father_deceased'] == 'on') ? 1 : 0, null, null, $_SESSION['father_address'], $_SESSION['father_landline'], $_SESSION['father_mobile_no'], $_SESSION['father_occupation'], null],
        ['mother', $_SESSION['mother_family_name'], $_SESSION['mother_given_name'], $_SESSION['mother_middle_name'], ($_SESSION['mother_deceased'] == 'on') ? 1 : 0, $_SESSION['mother_maiden_family_name'], $_SESSION['mother_maiden_middle_name'], $_SESSION['mother_address'], $_SESSION['mother_landline'], $_SESSION['mother_mobile_no'], $_SESSION['mother_occupation'], null],
        ['guardian', $_SESSION['guardian_family_name'], $_SESSION['guardian_given_name'], $_SESSION['guardian_middle_name'], 0, null, null, $_SESSION['guardian_address'], $_SESSION['guardian_landline'], $_SESSION['guardian_mobile_no'], $_SESSION['guardian_occupation'], $_SESSION['guardian_relationship']]
    ];
    $stmt = $conn->prepare("INSERT INTO applicant_parent (applicant_id, type, family_name, given_name, middle_name, deceased, maiden_family_name, maiden_middle_name, address, landline, mobile_no, occupation, relationship) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Parent Prepare failed: ' . $conn->error . '</div>'; exit(); }
    foreach ($parents as $p) {
        $stmt->bind_param('isssissssssss', $applicant_id, $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], $p[8], $p[9], $p[10], $p[11]);
        if (!$stmt->execute()) { echo '<div style="color:red;">Parent Execute failed: ' . $stmt->error . '</div>'; exit(); }
    }
    $stmt->close();

    // Insert source
    $stmt = $conn->prepare("INSERT INTO applicant_source (applicant_id, source) VALUES (?, ?)");
    if (!$stmt) { echo '<div style="color:red;">Source Prepare failed: ' . $conn->error . '</div>'; exit(); }
    $stmt->bind_param('is', $applicant_id, $_SESSION['source']);
    if (!$stmt->execute()) { echo '<div style="color:red;">Source Execute failed: ' . $stmt->error . '</div>'; exit(); }
    $stmt->close();

    // Set session flag to prevent duplicate insert
    $_SESSION['applicant_inserted'] = true;
    header('Location: admission.php?step=pending-approval');
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Registration</title>
  <script src="../Resources/tailwind.js"></script>
  <!-- SweetAlert2 -->
  <script src="../Resources/sweetalert2.all.min.js"></script>
</head>

<body class="min-h-screen bg-gradient-to-r from-blue-900 to-yellow-400 bg-fixed">
  <div class="flex">
    <!-- Sidebar -->
    <aside class="group/sidebar w-16 hover:w-80 bg-gradient-to-b from-blue-900 to-blue-700 text-white min-h-screen flex flex-col shadow-2xl transition-all duration-300 overflow-hidden sticky top-0 self-start">
      <div class="flex items-center justify-center px-0 group-hover/sidebar:justify-start group-hover/sidebar:px-6 py-4 border-b border-blue-800 transition-all duration-300">
        <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-8 w-15 rounded-full">
        <span class="font-bold text-lg transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">NCST Registration</span>
      </div>
      <nav class="flex-1 px-0 group-hover/sidebar:px-4 py-6 space-y-2 transition-all duration-300">
        <button type="button" onclick="showSection('college-req')" id="nav-requirements" class="w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded font-semibold transition-all duration-300 focus:outline-none">
          <img src="../Images/reqlogo.png" alt="Requirements" class="h-5 w-5 flex-shrink-0">
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Requirements</span>
        </button>
        <button type="button" onclick="showSection('college')" id="nav-college" class="w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded font-semibold transition-all duration-300 focus:outline-none">
          <img src="../Images/documents.png" alt="Requirements" class="h-5 w-5 flex-shrink-0">
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">College</span>
        </button>
      </nav>
      <!-- Logout Button -->
      <div class="px-0 group-hover/sidebar:px-4 py-4 border-t border-blue-800">
        <button onclick="confirmLogout()" class="w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded hover:bg-red-600 transition-all duration-300 focus:outline-none text-red-300 hover:text-white">
          <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
          </svg>
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Logout</span>
        </button>
      </div>
    </aside>
    <!-- Main Content -->
    <main class="flex-1 p-8">
      <!-- Progress Bar Start (single instance) -->
      <div id="progress-bar" class="rounded-full border-4 backdrop-blur shadow sticky top-0 z-30 bg-gradient-to-r from-blue-900 to-yellow-400 flex items-center justify-center mb-8 pt-4 pb-4" style="margin-top:-2rem; <?php echo (!$has_database_record && !$has_saved_data) ? 'display: none;' : ''; ?>">
        <style>
          /* Hide progress bar by default for requirements section */
          #progress-bar {
            display: none;
          }
          /* Show progress bar only when not on requirements section */
          #progress-bar.show-progress {
            display: flex;
          }
        </style>
        <div class="flex items-center">
          <div class="flex flex-col items-center mx-6">
            <div id="progress-step-1" class="w-10 h-10 flex items-center justify-center rounded-full border-4 font-bold">1</div>
            <span id="progress-label-1" class="mt-2 font-semibold">Registration</span>
          </div>
          <div class="flex flex-col items-center mx-6">
            <div id="progress-step-2" class="w-10 h-10 flex items-center justify-center rounded-full border-4 font-bold">2</div>
            <span id="progress-label-2" class="mt-2 font-semibold">Validation</span>
          </div>
          <div class="flex flex-col items-center mx-6">
            <div id="progress-step-3" class="w-10 h-10 flex items-center justify-center rounded-full border-4 font-bold">3</div>
            <span id="progress-label-3" class="mt-2 font-semibold">Pending Approval</span>
          </div>
        </div>
      </div>
      <!-- Progress Bar End -->
      <!-- Welcome Message -->
      <div class="bg-white/90 rounded-lg shadow-lg p-4 mb-6 border-l-4 border-blue-700">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-xl font-bold text-blue-900">Welcome, <?php echo htmlspecialchars($_SESSION['admission_name']); ?>!</h1>
            <p class="text-gray-600 text-sm">You are logged in as: <?php echo htmlspecialchars($_SESSION['admission_email']); ?></p>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-500">Last login: <?php echo date('M d, Y H:i'); ?></p>
          </div>
        </div>
      </div>
      <section id="college-req" class="mt-8">
        <div class="bg-white/90 rounded-2xl shadow-2xl p-8 mb-8 border-t-8 border-blue-700">
          <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Enrollment Requirements</h2>
            <button class="bg-gradient-to-r from-yellow-400 to-blue-300 text-blue-900 px-6 py-2 rounded-lg font-bold shadow hover:from-blue-300 hover:to-yellow-200 transition" onclick="showSection('college-req')">Registration with Requirements</button>
          </div>
          <div id="college-req" class="mt-8">
            <h3 class="text-xl font-bold mb-2 text-blue-800">COLLEGE</h3>
            
            <!-- College Freshmen Requirements -->
            <h4 class="font-semibold mt-6 mb-2 text-blue-700">COLLEGE FRESHMEN</h4>
            <ul class="list-disc pl-6 text-gray-700 mb-6">
              <li>Properly accomplished admission form</li>
              <li>Four (4) 2×2 recent, identical color pictures in white background with name tag</li>
              <li>Five (5) 1×1 recent, identical color pictures in white background with name tag</li>
              <li>Submit original and photocopied Form 138 / Report Card</li>
              <li>Submit original Good Moral Character certificate with dry seal and Photocopied</li>
              <li>If married, two (2) photocopies of marriage certificate duly signed by a priest / minister</li>
              <li>1pc. Long Brown Envelope</li>
            </ul>
            
            <!-- Transferees Requirements -->
            <h4 class="font-semibold mt-6 mb-2 text-blue-700">TRANSFEREES</h4>
            <ul class="list-disc pl-6 text-gray-700 mb-4">
              <li>Certificate of Transfer (Original & Photocopy)</li>
              <li>Certificate of Grades (Original & Photocopy)</li>
              <li>Good Moral Certificate (Original with Dry Seal & Photocopy)</li>
              <li>2pcs. Photocopied Birth Certificate (PSA)</li>
              <li>2pcs. Photocopied Marriage Contract (PSA), if married</li>
              <li>4pcs. 2x2 Picture (White background with name tag)</li>
              <li>2pcs. 1x1 Picture (White background)</li>
              <li>1pc. Long Brown Envelope</li>
            </ul>
            <p class="text-gray-700 mb-1">The NCST Admissions Office is open from Monday to Saturday 8am to 5pm.</p>
            <p class="text-gray-700">For more details regarding admissions, please call us at (046) 416-6278</p>
            
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
              <h4 class="font-semibold text-blue-900 mb-2">Important Note:</h4>
              <p class="text-blue-800 text-sm">After completing your online application, you will need to submit the required documents physically at the NCST Admissions Office. Please bring all the documents listed above when you visit the campus.</p>
            </div>
          </div>
        </div>
      </section>
      <!-- College Registration Form -->
      <section id="college" class="mt-12 hidden">
        <div class="bg-white/90 rounded-2xl shadow-2xl p-8 border-t-8 border-blue-700 mb-8">
          <h2 class="text-2xl font-bold text-blue-900 mb-6">College Registration Form</h2>
          <form action="admission.php" method="POST">
            <input type="hidden" name="step" value="registration">
            <!-- Desired Course -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Desired Course</div>
              <div class="grid md:grid-cols-1 gap-4">
                <div>
                  <label for="desired_course" class="block text-sm font-semibold mb-1">Desired Course</label>
                  <select name="desired_course" id="desired_course" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    <option value="" <?php echo (!isset($_SESSION['reg_desired_course']) || $_SESSION['reg_desired_course'] == '') ? 'selected' : ''; ?>>-- Select --</option>
                    <option value="Bachelor of Arts in Communication" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Arts in Communication') ? 'selected' : ''; ?>>Bachelor of Arts in Communication</option>
                    <option value="Associate in Computer Technology" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Associate in Computer Technology') ? 'selected' : ''; ?>>Associate in Computer Technology</option>
                    <option value="Associate in Office Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Associate in Office Management') ? 'selected' : ''; ?>>Associate in Office Management</option>
                    <option value="Bachelor of Science in Architecture" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Architecture') ? 'selected' : ''; ?>>Bachelor of Science in Architecture</option>
                    <option value="Bachelor Of Science In Business Administration-Operations Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor Of Science In Business Administration-Operations Management') ? 'selected' : ''; ?>>Bachelor Of Science In Business Administration-Operations Management</option>
                    <option value="Bachelor of Science in Electronics Engineering" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Electronics Engineering') ? 'selected' : ''; ?>>Bachelor of Science in Electronics Engineering</option>
                    <option value="Bachelor of Science in Entrepreneurship" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Entrepreneurship') ? 'selected' : ''; ?>>Bachelor of Science in Entrepreneurship</option>
                    <option value="Bachelor Of Science In Hospitality Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor Of Science In Hospitality Management') ? 'selected' : ''; ?>>Bachelor Of Science In Hospitality Management</option>
                    <option value="Bachelor of Science in Industrial Engineering" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Industrial Engineering') ? 'selected' : ''; ?>>Bachelor of Science in Industrial Engineering</option>
                    <option value="Bachelor of Science in Industrial Security Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Industrial Security Management') ? 'selected' : ''; ?>>Bachelor of Science in Industrial Security Management</option>
                    <option value="Bachelor of Science in Management Accounting" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Management Accounting') ? 'selected' : ''; ?>>Bachelor of Science in Management Accounting</option>
                    <option value="Bachelor Of Science In Public Administration" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor Of Science In Public Administration') ? 'selected' : ''; ?>>Bachelor Of Science In Public Administration</option>
                    <option value="Bachelor Science in Real Estate Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor Science in Real Estate Management') ? 'selected' : ''; ?>>Bachelor Science in Real Estate Management</option>
                    <option value="Bachelor of Science in Accountancy" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Accountancy') ? 'selected' : ''; ?>>Bachelor of Science in Accountancy</option>
                    <option value="Bachelor of Science in Computer Engineering" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Computer Engineering') ? 'selected' : ''; ?>>Bachelor of Science in Computer Engineering</option>
                    <option value="Bachelor of Science in Computer Science" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Computer Science') ? 'selected' : ''; ?>>Bachelor of Science in Computer Science</option>
                    <option value="Bachelor of Science in Criminology" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Criminology') ? 'selected' : ''; ?>>Bachelor of Science in Criminology</option>
                    <option value="Bachelor of Science in Customs Administration" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Customs Administration') ? 'selected' : ''; ?>>Bachelor of Science in Customs Administration</option>
                    <option value="Bachelor of Science in Information Technology" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Information Technology') ? 'selected' : ''; ?>>Bachelor of Science in Information Technology</option>
                    <option value="Bachelor of Science in Office Administration" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Office Administration') ? 'selected' : ''; ?>>Bachelor of Science in Office Administration</option>
                    <option value="Bachelor of Science in Psychology" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Psychology') ? 'selected' : ''; ?>>Bachelor of Science in Psychology</option>
                    <option value="Bachelor of Science in Tourism Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Tourism Management') ? 'selected' : ''; ?>>Bachelor of Science in Tourism Management</option>
                    <option value="Bachelor of Science in Business Administration Major in Financial Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Business Administration Major in Financial Management') ? 'selected' : ''; ?>>Bachelor of Science in Business Administration Major in Financial Management</option>
                    <option value="Bachelor of Science in Business Administration Major in Marketing-Management" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Science in Business Administration Major in Marketing-Management') ? 'selected' : ''; ?>>Bachelor of Science in Business Administration Major in Marketing-Management</option>
                    <option value="Bachelor of Secondary Education Major in English" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Secondary Education Major in English') ? 'selected' : ''; ?>>Bachelor of Secondary Education Major in English</option>
                    <option value="Bachelor of Secondary Education Major in Filipino" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Secondary Education Major in Filipino') ? 'selected' : ''; ?>>Bachelor of Secondary Education Major in Filipino</option>
                    <option value="Bachelor of Secondary Education Major in Mathematics" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Secondary Education Major in Mathematics') ? 'selected' : ''; ?>>Bachelor of Secondary Education Major in Mathematics</option>
                    <option value="Bachelor of Secondary Education Major in Social Studies" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Bachelor of Secondary Education Major in Social Studies') ? 'selected' : ''; ?>>Bachelor of Secondary Education Major in Social Studies</option>
                    <option value="Professional Educational Units Teacher Certificate Program" <?php echo (isset($_SESSION['reg_desired_course']) && $_SESSION['reg_desired_course'] == 'Professional Educational Units Teacher Certificate Program') ? 'selected' : ''; ?>>Professional Educational Units Teacher Certificate Program</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- Personal Information -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Personal Information</div>
              <div class="grid md:grid-cols-4 gap-4 mb-2">
                <input type="text" name="last_name" class="border border-gray-300 rounded px-3 py-2" placeholder="Last Name" value="<?php echo htmlspecialchars(getSessionValue('reg_last_name')); ?>" required>
                <input type="text" name="first_name" class="border border-gray-300 rounded px-3 py-2" placeholder="First Name" value="<?php echo htmlspecialchars(getSessionValue('reg_first_name')); ?>" required>
                <input type="text" name="middle_name" class="border border-gray-300 rounded px-3 py-2" placeholder="Middle Name" value="<?php echo htmlspecialchars(getSessionValue('reg_middle_name')); ?>">
                <input type="text" name="suffix" class="border border-gray-300 rounded px-3 py-2" placeholder="Suffix" value="<?php echo htmlspecialchars(getSessionValue('reg_suffix')); ?>">
              </div>
              <input type="text" name="address" class="border border-gray-300 rounded px-3 py-2 mb-2 w-full" placeholder="Complete Address" value="<?php echo htmlspecialchars(getSessionValue('reg_address')); ?>" required>
              <div class="grid md:grid-cols-4 gap-4 mb-2">
                <input type="text" name="zip" class="border border-gray-300 rounded px-3 py-2" placeholder="Zip Code" value="<?php echo htmlspecialchars(getSessionValue('reg_zip')); ?>" required>
                <input type="text" name="region" class="border border-gray-300 rounded px-3 py-2" placeholder="Region" value="<?php echo htmlspecialchars(getSessionValue('reg_region')); ?>" required>
                <input type="text" name="province" class="border border-gray-300 rounded px-3 py-2" placeholder="Province" value="<?php echo htmlspecialchars(getSessionValue('reg_province')); ?>" required>
                <input type="text" name="city" class="border border-gray-300 rounded px-3 py-2" placeholder="City" value="<?php echo htmlspecialchars(getSessionValue('reg_city')); ?>" required>
              </div>
              <div class="grid md:grid-cols-4 gap-4 mb-2">
                <input type="text" name="barangay" class="border border-gray-300 rounded px-3 py-2" placeholder="Barangay" value="<?php echo htmlspecialchars(getSessionValue('reg_barangay')); ?>" required>
                <input type="tel" name="landline" class="border border-gray-300 rounded px-3 py-2" placeholder="Landline Number" value="<?php echo htmlspecialchars(getSessionValue('reg_landline')); ?>" pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                <input type="tel" name="cellphone" class="border border-gray-300 rounded px-3 py-2" placeholder="Cellphone Number" value="<?php echo htmlspecialchars(getSessionValue('reg_cellphone')); ?>" required pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                                  <select name="gender" class="border border-gray-300 rounded px-3 py-2" required>
                    <option value="" <?php echo (getSessionValue('reg_gender') == '') ? 'selected' : ''; ?>>-- Select Gender --</option>
                    <option value="Male" <?php echo (getSessionValue('reg_gender') == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo (getSessionValue('reg_gender') == 'Female') ? 'selected' : ''; ?>>Female</option>
                  </select>
              </div>
              <div class="grid md:grid-cols-4 gap-4">
                <select name="nationality" class="border border-gray-300 rounded px-3 py-2" required>
                  <option value="">-- Select Nationality --</option>
                  <option value="Filipino" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'Filipino') ? 'selected' : ''; ?>>Filipino</option>
                  <option value="American" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'American') ? 'selected' : ''; ?>>American</option>
                  <option value="Chinese" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'Chinese') ? 'selected' : ''; ?>>Chinese</option>
                  <option value="Japanese" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'Japanese') ? 'selected' : ''; ?>>Japanese</option>
                  <option value="Korean" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'Korean') ? 'selected' : ''; ?>>Korean</option>
                  <option value="Indian" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'Indian') ? 'selected' : ''; ?>>Indian</option>
                  <option value="Other" <?php echo (isset($_SESSION['reg_nationality']) && $_SESSION['reg_nationality'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
                              <input type="date" name="birthdate" class="border border-gray-300 rounded px-3 py-2" placeholder="Birthdate" value="<?php echo htmlspecialchars(getSessionValue('reg_birthdate')); ?>" required>
              <input type="text" name="birthplace" class="border border-gray-300 rounded px-3 py-2" placeholder="Place of Birth" value="<?php echo htmlspecialchars(getSessionValue('reg_birthplace')); ?>" required>
            </div>
            <input type="email" name="email" class="border border-gray-300 rounded px-3 py-2 mt-2 w-full" placeholder="Email Address" value="<?php echo htmlspecialchars(getSessionValue('reg_email')); ?>" required>
              <select name="religion" class="border border-gray-300 rounded px-3 py-2 mt-2 w-full" required>
                <option value="">-- Select Religion --</option>
                <option value="Roman Catholic" <?php echo (isset($_SESSION['reg_religion']) && $_SESSION['reg_religion'] == 'Roman Catholic') ? 'selected' : ''; ?>>Roman Catholic</option>
                <option value="Protestant" <?php echo (isset($_SESSION['reg_religion']) && $_SESSION['reg_religion'] == 'Protestant') ? 'selected' : ''; ?>>Protestant</option>
                <option value="Mormon" <?php echo (isset($_SESSION['reg_religion']) && $_SESSION['reg_religion'] == 'Mormon') ? 'selected' : ''; ?>>Mormon</option>
                <option value="Muslim" <?php echo (isset($_SESSION['reg_religion']) && $_SESSION['reg_religion'] == 'Muslim') ? 'selected' : ''; ?>>Muslim</option>
                <option value="Buddhist" <?php echo (isset($_SESSION['reg_religion']) && $_SESSION['reg_religion'] == 'Buddhist') ? 'selected' : ''; ?>>Buddhist</option>
                <option value="Other" <?php echo (isset($_SESSION['reg_religion']) && $_SESSION['reg_religion'] == 'Other') ? 'selected' : ''; ?>>Other</option>
              </select>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- Educational Information -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Educational Information</div>
              <div class="grid md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold mb-1">Primary School</label>
                  <select name="primary_school" class="border border-gray-300 rounded px-3 py-2 w-full" required>
                    <option value="">-- Select --</option>
                    <option value="Public School" <?php echo (isset($_SESSION['primary_school']) && $_SESSION['primary_school'] == 'Public School') ? 'selected' : ''; ?>>Public School</option>
                    <option value="Private School" <?php echo (isset($_SESSION['primary_school']) && $_SESSION['primary_school'] == 'Private School') ? 'selected' : ''; ?>>Private School</option>
                    <option value="Home School" <?php echo (isset($_SESSION['primary_school']) && $_SESSION['primary_school'] == 'Home School') ? 'selected' : ''; ?>>Home School</option>
                    <option value="Other" <?php echo (isset($_SESSION['primary_school']) && $_SESSION['primary_school'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-semibold mb-1">Year Graduated</label>
                  <input type="number" name="primary_year" class="border border-gray-300 rounded px-3 py-2 w-full" placeholder="Year Graduated" min="1900" max="2099" step="1" value="<?php echo htmlspecialchars($_SESSION['primary_year'] ?? ''); ?>" required>
                </div>
                <div>
                  <label class="block text-sm font-semibold mb-1">Secondary School</label>
                  <select name="secondary_school" class="border border-gray-300 rounded px-3 py-2 w-full" required>
                    <option value="">-- Select --</option>
                    <option value="Public High School" <?php echo (isset($_SESSION['secondary_school']) && $_SESSION['secondary_school'] == 'Public High School') ? 'selected' : ''; ?>>Public High School</option>
                    <option value="Private High School" <?php echo (isset($_SESSION['secondary_school']) && $_SESSION['secondary_school'] == 'Private High School') ? 'selected' : ''; ?>>Private High School</option>
                    <option value="Catholic School" <?php echo (isset($_SESSION['secondary_school']) && $_SESSION['secondary_school'] == 'Catholic School') ? 'selected' : ''; ?>>Catholic School</option>
                    <option value="Other" <?php echo (isset($_SESSION['secondary_school']) && $_SESSION['secondary_school'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-semibold mb-1">Year Graduated</label>
                  <input type="number" name="secondary_year" class="border border-gray-300 rounded px-3 py-2 w-full" placeholder="Year Graduated" min="1900" max="2099" step="1" value="<?php echo htmlspecialchars($_SESSION['secondary_year'] ?? ''); ?>" required>
                </div>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-4">
                <div>
                  <label class="block text-sm font-semibold mb-1">Tertiary School</label>
                  <select name="tertiary_school" class="border border-gray-300 rounded px-3 py-2 w-full">
                    <option value="">-- Select --</option>
                    <option value="Public College/University" <?php echo (isset($_SESSION['tertiary_school']) && $_SESSION['tertiary_school'] == 'Public College/University') ? 'selected' : ''; ?>>Public College/University</option>
                    <option value="Private College/University" <?php echo (isset($_SESSION['tertiary_school']) && $_SESSION['tertiary_school'] == 'Private College/University') ? 'selected' : ''; ?>>Private College/University</option>
                    <option value="Other" <?php echo (isset($_SESSION['tertiary_school']) && $_SESSION['tertiary_school'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-semibold mb-1">Year Graduated</label>
                  <input type="number" name="tertiary_year" class="border border-gray-300 rounded px-3 py-2 w-full" placeholder="Year Graduated" min="1900" max="2099" step="1" value="<?php echo htmlspecialchars($_SESSION['tertiary_year'] ?? ''); ?>">
                </div>
                <div>
                  <label class="block text-sm font-semibold mb-1">Course Graduated</label>
                  <input type="text" name="tertiary_course" class="border border-gray-300 rounded px-3 py-2 w-full" placeholder="Course Graduated" value="<?php echo htmlspecialchars($_SESSION['tertiary_course'] ?? ''); ?>">
                </div>
              </div>
              <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Educational Plan</label>
                <select name="educational_plan" class="border border-gray-300 rounded px-3 py-2 w-full">
                  <option value="">-- Select --</option>
                  <option value="Academic eXentials" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Academic eXentials') ? 'selected' : ''; ?>>Academic eXentials</option>
                  <option value="Academix" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Academix') ? 'selected' : ''; ?>>Academix</option>
                  <option value="AXA" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'AXA') ? 'selected' : ''; ?>>AXA</option>
                  <option value="BDO Life" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'BDO Life') ? 'selected' : ''; ?>>BDO Life</option>
                  <option value="CAP Pension Plan" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'CAP Pension Plan') ? 'selected' : ''; ?>>CAP Pension Plan</option>
                  <option value="Insular Life" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Insular Life') ? 'selected' : ''; ?>>Insular Life</option>
                  <option value="Manulife Education Plan" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Manulife Education Plan') ? 'selected' : ''; ?>>Manulife Education Plan</option>
                  <option value="Pru Life UK" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Pru Life UK') ? 'selected' : ''; ?>>Pru Life UK</option>
                  <option value="SSS Educational Assistance" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'SSS Educational Assistance') ? 'selected' : ''; ?>>SSS Educational Assistance</option>
                  <option value="Sun Life Education Plan" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Sun Life Education Plan') ? 'selected' : ''; ?>>Sun Life Education Plan</option>
                  <option value="Other" <?php echo (isset($_SESSION['educational_plan']) && $_SESSION['educational_plan'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Academic Achievement</label>
                <select name="academic_achievement" class="border border-gray-300 rounded px-3 py-2 w-full">
                  <option value="">-- Select --</option>
                  <option value="Honorable Mention" <?php echo (isset($_SESSION['academic_achievement']) && $_SESSION['academic_achievement'] == 'Honorable Mention') ? 'selected' : ''; ?>>Honorable Mention</option>
                  <option value="Salutatorian" <?php echo (isset($_SESSION['academic_achievement']) && $_SESSION['academic_achievement'] == 'Salutatorian') ? 'selected' : ''; ?>>Salutatorian</option>
                  <option value="Valedictorian" <?php echo (isset($_SESSION['academic_achievement']) && $_SESSION['academic_achievement'] == 'Valedictorian') ? 'selected' : ''; ?>>Valedictorian</option>
                </select>
              </div>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- Other Information -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Other Information</div>
              <div class="grid md:grid-cols-1 gap-4 p-4 bg-gray-50 rounded-lg border border-blue-100">
                <div class="flex items-center gap-2">
                  <input type="checkbox" name="is_transferee" id="transfereeCheckbox" class="form-checkbox h-5 w-5" <?php echo (isset($_SESSION['is_transferee']) && $_SESSION['is_transferee'] == 'on') ? 'checked' : ''; ?>>
                  <label for="transfereeCheckbox" class="text-sm font-semibold">Transferee?</label>
                </div>
              </div>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- Work Information -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Work Information</div>
              <div class="grid md:grid-cols-2 gap-4" id="work-info-section">
                <div class="flex items-center gap-2 mt-6 col-span-2">
                  <input type="checkbox" name="is_working" id="workingCheckbox" class="form-checkbox h-5 w-5 align-middle" <?php echo (isset($_SESSION['is_working']) && $_SESSION['is_working'] == 'on') ? 'checked' : ''; ?>>
                  <span class="text-sm font-semibold mr-2">Working?</span>
                  <label class="block text-sm font-semibold mb-1 mr-5">Work Position</label>
                  <input type="text" name="work_position" id="workPosition" class="border border-gray-300 rounded px-3 py-2 flex-1 min-w-0" placeholder="Work Position" value="<?php echo htmlspecialchars($_SESSION['work_position'] ?? ''); ?>">
                </div>
                <div class="flex items-center gap-2 mt-6 col-span-2">
                  <input type="checkbox" name="work_shifts" id="workShiftsCheckbox" class="form-checkbox h-5 w-5 align-middle" <?php echo (isset($_SESSION['work_shifts']) && $_SESSION['work_shifts'] == 'on') ? 'checked' : ''; ?>>
                  <span class="text-sm font-semibold mr-2">Work in Shifts?</span>
                  <label class="block text-sm font-semibold mb-1 mr-5">Employer</label>
                  <input type="text" name="employer" id="employerField" class="border border-gray-300 rounded px-3 py-2 flex-1 min-w-0" placeholder="Employer" value="<?php echo htmlspecialchars($_SESSION['employer'] ?? ''); ?>">
                </div>
              </div>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- Family Connected to NCST -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Family Connected to NCST</div>
              <div class="grid md:grid-cols-2 gap-4">
                <div class="flex items-center gap-2">
                  <input type="checkbox" name="is_ncst_student" id="ncstStudentCheckbox" class="form-checkbox h-5 w-5" <?php echo (isset($_SESSION['is_ncst_student']) && $_SESSION['is_ncst_student'] == 'on') ? 'checked' : ''; ?>>
                  <span class="text-sm font-semibold">Do you have siblings who are NCST students?</span>
                </div>
                <input type="number" name="siblings" id="siblingsInput" class="border border-gray-300 rounded px-3 py-2" placeholder="Number of Siblings" value="<?php echo htmlspecialchars($_SESSION['siblings'] ?? ''); ?>" min="0" max="99" pattern="[0-9]*" title="Please enter a number only">
                <div class="flex items-center gap-2">
                  <input type="checkbox" name="is_ncst_employee" id="ncstEmployeeCheckbox" class="form-checkbox h-5 w-5" <?php echo (isset($_SESSION['is_ncst_employee']) && $_SESSION['is_ncst_employee'] == 'on') ? 'checked' : ''; ?>>
                  <span class="text-sm font-semibold">Do you have parents/relatives working at NCST?</span>
                </div>
                <input type="text" name="relationship" id="relationshipInput" class="border border-gray-300 rounded px-3 py-2" placeholder="Relationship" value="<?php echo htmlspecialchars($_SESSION['relationship'] ?? ''); ?>">
              </div>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- Parent/Guardian Information -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Parent/Guardian Information</div>
              <div class="mb-4">
                <div class="flex justify-between items-center mb-2">
                  <div class="font-semibold text-blue-800">Father Information</div>
                  <div class="flex items-center gap-2">
                    <input type="checkbox" name="father_deceased" id="fatherDeceased" class="form-checkbox h-5 w-5" <?php echo (isset($_SESSION['father_deceased']) && $_SESSION['father_deceased'] == 'on') ? 'checked' : ''; ?>>
                    <span class="text-sm font-semibold">Deceased?</span>
                  </div>
                </div>
                <div class="grid md:grid-cols-3 gap-4 mb-2">
                  <input type="text" name="father_family_name" id="fatherFamilyName" class="border border-gray-300 rounded px-3 py-2" placeholder="Family Name" value="<?php echo htmlspecialchars($_SESSION['father_family_name'] ?? ''); ?>" required>
                  <input type="text" name="father_given_name" id="fatherGivenName" class="border border-gray-300 rounded px-3 py-2" placeholder="Given Name" value="<?php echo htmlspecialchars($_SESSION['father_given_name'] ?? ''); ?>" required>
                  <input type="text" name="father_middle_name" id="fatherMiddleName" class="border border-gray-300 rounded px-3 py-2" placeholder="Middle Name" value="<?php echo htmlspecialchars($_SESSION['father_middle_name'] ?? ''); ?>">
                </div>
                <input type="text" name="father_address" id="fatherAddress" class="border border-gray-300 rounded px-3 py-2 mb-2 w-full" placeholder="Father Complete Address" value="<?php echo htmlspecialchars($_SESSION['father_address'] ?? ''); ?>" required>
                <div class="grid md:grid-cols-3 gap-4">
                  <input type="tel" name="father_landline" id="fatherLandLine" class="border border-gray-300 rounded px-3 py-2" placeholder="Father Landline Number" value="<?php echo htmlspecialchars($_SESSION['father_landline'] ?? ''); ?>" pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                  <input type="tel" name="father_mobile_no" id="fatherMobileNo" class="border border-gray-300 rounded px-3 py-2" placeholder="Father Cellular Number" value="<?php echo htmlspecialchars($_SESSION['father_mobile_no'] ?? ''); ?>" required pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                  <input type="text" name="father_occupation" id="fatherOccupation" class="border border-gray-300 rounded px-3 py-2" placeholder="Father Occupation" value="<?php echo htmlspecialchars($_SESSION['father_occupation'] ?? ''); ?>" required>
                </div>
              </div>
              <div class="mb-4">
                <div class="flex justify-between items-center mb-2">
                  <div class="font-semibold text-blue-800">Mother Information</div>
                  <div class="flex items-center gap-2">
                    <input type="checkbox" name="mother_deceased" id="motherDeceased" class="form-checkbox h-5 w-5" <?php echo (isset($_SESSION['mother_deceased']) && $_SESSION['mother_deceased'] == 'on') ? 'checked' : ''; ?>>
                    <span class="text-sm font-semibold">Deceased?</span>
                  </div>
                </div>
                <div class="grid md:grid-cols-3 gap-4 mb-2">
                  <input type="text" name="mother_family_name" id="motherFamilyName" class="border border-gray-300 rounded px-3 py-2" placeholder="Family Name" value="<?php echo htmlspecialchars($_SESSION['mother_family_name'] ?? ''); ?>" required>
                  <input type="text" name="mother_given_name" id="motherGivenName" class="border border-gray-300 rounded px-3 py-2" placeholder="Given Name" value="<?php echo htmlspecialchars($_SESSION['mother_given_name'] ?? ''); ?>" required>
                  <input type="text" name="mother_middle_name" id="motherMiddleName" class="border border-gray-300 rounded px-3 py-2" placeholder="Middle Name" value="<?php echo htmlspecialchars($_SESSION['mother_middle_name'] ?? ''); ?>">
                </div>
                <div class="grid md:grid-cols-2 gap-4 mb-2">
                  <input type="text" name="mother_maiden_family_name" id="motherMaidenFamilyName" class="border border-gray-300 rounded px-3 py-2" placeholder="Maiden Family Name" value="<?php echo htmlspecialchars($_SESSION['mother_maiden_family_name'] ?? ''); ?>" required>
                  <input type="text" name="mother_maiden_middle_name" id="motherMaidenMiddleName" class="border border-gray-300 rounded px-3 py-2" placeholder="Maiden Middle Name" value="<?php echo htmlspecialchars($_SESSION['mother_maiden_middle_name'] ?? ''); ?>" required>
                </div>
                <input type="text" name="mother_address" id="motherAddress" class="border border-gray-300 rounded px-3 py-2 mb-2 w-full" placeholder="Mother Complete Address" value="<?php echo htmlspecialchars($_SESSION['mother_address'] ?? ''); ?>" required>
                <div class="grid md:grid-cols-3 gap-4">
                  <input type="tel" name="mother_landline" id="motherLandLine" class="border border-gray-300 rounded px-3 py-2" placeholder="Mother Landline Number" value="<?php echo htmlspecialchars($_SESSION['mother_landline'] ?? ''); ?>" pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                  <input type="tel" name="mother_mobile_no" id="motherMobileNo" class="border border-gray-300 rounded px-3 py-2" placeholder="Mother Cellular Number" value="<?php echo htmlspecialchars($_SESSION['mother_mobile_no'] ?? ''); ?>" required pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                  <input type="text" name="mother_occupation" id="motherOccupation" class="border border-gray-300 rounded px-3 py-2" placeholder="Mother Occupation" value="<?php echo htmlspecialchars($_SESSION['mother_occupation'] ?? ''); ?>" required>
                </div>
              </div>
              <div class="mb-2 font-semibold text-blue-800">Guardian Information</div>
              <div class="grid md:grid-cols-3 gap-4 mb-2">
                <input type="text" name="guardian_family_name" class="border border-gray-300 rounded px-3 py-2" placeholder="Family Name" value="<?php echo htmlspecialchars($_SESSION['guardian_family_name'] ?? ''); ?>" required>
                <input type="text" name="guardian_given_name" class="border border-gray-300 rounded px-3 py-2" placeholder="Given Name" value="<?php echo htmlspecialchars($_SESSION['guardian_given_name'] ?? ''); ?>" required>
                <input type="text" name="guardian_middle_name" class="border border-gray-300 rounded px-3 py-2" placeholder="Middle Name" value="<?php echo htmlspecialchars($_SESSION['guardian_middle_name'] ?? ''); ?>">
              </div>
              <input type="text" name="guardian_address" class="border border-gray-300 rounded px-3 py-2 mb-2 w-full" placeholder="Guardian Complete Address" value="<?php echo htmlspecialchars($_SESSION['guardian_address'] ?? ''); ?>" required>
              <div class="grid md:grid-cols-4 gap-4">
                <input type="tel" name="guardian_landline" class="border border-gray-300 rounded px-3 py-2" placeholder="Guardian Landline Number" value="<?php echo htmlspecialchars($_SESSION['guardian_landline'] ?? ''); ?>" pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                <input type="tel" name="guardian_mobile_no" class="border border-gray-300 rounded px-3 py-2" placeholder="Guardian Cellular Number" value="<?php echo htmlspecialchars($_SESSION['guardian_mobile_no'] ?? ''); ?>" required pattern="[0-9()+\-\s]*" title="Only numbers and symbols (+, -, (, ), space) are allowed">
                <input type="text" name="guardian_occupation" class="border border-gray-300 rounded px-3 py-2" placeholder="Guardian Occupation" value="<?php echo htmlspecialchars($_SESSION['guardian_occupation'] ?? ''); ?>" required>
                <input type="text" name="guardian_relationship" class="border border-gray-300 rounded px-3 py-2" placeholder="Guardian Relationship" value="<?php echo htmlspecialchars($_SESSION['guardian_relationship'] ?? ''); ?>" required>
              </div>
            </div>
            <div class="border-t border-blue-200 my-6"></div>
            <!-- How did Student come to know about NCST? -->
            <div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">How did Student come to know about NCST?</div>
              <label class="block text-sm font-semibold mb-1">How did Student come to know about NCST?</label>
              <select name="source" class="w-72 border border-gray-300 rounded px-3 py-2 h-10 align-middle" required>
                <option value="" <?php echo (!isset($_SESSION['source']) || $_SESSION['source'] == '') ? 'selected' : ''; ?>>-- Select --</option>
                <option value="CareerTalk" <?php echo (isset($_SESSION['source']) && $_SESSION['source'] == 'CareerTalk') ? 'selected' : ''; ?>>CareerTalk</option>
                <option value="Posters" <?php echo (isset($_SESSION['source']) && $_SESSION['source'] == 'Posters') ? 'selected' : ''; ?>>Posters</option>
                <option value="Leaflets" <?php echo (isset($_SESSION['source']) && $_SESSION['source'] == 'Leaflets') ? 'selected' : ''; ?>>Leaflets</option>
                <option value="Friends/Relatives" <?php echo (isset($_SESSION['source']) && $_SESSION['source'] == 'Friends/Relatives') ? 'selected' : ''; ?>>Friends/Relatives</option>
                <option value="Billboards/Streamers" <?php echo (isset($_SESSION['source']) && $_SESSION['source'] == 'Billboards/Streamers') ? 'selected' : ''; ?>>Billboards/Streamers</option>
                <option value="Others" <?php echo (isset($_SESSION['source']) && $_SESSION['source'] == 'Others') ? 'selected' : ''; ?>>Others</option>
              </select>
            </div>
            <div class="flex justify-end mt-8">
              <button type="submit" class="bg-gradient-to-r from-blue-700 to-blue-900 text-white px-8 py-2 rounded-lg font-bold shadow hover:from-blue-800 hover:to-blue-900 transition">Submit</button>
            </div>
          </form>
        </div>
      </section>

      <!-- Validation Form Section -->
      <section id="validation" class="mt-12 hidden">
        <div class="bg-white/90 rounded-2xl shadow-2xl p-8 border-t-8 border-blue-700 mb-8">
          <h2 class="text-2xl font-bold text-blue-900 mb-6">Validation</h2>
          <div class="mb-8">
            <!-- Validation Step: Add improved design to all sections -->
            <div class="mb-8">
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Desired Course</div>
              <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-blue-100">
                <span class="font-semibold">Desired Course:</span> <?php echo htmlspecialchars($_SESSION['reg_desired_course'] ?? ''); ?>
              </div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Personal Information</div>
              <div class="grid md:grid-cols-4 gap-4 mb-6 p-4 bg-gray-50 rounded-lg border border-blue-100">
                <div><span class="font-semibold">Last Name:</span> <?php echo htmlspecialchars($_SESSION['reg_last_name'] ?? ''); ?></div>
                <div><span class="font-semibold">First Name:</span> <?php echo htmlspecialchars($_SESSION['reg_first_name'] ?? ''); ?></div>
                <div><span class="font-semibold">Middle Name:</span> <?php echo htmlspecialchars($_SESSION['reg_middle_name'] ?? ''); ?></div>
                <div><span class="font-semibold">Suffix:</span> <?php echo htmlspecialchars($_SESSION['reg_suffix'] ?? ''); ?></div>
                <div class="md:col-span-3"><span class="font-semibold">Complete Address:</span> <?php echo htmlspecialchars($_SESSION['reg_address'] ?? ''); ?></div>
                <div><span class="font-semibold">Zip Code:</span> <?php echo htmlspecialchars($_SESSION['reg_zip'] ?? ''); ?></div>
                <div><span class="font-semibold">Region:</span> <?php echo htmlspecialchars($_SESSION['reg_region'] ?? ''); ?></div>
                <div><span class="font-semibold">Province:</span> <?php echo htmlspecialchars($_SESSION['reg_province'] ?? ''); ?></div>
                <div><span class="font-semibold">City:</span> <?php echo htmlspecialchars($_SESSION['reg_city'] ?? ''); ?></div>
                <div><span class="font-semibold">Barangay:</span> <?php echo htmlspecialchars($_SESSION['reg_barangay'] ?? ''); ?></div>
                <div><span class="font-semibold">Landline Number:</span> <?php echo htmlspecialchars($_SESSION['reg_landline'] ?? ''); ?></div>
                <div><span class="font-semibold">Cellphone Number:</span> <?php echo htmlspecialchars($_SESSION['reg_cellphone'] ?? ''); ?></div>
                <div><span class="font-semibold">Gender:</span> <?php echo htmlspecialchars($_SESSION['reg_gender'] ?? ''); ?></div>
                <div><span class="font-semibold">Civil Status:</span> <?php echo htmlspecialchars($_SESSION['reg_civil_status'] ?? ''); ?></div>
                <div><span class="font-semibold">Nationality:</span> <?php echo htmlspecialchars($_SESSION['reg_nationality'] ?? ''); ?></div>
                <div><span class="font-semibold">Date of Birth:</span> <?php echo htmlspecialchars($_SESSION['reg_birthdate'] ?? ''); ?></div>
                <div><span class="font-semibold">Place of Birth:</span> <?php echo htmlspecialchars($_SESSION['reg_birthplace'] ?? ''); ?></div>
                <div><span class="font-semibold">Email Address:</span> <?php echo htmlspecialchars($_SESSION['reg_email'] ?? ''); ?></div>
                <div><span class="font-semibold">Religion:</span> <?php echo htmlspecialchars($_SESSION['reg_religion'] ?? ''); ?></div>
              </div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Work Information</div>
              <div class="grid md:grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-lg border border-blue-100">
                <div><span class="font-semibold">Working?:</span> <?php echo isset($_SESSION['is_working']) ? (($_SESSION['is_working'] == 'on') ? 'Yes' : 'No') : 'No'; ?></div>
                <div><span class="font-semibold">Work Position:</span> <?php echo htmlspecialchars($_SESSION['work_position'] ?? ''); ?></div>
                <div><span class="font-semibold">Work in Shifts?:</span> <?php echo isset($_SESSION['work_shifts']) ? (($_SESSION['work_shifts'] == 'on') ? 'Yes' : 'No') : 'No'; ?></div>
                <div><span class="font-semibold">Employer:</span> <?php echo htmlspecialchars($_SESSION['employer'] ?? ''); ?></div>
              </div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Family Connected to NCST</div>
              <div class="grid md:grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-lg border border-blue-100">
                <div><span class="font-semibold">NCST Student?:</span> <?php echo isset($_SESSION['is_ncst_student']) ? (($_SESSION['is_ncst_student'] == 'on') ? 'Yes' : 'No') : 'No'; ?></div>
                <div><span class="font-semibold">Number of Siblings:</span> <?php echo htmlspecialchars($_SESSION['siblings'] ?? ''); ?></div>
                <div><span class="font-semibold">NCST Employee?:</span> <?php echo isset($_SESSION['is_ncst_employee']) ? (($_SESSION['is_ncst_employee'] == 'on') ? 'Yes' : 'No') : 'No'; ?></div>
                <div><span class="font-semibold">Relationship:</span> <?php echo htmlspecialchars($_SESSION['relationship'] ?? ''); ?></div>
              </div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Educational Information</div>
              <div class="grid md:grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-lg border border-blue-100">
                <div><span class="font-semibold">Primary School:</span> <?php echo htmlspecialchars($_SESSION['primary_school'] ?? ''); ?></div>
                <div><span class="font-semibold">Year Graduated:</span> <?php echo htmlspecialchars($_SESSION['primary_year'] ?? ''); ?></div>
                <div><span class="font-semibold">Secondary School:</span> <?php echo htmlspecialchars($_SESSION['secondary_school'] ?? ''); ?></div>
                <div><span class="font-semibold">Year Graduated:</span> <?php echo htmlspecialchars($_SESSION['secondary_year'] ?? ''); ?></div>
                <div><span class="font-semibold">Tertiary School:</span> <?php echo htmlspecialchars($_SESSION['tertiary_school'] ?? ''); ?></div>
                <div><span class="font-semibold">Year Graduated:</span> <?php echo htmlspecialchars($_SESSION['tertiary_year'] ?? ''); ?></div>
                <div class="md:col-span-2"><span class="font-semibold">Course Graduated:</span> <?php echo htmlspecialchars($_SESSION['tertiary_course'] ?? ''); ?></div>
                <div><span class="font-semibold">Educational Plan:</span> <?php echo htmlspecialchars($_SESSION['educational_plan'] ?? ''); ?></div>
                <div><span class="font-semibold">Academic Achievement:</span> <?php echo htmlspecialchars($_SESSION['academic_achievement'] ?? ''); ?></div>
              </div>
              <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Parent/Guardian Information</div>
              <div class="mb-4">
                <div class="mb-2 font-semibold text-blue-800 text-lg">Father Information</div>
                <div class="grid md:grid-cols-2 gap-4 mb-2 p-4 bg-gray-50 rounded-lg border border-blue-100">
                  <div><span class="font-semibold">Family Name:</span> <?php echo htmlspecialchars($_SESSION['father_family_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Given Name:</span> <?php echo htmlspecialchars($_SESSION['father_given_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Middle Name:</span> <?php echo htmlspecialchars($_SESSION['father_middle_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Deceased?:</span> <?php echo isset($_SESSION['father_deceased']) ? (($_SESSION['father_deceased'] == 'on') ? 'Yes' : 'No') : 'No'; ?></div>
                  <div><span class="font-semibold">Landline Number:</span> <?php echo htmlspecialchars($_SESSION['father_landline'] ?? ''); ?></div>
                  <div><span class="font-semibold">Cellular Number:</span> <?php echo htmlspecialchars($_SESSION['father_mobile_no'] ?? ''); ?></div>
                  <div><span class="font-semibold">Occupation:</span> <?php echo htmlspecialchars($_SESSION['father_occupation'] ?? ''); ?></div>
                  <div class="md:col-span-2"><span class="font-semibold">Complete Address:</span> <?php echo htmlspecialchars($_SESSION['father_address'] ?? ''); ?></div>
                </div>
              </div>
              <div class="mb-4">
                <div class="mb-2 font-semibold text-blue-800 text-lg">Mother Information</div>
                <div class="grid md:grid-cols-2 gap-4 mb-2 p-4 bg-gray-50 rounded-lg border border-blue-100">
                  <div><span class="font-semibold">Family Name:</span> <?php echo htmlspecialchars($_SESSION['mother_family_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Given Name:</span> <?php echo htmlspecialchars($_SESSION['mother_given_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Middle Name:</span> <?php echo htmlspecialchars($_SESSION['mother_middle_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Deceased?:</span> <?php echo isset($_SESSION['mother_deceased']) ? (($_SESSION['mother_deceased'] == 'on') ? 'Yes' : 'No') : 'No'; ?></div>
                  <div><span class="font-semibold">Maiden Family Name:</span> <?php echo htmlspecialchars($_SESSION['mother_maiden_family_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Maiden Middle Name:</span> <?php echo htmlspecialchars($_SESSION['mother_maiden_middle_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Landline Number:</span> <?php echo htmlspecialchars($_SESSION['mother_landline'] ?? ''); ?></div>
                  <div><span class="font-semibold">Cellular Number:</span> <?php echo htmlspecialchars($_SESSION['mother_mobile_no'] ?? ''); ?></div>
                  <div><span class="font-semibold">Occupation:</span> <?php echo htmlspecialchars($_SESSION['mother_occupation'] ?? ''); ?></div>
                  <div class="md:col-span-2"><span class="font-semibold">Complete Address:</span> <?php echo htmlspecialchars($_SESSION['mother_address'] ?? ''); ?></div>
                </div>
              </div>
              <div class="mb-4">
                <div class="mb-2 font-semibold text-blue-800 text-lg">Guardian Information</div>
                <div class="grid md:grid-cols-2 gap-4 mb-2 p-4 bg-gray-50 rounded-lg border border-blue-100">
                  <div><span class="font-semibold">Family Name:</span> <?php echo htmlspecialchars($_SESSION['guardian_family_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Given Name:</span> <?php echo htmlspecialchars($_SESSION['guardian_given_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Middle Name:</span> <?php echo htmlspecialchars($_SESSION['guardian_middle_name'] ?? ''); ?></div>
                  <div><span class="font-semibold">Landline Number:</span> <?php echo htmlspecialchars($_SESSION['guardian_landline'] ?? ''); ?></div>
                  <div><span class="font-semibold">Cellular Number:</span> <?php echo htmlspecialchars($_SESSION['guardian_mobile_no'] ?? ''); ?></div>
                  <div><span class="font-semibold">Occupation:</span> <?php echo htmlspecialchars($_SESSION['guardian_occupation'] ?? ''); ?></div>
                  <div><span class="font-semibold">Relationship:</span> <?php echo htmlspecialchars($_SESSION['guardian_relationship'] ?? ''); ?></div>
                  <div class="md:col-span-2"><span class="font-semibold">Complete Address:</span> <?php echo htmlspecialchars($_SESSION['guardian_address'] ?? ''); ?></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Declaration section remains as is below -->
          <div class="mb-8">
            <div class="bg-cyan-600 text-white font-bold px-3 py-1 rounded mb-4 w-max">Declaration</div>
            <form method="POST">
              <input type="hidden" name="step" value="proceed_to_approval">
              <div class="p-4 bg-gray-50 rounded-lg border border-blue-100">
                <div class="flex items-start gap-3 mb-2">
                  <input type="checkbox" class="mt-1 h-4 w-4" required>
                  <div>
                    <p class="text-sm text-gray-700">I hereby declare that all the information provided in this application is true and correct to the best of my knowledge.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 mb-2">
                  <input type="checkbox" class="mt-1 h-4 w-4" required>
                  <div>
                    <p class="text-sm text-gray-700">I understand that any false statement or misrepresentation may result in the rejection of my application or dismissal if discovered after admission.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <input type="checkbox" class="mt-1 h-4 w-4" required>
                  <div>
                    <p class="text-sm text-gray-700">I agree to comply with all the rules and regulations of NCST and understand that my enrollment is subject to the approval of the administration.</p>
                  </div>
                </div>
              </div>
              <div class="flex justify-between mt-8 mb-4 gap-4">
                <button type="button" onclick="goBackToRegistration()" class="bg-gray-600 text-white px-6 py-2 rounded-lg font-bold shadow hover:bg-gray-700 transition">Back to Registration</button>
                <button type="submit" class="bg-blue-700 text-white px-8 py-2 rounded-lg font-bold shadow hover:bg-blue-800 transition">Submit Application</button>
              </div>
            </form>
          </div>
        </div>
      </section>



      <!-- Pending Approval Section -->
      <section id="pending-approval" class="mt-12 hidden">
        <div class="bg-white/90 rounded-2xl shadow-2xl p-8 border-t-8 border-blue-700 mb-8">
          <div class="text-center mb-8">
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h2 class="text-3xl font-bold text-blue-900 mb-2">Application Pending Approval</h2>
            <p class="text-gray-600">Your application has been submitted and is currently under review.</p>
          </div>

          <!-- Application Status (dynamic) -->
          <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8" id="application-status-box">
            <h3 class="text-xl font-bold text-blue-900 mb-4">Enrollment Status</h3>
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Enrollee Name:</span>
                  <span class="text-blue-900 font-bold" id="enrollee-name">Loading...</span>
                </div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Status:</span>
                  <span id="app-status" class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">Loading...</span>
                </div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Submitted Date:</span>
                  <span class="text-gray-600" id="app-date">Loading...</span>
                </div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Course Enrolled:</span>
                  <span class="text-blue-900 font-semibold" id="app-course">Loading...</span>
                </div>
              </div>
              <div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Enrollee Type:</span>
                  <span class="text-blue-900 font-semibold" id="app-enrollee-type">Loading...</span>
                </div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Email:</span>
                  <span class="text-gray-600" id="app-email">Loading...</span>
                </div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Last Updated:</span>
                  <span class="text-gray-600" id="app-updated">Loading...</span>
                </div>
                <div class="flex items-center justify-between mb-2">
                  <span class="font-semibold text-gray-700">Document Status:</span>
                  <span id="doc-verification-status" class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">Pending</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Review Timeline -->
          <div class="mb-8">
            <h3 class="text-xl font-bold text-blue-900 mb-4">Review Timeline</h3>
            <div class="space-y-4">
              <?php
              // Get application status from database
              require_once '../db/connection.php';
              $user_id = $_SESSION['admission_user_id'] ?? 0;
              
              $application_status = 'pending';
              
              if ($user_id > 0) {
                  // Get application status
                  $stmt = $conn->prepare("SELECT status FROM admission_users WHERE id = ?");
                  $stmt->bind_param("i", $user_id);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  if ($row = $result->fetch_assoc()) {
                      $application_status = $row['status'];
                  }
              }
              
              // Application Submitted - Always completed
              $submitted_completed = true;
              $submitted_icon = 'bg-green-500';
              $submitted_text_color = 'text-gray-900';
              $submitted_desc_color = 'text-gray-600';
              $submitted_status = date('M d, Y');
              ?>
              <div class="flex items-center">
                <div class="w-8 h-8 <?php echo $submitted_icon; ?> rounded-full flex items-center justify-center mr-4">
                  <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold <?php echo $submitted_text_color; ?>">Application Submitted</div>
                  <div class="text-sm <?php echo $submitted_desc_color; ?>">Your application has been successfully submitted</div>
                </div>
                <div class="text-sm text-gray-500"><?php echo $submitted_status; ?></div>
              </div>

              <?php
              // Under Review - Show yellow clock (in progress) for pending status, green check when approved/rejected
              $under_review_completed = $application_status === 'approved' || $application_status === 'rejected';
              $under_review_icon = $under_review_completed ? 'bg-green-500' : 'bg-yellow-500';
              $under_review_text_color = 'text-gray-900';
              $under_review_desc_color = 'text-gray-600';
              $under_review_status = $under_review_completed ? date('M d, Y') : 'In Progress';
              ?>
              <div class="flex items-center">
                <div class="w-8 h-8 <?php echo $under_review_icon; ?> rounded-full flex items-center justify-center mr-4">
                  <?php if ($under_review_completed): ?>
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  <?php else: ?>
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  <?php endif; ?>
                </div>
                <div class="flex-1">
                  <div class="font-semibold <?php echo $under_review_text_color; ?>">Under Review</div>
                  <div class="text-sm <?php echo $under_review_desc_color; ?>">Application is being reviewed by the admissions committee</div>
                </div>
                <div class="text-sm text-gray-500"><?php echo $under_review_status; ?></div>
              </div>

              <?php
              // Decision Made - Show green check when approved/rejected, gray when pending
              $decision_completed = $application_status === 'approved' || $application_status === 'rejected';
              $decision_icon = $decision_completed ? 'bg-green-500' : 'bg-gray-200 border-2 border-gray-400';
              $decision_text_color = $decision_completed ? 'text-gray-900' : 'text-gray-600';
              $decision_desc_color = $decision_completed ? 'text-gray-600' : 'text-gray-500';
              $decision_status = $decision_completed ? date('M d, Y') : 'Pending';
              $decision_opacity = $decision_completed ? '' : 'opacity-50';
              ?>
              <div class="flex items-center <?php echo $decision_opacity; ?>">
                <div class="w-8 h-8 <?php echo $decision_icon; ?> rounded-full flex items-center justify-center mr-4">
                  <?php if ($decision_completed): ?>
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                  <?php else: ?>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2 2"/>
                    </svg>
                  <?php endif; ?>
                </div>
                <div class="flex-1">
                  <div class="font-semibold <?php echo $decision_text_color; ?>">Decision Made</div>
                  <div class="text-sm <?php echo $decision_desc_color; ?>">Admissions decision will be communicated</div>
                </div>
                <div class="text-sm text-gray-500"><?php echo $decision_status; ?></div>
              </div>
            </div>
          </div>

          <!-- Next Steps -->
          <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-green-900 mb-4">What Happens Next?</h3>
            <div class="space-y-3">
              <div class="flex items-start">
                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <span class="text-white text-xs font-bold">1</span>
                </div>
                <div>
                  <div class="font-semibold text-green-900">Submit Documents</div>
                  <div class="text-sm text-green-700">Visit the NCST Admissions Office to submit all required documents physically.</div>
                </div>
              </div>
              <div class="flex items-start">
                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <span class="text-white text-xs font-bold">2</span>
                </div>
                <div>
                  <div class="font-semibold text-green-900">Review Process</div>
                  <div class="text-sm text-green-700">Your application and documents will be reviewed by the admissions committee as soon as possible.</div>
                </div>
              </div>
              <div class="flex items-start">
                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <span class="text-white text-xs font-bold">3</span>
                </div>
                <div>
                  <div class="font-semibold text-green-900">Notification</div>
                  <div class="text-sm text-green-700">You will receive a notification in your admission account once all processes are completed.</div>
                </div>
              </div>
              <div class="flex items-start">
                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                  <span class="text-white text-xs font-bold">4</span>
                </div>
                <div>
                  <div class="font-semibold text-green-900">Enrollment Instructions</div>
                  <div class="text-sm text-green-700">If approved, you will receive detailed enrollment instructions and next steps.</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Contact Information -->
          <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Need Help?</h3>
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <h4 class="font-semibold text-gray-800 mb-2">Admissions Office</h4>
                <div class="space-y-1 text-sm text-gray-600">
                  <div>📞 (046) 416-6278</div>
                  <div>📧 admissions@ncst.edu.ph</div>
                  <div>🕒 Mon-Sat: 8:00 AM - 5:00 PM</div>
                </div>
              </div>
              <div>
                <h4 class="font-semibold text-gray-800 mb-2">Student Services</h4>
                <div class="space-y-1 text-sm text-gray-600">
                  <div>📞 (046) 416-6279</div>
                  <div>📧 studentservices@ncst.edu.ph</div>
                  <div>🕒 Mon-Fri: 8:00 AM - 5:00 PM</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center" id="pending-action-buttons">
            <!-- Removed Back to Home button -->
            <button type="button" onclick="checkStatus()" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold shadow hover:bg-blue-700 transition flex items-center gap-2">
              <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
              Check Status
            </button>
            <button type="button" onclick="window.open('../handlers/generate_application_status.php', '_blank')" class="bg-green-600 text-white px-6 py-3 rounded-lg font-bold shadow hover:bg-green-700 transition flex items-center gap-2">
              <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 4v12"/></svg>
              Download Application Status
            </button>
            <button type="button" onclick="window.print()" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold shadow hover:bg-blue-700 transition flex items-center gap-2">
              <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18h12a2 2 0 002-2v-5a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2zm0 0v2a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
              Print Application
            </button>
            <!-- Conditional buttons will be injected by JS -->
          </div>
        </div>
      </section>
    </main>
  </div>



  <script>
    function showSection(sectionId) {
      document.getElementById('college-req').classList.add('hidden');
      document.getElementById('college').classList.add('hidden');
      document.getElementById('validation').classList.add('hidden'); // Hide validation form
      document.getElementById('pending-approval').classList.add('hidden'); // Hide pending approval form
      document.getElementById(sectionId).classList.remove('hidden');
      document.getElementById(sectionId).scrollIntoView({
        behavior: 'smooth'
      });
      
      // Update navigation highlighting
      updateNavigationHighlight(sectionId);
      
      // Handle progress bar visibility
      const progressBar = document.getElementById('progress-bar');
      if (progressBar) {
        if (sectionId === 'college-req') {
          progressBar.classList.remove('show-progress');
        } else {
          progressBar.classList.add('show-progress');
        }
      }
      
      // Save the step to localStorage only for returning users
      <?php if ($has_database_record): ?>
      let step = 'college';
      if (sectionId === 'validation') step = 'validation';
      else if (sectionId === 'pending-approval') step = 'pending-approval';
      localStorage.setItem('enrollment_last_step', step);
      <?php endif; ?>
      updateProgressBar();
    }

    // Function to update navigation highlighting
    function updateNavigationHighlight(sectionId) {
      // Reset all navigation buttons
      const navRequirements = document.getElementById('nav-requirements');
      const navCollege = document.getElementById('nav-college');
      
      if (navRequirements) {
        navRequirements.classList.remove('bg-blue-800');
        navRequirements.classList.add('hover:bg-blue-800');
      }
      
      if (navCollege) {
        navCollege.classList.remove('bg-blue-800');
        navCollege.classList.add('hover:bg-blue-800');
      }
      
      // Highlight the active section
      if (sectionId === 'college-req' && navRequirements) {
        navRequirements.classList.add('bg-blue-800');
        navRequirements.classList.remove('hover:bg-blue-800');
      } else if (sectionId === 'college' && navCollege) {
        navCollege.classList.add('bg-blue-800');
        navCollege.classList.remove('hover:bg-blue-800');
      }
      // Note: validation and pending-approval sections don't have navigation buttons
      // so they won't highlight any navigation items
    }

    // Function to go back to registration from validation step
    function goBackToRegistration() {
      // Update URL without page reload
      const url = new URL(window.location);
      url.searchParams.set('step', 'college');
      window.history.pushState({}, '', url);
      
      // Show the college registration form
      showSection('college');
      updateNavigationHighlight('college');
      
      // Update progress bar to step 1
      updateProgressBar();
      
      // Scroll to top of the form
      document.getElementById('college').scrollIntoView({ behavior: 'smooth' });
    }

    // Handle College Registration form submission
    document.addEventListener('DOMContentLoaded', function() {
      const collegeForm = document.querySelector('#college form');
      if (collegeForm) {
        collegeForm.addEventListener('submit', function(e) {
          e.preventDefault();
          
          // Enable all disabled fields before submission to ensure their values are sent
          const allInputs = collegeForm.querySelectorAll('input, select, textarea');
          allInputs.forEach(input => {
            if (input.disabled) {
              input.disabled = false;
            }
          });
          
          // Show success message
          Swal.fire({
            icon: 'success',
            title: 'Registration Submitted!',
            text: 'Your college registration has been submitted successfully. Please proceed to document validation.',
            confirmButtonText: 'Continue to Validation',
            allowOutsideClick: false
          }).then((result) => {
            if (result.isConfirmed) {
              // Submit the form normally (not via AJAX)
              collegeForm.submit();
            }
          });
        });
      }

      // Handle Validation form submission
      const validationForm = document.querySelector('#validation form');
      if (validationForm) {
        validationForm.addEventListener('submit', function(e) {
          e.preventDefault();
          Swal.fire({
            icon: 'success',
            title: 'Validation Complete!',
            text: 'Please proceed to upload your required documents.',
            confirmButtonText: 'Continue to Required Documents',
            allowOutsideClick: false
          }).then((result) => {
            if (result.isConfirmed) {
              validationForm.action = 'admission.php?step=documents';
              validationForm.submit();
            }
          });
        });
      }
    });

    // Function to check application status
    function checkStatus() {
      fetch('../handlers/get_application_status.php')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const app = data.application;
            
            if (app.status === 'approved') {
              // Show approval modal with credentials (using debug function to bypass already_shown flag)
              checkApprovalStatusWithDebug();
            } else {
              // Show regular status modal for other statuses
              let statusColor = '#facc15'; // yellow for pending
              let statusText = 'Pending Approval';
              let icon = 'info';
              let extraHtml = '';
              
              if (app.status === 'rejected') {
                statusColor = '#ef4444'; // red
                statusText = 'Rejected';
                icon = 'error';
                if (app.notification) {
                  try {
                    const note = JSON.parse(app.notification);
                    if (note && note.type === 'application_rejected' && note.reason) {
                      extraHtml = `<div class="mt-2 p-3 bg-red-50 border border-red-200 text-red-800 rounded">Reason: ${note.reason}</div>`;
                    }
                  } catch (e) {}
                }
              }
              
              const fullName = (app.first_name + ' ' + (app.middle_name ? app.middle_name + ' ' : '') + app.last_name + (app.suffix ? ' ' + app.suffix : '')).trim();
              Swal.fire({
                icon: icon,
                title: 'Enrollment Status',
                html: `
                  <div class="mb-2 text-lg font-semibold text-blue-900">${fullName}</div>
                  <div class="mb-2"><b>Course:</b> <span class="text-blue-800">${app.desired_course}</span></div>
                  <div class="mb-2"><b>Email:</b> <span class="text-blue-800">${app.email}</span></div>
                  <div class="mb-2"><b>Status:</b> <span style="background:${statusColor};color:#222;padding:2px 8px;border-radius:6px;font-weight:600;">${statusText}</span></div>
                  ${extraHtml}
                  <div class="mb-2"><b>Submitted:</b> ${new Date(app.created_at).toLocaleDateString()}</div>
                  <div class="mb-2"><b>Expected Review:</b> 3-5 Business Days</div>
                  <div class="text-sm text-gray-600 mt-2">Your enrollment is currently under review by the admissions committee.</div>
                `,
                confirmButtonText: 'OK',
                customClass: {
                  popup: 'rounded-xl'
                }
              });
            }
          } else {
            Swal.fire('Error', 'Could not fetch enrollment status.', 'error');
          }
        });
    }



    // Logout confirmation function
    function confirmLogout() {
      Swal.fire({
        title: 'Are you sure?',
        text: "You will be logged out and redirected to the home page.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, logout!',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          // Show loading animation
          Swal.fire({
            title: 'Logging out...',
            text: 'Please wait while we log you out.',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          // Redirect to home page after a short delay
          setTimeout(() => {
            window.location.href = '../index.php';
          }, 1000);
        }
      });
    }



    document.addEventListener('DOMContentLoaded', function() {
      const workingCheckbox = document.getElementById('workingCheckbox');
      const workPosition = document.getElementById('workPosition');
      const employerField = document.getElementById('employerField');
      const workShiftsCheckbox = document.getElementById('workShiftsCheckbox');

      function setWorkFieldsState() {
        const disabled = !workingCheckbox.checked;
        workPosition.disabled = disabled;
        employerField.disabled = disabled;
        workShiftsCheckbox.disabled = disabled;
        if (disabled) {
          workPosition.value = '';
          employerField.value = '';
          workShiftsCheckbox.checked = false;
        }
      }

      workingCheckbox.addEventListener('change', setWorkFieldsState);
      setWorkFieldsState(); // Set initial state

      // Family Connected to NCST logic
      const ncstStudentCheckbox = document.getElementById('ncstStudentCheckbox');
      const siblingsInput = document.getElementById('siblingsInput');
      const ncstEmployeeCheckbox = document.getElementById('ncstEmployeeCheckbox');
      const relationshipInput = document.getElementById('relationshipInput');

      function setFamilyFieldsState() {
        siblingsInput.disabled = !ncstStudentCheckbox.checked;
        if (!ncstStudentCheckbox.checked) siblingsInput.value = '';
        relationshipInput.disabled = !ncstEmployeeCheckbox.checked;
        if (!ncstEmployeeCheckbox.checked) relationshipInput.value = '';
      }

      ncstStudentCheckbox.addEventListener('change', setFamilyFieldsState);
      ncstEmployeeCheckbox.addEventListener('change', setFamilyFieldsState);
      setFamilyFieldsState(); // Set initial state

      // Parent/Guardian Information logic
      const fatherDeceased = document.getElementById('fatherDeceased');
      const fatherFields = [
        document.getElementById('fatherFamilyName'),
        document.getElementById('fatherGivenName'),
        document.getElementById('fatherMiddleName'),
        document.getElementById('fatherAddress'),
        document.getElementById('fatherLandLine'),
        document.getElementById('fatherMobileNo'),
        document.getElementById('fatherOccupation')
      ];

      function setFatherFieldsState() {
        const disabled = fatherDeceased.checked;
        fatherFields.forEach(f => {
          f.disabled = disabled;
          if (disabled) f.value = '';
        });
      }
      fatherDeceased.addEventListener('change', setFatherFieldsState);
      setFatherFieldsState();

      const motherDeceased = document.getElementById('motherDeceased');
      const motherFields = [
        document.getElementById('motherFamilyName'),
        document.getElementById('motherGivenName'),
        document.getElementById('motherMiddleName'),
        document.getElementById('motherMaidenFamilyName'),
        document.getElementById('motherMaidenMiddleName'),
        document.getElementById('motherAddress'),
        document.getElementById('motherLandLine'),
        document.getElementById('motherMobileNo'),
        document.getElementById('motherOccupation')
      ];

      function setMotherFieldsState() {
        const disabled = motherDeceased.checked;
        motherFields.forEach(f => {
          f.disabled = disabled;
          if (disabled) f.value = '';
        });
      }
      motherDeceased.addEventListener('change', setMotherFieldsState);
      setMotherFieldsState();

      // Tertiary School logic - enable/disable year and course fields based on school selection
      const tertiarySchoolSelect = document.querySelector('select[name="tertiary_school"]');
      const tertiaryYearInput = document.querySelector('input[name="tertiary_year"]');
      const tertiaryCourseInput = document.querySelector('input[name="tertiary_course"]');

      function setTertiaryFieldsState() {
        const hasSchoolSelected = tertiarySchoolSelect.value !== '';
        tertiaryYearInput.disabled = !hasSchoolSelected;
        tertiaryCourseInput.disabled = !hasSchoolSelected;
        
        if (!hasSchoolSelected) {
          tertiaryYearInput.value = '';
          tertiaryCourseInput.value = '';
        }
      }

      tertiarySchoolSelect.addEventListener('change', setTertiaryFieldsState);
      setTertiaryFieldsState(); // Set initial state
    });





    // Show the correct section based on the step query parameter or database-determined step
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      let step = urlParams.get('step');
      
      // If no URL step parameter, use the PHP-determined step
      if (!step) {
        step = '<?php echo $final_step; ?>';
        console.log('No URL step parameter, using PHP-determined step:', step);
      }
      
      console.log('Final step to show:', step);
      console.log('Current URL:', window.location.href);
      
      // For new users (no database record AND no session data), ALWAYS clear step parameter and show requirements
      <?php if (!$has_database_record && !$has_saved_data): ?>
      console.log('New user detected (no database record and no session data) - forcing requirements view');
      if (step) {
        console.log('Clearing step parameter for new user');
        const url = new URL(window.location);
        url.searchParams.delete('step');
        window.history.replaceState({}, '', url);
      }
      showSection('college-req');
      updateNavigationHighlight('college-req');
      // Hide progress bar for new users
      const progressBar = document.getElementById('progress-bar');
      if (progressBar) {
        progressBar.classList.remove('show-progress');
      }
      return;
      <?php endif; ?>
      
      // Special case: If user has session data but no database record (just submitted form), show validation
      <?php if (!$has_database_record && $has_saved_data): ?>
      console.log('User has session data but no database record (likely just submitted form) - showing validation');
      if (step === 'validation') {
        showSection('validation');
        updateNavigationHighlight('validation');
      } else {
        showSection('validation');
        updateNavigationHighlight('validation');
      }
      return;
      <?php endif; ?>
      
      // Special case: If user has only name data (from registration) but no other form data, show college form
      <?php if (!$has_database_record && !$has_saved_data && (isset($_SESSION['reg_last_name']) || isset($_SESSION['reg_first_name']))): ?>
      console.log('User has only name data from registration - showing college form');
      showSection('college');
      updateNavigationHighlight('college');
      return;
      <?php endif; ?>
      
      // For users with database records, redirect to their correct step if they're not already there
      <?php if ($has_database_record): ?>
      console.log('User has database record - checking if they need to be redirected');
      const currentUrl = window.location.href;
      const expectedStep = '<?php echo $user_current_step; ?>';
      
      if (!currentUrl.includes('step=' + expectedStep)) {
        console.log('Redirecting user to their correct step:', expectedStep);
        window.location.href = 'admission.php?step=' + expectedStep;
        return;
      }
      <?php endif; ?>
      
      // For returning users, handle step parameters normally
      if (step === 'pending-approval') {
        console.log('Showing pending-approval section');
        showSection('pending-approval');
        updateNavigationHighlight('pending-approval');
      } else if (step === 'validation') {
        console.log('Showing validation section');
        showSection('validation');
        updateNavigationHighlight('validation');
      } else if (step === 'college') {
        console.log('Showing college section');
        showSection('college');
        updateNavigationHighlight('college');
      } else {
        console.log('Showing default college-req section');
        showSection('college-req'); // default
        updateNavigationHighlight('college-req');
        // Ensure progress bar is hidden for requirements section
        const progressBar = document.getElementById('progress-bar');
        if (progressBar) {
          progressBar.classList.remove('show-progress');
        }
      }
    });

    // Pending Approval AJAX logic
    function fetchApplicationStatus() {
      fetch('../handlers/get_application_status.php')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const app = data.application;
            // Set Enrollee Name (Full Name)
            let fullName = app.first_name;
            if (app.middle_name && app.middle_name.trim() !== '') {
              fullName += ' ' + app.middle_name.trim();
            }
            fullName += ' ' + app.last_name;
            if (app.suffix && app.suffix.trim() !== '') {
              fullName += ' ' + app.suffix.trim();
            }
            document.getElementById('enrollee-name').textContent = fullName.trim();
            // Display enrollment status from database
            let displayStatus = app.enrollment_status || 'pending';
            
            document.getElementById('app-status').textContent = displayStatus.charAt(0).toUpperCase() + displayStatus.slice(1);
            document.getElementById('app-status').className =
              app.enrollment_status === 'approved' ? 'bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold' :
              app.enrollment_status === 'rejected' ? 'bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold' :
              'bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold';
            document.getElementById('app-date').textContent = new Date(app.created_at).toLocaleDateString();
            document.getElementById('app-course').textContent = app.desired_course;
            document.getElementById('app-email').textContent = app.email;
            document.getElementById('app-updated').textContent = new Date().toLocaleString();
            document.getElementById('app-enrollee-type').textContent = app.enrollee_type || 'Freshman';
            // Conditional actions: removed Contact Support and Edit Application buttons
          } else {
            console.error('Application status fetch error:', data.error);
            // Show error message in the status box
            document.getElementById('enrollee-name').textContent = 'Error loading data';
            document.getElementById('app-status').textContent = 'Error';
            document.getElementById('app-date').textContent = 'Error';
            document.getElementById('app-course').textContent = 'Error';
            document.getElementById('app-enrollee-type').textContent = 'Error';
            document.getElementById('app-email').textContent = 'Error';
            document.getElementById('app-updated').textContent = 'Error';
          }
        })
        .catch(error => {
          console.error('Application status fetch failed:', error);
          // Show error message in the status box
          document.getElementById('enrollee-name').textContent = 'Failed to load';
          document.getElementById('app-status').textContent = 'Error';
          document.getElementById('app-date').textContent = 'Error';
          document.getElementById('app-course').textContent = 'Error';
          document.getElementById('app-enrollee-type').textContent = 'Error';
          document.getElementById('app-email').textContent = 'Error';
          document.getElementById('app-updated').textContent = 'Error';
        });
    }

    // Function to fetch document status from treasury system
    function fetchDocumentStatus() {
      fetch('../handlers/get_document_status_treasury.php')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const verificationStatus = document.getElementById('doc-verification-status');
            if (verificationStatus) {
              const status = data.document_status;
              if (status === 'verified') {
                verificationStatus.textContent = 'Verified';
                verificationStatus.className = 'bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold';
              } else if (status === 'partially_verified') {
                verificationStatus.textContent = 'Partially Verified';
                verificationStatus.className = 'bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold';
              } else if (status === 'rejected') {
                verificationStatus.textContent = 'Rejected';
                verificationStatus.className = 'bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold';
              } else {
                verificationStatus.textContent = 'Pending';
                verificationStatus.className = 'bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold';
              }
            }
          } else {
            console.error('Document status fetch error:', data.error);
          }
        })
        .catch(error => {
          console.error('Document status fetch failed:', error);
        });
    }



    // Poll every 10 seconds
    setInterval(() => { 
      fetchApplicationStatus(); 
      fetchDocumentStatus(); 
    }, 10000);
    document.addEventListener('DOMContentLoaded', function() {
      fetchApplicationStatus();
      fetchDocumentStatus();
    });

    // Save the current step to localStorage on every page load only for returning users
    <?php if ($has_database_record): ?>
    (function() {
      const urlParams = new URLSearchParams(window.location.search);
      const step = urlParams.get('step') || 'college'; // default to registration
      localStorage.setItem('enrollment_last_step', step);
    })();
    <?php endif; ?>

    // Save all form data to localStorage on input/change
    function saveFormData() {
      const form = document.querySelector('#college form');
      if (!form) return;
      
      // Only save localStorage data if user has database record (returning user)
      <?php if ($has_database_record): ?>
      const data = {};
      Array.from(form.elements).forEach(el => {
        if (el.name) {
          if (el.type === 'checkbox' || el.type === 'radio') {
            data[el.name] = el.checked;
          } else {
            data[el.name] = el.value;
          }
        }
      });
      localStorage.setItem('enrollment_form_data', JSON.stringify(data));
      <?php else: ?>
      // Don't save localStorage data for new users
      <?php endif; ?>
    }
    function restoreFormData() {
      const form = document.querySelector('#college form');
      if (!form) return;
      
      // Only restore localStorage data if user has database record (returning user)
      <?php if ($has_database_record): ?>
      console.log('Restoring localStorage data for returning user');
      const data = JSON.parse(localStorage.getItem('enrollment_form_data') || '{}');
      Object.keys(data).forEach(name => {
        const el = form.elements[name];
        if (el) {
          if (el.type === 'checkbox' || el.type === 'radio') {
            el.checked = data[name];
          } else {
            el.value = data[name];
          }
        }
      });
      <?php else: ?>
      console.log('New user detected - clearing localStorage data');
      // Clear localStorage data for new users
      localStorage.removeItem('enrollment_form_data');
      localStorage.removeItem('enrollment_last_step');
      <?php endif; ?>
    }
    document.addEventListener('DOMContentLoaded', function() {
      restoreFormData();
      const form = document.querySelector('#college form');
      if (form) {
        form.addEventListener('input', saveFormData);
        form.addEventListener('change', saveFormData);
      }
    });

    function updateProgressBar() {
      // Determine the current step from localStorage or URL
      let step = localStorage.getItem('enrollment_last_step');
      if (!step) {
        const urlParams = new URLSearchParams(window.location.search);
        step = urlParams.get('step') || 'college';
      }
      
      // Hide progress bar for requirements tab (college-req)
      const progressBar = document.getElementById('progress-bar');
      if (progressBar) {
        if (step === 'college-req' || !step) {
          progressBar.style.display = 'none';
          return; // Don't update progress steps if bar is hidden
        } else {
          progressBar.style.display = 'flex';
        }
      }
      
      const stepMap = {
        'college': 1,
        'validation': 2,
        'pending-approval': 3
      };
      const currentStep = stepMap[step] || 1;
      // Update progress bar
      const steps = [1, 2, 3];
      steps.forEach(function(num) {
        const circle = document.getElementById('progress-step-' + num);
        const label = document.getElementById('progress-label-' + num);
        if (circle && label) {
          if (currentStep === num) {
            circle.className = 'w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-700 bg-blue-700 text-white font-bold';
            label.className = 'mt-2 text-white font-semibold';
          } else {
            circle.className = 'w-10 h-10 flex items-center justify-center rounded-full border-4 border-gray-400 bg-gray-600 text-white font-bold';
            label.className = 'mt-2 text-gray-300 font-semibold';
          }
        }
      });
    }
    // Call on load and after showSection
    updateProgressBar();
    // Patch showSection to also update progress bar
    const origShowSection = showSection;
    showSection = function(sectionId) {
      origShowSection(sectionId);
      updateProgressBar();
    };

    // Restore user's last step if returning user with database record
    <?php if ($should_restore_step && $has_database_record): ?>
    document.addEventListener('DOMContentLoaded', function() {
      const lastStep = '<?php echo $_SESSION[$user_step_key]; ?>';
      console.log('Restoring step for returning user with database record:', lastStep);
      if (lastStep && lastStep !== 'college') {
        showSection(lastStep);
        const url = new URL(window.location);
        url.searchParams.set('step', lastStep);
        window.history.replaceState({}, '', url);
        updateProgressBar();
      }
    });
    <?php else: ?>
    console.log('Step restoration disabled - should_restore_step: <?php echo $should_restore_step ? 'true' : 'false'; ?>, has_database_record: <?php echo $has_database_record ? 'true' : 'false'; ?>');
    <?php endif; ?>
    
    // TEMPORARILY DISABLE STEP RESTORATION FOR DEBUGGING
    // document.addEventListener('DOMContentLoaded', function() {
    //   console.log('Step restoration disabled for debugging');
    // });

    // Check if student has been approved and show credentials modal
    function checkApprovalStatus() {
        console.log('Checking approval status...');
        fetch('../handlers/check_approval_status.php')
            .then(res => res.json())
            .then(data => {
                console.log('Approval status response:', data);
                if (data.success && data.approved && data.student_id && data.default_password) {
                    // Determine the title and message based on whether documents were verified
                    let title = 'Congratulations!';
                    let subtitle = 'Welcome to NCST';
                    let description = 'Your application has been approved and your student account is ready!';
                    
                    if (data.documents_verified) {
                        title = 'Documents Verified!';
                        subtitle = 'Welcome to NCST';
                        description = 'Your documents have been verified and your student account has been created!';
                    }
                    
                    console.log('Showing modal with title:', title);
                    
                    // Show approval modal with credentials
                    Swal.fire({
                        title: '',
                        html: `
                            <div class="relative">
                                <!-- Success Animation Container -->
                                <div class="text-center mb-8">
                                    <div class="relative inline-block">
                                        <!-- Animated Success Circle -->
                                        <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center shadow-lg animate-pulse">
                                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <!-- Decorative Ring -->
                                        <div class="absolute inset-0 w-24 h-24 border-4 border-green-200 rounded-full animate-ping opacity-20"></div>
                                    </div>
                                </div>

                                <!-- Header Section -->
                                <div class="text-center mb-8">
                                    <h2 class="text-3xl font-bold text-gray-900 mb-3 bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                                        ${title}
                                    </h2>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">${subtitle}</h3>
                                    <p class="text-gray-600 text-lg">${description}</p>
                                </div>

                                <!-- Credentials Card -->
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-8 mb-8 shadow-lg">
                                    <div class="text-center mb-6">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-3">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                            </svg>
                                        </div>
                                        <h4 class="text-xl font-bold text-blue-900">Your Student Credentials</h4>
                                        <p class="text-blue-700 text-sm mt-1">Save these securely - you'll need them to access your account</p>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                        <!-- Student ID -->
                                        <div class="bg-white rounded-xl p-6 shadow-md border border-blue-100 hover:shadow-lg transition-shadow">
                                            <div class="flex items-center justify-between mb-3">
                                                <label class="text-sm font-semibold text-blue-900">Student ID</label>
                                                <button onclick="copyToClipboard('${data.student_id}')" class="text-blue-600 hover:text-blue-800 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 4h8m-8 4h8"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg px-4 py-4 font-mono text-2xl font-bold text-blue-900 text-center tracking-wider shadow-inner">
                                                ${data.student_id}
                                            </div>
                                        </div>
                                        
                                        <!-- Default Password -->
                                        <div class="bg-white rounded-xl p-6 shadow-md border border-blue-100 hover:shadow-lg transition-shadow">
                                            <div class="flex items-center justify-between mb-3">
                                                <label class="text-sm font-semibold text-blue-900">Default Password</label>
                                                <button onclick="copyToClipboard('${data.default_password}')" class="text-blue-600 hover:text-blue-800 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 4h8m-8 4h8"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg px-4 py-4 font-mono text-xl font-bold text-blue-900 text-center tracking-wider shadow-inner">
                                                ${data.default_password}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Important Information -->
                                <div class="bg-gradient-to-br from-amber-50 to-yellow-50 border-2 border-amber-200 rounded-2xl p-6 mb-6 shadow-lg">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center mr-4">
                                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h5 class="text-lg font-bold text-amber-900 mb-3">Important Information</h5>
                                            <div class="space-y-3">
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">Save these credentials in a secure location</p>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">You'll need these to access the student portal</p>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">Change your password immediately after first login</p>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">These credentials have also been sent to your email</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Next Steps -->
                                <div class="bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200 rounded-2xl p-6 shadow-lg">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h5 class="text-lg font-bold text-green-900 mb-1">Next Steps</h5>
                                            <p class="text-green-800 text-sm">Complete your enrollment process through the student portal using your new credentials</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `,
                        showConfirmButton: true,
                        confirmButtonText: 'Got it! I understand',
                        confirmButtonColor: '#10B981',
                        width: '800px',
                        customClass: {
                            popup: 'rounded-2xl shadow-2xl',
                            confirmButton: 'rounded-lg px-8 py-3 text-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200'
                        },
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showCloseButton: false
                    });
                } else {
                    console.log('Modal not shown. Response:', data);
                }
            })
            .catch(error => {
                console.error('Error checking approval status:', error);
            });
    }

    // Function to check status and show modal if approved
    function checkStatusAndShowModal() {
      fetch('../handlers/get_application_status.php')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const app = data.application;
            
            if (app.status === 'approved') {
              // Show approval modal with credentials (with debug parameter)
              checkApprovalStatusWithDebug();
            } else {
              // Show regular status modal for other statuses
              checkStatus();
            }
          } else {
            Swal.fire('Error', 'Could not fetch enrollment status.', 'error');
          }
        });
    }

    // Function to check approval status with debug parameter
    function checkApprovalStatusWithDebug() {
        console.log('Checking approval status with debug...');
        fetch('../handlers/check_approval_status.php?debug=1')
            .then(res => res.json())
            .then(data => {
                console.log('Approval status response:', data);
                if (data.success && data.approved && data.student_id && data.default_password) {
                    // Determine the title and message based on whether documents were verified
                    let title = 'Congratulations!';
                    let subtitle = 'Welcome to NCST';
                    let description = 'Your application has been approved and your student account is ready!';
                    
                    if (data.documents_verified) {
                        title = 'Documents Verified!';
                        subtitle = 'Welcome to NCST';
                        description = 'Your documents have been verified and your student account has been created!';
                    }
                    
                    console.log('Showing modal with title:', title);
                    
                    // Show approval modal with credentials
                    Swal.fire({
                        title: '',
                        html: `
                            <div class="relative">
                                <!-- Success Animation Container -->
                                <div class="text-center mb-8">
                                    <div class="relative inline-block">
                                        <!-- Animated Success Circle -->
                                        <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center shadow-lg animate-pulse">
                                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <!-- Decorative Ring -->
                                        <div class="absolute inset-0 w-24 h-24 border-4 border-green-200 rounded-full animate-ping opacity-20"></div>
                                    </div>
                                </div>

                                <!-- Header Section -->
                                <div class="text-center mb-8">
                                    <h2 class="text-3xl font-bold text-gray-900 mb-3 bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                                        ${title}
                                    </h2>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">${subtitle}</h3>
                                    <p class="text-gray-600 text-lg">${description}</p>
                                </div>

                                <!-- Credentials Card -->
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-8 mb-8 shadow-lg">
                                    <div class="text-center mb-6">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-3">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                            </svg>
                                        </div>
                                        <h4 class="text-xl font-bold text-blue-900">Your Student Credentials</h4>
                                        <p class="text-blue-700 text-sm mt-1">Save these securely - you'll need them to access your account</p>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                        <!-- Student ID -->
                                        <div class="bg-white rounded-xl p-6 shadow-md border border-blue-100 hover:shadow-lg transition-shadow">
                                            <div class="flex items-center justify-between mb-3">
                                                <label class="text-sm font-semibold text-blue-900">Student ID</label>
                                                <button onclick="copyToClipboard('${data.student_id}')" class="text-blue-600 hover:text-blue-800 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 4h8m-8 4h8"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg px-4 py-4 font-mono text-2xl font-bold text-blue-900 text-center tracking-wider shadow-inner">
                                                ${data.student_id}
                                            </div>
                                        </div>
                                        
                                        <!-- Default Password -->
                                        <div class="bg-white rounded-xl p-6 shadow-md border border-blue-100 hover:shadow-lg transition-shadow">
                                            <div class="flex items-center justify-between mb-3">
                                                <label class="text-sm font-semibold text-blue-900">Default Password</label>
                                                <button onclick="copyToClipboard('${data.default_password}')" class="text-blue-600 hover:text-blue-800 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 4h8m-8 4h8"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg px-4 py-4 font-mono text-xl font-bold text-blue-900 text-center tracking-wider shadow-inner">
                                                ${data.default_password}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Important Information -->
                                <div class="bg-gradient-to-br from-amber-50 to-yellow-50 border-2 border-amber-200 rounded-2xl p-6 mb-6 shadow-lg">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center mr-4">
                                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h5 class="text-lg font-bold text-amber-900 mb-3">Important Information</h5>
                                            <div class="space-y-3">
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">Save these credentials in a secure location</p>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">You'll need these to access the student portal</p>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">Change your password immediately after first login</p>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="w-2 h-2 bg-amber-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                                    <p class="text-amber-800 text-sm">These credentials have also been sent to your email</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Next Steps -->
                                <div class="bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200 rounded-2xl p-6 shadow-lg">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h5 class="text-lg font-bold text-green-900 mb-1">Next Steps</h5>
                                            <p class="text-green-800 text-sm">Complete your enrollment process through the student portal using your new credentials</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `,
                        showConfirmButton: true,
                        confirmButtonText: 'Got it! I understand',
                        confirmButtonColor: '#10B981',
                        width: '800px',
                        customClass: {
                            popup: 'rounded-2xl shadow-2xl',
                            confirmButton: 'rounded-lg px-8 py-3 text-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200'
                        },
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showCloseButton: false
                    });
                } else {
                    console.log('Modal not shown. Response:', data);
                }
            })
            .catch(error => {
                console.error('Error checking approval status:', error);
            });
    }

    // Check approval status when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Delay the check to ensure page is fully loaded
        setTimeout(checkApprovalStatus, 1000);
    });

    // Copy to clipboard function
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Credentials copied to clipboard',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }).catch(function(err) {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Credentials copied to clipboard',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        });
    }

    // Restrict input for all phone/landline fields
    function restrictPhoneInput(e) {
      const allowed = /[0-9()+\-\s]/;
      if (!allowed.test(e.key) && e.key.length === 1) {
        e.preventDefault();
      }
    }
    document.querySelectorAll('input[type="tel"][name*="landline"], input[type="tel"][name*="cellphone"], input[type="tel"][name*="mobile_no"]').forEach(function(input) {
      input.addEventListener('keypress', restrictPhoneInput);
    });

  </script>
</body>

</html>