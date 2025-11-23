@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div style="overflow-x: hidden; width: 100%;">
    @include('livewire.normal-view.products.view')
    @livewire('normal-view.carts.add-to-cart')
    @livewire('normal-view.carts.delete')
    @livewire('normal-view.orders.check-out')
    @livewire('normal-view.orders.buy-now')
    <div class="col-md-5 col-sm-6 offset-md-4 offset-sm-3 mt-4">
        <div class="search-container">
            <div class="position-relative">
                <input type="search" class="form-control" id="searchInput" placeholder="Search available products..."
                    wire:model.live.debounce.300ms="search"
                    style="border-radius: 30px; height: 50px; padding-left: 45px; padding-right: 20px;"
                    autocomplete="off">
                <i class="fas fa-search position-absolute"
                    style="left: 15px; top: 50%; transform: translateY(-50%); color: #6c757d; z-index: 10;"></i>
                @if($search)
                    <button type="button" class="btn btn-link position-absolute"
                        style="right: 10px; top: 50%; transform: translateY(-50%); color: #6c757d; z-index: 10;"
                        wire:click="$set('search', '')">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
    <div class="row d-flex justify-content-center mt-5 pb-3">
        {{-- <div class="col-md-1 col-sm-1 col-3 text-center">
            <label>Show</label>
            <select wire:model.live.debounce.200ms="perPage" class="perPageSelect form-select" id="select-cat">
                <option>15</option>
                <option>20</option>
                <option>25</option>
                <option>35</option>
                <option>45</option>
                <option>50</option>
                <option>100</option>
            </select>
        </div> --}}
        <div class="col-md-2 col-sm-3 col-6 text-center">
            <label for="category">Categories</label>
            <select name="category" id="select-cat" class="form-select" wire:model.live.debounce.200ms="category_name">
                <option value="All">All</option>
                @foreach ($product_categories as $category)
                    <option value="{{ $category->category_name }}">{{ $category->category_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 col-sm-3 col-6 text-center">
            <label for="sort">Ratings</label>
            <select wire:model.live.debounce.200ms="product_rating" class="form-select" id="select-cat">
                <option value="All">All</option>
                <option value="1">1
                    @for ($i = 1; $i <= 5; $i++) @if ($i <= 1) &#9733; @else &#9734; @endif @endfor
                </option>
                <option value="2">2
                    @for ($i = 1; $i <= 5; $i++) @if ($i <= 2) &#9733; @else &#9734; @endif @endfor
                </option>
                <option value="3">3
                    @for ($i = 1; $i <= 5; $i++) @if ($i <= 3) &#9733; @else &#9734; @endif @endfor
                </option>
                <option value="4">4
                    @for ($i = 1; $i <= 5; $i++) @if ($i <= 4) &#9733; @else &#9734; @endif @endfor
                </option>
                <option value="5">5
                    @for ($i = 1; $i <= 5; $i++) @if ($i <= 5) &#9733; @else &#9734; @endif @endfor
                </option>
            </select>
        </div>
        <div class="col-md-2 col-sm-4 col-6 text-center">
            <label for="sort">Sort By</label>
            <select wire:model.live.debounce.200ms="sort" class="form-select" id="select-cat">
                <option value="low_to_high">Price: Low to High</option>
                <option value="high_to_low">Price: High to Low</option>
            </select>
        </div>
        <div class="col-md-3 col-sm-4 col-6 text-center">
            <label for="Clear Filters">Clear Filters</label>
            <button style="height: 40px; color: white !important;" type="button" wire:click="clearFilters"
                class="btn btn-secondary form-control">
                <i class="fa-solid fa-broom-wide"></i> Clear Filters
            </button>
        </div>
    </div>
    @role('user')
    <div class="position-fixed d-none d-sm-block" style="right: 0; margin-top: -180px; z-index: 1;" id="cartIcon">
        <div class="position-relative d-flex justify-content-end mr-5" id="main-cart" x-data="{ open: false }">
            <button type="button" class="btn btn-link cartdropdown position-relative" id="cart-dropdown"
                @click="open = !open" title="View Cart">
                <div class="cart-icon-container">
                    <i class="fa-regular fa-cart-shopping"></i>
                    @if(isset($carts) && $carts->count() > 0)
                        <span class="badge badge-pill badge-danger cart-notification-badge" id="badge-cart">
                            <span class="cart-count">{{ $carts->count() }}</span>
                        </span>
                    @endif
                </div>
            </button>

            <div id="myDiv" class="bg-white border shadow-sm position-absolute cart-dropdown-menu" x-cloak x-show="open"
                @click.outside="open = false" @click.stop>

                <!-- Cart Header -->
                <div class="cart-header">
                    <h4 class="cart-title">
                        <i class="fa-regular fa-cart-shopping"></i> My Cart
                        @if(isset($carts) && $carts->count() > 0)
                            <span class="cart-count-badge">({{ $carts->count() }})</span>
                        @endif
                    </h4>
                </div>

                <hr class="cart-divider">

                <!-- Cart Items -->
                <div class="cart-items-container">
                    @if(!isset($carts) || $carts->count() === 0)
                        <div class="empty-cart">
                            <i class="fa-regular fa-cart-xmark"></i>
                            <p>Your cart is empty.</p>
                        </div>
                    @else
                        @foreach ($carts as $item)
                            <div class="cart-item" key="{{ $item->id }}">

                                <!-- Stock Warning -->
                                @if ($item->quantity > $item->product->product_stock)
                                    <div class="stock-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Only {{ $item->product->product_stock }} available in stock
                                    </div>
                                @endif

                                <!-- Item Content -->
                                <div class="cart-item-content">

                                    <!-- Product Image -->
                                    <div class="product-image-container">
                                        @if ($item->product->product_image && Storage::exists($item->product->product_image))
                                            <img src="{{ Storage::url($item->product->product_image) }}"
                                                alt="{{ $item->product->product_name }}">
                                        @else
                                            <img src="{{ url($item->product->product_image) }}"
                                                alt="{{ $item->product->product_name }}">
                                        @endif

                                        @if ($item->product->product_old_price !== null)
                                            <div class="discount-badge">{{ $item->product->discount }}</div>
                                        @endif
                                    </div>

                                    <!-- Product Details -->
                                    <div class="product-details">
                                        <h6 class="product-name">{{ $item->product->product_name }}</h6>

                                        <!-- Quantity Controls -->
                                        <div class="quantity-controls">
                                            <button class="btn btn-sm btn-outline-secondary quantity-btn" type="button"
                                                onclick="decreaseCartQuantity({{ $item->id }})" title="Decrease Quantity">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <span class="quantity">{{ $item->quantity }}</span>
                                            <button class="btn btn-sm btn-outline-secondary quantity-btn" type="button"
                                                onclick="increaseCartQuantity({{ $item->id }})" title="Increase Quantity">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>

                                        <!-- Price -->
                                        <div class="price-info">
                                            <span
                                                class="current-price">₱{{ number_format($item->product->product_price, 2, '.', ',') }}</span>
                                            @if ($item->product->product_old_price !== null)
                                                <span
                                                    class="old-price">₱{{ number_format($item->product->product_old_price, 2, '.', ',') }}</span>
                                            @endif
                                        </div>

                                        <!-- Subtotal -->
                                        <div class="subtotal">
                                            <strong>Subtotal:
                                                ₱{{ number_format($item->product->product_price * $item->quantity, 2, '.', ',') }}</strong>
                                            @if ($item->product->product_old_price !== null)
                                                <small class="savings">(Save
                                                    ₱{{ number_format(($item->product->product_old_price * $item->quantity) - ($item->product->product_price * $item->quantity), 2, '.', ',') }})</small>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-outline-danger action-btn" type="button"
                                            onclick="deleteCartItem({{ $item->id }})" title="Delete Item">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-primary action-btn" type="button"
                                            onclick="checkoutCartItem({{ $item->id }})" title="Checkout Item">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <style>
                    .product-card .badge-pill {
                        font-size: 0.9rem !important;
                        /* smaller text */
                        padding: 6px 10px !important;
                        position: absolute;
                        bottom: -220px;
                        /* move to lower part */
                        right: 10px;
                        /* align to the right */
                    }
                </style>
                <!-- Cart Footer -->
                @if(isset($carts) && $carts->count() > 0)
                    <div class="cart-footer">
                        <div class="grand-total">
                            <strong>Grand Total: ₱{{ number_format($total, 2, '.', ',') }}</strong>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endrole
    <div class="container">
        <h3 class="mt-5"><i class="fa-light fa-box-open"></i> Products</h3>
        @if ($products->count() === 0)
            <h5 class="text-danger">No products found.</h5>
        @elseif (!empty($search))
            <h5 class="text-danger">{{ $products->count() }} products founded.</h5>
        @else
            <h5 class="text-danger">{{ $allDisplayProducts }} products.</h5>
        @endif
        <hr>
        <div class="row">

            @foreach ($products as $product)
                    <div class="p-1 col-md-3 mt-2 col-sm-4 col-6" wire:key="product-{{ $product->id }}">
                        <div class="card shadow product-card" style="min-width: 50px;">
                            <div style="position: relative;">

                                <a href="#" class="text-black" data-bs-toggle="modal" data-bs-target="#viewProduct"
                                    wire:click="view({{ $product->id }})">
                                    <div class="image-container">
                                        <img class="card-img-top"
                                            src="{{ $product->product_image && Storage::exists($product->product_image) ? Storage::url($product->product_image) : ($product->product_image ? url($product->product_image) : asset('images/no-image.png')) }}"
                                            alt="{{ $product->product_name }}">
                                    </div>
                                </a>
                                <button type="button"
                                    title="@if ($product->favorites->contains('user_id', auth()?->user()?->id)) {{ $product->favorites->count() }} people added this to favorites @else Add to favorites @endif"
                                    class="btn btn-link position-absolute top-0 start-0"
                                    wire:click="addToFavorite({{ $product->id }})">
                                    <h2 class="text-danger"><i
                                            class="{{ $product->favorites->contains('user_id', auth()?->user()?->id) ? 'fas' : 'far' }} fa-heart"></i>
                                    </h2>
                                </button>

                                <div class="pt-2 pr-2"
                                    style="position: absolute; top: 0; right: 0; @if($product->product_old_price !== null) margin-top: 10px; @endif">
                                    @if ($product->product_stock >= 20)
                                        <span
                                            class="badge badge-success badge-pill">{{ number_format($product->product_stock)
                                                                                                                                                                                            }}</span>
                                    @elseif ($product->product_stock)
                                        <span
                                            class="badge badge-warning badge-pill">{{ number_format($product->product_stock)
                                                                                                                                                                                            }}</span>
                                    @else
                                        <span class="badge badge-danger badge-pill">OUT OF STOCK</span>
                                    @endif
                                </div>
                                @if ($product->product_old_price !== null)
                                    <div style="position: absolute; top: 0; right: 0;">
                                        <span class="flag-discount">{{ $product->discount }}</span>
                                    </div>
                                @endif

                            </div>

                            <div class="card-footer text-center mb-3 mt-auto">
                                <a href="#" class="text-black" data-bs-toggle="modal" data-bs-target="#viewProduct"
                                    wire:click="view({{ $product->id }})">
                                    <h6 class="d-inline-block text-secondary font-weight-medium mb-1 text-truncate"
                                        style="max-width: 150px;" title="{{ $product->product_category->category_name }}">
                                        {{ $product->product_category->category_name }}
                                    </h6>
                                    <h5 class="mx-auto font-size-1 font-weight-normal text-capitalize text-truncate"
                                        style="max-width: 150px;" title="{{ $product->product_name }}">
                                        {{ $product->product_name }}
                                    </h5>
                                    <div class="d-block mb-2">
                                        <span class="font-weight-medium">₱{{
                number_format($product->product_price, 2, '.', ',') }}</span>
                                        @if ($product->product_old_price !== null)
                                                                <span class="text-muted text-decoration-line-through text-danger">(₱{{
                                            number_format($product->product_old_price, 2, '.', ',') }})</span>
                                        @endif
                                    </div>
                                    <div class="d-block font-size-1 mb-2">
                                        <span class="font-weight-medium">
                                            @if ($product->product_stock <= 0)
    <td><span class="badge badge-danger">UNAVAILABLE</span></td>
@elseif ($product->product_status === 'Available')
    <td><span class="badge badge-success">AVAILABLE</span></td>
@else
    <td><span class="badge badge-danger">UNAVAILABLE</span></td>
@endif

                                        </span>
                                    </div>
                                </a>
                                @role('user')
                                @if($product->product_status === 'Available' && $product->product_stock > 0)
                                    <button type="button" class="btn btn-warning mt-1 form-control"
                                        wire:click="addToCart({{ $product->id }})" style="color: white !important;"><i
                                            class="fa-solid fa-cart-plus"></i>
                                        Add to Cart</button>

                                    <button type="button" class="btn btn-primary mt-1 form-control btn-block"
                                        wire:click="toBuyNow({{ $product->id }})" style="color: white !important;"><i
                                            class="fa-solid fa-cart-shopping"></i> Buy Now</button>
                                @elseif($product->product_status !== 'Available')
                                    <button class="btn btn-secondary mt-1 form-control" disabled>
                                        <i class="fa-solid fa-ban"></i> Not Available
                                    </button>
                                @else
                                    <button class="btn btn-secondary mt-1 form-control" disabled>
                                        <i class="fa-solid fa-ban"></i> Out of Stock
                                    </button>
                                @endif
                                @endrole
                                @role('admin')
                                <a wire:navigate href="/admin/products" class="btn btn-primary mt-1 form-control btn-block"><i
                                        class="fa-light fa-pen-to-square"></i> Update</a>
                                @endrole

                                <div class="d-flex text-sm sm-text-xs mb-2">
                                    <strong class="pl-2" style="position: absolute; bottom:0; left: 0;">Sold:

                                        {{ $product->product_sold }}
                                    </strong>
                                    {{-- <strong class="pl-2" style="position: absolute; bottom:0; left: 0;">
                                        Sold:
                                        @if ($product->product_sold >= 1000)
                                        {{ number_format($product->product_sold / 1000, 1) }}k
                                        @else
                                        {{ $product->product_sold }}
                                        @endif
                                    </strong> --}}
                                    <span class="font-weight-medium pr-2" style="position: absolute; bottom:0; right: 0;">
                                        <i class="fa-solid fa-star"></i>
                                        <strong>
                                            {{ $product->product_rating }}/5
                                        </strong>
                                        <span class="text-danger">({{ $product->product_votes }})</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
            @if (!empty($search) && $products->count() === 0)
                <span class="text-center">
                    <i class="fa-regular fa-face-thinking mb-3 mt-5" style="font-size: 100px;"></i>
                    <h4 class="text-break">"{{ $search }}" product not found.</h4>
                </span>
            @elseif($products->count() === 0)
                <span class="text-center">
                    <i class="fa-regular fa-xmark-to-slot mb-3 mt-5" style="font-size: 100px;"></i>
                    <h4>No products found comeback soon.</h4>
                </span>
            @endif
        </div>
    </div>
    {{-- <div class="d-flex align-items-center overflow-auto">
        <span class="mx-auto pt-3" id="paginate">
            {{ $products->links('pagination::bootstrap-4') }}</span>
    </div> --}}
    {{-- <div class="d-flex mb-2 align-items-center overflow-auto">
        <a wire:click="loadMorePage" class="mx-auto btn btn-link" {{ $products->count() >= $allDisplayProducts ||
            $search ? 'hidden' : '' }} id="paginate">
            <span wire:loading class="spinner-border"></span><span wire:loading.remove>Load more...</span></a>
    </div> --}}

    <div class="d-flex mb-2 align-items-center overflow-auto">
        @if($products->count() < $allDisplayProducts)
            <div class="mx-auto" id="sentinel" wire:loading.remove wire:target='loadMorePage'>
            </div>
        @endif
        <button wire:loading type="button" wire:target='loadMorePage' class="btn btn-link mx-auto"
            wire:click='loadMorePage' id="loadMoreData">
            <span class="spinner-border"></span>
        </button>
        {{-- <a wire:click="loadMorePage" class="mx-auto btn btn-link" {{ $products->count() >= $allDisplayProducts ||
            $search
            ?
            'hidden' : '' }} id="paginate">
            <span wire:loading.remove>Load more...</span>
            <span wire:loading class="spinner-border"></span>
        </a> --}}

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

            .dropdown-menu .dropdown-item:focus {
                background-color: transparent !important;
                color: black !important;
            }

            .alert-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
                border-radius: 0.375rem;
            }

            /* Smooth Product Card Animations - No Scaling */
            .product-card {
                transition: all 0.2s ease;
                cursor: pointer;
                border: 1px solid #e9ecef;
            }

            .product-card:hover {
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                border-color: #007bff;
            }

            .product-card:active {
                transform: translateY(1px);
                transition: all 0.1s ease;
            }

            /* Smooth Image Animation - No Scaling */
            .image-container {
                overflow: hidden;
                border-radius: 0.375rem 0.375rem 0 0;
            }

            .image-container img {
                transition: opacity 0.2s ease;
                width: 100%;
                height: 200px;
                object-fit: cover;
            }

            .product-card:hover .image-container img {
                opacity: 0.9;
            }

            /* Smooth Text Animation */
            .product-card h5,
            .product-card h6 {
                transition: color 0.2s ease;
            }

            .product-card:hover h5 {
                color: #007bff !important;
            }

            .product-card:hover h6 {
                color: #6c757d !important;
            }

            /* Smooth Button Animations - No Scaling */
            .product-card .btn {
                transition: all 0.2s ease;
            }

            .product-card .btn:hover {
                opacity: 0.8;
            }

            .product-card .btn:active {
                transform: scale(0.98);
                transition: all 0.1s ease;
            }

            /* Simple Click Effect - No Ripple */
            .product-card:active {
                background-color: rgba(0, 123, 255, 0.05);
            }
        </style>

        <script>
            let search = '';
            let sentinelObserver = null;
            document.addEventListener('searchData', function (e) {
                search = e.detail.search;
            });

            document.addEventListener('livewire:navigated', function () {
                const sentinel = document.getElementById('sentinel');
                const button = document.getElementById('loadMoreData');
                if (!sentinel) return;

                if (sentinelObserver) {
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

        <script>
            document.addEventListener('livewire:navigated', () => {

                // Toastr notifications
                Livewire.on('toastr', (event) => {
                    const { type, message } = event.data;
                    toastr[type](message, '', {
                        closeButton: true,
                        "progressBar": true
                    });
                });

                // Alert notifications
                Livewire.on('alert', function (event) {
                    const { title, type, message } = event.alerts;
                    Swal.fire({
                        icon: type,
                        title: title,
                        html: message,
                        showCloseButton: false,
                        showConfirmButton: false
                    })
                });

                // Handle cart refresh
                Livewire.on('addTocartRefresh', function () {
                    console.log('=== CART REFRESH EVENT ===');
                    // Force refresh of cart data
                    setTimeout(() => {
                        if (typeof Livewire !== 'undefined') {
                            const components = Livewire.all();
                            for (let id in components) {
                                const component = components[id];
                                if (component.name && component.name.includes('products.index')) {
                                    console.log('Refreshing products component for cart update...');
                                    component.call('$refresh');
                                    break;
                                }
                            }
                        }
                    }, 100);
                });

                // Handle navigation from orders page
                Livewire.on('navigateFromOrders', function () {
                    console.log('=== NAVIGATED FROM ORDERS PAGE ===');
                    // Clean up any stuck modals
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open');
                    $('.modal').removeClass('show').css('display', 'none');

                    // Force component refresh
                    setTimeout(() => {
                        if (typeof Livewire !== 'undefined') {
                            const components = Livewire.all();
                            for (let id in components) {
                                const component = components[id];
                                if (component.name && component.name.includes('products.index')) {
                                    console.log('Refreshing products component...');
                                    component.call('$refresh');
                                    break;
                                }
                            }
                        }
                    }, 500);
                });

                // Clean up any stuck modals on navigation
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                $('.modal').removeClass('show').css('display', 'none');
            });

            // Global test function for debugging
            window.testProductsFunctionality = function () {
                console.log('=== TESTING PRODUCTS FUNCTIONALITY ===');
                console.log('Livewire available:', typeof Livewire !== 'undefined');

                if (typeof Livewire !== 'undefined') {
                    const components = Livewire.all();
                    console.log('Available components:', Object.keys(components));

                    let productsComponent = null;
                    for (let id in components) {
                        const component = components[id];
                        if (component.name && component.name.includes('products.index')) {
                            productsComponent = component;
                            break;
                        }
                    }

                    if (productsComponent) {
                        console.log('Products component found:', productsComponent);
                        console.log('addToCart method:', typeof productsComponent.addToCart);
                        console.log('toBuyNow method:', typeof productsComponent.toBuyNow);

                        // Test with first available product
                        const addToCartButtons = document.querySelectorAll('button[wire\\:click*="addToCart"]');
                        const buyNowButtons = document.querySelectorAll('button[wire\\:click*="toBuyNow"]');

                        console.log('Add to Cart buttons found:', addToCartButtons.length);
                        console.log('Buy Now buttons found:', buyNowButtons.length);
                    } else {
                        console.log('Products component NOT found!');
                    }
                }

                return {
                    livewire: typeof Livewire !== 'undefined',
                    addToCartButtons: document.querySelectorAll('button[wire\\:click*="addToCart"]').length,
                    buyNowButtons: document.querySelectorAll('button[wire\\:click*="toBuyNow"]').length
                };
            };

            // New Cart Button Functions
            window.increaseCartQuantity = function (itemId) {
                console.log('=== INCREASE QUANTITY CLICKED ===');
                console.log('Item ID:', itemId);

                // Prevent dropdown from closing
                event.stopPropagation();

                // Show loading state
                const button = event.target.closest('button');
                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    button.style.transform = 'scale(0.95)';
                }

                // Make AJAX request to update quantity
                fetch('/cart/increase/' + itemId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Response:', data);
                        if (data.success) {
                            // Update quantity display without page reload
                            updateQuantityDisplay(itemId, 'increase');
                            showSuccessMessage('Quantity updated successfully!');
                        } else {
                            showErrorMessage(data.message || 'Failed to update quantity');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showErrorMessage('Error updating quantity. Please try again.');
                    })
                    .finally(() => {
                        // Reset button state
                        if (button) {
                            button.disabled = false;
                            button.innerHTML = '<i class="fas fa-plus"></i>';
                            button.style.transform = 'scale(1)';
                        }
                    });
            };

            window.decreaseCartQuantity = function (itemId) {
                console.log('=== DECREASE QUANTITY CLICKED ===');
                console.log('Item ID:', itemId);

                // Prevent dropdown from closing
                event.stopPropagation();

                // Show loading state
                const button = event.target.closest('button');
                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    button.style.transform = 'scale(0.95)';
                }

                // Make AJAX request to update quantity
                fetch('/cart/decrease/' + itemId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Response:', data);
                        if (data.success) {
                            // Update quantity display without page reload
                            updateQuantityDisplay(itemId, 'decrease');
                            showSuccessMessage('Quantity updated successfully!');
                        } else {
                            showErrorMessage(data.message || 'Failed to update quantity');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showErrorMessage('Error updating quantity. Please try again.');
                    })
                    .finally(() => {
                        // Reset button state
                        if (button) {
                            button.disabled = false;
                            button.innerHTML = '<i class="fas fa-minus"></i>';
                            button.style.transform = 'scale(1)';
                        }
                    });
            };

            window.deleteCartItem = function (itemId) {
                console.log('=== DELETE ITEM CLICKED ===');
                console.log('Item ID:', itemId);

                // Prevent dropdown from closing
                event.stopPropagation();

                if (confirm('Are you sure you want to remove this item from your cart?')) {
                    // Show loading state
                    const button = event.target.closest('button');
                    if (button) {
                        button.disabled = true;
                        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        button.style.transform = 'scale(0.95)';
                    }

                    // Make AJAX request to delete item
                    fetch('/cart/delete/' + itemId, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            console.log('Response:', data);
                            if (data.success) {
                                // Remove item from display without page reload
                                removeCartItem(itemId);
                                showSuccessMessage('Item removed from cart!');
                            } else {
                                showErrorMessage(data.message || 'Failed to delete item');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showErrorMessage('Error deleting item. Please try again.');
                        })
                        .finally(() => {
                            // Reset button state
                            if (button) {
                                button.disabled = false;
                                button.innerHTML = '<i class="fas fa-trash-alt"></i>';
                                button.style.transform = 'scale(1)';
                            }
                        });
                }
            };

            window.checkoutCartItem = function (itemId) {
                console.log('=== CHECKOUT ITEM CLICKED ===');
                console.log('Item ID:', itemId);

                // Prevent dropdown from closing
                event.stopPropagation();

                // Show loading state
                const button = event.target.closest('button');
                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    button.style.transform = 'scale(0.95)';
                }

                // Call the Livewire checkout method
                @this.call('checkoutSingleItem', itemId);
            };

            // Helper functions for UI updates
            function updateQuantityDisplay(itemId, action) {
                const cartItem = document.querySelector(`[key="${itemId}"]`);
                if (cartItem) {
                    const quantitySpan = cartItem.querySelector('.quantity');
                    if (quantitySpan) {
                        let currentQuantity = parseInt(quantitySpan.textContent);
                        if (action === 'increase') {
                            quantitySpan.textContent = currentQuantity + 1;
                        } else if (action === 'decrease') {
                            if (currentQuantity > 1) {
                                quantitySpan.textContent = currentQuantity - 1;
                            } else {
                                // Item should be removed if quantity becomes 0
                                removeCartItem(itemId);
                                return;
                            }
                        }

                        // Update subtotal
                        updateSubtotal(cartItem);
                    }
                }

                // Update cart count badge
                updateCartCount();
            }

            function removeCartItem(itemId) {
                const cartItem = document.querySelector(`[key="${itemId}"]`);
                if (cartItem) {
                    cartItem.style.transition = 'all 0.3s ease';
                    cartItem.style.transform = 'translateX(-100%)';
                    cartItem.style.opacity = '0';

                    setTimeout(() => {
                        cartItem.remove();
                        updateCartCount();

                        // Check if cart is empty
                        const cartItems = document.querySelectorAll('.cart-item');
                        if (cartItems.length === 0) {
                            showEmptyCart();
                        }
                    }, 300);
                }
            }

            function updateSubtotal(cartItem) {
                const quantitySpan = cartItem.querySelector('.quantity');
                const priceSpan = cartItem.querySelector('.current-price');
                const subtotalSpan = cartItem.querySelector('.subtotal strong');

                if (quantitySpan && priceSpan && subtotalSpan) {
                    const quantity = parseInt(quantitySpan.textContent);
                    const priceText = priceSpan.textContent.replace('₱', '').replace(/,/g, '');
                    const price = parseFloat(priceText);
                    const subtotal = quantity * price;

                    subtotalSpan.textContent = `Subtotal: ₱${subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
                }
            }

            function updateCartCount() {
                const cartItems = document.querySelectorAll('.cart-item');
                const countBadge = document.querySelector('.cart-count');
                const headerCountBadge = document.querySelector('.cart-count-badge');

                if (countBadge) {
                    countBadge.textContent = cartItems.length;
                }

                if (headerCountBadge) {
                    headerCountBadge.textContent = `(${cartItems.length})`;
                }

                // Hide/show badge based on count
                const notificationBadge = document.querySelector('.cart-notification-badge');
                if (notificationBadge) {
                    if (cartItems.length > 0) {
                        notificationBadge.style.display = 'flex';
                    } else {
                        notificationBadge.style.display = 'none';
                    }
                }
            }

            function showEmptyCart() {
                const cartItemsContainer = document.querySelector('.cart-items-container');
                if (cartItemsContainer) {
                    cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <i class="fa-regular fa-cart-xmark"></i>
                        <p>Your cart is empty.</p>
                    </div>
                `;
                }

                // Hide footer
                const cartFooter = document.querySelector('.cart-footer');
                if (cartFooter) {
                    cartFooter.style.display = 'none';
                }
            }

            function showSuccessMessage(message) {
                // Create toast notification
                const toast = document.createElement('div');
                toast.className = 'cart-toast success';
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }

            function showErrorMessage(message) {
                // Create toast notification
                const toast = document.createElement('div');
                toast.className = 'cart-toast error';
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }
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

        <script>
            document.addEventListener('livewire:navigated', function () {
                const cartIcon = document.getElementById('cartIcon');

                if (window.pageYOffset > 85) {
                    cartIcon.style.marginTop = '-270px';
                    cartIcon.style.transition = 'margin-top 0.3s ease-in-out';
                } else {
                    cartIcon.style.transition = 'margin-top 0.3s ease-in-out';
                    cartIcon.style.marginTop = '-180px';
                }
                document.addEventListener('scroll', () => {
                    if (window.scrollY > 85) {
                        cartIcon.style.marginTop = '-270px';
                        cartIcon.style.transition = 'margin-top 0.3s ease-in-out';
                    } else {
                        cartIcon.style.transition = 'margin-top 0.3s ease-in-out';
                        cartIcon.style.marginTop = '-180px';
                    }
                });
            });
        </script>

        <script>
            document.addEventListener('livewire:navigated', function () {
                Livewire.on('closeModalCart', function () {
                    $('#checkOut').modal('hide');
                });
            });
        </script>

    </div>