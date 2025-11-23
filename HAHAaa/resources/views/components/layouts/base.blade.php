<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Web | {{ $title ?? 'Not Set' }}</title>
    <meta property="og:title" content="My Web | {{ $title ?? 'Not Set' }}">
    <meta property="og:description"
        content="A powerful, real-time eCommerce platform designed for simplicity and speed. Seamlessly manage products, process orders, and track inventory with instant updates. Whether you're a small business or a growing enterprise, our user-friendly interface makes online selling effortless — no technical expertise required.">
    <meta property="og:image" content="https://e-commerce.smctgroup.ph/images/slide1.jpg">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="NATURA E-Commerce Web App">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.2.0/css/all.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Poppins:400,600,700|Montserrat:400,600,700&display=swap">
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.0/css/all.css">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.0/css/sharp-solid.css">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.0/css/sharp-regular.css">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.0/css/sharp-light.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.13/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://adminlte.io/docs/3.2/assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet"
        href="https://adminlte.io/docs/3.2/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="https://adminlte.io/docs/3.2/assets/css/docs.css">
    <link rel="stylesheet" href="https://adminlte.io/docs/3.2/assets/css/highlighter.css">
    <link rel="stylesheet" href="https://adminlte.io/docs/3.2/assets/css/adminlte.min.css">
    <script data-navigate-once src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    @vite(['resources/js/app.js', 'resources/css/app.css'])

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    @livewireStyles


    <!-- Custom JS -->
    <script src="{{ asset('js/custom.js') }}" defer></script>
</head>

<body
    style="background: var(--socia-bg); font-family: var(--socia-font); color: var(--socia-dark); overflow-x: hidden;">

    @role('admin')
        <div class="wrapper" style="max-height: 100vh; overflow-y: hidden;">
            @livewire('layouts.sidebar')
            <div class="content-wrapper px-4 py-2"
                style="max-height: 84vh; overflow-y: auto; background: var(--socia-bg);">
                <div class="content-header"></div>
                <hr>
                <div class="content px-2">
                    {{ $slot ?? '' }}
                </div>
            </div>
        </div>
    @else
        @if (!request()->is('verification/*/*'))
            @livewire('layouts.navbar')
        @endif
        <div class="container-fluid px-0">
            <div class="container py-4">
                {{ $slot ?? '' }}
            </div>
        </div>
    @endrole

    {{-- Modals are included in individual views as needed --}}

    <script data-navigate-once src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script data-navigate-once src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script data-navigate-once src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.13/dist/sweetalert2.min.js"></script>
    <script data-navigate-once src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script data-navigate-once
        src="https://adminlte.io/docs/3.2/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <script data-navigate-once src="https://adminlte.io/docs/3.2/assets/js/adminlte.min.js"></script>
    <script data-navigate-once src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- ✅ Fixed Countdown -->
    <script>
        document.addEventListener('alpine:init', () => {
            window.countdownTimer = (iso) => ({
                endsAt: iso ? new Date(iso).getTime() : null,
                timeLeft: 'Calculating...',
                finished: false,
                timer: null,

                fmt(n) {
                    return n.toString().padStart(2, '0');
                },

                updateTime() {
                    if (!this.endsAt) {
                        this.timeLeft = 'No timer set';
                        return;
                    }

                    const diff = this.endsAt - Date.now();

                    if (diff <= 0) {
                        this.timeLeft = 'Completed';
                        this.finished = true;
                        clearInterval(this.timer);
                        return;
                    }

                    const h = Math.floor(diff / 3600000);
                    const m = Math.floor((diff % 3600000) / 60000);
                    const s = Math.floor((diff % 60000) / 1000);

                    this.timeLeft = `${this.fmt(h)}h ${this.fmt(m)}m ${this.fmt(s)}s remaining`;
                },

                start() {
                    if (this.timer) clearInterval(this.timer);
                    this.updateTime();
                    this.timer = setInterval(() => this.updateTime(), 1000);
                }
            });

            // Store to handle reinitializing timers after Livewire morphs
            Alpine.store('timers', {
                reinitAll() {
                    document.querySelectorAll('[x-data*="countdownTimer"]').forEach(el => {
                        if (!el.__x) Alpine.initTree(el);
                    });
                }
            });
        });
    </script>

    @livewireScripts
    @livewireScriptConfig

