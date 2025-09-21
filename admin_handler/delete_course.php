<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db/connection.php';

$courseCode = trim($_POST['courseCode'] ?? '');
if ($courseCode === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Course code is required.']);
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM courses WHERE course_code = ?');
    $stmt->execute([$courseCode]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to delete course.']);
}
?>




