<?php
session_start();
require_once '../db/connection.php';

// Check if user is treasury
if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportType = $_POST['report_type'] ?? '';
    $dateRange = $_POST['date_range'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $format = $_POST['format'] ?? 'pdf';
    
    if (empty($reportType) || empty($dateRange)) {
        echo json_encode(['success' => false, 'message' => 'Report type and date range are required']);
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Set date range based on selection
        switch ($dateRange) {
            case 'current_month':
                $startDate = date('Y-m-01');
                $endDate = date('Y-m-t');
                break;
            case 'last_month':
                $startDate = date('Y-m-01', strtotime('-1 month'));
                $endDate = date('Y-m-t', strtotime('-1 month'));
                break;
            case 'current_year':
                $startDate = date('Y-01-01');
                $endDate = date('Y-12-31');
                break;
            case 'last_year':
                $startDate = date('Y-01-01', strtotime('-1 year'));
                $endDate = date('Y-12-31', strtotime('-1 year'));
                break;
            case 'custom':
                if (empty($startDate) || empty($endDate)) {
                    echo json_encode(['success' => false, 'message' => 'Start date and end date are required for custom range']);
                    exit();
                }
                break;
            default:
                $startDate = date('Y-m-01');
                $endDate = date('Y-m-t');
        }
        
        // Generate report based on type
        $reportData = [];
        $reportTitle = '';
        
        switch ($reportType) {
            case 'revenue_summary':
                $reportTitle = 'Revenue Summary Report';
                $sql = "SELECT 
                            DATE(payment_date) as date,
                            SUM(amount) as daily_revenue,
                            COUNT(*) as payment_count
                        FROM student_payments 
                        WHERE status = 'Paid' 
                        AND payment_date BETWEEN ? AND ?
                        GROUP BY DATE(payment_date)
                        ORDER BY date";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
                
            case 'payment_report':
                $reportTitle = 'Payment Report';
                $sql = "SELECT 
                            sp.receipt_number,
                            sp.amount,
                            sp.payment_method,
                            sp.payment_date,
                            sp.status,
                            CONCAT(s.first_name, ' ', s.last_name) as student_name,
                            s.student_id,
                            s.course
                        FROM student_payments sp
                        JOIN students s ON sp.student_id = s.id
                        WHERE sp.payment_date BETWEEN ? AND ?
                        ORDER BY sp.payment_date DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
                
            case 'discount_report':
                $reportTitle = 'Discount Report';
                $sql = "SELECT 
                            sd.discount_amount,
                            sd.applied_date,
                            sd.reason,
                            CONCAT(s.first_name, ' ', s.last_name) as student_name,
                            s.student_id,
                            d.discount_name,
                            d.discount_type
                        FROM student_discounts sd
                        JOIN students s ON sd.student_id = s.id
                        JOIN discounts d ON sd.discount_id = d.id
                        WHERE sd.applied_date BETWEEN ? AND ?
                        ORDER BY sd.applied_date DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
                
            case 'outstanding_balance':
                $reportTitle = 'Outstanding Balance Report';
                $sql = "SELECT 
                            s.student_id,
                            CONCAT(s.first_name, ' ', s.last_name) as student_name,
                            s.course,
                            s.year_level,
                            sa.total_amount as assessment_amount,
                            COALESCE(sp.total_paid, 0) as total_paid,
                            (sa.total_amount - COALESCE(sp.total_paid, 0)) as outstanding_balance
                        FROM students s
                        LEFT JOIN student_assessments sa ON s.id = sa.student_id 
                            AND sa.id = (SELECT MAX(id) FROM student_assessments WHERE student_id = s.id)
                        LEFT JOIN (
                            SELECT student_id, SUM(amount) as total_paid 
                            FROM student_payments 
                            WHERE status = 'Paid' 
                            GROUP BY student_id
                        ) sp ON s.id = sp.student_id
                        WHERE sa.total_amount > COALESCE(sp.total_paid, 0)
                        ORDER BY outstanding_balance DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
                
            case 'monthly_summary':
                $reportTitle = 'Monthly Summary Report';
                $sql = "SELECT 
                            YEAR(payment_date) as year,
                            MONTH(payment_date) as month,
                            SUM(amount) as total_revenue,
                            COUNT(*) as payment_count,
                            AVG(amount) as average_payment
                        FROM student_payments 
                        WHERE status = 'Paid' 
                        AND payment_date BETWEEN ? AND ?
                        GROUP BY YEAR(payment_date), MONTH(payment_date)
                        ORDER BY year DESC, month DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$startDate, $endDate]);
                $reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid report type']);
                exit();
        }
        
        // Create reports directory if it doesn't exist
        $reportsDir = '../uploads/reports/';
        if (!file_exists($reportsDir)) {
            mkdir($reportsDir, 0755, true);
        }
        
        // Generate filename
        $timestamp = date('Y-m-d_H-i-s');
        $filename = strtolower(str_replace(' ', '_', $reportType)) . '_' . $timestamp;
        
        $reportUrl = '';
        
        switch ($format) {
            case 'csv':
                $filename .= '.csv';
                $filepath = $reportsDir . $filename;
                
                $file = fopen($filepath, 'w');
                
                // Write header
                if (!empty($reportData)) {
                    fputcsv($file, array_keys($reportData[0]));
                    
                    // Write data
                    foreach ($reportData as $row) {
                        fputcsv($file, $row);
                    }
                }
                
                fclose($file);
                $reportUrl = '../uploads/reports/' . $filename;
                break;
                
            case 'excel':
                // For Excel, we'll create a CSV file with .xls extension
                $filename .= '.xls';
                $filepath = $reportsDir . $filename;
                
                $file = fopen($filepath, 'w');
                
                // Write header
                if (!empty($reportData)) {
                    fputcsv($file, array_keys($reportData[0]), "\t");
                    
                    // Write data
                    foreach ($reportData as $row) {
                        fputcsv($file, $row, "\t");
                    }
                }
                
                fclose($file);
                $reportUrl = '../uploads/reports/' . $filename;
                break;
                
            case 'pdf':
            default:
                // For PDF, we'll create a simple text file for now
                // In a real implementation, you would use a PDF library like FPDF
                $filename .= '.txt';
                $filepath = $reportsDir . $filename;
                
                $content = $reportTitle . "\n";
                $content .= "Generated on: " . date('Y-m-d H:i:s') . "\n";
                $content .= "Date Range: " . $startDate . " to " . $endDate . "\n\n";
                
                if (!empty($reportData)) {
                    // Write header
                    $content .= implode("\t", array_keys($reportData[0])) . "\n";
                    
                    // Write data
                    foreach ($reportData as $row) {
                        $content .= implode("\t", $row) . "\n";
                    }
                } else {
                    $content .= "No data found for the specified criteria.\n";
                }
                
                file_put_contents($filepath, $content);
                $reportUrl = '../uploads/reports/' . $filename;
                break;
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Report generated successfully',
            'report_url' => $reportUrl,
            'filename' => $filename,
            'report_title' => $reportTitle,
            'date_range' => $startDate . ' to ' . $endDate
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 