document.addEventListener('DOMContentLoaded', () => {

    const API_BASE_URL = "/stJohnCmsApp/cms.api/";

    if (typeof pdfjsLib !== 'undefined') {
        pdfjsLib.GlobalWorkerOptions.workerSrc = '//cdnjs.cloudflare.com/ajax/libs/pdf.js/4.0.379/pdf.worker.min.js';
    }

    /** @param {string} id */
    const $ = id => document.getElementById(id);
    const errLog = (...args) => console.error('[AccountsReceivable]', ...args);
    const formatCurrency = (num) => new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(num || 0));

    /** @param {string} methodId */
    const getMethodName = (methodId) => {
        switch (String(methodId)) {
            case '1': return 'GCash';
            case '2': return 'Bank Transfer';
            case '3': return 'Cash';
            default: return 'N/A';
        }
    };

    const accountsReceivableBody = $('accountsReceivableBody');
    const summaryTotalPrice = $('summary-total-price');
    const summaryTotalPaid = $('summary-total-paid');
    const summaryPending = $('summary-pending');
    const summaryTotalDue = $('summary-total-due');
    const paymentHistoryBody = $('paymentHistoryBody');
    const filterLotSelect = $('filter-lot-select');
    const downloadTransactionsBtn = $('downloadTransactionsBtn');
    const logoutLinks = document.querySelectorAll('#logoutLinkDesktop, #logoutLinkMobile');

    let allAccountsReceivable = [];
    let allPayments = [];

    logoutLinks.forEach(link => link.addEventListener('click', e => {
        e.preventDefault();
        window.location.href = '../../auth/login/login.php';
    }));

    async function loadUserName() {
        try {
            const res = await fetch(`${API_BASE_URL}displayname.php`, { credentials: 'include' });
            const data = await res.json();
            const nameEl = document.getElementById("user-name-display-desktop");
            if (nameEl) nameEl.textContent = (data && data.status === 'success' && data.fullName) ? data.fullName : 'Guest';
        } catch (e) {
            errLog('loadUserName error', e);
        }
    }

    async function loadAccountsReceivable() {
        try {
            const res = await fetch(`${API_BASE_URL}getClientAccountsReceivable.php`, { credentials: 'include' });
            
            if (!res.ok) {
                throw new Error(`HTTP error! status: ${res.status}`);
            }
            
            const text = await res.text();
            let json;
            try {
                json = JSON.parse(text);
            } catch (parseError) {
                console.error('JSON Parse Error:', text);
                throw new Error('Invalid response from server. Please check console for details.');
            }

            if (json.status === 'success' && json.data) {
                allAccountsReceivable = json.data || [];
                renderAccountsReceivableTable(allAccountsReceivable);
                
                // Update summary cards
                if (json.summary) {
                    const summary = json.summary;
                    if (summaryTotalPrice) summaryTotalPrice.textContent = formatCurrency(summary.totalLotPrice || 0);
                    if (summaryTotalPaid) summaryTotalPaid.textContent = formatCurrency(summary.totalPaid || 0);
                    if (summaryPending) summaryPending.textContent = formatCurrency(summary.totalPending || 0);
                    if (summaryTotalDue) summaryTotalDue.textContent = formatCurrency(summary.totalOutstanding || 0);
                }
            } else {
                throw new Error(json.message || 'Failed to load accounts receivable');
            }
        } catch (e) {
            errLog('loadAccountsReceivable error', e);
            if (accountsReceivableBody) {
                accountsReceivableBody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center text-danger py-4">
                            Error loading accounts receivable: ${e.message || 'Unknown error'}. Please refresh the page.
                        </td>
                    </tr>`;
            }
            // Also update summary cards to show 0 on error
            if (summaryTotalPrice) summaryTotalPrice.textContent = formatCurrency(0);
            if (summaryTotalPaid) summaryTotalPaid.textContent = formatCurrency(0);
            if (summaryPending) summaryPending.textContent = formatCurrency(0);
            if (summaryTotalDue) summaryTotalDue.textContent = formatCurrency(0);
        }
    }

    function renderAccountsReceivableTable(receivables) {
        if (!accountsReceivableBody) return;

        if (!receivables || receivables.length === 0) {
            accountsReceivableBody.innerHTML = `
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        No accounts receivable found. You don't have any active reservations.
                    </td>
                </tr>`;
            return;
        }

        accountsReceivableBody.innerHTML = receivables.map(rec => {
            const statusBadge = rec.status === 'Paid' 
                ? '<span class="badge bg-success">Paid</span>'
                : rec.status === 'Occupied'
                ? '<span class="badge bg-danger">Occupied</span>'
                : '<span class="badge bg-warning text-dark">Reserved</span>';

            // Only show Pay Now button if there's a remaining balance
            const hasRemaining = rec.totalWithPenalty > 0;
            const payButton = hasRemaining
                ? `<button class="btn btn-primary btn-sm" onclick="openPaymentModal(${rec.reservationId})">
                    <i class="fas fa-money-bill-wave me-1"></i>Pay Now
                   </button>`
                : '<span class="text-muted small">Fully Paid</span>';

            return `
                <tr>
                    <td><strong>${rec.lotDisplay || 'N/A'}</strong></td>
                    <td>${rec.lotType || 'N/A'}</td>
                    <td>${formatCurrency(rec.totalPrice)}</td>
                    <td class="text-success">${formatCurrency(rec.totalPaid)}</td>
                    <td class="text-warning">${formatCurrency(rec.pendingAmount)}</td>
                    <td class="${rec.penalty > 0 ? 'text-danger' : 'text-muted'}">${formatCurrency(rec.penalty)}</td>
                    <td class="text-danger"><strong>${formatCurrency(rec.totalWithPenalty)}</strong></td>
                    <td>${statusBadge}</td>
                    <td>${payButton}</td>
                </tr>`;
        }).join('');
    }

    // Payment History Modal Logic
    const paymentHistoryModal = document.getElementById('paymentHistoryModal');
    if (paymentHistoryModal) {
        paymentHistoryModal.addEventListener('shown.bs.modal', async () => {
            await loadPaymentHistory();
            await loadReservedLotsForFilter();
        });
    }

    async function loadPaymentHistory() {
        try {
            const res = await fetch(`${API_BASE_URL}save_payment.php?mode=getPayments`, { credentials: 'include' });
            const json = await res.json();
            allPayments = json.data || [];
            renderPaymentTable(allPayments);
        } catch (err) {
            errLog('Error loading payment history:', err);
            if (paymentHistoryBody) {
                paymentHistoryBody.innerHTML = `
                    <tr><td colspan="6" class="text-center text-danger">Error loading payment history.</td></tr>`;
            }
        }
    }

    async function loadReservedLotsForFilter() {
        if (!filterLotSelect) return;
        
        try {
            const res = await fetch(`${API_BASE_URL}getReservedLots.php?level=process`, { credentials: 'include' });
            const json = await res.json();
            const lots = Array.isArray(json.data) ? json.data : (Array.isArray(json) ? json : []);

            filterLotSelect.innerHTML = '<option value="">All Reserved Lots</option>';
            
            if (lots.length === 0) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = 'No reserved lots found';
                filterLotSelect.appendChild(opt);
                return;
            }

            lots.forEach(lot => {
                const id = lot.reservationId;
                if (!id) return;
                const label = `${lot.area ? "A" + lot.area : ""} B${lot.block || "-"} R${lot.rowNumber || "-"} L${lot.lotNumber || "-"}`;
                const opt = document.createElement('option');
                opt.value = id;
                opt.textContent = label;
                filterLotSelect.appendChild(opt);
            });
        } catch (err) {
            errLog('Error loading reserved lots for filter:', err);
        }
    }

    function renderPaymentTable(payments) {
        if (!paymentHistoryBody) return;
        
        if (!payments || payments.length === 0) {
            paymentHistoryBody.innerHTML = `
                <tr><td colspan="6" class="text-center text-muted">No payments found.</td></tr>`;
            return;
        }

        paymentHistoryBody.innerHTML = payments.map(p => {
            const status = p.status || "Pending";
            const statusClass =
                status === "Confirmed" ? "badge bg-success" :
                    status === "Pending" ? "badge bg-warning text-dark" :
                        status === "Rejected" ? "badge bg-danger" :
                            "badge bg-secondary";
            const dateText = p.datePaid ? new Date(p.datePaid).toLocaleDateString() : "N/A";
            const amount = formatCurrency(p.amount || 0);
            const method = p.paymentMethodId == 1 ? "GCash" :
                p.paymentMethodId == 2 ? "Bank" : "Cash";
            // Use getDocument.php API endpoint to properly serve payment documents
            const doc = (p.document && p.paymentId)
                ? `<a href="${API_BASE_URL}getDocument.php?doc=payment&id=${p.paymentId}" target="_blank" class="btn btn-sm btn-info">View</a>`
                : "—";

            return `
                <tr>
                    <td>${dateText}</td>
                    <td><span class="${statusClass}">${status}</span></td>
                    <td>${amount}</td>
                    <td>${method}</td>
                    <td>${p.reference || "—"}</td>
                    <td>${doc}</td>
                </tr>`;
        }).join("");
    }

    // Filter payment history by lot
    if (filterLotSelect) {
        filterLotSelect.addEventListener('change', (e) => {
            const selectedId = e.target.value;
            if (!selectedId) {
                renderPaymentTable(allPayments);
            } else {
                const filtered = allPayments.filter(p => String(p.reservationId) === String(selectedId));
                renderPaymentTable(filtered);
            }
        });
    }

    // Download transactions CSV
    if (downloadTransactionsBtn) {
        downloadTransactionsBtn.addEventListener('click', () => {
            if (!allPayments || allPayments.length === 0) {
                alert('No transactions to download');
                return;
            }

            const headers = ['Date Paid', 'Status', 'Amount', 'Payment Method', 'Reference Number', 'Document'];
            const csvRows = [
                headers.join(','),
                ...allPayments.map(p => {
                    const date = p.datePaid ? new Date(p.datePaid).toLocaleDateString() : 'N/A';
                    const status = p.status || 'N/A';
                    const amount = formatCurrency(p.amount).replace(/[₱,]/g, '');
                    const method = getMethodName(p.paymentMethodId);
                    const reference = (p.reference || 'N/A').replace(/,/g, ';');
                    const document = p.document ? 'Yes' : 'No';
                    return `"${date}","${status}","${amount}","${method}","${reference}","${document}"`;
                })
            ];

            const csvContent = csvRows.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `payment_transactions_${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }

    // Payment Modal Functions
    window.openPaymentModal = function(reservationId) {
        const receivable = allAccountsReceivable.find(r => r.reservationId === reservationId);
        if (!receivable) {
            alert('Reservation not found');
            return;
        }

        // Populate payment modal with lot details
        const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
        document.getElementById('paymentReservationId').value = reservationId;
        document.getElementById('paymentLotDisplay').textContent = receivable.lotDisplay || 'N/A';
        document.getElementById('paymentTotalPrice').textContent = formatCurrency(receivable.totalPrice);
        document.getElementById('paymentTotalPaid').textContent = formatCurrency(receivable.totalPaid);
        document.getElementById('paymentPending').textContent = formatCurrency(receivable.pendingAmount);
        document.getElementById('paymentRemaining').textContent = formatCurrency(receivable.totalWithPenalty);

        // Reset form
        document.getElementById('paymentForm').reset();
        document.getElementById('paymentMethodId').value = '';
        document.getElementById('gcashPaymentDetails').style.display = 'none';
        document.getElementById('bankPaymentDetails').style.display = 'none';
        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.classList.remove('border-primary', 'border-3');
            card.classList.add('border');
        });

        // Set default amount to monthly payment (if available) or remaining balance
        const defaultAmount = receivable.monthlyPayment > 0 
            ? receivable.monthlyPayment 
            : receivable.totalWithPenalty;
        const paymentAmountInput = document.getElementById('paymentAmount');
        paymentAmountInput.value = Math.min(defaultAmount, receivable.totalWithPenalty).toFixed(2);
        
        // FIX: Set minimum payment to reservation's monthlyPayment (preserved from purchase)
        // This ensures minimum stays as it was when they purchased, even if admin changes lot type's monthlyPayment
        paymentAmountInput.min = receivable.monthlyPayment > 0 ? receivable.monthlyPayment : 0;
        paymentAmountInput.placeholder = receivable.monthlyPayment > 0 
            ? `Minimum: ${formatCurrency(receivable.monthlyPayment)} (monthly payment from your contract)`
            : 'Enter amount';

        modal.show();
    };

    window.selectPaymentMethod = function(element, methodId) {
        // Remove active class from all cards
        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.classList.remove('border-primary', 'border-3');
            card.classList.add('border');
        });

        // Add active class to selected card
        if (element) {
            element.classList.add('border-primary', 'border-3');
            element.classList.remove('border');
        }

        // Set payment method ID
        document.getElementById('paymentMethodId').value = methodId;

        // Show/hide payment details
        const gcashDetails = document.getElementById('gcashPaymentDetails');
        const bankDetails = document.getElementById('bankPaymentDetails');

        if (methodId === 1) {
            // GCash
            gcashDetails.style.display = 'block';
            bankDetails.style.display = 'none';
            // Clear bank fields
            document.getElementById('bankRef').value = '';
            document.getElementById('bankProof').value = '';
        } else if (methodId === 2) {
            // Bank
            gcashDetails.style.display = 'none';
            bankDetails.style.display = 'block';
            // Clear GCash fields
            document.getElementById('gcashRef').value = '';
            document.getElementById('gcashProof').value = '';
        } else {
            gcashDetails.style.display = 'none';
            bankDetails.style.display = 'none';
        }
    };

    // Payment Form Submission
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const reservationId = document.getElementById('paymentReservationId').value;
            const paymentMethodId = document.getElementById('paymentMethodId').value;
            const amount = parseFloat(document.getElementById('paymentAmount').value);

            const receivable = allAccountsReceivable.find(r => r.reservationId == reservationId);
            if (!receivable) {
                alert('Reservation not found');
                return;
            }

            // Validation
            if (!paymentMethodId) {
                alert('Please select a payment method');
                return;
            }

            if (!amount || amount <= 0) {
                alert('Please enter a valid payment amount');
                return;
            }

            // FIX: Validate minimum payment against reservation's monthlyPayment (preserved from purchase)
            if (receivable.monthlyPayment > 0 && amount < receivable.monthlyPayment) {
                document.getElementById('paymentAmountError').textContent = 
                    `Payment amount must be at least ${formatCurrency(receivable.monthlyPayment)} (monthly payment from your original contract).`;
                document.getElementById('paymentAmountError').style.display = 'block';
                return;
            }

            if (amount > receivable.totalWithPenalty) {
                document.getElementById('paymentAmountError').textContent = `Amount cannot exceed total due: ${formatCurrency(receivable.totalWithPenalty)}`;
                document.getElementById('paymentAmountError').style.display = 'block';
                return;
            } else {
                document.getElementById('paymentAmountError').style.display = 'none';
            }

            // Get reference and proof file based on payment method
            let reference = '';
            let proofFile = null;

            if (paymentMethodId === '1') {
                reference = document.getElementById('gcashRef').value.trim();
                proofFile = document.getElementById('gcashProof').files[0];
            } else if (paymentMethodId === '2') {
                reference = document.getElementById('bankRef').value.trim();
                proofFile = document.getElementById('bankProof').files[0];
            }

            if (!reference) {
                alert('Please enter transaction reference number');
                return;
            }

            if (!proofFile) {
                alert('Please upload proof of payment');
            return;
        }

            // Prepare form data
            const formData = new FormData();
            formData.append('reservationId', reservationId);
            formData.append('paymentMethodId', paymentMethodId);
            formData.append('month', new Date().toLocaleString('default', { month: 'long', year: 'numeric' }));
            formData.append('amount', amount.toFixed(2));
            formData.append('reference', reference);
            formData.append('monthsToPay', 1);
            formData.append('proofFile', proofFile);

            // Disable submit button
            const submitBtn = paymentForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';

            try {
                const res = await fetch(`${API_BASE_URL}save_payment.php`, {
                    method: 'POST',
                    credentials: 'include',
                    body: formData
                });

                const json = await res.json();

                if (json.status === 'success') {
                    alert(`✅ Payment submitted successfully!\n\nYour payment is now "Pending" and will be confirmed by admin. Once confirmed, your balance will be updated automatically.`);

                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
                    if (modal) modal.hide();

                    // Reset form
                    paymentForm.reset();
                    document.getElementById('paymentMethodId').value = '';
                    document.getElementById('gcashPaymentDetails').style.display = 'none';
                    document.getElementById('bankPaymentDetails').style.display = 'none';

                    // Reload accounts receivable to show pending payment
                    await loadAccountsReceivable();
                } else {
                    throw new Error(json.message || 'Failed to submit payment');
                }
            } catch (err) {
                errLog('Payment submission error:', err);
                alert(`❌ Error submitting payment: ${err.message || 'Please try again'}`);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    // Initialize
    loadUserName().catch(errLog);
    loadAccountsReceivable().catch(errLog);
});
