<?php
require_once '../handlers/staff_session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Portal | NCST Education System</title>
    <!-- Tailwind CSS CDN -->
    <script src="../Resources/tailwind.js"></script>
    <script src="../Resources/sweetalert2.all.min.js"></script>
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:relative lg:translate-x-0 transform -translate-x-full transition-transform duration-300 ease-in-out z-30 w-64 bg-blue-900 text-white shadow-lg h-full">
            <div class="p-4 lg:p-6">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center">
                        <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-8 lg:h-10 w-16 lg:w-20 rounded-full mr-3">
                        <div>
                            <h1 class="text-base lg:text-lg font-bold">NCST Registrar</h1>
                            <p class="text-xs lg:text-sm text-blue-200">Enrollment System</p>
                        </div>
                    </div>
                    <!-- Mobile close button -->
                    <button id="closeSidebar" class="lg:hidden text-white hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <nav class="space-y-2">
                    <a href="#dashboard" onclick="showSection('dashboard')" class="flex items-center px-3 lg:px-4 py-2 lg:py-3 rounded-lg bg-blue-800 text-white text-sm lg:text-base">
                        <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                        </svg>
                        Dashboard
                    </a>
                    <a href="#applications" onclick="showSection('applications')" class="flex items-center px-3 lg:px-4 py-2 lg:py-3 rounded-lg hover:bg-blue-800 text-blue-100 text-sm lg:text-base">
                        <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Applicants
                    </a>

                    <a href="#records" onclick="showSection('records')" class="flex items-center px-3 lg:px-4 py-2 lg:py-3 rounded-lg hover:bg-blue-800 text-blue-100 text-sm lg:text-base">
                        <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        Pre-Enrollment Management
                    </a>
                    <a href="#courses" onclick="showSection('courses')" class="flex items-center px-3 lg:px-4 py-2 lg:py-3 rounded-lg hover:bg-blue-800 text-blue-100 text-sm lg:text-base">
                        <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Course Management
                    </a>
                    <a href="#reports" onclick="showSection('reports')" class="flex items-center px-3 lg:px-4 py-2 lg:py-3 rounded-lg hover:bg-blue-800 text-blue-100 text-sm lg:text-base">
                        <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Reports
                    </a>
                    <a href="#settings" onclick="showSection('settings')" class="flex items-center px-3 lg:px-4 py-2 lg:py-3 rounded-lg hover:bg-blue-800 text-blue-100 text-sm lg:text-base">
                        <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Settings
                    </a>
                </nav>
            </div>

            <div class="absolute bottom-0 w-full p-4 lg:p-10 border-t border-blue-800">
                <div class="flex items-center mb-3">
                    <div>
                        <p class="text-xs lg:text-sm font-semibold"><?php echo $_SESSION['admission_name'] ?? 'Registrar'; ?></p>
                        <p class="text-xs text-blue-300"><?php echo $_SESSION['registrar_position'] ?? 'Registrar/Cashier'; ?></p>
                        <p class="text-xs text-blue-300"><?php echo $_SESSION['registrar_department'] ?? 'Registrar Office'; ?></p>
                    </div>
                </div>
                <button onclick="logout()" class="w-full bg-red-600 text-white px-3 lg:px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm lg:text-base">
                    Logout
                </button>
            </div>
        </aside>

        <!-- Mobile overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden hidden" onclick="closeSidebar()"></div>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto lg:ml-0">
            <!-- Mobile header with menu button -->
            <header class="lg:hidden bg-white shadow-sm border-b px-4 py-3 flex items-center justify-between">
                <button id="openSidebar" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div class="text-center">
                    <h1 class="text-lg font-bold text-gray-900">NCST Registrar</h1>
                    <p class="text-sm text-gray-600">Enrollment System</p>
                </div>
                <div class="w-6"></div> <!-- Spacer for centering -->
            </header>

            <!-- Desktop Header -->
            <header class="hidden lg:block bg-white shadow-sm border-b px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900" id="page-title">Dashboard</h1>
                        <p class="text-gray-600">Welcome back, <?php echo $_SESSION['admission_name'] ?? 'Registrar'; ?>!</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h6a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Quick Actions
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Section -->
            <section id="dashboard" class="p-3 lg:p-6">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6 lg:mb-8">
                    <div class="bg-white rounded-lg shadow p-4 lg:p-6 border-l-4 border-blue-500">
                        <div class="flex items-center">
                            <div class="p-2 lg:p-3 bg-blue-100 rounded-full">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 lg:ml-4">
                                <p class="text-xs lg:text-sm font-medium text-gray-600">Total Applicants</p>
                                <p class="text-xl lg:text-2xl font-bold text-gray-900">1,247</p>
                                <p class="text-xs lg:text-sm text-green-600">+12% from last month</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-4 lg:p-6 border-l-4 border-yellow-500">
                        <div class="flex items-center">
                            <div class="p-2 lg:p-3 bg-yellow-100 rounded-full">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 lg:ml-4">
                                <p class="text-xs lg:text-sm font-medium text-gray-600">Pending Review</p>
                                <p class="text-xl lg:text-2xl font-bold text-gray-900">89</p>
                                <p class="text-xs lg:text-sm text-yellow-600">5 need attention</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-4 lg:p-6 border-l-4 border-green-500">
                        <div class="flex items-center">
                            <div class="p-2 lg:p-3 bg-green-100 rounded-full">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 lg:ml-4">
                                <p class="text-xs lg:text-sm font-medium text-gray-600">Documents Verified</p>
                                <p class="text-xl lg:text-2xl font-bold text-gray-900">856</p>
                                <p class="text-xs lg:text-sm text-green-600">+8% from last week</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-4 lg:p-6 border-l-4 border-purple-500">
                        <div class="flex items-center">
                            <div class="p-2 lg:p-3 bg-purple-100 rounded-full">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 lg:ml-4">
                                <p class="text-xs lg:text-sm font-medium text-gray-600">Active Students</p>
                                <p class="text-xl lg:text-2xl font-bold text-gray-900">2,341</p>
                                <p class="text-xs lg:text-sm text-purple-600">+15% from last month</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Section -->
                <div class="bg-white rounded-lg shadow p-4 lg:p-6 mb-6 lg:mb-8">
                    <h2 class="text-xl lg:text-2xl font-bold text-gray-800 mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            New Application
                        </button>
                        <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Approve Application
                        </button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Documents
                        </button>
                        <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Schedule Meeting
                        </button>
                    </div>
                </div>

                <!-- Recent Activity Section -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Recent Activity</h2>
                    <div class="space-y-4">
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="bg-blue-100 p-2 rounded-full mr-4">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">New application submitted</p>
                                <p class="text-sm text-gray-600">John Doe - Computer Science</p>
                            </div>
                            <span class="text-xs text-gray-500">2 hours ago</span>
                        </div>
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="bg-green-100 p-2 rounded-full mr-4">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">Document verified</p>
                                <p class="text-sm text-gray-600">Jane Smith - Engineering</p>
                            </div>
                            <span class="text-xs text-gray-500">4 hours ago</span>
                        </div>
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="bg-yellow-100 p-2 rounded-full mr-4">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">Application pending review</p>
                                <p class="text-sm text-gray-600">Mike Johnson - Business</p>
                            </div>
                            <span class="text-xs text-gray-500">6 hours ago</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Applications Section -->
            <section id="applications" class="p-3 lg:p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-3 lg:px-6 py-4 border-b border-gray-200">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-3 lg:space-y-0 lg:space-x-4">
                            <h3 class="text-lg font-semibold text-gray-900 whitespace-nowrap">All Applicants</h3>
                            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 sm:gap-3">
                                    <select id="enrollmentStatusFilter" class="border border-gray-300 rounded px-2 lg:px-3 py-2 text-sm">
                                        <option value="all">All Enrollment Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>

                                    <select id="documentsStatusFilter" class="border border-gray-300 rounded px-2 lg:px-3 py-2 text-sm">
                                        <option value="all">All Documents Status</option>
                                        <option value="complete">Complete</option>
                                        <option value="partially_complete">Partially Complete</option>
                                        <option value="incomplete">Incomplete</option>
                                    </select>
                                    <select id="applicantTypeFilter" class="border border-gray-300 rounded px-2 lg:px-3 py-2 text-sm">
                                        <option value="all">All Applicant Types</option>
                                        <option value="freshman">Freshman</option>
                                        <option value="transferee">Transferee</option>
                                    </select>
                                </div>
                                <div class="flex space-x-2">
                                    <input type="text" id="searchInput" placeholder="Search by name or email..." class="flex-1 border border-gray-300 rounded px-2 lg:px-3 py-2 text-sm">
                                    <button id="searchBtn" class="bg-blue-600 text-white px-3 lg:px-4 py-2 rounded hover:bg-blue-700 text-sm whitespace-nowrap">Search</button>
                                    <button id="clearFiltersBtn" class="bg-gray-500 text-white px-3 lg:px-4 py-2 rounded hover:bg-gray-600 text-sm whitespace-nowrap">Clear</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant</th>
                                    <th class="hidden md:table-cell px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="hidden sm:table-cell px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant Type</th>
                                    <th class="px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrollment Status</th>

                                    <th class="hidden sm:table-cell px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Documents Status</th>
                                    <th class="hidden lg:table-cell px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                    <th class="px-3 lg:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="applicationsTable" class="bg-white divide-y divide-gray-200">
                                <!-- Applicants will be loaded dynamically via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Applicant Modal -->
                <div id="applicantModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden p-3 lg:p-6" onclick="closeModal()">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-hidden border border-gray-200" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between p-4 lg:p-6 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg lg:text-xl font-bold text-gray-900">Applicant Details</h3>
                            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl lg:text-3xl font-bold w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors">&times;</button>
                        </div>
                        <div id="modalContent" class="p-4 lg:p-6 overflow-auto max-h-[calc(90vh-120px)]">
                            <div class="text-center text-gray-500">Loading applicant details...</div>
                        </div>
                    </div>
                </div>

                <!-- Document Viewer Modal -->
                <div id="documentModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-[9999] hidden p-3 lg:p-8" onclick="closeDocumentModal()">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[80vh] overflow-hidden border border-gray-200" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between p-4 lg:p-6 border-b border-gray-200 bg-gray-50">
                            <h3 id="documentModalTitle" class="text-lg lg:text-xl font-bold text-gray-900">Document Viewer</h3>
                            <button onclick="closeDocumentModal()" class="text-gray-500 hover:text-gray-700 text-2xl lg:text-3xl font-bold w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors">&times;</button>
                        </div>
                        <div class="p-4 lg:p-6 overflow-auto max-h-[calc(80vh-120px)]">
                            <div id="documentContent" class="flex justify-center items-center min-h-[300px]">
                            </div>
                        </div>
                    </div>
                </div>
            </section>



            <!-- Pre-Enrollment Management Section -->
            <section id="records" class="p-3 lg:p-6 hidden">
                <div class="bg-white rounded-lg shadow p-4 lg:p-6">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 space-y-4 lg:space-y-0">
                        <div>
                            <h2 class="text-xl lg:text-2xl font-bold text-gray-800">Pre-Enrollment Management</h2>
                            <p class="text-sm lg:text-base text-gray-600">Manage student pre-enrollments, approvals, and certificates</p>
                        </div>
                        <div class="hidden"></div>
                    </div>

                    <!-- Statistics Overview -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6 lg:mb-8">
                        <div class="bg-blue-50 rounded-lg p-4 lg:p-6 border border-blue-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-5 h-5 lg:w-6 lg:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xl lg:text-2xl font-bold text-blue-600">1,247</span>
                            </div>
                            <h3 class="text-base lg:text-lg font-semibold text-blue-800 mb-2">Total Students</h3>
                            <p class="text-xs lg:text-sm text-gray-600">Active student records</p>
                        </div>

                        <div class="bg-yellow-50 rounded-lg p-4 lg:p-6 border border-yellow-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-yellow-100 rounded-lg">
                                    <svg class="w-5 h-5 lg:w-6 lg:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <span class="text-xl lg:text-2xl font-bold text-yellow-600">18</span>
                            </div>
                            <h3 class="text-base lg:text-lg font-semibold text-yellow-800 mb-2">Pending Requests</h3>
                            <p class="text-xs lg:text-sm text-gray-600">Awaiting processing</p>
                        </div>

                        <div class="bg-green-50 rounded-lg p-4 lg:p-6 border border-green-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-5 h-5 lg:w-6 lg:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-xl lg:text-2xl font-bold text-green-600">156</span>
                            </div>
                            <h3 class="text-base lg:text-lg font-semibold text-green-800 mb-2">Processed Today</h3>
                            <p class="text-xs lg:text-sm text-gray-600">Requests completed</p>
                        </div>

                        <div class="bg-purple-50 rounded-lg p-4 lg:p-6 border border-purple-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-5 h-5 lg:w-6 lg:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <span class="text-xl lg:text-2xl font-bold text-purple-600">89%</span>
                            </div>
                            <h3 class="text-base lg:text-lg font-semibold text-purple-800 mb-2">Satisfaction Rate</h3>
                            <p class="text-xs lg:text-sm text-gray-600">Student satisfaction</p>
                        </div>
                    </div>

                    <!-- Search and Filter (simplified for pre-enrollments) -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                            <div class="sm:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Search Student</label>
                                <input type="text" id="studentRecordsSearch" placeholder="Name or Student No." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pre-Enrollment Status</label>
                                <select id="requestTypeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                                <select id="recordsDateFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button onclick="applyStudentRecordsFilters()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Apply Filters</button>
                            </div>
                        </div>
                    </div>

                    <!-- Pre-Enrollment Table -->
                    <div class="bg-white rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Pre-Enrollment Records</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="studentRecordsTableBody">
                                    <!-- Pre-enrollment data will be loaded dynamically -->
                                </tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Course Management Section -->
            <section id="courses" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Course Management</h2>
                            <p class="text-gray-600">Manage courses, subjects, and curriculum structure</p>
                        </div>
                        <div class="flex space-x-3">
                            <button onclick="openAddCourseModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Course
                            </button>
                            <button onclick="openAddSubjectModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                Add Subject
                            </button>
                            <button onclick="exportCurriculumReport()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export Report
                            </button>
                        </div>
                    </div>

                    <!-- Statistics Overview -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-blue-600">8</span>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Total Courses</h3>
                            <p class="text-sm text-gray-600">Active programs</p>
                        </div>

                        <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-green-600">156</span>
                            </div>
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Total Subjects</h3>
                            <p class="text-sm text-gray-600">Across all courses</p>
                        </div>

                        <div class="bg-yellow-50 rounded-lg p-6 border border-yellow-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-yellow-100 rounded-lg">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-yellow-600">3</span>
                            </div>
                            <h3 class="text-lg font-semibold text-yellow-800 mb-2">Pending Reviews</h3>
                            <p class="text-sm text-gray-600">Curriculum updates</p>
                        </div>

                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-purple-600">95%</span>
                            </div>
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Completion Rate</h3>
                            <p class="text-sm text-gray-600">Curriculum structure</p>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Search Course/Subject</label>
                                <input type="text" id="courseSearch" placeholder="Course name, code, or subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Level</label>
                                <select id="courseLevelFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Levels</option>
                                    <option value="undergraduate">Undergraduate</option>
                                    <option value="graduate">Graduate</option>
                                    <option value="postgraduate">Postgraduate</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select id="courseStatusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending Review</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button onclick="applyCourseFilters()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                    Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Course Management Table -->
                    <div class="bg-white rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Course & Subject Management</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjects</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="courseManagementTableBody">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-blue-600">BSIT</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">BS Information Technology</div>
                                                    <div class="text-sm text-gray-500">4 Years • Undergraduate</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">24 Subjects</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">144 Units</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-10</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewCourseDetails('BSIT')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            <button onclick="editCourse('BSIT')" class="text-green-600 hover:text-green-900 mr-3">Edit</button>
                                            <button onclick="manageSubjects('BSIT')" class="text-purple-600 hover:text-purple-900">Subjects</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-green-600">BSCS</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">BS Computer Science</div>
                                                    <div class="text-sm text-gray-500">4 Years • Undergraduate</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">26 Subjects</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">150 Units</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-08</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewCourseDetails('BSCS')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            <button onclick="editCourse('BSCS')" class="text-green-600 hover:text-green-900 mr-3">Edit</button>
                                            <button onclick="manageSubjects('BSCS')" class="text-purple-600 hover:text-purple-900">Subjects</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-yellow-600">BSBA</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">BS Business Administration</div>
                                                    <div class="text-sm text-gray-500">4 Years • Undergraduate</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">22 Subjects</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">138 Units</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Pending Review</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-15</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewCourseDetails('BSBA')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            <button onclick="editCourse('BSBA')" class="text-green-600 hover:text-green-900 mr-3">Edit</button>
                                            <button onclick="manageSubjects('BSBA')" class="text-purple-600 hover:text-purple-900">Subjects</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Reports Section -->
            <section id="reports" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Reports</h2>
                            <p class="text-gray-600">Generate and manage comprehensive reports</p>
                        </div>
                        <div class="flex space-x-3">
                            <button onclick="openNewReportModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                New Report
                            </button>
                            <button onclick="openReportArchiveModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-14 0h14"></path>
                                </svg>
                                Archive
                            </button>
                            <button onclick="exportAllReports()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export All
                            </button>
                        </div>
                    </div>

                    <!-- Statistics Overview -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-blue-600">156</span>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Total Reports</h3>
                            <p class="text-sm text-gray-600">Generated this month</p>
                        </div>

                        <div class="bg-green-50 rounded-lg p-6 border border-green-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-green-600">89</span>
                            </div>
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Enrollment Reports</h3>
                            <p class="text-sm text-gray-600">Most requested</p>
                        </div>

                        <div class="bg-yellow-50 rounded-lg p-6 border border-yellow-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-yellow-100 rounded-lg">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-yellow-600">12</span>
                            </div>
                            <h3 class="text-lg font-semibold text-yellow-800 mb-2">Pending Reports</h3>
                            <p class="text-sm text-gray-600">Awaiting approval</p>
                        </div>

                        <div class="bg-purple-50 rounded-lg p-6 border border-purple-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-14 0h14"></path>
                                    </svg>
                                </div>
                                <span class="text-2xl font-bold text-purple-600">45</span>
                            </div>
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Archived Reports</h3>
                            <p class="text-sm text-gray-600">Stored for reference</p>
                        </div>
                    </div>

                    <!-- Report Type Selection -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Report Type</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-white rounded-lg p-4 border border-gray-200 hover:border-blue-300 cursor-pointer transition" onclick="selectReportType('enrollment')">
                                <div class="flex items-center mb-3">
                                    <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-800">Enrollment Reports</h4>
                                </div>
                                <p class="text-sm text-gray-600">Student enrollment statistics, trends, and analysis</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 border border-gray-200 hover:border-green-300 cursor-pointer transition" onclick="selectReportType('student')">
                                <div class="flex items-center mb-3">
                                    <div class="p-2 bg-green-100 rounded-lg mr-3">
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-800">Student Reports</h4>
                                </div>
                                <p class="text-sm text-gray-600">Individual student records, performance, and demographics</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 border border-gray-200 hover:border-yellow-300 cursor-pointer transition" onclick="selectReportType('curriculum')">
                                <div class="flex items-center mb-3">
                                    <div class="p-2 bg-yellow-100 rounded-lg mr-3">
                                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-800">Subject & Curriculum</h4>
                                </div>
                                <p class="text-sm text-gray-600">Course offerings, subject analysis, and curriculum structure</p>
                            </div>

                            <div class="bg-white rounded-lg p-4 border border-gray-200 hover:border-purple-300 cursor-pointer transition" onclick="selectReportType('audit')">
                                <div class="flex items-center mb-3">
                                    <div class="p-2 bg-purple-100 rounded-lg mr-3">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-800">System Logs & Audit</h4>
                                </div>
                                <p class="text-sm text-gray-600">System activity logs, user actions, and audit trails</p>
                            </div>
                        </div>
                    </div>

                    <!-- Filters and Parameters -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Apply Filters and Parameters</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                                <select id="reportDateRange" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="quarter">This Quarter</option>
                                    <option value="year">This Year</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course/Department</label>
                                <select id="reportCourseFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Courses</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSBA">BS Business Administration</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Report Format</label>
                                <select id="reportFormat" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                    <option value="csv">CSV</option>
                                    <option value="html">HTML</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-3">
                            <button onclick="applyReportFilters()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                Apply Filters
                            </button>
                            <button onclick="previewReport()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                Preview Report
                            </button>
                            <button onclick="resetReportFilters()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Reports Table -->
                    <div class="bg-white rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Reports</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Report Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Generated By</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="reportsTableBody">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Enrollment Summary Report</div>
                                                    <div class="text-sm text-gray-500">January 2024</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">Enrollment</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">John Smith</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-15</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewReport('REP-2024-001')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            <button onclick="downloadReport('REP-2024-001')" class="text-green-600 hover:text-green-900 mr-3">Download</button>
                                            <button onclick="archiveReport('REP-2024-001')" class="text-purple-600 hover:text-purple-900">Archive</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Student Performance Report</div>
                                                    <div class="text-sm text-gray-500">Q4 2023</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Student</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Maria Garcia</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-12</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewReport('REP-2024-002')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            <button onclick="downloadReport('REP-2024-002')" class="text-green-600 hover:text-green-900 mr-3">Download</button>
                                            <button onclick="archiveReport('REP-2024-002')" class="text-purple-600 hover:text-purple-900">Archive</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Curriculum Analysis Report</div>
                                                    <div class="text-sm text-gray-500">Academic Year 2023-2024</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Curriculum</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Juan Santos</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-10</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewReport('REP-2024-003')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                            <button onclick="downloadReport('REP-2024-003')" class="text-green-600 hover:text-green-900 mr-3">Download</button>
                                            <button onclick="archiveReport('REP-2024-003')" class="text-purple-600 hover:text-purple-900">Archive</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-800">Settings</h2>
                        <p class="text-gray-600">Configure system settings and preferences</p>
                    </div>
                    
                    <div class="p-6">
                        <!-- Settings Navigation Tabs -->
                        <div class="border-b border-gray-200 mb-6">
                            <nav class="-mb-px flex space-x-8">
                                <button onclick="showSettingsTab('access')" class="settings-tab active border-blue-500 text-blue-600 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                                    Settings Access
                                </button>
                                <button onclick="showSettingsTab('messages')" class="settings-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                                    System Messages
                                </button>
                                <button onclick="showSettingsTab('backup')" class="settings-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                                    Backup & Restore
                                </button>
                            </nav>
                        </div>

                        <!-- Settings Access Tab -->
                        <div id="accessTab" class="settings-content">
                            <div class="max-w-2xl">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Settings Access Management</h3>
                                <p class="text-gray-600 mb-6">Update your settings access credentials to manage system configurations.</p>
                                
                                <form id="settingsAccessForm" class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                                        <div class="relative">
                                            <input type="password" name="currentPassword" id="currentPassword" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <button type="button" onclick="togglePasswordVisibility('currentPassword', 'currentPasswordIcon')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                                <svg id="currentPasswordIcon" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                                        <div class="relative">
                                            <input type="password" name="newPassword" id="newPassword" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <button type="button" onclick="togglePasswordVisibility('newPassword', 'newPasswordIcon')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                                <svg id="newPasswordIcon" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                                        <div class="relative">
                                            <input type="password" name="confirmPassword" id="confirmPassword" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <button type="button" onclick="togglePasswordVisibility('confirmPassword', 'confirmPasswordIcon')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                                <svg id="confirmPasswordIcon" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                            Update Settings Access
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- System Messages Tab -->
                        <div id="messagesTab" class="settings-content hidden">
                            <div class="max-w-4xl">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">System Messages & Notifications</h3>
                                <p class="text-gray-600 mb-6">Customize system messages and notification settings for students and staff.</p>
                                
                                <form id="systemMessagesForm" class="space-y-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Welcome Message</label>
                                        <div class="flex space-x-2 mb-2">
                                            <button type="button" onclick="previewSystemMessage('welcomeMessage')" class="text-sm text-blue-600 hover:text-blue-800">Preview</button>
                                        </div>
                                        <textarea name="welcomeMessage" id="welcomeMessage" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter welcome message for new students..."></textarea>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Application Status Message</label>
                                        <div class="flex space-x-2 mb-2">
                                            <button type="button" onclick="previewSystemMessage('applicationStatusMessage')" class="text-sm text-blue-600 hover:text-blue-800">Preview</button>
                                        </div>
                                        <textarea name="applicationStatusMessage" id="applicationStatusMessage" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter message for application status updates..."></textarea>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Document Verification Message</label>
                                        <div class="flex space-x-2 mb-2">
                                            <button type="button" onclick="previewSystemMessage('documentVerificationMessage')" class="text-sm text-blue-600 hover:text-blue-800">Preview</button>
                                        </div>
                                        <textarea name="documentVerificationMessage" id="documentVerificationMessage" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter message for document verification updates..."></textarea>
                                    </div>
                                    
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <h4 class="text-md font-semibold text-gray-900 mb-4">Notification Settings</h4>
                                        <div class="space-y-3">
                                            <div class="flex items-center">
                                                <input type="checkbox" name="emailNotifications" id="emailNotifications" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <label for="emailNotifications" class="ml-2 block text-sm text-gray-900">Enable Email Notifications</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input type="checkbox" name="smsNotifications" id="smsNotifications" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <label for="smsNotifications" class="ml-2 block text-sm text-gray-900">Enable SMS Notifications</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                            Update System Messages
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Backup & Restore Tab -->
                        <div id="backupTab" class="settings-content hidden">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Create Backup -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Create Backup</h3>
                                    <p class="text-gray-600 mb-6">Create system backups to protect your data.</p>
                                    
                                    <form id="backupForm" class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Backup Type</label>
                                            <select name="backupType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="full">Full System Backup</option>
                                                <option value="database">Database Only</option>
                                                <option value="files">Files Only</option>
                                            </select>
                                        </div>
                                        
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <h4 class="text-md font-semibold text-gray-900 mb-3">Backup Options</h4>
                                            <div class="space-y-3">
                                                <div class="flex items-center">
                                                    <input type="checkbox" name="includeFiles" id="includeFiles" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                    <label for="includeFiles" class="ml-2 block text-sm text-gray-900">Include Files (Uploads, Documents)</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input type="checkbox" name="includeDatabase" id="includeDatabase" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                    <label for="includeDatabase" class="ml-2 block text-sm text-gray-900">Include Database</label>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex justify-end">
                                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                                Create Backup
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Restore Backup -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Restore Backup</h3>
                                    <p class="text-gray-600 mb-6">Restore system from a previous backup file.</p>
                                    
                                    <form id="restoreForm" class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Backup File</label>
                                            <input type="file" name="restoreFile" accept=".zip,.sql,.backup" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Restore Type</label>
                                            <select name="restoreType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="full">Full System Restore</option>
                                                <option value="database">Database Only</option>
                                                <option value="files">Files Only</option>
                                            </select>
                                        </div>
                                        
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                            <div class="flex">
                                                <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                <div class="ml-3">
                                                    <h3 class="text-sm font-medium text-yellow-800">Warning</h3>
                                                    <div class="mt-2 text-sm text-yellow-700">
                                                        <p>Restoring a backup will overwrite current data. Make sure to create a backup before proceeding.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex justify-end">
                                            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                                                Restore Backup
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Backup History -->
                            <div class="mt-8">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Backup History</h3>
                                <div id="backupHistory" class="space-y-2">
                                    <!-- Backup history items will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>



    <!-- Pre-Enrollment Management Modals -->
    
    <!-- New Request Modal -->
    <div id="newRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">New Student Request</h3>
                    <button onclick="closeNewRequestModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="newRequestForm" class="space-y-6">
                    <!-- Student Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                                <input type="text" name="studentId" placeholder="Enter student ID" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Student Name</label>
                                <input type="text" name="studentName" placeholder="Enter student name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Course</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSBA">BS Business Administration</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                <input type="tel" name="contactNumber" placeholder="Enter contact number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                        </div>
                    </div>

                    <!-- Request Details -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Request Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Request Type</label>
                                <select name="requestType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Request Type</option>
                                    <option value="update">Information Update</option>
                                    <option value="certificate">Certificate Request</option>
                                    <option value="transcript">Transcript Request</option>
                                    <option value="document">Document Request</option>
                                    <option value="enrollment">Enrollment Verification</option>
                                    <option value="grades">Grade Inquiry</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Priority Level</label>
                                <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Priority</option>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Request Description</label>
                                <textarea name="description" rows="3" placeholder="Describe the request in detail" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Supporting Documents -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Supporting Documents</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Supporting Documents</label>
                                <input type="file" name="supportingDocuments" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-sm text-gray-500 mt-1">Upload any supporting documents (PDF, JPG, PNG, DOC)</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                                <textarea name="notes" rows="2" placeholder="Enter any additional notes or special instructions" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeNewRequestModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Student Modal -->
    <div id="addStudentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Add New Student</h3>
                    <button onclick="closeAddStudentModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="addStudentForm" class="space-y-6">
                    <!-- Personal Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" name="firstName" placeholder="Enter first name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" name="lastName" placeholder="Enter last name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                                <input type="text" name="middleName" placeholder="Enter middle name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                <input type="date" name="dateOfBirth" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                                <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nationality</label>
                                <input type="text" name="nationality" placeholder="Enter nationality" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Contact Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="email" placeholder="Enter email address" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                <input type="tel" name="contactNumber" placeholder="Enter contact number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Complete Address</label>
                                <textarea name="address" rows="3" placeholder="Enter complete address" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Academic Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                                <input type="text" name="studentId" placeholder="Enter student ID" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                <select name="course" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Course</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSBA">BS Business Administration</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                <select name="yearLevel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Year Level</option>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Enrollment Date</label>
                                <input type="date" name="enrollmentDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Emergency Contact</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Name</label>
                                <input type="text" name="emergencyContactName" placeholder="Enter emergency contact name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Number</label>
                                <input type="tel" name="emergencyContactNumber" placeholder="Enter emergency contact number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Relationship</label>
                                <input type="text" name="emergencyContactRelationship" placeholder="Enter relationship" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact Address</label>
                                <input type="text" name="emergencyContactAddress" placeholder="Enter emergency contact address" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeAddStudentModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Student Record Details Modal -->
    <div id="studentRecordDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Student Record Details</h3>
                    <button onclick="closeStudentRecordDetailsModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="studentRecordDetailsContent" class="space-y-6">
                    <!-- Content will be populated dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Process Request Modal -->
    <div id="processRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Process Student Request</h3>
                    <button onclick="closeProcessRequestModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="processRequestForm" class="space-y-6">
                    <!-- Request Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Request Information</h4>
                        <div id="requestInfoContent">
                            <!-- Content will be populated dynamically -->
                        </div>
                    </div>

                    <!-- Processing Actions -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Processing Actions</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Action Taken</label>
                                <select name="actionTaken" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Action</option>
                                    <option value="information_updated">Information Updated</option>
                                    <option value="certificate_issued">Certificate Issued</option>
                                    <option value="transcript_issued">Transcript Issued</option>
                                    <option value="document_provided">Document Provided</option>
                                    <option value="verification_completed">Verification Completed</option>
                                    <option value="rejected">Request Rejected</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Processing Notes</label>
                                <textarea name="processingNotes" rows="3" placeholder="Enter processing notes and details" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Processed Documents</label>
                                <input type="file" name="processedDocuments" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-sm text-gray-500 mt-1">Upload processed documents or certificates</p>
                            </div>
                        </div>
                    </div>

                    <!-- Response to Student -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Response to Student</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Response Message</label>
                                <textarea name="responseMessage" rows="3" placeholder="Enter response message to student" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center">
                                    <input type="checkbox" name="notifyStudent" id="notifyStudent" class="mr-2">
                                    <label for="notifyStudent" class="text-sm text-gray-700">Notify student via email/SMS</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="printCopy" id="printCopy" class="mr-2">
                                    <label for="printCopy" class="text-sm text-gray-700">Print copy for student</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeProcessRequestModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Complete Processing
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Course Management Modals -->
    
    <!-- Add Course Modal -->
    <div id="addCourseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Add New Course</h3>
                    <button onclick="closeAddCourseModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="addCourseForm" class="space-y-6">
                    <!-- Course Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                                <input type="text" name="courseCode" placeholder="e.g., BSIT, BSCS" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                                <input type="text" name="courseName" placeholder="e.g., Bachelor of Science in Information Technology" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Level</label>
                                <select name="courseLevel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Level</option>
                                    <option value="undergraduate">Undergraduate</option>
                                    <option value="graduate">Graduate</option>
                                    <option value="postgraduate">Postgraduate</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (Years)</label>
                                <input type="number" name="duration" min="1" max="6" placeholder="e.g., 4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Units</label>
                                <input type="number" name="totalUnits" min="1" placeholder="e.g., 144" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending Review</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Course Description -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Description</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                                <textarea name="description" rows="4" placeholder="Enter detailed course description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Career Opportunities</label>
                                <textarea name="careerOpportunities" rows="3" placeholder="Enter career opportunities for graduates" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Department Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Department Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Department</option>
                                    <option value="computer_science">Computer Science</option>
                                    <option value="information_technology">Information Technology</option>
                                    <option value="business_administration">Business Administration</option>
                                    <option value="engineering">Engineering</option>
                                    <option value="arts_sciences">Arts and Sciences</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Program Chair</label>
                                <input type="text" name="programChair" placeholder="Enter program chair name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeAddCourseModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Add Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Subject Modal -->
    <div id="addSubjectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Add New Subject</h3>
                    <button onclick="closeAddSubjectModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="addSubjectForm" class="space-y-6">
                    <!-- Subject Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Subject Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject Code</label>
                                <input type="text" name="subjectCode" placeholder="e.g., CS101, IT201" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject Title</label>
                                <input type="text" name="subjectTitle" placeholder="e.g., Introduction to Programming" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Units</label>
                                <input type="number" name="units" min="1" max="6" step="0.5" placeholder="e.g., 3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject Type</label>
                                <select name="subjectType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Type</option>
                                    <option value="lecture">Lecture</option>
                                    <option value="laboratory">Laboratory</option>
                                    <option value="lecture_laboratory">Lecture & Laboratory</option>
                                    <option value="thesis">Thesis</option>
                                    <option value="practicum">Practicum</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prerequisites</label>
                                <input type="text" name="prerequisites" placeholder="e.g., CS101, IT201 (comma separated)" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                <select name="yearLevel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Year Level</option>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Subject Details -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Subject Details</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject Description</label>
                                <textarea name="description" rows="3" placeholder="Enter subject description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Lecture Hours</label>
                                    <input type="number" name="lectureHours" min="0" placeholder="e.g., 2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Laboratory Hours</label>
                                    <input type="number" name="laboratoryHours" min="0" placeholder="e.g., 3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Assignment -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Assignment</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Assign to Course(s)</label>
                                <div class="space-y-2">
                                    <div class="flex items-center">
                                        <input type="checkbox" name="courses[]" value="BSIT" id="course_bsit" class="mr-2">
                                        <label for="course_bsit" class="text-sm text-gray-700">BS Information Technology</label>
                                    </div>
                                    <div class="flex items-center">
                                        <input type="checkbox" name="courses[]" value="BSCS" id="course_bscs" class="mr-2">
                                        <label for="course_bscs" class="text-sm text-gray-700">BS Computer Science</label>
                                    </div>
                                    <div class="flex items-center">
                                        <input type="checkbox" name="courses[]" value="BSBA" id="course_bsba" class="mr-2">
                                        <label for="course_bsba" class="text-sm text-gray-700">BS Business Administration</label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                                <select name="semester" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Semester</option>
                                    <option value="1st Semester">1st Semester</option>
                                    <option value="2nd Semester">2nd Semester</option>
                                    <option value="Summer">Summer</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeAddSubjectModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Add Subject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Course Details Modal -->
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
                
                <div id="courseDetailsContent" class="space-y-6">
                    <!-- Content will be populated dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Manage Subjects Modal -->
    <div id="manageSubjectsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Manage Subjects</h3>
                    <button onclick="closeManageSubjectsModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="manageSubjectsContent" class="space-y-6">
                    <!-- Content will be populated dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div id="editCourseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Edit Course</h3>
                    <button onclick="closeEditCourseModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="editCourseForm" class="space-y-6">
                    <!-- Course Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                                <input type="text" name="courseCode" id="editCourseCode" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                                <input type="text" name="courseName" id="editCourseName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Level</label>
                                <select name="courseLevel" id="editCourseLevel" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Level</option>
                                    <option value="undergraduate">Undergraduate</option>
                                    <option value="graduate">Graduate</option>
                                    <option value="postgraduate">Postgraduate</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (Years)</label>
                                <input type="number" name="duration" id="editDuration" min="1" max="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Units</label>
                                <input type="number" name="totalUnits" id="editTotalUnits" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" id="editStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending Review</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Course Description -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Course Description</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course Description</label>
                                <textarea name="description" id="editDescription" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Career Opportunities</label>
                                <textarea name="careerOpportunities" id="editCareerOpportunities" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeEditCourseModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Update Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reports Modals -->
    
    <!-- New Report Modal -->
    <div id="newReportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Generate New Report</h3>
                    <button onclick="closeNewReportModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form id="newReportForm" class="space-y-6">
                    <!-- Report Information -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Report Name</label>
                                <input type="text" name="reportName" placeholder="Enter report name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                                <select name="reportType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Report Type</option>
                                    <option value="enrollment">Enrollment Reports</option>
                                    <option value="student">Student Reports</option>
                                    <option value="curriculum">Subject & Curriculum Reports</option>
                                    <option value="audit">System Logs & Audit Reports</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                                <select name="dateRange" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Date Range</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="quarter">This Quarter</option>
                                    <option value="year">This Year</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Report Format</label>
                                <select name="reportFormat" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select Format</option>
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                    <option value="csv">CSV</option>
                                    <option value="html">HTML</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Report Parameters -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Parameters</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course/Department</label>
                                <select name="courseFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Courses</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSCS">BS Computer Science</option>
                                    <option value="BSBA">BS Business Administration</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                                <select name="yearLevelFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Year Levels</option>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Filter</label>
                                <select name="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Include Charts</label>
                                <select name="includeCharts" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Report Description -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Description</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea name="description" rows="3" placeholder="Enter report description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                                <textarea name="notes" rows="2" placeholder="Enter any additional notes" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeNewReportModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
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

    <!-- Report Preview Modal -->
    <div id="reportPreviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Report Preview</h3>
                    <button onclick="closeReportPreviewModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="reportPreviewContent" class="space-y-6">
                    <!-- Content will be populated dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Report Archive Modal -->
    <div id="reportArchiveModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Report Archive</h3>
                    <button onclick="closeReportArchiveModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="reportArchiveContent" class="space-y-6">
                    <!-- Content will be populated dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- View Report Modal -->
    <div id="viewReportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">View Report</h3>
                    <button onclick="closeViewReportModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div id="viewReportContent" class="space-y-6">
                    <!-- Content will be populated dynamically -->
                </div>
            </div>
        </div>
    </div>


    <script src="../staff_handler/student_records_handlers.js"></script>
    <script src="../staff_handler/course_management_handlers.js"></script>
    <script src="../staff_handler/reports_handlers.js"></script>
    <script src="../staff_handler/settings_handlers.js"></script>
