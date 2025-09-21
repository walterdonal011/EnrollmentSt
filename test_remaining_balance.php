<?php
// Test script to verify remaining balance functionality
require_once 'db/connection.php';

echo "<h2>Testing Remaining Balance Functionality</h2>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h3>1. Testing Student Accountabilities Query</h3>";
    
    // Test the accountabilities query with a sample student
    $testStudentId = 1; // Adjust this to test with a real student ID
    
    $studentQuery = "SELECT ast.id, ast.student_id, ast.admission_user_id,
                            ec.id as enrollment_id, ec.total_fee, ec.payment_status,
                            ec.tuition_fee, ec.laboratory_fee, ec.miscellaneous_fee, 
                            ec.installment_charge, ec.enrollment_date, ec.section_code,
                            c.course_name, ec.year_level
                     FROM approved_students ast
                     LEFT JOIN enrollment_certificates ec ON ast.id = ec.student_id
                     LEFT JOIN courses c ON ec.course_code = c.course_code
                     WHERE ast.id = ?";
    
    $stmt = $pdo->prepare($studentQuery);
    $stmt->execute([$testStudentId]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($student) {
        echo "<p><strong>Student Found:</strong></p>";
        echo "<ul>";
        echo "<li>Student ID: " . $student['student_id'] . "</li>";
        echo "<li>Enrollment ID: " . $student['enrollment_id'] . "</li>";
        echo "<li>Tuition Fee: ₱" . number_format($student['tuition_fee'], 2) . "</li>";
        echo "<li>Laboratory Fee: ₱" . number_format($student['laboratory_fee'], 2) . "</li>";
        echo "<li>Miscellaneous Fee: ₱" . number_format($student['miscellaneous_fee'], 2) . "</li>";
        echo "<li>Installment Charge: ₱" . number_format($student['installment_charge'], 2) . "</li>";
        echo "<li>Payment Status: " . $student['payment_status'] . "</li>";
        echo "</ul>";
        
        // Test payment history query
        echo "<h3>2. Testing Payment History Query</h3>";
        
        $paymentsQuery = "SELECT tp.*, 
                                 CASE 
                                     WHEN tp.payment_status = 'completed' THEN 'Paid'
                                     WHEN tp.payment_status = 'partial' THEN 'Partially Paid'
                                     WHEN tp.payment_status = 'pending' THEN 'Pending'
                                     ELSE tp.payment_status
                                 END as status_display
                          FROM treasury_payments tp
                          WHERE tp.enrollment_id = ?
                          ORDER BY tp.created_at DESC";
        
        $stmt = $pdo->prepare($paymentsQuery);
        $stmt->execute([$student['enrollment_id']]);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($payments) {
            echo "<p><strong>Payment History Found:</strong></p>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>Payment ID</th><th>Amount</th><th>Type</th><th>Status</th><th>Date</th></tr>";
            
            $totalPaid = 0;
            $totalPending = 0;
            
            foreach ($payments as $payment) {
                echo "<tr>";
                echo "<td>" . $payment['id'] . "</td>";
                echo "<td>₱" . number_format($payment['payment_amount'], 2) . "</td>";
                echo "<td>" . $payment['payment_type'] . "</td>";
                echo "<td>" . $payment['status_display'] . "</td>";
                echo "<td>" . $payment['created_at'] . "</td>";
                echo "</tr>";
                
                if ($payment['payment_status'] === 'completed') {
                    $totalPaid += $payment['payment_amount'];
                } elseif ($payment['payment_status'] === 'pending') {
                    $totalPending += $payment['payment_amount'];
                }
            }
            
            echo "</table>";
            
            echo "<p><strong>Payment Summary:</strong></p>";
            echo "<ul>";
            echo "<li>Total Paid: ₱" . number_format($totalPaid, 2) . "</li>";
            echo "<li>Total Pending: ₱" . number_format($totalPending, 2) . "</li>";
            echo "</ul>";
            
            // Test remaining balance calculation
            echo "<h3>3. Testing Remaining Balance Calculation</h3>";
            
            $totalFee = 0;
            $remainingBalance = 0;
            
            // Check if student has installment payments
            $hasInstallmentPayments = false;
            foreach ($payments as $payment) {
                if ($payment['payment_type'] === 'installment') {
                    $hasInstallmentPayments = true;
                    break;
                }
            }
            
            if ($hasInstallmentPayments) {
                $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'] + $student['installment_charge'];
                echo "<p><strong>Installment Plan:</strong> Total Fee includes installment charge</p>";
            } else {
                $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'];
                echo "<p><strong>Full Payment:</strong> Total Fee excludes installment charge</p>";
            }
            
            $remainingBalance = $totalFee - $totalPaid;
            
            echo "<p><strong>Balance Calculation:</strong></p>";
            echo "<ul>";
            echo "<li>Total Fee: ₱" . number_format($totalFee, 2) . "</li>";
            echo "<li>Total Paid: ₱" . number_format($totalPaid, 2) . "</li>";
            echo "<li>Remaining Balance: ₱" . number_format($remainingBalance, 2) . "</li>";
            echo "</ul>";
            
            if ($remainingBalance <= 0) {
                echo "<p style='color: green;'><strong>✓ Student has no remaining balance</strong></p>";
            } else {
                echo "<p style='color: orange;'><strong>⚠ Student has remaining balance of ₱" . number_format($remainingBalance, 2) . "</strong></p>";
            }
            
        } else {
            echo "<p><strong>No Payment History Found</strong></p>";
            
            // Calculate initial balance
            $totalFee = $student['tuition_fee'] + $student['laboratory_fee'] + $student['miscellaneous_fee'];
            echo "<p><strong>Initial Balance:</strong> ₱" . number_format($totalFee, 2) . " (No payments made yet)</p>";
        }
        
    } else {
        echo "<p style='color: red;'><strong>No student found with ID: $testStudentId</strong></p>";
        echo "<p>Please adjust the testStudentId variable to test with a real student.</p>";
    }
    
    echo "<h3>4. Database Schema Check</h3>";
    
    // Check if required tables exist
    $tables = ['approved_students', 'enrollment_certificates', 'treasury_payments', 'courses'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "<p>✓ Table <strong>$table</strong> exists with <strong>$count</strong> records</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>✗ Table <strong>$table</strong> does not exist or has errors</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><em>Test completed. Check the output above to verify remaining balance functionality.</em></p>";
?>
