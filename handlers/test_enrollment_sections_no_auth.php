<?php
session_start();
require_once '../db/connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    // Test database connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Simulate a student ID (use the first approved student)
    $stmt = $conn->prepare("SELECT admission_user_id, student_type FROM approved_students WHERE status = 'active' LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("No approved students found");
    }
    
    $student = $result->fetch_assoc();
    $student_id = $student['admission_user_id'];
    $student_type = $student['student_type'];
    
    // Get all available sections with their subjects
    $query = "
        SELECT 
            es.id,
            es.section_code,
            es.section_name,
            es.year_level,
            es.semester,
            es.schedule_type,
            es.schedule_number,
            ens.subject_code,
            ens.subject_description,
            ens.units,
            ens.type,
            ens.days,
            ens.start_time,
            ens.end_time,
            ens.room,
            ens.instructor
        FROM enrollment_sections es
        LEFT JOIN enrollment_subjects ens ON es.id = ens.section_id
        WHERE es.is_active = 1
    ";
    
    // Filter for freshman students (only 1st year)
    if ($student_type === 'freshman') {
        $query .= " AND es.year_level = 1";
    }
    
    $query .= " ORDER BY es.year_level, es.section_name, ens.subject_code";
    
    $result = $conn->query($query);
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $sections = [];
    $current_section = null;
    
    while ($row = $result->fetch_assoc()) {
        $section_code = $row['section_code'];
        
        // If this is a new section
        if ($current_section === null || $current_section['section_code'] !== $section_code) {
            // Save previous section if exists
            if ($current_section !== null) {
                $sections[] = $current_section;
            }
            
            // Start new section
            $current_section = [
                'section_code' => $row['section_code'],
                'section_name' => $row['section_name'],
                'year_level' => $row['year_level'],
                'semester' => $row['semester'],
                'schedule_type' => $row['schedule_type'],
                'schedule_number' => $row['schedule_number'],
                'subjects' => []
            ];
        }
        
        // Add subject to current section
        if ($row['subject_code']) {
            $current_section['subjects'][] = [
                'subject_code' => $row['subject_code'],
                'subject_name' => $row['subject_description'],
                'units' => $row['units'],
                'type' => $row['type'],
                'days' => $row['days'],
                'start_time' => $row['start_time'],
                'end_time' => $row['end_time'],
                'room' => $row['room'],
                'instructor' => $row['instructor']
            ];
        }
    }
    
    // Add the last section
    if ($current_section !== null) {
        $sections[] = $current_section;
    }
    
    echo json_encode([
        'success' => true,
        'student_type' => $student_type,
        'sections' => $sections,
        'debug' => [
            'sections_count' => count($sections),
            'student_type' => $student_type,
            'student_id' => $student_id
        ]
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