</body>
<script>
// Function to show/hide sections
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        section.classList.add('hidden');
    });
    
    // Show the selected section
    const selectedSection = document.getElementById(sectionId);
    if (selectedSection) {
        selectedSection.classList.remove('hidden');
    }
    
    // Update page title
    const pageTitle = document.getElementById('page-title');
    if (pageTitle) {
        const titles = {
            'dashboard': 'Dashboard',
            'applications': 'Applicants',
            'records': 'Pre-Enrollment Management',
            'courses': 'Course Management',
            'reports': 'Reports',
            'settings': 'Settings'
        };
        pageTitle.textContent = titles[sectionId] || 'Dashboard';
    }
    
    // Update active nav item
    const navItems = document.querySelectorAll('nav a');
    navItems.forEach(item => {
        item.classList.remove('bg-blue-800', 'text-white');
        item.classList.add('hover:bg-blue-800', 'text-blue-100');
    });
    
    const activeItem = document.querySelector(`nav a[href="#${sectionId}"]`);
    if (activeItem) {
        activeItem.classList.add('bg-blue-800', 'text-white');
        activeItem.classList.remove('hover:bg-blue-800', 'text-blue-100');
    }
}

// Logout function
function logout() {
    Swal.fire({
        title: 'Logout',
        text: 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, logout!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../Pages/portal_login.php';
        }
    });
}

