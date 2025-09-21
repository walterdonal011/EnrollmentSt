<?php
session_start();
require_once '../db/connection.php';

    // Check if user is treasury
    if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transactionId = $input['transactionId'] ?? '';
    $receiptType = $input['receiptType'] ?? '';
    $receiptNotes = $input['receiptNotes'] ?? '';
    
    if (empty($transactionId) || empty($receiptType)) {
        echo json_encode(['success' => false, 'message' => 'Transaction ID and receipt type are required']);
        exit;
    }
    
    try {
        // Generate unique receipt number
        $receiptNumber = 'RCP-' . date('Y') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        
        // Check if receipt number already exists
        $checkStmt = $conn->prepare("SELECT id FROM payment_receipts WHERE receipt_number = ?");
        $checkStmt->bind_param("s", $receiptNumber);
        $checkStmt->execute();
        
        while ($checkStmt->get_result()->num_rows > 0) {
            $receiptNumber = 'RCP-' . date('Y') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $checkStmt->bind_param("s", $receiptNumber);
            $checkStmt->execute();
        }
        
        // Insert receipt record
        $stmt = $conn->prepare("INSERT INTO payment_receipts 
            (payment_id, receipt_number, receipt_type, receipt_notes, generated_by) 
            VALUES (?, ?, ?, ?, ?)");
        
        $stmt->bind_param("issss", 
            $transactionId,
            $receiptNumber,
            $receiptType,
            $receiptNotes,
            $_SESSION['admission_email']
        );
        
        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Failed to generate receipt']);
            exit;
        }
        
        $receiptId = $conn->insert_id;
        
        // Get receipt details with student and payment information
        $receiptStmt = $conn->prepare("
            SELECT 
                pr.id,
                pr.receipt_number,
                pr.receipt_type,
                pr.receipt_notes,
                pr.generated_at,
                sp.payment_amount,
                sp.payment_method,
                sp.payment_reference,
                sp.processed_at,
                au.first_name,
                au.middle_name,
                au.last_name,
                au.student_id,
                au.course,
                au.year_level
            FROM payment_receipts pr
            JOIN student_payments sp ON pr.payment_id = sp.id
            JOIN admission_users au ON sp.student_id = au.id
            WHERE pr.id = ?
        ");
        $receiptStmt->bind_param("i", $receiptId);
        $receiptStmt->execute();
        $receiptResult = $receiptStmt->get_result();
        $receipt = $receiptResult->fetch_assoc();
        
        $receiptData = [
            'id' => $receipt['id'],
            'receipt_number' => $receipt['receipt_number'],
            'receipt_type' => $receipt['receipt_type'],
            'receipt_notes' => $receipt['receipt_notes'],
            'receipt_date' => date('F j, Y g:i A', strtotime($receipt['generated_at'])),
            'payment_amount' => $receipt['payment_amount'],
            'payment_method' => $receipt['payment_method'],
            'payment_reference' => $receipt['payment_reference'],
            'transaction_id' => $transactionId,
            'student_name' => trim($receipt['first_name'] . ' ' . $receipt['middle_name'] . ' ' . $receipt['last_name']),
            'student_id' => $receipt['student_id'],
            'course' => $receipt['course'],
            'year_level' => $receipt['year_level']
        ];
        
        echo json_encode([
            'success' => true,
            'message' => 'Receipt generated successfully',
            'receipt' => $receiptData
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 