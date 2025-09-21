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
    
    // Create fee_structures table if it doesn't exist
    $createTableSql = "CREATE TABLE IF NOT EXISTS fee_structures (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_name VARCHAR(100) NOT NULL,
        year_level VARCHAR(20) NOT NULL,
        tuition_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        miscellaneous_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        laboratory_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        total_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        status ENUM('Active', 'Inactive') DEFAULT 'Active',
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($createTableSql);
    
    // Get fee structures
    $sql = "SELECT 
                id,
                course_name,
                year_level,
                tuition_fee,
                miscellaneous_fee,
                laboratory_fee,
                total_fee,
                status,
                description,
                created_at,
                updated_at
            FROM fee_structures 
            ORDER BY course_name, year_level";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $structures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // If no structures exist, create some sample data
    if (empty($structures)) {
        $sampleStructures = [
            ['course_name' => 'Bachelor of Science in Computer Science', 'year_level' => '1st Year', 'tuition_fee' => 25000.00, 'miscellaneous_fee' => 5000.00, 'laboratory_fee' => 3000.00],
            ['course_name' => 'Bachelor of Science in Computer Science', 'year_level' => '2nd Year', 'tuition_fee' => 25000.00, 'miscellaneous_fee' => 5000.00, 'laboratory_fee' => 3500.00],
            ['course_name' => 'Bachelor of Science in Computer Science', 'year_level' => '3rd Year', 'tuition_fee' => 25000.00, 'miscellaneous_fee' => 5000.00, 'laboratory_fee' => 4000.00],
            ['course_name' => 'Bachelor of Science in Computer Science', 'year_level' => '4th Year', 'tuition_fee' => 25000.00, 'miscellaneous_fee' => 5000.00, 'laboratory_fee' => 4500.00],
            ['course_name' => 'Bachelor of Science in Information Technology', 'year_level' => '1st Year', 'tuition_fee' => 23000.00, 'miscellaneous_fee' => 4500.00, 'laboratory_fee' => 2800.00],
            ['course_name' => 'Bachelor of Science in Information Technology', 'year_level' => '2nd Year', 'tuition_fee' => 23000.00, 'miscellaneous_fee' => 4500.00, 'laboratory_fee' => 3200.00],
            ['course_name' => 'Bachelor of Science in Information Technology', 'year_level' => '3rd Year', 'tuition_fee' => 23000.00, 'miscellaneous_fee' => 4500.00, 'laboratory_fee' => 3600.00],
            ['course_name' => 'Bachelor of Science in Information Technology', 'year_level' => '4th Year', 'tuition_fee' => 23000.00, 'miscellaneous_fee' => 4500.00, 'laboratory_fee' => 4000.00]
        ];
        
        $insertSql = "INSERT INTO fee_structures (course_name, year_level, tuition_fee, miscellaneous_fee, laboratory_fee, total_fee, status, description) VALUES (?, ?, ?, ?, ?, ?, 'Active', ?)";
        $stmt = $pdo->prepare($insertSql);
        
        foreach ($sampleStructures as $structure) {
            $totalFee = $structure['tuition_fee'] + $structure['miscellaneous_fee'] + $structure['laboratory_fee'];
            $description = "Standard fee structure for " . $structure['course_name'] . " - " . $structure['year_level'];
            
            $stmt->execute([
                $structure['course_name'],
                $structure['year_level'],
                $structure['tuition_fee'],
                $structure['miscellaneous_fee'],
                $structure['laboratory_fee'],
                $totalFee,
                $description
            ]);
        }
        
        // Fetch the newly created structures
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $structures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    echo json_encode(['success' => true, 'structures' => $structures]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 