// Settings Tab Management
function showSettingsTab(tabName) {
    // Hide all settings content
    document.querySelectorAll('.settings-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show selected tab content
    const selectedTab = document.getElementById(tabName + 'Tab');
    if (selectedTab) {
        selectedTab.classList.remove('hidden');
    }
    
    // Update tab styles
    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.classList.remove('active', 'border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
    });
    
    // Update active tab
    const activeTab = event.target;
    activeTab.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
    activeTab.classList.add('active', 'border-blue-500', 'text-blue-600');
}

// Initialize dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    // Show dashboard by default
    showSection('dashboard');
    
    // Initialize mobile sidebar functionality
    initializeMobileSidebar();
    
    // Initialize student records functionality
    initializeStudentRecords();
    
    // Initialize course management functionality
    initializeCourseManagement();
    
    // Initialize reports functionality
    initializeReports();
    
    // Initialize settings functionality
    initializeSettings();
    
    // Add click handlers for quick action buttons
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            // Add your button functionality here
            console.log('Button clicked:', this.textContent.trim());
        });
    });
    
    // Initialize applications functionality
    initializeApplications();
    
    // Load applications on page load
    loadApplications();
});

// Mobile sidebar functionality
function initializeMobileSidebar() {
    const openSidebarBtn = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (openSidebarBtn) {
        openSidebarBtn.addEventListener('click', function() {
            openSidebar();
        });
    }
    
    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', function() {
            closeSidebar();
        });
    }
    
    // Close sidebar when clicking on navigation links on mobile
    const navLinks = document.querySelectorAll('#sidebar nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 1024) { // lg breakpoint
                closeSidebar();
            }
        });
    });
}

