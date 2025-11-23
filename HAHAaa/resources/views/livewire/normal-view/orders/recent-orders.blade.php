<div>
    <div class="container">
        <h1 class="mt-3">Recent Orders</h1>
        <hr>

        <table class="table table-bordered mt-5">
            <thead class="bg-dark text-white">
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                @php
                @php
                    switch ($order->order_status) {
                        case 'Pending':
                            $displayStatus = 'Pending';
                            $badgeClass = 'badge-warning';
                            break;
                        case 'Processing Order':
                        case 'Ready for Packaging':
                        case 'Paid Order':
                            $displayStatus = 'Preparing';
                            $badgeClass = 'badge-info';
                            break;
                        case 'To Deliver':
                        case 'Shipped Out':
                            $displayStatus = 'Out for Delivery';
                            $badgeClass = 'badge-primary';
                            break;
                        case 'Delivered':
                            $displayStatus = 'Delivered';
                            $badgeClass = 'badge-success';
                            break;
                        default:
                            $displayStatus = ucfirst($order->order_status);
                            $badgeClass = 'badge-secondary';
                            break;
                    }
                @endphp


                <tr>
                    <td class="text-capitalize">{{ $order->product->product_name }}</td>
                    <td>&#8369;{{ number_format($order->product->product_price, 2, '.', ',') }}</td>
                    <td>{{ number_format($order->order_quantity) }}</td>
                    <td>&#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}</td>
                    <td>
                        <span class="badge {{ $badgeClass }}">{{ strtoupper($displayStatus) }}</span>
                    </td>
                    <td>{{ date_format($order->created_at, 'F j, Y g:i A') }}</td>
                    <td>
                        @if ($order->order_status === 'Pending')
                            <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#cancel"
                                wire:click="toCancel({{ $order->id }})">
                                <i class="fa-solid fa-xmark"></i> Cancel Order
                            </a>
                        @else
                            @if (!$order->return_status)
                                <button class="btn btn-warning" wire:click="requestReturn({{ $order->id }})">
                                    <i class="fa-solid fa-rotate-left"></i> Request Return
                                </button>
                            @else
                                <span class="badge badge-info">
                                    Return {{ ucfirst($order->return_status) }}
                                </span>
                            @endif
                            <a href="#" class="btn btn-info">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fa-regular fa-xmark-to-slot mb-3" style="font-size: 50px;"></i>
                        <h5>No orders yet. <a href="/products">Click here to order</a></h5>
                    </td>
                </tr>
                @endforelse
            </tbody>

            <tfoot class="bg-dark text-white">
                <tr>
                    <td colspan="3">
                        <h5>Grand Total:</h5>
                    </td>
                    <td>
                        &#8369;{{ number_format($grandTotal, 2, '.', ',') }}
                    </td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Return Request Modal -->
    <div class="modal fade" id="returnModal" tabindex="-1" role="dialog" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Return/Refund</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submitReturnRequest">
                        <div class="form-group">
                            <label for="returnReason">Reason for Return</label>
                            <textarea class="form-control" id="returnReason" wire:model="returnReason" rows="4"
                                required></textarea>
                            @error('returnReason')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('showReturnModal', () => {
                    $('#returnModal').modal('show');
                });

                Livewire.on('hideReturnModal', () => {
                    $('#returnModal').modal('hide');
                });
            });
        </script>
    @endpush
</div>