<div>
    <!-- Modal Buy Now Info-->
    <div wire:ignore.self class="modal fade" id="toBuyNow" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLongTitle">Buy Now <i class="fa-solid fa-cart-shopping"></i>
                    </h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="z-index: 1060;">
                        <span style="font-size: 1.5rem; font-weight: bold; color: #fff;">×</span>
                    </button>
                </div>
                <div class="modal-body" style="background: #f8fafc; border-radius: 1.25rem;">
                    <div class="row justify-content-center">
                        <div class="card-body p-0">

                            @if ($orderToBuy)
                                <form class="mx-auto" style="max-width: 520px;">
                                    @csrf
                                    <div class="p-3 bg-white shadow-sm rounded-4 mb-3">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="order_quantity">Quantity</label>
                                                <input type="number"
                                                    class="form-control text-center {{ $errors->has('order_quantity') ? 'border-danger' : '' }}"
                                                    wire:model.live.debounce.200ms="order_quantity" min="1" max="999"
                                                    required autocomplete="off">
                                                @error('order_quantity')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="tooth_type">Tooth Type</label>
                                                <select id="tooth_type"
                                                    class="form-select {{ $errors->has('tooth_type') ? 'border-danger' : '' }}"
                                                    wire:model="tooth_type" required>
                                                    <option value="" selected disabled>Select Tooth Type</option>
                                                    <option value="Incisor">Incisor</option>
                                                    <option value="Canine (Cuspid)">Canine (Cuspid)</option>
                                                    <option value="Premolar (Bicuspid)">Premolar (Bicuspid)</option>
                                                    <option value="Molar">Molar</option>
                                                    <option value="Wisdom Tooth (Third Molar)">Wisdom Tooth (Third Molar)
                                                    </option>
                                                    <option value="Bridge">Bridge</option>
                                                    <option value="Crown">Crown</option>
                                                    <option value="Implant">Implant</option>
                                                    <option value="Veneer">Veneer</option>
                                                    <option value="Inlay/Onlay">Inlay/Onlay</option>
                                                </select>
                                                @error('tooth_type')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="tooth_shade">Tooth Shade</label>
                                                <select id="tooth_shade"
                                                    class="form-select {{ $errors->has('tooth_shade') ? 'border-danger' : '' }}"
                                                    wire:model="tooth_shade" required>
                                                    <option value="" selected disabled>Select Tooth Shade</option>
                                                    <optgroup label="VITA Classical Shades">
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
                                                    </optgroup>
                                                    <optgroup label="VITA 3D-Master Shades">
                                                        <option value="1M1">1M1</option>
                                                        <option value="2M1">2M1</option>
                                                        <option value="2M2">2M2</option>
                                                        <option value="2M3">2M3</option>
                                                        <option value="3M1">3M1</option>
                                                        <option value="3M2">3M2</option>
                                                        <option value="3M3">3M3</option>
                                                        <option value="4M1">4M1</option>
                                                        <option value="4M2">4M2</option>
                                                        <option value="4M3">4M3</option>
                                                        <option value="5M1">5M1</option>
                                                        <option value="5M2">5M2</option>
                                                        <option value="5M3">5M3</option>
                                                    </optgroup>
                                                </select>
                                                @error('tooth_shade')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="jaw_side">Jaw Side</label>
                                                <select id="jaw_side"
                                                    class="form-select {{ $errors->has('jaw_side') ? 'border-danger' : '' }}"
                                                    wire:model="jaw_side" required>
                                                    <option value="" selected disabled>Select Jaw Side</option>
                                                    <option value="Upper Right">Upper Right</option>
                                                    <option value="Upper Left">Upper Left</option>
                                                    <option value="Lower Right">Lower Right</option>
                                                    <option value="Lower Left">Lower Left</option>
                                                </select>
                                                @error('jaw_side')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="tooth_size">Tooth Size</label>
                                                <select id="tooth_size" class="form-select" wire:model="tooth_size">
                                                    <option value="" selected disabled>Select Tooth Size</option>
                                                    <option value="Extra Small">Extra Small</option>
                                                    <option value="Small">Small</option>
                                                    <option value="Medium">Medium</option>
                                                    <option value="Large">Large</option>
                                                    <option value="Extra Large">Extra Large</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="additional_notes">Additional
                                                    Notes</label>
                                                <textarea id="additional_notes" class="form-control"
                                                    wire:model="additional_notes"
                                                    placeholder="Example – Needs soft gum base, cosmetic only"
                                                    rows="2"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="order_payment_method">Payment
                                                    Method</label>
                                                <select id="select-cat"
                                                    class="form-select {{ $errors->has('order_payment_method') ? 'border-danger' : '' }}"
                                                    name="order_payment_method" wire:model.live="order_payment_method"
                                                    required>
                                                    <option value="" selected disabled>Select a Payment Method</option>
                                                    <option value="Cash on Delivery">Cash on Delivery</option>
                                                    <option value="GCash">GCash</option>
                                                </select>
                                                @error('order_payment_method')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label mb-1" for="user_location">Delivery Address</label>
                                                <input type="text"
                                                    class="form-control {{ $errors->has('user_location') ? 'border-danger' : '' }}"
                                                    wire:model="user_location" required>
                                                @error('user_location')
                                                    <span class="text-danger small">*{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" wire:loading.attr="disabled"
                                        class="btn btn-primary form-control py-3 fw-bold fs-5 mt-2 mb-1 shadow-sm"
                                        wire:click="placeOrder" wire:target='placeOrder'>
                                        <span wire:target='placeOrder' wire:loading.remove><i
                                                class="fa-solid fa-cart-circle-check"></i> Place Order</span>
                                        <span wire:target='placeOrder' wire:loading><span
                                                class="spinner-border spinner-border-sm"></span> Please wait...</span>
                                    </button>

                                    <!-- Loading state for modal opening -->
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal event listeners are now handled by the centralized modal-manager.js -->

    <style>
        /* Socia-inspired modern look */
        .modal-content {
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
            background: #f8fafc;
            border: none;
            max-width: 540px;
            width: 98vw;
        }

        .modal-dialog {
            max-width: 600px;
            width: 98vw;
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

        /* Make close button X symbol clearly visible */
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

        .card {
            border-radius: 1.25rem;
            box-shadow: 0 4px 24px 0 rgba(31, 38, 135, 0.10);
            border: none;
        }

        .form-control,
        .form-select,
        textarea {
            border-radius: 0.75rem;
            border: 1.5px solid #e3e6f0;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-shadow: none;
            padding: 0.55rem 0.9rem;
            margin-bottom: 0.1rem;
            background: #f8fafc;
        }

        .form-label {
            font-size: 0.98rem;
            font-weight: 500;
            color: #000 !important;
            margin-bottom: 0.2rem;
        }

        .form-label .required-star {
            color: #e3342f !important;
            font-weight: bold;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15);
        }

        .btn-primary {
            background: linear-gradient(90deg, #0d6efd 0%, #4f8cff 100%);
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: background 0.2s, box-shadow 0.2s, transform 0.1s;
            box-shadow: 0 2px 8px 0 rgba(13, 110, 253, 0.10);
            font-size: 1.25rem;
            padding: 1.1rem 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            margin-top: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(90deg, #2563eb 0%, #60a5fa 100%);
            box-shadow: 0 4px 16px 0 rgba(13, 110, 253, 0.15);
            transform: translateY(-2px) scale(1.02);
        }

        .btn-secondary {
            border-radius: 0.75rem;
            font-weight: 500;
            background: #f3f6fb;
            color: #0d6efd;
            border: none;
            transition: background 0.2s, color 0.2s;
        }

        .btn-secondary:hover,
        .btn-secondary:focus {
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

        @media (max-width: 767.98px) {

            .modal-content,
            .modal-dialog {
                max-width: 98vw !important;
                width: 98vw !important;
            }

            .row.g-2>[class^='col-'] {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
</div>