function openSidebar() {
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebar) {
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.classList.remove('hidden');
    }
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebar) {
        sidebar.classList.remove('translate-x-0');
        sidebar.classList.add('-translate-x-full');
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.classList.add('hidden');
    }
    
    // Restore body scroll
    document.body.style.overflow = '';
}

// Applications Management Functions
function initializeApplications() {
    // Check document verification status for all approve buttons on page load
    checkAllDocumentVerification();
    
    // Add event listeners for search and filter
    const searchBtn = document.getElementById('searchBtn');
    const searchInput = document.getElementById('searchInput');
    const enrollmentStatusFilter = document.getElementById('enrollmentStatusFilter');
    const tuitionStatusFilter = document.getElementById('tuitionStatusFilter');
    const documentsStatusFilter = document.getElementById('documentsStatusFilter');
    const applicantTypeFilter = document.getElementById('applicantTypeFilter');
    const clearFiltersBtn = document.getElementById('clearFiltersBtn');
    
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            loadApplications();
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                loadApplications();
            }
        });
    }
    
    if (enrollmentStatusFilter) {
        enrollmentStatusFilter.addEventListener('change', function() {
            loadApplications();
        });
    }
    
    if (tuitionStatusFilter) {
        tuitionStatusFilter.addEventListener('change', function() {
            loadApplications();
        });
    }
    
    if (documentsStatusFilter) {
        documentsStatusFilter.addEventListener('change', function() {
            loadApplications();
        });
    }
    
    if (applicantTypeFilter) {
        applicantTypeFilter.addEventListener('change', function() {
            loadApplications();
        });
    }
    
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            clearFilters();
        });
    }
}

