<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !$_SESSION['admission_logged_in'] || !isset($_SESSION['is_student']) || !$_SESSION['is_student']) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access'
    ]);
    exit;
}

require_once '../db/connection.php';

if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed'
    ]);
    exit;
}

try {
    $sectionId = $_GET['section_id'] ?? null;
    
    if (!$sectionId) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Section ID is required'
        ]);
        exit;
    }
    
    // Get section details
    $sectionQuery = "SELECT * FROM enrollment_sections WHERE id = ?";
    $sectionStmt = $conn->prepare($sectionQuery);
    $sectionStmt->bind_param("i", $sectionId);
    $sectionStmt->execute();
    $section = $sectionStmt->get_result()->fetch_assoc();
    
    if (!$section) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Section not found'
        ]);
        exit;
    }
    
    // Add default academic year and format semester and year level
    $section['academic_year'] = '2025-2026';
    $section['semester'] = $section['semester'] . 'st Semester';
    
    // Format year level to show as "1st Year", "2nd Year", etc.
    $yearLevel = $section['year_level'];
    if ($yearLevel == 1) {
        $section['year_level'] = '1st Year';
    } elseif ($yearLevel == 2) {
        $section['year_level'] = '2nd Year';
    } elseif ($yearLevel == 3) {
        $section['year_level'] = '3rd Year';
    } elseif ($yearLevel == 4) {
        $section['year_level'] = '4th Year';
    } else {
        $section['year_level'] = $yearLevel . 'th Year';
    }
    
    // Get subjects for this section (ensure no duplicates)
    $subjectsQuery = "SELECT DISTINCT subject_code, subject_description as subject_name, units, type, days, start_time, end_time, room, instructor
                       FROM enrollment_subjects 
                       WHERE section_id = ?
                       ORDER BY subject_code";
    $subjectsStmt = $conn->prepare($subjectsQuery);
    $subjectsStmt->bind_param("i", $sectionId);
    $subjectsStmt->execute();
    $subjects = $subjectsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get student information
    $studentId = $_SESSION['admission_user_id'];
    $studentQuery = "SELECT au.first_name, au.middle_name, au.last_name, au.suffix, au.email,
                            app.cellphone, app.gender, app.address, aps.student_id as student_number
                     FROM admission_users au
                     INNER JOIN approved_students aps ON au.id = aps.admission_user_id
                     LEFT JOIN applicants app ON au.id = app.user_id
                     WHERE aps.admission_user_id = ?";
    
    $studentStmt = $conn->prepare($studentQuery);
    $studentStmt->bind_param("i", $studentId);
    $studentStmt->execute();
    $student = $studentStmt->get_result()->fetch_assoc();
    
    // Calculate total units
    $totalUnits = array_sum(array_column($subjects, 'units'));
    
    // Get fee structure from database - use the original numeric year level
    $feeQuery = "SELECT tuition_fee, miscellaneous_fee, laboratory_fee, installment_charge 
                  FROM fee_structures 
                  WHERE course_name LIKE '%Information Technology%' 
                  AND year_level = ? 
                  AND status = 'Active' 
                  LIMIT 1";
    
    $feeStmt = $conn->prepare($feeQuery);
    $feeStmt->bind_param("s", $yearLevel); // Use the original numeric year level
    $feeStmt->execute();
    $feeResult = $feeStmt->get_result()->fetch_assoc();
    
    // If no fee structure found, use default values
    if (!$feeResult) {
        $feeResult = [
            'miscellaneous_fee' => 4500.00,
            'laboratory_fee' => 2800.00,
            'installment_charge' => 1500.00
        ];
    }
    
    // Calculate fees based on units (₱1000 per unit for tuition)
    $calculatedTuitionFee = floatval($totalUnits) * 1000.0; // ₱1000 per unit
    $miscellaneousFee = floatval($feeResult['miscellaneous_fee'] ?? 0);
    $laboratoryFee = floatval($feeResult['laboratory_fee'] ?? 0);
    $installmentCharge = floatval($feeResult['installment_charge'] ?? 0);
    
    // Calculate totals
    $cashTotal = $calculatedTuitionFee + $miscellaneousFee + $laboratoryFee;
    $installmentTotal = $cashTotal + $installmentCharge;
    
    echo json_encode([
        'status' => 'success',
        'section' => $section,
        'subjects' => $subjects,
        'student' => $student,
        'total_units' => $totalUnits,
        'fees' => [
            'tuition_fee' => $calculatedTuitionFee,
            'miscellaneous_fee' => $miscellaneousFee,
            'laboratory_fee' => $laboratoryFee,
            'installment_charge' => $installmentCharge,
            'cash_total' => $cashTotal,
            'installment_total' => $installmentTotal
        ]
    ]);
    
} catch (Exception $e) {
    // error_log("Error in get_section_subjects.php: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
