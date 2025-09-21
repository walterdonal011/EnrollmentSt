<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
session_start();
}

require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admission_user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not authenticated']);
    exit;
}

try {
    // Handle both JSON and FormData input
    $input = [];
    if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
        $input = json_decode(file_get_contents('php://input'), true);
    } else {
        $input = $_POST;
    }
    
    // Debug logging
    error_log("submit_pre_enrollment.php called with input: " . print_r($input, true));
    
    // Check for either section_id or section_code
    $sectionId = $input['section_id'] ?? null;
    $sectionCode = $input['section_code'] ?? null;
    
    error_log("Section ID: " . ($sectionId ?? 'null') . ", Section Code: " . ($sectionCode ?? 'null'));
    
    if (!$sectionId && !$sectionCode) {
        echo json_encode(['status' => 'error', 'message' => 'Section ID or Section Code is required']);
        exit;
    }
    
    $admissionUserId = $_SESSION['admission_user_id'];
    
    // First, check if student already has any pre-enrollment
    $checkQuery = "SELECT ec.id, ec.section_code, ec.status 
                   FROM enrollment_certificates ec 
                   INNER JOIN approved_students aps ON ec.student_id = aps.id 
                   WHERE aps.admission_user_id = ? 
                   ORDER BY ec.created_at DESC
                   LIMIT 1";
    
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("i", $admissionUserId);
    $checkStmt->execute();
    $existingEnrollment = $checkStmt->get_result()->fetch_assoc();
    
    if ($existingEnrollment) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'You are already pre-enrolled in section ' . $existingEnrollment['section_code'],
            'existing_enrollment' => true,
            'enrollment_id' => $existingEnrollment['id']
        ]);
        exit;
    }
    
    // Get section details
    if ($sectionId) {
        $sectionQuery = "SELECT * FROM enrollment_sections WHERE id = ?";
        $sectionStmt = $conn->prepare($sectionQuery);
        $sectionStmt->bind_param("i", $sectionId);
    } else {
        $sectionQuery = "SELECT * FROM enrollment_sections WHERE section_code = ?";
        $sectionStmt = $conn->prepare($sectionQuery);
        $sectionStmt->bind_param("s", $sectionCode);
    }
    
    $sectionStmt->execute();
    $section = $sectionStmt->get_result()->fetch_assoc();
    
    error_log("Section data retrieved: " . print_r($section, true));
    
    if (!$section) {
        echo json_encode(['status' => 'error', 'message' => 'Section not found']);
        exit;
    }
    
    // Get subjects for this section
    $subjectsQuery = "SELECT * FROM enrollment_subjects WHERE section_id = ?";
    $subjectsStmt = $conn->prepare($subjectsQuery);
    $subjectsStmt->bind_param("i", $section['id']);
    $subjectsStmt->execute();
    $subjects = $subjectsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Calculate total units
    $totalUnits = array_sum(array_column($subjects, 'units'));
    
    // Get fee structure based on year level and course
    $feeQuery = "SELECT * FROM fee_structures WHERE year_level = ? AND course_name LIKE ? LIMIT 1";
    $feeStmt = $conn->prepare($feeQuery);
    
    // Map numeric year level to text format
    $yearLevelMap = [
        '1' => '1st Year',
        '2' => '2nd Year', 
        '3' => '3rd Year',
        '4' => '4th Year'
    ];
    $yearLevelText = $yearLevelMap[$section['year_level']] ?? ($section['year_level'] . ' Year');
    
    // Map course code to full name
    $courseMap = [
        'BSIT' => 'Bachelor of Science in Information Technology',
        'BSCS' => 'Bachelor of Science in Computer Science'
    ];
    $courseName = $courseMap[$section['course']] ?? $section['course'];
    $coursePattern = '%' . $courseName . '%';
    
    $feeStmt->bind_param("ss", $yearLevelText, $coursePattern);
    $feeStmt->execute();
    $feeStructure = $feeStmt->get_result()->fetch_assoc();
    
    // Get approved_students ID
    $approvedStudentQuery = "SELECT id FROM approved_students WHERE admission_user_id = ?";
    $approvedStudentStmt = $conn->prepare($approvedStudentQuery);
    $approvedStudentStmt->bind_param("i", $admissionUserId);
    $approvedStudentStmt->execute();
    $approvedStudent = $approvedStudentStmt->get_result()->fetch_assoc();
    
    if (!$approvedStudent) {
        echo json_encode(['status' => 'error', 'message' => 'Student not found in approved students']);
        exit;
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert pre-enrollment certificate
        $certificateQuery = "INSERT INTO enrollment_certificates (
            student_id, section_code, academic_year, semester, year_level, 
            course_code, total_units, tuition_fee, laboratory_fee, 
            miscellaneous_fee, installment_charge, total_fee, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        
        $certificateStmt = $conn->prepare($certificateQuery);
        $academicYear = '2025-2026';
        $semester = $section['semester'] . 'st Semester';
        // Map numeric year level to text format
        $yearLevelMap = [
            '1' => '1st Year',
            '2' => '2nd Year', 
            '3' => '3rd Year',
            '4' => '4th Year'
        ];
        $yearLevel = $yearLevelMap[$section['year_level']] ?? ($section['year_level'] . ' Year');
        // Calculate tuition fee based on ₱1,000 per unit
        $tuitionPerUnit = 1000.00;
        $tuitionFee = $totalUnits * $tuitionPerUnit;
        
        $labFee = $feeStructure ? $feeStructure['laboratory_fee'] : 0;
        $miscFee = $feeStructure ? $feeStructure['miscellaneous_fee'] : 0;
        $installmentCharge = $feeStructure ? $feeStructure['installment_charge'] : 0;
        
        // Calculate totals
        $cashTotal = $tuitionFee + $labFee + $miscFee;
        $totalFee = $cashTotal + $installmentCharge;
        
        $certificateStmt->bind_param("isssssdddddd", 
            $approvedStudent['id'], $section['section_code'], $academicYear, $semester, 
            $yearLevel, $section['course'], $totalUnits, $tuitionFee, 
            $labFee, $miscFee, $installmentCharge, $totalFee);
        
        $certificateStmt->execute();
        $certificateId = $conn->insert_id;
        
        // Insert subjects
        foreach ($subjects as $subject) {
            $subjectQuery = "INSERT INTO enrollment_certificate_subjects (
                certificate_id, subject_code, subject_description, units, 
                type, days, start_time, end_time, room, instructor
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $subjectStmt = $conn->prepare($subjectQuery);
            $subjectStmt->bind_param("issdssssss", 
                $certificateId, $subject['subject_code'], $subject['subject_description'],
                $subject['units'], $subject['type'], $subject['days'], 
                $subject['start_time'], $subject['end_time'], $subject['room'], 
                $subject['instructor']);
            
            $subjectStmt->execute();
        }
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Pre-enrollment submitted successfully. Please wait for registrar/admin approval.',
            'enrollment_id' => $certificateId,
            'section_code' => $section['section_code'],
            'total_units' => $totalUnits
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Error submitting pre-enrollment: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
