@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div>
    <style>
        .apple-products-searchbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            margin: 2.5rem 0 2rem 0;
        }
        .apple-products-searchbar input[type="search"] {
            border-radius: 30px;
            height: 48px;
            min-width: 320px;
            max-width: 400px;
            font-size: 1.1rem;
            padding: 0 1.5rem;
            border: 1.5px solid var(--apple-border, #e5e5e5);
            background: var(--apple-bg-secondary, #f5f5f7);
            font-family: var(--apple-font);
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: border-color 0.2s;
        }
        .apple-products-searchbar input[type="search"]:focus {
            border-color: var(--apple-blue, #0071e3);
            outline: none;
        }
        .apple-products-searchbar label {
            font-weight: 600;
            color: var(--apple-text, #1d1d1f);
            font-size: 1rem;
            margin-bottom: 0.3rem;
            font-family: var(--apple-font);
        }
        .apple-products-searchbar select, .apple-products-searchbar button {
            border-radius: 12px;
            font-size: 1rem;
            padding: 0.6rem 1.2rem;
            border: 1.5px solid var(--apple-border, #e5e5e5);
            background: var(--apple-bg-secondary, #f5f5f7);
            font-family: var(--apple-font);
            transition: border-color 0.2s;
        }
        .apple-products-searchbar select:focus {
            border-color: var(--apple-blue, #0071e3);
            outline: none;
        }
        .apple-products-searchbar .btn {
            background: var(--apple-blue, #0071e3);
            color: #fff;
            border: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        .apple-products-searchbar .btn:hover {
            background: var(--apple-blue-hover, #0077ED);
        }
        
        /* Apple Product Filters */
        .apple-filters-container {
            background: var(--apple-bg, #ffffff);
            border-bottom: 1px solid var(--apple-border, #e5e5e5);
            padding: 2rem 0 1.5rem 0;
            margin-bottom: 2rem;
        }
        .apple-filters-wrapper {
            display: flex;
            justify-content: center;
            align-items: end;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            flex-wrap: wrap;
        }
        .apple-filter-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 160px;
        }
        .apple-filter-button-group {
            min-width: 180px;
        }
        .apple-filter-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--apple-text-secondary, #86868b);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: center;
        }
        .apple-filter-select {
            background: var(--apple-bg, #ffffff);
            color: var(--apple-text, #1d1d1f);
            border: 1.5px solid var(--apple-border, #e5e5e5);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 500;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
            width: 100%;
            transition: all 0.2s ease;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
        .apple-filter-select:focus {
            outline: none;
            border-color: #0071e3;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.1);
        }
        .apple-filter-select:hover {
            border-color: #86868b;
        }
        .apple-filter-button {
            background: var(--apple-bg, #ffffff);
            color: #0071e3;
            border: 1.5px solid #0071e3;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
            width: 100%;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .apple-filter-button:hover {
            background: #0071e3;
            color: white;
        }
        .apple-filter-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .apple-spinner {
            width: 1rem;
            height: 1rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Apple Products Header */
        .apple-products-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 2rem 0 3rem 0;
            padding: 0 1rem;
        }
        .apple-products-icon {
            background: #0071e3;
            color: white;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 12px rgba(0, 113, 227, 0.3);
        }
        .apple-products-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--apple-text, #1d1d1f);
            margin: 0 0 0.5rem 0;
            letter-spacing: -0.02em;
            text-align: center;
        }
        .apple-products-count {
            font-size: 1rem;
            font-weight: 500;
            color: var(--apple-text-secondary, #86868b);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-filters-wrapper {
                flex-direction: column;
                gap: 1.5rem;
                align-items: center;
            }
            .apple-filter-group {
                width: 100%;
                max-width: 280px;
            }
            .apple-products-title {
                font-size: 2rem;
            }
            .apple-products-icon {
                width: 3rem;
                height: 3rem;
                font-size: 1.25rem;
            }
        }
        
        .apple-products-section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--apple-text, #1d1d1f);
            letter-spacing: 0.01em;
            margin: 2.5rem 0 0.5rem 0;
            font-family: var(--apple-font);
            text-align: left;
        }
        .apple-products-found {
            color: #e74c3c;
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            font-family: var(--apple-font);
        }
        .apple-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.2rem 2.2rem;
            margin-top: 1.5rem;
            margin-bottom: 2rem;
        }
        .apple-product-card {
            background: var(--apple-bg, #fff);
            border-radius: 22px;
            border: 1px solid var(--apple-border, #e5e5e5);
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            min-height: 420px;
            transition: box-shadow 0.2s, transform 0.2s;
            font-family: var(--apple-font);
            position: relative;
        }
        .apple-product-card:hover {
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            transform: translateY(-2px) scale(1.02);
        }
        .apple-product-image {
            width: 100%;
            max-width: 220px;
            height: 140px;
            object-fit: contain;
            border-radius: 16px;
            margin-bottom: 1.2rem;
            background: #f5f5f7;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
        .apple-product-category {
            color: var(--apple-text-secondary, #86868b);
            font-size: 0.98rem;
            font-weight: 500;
            margin-bottom: 0.2rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .apple-product-name {
            color: var(--apple-text, #1d1d1f);
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 0.7rem;
            text-align: center;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .apple-product-price {
            color: var(--apple-text, #1d1d1f);
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.2rem;
        }
        .apple-product-old-price {
            color: #e74c3c;
            font-size: 1rem;
            text-decoration: line-through;
            margin-left: 0.5rem;
        }
        .apple-product-badge {
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.2em 0.7em;
            background: var(--apple-blue, #0071e3);
            color: #fff;
            margin-bottom: 0.7rem;
            display: inline-block;
        }
        .apple-product-status {
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 8px;
            padding: 0.2em 0.7em;
            background: #e5e5e5;
            color: #1d1d1f;
            margin-bottom: 0.7rem;
            display: inline-block;
        }
        .apple-product-status.available {
            background: #34c759;
            color: #fff;
        }
        .apple-product-status.not-available {
            background: #e74c3c;
            color: #fff;
        }
        .apple-product-buy-btn {
            border-radius: 12px;
            font-family: var(--apple-font);
            font-size: 1rem;
            font-weight: 500;
            padding: 0.7rem 1.5rem;
            background: var(--apple-blue, #0071e3);
            color: #fff;
            border: none;
            margin-top: 0.7rem;
            margin-bottom: 0.7rem;
            width: 100%;
            transition: background 0.2s, transform 0.2s;
        }
        .apple-product-buy-btn:hover {
            background: var(--apple-blue-hover, #0077ED);
            transform: translateY(-1px);
        }
        .apple-product-meta {
            display: flex;
            justify-content: space-between;
            width: 100%;
            font-size: 0.98rem;
            color: var(--apple-text-secondary, #86868b);
            margin-top: 0.7rem;
        }
        @media (max-width: 991px) {
            .apple-products-grid {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            }
            .apple-product-card {
                padding: 1.2rem 0.7rem 1rem 0.7rem;
            }
        }
    </style>
    @include('livewire.normal-view.products.view')
    <div class="col-md-5 col-sm-6 offset-md-4 offset-sm-3 mt-4">
        <input type="search" class="form-control" placeholder="Search" wire:model.live.debounce.500ms="search"
            style="border-radius: 30px; height: 50px;">
    </div>
    <div class="apple-filters-container">
        <div class="apple-filters-wrapper">
            <div class="apple-filter-group">
                <label class="apple-filter-label">Categories</label>
                <select name="category" class="apple-filter-select" wire:model.live="category_name">
                <option value="All">All</option>
                @foreach ($product_categories as $category)
                <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                @endforeach
            </select>
        </div>
            <div class="apple-filter-group">
                <label class="apple-filter-label">Ratings</label>
                <select wire:model.live="product_rating" class="apple-filter-select">
                <option value="All">All</option>
                    <option value="1">1 ★</option>
                    <option value="2">2 ★</option>
                    <option value="3">3 ★</option>
                    <option value="4">4 ★</option>
                    <option value="5">5 ★</option>
            </select>
        </div>
            <div class="apple-filter-group">
                <label class="apple-filter-label">Sort By</label>
                <select wire:model.live="sort" class="apple-filter-select">
                <option value="low_to_high">Price: Low to High</option>
                <option value="high_to_low">Price: High to Low</option>
            </select>
        </div>
            <div class="apple-filter-group apple-filter-button-group">
                <label class="apple-filter-label">Clear Filters</label>
                <button type="button" wire:loading.attr='disabled' wire:target='clearFilters' wire:click="clearFilters" class="apple-filter-button">
                    <span wire:target='clearFilters' wire:loading.remove='clearFilters'>
                        <i class="fa-solid fa-arrow-rotate-left"></i> Clear Filters
                    </span>
                    <span wire:target='clearFilters' wire:loading='clearFilters'>
                        <span class="apple-spinner"></span> Clearing...
                    </span>
            </button>
            </div>
        </div>
    </div>
    <div class="apple-products-header">
        <div class="apple-products-icon">
            <i class="fa-solid fa-grid-2"></i>
        </div>
        <h2 class="apple-products-title">PRODUCTS</h2>
        <div class="apple-products-count">{{ $products->count() }} PRODUCTS FOUND.</div>
    </div>
    <div class="container mt-5">
        <div class="apple-products-grid">
            @foreach ($products as $product)
            <div class="apple-product-card">
                <a href="#" class="text-black" data-bs-toggle="modal" data-bs-target="#viewProduct" wire:click="view({{ $product->id }})">
                    <img class="apple-product-image" src="{{ $product->product_image && Storage::exists($product->product_image) ? Storage::url($product->product_image) : ($product->product_image ? url($product->product_image) : asset('images/no-image.png')) }}" alt="{{ $product->product_name }}">
                </a>
                <div class="apple-product-category">{{ $product->product_category->category_name }}</div>
                <div class="apple-product-name" title="{{ $product->product_name }}">{{ $product->product_name }}</div>
                <div class="apple-product-price">
                    ₱{{ number_format($product->product_price, 2, '.', ',') }}
                        @if ($product->product_old_price !== null)
                    <span class="apple-product-old-price">(₱{{ number_format($product->product_old_price, 2, '.', ',') }})</span>
                                 @endif
                            </div>
                <div class="apple-product-status {{ $product->product_status === 'Available' ? 'available' : 'not-available' }}">
                    {{ $product->product_status === 'Available' ? 'AVAILABLE' : 'NOT AVAILABLE' }}
                            </div>
                            @auth
                <button class="apple-product-buy-btn" data-bs-toggle="modal" data-bs-target="#toBuyNow" wire:click="toBuyNow({{ $product->id }})"><i class="fa-solid fa-cart-shopping"></i> Buy Now</button>
                            @else
                <a wire:navigate href="/login" class="apple-product-buy-btn"><i class="fa-solid fa-cart-shopping"></i> Buy Now</a>
                            @endauth
                <div class="apple-product-meta">
                    <span>Sold: {{ $product->product_sold }}</span>
                    <span><i class="fa-solid fa-star"></i> {{ $product->product_rating }}/5 <span class="text-danger">({{ $product->product_votes }})</span></span>
                </div>
            </div>
            @endforeach
        </div>
            @if (!empty($search) && $products->count() === 0)
        <div class="text-center mt-5">
            <i class="fa-regular fa-face-thinking mb-3" style="font-size: 100px;"></i>
                <h4>"{{ $search }}" product not found.</h4>
        </div>
            @elseif($products->count() === 0)
        <div class="text-center mt-5">
            <i class="fa-regular fa-xmark-to-slot mb-3" style="font-size: 100px;"></i>
            <h4>No products found. Come back soon.</h4>
        </div>
        @endif
    </div>
    {{-- <div class="d-flex align-items-center overflow-auto">
        <span class="mx-auto pt-3" id="paginate">
            {{ $products->links('pagination::bootstrap-4') }}</span>
    </div> --}}
    <div class="d-flex mb-2 align-items-center overflow-auto">
        @if($products->count() < $allDisplayProducts)
            <div class="mx-auto" id="sentinel" wire:loading.remove wire:target='loadMore'></div>
        @endif
        <button wire:loading type="button" wire:target='loadMore' class="btn btn-link mx-auto" wire:click="loadMore" id="loadMoreData">
            <span class="spinner-border"></span>
        </button>
        {{-- <a wire:click="loadMore" class="mx-auto btn btn-link" {{ $products->count() >= $allDisplayProducts ||
            $search
            ?
            'hidden' : '' }} id="paginate">
            <span wire:loading.remove>Load more...</span>
            <span wire:loading class="spinner-border"></span>
        </a> --}}
    </div>

    <script>
        let search = '';
        let sentinelObserver = null;
        document.addEventListener('searchData', function(e) {
            search = e.detail.search;
        });

        document.addEventListener('livewire:navigated', function() {
            const sentinel = document.getElementById('sentinel');
            const button = document.getElementById('loadMoreData');
            if(!sentinel) return;

            if(sentinelObserver) {
                sentinelObserver.disconnect();
            }

            sentinelObserver = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting && !search) {
                    button?.click();
                }
            });

            sentinelObserver.observe(sentinel);

        });
    </script>

    @auth
        @livewire('normal-view.orders.buy-now')
    @endauth

</div>
