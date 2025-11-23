<div>
    <style>
        .logo-gradient {
            background: linear-gradient(90deg, #4CAF50, #8BC34A, #FFEB3B, #FF9800, #FF5722, #9C27B0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 300% 300%;
            animation: gradient 8s ease infinite;
            font-weight: 800;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Navigation item spacing and alignment */
        .navbar-nav-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 1.5rem;
            text-align: center;
        }

        /* Active state styling */
        .nav-link.active2 {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
        }

        /* Hover effect */
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
        }

        /* Apple-style navigation */
        .navbar {
            background: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border: none !important;
            box-shadow: none !important;
        }

        .navbar-brand img {
            height: 44px;
            width: auto;
            opacity: 1;
        }

        .nav-link {
            color: #f5f5f7 !important;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: -0.01em;
            padding: 0.5rem 1rem;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #87CEEB !important;
            opacity: 1;
            background: none !important;
        }

        .nav-link.active2 {
            color: #87CEEB !important;
            background: none !important;
            font-weight: 500;
        }

        .nav-link i {
            font-size: 14px;
            opacity: 0.8;
        }

        .profile-dropdown-btn h6 {
            color: #f5f5f7;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: -0.01em;
        }

        .dropdown-menu {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border: none;
            border-radius: 12px;
            padding: 8px;
        }

        .dropdown-item {
            color: #f5f5f7;
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .dropdown-item:hover {
            background: rgb(0, 140, 255);
            color: #f5f5f7;
        }

        .dropdown-divider {
            border-color: rgb(0, 140, 255);
            margin: 4px 0;
        }

        /* 🔹 Burger (hamburger) button */
        .navbar-toggler {
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.05);
            padding: 0.5rem 0.7rem;
            border-radius: 8px;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .navbar-toggler i {
            color: #f5f5f7;
            font-size: 1.4rem;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .navbar-toggler:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .navbar-toggler:hover i {
            color: #87CEEB;
            transform: scale(1.1);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* 🔹 Change icon from bars to X when open */
        .navbar-toggler.collapsed i::before {
            content: "\f0c9";
            /* fa-bars */
        }

        .navbar-toggler:not(.collapsed) i::before {
            content: "\f00d";
            /* fa-xmark */
        }

        /* 🔹 Mobile navbar background when expanded */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(0, 0, 0, 0.85);
                backdrop-filter: saturate(180%) blur(20px);
                -webkit-backdrop-filter: saturate(180%) blur(20px);
                border-radius: 12px;
                margin-top: 0.5rem;
                padding: 1rem;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            }

            .navbar-nav .nav-item {
                margin: 0.3rem 0;
            }

            .nav-link {
                text-align: center;
                width: 100%;
                border-radius: 6px;
                transition: background 0.2s ease;
            }

            .nav-link:hover {
                background: rgba(255, 255, 255, 0.1);
            }

            /* Center dropdown on small screens */
            .dropdown {
                text-align: center;
                margin-top: 0.5rem;
            }
        }
    </style>
    <nav class="navbar navbar-expand-lg socia-navbar"
        style="background: #23272e !important; border-radius: var(--socia-radius); box-shadow: var(--socia-shadow);">

        <!-- Brand -->
        <a href="/" class="navbar-brand d-flex align-items-center">
            <span class="natura-text">NATURA</span>
        </a>
        <style>
            .natura-text {
                font-size: 20px;
                font-weight: bold;
                color: white;
                /* Adjust color as needed */
                font-family: Arial, sans-serif;
                /* You can change the font family */
                letter-spacing: 2px;
            }
        </style>

        <!-- Burger / Toggler -->
        <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
            aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars"></i>
        </button>

        @if (Auth::check())
            <livewire:normal-view.carts.cart-count />
        @endif

        <!-- Collapsible Menu -->
        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav mx-auto p-3 navbar-nav-item" style="font-weight: 600;">
                <li class="nav-item p-2">
                    <a wire:navigate class="nav-link text-white text-center" href="/"><i class="fa-light fa-house"></i>
                        Home</a>
                </li>

                @if (auth()->check())
                    <li class="nav-item p-2">
                        <a wire:navigate class="nav-link text-white text-center" href="/products"><i
                                class="fa-light fa-box-open"></i> Products</a>
                    </li>

                    @role('user')
                    <li class="nav-item p-2">
                        <a wire:navigate class="nav-link text-white text-center" href="/orders"><i
                                class="fa-light fa-bag-shopping"></i> My Orders</a>
                    </li>
                    <li class="nav-item p-2">
                        <a wire:navigate class="nav-link text-white text-center" href="/carts"><i
                                class="fa-light fa-shopping-cart"></i> My Carts</a>
                    </li>
                    <li class="nav-item p-2">
                        <a wire:navigate class="nav-link text-white text-center" href="/favorites"><i
                                class="fa-light fa-heart"></i> My Favorites</a>
                    </li>
                    @endrole
                @else
                    <li class="nav-item p-2">
                        <a wire:navigate class="nav-link text-white text-center" href="/view-products"><i
                                class="fa-light fa-box-open"></i> View Products</a>
                    </li>
                @endif

                <li class="nav-item p-2">
                    <a wire:navigate class="nav-link text-white text-center" href="/feedbacks"><i
                            class="fa-light fa-comment-dots"></i> Your Feedback</a>
                </li>
                <li class="nav-item p-2">
                    <a wire:navigate class="nav-link text-white text-center" href="/testimonials"><i
                            class="fa-light fa-users"></i> Testimonials</a>
                </li>
                <li class="nav-item p-2">
                    <a wire:navigate class="nav-link text-white text-center" href="/about-us"><i
                            class="fa-light fa-building"></i> About Us</a>
                </li>
            </ul>

            <!-- Profile Dropdown -->
            <div class="dropdown me-5">
                <button type="button" class="nav-link text-white text-center profile-dropdown profile-dropdown-btn ms-5"
                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    style="background:none; border:none;">
                    <h6>
                        @if (auth()->check())
                            <i class="fa-light fa-hand-wave"></i> Welcome, {{ auth()->user()?->name ?? 'User' }}
                        @else
                            <i class="fa-light fa-hand-wave"></i> Welcome, Visitors
                        @endif
                    </h6>
                </button>
                <div class="dropdown-menu dropdown-menu-right" id="dropdown-setting"
                    aria-labelledby="dropdownMenuButton">
                    @if (auth()->check())
                        <a wire:navigate class="nav-link p-3" href="/profile">
                            <i class="fa-light fa-user"></i>&nbsp;
                            <span>My Profile</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="nav-link p-3" onclick="performLogout(); return false;">
                            <i class="fa-light fa-right-from-bracket"></i>&nbsp;
                            <span>Logout</span>
                        </a>
                    @else
                        <a wire:navigate class="nav-link p-3" href="/login">
                            <i class="fa-light fa-right-to-bracket"></i>&nbsp;
                            <span>Login</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a wire:navigate class="nav-link p-3" href="/register">
                            <i class="fa-light fa-user-plus"></i>&nbsp;
                            <span>Register</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>


    <div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="logoutLongTitle"
        aria-hidden="true">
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
                        wire:loading.attr="disabled" onclick="performLogout(); return false;">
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

    <style>
        .modal-backdrop {
            z-index: 1 !important;
        }
    </style>

    <script>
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

        // Global logout function
        window.performLogout = function () {
            console.log('Performing logout');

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

        // Alias for compatibility
        function performLogout() {
            window.performLogout();
        }
    </script>
</div>