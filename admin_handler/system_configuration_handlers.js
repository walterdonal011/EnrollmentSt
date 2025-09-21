// System Configuration Handlers
// These functions handle system settings, data management, and academic configuration

// System Configuration Management Functions
function initializeSystemConfiguration() {
    // Load current system settings
    loadSystemSettings();
    
    // Setup form event listeners
    setupConfigurationFormListeners();
    
    // Initialize system health monitoring
    updateSystemHealth();
}

// Load System Settings
function loadSystemSettings() {
    // Simulate loading current settings from server
    console.log('Loading system settings...');
    
    // Update UI with current settings
    updateSystemStatus();
}

// Setup Form Event Listeners
function setupConfigurationFormListeners() {
    // System Settings Form
    const systemSettingsForm = document.getElementById('systemSettingsForm');
    if (systemSettingsForm) {
        systemSettingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveSystemSettings(this);
        });
    }

    // Data Management Form
    const dataManagementForm = document.getElementById('dataManagementForm');
    if (dataManagementForm) {
        dataManagementForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveDataManagementSettings(this);
        });
    }

    // Academic Configuration Form
    const academicConfigForm = document.getElementById('academicConfigForm');
    if (academicConfigForm) {
        academicConfigForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveAcademicConfiguration(this);
        });
    }
}

// Modal Functions
function openSystemSettingsModal() {
    document.getElementById('systemSettingsModal').classList.remove('hidden');
    loadCurrentSystemSettings();
}

function closeSystemSettingsModal() {
    document.getElementById('systemSettingsModal').classList.add('hidden');
}

function openDataManagementModal() {
    document.getElementById('dataManagementModal').classList.remove('hidden');
    loadCurrentDataManagementSettings();
}

function closeDataManagementModal() {
    document.getElementById('dataManagementModal').classList.add('hidden');
}

function openAcademicConfigModal() {
    document.getElementById('academicConfigModal').classList.remove('hidden');
    loadCurrentAcademicSettings();
}

function closeAcademicConfigModal() {
    document.getElementById('academicConfigModal').classList.add('hidden');
}

// Load Current Settings Functions
function loadCurrentSystemSettings() {
    // Simulate loading current system settings
    const settings = {
        passingGrade: 75,
        gradeScale: 'percentage',
        decimalPlaces: '1',
        maxUnitsPerSemester: 24,
        minUnitsFullTime: 12,
        maxYearsToComplete: 6,
        allowOverload: 'conditional',
        requireDocumentVerification: true,
        requirePaymentBeforeEnrollment: true,
        allowOnlineEnrollment: true,
        requireApprovalForTransfers: true,
        enableAutoBackup: true
    };

    // Populate form fields
    Object.keys(settings).forEach(key => {
        const element = document.querySelector(`[name="${key}"]`);
        if (element) {
            if (element.type === 'checkbox') {
                element.checked = settings[key];
            } else {
                element.value = settings[key];
            }
        }
    });
}

function loadCurrentDataManagementSettings() {
    // Simulate loading current data management settings
    const settings = {
        backupFrequency: 'weekly',
        backupType: 'incremental',
        retentionPeriod: 30,
        backupLocation: 'cloud',
        studentRecordsRetention: 10,
        financialRecordsRetention: 7,
        systemLogsRetention: 12,
        tempFilesRetention: 7,
        enableDataExport: true,
        enableDataImport: true,
        requireApprovalForImport: true,
        logAllDataOperations: true
    };

    // Populate form fields
    Object.keys(settings).forEach(key => {
        const element = document.querySelector(`[name="${key}"]`);
        if (element) {
            if (element.type === 'checkbox') {
                element.checked = settings[key];
            } else {
                element.value = settings[key];
            }
        }
    });
}

function loadCurrentAcademicSettings() {
    // Simulate loading current academic settings
    const settings = {
        currentAcademicYear: '2024-2025',
        currentSemester: '1st',
        enrollmentStart: '2024-06-01',
        enrollmentEnd: '2024-08-31',
        classesStart: '2024-09-02',
        classesEnd: '2024-12-20',
        midtermWeek: '2024-10-21',
        finalExamWeek: '2024-12-16',
        midtermWeight: 40,
        finalExamWeight: 60,
        participationWeight: 10
    };

    // Populate form fields
    Object.keys(settings).forEach(key => {
        const element = document.querySelector(`[name="${key}"]`);
        if (element) {
            element.value = settings[key];
        }
    });
}

