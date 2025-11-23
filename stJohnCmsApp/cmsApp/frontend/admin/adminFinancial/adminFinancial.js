document.addEventListener('DOMContentLoaded', function () {

    // --- 1. STATE MANAGEMENT & DOM ELEMENTS ---
    let paymentRecords = [];
    let currentPage = 1;
    const recordsPerPage = 10;
    let currentFilteredRecords = [];

    const tableBody = document.getElementById('paymentTableBody');
    const searchInput = document.getElementById('paymentSearch');
    const statusFilter = document.getElementById('paymentStatusFilter');

    const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    const proofViewerModal = new bootstrap.Modal(document.getElementById('proofViewerModal'));
    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));

    const confirmCheckbox = document.getElementById('confirmCheckbox');
    const finalConfirmBtn = document.getElementById('finalConfirmBtn');
    const confirmationMessage = document.getElementById('confirmationMessage');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');

    // --- 2. API & DATA HANDLING ---
    async function fetchFinancialData() {
        try {
            const response = await fetch('/stJohnCmsApp/cms.api/adminFinancialData.php');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const data = await response.json();
            if (data.status === 'success') {
                paymentRecords = data.data.payments;
                updateSummary(data.data.summary);
                applyFilters();
            } else {
                throw new Error(data.message || 'Failed to fetch data');
            }
        } catch (error) {
            showToast('Error loading financial data: ' + error.message, 'danger');
        }
    }

    // --- 3. HELPER & UI FUNCTIONS ---
    const getRecordById = (id) => paymentRecords.find(r => r.id === id);

    const getStatusClass = (status) => ({
        'Paid': 'status-successful',
        'Partially Paid': 'status-successful',
        'Completed': 'status-successful',
        'Pending': 'status-pending',
        'Rejected': 'status-rejected'
    }[status] || '');


    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 start-50 translate-middle-x mt-3`;
        toast.style.zIndex = '1060';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3500);
    }

    function updateSummary(summary) {
        document.getElementById('totalIncomeYTD').textContent = `₱${summary.totalIncomeYTD.toFixed(2).toLocaleString('en-US')}`;
        document.getElementById('incomeThisMonth').textContent = `₱${summary.incomeThisMonth.toFixed(2).toLocaleString('en-US')}`;
        document.getElementById('attentionCount').textContent = `${summary.pendingCount} Pending`;
    }

    // --- 4. TABLE RENDERING & FILTERING ---
    function renderTable(data) {
        tableBody.innerHTML = '';
        const start = (currentPage - 1) * recordsPerPage;
        const pageRecords = data.slice(start, start + recordsPerPage);

        document.getElementById('noPaymentsMessage').classList.toggle('d-none', pageRecords.length === 0);

        pageRecords.forEach(record => {
            const row = tableBody.insertRow();
            const hasProof = record.document && record.method !== 'Cash' && record.method !== 'N/A';
            const isPending = record.status === 'Pending';
            row.innerHTML = `
                <td>${record.clientName}</td>
                <td>${record.lot}</td>
                <td>₱${record.amountPaid.toFixed(2).toLocaleString('en-US')}</td>
                <td>${record.method}</td>
                <td>${record.reference || 'N/A'}</td>
                <td><span class="${getStatusClass(record.status)}">${record.status}</span></td>
               <td class="text-center">
    <button class="action-btn btn-approve-payment" title="Approve Payment" data-id="${record.id}" ${!isPending ? 'disabled' : ''}><i class="fas fa-check"></i></button>
    <button class="action-btn btn-reject-payment" title="Reject Payment" data-id="${record.id}" ${!isPending ? 'disabled' : ''}><i class="fas fa-times text-danger"></i></button>
    <button class="action-btn btn-view-proof" title="View Proof" data-id="${record.id}" ${!hasProof ? 'disabled' : ''}><i class="fas fa-eye"></i></button>
    <button class="action-btn btn-edit-payment" title="Edit Payment Details" data-id="${record.id}"><i class="fas fa-edit"></i></button>
