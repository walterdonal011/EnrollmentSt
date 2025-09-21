// Registrar Payment Handlers
// These functions handle payment processing, receipt generation, and transaction management

// Payment Management Functions
function initializePayments() {
    // Add event listeners for payment functionality
    const paymentStudentSearchForm = document.getElementById('paymentStudentSearchForm');
    const paymentForm = document.getElementById('paymentForm');
    const feePaymentForm = document.getElementById('feePaymentForm');
    const onlinePaymentForm = document.getElementById('onlinePaymentForm');
    const receiptForm = document.getElementById('receiptForm');
    
    if (paymentStudentSearchForm) {
        paymentStudentSearchForm.addEventListener('submit', handlePaymentStudentSearch);
    }
    
    // Initialize the main payment form (Payments section)
    if (paymentForm) {
        initializePaymentFormHandler(paymentForm, 'paymentForm');
    }
    
    // Initialize the fee payment form (Fee Management section)
    if (feePaymentForm) {
        initializePaymentFormHandler(feePaymentForm, 'feePaymentForm');
    }
    
    if (onlinePaymentForm) {
        onlinePaymentForm.addEventListener('submit', handleOnlinePaymentProcessing);
    }
    
    if (receiptForm) {
        receiptForm.addEventListener('submit', handleReceiptGeneration);
    }
}

