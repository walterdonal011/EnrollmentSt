<?php
session_start();
require_once '../db/connection.php';
require_once('../Resources/fpdf/fpdf.php'); // You must have FPDF in Resources/fpdf/

$user_id = $_SESSION['admission_user_id'] ?? null;
if (!$user_id) {
    die('User not logged in.');
}

// Fetch application details with more comprehensive information
$stmt = $conn->prepare('
    SELECT 
        a.id AS applicant_id, 
        a.desired_course, 
        a.created_at,
        a.first_name,
        a.last_name,
        a.middle_name,
        a.suffix,
        a.email,
        au.status,
        au.document_status
    FROM applicants a 
    JOIN admission_users au ON a.user_id = au.id 
    WHERE a.user_id = ? 
    ORDER BY a.id DESC LIMIT 1
');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    die('No application found.');
}

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 18);

// Header
$pdf->Cell(0, 10, 'NCST Application Status Report', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Generated on: ' . date('F d, Y g:i A'), 0, 1, 'C');
$pdf->Ln(10);

// Application Information
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, 'Application Information', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Ln(5);

// Applicant Name
$full_name = $row['first_name'];
if (!empty($row['middle_name'])) {
    $full_name .= ' ' . $row['middle_name'];
}
$full_name .= ' ' . $row['last_name'];
if (!empty($row['suffix'])) {
    $full_name .= ' ' . $row['suffix'];
}

$pdf->Cell(50, 8, 'Application ID:', 0, 0);
$pdf->Cell(0, 8, $row['applicant_id'], 0, 1);
$pdf->Cell(50, 8, 'Full Name:', 0, 0);
$pdf->Cell(0, 8, $full_name, 0, 1);
$pdf->Cell(50, 8, 'Email:', 0, 0);
$pdf->Cell(0, 8, $row['email'], 0, 1);
$pdf->Cell(50, 8, 'Desired Course:', 0, 0);
$pdf->Cell(0, 8, $row['desired_course'], 0, 1);
$pdf->Cell(50, 8, 'Date Submitted:', 0, 0);
$pdf->Cell(0, 8, date('F d, Y', strtotime($row['created_at'])), 0, 1);

$pdf->Ln(10);

// Status Information
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, 'Application Status', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Ln(5);

// Overall Status
$pdf->Cell(50, 8, 'Overall Status:', 0, 0);
$status_text = ucfirst($row['status']);
$pdf->Cell(0, 8, $status_text, 0, 1);

// Document Status
$pdf->Cell(50, 8, 'Document Status:', 0, 0);
$doc_status = ucfirst(str_replace('_', ' ', $row['document_status']));
$pdf->Cell(0, 8, $doc_status, 0, 1);



$pdf->Ln(10);

// Status Descriptions
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Status Descriptions:', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Ln(5);

$pdf->MultiCell(0, 6, '• Overall Status: Indicates whether your application has been approved, rejected, or is still pending review.', 0, 'L');
$pdf->MultiCell(0, 6, '• Document Status: Shows the verification status of your submitted documents (pending, verified, rejected, or partially verified).', 0, 'L');


$pdf->Ln(10);

// Next Steps
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Next Steps:', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Ln(5);

$pdf->MultiCell(0, 6, '1. Submit Documents: Visit the NCST Admissions Office to submit all required documents physically.', 0, 'L');
$pdf->MultiCell(0, 6, '2. Review Process: Your application and documents will be reviewed by the admissions committee.', 0, 'L');
$pdf->MultiCell(0, 6, '3. Notification: You will receive a notification in your admission account once all processes are completed.', 0, 'L');
$pdf->MultiCell(0, 6, '4. Enrollment: If approved, you will receive detailed enrollment instructions and next steps.', 0, 'L');

$pdf->Ln(10);

// Contact Information
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Contact Information:', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Ln(5);

$pdf->Cell(0, 6, 'Admissions Office:', 0, 1);
$pdf->Cell(0, 6, 'Phone: (046) 416-6278', 0, 1);
$pdf->Cell(0, 6, 'Email: admissions@ncst.edu.ph', 0, 1);
$pdf->Cell(0, 6, 'Hours: Monday - Saturday, 8:00 AM - 5:00 PM', 0, 1);

$pdf->Ln(5);

$pdf->Cell(0, 6, 'Student Services:', 0, 1);
$pdf->Cell(0, 6, 'Phone: (046) 416-6279', 0, 1);
$pdf->Cell(0, 6, 'Email: studentservices@ncst.edu.ph', 0, 1);
$pdf->Cell(0, 6, 'Hours: Monday - Friday, 8:00 AM - 5:00 PM', 0, 1);

$pdf->Ln(10);

// Footer
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 6, 'This document is generated automatically by the NCST Enrollment System.', 0, 1, 'C');
$pdf->Cell(0, 6, 'For the most up-to-date information, please log in to your admission account.', 0, 1, 'C');

$pdf->Output('I', 'NCST_Application_Status.pdf');
exit;

