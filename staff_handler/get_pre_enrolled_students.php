<?php
// List pre-enrolled students for staff portal
session_start();
header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../db/connection.php';

try {
    // Debug logging
    error_log("get_pre_enrolled_students.php called");
    error_log("Session data: " . print_r($_SESSION, true));
    
    // Basic auth: allow staff/admin/registrar
    $isAuthorized = ($_SESSION['is_staff'] ?? false) || ($_SESSION['is_admin'] ?? false) || ($_SESSION['is_registrar'] ?? false);
    if (!$isAuthorized) {
        error_log("Unauthorized access attempt");
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $status = $_GET['status'] ?? 'all';
    $search = trim($_GET['search'] ?? '');

    $sql = "SELECT 
                ec.id AS certificate_id,
                ec.section_code,
                ec.academic_year,
                ec.semester,
                ec.year_level,
                ec.course_code,
                ec.total_units,
                ec.total_fee,
                ec.status,
                ec.created_at,
                aps.student_id AS student_number,
                au.first_name, au.middle_name, au.last_name, au.suffix
            FROM enrollment_certificates ec
            INNER JOIN approved_students aps ON ec.student_id = aps.id
            INNER JOIN admission_users au ON aps.admission_user_id = au.id
            WHERE 1";

    $params = [];
    $types = '';

    if ($status !== 'all') {
        $sql .= " AND ec.status = ?";
        $types .= 's';
        $params[] = $status;
    }

    if ($search !== '') {
        $sql .= " AND (CONCAT(au.first_name,' ',au.last_name) LIKE ? OR aps.student_id LIKE ? OR ec.section_code LIKE ?)";
        $types .= 'sss';
        $like = "%$search%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $sql .= " ORDER BY ec.created_at DESC";

    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    error_log("Query executed, rows found: " . $result->num_rows);

    $rows = [];
    while ($r = $result->fetch_assoc()) {
        $rows[] = [
            'certificate_id' => (int)$r['certificate_id'],
            'student_number' => $r['student_number'],
            'first_name' => $r['first_name'],
            'middle_name' => $r['middle_name'],
            'last_name' => $r['last_name'],
            'suffix' => $r['suffix'],
            'section_code' => $r['section_code'],
            'course_code' => $r['course_code'],
            'academic_year' => $r['academic_year'],
            'semester' => $r['semester'],
            'year_level' => $r['year_level'],
            'total_units' => (float)$r['total_units'],
            'total_fee' => (float)$r['total_fee'],
            'status' => $r['status'],
            'created_at' => $r['created_at'],
        ];
    }
    
    error_log("Processed rows: " . count($rows));
    error_log("Final response: " . json_encode(['success' => true, 'data' => $rows]));

    echo json_encode(['success' => true, 'data' => $rows]);
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

