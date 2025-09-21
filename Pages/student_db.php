<?php
session_start();

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !$_SESSION['admission_logged_in'] || !isset($_SESSION['is_student']) || !$_SESSION['is_student']) {
    // Redirect to portal login with unauthorized message
    header('Location: portal_login.php?msg=unauthorized_access');
    exit;
}

// Get student type from approved_students table
$student_type = 'freshman'; // default
if (isset($_SESSION['admission_user_id'])) {
    require_once '../db/connection.php';
    $stmt = $conn->prepare("SELECT student_type FROM approved_students WHERE admission_user_id = ? AND status = 'active'");
    $stmt->bind_param('i', $_SESSION['admission_user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $student_type = $row['student_type'] ?? 'freshman';
        // Handle empty string or null values
        if (empty($student_type) || $student_type === null) {
            $student_type = 'freshman';
        }
    }
    $stmt->close();
    $conn->close();
}

// Debug information (you can remove this later)
error_log("Student Type Debug - User ID: " . ($_SESSION['admission_user_id'] ?? 'not set') . ", Student Type: " . $student_type);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard | NCSTSAS</title>
  <script src="../Resources/tailwind.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Make student type available to JavaScript
    const studentType = '<?php echo $student_type; ?>';
    
    // Debug logging
    console.log('Student Type from PHP:', studentType);
    console.log('Student Type length:', studentType.length);
    console.log('Student Type trimmed:', studentType.trim());
  </script>
</head>
<body class="min-h-screen bg-gradient-to-r from-blue-900 to-yellow-400 bg-fixed">
  <div class="flex">
    <!-- Sidebar -->
    <aside class="group/sidebar w-16 hover:w-80 bg-gradient-to-b from-blue-900 to-blue-700 text-white min-h-screen flex flex-col shadow-2xl transition-all duration-300 overflow-hidden sticky top-0 self-start">
      <div class="flex items-center justify-center px-0 group-hover/sidebar:justify-start group-hover/sidebar:px-6 py-4 border-b border-blue-800 transition-all duration-300">
        <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-8 w-15 rounded-full">
        <span class="font-bold text-lg transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">NCSTSAS</span>
      </div>
      <nav class="flex-1 px-0 group-hover/sidebar:px-4 py-6 space-y-2 transition-all duration-300">
        <a href="#" onclick="showTab('enrollment')" class="nav-tab w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded hover:bg-blue-800 transition-all duration-300 focus:outline-none" data-tab="enrollment">
          <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Enrollment</span>
        </a>
        <a href="#" onclick="showTab('accountabilities')" class="nav-tab w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded hover:bg-blue-800 transition-all duration-300 focus:outline-none" data-tab="accountabilities">
          <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.293.707l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Accountabilities</span>
        </a>
        <a href="#" onclick="showTab('payment')" class="nav-tab w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded hover:bg-blue-800 transition-all duration-300 focus:outline-none" data-tab="payment">
          <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Online Payment</span>
        </a>
        <a href="#" onclick="showTab('settings')" class="nav-tab w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded hover:bg-blue-800 transition-all duration-300 focus:outline-none" data-tab="settings">
          <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Settings</span>
        </a>
      </nav>
      <!-- Logout Button -->
      <div class="px-0 group-hover/sidebar:px-4 py-4 border-t border-blue-800">
        <button onclick="confirmStudentLogout()" class="w-full flex items-center justify-center group-hover/sidebar:justify-start gap-2 px-0 group-hover/sidebar:px-3 py-2 rounded hover:bg-red-600 transition-all duration-300 focus:outline-none text-red-300 hover:text-white">
          <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          <span class="transition-all duration-300 opacity-0 group-hover/sidebar:opacity-100 group-hover/sidebar:ml-2 whitespace-nowrap hidden group-hover/sidebar:inline">Logout</span>
        </button>
      </div>
    </aside>
    <!-- Main Content -->
    <main class="flex-1 p-8">
      <!-- Welcome Message -->
      <div class="bg-white/90 rounded-lg shadow-lg p-4 mb-6 border-l-4 border-blue-700">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-xl font-bold text-blue-900">Welcome, <?php echo htmlspecialchars($_SESSION['admission_name']); ?>!</h1>
            <p class="text-gray-600 text-sm">You are logged in as: <?php echo htmlspecialchars($_SESSION['admission_email']); ?></p>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-500">Last login: <?php echo date('M d, Y H:i'); ?></p>
          </div>
        </div>
      </div>

      <!-- Tab Content Container -->
      <div id="tab-content">
        <!-- Enrollment Section -->
        <section id="enrollment-content" class="tab-panel hidden">
          <div class="bg-white/90 rounded-2xl shadow-2xl p-8 mb-8 border-t-8 border-blue-700">
            <div class="mb-6">
              <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Academic Subjects</h2>
            </div>
            <!-- Subjects Table -->
            <div class="overflow-x-auto">
              <table class="w-full border-collapse border border-gray-300 bg-white rounded-lg overflow-hidden shadow-lg">
                <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                  <tr>
                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Year</th>
                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Semester</th>
                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Code</th>
                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Description</th>
                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Units</th>
                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Year 1 Semester 1 -->
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GE003C</td><td class="border border-gray-300 px-3 py-2">Mathematics in the Modern World</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GE005</td><td class="border border-gray-300 px-3 py-2">Science, Technology & Society</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GE007</td><td class="border border-gray-300 px-3 py-2">Contemporary World</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GELECT 004IT</td><td class="border border-gray-300 px-3 py-2">Living in the IT Era</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT102</td><td class="border border-gray-300 px-3 py-2">Computer Programming 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT101</td><td class="border border-gray-300 px-3 py-2">Introduction to Computing</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">NCST 001</td><td class="border border-gray-300 px-3 py-2">Nation Builders (NCST Culture 1)</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">NSTP 001</td><td class="border border-gray-300 px-3 py-2">National Service Training Program</td><td class="border border-gray-300 px-3 py-2">0</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">PATHFIT 1</td><td class="border border-gray-300 px-3 py-2">Physical Activities Towards Health & Fitness 1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 1 Semester 2 -->
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">GE004</td><td class="border border-gray-300 px-3 py-2">Understanding the Self</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">GE008</td><td class="border border-gray-300 px-3 py-2">Art Appreciation</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">GELECT</td><td class="border border-gray-300 px-3 py-2">Reading Visual Art</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT103</td><td class="border border-gray-300 px-3 py-2">Computer Programming 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT104</td><td class="border border-gray-300 px-3 py-2">Web System Technologies 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT105</td><td class="border border-gray-300 px-3 py-2">Discrete Structure 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT106</td><td class="border border-gray-300 px-3 py-2">Networking 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">NSTP002</td><td class="border border-gray-300 px-3 py-2">Nation Builders (NCST Culture 2)</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">PATHFIT 2</td><td class="border border-gray-300 px-3 py-2">Physical Activities Towards Health & Fitness 2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 2 Semester 1 -->
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GE002</td><td class="border border-gray-300 px-3 py-2">Reading in Philippine History</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GE006</td><td class="border border-gray-300 px-3 py-2">Ethics</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT201</td><td class="border border-gray-300 px-3 py-2">Information Management 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT202</td><td class="border border-gray-300 px-3 py-2">Interactive Media Design</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT203</td><td class="border border-gray-300 px-3 py-2">Integrative Programming Technologies 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT204</td><td class="border border-gray-300 px-3 py-2">Discrete Structure 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT205</td><td class="border border-gray-300 px-3 py-2">Data Structures and Algorithms</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT206</td><td class="border border-gray-300 px-3 py-2">Web System Technologies 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">PATHFIT 3</td><td class="border border-gray-300 px-3 py-2">Physical Activities Towards Health & Fitness 3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 2 Semester 2 -->
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">GE001D</td><td class="border border-gray-300 px-3 py-2">Purposive Communication</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">GELECT009-IT</td><td class="border border-gray-300 px-3 py-2">The Entrepreneurial Mind</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT207</td><td class="border border-gray-300 px-3 py-2">Application Development and Emerging Technologies 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT208</td><td class="border border-gray-300 px-3 py-2">Object Oriented Programming</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT209</td><td class="border border-gray-300 px-3 py-2">Platform Technologies</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT210</td><td class="border border-gray-300 px-3 py-2">Human Computer Interaction 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT211</td><td class="border border-gray-300 px-3 py-2">Information Management 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">NCST002</td><td class="border border-gray-300 px-3 py-2">Nation Builders (NCST Culture 2)</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">PATHFIT 4</td><td class="border border-gray-300 px-3 py-2">Physical Activities Towards Health & Fitness 4</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 3 Semester 1 -->
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT301</td><td class="border border-gray-300 px-3 py-2">Human Computer Interaction 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT302</td><td class="border border-gray-300 px-3 py-2">Systems Integration and Architecture 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT303</td><td class="border border-gray-300 px-3 py-2">Networking 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT304</td><td class="border border-gray-300 px-3 py-2">Quantitative Method</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT305</td><td class="border border-gray-300 px-3 py-2">Social Issues and Professional Practices</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT306</td><td class="border border-gray-300 px-3 py-2">Integrative Programming Technologies 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 3 Semester 2 -->
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT307</td><td class="border border-gray-300 px-3 py-2">Networking 3</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT308</td><td class="border border-gray-300 px-3 py-2">Systems Integration and Architecture 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT309</td><td class="border border-gray-300 px-3 py-2">Mobile Systems and Application</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT310</td><td class="border border-gray-300 px-3 py-2">Information Assurance and Security 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT311</td><td class="border border-gray-300 px-3 py-2">IT Capstone Project 1</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">NCST003</td><td class="border border-gray-300 px-3 py-2">Nation Builders (NCST Culture 3)</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 4 Semester 1 -->
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">GE009</td><td class="border border-gray-300 px-3 py-2">Rizal's Life and Works</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT401</td><td class="border border-gray-300 px-3 py-2">Information Assurance and Security 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT402</td><td class="border border-gray-300 px-3 py-2">Technopreneurship</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT403</td><td class="border border-gray-300 px-3 py-2">System Administration and Maintenance</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">IT404</td><td class="border border-gray-300 px-3 py-2">IT Capstone Project 2</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">1</td><td class="border border-gray-300 px-3 py-2">NCST004</td><td class="border border-gray-300 px-3 py-2">Nation Builders (Culture 4)</td><td class="border border-gray-300 px-3 py-2">3</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                  <!-- Year 4 Semester 2 -->
                  <tr><td class="border border-gray-300 px-3 py-2">4</td><td class="border border-gray-300 px-3 py-2">2</td><td class="border border-gray-300 px-3 py-2">IT404</td><td class="border border-gray-300 px-3 py-2">IT Practicum (486 Hours)</td><td class="border border-gray-300 px-3 py-2">6</td><td class="border border-gray-300 px-3 py-2 text-gray-500 font-semibold">Not Taken</td></tr>
                </tbody>
              </table>
            </div>
            <!-- Proceed to Enrollment Button -->
            <div class="flex flex-col items-center mt-8 space-y-4">
              <!-- Enrollment Status Badge -->
              <div id="enrollment-status-badge" class="hidden"></div>
              
              <!-- Enrollment Process Information -->
              <div id="enrollment-process-info" class="hidden text-center max-w-2xl">
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4 rounded-lg">
                  <div class="flex items-center">
                    <svg class="h-5 w-5 text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h4 class="font-medium text-blue-800">Enrollment Process</h4>
                  </div>
                  <p class="text-sm text-blue-700 mt-2">
                    <strong>Pre-Enrollment Approval</strong> means your course selection has been reviewed and approved. 
                    <strong>Final Enrollment</strong> requires cash payment completion at the Treasury Office. You can view your certificate anytime.
                  </p>
                  <div id="payment-status-display" class="mt-3 text-sm">
                    <span class="font-medium">Payment Status: </span>
                    <span id="current-payment-status" class="font-semibold">-</span>
                  </div>
                </div>
              </div>
              
              <button onclick="showEnrollmentSections()" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Proceed to Enrollment
              </button>
            </div>

            <!-- Enrollment Sections Modal -->
            <div id="enrollmentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
              <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full max-h-[90vh] overflow-y-auto">
                  <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                      <h3 class="text-2xl font-bold text-blue-900">Available Sections for Enrollment</h3>
                      <button onclick="closeEnrollmentModal()" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                  
                  <div class="p-6">
                    <!-- Loading State -->
                    <div id="loading-sections" class="flex justify-center items-center py-12">
                      <div class="text-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                        <span class="text-gray-600 text-lg">Loading available sections...</span>
                        <p class="text-gray-500 text-sm mt-2">Please wait while we fetch the enrollment options for you.</p>
                      </div>
                    </div>

                    <!-- Student Type Information -->
                    <div id="student-type-info-container" class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 p-6 mb-8 hidden rounded-lg shadow-sm">
                      <div class="flex items-center">
                        <div class="flex-shrink-0">
                          <svg class="h-6 w-6 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                          </svg>
                        </div>
                        <div class="ml-4">
                          <h4 class="text-lg font-semibold text-blue-900 mb-1">Student Information</h4>
                          <p class="text-blue-700">
                            <span id="student-type-info"></span>
                          </p>
                        </div>
                      </div>
                    </div>

                    <!-- Sections Filter and Search -->
                    <div id="sections-filter-container" class="mb-8 hidden">
                      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                          <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Schedule Type</label>
                            <select id="schedule-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                              <option value="">All Schedules</option>
                              <option value="Morning">Morning Schedule</option>
                              <option value="Afternoon">Afternoon Schedule</option>
                              <option value="Evening">Evening Schedule</option>
                            </select>
                          </div>
                          <div id="year-filter-container">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Year Level</label>
                            <select id="year-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                              <option value="">All Years</option>
                              <option value="1">1st Year</option>
                              <option value="2">2nd Year</option>
                              <option value="3">3rd Year</option>
                              <option value="4">4th Year</option>
                            </select>
                          </div>
                          <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Search Sections</label>
                            <input type="text" id="section-search" placeholder="Search by section name..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                          </div>
                          <div class="flex items-end">
                            <button id="clear-filters" class="w-full px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                              Clear Filters
                            </button>
                          </div>
                        </div>
                        <!-- Year Filter Message Area -->
                        <div id="year-filter-message" class="mt-4 text-sm text-gray-500 italic hidden">
                          Note: Year filter is only available for transferee students. Freshmen are automatically assigned to 1st year sections.
                        </div>
                      </div>
                    </div>

                    <!-- Sections Statistics -->
                    <div id="sections-stats" class="mb-6 hidden">
                      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                          <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                              </svg>
                            </div>
                            <div class="ml-3">
                              <p class="text-sm font-medium text-blue-600">Total Sections</p>
                              <p class="text-2xl font-bold text-blue-900" id="total-sections">0</p>
                            </div>
                          </div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                          <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                              </svg>
                            </div>
                            <div class="ml-3">
                              <p class="text-sm font-medium text-green-600">Available Subjects</p>
                              <p class="text-2xl font-bold text-green-900" id="total-subjects">0</p>
                            </div>
                          </div>
                        </div>
                        <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                          <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                              </svg>
                            </div>
                            <div class="ml-3">
                              <p class="text-sm font-medium text-purple-600">Schedule Types</p>
                              <p class="text-2xl font-bold text-purple-900" id="schedule-types">0</p>
                            </div>
                          </div>
                        </div>
                        <div class="bg-orange-50 rounded-lg p-4 border border-orange-200">
                          <div class="flex items-center">
                            <div class="p-2 bg-orange-100 rounded-lg">
                              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                              </svg>
                            </div>
                            <div class="ml-3">
                              <p class="text-sm font-medium text-orange-600">Ready to Enroll</p>
                              <p class="text-2xl font-bold text-orange-900" id="ready-sections">0</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Sections Container -->
                    <div id="sections-container" class="space-y-8 hidden">
                      <!-- Sections will be dynamically loaded here -->
                    </div>

                    <!-- Error State -->
                    <div id="error-sections" class="hidden">
                      <div class="bg-red-50 border-l-4 border-red-400 p-6 rounded-lg">
                        <div class="flex">
                          <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                      </div>
                          <div class="ml-4">
                            <h4 class="text-lg font-semibold text-red-900 mb-1">Error Loading Sections</h4>
                            <p class="text-red-700" id="error-message">
                              Failed to load sections. Please try again.
                            </p>
                            <button onclick="loadEnrollmentSections()" class="mt-3 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                              Retry
                            </button>
                      </div>
                    </div>
                      </div>
                    </div>








<!-- Pre-Enrollment Details Modal -->
            <div id="enrollmentFormModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
              <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-2xl max-w-7xl w-full max-h-[95vh] overflow-y-auto">
                  <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                      <h3 class="text-2xl font-bold text-blue-900">Pre-Enrollment Details</h3>
                      <button onclick="closeEnrollmentFormModal()" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        </button>
                      </div>
                    </div>

                  <div class="p-6">
                    <!-- Status Message -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                      <div class="flex">
                        <div class="flex-shrink-0">
                          <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.3-.921 1.603-.921 1.902 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                          </svg>
                        </div>
                        <div class="ml-3">
                          <p class="text-sm text-yellow-700">
                            <strong>Status:</strong> You are currently pre-enrolled. You will be contacted for confirmation of your enrollment.
                          </p>
                        </div>
                      </div>
                    </div>

                    <!-- Institution Details -->
                    <div class="text-center mb-6">
                      <h1 class="text-2xl font-bold text-blue-900">NATIONAL COLLEGE OF SCIENCE AND TECHNOLOGY</h1>
                      <p class="text-gray-600">Amafel Building, Aguinaldo Highway, Dasmarinas, Cavite 4114</p>
                      <p class="text-gray-600">www.ncst.edu.ph</p>
                      <p class="text-lg font-semibold text-blue-800 mt-2">PRE-ENROLLMENT CERTIFICATE</p>
                      <p class="text-sm text-gray-500">Reference: pending</p>
                    </div>

                    <!-- Unified Student Information + Enrolled Subjects Table -->
                    <div class="mb-6">
                      <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300 bg-white rounded-lg">
                          <tbody class="text-sm">
                            <!-- Top info rows use 10 total columns to align with subjects table -->
                            <tr class="bg-gray-100">
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Student No</th>
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Family Name</th>
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Given name</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Middle name</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Course code</th>
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Year Level</th>
                            </tr>
                            <tr class="text-center">
                              <td class="border border-gray-300 px-3 py-2" colspan="2" id="studentNumber">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" colspan="2" id="familyName">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" colspan="2" id="givenName">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" id="middleName">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2">BSIT</td>
                              <td class="border border-gray-300 px-3 py-2" colspan="2" id="gradeLevel">Loading...</td>
                            </tr>
                            <tr class="bg-gray-100">
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="4">Address</th>
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Contact No.</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Gender</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Semester</th>
                              <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">SY</th>
                            </tr>
                            <tr class="text-center">
                              <td class="border border-gray-300 px-3 py-2" colspan="4" id="studentAddress">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" colspan="2" id="studentContact">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" id="studentGender">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" id="studentSemester">Loading...</td>
                              <td class="border border-gray-300 px-3 py-2" colspan="2" id="schoolYear">Loading...</td>
                            </tr>
                            <!-- Subjects header inside same table -->
                            <tr class="bg-gray-100">
                              <th class="border border-gray-300 px-3 py-2 text-center">Code</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Description</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Units</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Type</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Days</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Start</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">End</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Section</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Room</th>
                              <th class="border border-gray-300 px-3 py-2 text-center">Instructor</th>
                            </tr>
                          </tbody>
                          <tbody id="enrolledSubjectsTable"></tbody>
                          <tfoot>
                            <tr>
                              <td class="border border-gray-300 px-3 py-2 text-right font-semibold" colspan="10">Total Units: <span id="totalUnits">0</span></td>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>


                    <!-- Assessment of Fees -->
                    <div class="mt-8 flex">
                      <div class="bg-white rounded-lg border border-gray-300 overflow-hidden w-full max-w-xl">
                        <div class="border-b border-gray-300 px-4 py-2 bg-gray-50 font-semibold">Assessment of Fees</div>
                        <table class="w-full border-collapse text-sm">
                          <thead>
                            <tr>
                              <th class="border border-gray-300 px-3 py-2 text-left">Fee</th>
                              <th class="border border-gray-300 px-3 py-2 text-right">Amount</th>
                            </tr>
                          </thead>
                          <tbody class="text-sm">
                            <tr>
                              <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2 font-semibold">Cash</td>
                              <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2"></td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-3 py-2">Tuition Fee</td>
                              <td class="border border-gray-300 px-3 py-2 text-right w-40" id="tuition-fee">₱0.00</td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-3 py-2">Laboratory Fee</td>
                              <td class="border border-gray-300 px-3 py-2 text-right w-40" id="laboratory-fee">₱0.00</td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-3 py-2">Miscellaneous</td>
                              <td class="border border-gray-300 px-3 py-2 text-right w-40" id="miscellaneous-fee">₱0.00</td>
                            </tr>
                            <tr class="bg-gray-50">
                              <td class="border border-gray-300 px-3 py-2 text-right font-semibold">Cash Total:</td>
                              <td class="border border-gray-300 px-3 py-2 text-right font-semibold w-40" id="cash-total">₱0.00</td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2 font-semibold">Installment</td>
                              <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2"></td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-3 py-2">Installment Charge</td>
                              <td class="border border-gray-300 px-3 py-2 text-right w-40" id="installment-charge">₱0.00</td>
                            </tr>
                            <tr class="bg-gray-50">
                              <td class="border border-gray-300 px-3 py-2 text-right font-semibold">Installment Total:</td>
                              <td class="border border-gray-300 px-3 py-2 text-right font-semibold w-40" id="installment-total">₱0.00</td>
                            </tr>
                          </tbody>
                        </table>
                                                 <div class="px-3 py-2 text-[11px] text-gray-800 border border-gray-300 bg-white mt-2">
                           Note: Installment charge does not apply to full-payment transaction(s).
                      </div>
                      </div>
                    </div>


                    <!-- Action Buttons -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                      <button onclick="closeEnrollmentFormModal()" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                        Close
                      </button>
                                    <button onclick="submitPreEnrollment()" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                Confirm Pre-Enrollment
              </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Accountabilities Section -->
        <section id="accountabilities-content" class="tab-panel hidden">
          <div class="bg-white/90 rounded-2xl shadow-2xl p-8 mb-8 border-t-8 border-blue-700">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
              <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Accountabilities</h2>
              <button onclick="loadAccountabilities()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Refresh
              </button>
            </div>
            
            <!-- Loading State -->
            <div id="accountabilitiesLoading" class="text-center py-8">
              <div class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-blue-600">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading accountabilities...
              </div>
            </div>
            
            <!-- Accountabilities Content -->
            <div id="accountabilitiesContent" class="hidden">
              <!-- Student Information Card -->
              <div class="bg-blue-50 rounded-xl p-6 mb-6">
                <h3 class="text-xl font-semibold text-blue-900 mb-4">Student Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                  <div>
                    <span class="text-sm font-medium text-blue-700">Student ID:</span>
                    <p class="text-sm text-blue-900 font-medium" id="accountabilityStudentId">-</p>
                  </div>
                  <div>
                    <span class="text-sm font-medium text-blue-700">Course:</span>
                    <p class="text-sm text-blue-900 font-medium" id="accountabilityCourse">-</p>
                  </div>
                  <div>
                    <span class="text-sm font-medium text-blue-700">Year Level:</span>
                    <p class="text-sm text-blue-900 font-medium" id="accountabilityYearLevel">-</p>
                  </div>
                  <div>
                    <span class="text-sm font-medium text-blue-700">Enrollment Date:</span>
                    <p class="text-sm text-blue-900 font-medium" id="accountabilityEnrollmentDate">-</p>
                  </div>
                </div>
              </div>
              
              <!-- Financial Summary Card -->
              <div class="bg-green-50 rounded-xl p-6 mb-6">
                <h3 class="text-xl font-semibold text-green-900 mb-4">Financial Summary</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div class="text-center">
                    <div class="bg-blue-100 rounded-lg p-4">
                      <p class="text-sm font-medium text-blue-600">Total Fee</p>
                      <p class="text-2xl font-bold text-blue-900" id="accountabilityTotalFee">₱0.00</p>
                    </div>
                  </div>
                  <div class="text-center">
                    <div class="bg-green-100 rounded-lg p-4">
                      <p class="text-sm font-medium text-green-600">Total Paid</p>
                      <p class="text-2xl font-bold text-green-900" id="accountabilityTotalPaid">₱0.00</p>
                    </div>
                  </div>
                  <div class="text-center">
                    <div class="bg-red-100 rounded-lg p-4">
                      <p class="text-sm font-medium text-red-600">Remaining Balance</p>
                      <p class="text-2xl font-bold text-red-900" id="accountabilityRemainingBalance">₱0.00</p>
                    </div>
                  </div>
                </div>
                <div class="mt-4 text-center">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium" id="accountabilityPaymentStatus">
                    <span class="w-2 h-2 rounded-full mr-2"></span>
                    Status
                  </span>
                </div>
              </div>
              
              <!-- Fee Breakdown Card -->
              <div class="bg-yellow-50 rounded-xl p-6 mb-6">
                <h3 class="text-xl font-semibold text-yellow-900 mb-4">Fee Breakdown</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                  <div>
                    <span class="text-sm font-medium text-yellow-700">Tuition Fee:</span>
                    <p class="text-sm text-yellow-900 font-medium" id="accountabilityTuitionFee">₱0.00</p>
                  </div>
                  <div>
                    <span class="text-sm font-medium text-yellow-700">Laboratory Fee:</span>
                    <p class="text-sm text-yellow-900 font-medium" id="accountabilityLaboratoryFee">₱0.00</p>
                  </div>
                  <div>
                    <span class="text-sm font-medium text-yellow-700">Miscellaneous Fee:</span>
                    <p class="text-sm text-yellow-900 font-medium" id="accountabilityMiscellaneousFee">₱0.00</p>
                  </div>
                  <div>
                    <span class="text-sm font-medium text-yellow-700">Installment Charge:</span>
                    <p class="text-sm text-yellow-900 font-medium" id="accountabilityInstallmentCharge">₱0.00</p>
                  </div>
                </div>
              </div>
              
              <!-- Payment History Card -->
              <div class="bg-white rounded-xl p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Payment History</h3>
                <div id="accountabilityPaymentHistory" class="space-y-3">
                  <!-- Payment history will be populated here -->
                </div>
              </div>
            </div>
            
            <!-- Error State -->
            <div id="accountabilitiesError" class="hidden text-center py-8">
              <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-red-800">Error Loading Accountabilities</h3>
                <p class="mt-1 text-sm text-red-600" id="accountabilitiesErrorMessage">Failed to load accountabilities information.</p>
                <div class="mt-6">
                  <button onclick="loadAccountabilities()" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Try Again
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Settings Section -->
        <section id="settings-content" class="tab-panel hidden">
          <div class="bg-white/90 rounded-2xl shadow-2xl p-8 mb-8 border-t-8 border-blue-700">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
              <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Account Settings</h2>
            </div>
            
            <!-- Password Change Section -->
            <div class="bg-blue-50 rounded-xl p-6 mb-6">
              <h3 class="text-xl font-semibold text-blue-900 mb-4">Change Password</h3>
              <form id="changePasswordForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label for="currentPassword" class="block text-sm font-medium text-gray-700 mb-2">
                      Current Password
                    </label>
                    <div class="relative">
                      <input type="password" id="currentPassword" name="currentPassword" required
                             class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                             placeholder="Enter current password">
                      <button type="button" onclick="togglePassword('currentPassword')" 
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <svg id="currentPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div>
                    <label for="newPassword" class="block text-sm font-medium text-gray-700 mb-2">
                      New Password
                    </label>
                    <div class="relative">
                      <input type="password" id="newPassword" name="newPassword" required
                             class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                             placeholder="Enter new password">
                      <button type="button" onclick="togglePassword('newPassword')" 
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <svg id="newPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="md:w-1/2">
                  <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm New Password
                  </label>
                  <div class="relative">
                    <input type="password" id="confirmPassword" name="confirmPassword" required
                           class="w-full px-4 py-2 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Confirm new password">
                    <button type="button" onclick="togglePassword('confirmPassword')" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                      <svg id="confirmPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </button>
                  </div>
                  <div class="mt-2">
                    <p class="text-xs text-gray-600 font-medium mb-2">Password Requirements:</p>
                    <ul class="text-xs text-gray-500 space-y-1">
                      <li id="length-check" class="flex items-center">
                        <span class="w-4 h-4 mr-2">•</span>
                        At least 8 characters long
                      </li>
                      <li id="uppercase-check" class="flex items-center">
                        <span class="w-4 h-4 mr-2">•</span>
                        At least 1 uppercase letter (A-Z)
                      </li>
                      <li id="lowercase-check" class="flex items-center">
                        <span class="w-4 h-4 mr-2">•</span>
                        At least 1 lowercase letter (a-z)
                      </li>
                      <li id="number-check" class="flex items-center">
                        <span class="w-4 h-4 mr-2">•</span>
                        At least 1 number (0-9)
                      </li>
                      <li id="special-check" class="flex items-center">
                        <span class="w-4 h-4 mr-2">•</span>
                        At least 1 special character (!@#$%^&*(),.?":{}|<>_-)
                      </li>
                    </ul>
                  </div>
                </div>
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-medium">
                  Update Password
                </button>
              </form>
            </div>

            <!-- Account Information Section -->
            <div class="bg-gray-50 rounded-xl p-6">
              <h3 class="text-xl font-semibold text-gray-900 mb-4">Account Information</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                  <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($_SESSION['admission_name']); ?></p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                  <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($_SESSION['admission_email']); ?></p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Student ID</label>
                  <p class="text-gray-900 font-medium"><?php echo htmlspecialchars($_SESSION['student_id']); ?></p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Account Status</label>
                  <p class="text-green-600 font-medium">Active</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Online Payment Section -->
        <section id="payment-content" class="tab-panel hidden">
          <div class="bg-white/90 rounded-2xl shadow-2xl p-8 mb-8 border-t-8 border-blue-700">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
              <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Online Payment</h2>
            </div>
            
            <!-- Payment Methods Section -->
            <div class="bg-blue-50 rounded-xl p-6 mb-6">
              <h3 class="text-xl font-semibold text-blue-900 mb-4">Payment Methods</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Credit Card Payment -->
                <div class="bg-white rounded-lg p-4 border-2 border-blue-200 hover:border-blue-400 transition-colors cursor-pointer" onclick="selectPaymentMethod('card')">
                  <div class="flex items-center space-x-3">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <div>
                      <h4 class="font-semibold text-gray-900">Credit/Debit Card</h4>
                      <p class="text-sm text-gray-600">Visa, Mastercard, JCB</p>
                    </div>
                  </div>
                </div>

                <!-- GCash Payment -->
                <div class="bg-white rounded-lg p-4 border-2 border-blue-200 hover:border-blue-400 transition-colors cursor-pointer" onclick="selectPaymentMethod('gcash')">
                  <div class="flex items-center space-x-3">
                    <div class="h-8 w-8 bg-green-500 rounded flex items-center justify-center">
                      <span class="text-white font-bold text-sm">G</span>
                    </div>
                    <div>
                      <h4 class="font-semibold text-gray-900">GCash</h4>
                      <p class="text-sm text-gray-600">Mobile wallet payment</p>
                    </div>
                  </div>
                </div>

                <!-- GrabPay Payment -->
                <div class="bg-white rounded-lg p-4 border-2 border-blue-200 hover:border-blue-400 transition-colors cursor-pointer" onclick="selectPaymentMethod('grabpay')">
                  <div class="flex items-center space-x-3">
                    <div class="h-8 w-8 bg-green-600 rounded flex items-center justify-center">
                      <span class="text-white font-bold text-sm">G</span>
                    </div>
                    <div>
                      <h4 class="font-semibold text-gray-900">GrabPay</h4>
                      <p class="text-sm text-gray-600">GrabPay wallet</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Payment Form -->
            <div class="bg-white rounded-xl p-6 border border-gray-200">
              <h3 class="text-xl font-semibold text-gray-900 mb-4">Payment Details</h3>
              <form id="paymentForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount (PHP)</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="1" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  </div>
                  <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <input type="text" id="description" name="description" placeholder="Tuition fee payment" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  </div>
                </div>

                <!-- Card Details (shown when card is selected) -->
                <div id="cardDetails" class="hidden space-y-4">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label for="cardNumber" class="block text-sm font-medium text-gray-700 mb-2">Card Number</label>
                      <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                      <label for="cardHolder" class="block text-sm font-medium text-gray-700 mb-2">Cardholder Name</label>
                      <input type="text" id="cardHolder" name="cardHolder" placeholder="John Doe"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                  </div>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label for="expiryDate" class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                      <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                      <label for="cvv" class="block text-sm font-medium text-gray-700 mb-2">CVV</label>
                      <input type="text" id="cvv" name="cvv" placeholder="123"
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                  </div>
                </div>

                <!-- Mobile Payment Details (shown when GCash/GrabPay is selected) -->
                <div id="mobilePaymentDetails" class="hidden space-y-4">
                  <div>
                    <label for="mobileNumber" class="block text-sm font-medium text-gray-700 mb-2">Mobile Number</label>
                    <input type="tel" id="mobileNumber" name="mobileNumber" placeholder="+63 912 345 6789"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  </div>
                </div>

                <div class="flex justify-end space-x-4">
                  <button type="button" onclick="clearPaymentForm()" 
                          class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Clear
                  </button>
                  <button type="submit" id="payButton"
                          class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span id="payButtonText">Pay Now</span>
                    <span id="payButtonLoading" class="hidden">
                      <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      Processing...
                    </span>
                  </button>
                </div>
              </form>
            </div>

            <!-- Payment History -->
            <div class="bg-gray-50 rounded-xl p-6 mt-6">
              <h3 class="text-xl font-semibold text-gray-900 mb-4">Recent Payments</h3>
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-15</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Tuition Fee - Semester 1</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱25,000.00</td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                      </td>
                    </tr>
                    <tr>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-10</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Library Fee</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱500.00</td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>

  <script>
    // Global variables for enrollment management
    let allSectionsData = []; // Store all sections data for filtering
    
    function confirmStudentLogout() {
      Swal.fire({
        title: 'Logout',
        text: 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, logout',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (!result.isConfirmed) return;
        Swal.fire({
          title: 'Logging out...',
          text: 'Please wait while we save your progress.',
          allowOutsideClick: false,
          didOpen: () => { Swal.showLoading(); }
        });
        setTimeout(() => { window.location.href = '../handlers/logout.php'; }, 800);
      });
    }

    // Toggle password visibility function
    function togglePassword(fieldId) {
      const field = document.getElementById(fieldId);
      const icon = document.getElementById(fieldId + 'Icon');
      
      if (field.type === 'password') {
        field.type = 'text';
        // Show eye-slash icon (password visible)
        icon.innerHTML = `
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
        `;
      } else {
        field.type = 'password';
        // Show eye icon (password hidden)
        icon.innerHTML = `
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        `;
      }
    }

    // Password validation functions
    function validatePasswordRequirements(password) {
      const lengthCheck = document.getElementById('length-check');
      const uppercaseCheck = document.getElementById('uppercase-check');
      const lowercaseCheck = document.getElementById('lowercase-check');
      const numberCheck = document.getElementById('number-check');
      const specialCheck = document.getElementById('special-check');
      
      // Check length
      if (password.length >= 8) {
        lengthCheck.classList.add('text-green-600');
        lengthCheck.classList.remove('text-gray-500');
        lengthCheck.querySelector('span').textContent = '✓';
      } else {
        lengthCheck.classList.remove('text-green-600');
        lengthCheck.classList.add('text-gray-500');
        lengthCheck.querySelector('span').textContent = '•';
      }
      
      // Check uppercase
      if (/[A-Z]/.test(password)) {
        uppercaseCheck.classList.add('text-green-600');
        uppercaseCheck.classList.remove('text-gray-500');
        uppercaseCheck.querySelector('span').textContent = '✓';
      } else {
        uppercaseCheck.classList.remove('text-green-600');
        uppercaseCheck.classList.add('text-gray-500');
        uppercaseCheck.querySelector('span').textContent = '•';
      }
      
      // Check lowercase
      if (/[a-z]/.test(password)) {
        lowercaseCheck.classList.add('text-green-600');
        lowercaseCheck.classList.remove('text-gray-500');
        lowercaseCheck.querySelector('span').textContent = '✓';
      } else {
        lowercaseCheck.classList.remove('text-green-600');
        lowercaseCheck.classList.add('text-gray-500');
        lowercaseCheck.querySelector('span').textContent = '•';
      }
      
      // Check numbers
      if (/[0-9]/.test(password)) {
        numberCheck.classList.add('text-green-600');
        numberCheck.classList.remove('text-gray-500');
        numberCheck.querySelector('span').textContent = '✓';
      } else {
        numberCheck.classList.remove('text-green-600');
        numberCheck.classList.add('text-gray-500');
        numberCheck.querySelector('span').textContent = '•';
      }
      
      // Check special characters
      if (/[!@#$%^&*(),.?":{}|<>_-]/.test(password)) {
        specialCheck.classList.add('text-green-600');
        specialCheck.classList.remove('text-gray-500');
        specialCheck.querySelector('span').textContent = '✓';
      } else {
        specialCheck.classList.remove('text-green-600');
        specialCheck.classList.add('text-gray-500');
        specialCheck.querySelector('span').textContent = '•';
      }
    }

    function validatePassword(password) {
      const errors = [];
      const specialChar = /[!@#$%^&*(),.?":{}|<>_-]/;
      const upper = /[A-Z]/;
      const lower = /[a-z]/;
      const number = /[0-9]/;
      
      if (password.length < 8) {
        errors.push('Password must be at least 8 characters long.');
      }
      if (!specialChar.test(password)) {
        errors.push('Password must contain at least one special character.');
      }
      if (!upper.test(password)) {
        errors.push('Password must contain at least one uppercase letter.');
      }
      if (!lower.test(password)) {
        errors.push('Password must contain at least one lowercase letter.');
      }
      if (!number.test(password)) {
        errors.push('Password must contain at least one number.');
      }
      
      return {
        isValid: errors.length === 0,
        errors: errors
      };
    }

    // Settings password change functionality
    document.addEventListener('DOMContentLoaded', function() {
      const changePasswordForm = document.getElementById('changePasswordForm');
      const newPasswordInput = document.getElementById('newPassword');
      
      // Real-time password validation
      if (newPasswordInput) {
        newPasswordInput.addEventListener('input', function() {
          validatePasswordRequirements(this.value);
        });
      }
      
      if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', function(e) {
          e.preventDefault();
          
          const currentPassword = document.getElementById('currentPassword').value;
          const newPassword = document.getElementById('newPassword').value;
          const confirmPassword = document.getElementById('confirmPassword').value;
          
          // Enhanced password validation
          const validationResult = validatePassword(newPassword);
          if (!validationResult.isValid) {
            Swal.fire({
              icon: 'error',
              title: 'Password Requirements Not Met',
              html: '<ul style="text-align:left; padding-left: 1.2em;">' + 
                    validationResult.errors.map(function(e) {
                      return '<li>' + e + '</li>';
                    }).join('') + '</ul>'
            });
            return;
          }
          
          if (newPassword !== confirmPassword) {
            Swal.fire({
              icon: 'error',
              title: 'Passwords Do Not Match',
              text: 'Please make sure your new passwords match.'
            });
            return;
          }
          
          // Show loading
          Swal.fire({
            title: 'Changing Password...',
            text: 'Please wait while we update your password.',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
          
          // Submit password change
          fetch('../handlers/change_student_password_settings.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({
              currentPassword: currentPassword,
              newPassword: newPassword
            })
          })
          .then(response => response.json())
          .then(data => {
            if (data.status === 'success') {
              Swal.fire({
                icon: 'success',
                title: 'Password Changed Successfully!',
                text: 'Your password has been updated.',
                timer: 2000,
                showConfirmButton: false
              }).then(() => {
                // Clear form
                changePasswordForm.reset();
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Failed to change password. Please try again.'
              });
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'An unexpected error occurred. Please try again.'
            });
          });
        });
      }
    });
  </script>

  <script>
    // Tab functionality
    function showTab(tabName) {
      // Hide all tab panels
      const tabPanels = document.querySelectorAll('.tab-panel');
      tabPanels.forEach(panel => {
        panel.classList.add('hidden');
      });

      // Remove active class from all nav tabs
      const navTabs = document.querySelectorAll('.nav-tab');
      navTabs.forEach(tab => {
        tab.classList.remove('bg-blue-800', 'font-semibold');
        tab.classList.add('hover:bg-blue-800');
      });

      // Show selected tab panel
      const selectedPanel = document.getElementById(tabName + '-content');
      if (selectedPanel) {
        selectedPanel.classList.remove('hidden');
      }

      // Add active class to clicked nav tab
      const activeTab = document.querySelector(`[data-tab="${tabName}"]`);
      if (activeTab) {
        activeTab.classList.add('bg-blue-800', 'font-semibold');
        activeTab.classList.remove('hover:bg-blue-800');
      }
    }

    // Enrollment Functions
    function showEnrollmentSections() {
      const modal = document.getElementById('enrollmentModal');
      const loadingDiv = document.getElementById('loading-sections');
      const filterContainer = document.getElementById('sections-filter-container');
      const studentTypeInfo = document.getElementById('student-type-info-container');
      
      if (modal) {
        modal.classList.remove('hidden');
        loadingDiv.classList.remove('hidden');
        filterContainer.classList.add('hidden');
        studentTypeInfo.classList.add('hidden');
        
        // Load enrollment sections
        loadEnrollmentSections();
      }
    }

    function closeEnrollmentModal() {
      const modal = document.getElementById('enrollmentModal');
      if (modal) {
        modal.classList.add('hidden');
      }
    }

    function showEnrollmentForm(sectionId) {
      const formModal = document.getElementById('enrollmentFormModal');
      if (formModal) {
        formModal.classList.remove('hidden');
        populateEnrollmentForm(sectionId);
      }
    }

    function closeEnrollmentFormModal() {
      const formModal = document.getElementById('enrollmentFormModal');
      if (formModal) {
        formModal.classList.add('hidden');
      }
    }

    function populateEnrollmentForm(sectionId) {
      console.log('Populating enrollment form for section:', sectionId);
      
      // Fetch section details and subjects
      fetch(`../handlers/get_section_subjects.php?section_id=${sectionId}`)
      .then(response => response.json())
              .then(data => {
          console.log('Section data received:', data);
          console.log('Fees data:', data.fees);
          console.log('Fee types:', {
            tuition_fee: typeof data.fees?.tuition_fee,
            laboratory_fee: typeof data.fees?.laboratory_fee,
            miscellaneous_fee: typeof data.fees?.miscellaneous_fee,
            installment_charge: typeof data.fees?.installment_charge
          });
          
          if (data.status === 'success') {
          // Populate student information
          document.getElementById('studentNumber').textContent = data.student.student_number || 'N/A';
          document.getElementById('familyName').textContent = data.student.last_name || 'N/A';
          document.getElementById('givenName').textContent = data.student.first_name || 'N/A';
          document.getElementById('middleName').textContent = data.student.middle_name || 'N/A';
          document.getElementById('gradeLevel').textContent = data.section.year_level || 'N/A';
          document.getElementById('studentAddress').textContent = data.student.address || 'N/A';
          document.getElementById('studentContact').textContent = data.student.cellphone || 'N/A';
          document.getElementById('studentGender').textContent = data.student.gender || 'N/A';
          document.getElementById('studentSemester').textContent = data.section.semester || 'N/A';
          document.getElementById('schoolYear').textContent = data.section.academic_year || '2025-2026';
          
          // Populate subjects table
          const subjectsTable = document.getElementById('enrolledSubjectsTable');
          
          // Clear the table completely to prevent duplicates
          subjectsTable.innerHTML = '';
          
          if (data.subjects && data.subjects.length > 0) {
            // Since we fixed the database duplicates, we can directly use the subjects
            data.subjects.forEach(subject => {
              const row = document.createElement('tr');
              row.className = 'text-center hover:bg-gray-50';
              row.innerHTML = `
                <td class="border border-gray-300 px-3 py-2">${subject.subject_code || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.subject_name || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.units || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.type || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.days || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.start_time || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.end_time || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${data.section.section_code || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.room || 'N/A'}</td>
                <td class="border border-gray-300 px-3 py-2">${subject.instructor || 'N/A'}</td>
              `;
              subjectsTable.appendChild(row);
            });
          } else {
            // No subjects found
            const row = document.createElement('tr');
            row.innerHTML = '<td colspan="10" class="border border-gray-300 px-3 py-2 text-center text-gray-500">No subjects found for this section</td>';
            subjectsTable.appendChild(row);
          }
          
          // Update total units
          document.getElementById('totalUnits').textContent = data.total_units || 0;
          
          // Update fee information from the fees data
          if (data.fees) {
            // Ensure all fee values are converted to numbers before calling toFixed
            const tuitionFee = Number(data.fees.tuition_fee || 0);
            const laboratoryFee = Number(data.fees.laboratory_fee || 0);
            const miscellaneousFee = Number(data.fees.miscellaneous_fee || 0);
            const installmentCharge = Number(data.fees.installment_charge || 0);
            const cashTotal = Number(data.fees.cash_total || 0);
            const installmentTotal = Number(data.fees.installment_total || 0);
            
            document.getElementById('tuition-fee').textContent = `₱${tuitionFee.toFixed(2)}`;
            document.getElementById('laboratory-fee').textContent = `₱${laboratoryFee.toFixed(2)}`;
            document.getElementById('miscellaneous-fee').textContent = `₱${miscellaneousFee.toFixed(2)}`;
            document.getElementById('installment-charge').textContent = `₱${installmentCharge.toFixed(2)}`;
            
            // Use the calculated totals from backend
            document.getElementById('cash-total').textContent = `₱${cashTotal.toFixed(2)}`;
            document.getElementById('installment-total').textContent = `₱${installmentTotal.toFixed(2)}`;
          } else {
            // Fallback to section data if fees not available
            document.getElementById('tuition-fee').textContent = `₱${data.section.tuition_fee || '0.00'}`;
            document.getElementById('laboratory-fee').textContent = `₱${data.section.laboratory_fee || '0.00'}`;
            document.getElementById('miscellaneous-fee').textContent = `₱${data.section.miscellaneous_fee || '0.00'}`;
            document.getElementById('installment-charge').textContent = `₱${data.section.installment_charge || '0.00'}`;
            
            // Calculate totals
            const tuitionFee = parseFloat(data.section.tuition_fee || 0);
            const laboratoryFee = parseFloat(data.section.laboratory_fee || 0);
            const miscellaneousFee = parseFloat(data.section.miscellaneous_fee || 0);
            const installmentCharge = parseFloat(data.section.installment_charge || 0);
            
            const cashTotal = tuitionFee + laboratoryFee + miscellaneousFee;
            const installmentTotal = cashTotal + installmentCharge;
            
            document.getElementById('cash-total').textContent = `₱${cashTotal.toFixed(2)}`;
            document.getElementById('installment-total').textContent = `₱${installmentTotal.toFixed(2)}`;
          }
          
          // Store section data for form submission
          document.getElementById('enrollmentFormModal').setAttribute('data-section-id', sectionId);
          console.log('Stored section ID:', sectionId);
          console.log('Section data:', data.section);
          
        } else {
          console.error('Error fetching section data:', data.message);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.message || 'Failed to load section details.'
          });
        }
      })
      .catch(error => {
        console.error('Error fetching section data:', error);
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'An unexpected error occurred while loading section details.'
        });
      });
    }

    function submitPreEnrollment() {
      // Get the section ID from the modal
      const sectionId = document.getElementById('enrollmentFormModal').getAttribute('data-section-id');
      
      console.log('Submitting pre-enrollment for section ID:', sectionId);
      
      if (!sectionId) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Section information not found. Please try again.'
        });
        return;
      }
      
      // Create form data with section information
      const formData = new FormData();
      formData.append('section_id', sectionId);
      formData.append('action', 'pre_enroll');
      
      console.log('Form data being sent:', {
        section_id: sectionId,
        action: 'pre_enroll'
      });
      
      Swal.fire({
        title: 'Submitting Pre-Enrollment...',
        text: 'Please wait while we process your enrollment.',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      fetch('../handlers/submit_pre_enrollment.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Pre-Enrollment Submitted!',
            text: 'Your pre-enrollment has been submitted successfully. Please wait for registrar/admin approval.',
            confirmButtonText: 'OK'
          }).then(() => {
            closeEnrollmentFormModal();
            // Refresh enrollment status
            fetchEnrollmentStatus();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.message || 'Failed to submit pre-enrollment. Please try again.'
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'An unexpected error occurred. Please try again.'
        });
      });
    }

    function generateEnrollmentCertificate(enrollmentId) {
      console.log('Generating certificate for enrollment ID:', enrollmentId);
      
      fetch(`../handlers/get_enrollment_certificate.php?enrollment_id=${enrollmentId}`)
      .then(response => {
        console.log('Certificate response status:', response.status);
        console.log('Certificate response headers:', response.headers);
        return response.json();
      })
      .then(data => {
        console.log('Certificate response data:', data);
        console.log('Certificate data type:', typeof data);
        console.log('Certificate data keys:', Object.keys(data));
        
        if (data.status === 'success') {
          console.log('Certificate data to display:', data.certificate);
          showEnrollmentCertificate(data.certificate);
        } else {
          console.error('Certificate error:', data.message);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.message || 'Failed to generate certificate.'
          });
        }
      })
      .catch(error => {
        console.error('Certificate fetch error:', error);
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'An unexpected error occurred.'
        });
      });
    }

    function showEnrollmentCertificate(certificateData) {
      console.log('Certificate data received:', certificateData);
      console.log('Certificate data type:', typeof certificateData);
      console.log('Certificate data keys:', Object.keys(certificateData));
      console.log('Student data:', certificateData.student);
      console.log('Academic data:', certificateData.academic);
      console.log('Enrollment data:', certificateData.enrollment);
      console.log('Subjects data:', certificateData.subjects);
      console.log('Fees data:', certificateData.fees);
      
      const modal = document.createElement('div');
      modal.id = 'certificateModal';
      modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
      modal.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-7xl w-full max-h-[95vh] overflow-y-auto">
          <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <h3 class="text-2xl font-bold text-blue-900">PRE-ENROLLMENT CERTIFICATE</h3>
              <button onclick="closeCertificateModal()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>
          
          <div class="p-6">
          
          <!-- Institution Header -->
          <div class="text-center mb-6 border-b-2 border-blue-900 pb-4">
            <h1 class="text-2xl font-bold text-blue-900 mb-2">NATIONAL COLLEGE OF SCIENCE AND TECHNOLOGY</h1>
            <p class="text-gray-600 mb-1">Amafel Building, Aguinaldo Highway, Dasmarinas, Cavite 4114</p>
            <p class="text-gray-600 mb-2">www.ncst.edu.ph</p>
            <h2 class="text-xl font-semibold text-blue-700">PRE-ENROLLMENT CERTIFICATE</h2>
            <p class="text-sm text-gray-500">Reference: ${certificateData.enrollment?.id || '1'}</p>
          </div>
          
          <!-- Unified Student Information + Enrolled Subjects Table -->
          <div class="mb-6">
            <div class="overflow-x-auto">
              <table class="w-full border-collapse border border-gray-300 bg-white rounded-lg">
                <tbody class="text-sm">
                  <!-- Top info rows use 10 total columns to align with subjects table -->
                  <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Student No</th>
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Family Name</th>
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Given name</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Middle name</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Course code</th>
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Year Level</th>
                  </tr>
                  <tr class="text-center">
                    <td class="border border-gray-300 px-3 py-2" colspan="2">${certificateData.student?.student_number || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2" colspan="2">${certificateData.student?.family_name || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2" colspan="2">${certificateData.student?.given_name || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2">${certificateData.student?.middle_name || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2">${certificateData.academic?.course_code || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2" colspan="2">${certificateData.academic?.grade_level || 'N/A'}</td>
                  </tr>
                  <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="4">Address</th>
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">Contact No.</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Gender</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Semester</th>
                    <th class="border border-gray-300 px-3 py-2 text-center" colspan="2">SY</th>
                  </tr>
                  <tr class="text-center">
                    <td class="border border-gray-300 px-3 py-2" colspan="4">${certificateData.student?.address || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2" colspan="2">${certificateData.student?.contact_no || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2">${certificateData.student?.gender || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2">${certificateData.academic?.semester || 'N/A'}</td>
                    <td class="border border-gray-300 px-3 py-2" colspan="2">${certificateData.academic?.school_year || 'N/A'}</td>
                  </tr>
                  <!-- Subjects header inside same table -->
                  <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-3 py-2 text-center">Code</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Description</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Units</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Type</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Days</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Start</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">End</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Section</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Room</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Instructor</th>
                  </tr>
                </tbody>
                <tbody>
                  ${certificateData.subjects && certificateData.subjects.length > 0 ? 
                    certificateData.subjects.map(subject => `
                      <tr class="text-center">
                        <td class="border border-gray-300 px-3 py-2">${subject.subject_code || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.subject_name || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.units || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.type || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.days || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.start_time || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.end_time || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${certificateData.enrollment?.section_code || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.room || 'N/A'}</td>
                        <td class="border border-gray-300 px-3 py-2">${subject.instructor || 'N/A'}</td>
                      </tr>
                    `).join('') : 
                    '<tr><td colspan="10" class="border border-gray-300 px-3 py-8 text-center text-gray-500">No subjects found</td></tr>'
                  }
                </tbody>
                <tfoot>
                  <tr>
                    <td class="border border-gray-300 px-3 py-2 text-right font-semibold" colspan="10">Total Units: ${certificateData.subjects ? certificateData.subjects.reduce((sum, subject) => sum + (parseFloat(subject.units) || 0), 0).toFixed(2) : '0.00'}</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
          
          <!-- Assessment of Fees -->
          <div class="mt-8 flex">
            <div class="bg-white rounded-lg border border-gray-300 overflow-hidden w-full max-w-xl">
              <div class="border-b border-gray-300 px-4 py-2 bg-gray-50 font-semibold">Assessment of Fees</div>
              <table class="w-full border-collapse text-sm">
                <thead>
                  <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">Fee</th>
                    <th class="border border-gray-300 px-3 py-2 text-right">Amount</th>
                  </tr>
                </thead>
                <tbody class="text-sm">
                  <tr>
                    <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2 font-semibold">Cash</td>
                    <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2"></td>
                  </tr>
                  <tr>
                    <td class="border border-gray-300 px-3 py-2">Tuition Fee</td>
                    <td class="border border-gray-300 px-3 py-2 text-right w-40">₱${(Number(certificateData.fees?.tuition_fee || 0)).toFixed(2)}</td>
                  </tr>
                  <tr>
                    <td class="border border-gray-300 px-3 py-2">Laboratory Fee</td>
                    <td class="border border-gray-300 px-3 py-2 text-right w-40">₱${(Number(certificateData.fees?.laboratory_fee || 0)).toFixed(2)}</td>
                  </tr>
                  <tr>
                    <td class="border border-gray-300 px-3 py-2">Miscellaneous</td>
                    <td class="border border-gray-300 px-3 py-2 text-right w-40">₱${(Number(certificateData.fees?.miscellaneous_fee || 0)).toFixed(2)}</td>
                  </tr>
                  <tr class="bg-gray-50">
                    <td class="border border-gray-300 px-3 py-2 text-right font-semibold">Cash Total:</td>
                    <td class="border border-gray-300 px-3 py-2 text-right font-semibold w-40">₱${(Number(certificateData.fees?.cash_total || 0)).toFixed(2)}</td>
                  </tr>
                  <tr>
                    <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2 font-semibold">Installment</td>
                    <td class="border border-gray-300 border-t-2 border-gray-500 px-3 py-2"></td>
                  </tr>
                  <tr>
                    <td class="border border-gray-300 px-3 py-2">Installment Charge</td>
                    <td class="border border-gray-300 px-3 py-2 text-right w-40">₱${(Number(certificateData.fees?.installment_charge || 0)).toFixed(2)}</td>
                  </tr>
                  <tr class="bg-gray-50">
                    <td class="border border-gray-300 px-3 py-2 text-right font-semibold">Installment Total:</td>
                    <td class="border border-gray-300 px-3 py-2 text-right font-semibold w-40">₱${(Number(certificateData.fees?.installment_total || 0)).toFixed(2)}</td>
                  </tr>
                </tbody>
              </table>
              <div class="px-3 py-2 text-[11px] text-gray-800 border border-gray-300 bg-white mt-2">
              Note: Installment charge does not apply to full-payment transaction(s).
              </div>
            </div>
          </div>
          
          <!-- Footer -->
          <div class="mt-6 text-center text-sm text-gray-600 border-t pt-4">
            <p><strong>Pre-Enrollment Date:</strong> ${new Date(certificateData.enrollment?.enrollment_date || Date.now()).toLocaleDateString('en-GB')}</p>
            <p><strong>Status:</strong> Pre-Enrolled (Pending Approval)</p>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex justify-between items-center pt-4 border-t border-gray-200">
            <button onclick="closeCertificateModal()" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
              Close
            </button>
            <button onclick="closeCertificateModal()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
              Print Certificate
            </button>
          </div>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
    }

    function closeCertificateModal() {
      const modal = document.getElementById('certificateModal');
      if (modal) modal.remove();
    }

    function loadEnrollmentSections() {
      fetch('../handlers/get_enrollment_sections.php')
      .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text().then(text => {
          console.log('Raw response text:', text);
          try {
            return JSON.parse(text);
          } catch (e) {
            console.error('JSON parse error:', e);
            console.error('Raw text that failed to parse:', text);
            throw new Error('Invalid JSON response from server');
          }
        });
      })
      .then(data => {
        console.log('Enrollment sections data received:', data); // Debug log
        
        const loadingDiv = document.getElementById('loading-sections');
        const filterContainer = document.getElementById('sections-filter-container');
        const studentTypeInfo = document.getElementById('student-type-info-container');
        const studentTypeInfoText = document.getElementById('student-type-info');
        
        if (loadingDiv) loadingDiv.classList.add('hidden');
        if (filterContainer) filterContainer.classList.remove('hidden');
        if (studentTypeInfo) studentTypeInfo.classList.remove('hidden');
        
        if (data.status === 'success') {
          console.log('Sections to render:', data.sections); // Debug log
          console.log('Sections count:', data.sections.length); // Debug log
          console.log('Student type:', data.student_type); // Debug log
          if (data.debug) {
            console.log('Backend debug info:', data.debug); // Debug log
          }
          
          // Show/hide year filter based on student type
          const yearFilterContainer = document.getElementById('year-filter-container');
          const yearFilterMessage = document.getElementById('year-filter-message');
          
          if (yearFilterContainer) {
            if (data.student_type === 'transferee') {
              yearFilterContainer.classList.remove('hidden');
              if (yearFilterMessage) yearFilterMessage.classList.add('hidden');
              console.log('Year filter shown for transferee student');
            } else {
              yearFilterContainer.classList.add('hidden');
              if (yearFilterMessage) yearFilterMessage.classList.remove('hidden');
              console.log('Year filter hidden for freshman student');
            }
          }
          
          renderSections(data.sections);
          // Re-initialize filters after sections are loaded
          initializeFilters();
          if (studentTypeInfoText) {
            studentTypeInfoText.textContent = `You are enrolled as a ${data.student_type} student.`;
          }
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.message || 'Failed to load enrollment sections.'
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        console.error('Error details:', {
          message: error.message,
          stack: error.stack,
          response: error.response
        });
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'An unexpected error occurred while loading sections. Please check the console for details.'
        });
      });
    }

    function renderSections(sections) {
      console.log('renderSections called with:', sections); // Debug log
      
      // Store sections data globally for filtering
      allSectionsData = [...sections];
      
      const container = document.getElementById('sections-container');
      if (!container) {
        console.error('sections-container not found!'); // Debug log
        return;
      }
      
      container.innerHTML = '';
      
      if (sections.length === 0) {
        console.log('No sections to display'); // Debug log
        container.classList.add('hidden');
        container.innerHTML = `
          <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No sections available</h3>
            <p class="mt-1 text-sm text-gray-500">There are currently no enrollment sections available for your year level.</p>
          </div>
        `;
        return;
      }
      
      console.log(`Rendering ${sections.length} sections`); // Debug log
      
      // Show the container when we have sections
      container.classList.remove('hidden');
      
      // Show statistics container
      const statsContainer = document.getElementById('sections-stats');
      if (statsContainer) {
        statsContainer.classList.remove('hidden');
      }
      
      // Group sections by year level
      const sectionsByYear = {};
      sections.forEach(section => {
        console.log('Section year_level:', section.year_level, 'Type:', typeof section.year_level);
        const yearLevel = section.year_level || 1;
        console.log('Processed yearLevel:', yearLevel, 'Type:', typeof yearLevel);
        if (!sectionsByYear[yearLevel]) {
          sectionsByYear[yearLevel] = [];
        }
        sectionsByYear[yearLevel].push(section);
      });
      
      // Render sections grouped by year level
      Object.keys(sectionsByYear).sort().forEach(yearLevel => {
        const yearSections = sectionsByYear[yearLevel];
        console.log('Processing yearLevel:', yearLevel, 'Type:', typeof yearLevel, 'Length:', yearLevel.length);
        const yearText = getYearLevelText(yearLevel);
        console.log('Generated yearText:', yearText);
        console.log('Circle display value:', yearLevel.toString().replace(/\D/g, ''));
        
        // Create year level header
        const yearHeader = document.createElement('div');
        yearHeader.className = 'mb-6';
        yearHeader.innerHTML = `
          <div class="flex items-center space-x-3 mb-4">
            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
              <span class="text-white font-bold text-sm">${yearLevel}</span>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-gray-900">${yearText}</h3>
              <p class="text-sm text-gray-600">${yearSections.length} sections available</p>
            </div>
          </div>
        `;
        container.appendChild(yearHeader);
        
        // Create sections for this year level
        yearSections.forEach((section, index) => {
          console.log(`Creating section ${index + 1} for year ${yearLevel}:`, section); // Debug log
          const sectionElement = createSectionElement(section);
          container.appendChild(sectionElement);
        });
      });
      
      updateSectionsStatistics(sections);
    }

    function createSectionElement(section) {
      const div = document.createElement('div');
      div.className = 'bg-white rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden';
      
      // Add data attributes for filtering
      div.dataset.scheduleType = section.schedule_type || '';
      div.dataset.yearLevel = section.year_level || '';
      div.dataset.sectionCode = section.section_code || '';
      div.dataset.sectionName = section.section_name || '';
      
      // Determine header color based on schedule type
      let headerColor = 'from-blue-50 to-indigo-50';
      let headerTextColor = 'text-blue-900';
      let iconBgColor = 'bg-blue-100';
      let iconColor = 'text-blue-600';
      
      if (section.schedule_type && section.schedule_type.toLowerCase().includes('afternoon')) {
        headerColor = 'from-orange-500 to-orange-600';
        headerTextColor = 'text-white';
        iconBgColor = 'bg-orange-100';
        iconColor = 'text-orange-600';
      } else if (section.schedule_type && section.schedule_type.toLowerCase().includes('evening')) {
        headerColor = 'from-purple-500 to-purple-600';
        headerTextColor = 'text-white';
        iconBgColor = 'bg-purple-100';
        iconColor = 'text-purple-600';
      } else if (section.schedule_type && section.schedule_type.toLowerCase().includes('morning')) {
        headerColor = 'from-yellow-500 to-yellow-600';
        headerTextColor = 'text-white';
        iconBgColor = 'bg-yellow-100';
        iconColor = 'text-yellow-600';
      }
      
      div.innerHTML = `
        <!-- Section Header -->
        <div class="bg-gradient-to-r ${headerColor} p-6 border-b border-gray-100">
          <div class="flex justify-between items-start">
            <div class="flex-1">
              <div class="flex items-center space-x-3 mb-2">
                <div class="bg-blue-100 p-2 rounded-lg">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-xl font-bold ${headerTextColor}">${section.section_code}</h3>
                  <p class="text-sm ${headerTextColor === 'text-white' ? 'text-orange-100' : 'text-gray-600'}">${section.section_name || 'Section'}</p>
                </div>
              </div>
              <div class="flex items-center space-x-4 text-sm ${headerTextColor === 'text-white' ? 'text-orange-100' : 'text-gray-600'}">
                <span class="flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  ${section.schedule_type} Schedule
                </span>
                <span class="flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                  </svg>
                  Year ${section.year_level_text || getYearLevelText(section.year_level)}, Semester ${section.semester}
                </span>
              </div>
            </div>
            <div class="text-right">
              <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${section.available_slots > 0 ? 'bg-white bg-opacity-20 text-white' : 'bg-red-100 text-red-800'}">
                <span class="w-2 h-2 rounded-full ${section.available_slots > 0 ? 'bg-white' : 'bg-red-400'} mr-2"></span>
                ${section.available_slots > 0 ? `${section.available_slots} slots available` : 'Section Full'}
              </div>
            </div>
          </div>
        </div>

        <!-- Section Content -->
        <div class="p-6">
          <!-- Key Information Grid -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gray-50 rounded-xl p-4">
              <div class="flex items-center">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-gray-600">Schedule</p>
                  <p class="text-lg font-semibold text-gray-900">${section.schedule}</p>
                </div>
              </div>
            </div>
            
            <div class="bg-gray-50 rounded-xl p-4">
              <div class="flex items-center">
                <div class="bg-green-100 p-2 rounded-lg mr-3">
                  <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-gray-600">Total Units</p>
                  <p class="text-lg font-semibold text-gray-900">${section.total_units || 0}</p>
                </div>
              </div>
            </div>
            
            <div class="bg-gray-50 rounded-xl p-4">
              <div class="flex items-center">
                <div class="bg-purple-100 p-2 rounded-lg mr-3">
                  <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-gray-600">Subjects</p>
                  <p class="text-lg font-semibold text-gray-900">${section.subjects ? section.subjects.length : 0}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Subjects Table -->
          ${section.subjects && section.subjects.length > 0 ? `
            <div class="mb-6">
              <h4 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Subject Schedule
              </h4>
              <div class="text-right mb-3">
                <span class="text-green-600 font-medium">${section.subjects.length} Subjects</span>
              </div>
              <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">SUBJECT</th>
                      <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">DAYS</th>
                      <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">TIME</th>
                      <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">UNITS</th>
                      <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-200">STATUS</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    ${section.subjects.map(subject => `
                      <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 border-b border-gray-100">
                          ${subject.subject_code || 'N/A'} ${subject.subject_name || subject.subject_description || 'N/A'}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 border-b border-gray-100">
                          ${subject.days || 'TBA'}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 border-b border-gray-100">
                          ${subject.start_time && subject.end_time ? 
                            `${subject.start_time} to ${subject.end_time}` : 
                            '<span class="text-gray-400">TBA</span>'
                          }
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 border-b border-gray-100">
                          ${subject.units || 0}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 border-b border-gray-100">
                          <span class="inline-flex items-center text-green-600">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Available
                          </span>
                        </td>
                      </tr>
                    `).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          ` : `
            <div class="text-center py-8">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <h3 class="mt-2 text-sm font-medium text-gray-900">No subjects available</h3>
              <p class="mt-1 text-sm text-gray-500">This section has no subjects assigned yet.</p>
            </div>
          `}

          <!-- Action Button -->
          <div class="flex justify-between items-center pt-4 border-t border-gray-100">
            <div class="text-sm text-gray-600">
              <span>${section.subjects ? section.subjects.length : 0} Subjects</span>
              <span class="mx-2">•</span>
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ${section.schedule_type}
              </span>
            </div>
            <button onclick="showEnrollmentForm('${section.id}')" 
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 ${section.available_slots > 0 ? '' : 'opacity-50 cursor-not-allowed'}"
                    ${section.available_slots > 0 ? '' : 'disabled'}>
              <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
              ${section.available_slots > 0 ? 'Enroll Now' : 'Section Full'}
            </button>
          </div>
        </div>
      `;
      return div;
    }

    function getYearLevelText(yearLevel) {
      // If yearLevel is already formatted (contains "Year"), return it as is
      if (typeof yearLevel === 'string' && yearLevel.includes('Year')) {
        return yearLevel;
      }
      
      // Extract just the number if it's something like "1st Year"
      const numericYear = yearLevel.toString().replace(/\D/g, '');
      
      switch (numericYear) {
        case '1': return '1st Year';
        case '2': return '2nd Year';
        case '3': return '3rd Year';
        case '4': return '4th Year';
        default: return `${numericYear}st Year`;
      }
    }

    function updateSectionsStatistics(sections) {
      console.log('updateSectionsStatistics called with sections:', sections);
      console.log('Sections array length:', sections.length);
      
      const totalSections = sections.length;
      const availableSections = sections.filter(s => s.available_slots > 0).length;
      const totalSlots = sections.reduce((sum, s) => sum + s.available_slots, 0);
      
      console.log('Calculated values:', {
        totalSections,
        availableSections,
        totalSlots
      });
      
      // Update the statistics display
      const totalSectionsElement = document.getElementById('total-sections');
      const totalSubjectsElement = document.getElementById('total-subjects');
      const scheduleTypesElement = document.getElementById('schedule-types');
      const readySectionsElement = document.getElementById('ready-sections');
      
      if (totalSectionsElement) totalSectionsElement.textContent = totalSections;
      if (totalSubjectsElement) totalSubjectsElement.textContent = sections.reduce((sum, s) => sum + (s.subjects ? s.subjects.length : 0), 0);
      if (scheduleTypesElement) scheduleTypesElement.textContent = new Set(sections.map(s => s.schedule_type)).size;
      if (readySectionsElement) readySectionsElement.textContent = availableSections;
      
      console.log(`Sections loaded: ${totalSections} total, ${availableSections} available, ${totalSlots} total slots`);
    }

    function initializeFilters() {
      console.log('initializeFilters called!');
      const scheduleFilter = document.getElementById('schedule-filter');
      const yearFilter = document.getElementById('year-filter');
      const searchInput = document.getElementById('section-search');
      const clearButton = document.getElementById('clear-filters');
      
      console.log('Filter elements found:', {
        scheduleFilter: !!scheduleFilter,
        yearFilter: !!yearFilter,
        searchInput: !!searchInput,
        clearButton: !!clearButton
      });
      
      if (scheduleFilter) {
        scheduleFilter.addEventListener('change', filterSections);
        console.log('Schedule filter event listener attached');
      }
      if (yearFilter) {
        yearFilter.addEventListener('change', filterSections);
        console.log('Year filter event listener attached');
      }
      if (searchInput) {
        searchInput.addEventListener('input', filterSections);
        console.log('Search input event listener attached');
      }
      if (clearButton) {
        clearButton.addEventListener('click', clearFilters);
        console.log('Clear button event listener attached');
      }
      
      // Initially hide year filter (will be shown/hidden based on student type)
      const yearFilterContainer = document.getElementById('year-filter-container');
      const yearFilterMessage = document.getElementById('year-filter-message');
      
      if (yearFilterContainer) {
        yearFilterContainer.classList.add('hidden');
      }
      if (yearFilterMessage) {
        yearFilterMessage.classList.add('hidden');
      }
    }

    function filterSections() {
      console.log('filterSections function called! Timestamp:', new Date().toLocaleTimeString());
      const scheduleFilter = document.getElementById('schedule-filter');
      const yearFilter = document.getElementById('year-filter');
      const searchInput = document.getElementById('section-search');
      const yearFilterContainer = document.getElementById('year-filter-container');
      
      const scheduleValue = scheduleFilter ? scheduleFilter.value : '';
      const yearValue = (yearFilter && yearFilterContainer && !yearFilterContainer.classList.contains('hidden')) ? yearFilter.value : '';
      const searchValue = searchInput ? searchInput.value.toLowerCase() : '';
      
      console.log('Filtering sections by:', { scheduleValue, yearValue, searchValue });
      
      // Get only actual section elements (not year level headers)
      const sectionElements = document.querySelectorAll('#sections-container > div[data-section-code]');
      
      // Debug: Log all dataset values
      console.log('All section dataset values:');
      sectionElements.forEach(el => {
        console.log(`Section ${el.dataset.sectionCode}: scheduleType="${el.dataset.scheduleType}", yearLevel="${el.dataset.yearLevel}"`);
      });
      
      let hiddenCount = 0;
      let shownCount = 0;
      
      sectionElements.forEach(sectionElement => {
        let shouldShow = true;
        
        // Debug: Log what we're comparing
        console.log('Section element:', sectionElement.dataset.sectionCode);
        console.log('Schedule type from dataset:', sectionElement.dataset.scheduleType);
        console.log('Schedule value from filter:', scheduleValue);
        
        // Filter by schedule type
        if (scheduleValue) {
          const sectionScheduleType = sectionElement.dataset.scheduleType || '';
          // Check if the section's schedule type contains the filter value
          if (!sectionScheduleType.toLowerCase().includes(scheduleValue.toLowerCase())) {
            console.log('Hiding section due to schedule type mismatch');
            shouldShow = false;
          }
        }
        
        // Filter by year level (only if year filter is visible)
        if (yearValue && sectionElement.dataset.yearLevel !== yearValue) {
          shouldShow = false;
        }
        
        // Filter by search text
        if (searchValue) {
          const sectionText = sectionElement.textContent.toLowerCase();
          if (!sectionText.includes(searchValue)) {
            shouldShow = false;
          }
        }
        
        // Show/hide section based on filters
        if (shouldShow) {
          sectionElement.style.display = 'block';
          shownCount++;
        } else {
          sectionElement.style.display = 'none';
          hiddenCount++;
        }
      });
      
      console.log(`Filter result: ${shownCount} sections shown, ${hiddenCount} sections hidden`);
      
      // Update statistics after filtering
      console.log('Calling updateFilteredStatistics after filtering');
      updateFilteredStatistics();
    }

    function clearFilters() {
      const scheduleFilter = document.getElementById('schedule-filter');
      const yearFilter = document.getElementById('year-filter');
      const searchInput = document.getElementById('section-search');
      const yearFilterContainer = document.getElementById('year-filter-container');
      
      if (scheduleFilter) scheduleFilter.value = '';
      if (yearFilter && yearFilterContainer && !yearFilterContainer.classList.contains('hidden')) {
        yearFilter.value = '';
      }
      if (searchInput) searchInput.value = '';
      
      // Show all sections (only actual section elements, not year level headers)
      const sectionElements = document.querySelectorAll('#sections-container > div[data-section-code]');
      sectionElements.forEach(sectionElement => {
        sectionElement.style.display = 'block';
      });
      
      // Update statistics
      updateFilteredStatistics();
      
      // Log the clear action
      console.log('Filters cleared');
    }

    function updateFilteredStatistics() {
      console.log('updateFilteredStatistics called');
      // Only count actual section elements that are visible (display: block)
      const allSectionElements = document.querySelectorAll('#sections-container > div[data-section-code]');
      const visibleSections = Array.from(allSectionElements).filter(el => 
        el.style.display !== 'none' && el.style.display !== ''
      );
      const totalVisible = visibleSections.length;
      
      console.log('Total section elements:', allSectionElements.length);
      console.log('Visible sections count:', totalVisible);
      
      // Get the section codes of visible sections
      const visibleSectionCodes = visibleSections.map(el => el.dataset.sectionCode);
      console.log('Visible section codes:', visibleSectionCodes);
      
      // Calculate statistics based on the stored sections data
      let totalSubjects = 0;
      const scheduleTypes = new Set();
      let readyToEnroll = 0;
      
      // Filter the stored data to match visible sections
      const visibleSectionsData = allSectionsData.filter(section => 
        visibleSectionCodes.includes(section.section_code)
      );
      
      console.log('Filtered sections data:', visibleSectionsData);
      
      visibleSectionsData.forEach(section => {
        // Count subjects for this section
        if (section.subjects && Array.isArray(section.subjects)) {
          totalSubjects += section.subjects.length;
        }
        
        // Add schedule type to set
        if (section.schedule_type) {
          scheduleTypes.add(section.schedule_type);
        }
        
        // Check if section is ready to enroll (has available slots)
        if (section.available_slots && section.available_slots > 0) {
          readyToEnroll++;
        }
      });
      
      // Update all statistics to show filtered results
      const totalSectionsElement = document.getElementById('total-sections');
      const totalSubjectsElement = document.getElementById('total-subjects');
      const scheduleTypesElement = document.getElementById('schedule-types');
      const readySectionsElement = document.getElementById('ready-sections');
      
      if (totalSectionsElement) totalSectionsElement.textContent = totalVisible;
      if (totalSubjectsElement) totalSubjectsElement.textContent = totalSubjects;
      if (scheduleTypesElement) scheduleTypesElement.textContent = scheduleTypes.size;
      if (readySectionsElement) readySectionsElement.textContent = readyToEnroll;
      
      console.log(`Filtered sections: ${totalVisible} visible out of total sections`);
      console.log(`Filtered statistics: ${totalSubjects} subjects, ${scheduleTypes.size} schedule types, ${readyToEnroll} ready to enroll`);
    }

    function fetchEnrollmentStatus() {
      console.log('Fetching enrollment status...');
      fetch('../handlers/get_enrollment_status.php')
      .then(response => {
        console.log('Enrollment status response:', response);
        return response.json();
      })
      .then(data => {
        console.log('Enrollment status data:', data);
        if (data.status === 'success') {
          handleEnrollmentFlow(data.enrollment);
        } else {
          console.error('Enrollment status error:', data.message);
        }
      })
      .catch(error => {
        console.error('Error fetching enrollment status:', error);
      });
    }

    function handleEnrollmentFlow(enrollment) {
      console.log('Handling enrollment flow for:', enrollment);
      
      if (!enrollment) {
        console.log('No enrollment found, showing proceed button');
        return;
      }
      
      const badge = document.getElementById('enrollment-status-badge');
      const button = document.querySelector('button[onclick="showEnrollmentSections()"]');
      
      console.log('Badge element:', badge);
      console.log('Button element:', button);
      
      if (badge) {
        badge.classList.remove('hidden');
        badge.innerHTML = updateEnrollmentStatusBadge(enrollment);
        console.log('Updated enrollment status badge');
      }
      
      if (button) {
        console.log('Updating button for status:', enrollment.status);
        
        // Always show View Certificate button for approved students
        if (enrollment.status === 'approved') {
          // Show enrollment process information
          const processInfo = document.getElementById('enrollment-process-info');
          if (processInfo) {
            processInfo.classList.remove('hidden');
          }
          
          // Check if certificate button already exists to prevent duplicates
          const existingCertificateButton = button.parentNode.querySelector('.certificate-button');
          if (!existingCertificateButton) {
            // Add View Certificate button above the main action button
            const certificateButton = document.createElement('button');
            certificateButton.className = 'certificate-button bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg mb-3 transition-colors duration-200';
            certificateButton.innerHTML = `
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.293.707l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            View Pre-Enrollment Certificate
          `;
            certificateButton.onclick = () => generateEnrollmentCertificate(enrollment.id);
          
            // Insert the certificate button before the main action button
            button.parentNode.insertBefore(certificateButton, button);
          }
        }
        
        if (enrollment.status === 'pending') {
          // For pending enrollments, show certificate button
          button.disabled = false;
          button.innerHTML = `
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.293.707l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            View Certificate
          `;
          button.onclick = () => generateEnrollmentCertificate(enrollment.id);
          console.log('Set button to View Certificate');
        } else if (enrollment.status === 'approved') {
          // For approved enrollments, check payment status
          const paymentStatus = enrollment.payment_status || 'unpaid';
          
          if (paymentStatus === 'paid') {
            // Payment completed, allow final enrollment
            button.disabled = false;
            button.innerHTML = `
              <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              Proceed to Final Enrollment
            `;
            button.onclick = () => proceedToFinalEnrollment();
            console.log('Set button to Proceed to Final Enrollment (Payment Complete)');
            
            // Update payment status display
            const paymentStatusElement = document.getElementById('current-payment-status');
            if (paymentStatusElement) {
              paymentStatusElement.textContent = 'Paid ✓';
              paymentStatusElement.className = 'font-semibold text-green-600';
            }
          } else {
            // Payment pending, show payment options
            button.disabled = false;
            button.innerHTML = `
              <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
              </svg>
              Complete Payment to Enroll
            `;
            button.onclick = () => showPaymentOptions();
            console.log('Set button to Complete Payment (Payment Pending)');
            
            // Update payment status display
            const paymentStatusElement = document.getElementById('current-payment-status');
            if (paymentStatusElement) {
              paymentStatusElement.textContent = 'Pending Payment';
              paymentStatusElement.className = 'font-semibold text-orange-600';
            }
          }
        } else {
          // For other statuses (rejected), disable the button
          button.disabled = true;
          button.innerHTML = `
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Enrollment ${enrollment.status}
          `;
          console.log('Set button to disabled for status:', enrollment.status);
        }
      }
    }

    function checkExistingEnrollment() {
      fetchEnrollmentStatus();
    }

    function updateEnrollmentStatusBadge(enrollment) {
      const statusClass = getStatusBadgeClass(enrollment.status);
      const statusText = getStatusBadgeText(enrollment.status);
      const statusDot = getStatusDotClass(enrollment.status);
      
      let badgeContent = `
        <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium ${statusClass}">
          <span class="${statusDot} mr-2"></span>
          ${statusText}
        </div>
      `;
      
      // Note: View Certificate button is handled by the main action button, not here
      
      return badgeContent;
    }

    function getStatusBadgeClass(status) {
      switch (status) {
        case 'pending': return 'bg-yellow-100 text-yellow-800';
        case 'approved': return 'bg-green-100 text-green-800';
        case 'rejected': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
      }
    }

    function getStatusDotClass(status) {
      switch (status) {
        case 'pending': return 'w-2 h-2 bg-yellow-400 rounded-full';
        case 'approved': return 'w-2 h-2 bg-green-400 rounded-full';
        case 'rejected': return 'w-2 h-2 bg-red-400 rounded-full';
        default: return 'w-2 h-2 bg-gray-400 rounded-full';
      }
    }

    function getStatusBadgeText(status) {
      switch (status) {
        case 'pending': return 'Pending Approval';
        case 'approved': return 'Approved';
        case 'rejected': return 'Rejected';
        default: return 'Unknown Status';
      }
    }

    function getEnrollmentStatusTitle(status) {
      switch (status) {
        case 'pending': return 'Pre-Enrollment Pending';
        case 'approved': return 'Pre-Enrollment Approved';
        case 'rejected': return 'Pre-Enrollment Rejected';
        default: return 'Enrollment Status';
      }
    }

    function proceedToFinalEnrollment() {
      // This function would handle the final enrollment process
      console.log('Proceeding to final enrollment');
      
      Swal.fire({
        icon: 'success',
        title: 'Final Enrollment',
        text: 'You are now officially enrolled! Welcome to NCST.',
        confirmButtonText: 'Continue'
      });
    }
    
    function showPaymentOptions() {
      // Show payment options modal
      Swal.fire({
        icon: 'info',
        title: 'Payment Required',
        html: `
          <div class="text-left">
            <p class="mb-3">Your pre-enrollment has been approved, but payment is required to complete final enrollment.</p>
            <div class="bg-blue-50 p-3 rounded-lg mb-3">
              <p class="font-medium text-blue-800">Payment Method:</p>
              <div class="text-sm text-blue-700 mt-2">
                <p class="font-semibold">• Cash Only</p>
                <p class="text-xs text-blue-600 mt-1">All payments must be made in cash at the Treasury Office</p>
              </div>
            </div>
            <div class="bg-green-50 p-3 rounded-lg mb-3">
              <p class="font-medium text-green-800">Payment Options:</p>
              <ul class="text-sm text-green-700 mt-2 space-y-1">
                <li>• Full Payment: Pay entire tuition fee upfront</li>
                <li>• Installment Plan: Pay in monthly installments (with installment charge)</li>
              </ul>
            </div>
            <p class="text-sm text-gray-600">Please visit the Treasury Office in person to complete your payment. Contact them at treasury@ncst.edu.ph for any questions.</p>
          </div>
        `,
        confirmButtonText: 'Contact Treasury',
        showCancelButton: true,
        cancelButtonText: 'Close',
        footer: '<button onclick="refreshPaymentStatus()" class="text-blue-600 hover:text-blue-800 text-sm">Refresh Payment Status</button>'
      }).then((result) => {
        if (result.isConfirmed) {
          // Could open email client or redirect to treasury contact
          window.open('mailto:treasury@ncst.edu.ph?subject=Payment%20Inquiry&body=Hi,%20I%20would%20like%20to%20inquire%20about%20payment%20options%20for%20my%20approved%20enrollment.', '_blank');
        }
      });
    }
    
    function refreshPaymentStatus() {
      // Refresh enrollment status to check if payment has been completed
      console.log('Refreshing payment status...');
      fetchEnrollmentStatus();
      
      Swal.fire({
        icon: 'success',
        title: 'Status Refreshed',
        text: 'Payment status has been refreshed. Check if you can now proceed to final enrollment.',
        confirmButtonText: 'OK'
      });
    }

    function loadStudentData() {
      // This function would load student-specific data
      console.log('Loading student data');
    }

    function checkEnrollmentStatusOnLoad() {
      // Check enrollment status when page loads
      fetchEnrollmentStatus();
    }
    
    function refreshEnrollmentStatus() {
      // Refresh enrollment status manually
      console.log('Refreshing enrollment status...');
      fetchEnrollmentStatus();
    }

    // Initialize with Enrollment tab active
    document.addEventListener('DOMContentLoaded', function() {
      showTab('enrollment');
      initializeFilters();
      checkEnrollmentStatusOnLoad();
    });
    
    // Accountabilities Functions
    function loadAccountabilities() {
      // Show loading state
      document.getElementById('accountabilitiesLoading').classList.remove('hidden');
      document.getElementById('accountabilitiesContent').classList.add('hidden');
      document.getElementById('accountabilitiesError').classList.add('hidden');
      
      fetch('../handlers/get_student_accountabilities.php', {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json'
        }
      })
      .then(response => response.json())
      .then(data => {
        document.getElementById('accountabilitiesLoading').classList.add('hidden');
        
        if (data.success) {
          displayAccountabilities(data.data);
          document.getElementById('accountabilitiesContent').classList.remove('hidden');
        } else {
          throw new Error(data.message || 'Failed to load accountabilities');
        }
      })
      .catch(error => {
        console.error('Error loading accountabilities:', error);
        document.getElementById('accountabilitiesLoading').classList.add('hidden');
        document.getElementById('accountabilitiesError').classList.remove('hidden');
        document.getElementById('accountabilitiesErrorMessage').textContent = error.message || 'Failed to load accountabilities information.';
      });
    }
    
    function displayAccountabilities(data) {
      // Display student information
      document.getElementById('accountabilityStudentId').textContent = data.student_info.student_id || '-';
      document.getElementById('accountabilityCourse').textContent = data.student_info.course || '-';
      document.getElementById('accountabilityYearLevel').textContent = data.student_info.year_level || '-';
      document.getElementById('accountabilityEnrollmentDate').textContent = data.student_info.enrollment_date || '-';
      
      // Display financial summary
      document.getElementById('accountabilityTotalFee').textContent = `₱${parseFloat(data.financial_summary.total_fee || 0).toFixed(2)}`;
      document.getElementById('accountabilityTotalPaid').textContent = `₱${parseFloat(data.financial_summary.total_paid || 0).toFixed(2)}`;
      document.getElementById('accountabilityRemainingBalance').textContent = `₱${parseFloat(data.financial_summary.remaining_balance || 0).toFixed(2)}`;
      
      // Update payment status badge
      const statusElement = document.getElementById('accountabilityPaymentStatus');
      const statusDot = statusElement.querySelector('span');
      const statusText = statusElement.textContent.replace('Status', '').trim();
      
      let statusClass = '';
      let dotClass = '';
      let displayText = '';
      
      switch (data.financial_summary.payment_status) {
        case 'paid':
          statusClass = 'bg-green-100 text-green-800';
          dotClass = 'w-2 h-2 bg-green-400 rounded-full';
          displayText = 'Fully Paid';
          break;
        case 'partial':
          statusClass = 'bg-yellow-100 text-yellow-800';
          dotClass = 'w-2 h-2 bg-yellow-400 rounded-full';
          displayText = 'Partially Paid';
          break;
        case 'unpaid':
        default:
          statusClass = 'bg-red-100 text-red-800';
          dotClass = 'w-2 h-2 bg-red-400 rounded-full';
          displayText = 'Unpaid';
          break;
      }
      
      statusElement.className = `inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${statusClass}`;
      statusDot.className = dotClass;
      statusElement.innerHTML = `<span class="${dotClass} mr-2"></span>${displayText}`;
      
      // Display fee breakdown
      document.getElementById('accountabilityTuitionFee').textContent = `₱${parseFloat(data.fee_breakdown.tuition_fee || 0).toFixed(2)}`;
      document.getElementById('accountabilityLaboratoryFee').textContent = `₱${parseFloat(data.fee_breakdown.laboratory_fee || 0).toFixed(2)}`;
      document.getElementById('accountabilityMiscellaneousFee').textContent = `₱${parseFloat(data.fee_breakdown.miscellaneous_fee || 0).toFixed(2)}`;
      document.getElementById('accountabilityInstallmentCharge').textContent = `₱${parseFloat(data.fee_breakdown.installment_charge || 0).toFixed(2)}`;
      
      // Display payment history
      const paymentHistoryContainer = document.getElementById('accountabilityPaymentHistory');
      paymentHistoryContainer.innerHTML = '';
      
      if (data.payment_history && data.payment_history.length > 0) {
        data.payment_history.forEach(payment => {
          const paymentCard = document.createElement('div');
          paymentCard.className = 'bg-gray-50 rounded-lg p-4 border border-gray-200';
          
          const paymentDate = new Date(payment.payment_date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
          });
          
          const statusColor = payment.payment_status === 'completed' ? 'text-green-600' : 
                             payment.payment_status === 'partial' ? 'text-yellow-600' : 'text-red-600';
          
          paymentCard.innerHTML = `
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                  <span class="font-medium text-gray-900">${payment.payment_type === 'installment' ? 'Installment Payment' : 'Full Payment'}</span>
                  <span class="text-sm ${statusColor} font-medium">${payment.status_display}</span>
                </div>
                <p class="text-sm text-gray-600">Amount: ₱${parseFloat(payment.payment_amount).toFixed(2)}</p>
                <p class="text-xs text-gray-500">Date: ${paymentDate}</p>
                ${payment.notes ? `<p class="text-xs text-gray-500 mt-1">${payment.notes}</p>` : ''}
              </div>
              <div class="text-right">
                <span class="text-xs text-gray-500">Receipt: ${payment.transaction_reference}</span>
              </div>
            </div>
          `;
          
          paymentHistoryContainer.appendChild(paymentCard);
        });
      } else {
        paymentHistoryContainer.innerHTML = `
          <div class="text-center py-8 text-gray-500">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-lg">No payment history available</p>
          </div>
        `;
      }
    }
    
    // Auto-load accountabilities when tab is shown
    function showTab(tabName) {
      // Hide all tab panels
      const tabPanels = document.querySelectorAll('.tab-panel');
      tabPanels.forEach(panel => panel.classList.add('hidden'));
      
      // Remove active class from all nav tabs
      const navTabs = document.querySelectorAll('.nav-tab');
      navTabs.forEach(tab => tab.classList.remove('bg-blue-800', 'text-white'));
      navTabs.forEach(tab => tab.classList.add('hover:bg-blue-800', 'text-blue-100'));
      
      // Show selected tab panel
      const selectedPanel = document.getElementById(tabName + '-content');
      if (selectedPanel) {
        selectedPanel.classList.remove('hidden');
      }
      
      // Add active class to selected nav tab
      const selectedTab = document.querySelector(`[data-tab="${tabName}"]`);
      if (selectedTab) {
        selectedTab.classList.add('bg-blue-800', 'text-white');
        selectedTab.classList.remove('hover:bg-blue-800', 'text-blue-100');
      }
      
      // Auto-load accountabilities when that tab is selected
      if (tabName === 'accountabilities') {
        loadAccountabilities();
      }
    }

    // Payment-related functions
    let selectedPaymentMethod = null;

    function selectPaymentMethod(method) {
      selectedPaymentMethod = method;
      
      // Remove selection from all payment method cards
      document.querySelectorAll('[onclick^="selectPaymentMethod"]').forEach(card => {
        card.classList.remove('border-blue-500', 'bg-blue-50');
        card.classList.add('border-blue-200');
      });
      
      // Add selection to clicked card
      event.currentTarget.classList.remove('border-blue-200');
      event.currentTarget.classList.add('border-blue-500', 'bg-blue-50');
      
      // Show/hide relevant form sections
      const cardDetails = document.getElementById('cardDetails');
      const mobilePaymentDetails = document.getElementById('mobilePaymentDetails');
      
      if (method === 'card') {
        cardDetails.classList.remove('hidden');
        mobilePaymentDetails.classList.add('hidden');
      } else if (method === 'gcash' || method === 'grabpay') {
        cardDetails.classList.add('hidden');
        mobilePaymentDetails.classList.remove('hidden');
      }
    }

    function clearPaymentForm() {
      document.getElementById('paymentForm').reset();
      selectedPaymentMethod = null;
      
      // Reset payment method selection
      document.querySelectorAll('[onclick^="selectPaymentMethod"]').forEach(card => {
        card.classList.remove('border-blue-500', 'bg-blue-50');
        card.classList.add('border-blue-200');
      });
      
      // Hide all form sections
      document.getElementById('cardDetails').classList.add('hidden');
      document.getElementById('mobilePaymentDetails').classList.add('hidden');
    }

    // Handle payment form submission
    document.getElementById('paymentForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      
      if (!selectedPaymentMethod) {
        Swal.fire({
          icon: 'warning',
          title: 'Payment Method Required',
          text: 'Please select a payment method first.'
        });
        return;
      }
      
      const formData = new FormData(this);
      const amount = formData.get('amount');
      const description = formData.get('description');
      
      if (!amount || amount <= 0) {
        Swal.fire({
          icon: 'error',
          title: 'Invalid Amount',
          text: 'Please enter a valid amount.'
        });
        return;
      }
      
      // Show loading state
      const payButton = document.getElementById('payButton');
      const payButtonText = document.getElementById('payButtonText');
      const payButtonLoading = document.getElementById('payButtonLoading');
      
      payButton.disabled = true;
      payButtonText.classList.add('hidden');
      payButtonLoading.classList.remove('hidden');
      
      try {
        // Create payment intent with PayMongo
        const paymentData = {
          amount: Math.round(parseFloat(amount) * 100), // Convert to centavos
          currency: 'PHP',
          description: description,
          payment_method: selectedPaymentMethod,
          metadata: {
            student_id: '<?php echo $_SESSION['admission_user_id'] ?? 'unknown'; ?>',
            payment_type: 'tuition_fee'
          }
        };
        
        // Add payment method specific data
        if (selectedPaymentMethod === 'card') {
          paymentData.card_details = {
            number: formData.get('cardNumber'),
            exp_month: formData.get('expiryDate')?.split('/')[0],
            exp_year: '20' + formData.get('expiryDate')?.split('/')[1],
            cvc: formData.get('cvv'),
            name: formData.get('cardHolder')
          };
        } else if (selectedPaymentMethod === 'gcash' || selectedPaymentMethod === 'grabpay') {
          paymentData.mobile_number = formData.get('mobileNumber');
        }
        
        // Simulate API call to PayMongo
        const response = await createPayMongoPayment(paymentData);
        
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Payment Successful!',
            text: `Payment of ₱${parseFloat(amount).toLocaleString()} has been processed successfully.`,
            showConfirmButton: false,
            timer: 3000
          });
          
          // Clear form
          clearPaymentForm();
          
          // Refresh payment history (in a real implementation)
          // loadPaymentHistory();
        } else {
          throw new Error(response.error || 'Payment failed');
        }
        
      } catch (error) {
        console.error('Payment error:', error);
        Swal.fire({
          icon: 'error',
          title: 'Payment Failed',
          text: error.message || 'An error occurred while processing your payment. Please try again.'
        });
      } finally {
        // Reset button state
        payButton.disabled = false;
        payButtonText.classList.remove('hidden');
        payButtonLoading.classList.add('hidden');
      }
    });

    // PayMongo API integration function
    async function createPayMongoPayment(paymentData) {
      // This is a mock implementation
      // In a real implementation, you would make an API call to your backend
      // which would then call PayMongo's API
      
      return new Promise((resolve) => {
        // Simulate API delay
        setTimeout(() => {
          // Mock successful response
          resolve({
            success: true,
            payment_id: 'pay_' + Math.random().toString(36).substr(2, 9),
            status: 'paid',
            amount: paymentData.amount,
            currency: paymentData.currency
          });
        }, 2000);
      });
      
      // Real implementation would look like this:
      /*
      try {
        const response = await fetch('/api/create-payment', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + getAuthToken()
          },
          body: JSON.stringify(paymentData)
        });
        
        const result = await response.json();
        return result;
      } catch (error) {
        throw new Error('Failed to create payment: ' + error.message);
      }
      */
    }

    // Format card number input
    document.getElementById('cardNumber')?.addEventListener('input', function(e) {
      let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
      let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
      if (formattedValue !== value) {
        e.target.value = formattedValue;
      }
    });

    // Format expiry date input
    document.getElementById('expiryDate')?.addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
      }
      e.target.value = value;
    });

    // Format CVV input
    document.getElementById('cvv')?.addEventListener('input', function(e) {
      e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4);
    });
  </script>
</body>
</html>
