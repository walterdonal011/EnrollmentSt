<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../db/connection.php';

$courseId = trim($_POST['courseId'] ?? '');
$courseName = trim($_POST['courseName'] ?? '');
$courseCode = trim($_POST['courseCode'] ?? '');
$description = trim($_POST['courseDescription'] ?? '');
$status = strtolower(trim($_POST['courseStatus'] ?? 'active'));

if ($courseId === '' || $courseName === '' || $courseCode === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

$isActive = $status === 'active' ? 1 : 0;

try {
    // If code is being changed, ensure unique
    $check = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_code = ? AND id <> ?');
    $check->execute([$courseCode, $courseId]);
    if ($check->fetchColumn() > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Course code already exists.']);
        exit;
    }

    $stmt = $pdo->prepare('UPDATE courses SET course_code = ?, course_name = ?, description = ?, is_active = ? WHERE id = ?');
    $stmt->execute([$courseCode, $courseName, $description, $isActive, $courseId]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to update course.']);
}
?>