// Save Settings Functions
function saveSystemSettings(form) {
    const formData = new FormData(form);
    
    Swal.fire({
        title: 'Saving System Settings...',
        text: 'Please wait while we update the system settings.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate saving settings
    setTimeout(() => {
        Swal.fire({
            title: 'Settings Saved!',
            text: 'System settings have been updated successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            closeSystemSettingsModal();
            updateSystemStatus();
        });
    }, 2000);
}

function saveDataManagementSettings(form) {
    const formData = new FormData(form);
    
    Swal.fire({
        title: 'Saving Data Management Settings...',
        text: 'Please wait while we update the data management settings.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate saving settings
    setTimeout(() => {
        Swal.fire({
            title: 'Settings Saved!',
            text: 'Data management settings have been updated successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            closeDataManagementModal();
            updateSystemStatus();
        });
    }, 2000);
}

function saveAcademicConfiguration(form) {
    const formData = new FormData(form);
    
    Swal.fire({
        title: 'Saving Academic Configuration...',
        text: 'Please wait while we update the academic configuration.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate saving configuration
    setTimeout(() => {
        Swal.fire({
            title: 'Configuration Saved!',
            text: 'Academic configuration has been updated successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            closeAcademicConfigModal();
            updateSystemStatus();
        });
    }, 2000);
}

// Backup and Restore Functions
function createBackup() {
    Swal.fire({
        title: 'Create Backup',
        text: 'Select the type of backup you want to create:',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Create',
        cancelButtonText: 'Cancel',
        input: 'select',
        inputOptions: {
            'full': 'Full System Backup',
            'database': 'Database Only',
            'incremental': 'Incremental Backup'
        },
        inputPlaceholder: 'Select backup type'
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            createBackupByType(result.value);
        }
    });
}

function createBackupByType(backupType) {
    const backupNames = {
        'full': 'Full System Backup',
        'database': 'Database Only',
        'incremental': 'Incremental Backup'
    };

    Swal.fire({
        title: 'Creating Backup...',
        text: `Please wait while we create a ${backupNames[backupType].toLowerCase()}.`,
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate backup creation
    setTimeout(() => {
        Swal.fire({
            title: 'Backup Created!',
            text: `${backupNames[backupType]} has been created successfully.`,
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            updateBackupHistory();
        });
    }, 3000);
}

function restoreBackup() {
    Swal.fire({
        title: 'Restore Backup',
        text: 'This will restore the system from a backup file. This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, restore!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Restoring Backup...',
                text: 'Please wait while we restore the system from backup.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Simulate restore process
            setTimeout(() => {
                Swal.fire({
                    title: 'Restore Complete!',
                    text: 'The system has been restored successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }, 5000);
        }
    });
}

// Backup Management Functions
function downloadBackup(backupId) {
    Swal.fire({
        title: 'Downloading Backup...',
        text: 'Please wait while we prepare your backup for download.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate download
    setTimeout(() => {
        const link = document.createElement('a');
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Backup content would be here')}`;
        link.download = `${backupId}_${new Date().toISOString().split('T')[0]}.zip`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Download Started!',
            text: 'Your backup download has been initiated.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }, 2000);
}

function restoreFromBackup(backupId) {
    Swal.fire({
        title: 'Restore from Backup?',
        text: `This will restore the system from ${backupId}. This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, restore!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Restoring from Backup...',
                text: 'Please wait while we restore the system.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Simulate restore process
            setTimeout(() => {
                Swal.fire({
                    title: 'Restore Complete!',
                    text: 'The system has been restored from backup successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }, 4000);
        }
    });
}

function cancelBackup(backupId) {
    Swal.fire({
        title: 'Cancel Backup?',
        text: 'Are you sure you want to cancel this backup process?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel it!',
        cancelButtonText: 'No, keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Cancelled!',
                'Backup process has been cancelled.',
                'success'
            );
        }
    });
}

// System Status Functions
function updateSystemHealth() {
    // Simulate system health check
    const healthData = {
        databaseStatus: 'Online',
        lastBackup: '2 hours ago',
        systemUptime: '99.8%',
        activeUsers: 24
    };

    // Update UI elements if they exist
    // This would typically update the system health dashboard
    console.log('System health updated:', healthData);
}

function updateSystemStatus() {
    // Update system status indicators
    console.log('System status updated');
}

function updateBackupHistory() {
    // Update backup history table
    console.log('Backup history updated');
}

// Utility Functions
function validateForm(form) {
    const formData = new FormData(form);
    let isValid = true;
    let errors = [];

    // Validate required fields
    formData.forEach((value, key) => {
        if (!value && form.querySelector(`[name="${key}"]`).hasAttribute('required')) {
            isValid = false;
            errors.push(`${key} is required`);
        }
    });

    // Validate numeric ranges
    const numericFields = {
        'passingGrade': { min: 0, max: 100 },
        'maxUnitsPerSemester': { min: 1, max: 30 },
        'retentionPeriod': { min: 1, max: 365 }
    };

    Object.keys(numericFields).forEach(field => {
        const value = parseInt(formData.get(field));
        const range = numericFields[field];
        if (value < range.min || value > range.max) {
            isValid = false;
            errors.push(`${field} must be between ${range.min} and ${range.max}`);
        }
    });

    if (!isValid) {
        Swal.fire({
            title: 'Validation Error',
            text: errors.join('\n'),
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }

    return isValid;
}

// System Monitoring Functions
function monitorSystemPerformance() {
    // Simulate system performance monitoring
    const performance = {
        cpuUsage: Math.floor(Math.random() * 30) + 10, // 10-40%
        memoryUsage: Math.floor(Math.random() * 20) + 60, // 60-80%
        diskUsage: Math.floor(Math.random() * 15) + 45, // 45-60%
        networkLatency: Math.floor(Math.random() * 50) + 10 // 10-60ms
    };

    console.log('System performance:', performance);
    return performance;
}

function checkSystemAlerts() {
    // Simulate system alert checking
    const alerts = [];
    
    // Check for potential issues
    const performance = monitorSystemPerformance();
    
    if (performance.memoryUsage > 75) {
        alerts.push('High memory usage detected');
    }
    
    if (performance.diskUsage > 70) {
        alerts.push('High disk usage detected');
    }

    return alerts;
}

// Configuration Export/Import Functions
function exportConfiguration() {
    const config = {
        systemSettings: getSystemSettings(),
        dataManagement: getDataManagementSettings(),
        academicConfig: getAcademicSettings(),
        timestamp: new Date().toISOString()
    };

    const link = document.createElement('a');
    link.href = `data:text/json;charset=utf-8,${encodeURIComponent(JSON.stringify(config, null, 2))}`;
    link.download = `system_config_${new Date().toISOString().split('T')[0]}.json`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    Swal.fire({
        title: 'Configuration Exported!',
        text: 'System configuration has been exported successfully.',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
}

function importConfiguration() {
    Swal.fire({
        title: 'Import Configuration',
        text: 'This will import system configuration from a file. Current settings will be overwritten.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, import!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Importing Configuration...',
                text: 'Please wait while we import the configuration.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Simulate import process
            setTimeout(() => {
                Swal.fire({
                    title: 'Import Complete!',
                    text: 'System configuration has been imported successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }, 3000);
        }
    });
}

// Helper Functions
function getSystemSettings() {
    // Return current system settings
    return {
        passingGrade: 75,
        gradeScale: 'percentage',
        decimalPlaces: '1'
    };
}

function getDataManagementSettings() {
    // Return current data management settings
    return {
        backupFrequency: 'weekly',
        backupType: 'incremental',
        retentionPeriod: 30
    };
}

function getAcademicSettings() {
    // Return current academic settings
    return {
        currentAcademicYear: '2024-2025',
        currentSemester: '1st'
    };
} 