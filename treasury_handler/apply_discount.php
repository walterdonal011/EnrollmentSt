<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $discountId = $_POST['discount_id'] ?? '';
    $studentId = $_POST['student_id'] ?? '';
    $reason = $_POST['reason'] ?? '';
    
    if (empty($discountId) || empty($studentId)) {
        echo json_encode(['success' => false, 'message' => 'Discount ID and Student ID are required']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Start transaction
        $pdo->beginTransaction();
        
        // Check if student exists
        $checkStudentSql = "SELECT id, student_id, first_name, last_name FROM students WHERE id = ? OR student_id = ?";
        $stmt = $pdo->prepare($checkStudentSql);
        $stmt->execute([$studentId, $studentId]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Student not found']);
            exit();
        }
        
        // Get discount details
        $discountSql = "SELECT * FROM discounts WHERE id = ? AND status = 'Active'";
        $stmt = $pdo->prepare($discountSql);
        $stmt->execute([$discountId]);
        $discount = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$discount) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Discount not found or inactive']);
            exit();
        }
        
        // Create student_discounts table if it doesn't exist
        $createTableSql = "CREATE TABLE IF NOT EXISTS student_discounts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            discount_id INT NOT NULL,
            discount_amount DECIMAL(10,2) NOT NULL,
            applied_amount DECIMAL(10,2) NOT NULL,
            reason TEXT,
            status ENUM('Applied', 'Cancelled') DEFAULT 'Applied',
            applied_by VARCHAR(100) NOT NULL,
            applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            FOREIGN KEY (discount_id) REFERENCES discounts(id) ON DELETE CASCADE
        )";
        
        $pdo->exec($createTableSql);
        
        // Calculate discount amount based on type
        $discountAmount = 0;
        if ($discount['discount_type'] === 'Percentage') {
            // Get student's current assessment total
            $assessmentSql = "SELECT total_amount FROM student_assessments WHERE student_id = ? ORDER BY created_at DESC LIMIT 1";
            $stmt = $pdo->prepare($assessmentSql);
            $stmt->execute([$student['id']]);
            $assessment = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($assessment) {
                $discountAmount = ($assessment['total_amount'] * $discount['discount_value']) / 100;
            }
        } else {
            $discountAmount = $discount['discount_value'];
        }
        
        // Insert discount application
        $insertSql = "INSERT INTO student_discounts 
                        (student_id, discount_id, discount_amount, applied_amount, reason, applied_by) 
                     VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($insertSql);
        $stmt->execute([
            $student['id'],
            $discountId,
            $discountAmount,
            $discountAmount,
            $reason,
            $_SESSION['admission_name'] ?? 'Registrar'
        ]);
        
        // Update student assessment with discount if exists
        if ($discountAmount > 0) {
            $updateAssessmentSql = "UPDATE student_assessments 
                                   SET total_amount = total_amount - ?, 
                                       updated_at = CURRENT_TIMESTAMP 
                                   WHERE student_id = ? 
                                   AND id = (SELECT MAX(id) FROM student_assessments WHERE student_id = ?)";
            
            $stmt = $pdo->prepare($updateAssessmentSql);
            $stmt->execute([$discountAmount, $student['id'], $student['id']]);
        }
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Discount applied successfully',
            'discount_amount' => $discountAmount
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 