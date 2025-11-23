document.addEventListener("DOMContentLoaded", async () => {
    const API_BASE_URL = `http://localhost/stJohnCmsApp/cms.api/`;


    const reservationSelect = document.getElementById("reservationId");
    const requestHistoryBody = document.getElementById("requestHistoryBody");
    const form = document.getElementById("maintenance-form");
    const paginationControls = document.getElementById("paginationControls");

    // Pagination variables
    const ROWS_PER_PAGE = 10;
    let currentPage = 1;
    let fullHistoryData = []; // Store all requests

    // --- Load User Name ---
    async function loadUserName() {
        try {
            const res = await fetch(`${API_BASE_URL}displayname.php`, { credentials: "include" });
            const data = await res.json();

            const displayName = (data.status === "success" && data.fullName) ? data.fullName : "User Name";

            document.getElementById("user-name-display-desktop").textContent = displayName;
            document.getElementById("user-name-display-mobile").textContent = displayName;
        } catch (err) {
            console.error("Error fetching user name:", err);
            // On error, revert to the default placeholder set in PHP
        }
    }


    // ============================
    // Load Reserved Lots
    // ============================
    async function loadReservedLots() {
        reservationSelect.innerHTML = '<option value="">-- Select Lot --</option>';

        try {
            console.log("Fetching lots from:", `${API_BASE_URL}getReservedLotsMaintenance.php`);

            const res = await fetch(`${API_BASE_URL}getReservedLotsMaintenance.php`, { credentials: "include" });
            const result = await res.json();
            const data = result.data || [];


            if (result.status === "success" && data.length > 0) {
                // ✅ Show only reserved, paid, or occupied lots
                const validStatuses = [
                    "reserved",
                    "reserved slot",
                    "on process",
                    "burial on process",
                    "paid",
                    "occupied"
                ];

                const filteredLots = data.filter(lot =>
                    validStatuses.includes(String(lot.status || "").toLowerCase())
                );

                if (filteredLots.length === 0) {
                    const opt = document.createElement("option");
                    opt.textContent = "No eligible lots (Reserved, Paid, or Occupied only)";
                    opt.disabled = true;
                    reservationSelect.appendChild(opt);
                    return;
                }

                filteredLots.forEach(lot => {
                    const option = document.createElement("option");
                    option.value = lot.reservationId;
                    option.textContent = `Area ${lot.area}, Block ${lot.block}, Row ${lot.rowNumber}, Lot ${lot.lotNumber} (${lot.status.toUpperCase()})`;
                    // store coordinates for matching
                    option.dataset.area = String(lot.area ?? "");
                    option.dataset.block = String(lot.block ?? "");
                    option.dataset.row = String(lot.rowNumber ?? "");
                    option.dataset.lot = String(lot.lotNumber ?? "");
                    reservationSelect.appendChild(option);
                });

            } else {
                const opt = document.createElement("option");
                opt.textContent = "No lots found.";
                opt.disabled = true;
                reservationSelect.appendChild(opt);
            }
        } catch (err) {
            console.error("Error loading reserved lots:", err);
            const opt = document.createElement("option");
            opt.textContent = "Error loading lots.";
            opt.disabled = true;
            reservationSelect.appendChild(opt);
        }
    }

    // ============================
    // Display Current History Page
    // ============================
    function displayHistoryPage(page) {
        currentPage = page;
        requestHistoryBody.innerHTML = "";

        if (fullHistoryData.length === 0) {
            requestHistoryBody.innerHTML = `<tr><td colspan="8" class="text-center">No maintenance requests found.</td></tr>`;
            setupPagination(); // Clear pagination
            return;
        }

        const start = (currentPage - 1) * ROWS_PER_PAGE;
        const end = start + ROWS_PER_PAGE;
        const pageRequests = fullHistoryData.slice(start, end);

        pageRequests.forEach(req => {
            // Use requestedDate if available, otherwise use createdAt (for walk-in maintenance)
            const requestDate = req.requestedDate || (req.createdAt ? req.createdAt.split(' ')[0] : 'N/A');
            requestHistoryBody.insertAdjacentHTML(
                "beforeend",
                `<tr>
                    <td>${req.area || 'N/A'}</td>
                    <td>${req.block || 'N/A'}</td>
                    <td>${req.rowNumber || 'N/A'}</td>
                    <td>${req.lotNumber || 'N/A'}</td>
                    <td>${req.serviceType || 'N/A'}</td>
                    <td><span class="status ${req.status ? req.status.toLowerCase().replace(/\s/g, '-') : 'pending'}">${req.status || 'N/A'}</span></td>
                    <td>${requestDate}</td>
                    <td>${req.notes || ''}</td>
                </tr>`
            );
        });

        setupPagination();
    }

    // ============================
    // Setup Pagination Controls
    // ============================
    function setupPagination() {
        paginationControls.innerHTML = "";
        const pageCount = Math.ceil(fullHistoryData.length / ROWS_PER_PAGE);

        if (pageCount <= 1) return;

        // Previous button
        const prevDisabled = currentPage === 1 ? 'disabled' : '';
        paginationControls.insertAdjacentHTML('beforeend',
            `<li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" data-page="${currentPage - 1}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>`
        );

        // Page buttons
        for (let i = 1; i <= pageCount; i++) {
            const activeClass = i === currentPage ? 'active' : '';
            paginationControls.insertAdjacentHTML('beforeend',
                `<li class="page-item ${activeClass}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>`
            );
        }

        // Next button
        const nextDisabled = currentPage === pageCount ? 'disabled' : '';
        paginationControls.insertAdjacentHTML('beforeend',
            `<li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" data-page="${currentPage + 1}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>`
        );

        // Add event listener to pagination links
        paginationControls.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = parseInt(e.currentTarget.dataset.page);
                if (page > 0 && page <= pageCount && page !== currentPage) {
                    displayHistoryPage(page);
                }
            });
        });
    }

    // ============================
    // Load Maintenance History
    // ============================
    async function loadHistory() {
        const res = await fetch(`${API_BASE_URL}getMaintenanceRequest.php`, { credentials: "include" });
        const result = await res.json();
        fullHistoryData = result.data || [];

        // Display the first page upon load
        displayHistoryPage(1);
    }

    // ============================
    // Submit Maintenance Request
    // ============================
    // small helpers
    function normalizeDateOnly(dStr) {
        // supports "YYYY-MM-DD" or full ISO; avoids timezone shifting on date-only
        if (!dStr) return null;
        if (/^\d{4}-\d{2}-\d{2}$/.test(dStr)) return new Date(dStr + "T00:00:00");
        const d = new Date(dStr);
        return isNaN(d) ? null : d;
    }
    function sameLot(req, sel) {
        return String(req.area ?? "") === sel.area &&
            String(req.block ?? "") === sel.block &&
            String(req.rowNumber ?? "") === sel.row &&
            String(req.lotNumber ?? "") === sel.lot;
    }

    if (form) {
        form.addEventListener("submit", async e => {
            e.preventDefault();

            const opt = reservationSelect.options[reservationSelect.selectedIndex];
            if (!opt || !opt.value) {
                alert("Please select a lot before submitting.");
                return;
            }

            // coordinates from <option data-*="...">
            const selected = {
                area: String(opt.dataset.area ?? ""),
                block: String(opt.dataset.block ?? ""),
                row: String(opt.dataset.row ?? ""),
                lot: String(opt.dataset.lot ?? "")
            };

            // week window (Monday–Sunday, local)
            const now = new Date();
            const startOfWeek = new Date(now);
            // Get Monday of current week
            const day = now.getDay();
            const diff = now.getDate() - day + (day === 0 ? -6 : 1); // Adjust when day is Sunday
            startOfWeek.setDate(diff);
            startOfWeek.setHours(0, 0, 0, 0);
            const endOfWeek = new Date(startOfWeek);
            endOfWeek.setDate(startOfWeek.getDate() + 6);
            endOfWeek.setHours(23, 59, 59, 999);

            // count requests for same USER within week (not per lot - changed to per user)
            const weeklyRequests = fullHistoryData.filter(req => {
                const d = normalizeDateOnly(req.requestedDate || req.createdAt);
                return d && d >= startOfWeek && d <= endOfWeek;
            });

            if (weeklyRequests.length >= 3) {
                alert("You can only submit up to 3 maintenance requests per week. You have already submitted " + weeklyRequests.length + " request(s) this week.");
                return;
            }

            if (!confirm("Are you sure you want to submit this maintenance request?")) return;

            const formData = new FormData(form);
            const res = await fetch(`${API_BASE_URL}clientMaintenanceRequest.php`, {
                method: "POST",
                body: formData,
                credentials: "include"
            });
            const result = await res.json();

            // some endpoints use {status:'success'} instead of {success:true}
            const ok = result?.success === true || result?.status === "success";
            if (ok) {
                alert(result.message || "Request submitted.");
                form.reset();
                await loadHistory(); // refresh local cache so the limit applies immediately
            } else {
                alert(`Submission Failed: ${result?.message || "Unknown error"}`);
            }
        });
    }

    // ============================
    // Initial Load
    // ============================
    loadUserName();
    loadReservedLots();
    loadHistory();
});