<div>
    <aside class="main-sidebar sidebar"
        style="background: linear-gradient(180deg, #87ceeb 0%, #ffffff 100%) !important; color: #000; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-height: 100vh; overflow-y: auto;">
        <a wire:navigate href="/admin/dashboard" class="brand-link"
            style="background: #ffffff; color: #000; font-weight: 600; font-size: 1.2rem; padding: 20px; border-bottom: 1px solid #e9ecef; display: flex; justify-content: center; align-items: center;">
            <span class="natura-text">NATURA</span>
            <style>
                .natura-text {
                    font-size: 20px;
                    font-weight: bold;
                    color: #000;
                    /* Adjust color as needed */
                    font-family: Arial, sans-serif;
                    /* You can change the font family */
                    letter-spacing: 2px;
                }
            </style>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" role="menu"
                    style="font-weight: 600;">
                    <li class="nav-item">
                        <a wire:navigate href="/admin/dashboard" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-gauge-max"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a wire:navigate href="/admin/users" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-users"></i>
                            <p>Users</p>
                            @if ($usersCount > 0)
                                <span class="right badge badge-info"
                                    style="background: #e3f2fd; color: #1976d2; border: 1px solid #1976d2;">{{ $usersCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li x-data="{ open: window.location.pathname === '/admin/orders' || window.location.pathname === '/admin/product-sales' || window.location.pathname === '/admin/returns' || window.location.pathname === '/admin/performance-report' || window.location.pathname === '/admin/job-orders'  || window.location.pathname === '/admin/finished-goods' }"
                        class="nav-item" x-bind:class="{ 'menu-open': open }">
                        <a href="#" @click="open = !open" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-hand-pointer"></i>
                            <p>
                                Order Management
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" x-cloak x-show="open" x-transition>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/orders" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-bag-shopping"></i>
                                    <p>
                                        Users Order
                                        <span class="right badge badge-info"></span>
                                    </p>
                                    @if ($ordersCount > 0)
                                        <span class="right badge badge-info">{{ $ordersCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/product-sales" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-database"></i>
                                    <p>
                                        Product Sales
                                        <span class="right badge badge-info"></span>
                                    </p>
                                    @if ($productSalesCount > 0)
                                        <span class="right badge badge-info">{{ $productSalesCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/finished-goods" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-boxes-packing"></i>
                                    <p>Goods Checker</p>
                                </a>
                            </li>


                            <li class="nav-item">
                                <a wire:navigate href="/admin/returns" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-rotate-left"></i>
                                    <p>
                                        Return Requests
                                        @if($pendingReturnsCount > 0)
                                            <span class="right badge badge-warning">{{ $pendingReturnsCount }}</span>
                                        @endif
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/job-orders" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-clipboard-list"></i>
                                    <p>Job Orders</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/performance-report" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-chart-bar"></i>
                                    <p>Performance Management</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li x-data="{ open: window.location.pathname === '/admin/products' || window.location.pathname === '/admin/raw-materials' || window.location.pathname === '/admin/suppliers' || window.location.pathname === '/admin/purchase-orders' || window.location.pathname === '/admin/out-of-stock-tracker' }"
                        class="nav-item" x-bind:class="{ 'menu-open': open }">
                        <a href="#" class="nav-link" style="color: #000;" @click="open = !open">
                            <i class="nav-icon fa-solid fa-hand-pointer"></i>
                            <p>
                                Product Management
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" x-cloak x-show="open" x-transition>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/products" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-box-open"></i>
                                    <p>Products & Categories</p>
                                    @if ($productsCount > 0)
                                        <span class="right badge badge-info">{{ $productsCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/raw-materials" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-boxes"></i>
                                    <p>Raw Materials</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a wire:navigate href="/admin/suppliers" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-truck"></i>
                                    <p>Suppliers</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/purchase-orders" class="nav-link" style="color: #000;">
                                    <i class="nav-icon fa-solid fa-file-invoice"></i>
                                    <p>Purchase Orders</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/out-of-stock-tracker" class="nav-link"
                                    style="color: #000;">
                                    <i class="nav-icon fa-solid fa-exclamation-triangle"></i>
                                    <p>Out of Stock Tracker</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li x-data="{ open: window.location.pathname === '/admin/quality-control' || window.location.pathname === '/admin/quality-control/analytics' || window.location.pathname === '/admin/quality-control/issues' }"
                        class="nav-item" x-bind:class="{ 'menu-open': open }">
                        <a href="#" @click="open = !open" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-clipboard-check"></i>
                            <p>
                                Quality Control
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" x-cloak x-show="open" x-transition>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/quality-control/analytics" class="nav-link"
                                    style="color: #000;">
                                    <i class="nav-icon fa-solid fa-chart-line"></i>
                                    <p>Analytics Dashboard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a wire:navigate href="/admin/quality-control/issues" class="nav-link"
                                    style="color: #000;">
                                    <i class="nav-icon fa-solid fa-exclamation-triangle"></i>
                                    <p>Issue Management</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-header">PAGE MANAGEMENT</li>
                    {{-- <li class="nav-item">
                        <a wire:navigate href="/admin/about"
                            class="nav-link {{ 'admin/about' == request()->path() ? 'active2' : '' }}">
                            <i class="nav-icon fa-solid fa-question"></i>
                            <p>
                                About
                            </p>
                        </a>
                    </li> --}}
                    <li class="nav-item">
                        <a wire:navigate href="/admin/feedbacks" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-comments"></i>
                            <p>
                                Feed Backs
                            </p>
                            @if ($feedbacks > 0)
                                <span class="right badge badge-info">{{ $feedbacks }}</span>
                            @endif
                        </a>
                    </li>
                    {{-- <li class="nav-item menu-close">
                        <a href="#" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-list"></i>
                            <p>
                                List
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="#" class="nav-link" style="color: #000;">
                                    <i class="nav-icon far fa-circle"></i>
                                    <p>List</p>
                                </a>
                            </li>
                        </ul>
                    </li> --}}
                    <li class="nav-header">SETTING MANAGEMENT</li>
                    <li class="nav-item">
                        <a wire:navigate href="/admin/audit-logs" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-clipboard-list"></i>
                            <p>System Audit Logs</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="#" class="nav-link" style="color: #000;">
                            <i class="nav-icon fa-solid fa-gear"></i>
                            <p>
                                Settings
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a wire:navigate href="/profile" class="nav-link" style="color: #000;">
                                    <i class="fa-solid fa-user nav-icon"></i>
                                    <p>My Profile</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" style="color: #000;" data-bs-toggle="modal"
                                    data-bs-target="#logout">
                                    <i class="fa-solid fa-right-from-bracket nav-icon"></i>
                                    <p>Logout</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <nav class="main-header navbar navbar-expand navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" style="color: #000;" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <!-- Notification Center -->
            <li class="nav-item mr-3">
                @livewire('notification-center')
            </li>

            <li class="nav-item mr-3">
                <a class="nav-link pr-0" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false" style="color: #ffffff !important;">
                    <i class="fa-solid fa-mug-hot mr-2"
                        style="color: #ffffff !important;"></i>{{ Auth::user()?->name ?? 'User' }} </a>

                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="left: inherit; right: 10px;">
                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0" style="text-align: left;">Welcome! {{ Auth::user()?->name ?? 'User'
                            }}
                        </h6>
                    </div>
                    <a wire:navigate href="/profile" class="dropdown-item">
                        <i class="fa fa-user mr-2"></i>
                        <span>My profile</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logout">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </li>
        </ul>
    </nav>
    <div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Are you sure you want to logout?</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span class="float-right" aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    After you logout you will redirect to login page.
                </div>
                <div class="modal-footer">
                    <button type="button" wire:click="logout" class="btn btn-danger" wire:target="logout"
                        wire:loading.attr="disabled">
                        <span wire:target="logout" wire:loading.remove><i
                                class="fa-solid fa-arrow-right-from-bracket"></i>Yes, Logout</span>
                        <span wire:target="logout" wire:loading><span class="spinner-border spinner-border-sm"></span>
                            Logging out...</span>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden logout form as fallback -->
    <form id="logout-form" method="POST" action="/logout" style="display: none;">
        @csrf
    </form>

    <script>
        // Global logout function
        window.performLogout = function () {
            console.log('Performing logout from sidebar');

            // First try to use the hidden form
            const form = document.getElementById('logout-form');
            if (form) {
                console.log('Submitting logout form');
                form.submit();
            } else {
                // Fallback to GET logout route
                console.log('Using GET logout route');
                window.location.href = '/logout';
            }
        }

        document.addEventListener('livewire:navigated', function () {
            const links = document.querySelectorAll('.nav-link');

            links.forEach(link => {
                if (link.getAttribute('href') === window.location.pathname) {
                    link.classList.add('active2');
                }
            })
        });

        // Handle logout success event
        document.addEventListener('livewire:init', function () {
            Livewire.on('logout-success', function () {
                console.log('Logout successful, redirecting to login page');
                // Force redirect to login page
                window.location.href = '/login';
            });
        });

        // Fallback logout function
        function performLogout() {
            console.log('Performing logout via form submission');
            const form = document.getElementById('logout-form');
            if (form) {
                form.submit();
            } else {
                // Ultimate fallback
                window.location.href = '/login';
            }
        }

        // Add timeout fallback for logout if Livewire fails
        document.addEventListener('livewire:init', function () {
            let logoutTimeout;

            // Listen for logout button clicks
            document.addEventListener('click', function (e) {
                if (e.target.closest('button[wire\\:click="logout"]')) {
                    console.log('Logout button clicked, setting timeout fallback');
                    // Set a timeout to trigger fallback if Livewire doesn't work
                    logoutTimeout = setTimeout(function () {
                        console.log('Logout timeout - Livewire method may have failed, using fallback');
                        performLogout();
                    }, 3000); // 3 second timeout
                }
            });

            // Clear timeout if logout is successful
            Livewire.on('logout-success', function () {
                if (logoutTimeout) {
                    clearTimeout(logoutTimeout);
                    logoutTimeout = null;
                }
            });
        });
    </script>

    <style>
        .main-sidebar {
            background: rgb(0, 195, 255) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border: none !important;
            box-shadow: none !important;
        }

        .brand-link {
            background: transparent !important;
            border-bottom: none !important;
            padding: 1.5rem;
        }

        .brand-text {
            color: #f5f5f7 !important;
            font-size: 20px;
            font-weight: 500;
            letter-spacing: -0.01em;
        }

        .nav-header {
            color: rgb(255, 0, 0) !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 1rem 1.5rem 0.5rem 1.5rem !important;
            background: none !important;
            border: none !important;
            margin: 0 !important;
        }

        .nav-link {
            color: #000 !important;
            font-size: 14px;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 0;
            margin: 0;
            transition: background-color 0.2s ease;
        }

        .nav-link:hover {
            background: #f8f9fa !important;
            color: #000 !important;
        }

        .nav-link.active2 {
            background: #e3f2fd !important;
            color: rgb(0, 128, 255) !important;
            font-weight: 600;
        }

        .nav-link i {
            font-size: 14px;
            opacity: 1;
            width: 20px;
            text-align: center;
            color: #1976d2 !important;
        }

        .badge {
            font-size: 11px;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            background: var(--apple-blue) !important;
        }

        .nav-treeview {
            margin-left: 1rem;
            border-left: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-treeview .nav-link {
            padding-left: 2rem;
        }


        /* Simple sidebar styles */
        .main-sidebar {
            background: linear-gradient(180deg, #87ceeb 0%, #ffffff 100%) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-right: 1px solid #e9ecef;
        }

        /* Ensure all sidebar text is black */
        .main-sidebar,
        .main-sidebar *,
        .main-sidebar .nav-link,
        .main-sidebar .nav-link p,
        .main-sidebar .brand-text,
        .main-sidebar .user-panel,
        .main-sidebar .user-panel * {
            color: #000 !important;
        }

        /* Simple brand link */
        .brand-link {
            background: #ffffff !important;
            border-bottom: 1px solid #e9ecef !important;
            transition: none;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            padding: 20px !important;
        }

        .brand-link:hover {
            background: #f8f9fa !important;
        }

        .brand-image {
            width: 70px;
            height: 70px;
        }

        /* Blue icons to match admin theme */
        .main-sidebar .nav-icon,
        .main-sidebar .nav-link i,
        .main-sidebar .fas,
        .main-sidebar .fa-solid,
        .main-sidebar .fa-light,
        .main-sidebar .fa-regular,
        .main-sidebar .right i,
        .main-sidebar .fa-angle-left,
        .main-sidebar .fa-angle-down {
            color: #1976d2 !important;
        }

        /* Hover effect for icons */
        .main-sidebar .nav-link:hover i,
        .main-sidebar .nav-link:hover .nav-icon {
            color: #1565c0 !important;
        }

        /* Navbar header user name styling */
        .navbar-nav .nav-link {
            color: #ffffff !important;
        }

        .navbar-nav .nav-link i {
            color: #ffffff !important;
        }

        .navbar-nav .nav-link:hover {
            color: #f0f0f0 !important;
        }

        .navbar-nav .nav-link:hover i {
            color: #f0f0f0 !important;
        }

        /* Navigation items styling */
        .nav-header {
            color: #6c757d !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.5px !important;
            padding: 1rem 1.5rem 0.5rem 1.5rem !important;
            background: none !important;
            border: none !important;
            margin: 0 !important;
        }

        .nav-link {
            color: #000 !important;
            font-weight: 500 !important;
            padding: 12px 20px;
            margin: 0;
            border-radius: 0;
            transition: background-color 0.2s ease;
        }

        .nav-link:hover {
            background: #f8f9fa !important;
        }

        .nav-link.active2 {
            background: #e3f2fd !important;
            color: #1976d2 !important;
            border-left: 3px solid #1976d2;
        }

        /* Simple user panel */
        .user-panel {
            background: #ffffff;
            border-top: 1px solid #e9ecef;
            margin: 0;
            padding: 15px;
        }

        .user-panel .image {
            padding: 0;
            position: relative;
        }

        .user-panel .image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #e9ecef;
        }

        .user-name-highlight {
            color: #000 !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
        }

        /* Simple settings section */
        .nav-item.menu-open>.nav-link {
            background: #e3f2fd !important;
            color: #1976d2 !important;
            border-left: 3px solid #1976d2;
        }

        .nav-treeview {
            margin-left: 0;
            border-left: 1px solid #e9ecef;
        }

        .nav-treeview .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-treeview .nav-link::before {
            content: '';
            position: absolute;
            left: -2px;
            top: 0;
            height: 100%;
            width: 2px;
            background: #e3f2fd;
        }

        .nav-treeview .nav-link:hover::before {
            background: #e3f2fd;
        }

        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        /* Dropdown menu styling */
        .dropdown-menu {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
        }

        .dropdown-item {
            border-radius: 5px;
            margin: 2px 5px;
        }

        .dropdown-item:hover {
            background: #e3f2fd !important;
            color: #000 !important;
        }

        /* Enhanced Welcome Message and Button Styles */
        .sidebar .user-panel .info a {
            color: #2c3e50 !important;
            font-weight: 700 !important;
            font-size: 1.1rem;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: inline-block;
            width: auto;
            margin: 5px 0;
        }

        .sidebar .user-panel .info a:hover {
            background: #f8f9fa;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Button Styles */
        .btn {
            font-weight: 600 !important;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: #1976d2 !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-secondary {
            background: #6c757d !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-danger {
            background: #dc3545 !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .btn:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }


        /* Save Changes button specific styles */
        .btn-save {
            background: #28a745 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }


        /* Loading spinner styles */
        .spinner-border {
            margin-right: 8px;
        }

        /* Modal styles */
        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header,
        .modal-footer {
            border: none;
        }


        /* Simple NATURA Logo */
        #branding-ajm {
            font-size: 1.2rem !important;
            font-weight: 600 !important;
            color: #000 !important;
        }

        .brand-link {
            padding: 15px 20px !important;
            display: flex !important;
            align-items: center !important;
            gap: 15px !important;
            background: #ffffff !important;
            margin: 15px !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05) !important;
        }

        .brand-image {
            width: 70px !important;
            height: 70px !important;
        }
    </style>

    <script>
        // Keep dropdowns open when navigating to sub-pages
        document.addEventListener('livewire:navigated', function () {
            // Update dropdown states based on current path
            const currentPath = window.location.pathname;

            // Order Management dropdown
            const orderManagementDropdown = document.querySelector('[x-data*="admin/orders"]');
            if (orderManagementDropdown) {
                const isOrderManagementOpen = currentPath.includes('/admin/orders') ||
                    currentPath.includes('/admin/product-sales') ||
                    currentPath.includes('/admin/returns') ||
                    currentPath.includes('/admin/performance-report') ||
                    currentPath.includes('/admin/job-orders');
                orderManagementDropdown._x_dataStack[0].open = isOrderManagementOpen;
            }

            // Product Management dropdown
            const productManagementDropdown = document.querySelector('[x-data*="admin/products"]');
            if (productManagementDropdown) {
                const isProductManagementOpen = currentPath.includes('/admin/products') ||
                    currentPath.includes('/admin/raw-materials') ||
                    currentPath.includes('/admin/suppliers') ||
                    currentPath.includes('/admin/purchase-orders') ||
                    currentPath.includes('/admin/out-of-stock-tracker');
                productManagementDropdown._x_dataStack[0].open = isProductManagementOpen;
            }

            // Quality Control dropdown
            const qualityControlDropdown = document.querySelector('[x-data*="admin/quality-control"]');
            if (qualityControlDropdown) {
                const isQualityControlOpen = currentPath.includes('/admin/quality-control');
                qualityControlDropdown._x_dataStack[0].open = isQualityControlOpen;
            }
        });
    </script>
</div>