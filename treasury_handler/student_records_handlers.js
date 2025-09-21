// Registrar Student Records Handlers
// These functions handle student profile access, payment verification, document management, and financial status updates

function initializeStudentRecords() {
    console.log('Initializing Student Records functionality...');
    
    // Comment out automatic data loading to prevent JSON corruption
    // loadStudentRecordsStatistics();
    // loadRecentStudentRecords();
    
    // Add event listeners
    const recordsStudentSearchForm = document.getElementById('recordsStudentSearchForm');
    const uploadDocumentForm = document.getElementById('uploadDocumentForm');
    const updateFinancialStatusForm = document.getElementById('updateFinancialStatusForm');
    
    if (recordsStudentSearchForm) {
        recordsStudentSearchForm.addEventListener('submit', handleRecordsStudentSearch);
    }
    if (uploadDocumentForm) {
        uploadDocumentForm.addEventListener('submit', handleDocumentUpload);
    }
    if (updateFinancialStatusForm) {
        updateFinancialStatusForm.addEventListener('submit', handleFinancialStatusUpdate);
    }
    
    // Initialize tab functionality
    showRecordsSearchTab();
}

function handleRecordsStudentSearch(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const searchType = formData.get('searchType');
    const searchValue = formData.get('searchValue');
    
    if (!searchValue.trim()) {
        Swal.fire('Error', 'Please enter a search value', 'error');
        return;
    }
    
    // Validate search type and term combination
    if (searchType === 'student_id' && !searchValue.match(/^\d{4}-\d{5}$/)) {
        Swal.fire({
            title: 'Invalid Student ID Format',
            text: 'Student ID should be in format: YYYY-00001 (e.g., 2025-00001)',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    if (searchType === 'email' && !searchValue.includes('@')) {
        Swal.fire({
            title: 'Invalid Email Format',
            text: 'Please enter a valid email address.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show loading state
    const searchBtn = e.target.querySelector('button[type="submit"]');
    const originalText = searchBtn.textContent;
    searchBtn.textContent = 'Searching...';
    searchBtn.disabled = true;
    
    fetch('../treasury_handler/search_records_students.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayRecordsStudentSearchResults(data.students);
        } else {
            Swal.fire('Error', data.message || 'Failed to search students', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while searching students', 'error');
    })
    .finally(() => {
        searchBtn.textContent = originalText;
        searchBtn.disabled = false;
    });
}

function displayRecordsStudentSearchResults(students) {
    const resultsContainer = document.getElementById('recordsSearchResults');
    
    if (!students || students.length === 0) {
        resultsContainer.innerHTML = `
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                <p class="text-gray-500">No students found matching your search criteria</p>
            </div>
        `;
        return;
    }
    
    let html = '<div class="space-y-3">';
    
    students.forEach(student => {
        const statusColor = getStudentStatusColor(student.status);
        const paymentStatusColor = getPaymentStatusColor(student.payment_status);
        
        html += `
            <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 font-semibold">${student.first_name.charAt(0)}${student.last_name.charAt(0)}</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">${student.first_name} ${student.last_name}</h4>
                            <p class="text-sm text-gray-600">Student ID: ${student.student_id}</p>
                            <p class="text-sm text-gray-600">Course: ${student.course}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor}">${student.status}</span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${paymentStatusColor}">${student.payment_status}</span>
                        <button onclick="viewStudentProfile(${student.id})" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                            View Profile
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    resultsContainer.innerHTML = html;
}

function getStudentStatusColor(status) {
    switch(status.toLowerCase()) {
        case 'enrolled': return 'bg-green-100 text-green-800';
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'inactive': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function getPaymentStatusColor(status) {
    switch(status.toLowerCase()) {
        case 'paid': return 'bg-green-100 text-green-800';
        case 'partial': return 'bg-yellow-100 text-yellow-800';
        case 'unpaid': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function viewStudentProfile(studentId) {
    // Show loading state
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching student profile',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    const formData = new FormData();
    formData.append('student_id', studentId);
    
    fetch('../treasury_handler/get_student_profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        
        if (data.success) {
            showStudentProfileModal(data.student, data.payments, data.documents);
        } else {
            Swal.fire('Error', data.message || 'Failed to load student profile', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while loading student profile', 'error');
    });
}

function showStudentProfileModal(student, payments, documents) {
    const statusColor = getStudentStatusColor(student.status);
    const paymentStatusColor = getPaymentStatusColor(student.payment_status);
    
    let paymentsHtml = '';
    if (payments && payments.length > 0) {
        payments.forEach(payment => {
            const paymentColor = getPaymentStatusColor(payment.status);
            paymentsHtml += `
                <div class="border-b border-gray-200 py-2">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">${payment.receipt_number}</p>
                            <p class="text-sm text-gray-600">${payment.payment_date}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium">₱${parseFloat(payment.amount).toLocaleString()}</p>
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${paymentColor}">${payment.status}</span>
                        </div>
                    </div>
                </div>
            `;
        });
    } else {
        paymentsHtml = '<p class="text-gray-500 text-center py-4">No payment records found</p>';
    }
    
    let documentsHtml = '';
    if (documents && documents.length > 0) {
        documents.forEach(doc => {
            documentsHtml += `
                <div class="border-b border-gray-200 py-2">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">${doc.document_type}</p>
                            <p class="text-sm text-gray-600">${doc.upload_date}</p>
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="downloadDocument(${doc.id})" class="text-blue-600 hover:text-blue-800 text-sm">
                                Download
                            </button>
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${doc.verified ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                                ${doc.verified ? 'Verified' : 'Pending'}
                            </span>
                        </div>
                    </div>
                </div>
            `;
        });
    } else {
        documentsHtml = '<p class="text-gray-500 text-center py-4">No documents uploaded</p>';
    }
    
    Swal.fire({
        title: 'Student Profile',
        html: `
            <div class="text-left max-w-4xl">
                <!-- Student Basic Info -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h3 class="font-semibold text-lg mb-3">Basic Information</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Name</p>
                            <p class="font-medium">${student.first_name} ${student.last_name}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Student ID</p>
                            <p class="font-medium">${student.student_id}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Course</p>
                            <p class="font-medium">${student.course}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Year Level</p>
                            <p class="font-medium">${student.year_level}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor}">${student.status}</span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Payment Status</p>
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${paymentStatusColor}">${student.payment_status}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Records -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h3 class="font-semibold text-lg mb-3">Payment Records</h3>
                    <div class="max-h-40 overflow-y-auto">
                        ${paymentsHtml}
                    </div>
                </div>
                
                <!-- Documents -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-3">Uploaded Documents</h3>
                    <div class="max-h-40 overflow-y-auto">
                        ${documentsHtml}
                    </div>
                </div>
            </div>
        `,
        width: '800px',
        showConfirmButton: true,
        confirmButtonText: 'Close',
        showCancelButton: true,
        cancelButtonText: 'Upload Document',
        cancelButtonColor: '#3085d6'
    }).then((result) => {
        if (result.dismiss === Swal.DismissReason.cancel) {
            showDocumentUploadModal(student.id);
        }
    });
}

function showDocumentUploadModal(studentId) {
    Swal.fire({
        title: 'Upload Document',
        html: `
            <form id="uploadDocumentForm" class="text-left">
                <input type="hidden" name="student_id" value="${studentId}">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Document Type</label>
                    <select name="document_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select document type</option>
                        <option value="Payment Receipt">Payment Receipt</option>
                        <option value="Enrollment Form">Enrollment Form</option>
                        <option value="Transcript of Records">Transcript of Records</option>
                        <option value="Certificate">Certificate</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter document description"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">File</label>
                    <input type="file" name="document_file" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                    <p class="text-xs text-gray-500 mt-1">Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG (Max 5MB)</p>
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Upload',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const form = document.getElementById('uploadDocumentForm');
            const formData = new FormData(form);
            
            return fetch('../treasury_handler/upload_student_document.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Upload failed');
                }
                return data;
            });
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Success', 'Document uploaded successfully', 'success');
            // Refresh student profile
            viewStudentProfile(studentId);
        }
    }).catch(error => {
        Swal.fire('Error', error.message, 'error');
    });
}

function handleDocumentUpload(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    fetch('../treasury_handler/upload_student_document.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', 'Document uploaded successfully', 'success');
            e.target.reset();
            loadRecentStudentRecords();
        } else {
            Swal.fire('Error', data.message || 'Failed to upload document', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while uploading document', 'error');
    });
}

function handleFinancialStatusUpdate(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    fetch('../treasury_handler/update_financial_status.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', 'Financial status updated successfully', 'success');
            e.target.reset();
            loadStudentRecordsStatistics();
            loadRecentStudentRecords();
        } else {
            Swal.fire('Error', data.message || 'Failed to update financial status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while updating financial status', 'error');
    });
}

