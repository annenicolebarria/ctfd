// adminBurial.js

// Set up PDF.js worker source globally
if (window.pdfjsLib) {
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
}

document.addEventListener('DOMContentLoaded', function () {
    // 🔒 Hide delete button if current user is Secretary
    const deleteBtn = document.getElementById('confirmDeleteBtn');
    if (typeof CURRENT_ROLE !== "undefined" && CURRENT_ROLE.toLowerCase() === "secretary") {
        deleteBtn.style.display = "none";
    }

    // PDF Viewer State
    let pdfDoc = null;
    let currentPage = 1;
    let totalPages = 0;
    let currentFileURL = null;

    // --- 1. DATA MANAGEMENT ---
    let burialData = [];

    // --- 2. DOM ELEMENTS & MODALS ---
    const tableBody = document.getElementById('burialTableBody');
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const statusFilter = document.getElementById('statusFilter');
    const docModalEl = document.getElementById('docModal');
    const docModal = new bootstrap.Modal(docModalEl);
    const editModalEl = document.getElementById('editBurialModal');
    const editBurialModal = new bootstrap.Modal(editModalEl);
    const exhumeModal = new bootstrap.Modal(document.getElementById('exhumeModal'));
    const archiveOrDeleteModal = new bootstrap.Modal(document.getElementById('archiveOrDeleteModal'));
    // NOTE: confirmModal definition is skipped as requested (direct action implemented)

    // PDF Control Elements
    const pdfControls = document.getElementById('pdfControls');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    const pageInfo = document.getElementById('pageInfo');

    // --- 3. DATA FETCHING ---
    async function fetchBurialData() {
        try {
            const response = await fetch('/stJohnCmsApp/cms.api/adminBurialManagement.php', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.status === 'success') {
                burialData = result.data;
                console.log('Burial data loaded:', burialData);
                return burialData;
            } else {
                throw new Error(result.message || 'Failed to fetch burial data');
            }
        } catch (error) {
            console.error('Error fetching burial data:', error);
            showToast('Error loading burial data: ' + error.message, 'danger');
            burialData = [];
            return [];
        }
    }

    // --- 4. HELPER FUNCTIONS ---
    const getRecordById = (id) => burialData.find(r => r.id === id);
    const formatDate = (dateString) => `${dateString.split(' ')[0]}<br><small class="text-muted">${dateString.split(' ')[1]}</small>`;
    const getCurrentTimestamp = () => new Date().toISOString().slice(0, 16).replace('T', ' ');

    /** Shows a temporary toast notification */
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 start-50 translate-middle-x mt-3`;
        toast.style.zIndex = '1056'; // Higher than modals
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    function updateMetrics() {
        const totalRecords = burialData.length;
        const buriedRecords = burialData.filter(r => r.status.toLowerCase() === 'buried').length;
        const exhumedRecords = burialData.filter(r => r.status.toLowerCase() === 'exhumed').length;
        const archivedRecords = burialData.filter(r => r.status.toLowerCase() === 'archived').length;

        animateCounter('totalRecordsMetric', totalRecords);
        animateCounter('buriedRecordsMetric', buriedRecords);
        animateCounter('exhumedRecordsMetric', exhumedRecords);
        animateCounter('archivedRecordsMetric', archivedRecords);
    }

    /** Animates counter from current value to target value */
    function animateCounter(elementId, targetValue) {
        const element = document.getElementById(elementId);
        if (!element) return;

        const startValue = parseInt(element.textContent) || 0;
        const duration = 1000; // 1 second
        const startTime = Date.now();

        const updateCounter = () => {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Easing function for smooth animation
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const currentValue = Math.round(startValue + (targetValue - startValue) * easeOutQuart);

            element.textContent = currentValue;

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = targetValue; // Ensure final value is exact
            }
        };

        requestAnimationFrame(updateCounter);
    }

    /**
     * Handles the user logout process.
     */
    const handleLogout = (e) => {
        e.preventDefault(); // Stop the link from navigating immediately

        if (!confirm("Are you sure you want to log out?")) {
            return;
        }

        const clickedLink = e.currentTarget;
        const redirectPath = clickedLink.getAttribute('href');

        if (redirectPath && redirectPath !== '#') {
            console.log("Simulating logout and redirect...");
            window.location.href = redirectPath;
        } else {
            window.location.href = "../../auth/login/login.php";
        }
    };

    // --- 4. CORE LOGIC ---
    function renderTable(data) {
        tableBody.innerHTML = '';
        if (data.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="13" class="text-center">No records found.</td></tr>';
            return;
        }
        data.forEach(record => {
            const hasDc = record.docs && record.docs['death-cert'];
            const hasBp = record.docs && record.docs['burial-permit'];
            const hasId = record.docs && record.docs['valid-id'];
            tableBody.insertAdjacentHTML('beforeend', `<tr data-record-id="${record.id}"><td>${record.name}</td><td>${record.burialDate}</td><td class="text-center"><button class="action-btn btn-view-doc" title="Death Certificate" data-doc-type="death-cert"><i class="fas fa-file-pdf ${hasDc ? 'text-primary' : 'text-muted'}"></i></button></td><td class="text-center"><button class="action-btn btn-view-doc" title="Burial Permit" data-doc-type="burial-permit"><i class="fas fa-file-image ${hasBp ? 'text-primary' : 'text-muted'}"></i></button></td><td class="text-center"><button class="action-btn btn-view-doc" title="Valid ID" data-doc-type="valid-id"><i class="fas fa-id-card ${hasId ? 'text-primary' : 'text-muted'}"></i></button></td><td>${record.area}</td><td>${record.block}</td><td>${record.rowNumber}</td><td>${record.lotNumber}</td><td class="text-center"><span class="status-badge status-${record.status.toLowerCase()}">${record.status.toUpperCase()}</span></td><td>${formatDate(record.submittedOn)}</td><td>${formatDate(record.updatedOn)}</td><td class="text-center action-buttons"><button class="action-btn btn-confirm" title="Confirm"><i class="fas fa-check-circle"></i></button><button class="action-btn btn-edit" title="Edit"><i class="fas fa-pencil-alt"></i></button><button class="action-btn btn-exhume" title="Exhume"><i class="fas fa-box-open"></i></button><button class="action-btn btn-archive" title="Archive/Delete"><i class="fas fa-archive"></i></button></td></tr>`);
        });
        attachTableListeners();
        initializeTooltips();
        updateMetrics(); // Update metrics whenever table is rendered
    }

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const status = statusFilter.value;
        renderTable(burialData.filter(r => (status === 'all' || r.status === status) && (r.name.toLowerCase().includes(searchTerm) || String(r.lotNumber).includes(searchTerm))));
    }

    function initializeTooltips() {
        [...document.querySelectorAll('[data-bs-toggle="tooltip"]')].forEach(el => bootstrap.Tooltip.getInstance(el)?.dispose());
        [...document.querySelectorAll('[title]')].forEach(el => { el.setAttribute('data-bs-toggle', 'tooltip'); new bootstrap.Tooltip(el); });
    }

    // ----------------------------------------------------------------------
    // --- 5. MODAL & PDF HANDLERS (CRITICAL FIX APPLIED HERE) ---
    // ----------------------------------------------------------------------

    /** Renders a specific page of a loaded PDF document */
    function renderPage(num) {
        pdfDoc.getPage(num).then(page => {
            const canvas = document.getElementById('pdf-canvas');
            const context = canvas.getContext('2d');
            const containerWidth = document.getElementById('preview-container').clientWidth;
            const viewport = page.getViewport({ scale: 1.0 });
            const scale = containerWidth / viewport.width;
            const scaledViewport = page.getViewport({ scale: scale });
            canvas.height = scaledViewport.height; canvas.width = scaledViewport.width;
            page.render({ canvasContext: context, viewport: scaledViewport });
            pageInfo.textContent = `Page ${num} of ${totalPages}`;
            prevPageBtn.disabled = num <= 1;
            nextPageBtn.disabled = num >= totalPages;
        });
    }

    /**
     * Shows the document modal and attempts to load the document preview.
     * Uses fetch to correctly handle errors and MIME types from getDocument.php.
     */
    async function showDocumentModal(recordId, docType) {
        const record = getRecordById(recordId);
        const docPath = record.docs ? record.docs[docType] : null;

        const imgPreview = document.getElementById('img-preview');
        const pdfCanvas = document.getElementById('pdf-canvas');
        const placeholder = document.getElementById('no-doc-placeholder');

        document.getElementById('currentDocRecordId').value = recordId;
        document.getElementById('currentDocType').value = docType;
        document.getElementById('docModalLabel').textContent = `${{ 'death-cert': 'Death Certificate', 'burial-permit': 'Burial Permit', 'valid-id': 'Valid ID' }[docType]} for ${record.name}`;

        // Reset previews, controls, and error states
        imgPreview.classList.add('d-none');
        pdfCanvas.classList.add('d-none');
        pdfControls.classList.add('d-none');
        placeholder.innerHTML = '<i class="fas fa-spinner fa-spin fa-2x mb-3"></i><p class="mb-0">Loading document...</p>';
        placeholder.classList.remove('d-none');

        if (currentFileURL) URL.revokeObjectURL(currentFileURL);
        pdfDoc = null;

        if (docPath) {
            const docUrl = `/stJohnCmsApp/cms.api/getDocument.php?doc=${docType}&id=${recordId}`;
            document.getElementById('docFilename').textContent = docPath;

            try {
                // 1. Fetch the document content (handles 404 from server side)
                const response = await fetch(docUrl, {
                    method: 'GET',
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    // Catches 404, 500, or any non-200 status returned by getDocument.php
                    throw new Error(`Error: ${response.status} - ${response.statusText}`);
                }

                // Get the content type from the response headers
                const contentType = response.headers.get('Content-Type') || '';
                const blob = await response.blob();

                // 2. Determine and display the file type based on MIME type
                if (contentType.startsWith('image/')) {

                    // Display Image (including WebP, JPEG, PNG, etc.)
                    currentFileURL = URL.createObjectURL(blob);
                    imgPreview.src = currentFileURL;
                    imgPreview.classList.remove('d-none');
                    placeholder.classList.add('d-none');

                    imgPreview.onerror = function () {
                        throw new Error('Image data corrupted or invalid.');
                    };

                } else if (contentType === 'application/pdf' && window.pdfjsLib) {

                    // Display PDF using PDF.js
                    currentFileURL = URL.createObjectURL(blob);

                    const loadingTask = window.pdfjsLib.getDocument({ url: currentFileURL });
                    pdfDoc = await loadingTask.promise;
                    totalPages = pdfDoc.numPages;
                    currentPage = 1;

                    pdfCanvas.classList.remove('d-none');
                    pdfControls.classList.remove('d-none');
                    placeholder.classList.add('d-none');

                    renderPage(currentPage);

                } else {
                    // Other file types (e.g., application/octet-stream, or missing PDF.js)
                    placeholder.classList.remove('d-none');
                    const mimeDisplay = contentType === 'application/octet-stream' ? 'Generic File' : contentType;
                    placeholder.innerHTML = `<i class="fas fa-file fa-3x mb-3 text-muted"></i><p class="mb-0">File Type Not Supported for Preview: ${mimeDisplay}. Click Download to view.</p>`;
                }

            } catch (error) {
                console.error('Failed to load document:', docUrl, error.message);

                // Display the generic error placeholder for 404/500/corrupt data
                placeholder.classList.remove('d-none');
                placeholder.innerHTML = '<i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i><p class="mb-0">Failed to load document. The file may be missing or access is denied. Click Download to confirm.</p>';
            }

            document.getElementById('downloadLink').href = docUrl;
            document.getElementById('downloadLink').download = docPath;
            document.getElementById('downloadLink').classList.remove('disabled');
            document.getElementById('deleteDocBtn').disabled = false;

        } else {
            // No docPath in DB
            document.getElementById('docFilename').textContent = "No file uploaded.";
            placeholder.classList.remove('d-none');
            placeholder.innerHTML = '<i class="fas fa-folder-open fa-3x mb-3 text-muted"></i><p class="mb-0">No document has been uploaded for this record.</p>';

            document.getElementById('downloadLink').classList.add('disabled');
            document.getElementById('deleteDocBtn').disabled = true;
        }

        docModal.show();
    }

    function openEditModal(recordId) {
        const record = getRecordById(recordId);
        document.getElementById('editRecordId').value = record.id;
        document.getElementById('editingRecordName').textContent = record.name;
        document.getElementById('editName').value = record.name;
        document.getElementById('editBurialDate').value = record.burialDate;
        document.getElementById('editArea').value = record.area;
        document.getElementById('editBlock').value = record.block;
        document.getElementById('editRowNumber').value = record.rowNumber;
        document.getElementById('editLotNumber').value = record.lotNumber;
        document.getElementById('editStatus').value = record.status;
        editBurialModal.show();
    }

    function saveChanges() {
        const recordId = parseInt(document.getElementById('editRecordId').value);
        const record = getRecordById(recordId);
        Object.assign(record, {
            name: document.getElementById('editName').value, burialDate: document.getElementById('editBurialDate').value,
            area: document.getElementById('editArea').value, block: parseInt(document.getElementById('editBlock').value),
            rowNumber: parseInt(document.getElementById('editRowNumber').value), lotNumber: parseInt(document.getElementById('editLotNumber').value),
            status: document.getElementById('editStatus').value, updatedOn: getCurrentTimestamp()
        });
        applyFilters();
        document.getElementById('editBurialForm').classList.add('d-none');
        document.getElementById('editSuccessMessage').classList.remove('d-none');
        document.getElementById('saveEditBtn').classList.add('d-none');
        document.getElementById('editCancelBtn').textContent = 'Close';
    }

    function openConfirmationModal(modal, recordId, nameElId, idElId) {
        const record = getRecordById(recordId);
        document.getElementById(nameElId).textContent = record.name;
        document.getElementById(idElId).value = record.id;
        modal.show();
    }

    // ✅ Replaces confirmRecordStatus()
    async function confirmRecordStatus(recordId) {
        const record = getRecordById(recordId);

        if (record.status.toLowerCase() === 'buried') {
            showToast(`Record for ${record.name} is already marked as Buried.`, 'info');
            return;
        }

        if (!confirm(`Are you sure you want to mark ${record.name} as "Buried"?`)) {
            return;
        }

        try {
            const res = await fetch('/stJohnCmsApp/cms.api/updateBurialStatus.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: record.id, status: 'Buried' })
            });

            const data = await res.json();

            if (data.status === 'success') {
                record.status = 'Buried';
                record.updatedOn = getCurrentTimestamp();
                applyFilters();
                showToast(`Record for ${record.name} updated to "Buried".`, 'success');
            } else {
                showToast('Error: ' + data.message, 'danger');
            }
        } catch (error) {
            console.error('Error updating burial status:', error);
            showToast('Server error while updating burial status.', 'danger');
        }
    }

    // ✅ Replaces updateStatus()
    async function updateStatus(modal, idElId, newStatus) {
        const record = getRecordById(parseInt(document.getElementById(idElId).value));
        modal.hide();

        try {
            const res = await fetch('/stJohnCmsApp/cms.api/updateBurialStatus.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: record.id,
                    status: newStatus.charAt(0).toUpperCase() + newStatus.slice(1)
                })
            });

            const data = await res.json();

            if (data.status === 'success') {
                record.status = newStatus;
                record.updatedOn = getCurrentTimestamp();
                applyFilters();
                showToast(`Status updated to ${newStatus}.`, 'success');

                // 🔁 If the new status is "Buried", refresh the cemetery map (so the lot turns red)
                if (newStatus.toLowerCase() === 'buried') {
                    try {
                        const lotRes = await fetch('/stJohnCmsApp/cms.api/get_lots.php');
                        const lotData = await lotRes.json();

                        if (lotData.success && typeof window.updateMap === 'function') {
                            updateMap(lotData.data); // force color refresh
                        }
                    } catch (mapErr) {
                        console.warn('Map refresh skipped:', mapErr);
                    }
                }

            } else {
                showToast('Error: ' + data.message, 'danger');
            }
        } catch (error) {
            console.error('Error updating status:', error);
            showToast('Server error while updating status.', 'danger');
        }
    }


    // ----------------------------------------------------------------------
    // --- 6. EVENT LISTENERS ---
    // ----------------------------------------------------------------------

    function attachTableListeners() {
        tableBody.querySelectorAll('tr').forEach(row => {
            const recordId = parseInt(row.dataset.recordId);

            // Attach direct logic for the Confirm button
            row.querySelector('.btn-confirm').addEventListener('click', () => confirmRecordStatus(recordId));

            row.querySelector('.btn-edit').addEventListener('click', () => openEditModal(recordId));
            row.querySelector('.btn-exhume').addEventListener('click', () => openConfirmationModal(exhumeModal, recordId, 'exhumeRecordName', 'exhumeRecordId'));
            row.querySelector('.btn-archive').addEventListener('click', () => openConfirmationModal(archiveOrDeleteModal, recordId, 'archiveRecordName', 'archiveRecordId'));

            // Attaches listener for the corrected showDocumentModal
            row.querySelectorAll('.btn-view-doc').forEach(btn => btn.addEventListener('click', () => showDocumentModal(recordId, btn.dataset.docType)));
        });
    }

    // 💥 Consolidated Logout Handler
    const logoutLinks = document.querySelectorAll('#logoutLinkDesktop, #logoutLinkMobile');
    logoutLinks.forEach(link => {
        if (link) {
            link.addEventListener("click", handleLogout);
        }
    });

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    clearSearchBtn.addEventListener('click', () => { searchInput.value = ''; applyFilters(); });

    document.getElementById('saveEditBtn').addEventListener('click', saveChanges);
    document.getElementById('confirmExhumeBtn').addEventListener('click', () => updateStatus(exhumeModal, 'exhumeRecordId', 'exhumed'));
    document.getElementById('confirmArchiveBtn').addEventListener('click', () => updateStatus(archiveOrDeleteModal, 'archiveRecordId', 'archived'));
    document.getElementById('confirmDeleteBtn').addEventListener('click', () => updateStatus(archiveOrDeleteModal, 'archiveRecordId', 'deleted'));

    // PDF Navigation
    prevPageBtn.addEventListener('click', () => { if (currentPage > 1) renderPage(--currentPage); });
    nextPageBtn.addEventListener('click', () => { if (currentPage < totalPages) renderPage(++currentPage); });

    // Document File Actions
    document.getElementById('docFileInput').addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const recordId = parseInt(document.getElementById('currentDocRecordId').value);
        const docType = document.getElementById('currentDocType').value;
        const record = getRecordById(recordId);
        // Note: This logic only updates the client-side data, actual upload needs to be implemented.
        record.docs[docType] = file.name; // Simulating successful upload
        record.updatedOn = getCurrentTimestamp();
        applyFilters();
        showDocumentModal(recordId, docType); // Refresh modal view
        showToast('Document uploaded successfully!', 'success');
        e.target.value = null;
    });

    document.getElementById('deleteDocBtn').addEventListener('click', () => {
        if (!confirm('Are you sure you want to delete this document?')) return;
        const recordId = parseInt(document.getElementById('currentDocRecordId').value);
        const docType = document.getElementById('currentDocType').value;
        const record = getRecordById(recordId);
        delete record.docs[docType];
        record.updatedOn = getCurrentTimestamp();
        applyFilters();
        showDocumentModal(recordId, docType); // Refresh modal
        showToast('Document deleted.', 'danger');
    });

    // Reset Edit Modal on close
    editModalEl.addEventListener('hidden.bs.modal', () => {
        document.getElementById('editBurialForm').classList.remove('d-none');
        document.getElementById('editSuccessMessage').classList.add('d-none');
        document.getElementById('saveEditBtn').classList.remove('d-none');
        document.getElementById('editCancelBtn').textContent = 'Cancel';
        document.getElementById('editBurialForm').reset();
    });

    docModalEl.addEventListener('hidden.bs.modal', () => {
        if (currentFileURL) URL.revokeObjectURL(currentFileURL);
        currentFileURL = null; pdfDoc = null;
    });

    // ----------------------------------------------------------------------
    // --- 8. INITIALIZATION ---
    // ----------------------------------------------------------------------

    async function initializePage() {
        try {
            // Show loading state
            tableBody.innerHTML = '<tr><td colspan="13" class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Loading burial records...</td></tr>';

            // Fetch burial data
            await fetchBurialData();

            // Render the table with fetched data
            applyFilters();

            // Initialize metrics
            updateMetrics();

        } catch (error) {
            console.error('Error initializing page:', error);
            tableBody.innerHTML = '<tr><td colspan="13" class="text-center text-danger">Error loading burial records. Please refresh the page.</td></tr>';
            showToast('Error loading burial records: ' + error.message, 'danger');
        }
    }

    initializePage();
});