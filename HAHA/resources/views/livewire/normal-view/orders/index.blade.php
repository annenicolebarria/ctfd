@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div>
    @include('livewire.normal-view.orders.order-received')
    <div class="container">
        <div class="accordion" id="accordionExample">
            <div class="card-header" id="headingOne">
                <h2 class="mb-0">
                    <button class="btn btn-link btn-block text-left text-center text-white" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i
                            class="far {{ auth()->user()->user_location ? 'fa-check text-success' : 'fa-circle-exclamation text-danger' }}"></i>
                        Show delivery address
                    </button>
                </h2>
            </div>

            <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">

                <div class="d-flex justify-content-center">
                    <div class="alert mt-2 col-md-8 text-primary" role="alert" style="background: #74bef7a1">
                        <a wire:navigate href="/profile" class="float-end text-primary"
                            style="text-decoration: none;"><i class="far fa-pen"></i>
                            Edit</a>
                        <div class="d-flex align-items-center">
                            <img src="images/natura_logo.png" alt="Info Logo" class="me-2" style="width: 120px;">
                            <div>
                                <h4 class="alert-heading"><strong>Your delivery address</strong></h4>
                                <p class="{{ auth()->user()->user_location ? 'text-primary' : 'text-danger' }}"><i {{
                                        auth()->user()->user_location ? 'hidden' : '' }}
                                        class="far fa-circle-exclamation mr-2"></i>{{ auth()->user()->user_location ??
                                    'Set up your delivery address to make sure your order will arrive at your address
                                    location.' }}
                                </p>
                                <hr>
                                <p class="mb-0"><strong>Phone number:</strong> {{ auth()->user()->phone_number }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="mt-4"><i class="fa-light fa-bag-shopping"></i> My Orders</h3>
        <hr>
        
        <div class="col-md-12 p-0">

            <div class="card card-primary card-outline card-outline-tabs" style="height: 100%">
                <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs" id="schedulesTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="pill" href="#pending" role="tab"
                                aria-controls="custom-tabs-four-home" aria-selected="true" style="color: #000 !important;">PENDING
                                ORDERS</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#recent" role="tab"
                                aria-controls="custom-tabs-four-profile" aria-selected="false" style="color: #000 !important;">RECENT ORDERS</a>
                      <li class="nav-item">
  <a class="nav-link" data-bs-toggle="pill" href="#refund" role="tab"
     aria-controls="custom-tabs-four-refund" aria-selected="false"
     style="color: #000 !important;">REFUND UPDATE</a>
</li>


                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#cancelled" role="tab"
                                aria-controls="custom-tabs-four-cancelled" aria-selected="false" style="color: #000 !important;">CANCELLED ORDERS</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body px-0">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="pending" role="tabpanel"
                            aria-labelledby="custom-tabs-four-home-tab">
                            
                            
                            @foreach ($pendings as $order)
                            <div class="col-md-12 p-0">
                                <div class="d-flex justify-content-center">
                                    <div class="col-6">
                                        <span class="info-box-image">

                                            @if (Storage::exists($order->product->product_image))
                                            <img style="width: 90px; height: 80px; border-radius: 5px;"
                                                src="{{ Storage::url($order->product->product_image) }}"
                                                alt="{{ $order->product->product_name }}">
                                            @else
                                            <img style="width: 90px; height: 80px; border-radius: 5px;"
                                                src="{{ $order->product->product_image }}"
                                                alt="{{ $order->product->product_name }}">
                                            @endif
                                        </span>
                                    </div>
                                    <span class="col-6 text-end">
    @if ($order->order_status === 'Pending')
        <button type="button" class="btn btn-danger" onclick="confirmCancelOrder({{ $order->id }})">
            <i class="fa-solid fa-times"></i>
            Cancel Order
        </button>
        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
            <i class="fa-solid fa-eye"></i> View Details
        </a>

    @elseif ($order->order_status === 'Processing Order')
        <button type="button" class="btn btn-danger" onclick="confirmCancelOrder({{ $order->id }})">
            <i class="fa-solid fa-times"></i>
            Cancel Order
        </button>
        <a href="#" class="btn btn-success ms-2">
            <i class="fa-sharp fa-solid fa-cart-circle-arrow-up"></i>
            Preparing
        </a>
        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
            <i class="fa-solid fa-eye"></i> View Details
        </a>

    @elseif ($order->order_status === 'Ready for Packaging')
        <button type="button" class="btn btn-success">
            <i class="fa-solid fa-box"></i>
            Ready for Packaging
        </button>
        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
            <i class="fa-solid fa-eye"></i> View Details
        </a>

    @elseif ($order->order_status === 'To Deliver')
        <button type="button" class="btn btn-danger" onclick="confirmCancelOrder({{ $order->id }})">
            <i class="fa-solid fa-times"></i>
            Cancel Order
        </button>
        <a href="#" class="btn btn-primary ms-2">
            <i class="fa-solid fa-car-side"></i>
            Out for Delivery
        </a>
        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
            <i class="fa-solid fa-eye"></i> View Details
        </a>

    @elseif ($order->order_status === 'Delivered')
        <a href="#" class="btn btn-warning" data-bs-toggle="modal"
            data-bs-target="#order-received" wire:click="toReceived({{ $order->id }})">
            <i class="fa-solid fa-hand-holding-box"></i>
            Order Received
        </a>
        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
            <i class="fa-solid fa-eye"></i> View Details
        </a>

  @elseif ($order->order_status === 'Paid')
{{-- Do not show Paid here; it belongs to Recent Orders --}}
@else
<a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
    <i class="fa-solid fa-eye"></i> View Details
</a>
@endif

</span>

                                </div>
                                <div class="d-flex flex-column m-3">

                                    <strong class="info-box-text text-capitalize text-truncate">{{ $order->product->product_name
                                    }}</strong>
                                <span class="info-box-text">&#8369;{{
                                    number_format($order->product->product_price, 2, '.', ',') }}
                                    @if($order->product->product_old_price !== null)
                                        <span class="text-muted text-decoration-line-through">( &#8369;{{
                                        number_format($order->product->product_old_price, 2, '.', ',') }})</span><span
                                        class="flag-discount"> {{ $order->product->discount }}</span>
                                    @endif
                                </span>
                                <span class="info-box-text">x{{ number_format($order->order_quantity)
                                    }}PC(s)</span>
                                <span class="info-box-text">{{ date_format($order->created_at, 'F j, Y g:i A')
                                    }}</span>
                                @if ($order->order_status === 'Paid')
                                <span class="info-box-text badge badge-success align-self-start"><i
                                        class="fa fa-solid fa-check"></i> PAID</span>
                                @php
                                    $sof = \App\Models\SalesHistory::where('order_id', $order->id)->first();
                                @endphp
                                @if($sof)
                                <a href="{{ route('user.orders.sof-pdf', $order->id) }}" class="btn btn-success btn-sm mt-2" target="_blank">
                                    <i class="fas fa-download"></i> Download SOF
                                </a>
                                @endif
                             @elseif ($order->order_status === 'Processing Order')
    <span class="info-box-text badge badge-success align-self-start">PREPARING</span>

