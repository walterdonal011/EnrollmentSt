<?php
require_once '../handlers/admin_session_check.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NCST Enrollment System</title>
    <script src="../Resources/tailwind.js"></script>
    <script src="../Resources/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Custom scrollbar styles */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-track {
            background: #1e3a8a;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #1d4ed8;
            border-radius: 3px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }
        
        /* Firefox scrollbar */
        .scrollbar-thin {
            scrollbar-width: thin;
            scrollbar-color: #1d4ed8 #1e3a8a;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-900 text-white shadow-lg flex flex-col">
            <!-- Sidebar Header - Fixed -->
            <div class="p-6 border-b border-blue-800">
                <div class="flex items-center">
                    <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-10 w-20 rounded-full mr-3">
                    <div>
                        <h1 class="text-lg font-bold">NCST Admin</h1>
                        <p class="text-sm text-blue-200">Enrollment System</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar Navigation - Scrollable -->
            <div class="flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-blue-700 scrollbar-track-blue-900">
                <div class="p-6">
                    <nav class="space-y-2">
                        <!-- 1. User Account Management -->
                        <a href="#user-management" onclick="showSection('user-management', this)" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 text-blue-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                            User Account Management
                        </a>

                        <!-- 2. Student Enrollment Management -->
                        <a href="#enrollment-management" onclick="showSection('enrollment-management', this)" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 text-blue-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Student Enrollment Management
                        </a>

                        <!-- 3. Course & Subject Management -->
                        <a href="#course-management" onclick="showSection('course-management', this)" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 text-blue-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Course & Subject Management
                        </a>


                    </nav>
                </div>
            </div>

            <!-- Sidebar Footer - Fixed -->
            <div class="p-6 border-t border-blue-800">
                <div class="flex items-center mb-3">
                    <div>
                        <p class="text-sm font-semibold"><?php echo $_SESSION['admission_name'] ?? 'Administrator'; ?></p>
                        <p class="text-xs text-blue-300">Administrator</p>
                    </div>
                </div>
                <button onclick="logout()" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900" id="page-title">Dashboard</h1>
                        <p class="text-gray-600">Welcome back, <?php echo $_SESSION['admission_name'] ?? 'Administrator'; ?>!</p>
                    </div>

                </div>
            </header>

            <!-- 1. User Account Management Section -->
            <section id="user-management" class="p-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">User Account Management</h2>
                    </div>

                    <!-- User Type Filter -->
                    <div class="mb-6">
                        <div class="flex flex-wrap gap-2">
                            <button onclick="filterUsers('all', this)" class="filter-btn active bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                All Users
                            </button>
                            <button onclick="filterUsers('staff', this)" class="filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300">
                                Staff
                            </button>
                            <button onclick="filterUsers('registrar', this)" class="filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300">
                                Registrar/Cashier
                            </button>

                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="mb-6">
                        <div class="relative">
                            <input type="text" id="userSearch" placeholder="Search users by name, email, or role..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <svg class="absolute right-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody" class="divide-y divide-gray-200">
<?php
require_once __DIR__ . '/../db/connection.php';
try {
    $stmt = $pdo->query("SELECT u.id, u.username, u.role_id, u.updated_at, au.first_name, au.last_name, au.email, au.status AS admission_status FROM users u LEFT JOIN admission_users au ON au.id = u.student_id ORDER BY u.id ASC");
    $roleMap = [1 => 'Admin', 2 => 'Staff', 3 => 'Registrar'];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        if ($fullName === '') { $fullName = $row['username']; }
        $initials = strtoupper(substr($fullName, 0, 1));
        $roleLabel = $roleMap[$row['role_id']] ?? 'User';
        $badge = $row['role_id'] == 1 ? 'red' : ($row['role_id'] == 2 ? 'blue' : 'green');
        $status = $row['admission_status'] ?? 'active';
        $statusColor = $status === 'approved' || $status === 'active' ? 'green' : ($status === 'pending' ? 'yellow' : 'gray');
        $email = $row['email'] ?? $row['username'];
        $last = $row['updated_at'] ? date('M d, Y H:i', strtotime($row['updated_at'])) : 'Never';
        echo "<tr class='user-row' data-role='".strtolower($roleLabel)."'>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><div class='flex items-center'><div class='w-10 h-10 bg-{$badge}-100 rounded-full flex items-center justify-center mr-3'><span class='text-sm font-bold text-{$badge}-600'>{$initials}</span></div><div><div class='text-sm font-medium text-gray-900'>{$fullName}</div><div class='text-sm text-gray-500'>{$roleLabel}</div></div></div></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><span class='bg-{$badge}-100 text-{$badge}-800 px-2 py-1 rounded-full text-xs font-semibold'>{$roleLabel}</span></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>{$email}</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><span class='bg-{$statusColor}-100 text-{$statusColor}-800 px-2 py-1 rounded-full text-xs font-semibold'>".ucfirst($status)."</span></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{$last}</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>".
             "<button onclick=\"editUser(".$row['id'].")\" class='text-blue-600 hover:text-blue-900 mr-3'>Edit</button>".
             "<button onclick=\"resetPassword(".$row['id'].")\" class='text-yellow-600 hover:text-yellow-900 mr-3'>Reset Password</button>".
             "<button onclick=\"toggleUserStatus(".$row['id'].")\" class='text-orange-600 hover:text-orange-900 mr-3'>Toggle Status</button>".
             "</td>";
        echo "</tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='6' class='px-6 py-4 text-red-600'>Failed to load users.</td></tr>";
}
?>
                            </tbody>
                        </table>
                    </div>

                    

                </div>
            </section>

            <!-- View Course Modal -->
            <div id="viewCourseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-12 mx-auto p-5 border w-11/12 max-w-5xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Course Details</h3>
                            <div class="flex items-center gap-2">
                                <button onclick="printCourseDetails()" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">Print</button>
                                <button onclick="exportCourseDetails()" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">Export</button>
                                <button onclick="copyCourseLink()" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded">Copy Link</button>
                                <button onclick="closeViewCourseModal()" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Left: Course Summary -->
                            <div class="lg:col-span-1 space-y-4">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-3">Course Summary</h4>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between"><span class="text-gray-600">Code</span><span id="vc_code" class="font-medium"></span></div>
                                        <div class="flex justify-between"><span class="text-gray-600">Name</span><span id="vc_name" class="font-medium"></span></div>
                                        <div class="flex justify-between"><span class="text-gray-600">Status</span><span id="vc_status" class="font-medium"></span></div>
                                        <div class="flex justify-between"><span class="text-gray-600">Subjects</span><span id="vc_subjects" class="font-medium"></span></div>
                                        <div class="flex justify-between"><span class="text-gray-600">Total Units</span><span id="vc_units" class="font-medium"></span></div>
                                        <div class="flex justify-between"><span class="text-gray-600">Last Updated</span><span id="vc_updated" class="font-medium"></span></div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-md font-semibold text-gray-800">Course Description</h4>
                                        <div class="flex items-center gap-2">
                                            <button onclick="copyCourseDescription()" class="px-2 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">Copy</button>
                                            <button onclick="toggleDescriptionExpand()" class="px-2 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded" id="vc_desc_toggle">Read more</button>
                                        </div>
                                    </div>
                                    <div id="vc_description" class="text-sm text-gray-700 whitespace-pre-line line-clamp-6"></div>
                                    <div class="mt-4">
                                        <div class="border-b border-gray-200 mb-3">
                                            <nav class="-mb-px flex space-x-4 text-sm" id="vc_desc_tabs">
                                                <button onclick="vcShowDescTab('overview')" class="vc-tab active border-b-2 border-blue-500 text-blue-600 py-1">Overview</button>
                                                <button onclick="vcShowDescTab('outcomes')" class="vc-tab border-b-2 border-transparent text-gray-600 py-1">Learning Outcomes</button>
                                                <button onclick="vcShowDescTab('careers')" class="vc-tab border-b-2 border-transparent text-gray-600 py-1">Career Opportunities</button>
                                                <button onclick="vcShowDescTab('requirements')" class="vc-tab border-b-2 border-transparent text-gray-600 py-1">Admission Requirements</button>
                                                <button onclick="vcShowDescTab('accreditations')" class="vc-tab border-b-2 border-transparent text-gray-600 py-1">Accreditations</button>
                                                <button onclick="vcShowDescTab('contacts')" class="vc-tab border-b-2 border-transparent text-gray-600 py-1">Contacts</button>
                                                <button onclick="vcShowDescTab('resources')" class="vc-tab border-b-2 border-transparent text-gray-600 py-1">Resources</button>
                                            </nav>
                                        </div>
                                        <div id="vc_desc_panels" class="space-y-3">
                                            <div id="vc_tab_overview" class="vc-panel"></div>
                                            <div id="vc_tab_outcomes" class="vc-panel hidden text-sm text-gray-700">—</div>
                                            <div id="vc_tab_careers" class="vc-panel hidden text-sm text-gray-700">—</div>
                                            <div id="vc_tab_requirements" class="vc-panel hidden text-sm text-gray-700">—</div>
                                            <div id="vc_tab_accreditations" class="vc-panel hidden text-sm text-gray-700">—</div>
                                            <div id="vc_tab_contacts" class="vc-panel hidden text-sm text-gray-700">—</div>
                                            <div id="vc_tab_resources" class="vc-panel hidden text-sm text-gray-700">—</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-3">Quick Actions</h4>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button onclick="printCourseDetails()" class="px-3 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Print Summary</button>
                                        <button onclick="exportCourseDetails()" class="px-3 py-2 text-sm bg-green-600 text-white rounded hover:bg-green-700">Export CSV</button>
                                        <button onclick="shareCourseLink()" class="px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded">Share</button>
                                        <button onclick="copyCourseDescription()" class="px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded">Copy Description</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Curriculum -->
                            <div class="lg:col-span-2">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-3">Curriculum by Year & Semester</h4>
                                    <div id="vc_curriculum" class="space-y-4 max-h-[60vh] overflow-y-auto"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Details Modal (admin) -->
            <div id="courseDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Course Details</h3>
                            <button onclick="closeCourseDetailsModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div id="courseDetailsContent" class="space-y-6"></div>
                    </div>
                </div>
            </div>

            <!-- Add/Edit User Modal -->
            <div id="userModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-[600px] shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Add New User</h3>
                            <button onclick="closeUserModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="userForm" class="space-y-4">
                            <input type="hidden" id="userId" name="userId">
                            

                            <!-- Personal Information -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                    <input type="text" id="firstName" name="firstName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                    <input type="text" id="lastName" name="lastName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                                    <input type="text" id="middleName" name="middleName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Suffix</label>
                                    <input type="text" id="suffix" name="suffix" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>

                            <!-- Role-specific fields -->
                            <div id="staffFields" class="hidden space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                        <input type="text" id="department" name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Position</label>
                                        <input type="text" id="position" name="position" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                </div>
                            </div>

                            <div id="studentFields" class="hidden space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                                        <input type="text" id="studentId" name="studentId" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                        <select id="course" name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">Select Course</option>
                                            <option value="BSIT">BS Information Technology</option>
                                            <option value="BSBA">BS Business Administration</option>
                                            <option value="BSCS">BS Computer Science</option>
                                            <option value="BSA">BS Accountancy</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Password -->
                            <div id="passwordSection">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <div class="relative">
                                    <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <button type="button" onclick="togglePassword()" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                        <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Status -->
                            <div id="statusSection">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeUserModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Save User
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 2. Student Enrollment Management Section -->
            <section id="enrollment-management" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Student Enrollment Management</h2>
                    </div>
<?php
// Compute enrollment statistics from database
require_once __DIR__ . '/../db/connection.php';
$totalStudents = 0;
$pendingEnrollments = 0;
$enrolledThisYear = 0;
$transfersThisMonth = 0;
try {
    $totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM approved_students WHERE status <> 'inactive'")->fetchColumn();
    $pendingEnrollments = (int)$pdo->query("SELECT COUNT(*) FROM enrollment_certificates WHERE status = 'pending'")->fetchColumn();
    $enrolledThisYear = (int)$pdo->query("SELECT COUNT(*) FROM enrollment_certificates WHERE status = 'approved' AND YEAR(enrollment_date) = YEAR(CURDATE())")->fetchColumn();
    $transfersThisMonth = (int)$pdo->query("SELECT COUNT(*) FROM approved_students WHERE student_type = 'transferee' AND YEAR(approved_at) = YEAR(CURDATE()) AND MONTH(approved_at) = MONTH(CURDATE())")->fetchColumn();
} catch (Exception $e) {
    // Leave defaults on error
}
?>

                <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <div class="flex items-center">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Total Students</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo number_format($totalStudents); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                            <div class="flex items-center">
                                <div class="p-2 bg-yellow-100 rounded-lg">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Pending Enrollments</p>
                                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($pendingEnrollments); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Enrolled This Year</p>
                                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($enrolledThisYear); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter and Search -->
                    <div class="mb-6">
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text" id="enrollmentSearch" placeholder="Search students by name, ID, or course..." 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div class="flex gap-2">
                                <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="enrolled">Enrolled</option>
                                    <option value="transferred">Transferred</option>
                                    <option value="graduated">Graduated</option>
                                    <option value="dropped">Dropped</option>
                                </select>
                                <select id="courseFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Courses</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSBA">BS Business Administration</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSA">BS Accountancy</option>
                                </select>
                                <select id="yearFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Years</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Students Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course & Year</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrollment Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="enrollmentTableBody" class="divide-y divide-gray-200">
<?php
// Load real enrollment rows by joining approved_students with latest enrollment_certificates
require_once __DIR__ . '/../db/connection.php';
try {
    $query = $pdo->query(
        "SELECT ec.id AS certificate_id,
                ec.section_code,
                ec.enrollment_date,
                ec.academic_year,
                ec.semester,
                ec.year_level,
                ec.course_code,
                ec.status AS enrollment_status,
                ec.payment_status,
                aps.id AS approved_id,
                aps.student_id AS student_number,
                aps.student_type,
                au.first_name,
                au.last_name,
                au.email
         FROM enrollment_certificates ec
         INNER JOIN approved_students aps ON ec.student_id = aps.id
         INNER JOIN admission_users au ON au.id = aps.admission_user_id
         ORDER BY ec.enrollment_date DESC"
    );

    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        if ($fullName === '') { $fullName = $row['student_number']; }
        $initials = strtoupper(substr($fullName, 0, 1));
        $statusLabel = ucfirst($row['enrollment_status']);
        $statusKey = strtolower($row['enrollment_status']);
        $statusColor = $statusKey === 'approved'
            ? 'green'
            : ($statusKey === 'pending'
                ? 'yellow'
                : (in_array($statusKey, ['rejected','disapproved']) ? 'red' : 'gray'));
        $enrollmentDate = $row['enrollment_date'] ? date('M d, Y', strtotime($row['enrollment_date'])) : '—';
        $yearLevel = $row['year_level'] ?: '—';
        $course = $row['course_code'] ?: '—';

        echo "<tr class='enrollment-row' data-status='".htmlspecialchars(strtolower($row['enrollment_status']))."' data-course='".htmlspecialchars($course)."' data-year='".htmlspecialchars($yearLevel)."'>";
        echo "<td class='px-6 py-4 whitespace-nowrap'>";
        echo     "<div class='flex items-center'>";
        echo         "<div class='w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3'><span class='text-sm font-bold text-blue-600'>".htmlspecialchars($initials)."</span></div>";
        echo         "<div><div class='text-sm font-medium text-gray-900'>".htmlspecialchars($fullName)."</div><div class='text-sm text-gray-500'>".htmlspecialchars($row['student_number'])."</div></div>";
        echo     "</div>";
        echo "</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><div class='text-sm text-gray-900'>".htmlspecialchars($course)."</div><div class='text-sm text-gray-500'>".htmlspecialchars($yearLevel)."</div></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><span class='bg-".$statusColor."-100 text-".$statusColor."-800 px-2 py-1 rounded-full text-xs font-semibold'>".htmlspecialchars($statusLabel)."</span></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>".htmlspecialchars($enrollmentDate)."</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>".htmlspecialchars($row['email'] ?? '—')."</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>".
             "<button onclick=\"viewStudentProfile(".$row['approved_id'].")\" class='text-blue-600 hover:text-blue-900 mr-3'>View</button>".
             "<button onclick=\"editStudentProfile(".$row['approved_id'].")\" class='text-green-600 hover:text-green-900 mr-3'>Edit</button>".
             "<button data-action='approve' onclick=\"approvePreEnrollment(this, " . $row['certificate_id'] . ")\" class='text-green-600 hover:text-green-900 mr-3'>Approve</button>".
             "<button data-action='reject' onclick=\"rejectPreEnrollment(this, " . $row['certificate_id'] . ")\" class='text-red-600 hover:text-red-900'>Reject</button>".
             "</td>";
        echo "</tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='6' class='px-6 py-4 text-red-600'>Failed to load enrollment records.</td></tr>";
}
?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Student Profile Modal -->
            <div id="studentProfileModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900" id="studentProfileTitle">Student Profile</h3>
                            <button onclick="closeStudentProfileModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div id="studentProfileContent" class="space-y-6">
                            <!-- Profile content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transfer Student Modal -->
            <div id="transferModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Transfer Student</h3>
                            <button onclick="closeTransferModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="transferForm" class="space-y-4">
                            <input type="hidden" id="transferStudentId" name="studentId">
                            
                            <!-- Student Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Select Student</label>
                                <select id="transferStudentSelect" name="studentSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Choose a student...</option>
                                    <option value="1">John Smith (BSIT - 2nd Year)</option>
                                    <option value="2">Maria Garcia (BSBA - 1st Year)</option>
                                    <option value="3">Ana Santos (BSCS - 3rd Year)</option>
                                </select>
                            </div>

                            <!-- Transfer Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Transfer Type</label>
                                <select id="transferType" name="transferType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select transfer type...</option>
                                    <option value="course">Course Transfer</option>
                                    <option value="year">Year Level Transfer</option>
                                    <option value="department">Department Transfer</option>
                                </select>
                            </div>

                            <!-- New Course (if course transfer) -->
                            <div id="newCourseField" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">New Course</label>
                                <select id="newCourse" name="newCourse" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select new course...</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSBA">BS Business Administration</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSA">BS Accountancy</option>
                                </select>
                            </div>

                            <!-- New Year Level (if year transfer) -->
                            <div id="newYearField" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">New Year Level</label>
                                <select id="newYear" name="newYear" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select new year level...</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                            </div>

                            <!-- New Department (if department transfer) -->
                            <div id="newDepartmentField" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">New Department</label>
                                <select id="newDepartment" name="newDepartment" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select new department...</option>
                                    <option value="IT">Information Technology</option>
                                    <option value="Business">Business Administration</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="Accountancy">Accountancy</option>
                                </select>
                            </div>

                            <!-- Transfer Reason -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Transfer Reason</label>
                                <textarea id="transferReason" name="transferReason" rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                          placeholder="Please provide a reason for the transfer..." required></textarea>
                            </div>

                            <!-- Effective Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Effective Date</label>
                                <input type="date" id="effectiveDate" name="effectiveDate" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeTransferModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    Process Transfer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- New Application Modal -->
            <div id="newApplicationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">New Student Application</h3>
                            <button onclick="closeNewApplicationModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="newApplicationForm" class="space-y-6">
                            <!-- Personal Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                        <input type="text" name="firstName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                                        <input type="text" name="middleName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                        <input type="text" name="lastName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                        <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                        <input type="tel" name="contact" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Desired Course</label>
                                        <select name="desiredCourse" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="">Select course...</option>
                                            <option value="BSIT">BS Information Technology</option>
                                            <option value="BSBA">BS Business Administration</option>
                                            <option value="BSCS">BS Computer Science</option>
                                            <option value="BSA">BS Accountancy</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Student Type</label>
                                        <select name="studentType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="">Select type...</option>
                                            <option value="new">New Student</option>
                                            <option value="transferee">Transferee</option>
                                            <option value="returnee">Returnee</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeNewApplicationModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- 3. Course & Subject Management Section -->
            <section id="course-management" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Course & Subject Management</h2>
                        <div class="flex space-x-3">
                            <button onclick="openCourseModal(); setTimeout(() => { if (window.bindCourseFormSubmission) { window.bindCourseFormSubmission(); } }, 0);" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Course
                            </button>
                            

                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                            <div class="flex items-center">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Total Courses</p>
                                    <p class="text-2xl font-bold text-gray-900"><?php
                                        try {
                                            include_once __DIR__ . '/../db/connection.php';
                                            $cnt = $pdo->query("SELECT COUNT(*) AS c FROM courses")->fetch(PDO::FETCH_ASSOC);
                                            echo (int)($cnt['c'] ?? 0);
                                        } catch (Exception $e) { echo '0'; }
                                    ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                            <div class="flex items-center">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Total Subjects</p>
                                    <p class="text-2xl font-bold text-gray-900"><?php
                                        try {
                                            include_once __DIR__ . '/../db/connection.php';
                                            $unionSql = "
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_2s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_2s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_2s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_2s_subjects
                                            ";
                                            $sql = "SELECT COUNT(*) AS c FROM (SELECT DISTINCT subject_code FROM (".$unionSql.") u) x";
                                            $cnt = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
                                            echo (int)($cnt['c'] ?? 0);
                                        } catch (Exception $e) { echo '0'; }
                                    ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                            <div class="flex items-center">
                                <div class="p-2 bg-yellow-100 rounded-lg">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Total Units</p>
                                    <p class="text-2xl font-bold text-gray-900"><?php
                                        try {
                                            include_once __DIR__ . '/../db/connection.php';
                                            $unionSql = "
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_2s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_2s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_2s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_1s_subjects
                                                UNION ALL
                                                SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_2s_subjects
                                            ";
                                            $sql = "SELECT COALESCE(SUM(t.units),0) AS total_units FROM (SELECT subject_code, MAX(units) AS units FROM (".$unionSql.") u GROUP BY subject_code) t";
                                            $sum = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
                                            echo number_format((float)($sum['total_units'] ?? 0), 0);
                                        } catch (Exception $e) { echo '0'; }
                                    ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Navigation -->
                    <div class="mb-6">
                        <div class="border-b border-gray-200">
                            <nav class="-mb-px flex space-x-8">
                                <button onclick="showCourseTab()" class="course-tab active border-b-2 border-blue-500 py-2 px-1 text-sm font-medium text-blue-600">
                                    Courses
                                </button>
                                <button onclick="showSubjectTab()" class="subject-tab border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                                    Subjects
                                </button>

                            </nav>
                        </div>
                    </div>

                    <!-- Courses Tab Content -->
                    <div id="coursesTab" class="tab-content">
                        <!-- Search and Filter -->
                        <div class="mb-6">
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <input type="text" id="courseSearch" placeholder="Search courses by name or code..." 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div class="flex gap-2">
                                    <select id="courseStatusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="all">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                    <select id="courseDepartmentFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="all">All Departments</option>
                                        <option value="IT">Information Technology</option>
                                        <option value="Business">Business Administration</option>
                                        <option value="Computer Science">Computer Science</option>
                                        <option value="Accountancy">Accountancy</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Courses Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="coursesTableBody" class="divide-y divide-gray-200">
<?php
try {
    include_once __DIR__ . '/../db/connection.php';
    $stmt = $pdo->query("SELECT course_code, course_name, is_active FROM courses ORDER BY course_name ASC");
    while ($c = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $status = ((int)($c['is_active'] ?? 1)) === 1 ? 'Active' : 'Inactive';
        $statusColor = $status === 'Active' ? 'green' : 'gray';
        echo "<tr class='course-row' data-status='".strtolower($status)."' data-department='N/A'>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><div><div class='text-sm font-medium text-gray-900'>".htmlspecialchars($c['course_name'])."</div><div class='text-sm text-gray-500'>".htmlspecialchars($c['course_code'])."</div></div></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>N/A</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>N/A</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>—</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><span class='bg-{$statusColor}-100 text-{$statusColor}-800 px-2 py-1 rounded-full text-xs font-semibold'>".$status."</span></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>".
             "<button onclick=\"viewCourseDetails('".htmlspecialchars($c['course_code'])."')\" class='text-blue-600 hover:text-blue-900 mr-3'>View</button>".
             "<button onclick=\"editCourse('".htmlspecialchars($c['course_code'])."')\" class='text-green-600 hover:text-green-900 mr-3'>Edit</button>".
             "<button onclick=\"manageSubjects('".htmlspecialchars($c['course_code'])."')\" class='text-purple-600 hover:text-purple-900 mr-3'>Subjects</button>".
             "<button onclick=\"deleteCourse('".htmlspecialchars($c['course_code'])."')\" class='text-red-600 hover:text-red-900'>Delete</button>".
             "</td>";
        echo "</tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='6' class='px-6 py-4 text-red-600'>Failed to load courses.</td></tr>";
}
?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Subjects Tab Content -->
                    <div id="subjectsTab" class="tab-content hidden">
                        <!-- Search and Filter -->
                        <div class="mb-6">
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <input type="text" id="subjectSearch" placeholder="Search subjects by name or code..." 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                </div>
                                <div class="flex gap-2">
                                    <select id="subjectTypeFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        <option value="all">All Types</option>
                                        <option value="lecture">Lecture</option>
                                        <option value="laboratory">Laboratory</option>
                                        <option value="both">Lecture & Lab</option>
                                    </select>
                                    <select id="subjectYearFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        <option value="all">All Years</option>
                                        <option value="1">1st Year</option>
                                        <option value="2">2nd Year</option>
                                        <option value="3">3rd Year</option>
                                        <option value="4">4th Year</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Subjects Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prerequisites</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="subjectsTableBody" class="divide-y divide-gray-200">
<?php
try {
    include_once __DIR__ . '/../db/connection.php';
    $unionSql = "
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_2s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_2s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_2s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_2s_subjects
    ";
    $stmt = $pdo->query(
        "SELECT subject_code, MAX(subject_description) AS subject_description, MAX(units) AS units, MIN(year_level) AS year_level, MIN(semester) AS semester
         FROM (".$unionSql.") allsubj
         GROUP BY subject_code
         ORDER BY year_level ASC, semester ASC, subject_code ASC"
    );
    while ($s = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $type = trim($s['type'] ?? 'Lec');
        $typeAttr = strtolower($type) === 'lec' ? 'lecture' : (strtolower($type) === 'lab' ? 'laboratory' : 'both');
        echo "<tr class='subject-row' data-type='{$typeAttr}' data-year='".(int)($s['year_level'] ?? 0)."'>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><div><div class='text-sm font-medium text-gray-900'>".htmlspecialchars($s['subject_description'])."</div><div class='text-sm text-gray-500'>".htmlspecialchars($s['subject_code'])."</div></div></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>".htmlspecialchars($s['subject_code'])."</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>".htmlspecialchars($s['units'])."</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>".($typeAttr === 'lecture' ? 'Lecture' : ($typeAttr === 'laboratory' ? 'Laboratory' : 'Both'))."</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>—</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>".
             "<button onclick=\"editSubjectBSIT('".htmlspecialchars($s['subject_code'])."','".htmlspecialchars($s['subject_description'])."',".(int)$s['units'].")\" class='text-blue-600 hover:text-blue-900 mr-3'>Edit</button>".
             "<button onclick=\"deleteSubjectBSIT('".htmlspecialchars($s['subject_code'])."')\" class='text-red-600 hover:text-red-900'>Delete</button>".
             "</td>";
        echo "</tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='6' class='px-6 py-4 text-red-600'>Failed to load subjects.</td></tr>";
}
?>
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>
            </section>

            <!-- Course Modal -->
            <div id="courseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900" id="courseModalTitle">Add New Course</h3>
                            <button onclick="closeCourseModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="courseForm" class="space-y-6">
                            <input type="hidden" id="courseId" name="courseId">
                            
                            <!-- Basic Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                                        <input type="text" id="courseName" name="courseName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                                        <input type="text" id="courseCode" name="courseCode" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                        <select id="courseDepartment" name="courseDepartment" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="">Select Department</option>
                                            <option value="IT">Information Technology</option>
                                            <option value="Business">Business Administration</option>
                                            <option value="Computer Science">Computer Science</option>
                                            <option value="Accountancy">Accountancy</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration (Years)</label>
                                        <input type="number" id="courseDuration" name="courseDuration" min="1" max="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Details -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Details</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Units</label>
                                        <input type="number" id="courseUnits" name="courseUnits" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Capacity</label>
                                        <input type="number" id="courseCapacity" name="courseCapacity" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                                        <textarea id="courseDescription" name="courseDescription" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter course description..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Requirements -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Requirements</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                        <select id="courseStatus" name="courseStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeCourseModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Save Course
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Subject Modal -->
            <div id="subjectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900" id="subjectModalTitle">Add New Subject</h3>
                            <button onclick="closeSubjectModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="subjectForm" class="space-y-6">
                            <input type="hidden" id="subjectId" name="subjectId">
                            
                            <!-- Basic Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject Name</label>
                                        <input type="text" id="subjectName" name="subjectName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject Code</label>
                                        <input type="text" id="subjectCode" name="subjectCode" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject Type</label>
                                        <select id="subjectType" name="subjectType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="">Select Type</option>
                                            <option value="lecture">Lecture</option>
                                            <option value="laboratory">Laboratory</option>
                                            <option value="both">Lecture & Laboratory</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Units</label>
                                        <input type="number" id="subjectUnits" name="subjectUnits" min="1" max="6" step="0.5" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Subject Details -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Subject Details</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Lecture Hours</label>
                                        <input type="number" id="lectureHours" name="lectureHours" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Laboratory Hours</label>
                                        <input type="number" id="labHours" name="labHours" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject Description</label>
                                        <textarea id="subjectDescription" name="subjectDescription" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Enter subject description..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Prerequisites -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Prerequisites</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Prerequisite Subjects</label>
                                        <select id="prerequisites" name="prerequisites[]" multiple class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                            <option value="IT101">IT101 - Introduction to Computing</option>
                                            <option value="IT201">IT201 - Programming Fundamentals</option>
                                            <option value="MATH101">MATH101 - College Algebra</option>
                                        </select>
                                        <p class="text-sm text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple subjects</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Co-requisite Subjects</label>
                                        <select id="corequisites" name="corequisites[]" multiple class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                            <option value="IT101">IT101 - Introduction to Computing</option>
                                            <option value="IT201">IT201 - Programming Fundamentals</option>
                                            <option value="MATH101">MATH101 - College Algebra</option>
                                        </select>
                                        <p class="text-sm text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple subjects</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeSubjectModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    Save Subject
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Curriculum Modal -->
            <div id="curriculumModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900" id="curriculumModalTitle">Manage Curriculum</h3>
                            <button onclick="closeCurriculumModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="curriculumForm" class="space-y-6">
                            <input type="hidden" id="curriculumId" name="curriculumId">
                            
                            <!-- Curriculum Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Curriculum Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Curriculum Name</label>
                                        <input type="text" id="curriculumName" name="curriculumName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                        <select id="curriculumCourse" name="curriculumCourse" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                            <option value="">Select Course</option>
                                            <?php
                                            try {
                                                include_once __DIR__ . '/../db/connection.php';
                                                $stmt = $pdo->query("SELECT course_code, course_name FROM courses WHERE is_active = 1 ORDER BY course_name ASC");
                                                while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                    echo "<option value='".htmlspecialchars($r['course_code'])."'>".htmlspecialchars($r['course_name'])." (".htmlspecialchars($r['course_code']).")</option>";
                                                }
                                            } catch (Exception $e) {}
                                            ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                                        <input type="number" id="curriculumYear" name="curriculumYear" min="2020" max="2030" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Subject Assignment -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Subject Assignment</h4>
                                <div class="space-y-4">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                            <select id="yearLevel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                <option value="">Select Year</option>
                                                <option value="1">1st Year</option>
                                                <option value="2">2nd Year</option>
                                                <option value="3">3rd Year</option>
                                                <option value="4">4th Year</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                                            <select id="semester" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                <option value="">Select Semester</option>
                                                <option value="1">1st Semester</option>
                                                <option value="2">2nd Semester</option>
                                                <option value="summer">Summer</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                            <select id="subjectSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
<?php
try {
    include_once __DIR__ . '/../db/connection.php';
    $unionSql = "
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_1y_2s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_2y_2s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_3y_2s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_1s_subjects
        UNION ALL
        SELECT subject_code, subject_description, units, year_level, semester FROM bsit_4y_2s_subjects
    ";
    $stmt = $pdo->query(
        "SELECT subject_code, MAX(subject_description) AS subject_description, MIN(year_level) AS year_level, MIN(semester) AS semester
         FROM (".$unionSql.") allsubj
         GROUP BY subject_code
         ORDER BY year_level ASC, semester ASC, subject_code ASC"
    );
    echo "<option value=''>Select Subject</option>";
    while ($s = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $label = htmlspecialchars($s['subject_code'])." - ".htmlspecialchars($s['subject_description'])." (Y".(int)$s['year_level']." S".(int)$s['semester'].")";
        echo "<option value='".htmlspecialchars($s['subject_code'])."'>".$label."</option>";
    }
} catch (Exception $e) {}
?>
                                            </select>
                                        </div>
                                        <div class="flex items-end">
                                            <button type="button" onclick="addSubjectToCurriculum()" class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                                Add Subject
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Subject List -->
                                    <div class="mt-6">
                                        <h5 class="text-md font-semibold text-gray-800 mb-3">Assigned Subjects</h5>
                                        <div id="assignedSubjects" class="space-y-2">
                                            <!-- Subjects will be added here dynamically -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeCurriculumModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    Save Curriculum
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 4. Academic Calendar & Scheduling Section -->
            <section id="academic-calendar" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Academic Calendar & Scheduling</h2>
                        <div class="flex space-x-3">
                            <button onclick="exportAcademicCalendar()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                Export Calendar
                            </button>
                            <button onclick="publishAcademicCalendar()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                Publish Calendar
                            </button>
                        </div>
                    </div>

                    <!-- Academic Calendar Overview -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Current Semester -->
                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-blue-600">1st</span>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Current Semester</h3>
                            <p class="text-sm text-gray-600">1st Semester 2024-2025</p>
                        </div>

                        <!-- Academic Year -->
                        <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-green-600">2024-2025</span>
                            </div>
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Academic Year</h3>
                            <p class="text-sm text-gray-600">August 2024 - May 2025</p>
                        </div>

                        <!-- Total Events -->
                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-purple-600">24</span>
                            </div>
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Total Events</h3>
                            <p class="text-sm text-gray-600">Academic events scheduled</p>
                        </div>

                        <!-- Class Schedules -->
                        <div class="bg-orange-50 rounded-lg p-6 border border-orange-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-orange-100 rounded-lg">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-orange-600">156</span>
                            </div>
                            <h3 class="text-lg font-semibold text-orange-800 mb-2">Class Schedules</h3>
                            <p class="text-sm text-gray-600">Active class schedules</p>
                        </div>
                        </div>

                    <!-- Quick Actions -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <button onclick="openAcademicCalendarModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                Manage Academic Calendar
                            </button>
                            <button onclick="openClassSchedulingModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                Class Scheduling
                            </button>
                            <button onclick="openEventManagementModal()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                Event Management
                            </button>
                            <button onclick="openExamSchedulingModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Exam Scheduling
                            </button>
                        </div>
                    </div>

                    <!-- Academic Calendar Table -->
                    <div class="bg-white rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Academic Calendar Events</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="academicCalendarTableBody">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Enrollment Period</div>
                                                    <div class="text-sm text-gray-500">Student registration for 1st semester</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Aug 1 - Aug 31, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">Enrollment</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="editAcademicEvent('enrollment_001')" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                            <button onclick="viewAcademicEvent('enrollment_001')" class="text-green-600 hover:text-green-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Classes Begin</div>
                                                    <div class="text-sm text-gray-500">First day of classes for 1st semester</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Sep 2, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Academic</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Upcoming</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="editAcademicEvent('classes_001')" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                            <button onclick="viewAcademicEvent('classes_001')" class="text-green-600 hover:text-green-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Student Orientation</div>
                                                    <div class="text-sm text-gray-500">New student orientation program</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Aug 25, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-semibold">Event</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Upcoming</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="editAcademicEvent('orientation_001')" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                            <button onclick="viewAcademicEvent('orientation_001')" class="text-green-600 hover:text-green-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Midterm Examinations</div>
                                                    <div class="text-sm text-gray-500">Midterm examination period</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Oct 21 - Oct 25, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Exam</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-semibold">Scheduled</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="editAcademicEvent('midterm_001')" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                            <button onclick="viewAcademicEvent('midterm_001')" class="text-green-600 hover:text-green-900">View</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
            <!-- 6. Reports & Analytics Section -->
            <section id="reports-analytics" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Reports & Analytics</h2>
                        <div class="flex space-x-3">
                            <button onclick="generateQuickReport()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                Quick Report
                            </button>
                            <button onclick="exportAllData()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                Export All Data
                            </button>
                        </div>
                    </div>

                    <!-- Report Categories -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Enrolled Students Report -->
                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200 hover:shadow-lg transition cursor-pointer" onclick="openEnrolledStudentsReport()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-blue-600">1,247</span>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Enrolled Students</h3>
                            <p class="text-sm text-gray-600">Generate comprehensive reports on enrolled students by course, year level, and demographics</p>
                        </div>

                        <!-- Payment Summaries Report -->
                        <div class="bg-green-50 rounded-lg p-6 border border-green-200 hover:shadow-lg transition cursor-pointer" onclick="openPaymentSummariesReport()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-green-600">₱2.4M</span>
                            </div>
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Payment Summaries</h3>
                            <p class="text-sm text-gray-600">Track revenue, outstanding balances, and payment collection metrics</p>
                        </div>

                        <!-- Dropouts/Withdrawals Report -->
                        <div class="bg-red-50 rounded-lg p-6 border border-red-200 hover:shadow-lg transition cursor-pointer" onclick="openDropoutsReport()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-red-100 rounded-lg">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-red-600">23</span>
                            </div>
                            <h3 class="text-lg font-semibold text-red-800 mb-2">Dropouts/Withdrawals</h3>
                            <p class="text-sm text-gray-600">Analyze dropout rates, withdrawal reasons, and retention strategies</p>
                        </div>

                        <!-- Course Popularity Report -->
                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200 hover:shadow-lg transition cursor-pointer" onclick="openCoursePopularityReport()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                        </div>
                                <span class="text-2xl font-bold text-purple-600">156</span>
                            </div>
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Course Popularity</h3>
                            <p class="text-sm text-gray-600">Track course enrollment trends and popularity over time</p>
                        </div>
                        </div>

                    <!-- Analytics Dashboard -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <!-- Enrollment Trends Chart -->
                        <div class="bg-white rounded-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Enrollment Trends</h3>
                            <canvas id="enrollmentTrendsChart" width="400" height="200"></canvas>
                        </div>

                        <!-- Course Distribution Chart -->
                        <div class="bg-white rounded-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Course Distribution</h3>
                            <canvas id="courseDistributionChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <!-- Recent Reports -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Reports</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Report Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Generated By</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Enrolled Students Report - Q1 2024</div>
                                            <div class="text-sm text-gray-500">Comprehensive enrollment analysis</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Admin User</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Jan 15, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="downloadReport('enrolled_q1_2024')" class="text-blue-600 hover:text-blue-900 mr-3">Download</button>
                                            <button onclick="viewReport('enrolled_q1_2024')" class="text-green-600 hover:text-green-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Payment Summary - December 2023</div>
                                            <div class="text-sm text-gray-500">Monthly payment collection report</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Finance Admin</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dec 31, 2023</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="downloadReport('payment_dec_2023')" class="text-blue-600 hover:text-blue-900 mr-3">Download</button>
                                            <button onclick="viewReport('payment_dec_2023')" class="text-green-600 hover:text-green-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Dropout Analysis - 2023</div>
                                            <div class="text-sm text-gray-500">Annual dropout rate analysis</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Admin User</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dec 15, 2023</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Processing</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="cancelReport('dropout_2023')" class="text-red-600 hover:text-red-900">Cancel</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Report Generation Modals -->
            
            <!-- Enrolled Students Report Modal -->
            <div id="enrolledStudentsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Enrolled Students Report</h3>
                            <button onclick="closeEnrolledStudentsModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                            </button>
                        </div>
                        
                        <form id="enrolledStudentsForm" class="space-y-6">
                            <!-- Report Parameters -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Parameters</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                                        <select name="academicYear" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="">Select Academic Year</option>
                                            <option value="2024-2025">2024-2025</option>
                                            <option value="2023-2024">2023-2024</option>
                                            <option value="2022-2023">2022-2023</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                                        <select name="semester" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="">Select Semester</option>
                                            <option value="1st">1st Semester</option>
                                            <option value="2nd">2nd Semester</option>
                                            <option value="summer">Summer</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                        <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">All Courses</option>
                                            <option value="BSIT">BS Information Technology</option>
                                            <option value="BSBA">BS Business Administration</option>
                                            <option value="BSCS">BS Computer Science</option>
                                            <option value="BSA">BS Accountancy</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                        <select name="yearLevel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">All Year Levels</option>
                                            <option value="1">1st Year</option>
                                            <option value="2">2nd Year</option>
                                            <option value="3">3rd Year</option>
                                            <option value="4">4th Year</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Enrollment Status</label>
                                        <select name="enrollmentStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">All Status</option>
                                            <option value="enrolled">Enrolled</option>
                                            <option value="pending">Pending</option>
                                            <option value="dropped">Dropped</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Report Options -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Options</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeDemographics" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include demographic information</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeContactInfo" class="mr-2">
                                        <span class="text-sm text-gray-700">Include contact information</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeAcademicInfo" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include academic information</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeFinancialInfo" class="mr-2">
                                        <span class="text-sm text-gray-700">Include financial information</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Export Format -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Export Format</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="pdf" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">PDF Report</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="excel" class="mr-2">
                                        <span class="text-sm text-gray-700">Excel Spreadsheet</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="csv" class="mr-2">
                                        <span class="text-sm text-gray-700">CSV File</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeEnrolledStudentsModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Generate Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Payment Summaries Report Modal -->
            <div id="paymentSummariesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Payment Summaries Report</h3>
                            <button onclick="closePaymentSummariesModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                            </button>
                        </div>

                        <form id="paymentSummariesForm" class="space-y-6">
                            <!-- Report Parameters -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Parameters</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                                        <select name="dateRange" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="">Select Date Range</option>
                                            <option value="this_month">This Month</option>
                                            <option value="last_month">Last Month</option>
                                            <option value="this_quarter">This Quarter</option>
                                            <option value="this_year">This Year</option>
                                            <option value="custom">Custom Range</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                                        <select name="paymentStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                            <option value="">All Status</option>
                                            <option value="paid">Paid</option>
                                            <option value="partial">Partial</option>
                                            <option value="unpaid">Unpaid</option>
                                            <option value="overdue">Overdue</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                                        <select name="paymentMethod" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                            <option value="">All Methods</option>
                                            <option value="cash">Cash</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Report Options -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Options</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includePaymentDetails" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include payment details</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeOutstandingBalances" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include outstanding balances</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeRevenueAnalysis" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include revenue analysis</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeCollectionMetrics" class="mr-2">
                                        <span class="text-sm text-gray-700">Include collection metrics</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Export Format -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Export Format</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="pdf" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">PDF Report</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="excel" class="mr-2">
                                        <span class="text-sm text-gray-700">Excel Spreadsheet</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="csv" class="mr-2">
                                        <span class="text-sm text-gray-700">CSV File</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closePaymentSummariesModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    Generate Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Dropouts Report Modal -->
            <div id="dropoutsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Dropouts/Withdrawals Report</h3>
                            <button onclick="closeDropoutsModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                            </button>
                        </div>

                        <form id="dropoutsForm" class="space-y-6">
                            <!-- Report Parameters -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Parameters</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                                        <select name="academicYear" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                            <option value="">Select Academic Year</option>
                                            <option value="2024-2025">2024-2025</option>
                                            <option value="2023-2024">2023-2024</option>
                                            <option value="2022-2023">2022-2023</option>
                                        </select>
                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Withdrawal Type</label>
                                        <select name="withdrawalType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                            <option value="">All Types</option>
                                            <option value="dropout">Dropout</option>
                                            <option value="withdrawal">Withdrawal</option>
                                            <option value="transfer">Transfer</option>
                                            <option value="graduation">Graduation</option>
                                        </select>
                </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                        <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                            <option value="">All Courses</option>
                                            <option value="BSIT">BS Information Technology</option>
                                            <option value="BSBA">BS Business Administration</option>
                                            <option value="BSCS">BS Computer Science</option>
                                            <option value="BSA">BS Accountancy</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Report Options -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Options</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeReasons" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include withdrawal reasons</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeRetentionAnalysis" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include retention analysis</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeTrends" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include dropout trends</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeRecommendations" class="mr-2">
                                        <span class="text-sm text-gray-700">Include recommendations</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Export Format -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Export Format</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="pdf" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">PDF Report</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="excel" class="mr-2">
                                        <span class="text-sm text-gray-700">Excel Spreadsheet</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="csv" class="mr-2">
                                        <span class="text-sm text-gray-700">CSV File</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeDropoutsModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Generate Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Course Popularity Report Modal -->
            <div id="coursePopularityModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Course Popularity Report</h3>
                            <button onclick="closeCoursePopularityModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                            </button>
                        </div>
                        
                        <form id="coursePopularityForm" class="space-y-6">
                            <!-- Report Parameters -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Parameters</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Time Period</label>
                                        <select name="timePeriod" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                            <option value="">Select Time Period</option>
                                            <option value="this_year">This Year</option>
                                            <option value="last_year">Last Year</option>
                                            <option value="last_3_years">Last 3 Years</option>
                                            <option value="last_5_years">Last 5 Years</option>
                                            <option value="custom">Custom Period</option>
                                        </select>
                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Comparison Type</label>
                                        <select name="comparisonType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                            <option value="">Select Comparison</option>
                                            <option value="yearly">Yearly Comparison</option>
                                            <option value="semester">Semester Comparison</option>
                                            <option value="monthly">Monthly Comparison</option>
                                        </select>
                </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                        <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                            <option value="">All Departments</option>
                                            <option value="IT">Information Technology</option>
                                            <option value="Business">Business Administration</option>
                                            <option value="Computer Science">Computer Science</option>
                                            <option value="Accountancy">Accountancy</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Report Options -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Options</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeTrends" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include enrollment trends</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeProjections" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include future projections</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeAnalysis" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Include popularity analysis</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="includeRecommendations" class="mr-2">
                                        <span class="text-sm text-gray-700">Include recommendations</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Export Format -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Export Format</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="pdf" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">PDF Report</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="excel" class="mr-2">
                                        <span class="text-sm text-gray-700">Excel Spreadsheet</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="exportFormat" value="csv" class="mr-2">
                                        <span class="text-sm text-gray-700">CSV File</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeCoursePopularityModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    Generate Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>



            <!-- 8. System Configuration Section -->
            <section id="system-configuration" class="p-6 hidden">
                    <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">System Configuration</h2>
                        <div class="flex space-x-3">
                            <button onclick="createBackup()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                Create Backup
                            </button>
                            <button onclick="restoreBackup()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                Restore Backup
                            </button>
                    </div>
                    </div>

                    <!-- Configuration Categories -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <!-- System Settings -->
                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200 hover:shadow-lg transition cursor-pointer" onclick="openSystemSettingsModal()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-blue-600">15</span>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">System Settings</h3>
                            <p class="text-sm text-gray-600">Manage grading system, policies, requirements, and user permissions</p>
                        </div>

                        <!-- Data Management -->
                        <div class="bg-green-50 rounded-lg p-6 border border-green-200 hover:shadow-lg transition cursor-pointer" onclick="openDataManagementModal()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-green-600">8</span>
                            </div>
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Data Management</h3>
                            <p class="text-sm text-gray-600">Backup, restore, and manage data retention policies</p>
                        </div>

                        <!-- Academic Configuration -->
                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200 hover:shadow-lg transition cursor-pointer" onclick="openAcademicConfigModal()">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-purple-600">2024-2025</span>
                            </div>
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Academic Configuration</h3>
                            <p class="text-sm text-gray-600">Update school year, semester, and academic calendar settings</p>
                        </div>
                    </div>

                    <!-- System Status Dashboard -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <!-- System Health -->
                        <div class="bg-white rounded-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">System Health</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Database Status</span>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Online</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Last Backup</span>
                                    <span class="text-sm text-gray-900">2 hours ago</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">System Uptime</span>
                                    <span class="text-sm text-gray-900">99.8%</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Active Users</span>
                                    <span class="text-sm text-gray-900">24</span>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Configuration Changes -->
                        <div class="bg-white rounded-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Changes</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Grading System Updated</p>
                                        <p class="text-xs text-gray-500">Changed passing grade to 75%</p>
                                    </div>
                                    <span class="text-xs text-gray-500">2 hours ago</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Academic Year Changed</p>
                                        <p class="text-xs text-gray-500">Updated to 2024-2025</p>
                                    </div>
                                    <span class="text-xs text-gray-500">1 day ago</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Backup Created</p>
                                        <p class="text-xs text-gray-500">Full system backup</p>
                                    </div>
                                    <span class="text-xs text-gray-500">3 days ago</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Backup History -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Backup History</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Backup Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Full_Backup_2024_01_15</div>
                                            <div class="text-sm text-gray-500">Complete system backup</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Full</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2.4 GB</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Jan 15, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="downloadBackup('Full_Backup_2024_01_15')" class="text-blue-600 hover:text-blue-900 mr-3">Download</button>
                                            <button onclick="restoreFromBackup('Full_Backup_2024_01_15')" class="text-green-600 hover:text-green-900">Restore</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Database_Backup_2024_01_10</div>
                                            <div class="text-sm text-gray-500">Database only backup</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Database</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1.8 GB</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Jan 10, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="downloadBackup('Database_Backup_2024_01_10')" class="text-blue-600 hover:text-blue-900 mr-3">Download</button>
                                            <button onclick="restoreFromBackup('Database_Backup_2024_01_10')" class="text-green-600 hover:text-green-900">Restore</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">Incremental_Backup_2024_01_12</div>
                                            <div class="text-sm text-gray-500">Incremental backup</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Incremental</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">450 MB</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Jan 12, 2024</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Processing</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="cancelBackup('Incremental_Backup_2024_01_12')" class="text-red-600 hover:text-red-900">Cancel</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
            <!-- System Configuration Modals -->
            
            <!-- System Settings Modal -->
            <div id="systemSettingsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">System Settings</h3>
                            <button onclick="closeSystemSettingsModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                            </button>
                        </div>
                        
                        <form id="systemSettingsForm" class="space-y-6">
                            <!-- Grading System Settings -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Grading System</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Passing Grade (%)</label>
                                        <input type="number" name="passingGrade" value="75" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Grade Scale</label>
                                        <select name="gradeScale" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="percentage">Percentage (0-100)</option>
                                            <option value="letter">Letter Grade (A-F)</option>
                                            <option value="numerical">Numerical (1.0-5.0)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Decimal Places</label>
                                        <select name="decimalPlaces" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="0">0 (Whole numbers)</option>
                                            <option value="1" selected>1 (One decimal)</option>
                                            <option value="2">2 (Two decimals)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Policies -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Policies</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Units per Semester</label>
                                        <input type="number" name="maxUnitsPerSemester" value="24" min="1" max="30" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Units for Full-time</label>
                                        <input type="number" name="minUnitsFullTime" value="12" min="1" max="30" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Years to Complete</label>
                                        <input type="number" name="maxYearsToComplete" value="6" min="1" max="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Allow Overload</label>
                                        <select name="allowOverload" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                            <option value="conditional">Conditional (GPA 3.0+)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- System Requirements -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">System Requirements</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="requireDocumentVerification" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Require document verification for enrollment</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="requirePaymentBeforeEnrollment" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Require payment before enrollment confirmation</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="allowOnlineEnrollment" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Allow online enrollment</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="requireApprovalForTransfers" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Require approval for course transfers</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="enableAutoBackup" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Enable automatic daily backup</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeSystemSettingsModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Data Management Modal -->
            <div id="dataManagementModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Data Management</h3>
                            <button onclick="closeDataManagementModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                            </button>
                        </div>
                        
                        <form id="dataManagementForm" class="space-y-6">
                            <!-- Backup Settings -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Backup Settings</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Backup Frequency</label>
                                        <select name="backupFrequency" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="daily">Daily</option>
                                            <option value="weekly" selected>Weekly</option>
                                            <option value="monthly">Monthly</option>
                                            <option value="manual">Manual Only</option>
                                        </select>
                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Backup Type</label>
                                        <select name="backupType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="full">Full Backup</option>
                                            <option value="incremental" selected>Incremental</option>
                                            <option value="database">Database Only</option>
                                        </select>
                </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Retention Period (days)</label>
                                        <input type="number" name="retentionPeriod" value="30" min="1" max="365" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Backup Location</label>
                                        <select name="backupLocation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="local">Local Server</option>
                                            <option value="cloud" selected>Cloud Storage</option>
                                            <option value="external">External Drive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Retention Policies -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Data Retention Policies</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Student Records (years)</label>
                                        <input type="number" name="studentRecordsRetention" value="10" min="1" max="50" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Financial Records (years)</label>
                                        <input type="number" name="financialRecordsRetention" value="7" min="1" max="20" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">System Logs (months)</label>
                                        <input type="number" name="systemLogsRetention" value="12" min="1" max="60" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Temporary Files (days)</label>
                                        <input type="number" name="tempFilesRetention" value="7" min="1" max="30" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Export/Import -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Data Export/Import</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="enableDataExport" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Enable data export functionality</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="enableDataImport" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Enable data import functionality</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="requireApprovalForImport" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Require admin approval for data imports</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="logAllDataOperations" class="mr-2" checked>
                                        <span class="text-sm text-gray-700">Log all data export/import operations</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeDataManagementModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Academic Configuration Modal -->
            <div id="academicConfigModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Academic Configuration</h3>
                            <button onclick="closeAcademicConfigModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="academicConfigForm" class="space-y-6">
                            <!-- Academic Year Settings -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Year Settings</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Academic Year</label>
                                        <select name="currentAcademicYear" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                            <option value="2024-2025" selected>2024-2025</option>
                                            <option value="2023-2024">2023-2024</option>
                                            <option value="2025-2026">2025-2026</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Semester</label>
                                        <select name="currentSemester" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                            <option value="1st" selected>1st Semester</option>
                                            <option value="2nd">2nd Semester</option>
                                            <option value="summer">Summer</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Enrollment Period Start</label>
                                        <input type="date" name="enrollmentStart" value="2024-06-01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Enrollment Period End</label>
                                        <input type="date" name="enrollmentEnd" value="2024-08-31" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Calendar -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Calendar</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Classes Start</label>
                                        <input type="date" name="classesStart" value="2024-09-02" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Classes End</label>
                                        <input type="date" name="classesEnd" value="2024-12-20" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Midterm Week</label>
                                        <input type="date" name="midtermWeek" value="2024-10-21" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Final Exam Week</label>
                                        <input type="date" name="finalExamWeek" value="2024-12-16" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Assessment Settings -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Assessment Settings</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Midterm Weight (%)</label>
                                        <input type="number" name="midtermWeight" value="40" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Final Exam Weight (%)</label>
                                        <input type="number" name="finalExamWeight" value="60" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Class Participation Weight (%)</label>
                                        <input type="number" name="participationWeight" value="10" min="0" max="50" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeAcademicConfigModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    Save Configuration
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- 9. Audit & Logs Section -->
            <section id="audit-logs" class="p-6 hidden">
                    <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Audit & Logs</h2>
                        <div class="flex space-x-3">
                            <button onclick="exportAuditReport()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                Export Report
                            </button>
                            <button onclick="clearOldLogs()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                Clear Old Logs
                            </button>
                    </div>
                </div>

                    <!-- Audit Overview Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Total Activities -->
                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-blue-600">2,847</span>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Total Activities</h3>
                            <p class="text-sm text-gray-600">System activities tracked today</p>
                        </div>

                        <!-- Staff Actions -->
                        <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-green-600">156</span>
                            </div>
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Staff Actions</h3>
                            <p class="text-sm text-gray-600">Staff transactions today</p>
                        </div>

                        <!-- Security Events -->
                        <div class="bg-red-50 rounded-lg p-6 border border-red-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-red-100 rounded-lg">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-red-600">3</span>
                            </div>
                            <h3 class="text-lg font-semibold text-red-800 mb-2">Security Events</h3>
                            <p class="text-sm text-gray-600">Security alerts today</p>
                        </div>

                        <!-- Data Changes -->
                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-purple-600">89</span>
                            </div>
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Data Changes</h3>
                            <p class="text-sm text-gray-600">Records modified today</p>
                        </div>
                    </div>

                    <!-- Filter and Search Controls -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Activity Type</label>
                                <select id="activityTypeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Activities</option>
                                    <option value="login">Login/Logout</option>
                                    <option value="data_modification">Data Modification</option>
                                    <option value="approval">Approval/Rejection</option>
                                    <option value="security">Security Events</option>
                                    <option value="system">System Changes</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                                <select id="userFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Users</option>
                                    <option value="admin">Administrators</option>
                                    <option value="staff">Staff</option>
                                    <option value="registrar">Registrar/Cashier</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                                <select id="dateRangeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="today">Today</option>
                                    <option value="yesterday">Yesterday</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                                <input type="text" id="auditSearchInput" placeholder="Search activities..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        <div class="flex justify-end mt-4">
                            <button onclick="applyAuditFilters()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition mr-2">
                                Apply Filters
                            </button>
                            <button onclick="resetAuditFilters()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Activity Logs Table -->
                    <div class="bg-white rounded-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">System Activity Logs</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="auditLogsTableBody">
                                <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-15 14:30:25</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-blue-600">JD</span>
                                            </div>
                                                </div>
                                                <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">John Doe</div>
                                                    <div class="text-sm text-gray-500">Administrator</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">Login</span>
                                    </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">User logged in successfully</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.100</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Success</span>
                                        </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewActivityDetails('login_001')" class="text-blue-600 hover:text-blue-900">View</button>
                                    </td>
                                </tr>
                                <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-15 14:25:10</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-green-600">SM</span>
                                            </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Sarah Miller</div>
                                                    <div class="text-sm text-gray-500">Staff</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Data Modification</span>
                                    </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Updated student enrollment status</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.105</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Success</span>
                                        </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewActivityDetails('data_mod_001')" class="text-blue-600 hover:text-blue-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-15 14:20:45</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-red-600">UN</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Unknown User</div>
                                                    <div class="text-sm text-gray-500">External</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Security Event</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Failed login attempt - invalid credentials</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">203.45.67.89</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Failed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewActivityDetails('security_001')" class="text-blue-600 hover:text-blue-900">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-15 14:15:30</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-purple-600">RC</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Robert Chen</div>
                                                    <div class="text-sm text-gray-500">Registrar</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-semibold">Approval</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Approved student application #2024-001</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">192.168.1.110</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Success</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewActivityDetails('approval_001')" class="text-blue-600 hover:text-blue-900">View</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                        <!-- Pagination -->
                        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <button onclick="previousPage()" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Previous
                                </button>
                                <button onclick="nextPage()" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Next
                                </button>
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Showing <span class="font-medium">1</span> to <span class="font-medium">10</span> of <span class="font-medium">97</span> results
                                    </p>
                                </div>
                                <div>
                                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                        <button onclick="previousPage()" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                            <span class="sr-only">Previous</span>
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                        </button>
                                        <button class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">1</button>
                                        <button onclick="goToPage(2)" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">2</button>
                                        <button onclick="goToPage(3)" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">3</button>
                                        <button onclick="nextPage()" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                            <span class="sr-only">Next</span>
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                        </button>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Audit & Logs Modals -->
            
            <!-- Activity Details Modal -->
            <div id="activityDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Activity Details</h3>
                            <button onclick="closeActivityDetailsModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div id="activityDetailsContent" class="space-y-6">
                            <!-- Activity Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Activity Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Activity ID</label>
                                        <p class="text-sm text-gray-900" id="activityId">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Timestamp</label>
                                        <p class="text-sm text-gray-900" id="activityTimestamp">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Activity Type</label>
                                        <p class="text-sm text-gray-900" id="activityType">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                        <p class="text-sm text-gray-900" id="activityStatus">-</p>
                                    </div>
                                </div>
                            </div>

                            <!-- User Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">User Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">User Name</label>
                                        <p class="text-sm text-gray-900" id="userName">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">User Role</label>
                                        <p class="text-sm text-gray-900" id="userRole">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">IP Address</label>
                                        <p class="text-sm text-gray-900" id="userIpAddress">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">User Agent</label>
                                        <p class="text-sm text-gray-900" id="userAgent">-</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Activity Details -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Activity Details</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <p class="text-sm text-gray-900" id="activityDescription">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Affected Records</label>
                                        <p class="text-sm text-gray-900" id="affectedRecords">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Changes Made</label>
                                        <div class="bg-white border border-gray-200 rounded-lg p-3">
                                            <pre class="text-sm text-gray-900" id="changesMade">-</pre>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Session Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Session Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Session ID</label>
                                        <p class="text-sm text-gray-900" id="sessionId">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Session Duration</label>
                                        <p class="text-sm text-gray-900" id="sessionDuration">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Previous Activity</label>
                                        <p class="text-sm text-gray-900" id="previousActivity">-</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Next Activity</label>
                                        <p class="text-sm text-gray-900" id="nextActivity">-</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button onclick="closeActivityDetailsModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Close
                                </button>
                                <button onclick="exportActivityDetails()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Export Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Academic Calendar & Scheduling Modals -->
            
            <!-- Academic Calendar Modal -->
            <div id="academicCalendarModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Manage Academic Calendar</h3>
                            <button onclick="closeAcademicCalendarModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="academicCalendarForm" class="space-y-6">
                            <!-- Academic Year Settings -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Year Settings</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                                        <select name="academicYear" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="2024-2025" selected>2024-2025</option>
                                            <option value="2023-2024">2023-2024</option>
                                            <option value="2025-2026">2025-2026</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Semester</label>
                                        <select name="currentSemester" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="1st" selected>1st Semester</option>
                                            <option value="2nd">2nd Semester</option>
                                            <option value="summer">Summer</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Semester Periods -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Semester Periods</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">1st Semester Start</label>
                                        <input type="date" name="firstSemesterStart" value="2024-09-02" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">1st Semester End</label>
                                        <input type="date" name="firstSemesterEnd" value="2024-12-20" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">2nd Semester Start</label>
                                        <input type="date" name="secondSemesterStart" value="2025-01-13" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">2nd Semester End</label>
                                        <input type="date" name="secondSemesterEnd" value="2025-05-15" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Enrollment Periods -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Enrollment Periods</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">1st Semester Enrollment Start</label>
                                        <input type="date" name="firstSemesterEnrollmentStart" value="2024-08-01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">1st Semester Enrollment End</label>
                                        <input type="date" name="firstSemesterEnrollmentEnd" value="2024-08-31" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">2nd Semester Enrollment Start</label>
                                        <input type="date" name="secondSemesterEnrollmentStart" value="2024-12-01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">2nd Semester Enrollment End</label>
                                        <input type="date" name="secondSemesterEnrollmentEnd" value="2025-01-10" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeAcademicCalendarModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Save Calendar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Class Scheduling Modal -->
            <div id="classSchedulingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Class Scheduling</h3>
                            <button onclick="closeClassSchedulingModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="classSchedulingForm" class="space-y-6">
                            <!-- Schedule Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Schedule Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                        <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="">Select Course</option>
                                            <option value="BSIT">BS Information Technology</option>
                                            <option value="BSCS">BS Computer Science</option>
                                            <option value="BSBA">BS Business Administration</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                        <select name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="">Select Subject</option>
                                            <option value="PROG101">Programming Fundamentals</option>
                                            <option value="MATH101">College Algebra</option>
                                            <option value="ENG101">English Composition</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Room</label>
                                        <select name="room" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="">Select Room</option>
                                            <option value="ROOM101">Room 101</option>
                                            <option value="ROOM102">Room 102</option>
                                            <option value="LAB1">Computer Lab 1</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Schedule Details -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Schedule Details</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Day</label>
                                        <select name="day" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                            <option value="Saturday">Saturday</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                                        <input type="time" name="startTime" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                                        <input type="time" name="endTime" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeClassSchedulingModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    Save Schedule
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Event Management Modal -->
            <div id="eventManagementModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Event Management</h3>
                            <button onclick="closeEventManagementModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="eventManagementForm" class="space-y-6">
                            <!-- Event Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Event Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Title</label>
                                        <input type="text" name="eventTitle" placeholder="Enter event title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Type</label>
                                        <select name="eventType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                            <option value="">Select Event Type</option>
                                            <option value="orientation">Student Orientation</option>
                                            <option value="graduation">Graduation Ceremony</option>
                                            <option value="seminar">Academic Seminar</option>
                                            <option value="workshop">Workshop</option>
                                            <option value="meeting">Department Meeting</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                        <input type="date" name="startDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                        <input type="date" name="endDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Event Details -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Event Details</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                        <textarea name="description" rows="3" placeholder="Enter event description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                                        <input type="text" name="location" placeholder="Enter event location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeEventManagementModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    Save Event
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Exam Scheduling Modal -->
            <div id="examSchedulingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Exam Scheduling</h3>
                            <button onclick="closeExamSchedulingModal()" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <form id="examSchedulingForm" class="space-y-6">
                            <!-- Exam Information -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Exam Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Exam Type</label>
                                        <select name="examType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                            <option value="">Select Exam Type</option>
                                            <option value="midterm">Midterm Examination</option>
                                            <option value="final">Final Examination</option>
                                            <option value="prelim">Preliminary Examination</option>
                                            <option value="special">Special Examination</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                        <select name="examSubject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                            <option value="">Select Subject</option>
                                            <option value="PROG101">Programming Fundamentals</option>
                                            <option value="MATH101">College Algebra</option>
                                            <option value="ENG101">English Composition</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Exam Date</label>
                                        <input type="date" name="examDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration (hours)</label>
                                        <input type="number" name="examDuration" min="1" max="6" value="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Exam Schedule -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Exam Schedule</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                                        <input type="time" name="examStartTime" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Room</label>
                                        <select name="examRoom" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                            <option value="">Select Room</option>
                                            <option value="ROOM101">Room 101</option>
                                            <option value="ROOM102">Room 102</option>
                                            <option value="LAB1">Computer Lab 1</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeExamSchedulingModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Save Exam Schedule
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Applications Section -->
            <section id="applications" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">All Applicants</h3>
                            <div class="flex space-x-2">
                                <select id="enrollmentStatusFilter" class="border border-gray-300 rounded px-3 py-2">
                                    <option value="all">All Enrollment Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                                <select id="tuitionStatusFilter" class="border border-gray-300 rounded px-3 py-2">
                                    <option value="all">All Tuition Status</option>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="partially_paid">Partially Paid</option>
                                    <option value="paid">Paid</option>
                                </select>
                                <select id="documentsStatusFilter" class="border border-gray-300 rounded px-3 py-2">
                                    <option value="all">All Documents Status</option>
                                    <option value="complete">Complete</option>
                                    <option value="partially_complete">Partially Complete</option>
                                    <option value="incomplete">Incomplete</option>
                                </select>
                                <input type="text" id="searchInput" placeholder="Search by name or email..." class="border border-gray-300 rounded px-3 py-2">
                                <button id="searchBtn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Search</button>
                                <button id="clearFiltersBtn" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Clear</button>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="applicationsTable" class="bg-white divide-y divide-gray-200">
                                <?php
                                require_once '../db/connection.php';
                                $status = isset($_GET['status']) ? $_GET['status'] : 'pending';
                                $query = "SELECT a.*, au.status FROM applicants a 
                                        LEFT JOIN admission_users au ON a.user_id = au.id 
                                        WHERE au.status = 'pending' 
                                        ORDER BY a.id ASC";
                                $result = $conn->query($query);
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">' . $row['id'] . '</td>';
                                        echo '<td class="px-6 py-4 whitespace-nowrap">' .
                                            '<div class="flex items-center">'
                                            . '<div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">'
                                            . '<span class="text-sm font-bold text-blue-600">' . strtoupper(substr($row['first_name'], 0, 1)) . strtoupper(substr($row['last_name'], 0, 1)) . '</span>'
                                            . '</div>'
                                            . '<div>'
                                            . '<div class="text-sm font-medium text-gray-900">' . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . '</div>'
                                            . '<div class="text-sm text-gray-500">' . htmlspecialchars($row['email']) . '</div>'
                                            . '</div>'
                                            . '</div>'
                                            . '</td>';
                                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">' . htmlspecialchars($row['email']) . '</td>';
                                        echo '<td class="px-6 py-4 whitespace-nowrap">'
                                            . '<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">' . ucfirst($row['status']) . '</span>'
                                            . '</td>';
                                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">' . $row['created_at'] . '</td>';
                                        echo '<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">'
                                            . '<button class="text-blue-600 hover:text-blue-900 mr-3" onclick="viewApplicant(' . $row['user_id'] . ')">View</button>'
                                            . '<button class="text-green-600 opacity-50 cursor-not-allowed mr-3 approve-btn" data-user-id="' . $row['user_id'] . '" onclick="checkAndApprove(' . $row['user_id'] . ')" disabled>Approve</button>'
                                            . '<button class="text-red-600 hover:text-red-900" onclick="updateStatus(' . $row['user_id'] . ',\'rejected\')">Reject</button>'
                                            . '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="6" class="text-center py-6 text-gray-500">No new applicants found.</td></tr>';
                                }
                                $conn->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Applicant Modal -->
                <div id="applicantModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden p-6" onclick="closeModal()">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-hidden border border-gray-200" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-xl font-bold text-gray-900">Applicant Details</h3>
                            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-3xl font-bold w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors">&times;</button>
                        </div>
                        <div id="modalContent" class="p-6 overflow-auto max-h-[calc(90vh-120px)]">
                            <div class="text-center text-gray-500">Loading applicant details...</div>
                        </div>
                    </div>
                </div>

                <!-- Document Viewer Modal -->
                <div id="documentModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-[9999] hidden p-8" onclick="closeDocumentModal()">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[80vh] overflow-hidden border border-gray-200" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gray-50">
                            <h3 id="documentModalTitle" class="text-xl font-bold text-gray-900">Document Viewer</h3>
                            <button onclick="closeDocumentModal()" class="text-gray-500 hover:text-gray-700 text-3xl font-bold w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors">&times;</button>
                        </div>
                        <div class="p-6 overflow-auto max-h-[calc(80vh-120px)]">
                            <div id="documentContent" class="flex justify-center items-center min-h-[300px]">
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    function checkAndApprove(userId) {
                        // First check if all documents are verified
                        fetch('../handlers/check_document_verification.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                user_id: userId
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                if (data.can_approve) {
                                    // All documents verified, proceed with approval
                                    updateStatus(userId, 'approved');
                                } else {
                                    // Show what documents need verification
                                    let message = 'Cannot approve application. ';
                                    if (data.missing_documents.length > 0) {
                                        message += 'Missing documents: ' + data.missing_documents.join(', ') + '. ';
                                    }
                                    if (data.pending_documents.length > 0) {
                                        message += 'Pending verification: ' + data.pending_documents.join(', ') + '.';
                                    }
                                    message += `\n\nProgress: ${data.verified_count}/${data.total_required} documents verified.`;
                                    
                                    Swal.fire({
                                        title: 'Documents Not Ready',
                                        text: message,
                                        icon: 'warning',
                                        confirmButtonColor: '#3085d6',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            } else {
                                Swal.fire('Error', data.message, 'error');
                            }
                        })
                        .catch(() => Swal.fire('Error', 'Failed to check document verification.', 'error'));
                    }

                    function updateStatus(id, status) {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'You are about to ' + status + ' this applicant.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: status === 'approved' ? '#10B981' : '#EF4444',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, ' + status + '!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                fetch('../handlers/update_applicant_status.php', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            id,
                                            status
                                        })
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data.success) {
                                            if (status === 'approved') {
                                                Swal.fire({
                                                    title: 'Application Approved!',
                                                    text: 'The application has been approved and student credentials have been generated. An email has been sent to the student with their login details.',
                                                    icon: 'success',
                                                    confirmButtonColor: '#10B981',
                                                    confirmButtonText: 'OK'
                                                }).then(() => {
                                                    location.reload();
                                                });
                                            } else {
                                                Swal.fire('Success', data.message, 'success').then(() => {
                                                    location.reload();
                                                });
                                            }
                                        } else {
                                            Swal.fire('Error', data.message, 'error');
                                        }
                                    })
                                    .catch(() => Swal.fire('Error', 'Failed to update status.', 'error'));
                            }
                        });
                    }

                    // Check document verification status for all approve buttons
                    function checkAllDocumentVerification() {
                        const approveButtons = document.querySelectorAll('.approve-btn');
                        approveButtons.forEach(button => {
                            const userId = button.getAttribute('data-user-id');
                            if (userId) {
                                fetch('../handlers/check_document_verification.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        user_id: userId
                                    })
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        if (data.can_approve) {
                                            button.disabled = false;
                                            button.classList.remove('opacity-50', 'cursor-not-allowed');
                                            button.classList.add('hover:text-green-900');
                                        } else {
                                            button.disabled = true;
                                            button.classList.add('opacity-50', 'cursor-not-allowed');
                                            button.classList.remove('hover:text-green-900');
                                        }
                                    }
                                })
                                .catch(error => {
                                    console.error('Error checking document verification:', error);
                                });
                            }
                        });
                    }

                    function viewApplicant(id) {
                        document.getElementById('applicantModal').classList.remove('hidden');
                        document.body.style.overflow = 'hidden';

                        fetch('../handlers/view_applicant.php?id=' + id)
                            .then(res => res.text())
                            .then(html => {
                                document.getElementById('modalContent').innerHTML = html;
                            })
                            .catch(() => {
                                document.getElementById('modalContent').innerHTML = '<div class="text-center text-red-500 p-8">Failed to load applicant details.</div>';
                            });
                    }

                    function closeModal() {
                        document.getElementById('applicantModal').classList.add('hidden');
                        document.body.style.overflow = 'auto';
                    }

                    // Document viewer functions (for dynamically loaded content)
                    function viewDocument(filePath, documentName) {
                        const modal = document.getElementById('documentModal');
                        const title = document.getElementById('documentModalTitle');
                        const content = document.getElementById('documentContent');
                        title.textContent = documentName;
                        content.innerHTML = '<img src="/SIA%20LAB/Activity%202/EnrollmentSt/uploads/documents/' + filePath + '" alt="' + documentName + '" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl border border-gray-200">';
                        modal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }

                    function closeDocumentModal() {
                        document.getElementById('documentModal').classList.add('hidden');
                        document.body.style.overflow = 'auto';
                    }

                    function verifyDocument(docId) {
                        Swal.fire({
                            title: 'Verify Document',
                            text: 'Are you sure you want to verify this document?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#10B981',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: 'Yes, verify it!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Show loading state
                                Swal.fire({
                                    title: 'Verifying...',
                                    text: 'Please wait while we verify the document.',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });

                                fetch('../handlers/verify_document.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ document_id: docId, action: 'verify' })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Update the UI without reloading
                                        updateDocumentStatus(docId, 'verified');
                                        Swal.fire({
                                            title: 'Success!',
                                            text: 'Document has been verified successfully.',
                                            icon: 'success',
                                            confirmButtonColor: '#10B981'
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: data.message || 'Failed to verify document.',
                                            icon: 'error',
                                            confirmButtonColor: '#EF4444'
                                        });
                                    }
                                })
                                .catch(error => {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Failed to update document status. Please try again.',
                                        icon: 'error',
                                        confirmButtonColor: '#EF4444'
                                    });
                                });
                            }
                        });
                    }

                    function rejectDocument(docId) {
                        Swal.fire({
                            title: 'Reject Document',
                            text: 'Please provide a reason for rejection:',
                            input: 'textarea',
                            inputPlaceholder: 'Enter rejection reason...',
                            inputAttributes: {
                                'aria-label': 'Rejection reason'
                            },
                            showCancelButton: true,
                            confirmButtonColor: '#EF4444',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: 'Reject Document',
                            cancelButtonText: 'Cancel',
                            inputValidator: (value) => {
                                if (!value) {
                                    return 'You need to provide a reason for rejection!';
                                }
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Show loading state
                                Swal.fire({
                                    title: 'Rejecting...',
                                    text: 'Please wait while we process the rejection.',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });

                                fetch('../handlers/verify_document.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ document_id: docId, action: 'reject', remarks: result.value })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Update the UI without reloading
                                        updateDocumentStatus(docId, 'rejected');
                                        Swal.fire({
                                            title: 'Document Rejected!',
                                            text: 'The document has been rejected successfully.',
                                            icon: 'success',
                                            confirmButtonColor: '#10B981'
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: data.message || 'Failed to reject document.',
                                            icon: 'error',
                                            confirmButtonColor: '#EF4444'
                                        });
                                    }
                                })
                                .catch(error => {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Failed to update document status. Please try again.',
                                        icon: 'error',
                                        confirmButtonColor: '#EF4444'
                                    });
                                });
                            }
                        });
                    }

                    function updateDocumentStatus(docId, status) {
                        // Find the document card by docId
                        const documentCard = document.querySelector(`[data-document-id="${docId}"]`);
                        if (documentCard) {
                            // Update status badge
                            const statusBadge = documentCard.querySelector('.status-badge');
                            if (statusBadge) {
                                if (status === 'verified') {
                                    statusBadge.textContent = 'Digitally Verified';
                                    statusBadge.className = 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
                                } else if (status === 'rejected') {
                                    statusBadge.textContent = 'Rejected';
                                    statusBadge.className = 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
                                }
                            }

                            // Update action buttons
                            const actionButtons = documentCard.querySelector('.action-buttons');
                            if (actionButtons) {
                                if (status === 'verified') {
                                    // Remove verify button, keep view and reject
                                    const verifyBtn = actionButtons.querySelector('.verify-btn');
                                    if (verifyBtn) verifyBtn.remove();
                                } else if (status === 'rejected') {
                                    // Remove verify button, keep view and reject
                                    const verifyBtn = actionButtons.querySelector('.verify-btn');
                                    if (verifyBtn) verifyBtn.remove();
                                }
                            }
                        }
                        
                        // After updating document status, check if all documents are verified
                        // Get the applicant's user_id from the modal
                        const applicantModal = document.getElementById('applicantModal');
                        if (applicantModal && !applicantModal.classList.contains('hidden')) {
                            // Extract user_id from the modal content
                            const modalContent = document.getElementById('modalContent');
                            if (modalContent) {
                                // Find the element with data-user-id
                                const userElement = modalContent.querySelector('[data-user-id]');
                                if (userElement) {
                                    const userId = userElement.getAttribute('data-user-id');
                                    // Check document verification status for this applicant
                                    checkDocumentVerificationForUser(userId);
                                }
                            }
                        }
                    }
                    
                    function checkDocumentVerificationForUser(userId) {
                        fetch('../handlers/check_document_verification.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                user_id: userId
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                // Find the approve button for this user
                                const approveButton = document.querySelector(`.approve-btn[data-user-id="${userId}"]`);
                                if (approveButton) {
                                    if (data.can_approve) {
                                        approveButton.disabled = false;
                                        approveButton.classList.remove('opacity-50', 'cursor-not-allowed');
                                        approveButton.classList.add('hover:text-green-900');
                                    } else {
                                        approveButton.disabled = true;
                                        approveButton.classList.add('opacity-50', 'cursor-not-allowed');
                                        approveButton.classList.remove('hover:text-green-900');
                                    }
                                }
                                
                                // Show notification when all documents are verified (but don't change database status)
                                if (data.all_verified && !data.status_updated) {
                                    Swal.fire({
                                        title: 'Documents Verified!',
                                        text: 'All documents have been verified. You can now approve the application.',
                                        icon: 'success',
                                        confirmButtonColor: '#10B981',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error checking document verification:', error);
                        });
                    }
                    // Add keyboard support for closing modals
                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape') {
                            const documentModal = document.getElementById('documentModal');
                            const applicantModal = document.getElementById('applicantModal');
                            
                            if (documentModal && !documentModal.classList.contains('hidden')) {
                                closeDocumentModal();
                            } else if (applicantModal && !applicantModal.classList.contains('hidden')) {
                                closeModal();
                            }
                        }
                    });
                </script>
            </section>

            <!-- Users Section -->
            <section id="users" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">User Management</h3>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody" class="divide-y divide-gray-200">
