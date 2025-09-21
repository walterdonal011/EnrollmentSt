<?php
session_start();
require_once '../db/connection.php';

header('Content-Type: application/json');

try {
    // Check for duplicate subjects in enrollment_subjects table
    $query = "
        SELECT 
            section_id,
            subject_code,
            COUNT(*) as count
        FROM enrollment_subjects 
        GROUP BY section_id, subject_code 
        HAVING COUNT(*) > 1
    ";
    
    $result = $conn->query($query);
    $duplicates = [];
    
    while ($row = $result->fetch_assoc()) {
        $duplicates[] = $row;
    }
    
    // Get a sample section to see the subjects
    $sample_query = "
        SELECT 
            es.section_code,
            ens.subject_code,
            ens.subject_description,
            ens.days,
            ens.start_time,
            ens.end_time
        FROM enrollment_sections es
        LEFT JOIN enrollment_subjects ens ON es.id = ens.section_id
        WHERE es.section_code = 'BSIT-11M1'
        ORDER BY ens.subject_code
    ";
    
    $sample_result = $conn->query($sample_query);
    $sample_subjects = [];
    
    while ($row = $sample_result->fetch_assoc()) {
        $sample_subjects[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'duplicates_found' => count($duplicates),
        'duplicates' => $duplicates,
        'sample_section' => 'BSIT-11M1',
        'sample_subjects' => $sample_subjects,
        'total_subjects_in_sample' => count($sample_subjects)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>

