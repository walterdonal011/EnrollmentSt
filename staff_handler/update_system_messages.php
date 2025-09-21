<?php
session_start();
require_once '../db/connection.php';

// Check if user is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $welcomeMessage = $input['welcomeMessage'] ?? '';
    $applicationStatusMessage = $input['applicationStatusMessage'] ?? '';
    $documentVerificationMessage = $input['documentVerificationMessage'] ?? '';
    $emailNotifications = $input['emailNotifications'] ?? false;
    $smsNotifications = $input['smsNotifications'] ?? false;
    
    try {
        // Check if system_messages table exists, if not create it
        $createTableSQL = "CREATE TABLE IF NOT EXISTS system_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            welcome_message TEXT,
            application_status_message TEXT,
            document_verification_message TEXT,
            email_notifications BOOLEAN DEFAULT FALSE,
            sms_notifications BOOLEAN DEFAULT FALSE,
            updated_by VARCHAR(255),
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        $conn->query($createTableSQL);
        
        // Check if there's an existing record
        $checkStmt = $conn->prepare("SELECT id FROM system_messages LIMIT 1");
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing record
            $updateStmt = $conn->prepare("UPDATE system_messages SET 
                welcome_message = ?, 
                application_status_message = ?, 
                document_verification_message = ?, 
                email_notifications = ?, 
                sms_notifications = ?, 
                updated_by = ? 
                WHERE id = 1");
            $updateStmt->bind_param("sssiss", 
                $welcomeMessage, 
                $applicationStatusMessage, 
                $documentVerificationMessage, 
                $emailNotifications, 
                $smsNotifications, 
                $_SESSION['admission_email']
            );
        } else {
            // Insert new record
            $insertStmt = $conn->prepare("INSERT INTO system_messages 
                (welcome_message, application_status_message, document_verification_message, email_notifications, sms_notifications, updated_by) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $insertStmt->bind_param("sssiss", 
                $welcomeMessage, 
                $applicationStatusMessage, 
                $documentVerificationMessage, 
                $emailNotifications, 
                $smsNotifications, 
                $_SESSION['admission_email']
            );
        }
        
        if (isset($updateStmt) && $updateStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'System messages updated successfully']);
        } elseif (isset($insertStmt) && $insertStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'System messages created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update system messages']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 