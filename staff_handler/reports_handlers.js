// Reports Handlers
// These functions handle report generation, management, preview, archive, and export functionality

// Reports Management Functions
function initializeReports() {
  // Load reports data
  loadReports();

  // Setup event listeners
  setupReportsEventListeners();

  // Initialize reports overview
  updateReportsOverview();
}

// Load Reports
function loadReports() {
  // Simulate loading reports data
  console.log("Loading reports...");

  // Update reports overview
  updateReportsOverview();

  // Load initial table data
  loadReportsTable();
}

// Setup Event Listeners
function setupReportsEventListeners() {
  // Form submission listeners
  const newReportForm = document.getElementById("newReportForm");
  if (newReportForm) {
    newReportForm.addEventListener("submit", function (e) {
      e.preventDefault();
      generateNewReport(this);
    });
  }

  // Search and filter listeners
  const reportDateRange = document.getElementById("reportDateRange");
  if (reportDateRange) {
    reportDateRange.addEventListener("change", function () {
      filterReportsTable();
    });
  }

  const reportCourseFilter = document.getElementById("reportCourseFilter");
  if (reportCourseFilter) {
    reportCourseFilter.addEventListener("change", function () {
      filterReportsTable();
    });
  }

  const reportFormat = document.getElementById("reportFormat");
  if (reportFormat) {
    reportFormat.addEventListener("change", function () {
      filterReportsTable();
    });
  }
}

// Modal Functions
function openNewReportModal() {
  document.getElementById("newReportModal").classList.remove("hidden");
}

function closeNewReportModal() {
  document.getElementById("newReportModal").classList.add("hidden");
  document.getElementById("newReportForm").reset();
}

function openReportPreviewModal() {
  document.getElementById("reportPreviewModal").classList.remove("hidden");
}

function closeReportPreviewModal() {
  document.getElementById("reportPreviewModal").classList.add("hidden");
}

function openReportArchiveModal() {
  document.getElementById("reportArchiveModal").classList.remove("hidden");
  loadReportArchive();
}

function closeReportArchiveModal() {
  document.getElementById("reportArchiveModal").classList.add("hidden");
}

function openViewReportModal() {
  document.getElementById("viewReportModal").classList.remove("hidden");
}

function closeViewReportModal() {
  document.getElementById("viewReportModal").classList.add("hidden");
}

