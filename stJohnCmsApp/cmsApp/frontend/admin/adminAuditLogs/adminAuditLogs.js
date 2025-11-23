// adminAuditLogs.js

// Import Firebase components (Keeping them for structure)
import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

// Global variables for state management
let currentPage = 1;
const logsPerPage = 10;
let allLogs = [];
let filteredLogs = [];
let totalPages = 1;

// Firebase variables (required even if mock data is used)
let db;
let auth;
let userId = null;
const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : {};
const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

// DOM elements
const logTableBody = document.getElementById('logTableBody');
const noLogsMessage = document.getElementById('noLogsMessage');
const prevPageBtn = document.getElementById('prevPageBtn');
const nextPageBtn = document.getElementById('nextPageBtn');
const pageInfo = document.getElementById('pageInfo');
const logSearch = document.getElementById('logSearch');
const searchBtn = document.getElementById('searchBtn');
const clearSearchBtn = document.getElementById('clearSearchBtn');
// Module filter removed
const actionTypeFilter = document.getElementById('actionTypeFilter');
const startDateFilter = document.getElementById('startDateFilter');
const endDateFilter = document.getElementById('endDateFilter');

// Logout elements (fetched from the DOM) - Retaining for clarity, though not strictly needed with querySelectorAll
const logoutLinkDesktop = document.getElementById('logoutLinkDesktop');
const logoutLinkMobile = document.getElementById('logoutLinkMobile');


// Fetch audit logs from backend
async function fetchAuditLogs() {
    try {
        const response = await fetch('/stJohnCmsApp/cms.api/fetchAuditLogs.php');
        const data = await response.json();
        if (data.success && Array.isArray(data.data)) {
            // Map backend fields to frontend expected fields
            allLogs = data.data.map(log => ({
                id: log.id,
                userId: log.user_id,
                userName: log.user_name || log.user_id,

                // module removed
                actionType: log.action ? log.action.toUpperCase() : '-',
                description: log.details || '-',
                timestamp: new Date(log.created_at)
            })).sort((a, b) => b.timestamp.getTime() - a.timestamp.getTime());
            filteredLogs = [...allLogs];
            renderLogs(1);
        } else {
            allLogs = [];
            filteredLogs = [];
            renderLogs(1);
        }
    } catch (err) {
        console.error('Failed to fetch audit logs:', err);
        allLogs = [];
        filteredLogs = [];
        renderLogs(1);
    }
}


// No Firebase needed for audit logs



const handleLogout = async (e) => {
    e.preventDefault(); // Stop the link from navigating immediately

    // 1. Confirmation Alert (Added back in for safety)
    if (!confirm("Are you sure you want to log out?")) {
        return;
    }

    // 2. Attempt Firebase Sign Out
    try {
        if (auth && auth.currentUser) {
            await signOut(auth);
            console.log("User signed out successfully.");
        }
    } catch (error) {
        console.error("Error during Firebase sign out:", error);
    }

    // 3. Redirect using the link's href attribute
    const clickedLink = e.currentTarget;
    const redirectPath = clickedLink.getAttribute('href');

    // Fallback/Check (Optional, but good practice if href could be '#')
    if (redirectPath && redirectPath !== '#') {
        window.location.href = redirectPath;
    } else {
        // Fallback to a known path if the href attribute is missing or '#'
        window.location.href = '../../../frontend/auth/login/login.php';
    }
};

// --- Core Rendering and Pagination Logic ---

const formatTimestamp = (date) => {
    return new Date(date).toLocaleString('en-US', {
        year: 'numeric', month: 'short', day: 'numeric',
        hour: '2-digit', minute: '2-digit', second: '2-digit'
    });
};

const getActionBadgeClass = (actionType) => {
    switch (actionType) {
        case 'CREATE': return 'type-create';
        case 'UPDATE': return 'type-update';
        case 'DELETE': return 'type-delete';
        case 'LOGIN': return 'type-login';
        case 'PAYMENT': return 'type-payment';
        default: return '';
    }
};

