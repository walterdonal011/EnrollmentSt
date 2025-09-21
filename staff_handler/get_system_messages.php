<?php
session_start();
require_once '../db/connection.php';

// Check if user is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Check if system_messages table exists
        $checkTableSQL = "SHOW TABLES LIKE 'system_messages'";
        $tableResult = $conn->query($checkTableSQL);
        
        if ($tableResult->num_rows === 0) {
            // Table doesn't exist, return default values
            echo json_encode([
                'success' => true,
                'messages' => [
                    'welcomeMessage' => '',
                    'applicationStatusMessage' => '',
                    'documentVerificationMessage' => '',
                    'emailNotifications' => false,
                    'smsNotifications' => false
                ]
            ]);
            exit;
        }
        
        // Get system messages
        $stmt = $conn->prepare("SELECT 
            welcome_message, 
            application_status_message, 
            document_verification_message, 
            email_notifications, 
            sms_notifications 
            FROM system_messages 
            ORDER BY updated_at DESC 
            LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $messages = $result->fetch_assoc();
            echo json_encode([
                'success' => true,
                'messages' => [
                    'welcomeMessage' => $messages['welcome_message'] ?? '',
                    'applicationStatusMessage' => $messages['application_status_message'] ?? '',
                    'documentVerificationMessage' => $messages['document_verification_message'] ?? '',
                    'emailNotifications' => (bool)$messages['email_notifications'],
                    'smsNotifications' => (bool)$messages['sms_notifications']
                ]
            ]);
        } else {
            // No records found, return default values
            echo json_encode([
                'success' => true,
                'messages' => [
                    'welcomeMessage' => '',
                    'applicationStatusMessage' => '',
                    'documentVerificationMessage' => '',
                    'emailNotifications' => false,
                    'smsNotifications' => false
                ]
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 