// Function to load applications with filters
function loadApplications() {
    const searchTerm = document.getElementById('searchInput').value;
    const enrollmentStatus = document.getElementById('enrollmentStatusFilter').value;
    const documentsStatus = document.getElementById('documentsStatusFilter').value;
    const applicantType = document.getElementById('applicantTypeFilter').value;
    
    // Show loading
    Swal.fire({
        title: 'Loading Applicants...',
        text: 'Please wait while we fetch the applicants.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Build query parameters
    const params = new URLSearchParams();
    if (searchTerm) params.append('search', searchTerm);
    if (enrollmentStatus !== 'all') params.append('enrollment_status', enrollmentStatus);

    if (documentsStatus !== 'all') params.append('documents_status', documentsStatus);
    if (applicantType !== 'all') params.append('applicant_type', applicantType);
    
    fetch(`../staff_handler/get_applications.php?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                updateApplicationsTable(data.applications);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to load applicants'
                });
            }
        })
        .catch(error => {
            Swal.close();
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Connection Error',
                text: 'Failed to connect to server'
            });
        });
}

// Function to update applications table
function updateApplicationsTable(applications) {
    const tableBody = document.getElementById('applicationsTable');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    
    applications.forEach(app => {
        const row = document.createElement('tr');
        
        // Determine status classes
        const enrollmentStatusClass = app.enrollment_status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   (app.enrollment_status === 'Approved' ? 'bg-green-100 text-green-800' : 
                                   'bg-red-100 text-red-800');
        

        
        const documentsStatusClass = app.documents_status === 'Complete' ? 'bg-green-100 text-green-800' : 
                                   (app.documents_status === 'Partially Complete' ? 'bg-yellow-100 text-yellow-800' : 
                                   'bg-red-100 text-red-800');
        
        // Determine applicant type class
        const applicantType = app.applicant_type || 'Freshman';
        let applicantTypeClass = 'bg-blue-100 text-blue-800'; // Default for Freshman
        
        switch (applicantType.toLowerCase()) {
            case 'transferee':
                applicantTypeClass = 'bg-purple-100 text-purple-800';
                break;
            case 'returnee':
                applicantTypeClass = 'bg-orange-100 text-orange-800';
                break;
            default: // Freshman
                applicantTypeClass = 'bg-blue-100 text-blue-800';
                break;
        }
        
        // Check if approve button should be disabled
        const canApprove = app.enrollment_status === 'Pending' && 
                          app.documents_status === 'Complete';
        
        const approveDisabled = canApprove ? '' : 'disabled';
        const approveClass = canApprove ? 'text-green-600 hover:text-green-900' : 'text-gray-400 cursor-not-allowed opacity-50';
        
        row.innerHTML = `
            <td class="px-3 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900">${app.id}</td>
            <td class="px-3 lg:px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-sm font-bold text-blue-600">${app.first_name.charAt(0).toUpperCase()}${app.last_name.charAt(0).toUpperCase()}</span>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900">${app.first_name} ${app.last_name}</div>
                        <div class="text-sm text-gray-500 md:hidden">${app.email}</div>
                    </div>
                </div>
            </td>
            <td class="hidden md:table-cell px-3 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900">${app.email}</td>
            <td class="hidden sm:table-cell px-3 lg:px-6 py-4 whitespace-nowrap">
                <span class="${applicantTypeClass} px-2 py-1 rounded-full text-xs font-semibold">${applicantType}</span>
            </td>
            <td class="px-3 lg:px-6 py-4 whitespace-nowrap">
                <span class="${enrollmentStatusClass} px-2 py-1 rounded-full text-xs font-semibold">${app.enrollment_status}</span>
            </td>

            <td class="hidden sm:table-cell px-3 lg:px-6 py-4 whitespace-nowrap">
                <span class="${documentsStatusClass} px-2 py-1 rounded-full text-xs font-semibold">${app.documents_status}</span>
            </td>
            <td class="hidden lg:table-cell px-3 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-500">${app.created_at}</td>
            <td class="px-3 lg:px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex flex-col sm:flex-row space-y-1 sm:space-y-0 sm:space-x-2">
                    <button class="text-blue-600 hover:text-blue-900 text-xs sm:text-sm" onclick="viewApplicant(${app.user_id})">View</button>
                    ${app.enrollment_status === 'Pending' ? 
                        `<button class="${approveClass} text-xs sm:text-sm approve-btn" data-user-id="${app.user_id}" data-can-approve="${canApprove}" onclick="checkAndApprove(${app.user_id})" ${approveDisabled}>Approve</button>
                         <button class="text-red-600 hover:text-red-900 text-xs sm:text-sm" onclick="rejectApplicant(${app.user_id})">Reject</button>` : 
                        ''
                    }
                </div>
            </td>
        `;
        
        tableBody.appendChild(row);
    });
}

// Function to clear all filters
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('enrollmentStatusFilter').value = 'all';

    document.getElementById('documentsStatusFilter').value = 'all';
    document.getElementById('applicantTypeFilter').value = 'all';
    loadApplications();
}

// Function to update approve button state based on current requirements
function updateApproveButtonState(userId) {
    const approveBtn = document.querySelector(`button[data-user-id="${userId}"].approve-btn`);
    if (!approveBtn) return;
    
    // Instead of relying on DOM state, make an API call to check actual verification status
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
                approveBtn.disabled = false;
                approveBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                approveBtn.classList.add('hover:text-green-900');
                approveBtn.setAttribute('data-can-approve', 'true');
                approveBtn.title = '';
            } else {
                approveBtn.disabled = true;
                approveBtn.classList.add('opacity-50', 'cursor-not-allowed');
                approveBtn.classList.remove('hover:text-green-900');
                approveBtn.setAttribute('data-can-approve', 'false');
                approveBtn.title = `Cannot approve: ${data.reason || 'Requirements not met'}`;
            }
        }
    })
    .catch(error => {
        console.error('Error checking document verification:', error);
        // Fallback to disabled state if API call fails
        approveBtn.disabled = true;
        approveBtn.classList.add('opacity-50', 'cursor-not-allowed');
        approveBtn.classList.remove('hover:text-green-900');
        approveBtn.setAttribute('data-can-approve', 'false');
        approveBtn.title = 'Error checking verification status';
    });
}

// Function to update table row status in real-time
function updateTableRowStatus(userId, documentsStatus) {
    const row = document.querySelector(`button[data-user-id="${userId}"].approve-btn`).closest('tr');
    if (!row) return;
    
    // Update documents status
    const documentsStatusCell = row.querySelector('td:nth-child(6) span'); // Documents status column (shifted by 1)
    if (documentsStatusCell) {
        documentsStatusCell.textContent = documentsStatus;
        if (documentsStatus === 'Complete') {
            documentsStatusCell.className = 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold';
        } else if (documentsStatus === 'Partially Complete') {
            documentsStatusCell.className = 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold';
        } else {
            documentsStatusCell.className = 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold';
        }
    }
    
    // Update approve button state by calling the API to check actual verification status
    updateApproveButtonState(userId);
}

function checkAndApprove(userId) {
    // Get the approve button element to check its data attributes
    const approveBtn = document.querySelector(`button[data-user-id="${userId}"].approve-btn`);
    const canApprove = approveBtn ? approveBtn.getAttribute('data-can-approve') === 'true' : false;
    
    // If button is disabled, don't proceed (shouldn't be clickable anyway)
    if (!canApprove) {
        return;
    }
    
    Swal.fire({
        title: 'Approve Application',
        text: 'Are you sure you want to approve this application?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, approve it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Approving...',
                text: 'Please wait while we process the approval.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch('../handlers/update_applicant_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, status: 'approved' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Application has been approved successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Reload the page to update the table
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Failed to approve application.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to approve application. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

function updateStatus(userId, status) {
    const actionText = status === 'rejected' ? 'reject' : 'update';
    const confirmText = status === 'rejected' ? 'Are you sure you want to reject this application?' : 'Are you sure you want to update this application?';
    
    Swal.fire({
        title: `${status.charAt(0).toUpperCase() + status.slice(1)} Application`,
        text: confirmText,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: status === 'rejected' ? '#EF4444' : '#3B82F6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: `Yes, ${actionText} it!`,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: `${status.charAt(0).toUpperCase() + status.slice(1)}ing...`,
                text: `Please wait while we ${actionText} the application.`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch('../handlers/update_applicant_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: `Application has been ${status} successfully.`,
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Reload the page to update the table
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || `Failed to ${actionText} application.`,
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: `Failed to ${actionText} application. Please try again.`,
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Function to reject an applicant
function rejectApplicant(userId) {
    Swal.fire({
        title: 'Reject Application',
        text: 'Please provide a reason for rejection:',
        input: 'textarea',
        inputPlaceholder: 'Enter rejection reason... (e.g., missing requirements)',
        inputAttributes: { 'aria-label': 'Rejection reason' },
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Reject Application',
        cancelButtonText: 'Cancel',
        inputValidator: (value) => {
            if (!value) return 'A rejection reason is required.';
        }
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            title: 'Rejecting...',
            text: 'Please wait while we process the rejection.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        fetch('../handlers/update_applicant_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user_id: userId, status: 'rejected', reason: result.value })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: 'Rejected',
                    text: 'The application has been rejected and the applicant has been notified.',
                    icon: 'success',
                    confirmButtonColor: '#10B981'
                }).then(() => location.reload());
            } else {
                Swal.fire({ title: 'Error', text: data.message || 'Failed to reject application.', icon: 'error', confirmButtonColor: '#EF4444' });
            }
        })
        .catch(() => Swal.fire({ title: 'Error', text: 'Failed to reject application. Please try again.', icon: 'error', confirmButtonColor: '#EF4444' }));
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
                        button.setAttribute('data-can-approve', 'true');
                        button.title = '';
                    } else {
                        button.disabled = true;
                        button.classList.add('opacity-50', 'cursor-not-allowed');
                        button.classList.remove('hover:text-green-900');
                        button.setAttribute('data-can-approve', 'false');
                        button.title = `Cannot approve: ${data.reason || 'Requirements not met'}`;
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
    content.innerHTML = '<img src="../uploads/documents/' + filePath + '" alt="' + documentName + '" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl border border-gray-200">';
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

            const formData = new FormData();
            formData.append('document_id', docId);
            formData.append('action', 'verify_document');
            
            fetch('../handlers/manual_document_verification.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the UI immediately without reloading
                    // Find the document card by document ID and update it
                    const documentCard = document.querySelector(`[data-document-id="${docId}"]`);
                    
                    if (documentCard) {
                        const statusBadge = documentCard.querySelector('.status-badge');
                        const actionButtons = documentCard.querySelector('.action-buttons');
                        
                        if (statusBadge) {
                            statusBadge.textContent = '✓ Verified';
                            statusBadge.className = 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
                        }
                        
                        if (actionButtons) {
                            actionButtons.innerHTML = '<span class="text-green-600 text-xs font-semibold">✓ Verified</span>';
                        }
                    }
                    
                    Swal.fire({
                        title: 'Success!',
                        text: 'Document has been verified successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Update approve button state after document verification
                        const modalContent = document.getElementById('modalContent');
                        if (modalContent) {
                            const userElement = modalContent.querySelector('[data-user-id]');
                            if (userElement) {
                                const userId = userElement.getAttribute('data-user-id');
                                updateApproveButtonState(userId);
                            }
                        }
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

            const formData = new FormData();
            formData.append('document_id', docId);
            formData.append('action', 'reject_document');
            formData.append('remarks', result.value);
            
            fetch('../handlers/manual_document_verification.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the UI immediately without reloading
                    // Find the document card by document ID and update it
                    const documentCard = document.querySelector(`[data-document-id="${docId}"]`);
                    if (documentCard) {
                        const statusBadge = documentCard.querySelector('.status-badge');
                        const actionButtons = documentCard.querySelector('.action-buttons');
                        
                        if (statusBadge) {
                            statusBadge.textContent = '✗ Rejected';
                            statusBadge.className = 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
                        }
                        
                        if (actionButtons) {
                            actionButtons.innerHTML = '<span class="text-red-600 text-xs font-semibold">✗ Rejected</span>';
                        }
                    }
                    
                    Swal.fire({
                        title: 'Document Rejected!',
                        text: 'The document has been rejected successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Update approve button state after document rejection
                        const modalContent = document.getElementById('modalContent');
                        if (modalContent) {
                            const userElement = modalContent.querySelector('[data-user-id]');
                            if (userElement) {
                                const userId = userElement.getAttribute('data-user-id');
                                updateApproveButtonState(userId);
                            }
                        }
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
    // Find the document card by docId (for the new manual verification system)
    const documentCard = document.querySelector(`[data-document-id="${docId}"]`);
    if (documentCard) {
        // Update status badge
        const statusBadge = documentCard.querySelector('.status-badge');
        if (statusBadge) {
            if (status === 'verified') {
                statusBadge.textContent = '✓ Verified';
                statusBadge.className = 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
            } else if (status === 'rejected') {
                statusBadge.textContent = '✗ Rejected';
                statusBadge.className = 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
            }
        }

        // Update action buttons
        const actionButtons = documentCard.querySelector('.action-buttons');
        if (actionButtons) {
            if (status === 'verified') {
                // Replace buttons with verified status
                actionButtons.innerHTML = '<span class="text-green-600 text-xs font-semibold">✓ Verified</span>';
            } else if (status === 'rejected') {
                // Replace buttons with rejected status
                actionButtons.innerHTML = '<span class="text-red-600 text-xs font-semibold">✗ Rejected</span>';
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
                    approveButton.setAttribute('data-can-approve', 'true');
                    approveButton.title = '';
                } else {
                    approveButton.disabled = true;
                    approveButton.classList.add('opacity-50', 'cursor-not-allowed');
                    approveButton.classList.remove('hover:text-green-900');
                    approveButton.setAttribute('data-can-approve', 'false');
                    approveButton.title = `Cannot approve: ${data.reason || 'Requirements not met'}`;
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

// Function to mark document as submitted (for walk-in enrollees)
function markDocumentSubmitted(applicantId, documentTypeId) {
    Swal.fire({
        title: 'Mark Document as Submitted',
        text: 'Are you sure you want to mark this document as submitted?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3B82F6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, mark as submitted',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Processing...',
                text: 'Please wait while we update the document status.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData();
            formData.append('applicant_id', applicantId);
            formData.append('document_type_id', documentTypeId);
            formData.append('action', 'mark_submitted');

            fetch('../handlers/manual_document_verification.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Document has been marked as submitted.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Reload the applicant details to get the new document ID
                        const modalContent = document.getElementById('modalContent');
                        if (modalContent) {
                            const userElement = modalContent.querySelector('[data-user-id]');
                            if (userElement) {
                                const userId = userElement.getAttribute('data-user-id');
                                viewApplicant(userId);
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Failed to mark document as submitted.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Connection Error',
                    text: 'Unable to mark document as submitted. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Function to update document card status immediately (for manual verification)
function updateDocumentCardStatus(applicantId, documentTypeId, status) {
    // Find the document card by applicant ID and document type ID
    const documentCard = document.querySelector(`[data-applicant-id="${applicantId}"][data-document-type="${documentTypeId}"]`);
    if (documentCard) {
        // Update status badge
        const statusBadge = documentCard.querySelector('.status-badge');
        if (statusBadge) {
            if (status === 'submitted') {
                statusBadge.textContent = '📄 Submitted';
                statusBadge.className = 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
            } else if (status === 'verified') {
                statusBadge.textContent = '✓ Verified';
                statusBadge.className = 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
            } else if (status === 'rejected') {
                statusBadge.textContent = '✗ Rejected';
                statusBadge.className = 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold status-badge';
            }
        }

        // Update action buttons
        const actionButtons = documentCard.querySelector('.action-buttons');
        if (actionButtons) {
            if (status === 'submitted') {
                // Get the document ID from the card's data attribute
                const documentId = documentCard.getAttribute('data-document-id');
                if (documentId && documentId !== '') {
                    // Show verify and reject buttons
                    actionButtons.innerHTML = `
                        <button class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-semibold hover:bg-green-200 transition" onclick="verifyDocument(${documentId})">Verify</button>
                    `;
                } else {
                    // Document not yet submitted, show mark submitted button
                    const applicantId = documentCard.getAttribute('data-applicant-id');
                    const documentTypeId = documentCard.getAttribute('data-document-type');
                    actionButtons.innerHTML = `
                        <button class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-xs font-semibold hover:bg-blue-200 transition" onclick="markDocumentSubmitted(${applicantId}, ${documentTypeId})">Mark Submitted</button>
                    `;
                }
            } else if (status === 'verified') {
                // Show verified status
                actionButtons.innerHTML = '<span class="text-green-600 text-xs font-semibold">✓ Verified</span>';
            } else if (status === 'rejected') {
                // Show rejected status
                actionButtons.innerHTML = '<span class="text-red-600 text-xs font-semibold">✗ Rejected</span>';
            }
        }
    }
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

// Pre-Enrollment Management Functions
function loadStudentRecords() {
    const searchTerm = document.getElementById('studentRecordsSearch')?.value || '';
    const statusFilter = document.getElementById('requestTypeFilter')?.value || 'all';
    
    // Show loading
    Swal.fire({
        title: 'Loading Pre-Enrollments...',
        text: 'Please wait while we fetch the pre-enrollment data.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Build query parameters
    const params = new URLSearchParams();
    if (searchTerm) params.append('search', searchTerm);
    if (statusFilter !== 'all') params.append('status', statusFilter);
    
    fetch(`../staff_handler/get_pre_enrolled_students.php?${params.toString()}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            Swal.close();
            console.log('Received data:', data); // Debug logging
            if (data.success && data.data) {
                updateStudentRecordsTable(data.data);
            } else {
                console.error('Data structure error:', data);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to load pre-enrollments'
                });
            }
        })
        .catch(error => {
            Swal.close();
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Connection Error',
                text: 'Failed to connect to server: ' + error.message
            });
        });
}

