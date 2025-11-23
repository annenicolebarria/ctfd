document.addEventListener('DOMContentLoaded', () => {
    let receivables = [];
    let filteredReceivables = [];
    let currentPage = 1;
    const recordsPerPage = 15;

    const tableBody = document.getElementById('receivablesTableBody');
    const searchInput = document.getElementById('searchInput');
    const agingFilter = document.getElementById('agingFilter');
    const statusFilter = document.getElementById('statusFilter');
    const clearFiltersBtn = document.getElementById('clearFiltersBtn');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    const pageInfo = document.getElementById('pageInfo');

    // Format currency
    const formatCurrency = (amount) => {
        return new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        }).format(amount || 0);
    };

    // Format date
    const formatDate = (dateString) => {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-PH', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    };

    // Load receivables data
    async function loadReceivables() {
        try {
            const response = await fetch('/stJohnCmsApp/cms.api/getAccountsReceivable.php', {
                credentials: 'include'
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const text = await response.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('JSON Parse Error:', text);
                showError('Invalid response from server. Check console for details.');
                return;
            }

            if (data.status === 'success') {
                receivables = data.data || [];
                updateSummary(data.summary || {});
                applyFilters();
            } else {
                showError('Failed to load receivables data: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error loading receivables:', error);
            showError('Error loading receivables: ' + error.message);
        }
    }

    // Update summary cards
    function updateSummary(summary) {
        document.getElementById('totalOutstanding').textContent = formatCurrency(summary.totalOutstanding);
        document.getElementById('totalOverdue').textContent = formatCurrency(summary.totalOverdue);
        document.getElementById('totalCurrent').textContent = formatCurrency(summary.totalCurrent);
        document.getElementById('totalAccounts').textContent = summary.totalAccounts;

        // Update aging buckets
        document.getElementById('agingCurrent').textContent = formatCurrency(summary.agingBuckets.current);
        document.getElementById('aging30').textContent = formatCurrency(summary.agingBuckets.days30);
        document.getElementById('aging60').textContent = formatCurrency(summary.agingBuckets.days60);
        document.getElementById('aging90').textContent = formatCurrency(summary.agingBuckets.days90);
    }

    // Apply filters
    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const agingValue = agingFilter.value;
        const statusValue = statusFilter.value;

        filteredReceivables = receivables.filter(r => {
            const matchesSearch = !searchTerm ||
                (r.clientName && r.clientName.toLowerCase().includes(searchTerm)) ||
                (r.lotDisplay && r.lotDisplay.toLowerCase().includes(searchTerm)) ||
                (r.contactNumber && r.contactNumber.includes(searchTerm)) ||
                (r.email && r.email.toLowerCase().includes(searchTerm));

            const matchesAging = agingValue === 'all' || r.agingCategory === agingValue;

            const matchesStatus = statusValue === 'all' ||
                (statusValue === 'overdue' && r.daysOverdue > 0) ||
                (statusValue === 'current' && r.daysOverdue === 0);

            return matchesSearch && matchesAging && matchesStatus;
        });

        currentPage = 1;
        renderTable();
    }

    // Render table
    function renderTable() {
        if (!tableBody) return;

        const totalPages = Math.ceil(filteredReceivables.length / recordsPerPage);
        const start = (currentPage - 1) * recordsPerPage;
        const end = start + recordsPerPage;
        const pageData = filteredReceivables.slice(start, end);

        if (pageData.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="17" class="text-center text-muted py-4">
                        No receivables found matching the filters.
                    </td>
                </tr>
            `;
        } else {
            tableBody.innerHTML = pageData.map(r => {
                const overdueClass = r.daysOverdue > 0 ? 'text-danger fw-bold' : 'text-success';
                const penaltyDisplay = r.penalty > 0 ? `<span class="text-warning">${formatCurrency(r.penalty)}</span>` : '₱0.00';
                const monthlyPaymentDisplay = r.monthlyPayment > 0 ? formatCurrency(r.monthlyPayment) : 'N/A';

                return `
                    <tr>
                        <td>${r.clientName || 'N/A'}</td>
                        <td>${r.contactNumber || 'N/A'}</td>
                        <td><small>${r.lotDisplay || 'N/A'}</small></td>
                        <td>${formatCurrency(r.totalPrice)}</td>
                        <td>${formatCurrency(r.downPayment || 0)}</td>
                        <td>${formatCurrency(r.totalPaid)}</td>
                        <td>${formatCurrency(r.outstanding)}</td>
                        <td><strong>${monthlyPaymentDisplay}</strong></td>
                        <td>${penaltyDisplay}</td>
                        <td class="${overdueClass}">${formatCurrency(r.totalWithPenalty)}</td>
                        <td class="${r.daysOverdue > 0 ? 'text-danger fw-bold' : ''}">${r.daysOverdue > 0 ? r.daysOverdue + ' days' : 'Current'}</td>
                        <td>${formatDate(r.nextDueDate)}</td>
                        <td>${r.lastPaymentMethod || '—'}</td>
                        <td>${r.lastPaymentReference || 'N/A'}</td>
                        <td><span class="${(r.lastPaymentStatus || '').toLowerCase() === 'pending' ? 'text-warning fw-bold' : (r.lastPaymentStatus || '').toLowerCase() === 'rejected' ? 'text-danger fw-bold' : 'text-success'}">${r.lastPaymentStatus || '—'}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary btn-pc" data-reservation-id="${r.reservationId}" data-client-name="${encodeURIComponent(r.clientName || '')}" title="Payment Confirmation">
                                <i class="fas fa-check-circle"></i>
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewDetails(${r.reservationId})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Update pagination
        pageInfo.textContent = `Page ${currentPage} of ${totalPages || 1}`;
        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = currentPage >= totalPages || totalPages === 0;
    }

    // Event listeners
    searchInput.addEventListener('input', applyFilters);
    agingFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    clearFiltersBtn.addEventListener('click', () => {
        searchInput.value = '';
        agingFilter.value = 'all';
        statusFilter.value = 'all';
        applyFilters();
    });

    prevPageBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
        }
    });

    nextPageBtn.addEventListener('click', () => {
        const totalPages = Math.ceil(filteredReceivables.length / recordsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            renderTable();
        }
    });

    // View details function
    window.viewDetails = async function (reservationId) {
        const receivable = receivables.find(r => r.reservationId === reservationId);
        if (!receivable) {
            alert('Reservation not found');
            return;
        }

        const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
        const modalBody = document.getElementById('detailsModalBody');

        // Show loading
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading details...</p>
            </div>
        `;

        modal.show();

        // Build details HTML
        let detailsHTML = `
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong><i class="fas fa-user me-2 text-primary"></i>Client Name:</strong>
                    <p class="mb-0">${receivable.clientName || 'N/A'}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <strong><i class="fas fa-phone me-2 text-primary"></i>Contact:</strong>
                    <p class="mb-0">${receivable.contactNumber || 'N/A'}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong><i class="fas fa-envelope me-2 text-primary"></i>Email:</strong>
                    <p class="mb-0">${receivable.email || 'N/A'}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <strong><i class="fas fa-map-marker-alt me-2 text-primary"></i>Address:</strong>
                    <p class="mb-0">${receivable.address || 'N/A'}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong><i class="fas fa-map me-2 text-success"></i>Lot Details:</strong>
                    <p class="mb-0">${receivable.lotDisplay || 'N/A'}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <strong><i class="fas fa-tag me-2 text-success"></i>Lot Type:</strong>
                    <p class="mb-0">${receivable.lotType || 'N/A'}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <strong><i class="fas fa-money-bill-wave me-2 text-info"></i>Total Price:</strong>
                    <p class="mb-0 fs-5">${formatCurrency(receivable.totalPrice)}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <strong><i class="fas fa-hand-holding-dollar me-2 text-primary"></i>Down Payment:</strong>
                    <p class="mb-0 fs-5 text-primary">${formatCurrency(receivable.downPayment || 0)}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <strong><i class="fas fa-check-circle me-2 text-success"></i>Total Paid:</strong>
                    <p class="mb-0 fs-5 text-success">${formatCurrency(receivable.totalPaid)}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <strong><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Outstanding:</strong>
                    <p class="mb-0 fs-5 text-warning">${formatCurrency(receivable.outstanding)}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <strong><i class="fas fa-calendar-alt me-2 text-info"></i>Minimum Monthly Payment:</strong>
                    <p class="mb-0">${formatCurrency(receivable.monthlyPayment || 0)}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <strong><i class="fas fa-ban me-2 text-danger"></i>Penalty:</strong>
                    <p class="mb-0 ${receivable.penalty > 0 ? 'text-danger fw-bold' : ''}">${formatCurrency(receivable.penalty)}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <strong><i class="fas fa-receipt me-2 text-danger"></i>Total Due:</strong>
                    <p class="mb-0 fs-5 ${receivable.daysOverdue > 0 ? 'text-danger fw-bold' : 'text-success'}">${formatCurrency(receivable.totalWithPenalty)}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <strong><i class="fas fa-calendar-times me-2 text-danger"></i>Days Overdue:</strong>
                    <p class="mb-0 ${receivable.daysOverdue > 0 ? 'text-danger fw-bold' : 'text-success'}">
                        ${receivable.daysOverdue > 0 ? receivable.daysOverdue + ' days' : 'Current'}
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <strong><i class="fas fa-calendar-check me-2 text-info"></i>Next Due Date:</strong>
                    <p class="mb-0">${formatDate(receivable.nextDueDate)}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <strong><i class="fas fa-clock me-2 text-secondary"></i>Last Payment:</strong>
                    <p class="mb-0">${formatDate(receivable.lastPaymentDate) || 'None'}</p>
                </div>
            </div>
        `;

        // Add client ID image if available
        if (receivable.clientValidId) {
            const docUrl = `/stJohnCmsApp/cms.api/getDocument.php?doc=client-id&id=${reservationId}`;
            const fileExt = receivable.clientValidId.split('.').pop().toLowerCase();

            detailsHTML += `
                <hr>
                <div class="row">
                    <div class="col-12 mb-3">
                        <strong><i class="fas fa-id-card me-2 text-primary"></i>Client Valid ID:</strong>
                        <p class="mb-2"><small class="text-muted">${receivable.clientValidId}</small></p>
                        ${['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExt) ? `
                            <div class="text-center">
                                <img src="${docUrl}" 
                                     alt="Client Valid ID" 
                                     class="img-fluid rounded shadow" 
                                     style="max-height: 500px; cursor: pointer;"
                                     onclick="window.open('${docUrl}', '_blank')"
                                     onerror="this.parentElement.innerHTML='<p class=\'text-danger\'>Failed to load image. <a href=\'${docUrl}\' target=\'_blank\'>Click to download</a></p>'">
                                <p class="mt-2">
                                    <a href="${docUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="window.open('${docUrl}', '_blank')">
                                        <i class="fas fa-external-link-alt me-1"></i>Open in New Tab
                                    </button>
                                </p>
                            </div>
                        ` : `
                            <div class="alert alert-info">
                                <i class="fas fa-file-pdf me-2"></i>PDF Document
                                <a href="${docUrl}" target="_blank" class="btn btn-sm btn-primary ms-2">
                                    <i class="fas fa-download me-1"></i>Download PDF
                                </a>
                            </div>
                        `}
                    </div>
                </div>
            `;
        } else {
            detailsHTML += `
                <hr>
                <div class="row">
                    <div class="col-12 mb-3">
                        <strong><i class="fas fa-id-card me-2 text-muted"></i>Client Valid ID:</strong>
                        <p class="mb-0 text-muted">No ID uploaded for this reservation.</p>
                    </div>
                </div>
            `;
        }

        modalBody.innerHTML = detailsHTML;
    };

    // -------------------------
    // Payment Confirmation feature
    // -------------------------
    const paymentConfirmModalEl = document.getElementById('paymentConfirmModal');
    const paymentConfirmModal = new bootstrap.Modal(paymentConfirmModalEl);
    const paymentConfirmTableBody = document.getElementById('paymentConfirmTableBody');

    // Load payments for a reservation and render in modal
    async function loadPaymentConfirmations(reservationId, clientName) {
        paymentConfirmTableBody.innerHTML = '<tr><td colspan="6" class="text-center">Loading...</td></tr>';
        document.getElementById('pcModalClient').textContent = clientName || '';

        try {
            const res = await fetch('/stJohnCmsApp/cms.api/adminFinancialData.php', { credentials: 'include' });
            if (!res.ok) throw new Error('Network error');
            const data = await res.json();
            if (data.status !== 'success') throw new Error(data.message || 'Failed to load payments');

            const payments = (data.data.payments || []).filter(p => String(p.reservationId) === String(reservationId));

            if (!payments.length) {
                paymentConfirmTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No payment records for this reservation.</td></tr>';
                paymentConfirmModal.show();
                return;
            }

            paymentConfirmTableBody.innerHTML = payments.map(p => `
                <tr data-payment-id="${p.id}">
                    <td>${p.date || '—'}</td>
                    <td>${p.reference || 'N/A'}</td>
                    <td>₱${(parseFloat(p.amountPaid) || 0).toFixed(2)}</td>
                    <td>${p.method || 'N/A'}</td>
                    <td><span class="${p.status === 'Pending' ? 'text-warning fw-bold' : 'text-success'}">${p.status}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-success btn-pc-approve" data-id="${p.id}" ${p.status !== 'Pending' ? 'disabled' : ''}><i class="fas fa-check"></i></button>
                        <button class="btn btn-sm btn-danger btn-pc-reject" data-id="${p.id}" ${p.status !== 'Pending' ? 'disabled' : ''}><i class="fas fa-times"></i></button>
                    </td>
                </tr>
            `).join('');

            // Attach listeners
            paymentConfirmTableBody.querySelectorAll('.btn-pc-approve').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const id = btn.dataset.id;
                    if (!confirm('Approve this payment?')) return;
                    try {
                        const resp = await fetch('/stJohnCmsApp/cms.api/confirm_payment.php', {
                            method: 'POST', headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ paymentId: id, action: 'confirm' })
                        });
                        const jr = await resp.json();
                        if (jr.status === 'success') {
                            alert('Payment approved');
                            await loadPaymentConfirmations(reservationId, clientName);
                            await loadReceivables();
                        } else alert('Failed: ' + jr.message);
                    } catch (err) { alert('Error: ' + err.message); }
                });
            });

            paymentConfirmTableBody.querySelectorAll('.btn-pc-reject').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const id = btn.dataset.id;
                    if (!confirm('Reject this payment?')) return;
                    try {
                        const resp = await fetch('/stJohnCmsApp/cms.api/rejectPayment.php', {
                            method: 'POST', headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ paymentId: id })
                        });
                        const jr = await resp.json();
                        if (jr.status === 'success') {
                            alert('Payment rejected');
                            await loadPaymentConfirmations(reservationId, clientName);
                            await loadReceivables();
                        } else alert('Failed: ' + jr.message);
                    } catch (err) { alert('Error: ' + err.message); }
                });
            });

            // Note: view (eye) button removed per request; only approve/reject remain.

            paymentConfirmModal.show();

        } catch (err) {
            console.error(err);
            paymentConfirmTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error loading payments</td></tr>';
            paymentConfirmModal.show();
        }
    }

    // Delegate click for payment confirmation buttons
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-pc');
        if (btn) {
            const reservationId = btn.dataset.reservationId;
            const clientName = decodeURIComponent(btn.dataset.clientName || '');
            loadPaymentConfirmations(reservationId, clientName);
        }
    });

    // Show error
    function showError(message) {
        if (tableBody) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="12" class="text-center text-danger py-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>${message}
                    </td>
                </tr>
            `;
        }
    }

    // ==================== PAYMENT HISTORY SECTION ====================
    let paymentHistory = [];
    let filteredPaymentHistory = [];
    let currentPaymentHistoryPage = 1;
    const paymentHistoryPerPage = 15;

    const paymentHistoryTableBody = document.getElementById('paymentHistoryTableBody');
    const paymentHistorySearch = document.getElementById('paymentHistorySearch');
    const paymentStatusFilter = document.getElementById('paymentStatusFilter');
    const clearPaymentHistoryFiltersBtn = document.getElementById('clearPaymentHistoryFiltersBtn');
    const prevPaymentHistoryPageBtn = document.getElementById('prevPaymentHistoryPageBtn');
    const nextPaymentHistoryPageBtn = document.getElementById('nextPaymentHistoryPageBtn');
    const paymentHistoryPageInfo = document.getElementById('paymentHistoryPageInfo');

    // Load payment history
    async function loadPaymentHistory() {
        try {
            const response = await fetch('/stJohnCmsApp/cms.api/getPaymentHistory.php', {
                credentials: 'include'
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.status === 'success') {
                paymentHistory = data.data || [];
                applyPaymentHistoryFilters();
            } else {
                showPaymentHistoryError('Failed to load payment history: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error loading payment history:', error);
            showPaymentHistoryError('Error loading payment history: ' + error.message);
        }
    }

    // Apply payment history filters
    function applyPaymentHistoryFilters() {
        const searchTerm = paymentHistorySearch.value.toLowerCase();
        const statusValue = paymentStatusFilter.value;

        filteredPaymentHistory = paymentHistory.filter(p => {
            const matchesSearch = !searchTerm ||
                (p.clientName && p.clientName.toLowerCase().includes(searchTerm)) ||
                (p.reservationId && String(p.reservationId).includes(searchTerm)) ||
                (p.referenceNumber && p.referenceNumber.toLowerCase().includes(searchTerm));

            const matchesStatus = statusValue === 'all' || p.status === statusValue;

            return matchesSearch && matchesStatus;
        });

        currentPaymentHistoryPage = 1;
        renderPaymentHistoryTable();
    }

    // Render payment history table
    function renderPaymentHistoryTable() {
        if (!paymentHistoryTableBody) return;

        const totalPages = Math.ceil(filteredPaymentHistory.length / paymentHistoryPerPage);
        const start = (currentPaymentHistoryPage - 1) * paymentHistoryPerPage;
        const end = start + paymentHistoryPerPage;
        const pageData = filteredPaymentHistory.slice(start, end);

        if (pageData.length === 0) {
            paymentHistoryTableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        No payment history found matching the filters.
                    </td>
                </tr>
            `;
        } else {
            paymentHistoryTableBody.innerHTML = pageData.map(p => {
                const statusClass = getStatusClass(p.status);
                const canAccept = p.status === 'Pending';
                const canVoid = p.status !== 'Void' && p.status !== 'Rejected';

                return `
                    <tr>
                        <td>${formatDate(p.date)}</td>
                        <td>${p.clientName || 'N/A'}</td>
                        <td>${p.reservationId || 'N/A'}</td>
                        <td>${p.referenceNumber || 'N/A'}</td>
                        <td>${formatCurrency(p.amountPaid)}</td>
                        <td>${p.paymentMethod || 'N/A'}</td>
                        <td><span class="badge ${statusClass}">${p.status}</span></td>
                        <td class="text-center">
                            ${canAccept ? `
                                <button class="btn btn-sm btn-success me-1" onclick="acceptPayment(${p.id})" title="Accept Payment">
                                    <i class="fas fa-check"></i>
                                </button>
                            ` : ''}
                            ${canVoid ? `
                                <button class="btn btn-sm btn-danger" onclick="voidPayment(${p.id})" title="Void Payment">
                                    <i class="fas fa-ban"></i>
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Update pagination
        paymentHistoryPageInfo.textContent = `Page ${currentPaymentHistoryPage} of ${totalPages || 1}`;
        prevPaymentHistoryPageBtn.disabled = currentPaymentHistoryPage === 1;
        nextPaymentHistoryPageBtn.disabled = currentPaymentHistoryPage >= totalPages || totalPages === 0;
    }

    // Get status badge class
    function getStatusClass(status) {
        switch (status?.toLowerCase()) {
            case 'confirmed':
            case 'paid':
            case 'completed':
                return 'bg-success';
            case 'pending':
                return 'bg-warning text-dark';
            case 'void':
            case 'rejected':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    // Accept/Confirm payment
    window.acceptPayment = async function (paymentId) {
        if (!confirm('Are you sure you want to ACCEPT/CONFIRM this payment?\n\nThis action will mark the payment as Confirmed and update the account balance.')) {
            return;
        }

        try {
            const response = await fetch('/stJohnCmsApp/cms.api/approvePayment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify({ paymentId: paymentId })
            });

            const data = await response.json();

            if (data.status === 'success') {
                alert('✅ Payment accepted successfully!');
                await loadPaymentHistory();
                await loadReceivables(); // Reload receivables to update balances
            } else {
                throw new Error(data.message || 'Failed to accept payment');
            }
        } catch (error) {
            console.error('Error accepting payment:', error);
            alert('❌ Error accepting payment: ' + error.message);
        }
    };

    // Void payment
    window.voidPayment = async function (paymentId) {
        if (!confirm('⚠️ WARNING: Are you sure you want to VOID this payment?\n\nThis action cannot be undone. The payment will be marked as Void but the record will be preserved for audit trail.')) {
            return;
        }

        try {
            const response = await fetch('/stJohnCmsApp/cms.api/voidPayment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify({ paymentId: paymentId })
            });

            const data = await response.json();

            if (data.status === 'success') {
                alert('✅ Payment voided successfully!');
                await loadPaymentHistory();
                await loadReceivables(); // Reload receivables to update balances
            } else {
                throw new Error(data.message || 'Failed to void payment');
            }
        } catch (error) {
            console.error('Error voiding payment:', error);
            alert('❌ Error voiding payment: ' + error.message);
        }
    };

    // Show payment history error
    function showPaymentHistoryError(message) {
        if (paymentHistoryTableBody) {
            paymentHistoryTableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger py-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>${message}
                    </td>
                </tr>
            `;
        }
    }

    // Payment history event listeners
    if (paymentHistorySearch) {
        paymentHistorySearch.addEventListener('input', applyPaymentHistoryFilters);
    }
    if (paymentStatusFilter) {
        paymentStatusFilter.addEventListener('change', applyPaymentHistoryFilters);
    }
    if (clearPaymentHistoryFiltersBtn) {
        clearPaymentHistoryFiltersBtn.addEventListener('click', () => {
            paymentHistorySearch.value = '';
            paymentStatusFilter.value = 'all';
            applyPaymentHistoryFilters();
        });
    }
    if (prevPaymentHistoryPageBtn) {
        prevPaymentHistoryPageBtn.addEventListener('click', () => {
            if (currentPaymentHistoryPage > 1) {
                currentPaymentHistoryPage--;
                renderPaymentHistoryTable();
            }
        });
    }
    if (nextPaymentHistoryPageBtn) {
        nextPaymentHistoryPageBtn.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredPaymentHistory.length / paymentHistoryPerPage);
            if (currentPaymentHistoryPage < totalPages) {
                currentPaymentHistoryPage++;
                renderPaymentHistoryTable();
            }
        });
    }

    // Load payment history when tab is shown
    const paymentHistoryTab = document.getElementById('payment-history-tab');
    if (paymentHistoryTab) {
        paymentHistoryTab.addEventListener('shown.bs.tab', () => {
            if (paymentHistory.length === 0) {
                loadPaymentHistory();
            }
        });
    }

    // Initial load
    loadReceivables();
});

