<?php
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../db/connection.php';

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $course = isset($_GET['course']) ? trim($_GET['course']) : '';
        if ($course === '') { echo json_encode(['success' => false, 'message' => 'Missing course']); exit; }
        // Deduplicate by subject_code to avoid duplicates present in SQL dump
        $stmt = $pdo->prepare('
            SELECT 
                subject_code,
                MAX(subject_description) AS subject_description,
                MAX(units) AS units,
                MAX(type) AS type,
                MIN(year_level) AS year_level,
                MIN(semester) AS semester
            FROM subjects
            WHERE course = ?
            GROUP BY subject_code
            ORDER BY year_level ASC, semester ASC, subject_code ASC');
        $stmt->execute([$course]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $rows]);
        exit;
    }

    // JSON body for create/update/delete
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true) ?: [];
    $mode = $body['mode'] ?? '';
    $course = trim($body['course'] ?? '');
    if ($course === '' || !in_array($mode, ['create','update','delete'], true)) { echo json_encode(['success' => false, 'message' => 'Invalid request']); exit; }

    if ($mode === 'create') {
        $code = trim($body['subject_code'] ?? '');
        $desc = trim($body['subject_description'] ?? '');
        $units = (float)($body['units'] ?? 0);
        $type = $body['type'] ?? 'Lec';
        $year = (int)($body['year_level'] ?? 1);
        $sem = (int)($body['semester'] ?? 1);
        if ($code === '' || $desc === '') { echo json_encode(['success' => false, 'message' => 'Missing subject fields']); exit; }
        // Upsert behavior: if subject exists for course, update instead of creating duplicate
        $chk = $pdo->prepare('SELECT 1 FROM subjects WHERE course = ? AND subject_code = ? LIMIT 1');
        $chk->execute([$course, $code]);
        if ($chk->fetchColumn()) {
            $upd = $pdo->prepare('UPDATE subjects SET subject_description = ?, units = ?, type = ?, year_level = ?, semester = ? WHERE course = ? AND subject_code = ?');
            $upd->execute([$desc, $units, $type, $year, $sem, $course, $code]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO subjects (subject_code, subject_description, units, type, course, year_level, semester, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)');
            $stmt->execute([$code, $desc, $units, $type, $course, $year, $sem]);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if ($mode === 'update') {
        $code = trim($body['subject_code'] ?? '');
        if ($code === '') { echo json_encode(['success' => false, 'message' => 'Missing subject code']); exit; }
        $desc = trim($body['subject_description'] ?? '');
        $units = (float)($body['units'] ?? 0);
        $type = $body['type'] ?? 'Lec';
        $year = (int)($body['year_level'] ?? 1);
        $sem = (int)($body['semester'] ?? 1);
        $stmt = $pdo->prepare('UPDATE subjects SET subject_description = ?, units = ?, type = ?, year_level = ?, semester = ? WHERE course = ? AND subject_code = ?');
        $stmt->execute([$desc, $units, $type, $year, $sem, $course, $code]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($mode === 'delete') {
        $code = trim($body['subject_code'] ?? '');
        if ($code === '') { echo json_encode(['success' => false, 'message' => 'Missing subject code']); exit; }
        $stmt = $pdo->prepare('DELETE FROM subjects WHERE course = ? AND subject_code = ?');
        $stmt->execute([$course, $code]);
        echo json_encode(['success' => true]);
        exit;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>

