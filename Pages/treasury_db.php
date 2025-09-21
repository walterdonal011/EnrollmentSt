<?php
require_once '../handlers/treasury_session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treasury Portal | NCST Education System</title>
    <script src="../Resources/tailwind.js"></script>
    <script src="../Resources/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-900 text-white shadow-lg">
            <div class="p-6">
                <div class="flex items-center mb-8">
                    <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-10 w-20 rounded-full mr-3">
                    <div>
                        <h1 class="text-lg font-bold">NCST Treasury</h1>
                        <p class="text-sm text-blue-200">Enrollment System</p>
                    </div>
                </div>

                <nav class="space-y-2">
                    <a href="#dashboard" onclick="showSection('dashboard')" class="flex items-center px-4 py-3 rounded-lg bg-blue-800 text-white">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="#payments" onclick="showSection('payments')" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 text-blue-100">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Payments
                    </a>

                </nav>
            </div>

            <div class="absolute bottom-0 w-60 p-10 y-10 py-4 border-t border-blue-800">
                <div class="flex items-center mb-3">
                    <div>
                        <p class="text-sm font-semibold"><?php echo $_SESSION['admission_name'] ?? 'Treasury'; ?></p>
                        <p class="text-xs text-blue-300"><?php echo $_SESSION['treasury_position'] ?? 'Treasury/Cashier'; ?></p>
                        <p class="text-xs text-blue-300"><?php echo $_SESSION['treasury_department'] ?? 'Treasury Office'; ?></p>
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
                        <p class="text-gray-600">Welcome back, <?php echo $_SESSION['admission_name'] ?? 'Treasury'; ?>!</p>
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
            <section id="dashboard" class="p-6">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Enrolled</p>
                                <p class="text-2xl font-bold text-gray-900">2,847</p>
                                <p class="text-sm text-green-600">+18% from last semester</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Payments Today</p>
                                <p class="text-2xl font-bold text-gray-900">₱156,420</p>
                                <p class="text-sm text-green-600">+12% from yesterday</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-yellow-100 rounded-full">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pending Payments</p>
                                <p class="text-2xl font-bold text-gray-900">234</p>
                                <p class="text-sm text-yellow-600">15 overdue</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-full">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">New Applicants</p>
                                <p class="text-2xl font-bold text-gray-900">156</p>
                                <p class="text-sm text-purple-600">+8% from last week</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Section -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                        <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Accept Payment
                        </button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            View Records
                        </button>
                        <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Generate Report
                        </button>
                    </div>
                </div>

                <!-- Recent Activity Section -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Recent Activity</h2>
                    <div class="space-y-4">
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="bg-green-100 p-2 rounded-full mr-4">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">Payment received</p>
                                <p class="text-sm text-gray-600">John Doe - ₱15,000 (Tuition Fee)</p>
                            </div>
                            <span class="text-xs text-gray-500">2 hours ago</span>
                        </div>

                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="bg-yellow-100 p-2 rounded-full mr-4">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">Payment overdue</p>
                                <p class="text-sm text-gray-600">Mike Johnson - ₱8,500 (Miscellaneous)</p>
                            </div>
                            <span class="text-xs text-gray-500">6 hours ago</span>
                        </div>
                    </div>
                </div>
            </section>



            <!-- Payments Section -->
            <section id="payments" class="p-6 hidden">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-800">Payment Processing</h2>
                        <p class="text-gray-600">Process student payments and manage financial transactions</p>
                    </div>
                    
                    <div class="p-6">
                        <!-- Statistics Dashboard -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                            <div class="bg-green-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-green-100 rounded-lg">
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-green-600">Total Payments</p>
                                        <p class="text-2xl font-bold text-green-900" id="totalPayments">0</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-blue-600">Total Revenue</p>
                                        <p class="text-2xl font-bold text-blue-900" id="totalRevenue">₱0</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-yellow-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-yellow-100 rounded-lg">
                                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-yellow-600">Pending Payments</p>
                                        <p class="text-2xl font-bold text-yellow-900" id="pendingPayments">0</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-purple-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-purple-600">Today's Revenue</p>
                                        <p class="text-2xl font-bold text-purple-900" id="todayRevenue">₱0</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Navigation Tabs -->
                        <div class="border-b border-gray-200 mb-6">
                            <nav class="-mb-px flex space-x-8">
                                <button id="paymentSearchTabBtn" onclick="showPaymentSearchTab()" class="payment-tab active bg-blue-600 text-white whitespace-nowrap py-2 px-4 rounded-t-lg font-medium text-sm">
                                    Student Search
                                </button>
                                <button id="manualPaymentTabBtn" onclick="showManualPaymentTab()" class="payment-tab bg-gray-200 text-gray-700 hover:bg-gray-300 whitespace-nowrap py-2 px-4 rounded-t-lg font-medium text-sm">
                                    Manual Payment
                                </button>

                            </nav>
                        </div>

                        <!-- Student Search Tab -->
                        <div id="paymentSearchTab" class="payment-content">
                            <div class="max-w-4xl">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Search and Select Student for Payment</h3>
                                <p class="text-gray-600 mb-6">Search for students to process their payments and generate receipts.</p>
                                
                                <form id="paymentStudentSearchForm" class="bg-gray-50 rounded-lg p-6 mb-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Search Type</label>
                                            <select name="searchType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="student_id">Student ID</option>
                                                <option value="name">Student Name</option>
                                            </select>
                                        </div>
                                        
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Search Term</label>
                                            <div class="flex space-x-2">
                                                <input type="text" name="searchTerm" placeholder="Enter student ID (e.g., 2025-00001) or name..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                                    Search
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                
                                <div id="paymentStudentSearchResults" class="space-y-4">
                                    <!-- Search results will be displayed here -->
                                </div>
                            </div>
                        </div>

                        <!-- Manual Payment Processing Tab -->
                        <div id="manualPaymentTab" class="payment-content hidden">
                            <div class="max-w-4xl">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Manual Payment Processing</h3>
                                <p class="text-gray-600 mb-6">Process cash, check, or bank transfer payments for the selected student.</p>
                                
                                <!-- Selected Student Info -->
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                    <h4 class="font-medium text-blue-900 mb-2">Selected Student</h4>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                        <div>
                                            <span class="font-medium text-blue-700">Name:</span>
                                            <span id="selectedPaymentStudentName" class="text-blue-900">No student selected</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-blue-700">Student ID:</span>
                                            <span id="selectedPaymentStudentId" class="text-blue-900">-</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-blue-700">Course:</span>
                                            <span id="selectedPaymentStudentCourse" class="text-blue-900">-</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-blue-700">Year Level:</span>
                                            <span id="selectedPaymentStudentYear" class="text-blue-900">-</span>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-3 border-t border-blue-200">
                                        <div class="grid grid-cols-2 gap-4 text-sm">
                                            <div>
                                                <span class="font-medium text-blue-700">Cash Payment:</span>
                                                <span id="selectedPaymentStudentCashBalance" class="text-green-700 font-semibold">₱0.00</span>
                                            </div>
                                            <div>
                                                <span class="font-medium text-blue-700">Installment Payment:</span>
                                                <span id="selectedPaymentStudentInstallmentBalance" class="text-blue-700 font-semibold">₱0.00</span>
                                            </div>
                                        </div>
                                        <div class="mt-2 pt-2 border-t border-blue-200">
                                            <div class="grid grid-cols-2 gap-4 text-sm">
                                                <div>
                                                    <span class="font-medium text-blue-700">Enrollment Date:</span>
                                                    <span id="selectedPaymentStudentEnrollmentDate" class="text-blue-900">-</span>
                                                </div>
                                                <div>
                                                    <span class="font-medium text-blue-700">Total Units:</span>
                                                    <span id="selectedPaymentStudentUnits" class="text-blue-900">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                

                                
                                <form id="paymentForm" class="bg-gray-50 rounded-lg p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Type</label>
                                            <select name="paymentType" id="paymentType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required onchange="handlePaymentTypeChange()">
                                                <option value="">Select Payment Type</option>
                                                <option value="full">Full Payment</option>
                                                <option value="installment">Installment Payment</option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                                            <select name="paymentMethod" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                                <option value="">Select Method</option>
                                                <option value="Cash">Cash</option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Amount (₱)</label>
                                            <input type="number" name="paymentAmount" id="paymentAmount" step="0.01" min="0" max="999999.99" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required oninput="validatePaymentAmount(this)" onblur="formatPaymentAmount(this)">
                                            <div class="text-xs text-gray-500 mt-1">Maximum: ₱999,999.99 (2 decimal places only)</div>
                                            <div id="installmentInfo" class="mt-2 text-sm text-blue-600 hidden">
                                                <p id="installmentDownpayment">Required downpayment: ₱3,000.00</p>
                                                <p id="installmentRemaining">Remaining balance will be paid in installments.</p>
                                            </div>
                                        </div>
                                        

                                    </div>
                                    
                                    <div class="mt-6 flex justify-end space-x-3">
                                        <button type="submit" id="processPaymentBtn" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                            Process Payment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>



                                



                                





                            </div>
                        </div>


            </section>



                    

























                                        </div>
                                    </div>
                                    


        </main>
    </div>

    <script src="../treasury_handler/payment_handlers.js?v=7.4"></script>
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
            'payments': 'Payments'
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
        title: 'Are you sure?',
        text: "You will be logged out of the treasury panel.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, logout!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../Pages/portal_login.php';
        }
    });
}

