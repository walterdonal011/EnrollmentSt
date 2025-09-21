// User Management Handlers
// These functions handle user account management, including CRUD operations for registrar, treasury, and student accounts

// User Management Functions
function initializeUserManagement() {
    // Add event listeners for search and filtering
    document.getElementById('userSearch').addEventListener('input', filterUsersBySearch);
    // userType dropdown removed; role-based fields will be toggled from data
}

// Filter users by role
function filterUsers(role, el) {
    const rows = document.querySelectorAll('.user-row');
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(btn => {
        btn.classList.remove('active', 'bg-blue-600', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    if (el) {
        el.classList.add('active', 'bg-blue-600', 'text-white');
        el.classList.remove('bg-gray-200', 'text-gray-700');
    }
    
    rows.forEach(row => {
        if (role === 'all' || row.getAttribute('data-role') === role) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Search functionality
function filterUsersBySearch() {
    const searchTerm = document.getElementById('userSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.user-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Modal functions
function openAddUserModal() {
    document.getElementById('modalTitle').textContent = 'Add New User';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    
    // Show password and status when adding
    const passwordSection = document.getElementById('passwordSection');
    const statusSection = document.getElementById('statusSection');
    const passwordInput = document.getElementById('password');
    const statusInput = document.getElementById('status');
    if (passwordSection) passwordSection.classList.remove('hidden');
    if (statusSection) statusSection.classList.remove('hidden');
    if (passwordInput) passwordInput.required = true;
    if (statusInput) statusInput.required = true;

    document.getElementById('userModal').classList.remove('hidden');
    
    // Hide role-specific fields initially
    document.getElementById('staffFields').classList.add('hidden');
    document.getElementById('studentFields').classList.add('hidden');
}

function closeUserModal() {
    console.log('closeUserModal function called');
    const modal = document.getElementById('userModal');
    if (modal) {
        modal.classList.add('hidden');
        console.log('Modal hidden successfully');
    } else {
        console.error('Modal element not found for closing');
    }
}

function editUser(userId) {
    console.log('editUser function called with userId:', userId);
    
    // Check if modal elements exist
    const modal = document.getElementById('userModal');
    const modalTitle = document.getElementById('modalTitle');
    const userIdField = document.getElementById('userId');
    
    if (!modal) {
        console.error('Modal element not found');
        return;
    }
    
    if (!modalTitle) {
        console.error('Modal title element not found');
        return;
    }
    
    if (!userIdField) {
        console.error('User ID field not found');
        return;
    }
    
    modalTitle.textContent = 'Edit User';
    userIdField.value = userId;

        // Hide password and status when editing
    const passwordSection = document.getElementById('passwordSection');
    const statusSection = document.getElementById('statusSection');
    const passwordInput = document.getElementById('password');
    const statusInput = document.getElementById('status');
    if (passwordSection) passwordSection.classList.add('hidden');
    if (statusSection) statusSection.classList.add('hidden');
    if (passwordInput) passwordInput.required = false;
    if (statusInput) statusInput.required = false;

    // Show modal first
    modal.classList.remove('hidden');
        
        // Fetch user data from server
        fetch(`../handlers/get_user_data.php?id=${userId}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error fetching user data:', data.error);
                    Swal.fire('Error', 'Failed to load user data', 'error');
                    return;
                }
                
                console.log('User data fetched:', data);
                toggleRoleFieldsByType(data.userType);
                populateUserForm(data);
            })
            .catch(error => {
                console.error('Error fetching user data:', error);
                Swal.fire('Error', 'Failed to load user data', 'error');
            });
}

function populateUserForm(userData) {
    console.log('populateUserForm called with data:', userData);
    
    try {
        // userType dropdown removed; using data.userType to toggle fields only
        toggleRoleFieldsByType(userData.userType || 'registrar');
        document.getElementById('firstName').value = userData.firstName || '';
        document.getElementById('lastName').value = userData.lastName || '';
    document.getElementById('middleName').value = userData.middleName || '';
    document.getElementById('suffix').value = userData.suffix || '';
        document.getElementById('email').value = userData.email || userData.username || '';
        document.getElementById('status').value = userData.status || 'active';
    
    // Show role-specific fields
    toggleRoleFields();
    
        // For now, we don't have department/position data in the database
        // These fields will be empty but the form will show the correct user type
        if (userData.userType === 'staff' || userData.userType === 'registrar' || userData.userType === 'admin') {
            document.getElementById('department').value = '';
            document.getElementById('position').value = '';
    } else if (userData.userType === 'student') {
            document.getElementById('studentId').value = '';
            document.getElementById('course').value = '';
    }
    
        console.log('Form populated successfully');
    } catch (error) {
        console.error('Error populating form:', error);
    }
}

function toggleRoleFieldsByType(userType) {
    const staffFields = document.getElementById('staffFields');
    const studentFields = document.getElementById('studentFields');
    
    if (!staffFields || !studentFields) return;
    
    // Hide all role-specific fields
    staffFields.classList.add('hidden');
    studentFields.classList.add('hidden');
    
    // Show relevant fields based on user type
    if (userType === 'registrar' || userType === 'treasury' || userType === 'admin') {
        staffFields.classList.remove('hidden');
    } else if (userType === 'student') {
        studentFields.classList.remove('hidden');
    }
}

function togglePassword() {
    const passwordField = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
    } else {
        passwordField.type = 'password';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}

// User action functions
function resetPassword(userId) {
    Swal.fire({
        title: 'Reset Password?',
        text: "This will generate a new temporary password for the user.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, reset password!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Here you would make an AJAX call to reset the password
            Swal.fire(
                'Password Reset!',
                'A new temporary password has been sent to the user\'s email.',
                'success'
            );
        }
    });
}

function toggleUserStatus(userId) {
    Swal.fire({
        title: 'Toggle User Status?',
        text: "This will activate or deactivate the user account.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, toggle status!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Here you would make an AJAX call to toggle the status
            Swal.fire(
                'Status Updated!',
                'The user status has been successfully updated.',
                'success'
            );
        }
    });
}

function deleteUser(userId) {
    Swal.fire({
        title: 'Delete User?',
        text: "This action cannot be undone. The user account will be permanently deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete user!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Here you would make an AJAX call to delete the user
            Swal.fire(
                'User Deleted!',
                'The user account has been successfully deleted.',
                'success'
            );
        }
    });
}

// Form submission
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOMContentLoaded event fired for user management');
    const userForm = document.getElementById('userForm');
    if (userForm) {
        console.log('User form found, adding submit event listener');
        userForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submission prevented, processing...');
            
            const formData = new FormData(this);
            const userId = formData.get('userId');
            console.log('Form submitted with userId:', userId);
            
            // Here you would make an AJAX call to save the user
            Swal.fire({
                title: userId ? 'Update User?' : 'Add New User?',
                text: userId ? 'This will update the existing user account.' : 'This will create a new user account.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Simulate form submission
                    Swal.fire(
                        'Success!',
                        userId ? 'User has been updated successfully.' : 'New user has been created successfully.',
                        'success'
                    ).then(() => {
                        closeUserModal();
                        // Optionally refresh the user list
                        // loadUsers();
                    });
                }
            });
        });
    } else {
        console.error('User form not found');
    }
}); 

// Ensure functions are available globally for inline onclick handlers
window.openAddUserModal = openAddUserModal;
window.closeUserModal = closeUserModal;
window.editUser = editUser;
window.resetPassword = resetPassword;
window.toggleUserStatus = toggleUserStatus;
window.deleteUser = deleteUser;
window.filterUsers = filterUsers; 