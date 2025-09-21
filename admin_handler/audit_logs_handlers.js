// Audit & Logs Handlers
// These functions handle system activity tracking, staff transaction monitoring, and accountability

// Audit & Logs Management Functions
function initializeAuditLogs() {
    // Load audit logs data
    loadAuditLogs();
    
    // Setup event listeners
    setupAuditLogsEventListeners();
    
    // Initialize real-time monitoring
    startRealTimeMonitoring();
}

// Load Audit Logs
function loadAuditLogs() {
    // Simulate loading audit logs from server
    console.log('Loading audit logs...');
    
    // Update audit overview cards
    updateAuditOverview();
    
    // Load initial table data
    loadAuditLogsTable();
}

// Setup Event Listeners
function setupAuditLogsEventListeners() {
    // Search input listener
    const searchInput = document.getElementById('auditSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterAuditLogs();
        });
    }

    // Filter change listeners
    const activityTypeFilter = document.getElementById('activityTypeFilter');
    if (activityTypeFilter) {
        activityTypeFilter.addEventListener('change', function() {
            filterAuditLogs();
        });
    }

    const userFilter = document.getElementById('userFilter');
    if (userFilter) {
        userFilter.addEventListener('change', function() {
            filterAuditLogs();
        });
    }

    const dateRangeFilter = document.getElementById('dateRangeFilter');
    if (dateRangeFilter) {
        dateRangeFilter.addEventListener('change', function() {
            filterAuditLogs();
        });
    }
}