// Initialize dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    // Show dashboard by default
    showSection('dashboard');
    
    // Initialize functionality with error handling
    try {
    // Initialize payment functionality
        if (typeof initializePayments === 'function') {
    initializePayments();
        }
    

    

    } catch (error) {
        console.error('Error initializing functionality:', error);
    }
    
    // Add click handlers for quick action buttons (excluding form submit buttons)
    const buttons = document.querySelectorAll('button:not([type="submit"])');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            // Add your button functionality here
            console.log('Button clicked:', this.textContent.trim());
        });
    });
});

// Handle page refresh to clear payment form data
window.addEventListener('beforeunload', function() {
    // Clear payment-related session storage on page refresh
    sessionStorage.removeItem('selectedPaymentStudentData');
    sessionStorage.removeItem('selectedPaymentStudentId');
    sessionStorage.removeItem('isPageRefresh');
    sessionStorage.removeItem('paymentFormReady');
    console.log('Page refresh detected, cleared payment session storage');
});

// Payment Amount Validation Functions
function validatePaymentAmount(input) {
    const value = input.value;
    
    // Remove any non-numeric characters except decimal point
    let cleanValue = value.replace(/[^\d.]/g, '');
    
    // Ensure only one decimal point
    const decimalCount = (cleanValue.match(/\./g) || []).length;
    if (decimalCount > 1) {
        cleanValue = cleanValue.replace(/\.+$/, '');
    }
    
    // Limit to 2 decimal places
    if (cleanValue.includes('.')) {
        const parts = cleanValue.split('.');
        if (parts[1].length > 2) {
            parts[1] = parts[1].substring(0, 2);
            cleanValue = parts[0] + '.' + parts[1];
        }
    }
    
    // Check maximum value
    const numValue = parseFloat(cleanValue);
    if (numValue > 999999.99) {
        cleanValue = '999999.99';
    }
    
    // Update input value
    if (cleanValue !== value) {
        input.value = cleanValue;
    }
}

function formatPaymentAmount(input) {
    const value = input.value;
    
    if (value && value !== '') {
        // Convert to number and format to 2 decimal places
        const numValue = parseFloat(value);
        if (!isNaN(numValue)) {
            // Ensure it's within limits
            if (numValue > 999999.99) {
                input.value = '999999.99';
            } else if (numValue < 0) {
                input.value = '0.00';
            } else {
                // Format to exactly 2 decimal places
                input.value = numValue.toFixed(2);
            }
        }
    }
}
</script>
</html> 