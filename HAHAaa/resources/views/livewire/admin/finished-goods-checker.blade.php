<div class="p-4">
    <h2 class="text-primary mb-3">
        <i class="fa-solid fa-boxes-packing"></i> Finished Goods Checker
    </h2>
    <p class="text-muted">Verify available stocks and generate packing lists for delivery.</p>

    <div class="card mt-4 shadow-sm">
        <div class="card-header" style="background-color:#f8f9fa;border-bottom:1px solid #ddd;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="m-0 text-dark">
                    {{ $showHistory ? 'Packing List History' : 'Pending Orders for Checking' }}
                </h5>
                <div class="d-flex gap-2">
                    @if($showHistory)
                        <button wire:click="backToPending" class="btn btn-secondary btn-sm text-white">
                            <i class="fa-solid fa-arrow-left"></i> Back
                        </button>
                        <button wire:click="exportSelected" class="btn btn-danger btn-sm text-white"
                            @if(count($selectedOrders) === 0) disabled @endif>
                            <i class="fa-solid fa-file-pdf"></i> Export Selected
                        </button>

                    @else
                        <button wire:click="openHistory" class="btn btn-primary btn-sm text-white">
                            <i class="fa-solid fa-clock-rotate-left"></i> History
                        </button>
                    @endif
                </div>
            </div>

            {{-- 🔍 FILTER BAR (Date + Search only) --}}
            <div class="row mt-3 g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1">Date From</label>
                    <input type="date" wire:model.live="dateFrom" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1">Date To</label>
                    <input type="date" wire:model.live="dateTo" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1">Search</label>
                    <input type="text" wire:model.live="search" class="form-control form-control-sm"
                        placeholder="Search orders...">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        @if($showHistory)
                            <th style="width:40px;">
                                <input type="checkbox" wire:model="selectAll" wire:click="toggleSelectAll"
                                    title="Select All">
                            </th>
                        @else
                            <th style="width:120px;">Action</th>
                        @endif
                        <th>Order Code</th>
                        <th>Product</th>
                        <th>Stock</th>
                        <th>Ordered Qty</th>
                        <th>Status</th>
                        @if($showHistory)
                            <th>Generated At</th>
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $stock = $order->product->product_stock ?? 0;
                            $available = $stock >= $order->order_quantity;
                        @endphp
                        <tr>
                            @if($showHistory)
                                <td>
                                    <input type="checkbox" wire:model.live="selectedOrders" value="{{ $order->id }}">
                                </td>
                            @else
                                <td>
                                    <button wire:click="verifyOrder({{ $order->id }})" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-check-circle"></i> Verify
                                    </button>
                                </td>
                            @endif


                            <td><strong>{{ $order->transaction_code }}</strong></td>
                            <td>{{ $order->product->product_name ?? 'N/A' }}</td>
                            <td>
                                <span class="{{ $available ? 'text-success' : 'text-danger' }}">{{ $stock }}</span>
                            </td>
                            <td>{{ $order->order_quantity }}</td>
                            <td>
                                <span class="badge {{ $available ? 'bg-success' : 'bg-danger' }}">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                            @if($showHistory)
                                <td>{{ $order->updated_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <button wire:click="exportSinglePdf({{ $order->id }})"
                                        class="btn btn-sm btn-primary text-white">
                                        <i class="fa-solid fa-file-pdf"></i> Export
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $showHistory ? 9 : 6 }}" class="text-center text-muted py-3">
                                {{ $showHistory ? 'No history records found.' : 'No orders pending for verification.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.addEventListener('showCheckingAlert', () => {
        Swal.fire({
            title: 'PLEASE WAIT...',
            text: 'CHECKING THE STOCK ITEMS',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: () => Swal.showLoading()
        });

        setTimeout(() => {
            Swal.fire({
                title: 'PRODUCT IS READY!',
                text: 'Generate packing list now?',
                icon: 'success',
                confirmButtonText: 'Generate Packing List',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('generatePackingList');
                }
            });
        }, 4200);
    });
</script>