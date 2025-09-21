<?php
// Suppress error output to prevent HTML in JSON response
error_reporting(0);
ini_set('display_errors', 0);

// Set JSON content type header
header('Content-Type: application/json');

session_start();

try {
    require_once '../db/connection.php';
    
    // Check if user is treasury
    if (!isset($_SESSION['is_treasury']) || $_SESSION['is_treasury'] !== true) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit();
    }

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create discounts table if it doesn't exist
    $createTableSql = "CREATE TABLE IF NOT EXISTS discounts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        discount_name VARCHAR(100) NOT NULL,
        discount_type ENUM('Percentage', 'Fixed Amount') NOT NULL,
        discount_value DECIMAL(10,2) NOT NULL,
        eligibility_criteria TEXT,
        status ENUM('Active', 'Inactive') DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($createTableSql);
    
    // Get discounts
    $sql = "SELECT 
                id,
                discount_name,
                discount_type,
                discount_value,
                eligibility_criteria,
                status,
                created_at,
                updated_at
            FROM discounts 
            ORDER BY discount_name";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $discounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // If no discounts exist, create some sample data
    if (empty($discounts)) {
        $sampleDiscounts = [
            ['discount_name' => 'Academic Excellence Scholarship', 'discount_type' => 'Percentage', 'discount_value' => 25.00, 'eligibility_criteria' => 'Students with GPA 1.5 or better'],
            ['discount_name' => 'Sibling Discount', 'discount_type' => 'Percentage', 'discount_value' => 10.00, 'eligibility_criteria' => 'Students with siblings enrolled in the same school'],
            ['discount_name' => 'Early Payment Discount', 'discount_type' => 'Percentage', 'discount_value' => 5.00, 'eligibility_criteria' => 'Payment made before the deadline'],
            ['discount_name' => 'Athletic Scholarship', 'discount_type' => 'Fixed Amount', 'discount_value' => 5000.00, 'eligibility_criteria' => 'Student athletes representing the school'],
            ['discount_name' => 'Financial Aid Grant', 'discount_type' => 'Fixed Amount', 'discount_value' => 3000.00, 'eligibility_criteria' => 'Students with demonstrated financial need']
        ];
        
        $insertSql = "INSERT INTO discounts (discount_name, discount_type, discount_value, eligibility_criteria, status) VALUES (?, ?, ?, ?, 'Active')";
        $stmt = $pdo->prepare($insertSql);
        
        foreach ($sampleDiscounts as $discount) {
            $stmt->execute([
                $discount['discount_name'],
                $discount['discount_type'],
                $discount['discount_value'],
                $discount['eligibility_criteria']
            ]);
        }
        
        // Fetch the newly created discounts
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $discounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    echo json_encode(['success' => true, 'discounts' => $discounts]);
    
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 