</td>

            `;
        });
        updatePagination(data.length);
        attachTableListeners();
    }

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const status = statusFilter.value;
        currentFilteredRecords = paymentRecords.filter(r => {
            const matchesSearch = !searchTerm || 
                (r.clientName && r.clientName.toLowerCase().includes(searchTerm)) ||
                (r.lot && r.lot.toLowerCase().includes(searchTerm)) ||
                (r.reference && r.reference.toLowerCase().includes(searchTerm)) ||
                (r.reservationId && r.reservationId.toString().includes(searchTerm)) ||
                (r.email && r.email.toLowerCase().includes(searchTerm)) ||
                (r.contactNumber && r.contactNumber.includes(searchTerm));
            const matchesStatus = status === 'all' || r.status === status;
            return matchesSearch && matchesStatus;
        });
        
        // FIX: Ensure records are sorted by date (most recent first)
        currentFilteredRecords.sort((a, b) => {
            const dateA = new Date(a.date || a.createdAt || 0);
            const dateB = new Date(b.date || b.createdAt || 0);
            return dateB - dateA; // Descending order (most recent first)
        });
        
        currentPage = 1;
        renderTable(currentFilteredRecords);
    }

    function updatePagination(totalRecords) {
        const totalPages = Math.ceil(totalRecords / recordsPerPage) || 1;
        document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;
        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = currentPage >= totalPages;
    }

    // --- 5. MODAL HANDLERS (ALL FUNCTIONALITY PRESENT) ---
    function openPaymentModal(id) {
        const record = getRecordById(id);
        if (!record) return;
        document.getElementById('editPaymentId').value = record.id;
        document.getElementById('recordClientName').textContent = record.clientName;
        document.getElementById('recordLot').textContent = record.lot;
        document.getElementById('editAmountPaid').value = record.amountPaid.toFixed(2);
        document.getElementById('editPaymentMethod').value = record.method;
        document.getElementById('editStatus').value = record.status;
        document.getElementById('editReference').value = record.reference;

        const hasProof = record.document && record.method !== 'Cash' && record.method !== 'N/A';
        document.getElementById('proofStatusValue').textContent = hasProof ? 'Document Available' : 'None Uploaded';
        const viewProofBtn = document.getElementById('viewProofBtn');
        viewProofBtn.disabled = !hasProof;
        viewProofBtn.onclick = hasProof ? () => openProofViewerModal(record.id) : null;

        paymentModal.show();
    }

    function openProofViewerModal(id) {
        const record = getRecordById(id);
        if (!record || !record.document) return;

        document.getElementById('proofClientName').textContent = record.clientName;
        const downloadLink = document.getElementById('proofDownloadLink');
        const fileUrl = `/stJohnCmsApp/cms.api/getDocument.php?doc=payment&id=${record.id}`;
        downloadLink.href = fileUrl;
        downloadLink.download = record.document;

        const img = document.getElementById('proofImage');
        const placeholder = document.getElementById('proofPlaceholder');
        img.classList.add('d-none');
        placeholder.classList.add('d-none');

        const fileExtension = record.document.split('.').pop().toLowerCase();
        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExtension)) {
            img.src = fileUrl;
            img.classList.remove('d-none');
            img.onerror = () => {
                img.classList.add('d-none');
                placeholder.textContent = `Failed to load image preview. Please download the file.`;
                placeholder.classList.remove('d-none');
            };
        } else {
            placeholder.textContent = `File type (${fileExtension}) cannot be previewed. Please download the file to view.`;
            placeholder.classList.remove('d-none');
        }
        proofViewerModal.show();
    }

    // --- 6. ACTION HANDLERS ---

    // NEW: Handles the click on the "check" icon
    function handleApproveClick(id) {
        const record = getRecordById(id);
        if (!record) return;

        confirmationMessage.textContent = `Approve payment for ${record.clientName} (₱${record.amountPaid.toFixed(2)}) and set status to 'Paid'?`;
        finalConfirmBtn.onclick = () => executePaymentApproval(id);

        confirmCheckbox.checked = false;
        finalConfirmBtn.disabled = true;
        confirmationModal.show();
    }

    async function executePaymentApproval(id) {
        finalConfirmBtn.disabled = true;
        finalConfirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Approving...';

        try {
            const response = await fetch('/stJohnCmsApp/cms.api/confirm_payment.php', {

                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    paymentId: id,
                    action: 'confirm'
                })
            });

            const result = await response.json();

            if (result.status === 'success') {
                showToast(result.message, 'success');

                const row = document.querySelector(`button[data-id="${id}"]`)?.closest("tr");
                if (row) {
                    const statusCell = row.querySelector("td:nth-child(6) span");
                    statusCell.textContent = "Reserved Slot";
                    statusCell.className = "status-successful"; // optional styling
                }

                // 🔹 Update the map color (🟧 orange)
                if (result.lotId) {
                    const src = window.jsonSource_geo_2 || null;
                    if (src) {
                        const feature = src.getFeatures().find(f =>
                            String(f.get("lotId")) === String(result.lotId)
                        );
                        if (feature) {
                            feature.set("status", "Reserved Slot");
                            feature.setStyle(
                                new ol.style.Style({
                                    stroke: new ol.style.Stroke({ color: "#333", width: 1 }),
                                    fill: new ol.style.Fill({ color: "rgba(255,165,0,0.7)" }), // 🟧 Orange
                                    text: new ol.style.Text({
                                        text: feature.get("lot_number") || "",
                                        font: "12px Calibri,sans-serif",
                                        fill: new ol.style.Fill({ color: "#000" }),
                                        stroke: new ol.style.Stroke({ color: "#fff", width: 2 }),
                                    }),
                                })
                            );
                        }
                    }
                }


                // 🔹 Force reload (make sure latest DB data appears)
                await fetchFinancialData();
                applyFilters();

            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            showToast('Approval failed: ' + error.message, 'danger');
        } finally {
            confirmationModal.hide();
            finalConfirmBtn.innerHTML = 'Confirm';
        }
    }


    // NEW: Handles the click on the "X" reject icon
    function handleRejectClick(id) {
        const record = getRecordById(id);
        if (!record) return;

        confirmationMessage.textContent = `Reject payment for ${record.clientName} (₱${record.amountPaid.toFixed(2)})?`;
        finalConfirmBtn.onclick = () => executePaymentRejection(id);

        confirmCheckbox.checked = false;
        finalConfirmBtn.disabled = true;
        confirmationModal.show();
    }

    async function executePaymentRejection(id) {
        finalConfirmBtn.disabled = true;
        finalConfirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';

        try {
            const response = await fetch('/stJohnCmsApp/cms.api/rejectPayment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ paymentId: id })
            });
            const result = await response.json();

            if (result.status === 'success') {
                showToast('Payment marked as Rejected.', 'warning');

                // 🔹 Instantly update the table row to "Rejected"
                const row = document.querySelector(`button[data-id="${id}"]`)?.closest("tr");
                if (row) {
                    const statusCell = row.querySelector("td:nth-child(6) span");
                    statusCell.textContent = "Rejected";
                    statusCell.className = "status-rejected";
                }

                // 🔹 Force reload (make sure latest DB data appears)
                await fetchFinancialData();
                applyFilters();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            showToast('Rejection failed: ' + error.message, 'danger');
        } finally {
            confirmationModal.hide();
            finalConfirmBtn.innerHTML = 'Confirm';
        }
    }

    async function confirmPayment(paymentId) {
        try {
            const res = await fetch('/stJohnCmsApp/cms.api/confirmPayment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ paymentId })
            });
            const json = await res.json();

            if (json.status === 'success') {
                showToast(json.message || 'Payment confirmed successfully!', 'success');
                await fetchReservations?.(); // or fetchPayments() if your page has it

                // 🟧 Change lot color to orange (only after first payment)
                if (json.firstPayment && json.lotId) {
                    try {
                        const src = window.jsonSource_geo_2; // must exist from adminCemeteryMap.js
                        if (src) {
                            const feature = src.getFeatures().find(f =>
                                String(f.get("lotId")) === String(json.lotId)
                            );

                            if (feature) {
                                feature.set("status", "Reserved");
                                feature.setStyle(
                                    new ol.style.Style({
                                        stroke: new ol.style.Stroke({ color: "#333", width: 1 }),
                                        fill: new ol.style.Fill({ color: "rgba(255,140,0,0.7)" }), // 🟧 orange
                                        text: new ol.style.Text({
                                            text: feature.get("lot_number")
                                                ? `Lot ${feature.get("lot_number")}`
                                                : "",
                                            font: "12px Calibri,sans-serif",
                                            fill: new ol.style.Fill({ color: "#000" }),
                                            stroke: new ol.style.Stroke({ color: "#fff", width: 2 }),
                                        }),
                                    })
                                );
                            }
                        }
                    } catch (err) {
                        console.warn('Map not available or feature not found.');
                    }
                }
            } else {
                showToast(json.message || 'Payment confirmation failed.', 'danger');
            }
        } catch (err) {
            console.error(err);
            showToast('Network or server error during payment confirmation.', 'danger');
        }
    }

    // UNCHANGED: Handles saving changes from the "Edit" modal
    async function savePaymentChanges(e) {
        e.preventDefault();
        const saveBtn = e.submitter;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        const paymentData = {
            paymentId: parseInt(document.getElementById('editPaymentId').value),
            status: document.getElementById('editStatus').value,
            amountPaid: parseFloat(document.getElementById('editAmountPaid').value),
            paymentMethod: document.getElementById('editPaymentMethod').value,
            reference: document.getElementById('editReference').value.trim()
        };

        try {
            const response = await fetch('/stJohnCmsApp/cms.api/updatePayment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(paymentData)
            });
            const result = await response.json();
            if (result.status === 'success') {
                showToast('Payment details updated successfully!', 'success');
                await fetchFinancialData();
            } else { throw new Error(result.message); }
        } catch (error) {
            showToast('Update failed: ' + error.message, 'danger');
        } finally {
            paymentModal.hide();
            saveBtn.disabled = false;
            saveBtn.innerHTML = 'Save Changes';
        }
    }
    // --- 9. HISTORY FEATURE ---
    const historyModal = new bootstrap.Modal(document.getElementById('historyModal'));
    const historyTableBody = document.getElementById('historyTableBody');
    const noHistoryMessage = document.getElementById('noHistoryMessage');
    const viewHistoryBtn = document.getElementById('viewHistoryBtn');
    const historySearch = document.getElementById('historySearch');
    const clearHistorySearch = document.getElementById('clearHistorySearch');

    let allHistoryRecords = [];

    viewHistoryBtn.addEventListener('click', async () => {
        try {
            const response = await fetch('/stJohnCmsApp/cms.api/getPaymentHistory.php');
            if (!response.ok) throw new Error('Network error');
            const data = await response.json();

            if (data.status !== 'success') throw new Error(data.message || 'Failed to load history');

            allHistoryRecords = data.data || [];
            renderHistory(allHistoryRecords);
            historyModal.show();
        } catch (error) {
            showToast('Failed to load payment history: ' + error.message, 'danger');
        }
    });

    function renderHistory(records) {
        historyTableBody.innerHTML = '';

        if (records.length === 0) {
            noHistoryMessage.classList.remove('d-none');
            return;
        }
        noHistoryMessage.classList.add('d-none');

        records.sort((a, b) => new Date(b.date) - new Date(a.date));

        records.forEach(rec => {
            const row = document.createElement('tr');
            row.innerHTML = `
            <td>${rec.date || '—'}</td>
            <td>${rec.reservationId || '—'}</td>
            <td>${rec.referenceNumber || 'N/A'}</td>
            <td>₱${parseFloat(rec.amountPaid || 0).toFixed(2).toLocaleString('en-US')}</td>
            <td><span class="${getStatusClass(rec.status)}">${rec.status}</span></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-warning btn-void-history" data-id="${rec.id}">
                    <i class="fas fa-ban"></i> VOID
                </button>
            </td>
        `;
            historyTableBody.appendChild(row);
        });

        attachVoidListeners();
    }

    historySearch.addEventListener('input', () => {
        const term = historySearch.value.toLowerCase();
        const filtered = allHistoryRecords.filter(rec =>
            (rec.reservationId && rec.reservationId.toString().includes(term)) ||
            (rec.referenceNumber && rec.referenceNumber.toLowerCase().includes(term))
        );
        renderHistory(filtered);
    });

    clearHistorySearch.addEventListener('click', () => {
        historySearch.value = '';
        renderHistory(allHistoryRecords);
    });

    function attachVoidListeners() {
        document.querySelectorAll('.btn-void-history').forEach(btn => {
            btn.addEventListener('click', async () => {
                const paymentId = btn.dataset.id;
                if (!confirm('Are you sure you want to VOID this payment? This action cannot be undone. The record will be preserved for audit purposes.')) return;

                try {
                    const res = await fetch('/stJohnCmsApp/cms.api/voidPayment.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: paymentId })
                    });
                    const result = await res.json();
                    if (result.status === 'success') {
                        showToast('Payment voided successfully.', 'success');
                        // Update the row to show voided status
                        const row = btn.closest('tr');
                        const statusCell = row.querySelector('td:nth-child(5)');
                        if (statusCell) {
                            statusCell.innerHTML = '<span class="text-secondary fw-bold">VOID</span>';
                        }
                        btn.disabled = true;
                        btn.classList.remove('btn-outline-warning');
                        btn.classList.add('btn-secondary');
                    } else {
                        showToast('Failed to void payment: ' + result.message, 'danger');
                    }
                } catch (error) {
                    showToast('Error voiding payment: ' + error.message, 'danger');
                }
            });
        });
    }


    // --- 7. EVENT LISTENERS ---
    function attachTableListeners() {
        tableBody.querySelectorAll('.btn-approve-payment:not(:disabled)').forEach(btn =>
            btn.addEventListener('click', () => handleApproveClick(parseInt(btn.dataset.id)))
        );
        tableBody.querySelectorAll('.btn-reject-payment:not(:disabled)').forEach(btn =>
            btn.addEventListener('click', () => handleRejectClick(parseInt(btn.dataset.id)))
        );

        tableBody.querySelectorAll('.btn-view-proof:not(:disabled)').forEach(btn =>
            btn.addEventListener('click', () => openProofViewerModal(parseInt(btn.dataset.id)))
        );
        tableBody.querySelectorAll('.btn-edit-payment').forEach(btn =>
            btn.addEventListener('click', () => openPaymentModal(parseInt(btn.dataset.id)))
        );
    }

    document.getElementById('paymentForm').addEventListener('submit', savePaymentChanges);
    confirmCheckbox.addEventListener('change', () => { finalConfirmBtn.disabled = !confirmCheckbox.checked; });

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    document.getElementById('clearFiltersBtn').addEventListener('click', () => {
        searchInput.value = ''; statusFilter.value = 'all'; applyFilters();
    });

    prevPageBtn.addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderTable(currentFilteredRecords); } });
    nextPageBtn.addEventListener('click', () => { const totalPages = Math.ceil(currentFilteredRecords.length / recordsPerPage); if (currentPage < totalPages) { currentPage++; renderTable(currentFilteredRecords); } });

    // --- 8. INITIALIZATION ---
    fetchFinancialData();
});// --- 9. HISTORY FEATURE ---
const historyModal = new bootstrap.Modal(document.getElementById('historyModal'));
const historyTableBody = document.getElementById('historyTableBody');
const noHistoryMessage = document.getElementById('noHistoryMessage');
const viewHistoryBtn = document.getElementById('viewHistoryBtn');
const historySearch = document.getElementById('historySearch');
const clearHistorySearch = document.getElementById('clearHistorySearch');

let allHistoryRecords = [];

viewHistoryBtn.addEventListener('click', async () => {
    try {
        const response = await fetch('/stJohnCmsApp/cms.api/getPaymentHistory.php');
        if (!response.ok) throw new Error('Network error');
        const data = await response.json();

        if (data.status !== 'success') throw new Error(data.message || 'Failed to load history');

        allHistoryRecords = data.data || [];
        renderHistory(allHistoryRecords);
        historyModal.show();
    } catch (error) {
        showToast('Failed to load payment history: ' + error.message, 'danger');
    }
});

function renderHistory(records) {
    historyTableBody.innerHTML = '';

    if (records.length === 0) {
        noHistoryMessage.classList.remove('d-none');
        return;
    }
    noHistoryMessage.classList.add('d-none');

    records.sort((a, b) => new Date(b.date) - new Date(a.date));

    records.forEach(rec => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${rec.date || '—'}</td>
            <td>${rec.reservationId || '—'}</td>
            <td>${rec.referenceNumber || 'N/A'}</td>
            <td>₱${parseFloat(rec.amountPaid || 0).toFixed(2).toLocaleString('en-US')}</td>
            <td><span class="${getStatusClass(rec.status)}">${rec.status}</span></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-warning btn-void-history" data-id="${rec.id}">
                    <i class="fas fa-ban"></i> VOID
                </button>
            </td>
        `;
        historyTableBody.appendChild(row);
    });

    attachDeleteListeners();
}

