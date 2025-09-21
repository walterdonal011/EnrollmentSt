<?php
session_start();
require_once '../db/connection.php';

// Check if user is logged in and is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'mark_submitted':
        markDocumentSubmitted();
        break;
    case 'verify_document':
        verifyDocument();
        break;
    case 'reject_document':
        rejectDocument();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function markDocumentSubmitted() {
    global $conn;
    
    $applicant_id = intval($_POST['applicant_id'] ?? 0);
    $document_type_id = intval($_POST['document_type_id'] ?? 0);
    
    if ($applicant_id <= 0 || $document_type_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid applicant or document type ID']);
        return;
    }
    
    try {
        // Check if document already exists
        $stmt = $conn->prepare("SELECT id FROM applicant_documents WHERE applicant_id = ? AND document_type_id = ?");
        $stmt->bind_param("ii", $applicant_id, $document_type_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Document already exists, update status
            $stmt = $conn->prepare("UPDATE applicant_documents SET status = 'pending', uploaded_at = NOW() WHERE applicant_id = ? AND document_type_id = ?");
            $stmt->bind_param("ii", $applicant_id, $document_type_id);
        } else {
            // Create new document record
            $stmt = $conn->prepare("INSERT INTO applicant_documents (applicant_id, document_type_id, status, uploaded_at, file_path) VALUES (?, ?, 'pending', NOW(), 'manual_submission')");
            $stmt->bind_param("ii", $applicant_id, $document_type_id);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Document marked as submitted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark document as submitted']);
        }
        
        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function verifyDocument() {
    global $conn;
    
    $document_id = intval($_POST['document_id'] ?? 0);
    $remarks = $_POST['remarks'] ?? '';
    
    if ($document_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid document ID']);
        return;
    }
    
    try {
        $stmt = $conn->prepare("UPDATE applicant_documents SET status = 'verified', remarks = ? WHERE id = ?");
        $stmt->bind_param("si", $remarks, $document_id);
        
        if ($stmt->execute()) {
            // Update overall document status
            updateOverallDocumentStatus($document_id);
            echo json_encode(['success' => true, 'message' => 'Document verified successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to verify document']);
        }
        
        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function rejectDocument() {
    global $conn;
    
    $document_id = intval($_POST['document_id'] ?? 0);
    $remarks = $_POST['remarks'] ?? '';
    
    if ($document_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid document ID']);
        return;
    }
    
    try {
        $stmt = $conn->prepare("UPDATE applicant_documents SET status = 'rejected', remarks = ? WHERE id = ?");
        $stmt->bind_param("si", $remarks, $document_id);
        
        if ($stmt->execute()) {
            // Update overall document status
            updateOverallDocumentStatus($document_id);
            echo json_encode(['success' => true, 'message' => 'Document rejected successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to reject document']);
        }
        
        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function updateOverallDocumentStatus($document_id) {
    global $conn;
    
    try {
        // Get applicant_id from the document
        $stmt = $conn->prepare("SELECT applicant_id FROM applicant_documents WHERE id = ?");
        $stmt->bind_param("i", $document_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return;
        }
        
        $doc_data = $result->fetch_assoc();
        $applicant_id = $doc_data['applicant_id'];
        
        // Get user_id from applicant
        $stmt = $conn->prepare("SELECT user_id FROM applicants WHERE id = ?");
        $stmt->bind_param("i", $applicant_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return;
        }
        
        $applicant_data = $result->fetch_assoc();
        $user_id = $applicant_data['user_id'];
        
        // Get applicant's transferee status
        $stmt = $conn->prepare("SELECT is_transferee FROM applicants WHERE id = ?");
        $stmt->bind_param("i", $applicant_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $is_transferee = 0;
        if ($result->num_rows > 0) {
            $applicant_info = $result->fetch_assoc();
            $is_transferee = $applicant_info['is_transferee'] ?? 0;
        }
        
        // Count total required documents based on transferee status
        if ($is_transferee) {
            // Transferees get both freshman documents (for_transferee = 0) and transferee documents (for_transferee = 1)
            $stmt = $conn->prepare("SELECT COUNT(*) as total_required FROM document_types WHERE is_required = 1 AND for_transferee IN (0, 1)");
        } else {
            // Freshmen only get freshman documents (for_transferee = 0)
            $stmt = $conn->prepare("SELECT COUNT(*) as total_required FROM document_types WHERE is_required = 1 AND for_transferee = 0");
        }
        $stmt->execute();
        $total_required = $stmt->get_result()->fetch_assoc()['total_required'];
        
        // Count verified required documents for this applicant
        if ($is_transferee) {
            // Transferees get both freshman documents (for_transferee = 0) and transferee documents (for_transferee = 1)
            $stmt = $conn->prepare("SELECT COUNT(*) as verified_count FROM applicant_documents ad 
                                   JOIN document_types dt ON ad.document_type_id = dt.id 
                                   WHERE ad.applicant_id = ? AND ad.status = 'verified' AND dt.is_required = 1 AND dt.for_transferee IN (0, 1)");
        } else {
            // Freshmen only get freshman documents (for_transferee = 0)
            $stmt = $conn->prepare("SELECT COUNT(*) as verified_count FROM applicant_documents ad 
                                   JOIN document_types dt ON ad.document_type_id = dt.id 
                                   WHERE ad.applicant_id = ? AND ad.status = 'verified' AND dt.is_required = 1 AND dt.for_transferee = 0");
        }
        $stmt->bind_param("i", $applicant_id);
        $stmt->execute();
        $verified_count = $stmt->get_result()->fetch_assoc()['verified_count'];
        
        // Update document_status in admission_users table
        $document_status = 'pending';
        if ($verified_count == $total_required && $total_required > 0) {
            $document_status = 'verified';
        } elseif ($verified_count > 0) {
            $document_status = 'partially_verified';
        }
        
        $stmt = $conn->prepare("UPDATE admission_users SET document_status = ? WHERE id = ?");
        $stmt->bind_param("si", $document_status, $user_id);
        $stmt->execute();
        
    } catch (Exception $e) {
        // Log error but don't fail the main operation
        error_log("Error updating overall document status: " . $e->getMessage());
    }
}

$conn->close();
?> 