// Registrar Fee Management Handlers
// These functions handle finance dashboard, fee structures, discounts, payments, and reports

function initializeFeeManagement() {
    console.log('Initializing Fee Management functionality...');
    
    // Comment out automatic data loading to prevent JSON corruption
    // loadFinanceDashboard();
    // loadFeeStructures();
    // loadDiscounts();
    // loadRecentPayments();
    
    // Add event listeners
    const feeStructureForm = document.getElementById('feeStructureForm');
    const discountForm = document.getElementById('discountForm');
    const paymentForm = document.getElementById('paymentForm');
    const reportForm = document.getElementById('reportForm');
    
    if (feeStructureForm) {
        feeStructureForm.addEventListener('submit', handleFeeStructureUpdate);
    }
    if (discountForm) {
        discountForm.addEventListener('submit', handleDiscountApplication);
    }
    if (paymentForm) {
        // Note: handlePaymentProcessing is now handled by payment_handlers.js
        // This event listener has been removed to avoid conflicts
    }
    if (reportForm) {
        reportForm.addEventListener('submit', handleReportGeneration);
    }
    
    // Initialize tab functionality
    showFeeDashboardTab();
}

function loadFinanceDashboard() {
            fetch('../treasury_handler/get_finance_dashboard.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateFinanceDashboardDisplay(data.dashboard);
        }
    })
    .catch(error => {
        console.error('Error loading finance dashboard:', error);
    });
}

function updateFinanceDashboardDisplay(dashboard) {
    const totalRevenue = document.getElementById('totalRevenue');
    const totalPayments = document.getElementById('totalPayments');
    const pendingPayments = document.getElementById('pendingPayments');
    const totalDiscounts = document.getElementById('totalDiscounts');
    const monthlyRevenue = document.getElementById('monthlyRevenue');
    const outstandingBalance = document.getElementById('outstandingBalance');
    
    if (totalRevenue) totalRevenue.textContent = '₱' + (dashboard.total_revenue || 0).toLocaleString();
    if (totalPayments) totalPayments.textContent = dashboard.total_payments || 0;
    if (pendingPayments) pendingPayments.textContent = dashboard.pending_payments || 0;
    if (totalDiscounts) totalDiscounts.textContent = '₱' + (dashboard.total_discounts || 0).toLocaleString();
    if (monthlyRevenue) monthlyRevenue.textContent = '₱' + (dashboard.monthly_revenue || 0).toLocaleString();
    if (outstandingBalance) outstandingBalance.textContent = '₱' + (dashboard.outstanding_balance || 0).toLocaleString();
}

function loadFeeStructures() {
            fetch('../treasury_handler/get_fee_structures.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateFeeStructuresDisplay(data.structures);
        }
    })
    .catch(error => {
        console.error('Error loading fee structures:', error);
    });
}

