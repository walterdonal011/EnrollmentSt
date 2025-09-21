<?php
session_start();
require_once '../db/connection.php';
require_once('../Resources/fpdf/fpdf.php'); // You must have FPDF in Resources/fpdf/

$user_id = $_SESSION['admission_user_id'] ?? null;
if (!$user_id) {
    die('User not logged in.');
}

// Fetch application details
$stmt = $conn->prepare('SELECT a.id AS applicant_id, a.desired_course, a.created_at, au.status, au.email, au.first_name, au.last_name FROM applicants a JOIN admission_users au ON a.user_id = au.id WHERE a.user_id = ? ORDER BY a.id DESC LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    die('No application found.');
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'NCST Application Receipt', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Ln(5);
$pdf->Cell(0, 10, 'Application ID: ' . $row['applicant_id'], 0, 1);
$pdf->Cell(0, 10, 'Name: ' . $row['first_name'] . ' ' . $row['last_name'], 0, 1);
$pdf->Cell(0, 10, 'Email: ' . $row['email'], 0, 1);
$pdf->Cell(0, 10, 'Course: ' . $row['desired_course'], 0, 1);
$pdf->Cell(0, 10, 'Status: ' . ucfirst($row['status']), 0, 1);
$pdf->Cell(0, 10, 'Submitted: ' . date('F d, Y', strtotime($row['created_at'])), 0, 1);
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'QR Code (for verification):', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 10, '[QR CODE HERE]', 0, 1); // Placeholder
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 8, "This receipt serves as proof of your application. Please keep it for your records.\nFor any inquiries, contact admissions@ncst.edu.ph.");
$pdf->Output('I', 'NCST_Application_Receipt.pdf');
exit; 