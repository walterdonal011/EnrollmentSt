<?php
session_start();
require_once '../db/connection.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admission_user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit();
}

$user_id = $_SESSION['admission_user_id'];

try {
    // Get applicant ID
    $stmt = $conn->prepare("SELECT id FROM applicants WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'No applicant record found']);
        exit();
    }
    
    $applicant = $result->fetch_assoc();
    $applicant_id = $applicant['id'];
    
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
    
    // Determine document status using the same logic as staff portal
    $document_status = 'pending';
    if ($verified_count == $total_required && $total_required > 0) {
        $document_status = 'verified';
    } elseif ($verified_count > 0) {
        $document_status = 'partially_verified';
    }
    
    echo json_encode([
        'success' => true,
        'document_status' => $document_status,
        'verified_count' => $verified_count,
        'total_required' => $total_required,
        'is_transferee' => $is_transferee
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?> 