<?php
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../db/connection.php';

    $courseCode = isset($_GET['code']) ? trim($_GET['code']) : '';
    if ($courseCode === '') {
        echo json_encode(['success' => false, 'message' => 'Missing course code']);
        exit;
    }

    // Fetch course
    $stmt = $pdo->prepare('SELECT id, course_code, course_name, description, is_active, created_at FROM courses WHERE course_code = ? LIMIT 1');
    $stmt->execute([$courseCode]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$course) {
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        exit;
    }

    // Aggregates from subjects
    $aggStmt = $pdo->prepare('SELECT COUNT(*) AS subjects, COALESCE(SUM(units),0) AS total_units, MAX(created_at) AS last_updated FROM subjects WHERE course = ?');
    $aggStmt->execute([$courseCode]);
    $agg = $aggStmt->fetch(PDO::FETCH_ASSOC) ?: ['subjects' => 0, 'total_units' => 0, 'last_updated' => null];

    // Subjects grouped by year and semester
    $subjStmt = $pdo->prepare('SELECT subject_code, subject_description, units, type, year_level, semester FROM subjects WHERE course = ? AND is_active = 1 ORDER BY year_level ASC, semester ASC, subject_code ASC');
    $subjStmt->execute([$courseCode]);
    $subjects = $subjStmt->fetchAll(PDO::FETCH_ASSOC);

    $curriculum = [];
    foreach ($subjects as $s) {
        $year = (int)($s['year_level'] ?? 0);
        $sem = (int)($s['semester'] ?? 0);
        if (!isset($curriculum[$year])) { $curriculum[$year] = []; }
        if (!isset($curriculum[$year][$sem])) { $curriculum[$year][$sem] = []; }
        $curriculum[$year][$sem][] = [
            'code' => $s['subject_code'],
            'description' => $s['subject_description'],
            'units' => (float)$s['units'],
            'type' => $s['type'],
        ];
    }

    $data = [
        'course' => [
            'code' => $course['course_code'],
            'name' => $course['course_name'],
            'description' => $course['description'],
            'status' => ((int)$course['is_active'] === 1 ? 'Active' : 'Inactive'),
            'created_at' => $course['created_at'],
        ],
        'aggregates' => [
            'subject_count' => (int)($agg['subjects'] ?? 0),
            'total_units' => (float)($agg['total_units'] ?? 0),
            'last_updated' => $agg['last_updated'] ?? null,
        ],
        'curriculum' => $curriculum,
    ];

    echo json_encode(['success' => true, 'data' => $data]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>

