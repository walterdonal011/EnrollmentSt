<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Admission Account</title>
    <script src="../Resources/tailwind.js"></script>
    <script src="../Resources/sweetalert2.all.min.js"></script>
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
    <!-- Forgot Password Section -->
    <main class="flex-grow flex items-center justify-center bg-fixed relative min-h-[80vh]">
        <!-- Gradient and image background -->
        <div class="absolute inset-0 z-0" style="background:
            linear-gradient(135deg, rgba(255,215,0,0.55) 0%, rgba(65,105,225,0.55) 100%),
            url('../Images/ncstbg.jpg') center/cover no-repeat fixed;"></div>
        <div class="bg-white/90 rounded-xl shadow-2xl p-10 w-full max-w-md mx-4 mt-16 mb-16 relative z-10">
            <div class="flex flex-col items-center mb-6">
                <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-16 w-32 rounded-full mb-2">
                <h2 class="text-2xl font-bold text-blue-900 mb-1">Forgot Password</h2>
                <p class="text-gray-600 text-sm">Reset your admission account password</p>
            </div>
            <form id="forgotStep1" class="space-y-5">
                <div>
                    <label for="email" class="block text-gray-700 font-medium mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 shadow-sm" placeholder="Enter your admission email">
                </div>
                <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded-lg font-bold hover:bg-blue-800 transition">Next</button>
            </form>
            <form id="forgotStep2" class="space-y-5 hidden">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Secret Question</label>
                    <input type="text" id="secret_question" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-800 shadow-sm" readonly>
                </div>
                <div>
                    <label for="secret_answer" class="block text-gray-700 font-medium mb-1">Your Answer</label>
                    <input type="text" id="secret_answer" name="secret_answer" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 shadow-sm" placeholder="Enter your answer">
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="button" id="backToEmail" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 rounded-lg transition border border-gray-300 shadow-sm">Back</button>
                    <button type="submit" class="flex-1 bg-blue-700 text-white py-2 rounded-lg font-bold hover:bg-blue-800 transition shadow-sm">Next</button>
                </div>
            </form>
            <form id="forgotStep3" class="space-y-5 hidden">
                <div>
                    <label for="new_password" class="block text-gray-700 font-medium mb-1">New Password</label>
                    <div class="relative">
                        <input type="password" id="new_password" name="new_password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 shadow-sm pr-10" placeholder="Enter new password">
                        <button type="button" id="toggleNewPassword" tabindex="-1" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-700 focus:outline-none">
                            <svg id="eyeIconNew" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label for="confirm_password" class="block text-gray-700 font-medium mb-1">Confirm Password</label>
                    <div class="relative">
                        <input type="password" id="confirm_password" name="confirm_password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 shadow-sm pr-10" placeholder="Confirm new password">
                        <button type="button" id="toggleConfirmPassword" tabindex="-1" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-700 focus:outline-none">
                            <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded-lg font-bold hover:bg-blue-800 transition">Reset Password</button>
            </form>
            <div class="mt-6 text-center text-sm text-gray-600">
                <a href="admission_login.php" class="text-blue-700 hover:underline font-medium">Back to Login</a>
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
    <script>
        let userEmail = '';

        // Step 1: Submit email
        const step1 = document.getElementById('forgotStep1');
        const step2 = document.getElementById('forgotStep2');
        const step3 = document.getElementById('forgotStep3');

        step1.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            fetch('../handlers/forgot_password_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'get_question',
                        email
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        userEmail = email;
                        document.getElementById('secret_question').value = data.secret_question;
                        step1.classList.add('hidden');
                        step2.classList.remove('hidden');
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Server error. Please try again.', 'error'));
        });

        // Step 2: Submit secret answer
        step2.addEventListener('submit', function(e) {
            e.preventDefault();
            const answer = document.getElementById('secret_answer').value;
            fetch('../handlers/forgot_password_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'check_answer',
                        email: userEmail,
                        answer
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Correct answer!',
                            text: 'You may now set a new password.',
                            timer: 1200,
                            showConfirmButton: false
                        });
                        step2.classList.add('hidden');
                        step3.classList.remove('hidden');
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Server error. Please try again.', 'error'));
        });

        // Step 3: Submit new password
        step3.addEventListener('submit', function(e) {
            e.preventDefault();
            const newPass = document.getElementById('new_password').value;
            const confirmPass = document.getElementById('confirm_password').value;
            if (newPass.length < 6) {
                Swal.fire('Error', 'Password must be at least 6 characters.', 'error');
                return;
            }
            if (newPass !== confirmPass) {
                Swal.fire('Error', 'Passwords do not match.', 'error');
                return;
            }
            fetch('../handlers/forgot_password_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'reset_password',
                        email: userEmail,
                        new_password: newPass
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Password Reset!',
                            text: 'Your password has been updated. You can now log in.',
                            confirmButtonText: 'Go to Login',
                        }).then(() => {
                            window.location.href = 'admission_login.php';
                        });
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Server error. Please try again.', 'error'));
        });

        document.getElementById('backToEmail').addEventListener('click', function() {
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
        });

        // Add JS for show/hide password
        const newPasswordInput = document.getElementById('new_password');
        const toggleNewPassword = document.getElementById('toggleNewPassword');
        const eyeIconNew = document.getElementById('eyeIconNew');
        if (toggleNewPassword && newPasswordInput) {
            toggleNewPassword.addEventListener('click', function() {
                const type = newPasswordInput.type === 'password' ? 'text' : 'password';
                newPasswordInput.type = type;
                if (type === 'text') {
                    eyeIconNew.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.568A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.043 5.092M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 3l18 18' />`;
                } else {
                    eyeIconNew.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' />`;
                }
            });
        }
        const confirmPasswordInput = document.getElementById('confirm_password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const eyeIconConfirm = document.getElementById('eyeIconConfirm');
        if (toggleConfirmPassword && confirmPasswordInput) {
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPasswordInput.type === 'password' ? 'text' : 'password';
                confirmPasswordInput.type = type;
                if (type === 'text') {
                    eyeIconConfirm.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.568A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.043 5.092M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 3l18 18' />`;
                } else {
                    eyeIconConfirm.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' />`;
                }
            });
        }
    </script>
</body>

</html>