historySearch.addEventListener('input', () => {
    const term = historySearch.value.toLowerCase();
    const filtered = allHistoryRecords.filter(rec =>
        (rec.reservationId && rec.reservationId.toString().includes(term)) ||
        (rec.referenceNumber && rec.referenceNumber.toLowerCase().includes(term))
    );
    renderHistory(filtered);
});

clearHistorySearch.addEventListener('click', () => {
    historySearch.value = '';
    renderHistory(allHistoryRecords);
});

function attachVoidListeners() {
    document.querySelectorAll('.btn-void-history').forEach(btn => {
        btn.addEventListener('click', async () => {
            const paymentId = btn.dataset.id;
            if (!confirm('Are you sure you want to VOID this payment? This action cannot be undone. The record will be preserved for audit purposes.')) return;

            try {
                const res = await fetch('/stJohnCmsApp/cms.api/voidPayment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: paymentId })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast('Payment voided successfully.', 'success');
                    // Update the row to show voided status
                    const row = btn.closest('tr');
                    const statusCell = row.querySelector('td:nth-child(5)');
                    if (statusCell) {
                        statusCell.innerHTML = '<span class="text-secondary fw-bold">VOID</span>';
                    }
                    btn.disabled = true;
                    btn.classList.remove('btn-outline-warning');
                    btn.classList.add('btn-secondary');
                } else {
                    showToast('Failed to void payment: ' + result.message, 'danger');
                }
            } catch (error) {
                showToast('Error voiding payment: ' + error.message, 'danger');
            }
        });
    });
}