function downloadDocument(documentId) {
    window.open(`../treasury_handler/download_student_document.php?document_id=${documentId}`, '_blank');
}

function loadStudentRecordsStatistics() {
    fetch('../treasury_handler/get_student_records_statistics.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateStudentRecordsStatisticsDisplay(data.statistics);
        }
    })
    .catch(error => {
        console.error('Error loading statistics:', error);
    });
}

function updateStudentRecordsStatisticsDisplay(statistics) {
    const totalStudents = document.getElementById('totalStudents');
    const enrolledStudents = document.getElementById('enrolledStudents');
    const pendingStudents = document.getElementById('pendingStudents');
    const activeStudents = document.getElementById('activeStudents');
    
    if (totalStudents) totalStudents.textContent = statistics.total_students || 0;
    if (enrolledStudents) enrolledStudents.textContent = statistics.enrolled_students || 0;
    if (pendingStudents) pendingStudents.textContent = statistics.pending_students || 0;
    if (activeStudents) activeStudents.textContent = statistics.active_students || 0;
}

function loadRecentStudentRecords() {
    fetch('../treasury_handler/get_recent_student_records.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateRecentStudentRecordsDisplay(data.records);
        }
    })
    .catch(error => {
        console.error('Error loading recent records:', error);
    });
}

