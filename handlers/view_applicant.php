<?php
require_once '../db/connection.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo '<div class="text-red-600">Invalid applicant ID.</div>';
    exit;
}

// Get applicant details from applicants table
$stmt = $conn->prepare('SELECT a.*, au.status FROM applicants a 
                       LEFT JOIN admission_users au ON a.user_id = au.id 
                       WHERE a.user_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    echo '<div class="text-center mb-4" data-user-id="' . $row['user_id'] . '">';
    echo '<h2 class="text-2xl font-bold text-blue-900">Applicant Details</h2>';
    echo '</div>';
    
    // Applicant Details Section
    echo '<div class="bg-gray-50 rounded-xl p-4 mb-4">';
    echo '<h3 class="text-lg font-bold text-blue-900 mb-2">Applicant Profile</h3>';
    echo '<div class="space-y-2 text-sm">';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Name:</span><span class="text-gray-900">' . htmlspecialchars($row['first_name'] . ' ' . ($row['middle_name'] ? $row['middle_name'] . ' ' : '') . $row['last_name'] . ($row['suffix'] ? ' ' . $row['suffix'] : '')) . '</span></div>';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Email:</span><span class="text-gray-900">' . htmlspecialchars($row['email']) . '</span></div>';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Desired Course:</span><span class="text-gray-900">' . htmlspecialchars($row['desired_course']) . '</span></div>';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Address:</span><span class="text-gray-900">' . htmlspecialchars($row['address']) . '</span></div>';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Contact:</span><span class="text-gray-900">' . htmlspecialchars($row['cellphone'] ?? $row['landline'] ?? 'N/A') . '</span></div>';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Birthdate:</span><span class="text-gray-900">' . htmlspecialchars($row['birthdate'] ?? 'N/A') . '</span></div>';
    echo '<div class="flex justify-between"><span class="font-semibold text-gray-700">Student Type:</span><span class="text-gray-900">';
    if ($row['is_transferee']) echo 'Transferee';
    elseif ($row['is_als_graduate']) echo 'ALS Graduate';
    elseif ($row['is_dts_student']) echo 'DTS Student';
    elseif ($row['is_cross_enrollee']) echo 'Cross Enrollee';
    elseif ($row['is_foreign_student']) echo 'Foreign Student';
    else echo 'Freshman';
    echo '</span></div>';
    echo '</div>';
    echo '</div>';
    
    // Document Verification Section
    echo '<div class="bg-gray-50 rounded-xl p-4">';
    echo '<h3 class="text-lg font-bold text-blue-900 mb-2">Document Verification</h3>';
    echo '<p class="text-sm text-gray-600 mb-4">Mark documents as submitted and verified</p>';
    echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-3">';
    
    // Get document types based on applicant type (freshman vs transferee)
    $is_transferee = $row['is_transferee'] ?? 0;
    if ($is_transferee) {
        // Transferees get both freshman documents (for_transferee = 0) and transferee documents (for_transferee = 1)
        $stmt_types = $conn->prepare('SELECT * FROM document_types WHERE for_transferee IN (0, 1) ORDER BY for_transferee, id');
    } else {
        // Freshmen only get freshman documents (for_transferee = 0)
        $stmt_types = $conn->prepare('SELECT * FROM document_types WHERE for_transferee = 0 ORDER BY id');
    }
    $stmt_types->execute();
    $types_result = $stmt_types->get_result();
    
    while ($doc_type = $types_result->fetch_assoc()) {
        $doc_id = $doc_type['id'];
        $doc_name = $doc_type['name'];
        $description = $doc_type['description'];
        $is_required = $doc_type['is_required'];
        
        // Check if document exists in applicant_documents
        $stmt_check = $conn->prepare('SELECT * FROM applicant_documents WHERE applicant_id = ? AND document_type_id = ?');
        $stmt_check->bind_param('ii', $row['id'], $doc_id);
        $stmt_check->execute();
        $doc_result = $stmt_check->get_result();
        $doc_data = $doc_result->fetch_assoc();
        
        $is_submitted = $doc_data !== null;
        $is_verified = $is_submitted && $doc_data['status'] === 'verified';
        $is_rejected = $is_submitted && $doc_data['status'] === 'rejected';
        
        // Determine status and styling
        if ($is_verified) {
            $status = '✓ Verified';
            $statusClass = 'bg-green-100 text-green-800';
        } elseif ($is_rejected) {
            $status = '✗ Rejected';
            $statusClass = 'bg-red-100 text-red-800';
        } elseif ($is_submitted) {
            $status = '📄 Submitted';
            $statusClass = 'bg-yellow-100 text-yellow-800';
        } else {
            $status = '❌ Not Submitted';
            $statusClass = 'bg-gray-100 text-gray-800';
        }
        
        echo '<div class="bg-white rounded-lg p-4 shadow-sm border" data-document-type="' . $doc_id . '" data-applicant-id="' . $row['id'] . '" data-document-id="' . ($doc_data ? $doc_data['id'] : '') . '">';
        echo '<div class="flex items-start justify-between mb-3">';
        echo '<div class="flex-1">';
        echo '<span class="font-semibold text-gray-800 text-sm">' . htmlspecialchars($doc_name) . '</span>';
        if ($is_required) {
            echo '<span class="text-red-500 text-xs ml-2">*Required</span>';
        }
        echo '<p class="text-xs text-gray-600 mt-1">' . htmlspecialchars($description) . '</p>';
        echo '</div>';
        echo '<span class="' . $statusClass . ' px-2 py-1 rounded-full text-xs font-semibold status-badge">' . $status . '</span>';
        echo '</div>';
        
        echo '<div class="flex gap-2 action-buttons">';
        
        if (!$is_submitted) {
            // Document not submitted - allow marking as submitted
            echo '<button class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-xs font-semibold hover:bg-blue-200 transition" onclick="markDocumentSubmitted(' . $row['id'] . ', ' . $doc_id . ')">Mark Submitted</button>';
        } elseif ($is_submitted && !$is_verified && !$is_rejected) {
            // Document submitted but not verified - allow verification only
            echo '<button class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-semibold hover:bg-green-200 transition" onclick="verifyDocument(' . $doc_data['id'] . ')">Verify</button>';
        } elseif ($is_verified) {
            // Document verified
            echo '<span class="text-green-600 text-xs font-semibold">✓ Verified</span>';
        } elseif ($is_rejected) {
            // Document rejected
            echo '<span class="text-red-600 text-xs font-semibold">✗ Rejected</span>';
        }
        
        echo '</div>';
        echo '</div>';
    }
    
    echo '</div>';
    echo '</div>';
    

    
} else {
    echo '<div class="text-red-600">Applicant not found.</div>';
}

$stmt->close();
$conn->close();
?> 