function updateFeeStructuresDisplay(structures) {
    const container = document.getElementById('feeStructuresList');
    if (!container) return;
    
    if (!structures || structures.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-center py-4">No fee structures found</p>';
        return;
    }
    
    let html = '<div class="space-y-4">';
    
    structures.forEach(structure => {
        html += `
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-gray-900">${structure.course_name}</h4>
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${structure.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">${structure.status}</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600">Tuition Fee</p>
                        <p class="font-medium">₱${parseFloat(structure.tuition_fee).toLocaleString()}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Miscellaneous</p>
                        <p class="font-medium">₱${parseFloat(structure.miscellaneous_fee).toLocaleString()}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Laboratory</p>
                        <p class="font-medium">₱${parseFloat(structure.laboratory_fee).toLocaleString()}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Total</p>
                        <p class="font-medium text-blue-600">₱${parseFloat(structure.total_fee).toLocaleString()}</p>
                    </div>
                </div>
                <div class="mt-3 flex space-x-2">
                    <button onclick="editFeeStructure(${structure.id})" class="text-blue-600 hover:text-blue-800 text-sm">
                        Edit
                    </button>
                    <button onclick="viewFeeStructureDetails(${structure.id})" class="text-green-600 hover:text-green-800 text-sm">
                        View Details
                    </button>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

function editFeeStructure(structureId) {
    // Show loading state
    Swal.fire({
        title: 'Loading...',
        text: 'Fetching fee structure details',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    const formData = new FormData();
    formData.append('structure_id', structureId);
    
    fetch('../treasury_handler/get_fee_structure_details.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        
        if (data.success) {
            showFeeStructureEditModal(data.structure);
        } else {
            Swal.fire('Error', data.message || 'Failed to load fee structure details', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while loading fee structure details', 'error');
    });
}

function showFeeStructureEditModal(structure) {
    Swal.fire({
        title: 'Edit Fee Structure',
        html: `
            <form id="feeStructureForm" class="text-left">
                <input type="hidden" name="structure_id" value="${structure.id}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                        <input type="text" name="course_name" value="${structure.course_name}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                        <select name="year_level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="1st Year" ${structure.year_level === '1st Year' ? 'selected' : ''}>1st Year</option>
                            <option value="2nd Year" ${structure.year_level === '2nd Year' ? 'selected' : ''}>2nd Year</option>
                            <option value="3rd Year" ${structure.year_level === '3rd Year' ? 'selected' : ''}>3rd Year</option>
                            <option value="4th Year" ${structure.year_level === '4th Year' ? 'selected' : ''}>4th Year</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tuition Fee</label>
                        <input type="number" name="tuition_fee" value="${structure.tuition_fee}" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Miscellaneous Fee</label>
                        <input type="number" name="miscellaneous_fee" value="${structure.miscellaneous_fee}" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Laboratory Fee</label>
                        <input type="number" name="laboratory_fee" value="${structure.laboratory_fee}" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="Active" ${structure.status === 'Active' ? 'selected' : ''}>Active</option>
                            <option value="Inactive" ${structure.status === 'Inactive' ? 'selected' : ''}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">${structure.description || ''}</textarea>
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const form = document.getElementById('feeStructureForm');
            const formData = new FormData(form);
            
            return fetch('../treasury_handler/update_fee_structure.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Update failed');
                }
                return data;
            });
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Success', 'Fee structure updated successfully', 'success');
            loadFeeStructures();
        }
    }).catch(error => {
        Swal.fire('Error', error.message, 'error');
    });
}

function handleFeeStructureUpdate(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    fetch('../treasury_handler/update_fee_structure.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', 'Fee structure updated successfully', 'success');
            e.target.reset();
            loadFeeStructures();
        } else {
            Swal.fire('Error', data.message || 'Failed to update fee structure', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while updating fee structure', 'error');
    });
}

function loadDiscounts() {
    fetch('../treasury_handler/get_discounts.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateDiscountsDisplay(data.discounts);
        }
    })
    .catch(error => {
        console.error('Error loading discounts:', error);
    });
}

function updateDiscountsDisplay(discounts) {
    const container = document.getElementById('discountsList');
    if (!container) return;
    
    if (!discounts || discounts.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-center py-4">No discounts found</p>';
        return;
    }
    
    let html = '<div class="space-y-4">';
    
    discounts.forEach(discount => {
        html += `
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-semibold text-gray-900">${discount.discount_name}</h4>
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${discount.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">${discount.status}</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600">Discount Type</p>
                        <p class="font-medium">${discount.discount_type}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Value</p>
                        <p class="font-medium">${discount.discount_type === 'Percentage' ? discount.discount_value + '%' : '₱' + parseFloat(discount.discount_value).toLocaleString()}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Eligibility</p>
                        <p class="font-medium">${discount.eligibility_criteria}</p>
                    </div>
                </div>
                <div class="mt-3 flex space-x-2">
                    <button onclick="applyDiscount(${discount.id})" class="text-blue-600 hover:text-blue-800 text-sm">
                        Apply
                    </button>
                    <button onclick="editDiscount(${discount.id})" class="text-green-600 hover:text-green-800 text-sm">
                        Edit
                    </button>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

function applyDiscount(discountId) {
    Swal.fire({
        title: 'Apply Discount',
        html: `
            <form id="discountForm" class="text-left">
                <input type="hidden" name="discount_id" value="${discountId}">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                    <input type="text" name="student_id" placeholder="Enter student ID" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                    <textarea name="reason" rows="3" placeholder="Enter reason for applying discount" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
            </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Apply',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const form = document.getElementById('discountForm');
            const formData = new FormData(form);
            
            return fetch('../treasury_handler/apply_discount.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Application failed');
                }
                return data;
            });
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Success', 'Discount applied successfully', 'success');
            loadFinanceDashboard();
        }
    }).catch(error => {
        Swal.fire('Error', error.message, 'error');
    });
}

