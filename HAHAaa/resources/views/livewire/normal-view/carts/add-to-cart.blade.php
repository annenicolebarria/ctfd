<div>
    <!-- Modal Add To Cart Info-->
    <div wire:ignore.self class="modal fade" id="addToCart" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLongTitle">Add to Cart <i class="fa-solid fa-cart-plus"></i></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1060;">
                        <span style="font-size: 1.5rem; font-weight: bold; color: #fff;">×</span>
                    </button>
                </div>
                <div class="modal-body" style="background: #f8fafc; border-radius: 1.25rem;">
                    <div class="row justify-content-center">
                        <div class="card-body p-0">
                            
                            @if ($productToBeCart)
                                <div class="mx-auto" style="max-width: 520px;">
                                    @csrf
                                    <div class="p-3 bg-white shadow-sm rounded-4 mb-3">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="quantity">Quantity</label>
                                                <input type="number" 
                                                       class="form-control text-center {{ $errors->has('quantity') ? 'border-danger' : '' }}" 
                                                       wire:model.live="quantity" 
                                                       min="1" 
                                                       max="999" 
                                                       required 
                                                       autocomplete="off"
                                                       step="1"
                                                       onchange="console.log('Quantity field changed to:', this.value)"
                                                       oninput="console.log('Quantity field input:', this.value)">
                                                <!-- Debug info hidden -->
                                                <!-- <small class="text-muted">Current value: {{ $quantity ?? 'Not set' }} (Type: {{ gettype($quantity) }})</small> -->
                                                <br>
                                                <small class="text-muted">Product: {{ $productToBeCart ? $productToBeCart->product_name : 'Not loaded' }}</small>
                                                @error('quantity')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="tooth_type">Tooth Type</label>
                                                <select class="form-select {{ $errors->has('tooth_type') ? 'border-danger' : '' }}" wire:model.live="tooth_type" id="tooth_type" required>
                                                    <option value="">Select Tooth Type</option>
                                                    <option value="Incisor">Incisor</option>
                                                    <option value="Canine">Canine</option>
                                                    <option value="Premolar">Premolar</option>
                                                    <option value="Molar">Molar</option>
                                                    <option value="Wisdom Tooth">Wisdom Tooth</option>
                                                </select>
                                                @error('tooth_type')
                                                    <span class="text-danger small">*This field is required.</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="tooth_shade">Tooth Shade</label>
                                                <select class="form-select {{ $errors->has('tooth_shade') ? 'border-danger' : '' }}" wire:model.live="tooth_shade" id="tooth_shade" required>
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
                                                @error('tooth_shade')
                                                    <span class="text-danger small">*This field is required.</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="jaw_side">Jaw Side</label>
                                                <select class="form-select {{ $errors->has('jaw_side') ? 'border-danger' : '' }}" wire:model.live="jaw_side" id="jaw_side" required>
                                                    <option value="">Select Jaw Side</option>
                                                    <option value="Upper Right">Upper Right</option>
                                                    <option value="Upper Left">Upper Left</option>
                                                    <option value="Lower Right">Lower Right</option>
                                                    <option value="Lower Left">Lower Left</option>
                                                </select>
                                                @error('jaw_side')
                                                    <span class="text-danger small">*This field is required.</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="tooth_size">Tooth Size</label>
                                                <select class="form-select" wire:model.live="tooth_size" id="tooth_size">
                                                    <option value="">Select Tooth Size</option>
                                                    <option value="Extra Small">Extra Small</option>
                                                    <option value="Small">Small</option>
                                                    <option value="Medium">Medium</option>
                                                    <option value="Large">Large</option>
                                                    <option value="Extra Large">Extra Large</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="additional_notes">Additional Notes</label>
                                                <textarea class="form-control" wire:model.live="additional_notes" id="additional_notes" rows="2" placeholder="Example – Needs soft gum base, cosmetic only"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="order_payment_method">Payment Method</label>
                                                <select class="form-select {{ $errors->has('cart_payment_method') ? 'border-danger' : '' }}" wire:model.live="cart_payment_method" id="cart_payment_method" required>
                                                    <option value="" selected disabled>Select Payment Method</option>
                                                    <option value="Cash on Delivery">Cash on Delivery</option>
                                                    <option value="GCash">GCash</option>
                                                </select>
                                                @error('cart_payment_method')
                                                    <span class="text-danger small">*This field is required.</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" wire:loading.attr="disabled" class="btn btn-primary form-control py-3 fw-bold fs-5 mt-2 mb-1 shadow-sm" wire:click="addToCartNow" wire:target='addToCartNow' style="color: white !important;">
                                        <span wire:target='addToCartNow' wire:loading.remove><i class="fa-solid fa-cart-plus"></i> Add to Cart</span>
                                        <span wire:target='addToCartNow' wire:loading><span class="spinner-border spinner-border-sm"></span> Please wait...</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    /* Socia-inspired modern look */
    .modal-content {
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
        background: #fff;
        border: none;
    }
    .modal-header {
        border-bottom: none;
        background: linear-gradient(90deg, #0d6efd 0%, #4f8cff 100%);
        color: #fff;
        border-top-left-radius: 1.5rem;
        border-top-right-radius: 1.5rem;
    }
    .modal-title {
        font-weight: 700;
        letter-spacing: 1px;
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
    }
    .close {
        color: #fff;
        opacity: 1;
        font-size: 1.5rem;
        transition: color 0.2s;
    }
    .close:hover {
        color: #ffc107;
    }
    .card {
        border-radius: 1.25rem;
        box-shadow: 0 4px 24px 0 rgba(31, 38, 135, 0.10);
        border: none;
    }
    .form-control, .form-select, textarea {
        border-radius: 0.75rem;
        border: 1.5px solid #e3e6f0;
        font-size: 1rem;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-shadow: none;
    }
    .form-control:focus, .form-select:focus, textarea:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15);
    }
    .btn-primary {
        background: linear-gradient(90deg, #0d6efd 0%, #4f8cff 100%);
        border: none;
        border-radius: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: background 0.2s, box-shadow 0.2s;
        box-shadow: 0 2px 8px 0 rgba(13, 110, 253, 0.10);
    }
    .btn-primary:hover, .btn-primary:focus {
        background: linear-gradient(90deg, #2563eb 0%, #60a5fa 100%);
        box-shadow: 0 4px 16px 0 rgba(13, 110, 253, 0.15);
    }
    .btn-secondary {
        border-radius: 0.75rem;
        font-weight: 500;
        background: #f3f6fb;
        color: #0d6efd;
        border: none;
        transition: background 0.2s, color 0.2s;
    }
    .btn-secondary:hover, .btn-secondary:focus {
        background: #e3e6f0;
        color: #2563eb;
    }
    .spinner-border {
        color: #0d6efd;
    }
    .flag-discount {
        background: #0d6efd;
        color: #fff;
        border-radius: 0.5rem;
        padding: 0.15em 0.5em;
        font-size: 0.85em;
        font-weight: 600;
    }
    .text-danger {
        font-size: 0.95em;
        font-weight: 500;
    }
    .text-capitalize {
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        font-weight: 600;
    }
    
    .alert-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        border-radius: 0.375rem;
        margin-bottom: 0;
    }
    
    /* Simple close button styling for visibility */
    .btn-close {
        opacity: 1 !important;
        background: transparent !important;
        border: 2px solid #fff !important;
        border-radius: 50% !important;
        color: #fff !important;
        font-size: 1.2rem !important;
        font-weight: bold !important;
        padding: 0.5rem !important;
        margin: -0.5rem -0.5rem -0.5rem auto !important;
        width: 2.5rem !important;
        height: 2.5rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        position: relative !important;
        z-index: 1060 !important;
    }
    
    /* Hide Bootstrap's default close icon */
    .btn-close::before {
        display: none !important;
    }
    
    .btn-close::after {
        display: none !important;
    }
    
    .btn-close:hover {
        opacity: 0.8 !important;
        background-color: rgba(255, 255, 255, 0.2) !important;
        transform: scale(1.1) !important;
        color: #fff !important;
    }
    
    .btn-close:focus {
        outline: 0 !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.5) !important;
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
    
    .btn-close:active {
        transform: scale(0.95) !important;
        background-color: rgba(255, 255, 255, 0.3) !important;
    }
    
    /* Style the span inside the close button */
    .btn-close span {
        display: block !important;
        line-height: 1 !important;
        pointer-events: none !important;
    }
    </style>

    <!-- Modal event listeners are now handled by the centralized modal-manager.js -->
</div>
