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
    'is_admin', 'is_staff', 'is_registrar', 'is_treasury', 'staff_department', 'staff_position',
    'registrar_department', 'registrar_position', 'treasury_department', 'treasury_position', 'portal_type'
];

foreach ($session_keys_to_clear as $key) {
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

// Check if admin login
try {
    $stmt_admin = $conn->prepare("SELECT id, username, password, role_id FROM users WHERE username = ? AND role_id = 1");
    if (!$stmt_admin) {
        throw new Exception('Admin query preparation failed: ' . $conn->error);
    }
    $stmt_admin->bind_param("s", $email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}

if ($result_admin->num_rows === 1) {
    $admin = $result_admin->fetch_assoc();
    
    // For demo, password is stored as plain text in users table
    if ($password === $admin['password']) {
        // Set admin-specific session data
        $_SESSION['admission_user_id'] = $admin['id'];
        $_SESSION['admission_email'] = $admin['username'];
        $_SESSION['admission_name'] = $admin['username'];
        $_SESSION['admission_logged_in'] = true;
        $_SESSION['is_admin'] = true;
        $_SESSION['portal_type'] = 'admin'; // Add portal type identifier
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Admin login successful! Redirecting to admin dashboard...',
            'redirect' => '../Pages/admin_db.php'
        ]);
        $stmt_admin->close();
        exit;
    }
}
$stmt_admin->close();

// Check if registrar login (renamed from staff)
try {
    $stmt_staff = $conn->prepare("SELECT id, username, password, role_id FROM users WHERE username = ? AND role_id = 2");
    if (!$stmt_staff) {
        throw new Exception('Registrar query preparation failed: ' . $conn->error);
    }
    $stmt_staff->bind_param("s", $email);
    $stmt_staff->execute();
    $result_staff = $stmt_staff->get_result();
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}

if ($result_staff->num_rows === 1) {
    $staff = $result_staff->fetch_assoc();

    // For demo, password is stored as plain text in users table
    if ($password === $staff['password']) {
        // Set registrar-specific session data
        $registrar_department = 'Registrar Office';
        $registrar_position = 'Registrar/Cashier';
            
        $_SESSION['admission_user_id'] = $staff['id'];
        $_SESSION['admission_email'] = $staff['username'];
        $_SESSION['admission_name'] = $staff['username'];
        $_SESSION['admission_logged_in'] = true;
        $_SESSION['is_registrar'] = true;
        $_SESSION['registrar_department'] = $registrar_department;
        $_SESSION['registrar_position'] = $registrar_position;
        $_SESSION['portal_type'] = 'registrar'; // Add portal type identifier
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Registrar login successful! Redirecting to registrar portal...',
            'redirect' => '../Pages/staff.php'
        ]);
        $stmt_staff->close();
        exit;
    }
}
$stmt_staff->close();

// Check if treasury login
try {
    $stmt_treasury = $conn->prepare("SELECT id, username, password, role_id FROM users WHERE username = ? AND role_id = 3");
    if (!$stmt_treasury) {
        throw new Exception('Treasury query preparation failed: ' . $conn->error);
    }
    $stmt_treasury->bind_param("s", $email);
    $stmt_treasury->execute();
    $result_treasury = $stmt_treasury->get_result();
    

    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}

if ($result_treasury->num_rows === 1) {
    $treasury = $result_treasury->fetch_assoc();
    


    // For demo, password is stored as plain text in users table
    if ($password === $treasury['password']) {

        
        // Set treasury-specific session data
        $treasury_department = 'Treasury Office';
        $treasury_position = 'Treasury/Cashier';
            
        $_SESSION['admission_user_id'] = $treasury['id'];
        $_SESSION['admission_email'] = $treasury['username'];
        $_SESSION['admission_name'] = $treasury['username'];
        $_SESSION['admission_logged_in'] = true;
        $_SESSION['is_treasury'] = true;
        $_SESSION['treasury_department'] = $treasury_department;
        $_SESSION['treasury_position'] = $treasury_position;
        $_SESSION['portal_type'] = 'treasury'; // Add portal type identifier
        

        
        echo json_encode([
            'status' => 'success',
            'message' => 'Treasury login successful! Redirecting to treasury portal...',
            'redirect' => '../Pages/treasury_db.php'
        ]);
        $stmt_treasury->close();
        exit;
    }
}
$stmt_treasury->close();

// Note: role_id = 3 is now used for treasury users

// Check if student login (approved students)
try {
    // First check if the email/student_id exists in admission_users and if the user is approved
    // We'll check both email and student_id fields
    $stmt_student = $conn->prepare("
        SELECT au.id, au.email, au.first_name, au.middle_name, au.last_name, au.suffix, au.password,
               ast.student_id, ast.default_password, ast.status as approval_status, ast.password_changed
        FROM admission_users au
        INNER JOIN approved_students ast ON au.id = ast.admission_user_id
        WHERE (au.email = ? OR ast.student_id = ?) AND ast.status = 'active'
    ");
    
    if (!$stmt_student) {
        throw new Exception('Student query preparation failed: ' . $conn->error);
    }
    
    $stmt_student->bind_param("ss", $email, $email);
    $stmt_student->execute();
    $result_student = $stmt_student->get_result();
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}

if ($result_student->num_rows === 1) {
    $student = $result_student->fetch_assoc();
    
    // Check if password matches either the admission_users password or the default_password from approved_students
    if ($password === $student['password'] || $password === $student['default_password']) {
        // Set student-specific session data
        $full_name = trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name'] . ' ' . $student['suffix']);
        
        $_SESSION['admission_user_id'] = $student['id'];
        $_SESSION['admission_email'] = $student['email'];
        $_SESSION['admission_name'] = $full_name;
        $_SESSION['admission_logged_in'] = true;
        $_SESSION['is_student'] = true;
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['portal_type'] = 'student'; // Add portal type identifier
        $_SESSION['password_changed'] = $student['password_changed']; // Track password change status
        
        // Check if this is the first login (password_changed = 0)
        if ($student['password_changed'] == 0) {
            echo json_encode([
                'status' => 'success',
                'message' => 'First login detected. Please change your password.',
                'redirect' => '../Pages/change_password.php',
                'first_login' => true
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'Student login successful! Redirecting to student portal...',
                'redirect' => '../Pages/student_db.php',
                'first_login' => false
            ]);
        }
        $stmt_student->close();
        exit;
    }
}
$stmt_student->close();

// Invalid credentials
echo json_encode([
    'status' => 'error',
    'message' => 'Invalid email or password. Please check your credentials and try again.'
]);
?> 