// Form Processing Functions
function generateNewReport(form) {
  const formData = new FormData(form);
  const data = Object.fromEntries(formData.entries());

  Swal.fire({
    title: "Generating Report...",
    text: "Please wait while we generate your report.",
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  // Simulate report generation
  setTimeout(() => {
    Swal.fire({
      title: "Report Generated!",
      text: "Your report has been generated successfully.",
      icon: "success",
      timer: 2000,
      showConfirmButton: false,
    }).then(() => {
      closeNewReportModal();
      updateReportsTable();
    });
  }, 3000);
}

// Report Type Selection Functions
function selectReportType(type) {
  // Update UI to show selected report type
  const reportTypes = document.querySelectorAll(
    '[onclick^="selectReportType"]'
  );
  reportTypes.forEach((element) => {
    element.classList.remove(
      "border-blue-300",
      "border-green-300",
      "border-yellow-300",
      "border-purple-300"
    );
    element.classList.add("border-gray-200");
  });

  // Highlight selected type
  const selectedElement = document.querySelector(
    `[onclick="selectReportType('${type}')"]`
  );
  if (selectedElement) {
    selectedElement.classList.remove("border-gray-200");
    switch (type) {
      case "enrollment":
        selectedElement.classList.add("border-blue-300");
        break;
      case "student":
        selectedElement.classList.add("border-green-300");
        break;
      case "curriculum":
        selectedElement.classList.add("border-yellow-300");
        break;
      case "audit":
        selectedElement.classList.add("border-purple-300");
        break;
    }
  }

  // Update form fields based on report type
  updateReportFormForType(type);
}

function updateReportFormForType(type) {
  // Update form fields based on selected report type
  const reportTypeSelect = document.querySelector('select[name="reportType"]');
  if (reportTypeSelect) {
    reportTypeSelect.value = type;
  }

  // Show/hide relevant form sections based on type
  console.log(`Report type selected: ${type}`);
}

// Filter and Search Functions
function applyReportFilters() {
  const dateRange = document.getElementById("reportDateRange").value;
  const courseFilter = document.getElementById("reportCourseFilter").value;
  const format = document.getElementById("reportFormat").value;

  Swal.fire({
    title: "Applying Filters...",
    text: "Please wait while we apply the filters.",
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  // Simulate filtering
  setTimeout(() => {
    Swal.fire({
      title: "Filters Applied!",
      text: "Report filters have been applied successfully.",
      icon: "success",
      timer: 1500,
      showConfirmButton: false,
    }).then(() => {
      updateReportsTable();
    });
  }, 1500);
}

function filterReportsTable() {
  // Real-time filtering as user changes filters
  const dateRange = document.getElementById("reportDateRange").value;
  const courseFilter = document.getElementById("reportCourseFilter").value;
  const format = document.getElementById("reportFormat").value;

  // Filter table rows based on criteria
  const tableBody = document.getElementById("reportsTableBody");
  if (tableBody) {
    const rows = tableBody.getElementsByTagName("tr");

    for (let row of rows) {
      let showRow = true;

      // Course filter
      if (courseFilter !== "all") {
        const courseCell = row.querySelector("td:nth-child(2)");
        if (courseCell) {
          const courseText = courseCell.textContent.toLowerCase();
          if (!courseText.includes(courseFilter.toLowerCase())) {
            showRow = false;
          }
        }
      }

      // Show/hide row
      row.style.display = showRow ? "" : "none";
    }
  }
}

function resetReportFilters() {
  // Reset all filter fields
  document.getElementById("reportDateRange").value = "today";
  document.getElementById("reportCourseFilter").value = "all";
  document.getElementById("reportFormat").value = "pdf";

  // Reset report type selection
  const reportTypes = document.querySelectorAll(
    '[onclick^="selectReportType"]'
  );
  reportTypes.forEach((element) => {
    element.classList.remove(
      "border-blue-300",
      "border-green-300",
      "border-yellow-300",
      "border-purple-300"
    );
    element.classList.add("border-gray-200");
  });

  // Refresh table
  updateReportsTable();
}

// Preview Functions
function previewReport() {
  const dateRange = document.getElementById("reportDateRange").value;
  const courseFilter = document.getElementById("reportCourseFilter").value;
  const format = document.getElementById("reportFormat").value;

  if (!dateRange || !format) {
    Swal.fire({
      title: "Missing Information",
      text: "Please select date range and format before previewing.",
      icon: "warning",
      confirmButtonText: "OK",
    });
    return;
  }

  Swal.fire({
    title: "Generating Preview...",
    text: "Please wait while we generate the report preview.",
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  // Simulate preview generation
  setTimeout(() => {
    const previewData = generateReportPreview(dateRange, courseFilter, format);
    populateReportPreviewModal(previewData);
    closeReportPreviewModal();
    openReportPreviewModal();
  }, 2000);
}

function generateReportPreview(dateRange, courseFilter, format) {
  // Simulate generating preview data
  return {
    title: "Sample Report Preview",
    dateRange: dateRange,
    courseFilter: courseFilter,
    format: format,
    data: [
      { label: "Total Students", value: "1,247" },
      { label: "Enrolled This Month", value: "156" },
      { label: "Pending Applicants", value: "23" },
      { label: "Completed Applicants", value: "133" },
    ],
    charts: [
      {
        type: "bar",
        title: "Enrollment by Course",
        data: { BSIT: 45, BSCS: 38, BSBA: 42 },
      },
      {
        type: "pie",
        title: "Applicant Status",
        data: { Completed: 133, Pending: 23 },
      },
    ],
  };
}

function populateReportPreviewModal(data) {
  const contentDiv = document.getElementById("reportPreviewContent");
  if (!contentDiv) return;

  contentDiv.innerHTML = `
        <!-- Report Header -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">${
              data.title
            }</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Date Range</p>
                    <p class="text-sm text-gray-900">${data.dateRange}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Course Filter</p>
                    <p class="text-sm text-gray-900">${data.courseFilter}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Format</p>
                    <p class="text-sm text-gray-900">${data.format.toUpperCase()}</p>
                </div>
            </div>
        </div>

        <!-- Report Data -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Summary Data</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                ${data.data
                  .map(
                    (item) => `
                    <div class="bg-white rounded-lg p-4 border">
                        <p class="text-sm font-medium text-gray-700">${item.label}</p>
                        <p class="text-2xl font-bold text-blue-600">${item.value}</p>
                    </div>
                `
                  )
                  .join("")}
            </div>
        </div>

        <!-- Charts Preview -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Charts Preview</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                ${data.charts
                  .map(
                    (chart) => `
                    <div class="bg-white rounded-lg p-4 border">
                        <h5 class="font-semibold text-gray-800 mb-2">${chart.title}</h5>
                        <div class="h-32 bg-gray-100 rounded flex items-center justify-center">
                            <p class="text-gray-500">Chart preview for ${chart.type} chart</p>
                        </div>
                    </div>
                `
                  )
                  .join("")}
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3">
            <button onclick="closeReportPreviewModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Close
            </button>
            <button onclick="generateReportFromPreview()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Generate Report
            </button>
        </div>
    `;
}

// Report Management Functions
function viewReport(reportId) {
  // Load report details for viewing
  const reportDetails = getReportDetails(reportId);

  // Populate view modal
  populateViewReportModal(reportDetails);

  // Open view modal
  openViewReportModal();
}

function downloadReport(reportId) {
  Swal.fire({
    title: "Downloading Report...",
    text: "Please wait while we prepare your download.",
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  // Simulate download
  setTimeout(() => {
    const link = document.createElement("a");
    link.href = `data:text/plain;charset=utf-8,${encodeURIComponent(
      "Report content would be here"
    )}`;
    link.download = `report_${reportId}_${
      new Date().toISOString().split("T")[0]
    }.pdf`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    Swal.fire({
      title: "Download Complete!",
      text: "Your report has been downloaded successfully.",
      icon: "success",
      timer: 2000,
      showConfirmButton: false,
    });
  }, 2000);
}

function archiveReport(reportId) {
  Swal.fire({
    title: "Archive Report",
    text: `Are you sure you want to archive report ${reportId}?`,
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Archive",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire({
        title: "Archiving Report...",
        text: "Please wait while we archive the report.",
        icon: "info",
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });

      // Simulate archiving
      setTimeout(() => {
        Swal.fire({
          title: "Report Archived!",
          text: "Report has been archived successfully.",
          icon: "success",
          timer: 2000,
          showConfirmButton: false,
        }).then(() => {
          updateReportsTable();
        });
      }, 2000);
    }
  });
}

// Export Functions
function exportAllReports() {
  Swal.fire({
    title: "Export All Reports",
    text: "Select the format for exporting all reports:",
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Export",
    cancelButtonText: "Cancel",
    input: "select",
    inputOptions: {
      zip: "ZIP Archive",
      excel: "Excel Spreadsheet",
      csv: "CSV Files",
    },
    inputPlaceholder: "Select format",
  }).then((result) => {
    if (result.isConfirmed && result.value) {
      exportAllReportsByFormat(result.value);
    }
  });
}

function exportAllReportsByFormat(format) {
  Swal.fire({
    title: "Exporting Reports...",
    text: `Please wait while we export all reports in ${format.toUpperCase()} format.`,
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  // Simulate export
  setTimeout(() => {
    const link = document.createElement("a");
    link.href = `data:text/plain;charset=utf-8,${encodeURIComponent(
      "All reports content would be here"
    )}`;
    link.download = `all_reports_${
      new Date().toISOString().split("T")[0]
    }.${format}`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    Swal.fire({
      title: "Export Complete!",
      text: `All reports have been exported successfully in ${format.toUpperCase()} format.`,
      icon: "success",
      confirmButtonText: "OK",
    });
  }, 3000);
}

// Table Management Functions
function loadReportsTable() {
  // Simulate loading reports data
  const reportsData = [
    {
      reportId: "REP-2024-001",
      reportName: "Enrollment Summary Report",
      period: "January 2024",
      type: "Enrollment",
      generatedBy: "John Smith",
      date: "2024-01-15",
      status: "Completed",
    },
    {
      reportId: "REP-2024-002",
      reportName: "Student Performance Report",
      period: "Q4 2023",
      type: "Student",
      generatedBy: "Maria Garcia",
      date: "2024-01-12",
      status: "Pending",
    },
    {
      reportId: "REP-2024-003",
      reportName: "Curriculum Analysis Report",
      period: "Academic Year 2023-2024",
      type: "Curriculum",
      generatedBy: "Juan Santos",
      date: "2024-01-10",
      status: "Completed",
    },
  ];

  // Update table with data
  updateReportsTableWithData(reportsData);
}

function updateReportsTableWithData(data) {
  const tableBody = document.getElementById("reportsTableBody");
  if (!tableBody) return;

  // Clear existing rows
  tableBody.innerHTML = "";

  // Add new rows
  data.forEach((item) => {
    const row = createReportRow(item);
    tableBody.appendChild(row);
  });
}

function createReportRow(item) {
  const row = document.createElement("tr");

  const statusClass = getReportStatusClass(item.status);
  const typeClass = getReportTypeClass(item.type);

  row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">${item.reportName}</div>
                    <div class="text-sm text-gray-500">${item.period}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${typeClass} px-2 py-1 rounded-full text-xs font-semibold">${item.type}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.generatedBy}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.date}</td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="${statusClass} px-2 py-1 rounded-full text-xs font-semibold">${item.status}</span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <button onclick="viewReport('${item.reportId}')" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
            <button onclick="downloadReport('${item.reportId}')" class="text-green-600 hover:text-green-900 mr-3">Download</button>
            <button onclick="archiveReport('${item.reportId}')" class="text-purple-600 hover:text-purple-900">Archive</button>
        </td>
    `;

  return row;
}

function getReportStatusClass(status) {
  switch (status.toLowerCase()) {
    case "completed":
      return "bg-green-100 text-green-800";
    case "pending":
      return "bg-yellow-100 text-yellow-800";
    case "failed":
      return "bg-red-100 text-red-800";
    default:
      return "bg-gray-100 text-gray-800";
  }
}

function getReportTypeClass(type) {
  switch (type.toLowerCase()) {
    case "enrollment":
      return "bg-blue-100 text-blue-800";
    case "student":
      return "bg-green-100 text-green-800";
    case "curriculum":
      return "bg-yellow-100 text-yellow-800";
    case "audit":
      return "bg-purple-100 text-purple-800";
    default:
      return "bg-gray-100 text-gray-800";
  }
}

// Data Management Functions
function getReportDetails(reportId) {
  // Simulate getting report details from server
  const reports = {
    "REP-2024-001": {
      reportId: "REP-2024-001",
      reportName: "Enrollment Summary Report",
      type: "Enrollment",
      period: "January 2024",
      generatedBy: "John Smith",
      date: "2024-01-15",
      status: "Completed",
      description: "Comprehensive enrollment summary for January 2024",
      data: {
        totalEnrollments: 156,
        newEnrollments: 89,
        returningStudents: 67,
        completionRate: "94%",
      },
    },
    "REP-2024-002": {
      reportId: "REP-2024-002",
      reportName: "Student Performance Report",
      type: "Student",
      period: "Q4 2023",
      generatedBy: "Maria Garcia",
      date: "2024-01-12",
      status: "Pending",
      description: "Student performance analysis for Q4 2023",
      data: {
        totalStudents: 1247,
        averageGPA: 3.45,
        topPerformers: 89,
        improvementRate: "12%",
      },
    },
    "REP-2024-003": {
      reportId: "REP-2024-003",
      reportName: "Curriculum Analysis Report",
      type: "Curriculum",
      period: "Academic Year 2023-2024",
      generatedBy: "Juan Santos",
      date: "2024-01-10",
      status: "Completed",
      description: "Curriculum analysis for academic year 2023-2024",
      data: {
        totalCourses: 8,
        totalSubjects: 156,
        averageSubjectsPerCourse: 19.5,
        curriculumCompletion: "95%",
      },
    },
  };

  return (
    reports[reportId] || {
      reportId: reportId,
      reportName: "Unknown Report",
      type: "Unknown",
      period: "N/A",
      generatedBy: "Unknown",
      date: "N/A",
      status: "Unknown",
      description: "Report details not available",
      data: {},
    }
  );
}

function populateViewReportModal(details) {
  const contentDiv = document.getElementById("viewReportContent");
  if (!contentDiv) return;

  contentDiv.innerHTML = `
        <!-- Report Information -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Report Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Report ID</p>
                    <p class="text-sm text-gray-900">${details.reportId}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Report Name</p>
                    <p class="text-sm text-gray-900">${details.reportName}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Type</p>
                    <p class="text-sm text-gray-900">${details.type}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Period</p>
                    <p class="text-sm text-gray-900">${details.period}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Generated By</p>
                    <p class="text-sm text-gray-900">${details.generatedBy}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Date</p>
                    <p class="text-sm text-gray-900">${details.date}</p>
                </div>
            </div>
        </div>

        <!-- Report Description -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Description</h4>
            <p class="text-sm text-gray-900">${details.description}</p>
        </div>

        <!-- Report Data -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Key Metrics</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                ${Object.entries(details.data)
                  .map(
                    ([key, value]) => `
                    <div class="bg-white rounded-lg p-4 border">
                        <p class="text-sm font-medium text-gray-700">${key
                          .replace(/([A-Z])/g, " $1")
                          .replace(/^./, (str) => str.toUpperCase())}</p>
                        <p class="text-2xl font-bold text-blue-600">${value}</p>
                    </div>
                `
                  )
                  .join("")}
            </div>
        </div>
    `;
}

function loadReportArchive() {
  // Simulate loading archived reports
  const archivedReports = [
    {
      reportId: "REP-2023-001",
      reportName: "Annual Enrollment Report 2023",
      archivedDate: "2024-01-01",
      size: "2.3 MB",
    },
    {
      reportId: "REP-2023-002",
      reportName: "Student Performance Analysis 2023",
      archivedDate: "2024-01-01",
      size: "1.8 MB",
    },
  ];

  const contentDiv = document.getElementById("reportArchiveContent");
  if (!contentDiv) return;

  contentDiv.innerHTML = `
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Report Name</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Archived Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    ${archivedReports
                      .map(
                        (report) => `
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900">${report.reportName}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${report.archivedDate}</td>
                            <td class="px-4 py-2 text-sm text-gray-900">${report.size}</td>
                            <td class="px-4 py-2 text-sm font-medium">
                                <button onclick="downloadArchivedReport('${report.reportId}')" class="text-blue-600 hover:text-blue-900 mr-3">Download</button>
                                <button onclick="restoreArchivedReport('${report.reportId}')" class="text-green-600 hover:text-green-900">Restore</button>
                            </td>
                        </tr>
                    `
                      )
                      .join("")}
                </tbody>
            </table>
        </div>
    `;
}

// Utility Functions
function downloadArchivedReport(reportId) {
  Swal.fire({
    title: "Downloading Archived Report...",
    text: "Please wait while we prepare your download.",
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  setTimeout(() => {
    Swal.fire({
      title: "Download Complete!",
      text: "Archived report has been downloaded successfully.",
      icon: "success",
      timer: 2000,
      showConfirmButton: false,
    });
  }, 2000);
}

function restoreArchivedReport(reportId) {
  Swal.fire({
    title: "Restore Archived Report",
    text: `Are you sure you want to restore report ${reportId}?`,
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Restore",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire({
        title: "Report Restored!",
        text: "Report has been restored successfully.",
        icon: "success",
        timer: 2000,
        showConfirmButton: false,
      });
    }
  });
}

function generateReportFromPreview() {
  Swal.fire({
    title: "Generating Report...",
    text: "Please wait while we generate the final report.",
    icon: "info",
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  setTimeout(() => {
    Swal.fire({
      title: "Report Generated!",
      text: "Your report has been generated successfully.",
      icon: "success",
      timer: 2000,
      showConfirmButton: false,
    }).then(() => {
      closeReportPreviewModal();
      updateReportsTable();
    });
  }, 3000);
}

// Overview Update Functions
function updateReportsOverview() {
  // Simulate updating reports overview
  const overviewData = {
    totalReports: 156,
    enrollmentReports: 89,
    pendingReports: 12,
    archivedReports: 45,
  };

  // Update overview cards if elements exist
  console.log("Reports overview updated:", overviewData);
}

function updateReportsTable() {
  // Refresh the reports table
  loadReportsTable();
}

// Utility Functions
function getReportsStatistics() {
  // Get reports statistics for reporting
  return {
    totalReports: 156,
    enrollmentReports: 89,
    studentReports: 34,
    curriculumReports: 23,
    auditReports: 10,
    averageGenerationTime: "2.5 minutes",
    reportsByStatus: {
      completed: 134,
      pending: 12,
      failed: 10,
    },
  };
}

function validateReportData() {
  // Validate report data for accuracy
  console.log("Validating report data...");

  // In a real implementation, this would check for data consistency
  // and return validation results
  return {
    isValid: true,
    errors: [],
    warnings: [],
  };
}
