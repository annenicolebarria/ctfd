<?php
session_start();

// allow coming from admin without redirect
if (isset($_SESSION['admin_logged_in']) && !isset($_GET['fromAdmin'])) {
    header("Location: admin.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Canteen System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="container nav">
            <div class="brand">
                <div class="logo">
                    <img src="img/logo.png" alt="Canteen System Logo" width="50" height="50">
                </div>
                <div class="brand-text">
                    <div style="font-weight:700">Canteen System</div>
                    <div class="subtext">San Mateo Senior High School</div>
                </div>
            </div>
            <button class="burger" id="burgerBtn">☰</button>
            <div class="nav-links" id="navbarLinks">
                <button data-nav="home" class="active">Home</button>
                <button data-nav="announcement">Announcement</button>
                <button data-nav="menu">Menu</button>
                <button data-nav="history">History</button>
                <button id="loginBtn">Login</button>
            </div>

        </div>
    </header>

    <div class="container">
        <!-- Pages (hash-based) -->
        <div id="home" class="page active">
            <div class="hero">
                <div class="left">
                    <h1>San Mateo School Canteen</h1>
                    <p>Order your favorite meals easily — ready for recess or lunch!</p>
                    <div class="cta">
                        <button class="btn btn-landing" data-nav="menu">CLICK HERE TO ORDER NOW</button>

                    </div>
                </div>
            </div>
        </div>
        <!-- 🥗 Featured Menu (Auto from Menu) -->
        <section class="featured-menu">
            <h2>Featured Menu</h2>
            <p style="text-align:center;color:#555;">Check out some of our delicious offerings!</p>

            <div class="featured-scroll-container">
                <button id="scrollLeft" class="scroll-btn">&#10094;</button>

                <div id="featuredMenuList" class="menu-preview"></div>

                <button id="scrollRight" class="scroll-btn">&#10095;</button>
            </div>

            <div style="text-align:center;margin-top:20px;">
                <button class="btn btn-primary" data-nav="menu">View Full Menu</button>
            </div>
        </section>




    </div>
    <script>
        // Wait for main app to initialize, then render featured menu
        function initFeaturedMenu() {
            const featuredMenuList = document.getElementById("featuredMenuList");
            if (!featuredMenuList) return;

            function getMenuData() {
                // First try to get from window._canteen (exposed by main app)
                if (window._canteen && window._canteen.menu) {
                    return window._canteen.menu;
                }

                // Fallback to sessionStorage
                try {
                    const data = sessionStorage.getItem('canteen_menu');
                    return data ? JSON.parse(data) : [];
                } catch {
                    return [];
                }
            }

            function renderFeaturedMenu() {
                const menuItems = getMenuData();

                if (menuItems.length === 0) {
                    // Try again after a short delay if menu not loaded yet
                    setTimeout(renderFeaturedMenu, 100);
                    return;
                }

                // Pick 8 featured items from different categories
                const featured = menuItems.slice(0, 15);

                featuredMenuList.innerHTML = featured.map(item => `
        <div class="menu-item" data-id="${item.id}" style="cursor:pointer;transition:transform 0.2s;">
          <img src="${item.image || 'img/default-food.jpg'}" alt="${item.name}" 
               style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:8px">
          <h4 style="margin:8px 0;font-size:16px;color:#333;">${item.name}</h4>
          <p style="color:#1e4db7;font-weight:600;margin:4px 0;">₱${Number(item.price).toFixed(2)}</p>
          <p style="color:#666;font-size:13px;margin:4px 0;">${item.displayCat || item.cat}</p>
          ${item.soldOut ? '<span style="color:#e74c3c;font-size:12px;font-weight:500;">Sold Out</span>' : ''}
        </div>
      `).join('');

                // Add hover effect and click handlers
                featuredMenuList.querySelectorAll(".menu-item").forEach(el => {
                    el.addEventListener("mouseenter", () => {
                        el.style.transform = "translateY(-4px)";
                    });
                    el.addEventListener("mouseleave", () => {
                        el.style.transform = "translateY(0)";
                    });

                    // Click to navigate to menu
                    el.addEventListener("click", () => {
                        const navBtn = document.querySelector('[data-nav="menu"]');
                        if (navBtn) {
                            navBtn.click();
                            setTimeout(() => {
                                const id = el.dataset.id;
                                const target = document.querySelector(`#menuList [data-id="${id}"]`);
                                if (target) {
                                    target.scrollIntoView({ behavior: "smooth", block: "center" });
                                }
                            }, 300);
                        }
                    });
                });
            }

            // Initial render
            renderFeaturedMenu();
        }

        // Run after main app loads
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(initFeaturedMenu, 200);
            });
        } else {
            setTimeout(initFeaturedMenu, 200);
        }
    </script>
    <script>
        function initFeaturedMenu() {
            const featuredMenuList = document.getElementById("featuredMenuList");
            if (!featuredMenuList) return;

            function getMenuData() {
                if (window._canteen && window._canteen.menu) return window._canteen.menu;
                try {
                    const data = sessionStorage.getItem("canteen_menu");
                    return data ? JSON.parse(data) : [];
                } catch {
                    return [];
                }
            }

            function renderFeaturedMenu() {
                const menuItems = getMenuData();
                if (menuItems.length === 0) {
                    setTimeout(renderFeaturedMenu, 100);
                    return;
                }

                const featured = menuItems.slice(0, 15);
                featuredMenuList.innerHTML = featured.map(item => `
      <div class="menu-item" data-id="${item.id}">
        <img src="${item.image || 'img/default-food.jpg'}" alt="${item.name}" 
             style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:8px">
        <h4 style="margin:8px 0;font-size:16px;color:#333;">${item.name}</h4>
        <p style="color:#1e4db7;font-weight:600;margin:4px 0;">₱${Number(item.price).toFixed(2)}</p>
        <p style="color:#666;font-size:13px;margin:4px 0;">${item.displayCat || item.cat}</p>
        ${item.soldOut ? '<span style="color:#e74c3c;font-size:12px;font-weight:500;">Sold Out</span>' : ''}
      </div>
    `).join('');

                featuredMenuList.querySelectorAll(".menu-item").forEach(el => {
                    el.addEventListener("mouseenter", () => (el.style.transform = "translateY(-4px)"));
                    el.addEventListener("mouseleave", () => (el.style.transform = "translateY(0)"));
                    el.addEventListener("click", () => {
                        const navBtn = document.querySelector('[data-nav="menu"]');
                        if (navBtn) {
                            navBtn.click();
                            setTimeout(() => {
                                const id = el.dataset.id;
                                const target = document.querySelector(`#menuList [data-id="${id}"]`);
                                if (target) target.scrollIntoView({ behavior: "smooth", block: "center" });
                            }, 300);
                        }
                    });
                });
            }

            // Add scroll button behavior
            const scrollLeftBtn = document.getElementById("scrollLeft");
            const scrollRightBtn = document.getElementById("scrollRight");

            scrollLeftBtn?.addEventListener("click", () => {
                featuredMenuList.scrollBy({ left: -300, behavior: "smooth" });
            });

            scrollRightBtn?.addEventListener("click", () => {
                featuredMenuList.scrollBy({ left: 300, behavior: "smooth" });
            });

            renderFeaturedMenu();
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", () => setTimeout(initFeaturedMenu, 200));
        } else {
            setTimeout(initFeaturedMenu, 200);
        }
    </script>


    <!-- Introducing Section -->
    <section class="intro-section">
        <div class="intro-content">
            <div class="intro-text">
                <h2>INTRODUCING</h2>
                <p>
                    By partnering with <strong>San Mateo School Canteen</strong>, students can enjoy
                    nutritious and delicious meals that help them succeed both inside and outside the classroom.
                </p>

                <div class="intro-stats">
                    <div class="stat-box">
                        <h3>2,000+</h3>
                        <p>Meals Served</p>
                    </div>
                    <div class="stat-box">
                        <h3>500+</h3>
                        <p>Students Served</p>
                    </div>
                </div>
            </div>

            <div class="intro-image">
                <img src="img/logo.png" alt="Canteen Staff Serving Food">
            </div>
        </div>
    </section>

    <!-- What We Provide Section -->
    <section class="provide-section">
        <h2>WHAT WE PROVIDE</h2>
        <div class="provide-cards">
            <div class="provide-card">
                <div class="icon">
                    <img src="img/convenience.png" alt="Convenience Icon" />
                </div>
                <h3>Convenience</h3>
                <p>
                    The Canteen System makes lunch ordering simple and fast. Parents and students
                    can choose meals in advance through an easy-to-use app — we’ll handle the rest!
                </p>
            </div>

            <div class="provide-card">
                <div class="icon">
                    <img src="img/choices.png" alt="Empowering Choices Icon" />
                </div>
                <h3>Empowering Choices</h3>
                <p>
                    Enjoy tasty, nutritious options at affordable prices.
                    Everyone deserves delicious meals without breaking the bank.
                </p>
            </div>

            <div class="provide-card">
                <div class="icon">
                    <img src="img/mealplans.png" alt="Tailored Meal Plans Icon" />
                </div>
                <h3>Tailored Meal Plans</h3>
                <p>
                    From pre-packed meals to full cafeteria service,
                    we ensure every dining experience promotes health, efficiency, and satisfaction.
                </p>
            </div>
        </div>
    </section>



    <!-- 📢 ANNOUNCEMENT PAGE -->
    <div id="announcement" class="page">
        <section class="card">
            <h3>Announcements</h3>
            <div id="announcementFeed" style="margin-top:12px;"></div>
        </section>
    </div>



    <div id="menu" class="page">
        <div class="grid">
            <div>
                <section class="card">
                    <div style="display:flex;gap:8px;align-items:center;justify-content:space-between">
                        <h3 style="margin:0">Menu</h3>
                        <div>
                            <select id="categoryFilter">
                                <option value="all">All</option>
                                <option value="ready">Ready to Eat Good</option>
                                <option value="bread">Bread/Pastry</option>
                                <option value="beverage">Beverages</option>
                                <option value="cooked">Cooked Food</option>
                            </select>
                        </div>
                    </div>
                    <!-- Search bar -->
                    <div style="margin-top:8px">
                        <input id="menuSearch" type="text" placeholder="Search menu..."
                            style="width:100%;padding:8px;border-radius:8px;border:1px solid rgba(0,0,0,0.1)">
                    </div>
                    <div id="menuList" class="menu-list" style="margin-top:12px"></div>
                </section>

                <button id="goToCartBtn" class="go-to-cart">
                    <img src="img/cart.png" alt="Cart" />
                    <span>Go to Cart</span>
                </button>



                <section class="card" style="margin-top:12px">
                    <h4>How to order</h4>
                    <ol style="margin:8px 0 0 18px;color:var(--muted)">
                        <li>Select item & quantity</li>
                        <li>Choose pickup time</li>
                        <li>Place order — cash on pickup</li>
                    </ol>
                </section>
            </div>

            <aside id="cartSection" class="cart card">

                <h3>Cart</h3>
                <div id="cartItems"></div>

                <div class="total" id="cartTotalWrap" style="display:none">
                    <div>Total</div>
                    <div id="cartTotal">₱0.00</div>
                </div>

                <!-- Payment Method (text only) -->
                <div style="margin-top:10px;">
                    <span style="font-weight:bold;">Payment Method:</span> Cash on Pickup
                </div>

                <div style="margin-top:10px; display:flex; gap:8px;">
                    <select id="pickupTime">
                        <option value="recess">Recess</option>
                        <option value="lunch">Lunch</option>
                    </select>
                    <button id="placeOrder" class="btn btn-primary">Review</button>
                </div>
            </aside>

        </div>
    </div>

    <div id="history" class="page">
        <section class="card">
            <h3>Order History</h3>
            <div id="historyList" style="margin-top:12px"></div>
        </section>
    </div>

    <div id="deleteModal"
        style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;z-index:1000;">
        <div
            style="background:#fff;padding:20px;border-radius:8px;max-width:300px;width:90%;text-align:center; display:flex; flex-direction:column; align-items:center;">
            <p>Are you sure you want to delete this history order?</p>
            <div style="margin-top:16px;display:flex;justify-content:center;gap:12px;width:100%;">
                <button id="confirmDelete" class="btn btn-primary">Yes</button>
                <button id="cancelDelete" class="btn btn-primary">No</button>
            </div>
        </div>
    </div>
    </section>
    </div>




    <!-- Login / Signup Modal -->
    <div id="authModal" class="auth-modal" style="display:none;">
        <div class="auth-content">
            <span class="close">&times;</span>

            <!-- Login Form -->
            <form id="loginForm" class="auth-form">
                <h3>Login</h3>
                <input type="text" name="username" placeholder="Username or Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn btn-primary">Login</button>
                <p style="margin-top:8px;font-size:14px;">
                    Don't have an account?
                    <span id="showSignup" style="color:red;cursor:pointer;">Sign Up!</span>
                </p>
            </form>

            <!-- Signup Form -->
            <form id="signupForm" class="auth-form" style="display:none;">
                <h3>Sign Up</h3>
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="text" name="lrn" placeholder="LRN" required>
                <select name="grade_level" required>
                    <option value="" disabled selected>Select Grade Level</option>
                    <option value="11">Grade 11</option>
                    <option value="12">Grade 12</option>
                </select>
                <input type="text" name="section" placeholder="Section" required>
                <button type="submit" class="btn btn-primary">Sign Up</button>
                <p style="margin-top:8px;font-size:14px;">
                    Already have an account?
                    <span id="showLogin" style="color:red;cursor:pointer;">Login!</span>
                </p>
            </form>
        </div>
    </div>

    </div>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const isAdmin = localStorage.getItem("canteen_admin") === "true";
            const stay = localStorage.getItem("stay_index_admin") === "true";
            const fromAdmin = new URLSearchParams(window.location.search).get("fromAdmin");
            const path = window.location.pathname || "";
            const isOnAdmin = path.includes("admin.php");

            // 🚫 Stop redirect loop
            if (isAdmin && !isOnAdmin && !stay && !fromAdmin) {
                console.log("Admin logged in — redirecting to admin panel once");
                window.location.replace("admin.php");
            } else {
                console.log(" Admin allowed to stay on index page");
            }
        });

    </script>



    <!-- 🧩 Admin Login Modal (Fixed IDs) -->
    <div id="adminLoginModal" class="modal">
        <div class="modal-content" style="position: relative;">
            <button id="closeAdminModal" style="
        position: absolute;
        top: 10px;
        right: 12px;
        background: none;
        border: none;
        font-size: 22px;
        font-weight: bold;
        color: #555;
        cursor: pointer;
        transition: color 0.2s ease;
    ">✕</button>

            <h3 style="margin-top: 0;">Admin Login</h3>
            <label>Username</label>
            <input id="adminUsername" type="text" placeholder="Enter username" />
            <label>Password</label>
            <input id="adminPassword" type="password" placeholder="Enter password" />

            <div style="margin-top: 10px; display: flex; gap: 10px; justify-content: flex-end;">
                <button id="adminLoginBtn" class="btn btn-primary">Login</button>
            </div>
        </div>
    </div>


    </main>

    <div class="toast-wrap" id="toasts"></div>
    <footer>
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <div class="footer-brand">
                        <img src="img/logo.png" alt="Logo">
                        <div class="footer-brand-text">Canteen System</div>
                    </div>
                    <p class="footer-description">
                        San Mateo Senior High School's official canteen ordering system. Order meals easily for
                        recess
                        or lunch.
                    </p>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#menu">View Menu</a></li>
                        <li><a href="#history">Order History</a></li>
                        <!-- Change this line -->
                        <li><a href="#" id="openAdmin">Admin Panel</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Information</h4>
                    <ul>
                        <li><a href="#">How to Order</a></li>
                        <li><a href="#">Payment Methods</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>School Hours</h4>
                    <ul>
                        <li style="color: #d1d5db; font-size: 14px;">Recess: 9:00 AM - 9:20 AM</li>
                        <li style="color: #d1d5db; font-size: 14px;">Lunch: 2:40 PM - 3:00 PM</li>
                        <li style="margin-top: 12px;">
                            <span class="status-badge">All High School Student</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-text">
                    © 2025 San Mateo Senior High School Canteen. All rights reserved.
                </div>
                <div class="footer-bottom-links">
                    <a href="#">Terms of Service</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Support</a>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const openAdmin = document.getElementById('openAdmin');
                const adminModal = document.getElementById('adminLoginModal');
                const closeAdminModalBtn = document.getElementById('closeAdminModal');
                const adminLoginBtn = document.getElementById('adminLoginBtn');
                const adminUsername = document.getElementById('adminUsername');
                const adminPassword = document.getElementById('adminPassword');

                // 🟢 Open modal
                openAdmin?.addEventListener('click', (e) => {
                    e.preventDefault();
                    adminModal.style.display = 'flex';
                });

                // 🔴 Close modal
                const closeAdminModal = () => {
                    adminModal.style.display = 'none';
                    if (adminUsername) adminUsername.value = '';
                    if (adminPassword) adminPassword.value = '';
                };

                closeAdminModalBtn?.addEventListener('click', closeAdminModal);

                // Click outside to close
                window.addEventListener('click', (e) => {
                    if (e.target === adminModal) closeAdminModal();
                });

                // 🧩 Admin Login with Backend Validation
                adminLoginBtn?.addEventListener('click', async (e) => {
                    e.preventDefault();
                    const user = adminUsername.value.trim();
                    const pass = adminPassword.value.trim();

                    // Validate inputs
                    if (!user || !pass) {
                        window.toast('⚠️ Please enter username and password');
                        return;
                    }

                    const formData = new FormData();
                    formData.append('username', user);
                    formData.append('password', pass);

                    try {
                        const res = await fetch("backend/admin_login.php", {
                            method: "POST",
                            body: formData
                        });

                        const json = await res.json();

                        if (json.status === 'success') {
                            localStorage.setItem('canteen_admin', 'true');
                            localStorage.setItem('admin_data', JSON.stringify(json.admin));

                            window.toast('✅ Welcome, Admin!');
                            closeAdminModal();

                            setTimeout(() => {
                                window.location.href = 'admin.php';
                            }, 500);
                        } else {
                            window.toast('⚠️ ' + json.message);
                        }
                    } catch (err) {
                        console.error('Login error:', err);
                        window.toast('🚫 Server error. Please try again later.');
                    }
                });
            });
        </script>

        <!-- 🧭 Modal Styles -->
        <style>
            .modal {
                display: none;
                position: fixed;
                z-index: 999;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.45);
                justify-content: center;
                align-items: center;
            }

            .modal-content {
                background: white;
                padding: 24px;
                border-radius: 12px;
                width: 320px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
        </style>

        <script>
            // 🧭 Header scroll transparency
            document.addEventListener("DOMContentLoaded", () => {
                const header = document.querySelector("header");
                const home = document.getElementById("home");

                function updateHeader() {
                    if (!home) return;
                    const homeBottom = home.offsetTop + home.offsetHeight;
                    const scrollY = window.scrollY;

                    if (scrollY < homeBottom - 100) {
                        header.classList.remove("scrolled");
                    } else {
                        header.classList.add("scrolled");
                    }
                }

                window.addEventListener("scroll", updateHeader);
                window.addEventListener("load", updateHeader);
            });
        </script>

        <!-- 🧩 Toast Notification -->
        <script>
            function toast(message) {
                const wrap = document.getElementById("toasts");
                if (!wrap) return;

                const el = document.createElement("div");
                el.className = "toast";
                el.textContent = message;

                wrap.appendChild(el);

                setTimeout(() => el.classList.add("show"), 10);

                setTimeout(() => {
                    el.classList.remove("show");
                    setTimeout(() => el.remove(), 300);
                }, 3000);
            }
            window.toast = toast;
        </script>

        <style>
            .toast-wrap {
                position: fixed;
                bottom: 20px;
                right: 20px;
                display: flex;
                flex-direction: column;
                gap: 8px;
                z-index: 2000;
            }

            .toast {
                background: #333;
                color: #fff;
                padding: 10px 16px;
                border-radius: 6px;
                opacity: 0;
                transform: translateY(20px);
                transition: all 0.3s ease;
                font-size: 14px;
            }

            .toast.show {
                opacity: 1;
                transform: translateY(0);
            }
        </style>

        <div id="toasts" class="toast-wrap"></div>

        <!-- 🧠 Prevent unwanted redirect -->
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const isAdmin = localStorage.getItem("canteen_admin") === "true";
                const stay = localStorage.getItem("stay_index_admin") === "true";
                const fromAdmin = new URLSearchParams(window.location.search).get("fromAdmin");

                if (isAdmin && fromAdmin === "true") {
                    window.history.replaceState({}, document.title, "index.php");
                    localStorage.setItem("stay_index_admin", "true");
                    console.log("🟢 Staying on Home as Admin");
                }

                if (isAdmin && stay) {
                    console.log("✅ Admin allowed to stay on home page");
                    return;
                }
            });
        </script>

        <!-- 🧩 Main JS -->
        <script src="script.js"></script>

        <!-- 🔔 Announcements via WebSocket -->
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const feed = document.querySelector("#announcementFeed");
                if (!feed) return;

                // Retry until loadAnnouncements is ready
                const retry = setInterval(() => {
                    if (typeof loadAnnouncements === "function") {
                        clearInterval(retry);
                        console.log("✅ loadAnnouncements is ready — running now.");
                        loadAnnouncements();
                    }
                }, 100);

                // Connect WebSocket
                const ws = new WebSocket("ws://localhost:8080");

                ws.onopen = () => console.log("✅ Connected to WebSocket server");

                ws.onmessage = (event) => {
                    const data = JSON.parse(event.data);

                    const html = `
            <div style="padding:12px;border:1px solid #ddd;border-radius:8px;margin-bottom:10px;">
                <div style="white-space:pre-wrap;">${data.text}</div>
                <small style="color:#777;">${data.date}</small>
            </div>
        `;

                    // Add newest message on top
                    feed.insertAdjacentHTML("afterbegin", html);
                };
            });
        </script>



        <!--  Modal Styles -->
        <style>
            .modal {
                display: none;
                position: fixed;
                z-index: 999;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.45);
                justify-content: center;
                align-items: center;
            }

            .modal-content {
                background: white;
                padding: 24px;
                border-radius: 12px;
                width: 320px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
        </style>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const header = document.querySelector("header");
                const home = document.getElementById("home");

                function updateHeader() {
                    if (!home) return; // safety check
                    const homeBottom = home.offsetTop + home.offsetHeight;
                    const scrollY = window.scrollY;

                    // ✅ Transparent lang habang nasa loob ng #home
                    if (scrollY < homeBottom - 100) {
                        header.classList.remove("scrolled");
                    } else {
                        header.classList.add("scrolled");
                    }
                }

                window.addEventListener("scroll", updateHeader);
                window.addEventListener("load", updateHeader);
            });
        </script>
    </footer>

    <script>
        function toast(message) {
            const wrap = document.getElementById("toasts");
            if (!wrap) return;

            const el = document.createElement("div");
            el.className = "toast";
            el.textContent = message;

            wrap.appendChild(el);

            setTimeout(() => {
                el.classList.add("show");
            }, 10);

            setTimeout(() => {
                el.classList.remove("show");
                setTimeout(() => el.remove(), 300);
            }, 3000);
        }
        window.toast = toast;
    </script>

    <style>
        .toast-wrap {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 2000;
        }

        .toast {
            background: #333;
            color: #fff;
            padding: 10px 16px;
            border-radius: 6px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    <div id="toasts"></div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Prevent redirect back to admin page once already home
            const isAdmin = localStorage.getItem("canteen_admin") === "true";
            const stay = localStorage.getItem("stay_index_admin") === "true";
            const fromAdmin = new URLSearchParams(window.location.search).get("fromAdmin");

            if (isAdmin && fromAdmin === "true") {
                // Clean URL (remove ?fromAdmin)
                window.history.replaceState({}, document.title, "index.php");
                localStorage.setItem("stay_index_admin", "true");
                console.log(" Staying on Home as Admin");
            }

            if (isAdmin && stay) {
                console.log(" Admin allowed to stay on home page");
                return;
            }
        });
    </script>

    <!-- 1. Main JS -->
    <script src="script.js"></script>

    <!-- 2. WebSocket + loadAnnouncements -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const feed = document.querySelector("#announcementFeed");
            if (!feed) return;

            // Retry until loadAnnouncements is ready
            const retry = setInterval(() => {
                if (typeof loadAnnouncements === "function") {
                    clearInterval(retry);
                    console.log(" loadAnnouncements is ready — running now.");
                    loadAnnouncements();
                }
            }, 100);

            // Connect to the WebSocket server
            const ws = new WebSocket("ws://localhost:8080");

            ws.onopen = () => {
                console.log("✅ Connected to WebSocket server");
            };

            ws.onmessage = (event) => {
                const data = JSON.parse(event.data);

                const html = `
            <div style="padding:12px;border:1px solid #ddd;border-radius:8px;margin-bottom:10px;">
                <div style="white-space:pre-wrap;">${data.text}</div>
                <small style="color:#777;">${data.date}</small>
            </div>
        `;

                // Add newest message on top
                feed.insertAdjacentHTML("afterbegin", html);
            };
        });
    </script>


</body>

</html>