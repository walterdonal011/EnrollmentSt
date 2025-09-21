// Enrollment Management Handlers
// These functions handle student enrollment management, including viewing profiles, transfers, and application processing

// Enrollment Management Functions
function initializeEnrollmentManagement() {
    // Add event listeners for search and filtering
    document.getElementById('enrollmentSearch').addEventListener('input', filterEnrollmentBySearch);
    document.getElementById('statusFilter').addEventListener('change', filterEnrollmentByStatus);
    document.getElementById('courseFilter').addEventListener('change', filterEnrollmentByCourse);
    document.getElementById('yearFilter').addEventListener('change', filterEnrollmentByYear);
    document.getElementById('transferType').addEventListener('change', toggleTransferFields);
}

// Filter functions
function filterEnrollmentBySearch() {
    const searchTerm = document.getElementById('enrollmentSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.enrollment-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterEnrollmentByStatus() {
    const status = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.enrollment-row');
    
    rows.forEach(row => {
        if (status === 'all' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterEnrollmentByCourse() {
    const course = document.getElementById('courseFilter').value;
    const rows = document.querySelectorAll('.enrollment-row');
    
    rows.forEach(row => {
        if (course === 'all' || row.getAttribute('data-course') === course) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterEnrollmentByYear() {
    const year = document.getElementById('yearFilter').value;
    const rows = document.querySelectorAll('.enrollment-row');
    
    rows.forEach(row => {
        if (year === 'all' || row.getAttribute('data-year') === year) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Student Profile Functions
function viewStudentProfile(studentId) {
    document.getElementById('studentProfileTitle').textContent = 'Student Profile';
    document.getElementById('studentProfileModal').classList.remove('hidden');
    
    // Load student profile data (this would be fetched from server)
    const sampleProfile = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Full Name:</span>
                        <span class="text-gray-900">John Smith</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Student ID:</span>
                        <span class="text-gray-900">2023-001234</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Email:</span>
                        <span class="text-gray-900">john.smith@student.ncst.edu.ph</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Contact:</span>
                        <span class="text-gray-900">+63 912 345 6789</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Birthdate:</span>
                        <span class="text-gray-900">March 15, 2005</span>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Information</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Course:</span>
                        <span class="text-gray-900">BS Information Technology</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Year Level:</span>
                        <span class="text-gray-900">2nd Year</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Enrollment Status:</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Enrolled</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Enrollment Date:</span>
                        <span class="text-gray-900">August 15, 2023</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">GPA:</span>
                        <span class="text-gray-900">3.85</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Enrollment History</h4>
            <div class="space-y-2">
                <div class="flex justify-between items-center p-3 bg-white rounded border">
                    <div>
                        <div class="font-medium text-gray-900">BS Information Technology - 2nd Year</div>
                        <div class="text-sm text-gray-500">August 2023 - Present</div>
                    </div>
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Current</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-white rounded border">
                    <div>
                        <div class="font-medium text-gray-900">BS Information Technology - 1st Year</div>
                        <div class="text-sm text-gray-500">August 2022 - May 2023</div>
                    </div>
                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('studentProfileContent').innerHTML = sampleProfile;
}

function closeStudentProfileModal() {
    document.getElementById('studentProfileModal').classList.add('hidden');
}

function editStudentProfile(studentId) {
    // This would open an edit modal with the student's information
    Swal.fire({
        title: 'Edit Student Profile',
        text: 'This feature will allow editing of student information.',
        icon: 'info',
        confirmButtonColor: '#3085d6'
    });
}

// Transfer Functions
function openTransferModal() {
    document.getElementById('transferModal').classList.remove('hidden');
    document.getElementById('transferForm').reset();
    document.getElementById('transferStudentId').value = '';
    
    // Hide all transfer-specific fields initially
    document.getElementById('newCourseField').classList.add('hidden');
    document.getElementById('newYearField').classList.add('hidden');
    document.getElementById('newDepartmentField').classList.add('hidden');
}

function closeTransferModal() {
    document.getElementById('transferModal').classList.add('hidden');
}

function transferStudent(studentId) {
    document.getElementById('transferStudentId').value = studentId;
    document.getElementById('transferStudentSelect').value = studentId;
    openTransferModal();
}

function toggleTransferFields() {
    const transferType = document.getElementById('transferType').value;
    
    // Hide all fields
    document.getElementById('newCourseField').classList.add('hidden');
    document.getElementById('newYearField').classList.add('hidden');
    document.getElementById('newDepartmentField').classList.add('hidden');
    
    // Show relevant field based on transfer type
    if (transferType === 'course') {
        document.getElementById('newCourseField').classList.remove('hidden');
    } else if (transferType === 'year') {
        document.getElementById('newYearField').classList.remove('hidden');
    } else if (transferType === 'department') {
        document.getElementById('newDepartmentField').classList.remove('hidden');
    }
}

function viewTransferHistory(studentId) {
    Swal.fire({
        title: 'Transfer History',
        html: `
            <div class="text-left">
                <div class="mb-3 p-3 bg-gray-50 rounded">
                    <div class="font-medium">Course Transfer</div>
                    <div class="text-sm text-gray-600">From: BS Information Technology</div>
                    <div class="text-sm text-gray-600">To: BS Computer Science</div>
                    <div class="text-sm text-gray-500">Date: September 10, 2023</div>
                    <div class="text-sm text-gray-500">Reason: Academic interest change</div>
                </div>
                <div class="p-3 bg-gray-50 rounded">
                    <div class="font-medium">Year Level Transfer</div>
                    <div class="text-sm text-gray-600">From: 2nd Year</div>
                    <div class="text-sm text-gray-600">To: 3rd Year</div>
                    <div class="text-sm text-gray-500">Date: June 15, 2023</div>
                    <div class="text-sm text-gray-500">Reason: Advanced standing</div>
                </div>
            </div>
        `,
        confirmButtonColor: '#3085d6'
    });
}

// Application Functions
function openNewApplicationModal() {
    document.getElementById('newApplicationModal').classList.remove('hidden');
    document.getElementById('newApplicationForm').reset();
}

function closeNewApplicationModal() {
    document.getElementById('newApplicationModal').classList.add('hidden');
}

function approveApplication(studentId) {
    Swal.fire({
        title: 'Approve Application?',
        text: 'This will approve the student application and enroll them.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, approve!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Application Approved!',
                'The student has been successfully enrolled.',
                'success'
            );
        }
    });
}

function rejectApplication(studentId) {
    Swal.fire({
        title: 'Reject Application?',
        text: 'Please provide a reason for rejection:',
        input: 'textarea',
        inputPlaceholder: 'Enter rejection reason...',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Reject Application',
        cancelButtonText: 'Cancel',
        inputValidator: (value) => {
            if (!value) {
                return 'You need to provide a reason for rejection!';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Application Rejected!',
                'The application has been rejected with the provided reason.',
                'success'
            );
        }
    });
}

function updateEnrollmentStatus(studentId) {
    Swal.fire({
        title: 'Update Enrollment Status',
        input: 'select',
        inputOptions: {
            'enrolled': 'Enrolled',
            'pending': 'Pending',
            'transferred': 'Transferred',
            'graduated': 'Graduated',
            'dropped': 'Dropped'
        },
        inputPlaceholder: 'Select status...',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Update Status',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Status Updated!',
                'The enrollment status has been successfully updated.',
                'success'
            );
        }
    });
}

// Form submissions
document.addEventListener('DOMContentLoaded', function() {
    const transferForm = document.getElementById('transferForm');
    if (transferForm) {
        transferForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            Swal.fire({
                title: 'Process Transfer?',
                text: 'This will transfer the student to the new course/year/department.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#8B5CF6',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, process transfer!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Transfer Processed!',
                        'The student transfer has been successfully processed.',
                        'success'
                    ).then(() => {
                        closeTransferModal();
                    });
                }
            });
        });
    }

    const newApplicationForm = document.getElementById('newApplicationForm');
    if (newApplicationForm) {
        newApplicationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Submit Application?',
                text: 'This will create a new student application.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, submit!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Application Submitted!',
                        'The new student application has been successfully created.',
                        'success'
                    ).then(() => {
                        closeNewApplicationModal();
                    });
                }
            });
        });
    }
}); 