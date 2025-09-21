<?php
header('Content-Type: application/json');
require_once '../db/connection.php';
require_once '../handlers/staff_session_check.php';

// Get filter parameters
$searchTerm = $_GET['search'] ?? '';
$enrollmentStatusFilter = $_GET['enrollment_status'] ?? 'all';

$documentsStatusFilter = $_GET['documents_status'] ?? 'all';
$applicantTypeFilter = $_GET['applicant_type'] ?? 'all';

try {
    // Build the base query
    $query = "SELECT a.*, au.status as enrollment_status, au.tuition_status, au.document_status, au.email 
              FROM applicants a 
              LEFT JOIN admission_users au ON a.user_id = au.id 
              WHERE 1=1";
    
    $params = [];
    $types = '';
    
    // Add search filter
    if (!empty($searchTerm)) {
        $query .= " AND (a.first_name LIKE ? OR a.last_name LIKE ? OR au.email LIKE ?)";
        $searchParam = "%$searchTerm%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $types .= 'sss';
    }
    
    // Add enrollment status filter
    if ($enrollmentStatusFilter !== 'all') {
        $query .= " AND au.status = ?";
        $params[] = $enrollmentStatusFilter;
        $types .= 's';
    }
    

    
    $query .= " ORDER BY a.id ASC";
    
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $applications = [];
    
    while ($row = $result->fetch_assoc()) {
        // Determine applicant type based on database fields
        $applicantType = 'Freshman'; // Default
        if ($row['is_transferee'] == 1) {
            $applicantType = 'Transferee';
        }
        
        // Apply applicant type filter
        if ($applicantTypeFilter !== 'all') {
            if (strtolower($applicantType) !== strtolower($applicantTypeFilter)) {
                continue;
            }
        }
        
        // Check if applicant is a transferee for document requirements
        $is_transferee = $row['is_transferee'] ?? 0;
        
        // Get required documents based on transferee status
        if ($is_transferee) {
            // Transferees get both freshman documents (for_transferee = 0) and transferee documents (for_transferee = 1)
            $stmt_docs = $conn->prepare("SELECT COUNT(*) as total_required FROM document_types WHERE is_required = 1 AND for_transferee IN (0, 1)");
        } else {
            // Freshmen only get freshman documents (for_transferee = 0)
            $stmt_docs = $conn->prepare("SELECT COUNT(*) as total_required FROM document_types WHERE is_required = 1 AND for_transferee = 0");
        }
        $stmt_docs->execute();
        $total_required = $stmt_docs->get_result()->fetch_assoc()['total_required'];
        
        // Get verified documents count
        if ($is_transferee) {
            // Transferees get both freshman documents (for_transferee = 0) and transferee documents (for_transferee = 1)
            $stmt_verified = $conn->prepare("SELECT COUNT(*) as verified_count FROM applicant_documents ad 
                                            JOIN document_types dt ON ad.document_type_id = dt.id 
                                            WHERE ad.applicant_id = ? AND ad.status = 'verified' AND dt.is_required = 1 AND dt.for_transferee IN (0, 1)");
        } else {
            // Freshmen only get freshman documents (for_transferee = 0)
            $stmt_verified = $conn->prepare("SELECT COUNT(*) as verified_count FROM applicant_documents ad 
                                            JOIN document_types dt ON ad.document_type_id = dt.id 
                                            WHERE ad.applicant_id = ? AND ad.status = 'verified' AND dt.is_required = 1 AND dt.for_transferee = 0");
        }
        $stmt_verified->bind_param("i", $row['id']);
        $stmt_verified->execute();
        $verified_count = $stmt_verified->get_result()->fetch_assoc()['verified_count'];
        
        // Determine documents status based on database and calculated values
        $documentsStatus = 'Incomplete';
        
        // First check the document_status from admission_users table
        if (isset($row['document_status'])) {
            switch ($row['document_status']) {
                case 'verified':
                    $documentsStatus = 'Complete';
                    break;
                case 'partially_verified':
                    $documentsStatus = 'Partially Complete';
                    break;
                case 'rejected':
                    $documentsStatus = 'Rejected';
                    break;
                case 'pending':
                default:
                    // If pending, calculate based on actual documents
                    if ($verified_count == $total_required && $total_required > 0) {
                        $documentsStatus = 'Complete';
                    } elseif ($verified_count > 0) {
                        $documentsStatus = 'Partially Complete';
                    }
                    break;
            }
        } else {
            // Fallback to calculated status
            if ($verified_count == $total_required && $total_required > 0) {
                $documentsStatus = 'Complete';
            } elseif ($verified_count > 0) {
                $documentsStatus = 'Partially Complete';
            }
        }
        
        // Apply documents status filter
        if ($documentsStatusFilter !== 'all') {
            if ($documentsStatusFilter === 'complete' && $documentsStatus !== 'Complete') {
                continue;
            } elseif ($documentsStatusFilter === 'incomplete' && $documentsStatus === 'Complete') {
                continue;
            } elseif ($documentsStatusFilter === 'partially_complete' && $documentsStatus !== 'Partially Complete') {
                continue;
            }
        }
        

        
        $applications[] = [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'],
            'enrollment_status' => ucfirst($row['enrollment_status'] ?? 'pending'),

            'documents_status' => $documentsStatus,
            'created_at' => $row['created_at'],
            'verified_count' => $verified_count,
            'total_required' => $total_required,
            'is_transferee' => $is_transferee,
            'db_document_status' => $row['document_status'] ?? 'pending',
            'applicant_type' => $applicantType
        ];
    }
    
    echo json_encode([
        'success' => true,
        'applications' => $applications,
        'total' => count($applications)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?> 