// Financial Oversight Handlers
// These functions handle financial monitoring, approvals, reports, and compliance auditing

// Financial Oversight Management Functions
function initializeFinancialOversight() {
    // Load financial oversight data
    loadFinancialOversight();
    
    // Setup event listeners
    setupFinancialOversightEventListeners();
    
    // Initialize financial overview
    updateFinancialOverview();
}

// Load Financial Oversight
function loadFinancialOversight() {
    // Simulate loading financial oversight data
    console.log('Loading financial oversight...');
    
    // Update financial overview
    updateFinancialOverview();
    
    // Load initial table data
    loadFinancialTransactionsTable();
}

// Setup Event Listeners
function setupFinancialOversightEventListeners() {
    // Form submission listeners
    const paymentMonitoringForm = document.getElementById('paymentMonitoringForm');
    if (paymentMonitoringForm) {
        paymentMonitoringForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyPaymentFilters(this);
        });
    }

    const financialApprovalsForm = document.getElementById('financialApprovalsForm');
    if (financialApprovalsForm) {
        financialApprovalsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitApprovalRequest(this);
        });
    }

    const financialReportsForm = document.getElementById('financialReportsForm');
    if (financialReportsForm) {
        financialReportsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            generateFinancialReport(this);
        });
    }

    const complianceAuditForm = document.getElementById('complianceAuditForm');
    if (complianceAuditForm) {
        complianceAuditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            startComplianceAudit(this);
        });
    }
}

// Modal Functions
function openPaymentMonitoringModal() {
    document.getElementById('paymentMonitoringModal').classList.remove('hidden');
}

function closePaymentMonitoringModal() {
    document.getElementById('paymentMonitoringModal').classList.add('hidden');
}

function openFinancialApprovalsModal() {
    document.getElementById('financialApprovalsModal').classList.remove('hidden');
}

function closeFinancialApprovalsModal() {
    document.getElementById('financialApprovalsModal').classList.add('hidden');
}

function openFinancialReportsModal() {
    document.getElementById('financialReportsModal').classList.remove('hidden');
}

function closeFinancialReportsModal() {
    document.getElementById('financialReportsModal').classList.add('hidden');
}

function openComplianceAuditModal() {
    document.getElementById('complianceAuditModal').classList.remove('hidden');
}

function closeComplianceAuditModal() {
    document.getElementById('complianceAuditModal').classList.add('hidden');
}

// Form Processing Functions
function applyPaymentFilters(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Applying Filters...',
        text: 'Please wait while we apply the payment filters.',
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
            text: 'Payment filters have been applied successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closePaymentMonitoringModal();
            updateFinancialTransactionsTable();
        });
    }, 2000);
}

function submitApprovalRequest(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Submitting Approval Request...',
        text: 'Please wait while we submit your approval request.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate submission
    setTimeout(() => {
        Swal.fire({
            title: 'Request Submitted!',
            text: 'Your approval request has been submitted successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeFinancialApprovalsModal();
            form.reset();
        });
    }, 2000);
}

