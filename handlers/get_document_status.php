<?php
session_start();
require_once '../db/connection.php';

// Check if user is logged in and is registrar
if (!isset($_SESSION['is_registrar']) || $_SESSION['is_registrar'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$applicant_id = intval($_GET['applicant_id'] ?? 0);

if ($applicant_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid applicant ID']);
    exit;
}

try {
    // Get applicant details including transferee status
    $stmt = $conn->prepare("SELECT a.id, a.is_transferee FROM applicants a WHERE a.id = ?");
    $stmt->bind_param("i", $applicant_id);
    $stmt->execute();
    $applicant_result = $stmt->get_result();
    
    if ($applicant_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Applicant not found']);
        exit;
    }
    
    $applicant = $applicant_result->fetch_assoc();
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
    
    // Determine overall document status
    if ($verified_count === $total_required && count($missing_documents) === 0) {
        $document_status = 'Complete';
        $status_class = 'bg-green-100 text-green-800';
    } elseif ($verified_count > 0) {
        $document_status = 'Partially Complete';
        $status_class = 'bg-yellow-100 text-yellow-800';
    } else {
        $document_status = 'Incomplete';
        $status_class = 'bg-red-100 text-red-800';
    }
    
    echo json_encode([
        'success' => true,
        'document_status' => $document_status,
        'status_class' => $status_class,
        'verified_count' => $verified_count,
        'total_required' => $total_required,
        'missing_count' => count($missing_documents),
        'pending_count' => count($pending_documents)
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