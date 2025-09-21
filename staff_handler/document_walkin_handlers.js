// Document/Walkin Handlers
// These functions handle document collection, verification, encoding, scanning, uploading, status updates, and student guidance

// Document Walkin Management Functions
function initializeDocumentWalkin() {
    // Load document walkin data
    loadDocumentWalkin();
    
    // Setup event listeners
    setupDocumentWalkinEventListeners();
    
    // Initialize document overview
    updateDocumentOverview();
}

// Load Document Walkin
function loadDocumentWalkin() {
    // Simulate loading document walkin data
    console.log('Loading document walkin...');
    
    // Update document overview
    updateDocumentOverview();
    
    // Load initial table data
    loadDocumentProcessingTable();
}

// Setup Event Listeners
function setupDocumentWalkinEventListeners() {
    // Form submission listeners
    const newWalkinForm = document.getElementById('newWalkinForm');
    if (newWalkinForm) {
        newWalkinForm.addEventListener('submit', function(e) {
            e.preventDefault();
            processNewWalkin(this);
        });
    }

    const documentProcessingForm = document.getElementById('documentProcessingForm');
    if (documentProcessingForm) {
        documentProcessingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            completeDocumentProcessing(this);
        });
    }

    // Search and filter listeners
    const studentSearch = document.getElementById('studentSearch');
    if (studentSearch) {
        studentSearch.addEventListener('input', function() {
            filterDocumentTable();
        });
    }

    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            filterDocumentTable();
        });
    }

    const dateFilter = document.getElementById('dateFilter');
    if (dateFilter) {
        dateFilter.addEventListener('change', function() {
            filterDocumentTable();
        });
    }
}

// Modal Functions
function openNewWalkinModal() {
    document.getElementById('newWalkinModal').classList.remove('hidden');
}

function closeNewWalkinModal() {
    document.getElementById('newWalkinModal').classList.add('hidden');
    document.getElementById('newWalkinForm').reset();
}

function openDocumentProcessingModal() {
    document.getElementById('documentProcessingModal').classList.remove('hidden');
}

function closeDocumentProcessingModal() {
    document.getElementById('documentProcessingModal').classList.add('hidden');
    document.getElementById('documentProcessingForm').reset();
}

function openDocumentDetailsModal() {
    document.getElementById('documentDetailsModal').classList.remove('hidden');
}

function closeDocumentDetailsModal() {
    document.getElementById('documentDetailsModal').classList.add('hidden');
}

// Form Processing Functions
function processNewWalkin(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Processing New Walk-in...',
        text: 'Please wait while we process the new walk-in student.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate processing
    setTimeout(() => {
        Swal.fire({
            title: 'Walk-in Processed!',
            text: 'New walk-in student has been successfully processed.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeNewWalkinModal();
            updateDocumentProcessingTable();
        });
    }, 2000);
}

function completeDocumentProcessing(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Completing Document Processing...',
        text: 'Please wait while we complete the document processing.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate processing
    setTimeout(() => {
        Swal.fire({
            title: 'Processing Completed!',
            text: 'Document processing has been completed successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeDocumentProcessingModal();
            updateDocumentProcessingTable();
        });
    }, 2000);
}

// Document Processing Functions
function processDocument(referenceId) {
    // Load document details for processing
    const documentDetails = getDocumentDetails(referenceId);
    
    // Populate processing modal with document details
    populateDocumentProcessingModal(documentDetails);
    
    // Open processing modal
    openDocumentProcessingModal();
}

function viewDocumentDetails(referenceId) {
    // Load document details for viewing
    const documentDetails = getDocumentDetails(referenceId);
    
    // Populate details modal
    populateDocumentDetailsModal(documentDetails);
    
    // Open details modal
    openDocumentDetailsModal();
}

