<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NCST Education System</title>
    <!-- Tailwind CSS CDN -->
    <script src="../Resources/tailwind.js"></script>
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

    <!-- Login Form Section -->
    <main class="flex-grow flex items-center justify-center bg-fixed" style="background: url('../Images/ncstbg.png') center/cover no-repeat fixed;">
        <div class="bg-white/90 rounded-xl shadow-2xl p-10 w-full max-w-md mx-4 mt-16 mb-16">
            <div class="flex flex-col items-center mb-6">
                <img src="../Images/ncstlogo.png" alt="NCST Logo" class="h-16 w-32 rounded-full mb-2">
                <h2 class="text-2xl font-bold text-blue-900 mb-1">NCST Login</h2>
                <p class="text-gray-600 text-sm">Sign in to your account</p>
            </div>
            <form action="#" method="post" class="space-y-5">
                <div>
                    <label for="username" class="block text-gray-700 font-medium mb-1">Username</label>
                    <input type="text" id="username" name="username" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 shadow-sm" placeholder="Enter your username">
                </div>
                <div>
                    <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 shadow-sm pr-10" placeholder="Enter your password">
                        <button type="button" id="togglePassword" tabindex="-1" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-700 focus:outline-none">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-gray-600">
                        <input type="checkbox" class="mr-2 rounded border-gray-300"> Remember me
                    </label>
                    <a href="#" class="text-blue-700 hover:underline text-sm">Forgot password?</a>
                </div>
                <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded-lg font-bold hover:bg-blue-800 transition">Login</button>
            </form>
            <div class="mt-6 text-center text-sm text-gray-600">
                Don't have an account? <a href="#" class="text-blue-700 hover:underline font-medium">Contact admin</a>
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
</body>
<script>
// Show/hide password functionality
const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');
const eyeIcon = document.getElementById('eyeIcon');
if (togglePassword && passwordInput) {
    togglePassword.addEventListener('click', function () {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        // Toggle icon (simple swap between eye and eye-off)
        if (type === 'text') {
            eyeIcon.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.568A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.043 5.092M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 3l18 18' />`;
        } else {
            eyeIcon.innerHTML = `<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' /><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' />`;
        }
    });
}
</script>
</html>