function renderHistory(records) {
    historyTableBody.innerHTML = '';

    if (records.length === 0) {
        noHistoryMessage.classList.remove('d-none');
        return;
    }
    noHistoryMessage.classList.add('d-none');

    records.sort((a, b) => new Date(b.date) - new Date(a.date));

    records.forEach(rec => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${rec.date || '—'}</td>
            <td>${rec.reservationId || '—'}</td>
            <td>${rec.referenceNumber || 'N/A'}</td>
            <td>₱${parseFloat(rec.amountPaid || 0).toFixed(2).toLocaleString('en-US')}</td>
            <td><span class="${getStatusClass(rec.status)}">${rec.status}</span></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-warning btn-void-history" data-id="${rec.id}">
                    <i class="fas fa-ban"></i> VOID
                </button>
            </td>
        `;
        historyTableBody.appendChild(row);
    });

    attachDeleteListeners();
}

historySearch.addEventListener('input', () => {
    const term = historySearch.value.toLowerCase();
    const filtered = allHistoryRecords.filter(rec =>
        (rec.reservationId && rec.reservationId.toString().includes(term)) ||
        (rec.referenceNumber && rec.referenceNumber.toLowerCase().includes(term))
    );
    renderHistory(filtered);
});


clearHistorySearch.addEventListener('click', () => {
    historySearch.value = '';
    renderHistory(allHistoryRecords);
});

function attachVoidListeners() {
    document.querySelectorAll('.btn-void-history').forEach(btn => {
        btn.addEventListener('click', async () => {
            const paymentId = btn.dataset.id;
            if (!confirm('Are you sure you want to VOID this payment? This action cannot be undone. The record will be preserved for audit purposes.')) return;

            try {
                const res = await fetch('/stJohnCmsApp/cms.api/voidPayment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: paymentId })
                });
                const result = await res.json();
                if (result.status === 'success') {
                    showToast('Payment voided successfully.', 'success');
                    // Update the row to show voided status
                    const row = btn.closest('tr');
                    const statusCell = row.querySelector('td:nth-child(5)');
                    if (statusCell) {
                        statusCell.innerHTML = '<span class="text-secondary fw-bold">VOID</span>';
                    }
                    btn.disabled = true;
                    btn.classList.remove('btn-outline-warning');
                    btn.classList.add('btn-secondary');
                } else {
                    showToast('Failed to void payment: ' + result.message, 'danger');
                }
            } catch (error) {
                showToast('Error voiding payment: ' + error.message, 'danger');
            }
        });
    });
}