const renderLogs = (page) => {
    logTableBody.innerHTML = '';
    currentPage = page;
    const startIndex = (currentPage - 1) * logsPerPage;
    const logsToRender = filteredLogs.slice(startIndex, startIndex + logsPerPage);
    totalPages = Math.max(1, Math.ceil(filteredLogs.length / logsPerPage));

    if (currentPage > totalPages && totalPages > 0) {
        currentPage = totalPages;
        renderLogs(currentPage);
        return;
    }

    if (logsToRender.length === 0) {
        noLogsMessage.classList.remove('d-none');
    } else {
        noLogsMessage.classList.add('d-none');
        logsToRender.forEach((log) => {
            const row = document.createElement('tr');
            const badgeClass = getActionBadgeClass(log.actionType);
            let detailsContent = log.description;
            try {
                const parsed = JSON.parse(log.description);

                if (typeof parsed === 'object' && parsed !== null) {
                    // Handle payment logs
                    if (parsed.type && parsed.payment_id && parsed.status) {
                        detailsContent = `
                <div><strong>Action:</strong> ${parsed.type}</div>
                <div><strong>Payment ID:</strong> ${parsed.payment_id}</div>
                <div><strong>Status:</strong> ${parsed.status}</div>
            `;
                    }
                    // Handle edit logs (old vs new)
                    else if (parsed.old && parsed.new) {
                        let changes = '';
                        Object.keys(parsed.new).forEach(key => {
                            const oldVal = parsed.old[key] ?? '';
                            const newVal = parsed.new[key] ?? '';
                            if (oldVal !== newVal) {
                                changes += `<div><strong>${key}:</strong> <span style='color:#888;'>${oldVal}</span> → <span style='color:#222;'>${newVal}</span></div>`;
                            }
                        });
                        detailsContent = `<div><strong>Edited Record:</strong></div>${changes || '<div>No changes</div>'}`;
                    }
                    // Fallback for other object types
                    else {
                        detailsContent = Object.entries(parsed)
                            .map(([key, val]) => `<div><strong>${key}:</strong> ${val}</div>`)
                            .join('');
                    }
                }
            } catch (e) {
                // Leave as-is if not JSON
            }

            row.innerHTML = `
                <td>${formatTimestamp(log.timestamp)}</td>
                <td><span class="user-id-text">${log.userId}</span></td>
                <td>${log.userName}</td>
                <td><span class="log-type-badge ${badgeClass}">${log.actionType}</span></td>
                <td>${detailsContent}</td>
            `;
            logTableBody.appendChild(row);
        });
    }

    pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
    prevPageBtn.disabled = currentPage === 1;
    nextPageBtn.disabled = currentPage >= totalPages;
};

window.filterLogs = () => {
    const searchText = logSearch.value.toLowerCase();
    // module filter removed
    const selectedAction = actionTypeFilter.value;
    const startDateVal = startDateFilter.value;
    const endDateVal = endDateFilter.value;

    const startDate = startDateVal ? new Date(startDateVal).setHours(0, 0, 0, 0) : 0;
    const endDate = endDateVal ? new Date(endDateVal).setHours(23, 59, 59, 999) : Infinity;

    filteredLogs = allLogs.filter(log => {
        const logTimestamp = log.timestamp.getTime();
        if (logTimestamp < startDate || logTimestamp > endDate) return false;

        if (searchText) {
            const userIdStr = (log.userId ?? '').toString().toLowerCase();
            const userNameStr = (log.userName ?? '').toLowerCase();
            const descriptionStr = (log.description ?? '').toLowerCase();

            if (
                !userIdStr.includes(searchText) &&
                !userNameStr.includes(searchText) &&
                !descriptionStr.includes(searchText)
            ) return false;
        }


        // 📂 Module Filter
        if (selectedAction !== 'All' &&
            !log.actionType.toLowerCase().includes(selectedAction.toLowerCase())) return false;

        return true;
    });


    currentPage = 1;
    renderLogs(currentPage);
    clearSearchBtn.classList.toggle('d-none', !searchText);
};

window.clearSearch = () => {
    logSearch.value = '';
    filterLogs();
};

// --- NEW CLEAR FILTERS FUNCTION ---
window.clearFilters = () => {
    logSearch.value = '';
    actionTypeFilter.value = 'All';
    startDateFilter.value = '';
    endDateFilter.value = '';
    filterLogs(); // Re-apply filters to refresh the table
};
// ---------------------------------

window.changePage = (direction) => {
    const newPage = currentPage + direction;
    if (newPage >= 1 && newPage <= totalPages) {
        renderLogs(newPage);
    }
};
// --- Event Listeners and Initialization ---
document.addEventListener('DOMContentLoaded', () => {
    const logoutLinks = document.querySelectorAll('#logoutLinkDesktop, #logoutLinkMobile');
    logoutLinks.forEach(link => {
        if (link) {
            link.addEventListener('click', handleLogout);
        }
    });

    // 🔍 Handle Search Button
    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            filterLogs(); // Trigger search manually
        });
    }

    // ⌨️ Handle "Enter" key in search input
    if (logSearch) {
        logSearch.addEventListener('keypress', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                filterLogs();
            }
        });
    }

    // 🧹 Clear button logic
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', () => {
            logSearch.value = '';
            filterLogs();
        });
    }

    // Load logs after page fully loaded
    fetchAuditLogs();
    clearSearchBtn.classList.add('d-none');
});