@elseif ($order->order_status === 'To Deliver')
    <span class="info-box-text badge badge-primary align-self-start">OUT FOR DELIVERY</span>

{{-- 🆕 Add this --}}
@elseif ($order->order_status === 'Shipped Out')
    <span class="info-box-text badge badge-primary align-self-start">OUT FOR DELIVERY</span>

@elseif ($order->order_status === 'Delivered')
    <span class="info-box-text badge badge-info align-self-start">DELIVERED</span>

@elseif ($order->order_status === 'Complete')
    <span class="info-box-text badge badge-primary align-self-start">COMPLETE</span>
@else
    <span class="info-box-text badge badge-warning align-self-start">PENDING</span>
@endif

                                <span class="info-box-text"><strong>{{ $order->transaction_code
                                        }}</strong></span>
                                <!-- Debug: Show order status -->
                                <small class="text-muted d-block">Debug Status: {{ $order->order_status }}</small>
                                <span class="info-box-number">Total:
                                    &#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}
                                    @if($order->product->product_old_price !== null)
                                    <span class="text-muted">(save &#8369;{{ number_format(($order->order_quantity *
                                        $order->product->product_old_price) - ($order->order_quantity *
                                        $order->product->product_price), 2, '.', ',') }})</span>
                                    @endif
                                </span>
                                </div>
                            </div>
                            @endforeach
                            @if ($pendings->count() === 0)
                            <span class="text-center">
                                <h5><i class="fa-regular fa-xmark-to-slot" style="font-size: 50px;"></i><br>
                                    No orders yet. <a wire:navigate href="/products">Click
                                        here to order</a></h5>
                            </span>
                            @endif
                            <div class="card shadow">
                                <div class="card-body">
                                    <h2>
                                        @if ($grandTotalPending > 0)
                                        <span class="ml-3">
                                            <strong>Grand Total:
                                                &#8369;{{ number_format($grandTotalPending, 2, '.', ',') }}</strong>
                                        </span>
                                        @endif
                                    </h2>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="recent" role="tabpanel"
                            aria-labelledby="custom-tabs-four-home-tab">
                            @foreach ($recents as $order)
                            <div class="col-md-12 p-0">
                                <div class="d-flex justify-content-center">
                                    <div class="col-6">
                                        <span class="info-box-image">
                                            @if (Storage::exists($order->product->product_image))
                                            <img style="width: 90px; height: 80px; border-radius: 5px;"
                                                src="{{ Storage::url($order->product->product_image) }}"
                                                alt="{{ $order->product->product_name }}">
                                            @else
                                            <img style="width: 90px; height: 80px; border-radius: 5px;"
                                                src="{{ $order->product->product_image }}"
                                                alt="{{ $order->product->product_name }}">
                                            @endif
                                        </span>
                                    </div>
                                    <span class="col-6 text-end">
                                        @if ($order->order_status === 'Pending')
                                        <button type="button" class="btn btn-danger" onclick="confirmCancelOrder({{ $order->id }})">
                                            <i class="fa-solid fa-times"></i>
                                            Cancel Order
                                        </button>
                                        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                        @elseif ($order->order_status === 'Complete')
                                        @if (!$order->return_status)
                                            <a href="{{ route('orders.return-request', $order->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fa-solid fa-rotate-left"></i> Return and Request
                                            </a>
                                        @else
                                            <span class="badge badge-info">
                                                Return {{ ucfirst($order->return_status) }}
                                            </span>
                                        @endif
                                        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                        @elseif ($order->order_status === 'Paid')
                                        @if (!$order->return_status)
                                            <a href="{{ route('orders.return-request', $order->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fa-solid fa-rotate-left"></i> Request Return
                                            </a>
                                        @else
                                            <span class="badge badge-info">
                                                Return {{ ucfirst($order->return_status) }}
                                            </span>
                                        @endif
                                        <a href="#" class="btn btn-outline-success">
                                            <i class="fa-solid fa-check"></i>
                                            Paid
                                        </a>
                                        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                        @else
                                        <a href="#" class="btn btn-outline-success">
                                            <i class="fa-solid fa-check"></i>
                                            Paid
                                        </a>
                                        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                        @endif
                                    </span>
                                </div>

                                <div class="d-flex flex-column m-3">

                                    <span class="info-box-text text-capitalize text-truncate"><strong>{{
                                        $order->product->product_name }}</strong></span>
                                <span class="info-box-text">&#8369;{{
                                    number_format($order->product->product_price, 2, '.', ',') }}
                                @if($order->product->product_old_price !== null)
                                    <span class="text-muted text-decoration-line-through">( &#8369;{{
                                    number_format($order->product->product_old_price, 2, '.', ',') }})</span><span
                                    class="flag-discount"> {{ $order->product->discount }}</span>
                                @endif
                                </span>
                                <span class="info-box-text">x{{ number_format($order->order_quantity)
                                    }}PC(s)</span>
                                <span class="info-box-text">{{ date_format($order->created_at, 'F j, Y g:i A')
                                    }}</span>
                                @if ($order->order_status === 'Paid')
                                <span class="info-box-text badge badge-success align-self-start"><i
                                        class="fa fa-solid fa-check"></i> PAID</span>
                                @php
                                    $sof = \App\Models\SalesHistory::where('order_id', $order->id)->first();
                                @endphp
                                @if($sof)
                                <a href="{{ route('user.orders.sof-pdf', $order->id) }}" class="btn btn-success btn-sm mt-2" target="_blank">
                                    <i class="fas fa-download"></i> Download SOF
                                </a>
                                @endif
                                @elseif ($order->order_status === 'Processing Order')
                                <span
                                    class="info-box-text badge badge-success align-self-start">PREPARING</span>
                                @elseif ($order->order_status === 'To Deliver')
                                <span class="info-box-text badge badge-primary align-self-start">OUT
                                    FOR
                                    DELIVERY</span>
                                @elseif ($order->order_status === 'Delivered')
                                <span class="info-box-text badge badge-info align-self-start">DELIVERED</span>
                                @elseif ($order->order_status === 'Complete')
                                <span class="info-box-text badge badge-primary align-self-start">COMPLETE</span>
                                @else
                                <span class="info-box-text badge badge-warning align-self-start">RETURN
                                    AND REQUEST</span>
                                @endif
                                <span class="info-box-text"><strong>{{ $order->transaction_code
                                        }}</strong></span>
                                <!-- Debug: Show order status -->
                                <small class="text-muted d-block">Debug Status: {{ $order->order_status }}</small>
                                <span class="info-box-number">Total:
                                    &#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}
                                    @if($order->product->product_old_price !== null)
                                    <span class="text-muted">(save &#8369;{{ number_format(($order->order_quantity *
                                        $order->product->product_old_price) - ($order->order_quantity *
                                        $order->product->product_price), 2, '.', ',') }})</span>
                                    @endif
                                </span>
                                </div>
                            </div>
                            @endforeach
                            @if ($recents->count() === 0)
                            <span class="text-center">
                                <h5><i class="fa-regular fa-xmark-to-slot" style="font-size: 50px;"></i><br>
                                    No recent order yet. <a wire:navigate href="/products">Click
                                        here to order</a></h5>
                            </span>
                            @endif
                            <div class="card shadow">
                                <div class="card-body">
                                    <h2>
                                        @if ($grandTotalRecent > 0)
                                        <span class="ml-3">
                                            <strong>Grand Total:
                                                &#8369;{{ number_format($grandTotalRecent, 2, '.', ',') }}</strong>
                                        </span>
                                        @endif
                                    </h2>
                                </div>
                            </div>
                            <!-- Return Request Modal -->
                            <div class="modal fade @if($showReturnModal) show d-block @endif" id="returnModal" tabindex="-1" role="dialog" @if($showReturnModal) style="display:block; background:rgba(0,0,0,0.5);" @endif wire:ignore.self>
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Request Return/Refund</h5>
                                            <button type="button" class="close" wire:click="$set('showReturnModal', false)">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form wire:submit.prevent="submitReturnRequest">
                                                <div class="form-group">
                                                    <label for="returnReason">Reason for Return</label>
                                                    <textarea class="form-control" id="returnReason" wire:model="returnReason" rows="4" required></textarea>
                                                    @error('returnReason') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" wire:click="$set('showReturnModal', false)">Close</button>
                                                    <button type="submit" class="btn btn-primary">Submit Request</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('livewire:navigated', function() {
                                    Livewire.on('toastr', function(e) {
                                        toastr[e.data.type](e.data.message);
                                    });
                                });
                            </script>
                        </div>
