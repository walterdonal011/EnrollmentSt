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
        
        // Get total approved students
        $totalStudentsSql = "SELECT COUNT(*) as total FROM approved_students";
        $stmt = $pdo->prepare($totalStudentsSql);
        $stmt->execute();
        $totalStudents = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Get enrolled students
        $enrolledStudentsSql = "SELECT COUNT(*) as enrolled FROM approved_students 
                               WHERE status = 'active'";
        $stmt = $pdo->prepare($enrolledStudentsSql);
        $stmt->execute();
        $enrolledStudents = $stmt->fetch(PDO::FETCH_ASSOC)['enrolled'];
        
        // Get pending students
        $pendingStudentsSql = "SELECT COUNT(*) as pending FROM approved_students 
                              WHERE status = 'pending'";
        $stmt = $pdo->prepare($pendingStudentsSql);
        $stmt->execute();
        $pendingStudents = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];
        
        // Get active students (recent activity)
        $activeStudentsSql = "SELECT COUNT(*) as active FROM approved_students 
                             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $pdo->prepare($activeStudentsSql);
        $stmt->execute();
        $activeStudents = $stmt->fetch(PDO::FETCH_ASSOC)['active'];
        
        $statistics = [
            'total_students' => (int)$totalStudents,
            'enrolled_students' => (int)$enrolledStudents,
            'pending_students' => (int)$pendingStudents,
            'active_students' => (int)$activeStudents
        ];
        
        echo json_encode(['success' => true, 'statistics' => $statistics]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?> 