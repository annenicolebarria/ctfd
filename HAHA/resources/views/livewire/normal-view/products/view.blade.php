@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div>
    <!-- Modal Product Info-->
    <div wire:ignore.self class="modal fade" id="viewProduct" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="apple-modal-content">
                <div class="apple-modal-title">PRODUCT INFO
                    <button type="button" class="apple-modal-close-x" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                </div>
                @if ($productView)
                <div class="apple-modal-image-wrapper">
                    <img class="apple-modal-image" src="{{ $productView->product_image && Storage::exists($productView->product_image) ? Storage::url($productView->product_image) : ($productView->product_image ? url($productView->product_image) : asset('images/no-image.png')) }}" alt="{{ $productView->product_name }}">
                </div>
                <div class="apple-modal-product-name">{{ $productView->product_name }}</div>
                <hr class="apple-modal-divider">
                <div class="apple-modal-info-grid">
                    <div class="apple-modal-info-label">Category:</div>
                    <div class="apple-modal-info-value">{{ $productView->product_category->category_name }}</div>
                    <div class="apple-modal-info-label">Status:</div>
                    <div class="apple-modal-info-value">
                        <span class="apple-modal-badge {{ $productView->product_status === 'Available' ? 'available' : 'not-available' }}">
                            {{ $productView->product_status }}
                        </span>
                    </div>
                    <div class="apple-modal-info-label">Stock(s):</div>
                    <div class="apple-modal-info-value">{{ $productView->product_stock }}</div>
                    <div class="apple-modal-info-label">Price:</div>
                    <div class="apple-modal-info-value">
                        ₱{{ number_format($productView->product_price, 2, '.', ',') }}
                        @if ($productView->product_old_price !== null)
                        <span class="apple-product-old-price">(₱{{ number_format($productView->product_old_price, 2, '.', ',') }})</span>
                        @endif
                    </div>
                    <div class="apple-modal-info-label">Discount:</div>
                    <div class="apple-modal-info-value">
                        @if ($productView->discount)
                        <span class="apple-modal-badge discount">{{ $productView->discount }} off</span>
                        @else
                        -
                        @endif
                    </div>
                    <div class="apple-modal-info-label">Sold(s):</div>
                    <div class="apple-modal-info-value">{{ $productView->product_sold }}</div>
                    <div class="apple-modal-info-label">Rating(s):</div>
                    <div class="apple-modal-info-value">
                        @if ($productView->product_rating > 0)
                            <span class="apple-modal-rating">{{ $productView->product_rating }}/5</span> <span class="apple-modal-votes">({{ $productView->product_votes }} votes)</span>
                        @else
                            <span class="apple-modal-no-rating">No ratings yet</span>
                        @endif
                    </div>
                </div>
                <hr class="apple-modal-divider">
                <div class="apple-modal-description-title">Product Description</div>
                <div class="apple-modal-description">{{ $productView->product_description }}</div>
                @else
                <div class="text-center">No product info available.</div>
                @endif
                <div class="apple-modal-btn-row">
                    <button type="button" class="apple-modal-close-btn" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <style>
        #product_name {
            text-transform: capitalize;
        }
        .apple-modal-content {
            background: var(--apple-bg, #fff);
            border-radius: 24px;
            border: 1px solid var(--apple-border, #e5e5e5);
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", Arial, sans-serif;
            padding: 2.5rem 2.5rem 2rem 2.5rem;
            max-width: 540px;
            margin: auto;
        }
        .apple-modal-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--apple-text, #1d1d1f);
            letter-spacing: 0.01em;
            margin-bottom: 1.2rem;
            text-align: left;
        }
        .apple-modal-product-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--apple-text, #1d1d1f);
            margin: 1.2rem 0 0.7rem 0;
            text-align: center;
            letter-spacing: 0.01em;
        }
        .apple-modal-divider {
            border: none;
            border-top: 1.5px solid var(--apple-border, #e5e5e5);
            margin: 1.5rem 0 1.2rem 0;
        }
        .apple-modal-image {
            display: block;
            margin: 0 auto 1.2rem auto;
            max-width: 220px;
            max-height: 120px;
            border-radius: 16px;
            background: #f5f5f7;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            object-fit: contain;
        }
        .apple-modal-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.7rem 1.2rem;
            margin-bottom: 1.2rem;
            font-size: 1.05rem;
        }
        .apple-modal-info-label {
            color: var(--apple-text-secondary, #86868b);
            font-weight: 500;
            text-align: right;
        }
        .apple-modal-info-value {
            color: var(--apple-text, #1d1d1f);
            font-weight: 600;
            text-align: left;
        }
        .apple-modal-badge {
            display: inline-block;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.2em 0.9em;
            margin-left: 0.3em;
            margin-bottom: 0.1em;
        }
        .apple-modal-badge.available {
            background: #34c759;
            color: #fff;
        }
        .apple-modal-badge.not-available {
            background: #e74c3c;
            color: #fff;
        }
        .apple-modal-badge.discount {
            background: #e74c3c;
            color: #fff;
        }
        .apple-modal-close-btn {
            border-radius: 12px;
            font-family: var(--apple-font);
            font-size: 1.1rem;
            font-weight: 500;
            padding: 0.9rem 0;
            background: var(--apple-blue, #0071e3);
            color: #fff;
            border: none;
            width: 100%;
            margin-top: 2rem;
            transition: background 0.2s, transform 0.2s;
        }
        .apple-modal-close-btn:hover {
            background: var(--apple-blue-hover, #0077ED);
            transform: translateY(-1px);
        }
        .apple-modal-description-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--apple-text, #1d1d1f);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .apple-modal-description {
            color: var(--apple-text-secondary, #86868b);
            font-size: 1.05rem;
            text-align: center;
            margin-bottom: 0.5rem;
        }
    </style>

    <script>
        document?.addEventListener('livewire:navigated', function() {
            const modal = document?.getElementById("viewProduct");
            if(modal) {
                modal?.addEventListener('hidden.bs.modal', function () {
                    Livewire.dispatch('closedModal');
                });
            }
        })
    </script>
</div>
