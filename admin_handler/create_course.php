<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../db/connection.php';

// Basic validation
$courseName = trim($_POST['courseName'] ?? '');
$courseCode = trim($_POST['courseCode'] ?? '');
$description = trim($_POST['courseDescription'] ?? '');
$status = strtolower(trim($_POST['courseStatus'] ?? 'active'));

if ($courseName === '' || $courseCode === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Course name and code are required.']);
    exit;
}

$isActive = $status === 'active' ? 1 : 0;

try {
    // Ensure unique code
    $check = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_code = ?');
    $check->execute([$courseCode]);
    if ($check->fetchColumn() > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Course code already exists.']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO courses (course_code, course_name, description, is_active) VALUES (?, ?, ?, ?)');
    $stmt->execute([$courseCode, $courseName, $description, $isActive]);

    echo json_encode([
        'success' => true,
        'course' => [
            'course_code' => $courseCode,
            'course_name' => $courseName,
            'is_active' => $isActive
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to create course.']);
}
?>




