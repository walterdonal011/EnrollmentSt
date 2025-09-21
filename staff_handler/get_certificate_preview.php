<?php
session_start();
header('Content-Type: application/json');
require_once '../db/connection.php';

try {
    $isAuthorized = ($_SESSION['is_registrar'] ?? false) || ($_SESSION['is_admin'] ?? false);
    if (!$isAuthorized) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $certificateId = (int)($_GET['certificate_id'] ?? 0);
    if (!$certificateId) {
        echo json_encode(['success' => false, 'message' => 'certificate_id is required']);
        exit;
    }

    $q = $conn->prepare("SELECT 
                            ec.*, 
                            aps.student_id AS student_number, 
                            au.first_name, au.middle_name, au.last_name, au.suffix,
                            app.address, app.cellphone, app.gender
                         FROM enrollment_certificates ec
                         INNER JOIN approved_students aps ON ec.student_id = aps.id
                         INNER JOIN admission_users au ON aps.admission_user_id = au.id
                         LEFT JOIN applicants app ON au.id = app.user_id
                         WHERE ec.id = ?");
    $q->bind_param('i', $certificateId);
    $q->execute();
    $cert = $q->get_result()->fetch_assoc();
    if (!$cert) {
        echo json_encode(['success' => false, 'message' => 'Certificate not found']);
        exit;
    }

    $s = $conn->prepare("SELECT * FROM enrollment_certificate_subjects WHERE certificate_id = ? ORDER BY subject_code");
    $s->bind_param('i', $certificateId);
    $s->execute();
    $subjects = $s->get_result()->fetch_all(MYSQLI_ASSOC);

    // Get fee structure from database
    $feeQuery = "SELECT tuition_fee, miscellaneous_fee, laboratory_fee, installment_charge 
                  FROM fee_structures 
                  WHERE course_name LIKE '%Information Technology%' 
                  AND year_level = ? 
                  AND status = 'Active' 
                  LIMIT 1";
    
    $feeStmt = $conn->prepare($feeQuery);
    $feeStmt->bind_param("s", $cert['year_level']);
    $feeStmt->execute();
    $feeResult = $feeStmt->get_result()->fetch_assoc();
    
    // Calculate fees based on units (₱1000 per unit for tuition)
    $calculatedTuitionFee = floatval($cert['total_units']) * 1000.0; // ₱1000 per unit
    $miscellaneousFee = floatval($feeResult['miscellaneous_fee'] ?? 0);
    $laboratoryFee = floatval($feeResult['laboratory_fee'] ?? 0);
    $installmentCharge = floatval($feeResult['installment_charge'] ?? 0);
    
    // Calculate totals
    $cashTotal = $calculatedTuitionFee + $miscellaneousFee + $laboratoryFee;
    $installmentTotal = $cashTotal + $installmentCharge;
    
    // Update certificate with calculated fees
    $cert['tuition_fee'] = $calculatedTuitionFee;
    $cert['laboratory_fee'] = $laboratoryFee;
    $cert['miscellaneous_fee'] = $miscellaneousFee;
    $cert['installment_charge'] = $installmentCharge;
    $cert['cash_total'] = $cashTotal;
    $cert['installment_total'] = $installmentTotal;

    echo json_encode([
        'success' => true,
        'certificate' => $cert,
        'subjects' => $subjects
    ]);
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

