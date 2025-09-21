// Staff Settings Handlers
// These functions handle settings management for staff users including access control, system messages, and backup/restore

// Settings Management Functions
function initializeSettings() {
    // Add event listeners for settings functionality
    document.getElementById('settingsAccessForm').addEventListener('submit', handleSettingsAccess);
    document.getElementById('systemMessagesForm').addEventListener('submit', handleSystemMessages);
    document.getElementById('backupForm').addEventListener('submit', handleBackup);
    document.getElementById('restoreForm').addEventListener('submit', handleRestore);
    
    // Load current settings
    loadCurrentSettings();
}

// Settings Access Management
function handleSettingsAccess(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const currentPassword = formData.get('currentPassword');
    const newPassword = formData.get('newPassword');
    const confirmPassword = formData.get('confirmPassword');
    
    // Validate passwords
    if (newPassword !== confirmPassword) {
        Swal.fire({
            title: 'Password Mismatch',
            text: 'New password and confirm password do not match.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return;
    }
    
    if (newPassword.length < 6) {
        Swal.fire({
            title: 'Password Too Short',
            text: 'New password must be at least 6 characters long.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return;
    }
    
    // Show confirmation dialog
    Swal.fire({
        title: 'Update Settings Access?',
        text: 'This will update your settings access credentials.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, update!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Here you would make an AJAX call to update settings access
            fetch('../staff_handler/update_settings_access.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    currentPassword: currentPassword,
                    newPassword: newPassword
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Settings access has been updated successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        e.target.reset();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Failed to update settings access.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update settings access. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// System Messages Management
function handleSystemMessages(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const welcomeMessage = formData.get('welcomeMessage');
    const applicationStatusMessage = formData.get('applicationStatusMessage');
    const documentVerificationMessage = formData.get('documentVerificationMessage');
    const emailNotifications = formData.get('emailNotifications') === 'on';
    const smsNotifications = formData.get('smsNotifications') === 'on';
    
    // Show confirmation dialog
    Swal.fire({
        title: 'Update System Messages?',
        text: 'This will update the system messages and notification settings.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, update!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Here you would make an AJAX call to update system messages
            fetch('../staff_handler/update_system_messages.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    welcomeMessage: welcomeMessage,
                    applicationStatusMessage: applicationStatusMessage,
                    documentVerificationMessage: documentVerificationMessage,
                    emailNotifications: emailNotifications,
                    smsNotifications: smsNotifications
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'System messages have been updated successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Failed to update system messages.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update system messages. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Backup Management
function handleBackup(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const backupType = formData.get('backupType');
    const includeFiles = formData.get('includeFiles') === 'on';
    const includeDatabase = formData.get('includeDatabase') === 'on';
    
    // Validate backup options
    if (!includeFiles && !includeDatabase) {
        Swal.fire({
            title: 'Backup Options Required',
            text: 'Please select at least one backup option (Files or Database).',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show confirmation dialog
    Swal.fire({
        title: 'Create Backup?',
        text: `This will create a ${backupType} backup${includeFiles && includeDatabase ? ' including both files and database' : includeFiles ? ' including files only' : ' including database only'}.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, create backup!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Creating Backup...',
                text: 'Please wait while we create your backup.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Here you would make an AJAX call to create backup
            fetch('../staff_handler/create_backup.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    backupType: backupType,
                    includeFiles: includeFiles,
                    includeDatabase: includeDatabase
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Backup Created!',
                        text: `Backup has been created successfully. ${data.downloadUrl ? 'Click OK to download.' : ''}`,
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        if (data.downloadUrl) {
                            window.open(data.downloadUrl, '_blank');
                        }
                        e.target.reset();
                    });
                } else {
                    Swal.fire({
                        title: 'Backup Failed!',
                        text: data.message || 'Failed to create backup.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Backup Failed!',
                    text: 'Failed to create backup. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Restore Management
function handleRestore(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const restoreFile = formData.get('restoreFile');
    const restoreType = formData.get('restoreType');
    
    if (!restoreFile || restoreFile.size === 0) {
        Swal.fire({
            title: 'No File Selected',
            text: 'Please select a backup file to restore.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show warning dialog
    Swal.fire({
        title: 'Restore Backup?',
        text: 'This action will overwrite current data. This cannot be undone. Are you sure you want to proceed?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, restore!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Restoring Backup...',
                text: 'Please wait while we restore your backup.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Create FormData for file upload
            const fileFormData = new FormData();
            fileFormData.append('restoreFile', restoreFile);
            fileFormData.append('restoreType', restoreType);
            
            // Here you would make an AJAX call to restore backup
            fetch('../staff_handler/restore_backup.php', {
                method: 'POST',
                body: fileFormData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Restore Complete!',
                        text: 'Backup has been restored successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        e.target.reset();
                        // Optionally reload the page
                        // location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Restore Failed!',
                        text: data.message || 'Failed to restore backup.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Restore Failed!',
                    text: 'Failed to restore backup. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Load current settings
function loadCurrentSettings() {
    // Load current system messages
    fetch('../staff_handler/get_system_messages.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('welcomeMessage').value = data.messages.welcomeMessage || '';
                document.getElementById('applicationStatusMessage').value = data.messages.applicationStatusMessage || '';
                document.getElementById('documentVerificationMessage').value = data.messages.documentVerificationMessage || '';
                document.getElementById('emailNotifications').checked = data.messages.emailNotifications || false;
                document.getElementById('smsNotifications').checked = data.messages.smsNotifications || false;
            }
        })
        .catch(error => {
            console.error('Error loading system messages:', error);
        });
    
    // Load backup history
    loadBackupHistory();
}

// Load backup history
function loadBackupHistory() {
    fetch('../staff_handler/get_backup_history.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const backupHistoryContainer = document.getElementById('backupHistory');
                if (backupHistoryContainer) {
                    backupHistoryContainer.innerHTML = '';
                    
                    data.backups.forEach(backup => {
                        const backupItem = document.createElement('div');
                        backupItem.className = 'flex justify-between items-center p-3 bg-gray-50 rounded border';
                        backupItem.innerHTML = `
                            <div>
                                <div class="font-medium text-gray-900">${backup.filename}</div>
                                <div class="text-sm text-gray-500">${backup.type} - ${backup.created_at}</div>
                                <div class="text-sm text-gray-500">Size: ${backup.size}</div>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="downloadBackup('${backup.id}')" class="text-blue-600 hover:text-blue-900">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </button>
                                <button onclick="deleteBackup('${backup.id}')" class="text-red-600 hover:text-red-900">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        `;
                        backupHistoryContainer.appendChild(backupItem);
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error loading backup history:', error);
        });
}

// Download backup
function downloadBackup(backupId) {
    window.open(`../staff_handler/download_backup.php?id=${backupId}`, '_blank');
}

// Delete backup
function deleteBackup(backupId) {
    Swal.fire({
        title: 'Delete Backup?',
        text: 'This action cannot be undone. The backup will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, delete!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('../staff_handler/delete_backup.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    backupId: backupId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Backup Deleted!',
                        text: 'Backup has been deleted successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        loadBackupHistory();
                    });
                } else {
                    Swal.fire({
                        title: 'Delete Failed!',
                        text: data.message || 'Failed to delete backup.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Delete Failed!',
                    text: 'Failed to delete backup. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Toggle password visibility
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}

// Preview system message
function previewSystemMessage(messageType) {
    const message = document.getElementById(messageType).value;
    
    Swal.fire({
        title: 'Message Preview',
        html: `<div class="text-left p-4 bg-gray-50 rounded-lg">${message}</div>`,
        confirmButtonColor: '#3085d6'
    });
} 