// Helper function to initialize payment form handlers
function initializePaymentFormHandler(form, formId) {
    console.log(`Initializing payment form handler for ${formId}:`, form);
    
        // Remove any existing event listeners to prevent conflicts
    const newForm = form.cloneNode(true);
    form.parentNode.replaceChild(newForm, form);
        
        // Get the new form reference
    const cleanForm = document.getElementById(formId);
    
    // Add the main event listener
    cleanForm.addEventListener('submit', handlePaymentProcessing);
    
    console.log(`${formId} event listener bound successfully`);
    console.log('Form element:', cleanForm);
    console.log('Form ID:', cleanForm.id);
        
        // Find the Process Payment button by ID first, then by text content as fallback
    let processPaymentButton = cleanForm.querySelector('#processPaymentBtn') || 
                              cleanForm.querySelector('#processFeePaymentBtn');
    
    console.log(`Looking for Process Payment button in ${formId}...`);
    console.log('Button with ID processPaymentBtn:', cleanForm.querySelector('#processPaymentBtn'));
    console.log('Button with ID processFeePaymentBtn:', cleanForm.querySelector('#processFeePaymentBtn'));
        
        if (!processPaymentButton) {
            // Fallback: find by text content
        processPaymentButton = Array.from(cleanForm.querySelectorAll('button')).find(btn => 
                btn.textContent.trim() === 'Process Payment'
            );
            console.log('Button found by text content:', processPaymentButton);
        }
        
        if (processPaymentButton) {
            console.log('Process Payment button found:', processPaymentButton);
            
            // Remove any existing event listeners
            const newButton = processPaymentButton.cloneNode(true);
            processPaymentButton.parentNode.replaceChild(newButton, processPaymentButton);
            
            // Add the event listener to the new button
            newButton.addEventListener('click', function(e) {
            console.log(`=== PROCESS PAYMENT BUTTON CLICKED IN ${formId.toUpperCase()} ===`);
                console.log('Button text:', this.textContent);
                console.log('Button type:', this.type);
                console.log('Form ID:', this.form ? this.form.id : 'No form');
                
                // Call the function directly with proper error handling
                try {
                    console.log('Calling handlePaymentProcessing...');
                    handlePaymentProcessing(e);
                } catch (error) {
                    console.error('Error calling handlePaymentProcessing:', error);
                    Swal.fire({
                        title: 'JavaScript Error',
                        text: `Error calling payment function: ${error.message}`,
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            });
            
            console.log('Process Payment button event listener bound successfully');
        } else {
            console.error('Process Payment button not found!');
            console.log('Available buttons in form:');
        const allButtons = cleanForm.querySelectorAll('button');
            allButtons.forEach((btn, index) => {
                console.log(`Button ${index}:`, {
                    text: btn.textContent,
                    type: btn.type,
                    id: btn.id,
                    attributes: Array.from(btn.attributes).map(attr => `${attr.name}="${attr.value}"`).join(', ')
                });
            });
            
            // Try to find it by ID or text content as fallback
        const fallbackButton = cleanForm.querySelector('#processPaymentBtn') || 
                              cleanForm.querySelector('#processFeePaymentBtn') ||
                              Array.from(cleanForm.querySelectorAll('button')).find(btn => 
                                      btn.textContent.trim().includes('Process Payment')
                                  );
            
            if (fallbackButton) {
                console.log('Process Payment button found by text content:', fallbackButton);
                // Add event listener to the fallback button
                fallbackButton.addEventListener('click', function(e) {
                console.log(`=== PROCESS PAYMENT BUTTON CLICKED (FALLBACK) IN ${formId.toUpperCase()} ===`);
                    e.preventDefault();
                    try {
                        const result = handlePaymentProcessing(e);
                        console.log('handlePaymentProcessing result:', result);
                    } catch (error) {
                        console.error('Error calling handlePaymentProcessing:', error);
                        Swal.fire({
                            title: 'JavaScript Error',
                            text: `Error calling payment function: ${error.message}`,
                            icon: 'error',
                            confirmButtonColor: '#EF4444'
                        });
                    }
                });
            } else {
                console.error('Process Payment button not found even with fallback methods');
            }
        }
        
        // Ensure form is properly initialized
        initializePaymentForm();
        
        // Comment out automatic loading to prevent JSON errors on page load
        // loadPaymentStatistics();
        // loadRecentTransactions();
        
        // Test if the function is globally accessible
        console.log('Global function test:');
        console.log('typeof handlePaymentProcessing:', typeof handlePaymentProcessing);
        console.log('window.handlePaymentProcessing:', typeof window.handlePaymentProcessing);
        
    // Make the function globally accessible if it's not already
        if (typeof handlePaymentProcessing === 'function') {
            window.handlePaymentProcessing = handlePaymentProcessing;
            console.log('✅ handlePaymentProcessing function made globally accessible');
        } else {
            console.error('❌ handlePaymentProcessing function is not defined!');
        }
    
    // Test the global function (commented out to prevent FormData errors during initialization)
    /*
    try {
        const testEvent = new Event('test');
        const result = handlePaymentProcessing(testEvent);
        console.log('Global function test result:', result);
    } catch (error) {
        console.error('Global function test error:', error);
    }
    */
}


// Initialize payment form with proper defaults
function initializePaymentForm() {
    console.log('Initializing payment form...');
    
    // Check if this is a page refresh by looking for the beforeunload event
    // If it's a refresh, clear the session storage to prevent auto-repopulation
    if (performance.navigation.type === 1) { // 1 = page refresh
        console.log('Page refresh detected, clearing session storage...');
        sessionStorage.removeItem('selectedPaymentStudentData');
        sessionStorage.removeItem('selectedPaymentStudentId');
        sessionStorage.removeItem('isPageRefresh');
        sessionStorage.removeItem('paymentFormReady');
    }
    
    // Only initialize form if we have a student selected and this is not a refresh
    const selectedStudentData = sessionStorage.getItem('selectedPaymentStudentData');
    const isPageRefresh = sessionStorage.getItem('isPageRefresh');
    
    if (selectedStudentData && !isPageRefresh) {
        const student = JSON.parse(selectedStudentData);
        console.log('Found existing student data, reinitializing form...');
        
        // Re-populate the form with the existing student data
        setTimeout(() => {
            populatePaymentForm(student, {});
        }, 100);
    }
    
    // Mark that this page has been loaded (to prevent auto-repopulation on refresh)
    sessionStorage.setItem('isPageRefresh', 'true');
    
    // Add additional validation event listeners
    const paymentTypeElement = document.getElementById('paymentType');
    const paymentMethodElement = document.querySelector('select[name="paymentMethod"]');
    const paymentAmountElement = document.getElementById('paymentAmount');
    
    if (paymentTypeElement) {
        paymentTypeElement.addEventListener('change', function() {
            console.log('Payment type changed to:', this.value);
            // Ensure the form validation is triggered
            this.dispatchEvent(new Event('input', { bubbles: true }));
        });
    }
    
    if (paymentMethodElement) {
        paymentMethodElement.addEventListener('change', function() {
            console.log('Payment method changed to:', this.value);
            // Ensure the form validation is triggered
            this.dispatchEvent(new Event('input', { bubbles: true }));
        });
    }
    
    if (paymentAmountElement) {
        paymentAmountElement.addEventListener('input', function() {
            console.log('Payment amount changed to:', this.value);
            // Ensure the form validation is triggered
            this.dispatchEvent(new Event('change', { bubbles: true }));
        });
    }
    
    // Test form event binding (without triggering validation)
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        console.log('Payment form found, event listeners properly bound');
    } else {
        console.error('Payment form not found during initialization!');
    }
    
    console.log('Payment form initialization complete');
    
    // Debug: Log current session storage state
    console.log('Current session storage state:');
    console.log('selectedPaymentStudentId:', sessionStorage.getItem('selectedPaymentStudentId'));
    console.log('selectedPaymentStudentData:', sessionStorage.getItem('selectedPaymentStudentData'));
    console.log('isPageRefresh:', sessionStorage.getItem('isPageRefresh'));
    console.log('paymentFormReady:', sessionStorage.getItem('paymentFormReady'));
}

// Payment Student Search and Selection
function handlePaymentStudentSearch(e) {
    e.preventDefault();
    
    // Reset payment form readiness and clear any existing payment data
    sessionStorage.removeItem('paymentFormReady');
    sessionStorage.removeItem('isPageRefresh'); // Reset refresh flag for new student
    console.log('Reset payment form readiness for new student search');
    
    const formData = new FormData(e.target);
    const searchTerm = formData.get('searchTerm');
    const searchType = formData.get('searchType');
    
    if (!searchTerm.trim()) {
        Swal.fire({
            title: 'Search Term Required',
            text: 'Please enter a search term to find students.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Validate search type and term combination
    if (searchType === 'student_id' && !searchTerm.trim()) {
        Swal.fire({
            title: 'Invalid Student ID',
            text: 'Please enter a valid student ID.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Validate student ID format (YYYY-00001 format)
    if (searchType === 'student_id' && !searchTerm.match(/^\d{4}-\d{5}$/)) {
        Swal.fire({
            title: 'Invalid Student ID Format',
            text: 'Student ID should be in format: YYYY-00001 (e.g., 2025-00001)',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    if (searchType === 'name' && !searchTerm.trim()) {
        Swal.fire({
            title: 'Invalid Name',
            text: 'Please enter a valid student name.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show loading state
    Swal.fire({
        title: 'Searching Students...',
        text: 'Please wait while we search for students.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Make AJAX call to search students
    fetch('../treasury_handler/search_payment_students.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            searchTerm: searchTerm,
            searchType: searchType
        })
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        
        if (data.success) {
            displayPaymentStudentSearchResults(data.students);
        } else {
            Swal.fire({
                title: 'Search Failed',
                text: data.message || 'Failed to search students.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        }
    })
    .catch(error => {
        Swal.close();
        Swal.fire({
            title: 'Search Error',
            text: 'Failed to search students. Please try again.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    });
}

// Display payment student search results
function displayPaymentStudentSearchResults(students) {
    const resultsContainer = document.getElementById('paymentStudentSearchResults');
    if (!resultsContainer) return;
    
    resultsContainer.innerHTML = '';
    
    if (students.length === 0) {
        resultsContainer.innerHTML = `
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-1.009-5.824-2.562M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <p class="text-gray-500">No students found matching your search criteria.</p>
            </div>
        `;
        return;
    }
    
    students.forEach(student => {
        const studentCard = document.createElement('div');
        studentCard.className = 'bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition';
        studentCard.innerHTML = `
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">${student.full_name}</h3>
                    <p class="text-sm text-gray-600">Student ID: ${student.student_id}</p>
                    <p class="text-sm text-gray-600">Course: ${student.course}</p>
                    <p class="text-sm text-gray-600">Year Level: ${student.year_level}</p>
                    <p class="text-sm text-gray-600">Status: <span class="px-2 py-1 text-xs rounded-full ${getPaymentStatusColor(student.status)}">${student.status}</span></p>
                    ${student.assessment_amount ? `<p class="text-sm text-gray-600">Assessment: ₱${student.assessment_amount.toLocaleString()}</p>` : ''}
                </div>
                <div class="flex space-x-2">
                    <button onclick="selectPaymentStudent('${student.id}')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Select
                    </button>
                    <button onclick="viewPaymentStudentDetails('${student.id}')" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        View
                    </button>
                </div>
            </div>
        `;
        resultsContainer.appendChild(studentCard);
    });
}

// Get payment status color class
function getPaymentStatusColor(status) {
    switch (status.toLowerCase()) {
        case 'paid':
            return 'bg-green-100 text-green-800';
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'partial':
            return 'bg-blue-100 text-blue-800';
        case 'overdue':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Select student for payment processing
function selectPaymentStudent(studentId) {
    // Store selected student ID
    sessionStorage.setItem('selectedPaymentStudentId', studentId);
    
    // Load student details for payment
    loadPaymentStudentDetails(studentId);
    
    // Switch to manual payment tab
    showManualPaymentTab();
    
    // Also update online payment student info
    fetch(`../treasury_handler/get_student_profile.php?id=${studentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateOnlinePaymentStudentInfo(data.student, data.assessment);
            }
        })
        .catch(error => {
            console.error('Error loading student profile for online payment:', error);
        });
    
    Swal.fire({
        title: 'Student Selected',
        text: 'Student has been selected for payment processing.',
        icon: 'success',
        confirmButtonColor: '#10B981'
    });
}

// Load payment student details
function loadPaymentStudentDetails(studentId) {
    fetch(`../treasury_handler/get_payment_student_details.php?id=${studentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populatePaymentForm(data.student, data.assessment);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to load student details.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: 'Error',
                text: 'Failed to load student details. Please try again.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        });
}

// Populate payment form with student data
function populatePaymentForm(student, assessment) {
    // Clear any existing payment form data first
    clearPaymentForm();
    
    // Update manual payment form
    const nameElement = document.getElementById('selectedPaymentStudentName');
    const idElement = document.getElementById('selectedPaymentStudentId');
    const courseElement = document.getElementById('selectedPaymentStudentCourse');
    const yearElement = document.getElementById('selectedPaymentStudentYear');
    
    if (nameElement) nameElement.textContent = student.full_name;
    if (idElement) idElement.textContent = student.student_id;
    if (courseElement) courseElement.textContent = student.course;
    if (yearElement) yearElement.textContent = student.year_level;
    
    // Add balance information to the form
    const cashBalanceElement = document.getElementById('selectedPaymentStudentCashBalance');
    const installmentBalanceElement = document.getElementById('selectedPaymentStudentInstallmentBalance');
    const unitsElement = document.getElementById('selectedPaymentStudentUnits');
    
    // Debug logging
    console.log('Student data received:', student);
    console.log('Fee components:', {
        tuition_fee: student.tuition_fee,
        laboratory_fee: student.laboratory_fee,
        miscellaneous_fee: student.miscellaneous_fee,
        installment_charge: student.installment_charge,
        total_units: student.total_units
    });
    
    if (cashBalanceElement) {
        // Always show the remaining balance for cash payments
        if (student.remaining_balance !== undefined && student.total_paid !== undefined) {
            // Show remaining balance after any payments
            cashBalanceElement.textContent = `₱${parseFloat(student.remaining_balance).toFixed(2)}`;
        } else {
            // Fallback to original calculation
        const tuitionFee = parseFloat(student.tuition_fee || 0);
        const laboratoryFee = parseFloat(student.laboratory_fee || 0);
        const miscellaneousFee = parseFloat(student.miscellaneous_fee || 0);
        const cashTotal = (tuitionFee + laboratoryFee + miscellaneousFee).toFixed(2);
        console.log('Calculated cash total:', cashTotal, 'from fees:', { tuitionFee, laboratoryFee, miscellaneousFee });
        cashBalanceElement.textContent = `₱${cashTotal}`;
        }
    }
    
    if (installmentBalanceElement) {
        // Always show the remaining balance for installment payments
        if (student.remaining_balance !== undefined && student.total_paid !== undefined) {
            // Show remaining balance after any payments
            installmentBalanceElement.textContent = `₱${parseFloat(student.remaining_balance).toFixed(2)}`;
        } else {
            // Fallback to original calculation
        const tuitionFee = parseFloat(student.tuition_fee || 0);
        const laboratoryFee = parseFloat(student.laboratory_fee || 0);
        const miscellaneousFee = parseFloat(student.miscellaneous_fee || 0);
        const installmentCharge = parseFloat(student.installment_charge || 0);
        const installmentTotal = (tuitionFee + laboratoryFee + miscellaneousFee + installmentCharge).toFixed(2);
        console.log('Calculated installment total:', installmentTotal, 'from fees:', { tuitionFee, laboratoryFee, miscellaneousFee, installmentCharge });
        installmentBalanceElement.textContent = `₱${installmentTotal}`;
        }
    }
    
    if (unitsElement) {
        console.log('Setting total units:', student.total_units);
        unitsElement.textContent = student.total_units || '-';
    }
    
    // Add enrollment date information to the form
    const enrollmentDateElement = document.getElementById('selectedPaymentStudentEnrollmentDate');
    if (enrollmentDateElement) {
        enrollmentDateElement.textContent = student.enrollment_date || '-';
    }
    
    // Assessment functionality removed - no longer needed for admission flow
    
    // Store student data
    sessionStorage.setItem('selectedPaymentStudentData', JSON.stringify(student));
    
    // Set default form values
    const paymentTypeSelect = document.getElementById('paymentType');
    const paymentMethodSelect = document.querySelector('select[name="paymentMethod"]');
    
    console.log('Setting default form values...');
    console.log('Payment Type Element:', paymentTypeSelect);
    console.log('Payment Method Element:', paymentMethodSelect);
    
    if (paymentTypeSelect) {
        // Set the value to installment
        paymentTypeSelect.value = 'installment';
        
        // Trigger the change event to update the form
        const changeEvent = new Event('change', { bubbles: true });
        paymentTypeSelect.dispatchEvent(changeEvent);
        
        console.log('Set Payment Type to:', paymentTypeSelect.value);
    } else {
        console.error('Payment Type select element not found!');
    }
    
    if (paymentMethodSelect) {
        // Set the value to Cash
        paymentMethodSelect.value = 'Cash';
        
        // Trigger the change event to update the form
        const changeEvent = new Event('change', { bubbles: true });
        paymentMethodSelect.dispatchEvent(changeEvent);
        
        console.log('Set Payment Method to:', paymentMethodSelect.value);
    } else {
        console.error('Payment Method select element not found!');
    }
    
    // Verify the values were set and ensure form is properly updated
    setTimeout(() => {
        console.log('Form values after setting defaults:');
        console.log('Payment Type:', paymentTypeSelect ? paymentTypeSelect.value : 'NOT FOUND');
        console.log('Payment Method:', paymentMethodSelect ? paymentMethodSelect.value : 'NOT FOUND');
        
        // Also check the actual HTML
        console.log('Payment Type HTML:', paymentTypeSelect ? paymentTypeSelect.outerHTML : 'NOT FOUND');
        console.log('Payment Method HTML:', paymentMethodSelect ? paymentMethodSelect.outerHTML : 'NOT FOUND');
        
        // Do not auto-fill payment amount - let user enter it manually
        if (paymentTypeSelect && paymentTypeSelect.value === 'installment') {
            const paymentAmount = document.getElementById('paymentAmount');
            if (paymentAmount) {
                // Clear any existing value and set placeholder for guidance only
                paymentAmount.value = '';
                paymentAmount.placeholder = 'Enter payment amount';
                console.log('Payment amount field cleared - user must enter amount manually');
            }
        }
        
        // Mark the form as ready for submission
        sessionStorage.setItem('paymentFormReady', 'true');
        console.log('Payment form is now ready for submission');
    }, 200);
    
    // Also update online payment form
    updateOnlinePaymentStudentInfo(student, assessment);
}

// Online Payment Processing
function handleOnlinePaymentProcessing(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const paymentAmount = parseFloat(formData.get('onlinePaymentAmount'));
    const paymentGateway = formData.get('paymentGateway');
    const transactionReference = formData.get('transactionReference');
    const paymentNotes = formData.get('onlinePaymentNotes');
    
    const selectedStudentId = sessionStorage.getItem('selectedPaymentStudentId');
    const assessmentData = JSON.parse(sessionStorage.getItem('selectedAssessmentData') || '{}');
    
    if (!selectedStudentId) {
        Swal.fire({
            title: 'No Student Selected',
            text: 'Please select a student first before processing payment.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    if (!paymentAmount || paymentAmount <= 0) {
        Swal.fire({
            title: 'Invalid Payment Amount',
            text: 'Please enter a valid payment amount.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    if (!paymentGateway) {
        Swal.fire({
            title: 'No Payment Gateway Selected',
            text: 'Please select a payment gateway first.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show confirmation dialog
    Swal.fire({
        title: 'Confirm Online Payment',
        text: `Process payment of ₱${paymentAmount.toLocaleString()} through ${paymentGateway}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Process Payment',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Processing Payment...',
                text: 'Please wait while we process your payment.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Prepare payment data
            const paymentData = new FormData();
            paymentData.append('studentId', selectedStudentId);
            paymentData.append('paymentAmount', paymentAmount);
            paymentData.append('paymentMethod', `Online - ${paymentGateway}`);
            paymentData.append('paymentReference', transactionReference || `TXN-${Date.now()}`);
            paymentData.append('paymentNotes', paymentNotes || `Online payment through ${paymentGateway}`);
            paymentData.append('paymentStatus', 'Paid');
            
            // Debug logging
            console.log('Sending payment data:', paymentData);
            console.log('Selected Student ID from sessionStorage:', selectedStudentId);
            console.log('Student ID type:', typeof selectedStudentId);
            console.log('Student ID length:', selectedStudentId ? selectedStudentId.length : 'undefined');
            
            // Validate that we have a student ID before sending
            if (!selectedStudentId || selectedStudentId === '' || selectedStudentId === 'undefined') {
                console.error('No valid student ID found!');
                Swal.fire({
                    title: 'No Student Selected',
                    text: 'Please select a student first before processing payment.',
                    icon: 'warning',
                    confirmButtonColor: '#F59E0B'
                });
                return;
            }
            
            // Debug: Log the exact request being sent
            console.log('=== REQUEST DETAILS ===');
            console.log('URL:', '../treasury_handler/process_payment.php');
            console.log('Method:', 'POST');
            console.log('Headers:', { 'Content-Type': 'application/json' });
            console.log('Body (JSON):', JSON.stringify(paymentData));
            console.log('Body (raw):', paymentData);
            console.log('=== END REQUEST DETAILS ===');
            
            // Make AJAX call to process payment
            fetch('../treasury_handler/process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(paymentData)
            })
            .then(response => {
                console.log('Response received:', response);
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Response data received:', data);
                Swal.close();
                
                if (data.success) {
                    Swal.fire({
                        title: 'Payment Processed!',
                        text: 'Payment has been processed successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Store transaction data for receipt generation
                        sessionStorage.setItem('lastTransactionData', JSON.stringify(data.transaction));
                        
                        // Switch to receipt tab
                        showReceiptTab();
                        
                        // Refresh data
                        // loadPaymentStatistics();
                        // loadRecentTransactions();
                    });
                } else {
                    // Show detailed error message with debug info if available
                    let errorMessage = data.message || 'Failed to process online payment.';
                    if (data.debug) {
                        console.error('Payment error debug info:', data.debug);
                        errorMessage += ' Check console for details.';
                    }
                    
                    Swal.fire({
                        title: 'Payment Failed',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Payment processing error:', error);
                Swal.fire({
                    title: 'Payment Error',
                    text: 'Failed to process online payment. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Manual form validation function
function validatePaymentForm() {
    console.log('=== VALIDATING PAYMENT FORM ===');
    
    // Determine which form to validate based on active section
    const paymentsSection = document.getElementById('payments');
    const feesSection = document.getElementById('fees');
    
    let formId = 'paymentForm'; // default
    if (paymentsSection && !paymentsSection.classList.contains('hidden')) {
        formId = 'paymentForm';
        console.log('Validating paymentForm (Payments section)');
    } else if (feesSection && !feesSection.classList.contains('hidden')) {
        formId = 'feePaymentForm';
        console.log('Validating feePaymentForm (Fee Management section)');
    }
    
    // Get the active form
    const activeForm = document.getElementById(formId);
    if (!activeForm) {
        console.error('❌ Active form not found:', formId);
        return false;
    }
    
    // Get elements from the active form using form.elements collection
    const paymentTypeElement = activeForm.elements['paymentType'];
    const paymentMethodElement = activeForm.elements['paymentMethod'];
    const paymentAmountElement = activeForm.elements['paymentAmount'];
    
    console.log('Validation - Elements found:');
    console.log('Payment Type Element:', paymentTypeElement);
    console.log('Payment Method Element:', paymentMethodElement);
    console.log('Payment Amount Element:', paymentAmountElement);
    
    // Check if elements exist first
    if (!paymentTypeElement) {
        console.error('❌ Payment Type element not found!');
        Swal.fire({
            title: 'Form Error',
            text: 'Payment Type field not found. Please refresh the page.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return false;
    }
    
    if (!paymentMethodElement) {
        console.error('❌ Payment Method element not found!');
        Swal.fire({
            title: 'Form Error',
            text: 'Payment Method field not found. Please refresh the page.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return false;
    }
    
    if (!paymentAmountElement) {
        console.error('❌ Payment Amount element not found!');
        Swal.fire({
            title: 'Form Error',
            text: 'Payment Amount field not found. Please refresh the page.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
        return false;
    }
    
    // Check if student ID is available in session storage
    const selectedStudentId = sessionStorage.getItem('selectedPaymentStudentId');
    if (!selectedStudentId || selectedStudentId === '' || selectedStudentId === 'undefined') {
        console.error('❌ Student ID not found in session storage!');
        console.log('Available session storage keys:', Object.keys(sessionStorage));
        console.log('selectedPaymentStudentData:', sessionStorage.getItem('selectedPaymentStudentData'));
        
        Swal.fire({
            title: 'Student Not Selected',
            text: 'Please search for and select a student first before processing payment.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return false;
    }
    
    console.log('✅ Student ID found in session storage:', selectedStudentId);
    
    let isValid = true;
    let errors = [];
    
    // Check payment type
    if (!paymentTypeElement.value || paymentTypeElement.value === '') {
        console.log('❌ Payment type validation failed - value is empty');
        errors.push('Payment type is required');
        isValid = false;
    } else {
        console.log('✅ Payment type validation passed:', paymentTypeElement.value);
    }
    
    // Check payment method
    if (!paymentMethodElement.value || paymentMethodElement.value === '') {
        console.log('❌ Payment method validation failed - value is empty');
        errors.push('Payment method is required');
        isValid = false;
    } else {
        console.log('✅ Payment method validation passed:', paymentMethodElement.value);
    }
    
    // Check payment amount
    console.log('🔍 Payment Amount Element Details:');
    console.log('  - Element:', paymentAmountElement);
    console.log('  - Value:', paymentAmountElement.value);
    console.log('  - Value type:', typeof paymentAmountElement.value);
    console.log('  - Value length:', paymentAmountElement.value.length);
    console.log('  - Is empty check:', !paymentAmountElement.value);
    console.log('  - Is empty string check:', paymentAmountElement.value === '');
    
    if (!paymentAmountElement.value || paymentAmountElement.value === '') {
        console.log('❌ Payment amount validation failed - value is empty');
        errors.push('Payment amount is required');
        isValid = false;
    } else {
        console.log('✅ Payment amount validation passed:', paymentAmountElement.value);
    }
    
    // Validate payment amount is a valid number
    if (paymentAmountElement && paymentAmountElement.value) {
        const amount = parseFloat(paymentAmountElement.value);
        if (isNaN(amount) || amount <= 0) {
            console.log('❌ Payment amount number validation failed:', amount);
            errors.push('Payment amount must be a valid positive number');
            isValid = false;
        } else {
            console.log('✅ Payment amount number validation passed:', amount);
        }
    }
    
    console.log('Validation result:', { isValid, errors });
    
    if (!isValid) {
        console.error('Form validation failed:', errors);
        Swal.fire({
            title: 'Form Validation Failed',
            html: `Please fix the following errors:<br><br>${errors.map(error => `• ${error}`).join('<br>')}`,
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    } else {
        console.log('✅ Form validation passed');
    }
    
    console.log('=== END VALIDATION ===');
    return isValid;
}

// Function to manually ensure form values are set
function ensureFormValues() {
    console.log('Ensuring form values are properly set...');
    
    // Determine which form to update based on active section
    const paymentsSection = document.getElementById('payments');
    const feesSection = document.getElementById('fees');
    
    let formId = 'paymentForm'; // default
    if (paymentsSection && !paymentsSection.classList.contains('hidden')) {
        formId = 'paymentForm';
        console.log('Updating paymentForm (Payments section)');
    } else if (feesSection && !feesSection.classList.contains('hidden')) {
        formId = 'feePaymentForm';
        console.log('Updating feePaymentForm (Fee Management section)');
    }
    
    // Get the active form
    const activeForm = document.getElementById(formId);
    if (!activeForm) {
        console.error('❌ Active form not found:', formId);
        return;
    }
    
    // Get elements from the active form using form.elements collection
    const paymentTypeElement = activeForm.elements['paymentType'];
    const paymentMethodElement = activeForm.elements['paymentMethod'];
    const paymentAmountElement = activeForm.elements['paymentAmount'];
    
    // Get student data to calculate proper values
    const studentData = JSON.parse(sessionStorage.getItem('selectedPaymentStudentData') || '{}');
    
    // Ensure payment type is set
    if (paymentTypeElement && (!paymentTypeElement.value || paymentTypeElement.value === '')) {
        paymentTypeElement.value = 'installment';
        console.log('Set Payment Type to installment');
    }
    
    // Ensure payment method is set
    if (paymentMethodElement && (!paymentMethodElement.value || paymentMethodElement.value === '')) {
        paymentMethodElement.value = 'Cash';
        console.log('Set Payment Method to Cash');
    }
    
    // Ensure payment amount is set for installment
    if (paymentAmountElement && paymentTypeElement && paymentTypeElement.value === 'installment') {
        console.log('🔍 Checking payment amount before auto-set:');
        console.log('  - Current value:', paymentAmountElement.value);
        console.log('  - Is empty check:', !paymentAmountElement.value);
        console.log('  - Is empty string check:', paymentAmountElement.value === '');
        
        if (!paymentAmountElement.value || paymentAmountElement.value === '') {
            const tuitionFee = parseFloat(studentData.tuition_fee || 0);
            const laboratoryFee = parseFloat(studentData.laboratory_fee || 0);
            const miscellaneousFee = parseFloat(studentData.miscellaneous_fee || 0);
            const installmentCharge = parseFloat(studentData.installment_charge || 0);
            const installmentTotal = tuitionFee + laboratoryFee + miscellaneousFee + installmentCharge;
            const minPayment = Math.min(3000, installmentTotal);
            
            paymentAmountElement.value = minPayment;
            console.log('Set Payment Amount to:', minPayment);
        } else {
            console.log('Payment amount already has a value, not auto-setting');
        }
    }
    
    // Trigger change events to ensure form validation recognizes the values
    if (paymentTypeElement) {
        paymentTypeElement.dispatchEvent(new Event('change', { bubbles: true }));
        paymentTypeElement.dispatchEvent(new Event('input', { bubbles: true }));
    }
    
    if (paymentMethodElement) {
        paymentMethodElement.dispatchEvent(new Event('change', { bubbles: true }));
        paymentMethodElement.dispatchEvent(new Event('input', { bubbles: true }));
    }
    
    if (paymentAmountElement) {
        paymentAmountElement.dispatchEvent(new Event('change', { bubbles: true }));
        paymentAmountElement.dispatchEvent(new Event('input', { bubbles: true }));
    }
    
    console.log('Form values ensured. Current values:');
    console.log('Payment Type:', paymentTypeElement ? paymentTypeElement.value : 'NOT FOUND');
    console.log('Payment Method:', paymentMethodElement ? paymentMethodElement.value : 'NOT FOUND');
    console.log('Payment Amount:', paymentAmountElement ? paymentAmountElement.value : 'NOT FOUND');
}

// Manual Payment Processing
async function handlePaymentProcessing(e = null) {
    console.log('🔍 Function definition reached - handlePaymentProcessing is running!');
    
    try {
        console.log('🚀 === HANDLE PAYMENT PROCESSING FUNCTION CALLED ===');
        console.log('Function execution started');
        
        // If no event is passed, create a mock event or get the form directly
        let event = e;
        let form;
        
        if (event && event.target) {
            // Get the form from the button that was clicked
            const clickedButton = event.target;
            form = clickedButton.form || clickedButton.closest('form');
            
            console.log('Event object:', event);
            console.log('Event type:', event.type);
            console.log('Event target (button):', event.target);
            console.log('Form from button:', form);
            console.log('Function context (this):', this);
            console.log('Function arguments:', arguments);
            
            // Check if preventDefault exists and call it
            if (typeof event.preventDefault === 'function') {
                console.log('Calling e.preventDefault()...');
                event.preventDefault();
                console.log('e.preventDefault() called successfully');
            } else {
                console.log('e.preventDefault is not available, continuing...');
            }
        } else {
            // No event passed, get the form directly
            // Try to find the active form based on which section is visible
            const paymentsSection = document.getElementById('payments');
            const feesSection = document.getElementById('fees');
            
            if (paymentsSection && !paymentsSection.classList.contains('hidden')) {
            form = document.getElementById('paymentForm');
                console.log('Payments section active, using paymentForm:', form);
            } else if (feesSection && !feesSection.classList.contains('hidden')) {
                form = document.getElementById('feePaymentForm');
                console.log('Fees section active, using feePaymentForm:', form);
            } else {
                // Fallback to paymentForm
                form = document.getElementById('paymentForm');
                console.log('No section detected, fallback to paymentForm:', form);
            }
            console.log('No event passed, using form directly:', form);
        }
        
        console.log('=== FORM SUBMISSION STARTED ===');
        console.log('Form submission event triggered');
        console.log('Form target:', form);
        console.log('Form ID:', form ? form.id : 'NOT FOUND');
        console.log('Form type:', typeof form);
        console.log('Form constructor:', form ? form.constructor.name : 'NOT FOUND');
        console.log('Is HTMLFormElement:', form instanceof HTMLFormElement);
        
        // Safety check - ensure we have a valid form
        if (!form || !(form instanceof HTMLFormElement)) {
            console.error('❌ Invalid form detected!');
            console.error('Form:', form);
            console.error('Form type:', typeof form);
            console.error('Is HTMLFormElement:', form instanceof HTMLFormElement);
            
            Swal.fire({
                title: 'Form Error',
                text: 'The payment form could not be found. Please refresh the page and try again.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        // Don't call ensureFormValues() during payment processing to avoid interfering with user input
        console.log('Skipping ensureFormValues() to preserve user input...');
        
        // Small delay to ensure DOM is stable
        console.log('Waiting for DOM to stabilize...');
        await new Promise(resolve => setTimeout(resolve, 100));
        
        // Get form values directly from the active form (context-aware)
        console.log('🔍 Debugging form structure:');
        console.log('Form element:', form);
        console.log('Form HTML:', form.outerHTML);
        console.log('All form elements:', form.elements);
        
        // Get elements using form.elements collection (more reliable than querySelector)
        const paymentTypeElement = form.elements['paymentType'];
        const paymentMethodElement = form.elements['paymentMethod'];
        const paymentAmountElement = form.elements['paymentAmount'];
        
        // Debug: Check if the payment amount element has any event listeners that might interfere
        console.log('🔍 Payment Amount Element Event Listeners:');
        console.log('  - Element:', paymentAmountElement);
        console.log('  - Current value:', paymentAmountElement ? paymentAmountElement.value : 'ELEMENT NOT FOUND');
        console.log('  - Default value:', paymentAmountElement ? paymentAmountElement.defaultValue : 'N/A');
        console.log('  - Placeholder:', paymentAmountElement ? paymentAmountElement.placeholder : 'N/A');
        console.log('  - Attributes:', paymentAmountElement ? Array.from(paymentAmountElement.attributes).map(attr => `${attr.name}="${attr.value}"`).join(', ') : 'N/A');
        
        console.log('🔍 Element search results:');
        console.log('paymentTypeElement found:', paymentTypeElement);
        console.log('paymentMethodElement found:', paymentMethodElement);
        console.log('paymentAmountElement found:', paymentAmountElement);
        
        console.log('Direct DOM values:');
        console.log('Payment Type Element:', paymentTypeElement);
        console.log('Payment Type Element value:', paymentTypeElement ? paymentTypeElement.value : 'NOT FOUND');
        console.log('Payment Method Element:', paymentMethodElement);
        console.log('Payment Method Element value:', paymentMethodElement ? paymentMethodElement.value : 'NOT FOUND');
        console.log('Payment Amount Element:', paymentAmountElement);
        console.log('Payment Amount Element value:', paymentAmountElement ? paymentAmountElement.value : 'NOT FOUND');
        
        // Safety check - if elements are not found, show error and return
        if (!paymentTypeElement || !paymentMethodElement || !paymentAmountElement) {
            console.error('❌ Required form elements not found!');
            console.error('paymentTypeElement:', paymentTypeElement);
            console.error('paymentMethodElement:', paymentMethodElement);
            console.error('paymentAmountElement:', paymentAmountElement);
            
            Swal.fire({
                title: 'Form Error',
                text: 'Required form fields could not be found. Please refresh the page and try again.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        // Also check session storage
        console.log('Session storage check:');
        console.log('selectedPaymentStudentId:', sessionStorage.getItem('selectedPaymentStudentId'));
        console.log('selectedPaymentStudentData:', sessionStorage.getItem('selectedPaymentStudentData'));
        
        // Force a small delay to ensure DOM is updated
        await new Promise(resolve => setTimeout(resolve, 100));
        
        console.log('=== FORM SUBMISSION CONTINUING ===');
        
        // Final validation - ensure we have all required values
        if (!paymentTypeElement.value || !paymentMethodElement.value || !paymentAmountElement.value) {
            console.error('Required fields are still missing after update!');
            
            // Use the manual validation function for better error reporting
            validatePaymentForm();
            return;
        }
        
        // Validate payment amount is a valid number
        const paymentAmount = parseFloat(paymentAmountElement.value);
        if (isNaN(paymentAmount) || paymentAmount <= 0) {
            console.error('Invalid payment amount:', paymentAmountElement.value);
            Swal.fire({
                title: 'Invalid Payment Amount',
                text: 'Please enter a valid payment amount.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        // Use manual validation function for comprehensive check
        if (!validatePaymentForm()) {
            return;
        }
        
        // Final form validation check - ensure the browser recognizes the form as valid
        if (!form || !(form instanceof HTMLFormElement)) {
            console.error('Form validation failed! Form is not valid HTMLFormElement:', form);
            Swal.fire({
                title: 'Form Error',
                text: 'The payment form could not be found or is invalid.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        if (!form.checkValidity()) {
            console.error('Form validation failed! Form validity:', form.checkValidity());
            console.error('Form validation message:', form.validationMessage);
            
            // Force the browser to show validation errors
            form.reportValidity();
            
            Swal.fire({
                title: 'Form Validation Failed',
                text: 'Please ensure all required fields are properly filled.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        console.log('All form validation passed! Proceeding with payment...');
        
        // Get the final values for processing
        const finalPaymentType = paymentTypeElement.value;
        const finalPaymentMethod = paymentMethodElement.value;
        const finalPaymentAmount = paymentAmount;
        
        console.log('Payment values for processing:', {
            paymentType: finalPaymentType,
            paymentMethod: finalPaymentMethod,
            paymentAmount: finalPaymentAmount
        });
        
        // Debug: Check if the form elements actually have values
        console.log('Form element values check:');
        console.log('Payment Type Element:', paymentTypeElement);
        console.log('Payment Type Element value:', paymentTypeElement ? paymentTypeElement.value : 'NOT FOUND');
        console.log('Payment Method Element:', paymentMethodElement);
        console.log('Payment Method Element value:', paymentMethodElement ? paymentMethodElement.value : 'NOT FOUND');
        console.log('Payment Amount Element:', paymentAmountElement);
        console.log('Payment Amount Element value:', paymentAmountElement ? paymentAmountElement.value : 'NOT FOUND');
        
        // Also check the form's actual data
        if (!form || !(form instanceof HTMLFormElement)) {
            console.error('Form is not valid HTMLFormElement:', form);
            Swal.fire({
                title: 'Form Error',
                text: 'The payment form could not be found or is invalid.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        const formDataCheck = new FormData(form);
        console.log('FormData check:');
        for (let [key, value] of formDataCheck.entries()) {
            console.log(`${key}: ${value}`);
        }
        
        // Fallback: If any values are missing, try to read them directly from the form
        let actualPaymentType = finalPaymentType;
        let actualPaymentMethod = finalPaymentMethod;
        let actualPaymentAmount = finalPaymentAmount;
        
        if (!actualPaymentType || actualPaymentType === '') {
            actualPaymentType = paymentTypeElement ? paymentTypeElement.value : '';
            console.log('Fallback: Read payment type from element:', actualPaymentType);
        }
        
        if (!actualPaymentMethod || actualPaymentMethod === '') {
            actualPaymentMethod = paymentMethodElement ? paymentMethodElement.value : '';
            console.log('Fallback: Read payment method from element:', actualPaymentMethod);
        }
        
        if (!actualPaymentAmount || actualPaymentAmount === '') {
            actualPaymentAmount = paymentAmountElement ? parseFloat(paymentAmountElement.value) : 0;
            console.log('Fallback: Read payment amount from element:', actualPaymentAmount);
        }
        
        // Final check: if any values are still missing, show error
        if (!actualPaymentType || !actualPaymentMethod || !actualPaymentAmount) {
            console.error('Critical: Form values are still missing after fallback!');
            console.error('Payment Type:', actualPaymentType);
            console.error('Payment Method:', actualPaymentMethod);
            console.error('Payment Amount:', actualPaymentAmount);
            
            Swal.fire({
                title: 'Form Values Missing',
                html: `Unable to read form values. Please refresh the page and try again.<br><br>
                       Payment Type: ${actualPaymentType || 'MISSING'}<br>
                       Payment Method: ${actualPaymentMethod || 'MISSING'}<br>
                       Payment Amount: ${actualPaymentAmount || 'MISSING'}`,
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
            return;
        }
        
        console.log('Final validated values:', {
            paymentType: actualPaymentType,
            paymentMethod: actualPaymentMethod,
            paymentAmount: actualPaymentAmount
        });
        
        // Create form data
        let formData;
        if (form && form.tagName === 'FORM') {
            formData = new FormData(form);
        } else {
            // If target is not a form, create an empty FormData and populate it manually
            console.log('Target is not a form, creating FormData manually');
            formData = new FormData();
        }
        
        // Ensure the form data has the correct values
        formData.set('paymentType', actualPaymentType);
        formData.set('paymentMethod', actualPaymentMethod);
        formData.set('paymentAmount', actualPaymentAmount);
        
        console.log('FormData after setting values:');
        for (let [key, value] of formData.entries()) {
            console.log(`${key}: ${value}`);
        }
        
        console.log('FormData created successfully');
        
        const selectedStudentId = sessionStorage.getItem('selectedPaymentStudentId');
        const assessmentData = JSON.parse(sessionStorage.getItem('selectedAssessmentData') || '{}');
        
        // Debug logging
        console.log('Selected Student ID:', selectedStudentId);
        console.log('Assessment Data:', assessmentData);
        
        if (!selectedStudentId) {
            Swal.fire({
                title: 'No Student Selected',
                text: 'Please select a student first before processing payment.',
                icon: 'warning',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }
        
        // Get student data
        const studentData = JSON.parse(sessionStorage.getItem('selectedPaymentStudentData') || '{}');
        
        // Debug logging
        console.log('Payment Type:', actualPaymentType);
        console.log('Student Data:', studentData);
        
        // Validate installment payment minimum
        if (actualPaymentType === 'installment') {
            const minPayment = Math.min(3000, parseFloat(studentData.tuition_fee || 0) + parseFloat(studentData.laboratory_fee || 0) + parseFloat(studentData.miscellaneous_fee || 0) + parseFloat(studentData.installment_charge || 0));
            
            if (actualPaymentAmount < minPayment) {
                Swal.fire({
                    title: 'Invalid Installment Payment',
                    text: `Minimum payment for installment is ₱${minPayment.toFixed(2)}.`,
                    icon: 'warning',
                    confirmButtonColor: '#F59E0B'
                });
                return;
            }
        }
        
        // Show confirmation dialog
        const studentNameElement = document.getElementById('selectedPaymentStudentName');
        const studentName = studentNameElement ? studentNameElement.textContent : 'Selected Student';
        
        Swal.fire({
            title: 'Confirm Payment',
            text: `Process payment of ₱${actualPaymentAmount.toLocaleString()} for ${studentName}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10B981',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Yes, process payment!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Processing Payment...',
                    text: 'Please wait while we process the payment.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Calculate remaining balance for installment payments
                let remainingBalance = 0;
                if (actualPaymentType === 'installment') {
                    const installmentTotal = parseFloat(studentData.tuition_fee || 0) + parseFloat(studentData.laboratory_fee || 0) + parseFloat(studentData.miscellaneous_fee || 0) + parseFloat(studentData.installment_charge || 0);
                    remainingBalance = installmentTotal - actualPaymentAmount;
                }
                
                // Prepare payment data
                const paymentData = {
                    studentId: selectedStudentId,
                    paymentAmount: actualPaymentAmount,
                    paymentMethod: actualPaymentMethod,
                    paymentType: actualPaymentType,
                    remainingBalance: remainingBalance,
                    assessmentId: assessmentData.id
                };
                
                // Debug logging
                console.log('Sending payment data:', paymentData);
                console.log('Selected Student ID from sessionStorage:', selectedStudentId);
                console.log('Student ID type:', typeof selectedStudentId);
                console.log('Student ID length:', selectedStudentId ? selectedStudentId.length : 'undefined');
                
                // Validate that we have a student ID before sending
                if (!selectedStudentId || selectedStudentId === '' || selectedStudentId === 'undefined') {
                    console.error('No valid student ID found!');
                    Swal.fire({
                        title: 'No Student Selected',
                        text: 'Please select a student first before processing payment.',
                        icon: 'warning',
                        confirmButtonColor: '#F59E0B'
                    });
                    return;
                }
                
                // Debug: Log the exact request being sent
                console.log('=== REQUEST DETAILS ===');
                console.log('URL:', '../treasury_handler/process_payment.php');
                console.log('Method:', 'POST');
                console.log('Headers:', { 'Content-Type': 'application/json' });
                console.log('Body (JSON):', JSON.stringify(paymentData));
                console.log('Body (raw):', paymentData);
                console.log('=== END REQUEST DETAILS ===');
                
                // Make AJAX call to process payment
                fetch('../treasury_handler/process_payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(paymentData)
                })
                .then(response => {
                    console.log('Response received:', response);
                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data received:', data);
                    Swal.close();
                    
                    if (data.success) {
                        // Get transaction data from the correct location in response
                        const transactionData = data.data ? data.data.transaction : data.transaction;
                        
                        if (!transactionData) {
                            console.error('Transaction data not found in response:', data);
                        Swal.fire({
                                title: 'Payment Processed',
                                text: 'Payment was processed successfully, but receipt data is unavailable.',
                            icon: 'success',
                            confirmButtonColor: '#10B981'
                            });
                            return;
                        }
                        
                            // Store transaction data for receipt generation
                        sessionStorage.setItem('lastTransactionData', JSON.stringify(transactionData));
                        
                        Swal.fire({
                            title: 'Payment Processed Successfully!',
                            text: `Payment of ₱${transactionData.payment_amount.toLocaleString()} has been processed. Receipt: ${transactionData.receipt_number}`,
                            icon: 'success',
                            confirmButtonColor: '#10B981',
                            confirmButtonText: 'View Receipt'
                        }).then(() => {
                            // Switch to receipt tab and display the receipt
                            showReceiptTab();
                            if (transactionData.receipt_data) {
                                displayReceipt(transactionData.receipt_data);
                            }
                            
                            // Refresh payment data
                            loadPaymentStatistics();
                            loadRecentTransactions();
                            
                            // Refresh student balance information
                            refreshStudentBalance();
                        });
                    } else {
                        // Show detailed error message with debug info if available
                        let errorMessage = data.message || 'Failed to process payment.';
                        if (data.debug) {
                            console.error('Payment error debug info:', data.debug);
                            errorMessage += ' Check console for details.';
                        }
                        
                        Swal.fire({
                            title: 'Payment Failed',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonColor: '#EF4444'
                        });
                    }
                })
                .catch(error => {
                    Swal.close();
                    console.error('Payment processing error:', error);
                    Swal.fire({
                        title: 'Payment Error',
                        text: 'Failed to process payment. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                });
            }
        });
        
    } catch (error) {
        console.error('🚨 ERROR in handlePaymentProcessing:', error);
        console.error('Error stack:', error.stack);
        
        Swal.fire({
            title: 'JavaScript Error',
            text: `An error occurred while processing payment: ${error.message}`,
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    }
}

// Receipt Generation
function handleReceiptGeneration(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const receiptType = formData.get('receiptType');
    const receiptNotes = formData.get('receiptNotes');
    
    const transactionData = JSON.parse(sessionStorage.getItem('lastTransactionData') || '{}');
    
    if (!transactionData.id) {
        Swal.fire({
            title: 'No Transaction Available',
            text: 'Please process a payment first before generating receipt.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show loading state
    Swal.fire({
        title: 'Generating Receipt...',
        text: 'Please wait while we generate the official receipt.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Make AJAX call to generate receipt
    fetch('../treasury_handler/generate_receipt.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            transactionId: transactionData.id,
            receiptType: receiptType,
            receiptNotes: receiptNotes
        })
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        
        if (data.success) {
            Swal.fire({
                title: 'Receipt Generated!',
                text: 'Official receipt has been generated successfully.',
                icon: 'success',
                confirmButtonColor: '#10B981'
            }).then(() => {
                // Display receipt
                displayReceipt(data.receipt);
            });
        } else {
            Swal.fire({
                title: 'Receipt Generation Failed',
                text: data.message || 'Failed to generate receipt.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        }
    })
    .catch(error => {
        Swal.close();
        Swal.fire({
            title: 'Receipt Error',
            text: 'Failed to generate receipt. Please try again.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    });
}

// Display receipt
function displayReceipt(receipt) {
    const receiptContainer = document.getElementById('receiptDisplay');
    if (!receiptContainer) return;
    
    receiptContainer.innerHTML = `
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="text-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">OFFICIAL RECEIPT</h3>
                <p class="text-sm text-gray-600">Receipt No: ${receipt.receipt_number}</p>
                <p class="text-sm text-gray-600">Date: ${receipt.receipt_date}</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Student Information</h4>
                    <div class="space-y-2 text-sm">
                        <p><span class="font-medium">Name:</span> ${receipt.student_name}</p>
                        <p><span class="font-medium">Student ID:</span> ${receipt.student_id}</p>
                        <p><span class="font-medium">Course:</span> ${receipt.course}</p>
                        <p><span class="font-medium">Year Level:</span> ${receipt.year_level}</p>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Payment Details</h4>
                    <div class="space-y-2 text-sm">
                        <p><span class="font-medium">Amount:</span> ₱${receipt.payment_amount.toLocaleString()}</p>
                        <p><span class="font-medium">Method:</span> ${receipt.payment_method}</p>
                        <p><span class="font-medium">Reference:</span> ${receipt.payment_reference}</p>
                        <p><span class="font-medium">Transaction ID:</span> ${receipt.transaction_id}</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-200 pt-4">
                <div class="flex justify-between items-center font-semibold">
                    <span class="text-gray-900">Total Amount Paid</span>
                    <span class="text-lg text-gray-900">₱${receipt.payment_amount.toLocaleString()}</span>
                </div>
            </div>
            
            <div class="mt-6 flex space-x-3">
                <button onclick="printReceipt('${receipt.id}')" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Print Receipt
                </button>
                <button onclick="downloadReceipt('${receipt.id}')" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    Download PDF
                </button>
                <button onclick="releaseDocuments('${receipt.id}')" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                    Release Documents
                </button>
            </div>
        </div>
    `;
}

// Print receipt
function printReceipt(receiptId) {
    window.open(`../treasury_handler/print_receipt.php?id=${receiptId}`, '_blank');
}

// Download receipt
function downloadReceipt(receiptId) {
    window.open(`../treasury_handler/download_receipt.php?id=${receiptId}`, '_blank');
}

// Release documents
function releaseDocuments(receiptId) {
    Swal.fire({
        title: 'Release Documents',
        text: 'Are you sure you want to mark the documents as released?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, release!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('../treasury_handler/release_documents.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    receiptId: receiptId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Documents Released!',
                        text: 'Documents have been marked as released.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    });
                } else {
                    Swal.fire({
                        title: 'Release Failed',
                        text: data.message || 'Failed to release documents.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Release Error',
                    text: 'Failed to release documents. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// View payment student details
function viewPaymentStudentDetails(studentId) {
    fetch(`../treasury_handler/get_payment_student_details.php?id=${studentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showPaymentStudentDetailsModal(data.student, data.assessment);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to load student details.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: 'Error',
                text: 'Failed to load student details. Please try again.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        });
}

// Show payment student details modal
function showPaymentStudentDetailsModal(student, assessment) {
    let assessmentHtml = '';
    if (assessment) {
        assessmentHtml = `
            <div class="mt-4 p-3 bg-blue-50 rounded">
                <h4 class="font-medium text-blue-900 mb-2">Assessment Details</h4>
                <p><strong>Type:</strong> ${assessment.assessment_type}</p>
                <p><strong>Semester:</strong> ${assessment.semester}</p>
                <p><strong>Academic Year:</strong> ${assessment.academic_year}</p>
                <p><strong>Total Amount:</strong> ₱${assessment.total_amount.toLocaleString()}</p>
                <p><strong>Status:</strong> <span class="px-2 py-1 text-xs rounded-full ${getPaymentStatusColor(assessment.status)}">${assessment.status}</span></p>
            </div>
        `;
    }
    
    Swal.fire({
        title: 'Student Details',
        html: `
            <div class="text-left">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p><strong>Name:</strong> ${student.full_name}</p>
                        <p><strong>Student ID:</strong> ${student.student_id}</p>
                        <p><strong>Course:</strong> ${student.course}</p>
                        <p><strong>Year Level:</strong> ${student.year_level}</p>
                    </div>
                    <div>
                        <p><strong>Email:</strong> ${student.email}</p>
                        <p><strong>Contact:</strong> ${student.contact_number}</p>
                        <p><strong>Status:</strong> <span class="px-2 py-1 text-xs rounded-full ${getPaymentStatusColor(student.status)}">${student.status}</span></p>
                        <p><strong>Enrollment Date:</strong> ${student.enrollment_date}</p>
                    </div>
                </div>
                
                <!-- Financial Information -->
                <div class="mt-4 p-3 bg-green-50 rounded">
                    <h4 class="font-medium text-green-900 mb-2">Financial Information</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p><strong>Total Units:</strong> ${student.total_units || 0}</p>
                            <p><strong>Tuition Fee:</strong> ₱${student.tuition_fee || '0.00'}</p>
                            <p><strong>Laboratory Fee:</strong> ₱${student.laboratory_fee || '0.00'}</p>
                        </div>
                        <div>
                            <p><strong>Miscellaneous Fee:</strong> ₱${student.miscellaneous_fee || '0.00'}</p>
                            <p><strong>Installment Charge:</strong> ₱${student.installment_charge || '0.00'}</p>
                        </div>
                    </div>
                    
                    <!-- Payment Totals -->
                    <div class="mt-3 pt-3 border-t border-green-200">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <p class="text-sm font-medium text-green-800 mb-1">Cash Payment (Remaining)</p>
                                <p class="text-lg font-bold text-green-700">₱${student.remaining_balance ? parseFloat(student.remaining_balance).toFixed(2) : (parseFloat(student.tuition_fee || 0) + parseFloat(student.laboratory_fee || 0) + parseFloat(student.miscellaneous_fee || 0)).toFixed(2)}</p>
                                <p class="text-xs text-green-600">Remaining balance after payments</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-medium text-blue-800 mb-1">Installment Payment (Remaining)</p>
                                <p class="text-lg font-bold text-blue-700">₱${student.remaining_balance ? parseFloat(student.remaining_balance).toFixed(2) : (parseFloat(student.tuition_fee || 0) + parseFloat(student.laboratory_fee || 0) + parseFloat(student.miscellaneous_fee || 0) + parseFloat(student.installment_charge || 0)).toFixed(2)}</p>
                                <p class="text-xs text-blue-600">Remaining balance after payments</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                ${assessmentHtml}
            </div>
        `,
        confirmButtonColor: '#3085d6'
    });
}

// Tab management functions
function showPaymentSearchTab() {
    const searchTab = document.getElementById('paymentSearchTab');
    const manualPaymentTab = document.getElementById('manualPaymentTab');
    const onlinePaymentTab = document.getElementById('onlinePaymentTab');
    const receiptTab = document.getElementById('receiptTab');
    const transactionsTab = document.getElementById('transactionsTab');
    const searchTabBtn = document.getElementById('paymentSearchTabBtn');
    
    if (searchTab) searchTab.classList.remove('hidden');
    if (manualPaymentTab) manualPaymentTab.classList.add('hidden');
    if (onlinePaymentTab) onlinePaymentTab.classList.add('hidden');
    if (receiptTab) receiptTab.classList.add('hidden');
    if (transactionsTab) transactionsTab.classList.add('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.payment-tab').forEach(tab => {
        if (tab) {
            tab.classList.remove('active', 'bg-blue-600', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    if (searchTabBtn) {
        searchTabBtn.classList.add('active', 'bg-blue-600', 'text-white');
        searchTabBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
}

function showManualPaymentTab() {
    const searchTab = document.getElementById('paymentSearchTab');
    const manualPaymentTab = document.getElementById('manualPaymentTab');
    const onlinePaymentTab = document.getElementById('onlinePaymentTab');
    const receiptTab = document.getElementById('receiptTab');
    const transactionsTab = document.getElementById('transactionsTab');
    const manualPaymentTabBtn = document.getElementById('manualPaymentTabBtn');
    
    if (searchTab) searchTab.classList.add('hidden');
    if (manualPaymentTab) manualPaymentTab.classList.remove('hidden');
    if (onlinePaymentTab) onlinePaymentTab.classList.add('hidden');
    if (receiptTab) receiptTab.classList.add('hidden');
    if (transactionsTab) transactionsTab.classList.add('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.payment-tab').forEach(tab => {
        if (tab) {
            tab.classList.remove('active', 'bg-blue-600', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    if (manualPaymentTabBtn) {
        manualPaymentTabBtn.classList.add('active', 'bg-blue-600', 'text-white');
        manualPaymentTabBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
}

function showOnlinePaymentTab() {
    const searchTab = document.getElementById('paymentSearchTab');
    const manualPaymentTab = document.getElementById('manualPaymentTab');
    const onlinePaymentTab = document.getElementById('onlinePaymentTab');
    const receiptTab = document.getElementById('receiptTab');
    const transactionsTab = document.getElementById('transactionsTab');
    const onlinePaymentTabBtn = document.getElementById('onlinePaymentTabBtn');
    
    if (searchTab) searchTab.classList.add('hidden');
    if (manualPaymentTab) manualPaymentTab.classList.add('hidden');
    if (onlinePaymentTab) onlinePaymentTab.classList.remove('hidden');
    if (receiptTab) receiptTab.classList.add('hidden');
    if (transactionsTab) transactionsTab.classList.add('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.payment-tab').forEach(tab => {
        if (tab) {
            tab.classList.remove('active', 'bg-blue-600', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    if (onlinePaymentTabBtn) {
        onlinePaymentTabBtn.classList.add('active', 'bg-blue-600', 'text-white');
        onlinePaymentTabBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
}

function showReceiptTab() {
    const searchTab = document.getElementById('paymentSearchTab');
    const manualPaymentTab = document.getElementById('manualPaymentTab');
    const onlinePaymentTab = document.getElementById('onlinePaymentTab');
    const receiptTab = document.getElementById('receiptTab');
    const transactionsTab = document.getElementById('transactionsTab');
    const receiptTabBtn = document.getElementById('receiptTabBtn');
    
    if (searchTab) searchTab.classList.add('hidden');
    if (manualPaymentTab) manualPaymentTab.classList.add('hidden');
    if (onlinePaymentTab) onlinePaymentTab.classList.add('hidden');
    if (receiptTab) receiptTab.classList.remove('hidden');
    if (transactionsTab) transactionsTab.classList.add('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.payment-tab').forEach(tab => {
        if (tab) {
            tab.classList.remove('active', 'bg-blue-600', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    if (receiptTabBtn) {
        receiptTabBtn.classList.add('active', 'bg-blue-600', 'text-white');
        receiptTabBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
}

function showTransactionsTab() {
    const searchTab = document.getElementById('paymentSearchTab');
    const manualPaymentTab = document.getElementById('manualPaymentTab');
    const onlinePaymentTab = document.getElementById('onlinePaymentTab');
    const receiptTab = document.getElementById('receiptTab');
    const transactionsTab = document.getElementById('transactionsTab');
    const transactionsTabBtn = document.getElementById('transactionsTabBtn');
    
    if (searchTab) searchTab.classList.add('hidden');
    if (manualPaymentTab) manualPaymentTab.classList.add('hidden');
    if (onlinePaymentTab) onlinePaymentTab.classList.add('hidden');
    if (receiptTab) receiptTab.classList.add('hidden');
    if (transactionsTab) transactionsTab.classList.remove('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.payment-tab').forEach(tab => {
        if (tab) {
            tab.classList.remove('active', 'bg-blue-600', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    if (transactionsTabBtn) {
        transactionsTabBtn.classList.add('active', 'bg-blue-600', 'text-white');
        transactionsTabBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
    
    // Load transactions
    if (typeof loadTransactions === 'function') {
        loadTransactions();
    }
}

// Load payment statistics
function loadPaymentStatistics() {
    fetch('../treasury_handler/get_payment_statistics.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updatePaymentStatisticsDisplay(data.statistics);
            }
        })
        .catch(error => {
            console.error('Error loading payment statistics:', error);
        });
}

// Update payment statistics display
function updatePaymentStatisticsDisplay(statistics) {
    const totalPayments = document.getElementById('totalPayments');
    const totalRevenue = document.getElementById('totalRevenue');
    const pendingPayments = document.getElementById('pendingPayments');
    const todayRevenue = document.getElementById('todayRevenue');
    
    if (totalPayments) totalPayments.textContent = statistics.totalPayments || 0;
    if (totalRevenue) totalRevenue.textContent = `₱${(statistics.totalRevenue || 0).toLocaleString()}`;
    if (pendingPayments) pendingPayments.textContent = statistics.pendingPayments || 0;
    if (todayRevenue) todayRevenue.textContent = `₱${(statistics.todayRevenue || 0).toLocaleString()}`;
}

// Load recent transactions
function loadRecentTransactions() {
    fetch('../treasury_handler/get_recent_transactions.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateRecentTransactionsDisplay(data.transactions);
            }
        })
        .catch(error => {
            console.error('Error loading recent transactions:', error);
        });
}

// Update recent transactions display
function updateRecentTransactionsDisplay(transactions) {
    const container = document.getElementById('recentTransactions');
    if (!container) return;
    
    container.innerHTML = '';
    
    transactions.forEach(transaction => {
        const transactionItem = document.createElement('div');
        transactionItem.className = 'flex justify-between items-center p-3 bg-gray-50 rounded border';
        transactionItem.innerHTML = `
            <div>
                <div class="font-medium text-gray-900">${transaction.student_name}</div>
                <div class="text-sm text-gray-500">${transaction.payment_method} - ${transaction.payment_reference}</div>
                <div class="text-sm text-gray-500">Receipt: ${transaction.receipt_number}</div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">${transaction.transaction_date}</div>
                <div class="font-medium text-gray-900">₱${transaction.payment_amount.toLocaleString()}</div>
                <span class="px-2 py-1 text-xs rounded-full ${getPaymentStatusColor(transaction.status)}">${transaction.status}</span>
            </div>
        `;
        container.appendChild(transactionItem);
    });
}

// Load transactions for transactions tab
function loadTransactions() {
    fetch('../treasury_handler/get_transactions.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateTransactionsDisplay(data.transactions);
            }
        })
        .catch(error => {
            console.error('Error loading transactions:', error);
        });
}

// Update transactions display
function updateTransactionsDisplay(transactions) {
    const container = document.getElementById('transactionsList');
    if (!container) return;
    
    container.innerHTML = '';
    
    transactions.forEach(transaction => {
        const transactionRow = document.createElement('tr');
        transactionRow.className = 'border-b border-gray-200 hover:bg-gray-50';
        transactionRow.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${transaction.receipt_number}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${transaction.student_name}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${transaction.student_id}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${transaction.payment_amount.toLocaleString()}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${transaction.payment_method}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${transaction.payment_reference}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${transaction.transaction_date}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs rounded-full ${getPaymentStatusColor(transaction.status)}">${transaction.status}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button onclick="viewTransactionDetails('${transaction.id}')" class="text-blue-600 hover:text-blue-900 mr-2">View</button>
                <button onclick="printTransactionReceipt('${transaction.id}')" class="text-green-600 hover:text-green-900">Print</button>
            </td>
        `;
        container.appendChild(transactionRow);
    });
}

// View transaction details
function viewTransactionDetails(transactionId) {
    fetch(`../treasury_handler/get_transaction_details.php?id=${transactionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showTransactionDetailsModal(data.transaction);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to load transaction details.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: 'Error',
                text: 'Failed to load transaction details. Please try again.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        });
}

// Show transaction details modal
function showTransactionDetailsModal(transaction) {
    Swal.fire({
        title: 'Transaction Details',
        html: `
            <div class="text-left">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p><strong>Receipt No:</strong> ${transaction.receipt_number}</p>
                        <p><strong>Student:</strong> ${transaction.student_name}</p>
                        <p><strong>Student ID:</strong> ${transaction.student_id}</p>
                        <p><strong>Course:</strong> ${transaction.course}</p>
                    </div>
                    <div>
                        <p><strong>Amount:</strong> ₱${transaction.payment_amount.toLocaleString()}</p>
                        <p><strong>Method:</strong> ${transaction.payment_method}</p>
                        <p><strong>Reference:</strong> ${transaction.payment_reference}</p>
                        <p><strong>Date:</strong> ${transaction.transaction_date}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <p><strong>Notes:</strong> ${transaction.payment_notes || 'No notes'}</p>
                </div>
            </div>
        `,
        confirmButtonColor: '#3085d6'
    });
}

// Print transaction receipt
function printTransactionReceipt(transactionId) {
    window.open(`../treasury_handler/print_transaction_receipt.php?id=${transactionId}`, '_blank');
}

// Generate daily report
function generateDailyReport() {
    Swal.fire({
        title: 'Generate Daily Report',
        text: 'This will generate a comprehensive daily payment report.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Generate Report',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Generating Report...',
                text: 'Please wait while we generate the daily report.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('../treasury_handler/generate_daily_report.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                
                if (data.success) {
                    Swal.fire({
                        title: 'Report Generated!',
                        text: 'Daily report has been generated successfully.',
                        icon: 'success',
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        // Download the report
                        window.open(data.downloadUrl, '_blank');
                    });
                } else {
                    Swal.fire({
                        title: 'Report Generation Failed',
                        text: data.message || 'Failed to generate daily report.',
                        icon: 'error',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    title: 'Report Error',
                    text: 'Failed to generate daily report. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#EF4444'
                });
            });
        }
    });
}

// Online Payment Functions
function selectPaymentGateway(gateway) {
    // Remove active class from all gateway options
    document.querySelectorAll('.payment-gateway-option').forEach(option => {
        option.classList.remove('border-blue-500', 'bg-blue-50');
        option.classList.add('border-gray-200');
    });
    
    // Add active class to selected gateway
    const selectedOption = event.currentTarget;
    selectedOption.classList.remove('border-gray-200');
    selectedOption.classList.add('border-blue-500', 'bg-blue-50');
    
    // Update form fields
    const gatewayDisplay = document.getElementById('selectedGatewayDisplay');
    const gatewayValue = document.getElementById('selectedGatewayValue');
    
    const gatewayNames = {
        'gcash': 'GCash',
        'paymaya': 'PayMaya',
        'bank': 'Online Banking'
    };
    
    gatewayDisplay.value = gatewayNames[gateway] || gateway;
    gatewayValue.value = gateway;
}

function simulateOnlinePayment() {
    const selectedGateway = document.getElementById('selectedGatewayValue').value;
    const paymentAmount = document.querySelector('input[name="onlinePaymentAmount"]').value;
    
    if (!selectedGateway) {
        Swal.fire({
            title: 'No Gateway Selected',
            text: 'Please select a payment gateway first.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    if (!paymentAmount || paymentAmount <= 0) {
        Swal.fire({
            title: 'Invalid Amount',
            text: 'Please enter a valid payment amount.',
            icon: 'warning',
            confirmButtonColor: '#F59E0B'
        });
        return;
    }
    
    // Show payment simulation modal
    Swal.fire({
        title: 'Simulating Online Payment',
        html: `
            <div class="text-center">
                <div class="mb-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-gray-900">Payment Simulation</p>
                    <p class="text-sm text-gray-600">Simulating payment through ${selectedGateway}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <p class="text-2xl font-bold text-green-600">₱${parseFloat(paymentAmount).toLocaleString()}</p>
                    <p class="text-sm text-gray-600">Amount to be processed</p>
                </div>
                <div class="text-left text-sm text-gray-600">
                    <p><strong>Gateway:</strong> ${selectedGateway}</p>
                    <p><strong>Transaction ID:</strong> TXN-${Date.now()}</p>
                    <p><strong>Status:</strong> Processing...</p>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Confirm Payment',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        allowOutsideClick: false,
        didOpen: () => {
            // Simulate payment processing
            setTimeout(() => {
                Swal.update({
                    html: `
                        <div class="text-center">
                            <div class="mb-4">
                                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <p class="text-lg font-semibold text-gray-900">Payment Successful!</p>
                                <p class="text-sm text-gray-600">Payment processed successfully</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4 mb-4">
                                <p class="text-2xl font-bold text-green-600">₱${parseFloat(paymentAmount).toLocaleString()}</p>
                                <p class="text-sm text-green-600">Payment confirmed</p>
                            </div>
                            <div class="text-left text-sm text-gray-600">
                                <p><strong>Gateway:</strong> ${selectedGateway}</p>
                                <p><strong>Transaction ID:</strong> TXN-${Date.now()}</p>
                                <p><strong>Status:</strong> <span class="text-green-600 font-semibold">Success</span></p>
                            </div>
                        </div>
                    `,
                    confirmButtonText: 'Process Payment',
                    showCancelButton: false
                });
            }, 2000);
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Process the actual payment
            processOnlinePayment(paymentAmount, selectedGateway, `TXN-${Date.now()}`);
        }
    });
}

function processOnlinePayment(amount, gateway, transactionId) {
    const formData = new FormData();
    formData.append('paymentAmount', amount);
    formData.append('paymentMethod', `Online - ${gateway}`);
    formData.append('paymentReference', transactionId);
    formData.append('paymentNotes', `Online payment processed through ${gateway}`);
    formData.append('paymentStatus', 'Paid');
    
    // Get selected student data
    const selectedStudentId = sessionStorage.getItem('selectedPaymentStudentId');
    if (selectedStudentId) {
        formData.append('studentId', selectedStudentId);
    }
    
    fetch('../treasury_handler/process_payment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response received:', response);
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('Response data received:', data);
        if (data.success) {
            Swal.fire({
                title: 'Payment Processed!',
                text: 'Online payment has been processed successfully.',
                icon: 'success',
                confirmButtonColor: '#10B981'
            }).then(() => {
                // Reset form and update statistics
                document.getElementById('onlinePaymentForm').reset();
                document.querySelectorAll('.payment-gateway-option').forEach(option => {
                    option.classList.remove('border-blue-500', 'bg-blue-50');
                    option.classList.add('border-gray-200');
                });
                document.getElementById('selectedGatewayDisplay').value = '';
                document.getElementById('selectedGatewayValue').value = '';
                // loadPaymentStatistics();
            });
        } else {
            Swal.fire({
                title: 'Payment Failed',
                text: data.message || 'Failed to process online payment.',
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            title: 'Payment Error',
            text: 'Failed to process online payment. Please try again.',
            icon: 'error',
            confirmButtonColor: '#EF4444'
        });
    });
}

// Update student selection for online payment
function updateOnlinePaymentStudentInfo(student, assessment) {
    const nameElement = document.getElementById('onlineSelectedStudentName');
    const idElement = document.getElementById('onlineSelectedStudentId');
    const courseElement = document.getElementById('onlineSelectedStudentCourse');
    const yearElement = document.getElementById('onlineSelectedStudentYear');
    const cashBalanceElement = document.getElementById('onlineSelectedStudentCashBalance');
    const installmentBalanceElement = document.getElementById('onlineSelectedStudentInstallmentBalance');
    const enrollmentDateElement = document.getElementById('onlineSelectedStudentEnrollmentDate');
    const unitsElement = document.getElementById('onlineSelectedStudentUnits');
    
    if (nameElement) nameElement.textContent = student.full_name || 'No student selected';
    if (idElement) idElement.textContent = student.student_id || '-';
    if (courseElement) courseElement.textContent = student.course || '-';
    if (yearElement) yearElement.textContent = student.year_level || '-';
    
    // Debug logging
    console.log('Online payment student data:', student);
    console.log('Online payment fee components:', {
        tuition_fee: student.tuition_fee,
        laboratory_fee: student.laboratory_fee,
        miscellaneous_fee: student.miscellaneous_fee,
        installment_charge: student.installment_charge,
        total_units: student.total_units
    });
    
    if (cashBalanceElement) {
        const tuitionFee = parseFloat(student.tuition_fee || 0);
        const laboratoryFee = parseFloat(student.laboratory_fee || 0);
        const miscellaneousFee = parseFloat(student.miscellaneous_fee || 0);
        const cashTotal = (tuitionFee + laboratoryFee + miscellaneousFee).toFixed(2);
        console.log('Online payment cash total:', cashTotal, 'from fees:', { tuitionFee, laboratoryFee, miscellaneousFee });
        cashBalanceElement.textContent = `₱${cashTotal}`;
    }
    
    if (installmentBalanceElement) {
        const tuitionFee = parseFloat(student.tuition_fee || 0);
        const laboratoryFee = parseFloat(student.laboratory_fee || 0);
        const miscellaneousFee = parseFloat(student.miscellaneous_fee || 0);
        const installmentCharge = parseFloat(student.installment_charge || 0);
        const installmentTotal = (tuitionFee + laboratoryFee + miscellaneousFee + installmentCharge).toFixed(2);
        console.log('Online payment installment total:', installmentTotal, 'from fees:', { tuitionFee, laboratoryFee, miscellaneousFee, installmentCharge });
        installmentBalanceElement.textContent = `₱${installmentTotal}`;
    }
    
    if (enrollmentDateElement) enrollmentDateElement.textContent = student.enrollment_date || '-';
    if (unitsElement) {
        console.log('Online payment total units:', student.total_units);
        unitsElement.textContent = student.total_units || '-';
    }
    
    // Assessment functionality removed - no longer needed for admission flow
} 

// Function to clear payment form fields
function clearPaymentForm() {
    console.log('Clearing payment form fields...');
    
    // Clear payment amount
    const paymentAmount = document.getElementById('paymentAmount');
    if (paymentAmount) {
        paymentAmount.value = '';
        paymentAmount.placeholder = '0.00';
    }
    
    // Clear online payment amount
    const onlinePaymentAmount = document.getElementById('onlinePaymentAmount');
    if (onlinePaymentAmount) {
        onlinePaymentAmount.value = '';
        onlinePaymentAmount.placeholder = '0.00';
    }
    
    // Reset payment type to default
    const paymentType = document.getElementById('paymentType');
    if (paymentType) {
        paymentType.value = 'full';
        // Trigger change event to update UI
        paymentType.dispatchEvent(new Event('change', { bubbles: true }));
    }
    
    // Reset payment method to default
    const paymentMethod = document.querySelector('select[name="paymentMethod"]');
    if (paymentMethod) {
        paymentMethod.value = 'Cash';
        // Trigger change event to update UI
        paymentMethod.dispatchEvent(new Event('change', { bubbles: true }));
    }
    
    // Reset online payment type to default
    const onlinePaymentType = document.getElementById('onlinePaymentType');
    if (onlinePaymentType) {
        onlinePaymentType.value = 'full';
        // Trigger change event to update UI
        onlinePaymentType.dispatchEvent(new Event('change', { bubbles: true }));
    }
    
    console.log('Payment form fields cleared successfully');
}

// Payment type handling functions
function handlePaymentTypeChange() {
    const paymentType = document.getElementById('paymentType').value;
    const installmentInfo = document.getElementById('installmentInfo');
    const paymentAmount = document.getElementById('paymentAmount');
    
    // Get student data from session storage
    const studentData = JSON.parse(sessionStorage.getItem('selectedPaymentStudentData') || '{}');
    
    if (paymentType === 'installment') {
        installmentInfo.classList.remove('hidden');
        
        // Calculate installment total
        const tuitionFee = parseFloat(studentData.tuition_fee || 0);
        const laboratoryFee = parseFloat(studentData.laboratory_fee || 0);
        const miscellaneousFee = parseFloat(studentData.miscellaneous_fee || 0);
        const installmentCharge = parseFloat(studentData.installment_charge || 0);
        const installmentTotal = tuitionFee + laboratoryFee + miscellaneousFee + installmentCharge;
        
        // Set minimum payment requirement but don't auto-fill the amount
        const minPayment = Math.min(3000, installmentTotal);
        paymentAmount.placeholder = `Minimum: ₱${minPayment.toFixed(2)}`;
        paymentAmount.min = minPayment;
        paymentAmount.value = ''; // Don't auto-fill - let user enter manually
        
        // Update installment info with actual amounts
        const downpaymentElement = installmentInfo.querySelector('p:first-child');
        if (downpaymentElement) {
            downpaymentElement.textContent = `Required downpayment: ₱${minPayment.toFixed(2)}`;
        }
        
        const remainingElement = installmentInfo.querySelector('p:last-child');
        if (remainingElement) {
            const remaining = installmentTotal - minPayment;
            remainingElement.textContent = `Remaining balance: ₱${remaining.toFixed(2)} (will be reflected in Accountabilities tab)`;
        }
        
        // Trigger validation events to ensure form recognizes the values
        paymentAmount.dispatchEvent(new Event('input', { bubbles: true }));
        paymentAmount.dispatchEvent(new Event('change', { bubbles: true }));
        
        console.log('Set Payment Amount to:', minPayment);
        console.log('Payment form is now ready for submission');
        
    } else {
        installmentInfo.classList.add('hidden');
        paymentAmount.placeholder = '0.00';
        paymentAmount.min = '0';
        paymentAmount.value = '';
        
        // Trigger validation events
        paymentAmount.dispatchEvent(new Event('input', { bubbles: true }));
        paymentAmount.dispatchEvent(new Event('change', { bubbles: true }));
    }
}

function handleOnlinePaymentTypeChange() {
    const paymentType = document.getElementById('onlinePaymentType').value;
    const installmentInfo = document.getElementById('onlineInstallmentInfo');
    const paymentAmount = document.getElementById('onlinePaymentAmount');
    
    if (paymentType === 'installment') {
        installmentInfo.classList.remove('hidden');
        paymentAmount.placeholder = 'Minimum: ₱3,000.00';
        paymentAmount.min = '3000';
        paymentAmount.value = ''; // Don't auto-fill - let user enter manually
    } else {
        installmentInfo.classList.add('hidden');
        paymentAmount.placeholder = '0.00';
        paymentAmount.min = '0';
        paymentAmount.value = '';
    }
}



// Function to display receipt
function displayReceipt(receiptData) {
    console.log('Displaying receipt:', receiptData);
    
    const receiptDisplay = document.getElementById('receiptDisplay');
    if (!receiptDisplay) {
        console.error('Receipt display element not found');
        return;
    }
    
    // Format the receipt data
    const formattedDate = new Date(receiptData.payment_date).toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    const receiptHTML = `
        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <div class="text-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">NCST Treasury Receipt</h3>
                <p class="text-sm text-gray-600">${receiptData.receipt_number}</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Student Information</h4>
                    <div class="space-y-1 text-sm">
                        <p><span class="font-medium">Name:</span> ${receiptData.student_name}</p>
                        <p><span class="font-medium">Student ID:</span> ${receiptData.student_id}</p>
                        <p><span class="font-medium">Payment Date:</span> ${formattedDate}</p>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Payment Details</h4>
                    <div class="space-y-1 text-sm">
                        <p><span class="font-medium">Payment Type:</span> ${receiptData.payment_type.charAt(0).toUpperCase() + receiptData.payment_type.slice(1)}</p>
                        <p><span class="font-medium">Payment Method:</span> ${receiptData.payment_method}</p>
                        <p><span class="font-medium">Amount:</span> ₱${receiptData.payment_amount.toLocaleString()}</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-200 pt-4 mb-6">
                <h4 class="font-semibold text-gray-900 mb-2">Fee Breakdown</h4>
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span>Tuition Fee:</span>
                        <span>₱${receiptData.fee_breakdown.tuition_fee.toLocaleString()}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Laboratory Fee:</span>
                        <span>₱${receiptData.fee_breakdown.laboratory_fee.toLocaleString()}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Miscellaneous Fee:</span>
                        <span>₱${receiptData.fee_breakdown.miscellaneous_fee.toLocaleString()}</span>
                    </div>
                    ${receiptData.payment_type === 'installment' ? `
                    <div class="flex justify-between">
                        <span>Installment Charge:</span>
                        <span>₱${receiptData.fee_breakdown.installment_charge.toLocaleString()}</span>
                    </div>
                    ` : ''}
                    <div class="border-t border-gray-200 pt-1 mt-2">
                        <div class="flex justify-between font-semibold">
                            <span>Total Fee:</span>
                            <span>₱${receiptData.total_fee.toLocaleString()}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-green-600">
                            <span>Amount Paid:</span>
                            <span>₱${receiptData.payment_amount.toLocaleString()}</span>
                        </div>
                        ${receiptData.remaining_balance > 0 ? `
                        <div class="flex justify-between font-semibold text-red-600">
                            <span>Remaining Balance:</span>
                            <span>₱${receiptData.remaining_balance.toLocaleString()}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
            
            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                <div class="text-sm text-gray-600">
                    <p>Processed by: ${sessionStorage.getItem('treasuryName') || 'Treasury Office'}</p>
                    <p>Date: ${formattedDate}</p>
                </div>
                <div class="flex space-x-2">
                    <button onclick="printReceipt()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Print Receipt
                    </button>
                    <button onclick="downloadReceipt()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Download PDF
                    </button>
                </div>
            </div>
        </div>
    `;
    
    receiptDisplay.innerHTML = receiptHTML;
}

// Function to show receipt tab
function showReceiptTab() {
    // Hide all payment content tabs
    const paymentTabs = document.querySelectorAll('.payment-content');
    paymentTabs.forEach(tab => {
        if (tab) {
            tab.classList.add('hidden');
        }
    });
    
    // Remove active class from all payment tab buttons
    const tabButtons = document.querySelectorAll('.payment-tab');
    tabButtons.forEach(btn => {
        if (btn) {
            btn.classList.remove('bg-blue-600', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
        }
    });
    
    // Show receipt tab
    const receiptTab = document.getElementById('receiptTab');
    if (receiptTab) {
        receiptTab.classList.remove('hidden');
    }
    
    // Add active class to receipt tab button
    const receiptTabBtn = document.getElementById('receiptTabBtn');
    if (receiptTabBtn) {
        receiptTabBtn.classList.add('bg-blue-600', 'text-white');
        receiptTabBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
    }
}

// Function to print receipt
function printReceipt() {
    const receiptDisplay = document.getElementById('receiptDisplay');
    if (receiptDisplay) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>NCST Receipt</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .receipt { border: 1px solid #ccc; padding: 20px; max-width: 600px; margin: 0 auto; }
                        .header { text-align: center; margin-bottom: 20px; }
                        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
                        .section { margin-bottom: 15px; }
                        .section h4 { margin-bottom: 10px; font-weight: bold; }
                        .fee-breakdown { border-top: 1px solid #ccc; padding-top: 15px; }
                        .fee-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
                        .total { border-top: 1px solid #ccc; padding-top: 10px; font-weight: bold; }
                        @media print { body { margin: 0; } .receipt { border: none; } }
                    </style>
                </head>
                <body>
                    ${receiptDisplay.innerHTML}
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    }
}

// Function to download receipt as PDF
function downloadReceipt() {
    // This would require a PDF generation library like jsPDF
    // For now, we'll just trigger the print function
    printReceipt();
}

// Function to refresh student balance after payment
function refreshStudentBalance() {
    const selectedStudentId = sessionStorage.getItem('selectedPaymentStudentId');
    if (!selectedStudentId) {
        console.log('No selected student ID found for balance refresh');
        return;
    }
    
    console.log('Refreshing student balance for ID:', selectedStudentId);
    
    // Fetch updated student data from the server
    fetch(`../treasury_handler/get_student_details.php?studentId=${selectedStudentId}`)
        .then(response => response.json())
    .then(data => {
            console.log('Balance refresh response:', data);
            
            if (data.success) {
                console.log('Updated student data received:', data.student);
                console.log('Total paid:', data.student.total_paid);
                console.log('Remaining balance:', data.student.remaining_balance);
                
                // Update the stored student data
                sessionStorage.setItem('selectedPaymentStudentData', JSON.stringify(data.student));
                
                // Re-populate the payment form with updated data
                populatePaymentForm(data.student, null);
                
                console.log('Student balance refreshed successfully');
    } else {
                console.error('Failed to refresh student balance:', data.message);
            }
        })
        .catch(error => {
            console.error('Error refreshing student balance:', error);
        });
}