<script>
function reinitScripts() {
    console.log("🔁 Reinitializing scripts...");

    // Reinitialize Bootstrap tooltips
    if (typeof bootstrap !== "undefined") {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    }

    // ✅ Reinitialize Alpine.js safely for CDN builds
    if (window.Alpine) {
        document.querySelectorAll('[x-data]').forEach(el => {
            if (!el.__x) Alpine.initTree(el);
        });
        console.log("✅ Alpine components reinitialized");
    }

    // Optional: Rebind custom Livewire clicks (for debug)
    document.querySelectorAll('button[wire\\:click]').forEach(btn => {
        btn.addEventListener('click', e => {
            console.log('Rebound click:', btn);
        });
    });
}

// ✅ Run after Livewire first loads
document.addEventListener("livewire:load", reinitScripts);

// ✅ Run after every Livewire navigation
document.addEventListener("livewire:navigated", reinitScripts);
</script>
    <script>
document.addEventListener('livewire:load', () => {
    Livewire.hook('morph.updated', () => Alpine.store('timers')?.reinitAll());
});

document.addEventListener('update-countdown', (e) => {
    const { order_id, ends_at } = e.detail;
    if (!ends_at) return;

    // wait for Livewire DOM to settle
    setTimeout(() => {
        const el = document.querySelector(`[wire\\:key="job-order-${order_id}"] [x-data*='countdownTimer']`);
        if (el && el.__x) {
            el.__x.$data.endsAt = new Date(ends_at).getTime();
            el.__x.$data.finished = false;
            el.__x.$data.start();

            // visual confirmation
            el.style.transition = 'transform 0.25s ease';
            el.style.transform = 'scale(1.1)';
            setTimeout(() => el.style.transform = 'scale(1)', 200);
        } else {
            // fallback: reinit Alpine on this element
            Alpine.store('timers')?.reinitAll();
        }
    }, 150);
});
</script>




    <!-- Simplified Modal Manager Script -->
    <script src="{{ asset('js/simplified-modal-manager.js') }}"></script>
    <script>
        // Simplified modal manager initialization
        document.addEventListener('livewire:navigated', function() {
            console.log('=== NAVIGATION DETECTED ===');
            console.log('Current URL:', window.location.href);
            
            // Check if navigating to products page
            if (window.location.href.includes('/products')) {
                console.log('=== NAVIGATING TO PRODUCTS PAGE ===');
                // Dispatch event to products page for special handling
                if (typeof Livewire !== 'undefined') {
                    Livewire.dispatch('navigateFromOrders');
                }
            }
        });
    </script>
    
    <!-- Notifications Script -->
    <script src="{{ asset('js/notifications.js') }}"></script>

    <script>
        document.addEventListener('livewire:init', () => {
            console.log('=== LIVEWIRE INITIALIZED IN BASE LAYOUT ===');
            console.log('Livewire version:', Livewire.version);
            console.log('Available components:', Object.keys(Livewire.all()));
            
            // Toastr event listener
            Livewire.on('alert', (event) => {
                console.log('Alert event received:', event);
                const { type, title, message } = event;
                
                if (type === 'success') {
                    toastr.success(message, title);
                } else if (type === 'error') {
                    toastr.error(message, title);
                } else if (type === 'warning') {
                    toastr.warning(message, title);
                } else if (type === 'info') {
                    toastr.info(message, title);
                }
            });
            
            // Toastr event listener (alternative)
            Livewire.on('toastr', (event) => {
                console.log('Toastr event received:', event);
                const { type, message } = event;
                
                if (type === 'success') {
                    toastr.success(message);
                } else if (type === 'error') {
                    toastr.error(message);
                } else if (type === 'warning') {
                    toastr.warning(message);
                } else if (type === 'info') {
                    toastr.info(message);
                }
            });
        });
    </script>
   <!-- Existing countdown timer + reinit script -->