function generateFinancialReport(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Generating Report...',
        text: 'Please wait while we generate your financial report.',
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
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Financial report content would be here')}`;
        link.download = `financial_report_${new Date().toISOString().split('T')[0]}.${data.reportFormat}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Report Generated!',
            text: 'Your financial report has been generated and downloaded successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            closeFinancialReportsModal();
        });
    }, 3000);
}

function startComplianceAudit(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: 'Starting Compliance Audit...',
        text: 'Please wait while we start the compliance audit process.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate audit process
    setTimeout(() => {
        Swal.fire({
            title: 'Audit Started!',
            text: 'Compliance audit has been initiated successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            closeComplianceAuditModal();
            form.reset();
        });
    }, 3000);
}

// Export and Summary Functions
function exportFinancialReport() {
    Swal.fire({
        title: 'Export Financial Report',
        text: 'Select the format for your financial report:',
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
            exportFinancialReportByFormat(result.value);
        }
    });
}

function exportFinancialReportByFormat(format) {
    Swal.fire({
        title: 'Generating Report...',
        text: `Please wait while we generate your financial report in ${format.toUpperCase()} format.`,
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
        link.href = `data:text/plain;charset=utf-8,${encodeURIComponent('Financial report content would be here')}`;
        link.download = `financial_report_${new Date().toISOString().split('T')[0]}.${format}`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        Swal.fire({
            title: 'Report Exported!',
            text: `Your financial report has been exported successfully in ${format.toUpperCase()} format.`,
            icon: 'success',
            confirmButtonText: 'OK'
        });
    }, 3000);
}

function generateFinancialSummary() {
    Swal.fire({
        title: 'Generating Financial Summary...',
        text: 'Please wait while we generate a comprehensive financial summary.',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Simulate summary generation
    setTimeout(() => {
        const summaryData = {
            totalRevenue: '₱2,400,000',
            outstandingPayments: '₱450,000',
            collectionRate: '84%',
            pendingApprovals: 23,
            monthlyGrowth: '+12%',
            topPerformingCourse: 'BSIT',
            averagePaymentTime: '15 days'
        };

        Swal.fire({
            title: 'Financial Summary Generated!',
            html: `
                <div class="text-left space-y-2">
                    <p><strong>Total Revenue:</strong> ${summaryData.totalRevenue}</p>
                    <p><strong>Outstanding Payments:</strong> ${summaryData.outstandingPayments}</p>
                    <p><strong>Collection Rate:</strong> ${summaryData.collectionRate}</p>
                    <p><strong>Pending Approvals:</strong> ${summaryData.pendingApprovals}</p>
                    <p><strong>Monthly Growth:</strong> ${summaryData.monthlyGrowth}</p>
                    <p><strong>Top Performing Course:</strong> ${summaryData.topPerformingCourse}</p>
                    <p><strong>Average Payment Time:</strong> ${summaryData.averagePaymentTime}</p>
                </div>
            `,
            icon: 'success',
            confirmButtonText: 'Download Summary'
        }).then((result) => {
            if (result.isConfirmed) {
                // Download summary
                const link = document.createElement('a');
                link.href = `data:text/plain;charset=utf-8,${encodeURIComponent(JSON.stringify(summaryData, null, 2))}`;
                link.download = `financial_summary_${new Date().toISOString().split('T')[0]}.json`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }, 3000);
}

// Table Management Functions
function loadFinancialTransactionsTable() {
    // Simulate loading financial transactions data
    const transactionData = [
        {
            id: 'TXN-2024-001',
            title: 'Tuition Payment',
            student: { name: 'Maria Garcia', id: 'BSIT-2024-001' },
            amount: '₱25,000.00',
            type: 'Payment',
            status: 'Completed',
            icon: 'payment'
        },
        {
            id: 'TXN-2024-002',
            title: 'Scholarship Request',
            student: { name: 'Juan Santos', id: 'BSCS-2024-015' },
            amount: '₱15,000.00',
            type: 'Scholarship',
            status: 'Pending',
            icon: 'scholarship'
        },
        {
            id: 'TXN-2024-003',
            title: 'Refund Request',
            student: { name: 'Ana Rodriguez', id: 'BSBA-2024-008' },
            amount: '₱5,000.00',
            type: 'Refund',
            status: 'Under Review',
            icon: 'refund'
        },
        {
            id: 'TXN-2024-004',
            title: 'Payment Plan',
            student: { name: 'Carlos Lopez', id: 'BSIT-2024-023' },
            amount: '₱30,000.00',
            type: 'Payment Plan',
            status: 'Active',
            icon: 'payment_plan'
        }
    ];

    // Update table with data
    updateFinancialTransactionsTableWithData(transactionData);
}

function updateFinancialTransactionsTableWithData(data) {
    const tableBody = document.getElementById('financialTransactionsTableBody');
    if (!tableBody) return;

    // Clear existing rows
    tableBody.innerHTML = '';

    // Add new rows
    data.forEach(item => {
        const row = createFinancialTransactionRow(item);
        tableBody.appendChild(row);
    });
}

function createFinancialTransactionRow(item) {
    const row = document.createElement('tr');
    
    const statusClass = getStatusClass(item.status);
    const typeClass = getTypeClass(item.type);
    const iconClass = getIconClass(item.icon);
    
    row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-8 w-8">
                    <div class="h-8 w-8 rounded-full ${iconClass.bg} flex items-center justify-center">
                        <svg class="w-4 h-4 ${iconClass.text}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            ${iconClass.path}
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">${item.id}</div>
                    <div class="text-sm text-gray-500">${item.title}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="text-sm font-medium text-gray-900">${item.student.name}</div>
            <div class="text-sm text-gray-500">${item.student.id}</div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.amount}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${typeClass} px-2 py-1 rounded-full text-xs font-semibold">${item.type}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <button onclick="viewFinancialTransaction('${item.id}')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
            <button onclick="approveFinancialTransaction('${item.id}')" class="text-green-600 hover:text-green-900">Approve</button>
        </td>
    `;
    
    return row;
}

function getStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'completed':
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'pending':
        case 'under review':
            return 'bg-yellow-100 text-yellow-800';
        case 'failed':
        case 'rejected':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function getTypeClass(type) {
    switch (type.toLowerCase()) {
        case 'payment':
            return 'bg-green-100 text-green-800';
        case 'scholarship':
            return 'bg-blue-100 text-blue-800';
        case 'refund':
            return 'bg-red-100 text-red-800';
        case 'payment plan':
            return 'bg-purple-100 text-purple-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function getIconClass(icon) {
    switch (icon) {
        case 'payment':
            return {
                bg: 'bg-green-100',
                text: 'text-green-600',
                path: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>'
            };
        case 'scholarship':
            return {
                bg: 'bg-yellow-100',
                text: 'text-yellow-600',
                path: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
            };
        case 'refund':
            return {
                bg: 'bg-red-100',
                text: 'text-red-600',
                path: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>'
            };
        case 'payment_plan':
            return {
                bg: 'bg-purple-100',
                text: 'text-purple-600',
                path: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>'
            };
        default:
            return {
                bg: 'bg-gray-100',
                text: 'text-gray-600',
                path: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>'
            };
    }
}

// Transaction Management Functions
function viewFinancialTransaction(transactionId) {
    // Load transaction details for viewing
    const transactionDetails = getFinancialTransactionDetails(transactionId);
    
    Swal.fire({
        title: transactionDetails.title,
        html: `
            <div class="text-left">
                <p><strong>Transaction ID:</strong> ${transactionDetails.id}</p>
                <p><strong>Student:</strong> ${transactionDetails.student}</p>
                <p><strong>Amount:</strong> ${transactionDetails.amount}</p>
                <p><strong>Type:</strong> ${transactionDetails.type}</p>
                <p><strong>Status:</strong> ${transactionDetails.status}</p>
                <p><strong>Date:</strong> ${transactionDetails.date}</p>
                <p><strong>Description:</strong> ${transactionDetails.description}</p>
            </div>
        `,
        icon: 'info',
        confirmButtonText: 'Close'
    });
}

function approveFinancialTransaction(transactionId) {
    Swal.fire({
        title: 'Approve Transaction',
        text: `Are you sure you want to approve transaction ${transactionId}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, approve it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Approving Transaction...',
                text: 'Please wait while we process the approval.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Simulate approval process
            setTimeout(() => {
                Swal.fire({
                    title: 'Transaction Approved!',
                    text: 'The transaction has been approved successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Refresh the transactions table
                    loadFinancialTransactionsTable();
                });
            }, 2000);
        }
    });
}

function getFinancialTransactionDetails(transactionId) {
    // Simulate getting transaction details from server
    const transactions = {
        'TXN-2024-001': {
            id: 'TXN-2024-001',
            title: 'Tuition Payment',
            student: 'Maria Garcia (BSIT-2024-001)',
            amount: '₱25,000.00',
            type: 'Payment',
            status: 'Completed',
            date: '2024-01-15 14:30:25',
            description: 'Full payment for 1st semester tuition fee'
        },
        'TXN-2024-002': {
            id: 'TXN-2024-002',
            title: 'Scholarship Request',
            student: 'Juan Santos (BSCS-2024-015)',
            amount: '₱15,000.00',
            type: 'Scholarship',
            status: 'Pending',
            date: '2024-01-15 13:45:10',
            description: 'Academic merit scholarship application'
        },
        'TXN-2024-003': {
            id: 'TXN-2024-003',
            title: 'Refund Request',
            student: 'Ana Rodriguez (BSBA-2024-008)',
            amount: '₱5,000.00',
            type: 'Refund',
            status: 'Under Review',
            date: '2024-01-15 12:20:30',
            description: 'Refund for overpayment of laboratory fees'
        },
        'TXN-2024-004': {
            id: 'TXN-2024-004',
            title: 'Payment Plan',
            student: 'Carlos Lopez (BSIT-2024-023)',
            amount: '₱30,000.00',
            type: 'Payment Plan',
            status: 'Active',
            date: '2024-01-15 11:15:45',
            description: 'Monthly payment plan for tuition fees'
        }
    };

    return transactions[transactionId] || {
        id: transactionId,
        title: 'Unknown Transaction',
        student: 'Unknown',
        amount: '₱0.00',
        type: 'Unknown',
        status: 'Unknown',
        date: 'N/A',
        description: 'Transaction details not available'
    };
}

// Overview Update Functions
function updateFinancialOverview() {
    // Simulate updating financial overview
    const overviewData = {
        totalRevenue: '₱2.4M',
        outstandingPayments: '₱450K',
        pendingApprovals: 23,
        collectionRate: '84%'
    };

    // Update overview cards if elements exist
    console.log('Financial overview updated:', overviewData);
}

// Utility Functions
function getFinancialStatistics() {
    // Get financial statistics for reporting
    return {
        totalRevenue: 2400000,
        outstandingPayments: 450000,
        pendingApprovals: 23,
        collectionRate: 84,
        monthlyGrowth: 12,
        topPerformingCourse: 'BSIT',
        averagePaymentTime: 15,
        transactionsByType: {
            'Payment': 1024,
            'Scholarship': 156,
            'Refund': 45,
            'Payment Plan': 89
        }
    };
}

function validateFinancialData() {
    // Validate financial data for accuracy
    console.log('Validating financial data...');
    
    // In a real implementation, this would check for data consistency
    // and return validation results
    return {
        isValid: true,
        errors: [],
        warnings: []
    };
} 