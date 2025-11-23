<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin Panel — Canteen System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="#manageMenu" class="sidebar-link">
            <span>Manage Menu</span>
        </a>
        <a href="#incomingOrdersSection" class="sidebar-link">
            <span>Incoming Orders</span>
        </a>
        <a href="#trackSalesSection" class="sidebar-link">
            <span>Track Sales</span>
        </a>
        <a href="#userManagementSection" class="sidebar-link">
            <span>User Management</span>
        </a>
        <a href="#announcementPanelSection" class="sidebar-link">
            <span>Announcement Panel</span>
        </a>
        <a href="#orderHistorySection" class="sidebar-link">
            <span>Order History</span>
        </a>
        <a href="#" id="logoutBtnSidebar" class="bottom">
            <span>Log out</span>
        </a>
    </aside>

    <header class="admin-header">
        <div class="container">
            <h2>Canteen System — Admin Dashboard</h2>
            <a href="index.php?fromAdmin=true" id="homeBtn">Home</a>
        </div>
    </header>

    <main class="container" style="margin-top: 100px;">
        <!-- Manage Menu -->
        <section class="card" id="manageMenu">
            <h3>Manage Menu</h3>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <input id="itemName" placeholder="Item name" />
                <input id="itemPrice" placeholder="Price" style="width:120px" />
                <select id="itemCategory">
                    <option value="ready">Ready to Eat Good</option>
                    <option value="bread">Bread/Pastry</option>
                    <option value="beverage">Beverages</option>
                    <option value="cooked">Cooked Food</option>
                </select>
                <input id="itemImage" type="file" accept="image/*" />
                <button id="addItem" class="btn btn-primary">Add</button>
            </div>
            <div id="manageList" style="margin-top:12px;"></div>
        </section>

        <!-- Incoming Orders -->
        <section class="card" id="incomingOrdersSection" style="margin-top:20px;">
            <h3>Incoming Orders</h3>
            <div id="incomingOrders"></div>
        </section>

        <!-- User Management -->
        <section class="card" id="userManagementSection" style="margin-top:20px;">
            <h3>User Management</h3>
            <p>View, approve, edit, or delete user accounts.</p>
            <input type="text" id="userSearch" placeholder="Search by name, username, or email..."
                style="padding:8px 10px;margin-bottom:12px;width:100%;max-width:300px;border:1px solid #ccc;border-radius:6px;">
            <div id="userList" style="margin-top:10px;"></div>
        </section>

        <!-- Order History -->
        <section class="card" id="orderHistorySection" style="margin-top:20px;">
            <h3>Order History</h3>
            <div style="margin-bottom:12px; display:flex; gap:8px;">
                <input id="historySearch" type="text" placeholder="Search order number, name, or status..."
                    style="flex:1; padding:8px; border:1px solid #ccc; border-radius:6px;">
                <button id="clearHistorySearch" class="btn btn-secondary">Clear</button>
            </div>
            <div id="adminHistoryList"></div>
        </section>

        <!-- Announcement Panel -->
        <section class="card" id="announcementPanelSection" style="margin-top:20px;">
            <h3>Announcement Panel</h3>
            <p>Post announcements that will appear to all users.</p>

            <form id="announcementForm" enctype="multipart/form-data"
                style="display:flex;flex-direction:column;gap:8px;">
                <textarea id="announcementText" placeholder="Write an announcement..."
                    style="width:100%;height:80px;resize:none;border-radius:8px;padding:8px;border:1px solid #ccc;"></textarea>
                <input type="file" id="announcementImage" name="image" accept="image/*"
                    style="padding:6px;border:1px solid #ccc;border-radius:8px;">
                <button type="submit" id="postAnnouncement" class="btn btn-primary" style="align-self:flex-start;">
                    Post Announcement
                </button>
            </form>

            <div id="announcementList" style="margin-top:12px;"></div>
        </section>

        <!-- Track Sales -->
        <section class="card" id="trackSalesSection" style="margin-top:20px;">
            <h3>Track Sales</h3>
            <p>Monitor your sales, busiest hours, and most popular menu items.</p>
            <div id="salesOverview" style="margin-top:12px;">
                <p style="color:#777;">No data yet. Sales analytics will appear here.</p>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:16px;">
                <div style="flex:1;min-width:300px;border:1px solid #ddd;border-radius:8px;padding:12px;">
                    <h4 style="margin-top:0;">Sales Summary</h4>
                    <p>Total Orders: <span id="totalOrders">0</span></p>
                    <p>Total Revenue: ₱<span id="totalRevenue">0.00</span></p>
                    <canvas id="summaryChart" style="margin-top:12px;max-height:300px;"></canvas>
                </div>

                <div style="flex:1;min-width:300px;border:1px solid #ddd;border-radius:8px;padding:12px;">
                    <h4 style="margin-top:0;">Most Ordered Food</h4>
                    <ul id="topItems" style="padding-left:18px;margin:0;">
                        <li>None yet</li>
                    </ul>
                    <canvas id="salesChart" style="margin-top:12px;max-height:300px;"></canvas>
                </div>
            </div>
        </section>
    </main>

    <div id="toasts"></div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .see-toggle {
            color: #007bff;
            cursor: pointer;
            font-size: 13px;
            display: inline-block;
            margin-top: 4px;
        }
    </style>

    <script src="script.js"></script>

    <script>
        const ORDERS_ENDPOINT = "backend/get_orders.php";
        const SSE_ENDPOINT = "backend/sales_stream.php";
        const ordersCache = { data: null, promise: null, fetchedAt: 0 };
        const listeners = new Set();
        let summaryChart, salesChart, eventStream, pollTimer;

        async function getOrders(force = false) {
            const now = Date.now();
            if (!force && ordersCache.data && now - ordersCache.fetchedAt < 60000) {
                return ordersCache.data;
            }
            if (!ordersCache.promise) {
                ordersCache.promise = fetch(`${ORDERS_ENDPOINT}?_=${now}`, { cache: "no-store" })
                    .then(r => r.json())
                    .then(data => {
                        ordersCache.data = data;
                        ordersCache.fetchedAt = Date.now();
                        return data;
                    })
                    .finally(() => ordersCache.promise = null);
            }
            return ordersCache.promise;
        }

        function subscribe(fn) {
            listeners.add(fn);
            return () => listeners.delete(fn);
        }

        async function notify(force = false) {
            const orders = await getOrders(force);
            listeners.forEach(fn => fn?.(orders));
        }

        function startSSE() {
            if (!("EventSource" in window) || eventStream) return;
            eventStream = new EventSource(SSE_ENDPOINT);
            eventStream.onmessage = evt => { if (evt.data === "update") notify(true); };
            eventStream.onerror = () => {
                eventStream.close();
                eventStream = null;
                setTimeout(startSSE, 5000);
            };
        }

        function startPolling() {
            const tick = async () => {
                if (document.visibilityState === "visible") await notify(true);
                pollTimer = setTimeout(tick, 60000);
            };
            tick();
            document.addEventListener("visibilitychange", () => {
                if (document.visibilityState === "visible" && !pollTimer) {
                    tick();
                }
            });
        }

        document.addEventListener("DOMContentLoaded", () => {
            const isAdmin = localStorage.getItem("canteen_admin");
            const stayIndex = localStorage.getItem("stay_index_admin") === "true";
            const fromAdmin = new URLSearchParams(window.location.search).get("fromAdmin");

            if (!(isAdmin === "true" && (stayIndex || fromAdmin))) {
                localStorage.removeItem("canteen_admin");
                localStorage.removeItem("admin_data");
                sessionStorage.removeItem("canteen_admin");
                window.stop();
                window.location.replace("index.php");
                return;
            }

            const homeBtn = document.getElementById("homeBtn");
            homeBtn?.addEventListener("click", e => {
                e.preventDefault();
                localStorage.setItem("canteen_admin", "true");
                localStorage.setItem("stay_index_admin", "true");
                sessionStorage.setItem("came_from_admin", "true");
                window.location.href = "index.php?fromAdmin=true";
            });

            const logoutBtn = document.getElementById("logoutBtnSidebar");
            logoutBtn?.addEventListener("click", e => {
                e.preventDefault();
                confirm("Are you sure you want to logout?") && (() => {
                    localStorage.removeItem("canteen_admin");
                    localStorage.removeItem("admin_data");
                    localStorage.removeItem("stay_index_admin");
                    sessionStorage.removeItem("canteen_admin");
                    window.location.replace("index.php");
                })();
            });

            const sections = document.querySelectorAll("main section.card");
            const links = document.querySelectorAll(".sidebar-link");
            const showSection = id => {
                sections.forEach(sec => sec.style.display = sec.id === id ? "block" : "none");
                links.forEach(link => link.classList.toggle("active", link.getAttribute("href") === `#${id}`));
            };
            showSection("manageMenu");
            links.forEach(link => link.addEventListener("click", e => {
                e.preventDefault();
                const id = link.getAttribute("href").substring(1);
                showSection(id);
                if (id === "orderHistorySection" && typeof renderAdminHistory === "function") {
                    renderAdminHistory(ordersCache.data || []);
                }
            }));

            if (typeof renderAdmin === "function") renderAdmin();

            if (typeof renderIncomingOrders === "function") subscribe(renderIncomingOrders);
            if (typeof renderAdminHistory === "function") subscribe(renderAdminHistory);
            if (typeof updateSalesSummary === "function") subscribe(updateSalesSummary);
            if (typeof loadAnnouncementsAdmin === "function") loadAnnouncementsAdmin();

            subscribe(renderSummaryChart);
            subscribe(renderTopItemsChart);

            notify();
            startSSE();
            startPolling();
        });

        function renderSummaryChart(orders) {
            if (!document.getElementById("summaryChart")) return;
            const ctx = document.getElementById("summaryChart").getContext("2d");
            const series = buildLastNDaysSeries(orders || [], 14);
            const dataset = {
                labels: series.labels,
                datasets: [{ label: "Revenue (₱)", data: series.data, borderWidth: 1 }]
            };
            if (!summaryChart) {
                summaryChart = new Chart(ctx, {
                    type: "bar",
                    data: dataset,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { title: { display: true, text: "Date" } },
                            y: { beginAtZero: true, title: { display: true, text: "Revenue (₱)" } }
                        },
                        plugins: {
                            legend: { display: true },
                            tooltip: { callbacks: { label: c => `₱${Number(c.parsed.y).toFixed(2)}` } }
                        }
                    }
                });
            } else {
                summaryChart.data = dataset;
                summaryChart.update("active");
            }
        }

        function renderTopItemsChart(orders) {
            if (!document.getElementById("salesChart")) return;
            const ctx = document.getElementById("salesChart").getContext("2d");
            const { labels, data } = computeTopItems(orders || []);
            const dataset = {
                labels,
                datasets: [{ label: "Top 5 Most Ordered Food", data, borderWidth: 1 }]
            };
            if (!salesChart) {
                salesChart = new Chart(ctx, {
                    type: "bar",
                    data: dataset,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, title: { display: true, text: "Quantity Sold" } },
                            x: { title: { display: true, text: "Item" } }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: c => `${c.label}: ${c.parsed.y} sold` } }
                        }
                    }
                });
            } else {
                salesChart.data = dataset;
                salesChart.update("active");
            }
        }

        function buildLastNDaysSeries(orders, days = 14) {
            const end = new Date();
            const series = {};
            for (let i = days - 1; i >= 0; i--) {
                const d = new Date(end);
                d.setDate(end.getDate() - i);
                series[d.toISOString().slice(0, 10)] = 0;
            }
            orders.forEach(order => {
                if (order.status !== "Complete") return;
                const dateStr = (order.created_at ? new Date(order.created_at) : new Date()).toISOString().slice(0, 10);
                if (series[dateStr] !== undefined) {
                    series[dateStr] += Number(order.total || 0);
                }
            });
            const labels = Object.keys(series);
            const data = labels.map(label => Number(series[label].toFixed(2)));
            return { labels, data };
        }

        function computeTopItems(orders) {
            const completed = orders.filter(order => order.status === "Complete");
            const tally = {};
            completed.forEach(order => {
                (Array.isArray(order.items) ? order.items : []).forEach(item => {
                    tally[item.name] = (tally[item.name] || 0) + Number(item.qty || 0);
                });
            });
            const sorted = Object.entries(tally).sort((a, b) => b[1] - a[1]).slice(0, 5);
            return { labels: sorted.map(([name]) => name), data: sorted.map(([_, qty]) => qty) };
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>