// Filter Functions
function applyAuditFilters() {
    const activityType = document.getElementById('activityTypeFilter').value;
    const userType = document.getElementById('userFilter').value;
    const dateRange = document.getElementById('dateRangeFilter').value;
    const searchTerm = document.getElementById('auditSearchInput').value;

    Swal.fire({
        title: 'Applying Filters...',
        text: 'Please wait while we filter the audit logs.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate filtering
    setTimeout(() => {
        Swal.fire({
            title: 'Filters Applied!',
            text: 'Audit logs have been filtered successfully.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });
        
        // Update table with filtered data
        updateAuditLogsTable();
    }, 1000);
}

function resetAuditFilters() {
    // Reset all filter values
    document.getElementById('activityTypeFilter').value = 'all';
    document.getElementById('userFilter').value = 'all';
    document.getElementById('dateRangeFilter').value = 'today';
    document.getElementById('auditSearchInput').value = '';

    // Reload table with all data
    loadAuditLogsTable();

    Swal.fire({
        title: 'Filters Reset!',
        text: 'All filters have been reset to default values.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
}

function filterAuditLogs() {
    // Real-time filtering as user types or changes filters
    const searchTerm = document.getElementById('auditSearchInput').value.toLowerCase();
    const activityType = document.getElementById('activityTypeFilter').value;
    const userType = document.getElementById('userFilter').value;
    const dateRange = document.getElementById('dateRangeFilter').value;

    // Filter table rows based on criteria
    const tableBody = document.getElementById('auditLogsTableBody');
    if (tableBody) {
        const rows = tableBody.getElementsByTagName('tr');
        
        for (let row of rows) {
            let showRow = true;
            
            // Search term filter
            if (searchTerm) {
                const rowText = row.textContent.toLowerCase();
                if (!rowText.includes(searchTerm)) {
                    showRow = false;
                }
            }
            
            // Activity type filter
            if (activityType !== 'all') {
                const activityCell = row.querySelector('td:nth-child(3)');
                if (activityCell) {
                    const activityText = activityCell.textContent.toLowerCase();
                    if (!activityText.includes(activityType)) {
                        showRow = false;
                    }
                }
            }
            
            // User type filter
            if (userType !== 'all') {
                const userCell = row.querySelector('td:nth-child(2)');
                if (userCell) {
                    const userText = userCell.textContent.toLowerCase();
                    if (!userText.includes(userType)) {
                        showRow = false;
                    }
                }
            }
            
            // Show/hide row
            row.style.display = showRow ? '' : 'none';
        }
    }
}

// Table Management Functions
function loadAuditLogsTable() {
    // Simulate loading audit logs data
    const auditData = [
        {
            id: 'login_001',
            timestamp: '2024-01-15 14:30:25',
            user: { name: 'John Doe', role: 'Administrator', initials: 'JD' },
            activity: 'Login',
            details: 'User logged in successfully',
            ipAddress: '192.168.1.100',
            status: 'Success'
        },
        {
            id: 'data_mod_001',
            timestamp: '2024-01-15 14:25:10',
            user: { name: 'Sarah Miller', role: 'Staff', initials: 'SM' },
            activity: 'Data Modification',
            details: 'Updated student enrollment status',
            ipAddress: '192.168.1.105',
            status: 'Success'
        },
        {
            id: 'security_001',
            timestamp: '2024-01-15 14:20:45',
            user: { name: 'Unknown User', role: 'External', initials: 'UN' },
            activity: 'Security Event',
            details: 'Failed login attempt - invalid credentials',
            ipAddress: '203.45.67.89',
            status: 'Failed'
        },
        {
            id: 'approval_001',
            timestamp: '2024-01-15 14:15:30',
            user: { name: 'Robert Chen', role: 'Registrar', initials: 'RC' },
            activity: 'Approval',
            details: 'Approved student application #2024-001',
            ipAddress: '192.168.1.110',
            status: 'Success'
        }
    ];

    // Update table with data
    updateAuditLogsTableWithData(auditData);
}

function updateAuditLogsTableWithData(data) {
    const tableBody = document.getElementById('auditLogsTableBody');
    if (!tableBody) return;

    // Clear existing rows
    tableBody.innerHTML = '';

    // Add new rows
    data.forEach(item => {
        const row = createAuditLogRow(item);
        tableBody.appendChild(row);
    });
}

function createAuditLogRow(item) {
    const row = document.createElement('tr');
    
    const statusClass = item.status === 'Success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
    const activityClass = getActivityClass(item.activity);
    
    row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.timestamp}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-8 w-8">
                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-blue-600">${item.user.initials}</span>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">${item.user.name}</div>
                    <div class="text-sm text-gray-500">${item.user.role}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${activityClass} px-2 py-1 rounded-full text-xs font-semibold">${item.activity}</span>
        </td>
        <td class="px-6 py-4 text-sm text-gray-900">${item.details}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.ipAddress}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <button onclick="viewActivityDetails('${item.id}')" class="text-blue-600 hover:text-blue-900">View</button>
        </td>
    `;
    
    return row;
}

function getActivityClass(activity) {
    switch (activity.toLowerCase()) {
        case 'login':
            return 'bg-blue-100 text-blue-800';
        case 'data modification':
            return 'bg-green-100 text-green-800';
        case 'security event':
            return 'bg-red-100 text-red-800';
        case 'approval':
            return 'bg-purple-100 text-purple-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Activity Details Functions
function viewActivityDetails(activityId) {
    // Load activity details based on ID
    const activityDetails = getActivityDetails(activityId);
    
    // Populate modal with details
    populateActivityDetailsModal(activityDetails);
    
    // Show modal
    document.getElementById('activityDetailsModal').classList.remove('hidden');
}

function closeActivityDetailsModal() {
    document.getElementById('activityDetailsModal').classList.add('hidden');
}

function getActivityDetails(activityId) {
    // Simulate getting activity details from server
    const details = {
        'login_001': {
            id: 'login_001',
            timestamp: '2024-01-15 14:30:25',
            type: 'Login',
            status: 'Success',
            user: {
                name: 'John Doe',
                role: 'Administrator',
                ipAddress: '192.168.1.100',
                userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            },
            description: 'User logged in successfully to the admin dashboard',
            affectedRecords: 'None',
            changesMade: 'Session created for user John Doe',
            session: {
                id: 'sess_12345',
                duration: '2 hours 15 minutes',
                previousActivity: 'Logout at 12:15:30',
                nextActivity: 'Viewed user management at 14:32:10'
            }
        },
        'data_mod_001': {
            id: 'data_mod_001',
            timestamp: '2024-01-15 14:25:10',
            type: 'Data Modification',
            status: 'Success',
            user: {
                name: 'Sarah Miller',
                role: 'Staff',
                ipAddress: '192.168.1.105',
                userAgent: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36'
            },
            description: 'Updated enrollment status for student ID 2024-001',
            affectedRecords: 'Student: Maria Garcia (ID: 2024-001)',
            changesMade: JSON.stringify({
                'enrollment_status': {
                    'old': 'Pending',
                    'new': 'Enrolled'
                },
                'updated_at': '2024-01-15 14:25:10',
                'updated_by': 'Sarah Miller'
            }, null, 2),
            session: {
                id: 'sess_12346',
                duration: '1 hour 45 minutes',
                previousActivity: 'Viewed student applications at 14:20:15',
                nextActivity: 'Updated course registration at 14:30:25'
            }
        },
        'security_001': {
            id: 'security_001',
            timestamp: '2024-01-15 14:20:45',
            type: 'Security Event',
            status: 'Failed',
            user: {
                name: 'Unknown User',
                role: 'External',
                ipAddress: '203.45.67.89',
                userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            },
            description: 'Failed login attempt with invalid credentials',
            affectedRecords: 'None',
            changesMade: 'Login attempt blocked due to invalid credentials',
            session: {
                id: 'N/A',
                duration: 'N/A',
                previousActivity: 'N/A',
                nextActivity: 'N/A'
            }
        },
        'approval_001': {
            id: 'approval_001',
            timestamp: '2024-01-15 14:15:30',
            type: 'Approval',
            status: 'Success',
            user: {
                name: 'Robert Chen',
                role: 'Registrar',
                ipAddress: '192.168.1.110',
                userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            },
            description: 'Approved student application for enrollment',
            affectedRecords: 'Application: #2024-001 (Student: Maria Garcia)',
            changesMade: JSON.stringify({
                'application_status': {
                    'old': 'Under Review',
                    'new': 'Approved'
                },
                'approved_at': '2024-01-15 14:15:30',
                'approved_by': 'Robert Chen',
                'comments': 'All requirements met, application approved'
            }, null, 2),
            session: {
                id: 'sess_12347',
                duration: '3 hours 20 minutes',
                previousActivity: 'Reviewed application documents at 14:10:15',
                nextActivity: 'Processed payment at 14:20:30'
            }
        }
    };

    return details[activityId] || {
        id: activityId,
        timestamp: 'N/A',
        type: 'Unknown',
        status: 'Unknown',
        user: { name: 'Unknown', role: 'Unknown', ipAddress: 'N/A', userAgent: 'N/A' },
        description: 'Activity details not available',
        affectedRecords: 'N/A',
        changesMade: 'N/A',
        session: { id: 'N/A', duration: 'N/A', previousActivity: 'N/A', nextActivity: 'N/A' }
    };
}

function populateActivityDetailsModal(details) {
    // Populate activity information
    document.getElementById('activityId').textContent = details.id;
    document.getElementById('activityTimestamp').textContent = details.timestamp;
    document.getElementById('activityType').textContent = details.type;
    document.getElementById('activityStatus').textContent = details.status;

    // Populate user information
    document.getElementById('userName').textContent = details.user.name;
    document.getElementById('userRole').textContent = details.user.role;
    document.getElementById('userIpAddress').textContent = details.user.ipAddress;
    document.getElementById('userAgent').textContent = details.user.userAgent;

    // Populate activity details
    document.getElementById('activityDescription').textContent = details.description;
    document.getElementById('affectedRecords').textContent = details.affectedRecords;
    document.getElementById('changesMade').textContent = details.changesMade;

    // Populate session information
    document.getElementById('sessionId').textContent = details.session.id;
    document.getElementById('sessionDuration').textContent = details.session.duration;
    document.getElementById('previousActivity').textContent = details.session.previousActivity;
    document.getElementById('nextActivity').textContent = details.session.nextActivity;
}

// Export Functions
function exportAuditReport() {
    Swal.fire({
        title: 'Export Audit Report',
        text: 'Select the format for your audit report:',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Export',
        cancelButtonText: 'Cancel',
        input: 'select',
        inputOptions: {
            'pdf': 'PDF Report',
            'excel': 'Excel Spreadsheet',
            'csv': 'CSV File'
        },
        inputPlaceholder: 'Select format'
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            exportAuditReportByFormat(result.value);
        }
    });
}

function exportAuditReportByFormat(format) {
    Swal.fire({
        title: 'Generating Report...',
        text: `Please wait while we generate your audit report in ${format.toUpperCase()} format.`,
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate report generation
    setTimeout(() => {
        const link = document.createElement('a');
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Audit report content would be here')}`;
        link.download = `audit_report_${new Date().toISOString().split('T')[0]}.${format}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Report Exported!',
            text: `Your audit report has been exported successfully in ${format.toUpperCase()} format.`,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }, 3000);
}

function exportActivityDetails() {
    Swal.fire({
        title: 'Exporting Activity Details...',
        text: 'Please wait while we export the activity details.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate export
    setTimeout(() => {
        const link = document.createElement('a');
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Activity details content would be here')}`;
        link.download = `activity_details_${new Date().toISOString().split('T')[0]}.txt`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Details Exported!',
            text: 'Activity details have been exported successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }, 2000);
}

// Maintenance Functions
function clearOldLogs() {
    Swal.fire({
        title: 'Clear Old Logs',
        text: 'This will permanently delete audit logs older than the specified retention period. This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, clear old logs!',
        cancelButtonText: 'Cancel',
        input: 'number',
        inputLabel: 'Days to keep',
        inputValue: 30,
        inputPlaceholder: 'Enter number of days'
    }).then((result) => {
        if (result.isConfirmed) {
            const daysToKeep = result.value || 30;
            
            Swal.fire({
                title: 'Clearing Old Logs...',
                text: `Please wait while we clear logs older than ${daysToKeep} days.`,
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Simulate clearing old logs
            setTimeout(() => {
                Swal.fire({
                    title: 'Logs Cleared!',
                    text: `Successfully cleared ${Math.floor(Math.random() * 1000) + 500} old log entries.`,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Refresh the audit logs
                    loadAuditLogs();
                });
            }, 3000);
        }
    });
}

// Pagination Functions
function previousPage() {
    // Implement previous page logic
    console.log('Previous page clicked');
}

function nextPage() {
    // Implement next page logic
    console.log('Next page clicked');
}

function goToPage(pageNumber) {
    // Implement go to specific page logic
    console.log('Go to page:', pageNumber);
}

// Real-time Monitoring
function startRealTimeMonitoring() {
    // Simulate real-time monitoring
    setInterval(() => {
        updateAuditOverview();
    }, 30000); // Update every 30 seconds
}

function updateAuditOverview() {
    // Simulate updating audit overview cards
    const overviewData = {
        totalActivities: Math.floor(Math.random() * 1000) + 2000,
        staffActions: Math.floor(Math.random() * 100) + 100,
        securityEvents: Math.floor(Math.random() * 10) + 1,
        dataChanges: Math.floor(Math.random() * 100) + 50
    };

    // Update card values if elements exist
    const totalActivitiesElement = document.querySelector('.text-2xl.font-bold.text-blue-600');
    if (totalActivitiesElement) {
        totalActivitiesElement.textContent = overviewData.totalActivities.toLocaleString();
    }

    // Similar updates for other cards
    console.log('Audit overview updated:', overviewData);
}

// Utility Functions
function logActivity(activityData) {
    // Function to log new activities (would be called from other parts of the system)
    console.log('Logging activity:', activityData);
    
    // In a real implementation, this would send the activity data to the server
    // and update the audit logs in real-time
}

function getActivityStatistics() {
    // Get activity statistics for reporting
    return {
        totalActivities: 2847,
        staffActions: 156,
        securityEvents: 3,
        dataChanges: 89,
        topUsers: [
            { name: 'John Doe', activities: 45 },
            { name: 'Sarah Miller', activities: 32 },
            { name: 'Robert Chen', activities: 28 }
        ],
        topActivities: [
            { type: 'Login', count: 234 },
            { type: 'Data Modification', count: 156 },
            { type: 'Approval', count: 89 }
        ]
    };
} 