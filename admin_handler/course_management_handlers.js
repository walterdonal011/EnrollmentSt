// Course & Curriculum Management Handlers
// These functions handle course, subject, and curriculum management operations

// Course & Curriculum Management Functions
function initializeCourseManagement() {
    // Add event listeners for search and filtering
    document.getElementById('courseSearch').addEventListener('input', filterCoursesBySearch);
    document.getElementById('courseStatusFilter').addEventListener('change', filterCoursesByStatus);
    document.getElementById('courseDepartmentFilter').addEventListener('change', filterCoursesByDepartment);
    
    document.getElementById('subjectSearch').addEventListener('input', filterSubjectsBySearch);
    document.getElementById('subjectTypeFilter').addEventListener('change', filterSubjectsByType);
    document.getElementById('subjectYearFilter').addEventListener('change', filterSubjectsByYear);
    
    document.getElementById('curriculumSearch').addEventListener('input', filterCurriculumsBySearch);
    document.getElementById('curriculumYearFilter').addEventListener('change', filterCurriculumsByYear);
    document.getElementById('curriculumStatusFilter').addEventListener('change', filterCurriculumsByStatus);
}

// Tab Management
function showCourseTab() {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show courses tab
    document.getElementById('coursesTab').classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('nav button').forEach(btn => {
        btn.classList.remove('border-blue-500', 'text-blue-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    event.target.classList.remove('border-transparent', 'text-gray-500');
    event.target.classList.add('border-blue-500', 'text-blue-600');
}

function showSubjectTab() {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show subjects tab
    document.getElementById('subjectsTab').classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('nav button').forEach(btn => {
        btn.classList.remove('border-green-500', 'text-green-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    event.target.classList.remove('border-transparent', 'text-gray-500');
    event.target.classList.add('border-green-500', 'text-green-600');
}

function showCurriculumTab() {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show curriculums tab
    document.getElementById('curriculumsTab').classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('nav button').forEach(btn => {
        btn.classList.remove('border-purple-500', 'text-purple-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    event.target.classList.remove('border-transparent', 'text-gray-500');
    event.target.classList.add('border-purple-500', 'text-purple-600');
}

// Course Filter Functions
function filterCoursesBySearch() {
    const searchTerm = document.getElementById('courseSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.course-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterCoursesByStatus() {
    const status = document.getElementById('courseStatusFilter').value;
    const rows = document.querySelectorAll('.course-row');
    
    rows.forEach(row => {
        if (status === 'all' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterCoursesByDepartment() {
    const department = document.getElementById('courseDepartmentFilter').value;
    const rows = document.querySelectorAll('.course-row');
    
    rows.forEach(row => {
        if (department === 'all' || row.getAttribute('data-department') === department) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Subject Filter Functions
function filterSubjectsBySearch() {
    const searchTerm = document.getElementById('subjectSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.subject-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterSubjectsByType() {
    const type = document.getElementById('subjectTypeFilter').value;
    const rows = document.querySelectorAll('.subject-row');
    
    rows.forEach(row => {
        if (type === 'all' || row.getAttribute('data-type') === type) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterSubjectsByYear() {
    const year = document.getElementById('subjectYearFilter').value;
    const rows = document.querySelectorAll('.subject-row');
    
    rows.forEach(row => {
        if (year === 'all' || row.getAttribute('data-year') === year) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Curriculum Filter Functions
function filterCurriculumsBySearch() {
    const searchTerm = document.getElementById('curriculumSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.curriculum-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterCurriculumsByYear() {
    const year = document.getElementById('curriculumYearFilter').value;
    const rows = document.querySelectorAll('.curriculum-row');
    
    rows.forEach(row => {
        if (year === 'all' || row.getAttribute('data-year') === year) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterCurriculumsByStatus() {
    const status = document.getElementById('curriculumStatusFilter').value;
    const rows = document.querySelectorAll('.curriculum-row');
    
    rows.forEach(row => {
        if (status === 'all' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Course Modal Functions
function openCourseModal() {
    document.getElementById('courseModalTitle').textContent = 'Add New Course';
    document.getElementById('courseForm').reset();
    document.getElementById('courseId').value = '';
    document.getElementById('courseModal').classList.remove('hidden');
}

function closeCourseModal() {
    document.getElementById('courseModal').classList.add('hidden');
}

// Admin Course Details modal controls (aligned with staff view)
function openCourseDetailsModal() {
    const modal = document.getElementById('courseDetailsModal');
    if (modal) modal.classList.remove('hidden');
}

function closeCourseDetailsModal() {
    const modal = document.getElementById('courseDetailsModal');
    if (modal) modal.classList.add('hidden');
}

function viewCourseDetails(courseCode) {
    const details = getCourseDetails(courseCode);
    populateCourseDetailsModal(details);
    openCourseDetailsModal();
}

function populateCourseDetailsModal(details) {
    const contentDiv = document.getElementById('courseDetailsContent');
    if (!contentDiv) return;

    contentDiv.innerHTML = `
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Course Code</p>
                    <p class="text-sm text-gray-900">${details.courseCode}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Course Name</p>
                    <p class="text-sm text-gray-900">${details.courseName}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Level</p>
                    <p class="text-sm text-gray-900">${details.level}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Duration</p>
                    <p class="text-sm text-gray-900">${details.duration}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Total Units</p>
                    <p class="text-sm text-gray-900">${details.totalUnits}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Status</p>
                    <p class="text-sm text-gray-900">${details.status}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Description</h4>
            <div class="space-y-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Description</p>
                    <p class="text-sm text-gray-900">${details.description}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Career Opportunities</p>
                    <p class="text-sm text-gray-900">${details.careerOpportunities}</p>
                </div>
            </div>
        </div>
    `;
}

// Ensure global availability for inline onclick handlers in admin_db.php
if (typeof window !== 'undefined') {
    window.viewCourseDetails = viewCourseDetails;
    window.openCourseDetailsModal = openCourseDetailsModal;
    window.closeCourseDetailsModal = closeCourseDetailsModal;
}

// Data provider for course details (demo/static; mirror of staff handler)
function getCourseDetails(courseCode) {
    const courses = {
        'BSIT': {
            courseCode: 'BSIT',
            courseName: 'Bachelor of Science in Information Technology',
            level: 'Undergraduate',
            duration: '4 Years',
            totalUnits: '144',
            description: 'A comprehensive program that prepares students for careers in information technology, software development, and system administration.',
            careerOpportunities: 'Software Developer, System Administrator, IT Consultant, Database Administrator, Network Engineer',
            status: 'Active',
            lastUpdated: '2024-01-10'
        },
        'BSCS': {
            courseCode: 'BSCS',
            courseName: 'Bachelor of Science in Computer Science',
            level: 'Undergraduate',
            duration: '4 Years',
            totalUnits: '150',
            description: 'A rigorous program focused on computer science theory, algorithms, and software engineering principles.',
            careerOpportunities: 'Software Engineer, Data Scientist, AI/ML Engineer, Systems Analyst, Research Scientist',
            status: 'Active',
            lastUpdated: '2024-01-08'
        },
        'BSBA': {
            courseCode: 'BSBA',
            courseName: 'Bachelor of Science in Business Administration',
            level: 'Undergraduate',
            duration: '4 Years',
            totalUnits: '138',
            description: 'A comprehensive business program covering management, marketing, finance, and entrepreneurship.',
            careerOpportunities: 'Business Manager, Marketing Specialist, Financial Analyst, Entrepreneur, HR Manager',
            status: 'Pending Review',
            lastUpdated: '2024-01-15'
        }
    };

    return courses[courseCode] || {
        courseCode,
        courseName: 'Unknown Course',
        level: 'Unknown',
        duration: 'Unknown',
        totalUnits: '0',
        description: 'Course details not available',
        careerOpportunities: 'Not available',
        status: 'Unknown',
        lastUpdated: 'N/A'
    };
}

function editCourse(courseId) {
    document.getElementById('courseModalTitle').textContent = 'Edit Course';
    document.getElementById('courseId').value = courseId;
    
    // Populate form with course data (this would be fetched from server)
    document.getElementById('courseName').value = 'BS Information Technology';
    document.getElementById('courseCode').value = 'BSIT';
    document.getElementById('courseDepartment').value = 'IT';
    document.getElementById('courseDuration').value = '4';
    document.getElementById('courseUnits').value = '144';
    document.getElementById('courseCapacity').value = '50';
    document.getElementById('courseDescription').value = 'Bachelor of Science in Information Technology';
    // Minimum GPA field removed from UI; no value to set
    document.getElementById('courseStatus').value = 'active';
    
    document.getElementById('courseModal').classList.remove('hidden');
}

function viewCourse(courseId) {
    Swal.fire({
        title: 'Course Details',
        html: `
            <div class="text-left">
                <div class="mb-3">
                    <strong>Course Name:</strong> BS Information Technology
                </div>
                <div class="mb-3">
                    <strong>Course Code:</strong> BSIT
                </div>
                <div class="mb-3">
                    <strong>Department:</strong> Information Technology
                </div>
                <div class="mb-3">
                    <strong>Duration:</strong> 4 Years
                </div>
                <div class="mb-3">
                    <strong>Total Units:</strong> 144 Units
                </div>
                <div class="mb-3">
                    <strong>Capacity:</strong> 50 Students
                </div>
                <div class="mb-3">
                    <strong>Status:</strong> <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                </div>
            </div>
        `,
        confirmButtonColor: '#3085d6'
    });
}

function manageCourseSubjects(courseId) {
    Swal.fire({
        title: 'Manage Course Subjects',
        text: 'This feature will allow you to assign subjects to this course.',
        icon: 'info',
        confirmButtonColor: '#3085d6'
    });
}

function deleteCourse(courseId) {
    Swal.fire({
        title: 'Delete Course?',
        text: 'This action cannot be undone. The course will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete course!',
        cancelButtonText: 'Cancel'
    }).then(async (result) => {
        if (!result.isConfirmed) return;
        try {
            const form = new FormData();
            form.append('courseCode', courseId);
            const response = await fetch('../admin_handler/delete_course.php', { method: 'POST', body: form });
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Delete failed');
            }
            await Swal.fire('Course Deleted!', 'The course has been successfully deleted.', 'success');
            window.location.reload();
        } catch (err) {
            Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Operation failed.' });
        }
    });
}

// Subject Modal Functions
function openSubjectModal() {
    document.getElementById('subjectModalTitle').textContent = 'Add New Subject';
    document.getElementById('subjectForm').reset();
    document.getElementById('subjectId').value = '';
    document.getElementById('subjectModal').classList.remove('hidden');
}

function closeSubjectModal() {
    document.getElementById('subjectModal').classList.add('hidden');
}

function editSubject(subjectId) {
    document.getElementById('subjectModalTitle').textContent = 'Edit Subject';
    document.getElementById('subjectId').value = subjectId;
    
    // Populate form with subject data
    document.getElementById('subjectName').value = 'Introduction to Computing';
    document.getElementById('subjectCode').value = 'IT101';
    document.getElementById('subjectType').value = 'lecture';
    document.getElementById('subjectUnits').value = '3';
    document.getElementById('lectureHours').value = '3';
    document.getElementById('labHours').value = '0';
    document.getElementById('subjectDescription').value = 'Introduction to computing concepts and fundamentals';
    
    document.getElementById('subjectModal').classList.remove('hidden');
}

// BSIT Subject Editing/Deletion wired to bsit_subjects_api.php
function editSubjectBSIT(code, description, units) {
    Swal.fire({
        title: 'Edit Subject',
        html: `
            <div class="text-left space-y-3">
                <label class="block text-sm">Subject Code</label>
                <input id="swal-subj-code" class="swal2-input" value="${code}" />
                <label class="block text-sm">Description</label>
                <input id="swal-subj-desc" class="swal2-input" value="${description}" />
                <label class="block text-sm">Units</label>
                <input id="swal-subj-units" type="number" min="0" step="1" class="swal2-input" value="${units}" />
            </div>
        `,
        focusConfirm: false,
        showCancelButton: true,
        preConfirm: () => {
            const newCode = document.getElementById('swal-subj-code').value.trim();
            const newDesc = document.getElementById('swal-subj-desc').value.trim();
            const newUnits = parseInt(document.getElementById('swal-subj-units').value, 10);
            if (!newCode || !newDesc || isNaN(newUnits)) {
                Swal.showValidationMessage('Please fill all fields correctly.');
                return false;
            }
            return { code: newCode, desc: newDesc, units: newUnits };
        }
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        const payload = {
            mode: 'update',
            original_subject_code: code,
            subject_code: res.value.code,
            subject_description: res.value.desc,
            units: res.value.units
        };
        try {
            const response = await fetch('../admin_handler/bsit_subjects_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Update failed');
            await Swal.fire('Updated!', 'Subject updated successfully.', 'success');
            window.location.reload();
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Error', text: e.message || 'Operation failed.' });
        }
    });
}

function deleteSubjectBSIT(code) {
    Swal.fire({
        title: 'Delete Subject?',
        text: 'This will remove the subject from all BSIT year/semester lists.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            const response = await fetch('../admin_handler/bsit_subjects_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mode: 'delete', subject_code: code })
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Delete failed');
            await Swal.fire('Deleted!', 'Subject deleted successfully.', 'success');
            window.location.reload();
        } catch (e) {
            Swal.fire({ icon: 'error', title: 'Error', text: e.message || 'Operation failed.' });
        }
    });
}

function viewSubject(subjectId) {
    Swal.fire({
        title: 'Subject Details',
        html: `
            <div class="text-left">
                <div class="mb-3">
                    <strong>Subject Name:</strong> Introduction to Computing
                </div>
                <div class="mb-3">
                    <strong>Subject Code:</strong> IT101
                </div>
                <div class="mb-3">
                    <strong>Type:</strong> Lecture
                </div>
                <div class="mb-3">
                    <strong>Units:</strong> 3 Units
                </div>
                <div class="mb-3">
                    <strong>Lecture Hours:</strong> 3 hours
                </div>
                <div class="mb-3">
                    <strong>Prerequisites:</strong> None
                </div>
            </div>
        `,
        confirmButtonColor: '#10B981'
    });
}

function managePrerequisites(subjectId) {
    Swal.fire({
        title: 'Manage Prerequisites',
        text: 'This feature will allow you to set prerequisites for this subject.',
        icon: 'info',
        confirmButtonColor: '#10B981'
    });
}

function deleteSubject(subjectId) {
    Swal.fire({
        title: 'Delete Subject?',
        text: 'This action cannot be undone. The subject will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#10B981',
        confirmButtonText: 'Yes, delete subject!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Subject Deleted!',
                'The subject has been successfully deleted.',
                'success'
            );
        }
    });
}

// Curriculum Modal Functions
function openCurriculumModal() {
    document.getElementById('curriculumModalTitle').textContent = 'Manage Curriculum';
    document.getElementById('curriculumForm').reset();
    document.getElementById('curriculumId').value = '';
    document.getElementById('assignedSubjects').innerHTML = '';
    document.getElementById('curriculumModal').classList.remove('hidden');
}

function closeCurriculumModal() {
    document.getElementById('curriculumModal').classList.add('hidden');
}

function editCurriculum(curriculumId) {
    document.getElementById('curriculumModalTitle').textContent = 'Edit Curriculum';
    document.getElementById('curriculumId').value = curriculumId;
    
    // Populate form with curriculum data
    document.getElementById('curriculumName').value = 'BSIT Curriculum 2024';
    document.getElementById('curriculumCourse').value = 'BSIT';
    document.getElementById('curriculumYear').value = '2024';
    
    // Load assigned subjects
    loadAssignedSubjects(curriculumId);
    
    document.getElementById('curriculumModal').classList.remove('hidden');
}

function viewCurriculum(curriculumId) {
    Swal.fire({
        title: 'Curriculum Details',
        html: `
            <div class="text-left">
                <div class="mb-3">
                    <strong>Curriculum Name:</strong> BSIT Curriculum 2024
                </div>
                <div class="mb-3">
                    <strong>Course:</strong> BS Information Technology
                </div>
                <div class="mb-3">
                    <strong>Year:</strong> 2024
                </div>
                <div class="mb-3">
                    <strong>Total Units:</strong> 144 Units
                </div>
                <div class="mb-3">
                    <strong>Status:</strong> <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                </div>
            </div>
        `,
        confirmButtonColor: '#8B5CF6'
    });
}

function manageCurriculumSubjects(curriculumId) {
    openCurriculumModal();
    editCurriculum(curriculumId);
}

function duplicateCurriculum(curriculumId) {
    Swal.fire({
        title: 'Duplicate Curriculum?',
        text: 'This will create a copy of the curriculum with a new year.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#F59E0B',
        cancelButtonColor: '#8B5CF6',
        confirmButtonText: 'Yes, duplicate!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Curriculum Duplicated!',
                'The curriculum has been successfully duplicated.',
                'success'
            );
        }
    });
}

function deleteCurriculum(curriculumId) {
    Swal.fire({
        title: 'Delete Curriculum?',
        text: 'This action cannot be undone. The curriculum will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#8B5CF6',
        confirmButtonText: 'Yes, delete curriculum!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Curriculum Deleted!',
                'The curriculum has been successfully deleted.',
                'success'
            );
        }
    });
}

function addSubjectToCurriculum() {
    const yearLevel = document.getElementById('yearLevel').value;
    const semester = document.getElementById('semester').value;
    const subject = document.getElementById('subjectSelect').value;
    
    if (!yearLevel || !semester || !subject) {
        Swal.fire({
            title: 'Missing Information',
            text: 'Please fill in all fields before adding a subject.',
            icon: 'warning',
            confirmButtonColor: '#8B5CF6'
        });
        return;
    }
    
    const assignedSubjects = document.getElementById('assignedSubjects');
    const subjectDiv = document.createElement('div');
    subjectDiv.className = 'flex justify-between items-center p-3 bg-white rounded border';
    subjectDiv.innerHTML = `
        <div>
            <div class="font-medium text-gray-900">${subject}</div>
            <div class="text-sm text-gray-500">${yearLevel} Year, ${semester} Semester</div>
        </div>
        <button onclick="removeSubjectFromCurriculum(this)" class="text-red-600 hover:text-red-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>
    `;
    
    assignedSubjects.appendChild(subjectDiv);
    
    // Clear form fields
    document.getElementById('yearLevel').value = '';
    document.getElementById('semester').value = '';
    document.getElementById('subjectSelect').value = '';
}

function removeSubjectFromCurriculum(button) {
    button.parentElement.remove();
}

function loadAssignedSubjects(curriculumId) {
    const assignedSubjects = document.getElementById('assignedSubjects');
    assignedSubjects.innerHTML = `
        <div class="flex justify-between items-center p-3 bg-white rounded border">
            <div>
                <div class="font-medium text-gray-900">IT101 - Introduction to Computing</div>
                <div class="text-sm text-gray-500">1st Year, 1st Semester</div>
            </div>
            <button onclick="removeSubjectFromCurriculum(this)" class="text-red-600 hover:text-red-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
        <div class="flex justify-between items-center p-3 bg-white rounded border">
            <div>
                <div class="font-medium text-gray-900">IT201 - Programming Fundamentals</div>
                <div class="text-sm text-gray-500">2nd Year, 1st Semester</div>
            </div>
            <button onclick="removeSubjectFromCurriculum(this)" class="text-red-600 hover:text-red-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    `;
}

// Form submissions
function bindCourseFormSubmission() {
    const courseForm = document.getElementById('courseForm');
    if (!courseForm) return;
    if (courseForm.dataset.bound === '1') return;
    courseForm.dataset.bound = '1';

    courseForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const courseId = formData.get('courseId');

        const confirm = await Swal.fire({
            title: courseId ? 'Update Course?' : 'Add New Course?',
            text: courseId ? 'This will update the existing course.' : 'This will create a new course.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, save!',
            cancelButtonText: 'Cancel'
        });

        if (!confirm.isConfirmed) return;

        try {
            const endpoint = courseId ? '../admin_handler/update_course.php' : '../admin_handler/create_course.php';
            const response = await fetch(endpoint, {
                method: 'POST',
                body: formData
            });
            const raw = await response.text();
            let result;
            try { result = JSON.parse(raw); } catch (_) { result = null; }

            if (!response.ok || !result || !result.success) {
                const message = (result && result.message) ? result.message : (raw ? raw.substring(0, 200) : 'Request failed');
                throw new Error(message);
            }

            await Swal.fire('Success!', courseId ? 'Course updated successfully.' : 'New course created successfully.', 'success');
            closeCourseModal();
            // Always reload to display the new server-rendered list
            window.location.reload();
        } catch (err) {
            Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Operation failed.' });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    bindCourseFormSubmission();

    const subjectForm = document.getElementById('subjectForm');
    if (subjectForm) {
        subjectForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const subjectId = formData.get('subjectId');
            
            Swal.fire({
                title: subjectId ? 'Update Subject?' : 'Add New Subject?',
                text: subjectId ? 'This will update the existing subject.' : 'This will create a new subject.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10B981',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Success!',
                        subjectId ? 'Subject has been updated successfully.' : 'New subject has been created successfully.',
                        'success'
                    ).then(() => {
                        closeSubjectModal();
                    });
                }
            });
        });
    }

    const curriculumForm = document.getElementById('curriculumForm');
    if (curriculumForm) {
        curriculumForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const curriculumId = formData.get('curriculumId');
            
            Swal.fire({
                title: curriculumId ? 'Update Curriculum?' : 'Create New Curriculum?',
                text: curriculumId ? 'This will update the existing curriculum.' : 'This will create a new curriculum.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#8B5CF6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Success!',
                        curriculumId ? 'Curriculum has been updated successfully.' : 'New curriculum has been created successfully.',
                        'success'
                    ).then(() => {
                        closeCurriculumModal();
                    });
                }
            });
        });
    }
}); 