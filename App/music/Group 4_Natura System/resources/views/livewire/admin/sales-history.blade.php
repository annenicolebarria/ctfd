<div>
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
</div>

<div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Sales History</h3>
                        <div class="card-tools">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input type="text" wire:model.live="search" class="form-control float-right"
                                    placeholder="Search by SOF number or customer name">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <select wire:model.live="selectedMonth" class="form-control">
                                    @foreach($months as $month)
                                        <option value="{{ $month['value'] }}">{{ $month['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select wire:model.live="selectedYear" class="form-control">
                                    @foreach($years as $year)
                                        <option value="{{ $year['value'] }}">{{ $year['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>₱{{ number_format($this->generateMonthlyReport()['totalSales'], 2) }}</h3>
                                        <p>Total Sales</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>{{ $this->generateMonthlyReport()['totalOrders'] }}</h3>
                                        <p>Total Orders</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>{{ $this->generateMonthlyReport()['totalProducts'] }}</h3>
                                        <p>Total Products Sold</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <input type="date" class="form-control" wire:model.live="startDate" placeholder="Start Date">
                            </div>
                            <div class="col-md-3">
                                <input type="date" class="form-control" wire:model.live="endDate" placeholder="End Date">
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-primary w-100" wire:click="downloadSalesByDateRange">
                                    <i class="fas fa-download"></i> Download by Date Range
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>SOF Number</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($salesHistories as $history)
                                        <tr>
                                            <td>{{ $history->sof_number }}</td>
                                            <td>{{ $history->user->name }}</td>
                                            <td>{{ $history->created_at->format('M d, Y H:i') }}</td>
                                            <td>₱{{ number_format($history->total_amount, 2) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $history->status === 'completed' ? 'success' : ($history->status === 'cancelled' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($history->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info" wire:click="viewSof({{ $history->id }})">
                                                    <i class="fas fa-eye"></i> View SOF
                                                </button>
                                                <button class="btn btn-sm btn-success" wire:click="downloadSof({{ $history->id }})">
                                                    <i class="fas fa-download"></i> Download PDF
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No sales records found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $salesHistories->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($viewSof && $selectedSof)
        <div class="modal fade show" style="display: block;" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sales Order Form #{{ $selectedSof->sof_number }}</h5>
                        <button type="button" class="close" wire:click="closeSof">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Customer Information</h6>
                                <p><strong>Name:</strong> {{ $selectedSof->user->name }}</p>
                                <p><strong>Email:</strong> {{ $selectedSof->user->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Order Information</h6>
                                <p><strong>Date:</strong> {{ $selectedSof->created_at->format('M d, Y H:i') }}</p>
                                <p><strong>Status:</strong> {{ ucfirst($selectedSof->status) }}</p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($selectedSof->salesOrderForms as $sof)
                                        <tr>
                                            <td>{{ $sof->product->product_name }}</td>
                                            <td>{{ $sof->quantity }}</td>
                                            <td>₱{{ number_format($sof->unit_price, 2) }}</td>
                                            <td>₱{{ number_format($sof->total_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right">Total Amount:</th>
                                        <th>₱{{ number_format($selectedSof->total_amount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if($selectedSof->notes)
                            <div class="mt-3">
                                <h6>Notes:</h6>
                                <p>{{ $selectedSof->notes }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeSof">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
