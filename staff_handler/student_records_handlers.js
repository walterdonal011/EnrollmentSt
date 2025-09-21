// Student Records Handlers (Repurposed to Pre-Enrollment Management)
// The Student Records tab now lists students with Pre-Enrollment certificates and allows approval/disapproval

function initializeStudentRecords() {
    loadPreEnrolledStudents();
    setupPreEnrollmentEventListeners();
}

function setupPreEnrollmentEventListeners() {
    const search = document.getElementById('studentRecordsSearch');
    const status = document.getElementById('requestStatusFilter');
    if (search) search.addEventListener('input', debounce(loadPreEnrolledStudents, 300));
    if (status) status.addEventListener('change', loadPreEnrolledStudents);
}

function loadPreEnrolledStudents() {
    const search = document.getElementById('studentRecordsSearch')?.value || '';
    const status = document.getElementById('requestStatusFilter')?.value || 'all';
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (status !== 'all') params.append('status', status);

    fetch(`../staff_handler/get_pre_enrolled_students.php?${params.toString()}`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                renderPreEnrolledTable(data.data);
            } else {
                console.error('Failed to load pre-enrolled:', data.message);
            }
        })
        .catch(err => console.error('Error:', err));
}

function renderPreEnrolledTable(rows) {
    const tbody = document.getElementById('studentRecordsTableBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    rows.forEach(item => {
        const tr = document.createElement('tr');
        const fullName = [item.first_name, item.middle_name, item.last_name, item.suffix].filter(Boolean).join(' ');
        const statusClass = getPreEnrollStatusClass(item.status);

        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-sm font-medium text-blue-600">${(item.first_name||'S')[0]}${(item.last_name||'')[0]||''}</span>
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">${fullName}</div>
                        <div class="text-sm text-gray-500">${item.student_number}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full text-xs font-semibold">Pre-Enrollment</span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-900">Section ${item.section_code} • ${item.year_level} • ${item.semester}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.created_at}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-2">
                <button class="text-blue-600 hover:text-blue-900" onclick="viewPreEnrollment(${item.certificate_id})">View</button>
                ${item.status === 'active' ? `
                    <button class="text-green-600 hover:text-green-900" onclick="updatePreEnrollmentStatus(${item.certificate_id}, 'approve')">Approve</button>
                    <button class="text-red-600 hover:text-red-900" onclick="updatePreEnrollmentStatus(${item.certificate_id}, 'disapprove')">Disapprove</button>
                ` : ''}
            </td>`;

        tbody.appendChild(tr);
    });
}

function getPreEnrollStatusClass(status) {
    switch ((status || '').toLowerCase()) {
        case 'active':
            return 'bg-yellow-100 text-yellow-800';
        case 'approved':
            return 'bg-green-100 text-green-800';
        case 'disapproved':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function viewPreEnrollment(certificateId) {
    fetch(`../staff_handler/get_certificate_preview.php?certificate_id=${certificateId}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return Swal.fire('Error', data.message || 'Failed to load certificate', 'error');
            const cert = data.certificate;
            const subs = data.subjects || [];
            const fullName = [cert.first_name, cert.middle_name, cert.last_name, cert.suffix].filter(Boolean).join(' ');
            const subjectsRows = subs.map(s => `<tr>
                <td class=\"border px-2 py-1 text-sm\">${s.subject_code}</td>
                <td class=\"border px-2 py-1 text-sm\">${s.subject_description}</td>
                <td class=\"border px-2 py-1 text-sm text-right\">${Number(s.units).toFixed(1)}</td>
            </tr>`).join('');

            Swal.fire({
                width: 900,
                html: `
                    <div class=\"text-left\">
                        <h3 class=\"text-xl font-bold mb-2\">Pre-Enrollment Certificate</h3>
                        <p class=\"text-sm mb-1\"><strong>Student:</strong> ${fullName} (${cert.student_number})</p>
                        <p class=\"text-sm mb-1\"><strong>Section:</strong> ${cert.section_code}</p>
                        <p class=\"text-sm mb-1\"><strong>Course:</strong> ${cert.course_code} • ${cert.year_level} • ${cert.semester} • AY ${cert.academic_year}</p>
                        <div class=\"mt-3\">
                            <table class=\"w-full border-collapse\">
                                <thead><tr><th class=\"border px-2 py-1 text-left text-xs\">Code</th><th class=\"border px-2 py-1 text-left text-xs\">Description</th><th class=\"border px-2 py-1 text-right text-xs\">Units</th></tr></thead>
                                <tbody>${subjectsRows}</tbody>
                            </table>
                        </div>
                        <div class=\"mt-3 text-sm\">
                            <p><strong>Total Units:</strong> ${Number(cert.total_units).toFixed(1)}</p>
                            <p><strong>Total Fee:</strong> ₱${Number(cert.total_fee).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2})}</p>
                            <p><strong>Status:</strong> ${cert.status}</p>
                        </div>
                    </div>
                `
            });
        })
        .catch(() => Swal.fire('Error', 'Failed to fetch certificate', 'error'));
}

