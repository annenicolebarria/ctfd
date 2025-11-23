<div>
    @livewire('normal-view.carts.delete')
    @livewire('normal-view.orders.check-out')
    <div class="container-fluid">
        <h3 class="mt-4"><i class="fa-light fa-shopping-cart"></i> My Carts</h3>
        <hr>
        <form wire:submit.prevent="placeOrder">
        <div class="row">
            <div class="col-lg-8 col-12 mb-4">
                <div class="card shadow rounded">
                    <div class="card-body table-responsive">
                        <div class="d-none d-md-block">
                            <div class="row">
                                <h5 class="col-4">Description</h5>
                                <h5 class="col-4 text-center">Quantity</h5>
                                <h5 class="col-4 text-end">Action</h5>
                            </div>
                        </div>
                        <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <button type="button" class="btn btn-sm btn-secondary me-2" wire:click="selectAllCartItems" style="width: 95px; height: 30px; padding: 0.25rem 0.5rem; font-size: 0.8rem;">Select All</button>
                                    <button type="button" class="btn btn-sm btn-light me-2" wire:click="deselectAllCartItems" style="width: 110px; height: 32px; padding: 0.375rem 0.75rem; font-size: 0.875rem; color: white !important;">Deselect All</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle table-bordered bg-white">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width:40px;"></th>
                                            <th>Product</th>
                                            <th class="text-center" style="width:120px;">Quantity</th>
                                            <th class="text-end" style="width:120px;">Subtotal</th>
                                            <th class="text-center" style="width:80px;">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($cartItems as $item)
                                        <tr>
                                            <td class="text-center align-middle">
                                                <input type="checkbox" wire:click="toggleSelectCartItem({{ $item->id }})" @if(in_array($item->id, $selectedCartItems)) checked @endif>
                                            </td>
                                            <td class="d-flex align-items-center gap-2">
                                                @if (Storage::exists($item->product->product_image))
                                                    <img style="width: 50px; height: 50px; border-radius:8%; object-fit:cover;" src="{{ Storage::url($item->product->product_image) }}" alt="">
                                                @else
                                                    <img style="width: 50px; height: 50px; border-radius:8%; object-fit:cover;" src="{{ $item->product->product_image }}" alt="">
                                                @endif
                                                <div>
                                                    <div class="fw-bold">{{ $item->product->product_name }}</div>
                                                    <div class="text-muted small">&#8369;{{ number_format($item->product->product_price, 2) }}</div>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-primary btn-sm" wire:click="decreaseQuantity({{ $item->id }})"><i class="fa-regular fa-minus"></i></button>
                                                    <span class="px-2">{{ $item->quantity }}</span>
                                                    <button class="btn btn-primary btn-sm" wire:click="updateCartItem({{ $item->id }})"><i class="fa-regular fa-plus"></i></button>
                                                </div>
                                            </td>
                                            <td class="text-end align-middle">
                                                <span class="fw-semibold">&#8369;{{ number_format($item->quantity * $item->product->product_price, 2) }}</span>
                                            </td>
                                            <td class="text-center align-middle">
                                                <button class="btn btn-danger btn-sm text-white" data-bs-toggle="modal" data-bs-target="#remove" wire:click="remove({{ $item->id }})"><i class="fa-regular fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <i class="fa-regular fa-cart-xmark" style="font-size: 50px;"></i><br>
                                                Your cart is empty. <a wire:navigate href="/products">Click here to add a product to cart.</a>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-12">
                <div class="card shadow-sm p-3 mb-3">
                    <!-- Tooth Order Fields -->
                    @foreach ($selectedCartItems as $itemId)
                        @php $cartItem = \App\Models\Cart::find($itemId); @endphp
                        @if ($cartItem)
                            <div class="card mb-3">
                                <div class="card-header">Product: {{ $cartItem->product->product_name ?? '' }}</div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <label for="tooth_type_{{ $itemId }}" class="form-label">Tooth Type <span class="text-danger">*</span></label>
                                        <select class="form-select {{ $errors->has('cartToothDetails.' . $itemId . '.tooth_type') ? 'border-danger' : '' }}" wire:model="cartToothDetails.{{ $itemId }}.tooth_type" id="tooth_type_{{ $itemId }}" required>
                                            <option value="">Select Tooth Type</option>
                                            <option value="Incisor">Incisor</option>
                                            <option value="Canine">Canine</option>
                                            <option value="Premolar">Premolar</option>
                                            <option value="Molar">Molar</option>
                                            <option value="Wisdom Tooth">Wisdom Tooth</option>
                                        </select>
                                        @error('cartToothDetails.' . $itemId . '.tooth_type') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="tooth_shade_{{ $itemId }}" class="form-label">Tooth Shade <span class="text-danger">*</span></label>
                                        <select class="form-select {{ $errors->has('cartToothDetails.' . $itemId . '.tooth_shade') ? 'border-danger' : '' }}" wire:model="cartToothDetails.{{ $itemId }}.tooth_shade" id="tooth_shade_{{ $itemId }}" required>
                                            <option value="">Select Tooth Shade</option>
                                            <option value="A1">A1</option>
                                            <option value="A2">A2</option>
                                            <option value="A3">A3</option>
                                            <option value="A3.5">A3.5</option>
                                            <option value="B1">B1</option>
                                            <option value="B2">B2</option>
                                            <option value="C1">C1</option>
                                            <option value="C2">C2</option>
                                            <option value="D2">D2</option>
                                        </select>
                                        @error('cartToothDetails.' . $itemId . '.tooth_shade') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="jaw_side_{{ $itemId }}" class="form-label">Jaw Side <span class="text-danger">*</span></label>
                                        <select class="form-select {{ $errors->has('cartToothDetails.' . $itemId . '.jaw_side') ? 'border-danger' : '' }}" wire:model="cartToothDetails.{{ $itemId }}.jaw_side" id="jaw_side_{{ $itemId }}" required>
                                            <option value="">Select Jaw Side</option>
                                            <option value="Upper Right">Upper Right</option>
                                            <option value="Upper Left">Upper Left</option>
                                            <option value="Lower Right">Lower Right</option>
                                            <option value="Lower Left">Lower Left</option>
                                        </select>
                                        @error('cartToothDetails.' . $itemId . '.jaw_side') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="tooth_size_{{ $itemId }}" class="form-label">Tooth Size</label>
                                        <select class="form-select" wire:model="cartToothDetails.{{ $itemId }}.tooth_size" id="tooth_size_{{ $itemId }}">
                                            <option value="">Select Tooth Size</option>
                                            <option value="Extra Small">Extra Small</option>
                                            <option value="Small">Small</option>
                                            <option value="Medium">Medium</option>
                                            <option value="Large">Large</option>
                                            <option value="Extra Large">Extra Large</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label for="additional_notes_{{ $itemId }}" class="form-label">Additional Notes</label>
                                        <textarea wire:model="cartToothDetails.{{ $itemId }}.additional_notes" id="additional_notes_{{ $itemId }}" class="form-control" rows="2" placeholder="Example – Needs soft gum base, cosmetic only"></textarea>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <div class="mb-2">
                        <label for="order_payment_method" class="form-label">Payment Method</label>
                        <select wire:model="order_payment_method" id="order_payment_method" class="form-control" required>
                            <option value="" selected disabled>Select Payment Method</option>
                            <option value="Cash on Delivery">Cash on Delivery</option>
                            <option value="GCash">GCash</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="user_location" class="form-label">Delivery Address</label>
                        <input type="text" wire:model="user_location" id="user_location" class="form-control" required maxlength="255">
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-success px-4">Checkout All Selected</button>
                    </div>
                </div>
                <div class="text-end">
                    <h5 class="mb-0">Grand total: <span class="fw-bold">&#8369;{{ number_format($cartItems->sum(fn($cart) => $cart->product->product_price * $cart->quantity), 2) }}</span></h5>
                </div>
            </div>
        </div>
        </form>
    </div>


    <script>
        document.addEventListener('livewire:navigated', () => {
            Livewire.on('toastr', (event) => {
                const {
                    type
                    , message
                } = event.data;

                toastr[type](message, '', {
                    closeButton: true
                    , "progressBar": true
                , });
            });

            Livewire.on('alert', function(event) {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    showConfirmButton: false,
                    title: title,
                    icon: type,
                    html: message
                });
            });

            Livewire.on('closeModal', () => {
                $('#addToCart').modal('hide');
                $('#remove').modal('hide');
                $('#checkOut').modal('hide');
            });
        });

    </script>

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

</div>
