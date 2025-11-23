<div>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Production Progress Tracker</h4>
            <div>
                <button class="btn btn-success me-2" wire:click="showCreateTicketModal">Create Ticket</button>
                <input type="search" class="form-control w-25 d-inline-block" style="width: 250px;"
                    placeholder="Search product..." wire:model.live.debounce.300ms="search">
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Product</th>
                        <th>Shade</th>
                        <th>Mould No</th>
                        <th>Order Qty</th>
                        <th>Issued By</th>
                        <th>Date Issued</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->product->product_name }}</td>
                            <td>{{ $ticket->shade }}</td>
                            <td>{{ $ticket->mould_no }}</td>
                            <td>{{ $ticket->order_qty }}</td>
                            <td>{{ $ticket->issued_by }}</td>
                            <td>{{ $ticket->date_issued }}</td>
                            <td>
                                <div class="progress">
                                    @php
                                        $totalSteps = 6; // Modulation, Sorting, Grinding, 1st QC, Setting, Final QC
                                        $completed = $ticket->steps->count();
                                        $percent = $totalSteps ? round(($completed / $totalSteps) * 100) : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percent }}%">
                                        {{ $percent }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" wire:click="showTicket({{ $ticket->id }})">View</button>
                                <button class="btn btn-primary btn-sm" wire:click="showStepModal({{ $ticket->id }})">Add
                                    Step</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $tickets->links() }}
        </div>
    </div>

    <!-- Ticket Modal -->
    @if ($showTicketModal && $selectedTicket)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Production Ticket Details</h5>
                        <button type="button" class="btn-close" wire:click="closeTicketModal"></button>
                    </div>
                    <div class="modal-body">
                        <h6>Product: {{ $selectedTicket->product->product_name }}</h6>
                        <p><strong>Shade:</strong> {{ $selectedTicket->shade }} | <strong>Mould No:</strong>
                            {{ $selectedTicket->mould_no }} | <strong>Order Qty:</strong> {{ $selectedTicket->order_qty }}
                        </p>
                        <p><strong>Issued By:</strong> {{ $selectedTicket->issued_by }} | <strong>Date Issued:</strong>
                            {{ $selectedTicket->date_issued }}</p>
                        <p><strong>Remarks:</strong> {{ $selectedTicket->remarks }}</p>
                        <hr>
                        <h6>Production Steps</h6>
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Step</th>
                                    <th>Good</th>
                                    <th>Reject</th>
                                    <th>Operator</th>
                                    <th>Date</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selectedTicket->steps as $step)
                                    <tr>
                                        <td>{{ $step->operation }}</td>
                                        <td>{{ $step->good_pieces }}</td>
                                        <td>{{ $step->reject_pieces }}</td>
                                        <td>{{ $step->operator_name }}</td>
                                        <td>{{ $step->date }}</td>
                                        <td>{{ $step->remarks }}</td>
                                    </tr>
                                @endforeach
                                @if ($selectedTicket->steps->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">No steps recorded yet.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <hr>
                        <h6>Summary</h6>
                        <form wire:submit.prevent="saveTicketSummary({{ $selectedTicket->id }})">
                            <div class="row mb-2">
                                <div class="col">
                                    <label>Total Rejects</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.total_rejects">
                                </div>
                                <div class="col">
                                    <label>Teeth to Stockroom</label>
                                    <input type="number" class="form-control"
                                        wire:model.live="ticketData.teeth_to_stockroom">
                                </div>
                                <div class="col">
                                    <label>Short</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.short">
                                </div>
                                <div class="col">
                                    <label>Excess</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.excess">
                                </div>
                                <div class="col">
                                    <label>Taken</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.taken">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">Save Summary</button>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="closeTicketModal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Step Modal -->
    @if ($showStepModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Production Step</h5>
                        <button type="button" class="btn-close" wire:click="closeStepModal"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="saveStep">
                            <div class="mb-2">
                                <label>Operation</label>
                                <select class="form-select" wire:model.live="stepData.operation" required>
                                    <option value="">Select Operation</option>
                                    @foreach($operations as $operation)
                                        <option value="{{ $operation }}">{{ $operation }}</option>
                                    @endforeach
                                </select>
                                @error('stepData.operation') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-2">
                                <label>Good Pieces</label>
                                <input type="number" class="form-control" wire:model.live="stepData.good_pieces">
                            </div>
                            <div class="mb-2">
                                <label>Reject Pieces</label>
                                <input type="number" class="form-control" wire:model.live="stepData.reject_pieces">
                            </div>
                            <div class="mb-2">
                                <label>Operator Name</label>
                                <input type="text" class="form-control" wire:model.live="stepData.operator_name">
                            </div>
                            <div class="mb-2">
                                <label>Date</label>
                                <input type="date" class="form-control" wire:model.live="stepData.date">
                            </div>
                            <div class="mb-2">
                                <label>Remarks</label>
                                <textarea class="form-control" wire:model.live="stepData.remarks"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Save Step</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Create Ticket Modal -->
    @if ($showCreateTicketModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Production Ticket</h5>
                        <button type="button" class="btn-close" wire:click="closeCreateTicketModal"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="saveTicket">
                            <div class="row mb-2">
                                <div class="col">
                                    <label>Product</label>
                                    <select class="form-select" wire:model.live="ticketData.product_id" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('ticketData.product_id') <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label>Shade</label>
                                    <input type="text" class="form-control" wire:model.live="ticketData.shade">
                                </div>
                                <div class="col">
                                    <label>Mould No</label>
                                    <input type="text" class="form-control" wire:model.live="ticketData.mould_no">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col">
                                    <label>Order Qty</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.order_qty">
                                </div>
                                <div class="col">
                                    <label>Issued By</label>
                                    <input type="text" class="form-control" wire:model.live="ticketData.issued_by">
                                </div>
                                <div class="col">
                                    <label>Date Issued</label>
                                    <input type="date" class="form-control" wire:model.live="ticketData.date_issued">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label>Remarks</label>
                                <textarea class="form-control" wire:model.live="ticketData.remarks"></textarea>
                            </div>
                            <hr>
                            <h6>Summary</h6>
                            <div class="row mb-2">
                                <div class="col">
                                    <label>Total Rejects</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.total_rejects">
                                </div>
                                <div class="col">
                                    <label>Teeth to Stockroom</label>
                                    <input type="number" class="form-control"
                                        wire:model.live="ticketData.teeth_to_stockroom">
                                </div>
                                <div class="col">
                                    <label>Short</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.short">
                                </div>
                                <div class="col">
                                    <label>Excess</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.excess">
                                </div>
                                <div class="col">
                                    <label>Taken</label>
                                    <input type="number" class="form-control" wire:model.live="ticketData.taken">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">Save Ticket</button>
                            <button type="button" class="btn btn-secondary ms-2"
                                wire:click="closeCreateTicketModal">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <script>
        document.addEventListener('livewire:init', () => {
            console.log('🟢 SweetAlert listener loaded');

            Livewire.on('ticket-created', () => {
                console.log('✅ Livewire ticket-created event received');

                Swal.fire({
                    title: '✅ Success!',
                    text: 'Production Ticket created and Job Order added automatically!',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });

                setTimeout(() => {
                    window.location.href = "/admin/job-orders";
                }, 2000);
            });
        });
    </script>
</div>