function verifyDocument(documentType) {
    Swal.fire({
        title: 'Document Verified!',
        text: `${documentType.toUpperCase()} has been verified successfully.`,
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
}

function rejectDocument(documentType) {
    Swal.fire({
        title: 'Document Rejected',
        text: `${documentType.toUpperCase()} has been rejected. Please provide additional information.`,
        icon: 'warning',
        confirmButtonText: 'OK'
    });
}

function printReceipt(referenceId) {
    Swal.fire({
        title: 'Printing Receipt...',
        text: 'Please wait while we generate the receipt.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate printing
    setTimeout(() => {
        Swal.fire({
            title: 'Receipt Printed!',
            text: 'Receipt has been printed successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }, 2000);
}

// Filter and Search Functions
function applyDocumentFilters() {
    const searchTerm = document.getElementById('studentSearch').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;

    Swal.fire({
        title: 'Applying Filters...',
        text: 'Please wait while we apply the filters.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate filtering
    setTimeout(() => {
        Swal.fire({
            title: 'Filters Applied!',
            text: 'Document filters have been applied successfully.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            updateDocumentProcessingTable();
        });
    }, 1500);
}

function filterDocumentTable() {
    // Real-time filtering as user types or changes filters
    const searchTerm = document.getElementById('studentSearch').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;

    // Filter table rows based on criteria
    const tableBody = document.getElementById('documentProcessingTableBody');
    if (tableBody) {
        const rows = tableBody.getElementsByTagName('tr');
        
        for (let row of rows) {
            let showRow = true;
            
            // Search term filter
            if (searchTerm) {
                const rowText = row.textContent.toLowerCase();
                if (!rowText.includes(searchTerm)) {
                    showRow = false;
                }
            }
            
            // Status filter
            if (statusFilter !== 'all') {
                const statusCell = row.querySelector('td:nth-child(4)');
                if (statusCell) {
                    const statusText = statusCell.textContent.toLowerCase();
                    if (!statusText.includes(statusFilter)) {
                        showRow = false;
                    }
                }
            }
            
            // Show/hide row
            row.style.display = showRow ? '' : 'none';
        }
    }
}

// Export Functions
function exportDocumentReport() {
    Swal.fire({
        title: 'Export Document Report',
        text: 'Select the format for your document report:',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Export',
        cancelButtonText: 'Cancel',
        input: 'select',
        inputOptions: {
            'pdf': 'PDF Report',
            'excel': 'Excel Spreadsheet',
            'csv': 'CSV File'
        },
        inputPlaceholder: 'Select format'
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            exportDocumentReportByFormat(result.value);
        }
    });
}

function exportDocumentReportByFormat(format) {
    Swal.fire({
        title: 'Generating Report...',
        text: `Please wait while we generate your document report in ${format.toUpperCase()} format.`,
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate report generation
    setTimeout(() => {
        const link = document.createElement('a');
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Document report content would be here')}`;
        link.download = `document_report_${new Date().toISOString().split('T')[0]}.${format}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Report Exported!',
            text: `Your document report has been exported successfully in ${format.toUpperCase()} format.`,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }, 3000);
}

// Table Management Functions
function loadDocumentProcessingTable() {
    // Simulate loading document processing data
    const processingData = [
        {
            reference: 'REF-2024-001',
            student: { name: 'Maria Garcia', id: 'BSIT-2024-001', initials: 'MG' },
            documents: ['Form 138', 'PSA', '2x2 Photo'],
            status: 'Processing',
            time: '2:30 PM',
            documentStatus: { form138: 'submitted', psa: 'submitted', photo: 'incomplete' }
        },
        {
            reference: 'REF-2024-002',
            student: { name: 'Juan Santos', id: 'BSCS-2024-015', initials: 'JS' },
            documents: ['Form 138', 'PSA', '2x2 Photo'],
            status: 'Completed',
            time: '1:45 PM',
            documentStatus: { form138: 'submitted', psa: 'submitted', photo: 'submitted' }
        },
        {
            reference: 'REF-2024-003',
            student: { name: 'Ana Rodriguez', id: 'BSBA-2024-008', initials: 'AR' },
            documents: ['Form 138', 'PSA', '2x2 Photo'],
            status: 'Incomplete',
            time: '3:15 PM',
            documentStatus: { form138: 'missing', psa: 'incomplete', photo: 'missing' }
        }
    ];

    // Update table with data
    updateDocumentProcessingTableWithData(processingData);
}

function updateDocumentProcessingTableWithData(data) {
    const tableBody = document.getElementById('documentProcessingTableBody');
    if (!tableBody) return;

    // Clear existing rows
    tableBody.innerHTML = '';

    // Add new rows
    data.forEach(item => {
        const row = createDocumentProcessingRow(item);
        tableBody.appendChild(row);
    });
}

function createDocumentProcessingRow(item) {
    const row = document.createElement('tr');
    
    const statusClass = getStatusClass(item.status);
    const documentStatus = getDocumentStatusBadges(item.documentStatus);
    
    row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-blue-600">${item.student.initials}</span>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">${item.student.name}</div>
                    <div class="text-sm text-gray-500">${item.student.id}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.reference}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex space-x-1">
                ${documentStatus}
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.time}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <button onclick="processDocument('${item.reference}')" class="text-blue-600 hover:text-blue-900 mr-3">Process</button>
            <button onclick="viewDocumentDetails('${item.reference}')" class="text-green-600 hover:text-green-900">View</button>
        </td>
    `;
    
    return row;
}

function getStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'processing':
            return 'bg-yellow-100 text-yellow-800';
        case 'incomplete':
            return 'bg-red-100 text-red-800';
        case 'pending':
            return 'bg-gray-100 text-gray-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function getDocumentStatusBadges(documentStatus) {
    const badges = [];
    
    if (documentStatus.form138 === 'submitted') {
        badges.push('<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Form 138</span>');
    } else if (documentStatus.form138 === 'incomplete') {
        badges.push('<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Form 138</span>');
    } else {
        badges.push('<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Form 138</span>');
    }
    
    if (documentStatus.psa === 'submitted') {
        badges.push('<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">PSA</span>');
    } else if (documentStatus.psa === 'incomplete') {
        badges.push('<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">PSA</span>');
    } else {
        badges.push('<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">PSA</span>');
    }
    
    if (documentStatus.photo === 'submitted') {
        badges.push('<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">2x2 Photo</span>');
    } else if (documentStatus.photo === 'incomplete') {
        badges.push('<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">2x2 Photo</span>');
    } else {
        badges.push('<span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">2x2 Photo</span>');
    }
    
    return badges.join('');
}

// Data Management Functions
function getDocumentDetails(referenceId) {
    // Simulate getting document details from server
    const documents = {
        'REF-2024-001': {
            reference: 'REF-2024-001',
            student: {
                name: 'Maria Garcia',
                id: 'BSIT-2024-001',
                course: 'BS Information Technology',
                contact: '09123456789'
            },
            documents: {
                form138: { status: 'submitted', notes: 'Complete and verified' },
                psa: { status: 'submitted', notes: 'Authentic copy' },
                photo: { status: 'incomplete', notes: 'Photo quality needs improvement' }
            },
            status: 'Processing',
            timestamp: '2024-01-15 14:30:25',
            notes: 'Student needs to provide better quality photo'
        },
        'REF-2024-002': {
            reference: 'REF-2024-002',
            student: {
                name: 'Juan Santos',
                id: 'BSCS-2024-015',
                course: 'BS Computer Science',
                contact: '09187654321'
            },
            documents: {
                form138: { status: 'submitted', notes: 'Complete and verified' },
                psa: { status: 'submitted', notes: 'Authentic copy' },
                photo: { status: 'submitted', notes: 'Meets requirements' }
            },
            status: 'Completed',
            timestamp: '2024-01-15 13:45:10',
            notes: 'All documents verified and processed'
        },
        'REF-2024-003': {
            reference: 'REF-2024-003',
            student: {
                name: 'Ana Rodriguez',
                id: 'BSBA-2024-008',
                course: 'BS Business Administration',
                contact: '09998887777'
            },
            documents: {
                form138: { status: 'missing', notes: 'Not submitted' },
                psa: { status: 'incomplete', notes: 'Expired copy' },
                photo: { status: 'missing', notes: 'Not provided' }
            },
            status: 'Incomplete',
            timestamp: '2024-01-15 15:15:30',
            notes: 'Student needs to return with complete documents'
        }
    };

    return documents[referenceId] || {
        reference: referenceId,
        student: { name: 'Unknown', id: 'Unknown', course: 'Unknown', contact: 'Unknown' },
        documents: {},
        status: 'Unknown',
        timestamp: 'N/A',
        notes: 'Document details not available'
    };
}

function populateDocumentProcessingModal(details) {
    // Populate the document processing modal with details
    console.log('Populating processing modal with:', details);
    
    // In a real implementation, this would populate form fields
    // with the document details for processing
}

function populateDocumentDetailsModal(details) {
    const contentDiv = document.getElementById('documentDetailsContent');
    if (!contentDiv) return;

    contentDiv.innerHTML = `
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Name</p>
                    <p class="text-sm text-gray-900">${details.student.name}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Student ID</p>
                    <p class="text-sm text-gray-900">${details.student.id}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Course</p>
                    <p class="text-sm text-gray-900">${details.student.course}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Contact</p>
                    <p class="text-sm text-gray-900">${details.student.contact}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Document Status</h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                    <div>
                        <h5 class="font-medium text-gray-900">Form 138 (Report Card)</h5>
                        <p class="text-sm text-gray-500">${details.documents.form138?.notes || 'No notes'}</p>
                    </div>
                    <span class="${getDocumentStatusClass(details.documents.form138?.status)} px-2 py-1 rounded-full text-xs font-semibold">
                        ${details.documents.form138?.status || 'Unknown'}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                    <div>
                        <h5 class="font-medium text-gray-900">PSA Birth Certificate</h5>
                        <p class="text-sm text-gray-500">${details.documents.psa?.notes || 'No notes'}</p>
                    </div>
                    <span class="${getDocumentStatusClass(details.documents.psa?.status)} px-2 py-1 rounded-full text-xs font-semibold">
                        ${details.documents.psa?.status || 'Unknown'}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                    <div>
                        <h5 class="font-medium text-gray-900">2x2 ID Photo</h5>
                        <p class="text-sm text-gray-500">${details.documents.photo?.notes || 'No notes'}</p>
                    </div>
                    <span class="${getDocumentStatusClass(details.documents.photo?.status)} px-2 py-1 rounded-full text-xs font-semibold">
                        ${details.documents.photo?.status || 'Unknown'}
                    </span>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Processing Information</h4>
            <div class="space-y-3">
                <div>
                    <p class="text-sm font-medium text-gray-700">Reference ID</p>
                    <p class="text-sm text-gray-900">${details.reference}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Status</p>
                    <p class="text-sm text-gray-900">${details.status}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Timestamp</p>
                    <p class="text-sm text-gray-900">${details.timestamp}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Notes</p>
                    <p class="text-sm text-gray-900">${details.notes}</p>
                </div>
            </div>
        </div>
    `;
}

function getDocumentStatusClass(status) {
    switch (status) {
        case 'submitted':
            return 'bg-green-100 text-green-800';
        case 'incomplete':
            return 'bg-yellow-100 text-yellow-800';
        case 'missing':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Overview Update Functions
function updateDocumentOverview() {
    // Simulate updating document overview
    const overviewData = {
        todayWalkins: 45,
        pendingReview: 12,
        completed: 33,
        successRate: '78%'
    };

    // Update overview cards if elements exist
    console.log('Document overview updated:', overviewData);
}

function updateDocumentProcessingTable() {
    // Refresh the document processing table
    loadDocumentProcessingTable();
}

// Utility Functions
function getDocumentStatistics() {
    // Get document statistics for reporting
    return {
        totalWalkins: 156,
        todayWalkins: 45,
        pendingReview: 12,
        completed: 33,
        successRate: 78,
        averageProcessingTime: '15 minutes',
        documentsByStatus: {
            'submitted': 89,
            'incomplete': 23,
            'missing': 44
        }
    };
}

function validateDocumentData() {
    // Validate document data for accuracy
    console.log('Validating document data...');
    
    // In a real implementation, this would check for data consistency
    // and return validation results
    return {
        isValid: true,
        errors: [],
        warnings: []
    };
} 