function updatePreEnrollmentStatus(certificateId, action) {
    Swal.fire({
        title: action === 'approve' ? 'Approve Pre-Enrollment?' : 'Disapprove Pre-Enrollment?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: action === 'approve' ? 'Approve' : 'Disapprove'
    }).then(res => {
        if (!res.isConfirmed) return;
        fetch('../staff_handler/update_pre_enrollment_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ certificate_id: certificateId, action })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Success', 'Status updated', 'success');
                loadPreEnrolledStudents();
            } else {
                Swal.fire('Error', data.message || 'Failed to update', 'error');
            }
        })
        .catch(() => Swal.fire('Error', 'Failed to connect', 'error'));
    });
}

function debounce(fn, delay) { let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn.apply(this, args), delay); }; }

// Modal Functions
function openNewRequestModal() {
    document.getElementById('newRequestModal').classList.remove('hidden');
}

function closeNewRequestModal() {
    document.getElementById('newRequestModal').classList.add('hidden');
    document.getElementById('newRequestForm').reset();
}

function openAddStudentModal() {
    document.getElementById('addStudentModal').classList.remove('hidden');
}

function closeAddStudentModal() {
    document.getElementById('addStudentModal').classList.add('hidden');
    document.getElementById('addStudentForm').reset();
}

function openStudentRecordDetailsModal() {
    document.getElementById('studentRecordDetailsModal').classList.remove('hidden');
}

function closeStudentRecordDetailsModal() {
    document.getElementById('studentRecordDetailsModal').classList.add('hidden');
}

function openProcessRequestModal() {
    document.getElementById('processRequestModal').classList.remove('hidden');
}

function closeProcessRequestModal() {
    document.getElementById('processRequestModal').classList.add('hidden');
    document.getElementById('processRequestForm').reset();
}

// Form Processing Functions
function submitNewRequest(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Submitting Request...',
        text: 'Please wait while we submit your request.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate submission
    setTimeout(() => {
        Swal.fire({
            title: 'Request Submitted!',
            text: 'New student request has been submitted successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeNewRequestModal();
            updateStudentRecordsTable();
        });
    }, 2000);
}

function addNewStudent(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Adding New Student...',
        text: 'Please wait while we add the new student.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate adding student
    setTimeout(() => {
        Swal.fire({
            title: 'Student Added!',
            text: 'New student has been added successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeAddStudentModal();
            updateStudentRecordsTable();
        });
    }, 2000);
}

function completeRequestProcessing(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Processing Request...',
        text: 'Please wait while we process the request.',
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
            title: 'Request Processed!',
            text: 'Student request has been processed successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeProcessRequestModal();
            updateStudentRecordsTable();
        });
    }, 2000);
}

// Student Records Functions
function processStudentRequest(requestId) {
    // Load request details for processing
    const requestDetails = getRequestDetails(requestId);
    
    // Populate processing modal with request details
    populateProcessRequestModal(requestDetails);
    
    // Open processing modal
    openProcessRequestModal();
}

