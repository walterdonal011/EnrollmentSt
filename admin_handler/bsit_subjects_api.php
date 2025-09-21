<?php
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../db/connection.php';

    $tables = [
        'bsit_1y_1s_subjects',
        'bsit_1y_2s_subjects',
        'bsit_2y_1s_subjects',
        'bsit_2y_2s_subjects',
        'bsit_3y_1s_subjects',
        'bsit_3y_2s_subjects',
        'bsit_4y_1s_subjects',
        'bsit_4y_2s_subjects',
    ];

    // Helper to see if a table has a preReq column
    $hasPreReq = function(string $table) use ($pdo): bool {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = 'preReq'");
        $stmt->execute([$table]);
        return (int)$stmt->fetchColumn() > 0;
    };

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Build UNION of all bsit subject tables
        $parts = array_map(function($t) { return "SELECT year_level, semester, subject_code, subject_description, units FROM `$t`"; }, $tables);
        $unionSql = implode(" UNION ALL ", $parts);
        $sql = "SELECT subject_code,
                        MAX(subject_description) AS subject_description,
                        MAX(units) AS units,
                        MIN(year_level) AS year_level,
                        MIN(semester) AS semester
                FROM (".$unionSql.") u
                GROUP BY subject_code
                ORDER BY year_level ASC, semester ASC, subject_code ASC";
        $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        // Attach a default type, since bsit tables don't store it
        foreach ($rows as &$r) { $r['type'] = 'Lec'; }
        echo json_encode(['success' => true, 'data' => $rows]);
        exit;
    }

    // JSON body for mutations
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true) ?: [];
    $mode = $body['mode'] ?? '';

    if ($mode === 'create') {
        $code = trim($body['subject_code'] ?? '');
        $desc = trim($body['subject_description'] ?? '');
        $units = isset($body['units']) ? (int)$body['units'] : null;
        $year = isset($body['year_level']) ? (int)$body['year_level'] : 0;
        $sem = isset($body['semester']) ? (int)$body['semester'] : 0;
        if ($code === '' || $desc === '' || $units === null || $year < 1 || $year > 4 || ($sem !== 1 && $sem !== 2)) {
            echo json_encode(['success' => false, 'message' => 'Missing or invalid fields']);
            exit;
        }
        $table = sprintf('bsit_%dy_%ds_subjects', $year, $sem);
        if ($hasPreReq($table)) {
            $stmt = $pdo->prepare("INSERT INTO `$table` (year_level, semester, subject_code, subject_description, units, preReq) VALUES (?, ?, ?, ?, ?, 0)");
            $stmt->execute([$year, $sem, $code, $desc, $units]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO `$table` (year_level, semester, subject_code, subject_description, units) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$year, $sem, $code, $desc, $units]);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if ($mode === 'update') {
        $origCode = trim($body['original_subject_code'] ?? $body['subject_code'] ?? '');
        $newCode = trim($body['subject_code'] ?? '');
        $desc = trim($body['subject_description'] ?? '');
        $units = isset($body['units']) ? (int)$body['units'] : null;
        $year = isset($body['year_level']) ? (int)$body['year_level'] : null;
        $sem = isset($body['semester']) ? (int)$body['semester'] : null;
        if ($origCode === '' || $newCode === '' || $desc === '' || $units === null || $year === null || $sem === null) {
            echo json_encode(['success' => false, 'message' => 'Missing fields']);
            exit;
        }
        $total = 0;
        foreach ($tables as $t) {
            $stmt = $pdo->prepare("UPDATE `$t` SET subject_code = ?, subject_description = ?, units = ?, year_level = ?, semester = ? WHERE subject_code = ?");
            $stmt->execute([$newCode, $desc, $units, $year, $sem, $origCode]);
            $total += $stmt->rowCount();
        }
        echo json_encode(['success' => true, 'updated' => $total]);
        exit;
    }

    if ($mode === 'delete') {
        $code = trim($body['subject_code'] ?? '');
        if ($code === '') { echo json_encode(['success' => false, 'message' => 'Missing subject code']); exit; }
        $total = 0;
        foreach ($tables as $t) {
            $stmt = $pdo->prepare("DELETE FROM `$t` WHERE subject_code = ?");
            $stmt->execute([$code]);
            $total += $stmt->rowCount();
        }
        echo json_encode(['success' => true, 'deleted' => $total]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid mode']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>