function updateRecentStudentRecordsDisplay(records) {
    const container = document.getElementById('recentStudentRecords');
    if (!container) return;
    
    if (!records || records.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-center py-4">No recent student records</p>';
        return;
    }
    
    let html = '<div class="space-y-3">';
    
    records.forEach(record => {
        const statusColor = getStudentStatusColor(record.status);
        html += `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 text-sm font-semibold">${record.first_name.charAt(0)}${record.last_name.charAt(0)}</span>
                    </div>
                    <div>
                        <p class="font-medium text-sm">${record.first_name} ${record.last_name}</p>
                        <p class="text-xs text-gray-600">${record.student_id}</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor}">${record.status}</span>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

// Tab navigation functions
function showRecordsSearchTab() {
    showRecordsTab('recordsSearchTab', 'recordsSearchTabBtn');
}

function showRecordsProfileTab() {
    showRecordsTab('recordsProfileTab', 'recordsProfileTabBtn');
}

function showRecordsDocumentsTab() {
    showRecordsTab('recordsDocumentsTab', 'recordsDocumentsTabBtn');
}

function showRecordsFinancialTab() {
    showRecordsTab('recordsFinancialTab', 'recordsFinancialTabBtn');
}

function showRecordsTab(contentId, buttonId) {
    // Hide all content tabs
    const contentTabs = document.querySelectorAll('.records-content');
    contentTabs.forEach(tab => {
        if (tab) {
            tab.classList.add('hidden');
        }
    });
    
    // Remove active class from all buttons
    const tabButtons = document.querySelectorAll('.records-tab');
    tabButtons.forEach(btn => {
        if (btn) {
            btn.classList.remove('active', 'bg-blue-600', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    // Show selected content tab
    const selectedContent = document.getElementById(contentId);
    if (selectedContent) {
        selectedContent.classList.remove('hidden');
    }
    
    // Add active class to selected button
    const selectedButton = document.getElementById(buttonId);
    if (selectedButton) {
        selectedButton.classList.add('active', 'bg-blue-600', 'text-white');
        selectedButton.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
} 
