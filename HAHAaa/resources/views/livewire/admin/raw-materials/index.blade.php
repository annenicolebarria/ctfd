<div class="apple-raw-materials-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1 style="color: #111;">RAW MATERIALS</h1>
            <p class="apple-page-subtitle">Manage inventory and track material stock levels</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $materials->total() }}</div>
                <div class="apple-stat-label">Total Materials</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $lowStockCount }}</div>
                <div class="apple-stat-label">Low Stock</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $pendingReportsCount }}</div>
                <div class="apple-stat-label">Pending Reports</div>
            </div>
        </div>
    </div>

    <!-- Actions Section -->
    <div class="apple-actions-section">
        <div class="apple-actions-content">
            <div class="apple-action-buttons">
                <button type="button" class="apple-btn apple-btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createModal" onclick="resetCreateForm()">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add Raw Material
                </button>
            </div>
        </div>
    </div>

    <!-- Materials Grid -->
    <div class="apple-materials-grid">
        @forelse($materials as $material)
            <div class="apple-material-card" wire:key="material-{{ $material->id }}">
                <!-- Material Header -->
                <div class="apple-material-header">
                    <div class="apple-material-code">
                        <span class="apple-material-code-text">{{ $material->code }}</span>
                        <span class="apple-material-category">{{ $material->category }}</span>
                    </div>
                    <div class="apple-material-status">
                        @if ($material->remarks === 'rejected')
                            <span class="apple-status-badge apple-status-rejected">REJECTED</span>
                        @else
                            <span
                                class="apple-status-badge apple-status-{{ strtolower(str_replace('_', '-', $material->status)) }}">
                                {{ str_replace('_', ' ', ucfirst($material->status)) }}
                            </span>
                        @endif
                    </div>
                    <style>
                        .apple-status-rejected {
                            background: #ffe5e5;
                            color: #c62828;
                            font-weight: 600;
                        }

                        /* 🔴 Error Icon Container - centered */
                        .error-icon-wrapper {
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            margin-bottom: 1rem;
                        }

                        /* 🔴 Animated red X icon */
                        .error-xmark {
                            width: 70px;
                            height: 70px;
                            stroke: #ff3b30;
                            stroke-width: 3;
                            stroke-linecap: round;
                            stroke-linejoin: round;
                            box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.1);
                            border-radius: 50%;
                            background: rgba(255, 59, 48, 0.05);
                            padding: 10px;
                            animation: pop-in 0.4s ease-out;
                        }

                        .error-xmark__circle {
                            stroke-dasharray: 166;
                            stroke-dashoffset: 166;
                            animation: stroke 0.6s ease-out forwards;
                        }

                        .error-xmark__cross {
                            stroke-dasharray: 48;
                            stroke-dashoffset: 48;
                            animation: stroke 0.4s ease-out 0.3s forwards;
                        }

                        /* ✅ Reuse success modal animations */
                        @keyframes stroke {
                            100% {
                                stroke-dashoffset: 0;
                            }
                        }

                        @keyframes pop-in {
                            0% {
                                transform: scale(0.8);
                                opacity: 0;
                            }

                            60% {
                                transform: scale(1.1);
                                opacity: 1;
                            }

                            100% {
                                transform: scale(1);
                            }
                        }
                    </style>
                </div>

                <!-- Material Content -->
                <div class="apple-material-content">
                    <div class="apple-material-name">{{ $material->name }}</div>

                    <div class="apple-material-stock">
                        <div class="apple-stock-item">
                            <span class="apple-stock-label">Current Stock</span>
                            <span class="apple-stock-value">{{ $material->current_stock }} {{ $material->unit }}</span>
                        </div>
                        <div class="apple-stock-item">
                            <span class="apple-stock-label">Minimum Stock</span>
                            <span class="apple-stock-value">{{ $material->minimum_stock }} {{ $material->unit }}</span>
                        </div>
                    </div>

                    <div class="apple-material-meta">
                        <div class="apple-meta-item">
                            <span class="apple-meta-label">Last Checked</span>
                            <span
                                class="apple-meta-value">{{ $material->last_checked_at ? $material->last_checked_at->diffForHumans() : 'Never' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Material Actions -->
                <div class="apple-material-actions">
                    <button class="apple-btn apple-btn-info" wire:click="checkMaterial({{ $material->id }})">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Check Stock
                    </button>

                    <button class="apple-btn apple-btn-success" wire:click="openAddStockModal({{ $material->id }})">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Add Stock
                    </button>
                    <button class="apple-btn apple-btn-danger" wire:click="markAsDone({{ $material->id }})">
                        Delete Now
                    </button>

                    <button class="apple-btn apple-btn-danger" wire:click="rejectMaterial({{ $material->id }})">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Reject
                    </button>

                </div>

            </div>
        @empty
            <div class="apple-empty-state">
                <div class="apple-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <h3 class="apple-empty-title">No raw materials found</h3>
                <p class="apple-empty-description">There are no raw materials in your inventory.</p>
            </div>
        @endforelse

    </div>

    <!-- Pagination -->
    @if($materials->hasPages())
        <div class="apple-pagination-container">
            {{ $materials->links() }}
        </div>
    @endif

    <!-- Create Material Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel"
        aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add Raw Material</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="createMaterial"
                        onsubmit="console.log('Form submitting...', {unit: document.querySelector('input[wire\\:model\\.live=\"
                        unit\"]').value}); return true;">
                        <div class="mb-3">
                            <label class="form-label">Material Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model.live="name"
                                placeholder="Enter material name..." autocomplete="off" list="material-names">
                            <datalist id="material-names">
                                <option value="Dental Porcelain">
                                <option value="Natura Tone">
                                <option value="Dental Porcelain Powder A1">
                                <option value="Feldspathic Porcelain Kit">
                                <option value="Pressed Ceramic Ingots">
                                <option value="Porcelain Stain & Glaze Set">
                                <option value="Opaque Porcelain Paste">
                            </datalist>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Material Code</label>
                            <div class="input-group">
                                <input type="text" class="form-control" wire:model.live="code" readonly
                                    placeholder="Auto-generated based on category">
                                @if($code)
                                    <span class="input-group-text text-success">
                                        <i class="fas fa-check"></i>
                                    </span>
                                @else
                                    <span class="input-group-text text-muted">
                                        <i class="fas fa-magic"></i>
                                    </span>
                                @endif
                            </div>
                            <small class="text-muted">
                                @if($code)
                                    ✅ Code generated: {{ $code }}
                                @else
                                    ⚠️ Code will be auto-generated when you select a category
                                @endif
                            </small>
                            @error('code') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror"
                                wire:model.live="category" placeholder="Select category to auto-generate code..."
                                autocomplete="off" list="categories">
                            <datalist id="categories">
                                <option value="Ceramic Material">
                                <option value="Metal Alloys">
                                <option value="Composite Resins">
                                <option value="Acrylic Resins">
                                <option value="Glass Ionomer Cements">
                                <option value="Zirconia">
                                <option value="Amalgam">
                                <option value="Provisional/Temporary Materials">
                                <option value="Finishing & Polishing">
                            </datalist>
                            @error('category') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Current Stock</label>
                                <input type="number" step="0.01" class="form-control" wire:model.live="current_stock">
                                @error('current_stock') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Minimum Stock</label>
                                <input type="number" step="0.01" min="1" class="form-control"
                                    wire:model.live="minimum_stock" placeholder="Minimum: 1">
                                @error('minimum_stock') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Unit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" wire:model.live="unit"
                                    placeholder="kg, pcs, liters..." autocomplete="off" list="units"
                                    onchange="console.log('Unit changed:', this.value)">
                                <datalist id="units">
                                    <option value="kg">
                                    <option value="pcs">
                                    <option value="liters">
                                    <option value="grams">
                                    <option value="ml">
                                    <option value="boxes">
                                    <option value="sets">
                                </datalist>
                                @error('unit') <span class="text-danger">{{ $message }}</span> @enderror
                                <small class="text-muted">Current unit value: {{ $unit ?? 'empty' }}</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control" wire:model.live="supplier"
                                    placeholder="Enter supplier name..." autocomplete="off" list="suppliers">
                                <datalist id="suppliers">
                                    <option value="Test Supplier">
                                    <option value="Dental Supply Co.">
                                    <option value="Medical Equipment Inc.">
                                    <option value="Dental Materials Ltd.">
                                </datalist>
                                @error('supplier') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                                wire:target="createMaterial">
                                <span wire:loading.remove wire:target="createMaterial">Add Material</span>
                                <span wire:loading wire:target="createMaterial">
                                    <i class="fas fa-spinner fa-spin"></i> Adding...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ NEW: Check Material Modal -->
    <div wire:ignore.self class="modal fade" id="checkModal" tabindex="-1" aria-labelledby="checkModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold" id="checkModalLabel">Check Material Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($selectedMaterial)
                        <form wire:submit.prevent="saveMaterialCheck">
                            <div class="mb-3">
                                <h6 class="fw-semibold">{{ $selectedMaterial->name }}</h6>
                                <p class="text-muted mb-1">Current Stock: <strong>{{ $selectedMaterial->current_stock }}
                                        {{ $selectedMaterial->unit }}</strong></p>
                                <p class="text-muted">Minimum Stock: <strong>{{ $selectedMaterial->minimum_stock }}
                                        {{ $selectedMaterial->unit }}</strong></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">New Stock Level</label>
                                <input type="number" step="0.01" class="form-control" wire:model="check_stock"
                                    placeholder="Enter new stock amount">
                                @error('check_stock') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea class="form-control" wire:model="check_notes" rows="3"
                                    placeholder="Optional notes..."></textarea>
                                @error('check_notes') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ NEW: Add Stock Modal -->
    <div wire:ignore.self class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="addStockModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold" id="addStockModalLabel">Add Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($selectedMaterial)
                        <form wire:submit.prevent="addStock">
                            <div class="mb-3">
                                <h6 class="fw-semibold">{{ $selectedMaterial->name }}</h6>
                                <p class="text-muted mb-1">Current Stock: <strong>{{ $selectedMaterial->current_stock }}
                                        {{ $selectedMaterial->unit }}</strong></p>
                                <p class="text-muted">Minimum Stock: <strong>{{ $selectedMaterial->minimum_stock }}
                                        {{ $selectedMaterial->unit }}</strong></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Amount to Add</label>
                                <input type="number" step="0.01" min="0.01" class="form-control"
                                    wire:model="add_stock_amount" placeholder="Enter amount to add">
                                @error('add_stock_amount') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea class="form-control" wire:model="add_stock_notes" rows="3"
                                    placeholder="Optional notes..."></textarea>
                                @error('add_stock_notes') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Add Stock</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .modal-content {
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: #007aff;
            border: none;
            font-weight: 600;
            border-radius: 12px;
        }

        #successModal .modal-content {
            border-radius: 18px;
            background-color: #fff;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
        }

        #successModal .feather-check-circle {
            animation: pop-in 0.35s ease;
        }

        @keyframes pop-in {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            60% {
                transform: scale(1.1);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        /* ✅ Success Icon Container - perfectly centered */
        .success-icon-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
        }

        /* ✅ Animated green check icon */
        .success-checkmark {
            width: 70px;
            height: 70px;
            stroke: #34c759;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
            box-shadow: 0 0 0 4px rgba(52, 199, 89, 0.1);
            border-radius: 50%;
            background: rgba(52, 199, 89, 0.05);
            padding: 10px;
            animation: pop-in 0.4s ease-out;
        }

        .success-checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            animation: stroke 0.6s ease-out forwards;
        }

        .success-checkmark__check {
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.4s ease-out 0.3s forwards;
        }

        /* ✅ Animations */
        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes pop-in {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            60% {
                transform: scale(1.1);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }
    </style>

    <!-- ✅ Success Confirmation Modal -->
    <div wire:ignore.self class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center border-0 rounded-4 shadow">
                <div class="modal-body p-4">
                    <div class="success-icon-wrapper mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52" class="success-checkmark">
                            <circle class="success-checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                            <path class="success-checkmark__check" fill="none" d="M14 27l7 7 16-16" />
                        </svg>
                    </div>

                    <h5 class="fw-semibold mb-2" id="successModalTitle">Success</h5>
                    <p class="text-muted mb-3" id="successModalMessage">Action completed successfully.</p>
                    <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>




    <script>
        // Global error handler
        window.addEventListener('error', function (e) {
            console.error('JavaScript Error:', e.error);
            console.error('Error details:', e);
            console.error('Error filename:', e.filename);
            console.error('Error line:', e.lineno);
            console.error('Error column:', e.colno);
        });

        // Unhandled promise rejection handler
        window.addEventListener('unhandledrejection', function (e) {
            console.error('Unhandled Promise Rejection:', e.reason);
            console.error('Promise:', e.promise);
        });

        // Modal cleanup function
        function cleanupModal() {
            console.log('Cleaning up modal...');

            // Remove all modal backdrops
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => {
                backdrop.remove();
                console.log('Removed backdrop');
            });

            // Remove modal-open class and reset body styles
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';

            console.log('Modal cleanup completed');
        }

        // Reset create form function
        function resetCreateForm() {
            console.log('Resetting create form...');
            @this.call('resetForm');
            @this.set('showCreateModal', true);
        }


        // Simple dropdown initialization
        function initializeDropdowns() {
            console.log('Initializing dropdowns...');

            // Let Bootstrap handle dropdowns naturally
            const dropdownToggles = document.querySelectorAll('[data-bs-toggle="dropdown"]');
            dropdownToggles.forEach(toggle => {
                console.log('Found dropdown toggle:', toggle.id);
            });
        }

        // Make functions globally available
        window.cleanupModal = cleanupModal;
        window.resetCreateForm = resetCreateForm;
        window.initializeDropdowns = initializeDropdowns;

        document.addEventListener('livewire:initialized', () => {
            // Initialize all dropdowns
            initializeDropdowns();

            // Simple click outside handler for dropdowns
            document.addEventListener('click', function (event) {
                if (!event.target.closest('.dropdown')) {
                    // Let Bootstrap handle dropdown closing naturally
                }
            });

            @this.on('alert', (data) => {
                console.log('Alert received:', data);
                toastr[data.type](data.message);
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function (event) {
                if (!event.target.closest('.position-relative')) {
                    @this.call('hideSuggestions');
                }
            });

            let createModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('createModal'));
            const checkModal = new bootstrap.Modal(document.getElementById('checkModal'));
            const addStockModal = new bootstrap.Modal(document.getElementById('addStockModal'));

            @this.on('closeModal', () => {
                createModal.hide();
                checkModal.hide();
                addStockModal.hide();
            });

            @this.on('showCheckModal', () => {
                checkModal.show();
            });

            @this.on('showAddStockModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('addStockModal'));
                modal.show();
            });

            @this.on('showCheckModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('checkModal'));
                modal.show();
            });

            @this.on('closeModal', () => {
                document.querySelectorAll('.modal.show').forEach(m => {
                    bootstrap.Modal.getInstance(m)?.hide();
                });
            });


            window.livewire.hook('message.processed', (message, component) => {
                if (@this.get('showAddStockModal')) {
                    addStockModal.show();
                } else {
                    addStockModal.hide();
                }
            });

            // Hide suggestion dropdowns when clicking outside
            document.addEventListener('click', function (event) {
                if (!event.target.closest('.position-relative')) {
                    @this.call('hideSuggestions');
                }
            });

            // Handle modal events
            const createModal = document.getElementById('createModal');
            if (createModal) {
                // When modal is shown, reset form
                createModal.addEventListener('show.bs.modal', function () {
                    console.log('Modal showing, resetting form...');
                    @this.call('resetForm');
                    @this.set('showCreateModal', true);
                });

                // When modal is hidden, reset state
                createModal.addEventListener('hidden.bs.modal', function () {
                    console.log('Modal closed, resetting state...');
                    @this.set('showCreateModal', false);
                });
            }

            // Handle modal closing event for Livewire
            @this.on('closeModal', () => {
                console.log('Closing modal...');

                // Hide the modal using Bootstrap
                const modal = bootstrap.Modal.getInstance(document.getElementById('createModal'));
                if (modal) {
                    modal.hide();
                } else {
                    // If no instance exists, create one and hide it
                    const newModal = new bootstrap.Modal(document.getElementById('createModal'));
                    newModal.hide();
                }
            });

            // Debug wire:click events
            document.addEventListener('click', function (event) {
                if (event.target.closest('[wire\\:click\\.prevent]')) {
                    console.log('=== WIRE:CLICK EVENT DETECTED ===');
                    console.log('Target element:', event.target);
                    console.log('Wire:click attribute:', event.target.getAttribute('wire:click.prevent'));
                    console.log('Event timestamp:', new Date().toISOString());
                    console.log('Event type:', event.type);
                    console.log('Event bubbles:', event.bubbles);
                    console.log('Event defaultPrevented:', event.defaultPrevented);
                }
            });

            // Debug all clicks on delete buttons
            document.addEventListener('click', function (event) {
                if (event.target.closest('a[wire\\:click\\.prevent*="delete"]')) {
                    console.log('=== DELETE BUTTON CLICKED ===');
                    console.log('Button element:', event.target);
                    console.log('Wire:click attribute:', event.target.getAttribute('wire:click.prevent'));
                    console.log('Event timestamp:', new Date().toISOString());
                }
            });

            // Handle delete confirmation - using multiple approaches
            console.log('Setting up confirm-delete event listener...');

            // Approach 1: Using @this.on
            @this.on('confirm-delete', (data) => {
                console.log('=== DELETE CONFIRMATION EVENT RECEIVED (Method 1) ===');
                console.log('Data received:', data);
                console.log('Material ID:', data.id);
                console.log('Material Name:', data.name);
                console.log('Event timestamp:', new Date().toISOString());

                try {
                    if (confirm(`Are you sure you want to delete "${data.name}"? This action cannot be undone.`)) {
                        console.log('User confirmed deletion, calling deleteMaterial...');
                        @this.call('deleteMaterial', data.id);
                    } else {
                        console.log('User cancelled deletion');
                    }
                } catch (error) {
                    console.error('Error in delete confirmation:', error);
                }
            });

            // Approach 2: Using document event listener
            document.addEventListener('livewire:init', () => {
                console.log('Livewire init - setting up confirm-delete listener (Method 2)');
                @this.on('confirm-delete', (data) => {
                    console.log('=== DELETE CONFIRMATION EVENT RECEIVED (Method 2) ===');
                    console.log('Data received:', data);

                    if (confirm(`Are you sure you want to delete "${data.name}"? This action cannot be undone.`)) {
                        @this.call('deleteMaterial', data.id);
                    }
                });
            });

            // Approach 3: Using window event listener
            window.addEventListener('livewire:init', () => {
                console.log('Window Livewire init - setting up confirm-delete listener (Method 3)');
                @this.on('confirm-delete', (data) => {
                    console.log('=== DELETE CONFIRMATION EVENT RECEIVED (Method 3) ===');
                    console.log('Data received:', data);

                    if (confirm(`Are you sure you want to delete "${data.name}"? This action cannot be undone.`)) {
                        @this.call('deleteMaterial', data.id);
                    }
                });
            });

            // Approach 4: Direct event listener on document
            document.addEventListener('livewire:load', () => {
                console.log('Document Livewire load - setting up confirm-delete listener (Method 4)');
                @this.on('confirm-delete', (data) => {
                    console.log('=== DELETE CONFIRMATION EVENT RECEIVED (Method 4) ===');
                    console.log('Data received:', data);

                    if (confirm(`Are you sure you want to delete "${data.name}"? This action cannot be undone.`)) {
                        @this.call('deleteMaterial', data.id);
                    }
                });
            });

            // Test if event listener is working
            console.log('Event listener setup complete. Testing...');
            setTimeout(() => {
                console.log('Testing event listener by dispatching test event...');
                @this.dispatch('confirm-delete', { id: 999, name: 'Test Material' });
            }, 2000);

            // Additional test - check if @this is available
            console.log('Checking @this availability:', @this);
            console.log('Checking @this.on method:', typeof @this.on);

            // Test direct event listener registration
            try {
                @this.on('test-event', (data) => {
                    console.log('Test event received:', data);
                });
                console.log('Test event listener registered successfully');

                // Dispatch test event
                setTimeout(() => {
                    @this.dispatch('test-event', { message: 'Test event working' });
                }, 3000);
            } catch (error) {
                console.error('Error registering test event listener:', error);
            }

            // Handle successful material creation
            @this.on('material-created', () => {
                console.log('Material created successfully, closing modal...');

                // Close the modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('createModal'));
                if (modal) {
                    modal.hide();
                } else {
                    const newModal = new bootstrap.Modal(document.getElementById('createModal'));
                    newModal.hide();
                }
            });
        });
    </script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            // ✅ Add Stock modal handler
            @this.on('showAddStockModal', () => {
                const modalEl = document.getElementById('addStockModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            });

            // ✅ Check Stock modal handler
            @this.on('showCheckModal', () => {
                const modalEl = document.getElementById('checkModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            });

            // ✅ Close modal handler
            @this.on('closeModal', () => {
                document.querySelectorAll('.modal.show').forEach(m => {
                    bootstrap.Modal.getInstance(m)?.hide();
                });
            });

            console.log("✅ Modal event listeners initialized");
        });
    </script>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('confirmDeletePrompt', (data) => {
                Swal.fire({
                    title: 'DELETE MATERIAL',
                    text: `Are you sure you want to delete "${data.name}"? This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log('Confirmed delete for ID:', data.id);
                        // ✅ Must send as an object
                        Livewire.dispatch('confirmDelete', { id: data.id });
                    }
                });
            });

            Livewire.on('alert', (data) => {
                Swal.fire({
                    icon: data.type,
                    title: data.title,
                    text: data.message,
                    confirmButtonColor: '#007aff'
                });
            });
        });
    </script>





    <style>
        /* Apple Design System for Raw Materials */
        .apple-raw-materials-container {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
            background: #f5f5f7;
            min-height: 100vh;
            padding: 2rem;
        }

        /* Header Section */
        .apple-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-page-title h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-page-subtitle {
            font-size: 1.1rem;
            color: #86868b;
            margin: 0;
        }

        .apple-page-stats {
            display: flex;
            gap: 1.5rem;
        }

        .apple-stat-card {
            background: linear-gradient(135deg, #007aff, #5856d6);
            color: white;
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            min-width: 140px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.25rem;
        }

        .apple-stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        /* Actions Section */
        .apple-actions-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-actions-content {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .apple-action-buttons {
            display: flex;
            gap: 1rem;
        }

        /* Materials Grid */
        .apple-materials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .apple-material-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
        }

        .apple-material-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .apple-material-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f2f2f7;
        }

        .apple-material-code-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1d1d1f;
            display: block;
        }

        .apple-material-category {
            font-size: 0.9rem;
            color: #86868b;
            margin-top: 0.25rem;
            display: block;
        }

        .apple-status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-status-in-stock {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .apple-status-out-of-stock {
            background: #ffebee;
            color: #d32f2f;
        }

        .apple-status-low-stock {
            background: #fff3e0;
            color: #f57c00;
        }

        .apple-material-content {
            margin-bottom: 1.5rem;
        }

        .apple-material-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 1rem;
        }

        .apple-material-stock {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .apple-stock-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
        }

        .apple-stock-label {
            font-size: 0.8rem;
            color: #86868b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 0.5rem;
        }

        .apple-stock-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1d1d1f;
        }

        .apple-material-meta {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 12px;
        }

        .apple-meta-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .apple-meta-label {
            font-size: 0.9rem;
            color: #86868b;
            font-weight: 500;
        }

        .apple-meta-value {
            font-size: 0.9rem;
            color: #1d1d1f;
            font-weight: 600;
        }

        .apple-material-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        /* Buttons */
        .apple-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            white-space: nowrap;
            flex: 1;
            justify-content: center;
        }

        .apple-btn-icon {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .apple-btn-primary {
            background: #007aff;
            color: white;
        }

        .apple-btn-primary:hover {
            background: #0056cc;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 122, 255, 0.3);
        }

        .apple-btn-info {
            background: #007aff;
            color: white;
        }

        .apple-btn-info:hover {
            background: #0056cc;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 122, 255, 0.3);
        }

        .apple-btn-success {
            background: #34c759;
            color: white;
        }

        .apple-btn-success:hover {
            background: #28a745;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 199, 89, 0.3);
        }

        .apple-btn-danger {
            background: #ff3b30;
            color: white;
        }

        .apple-btn-danger:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 59, 48, 0.3);
        }

        /* Empty State */
        .apple-empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-empty-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            color: #86868b;
        }

        .apple-empty-icon svg {
            width: 100%;
            height: 100%;
        }

        .apple-empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-empty-description {
            font-size: 1rem;
            color: #86868b;
            margin: 0;
        }

        /* Pagination */
        .apple-pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-raw-materials-container {
                padding: 1rem;
            }

            .apple-page-header {
                flex-direction: column;
                gap: 1.5rem;
            }

            .apple-page-stats {
                width: 100%;
                justify-content: space-between;
            }

            .apple-materials-grid {
                grid-template-columns: 1fr;
            }

            .apple-material-stock {
                grid-template-columns: 1fr;
            }

            .apple-material-actions {
                flex-direction: column;
            }
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .form-control {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e5e7;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0, 122, 255, 0.1);
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
        }

        .btn-primary {
            background: #007aff;
            border-color: #007aff;
        }

        .btn-primary:hover {
            background: #0056cc;
            border-color: #0056cc;
        }

        .btn-secondary {
            background: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background: #495057;
            border-color: #495057;
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0.9);
            }
        }

        .apple-card-hide {
            animation: fadeOut 0.4s ease forwards;
        }
    </style>
    <script>
        document.addEventListener('hide-card', e => {
            const id = e.detail.id;
            const card = document.querySelector(`[wire\\:key="material-${id}"]`);
            if (card) {
                card.classList.add('apple-card-hide');
                setTimeout(() => card.remove(), 400);
            }
        });
    </script>
    <script>
        document.addEventListener('livewire:navigated', initButtons);
        document.addEventListener('livewire:load', initButtons);
        document.addEventListener('livewire:update', initButtons);

        function initButtons() {
            // re-bind modal triggers or any JS logic here
            document.querySelectorAll('[data-modal-trigger]').forEach(btn => {
                btn.addEventListener('click', e => {
                    const target = btn.getAttribute('data-modal-trigger');
                    const modal = document.querySelector(target);
                    if (modal) modal.classList.remove('hidden');
                });
            });
        }
    </script>
    <script>
        document.addEventListener('livewire:initialized', initModals);
        document.addEventListener('livewire:navigated', initModals);
        document.addEventListener('livewire:update', initModals);

        function initModals() {
            // Ensure modals are reinitialized
            const checkModalEl = document.getElementById('checkModal');
            const addStockModalEl = document.getElementById('addStockModal');

            if (checkModalEl) {
                window.checkModal = bootstrap.Modal.getOrCreateInstance(checkModalEl);
            }

            if (addStockModalEl) {
                window.addStockModal = bootstrap.Modal.getOrCreateInstance(addStockModalEl);
            }

            // Bind Livewire events again (for first load)
            Livewire.on('showCheckModal', () => {
                if (window.checkModal) window.checkModal.show();
            });

            Livewire.on('showAddStockModal', () => {
                if (window.addStockModal) window.addStockModal.show();
            });

            Livewire.on('closeModal', () => {
                if (window.checkModal) window.checkModal.hide();
                if (window.addStockModal) window.addStockModal.hide();
            });

            console.log("✅ Modal system reinitialized after Livewire navigation/update");
        }
    </script>

</div>