function updateStudentRecordsTable(preEnrollments) {
    const tableBody = document.getElementById('studentRecordsTableBody');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    
    if (!preEnrollments || preEnrollments.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center py-6 text-gray-500">No pre-enrollments found.</td></tr>';
        return;
    }
    
    preEnrollments.forEach(enrollment => {
        const row = document.createElement('tr');
        
        // Create full name from components
        const fullName = `${enrollment.first_name} ${enrollment.middle_name || ''} ${enrollment.last_name} ${enrollment.suffix || ''}`.trim();
        const initials = `${enrollment.first_name?.charAt(0) || ''}${enrollment.last_name?.charAt(0) || ''}`.toUpperCase();
        
        // Determine avatar color based on status
        let avatarColor = 'bg-blue-100 text-blue-600';
        let statusClass = 'bg-yellow-100 text-yellow-800';
        
        if (enrollment.status === 'approved') {
            avatarColor = 'bg-green-100 text-green-600';
            statusClass = 'bg-green-100 text-green-800';
        } else if (enrollment.status === 'rejected') {
            avatarColor = 'bg-red-100 text-red-600';
            statusClass = 'bg-red-100 text-red-800';
        } else if (enrollment.status === 'pending') {
            avatarColor = 'bg-yellow-100 text-yellow-600';
            statusClass = 'bg-yellow-100 text-yellow-800';
        }
        
        // Build action buttons based on status
        let actionButtons = '';
        if (enrollment.status === 'pending') {
            actionButtons = `
                <button onclick="approvePreEnrollment(${enrollment.certificate_id})" class="text-green-600 hover:text-green-900 mr-3">Approve</button>
                <button onclick="rejectPreEnrollment(${enrollment.certificate_id})" class="text-red-600 hover:text-red-900 mr-3">Reject</button>
                <button onclick="viewPreEnrollment(${enrollment.certificate_id})" class="text-blue-600 hover:text-blue-900">View</button>
            `;
        } else {
            actionButtons = `
                <button onclick="viewPreEnrollment(${enrollment.certificate_id})" class="text-blue-600 hover:text-blue-900">View</button>
            `;
        }
        
        // Create details string
        const details = `${enrollment.section_code} - ${enrollment.course_code} (${enrollment.total_units} units)`;
        
        // Format date
        const enrollmentDate = new Date(enrollment.created_at).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full ${avatarColor} flex items-center justify-center">
                            <span class="text-sm font-medium">${initials}</span>
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">${fullName}</div>
                        <div class="text-sm text-gray-500">${enrollment.student_number}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">Pre-Enrollment</span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-900">${details}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${enrollment.status.charAt(0).toUpperCase() + enrollment.status.slice(1)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${enrollmentDate}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                ${actionButtons}
            </td>
        `;
        
        tableBody.appendChild(row);
    });
}

function approvePreEnrollment(certificateId) {
    Swal.fire({
        title: 'Approve Pre-Enrollment',
        text: 'Are you sure you want to approve this pre-enrollment?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, approve it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            updatePreEnrollmentStatus(certificateId, 'approved');
        }
    });
}

function rejectPreEnrollment(certificateId) {
    Swal.fire({
        title: 'Reject Pre-Enrollment',
        text: 'Are you sure you want to reject this pre-enrollment?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, reject it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            updatePreEnrollmentStatus(certificateId, 'rejected');
        }
    });
}

function updatePreEnrollmentStatus(certificateId, status) {
    // Show loading
    Swal.fire({
        title: `${status === 'approved' ? 'Approving' : 'Rejecting'}...`,
        text: 'Please wait while we process your request.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    fetch('../staff_handler/update_pre_enrollment_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            certificate_id: certificateId, 
            status: status 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Success!',
                text: data.message,
                icon: 'success',
                confirmButtonColor: '#10B981'
            }).then(() => {
                // Reload the student records table
                loadStudentRecords();
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message || 'Failed to update pre-enrollment status.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Connection Error',
            text: 'Failed to update pre-enrollment status. Please try again.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    });
}

function viewPreEnrollment(certificateId) {
    Swal.fire({
        title: 'Loading Certificate...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    fetch(`../staff_handler/get_certificate_preview.php?certificate_id=${certificateId}`)
        .then(res => res.json())
        .then(data => {
            Swal.close();
            if (!data.success) {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to load certificate' });
                return;
            }

            const cert = data.certificate;
            const subjects = data.subjects || [];

            const certificateData = {
                institution: { name: 'NATIONAL COLLEGE OF SCIENCE AND TECHNOLOGY', address: 'Amafel Building, Aguinaldo Highway, Dasmarinas, Cavite 4114', website: 'www.ncst.edu.ph' },
                student: { student_number: cert.student_number, family_name: cert.last_name || '', given_name: cert.first_name || '', middle_name: cert.middle_name || '', address: cert.address || 'N/A', contact_no: cert.cellphone || 'N/A', gender: cert.gender || 'N/A' },
                academic: { course_code: cert.course_code, grade_level: cert.year_level, semester: cert.semester, school_year: cert.academic_year },
                enrollment: { enrollment_id: cert.id, section_code: cert.section_code, total_units: cert.total_units, enrollment_date: cert.enrollment_date, status: cert.status },
                subjects: subjects,
                fees: { 
                    tuition_fee: Number(cert.tuition_fee || 0), 
                    laboratory_fee: Number(cert.laboratory_fee || 0), 
                    miscellaneous_fee: Number(cert.miscellaneous_fee || 0), 
                    installment_charge: Number(cert.installment_charge || 0), 
                    cash_total: Number(cert.cash_total || 0),
                    installment_total: Number(cert.installment_total || 0)
                }
            };

            showCertificateModal(certificateData);
        })
        .catch(() => {
            Swal.close();
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load certificate' });
        });
}

function showCertificateModal(certificateData) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.id = 'certificateModal';

    const student = certificateData.student;
    const academic = certificateData.academic;
    const enrollment = certificateData.enrollment;
    const subjects = certificateData.subjects || [];
    const fees = certificateData.fees || {};

    modal.innerHTML = `
      <div class="bg-white rounded-2xl shadow-2xl max-w-7xl w-full max-h-[95vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h3 class="text-2xl font-bold text-blue-900">Pre-Enrollment Certificate</h3>
            <button onclick="closeCertificateModal()" class="text-gray-500 hover:text-gray-700">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="p-6">
          <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
              </div>
              <div class="ml-3">
                <p class="text-sm text-green-700"><strong>Status:</strong> Pre-enrolled in section ${enrollment.section_code}. Awaiting final approval.</p>
              </div>
            </div>
          </div>

          <div class="text-center mb-6 border-b-2 border-blue-900 pb-4">
            <h1 class="text-2xl font-bold text-blue-900 mb-2">NATIONAL COLLEGE OF SCIENCE AND TECHNOLOGY</h1>
            <p class="text-gray-600 mb-1">Amafel Building, Aguinaldo Highway, Dasmarinas, Cavite 4114</p>
            <p class="text-gray-600 mb-2">www.ncst.edu.ph</p>
            <h2 class="text-xl font-semibold text-blue-700">PRE-ENROLLMENT CERTIFICATE</h2>
            <p class="text-sm text-gray-500">Reference: ${enrollment.enrollment_id || '1'}</p>
          </div>

          <!-- Student Information - Two Column Layout -->
          <div class="mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Student Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Left Column - Personal Identifiers -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-medium text-gray-800 mb-3">Personal Identifiers</h4>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between">
                    <span class="text-gray-600">Student No:</span>
                    <span class="font-medium">${student.student_number || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Family Name:</span>
                    <span class="font-medium">${student.family_name || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Given name:</span>
                    <span class="font-medium">${student.given_name || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Middle name:</span>
                    <span class="font-medium">${student.middle_name || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Address:</span>
                    <span class="font-medium">${student.address || 'N/A'}</span>
                  </div>
                </div>
              </div>
              
              <!-- Right Column - Academic & Contact Information -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-medium text-gray-800 mb-3">Academic & Contact Information</h4>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between">
                    <span class="text-gray-600">Course code:</span>
                    <span class="font-medium">${academic.course_code || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Grade level:</span>
                    <span class="font-medium">${academic.grade_level || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Contact No.:</span>
                    <span class="font-medium">${student.contact_no || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Gender:</span>
                    <span class="font-medium">${student.gender || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Semester:</span>
                    <span class="font-medium">${academic.semester || 'N/A'}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">SY:</span>
                    <span class="font-medium">${academic.school_year || 'N/A'}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Enrolled Subjects Table -->
          <div class="mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Enrolled Subjects</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Code</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Description</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Units</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Days</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Start</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">End</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Section</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Room</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Instructor</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  ${subjects.map(s => `
                    <tr class="hover:bg-gray-50">
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.subject_code || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.subject_description || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.units || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.type || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.days || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.start_time || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.end_time || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${enrollment.section_code || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.room || 'N/A'}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 border-b">${s.instructor || 'N/A'}</td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
            <div class="mt-3 text-right">
              <span class="text-sm font-medium text-gray-700">Total Units: ${Number(enrollment.total_units || 0).toFixed(2)}</span>
            </div>
          </div>

          <!-- Assessment of Fees -->
          <div class="mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Assessment of Fees</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <tbody class="divide-y divide-gray-200">
                  <tr class="bg-gray-100">
                    <td class="px-4 py-3 text-sm font-medium text-gray-700 border-b">Cash</td>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b"></td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b pl-8">Tuition Fee</td>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b">₱${fees.tuition_fee?.toFixed(2) || '0.00'}</td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b pl-8">Laboratory Fee</td>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b">₱${fees.laboratory_fee?.toFixed(2) || '0.00'}</td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b pl-8">Miscellaneous</td>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b">₱${fees.miscellaneous_fee?.toFixed(2) || '0.00'}</td>
                  </tr>
                  <tr class="bg-blue-50">
                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 border-b">Cash Total:</td>
                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 border-b">₱${fees.cash_total?.toFixed(2) || '0.00'}</td>
                  </tr>
                  <tr class="bg-gray-100">
                    <td class="px-4 py-3 text-sm font-medium text-gray-700 border-b">Installment</td>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b"></td>
                  </tr>
                  <tr>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b pl-8">Installment Charge</td>
                    <td class="px-4 py-3 text-sm text-gray-900 border-b">₱${fees.installment_charge?.toFixed(2) || '0.00'}</td>
                  </tr>
                  <tr class="bg-blue-50">
                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 border-b">Installment Total:</td>
                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 border-b">₱${fees.installment_total?.toFixed(2) || '0.00'}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="mt-3 text-sm text-gray-600 italic">
              Note: Installment charge does not apply to full-payment transaction(s).
            </div>
          </div>

          <!-- Footer -->
          <div class="mt-6 text-center text-sm text-gray-600 border-t pt-4">
            <p><strong>Pre-Enrollment Date:</strong> ${new Date(enrollment.enrollment_date).toLocaleDateString('en-GB')}</p>
            <p><strong>Status:</strong> Pre-Enrolled (Pending Approval)</p>
          </div>

          <div class="flex justify-center pt-4 border-t border-gray-200">
            <button onclick="closeCertificateModal()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Close Certificate</button>
          </div>
        </div>
      </div>`;

    document.body.appendChild(modal);
}

function closeCertificateModal() {
    const modal = document.getElementById('certificateModal');
    if (modal) modal.remove();
}

// Initialize student records when the section is shown
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for student records search and filters
    const studentRecordsSearch = document.getElementById('studentRecordsSearch');
    const requestTypeFilter = document.getElementById('requestTypeFilter');
    
    if (studentRecordsSearch) {
        studentRecordsSearch.addEventListener('input', debounce(loadStudentRecords, 500));
    }
    
    if (requestTypeFilter) {
        requestTypeFilter.addEventListener('change', loadStudentRecords);
    }
    
    // Load student records when the records section is shown
    const recordsSection = document.getElementById('records');
    if (recordsSection) {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    if (!recordsSection.classList.contains('hidden')) {
                        loadStudentRecords();
                    }
                }
            });
        });
        
        observer.observe(recordsSection, { attributes: true });
    }
});

// Debounce function for search input
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Toggle password visibility function for settings
function togglePasswordVisibility(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    
    if (field.type === 'password') {
        field.type = 'text';
        // Change icon to show password is visible
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
    } else {
        field.type = 'password';
        // Change icon to show password is hidden
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}
</script>
</html> 