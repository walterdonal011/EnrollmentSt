<?php
session_start();

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !$_SESSION['admission_logged_in'] || !isset($_SESSION['is_student']) || !$_SESSION['is_student']) {
    header('Location: ../index.php');
    exit;
}

// Check if this is a first login (password_changed = 0)
if (!isset($_SESSION['password_changed']) || $_SESSION['password_changed'] == 1) {
    header('Location: student_db.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Student Portal</title>
    <link rel="stylesheet" href="../Resources/tailwind-offline.css">
    <script src="../Resources/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-lock text-blue-600 text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Change Your Password</h1>
            <p class="text-gray-600">Welcome! Please change your default password to continue.</p>
        </div>

        <!-- Password Change Form -->
        <form id="changePasswordForm" class="space-y-6">
            <div>
                <label for="currentPassword" class="block text-sm font-medium text-gray-700 mb-2">
                    Current Password
                </label>
                <div class="relative">
                    <input type="password" 
                           id="currentPassword" 
                           name="currentPassword" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Enter your current password">
                    <button type="button" 
                            onclick="togglePassword('currentPassword')"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-eye" id="currentPasswordIcon"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="newPassword" class="block text-sm font-medium text-gray-700 mb-2">
                    New Password
                </label>
                <div class="relative">
                    <input type="password" 
                           id="newPassword" 
                           name="newPassword" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Enter your new password (min. 8 characters)">
                    <button type="button" 
                            onclick="togglePassword('newPassword')"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-eye" id="newPasswordIcon"></i>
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

            <div>
                <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm New Password
                </label>
                <div class="relative">
                    <input type="password" 
                           id="confirmPassword" 
                           name="confirmPassword" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Confirm your new password">
                    <button type="button" 
                            onclick="togglePassword('confirmPassword')"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                <i class="fas fa-key mr-2"></i>
                Change Password
            </button>
        </form>

        <!-- Back to Login Link -->
        <div class="text-center mt-6">
            <a href="../index.php" class="text-blue-600 hover:text-blue-800 text-sm">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to Login
            </a>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + 'Icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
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

        // Real-time password validation
        document.getElementById('newPassword').addEventListener('input', function() {
            validatePasswordRequirements(this.value);
        });

        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validation
            if (!currentPassword || !newPassword || !confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'All fields are required'
                });
                return;
            }
            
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
                    title: 'Error',
                    text: 'New passwords do not match'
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
            
            // Submit the form
            fetch('../handlers/change_student_password.php', {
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
                        title: 'Success!',
                        text: data.message,
                        confirmButtonText: 'Continue to Portal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'student_db.php';
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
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
    </script>
</body>
</html>
