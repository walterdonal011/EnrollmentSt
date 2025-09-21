<?php
require_once '../db/connection.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$action = isset($input['action']) ? $input['action'] : '';

function respond($status, $message, $extra = []) {
    echo json_encode(array_merge([
        'status' => $status,
        'message' => $message
    ], $extra));
    exit;
}

if ($action === 'get_question') {
    $email = trim($input['email'] ?? '');
    if (!$email) respond('error', 'Email is required.');
    $stmt = $conn->prepare('SELECT secret_question FROM admission_users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($question);
    if ($stmt->fetch()) {
        respond('success', 'Secret question found.', ['secret_question' => $question]);
    } else {
        respond('error', 'No account found with that email.');
    }
    $stmt->close();
}

if ($action === 'check_answer') {
    $email = trim($input['email'] ?? '');
    $answer = trim($input['answer'] ?? '');
    if (!$email || !$answer) respond('error', 'All fields are required.');
    $stmt = $conn->prepare('SELECT secret_answer FROM admission_users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($db_answer);
    if ($stmt->fetch()) {
        if (strcasecmp($db_answer, $answer) === 0) {
            respond('success', 'Answer correct.');
        } else {
            respond('error', 'Incorrect answer to the secret question.');
        }
    } else {
        respond('error', 'No account found.');
    }
    $stmt->close();
}

if ($action === 'reset_password') {
    $email = trim($input['email'] ?? '');
    $new_password = $input['new_password'] ?? '';
    if (!$email || !$new_password) respond('error', 'All fields are required.');
    // Password requirements
    $errors = [];
    if (strlen($new_password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>_-]/', $new_password)) {
        $errors[] = 'Password must contain at least one special character.';
    }
    if (!preg_match('/[A-Z]/', $new_password)) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $new_password)) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $new_password)) {
        $errors[] = 'Password must contain at least one number.';
    }
    if (!empty($errors)) {
        respond('error', implode(' ', $errors));
    }
    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE admission_users SET password = ? WHERE email = ?');
    $stmt->bind_param('ss', $hash, $email);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        respond('success', 'Password updated successfully.');
    } else {
        respond('error', 'Failed to update password.');
    }
    $stmt->close();
}

respond('error', 'Invalid action.');
$conn->close(); 