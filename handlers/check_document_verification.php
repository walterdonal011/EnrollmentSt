<?php
session_start();
require_once '../db/connection.php';

// Check if user is logged in and is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$user_id = intval($input['user_id'] ?? 0);

if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit;
}

try {
    // Get applicant ID from user_id
    $stmt = $conn->prepare("SELECT id, is_transferee FROM applicants WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Applicant not found']);
        exit;
    }
    
    $applicant = $result->fetch_assoc();
    $applicant_id = $applicant['id'];
    $is_transferee = $applicant['is_transferee'] ?? 0;
    
    // Get required document types based on applicant type (freshman vs transferee)
    if ($is_transferee) {
        // Transferees get both freshman documents (for_transferee = 0) and transferee documents (for_transferee = 1)
        $stmt = $conn->prepare("SELECT * FROM document_types WHERE is_required = 1 AND for_transferee IN (0, 1)");
    } else {
        // Freshmen only get freshman documents (for_transferee = 0)
        $stmt = $conn->prepare("SELECT * FROM document_types WHERE is_required = 1 AND for_transferee = 0");
    }
    $stmt->execute();
    $doc_types_result = $stmt->get_result();
    $required_documents = [];
    
    while ($doc_type = $doc_types_result->fetch_assoc()) {
        $required_documents[] = $doc_type['id'];
    }
    
    // Get applicant's uploaded documents
    $stmt = $conn->prepare("SELECT document_type_id, status FROM applicant_documents WHERE applicant_id = ?");
    $stmt->bind_param("i", $applicant_id);
    $stmt->execute();
    $docs_result = $stmt->get_result();
    
    $uploaded_docs = [];
    while ($doc = $docs_result->fetch_assoc()) {
        $uploaded_docs[$doc['document_type_id']] = $doc['status'];
    }
    
    // Check verification status
    $verified_count = 0;
    $total_required = count($required_documents);
    $missing_documents = [];
    $pending_documents = [];
    
    foreach ($required_documents as $doc_type_id) {
        if (!isset($uploaded_docs[$doc_type_id])) {
            $missing_documents[] = $doc_type_id;
        } elseif ($uploaded_docs[$doc_type_id] === 'verified') {
            $verified_count++;
        } elseif ($uploaded_docs[$doc_type_id] === 'pending') {
            $pending_documents[] = $doc_type_id;
        }
    }
    
    $can_approve = ($verified_count === $total_required) && (count($missing_documents) === 0);
    $all_verified = ($verified_count === $total_required);
    
    // Get document type names for better error messages
    $missing_doc_names = [];
    $pending_doc_names = [];
    
    if (!empty($missing_documents)) {
        $placeholders = str_repeat('?,', count($missing_documents) - 1) . '?';
        $stmt = $conn->prepare("SELECT name FROM document_types WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($missing_documents)), ...$missing_documents);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $missing_doc_names[] = $row['name'];
        }
    }
    
    if (!empty($pending_documents)) {
        $placeholders = str_repeat('?,', count($pending_documents) - 1) . '?';
        $stmt = $conn->prepare("SELECT name FROM document_types WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($pending_documents)), ...$pending_documents);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $pending_doc_names[] = $row['name'];
        }
    }
    
    echo json_encode([
        'success' => true,
        'can_approve' => $can_approve,
        'all_verified' => $all_verified,
        'verified_count' => $verified_count,
        'total_required' => $total_required,
        'missing_documents' => $missing_doc_names,
        'pending_documents' => $pending_doc_names,
        'status_updated' => false
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$stmt->close();
$conn->close();
?> 