<?php
require_once __DIR__ . '/../db/connection.php';
try {
    $stmt = $pdo->query("SELECT u.id, u.username, u.role_id, u.updated_at, au.first_name, au.last_name, au.email, au.status AS admission_status FROM users u LEFT JOIN admission_users au ON au.id = u.student_id ORDER BY u.id ASC");
    $roleMap = [1 => 'Admin', 2 => 'Staff', 3 => 'Registrar'];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        if ($fullName === '') { $fullName = $row['username']; }
        $initials = strtoupper(substr($fullName, 0, 1));
        $roleLabel = $roleMap[$row['role_id']] ?? 'User';
        $badge = $row['role_id'] == 1 ? 'red' : ($row['role_id'] == 2 ? 'blue' : 'green');
        $status = $row['admission_status'] ?? 'active';
        $statusColor = $status === 'approved' || $status === 'active' ? 'green' : ($status === 'pending' ? 'yellow' : 'gray');
        $email = $row['email'] ?? $row['username'];
        $last = $row['updated_at'] ? date('M d, Y H:i', strtotime($row['updated_at'])) : 'Never';
        echo "<tr class='user-row' data-role='".strtolower($roleLabel)."'>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><div class='flex items-center'><div class='w-10 h-10 bg-{$badge}-100 rounded-full flex items-center justify-center mr-3'><span class='text-sm font-bold text-{$badge}-600'>{$initials}</span></div><div><div class='text-sm font-medium text-gray-900'>{$fullName}</div><div class='text-sm text-gray-500'>{$roleLabel}</div></div></div></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><span class='bg-{$badge}-100 text-{$badge}-800 px-2 py-1 rounded-full text-xs font-semibold'>{$roleLabel}</span></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>{$email}</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap'><span class='bg-{$statusColor}-100 text-{$statusColor}-800 px-2 py-1 rounded-full text-xs font-semibold'>".ucfirst($status)."</span></td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>{$last}</td>";
        echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>".
             "<button onclick=\"editUser(".$row['id'].")\" class='text-blue-600 hover:text-blue-900 mr-3'>Edit</button>".
             "<button onclick=\"resetPassword(".$row['id'].")\" class='text-yellow-600 hover:text-yellow-900 mr-3'>Reset Password</button>".
             "<button onclick=\"toggleUserStatus(".$row['id'].")\" class='text-orange-600 hover:text-orange-900 mr-3'>Toggle Status</button>".
             "</td>";
        echo "</tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='6' class='px-6 py-4 text-red-600'>Failed to load users.</td></tr>";
}
?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Courses Section -->
            <section id="courses" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Course Management</h3>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applications</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">BSIT</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Bachelor of Science in Information Technology</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Computer Studies</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">156</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                        <button class="text-red-600 hover:text-red-900">Disable</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Reports Section -->
            <section id="reports" class="p-6 hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Generate Reports</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                                <select class="w-full border border-gray-300 rounded px-3 py-2">
                                    <option>Application Summary</option>
                                    <option>Course Statistics</option>
                                    <option>User Activity</option>
                                    <option>Financial Report</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="date" class="border border-gray-300 rounded px-3 py-2">
                                    <input type="date" class="border border-gray-300 rounded px-3 py-2">
                                </div>
                            </div>
                            <button class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Generate Report</button>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Total Applications Today</span>
                                <span class="text-lg font-bold text-blue-600">23</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Pending Reviews</span>
                                <span class="text-lg font-bold text-yellow-600">89</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Approval Rate</span>
                                <span class="text-lg font-bold text-green-600">92.8%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">System Settings</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div>
                            <h4 class="text-md font-semibold text-gray-900 mb-4">General Settings</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">School Name</label>
                                    <input type="text" value="NCST College of Technology" class="w-full border border-gray-300 rounded px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                                    <input type="email" value="admissions@ncst.edu.ph" class="w-full border border-gray-300 rounded px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Phone</label>
                                    <input type="text" value="(046) 416-6278" class="w-full border border-gray-300 rounded px-3 py-2">
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Application Settings</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Application Review Period (days)</label>
                                    <input type="number" value="5" class="w-full border border-gray-300 rounded px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Max File Upload Size (MB)</label>
                                    <input type="number" value="10" class="w-full border border-gray-300 rounded px-3 py-2">
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" checked class="rounded">
                                    <label class="ml-2 text-sm text-gray-700">Enable email notifications</label>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Settings</button>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Navigation function
        function showSection(sectionId, eventElement = null) {
            // Hide all sections
            document.querySelectorAll('main > section').forEach(section => {
                section.classList.add('hidden');
            });

            // Show selected section
            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.classList.remove('hidden');
            }

            // Update page title
            const titles = {
                'user-management': 'User Account Management',
                'enrollment-management': 'Student Enrollment Management',
                'course-management': 'Course & Subject Management',
                'academic-calendar': 'Academic Calendar & Scheduling',
                'financial-oversight': 'Financial Oversight',
                'reports-analytics': 'Reports & Analytics',
                'system-configuration': 'System Configuration',
                'audit-logs': 'Audit & Logs'
            };
            const pageTitle = document.getElementById('page-title');
            if (pageTitle) {
                pageTitle.textContent = titles[sectionId] || 'Admin Dashboard';
            }

            // Update active nav link
            document.querySelectorAll('nav a').forEach(link => {
                link.classList.remove('bg-blue-800');
                link.classList.add('hover:bg-blue-800');
            });
            
            if (eventElement) {
                eventElement.classList.add('bg-blue-800');
                eventElement.classList.remove('hover:bg-blue-800');
            }
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Show user management by default
            showSection('user-management');

            // Ensure approve/reject handlers exist for Enrollment Management inline actions
            window.sendPreEnrollmentUpdate = async function(certificateId, action) {
                try {
                    const res = await fetch('../staff_handler/update_pre_enrollment_status.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ certificate_id: certificateId, action })
                    });
                    const data = await res.json();
                    if (!data.success) throw new Error(data.message || 'Failed to update status');
                    return data;
                } catch (err) {
                    throw err;
                }
            }

            window.updateEnrollmentRowUI = function(buttonEl, newStatus) {
                const row = buttonEl.closest('tr.enrollment-row');
                if (!row) return;
                const statusSpan = row.querySelector('td:nth-child(3) span');
                if (statusSpan) {
                    const key = (newStatus || '').toLowerCase();
                    statusSpan.textContent = key.charAt(0).toUpperCase() + key.slice(1);
                    let color = 'gray';
                    if (key === 'approved') color = 'green';
                    else if (key === 'pending') color = 'yellow';
                    else if (key === 'rejected' || key === 'disapproved') color = 'red';
                    statusSpan.className = `bg-${color}-100 text-${color}-800 px-2 py-1 rounded-full text-xs font-semibold`;
                }
            }

            window.approvePreEnrollment = function(buttonEl, certificateId) {
                Swal.fire({ title: 'Approve pre-enrollment?', icon: 'question', showCancelButton: true, confirmButtonText: 'Approve' })
                    .then(async (result) => {
                        if (!result.isConfirmed) return;
                        try {
                            const resp = await sendPreEnrollmentUpdate(certificateId, 'approve');
                            updateEnrollmentRowUI(buttonEl, resp.status);
                            Swal.fire({ icon: 'success', title: 'Approved', text: 'Pre-enrollment approved.' });
                        } catch (e) {
                            Swal.fire({ icon: 'error', title: 'Error', text: e.message || 'Something went wrong.' });
                        }
                    });
            }

            window.rejectPreEnrollment = function(buttonEl, certificateId) {
                Swal.fire({ title: 'Reject pre-enrollment?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Reject', confirmButtonColor: '#ef4444' })
                    .then(async (result) => {
                        if (!result.isConfirmed) return;
                        try {
                            const resp = await sendPreEnrollmentUpdate(certificateId, 'disapprove');
                            updateEnrollmentRowUI(buttonEl, resp.status);
                            Swal.fire({ icon: 'success', title: 'Rejected', text: 'Pre-enrollment rejected.' });
                        } catch (e) {
                            Swal.fire({ icon: 'error', title: 'Error', text: e.message || 'Something went wrong.' });
                        }
                    });
            }
        });

        // (Removed) admin course & subject management filter

        // View course: open/close
        function openViewCourseModal() {
            const el = document.getElementById('viewCourseModal');
            if (el) el.classList.remove('hidden');
        }
        function closeViewCourseModal() {
            const el = document.getElementById('viewCourseModal');
            if (el) el.classList.add('hidden');
        }

        // Populate modal with API data
        function renderCourseDetails(data) {
            const course = data.course || {};
            const agg = data.aggregates || {};
            document.getElementById('vc_code').textContent = course.code || '';
            document.getElementById('vc_name').textContent = course.name || '';
            document.getElementById('vc_status').textContent = course.status || '';
            document.getElementById('vc_subjects').textContent = (agg.subject_count ?? 0);
            document.getElementById('vc_units').textContent = (agg.total_units ?? 0);
            document.getElementById('vc_updated').textContent = agg.last_updated ? new Date(agg.last_updated).toISOString().slice(0,10) : '';
            document.getElementById('vc_description').textContent = course.description || '—';

            const container = document.getElementById('vc_curriculum');
            container.innerHTML = '';
            const years = Object.keys(data.curriculum || {}).sort((a,b)=>Number(a)-Number(b));
            years.forEach(y => {
                const yearBlock = document.createElement('div');
                yearBlock.className = 'bg-white border border-gray-200 rounded-lg';
                const header = document.createElement('div');
                header.className = 'px-4 py-2 border-b font-semibold text-gray-800';
                header.textContent = `Year ${y}`;
                yearBlock.appendChild(header);

                const sems = Object.keys(data.curriculum[y] || {}).sort((a,b)=>Number(a)-Number(b));
                sems.forEach(s => {
                    const semWrap = document.createElement('div');
                    semWrap.className = 'p-4';
                    const semTitle = document.createElement('div');
                    semTitle.className = 'text-sm font-medium text-gray-700 mb-2';
                    semTitle.textContent = (s === '1' ? '1st Semester' : (s === '2' ? '2nd Semester' : `Semester ${s}`));
                    semWrap.appendChild(semTitle);

                    const tbl = document.createElement('table');
                    tbl.className = 'min-w-full bg-white';
                    tbl.innerHTML = '<thead><tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider"><th class="px-3 py-2">Code</th><th class="px-3 py-2">Description</th><th class="px-3 py-2">Units</th><th class="px-3 py-2">Type</th></tr></thead>';
                    const tbody = document.createElement('tbody');
                    (data.curriculum[y][s] || []).forEach(sub => {
                        const tr = document.createElement('tr');
                        tr.className = 'border-t';
                        tr.innerHTML = `<td class='px-3 py-2 text-sm text-gray-900'>${sub.code}</td>`+
                                       `<td class='px-3 py-2 text-sm text-gray-900'>${sub.description}</td>`+
                                       `<td class='px-3 py-2 text-sm text-gray-900'>${sub.units}</td>`+
                                       `<td class='px-3 py-2 text-sm text-gray-900'>${sub.type}</td>`;
                        tbody.appendChild(tr);
                    });
                    tbl.appendChild(tbody);
                    semWrap.appendChild(tbl);
                    yearBlock.appendChild(semWrap);
                });

                container.appendChild(yearBlock);
            });
        }

        async function viewCourseDetails(courseCode) {
            try {
                const res = await fetch('../admin_handler/get_course_details.php?code=' + encodeURIComponent(courseCode));
                const json = await res.json();
                if (json && json.success && json.data) {
                    renderCourseDetails(json.data);
                    openViewCourseModal();
                    return;
                }
            } catch (e) {}
            Swal.fire({ icon: 'error', title: 'Unable to load details', text: 'Please try again later.' });
        }

        function printCourseDetails() {
            const modal = document.getElementById('viewCourseModal');
            if (!modal) return;
            const win = window.open('', '_blank');
            win.document.write(`<html><head><title>Course Details</title><link rel='stylesheet' href='../Resources/tailwind.css'></head><body>${modal.querySelector('.relative').innerHTML}</body></html>`);
            win.document.close();
            win.focus();
            win.print();
        }

        function exportCourseDetails() {
            // Simple CSV export of curriculum
            const container = document.getElementById('vc_curriculum');
            let rows = [['Year','Semester','Code','Description','Units','Type']];
            const yearBlocks = container.querySelectorAll('div.bg-white.border');
            yearBlocks.forEach(block => {
                const y = block.querySelector('.border-b')?.textContent.replace('Year ','').trim() || '';
                const tables = block.querySelectorAll('table');
                tables.forEach((tbl, idx) => {
                    const sTitle = block.querySelectorAll('.p-4 > .text-sm.font-medium')[idx]?.textContent || '';
                    const s = sTitle.includes('1st') ? '1' : (sTitle.includes('2nd') ? '2' : sTitle.replace('Semester','').trim());
                    tbl.querySelectorAll('tbody tr').forEach(tr => {
                        const tds = tr.querySelectorAll('td');
                        rows.push([y, s, tds[0].textContent, tds[1].textContent, tds[2].textContent, tds[3].textContent]);
                    });
                });
            });
            const csv = rows.map(r => r.map(v => '"'+String(v).replace(/"/g,'""')+'"').join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'course_details.csv'; a.click();
            URL.revokeObjectURL(url);
        }

        function copyCourseLink() {
            const code = document.getElementById('vc_code')?.textContent || '';
            if (!code) return;
            const url = window.location.origin + window.location.pathname + '#course=' + encodeURIComponent(code);
            navigator.clipboard.writeText(url).then(() => {
                Swal.fire({ icon: 'success', title: 'Link copied', timer: 1200, showConfirmButton: false });
            });
        }

        function copyCourseDescription() {
            const text = document.getElementById('vc_description')?.textContent || '';
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({ icon: 'success', title: 'Description copied', timer: 1000, showConfirmButton: false });
            });
        }

        function toggleDescriptionExpand() {
            const el = document.getElementById('vc_description');
            const btn = document.getElementById('vc_desc_toggle');
            if (!el || !btn) return;
            const isClamped = el.classList.contains('line-clamp-6');
            if (isClamped) {
                el.classList.remove('line-clamp-6');
                btn.textContent = 'Read less';
            } else {
                el.classList.add('line-clamp-6');
                btn.textContent = 'Read more';
            }
        }

        function vcShowDescTab(key) {
            document.querySelectorAll('#vc_desc_tabs .vc-tab').forEach(t => t.classList.remove('active','border-blue-500','text-blue-600'));
            document.querySelectorAll('#vc_desc_tabs .vc-tab').forEach(t => t.classList.add('border-transparent','text-gray-600'));
            document.querySelectorAll('#vc_desc_panels .vc-panel').forEach(p => p.classList.add('hidden'));
            const tabButtons = {
                overview: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(1)'),
                outcomes: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(2)'),
                careers: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(3)'),
                requirements: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(4)'),
                accreditations: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(5)'),
                contacts: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(6)'),
                resources: document.querySelector('#vc_desc_tabs .vc-tab:nth-child(7)')
            };
            const panelMap = {
                overview: document.getElementById('vc_tab_overview'),
                outcomes: document.getElementById('vc_tab_outcomes'),
                careers: document.getElementById('vc_tab_careers'),
                requirements: document.getElementById('vc_tab_requirements'),
                accreditations: document.getElementById('vc_tab_accreditations'),
                contacts: document.getElementById('vc_tab_contacts'),
                resources: document.getElementById('vc_tab_resources')
            };
            (tabButtons[key] || tabButtons.overview).classList.add('active','border-blue-500','text-blue-600');
            (panelMap[key] || panelMap.overview).classList.remove('hidden');
        }

        function shareCourseLink() {
            const code = document.getElementById('vc_code')?.textContent || '';
            if (!code) return;
            const shareData = {
                title: 'Course Details',
                text: `Course details for ${code}`,
                url: window.location.origin + window.location.pathname + '#course=' + encodeURIComponent(code)
            };
            if (navigator.share) {
                navigator.share(shareData).catch(()=>{});
            } else {
                copyCourseLink();
            }
        }
        // Manage Subjects modal (replacing SweetAlert)
        async function manageSubjects(courseCode) {
            if (courseCode !== 'BSIT') {
                viewCourseDetails(courseCode);
                return;
            }
            const modalId = 'manageSubjectsModal';
            let modal = document.getElementById(modalId);
            if (!modal) {
                modal = document.createElement('div');
                modal.id = modalId;
                modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50';
                modal.innerHTML = `
                <div class="relative top-12 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
                  <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Manage BSIT Subjects</h3>
                    <button onclick="document.getElementById('${modalId}').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                  </div>
                  <div class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
                    <input id="ms_q" type="text" placeholder="Search code or description..." class="px-3 py-2 border border-gray-300 rounded">
                    <select id="ms_year" class="px-3 py-2 border border-gray-300 rounded"><option value="all">All Years</option><option value="1">1st Year</option><option value="2">2nd Year</option><option value="3">3rd Year</option><option value="4">4th Year</option></select>
                    <select id="ms_sem" class="px-3 py-2 border border-gray-300 rounded"><option value="all">All Semester</option><option value="1">1st Semester</option><option value="2">2nd Semester</option></select>
                    <div class="flex gap-2"><button id="ms_add" class="px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add Subject</button><button id="ms_save_all" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save All</button></div>
                  </div>
                  <div class="max-h-[65vh] overflow-y-auto border rounded">
                    <table class="min-w-full text-sm">
                      <thead class="bg-gray-50 text-gray-600 sticky top-0">
                        <tr><th class='px-3 py-2 text-left'>Code</th><th class='px-3 py-2 text-left'>Description</th><th class='px-3 py-2'>Units</th><th class='px-3 py-2'>Type</th><th class='px-3 py-2'>Year</th><th class='px-3 py-2'>Sem</th><th class='px-3 py-2'>Actions</th></tr>
                      </thead>
                      <tbody id="ms_tbody"></tbody>
                    </table>
                  </div>
                </div>`;
                document.body.appendChild(modal);
            }

            modal.classList.remove('hidden');

            // Load data (deduplicated by API)
            let list = [];
            try {
                const res = await fetch('../admin_handler/subjects_api.php?course=' + encodeURIComponent(courseCode));
                const json = await res.json();
                if (!json.success) throw new Error(json.message || 'Failed to load subjects');
                list = json.data || [];
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Unable to load subjects', text: e.message || 'Please try again later.' });
                return;
            }

            const tbody = modal.querySelector('#ms_tbody');
            const yearSel = modal.querySelector('#ms_year');
            const semSel = modal.querySelector('#ms_sem');
            const qInput = modal.querySelector('#ms_q');

            function toRow(it) {
                const esc = (s) => String(s || '').replace(/"/g,'&quot;');
                return `<tr class='border-t' data-code='${esc(it.subject_code)}'>
                    <td class='px-3 py-2'><input class='ms_code w-28 px-2 py-1 border rounded bg-gray-50' value="${esc(it.subject_code)}" disabled></td>
                    <td class='px-3 py-2'><input class='ms_desc w-full px-2 py-1 border rounded' value="${esc(it.subject_description)}"></td>
                    <td class='px-3 py-2'><input class='ms_units w-16 px-2 py-1 border rounded' type='number' step='0.5' value='${it.units}'></td>
                    <td class='px-3 py-2'><select class='ms_type px-2 py-1 border rounded'><option value='Lec' ${it.type==='Lec'?'selected':''}>Lec</option><option value='Lab' ${it.type==='Lab'?'selected':''}>Lab</option><option value='Both' ${it.type==='Both'?'selected':''}>Both</option></select></td>
                    <td class='px-3 py-2'><input class='ms_year w-14 px-2 py-1 border rounded' type='number' min='1' max='4' value='${it.year_level}'></td>
                    <td class='px-3 py-2'><input class='ms_sem w-14 px-2 py-1 border rounded' type='number' min='1' max='2' value='${it.semester}'></td>
                    <td class='px-3 py-2 text-right'><button class='ms_save text-blue-600 hover:text-blue-800 mr-3'>Save</button><button class='ms_delete text-red-600 hover:text-red-800'>Delete</button></td>
                </tr>`;
            }

            function render() {
                const q = (qInput.value || '').toLowerCase();
                const y = yearSel.value; const s = semSel.value;
                const filtered = list.filter(it => {
                    const byQ = !q || (String(it.subject_code||'').toLowerCase().includes(q) || String(it.subject_description||'').toLowerCase().includes(q));
                    const byY = (y === 'all') || String(it.year_level) === y;
                    const byS = (s === 'all') || String(it.semester) === s;
                    return byQ && byY && byS;
                });
                tbody.innerHTML = filtered.map(toRow).join('');
            }

            qInput.oninput = render; yearSel.onchange = render; semSel.onchange = render;
            render();

            // Row actions
            tbody.onclick = async (ev) => {
                const tr = ev.target.closest('tr');
                if (!tr) return;
                const code = tr.getAttribute('data-code');
                if (ev.target.classList.contains('ms_save')) {
                    const payload = {
                        mode: 'update', course: courseCode,
                        subject_code: code,
                        subject_description: tr.querySelector('.ms_desc').value,
                        units: parseFloat(tr.querySelector('.ms_units').value || '0'),
                        type: tr.querySelector('.ms_type').value,
                        year_level: parseInt(tr.querySelector('.ms_year').value || '1'),
                        semester: parseInt(tr.querySelector('.ms_sem').value || '1')
                    };
                    try {
                        const resp = await fetch('../admin_handler/subjects_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
                        const js = await resp.json();
                        if (!js.success) throw new Error(js.message || 'Failed');
                        Swal.fire({ icon: 'success', title: 'Saved', timer: 900, showConfirmButton: false });
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Unable to save' });
                    }
                } else if (ev.target.classList.contains('ms_delete')) {
                    if (!confirm('Delete this subject from BSIT?')) return;
                    try {
                        const resp = await fetch('../admin_handler/subjects_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ mode: 'delete', course: courseCode, subject_code: code }) });
                        const js = await resp.json();
                        if (!js.success) throw new Error(js.message || 'Failed');
                        list = list.filter(it => it.subject_code !== code);
                        render();
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Unable to delete' });
                    }
                }
            };

            // Add subject handler
            modal.querySelector('#ms_add').onclick = async () => {
                const code = prompt('New subject code:');
                if (!code) return;
                const desc = prompt('Subject description:') || '';
                const year = parseInt(yearSel.value === 'all' ? '1' : yearSel.value);
                const sem = parseInt(semSel.value === 'all' ? '1' : semSel.value);
                try {
                    const resp = await fetch('../admin_handler/subjects_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ mode: 'create', course: courseCode, subject_code: code, subject_description: desc, units: 3, type: 'Lec', year_level: year, semester: sem }) });
                    const js = await resp.json();
                    if (!js.success) throw new Error(js.message || 'Failed');
                    list.push({ subject_code: code, subject_description: desc, units: 3, type: 'Lec', year_level: year, semester: sem });
                    render();
                } catch (err) {
                    Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Unable to add' });
                }
            };

            modal.querySelector('#ms_save_all').onclick = async () => {
                const rows = Array.from(tbody.querySelectorAll('tr'));
                for (const tr of rows) {
                    const code = tr.getAttribute('data-code');
                    const payload = {
                        mode: 'update', course: courseCode,
                        subject_code: code,
                        subject_description: tr.querySelector('.ms_desc').value,
                        units: parseFloat(tr.querySelector('.ms_units').value || '0'),
                        type: tr.querySelector('.ms_type').value,
                        year_level: parseInt(tr.querySelector('.ms_year').value || '1'),
                        semester: parseInt(tr.querySelector('.ms_sem').value || '1')
                    };
                    try { await fetch('../admin_handler/subjects_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }); } catch(e) {}
                }
                Swal.fire({ icon: 'success', title: 'All changes saved', timer: 1000, showConfirmButton: false });
            };
        }

        // Initialize charts when dashboard is shown
        function initCharts() {
            // Course Applications Chart
            const courseCtx = document.getElementById('courseChart');
            if (courseCtx) {
                new Chart(courseCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['BSIT', 'BSBA', 'BSCS', 'BSA', 'Others'],
                        datasets: [{
                            data: [156, 134, 98, 87, 45],
                            backgroundColor: [
                                '#3B82F6',
                                '#10B981',
                                '#F59E0B',
                                '#EF4444',
                                '#8B5CF6'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            // Monthly Applications Chart
            const monthlyCtx = document.getElementById('monthlyChart');
            if (monthlyCtx) {
                new Chart(monthlyCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Applications',
                            data: [120, 145, 180, 220, 280, 320],
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        }

        // Logout function
        function logout() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of the admin panel.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, logout!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '../handlers/logout.php';
                }
            });
        }

        // Initialize dashboard when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
            // Check document verification status for approve buttons
            setTimeout(checkAllDocumentVerification, 500);
            
            // Initialize user management functionality
            initializeUserManagement();
            
            // Initialize reports and analytics functionality
            initializeReportsAnalytics();
            
            // Initialize system configuration functionality
            initializeSystemConfiguration();
            
            // Initialize audit logs functionality
            initializeAuditLogs();
            
            // Initialize academic calendar functionality
            initializeAcademicCalendar();
            
            // Initialize financial oversight functionality
            initializeFinancialOversight();
        });

    </script>

    <!-- Admin Handler Scripts -->
    <script src="../admin_handler/user_management_handlers.js"></script>
    <script src="../admin_handler/enrollment_management_handlers.js"></script>
    <script src="../admin_handler/course_management_handlers.js"></script>
    <script src="../admin_handler/reports_analytics_handlers.js"></script>
    <script src="../admin_handler/system_configuration_handlers.js"></script>
    <script src="../admin_handler/audit_logs_handlers.js"></script>
    <script src="../admin_handler/financial_oversight_handlers.js"></script>
</body>

</html>