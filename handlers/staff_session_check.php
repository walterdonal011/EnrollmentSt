<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admission_logged_in']) || $_SESSION['admission_logged_in'] !== true) {
    // User is not logged in, redirect to portal login page
    header('Location: ../Pages/portal_login.php');
    exit;
}

// Check if user is specifically a registrar
if (!isset($_SESSION['portal_type']) || $_SESSION['portal_type'] !== 'registrar' || !isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    // User is not a registrar, redirect to appropriate login page
    $portal_type = $_SESSION['portal_type'] ?? '';
    
    switch ($portal_type) {
        case 'admin':
        case 'registrar':
            header('Location: ../Pages/portal_login.php?msg=unauthorized_access');
            break;
        case 'admission':
            header('Location: ../Pages/admission_login.php?msg=unauthorized_access');
            break;
        default:
            header('Location: ../Pages/portal_login.php?msg=unauthorized_access');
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
    header('Location: ../Pages/portal_login.php?msg=session_expired');
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();
?> 