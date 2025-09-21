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
    $enrollmentId = $_GET['enrollment_id'] ?? null;
    $studentId = $_SESSION['admission_user_id'];
    
    if (!$enrollmentId) {
        echo json_encode(['status' => 'error', 'message' => 'Enrollment ID is required']);
        exit;
    }
    
    // Get enrollment certificate details
    $certificateQuery = "SELECT ec.*, aps.student_id as student_number
                         FROM enrollment_certificates ec
                         INNER JOIN approved_students aps ON ec.student_id = aps.id
                         WHERE ec.id = ? AND aps.admission_user_id = ?";
    
    $certificateStmt = $conn->prepare($certificateQuery);
    $certificateStmt->bind_param("is", $enrollmentId, $studentId);
    $certificateStmt->execute();
    $certificate = $certificateStmt->get_result()->fetch_assoc();
    
    if (!$certificate) {
        error_log("No certificate found for enrollment ID: " . $enrollmentId . " and student ID: " . $studentId);
        echo json_encode(['status' => 'error', 'message' => 'Enrollment certificate not found']);
        exit;
    }
    
    error_log("Certificate found: " . json_encode($certificate));
    error_log("Certificate student_id: " . $certificate['student_id']);
    
    // Get subjects for this certificate from enrollment_subjects
    $subjectsQuery = "SELECT es.subject_code, es.subject_description as subject_name, es.units, es.type, es.days, es.start_time, es.end_time, es.room, es.instructor
                       FROM enrollment_subjects es
                       INNER JOIN enrollment_sections sec ON es.section_id = sec.id
                       WHERE sec.section_code = ?";
    $subjectsStmt = $conn->prepare($subjectsQuery);
    $subjectsStmt->bind_param("s", $certificate['section_code']);
    $subjectsStmt->execute();
    $subjects = $subjectsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    error_log("Subjects query: " . $subjectsQuery);
    error_log("Section code: " . $certificate['section_code']);
    error_log("Subjects found: " . count($subjects));
    
    // If no subjects found in enrollment_subjects, try to get from curriculum
    if (empty($subjects)) {
        error_log("No subjects found in enrollment_subjects, trying curriculum...");
        
        // Clean up the year level and semester for the curriculum table name
        $yearLevel = strtolower(str_replace(['st', 'nd', 'rd', 'th', ' Year', ' '], '', $certificate['year_level']));
        $semester = strtolower(str_replace(['st', 'nd', 'rd', 'th', ' Semester', ' '], '', $certificate['semester']));
        
        $curriculumTable = "bsit_{$yearLevel}y_{$semester}s_subjects";
        error_log("Curriculum table name: " . $curriculumTable);
        
        $curriculumQuery = "SELECT subject_code, subject_description as subject_name, units, 'Lecture' as type, 'TBA' as days, 'TBA' as start_time, 'TBA' as end_time, 'TBA' as room, 'TBA' as instructor
                           FROM `{$curriculumTable}`";
        try {
            error_log("Curriculum query: " . $curriculumQuery);
            $curriculumStmt = $conn->prepare($curriculumQuery);
            $curriculumStmt->execute();
            $subjects = $curriculumStmt->get_result()->fetch_all(MYSQLI_ASSOC);
            error_log("Curriculum subjects found: " . count($subjects));
        } catch (Exception $e) {
            error_log('Curriculum query failed: ' . $e->getMessage());
            $subjects = [];
        }
    }

    // Determine schedule window based on section's schedule_type
    $scheduleType = 'Evening';
    try {
        $secStmt = $conn->prepare("SELECT schedule_type FROM enrollment_sections WHERE section_code = ? LIMIT 1");
        if ($secStmt) {
            $secStmt->bind_param("s", $certificate['section_code']);
            $secStmt->execute();
            $row = $secStmt->get_result()->fetch_assoc();
            if ($row && !empty($row['schedule_type'])) {
                $scheduleType = ucfirst(strtolower($row['schedule_type']));
            }
            $secStmt->close();
        }
    } catch (Exception $e) {
        error_log('Certificate schedule_type lookup failed: ' . $e->getMessage());
    }

    // Subjects are now loaded directly from enrollment_subjects table
    // No need for complex conflict resolution since times are already set

    
    // Get student information based on the enrollment certificate's student_id
    $studentQuery = "SELECT au.first_name, au.middle_name, au.last_name, au.suffix, au.email,
                            app.cellphone, app.gender, app.address
                     FROM admission_users au
                     INNER JOIN approved_students aps ON au.id = aps.admission_user_id
                     LEFT JOIN applicants app ON au.id = app.user_id
                     WHERE aps.id = ?";
    
    $studentStmt = $conn->prepare($studentQuery);
    $studentStmt->bind_param("i", $certificate['student_id']);
    $studentStmt->execute();
    $student = $studentStmt->get_result()->fetch_assoc();
    
    error_log("Student query: " . $studentQuery);
    error_log("Student ID: " . $studentId);
    error_log("Student data: " . json_encode($student));
    
    // Format year level to show as "1st Year", "2nd Year", etc.
    $yearLevel = $certificate['year_level'];
    if (is_numeric($yearLevel)) {
        if ($yearLevel == 1) {
            $formattedYearLevel = '1st Year';
        } elseif ($yearLevel == 2) {
            $formattedYearLevel = '2nd Year';
        } elseif ($yearLevel == 3) {
            $formattedYearLevel = '3rd Year';
        } elseif ($yearLevel == 4) {
            $formattedYearLevel = '4th Year';
        } else {
            $formattedYearLevel = $yearLevel . 'th Year';
        }
    } else {
        $formattedYearLevel = $yearLevel;
    }
    
    // Get fee structure from database
    $feeQuery = "SELECT tuition_fee, miscellaneous_fee, laboratory_fee, installment_charge 
                  FROM fee_structures 
                  WHERE course_name LIKE '%Information Technology%' 
                  AND year_level = ? 
                  AND status = 'Active' 
                  LIMIT 1";
    
    $feeStmt = $conn->prepare($feeQuery);
    $feeStmt->bind_param("s", $formattedYearLevel);
    $feeStmt->execute();
    $feeResult = $feeStmt->get_result()->fetch_assoc();
    
    // Calculate fees based on units (₱1000 per unit for tuition)
    $calculatedTuitionFee = floatval($certificate['total_units']) * 1000.0; // ₱1000 per unit
    $miscellaneousFee = floatval($feeResult['miscellaneous_fee'] ?? 0);
    $laboratoryFee = floatval($feeResult['laboratory_fee'] ?? 0);
    $installmentCharge = floatval($feeResult['installment_charge'] ?? 0);
    
    // Calculate totals
    $cashTotal = $calculatedTuitionFee + $miscellaneousFee + $laboratoryFee;
    $installmentTotal = $cashTotal + $installmentCharge;
    
    // Prepare certificate data
    $certificateData = [
            'institution' => [
                'name' => 'NATIONAL COLLEGE OF SCIENCE AND TECHNOLOGY',
            'address' => 'Amafel Building, Aguinaldo Highway, Dasmarinas, Cavite 4114',
                'website' => 'www.ncst.edu.ph'
            ],
                         'student' => [
            'student_number' => $certificate['student_number'],
            'family_name' => $student['last_name'] ?? '',
            'given_name' => $student['first_name'] ?? '',
            'middle_name' => $student['middle_name'] ?? '',
            'address' => $student['address'] ?? '',
            'contact_no' => $student['cellphone'] ?? '',
            'gender' => $student['gender'] ?? ''
             ],
            'academic' => [
            'course_code' => $certificate['course_code'],
            'grade_level' => $formattedYearLevel,
            'semester' => $certificate['semester'],
            'school_year' => $certificate['academic_year']
            ],
            'enrollment' => [
            'enrollment_id' => $certificate['id'],
            'section_code' => $certificate['section_code'],
            'total_units' => $certificate['total_units'],
            'enrollment_date' => $certificate['enrollment_date'],
            'status' => $certificate['status']
        ],
        'subjects' => $subjects,
        'fees' => [
            'tuition_fee' => $calculatedTuitionFee,
            'laboratory_fee' => $laboratoryFee,
            'miscellaneous_fee' => $miscellaneousFee,
            'installment_charge' => $installmentCharge,
            'cash_total' => $cashTotal,
            'installment_total' => $installmentTotal
        ]
    ];
    
    error_log("Certificate data prepared:");
    error_log("Student: " . json_encode($certificateData['student']));
    error_log("Academic: " . json_encode($certificateData['academic']));
    error_log("Enrollment: " . json_encode($certificateData['enrollment']));
    error_log("Subjects count: " . count($certificateData['subjects']));
    error_log("Subjects data: " . json_encode($certificateData['subjects']));
    error_log("Fees: " . json_encode($certificateData['fees']));
    
    echo json_encode([
        'status' => 'success',
        'certificate' => $certificateData
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Error retrieving certificate: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
