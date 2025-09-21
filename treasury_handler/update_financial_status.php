<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $paymentStatus = $_POST['payment_status'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $paymentMethod = $_POST['payment_method'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    
    if (empty($studentId) || empty($paymentStatus)) {
        echo json_encode(['success' => false, 'message' => 'Student ID and payment status are required']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Start transaction
        $pdo->beginTransaction();
        
        // Check if student exists
        $checkStudentSql = "SELECT id, student_id, first_name, last_name FROM students WHERE id = ?";
        $stmt = $pdo->prepare($checkStudentSql);
        $stmt->execute([$studentId]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Student not found']);
            exit();
        }
        
        // Create student_payments table if it doesn't exist
        $createPaymentsTableSql = "CREATE TABLE IF NOT EXISTS student_payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            receipt_number VARCHAR(50) UNIQUE,
            amount DECIMAL(10,2) NOT NULL,
            payment_method VARCHAR(50) NOT NULL,
            payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status VARCHAR(20) NOT NULL,
            remarks TEXT,
            processed_by VARCHAR(100) NOT NULL,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
        )";
        
        $pdo->exec($createPaymentsTableSql);
        
        // Generate receipt number
        $receiptNumber = 'RCP-' . date('Ymd') . '-' . str_pad($studentId, 4, '0', STR_PAD_LEFT) . '-' . time();
        
        // Insert payment record if amount is provided
        if (!empty($amount) && is_numeric($amount)) {
            $insertPaymentSql = "INSERT INTO student_payments 
                                    (student_id, receipt_number, amount, payment_method, status, remarks, processed_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($insertPaymentSql);
            $stmt->execute([
                $studentId,
                $receiptNumber,
                $amount,
                $paymentMethod ?: 'Cash',
                $paymentStatus,
                $remarks,
                $_SESSION['admission_name'] ?? 'Registrar'
            ]);
        }
        
        // Update student assessment payment status if exists
        $updateAssessmentSql = "UPDATE student_assessments 
                               SET payment_status = ?, updated_at = CURRENT_TIMESTAMP 
                               WHERE student_id = ? 
                               AND id = (SELECT MAX(id) FROM student_assessments WHERE student_id = ?)";
        
        $stmt = $pdo->prepare($updateAssessmentSql);
        $stmt->execute([$paymentStatus, $studentId, $studentId]);
        
        // Update student status if payment is complete
        if ($paymentStatus === 'Paid') {
            $updateStudentSql = "UPDATE students SET status = 'Enrolled' WHERE id = ?";
            $stmt = $pdo->prepare($updateStudentSql);
            $stmt->execute([$studentId]);
        }
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Financial status updated successfully',
            'receipt_number' => $receiptNumber
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 