function handleDiscountApplication(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    fetch('../treasury_handler/apply_discount.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', 'Discount applied successfully', 'success');
            e.target.reset();
            loadFinanceDashboard();
        } else {
            Swal.fire('Error', data.message || 'Failed to apply discount', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while applying discount', 'error');
    });
}

function loadRecentPayments() {
    fetch('../treasury_handler/get_recent_payments.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateRecentPaymentsDisplay(data.payments);
        }
    })
    .catch(error => {
        console.error('Error loading recent payments:', error);
    });
}

function updateRecentPaymentsDisplay(payments) {
    const container = document.getElementById('recentPaymentsList');
    if (!container) return;
    
    if (!payments || payments.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-center py-4">No recent payments</p>';
        return;
    }
    
    let html = '<div class="space-y-3">';
    
    payments.forEach(payment => {
        const statusColor = getPaymentStatusColor(payment.status);
        html += `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-sm">${payment.student_name}</p>
                        <p class="text-xs text-gray-600">${payment.receipt_number}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-medium text-sm">₱${parseFloat(payment.amount).toLocaleString()}</p>
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor}">${payment.status}</span>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

function getPaymentStatusColor(status) {
    switch(status.toLowerCase()) {
        case 'paid': return 'bg-green-100 text-green-800';
        case 'partial': return 'bg-yellow-100 text-yellow-800';
        case 'pending': return 'bg-blue-100 text-blue-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

// Note: handlePaymentProcessing is now handled by payment_handlers.js
// This function has been removed to avoid conflicts

function handleReportGeneration(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    fetch('../treasury_handler/generate_financial_report.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', 'Report generated successfully', 'success');
            // Download the report
            window.open(data.report_url, '_blank');
        } else {
            Swal.fire('Error', data.message || 'Failed to generate report', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred while generating report', 'error');
    });
}

// Tab navigation functions
function showFeeDashboardTab() {
    showFeeTab('feeDashboardTab', 'feeDashboardTabBtn');
}

function showFeeStructuresTab() {
    showFeeTab('feeStructuresTab', 'feeStructuresTabBtn');
}

function showDiscountsTab() {
    showFeeTab('discountsTab', 'discountsTabBtn');
}

function showPaymentsTab() {
    showFeeTab('paymentsTab', 'paymentsTabBtn');
}

function showReportsTab() {
    showFeeTab('reportsTab', 'reportsTabBtn');
}

function showFeeTab(contentId, buttonId) {
    // Hide all content tabs
    const contentTabs = document.querySelectorAll('.fee-content');
    contentTabs.forEach(tab => {
        if (tab) {
            tab.classList.add('hidden');
        }
    });
    
    // Remove active class from all buttons
    const tabButtons = document.querySelectorAll('.fee-tab');
    tabButtons.forEach(btn => {
        if (btn) {
            btn.classList.remove('active', 'bg-blue-600', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    // Show selected content tab
    const selectedContent = document.getElementById(contentId);
    if (selectedContent) {
        selectedContent.classList.remove('hidden');
    }
    
    // Add active class to selected button
    const selectedButton = document.getElementById(buttonId);
    if (selectedButton) {
        selectedButton.classList.add('active', 'bg-blue-600', 'text-white');
        selectedButton.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
} 
