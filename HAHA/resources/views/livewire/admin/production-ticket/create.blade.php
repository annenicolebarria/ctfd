@php
    $isEdit = request()->route('jobOrder') !== null;
@endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Create Production Ticket (Acrylic Section)</h4>
                </div>
                <div class="card-body">
                    <form wire:submit="{{ $isEdit ? 'updateJobOrder' : 'createJobOrder' }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="product">Product</label>
                                    <select class="form-control" wire:model="product" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $prod)
                                            <option value="{{ $prod->product_name }}">{{ $prod->product_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('product') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="shade">Shade</label>
                                    <select class="form-control" wire:model="shade" required>
                                        <option value="">Select Shade</option>
                                        <option value="A1">A1</option>
                                        <option value="A2">A2</option>
                                        <option value="A3">A3</option>
                                        <option value="A3.5">A3.5</option>
                                        <option value="A4">A4</option>
                                        <option value="B1">B1</option>
                                        <option value="B2">B2</option>
                                        <option value="B3">B3</option>
                                        <option value="B4">B4</option>
                                        <option value="C1">C1</option>
                                        <option value="C2">C2</option>
                                        <option value="C3">C3</option>
                                        <option value="C4">C4</option>
                                        <option value="D2">D2</option>
                                        <option value="D3">D3</option>
                                        <option value="D4">D4</option>
                                        <option value="BL1">BL1</option>
                                        <option value="BL2">BL2</option>
                                        <option value="BL3">BL3</option>
                                        <option value="BL4">BL4</option>
                                    </select>
                                    @error('shade') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="issued_by">Issued By</label>
                                    <input type="text" class="form-control" wire:model="issued_by" required>
                                    @error('issued_by') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="date_issued">Date Issued</label>
                                    <input type="date" class="form-control" wire:model="date_issued" required>
                                    @error('date_issued') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="dentin_cn">Dentin CN (Base Material / Inner Layer)</label>
                                    <select class="form-control" wire:model="dentin_cn" required>
                                        <option value="">Select Dentin CN</option>
                                        <option value="A1 Dentin">A1 Dentin</option>
                                        <option value="A2 Dentin">A2 Dentin</option>
                                        <option value="A3 Dentin">A3 Dentin</option>
                                        <option value="B1 Dentin">B1 Dentin</option>
                                        <option value="B2 Dentin">B2 Dentin</option>
                                        <option value="C1 Dentin">C1 Dentin</option>
                                        <option value="D2 Dentin">D2 Dentin</option>
                                    </select>
                                    @error('dentin_cn') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="hals_cn">Hals CN (Neck / Cervical Portion)</label>
                                    <select class="form-control" wire:model="hals_cn" required>
                                        <option value="">Select Hals CN</option>
                                        <option value="Light Neck">Light Neck (transparent cervix)</option>
                                        <option value="Medium Neck">Medium Neck</option>
                                        <option value="Dark Neck">Dark Neck (high opacity cervix)</option>
                                    </select>
                                    @error('hals_cn') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="schn_cn">Schn CN (Incisal / Schneide / Cutting Edge)</label>
                                    <select class="form-control" wire:model="schn_cn" required>
                                        <option value="">Select Schn CN</option>
                                        <option value="Transparent Incisal">Transparent Incisal</option>
                                        <option value="Blue-Gray Incisal">Blue-Gray Incisal</option>
                                        <option value="Amber Incisal">Amber Incisal</option>
                                        <option value="Clear Incisal">Clear Incisal</option>
                                    </select>
                                    @error('schn_cn') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="annealing_date">Annealing Date</label>
                                    <input type="date" class="form-control" wire:model="annealing_date" required>
                                    @error('annealing_date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="annealing_time">Annealing Time</label>
                                    <input type="time" class="form-control" wire:model="annealing_time" required>
                                    @error('annealing_time') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="po_box_no">PO Box No</label>
                                    <select class="form-control" wire:model="po_box_no" required>
                                        <option value="">Select PO Box No</option>
                                        <option value="PO-001">PO-001</option>
                                        <option value="PO-002">PO-002</option>
                                        <option value="PO-003">PO-003</option>
                                        <option value="PO-004">PO-004</option>
                                        <option value="PO-005">PO-005</option>
                                        <option value="PO-006">PO-006</option>
                                        <option value="PO-007">PO-007</option>
                                        <option value="PO-008">PO-008</option>
                                        <option value="PO-009">PO-009</option>
                                        <option value="PO-010">PO-010</option>
                                        <option value="PO-011">PO-011</option>
                                        <option value="PO-012">PO-012</option>
                                        <option value="PO-013">PO-013</option>
                                        <option value="PO-014">PO-014</option>
                                        <option value="PO-015">PO-015</option>
                                        <option value="PO-016">PO-016</option>
                                        <option value="PO-017">PO-017</option>
                                        <option value="PO-018">PO-018</option>
                                        <option value="PO-019">PO-019</option>
                                        <option value="PO-020">PO-020</option>
                                    </select>
                                    @error('po_box_no') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="sw_on">SW ON</label>
                                    <select class="form-control" wire:model="sw_on" required>
                                        <option value="">Select SW ON</option>
                                        <option value="SW-001">SW-001</option>
                                        <option value="SW-002">SW-002</option>
                                        <option value="SW-003">SW-003</option>
                                        <option value="SW-004">SW-004</option>
                                        <option value="SW-005">SW-005</option>
                                        <option value="SW-006">SW-006</option>
                                        <option value="SW-007">SW-007</option>
                                        <option value="SW-008">SW-008</option>
                                        <option value="SW-009">SW-009</option>
                                        <option value="SW-010">SW-010</option>
                                        <option value="SW-011">SW-011</option>
                                        <option value="SW-012">SW-012</option>
                                        <option value="SW-013">SW-013</option>
                                        <option value="SW-014">SW-014</option>
                                        <option value="SW-015">SW-015</option>
                                        <option value="SW-016">SW-016</option>
                                        <option value="SW-017">SW-017</option>
                                        <option value="SW-018">SW-018</option>
                                        <option value="SW-019">SW-019</option>
                                        <option value="SW-020">SW-020</option>
                                    </select>
                                    @error('sw_on') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="remarks">Remarks</label>
                            <textarea class="form-control" wire:model="remarks" rows="3"></textarea>
                            @error('remarks') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Order Details</label>
                            <button type="button" class="btn btn-sm btn-primary mb-2" wire:click="addOrderDetail">
                                <i class="fas fa-plus"></i> Add Item
                            </button>

                            @foreach($orderDetails as $index => $detail)
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control"
                                            wire:model="orderDetails.{{ $index }}.product" placeholder="Product">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" class="form-control"
                                            wire:model="orderDetails.{{ $index }}.quantity" placeholder="Qty">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" class="form-control"
                                            wire:model="orderDetails.{{ $index }}.description" placeholder="Description">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-sm btn-danger"
                                            wire:click="removeOrderDetail({{ $index }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                {{ $isEdit ? 'Update' : 'Create' }} Production Ticket
                            </button>
                            <a href="{{ route('admin.job-orders') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', function () {
            Livewire.on('alert', (e) => {
                const { title, message, type } = e;
                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    showCloseButton: true,
                    showCancelButton: true,
                    cancelButtonText: 'Okay',
                    showConfirmButton: false
                });
            });
        });
    </script>
</div>