<!-- 🆕 REFUND UPDATE TAB -->
<div class="tab-pane fade" id="refund" role="tabpanel">
  <h4 class="text-center mt-3"><i class="fa-solid fa-rotate-left"></i> Refund Updates</h4>
  <hr>

  @if($refunds->count() > 0)
    @foreach ($refunds as $order)
      @php
        // ✅ Detect correct status, reason, and media
        $status = $order->return_status ?? $order->refund_status;
        $reason = $order->return_reason ?? $order->refund_reason;
        $media  = $order->return_media ?? $order->refund_media ?? [];
      @endphp

      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <strong>{{ $order->product->product_name }}</strong><br>
              <small class="text-muted">{{ $reason ?: 'No reason provided.' }}</small><br>

              <span class="badge mt-1
                @if($status === 'Pending') badge-warning
                @elseif($status === 'Approved') badge-success
                @elseif($status === 'Rejected') badge-danger
                @else badge-secondary @endif">
                {{ strtoupper($status ?? 'PENDING') }}
              </span>
            </div>

            <div>
              <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info btn-sm">
                <i class="fa-solid fa-eye"></i> View
              </a>
            </div>
          </div>

     


        </div>
      </div>
    @endforeach

    {{-- 🧮 Grand Total --}}
    <div class="card shadow mt-3">
      <div class="card-body text-end">
        <h5><strong>GRAND TOTAL:</strong> ₱{{ number_format($grandTotalRefund, 2) }}</h5>
      </div>
    </div>

  @else
    <div class="text-center py-5 text-muted">
      <i class="fa-solid fa-rotate-left" style="font-size: 80px;"></i>
      <h5>No refund updates yet.</h5>
    </div>
  @endif
  <div class="card shadow mt-3">
    <div class="card-body">
      <h5><strong>Grand Total:</strong> ₱{{ number_format($grandTotalRefund, 2) }}</h5>
    </div>
  </div>