function viewStudentRecord(studentId) {
    // Load student record details for viewing
    const studentDetails = getStudentDetails(studentId);
    
    // Populate details modal
    populateStudentRecordDetailsModal(studentDetails);
    
    // Open details modal
    openStudentRecordDetailsModal();
}

function printCertificate(requestId) {
    Swal.fire({
        title: 'Printing Certificate...',
        text: 'Please wait while we generate the certificate.',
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
            title: 'Certificate Printed!',
            text: 'Certificate has been printed successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }, 2000);
}

// Filter and Search Functions
function applyStudentRecordsFilters() {
    const searchTerm = document.getElementById('studentRecordsSearch').value;
    const requestTypeFilter = document.getElementById('requestTypeFilter').value;
    const requestStatusFilter = document.getElementById('requestStatusFilter').value;
    const recordsDateFilter = document.getElementById('recordsDateFilter').value;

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
            text: 'Student records filters have been applied successfully.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            updateStudentRecordsTable();
        });
    }, 1500);
}

function filterStudentRecordsTable() {
    // Real-time filtering as user types or changes filters
    const searchTerm = document.getElementById('studentRecordsSearch').value.toLowerCase();
    const requestTypeFilter = document.getElementById('requestTypeFilter').value;
    const requestStatusFilter = document.getElementById('requestStatusFilter').value;
    const recordsDateFilter = document.getElementById('recordsDateFilter').value;

    // Filter table rows based on criteria
    const tableBody = document.getElementById('studentRecordsTableBody');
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
            
            // Request type filter
            if (requestTypeFilter !== 'all') {
                const typeCell = row.querySelector('td:nth-child(2)');
                if (typeCell) {
                    const typeText = typeCell.textContent.toLowerCase();
                    if (!typeText.includes(requestTypeFilter)) {
                        showRow = false;
                    }
                }
            }
            
            // Status filter
            if (requestStatusFilter !== 'all') {
                const statusCell = row.querySelector('td:nth-child(4)');
                if (statusCell) {
                    const statusText = statusCell.textContent.toLowerCase();
                    if (!statusText.includes(requestStatusFilter)) {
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
function exportStudentReport() {
    Swal.fire({
        title: 'Export Student Report',
        text: 'Select the format for your student report:',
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
            exportStudentReportByFormat(result.value);
        }
    });
}

function exportStudentReportByFormat(format) {
    Swal.fire({
        title: 'Generating Report...',
        text: `Please wait while we generate your student report in ${format.toUpperCase()} format.`,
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
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Student report content would be here')}`;
        link.download = `student_report_${new Date().toISOString().split('T')[0]}.${format}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Report Exported!',
            text: `Your student report has been exported successfully in ${format.toUpperCase()} format.`,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }, 3000);
}

// Table Management Functions
function loadStudentRecordsTable() {
    // Simulate loading student records data
    const recordsData = [
        {
            requestId: 'REQ-2024-001',
            student: { name: 'Maria Garcia', id: 'BSIT-2024-001', initials: 'MG' },
            requestType: 'Information Update',
            details: 'Update contact information and address',
            status: 'Processing',
            date: '2024-01-15',
            priority: 'medium'
        },
        {
            requestId: 'REQ-2024-002',
            student: { name: 'Juan Santos', id: 'BSCS-2024-015', initials: 'JS' },
            requestType: 'Certificate Request',
            details: 'Request for Good Moral Certificate',
            status: 'Completed',
            date: '2024-01-14',
            priority: 'high'
        },
        {
            requestId: 'REQ-2024-003',
            student: { name: 'Ana Rodriguez', id: 'BSBA-2024-008', initials: 'AR' },
            requestType: 'Transcript Request',
            details: 'Official transcript for job application',
            status: 'Pending',
            date: '2024-01-15',
            priority: 'urgent'
        }
    ];

    // Update table with data
    updateStudentRecordsTableWithData(recordsData);
}

function updateStudentRecordsTableWithData(data) {
    const tableBody = document.getElementById('studentRecordsTableBody');
    if (!tableBody) return;

    // Clear existing rows
    tableBody.innerHTML = '';

    // Add new rows
    data.forEach(item => {
        const row = createStudentRecordRow(item);
        tableBody.appendChild(row);
    });
}

function createStudentRecordRow(item) {
    const row = document.createElement('tr');
    
    const statusClass = getRequestStatusClass(item.status);
    const typeClass = getRequestTypeClass(item.requestType);
    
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
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${typeClass} px-2 py-1 rounded-full text-xs font-semibold">${item.requestType}</span>
        </td>
        <td class="px-6 py-4 text-sm text-gray-900">${item.details}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.date}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <button onclick="processStudentRequest('${item.requestId}')" class="text-blue-600 hover:text-blue-900 mr-3">Process</button>
            <button onclick="viewStudentRecord('${item.student.id}')" class="text-green-600 hover:text-green-900">View</button>
        </td>
    `;
    
    return row;
}

function getRequestStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'processing':
            return 'bg-yellow-100 text-yellow-800';
        case 'pending':
            return 'bg-red-100 text-red-800';
        case 'rejected':
            return 'bg-gray-100 text-gray-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function getRequestTypeClass(type) {
    switch (type.toLowerCase()) {
        case 'information update':
            return 'bg-blue-100 text-blue-800';
        case 'certificate request':
            return 'bg-purple-100 text-purple-800';
        case 'transcript request':
            return 'bg-orange-100 text-orange-800';
        case 'document request':
            return 'bg-indigo-100 text-indigo-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Data Management Functions
function getRequestDetails(requestId) {
    // Simulate getting request details from server
    const requests = {
        'REQ-2024-001': {
            requestId: 'REQ-2024-001',
            student: {
                name: 'Maria Garcia',
                id: 'BSIT-2024-001',
                course: 'BS Information Technology',
                contact: '09123456789'
            },
            requestType: 'Information Update',
            details: 'Update contact information and address',
            status: 'Processing',
            priority: 'medium',
            date: '2024-01-15',
            description: 'Student needs to update their contact information and residential address for the current semester.'
        },
        'REQ-2024-002': {
            requestId: 'REQ-2024-002',
            student: {
                name: 'Juan Santos',
                id: 'BSCS-2024-015',
                course: 'BS Computer Science',
                contact: '09187654321'
            },
            requestType: 'Certificate Request',
            details: 'Request for Good Moral Certificate',
            status: 'Completed',
            priority: 'high',
            date: '2024-01-14',
            description: 'Student needs Good Moral Certificate for job application.'
        },
        'REQ-2024-003': {
            requestId: 'REQ-2024-003',
            student: {
                name: 'Ana Rodriguez',
                id: 'BSBA-2024-008',
                course: 'BS Business Administration',
                contact: '09998887777'
            },
            requestType: 'Transcript Request',
            details: 'Official transcript for job application',
            status: 'Pending',
            priority: 'urgent',
            date: '2024-01-15',
            description: 'Student needs official transcript for job application at a multinational company.'
        }
    };

    return requests[requestId] || {
        requestId: requestId,
        student: { name: 'Unknown', id: 'Unknown', course: 'Unknown', contact: 'Unknown' },
        requestType: 'Unknown',
        details: 'Unknown',
        status: 'Unknown',
        priority: 'Unknown',
        date: 'N/A',
        description: 'Request details not available'
    };
}

function getStudentDetails(studentId) {
    // Simulate getting student details from server
    const students = {
        'BSIT-2024-001': {
            studentId: 'BSIT-2024-001',
            personal: {
                name: 'Maria Garcia',
                dateOfBirth: '1999-05-15',
                gender: 'Female',
                nationality: 'Filipino',
                address: '123 Main Street, Quezon City'
            },
            contact: {
                email: 'maria.garcia@email.com',
                phone: '09123456789',
                emergencyContact: 'Juan Garcia (Father) - 09123456788'
            },
            academic: {
                course: 'BS Information Technology',
                yearLevel: '3rd Year',
                enrollmentDate: '2021-06-15',
                gpa: '3.85',
                unitsCompleted: '78',
                unitsEnrolled: '21'
            },
            academicHistory: [
                { semester: '1st Sem 2023-2024', gpa: '3.90', status: 'Completed' },
                { semester: '2nd Sem 2022-2023', gpa: '3.85', status: 'Completed' },
                { semester: '1st Sem 2022-2023', gpa: '3.80', status: 'Completed' }
            ],
            documents: [
                { type: 'Form 138', status: 'Submitted', date: '2021-06-10' },
                { type: 'PSA Birth Certificate', status: 'Submitted', date: '2021-06-10' },
                { type: 'Good Moral Certificate', status: 'Available', date: '2023-12-15' }
            ]
        },
        'BSCS-2024-015': {
            studentId: 'BSCS-2024-015',
            personal: {
                name: 'Juan Santos',
                dateOfBirth: '2000-08-22',
                gender: 'Male',
                nationality: 'Filipino',
                address: '456 Oak Avenue, Makati City'
            },
            contact: {
                email: 'juan.santos@email.com',
                phone: '09187654321',
                emergencyContact: 'Maria Santos (Mother) - 09187654320'
            },
            academic: {
                course: 'BS Computer Science',
                yearLevel: '4th Year',
                enrollmentDate: '2020-06-20',
                gpa: '3.92',
                unitsCompleted: '105',
                unitsEnrolled: '18'
            },
            academicHistory: [
                { semester: '1st Sem 2023-2024', gpa: '3.95', status: 'Completed' },
                { semester: '2nd Sem 2022-2023', gpa: '3.90', status: 'Completed' },
                { semester: '1st Sem 2022-2023', gpa: '3.88', status: 'Completed' }
            ],
            documents: [
                { type: 'Form 138', status: 'Submitted', date: '2020-06-15' },
                { type: 'PSA Birth Certificate', status: 'Submitted', date: '2020-06-15' },
                { type: 'Good Moral Certificate', status: 'Issued', date: '2024-01-14' }
            ]
        },
        'BSBA-2024-008': {
            studentId: 'BSBA-2024-008',
            personal: {
                name: 'Ana Rodriguez',
                dateOfBirth: '2001-03-10',
                gender: 'Female',
                nationality: 'Filipino',
                address: '789 Pine Street, Manila'
            },
            contact: {
                email: 'ana.rodriguez@email.com',
                phone: '09998887777',
                emergencyContact: 'Carlos Rodriguez (Father) - 09998887776'
            },
            academic: {
                course: 'BS Business Administration',
                yearLevel: '2nd Year',
                enrollmentDate: '2022-06-10',
                gpa: '3.75',
                unitsCompleted: '45',
                unitsEnrolled: '24'
            },
            academicHistory: [
                { semester: '1st Sem 2023-2024', gpa: '3.80', status: 'Completed' },
                { semester: '2nd Sem 2022-2023', gpa: '3.70', status: 'Completed' },
                { semester: '1st Sem 2022-2023', gpa: '3.75', status: 'Completed' }
            ],
            documents: [
                { type: 'Form 138', status: 'Submitted', date: '2022-06-05' },
                { type: 'PSA Birth Certificate', status: 'Submitted', date: '2022-06-05' },
                { type: 'Good Moral Certificate', status: 'Pending', date: '2024-01-15' }
            ]
        }
    };

    return students[studentId] || {
        studentId: studentId,
        personal: { name: 'Unknown', dateOfBirth: 'N/A', gender: 'Unknown', nationality: 'Unknown', address: 'Unknown' },
        contact: { email: 'Unknown', phone: 'Unknown', emergencyContact: 'Unknown' },
        academic: { course: 'Unknown', yearLevel: 'Unknown', enrollmentDate: 'N/A', gpa: 'N/A', unitsCompleted: 'N/A', unitsEnrolled: 'N/A' },
        academicHistory: [],
        documents: []
    };
}

function populateProcessRequestModal(details) {
    const contentDiv = document.getElementById('requestInfoContent');
    if (!contentDiv) return;

    contentDiv.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm font-medium text-gray-700">Request ID</p>
                <p class="text-sm text-gray-900">${details.requestId}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-700">Student Name</p>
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
                <p class="text-sm font-medium text-gray-700">Request Type</p>
                <p class="text-sm text-gray-900">${details.requestType}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-700">Priority</p>
                <p class="text-sm text-gray-900">${details.priority}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-700">Description</p>
                <p class="text-sm text-gray-900">${details.description}</p>
            </div>
        </div>
    `;
}

function populateStudentRecordDetailsModal(details) {
    const contentDiv = document.getElementById('studentRecordDetailsContent');
    if (!contentDiv) return;

    contentDiv.innerHTML = `
        <!-- Personal Information -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Full Name</p>
                    <p class="text-sm text-gray-900">${details.personal.name}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Date of Birth</p>
                    <p class="text-sm text-gray-900">${details.personal.dateOfBirth}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Gender</p>
                    <p class="text-sm text-gray-900">${details.personal.gender}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Nationality</p>
                    <p class="text-sm text-gray-900">${details.personal.nationality}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-700">Address</p>
                    <p class="text-sm text-gray-900">${details.personal.address}</p>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Contact Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Email Address</p>
                    <p class="text-sm text-gray-900">${details.contact.email}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Phone Number</p>
                    <p class="text-sm text-gray-900">${details.contact.phone}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-700">Emergency Contact</p>
                    <p class="text-sm text-gray-900">${details.contact.emergencyContact}</p>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Course</p>
                    <p class="text-sm text-gray-900">${details.academic.course}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Year Level</p>
                    <p class="text-sm text-gray-900">${details.academic.yearLevel}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">GPA</p>
                    <p class="text-sm text-gray-900">${details.academic.gpa}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Enrollment Date</p>
                    <p class="text-sm text-gray-900">${details.academic.enrollmentDate}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Units Completed</p>
                    <p class="text-sm text-gray-900">${details.academic.unitsCompleted}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Units Enrolled</p>
                    <p class="text-sm text-gray-900">${details.academic.unitsEnrolled}</p>
                </div>
            </div>
        </div>

        <!-- Academic History -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic History</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Semester</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">GPA</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        ${details.academicHistory.map(history => `
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">${history.semester}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${history.gpa}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${history.status}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Documents -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Documents</h4>
            <div class="space-y-3">
                ${details.documents.map(doc => `
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                        <div>
                            <h5 class="font-medium text-gray-900">${doc.type}</h5>
                            <p class="text-sm text-gray-500">Submitted: ${doc.date}</p>
                        </div>
                        <span class="${getDocumentStatusClass(doc.status)} px-2 py-1 rounded-full text-xs font-semibold">
                            ${doc.status}
                        </span>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
}

function getDocumentStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'submitted':
        case 'available':
        case 'issued':
            return 'bg-green-100 text-green-800';
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'missing':
        case 'expired':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Overview Update Functions
function updateStudentRecordsOverview() {
    // Simulate updating student records overview
    const overviewData = {
        totalStudents: 1247,
        pendingRequests: 18,
        processedToday: 156,
        satisfactionRate: '89%'
    };

    // Update overview cards if elements exist
    console.log('Student records overview updated:', overviewData);
}

function updateStudentRecordsTable() {
    // Refresh the student records table
    loadStudentRecordsTable();
}

// Utility Functions
function getStudentRecordsStatistics() {
    // Get student records statistics for reporting
    return {
        totalStudents: 1247,
        pendingRequests: 18,
        processedToday: 156,
        satisfactionRate: 89,
        averageProcessingTime: '2 hours',
        requestsByType: {
            'Information Update': 45,
            'Certificate Request': 23,
            'Transcript Request': 12,
            'Document Request': 8
        }
    };
}

function validateStudentData() {
    // Validate student data for accuracy
    console.log('Validating student data...');
    
    // In a real implementation, this would check for data consistency
    // and return validation results
    return {
        isValid: true,
        errors: [],
        warnings: []
    };
} 