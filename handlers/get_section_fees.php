<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admission_user_id']) || !isset($_SESSION['student_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'User not authenticated'
    ]);
    exit;
}

try {
    $sectionCode = $_GET['section_code'] ?? null;
    
    if (!$sectionCode) {
        echo json_encode(['success' => false, 'message' => 'Section code is required']);
        exit;
    }
    
    // Get section details to determine year level and course
    $sectionQuery = "SELECT * FROM enrollment_sections WHERE section_code = ?";
    $sectionStmt = $conn->prepare($sectionQuery);
    $sectionStmt->bind_param("s", $sectionCode);
    $sectionStmt->execute();
    $section = $sectionStmt->get_result()->fetch_assoc();
    
    if (!$section) {
        echo json_encode(['success' => false, 'message' => 'Section not found']);
        exit;
    }
    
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
    
    // Get fee structure based on year level and course
    $feeQuery = "SELECT * FROM fee_structures WHERE year_level = ? AND course_name LIKE ? LIMIT 1";
    $feeStmt = $conn->prepare($feeQuery);
    $coursePattern = '%' . $courseName . '%';
    $feeStmt->bind_param("ss", $yearLevelText, $coursePattern);
    $feeStmt->execute();
    $feeStructure = $feeStmt->get_result()->fetch_assoc();
    
    if ($feeStructure) {
        // Calculate tuition fee based on configured per-unit amount
        $tuitionPerUnit = 1000.00;

        // Prefer calculating units directly from enrollment_subjects for the section.
        // Some seed data may contain duplicate rows per subject_code; group by subject_code
        // and sum a single unit value per subject to avoid double-counting.
        $unitsQuery = "SELECT SUM(t.units) AS total_units FROM (SELECT esub.subject_code, MAX(esub.units) AS units FROM enrollment_subjects esub INNER JOIN enrollment_sections s ON esub.section_id = s.id WHERE s.section_code = ? GROUP BY esub.subject_code) t";
        $unitsStmt = $conn->prepare($unitsQuery);
        $unitsStmt->bind_param('s', $sectionCode);
        $unitsStmt->execute();
        $unitsRow = $unitsStmt->get_result()->fetch_assoc();
        $totalUnits = (float) ($unitsRow['total_units'] ?? 0);
        
        // If not yet backfilled, fallback to curriculum tables by course/year level
        if ($totalUnits <= 0.0) {
            $fallbackUnitsQuery = '';
            if ($section['course'] === 'BSIT' && $section['year_level'] === '1') {
                $fallbackUnitsQuery = "SELECT SUM(units) as total_units FROM bsit_1y_1s_subjects";
            } elseif ($section['course'] === 'BSIT' && $section['year_level'] === '2') {
                $fallbackUnitsQuery = "SELECT SUM(units) as total_units FROM bsit_2y_1s_subjects";
            } elseif ($section['course'] === 'BSIT' && $section['year_level'] === '3') {
                $fallbackUnitsQuery = "SELECT SUM(units) as total_units FROM bsit_3y_1s_subjects";
            } elseif ($section['course'] === 'BSIT' && $section['year_level'] === '4') {
                $fallbackUnitsQuery = "SELECT SUM(units) as total_units FROM bsit_4y_1s_subjects";
            }
            if ($fallbackUnitsQuery) {
                $unitsStmt2 = $conn->prepare($fallbackUnitsQuery);
                $unitsStmt2->execute();
                $unitsRow2 = $unitsStmt2->get_result()->fetch_assoc();
                $totalUnits = (float) ($unitsRow2['total_units'] ?? 0);
            }
        }
        
        // Calculate tuition fee per units
        $tuitionFee = $totalUnits * $tuitionPerUnit;
        
        // Calculate cash total with dynamic tuition
        $cashTotal = $tuitionFee + $feeStructure['laboratory_fee'] + $feeStructure['miscellaneous_fee'];
        
        // Calculate installment total
        $installmentTotal = $cashTotal + $feeStructure['installment_charge'];
        
        echo json_encode([
            'success' => true,
            'fees' => [
                'tuition_fee' => $tuitionFee,
                'laboratory_fee' => $feeStructure['laboratory_fee'],
                'miscellaneous_fee' => $feeStructure['miscellaneous_fee'],
                'installment_charge' => $feeStructure['installment_charge'],
                'total_fee' => $installmentTotal,
                'cash_total' => $cashTotal,
                'total_units' => $totalUnits,
                'tuition_per_unit' => $tuitionPerUnit
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Fee structure not found for this section'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error retrieving fee structure: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