</div>
                        <div class="tab-pane fade" id="cancelled" role="tabpanel"
                            aria-labelledby="custom-tabs-four-cancelled-tab">
                            
                            <!-- Debug: Show cancelled orders count -->
                            <div class="alert alert-info">
                                <strong>Debug Info:</strong> Found {{ $cancels->count() }} cancelled orders
                            </div>
                            
                            @if($cancels->count() > 0)
                            @foreach ($cancels as $order)
                            <div class="col-md-12 p-0">
                                <div class="d-flex justify-content-center">
                                    <div class="col-6">
                                        <span class="info-box-image">
                                            @if (Storage::exists($order->product->product_image))
                                            <img style="width: 90px; height: 80px; border-radius: 5px;"
                                                src="{{ Storage::url($order->product->product_image) }}"
                                                alt="{{ $order->product->product_name }}">
                                            @else
                                            <img style="width: 90px; height: 80px; border-radius: 5px;"
                                                src="{{ $order->product->product_image }}"
                                                alt="{{ $order->product->product_name }}">
                                            @endif
                                        </span>
                                    </div>
                                    <span class="col-6 text-end">
                                        @if ($order->order_status === 'Cancelled')
                                        {{-- <a href="#" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#toRemove" wire:click="toRemove({{ $order->id }})">
                                            <i class="fa-solid fa-xmark"></i>
                                            Remove
                                        </a> --}}

                                        <button type="button" onclick="rePurchase({{ $order->id }})"
                                            class="btn btn-primary mt-1">
                                            <i class="fa-solid fa-rotate-right"></i>
                                            Re-purchase
                                        </button>
                                        <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                        @endif
                                    </span>
                                </div>
                                <div class="d-flex flex-column m-3">

                                    <span class="info-box-text text-capitalize text-truncate"><strong>{{
                                        $order->product->product_name }}</strong></span>
                                <span class="info-box-text">&#8369;{{
                                    number_format($order->product->product_price, 2, '.', ',') }}
                                @if($order->product->product_old_price !== null)
                                    <span class="text-muted text-decoration-line-through">( &#8369;{{
                                    number_format($order->product->product_old_price, 2, '.', ',') }})</span><span
                                    class="flag-discount"> {{ $order->product->discount }}</span>
                                @endif
                                </span>
                                <span class="info-box-text">x{{ number_format($order->order_quantity)
                                    }}PC(s)</span>
                                <span class="info-box-text">{{ date_format($order->created_at, 'F j, Y g:i A')
                                    }}</span>
                                @if ($order->order_status === 'Paid')
                                <span class="info-box-text badge badge-success align-self-start"><i
                                        class="fa fa-solid fa-check"></i> PAID</span>
                                @php
                                    $sof = \App\Models\SalesHistory::where('order_id', $order->id)->first();
                                @endphp
                                @if($sof)
                                <a href="{{ route('user.orders.sof-pdf', $order->id) }}" class="btn btn-success btn-sm mt-2" target="_blank">
                                    <i class="fas fa-download"></i> Download SOF
                                </a>
                                @endif
                                @elseif ($order->order_status === 'To Deliver')
                                <span class="info-box-text badge badge-primary align-self-start">TO
                                    DELIVER</span>
                                <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                @elseif ($order->order_status === 'Delivered')
                                <span class="info-box-text badge badge-info align-self-start">DELIVERED</span>
                                <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                @elseif ($order->order_status === 'Complete')
                                <span class="info-box-text badge badge-primary align-self-start">COMPLETE</span>
                                <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                @elseif ($order->order_status === 'Cancelled')
                                <span class="info-box-text badge badge-danger align-self-start">CANCELLED</span>
                                <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                @else
                                <span class="info-box-text badge badge-warning align-self-start">PENDING</span>
                                <a href="{{ route('orders.details', $order->id) }}" class="btn btn-info ms-2">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                @endif
                                <span class="info-box-text"><strong>{{ $order->transaction_code
                                        }}</strong></span>
                                <!-- Debug: Show order status -->
                                <small class="text-muted d-block">Debug Status: {{ $order->order_status }}</small>
                                @if($order->order_status === 'Cancelled')
                                <small class="text-muted d-block">Debug Cancelled: Order ID {{ $order->id }} | Reason: {{ $order->cancellation_reason ?? 'None' }}</small>
                                @endif
                                <span class="info-box-number">Total:
                                    &#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}
                                    @if($order->product->product_old_price !== null)
                                    <span class="text-muted">(save &#8369;{{ number_format(($order->order_quantity *
                                        $order->product->product_old_price) - ($order->order_quantity *
                                        $order->product->product_price), 2, '.', ',') }})</span>
                                    @endif
                                </span>
                                </div>
                            </div>
                            @endforeach
                            @else
                            <div class="text-center py-5">
                                <i class="fa-regular fa-xmark-to-slot" style="font-size: 80px; color: #6c757d;"></i>
                                <h4 class="mt-3 text-muted">No Cancelled Orders</h4>
                                <p class="text-muted">You haven't cancelled any orders yet.</p>
                            </div>
                            @endif
                            <div class="card shadow">
                                <div class="card-body">
                                    <h2>
                                        @if ($grandTotalCancelled)
                                        <span class="ml-3">
                                            <strong>Grand Total:
                                                &#8369;{{ number_format($grandTotalCancelled, 2, '.', ',') }}</strong>
                                        </span>
                                        @endif
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden form for cancellation -->
    <form id="cancelOrderForm" style="display: none;">
        <input type="hidden" name="orderId" id="cancelOrderId">
    </form>

    <!-- Cancel Order Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Order #{{ $cancelled ?? '' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1060;">
                        <span style="font-size: 1.5rem; font-weight: bold; color: #fff;">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if($cancel)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Are you sure you want to cancel this order?</strong>
                        <br>
                        <strong>Product:</strong> {{ $cancel->product->product_name ?? 'N/A' }}
                        <br>
                        <strong>Quantity:</strong> {{ $cancel->order_quantity }}
                        <br>
                        <strong>Total Amount:</strong> ₱{{ number_format($cancel->order_total_amount, 2) }}
                    </div>
                    @endif

                    <form wire:submit.prevent="confirmCancelOrder">
                        <div class="form-group">
                            <label for="cancellationCategory">Cancellation Reason Category</label>
                            <select class="form-control" id="cancellationCategory" wire:model="cancellationCategory" required>
                                <option value="">Select a category</option>
                                <option value="product_quality">Product Quality Issue</option>
                                <option value="shipping">Shipping Problem</option>
                                <option value="packaging">Packaging Issue</option>
                                <option value="customer_service">Customer Service</option>
                                <option value="defect">Product Defect</option>
                                <option value="other">Other</option>
                            </select>
                            @error('cancellationCategory') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="cancellationReason">Reason for Cancellation</label>
                            <textarea class="form-control" id="cancellationReason" wire:model="cancellationReason" rows="4" 
                                      placeholder="Please provide a detailed reason for cancelling this order..." required></textarea>
                            @error('cancellationReason') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="cancelMedia">Upload Images (Optional)</label>
                            <input type="file" class="form-control" id="cancelMedia" wire:model="cancelMedia" multiple accept="image/*">
                            <small class="form-text text-muted">Upload images showing the issue or defect (max 5 images, 2MB each)</small>
                            @error('cancelMedia') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        @if($cancelMedia)
                        <div class="form-group">
                            <label>Preview Images:</label>
                            <div class="row">
                                @foreach($cancelMedia as $index => $image)
                                <div class="col-md-3 mb-2">
                                    <img src="{{ $image->temporaryUrl() }}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger" wire:loading.attr="disabled" wire:target="confirmCancelOrder">
                                <span wire:loading.remove wire:target="confirmCancelOrder">
                                    <i class="fas fa-times"></i> Cancel Order
                                </span>
                                <span wire:loading wire:target="confirmCancelOrder">
                                    <i class="fas fa-spinner fa-spin"></i> Cancelling...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-message {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
        }
    </style>
    <script>
        document.addEventListener('livewire:navigated', function() {
            Livewire.on('alert', function(event) {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    confirmButtonText: 'Close',
                    confirmButtonColor: 'gray'
                });
            });

            // Modal events are now handled by the modal manager
        });
    </script>
    <script>
        function rePurchase(orderId) {
            Swal.fire({
                title: 'Are you sure you want to re-purchase this order?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, re-purchase it!',
            }).then((result) => {
               if(result.isConfirmed) {
                Livewire.dispatch('handleClick', { orderId });
               }
            });
        }


    </script>
    <script>
        // Define the function globally - single definition to avoid conflicts
        function confirmCancelOrder(orderId) {
            console.log('=== CANCEL ORDER BUTTON CLICKED ===');
            console.log('Order ID:', orderId);
            console.log('Livewire available:', typeof Livewire !== 'undefined');
            console.log('SweetAlert available:', typeof Swal !== 'undefined');
            
            // Check if Livewire is available
            if (typeof Livewire === 'undefined') {
                console.error('Livewire is not available');
                alert('Error: Livewire is not loaded. Please refresh the page.');
                return;
            }
            
            Swal.fire({
                title: 'Are you sure you want to cancel this order?',
                text: 'This action cannot be undone. The order will be moved to cancelled orders.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                console.log('SweetAlert result:', result);
                if (result.isConfirmed) {
                    console.log('User confirmed cancellation, dispatching Livewire event...');
                    console.log('Dispatching cancelOrderDirectly with orderId:', orderId);
                    
                    // Show loading state with shorter timeout
                    Swal.fire({
                        title: 'Cancelling Order...',
                        text: 'Please wait while we process your cancellation request.',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        showCancelButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Set a shorter timeout to prevent getting stuck
                    const loadingTimeout = setTimeout(() => {
                        console.log('Loading timeout reached, closing dialog');
                        Swal.close();
                        Swal.fire({
                            title: 'Request Timeout',
                            text: 'The cancellation request is taking longer than expected. Please check if the order was cancelled or try again.',
                            icon: 'warning',
                            confirmButtonText: 'OK'
                        });
                    }, 3000); // 3 second timeout
                    
                    // Store timeout ID for potential clearing
                    window.cancelOrderTimeout = loadingTimeout;
                    
                    // Use HTTP method directly for more reliable cancellation
                    console.log('Cancelling order via HTTP request...');
                    
                    // Get CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfToken) {
                        console.error('CSRF token not found');
                        Swal.close();
                        Swal.fire({
                            title: 'Error',
                            text: 'CSRF token not found. Please refresh the page and try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    console.log('CSRF Token:', csrfToken.getAttribute('content'));
                    console.log('Making request to:', `/orders/${orderId}/cancel`);
                    
                    // First test the connection with a GET request
                    fetch(`/test-cancel/${orderId}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(testData => {
                        console.log('Test response:', testData);
                        
                        if (testData.success) {
                            // If test is successful, proceed with actual cancellation
                            return fetch(`/orders/${orderId}/cancel`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({})
                            });
                        } else {
                            throw new Error('Test failed: ' + testData.message);
                        }
                    })
                    .then(response => {
                        console.log('Cancel response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('HTTP response:', data);
                        
                        // Clear timeout
                        if (window.cancelOrderTimeout) {
                            clearTimeout(window.cancelOrderTimeout);
                            window.cancelOrderTimeout = null;
                        }
                        
                        // Close loading dialog
                        Swal.close();
                        
                        if (data.success) {
                            Swal.fire({
                                title: 'Order Cancelled Successfully!',
                                text: 'Your order has been cancelled and moved to the Cancelled Orders section.',
                                icon: 'success',
                                confirmButtonText: 'View Cancelled Orders',
                                showCancelButton: true,
                                cancelButtonText: 'Close'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Switch to cancelled orders tab
                                        const cancelledTab = document.querySelector('a[href="#cancelled"]');
                                        if (cancelledTab) {
                                            // Remove active class from all tabs
                                            document.querySelectorAll('.nav-link').forEach(tab => {
                                                tab.classList.remove('active');
                                            });
                                            document.querySelectorAll('.tab-pane').forEach(pane => {
                                                pane.classList.remove('active', 'show');
                                            });
                                            
                                            // Add active class to cancelled tab
                                            cancelledTab.classList.add('active');
                                            document.querySelector('#cancelled').classList.add('active', 'show');
                                        }
                                        
                                        // Use Livewire navigation instead of page reload
                                        setTimeout(() => {
                                            if (typeof Livewire !== 'undefined') {
                                                Livewire.navigate('/orders');
                                            } else {
                                                window.location.href = '/orders';
                                            }
                                        }, 1000);
                                    } else {
                                        // Use Livewire navigation instead of page reload
                                        setTimeout(() => {
                                            if (typeof Livewire !== 'undefined') {
                                                Livewire.navigate('/orders');
                                            } else {
                                                window.location.href = '/orders';
                                            }
                                        }, 500);
                                    }
                                });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.message || 'Unknown error occurred',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('HTTP request failed:', error);
                        console.error('Error details:', error.message);
                        
                        // Clear timeout on error
                        if (window.cancelOrderTimeout) {
                            clearTimeout(window.cancelOrderTimeout);
                            window.cancelOrderTimeout = null;
                        }
                        
                        // Close loading dialog
                        Swal.close();
                        
                        Swal.fire({
                            title: 'Error',
                            text: `Error cancelling order: ${error.message}. Please refresh the page and try again.`,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    });
                } else {
                    console.log('User cancelled the cancellation');
                }
            }).catch((error) => {
                console.error('SweetAlert error:', error);
            });
        }

        // Make function globally available
        window.confirmCancelOrder = confirmCancelOrder;

        document.addEventListener("livewire:navigated", function () {
            // Clean up any stuck modals
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            
            // Clean up any stuck SweetAlert modals
            if (typeof Swal !== 'undefined') {
                Swal.close();
            }
            
            // Ensure the function is still available after navigation
            window.confirmCancelOrder = confirmCancelOrder;
            
            window.Echo.private(`order-user-{{ auth()->id() }}`)
            .listen('.process-order-event', (e) => {
                Livewire.dispatch('isRefresh');
                const { message, status, order } = e;
                toastrData(message, status, order);
            });
        });

        function toastrData(message, status, order) {
            toastr['success'](`${message} - Product code: ${order?.product?.product_code} - Product Name: ${order?.product?.product_name}`, status, {
                closeButton: true,
                "progressBar": true,
            });
        }

        // Initialize tooltips and modals
        document.addEventListener('livewire:navigated', function() {
            $('[data-toggle="tooltip"]').tooltip();
            
            // Clean up any stuck modals
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        });

        // Global function to clean up stuck modals
        function cleanupModals() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            $('.modal').removeClass('show').css('display', 'none');
        }

        // Add cleanup on page load
        document.addEventListener('DOMContentLoaded', function() {
            cleanupModals();
            console.log('DOM loaded, Livewire should be ready');
            // Ensure function is available immediately
            window.confirmCancelOrder = confirmCancelOrder;
        });
        
        // Test Livewire connection
        document.addEventListener('livewire:init', function () {
            console.log('Livewire initialized');
            // Ensure function is available after Livewire init
            window.confirmCancelOrder = confirmCancelOrder;
        });
        
        // Additional event listener for when Livewire is fully ready
        document.addEventListener('livewire:load', function () {
            console.log('Livewire fully loaded');
            window.confirmCancelOrder = confirmCancelOrder;
        });
        
        // Add direct event listeners to cancel buttons for immediate response
        function attachCancelButtonListeners() {
            const cancelButtons = document.querySelectorAll('button[onclick*="confirmCancelOrder"]');
            cancelButtons.forEach(button => {
                // Remove existing onclick to avoid conflicts
                const orderId = button.getAttribute('onclick').match(/\d+/)[0];
                button.removeAttribute('onclick');
                
                // Add direct event listener
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    confirmCancelOrder(parseInt(orderId));
                });
            });
        }
        
        // Attach listeners when DOM is ready
        document.addEventListener('DOMContentLoaded', attachCancelButtonListeners);
        document.addEventListener('livewire:navigated', attachCancelButtonListeners);
        document.addEventListener('livewire:load', attachCancelButtonListeners);
        
        // Listen for tab switching event
        Livewire.on('switchToCancelledTab', function () {
            console.log('Switching to cancelled orders tab');
            // Switch to cancelled orders tab
            const cancelledTab = document.querySelector('a[href="#cancelled"]');
            if (cancelledTab) {
                // Remove active class from all tabs
                document.querySelectorAll('.nav-link').forEach(tab => {
                    tab.classList.remove('active');
                });
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('active', 'show');
                });
                
                // Add active class to cancelled tab
                cancelledTab.classList.add('active');
                document.querySelector('#cancelled').classList.add('active', 'show');
                
                console.log('Successfully switched to cancelled orders tab');
            } else {
                console.error('Cancelled tab not found');
            }
        });
        
        document.addEventListener('livewire:navigated', function () {
            console.log('Livewire navigated');
        });

        // Add escape key handler to clean up stuck modals
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cleanupModals();
            }
        });

        // Function to open image preview modal
        function openImageModal(imageSrc) {
            document.getElementById('previewImage').src = imageSrc;
            $('#imagePreviewModal').modal('show');
        }

        // Function to open feedback modal for a specific order
        function openFeedbackForOrder(orderId) {
            console.log('Opening feedback for order:', orderId);
            
            // Close the current modal and clean up backdrop
            $('.modal').modal('hide');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            
            // Wait for modal to close completely
            setTimeout(function() {
                console.log('Calling Livewire method for order:', orderId);
                // Call Livewire method
                @this.call('openFeedbackModal', orderId);
            }, 500);
        }

        // Listen for Livewire events
        document.addEventListener('livewire:init', function () {
            console.log('Livewire initialized successfully');
            
            Livewire.on('showFeedbackModal', function () {
                // Clean up any existing backdrops first
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                
                // Show the feedback modal
                $('#feedbackModal').modal('show');
            });
            
            Livewire.on('hideFeedbackModal', function () {
                $('#feedbackModal').modal('hide');
                // Clean up backdrop
                setTimeout(function() {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open');
                }, 300);
            });
            
            // Modal management is now handled by the centralized modal-manager.js
            
            Livewire.on('isRefresh', function () {
                console.log('Refreshing orders data...');
                // Only refresh the current orders component, not all components
                @this.call('$refresh');
                
                // Switch to Cancelled Orders tab after successful cancellation
                setTimeout(function() {
                    console.log('Switching to Cancelled Orders tab...');
                    $('#custom-tabs-four-cancelled-tab').tab('show');
                }, 1000);
            });
            
            Livewire.on('cancellationSuccess', function (event) {
                console.log('Cancellation successful for order:', event.orderId);
                
                // Close any loading dialogs
                Swal.close();
                
                // Show success message with SweetAlert2
                Swal.fire({
                    title: 'Order Cancelled Successfully!',
                    text: 'Your order has been cancelled and moved to the Cancelled Orders section. Your feedback has been sent to Quality Control.',
                    icon: 'success',
                    confirmButtonText: 'View Cancelled Orders',
                    showCancelButton: true,
                    cancelButtonText: 'Close'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Switch to Cancelled Orders tab
                        $('#custom-tabs-four-cancelled-tab').tab('show');
                    }
                });
            });
            
            // Simplified event listeners for Livewire events (if needed)
            Livewire.on('alert', function (event) {
                console.log('Alert event received:', event);
                Swal.close();
            });
            
            Livewire.on('isRefresh', function () {
                console.log('Refresh event received');
                Swal.close();
            });
            
            // Cancellation confirmation removed for smoother process
        });
    </script>


    <!-- Cancellation Details Modals -->
    @foreach($cancels as $order)
    @if($order->order_status === 'Cancelled')
    <div class="modal fade" id="cancellationDetailsModal{{ $order->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancellation Details - Order #{{ $order->id }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Order Information</h6>
                            <p><strong>Order ID:</strong> {{ $order->id }}</p>
                            <p><strong>Product:</strong> {{ $order->product->product_name ?? 'N/A' }}</p>
                            <p><strong>Quantity:</strong> {{ $order->order_quantity }}</p>
                            <p><strong>Total Amount:</strong> ₱{{ number_format($order->order_total_amount, 2) }}</p>
                            <p><strong>Cancelled On:</strong> {{ $order->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Cancellation Details</h6>
                            @if($order->cancellation_reason)
                                <p><strong>Reason:</strong> {{ $order->cancellation_reason }}</p>
                                <p><strong>Category:</strong> {{ ucfirst(str_replace('_', ' ', $order->cancellation_category ?? 'Not specified')) }}</p>
                            @else
                                <p><strong>Reason:</strong> <em class="text-muted">No reason provided (cancelled before new system)</em></p>
                                <p><strong>Category:</strong> <em class="text-muted">Not specified</em></p>
                            @endif
                            <p><strong>Status:</strong> 
                                <span class="badge badge-danger">Cancelled</span>
                            </p>
                        </div>
                    </div>
                    
                    @php
                        $cancelMedia = $order->cancel_media;
                        if (is_string($cancelMedia)) {
                            $cancelMedia = json_decode($cancelMedia, true) ?? [];
                        }
                        $cancelMedia = is_array($cancelMedia) ? $cancelMedia : [];
                        
                        // Ensure all items in cancelMedia are strings
                        $cancelMedia = array_filter(array_map(function($item) {
                            return is_string($item) ? $item : (is_array($item) ? json_encode($item) : null);
                        }, $cancelMedia));
                    @endphp
                    @if(count($cancelMedia) > 0)
                    <div class="mt-3">
                        <h6>Uploaded Images</h6>
                        <div class="row">
                            @foreach($cancelMedia as $image)
                            <div class="col-md-3 mb-2">
                                <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="width: 100%; height: 100px; object-fit: cover;" onclick="openImageModal('{{ asset('storage/' . $image) }}')">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="mt-3">
                        <h6>Uploaded Images</h6>
                        <p class="text-muted"><em>No images were uploaded with this cancellation</em></p>
                    </div>
                    @endif

                    <!-- Feedback Section -->
                    @if(!$order->cancellation_reason)
                    <div class="mt-4 p-3" style="background-color: #f8f9fa; border-left: 4px solid #007bff;">
                        <h6><i class="fas fa-comment-dots"></i> Provide Feedback</h6>
                        <p class="mb-3">Help us improve our quality by providing feedback about this cancelled order. Your input will be sent directly to our Quality Control team.</p>
                        <button type="button" class="btn btn-primary" onclick="openFeedbackForOrder({{ $order->id }})">
                            <i class="fas fa-upload"></i> Upload Images & Add Feedback
                        </button>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endforeach

    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Image Preview</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="previewImage" src="" class="img-fluid" style="max-height: 70vh;">
                </div>
            </div>
        </div>
    </div>


    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog" wire:ignore.self>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Provide Feedback - Order #{{ $selectedOrderForFeedback->id ?? '' }}</h5>
                    <button type="button" class="close" wire:click="closeFeedbackModal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submitFeedback">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Quality Control Feedback:</strong> Your feedback will be sent directly to our Quality Control team to help improve our products and services.
                        </div>

                        <div class="form-group">
                            <label for="feedbackCategory">Issue Category</label>
                            <select class="form-control" id="feedbackCategory" wire:model="feedbackCategory" required>
                                <option value="">Select a category</option>
                                <option value="product_quality">Product Quality Issue</option>
                                <option value="shipping">Shipping Problem</option>
                                <option value="packaging">Packaging Issue</option>
                                <option value="customer_service">Customer Service</option>
                                <option value="defect">Product Defect</option>
                                <option value="other">Other</option>
                            </select>
                            @error('feedbackCategory') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="feedbackComment">Detailed Feedback</label>
                            <textarea class="form-control" id="feedbackComment" wire:model="feedbackComment" rows="4" 
                                      placeholder="Please provide detailed feedback about the issue, defect, or problem you encountered..." required></textarea>
                            @error('feedbackComment') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="feedbackImages">Upload Images (Optional)</label>
                            <input type="file" class="form-control" id="feedbackImages" wire:model="feedbackImages" multiple accept="image/*">
                            <small class="form-text text-muted">Upload images showing the defect or problem (max 5 images, 2MB each)</small>
                            @error('feedbackImages') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        @if($feedbackImages)
                        <div class="form-group">
                            <label>Preview Images:</label>
                            <div class="row">
                                @foreach($feedbackImages as $index => $image)
                                <div class="col-md-3 mb-2">
                                    <img src="{{ $image->temporaryUrl() }}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="closeFeedbackModal">Cancel</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="submitFeedback">
                                <span wire:loading.remove wire:target="submitFeedback">
                                    <i class="fas fa-paper-plane"></i> Submit to Quality Control
                                </span>
                                <span wire:loading wire:target="submitFeedback">
                                    <i class="fas fa-spinner fa-spin"></i> Submitting...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
