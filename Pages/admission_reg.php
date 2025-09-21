<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Registration | NCST Education System</title>
    <!-- Tailwind CSS CDN -->
    <script src="../Resources/tailwind.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="../Resources/sweetalert2.all.min.js"></script>
    <style>
        .input-disabled {
            background-color: #e5e7eb !important;
            /* Tailwind gray-200 */
            color: #6b7280 !important;
            /* Tailwind gray-500 */
            cursor: not-allowed;
            opacity: 1;
        }

        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(255, 255, 255, 0.85);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #1e3a8a;
            transition: opacity 0.3s;
        }

        .loader-spinner {
            border: 6px solid #e5e7eb;
            border-top: 6px solid #facc15;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="bg-gray-50 font-sans min-h-screen flex flex-col">
    <!-- Header/Navbar -->
    <header class="bg-white/50 backdrop-blur shadow sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center py-3 px-4">
            <div class="flex items-center gap-2">
                <img src="../Images/ncstlogo.png" alt="Logo" class="h-10 w-20 rounded-full">
                <span class="text-xl font-bold text-blue-900">NCST Education System</span>
            </div>
            <nav class="space-x-4 text-gray-700 font-medium text-sm">
                <a href="../index.php" class="hover:text-blue-700">HOME</a>
                <span class="text-gray-300">|</span>
                <a href="#about" class="hover:text-blue-700">ABOUT</a>
                <span class="text-gray-300">|</span>
                <a href="#campus-life" class="hover:text-blue-700">CAMPUS LIFE</a>
                <span class="text-gray-300">|</span>
                <a href="#courses" class="hover:text-blue-700">COURSES</a>
                <span class="text-gray-300">|</span>
                <a href="#contact" class="hover:text-blue-700">CONTACT</a>
                <span class="text-gray-300">|</span>
                <a href="#enroll" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition">Enroll Now</a>
            </nav>
        </div>
    </header>

    <!-- Admission Registration Form Section -->
    <main class="flex-grow flex items-center justify-center bg-fixed relative min-h-[80vh]">
        <!-- Gradient and image background -->
        <div class="absolute inset-0 z-0" style="background:
            linear-gradient(135deg, rgba(255,215,0,0.55) 0%, rgba(65,105,225,0.55) 100%),
            url('../Images/ncstbg.jpg') center/cover no-repeat fixed;"></div>
        <div class="w-full max-w-xl mx-4 relative z-10">
            <div class="bg-white/90 rounded-xl shadow-lg p-8 md:p-10 relative my-10">
                <a href="admission_login.php" class="absolute top-6 right-8 text-blue-700 hover:underline flex items-center gap-1 text-sm font-medium"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.797.657 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>Login</a>
                <h2 class="text-2xl font-bold text-blue-900 mb-2">Register Admission Account</h2>
                <hr class="mb-6 mt-2">
                <form id="regForm" action="#" method="post" class="space-y-5">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Please use a valid email address</label>
                        <label for="email" class="block text-gray-700 text-sm mb-1">Username (Email address)</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm" placeholder="Enter your email address">
                    </div>
                    <div>
                        <label for="password" class="block text-gray-700 text-sm mb-1">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm pr-10" placeholder="Create a password">
                            <button type="button" id="togglePassword" tabindex="-1" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-700 focus:outline-none">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="confirm_password" class="block text-gray-700 text-sm mb-1">Confirm Password</label>
                        <div class="relative">
                            <input type="password" id="confirm_password" name="confirm_password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm pr-10" placeholder="Re-enter your password">
                            <button type="button" id="toggleConfirmPassword" tabindex="-1" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-700 focus:outline-none">
                                <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Please make sure that you enter your name exactly as it is shown on your birth certificate or passport.</label>
                    </div>
                    <div>
                        <label for="lastname" class="block text-gray-700 text-sm mb-1">Applicant's Last / Family Name</label>
                        <input type="text" id="lastname" name="lastname" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm" placeholder="Last / Family Name">
                    </div>
                    <div>
                        <label for="firstname" class="block text-gray-700 text-sm mb-1">Applicant's First / Given Name</label>
                        <input type="text" id="firstname" name="firstname" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm" placeholder="First / Given Name">
                    </div>
                    <div>
                        <label for="middlename" class="block text-gray-700 text-sm mb-1">Applicant's Middle Name</label>
                        <div class="flex items-center mb-1">
                            <input type="checkbox" id="no_middlename" name="no_middlename" class="mr-2">
                            <label for="no_middlename" class="text-xs text-gray-600">Check if middle name is not applicable.</label>
                        </div>
                        <input type="text" id="middlename" name="middlename" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm" placeholder="Middle Name">
                    </div>
                    <div>
                        <label for="suffix" class="block text-gray-700 text-sm mb-1">Suffix</label>
                        <select id="suffix" name="suffix" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm">
                            <option value="">Select suffix (optional)</option>
                            <option value="Jr">Jr</option>
                            <option value="Sr">Sr</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="IV">IV</option>
                        </select>
                    </div>
                    <div>
                        <label for="secret_question" class="block text-gray-700 text-sm mb-1">Secret Question:</label>
                        <select id="secret_question" name="secret_question" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm">
                            <option value="">Select a question</option>
                            <option value="mother_maiden">What's your mother's middle name?</option>
                            <option value="first_pet">What was the name of your first pet?</option>
                            <option value="first_school">What is the name of your first school?</option>
                            <option value="birth_city">In what city were you born?</option>
                        </select>
                    </div>
                    <div>
                        <label for="secret_answer" class="block text-gray-700 text-sm mb-1">Secret Answer:</label>
                        <input type="text" id="secret_answer" name="secret_answer" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white text-gray-800 shadow-sm" placeholder="Enter your answer">
                    </div>
                    <div class="text-xs text-gray-600 mt-2">
                        Important: Please register and use only one (1) admission account (email address) per application. Multiple accounts could lead to a delay in processing your admission.
                    </div>
                    <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded-lg font-bold hover:bg-blue-800 transition">Register</button>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer id="contact" class="bg-blue-900 text-white py-8 w-full">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <span class="font-bold">NCST Education System</span> &copy; 2024. All rights reserved.
            </div>
            <div class="space-x-4">
                <a href="#" class="hover:underline">Privacy Policy</a>
                <a href="#" class="hover:underline">Terms of Service</a>
            </div>
        </div>
    </footer>
    <div id="page-loader" style="display:none;">
        <div class="flex flex-col items-center">
            <div class="loader-spinner"></div>
            <span>Loading...</span>
        </div>
    </div>
    <script>
        // Show/hide password for password field
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                if (type === 'text') {
                    eyeIcon.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.568A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 3l18 18' />`;
                } else {
                    eyeIcon.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' />`;
                }
            });
        }
        // Show/hide password for confirm password field
        const confirmPasswordInput = document.getElementById('confirm_password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const eyeIconConfirm = document.getElementById('eyeIconConfirm');
        if (toggleConfirmPassword && confirmPasswordInput) {
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPasswordInput.type === 'password' ? 'text' : 'password';
                confirmPasswordInput.type = type;
                if (type === 'text') {
                    eyeIconConfirm.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.568A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 3l18 18' />`;
                } else {
                    eyeIconConfirm.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' />`;
                }
            });
        }
        // Disable/enable middle name input based on checkbox
        const noMiddleNameCheckbox = document.getElementById('no_middlename');
        const middleNameInput = document.getElementById('middlename');

        function toggleMiddleName() {
            if (noMiddleNameCheckbox.checked) {
                middleNameInput.value = '';
                middleNameInput.disabled = true;
                middleNameInput.classList.add('input-disabled');
            } else {
                middleNameInput.disabled = false;
                middleNameInput.classList.remove('input-disabled');
            }
        }
        noMiddleNameCheckbox.addEventListener('change', toggleMiddleName);
        // On page load
        toggleMiddleName();
        // Enhanced password validation with SweetAlert
        document.getElementById('regForm').addEventListener('submit', function(e) {
            var pwd = document.getElementById('password').value;
            var cpwd = document.getElementById('confirm_password').value;
            var specialChar = /[!@#$%^&*(),.?":{}|<>_-]/;
            var upper = /[A-Z]/;
            var lower = /[a-z]/;
            var errors = [];
            if (pwd.length < 8) {
                errors.push('Password must be at least 8 characters long.');
            }
            if (!specialChar.test(pwd)) {
                errors.push('Password must contain at least one special character.');
            }
            if (!upper.test(pwd)) {
                errors.push('Password must contain at least one uppercase letter.');
            }
            if (!lower.test(pwd)) {
                errors.push('Password must contain at least one lowercase letter.');
            }
            if (errors.length > 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password requirements not met',
                    html: '<ul style="text-align:left; padding-left: 1.2em;">' + errors.map(function(e) {
                        return '<li>' + e + '</li>';
                    }).join('') + '</ul>'
                });
                return false;
            }
            if (pwd !== cpwd) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Passwords do not match',
                    text: 'Please make sure your passwords match.'
                });
                return false;
            }
        });
        // Page loader on navigation
        function showLoaderAndGo(href) {
            const loader = document.getElementById('page-loader');
            loader.style.display = 'flex';
            setTimeout(() => {
                window.location = href;
            }, 1000);
        }
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (
                    href &&
                    !href.startsWith('#') &&
                    !href.startsWith('javascript:') &&
                    this.target !== '_blank'
                ) {
                    e.preventDefault();
                    showLoaderAndGo(href);
                }
            });
        });

        window.addEventListener('pageshow', function() {
            var loader = document.getElementById('page-loader');
            if (loader) loader.style.display = 'none';
        });
        window.addEventListener('DOMContentLoaded', function() {
            var loader = document.getElementById('page-loader');
            if (loader) loader.style.display = 'none';
        });
    </script>
    <?php
    $swalScript = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once '../db/connection.php';
        $email = trim($_POST['email'] ?? '');
        $first_name = trim($_POST['firstname'] ?? '');
        $middle_name = trim($_POST['middlename'] ?? '');
        $last_name = trim($_POST['lastname'] ?? '');
        $suffix = trim($_POST['suffix'] ?? '');
        $secret_question = trim($_POST['secret_question'] ?? '');
        $secret_answer = trim($_POST['secret_answer'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $errors = [];
        if (!$email || !$first_name || !$last_name || !$secret_question || !$secret_answer || !$password || !$confirm_password) {
            $errors[] = 'All required fields must be filled.';
        }
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }
        if (empty($errors)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            try {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                $stmt = $conn->prepare("INSERT INTO admission_users (email, first_name, middle_name, last_name, suffix, secret_question, secret_answer, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param('ssssssss', $email, $first_name, $middle_name, $last_name, $suffix, $secret_question, $secret_answer, $hashed_password);
                $stmt->execute();
                
                // Store name data in session for use in admission.php registration form
                $_SESSION['reg_first_name'] = $first_name;
                $_SESSION['reg_middle_name'] = $middle_name;
                $_SESSION['reg_last_name'] = $last_name;
                $_SESSION['reg_suffix'] = $suffix;
                $_SESSION['reg_email'] = $email;
                
                // Debug: Log the stored session data
                error_log("Admission Registration: Stored name data in session for user " . $email . ":");
                error_log("  reg_first_name = " . $first_name);
                error_log("  reg_middle_name = " . $middle_name);
                error_log("  reg_last_name = " . $last_name);
                error_log("  reg_suffix = " . $suffix);
                
                $swalScript = "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful',
                    text: 'You may now log in.'
                }).then(() => {
                    Swal.fire({
                        title: 'Redirecting to login...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                    setTimeout(function() {
                        window.location = 'admission_login.php';
                    }, 1000);
                });
            </script>";
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() == 1062) {
                    $swalScript = "<script>Swal.fire({icon: 'error', title: 'Registration Failed', text: 'Email already registered.'});</script>";
                } else {
                    $swalScript = "<script>Swal.fire({icon: 'error', title: 'Registration Failed', text: 'Registration failed. Please try again.'});</script>";
                }
            }
            $conn->close();
        } else {
            $msg = implode(' ', $errors);
            $swalScript = "<script>Swal.fire({icon: 'error', title: 'Registration Error', text: '$msg'});</script>";
        }
    }
    if (!empty($swalScript)) echo $swalScript;
    ?>
</body>

</html>