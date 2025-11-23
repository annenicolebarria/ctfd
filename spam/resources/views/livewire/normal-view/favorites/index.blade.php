<div>
    @include('livewire.normal-view.products.view')
    @livewire('normal-view.carts.add-to-cart')
    @livewire('normal-view.orders.buy-now')
    <div class="container-md">
        <h3 class="mt-5"><i class="fa-light fa-heart"></i> My Favorites</h3>
        <hr>
        <div class="apple-products-grid">
            @forelse ($allFavorites as $favorite)
                <div class="apple-product-card">
                    <a href="#" class="text-black" data-bs-toggle="modal" data-bs-target="#viewProduct"
                        wire:click="view({{ $favorite->product->id }})">
                        <img class="apple-product-image"
                            src="{{ Storage::exists($favorite->product->product_image) ? Storage::url($favorite->product->product_image) : url($favorite->product->product_image) }}"
                            alt="{{ $favorite->product->product_name }}">
                    </a>
                    <div class="apple-product-category">{{ $favorite->product->product_category->category_name }}</div>
                    <div class="apple-product-name" title="{{ $favorite->product->product_name }}">
                        {{ $favorite->product->product_name }}
                    </div>
                    <div class="apple-product-price">
                        ₱{{ number_format($favorite->product->product_price, 2, '.', ',') }}
                        @if ($favorite->product->product_old_price !== null)
                            <span
                                class="apple-product-old-price">(₱{{ number_format($favorite->product->product_old_price, 2, '.', ',') }})</span>
                        @endif
                    </div>
                    <div
                        class="apple-product-status {{ $favorite->product->product_status === 'Available' ? 'available' : 'not-available' }}">
                        {{ $favorite->product->product_status === 'Available' ? 'AVAILABLE' : 'NOT AVAILABLE' }}
                    </div>
                    @auth
                        <button class="apple-product-buy-btn" data-bs-toggle="modal" data-bs-target="#toBuyNow"
                            wire:click="toBuyNow({{ $favorite->product->id }})"><i class="fa-solid fa-cart-shopping"></i> Buy
                            Now</button>
                    @else
                        <a wire:navigate href="/login" class="apple-product-buy-btn"><i class="fa-solid fa-cart-shopping"></i>
                            Buy Now</a>
                    @endauth
                    <div class="apple-product-meta">
                        <span>Sold: {{ $favorite->product->product_sold }}</span>
                        <span><i class="fa-solid fa-star"></i> {{ $favorite->product->product_rating }}/5 <span
                                class="text-danger">({{ $favorite->product->product_votes }})</span></span>
                    </div>
                </div>
            @empty
                <div class="text-center mt-5">
                    <i class="fa-regular fa-face-thinking mb-3" style="font-size: 100px;"></i>
                    <h4>No favorites found.</h4>
                </div>
            @endforelse
        </div>
    </div>
    <div class="d-flex mb-2 align-items-center overflow-auto">
        @if ($allFavorites->count() < $allFavoritesData)
            <div class="mx-auto" id="sentinel" wire:loading.remove wire:target='loadMorePages'>
            </div>
        @endif
        <button wire:loading type="button" class="btn btn-link mx-auto" wire:click='loadMorePages' id="loadMoreData"
            wire:target='loadMorePages'>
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


    <style>
        #product_name {

            text-transform: capitalize;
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
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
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
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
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

    <script>
        document.addEventListener('livewire:load', function () {
            const sentinel = document.getElementById('sentinel');
            const button = document.getElementById('loadMoreData');

            if (!sentinel) return; // ✅ Prevents error when sentinel doesn't exist

            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    button?.click();
                }
            });

            observer.observe(sentinel);
        });

    </script>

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
                    ,
                });
            });

            Livewire.on('alert', function (event) {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    showConfirmButton: false,
                    icon: type,
                    title: title,
                    html: message
                });
            });

            Livewire.on('closeModal', function () {
                $("#addToCart").modal('hide');
                $("#toBuyNow").modal('hide');
            });
        });

    </script>


    {{-- @if (session('message'))
    <script>
        toastr.options = {
            "progressBar": true,
            "closeButton": true,
        }
        toastr.success("{{ session('message') }}");
    </script>
    @endif --}}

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