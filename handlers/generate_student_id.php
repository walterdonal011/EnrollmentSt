<?php
require_once '../db/connection.php';

function generateStudentId() {
    global $conn;
    
    $current_year = date('Y');
    
    // Get the last student ID for this year
    $stmt = $conn->prepare("SELECT student_id FROM approved_students WHERE student_id LIKE ? ORDER BY student_id DESC LIMIT 1");
    $year_pattern = $current_year . '-%';
    $stmt->bind_param("s", $year_pattern);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_student_id = $row['student_id'];
        
        // Extract the number part and increment
        $parts = explode('-', $last_student_id);
        $last_number = intval($parts[1]);
        $new_number = $last_number + 1;
    } else {
        // First student of the year
        $new_number = 1;
    }
    
    // Format as 5-digit number with leading zeros
    $student_id = $current_year . '-' . str_pad($new_number, 5, '0', STR_PAD_LEFT);
    
    return $student_id;
}

function generateDefaultPassword($surname = '') {
    // If surname is provided, use it in capital letters
    if (!empty($surname)) {
        return strtoupper(trim($surname));
    }
    
    // Fallback: Generate a random 8-character password
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $password = '';
    
    for ($i = 0; $i < 8; $i++) {
        $password .= $chars[rand(0, strlen($chars) - 1)];
    }
    
    return $password;
}

// If called directly, return the generated student ID
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $student_id = generateStudentId();
    $default_password = generateDefaultPassword();
    
    echo json_encode([
        'success' => true,
        'student_id' => $student_id,
        'default_password' => $default_password
    ]);
}
?> 