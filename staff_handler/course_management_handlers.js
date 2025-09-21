// Course Management Handlers
// These functions handle course management, subject management, curriculum structure, and report generation

// Course Management Functions
function initializeCourseManagement() {
    // Load course management data
    loadCourseManagement();
    
    // Setup event listeners
    setupCourseManagementEventListeners();
    
    // Initialize course management overview
    updateCourseManagementOverview();
}

// Load Course Management
function loadCourseManagement() {
    // Simulate loading course management data
    console.log('Loading course management...');
    
    // Update course management overview
    updateCourseManagementOverview();
    
    // Load initial table data
    loadCourseManagementTable();
}

// Setup Event Listeners
function setupCourseManagementEventListeners() {
    // Form submission listeners
    const addCourseForm = document.getElementById('addCourseForm');
    if (addCourseForm) {
        addCourseForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addNewCourse(this);
        });
    }

    const addSubjectForm = document.getElementById('addSubjectForm');
    if (addSubjectForm) {
        addSubjectForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addNewSubject(this);
        });
    }

    const editCourseForm = document.getElementById('editCourseForm');
    if (editCourseForm) {
        editCourseForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateCourse(this);
        });
    }

    // Search and filter listeners
    const courseSearch = document.getElementById('courseSearch');
    if (courseSearch) {
        courseSearch.addEventListener('input', function() {
            filterCourseTable();
        });
    }

    const courseLevelFilter = document.getElementById('courseLevelFilter');
    if (courseLevelFilter) {
        courseLevelFilter.addEventListener('change', function() {
            filterCourseTable();
        });
    }

    const courseStatusFilter = document.getElementById('courseStatusFilter');
    if (courseStatusFilter) {
        courseStatusFilter.addEventListener('change', function() {
            filterCourseTable();
        });
    }
}

// Modal Functions
function openAddCourseModal() {
    document.getElementById('addCourseModal').classList.remove('hidden');
}

function closeAddCourseModal() {
    document.getElementById('addCourseModal').classList.add('hidden');
    document.getElementById('addCourseForm').reset();
}

function openAddSubjectModal() {
    document.getElementById('addSubjectModal').classList.remove('hidden');
}

function closeAddSubjectModal() {
    document.getElementById('addSubjectModal').classList.add('hidden');
    document.getElementById('addSubjectForm').reset();
}

function openCourseDetailsModal() {
    document.getElementById('courseDetailsModal').classList.remove('hidden');
}

function closeCourseDetailsModal() {
    document.getElementById('courseDetailsModal').classList.add('hidden');
}

function openManageSubjectsModal() {
    document.getElementById('manageSubjectsModal').classList.remove('hidden');
}

function closeManageSubjectsModal() {
    document.getElementById('manageSubjectsModal').classList.add('hidden');
}

function openEditCourseModal() {
    document.getElementById('editCourseModal').classList.remove('hidden');
}

function closeEditCourseModal() {
    document.getElementById('editCourseModal').classList.add('hidden');
    document.getElementById('editCourseForm').reset();
}

// Form Processing Functions
function addNewCourse(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Adding New Course...',
        text: 'Please wait while we add the new course.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate adding course
    setTimeout(() => {
        Swal.fire({
            title: 'Course Added!',
            text: 'New course has been added successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeAddCourseModal();
            updateCourseManagementTable();
        });
    }, 2000);
}

function addNewSubject(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Adding New Subject...',
        text: 'Please wait while we add the new subject.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate adding subject
    setTimeout(() => {
        Swal.fire({
            title: 'Subject Added!',
            text: 'New subject has been added successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeAddSubjectModal();
            updateCourseManagementTable();
        });
    }, 2000);
}

function updateCourse(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Updating Course...',
        text: 'Please wait while we update the course.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate updating course
    setTimeout(() => {
        Swal.fire({
            title: 'Course Updated!',
            text: 'Course has been updated successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeEditCourseModal();
            updateCourseManagementTable();
        });
    }, 2000);
}

// Course Management Functions
function viewCourseDetails(courseCode) {
    // Load course details for viewing
    const courseDetails = getCourseDetails(courseCode);
    
    // Populate details modal
    populateCourseDetailsModal(courseDetails);
    
    // Open details modal
    openCourseDetailsModal();
}

function editCourse(courseCode) {
    // Load course details for editing
    const courseDetails = getCourseDetails(courseCode);
    
    // Populate edit modal with course details
    populateEditCourseModal(courseDetails);
    
    // Open edit modal
    openEditCourseModal();
}