<!-- ✅ Add this NEW block BELOW the countdown script, before </body> -->
<script>
document.addEventListener('update-countdown', (e) => {
    const { order_id, ends_at } = e.detail;
    if (!ends_at) return;

    const container = document.querySelector(`[wire\\:key="job-order-${order_id}"] [x-data*="countdownTimer"]`);

    if (container && container.__x) {
        container.__x.$data.endsAt = new Date(ends_at).getTime();
        container.__x.$data.finished = false;
        container.__x.$data.start();

        // Optional pulse effect to indicate update
        container.style.transition = 'color 0.3s ease, transform 0.2s ease';
        container.style.transform = 'scale(1.05)';
        setTimeout(() => container.style.transform = 'scale(1)', 200);
    }
});
</script>



</body>

@unlessrole('admin')
<footer class="bg-dark text-light py-4" onload="updateTime()" style="margin-top: 60px;">
    <div class="container-fluid">
        <div class="container">
            <div class="row p-2">
            <div class="col-md-4">
                <h5>NATURA Company</h5>
                <p>Your trusted partner in dental and manufacturing solutions, providing quality products and services.</p>
            </div>

            <div class="col-md-4">
                <h5>Contact Us</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-map-marker-alt"></i> Filinvest Technology Park, Ciudad de Calamba, Punta, Calamba, Philippines</li>
                    <li><i class="fas fa-phone"></i> Phone: 0917 186 5354</li>
                    <li><i class="fas fa-envelope"></i> Email: mydummy.2022.2023@gmail.com</li>
                </ul>
            </div>

            <div class="col-md-4 text-center">
                <h5>Follow Us</h5>
                <ul class="list-inline social-icons">
                    <li class="list-inline-item">
                        <a href="https://facebook.com/1down" id="facebook" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://twitter.com" id="twitter" target="_blank">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://youtube.com" id="youtube" target="_blank">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://gmail.com" id="gmail" target="_blank">
                            <i class="fab fa-google"></i>
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="https://instagram.com" id="instagram" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p style="font-size: 12px;" class="text-center mt-3">Current date and time: <span
                        class="border-bottom"><span id="date"></span>
                        <span id="time"></span></span></p>
                <hr>
                <p>&copy; 2024 - 2025 <strong>LANCE MICHO IBIG</strong>. All rights reserved.</p>
            </div>
        </div>
        </div>
    </div>
</footer>
@endunlessrole

<div class="back-to-top">
    <button type="button" id="button" onclick="backToTop()" class="btn">
        <i class="fas fa-arrow-up"></i>
    </button>
</div>
<script>
    document.addEventListener('livewire:navigated', function() {
        const backToTopButton = document.getElementById('button');

        window.addEventListener('scroll', function() {
            if (backToTopButton) {
                if (window.scrollY > 400) {
                    backToTopButton.style.bottom = "30px";
                } else {
                    backToTopButton.style.bottom = "-50px";
                }
            }
        });

        if (window.pageYOffset > 400) {
            backToTopButton.style.bottom = "30px";
        } else {
            backToTopButton.style.bottom = "-50px";
        }
    });
</script>

<script>
    function backToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>
<script>
    function updateTime() {
        const dateEl = document.getElementById("date");
        const timeEl = document.getElementById("time");

        if (!dateEl || !timeEl) return; // prevents null error

        const now = new Date();
        const daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        const monthsOfYear = ["January", "February", "March", "April", "May", "June", "July", "August",
            "September", "October", "November", "December"];

        const dayOfWeek = daysOfWeek[now.getDay()];
        const month = monthsOfYear[now.getMonth()];
        const dayOfMonth = now.getDate();
        const year = now.getFullYear();

        const dateString = `${dayOfWeek} - ${month} ${dayOfMonth}, ${year}`;
        const timeString = now.toLocaleTimeString();

        dateEl.innerHTML = dateString;
        timeEl.innerHTML = timeString;
    }

    setInterval(updateTime, 1000);
