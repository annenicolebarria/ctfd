/* adminAppointment.js
    Handles client-side filtering, pagination, the Reschedule Modal, and Logout confirmation.
*/

// --- Logout Handler (NEW: Global function with confirmation) ---
window.handleLogout = () => {
    if (confirm("Are you sure you want to log out?")) {
        // In a real application, you would replace this with an API call to clear the session
        console.log("User logged out.");
        // Redirect to the login page (ensure this path is correct for your project structure)
        window.location.href = "../../../frontend/auth/login/login.php";
    }
};

// --- Fetch Appointment Counts ---
function fetchAppointmentCounts() {
    fetch('/stJohnCmsApp/cms.api/fetchAppointments.php')

        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                updateAppointmentCounts(data.data);
            }
        })
        .catch(error => {
            // Handle fetch errors silently
        });
}

// --- Update Email Message Count Cards ---
function updateAppointmentCounts(appointments) {
    let pendingCount = 0;
    let completedCount = 0;

    appointments.forEach((appointment) => {
        const status = (appointment.status || '').toLowerCase().trim();
        const isEmailMessage = appointment.isEmailMessage == 1 || appointment.purpose?.startsWith('Email Message:');

        // Only count email messages
        if (isEmailMessage) {
            if (status === 'completed') {
                completedCount++;
            } else {
                pendingCount++;
            }
        }
    });

    // Update the dashboard cards
    const pendingElement = document.getElementById('pending-count');
    const completedElement = document.getElementById('completed-count');

    if (pendingElement) pendingElement.textContent = pendingCount;
    if (completedElement) completedElement.textContent = completedCount;
}

// --- Update Appointment Status via API ---
function updateAppointmentStatus(appointmentId, action, row) {
    const requestData = {
        appointmentId: parseInt(appointmentId),
        action: action
    };

    fetch('/stJohnCmsApp/cms.api/updateAppointment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(requestData)
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update UI based on action
                let newStatus = '';
                switch (action) {
                    case 'complete': newStatus = 'completed'; break;
                }

                if (newStatus && row) {
                    updateStatusUI(row, newStatus);
                    // Refresh the counts
                    fetchAppointmentCounts();
                }
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error updating appointment: ' + error.message);
        });
}


// --- Status Update Helper (Global scope) ---
function updateStatusUI(row, newStatus) {
    row.setAttribute('data-status', newStatus);
    const badge = row.querySelector('.status-display');

    badge.classList.remove('confirmed', 'pending', 'cancelled', 'completed', 'scheduled');
    badge.classList.add(newStatus);
    badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

    // Reinitialize table data if the function exists
    if (window.initializeTableData) {
        window.initializeTableData();
    }
}

// --- Fetch and Populate Appointment Table ---
function fetchAppointmentTable() {
    fetch('/stJohnCmsApp/cms.api/fetchAppointments.php')

        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                populateAppointmentTable(data.data);
            }
        })
        .catch(error => {
            // Handle fetch errors silently
        });
}

// --- Populate Email Messages Table with Real Data ---
function populateAppointmentTable(appointments) {
    const tableBody = document.getElementById('appointmentTableBody');

    // Filter to only show email messages
    const emailMessages = appointments.filter(appointment => {
        return appointment.isEmailMessage == 1 || appointment.purpose?.startsWith('Email Message:');
    });

    if (!emailMessages || emailMessages.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center">No email messages found</td></tr>';
        return;
    }

    tableBody.innerHTML = '';

    emailMessages.forEach(appointment => {
        const row = document.createElement('tr');

        // Map status for display
        const statusText = getStatusDisplayText(appointment.status);
        const statusClass = getStatusClass(appointment.status);

        // Format date and time
        const createdAt = formatDisplayDateTime(appointment.createdAt);

        row.setAttribute('data-status', statusClass);

        const clientEmail = appointment.clientEmail || appointment.clientAddress || '';
        const message = appointment.purpose?.replace('Email Message: ', '') || 'No message';
        
        // Show "Read" button that opens Gmail and marks as done
        const actionButtons = `
            <button class="btn btn-sm btn-primary" data-action="read-email" data-id="${appointment.appointmentId}" data-email="${clientEmail}" title="Read Email">
                <i class="fas fa-envelope me-1"></i>Read
            </button>
        `;
        
        row.innerHTML = `
            <td><strong>${appointment.clientName || 'N/A'}</strong></td>
            <td><a href="mailto:${clientEmail}">${clientEmail}</a></td>
            <td>${message}</td>
            <td>${createdAt}</td>
            <td><span class="badge rounded-pill status-display ${statusClass}">${statusText}</span></td>
            <td class="action-buttons">${actionButtons}</td>
        `;

        tableBody.appendChild(row);
    });

    // Reinitialize table data for filtering and pagination
    setTimeout(() => {
        if (window.initializeTableData) {
            window.initializeTableData();
        }
    }, 100);
}

