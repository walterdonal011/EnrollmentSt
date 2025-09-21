<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admission_logged_in']) || $_SESSION['admission_logged_in'] !== true) {
    // User is not logged in, redirect to appropriate login page based on portal type
    $portal_type = $_SESSION['portal_type'] ?? '';
    
    switch ($portal_type) {
        case 'admin':
        case 'staff':
        case 'registrar':
        case 'treasury':
            header('Location: ../Pages/portal_login.php');
            break;
        case 'admission':
        default:
            header('Location: ../Pages/admission_login.php');
            break;
    }
    exit;
}

// Optional: Check if session is not expired (you can add session timeout logic here)
// For example, check if last activity was more than 30 minutes ago
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    // Session expired, destroy session and redirect to login
    session_unset();
    session_destroy();
    
    $portal_type = $_SESSION['portal_type'] ?? '';
    switch ($portal_type) {
        case 'admin':
        case 'staff':
        case 'registrar':
        case 'treasury':
            header('Location: ../Pages/portal_login.php?msg=session_expired');
            break;
        case 'admission':
        default:
            header('Location: ../Pages/admission_login.php?msg=session_expired');
            break;
    }
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();
?> 