</script>




<style>
    :root {
        --apple-bg: #ffffff;
        --apple-text: #1d1d1f;
        --apple-secondary: #86868b;
        --apple-blue: #0071e3;
        --apple-radius: 12px;
        --apple-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
        color: var(--apple-text);
        background: var(--apple-bg);
        line-height: 1.47059;
        font-weight: 400;
        letter-spacing: -0.022em;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .content-wrapper {
        background: var(--apple-bg);
        padding: 2rem;
    }

    .content-header h1 {
        color: var(--apple-text);
        font-size: 40px;
        font-weight: 600;
        letter-spacing: -0.003em;
        margin-bottom: 1rem;
    }

    hr {
        border: none;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        margin: 1.5rem 0;
    }

    .main-footer {
        background: #f5f5f7;
        color: var(--apple-secondary);
        font-size: 12px;
        padding: 1rem 2rem;
        border: none;
        box-shadow: none;
    }

    .main-footer a {
        color: var(--apple-blue);
        text-decoration: none;
    }

    .main-footer a:hover {
        text-decoration: underline;
    }

    /* Ensure footer stays at bottom and extends full width */
    .container-fluid.px-0 {
        flex: 1;
    }
    
    footer {
        margin-top: auto;
        position: relative;
        width: 100%;
        left: 0;
        right: 0;
    }



    .ring {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 150px;
        height: 150px;
        background: transparent;
        border: 3px solid #3c3c3c;
        border-radius: 50%;
        text-align: center;
        line-height: 150px;
        font-family: sans-serif;
        font-size: 20px;
        color: #fff000;
        letter-spacing: 4px;
        text-transform: uppercase;
        text-shadow: 0 0 10px #fff000;
        box-shadow: 0 0 20px rgba(0, 0, 0, .5);
    }

    .ring:before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        width: 100%;
        height: 100%;
        border: 3px solid transparent;
        border-top: 3px solid #fff000;
        border-right: 3px solid #fff000;
        border-radius: 50%;
        animation: animateC 2s linear infinite;
    }

    .ring2 {
        display: block;
        position: absolute;
        top: calc(50% - 2px);
        left: 50%;
        width: 50%;
        height: 4px;
        background: transparent;
        transform-origin: left;
        animation: animate 2s linear infinite;
    }

    .ring2:before {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #fff000;
        top: -6px;
        right: -8px;
        box-shadow: 0 0 20px #fff000;
    }

    @keyframes animateC {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes animate {
        0% {
            transform: rotate(45deg);
        }

        100% {
            transform: rotate(405deg);
        }
    }

    .active2 {
        background-color: #597da0 !important;
        color: whitesmoke !important;
    }

    #branding-natura {
        color: #ff0000 !important; /* Red text */
        background: none !important; /* No background */
        padding: 0 !important;
        text-decoration: none !important;
    }
</style>

<script>
    function updateTime() {
        const dateEl = document.getElementById("date");
        const timeEl = document.getElementById("time");

        if (!dateEl || !timeEl) return; // prevents null error

        const now = new Date();
        const daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        const monthsOfYear = ["January", "February", "March", "April", "May", "June", "July", "August",
            "September", "October", "November", "December"];

        const dayOfWeek = daysOfWeek[now.getDay()];
        const month = monthsOfYear[now.getMonth()];
        const dayOfMonth = now.getDate();
        const year = now.getFullYear();

        const dateString = `${dayOfWeek} - ${month} ${dayOfMonth}, ${year}`;
        const timeString = now.toLocaleTimeString();

        dateEl.innerHTML = dateString;
        timeEl.innerHTML = timeString;
    }

    setInterval(updateTime, 1000);
</script>


<script>
    toastr.options = {
        "preventDuplicates": true,
        "preventOpenDuplicates": true,
    };
</script>






</html>