function manageSubjects(courseCode) {
    // Load subjects for the course
    const subjects = getCourseSubjects(courseCode);
    
    // Populate subjects modal
    populateManageSubjectsModal(courseCode, subjects);
    
    // Open subjects modal
    openManageSubjectsModal();
}

// Filter and Search Functions
function applyCourseFilters() {
    const searchTerm = document.getElementById('courseSearch').value;
    const courseLevelFilter = document.getElementById('courseLevelFilter').value;
    const courseStatusFilter = document.getElementById('courseStatusFilter').value;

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
            text: 'Course filters have been applied successfully.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            updateCourseManagementTable();
        });
    }, 1500);
}

function filterCourseTable() {
    // Real-time filtering as user types or changes filters
    const searchTerm = document.getElementById('courseSearch').value.toLowerCase();
    const courseLevelFilter = document.getElementById('courseLevelFilter').value;
    const courseStatusFilter = document.getElementById('courseStatusFilter').value;

    // Filter table rows based on criteria
    const tableBody = document.getElementById('courseManagementTableBody');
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
            
            // Course level filter
            if (courseLevelFilter !== 'all') {
                const levelCell = row.querySelector('td:nth-child(1)');
                if (levelCell) {
                    const levelText = levelCell.textContent.toLowerCase();
                    if (!levelText.includes(courseLevelFilter)) {
                        showRow = false;
                    }
                }
            }
            
            // Status filter
            if (courseStatusFilter !== 'all') {
                const statusCell = row.querySelector('td:nth-child(4)');
                if (statusCell) {
                    const statusText = statusCell.textContent.toLowerCase();
                    if (!statusText.includes(courseStatusFilter)) {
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
function exportCurriculumReport() {
    Swal.fire({
        title: 'Export Curriculum Report',
        text: 'Select the format for your curriculum report:',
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
            exportCurriculumReportByFormat(result.value);
        }
    });
}

function exportCurriculumReportByFormat(format) {
    Swal.fire({
        title: 'Generating Report...',
        text: `Please wait while we generate your curriculum report in ${format.toUpperCase()} format.`,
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
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Curriculum report content would be here')}`;
        link.download = `curriculum_report_${new Date().toISOString().split('T')[0]}.${format}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Report Exported!',
            text: `Your curriculum report has been exported successfully in ${format.toUpperCase()} format.`,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }, 3000);
}

// Table Management Functions
function loadCourseManagementTable() {
    // Simulate loading course management data
    const coursesData = [
        {
            courseCode: 'BSIT',
            courseName: 'BS Information Technology',
            subjects: '24 Subjects',
            units: '144 Units',
            status: 'Active',
            lastUpdated: '2024-01-10',
            level: 'Undergraduate',
            duration: '4 Years'
        },
        {
            courseCode: 'BSCS',
            courseName: 'BS Computer Science',
            subjects: '26 Subjects',
            units: '150 Units',
            status: 'Active',
            lastUpdated: '2024-01-08',
            level: 'Undergraduate',
            duration: '4 Years'
        },
        {
            courseCode: 'BSBA',
            courseName: 'BS Business Administration',
            subjects: '22 Subjects',
            units: '138 Units',
            status: 'Pending Review',
            lastUpdated: '2024-01-15',
            level: 'Undergraduate',
            duration: '4 Years'
        }
    ];

    // Update table with data
    updateCourseManagementTableWithData(coursesData);
}

function updateCourseManagementTableWithData(data) {
    const tableBody = document.getElementById('courseManagementTableBody');
    if (!tableBody) return;

    // Clear existing rows
    tableBody.innerHTML = '';

    // Add new rows
    data.forEach(item => {
        const row = createCourseManagementRow(item);
        tableBody.appendChild(row);
    });
}

function createCourseManagementRow(item) {
    const row = document.createElement('tr');
    
    const statusClass = getCourseStatusClass(item.status);
    
    row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-blue-600">${item.courseCode}</span>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">${item.courseName}</div>
                    <div class="text-sm text-gray-500">${item.duration} • ${item.level}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.subjects}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.units}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.lastUpdated}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <button onclick="viewCourseDetails('${item.courseCode}')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
            <button onclick="editCourse('${item.courseCode}')" class="text-green-600 hover:text-green-900 mr-3">Edit</button>
            <button onclick="manageSubjects('${item.courseCode}')" class="text-purple-600 hover:text-purple-900">Subjects</button>
        </td>
    `;
    
    return row;
}

function getCourseStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'inactive':
            return 'bg-red-100 text-red-800';
        case 'pending review':
            return 'bg-yellow-100 text-yellow-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Data Management Functions
function getCourseDetails(courseCode) {
    // Simulate getting course details from server
    const courses = {
        'BSIT': {
            courseCode: 'BSIT',
            courseName: 'Bachelor of Science in Information Technology',
            level: 'Undergraduate',
            duration: '4 Years',
            totalUnits: '144',
            description: 'A comprehensive program that prepares students for careers in information technology, software development, and system administration.',
            careerOpportunities: 'Software Developer, System Administrator, IT Consultant, Database Administrator, Network Engineer',
            department: 'Information Technology',
            programChair: 'Dr. Maria Santos',
            subjects: [
                { code: 'IT101', title: 'Introduction to IT', units: '3', type: 'Lecture', yearLevel: '1st Year' },
                { code: 'IT102', title: 'Programming Fundamentals', units: '3', type: 'Lecture & Laboratory', yearLevel: '1st Year' },
                { code: 'IT201', title: 'Data Structures', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year' },
                { code: 'IT202', title: 'Database Management', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year' }
            ],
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
            department: 'Computer Science',
            programChair: 'Dr. Juan Garcia',
            subjects: [
                { code: 'CS101', title: 'Introduction to Computer Science', units: '3', type: 'Lecture', yearLevel: '1st Year' },
                { code: 'CS102', title: 'Programming I', units: '3', type: 'Lecture & Laboratory', yearLevel: '1st Year' },
                { code: 'CS201', title: 'Data Structures & Algorithms', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year' },
                { code: 'CS202', title: 'Object-Oriented Programming', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year' }
            ],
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
            department: 'Business Administration',
            programChair: 'Dr. Ana Rodriguez',
            subjects: [
                { code: 'BA101', title: 'Introduction to Business', units: '3', type: 'Lecture', yearLevel: '1st Year' },
                { code: 'BA102', title: 'Business Mathematics', units: '3', type: 'Lecture', yearLevel: '1st Year' },
                { code: 'BA201', title: 'Principles of Management', units: '3', type: 'Lecture', yearLevel: '2nd Year' },
                { code: 'BA202', title: 'Marketing Principles', units: '3', type: 'Lecture', yearLevel: '2nd Year' }
            ],
            status: 'Pending Review',
            lastUpdated: '2024-01-15'
        }
    };

    return courses[courseCode] || {
        courseCode: courseCode,
        courseName: 'Unknown Course',
        level: 'Unknown',
        duration: 'Unknown',
        totalUnits: '0',
        description: 'Course details not available',
        careerOpportunities: 'Not available',
        department: 'Unknown',
        programChair: 'Unknown',
        subjects: [],
        status: 'Unknown',
        lastUpdated: 'N/A'
    };
}

function getCourseSubjects(courseCode) {
    // Simulate getting subjects for a course
    const subjects = {
        'BSIT': [
            { code: 'IT101', title: 'Introduction to IT', units: '3', type: 'Lecture', yearLevel: '1st Year', semester: '1st Semester' },
            { code: 'IT102', title: 'Programming Fundamentals', units: '3', type: 'Lecture & Laboratory', yearLevel: '1st Year', semester: '1st Semester' },
            { code: 'IT103', title: 'Computer Hardware', units: '2', type: 'Lecture & Laboratory', yearLevel: '1st Year', semester: '2nd Semester' },
            { code: 'IT201', title: 'Data Structures', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year', semester: '1st Semester' },
            { code: 'IT202', title: 'Database Management', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year', semester: '1st Semester' }
        ],
        'BSCS': [
            { code: 'CS101', title: 'Introduction to Computer Science', units: '3', type: 'Lecture', yearLevel: '1st Year', semester: '1st Semester' },
            { code: 'CS102', title: 'Programming I', units: '3', type: 'Lecture & Laboratory', yearLevel: '1st Year', semester: '1st Semester' },
            { code: 'CS103', title: 'Discrete Mathematics', units: '3', type: 'Lecture', yearLevel: '1st Year', semester: '2nd Semester' },
            { code: 'CS201', title: 'Data Structures & Algorithms', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year', semester: '1st Semester' },
            { code: 'CS202', title: 'Object-Oriented Programming', units: '3', type: 'Lecture & Laboratory', yearLevel: '2nd Year', semester: '1st Semester' }
        ],
        'BSBA': [
            { code: 'BA101', title: 'Introduction to Business', units: '3', type: 'Lecture', yearLevel: '1st Year', semester: '1st Semester' },
            { code: 'BA102', title: 'Business Mathematics', units: '3', type: 'Lecture', yearLevel: '1st Year', semester: '1st Semester' },
            { code: 'BA103', title: 'Business Communication', units: '3', type: 'Lecture', yearLevel: '1st Year', semester: '2nd Semester' },
            { code: 'BA201', title: 'Principles of Management', units: '3', type: 'Lecture', yearLevel: '2nd Year', semester: '1st Semester' },
            { code: 'BA202', title: 'Marketing Principles', units: '3', type: 'Lecture', yearLevel: '2nd Year', semester: '1st Semester' }
        ]
    };

    return subjects[courseCode] || [];
}

function populateCourseDetailsModal(details) {
    const contentDiv = document.getElementById('courseDetailsContent');
    if (!contentDiv) return;

    contentDiv.innerHTML = `
        <!-- Course Information -->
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

        <!-- Course Description -->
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

        <!-- Department Information -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Department Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Department</p>
                    <p class="text-sm text-gray-900">${details.department}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Program Chair</p>
                    <p class="text-sm text-gray-900">${details.programChair}</p>
                </div>
            </div>
        </div>

        <!-- Subjects -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Subjects (${details.subjects.length})</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Units</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Year Level</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        ${details.subjects.map(subject => `
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">${subject.code}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${subject.title}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${subject.units}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${subject.type}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${subject.yearLevel}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        </div>
    `;
}

function populateEditCourseModal(details) {
    // Populate the edit course modal with details
    document.getElementById('editCourseCode').value = details.courseCode;
    document.getElementById('editCourseName').value = details.courseName;
    document.getElementById('editCourseLevel').value = details.level.toLowerCase();
    document.getElementById('editDuration').value = details.duration.split(' ')[0];
    document.getElementById('editTotalUnits').value = details.totalUnits;
    document.getElementById('editStatus').value = details.status.toLowerCase();
    document.getElementById('editDescription').value = details.description;
    document.getElementById('editCareerOpportunities').value = details.careerOpportunities;
}

function populateManageSubjectsModal(courseCode, subjects) {
    const contentDiv = document.getElementById('manageSubjectsContent');
    if (!contentDiv) return;

    contentDiv.innerHTML = `
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-lg font-semibold text-gray-800">Subjects for ${courseCode}</h4>
            <button onclick="openAddSubjectModal()" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                Add Subject
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Units</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Year Level</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Semester</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    ${subjects.map(subject => `
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900">${subject.code}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${subject.title}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${subject.units}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${subject.type}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${subject.yearLevel}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${subject.semester}</td>
                            <td class="px-4 py-2 text-sm font-medium">
                                <button onclick="editSubject('${subject.code}')" class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                                <button onclick="deleteSubject('${subject.code}')" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
}

// Subject Management Functions
function editSubject(subjectCode) {
    Swal.fire({
        title: 'Edit Subject',
        text: `Edit subject ${subjectCode}`,
        icon: 'info',
        confirmButtonText: 'OK'
    });
}

function deleteSubject(subjectCode) {
    Swal.fire({
        title: 'Delete Subject',
        text: `Are you sure you want to delete subject ${subjectCode}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Subject Deleted!',
                text: `Subject ${subjectCode} has been deleted successfully.`,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

// Overview Update Functions
function updateCourseManagementOverview() {
    // Simulate updating course management overview
    const overviewData = {
        totalCourses: 8,
        totalSubjects: 156,
        pendingReviews: 3,
        completionRate: '95%'
    };

    // Update overview cards if elements exist
    console.log('Course management overview updated:', overviewData);
}

function updateCourseManagementTable() {
    // Refresh the course management table
    loadCourseManagementTable();
}

// Utility Functions
function getCourseManagementStatistics() {
    // Get course management statistics for reporting
    return {
        totalCourses: 8,
        totalSubjects: 156,
        pendingReviews: 3,
        completionRate: 95,
        averageSubjectsPerCourse: 19.5,
        coursesByLevel: {
            'undergraduate': 6,
            'graduate': 1,
            'postgraduate': 1
        }
    };
}

function validateCourseData() {
    // Validate course data for accuracy
    console.log('Validating course data...');
    
    // In a real implementation, this would check for data consistency
    // and return validation results
    return {
        isValid: true,
        errors: [],
        warnings: []
    };
} 