// --- Helper Functions ---
function getStatusDisplayText(status) {
    if (status && status.trim() !== '') {
        return status.charAt(0).toUpperCase() + status.slice(1);
    }

    // Default status if empty
    return 'Pending';
}

function getStatusClass(status) {
    if (status && status.trim() !== '') {
        return status.toLowerCase();
    }

    // Default class if empty
    return 'pending';
}

function formatDisplayDate(dateString) {
    if (!dateString) return 'No date';

    const date = new Date(dateString);
    if (isNaN(date)) return dateString;

    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatDisplayTime(timeString) {
    if (!timeString) return 'No time';

    // Handle time format (HH:MM:SS)
    const timeParts = timeString.split(':');
    if (timeParts.length >= 2) {
        const hours = parseInt(timeParts[0]);
        const minutes = timeParts[1];
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const displayHours = hours % 12 || 12;
        return `${displayHours}:${minutes} ${ampm}`;
    }

    return timeString;
}

function formatDisplayDateTime(dateTimeString) {
    if (!dateTimeString) return 'No date';

    const date = new Date(dateTimeString);
    if (isNaN(date)) return dateTimeString;

    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }) + ' ' + date.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
}

document.addEventListener('DOMContentLoaded', () => {
    // Fetch and display appointment counts
    fetchAppointmentCounts();

    // Fetch and populate appointment table
    fetchAppointmentTable();

    const tableBody = document.getElementById('appointmentTableBody');
    const searchInput = document.getElementById('appointmentSearch');
    const filterStatus = document.getElementById('filterStatus');
    const pageInfo = document.getElementById('pageInfo');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    const noLogsMessage = document.getElementById('noLogsMessage');
    const recordCountSpan = document.getElementById('recordCount');

    // Attach logout handler to the links (Requires changes in HTML, see note below)
    document.getElementById('logoutLinkDesktop')?.addEventListener('click', (e) => { e.preventDefault(); handleLogout(); });
    document.getElementById('logoutLinkMobile')?.addEventListener('click', (e) => { e.preventDefault(); handleLogout(); });

    const rowsPerPage = 10;
    let currentPage = 1;
    let allRows = [];
    let filteredRows = [];


    /** Initializes the table data by grabbing all rows from the DOM. */
    const initializeTableData = () => {
        allRows = Array.from(tableBody.querySelectorAll('tr'));
        filterAppointments();
    };

    // Make initializeTableData globally accessible
    window.initializeTableData = initializeTableData;

    // --- Core Filtering Logic ---
    window.filterAppointments = () => {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const status = filterStatus.value.toLowerCase();

        filteredRows = allRows.filter(row => {
            const rowText = row.textContent.toLowerCase();
            const rowStatus = row.getAttribute('data-status').toLowerCase();

            const searchMatch = !searchTerm || rowText.includes(searchTerm);
            const statusMatch = status === 'all' || rowStatus === status;

            return searchMatch && statusMatch;
        });

        currentPage = 1;
        renderTable();
    };

    window.clearFilters = () => {
        searchInput.value = '';
        filterStatus.value = 'all';
        filterAppointments();
    };

    // --- Table Rendering and Pagination (Kept the same) ---
    const renderTable = () => {
        tableBody.innerHTML = '';
        const rows = filteredRows;
        const totalPages = Math.ceil(rows.length / rowsPerPage);

        currentPage = Math.min(Math.max(1, currentPage), totalPages || 1);

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const pageRows = rows.slice(start, end);

        pageRows.forEach(row => tableBody.appendChild(row));

        const displayTotalPages = totalPages || 1;
        pageInfo.textContent = `Page ${currentPage} of ${displayTotalPages}`;
        recordCountSpan.textContent = rows.length;

        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = currentPage === totalPages || totalPages === 0;

        if (rows.length === 0) {
            noLogsMessage.classList.remove('d-none');
        } else {
            noLogsMessage.classList.add('d-none');
        }
    };



    // --- Action Button Delegation ---
    tableBody.addEventListener('click', (e) => {
        const button = e.target.closest('button');
        // Allow click only if button is present AND NOT disabled
        if (!button || button.disabled) return;

        const action = button.getAttribute('data-action');
        const row = button.closest('tr');

        // Handle Read Email action (opens Gmail and marks as done)
        if (action === 'read-email') {
            const appointmentId = button.getAttribute('data-id');
            
            // Open Gmail inbox (not compose) in a new tab
            const gmailUrl = 'https://mail.google.com/mail/';
            window.open(gmailUrl, '_blank');
            
            // Mark appointment as completed (done) automatically
            updateAppointmentStatus(appointmentId, 'complete', row);
            return;
        }
    });


    // --- Pagination Function (Globally accessible) ---
    window.changePage = (direction) => {
        currentPage += direction;
        renderTable();
    };

    // Initial application startup
    initializeTableData();
});