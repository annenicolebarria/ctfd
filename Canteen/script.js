// --- Admin redirect control (final integrated fix) ---
document.addEventListener("DOMContentLoaded", () => {
    const isAdmin = localStorage.getItem("canteen_admin") === "true";
    const stayIndex = localStorage.getItem("stay_index_admin") === "true";
    const onAdminPage = window.location.pathname.includes("admin.php");
    const params = new URLSearchParams(window.location.search);
    const fromAdmin = params.get("fromAdmin");

    console.log({ isAdmin, stayIndex, onAdminPage, fromAdmin });

    //  Case 1: Admin clicked Home
    if (isAdmin && fromAdmin === "true") {
        console.log(" Admin clicked Home — stay on index allowed");
        localStorage.setItem("stay_index_admin", "true");
        window.history.replaceState({}, document.title, "index.php");
        return;
    }

    //  Case 2: Refreshing or revisiting index.php
    if (isAdmin && stayIndex && !onAdminPage) {
        console.log(" Admin staying on index — refresh OK");
        return;
    }

    if (onAdminPage) {
        console.log(" Admin in admin.php — keeping stay flag for home access");
        // Do NOT remove stay flag
        return;
    }


    // ✅ Case 4: Normal user
    if (!isAdmin && onAdminPage) {
        console.log(" Not admin — redirect to index");
        window.location.replace("index.php");
        return;
    }

    // ✅ Case 5: Non-admin user visiting index
    console.log(" Normal user on index — proceed normally");
});


// --- Helper Functions ---
const q = (sel) => document.querySelector(sel);
const qa = (sel) => Array.from(document.querySelectorAll(sel));
function on(sel, evt, handler) {
    const el = q(sel);
    if (el) el.addEventListener(evt, handler);
}
function onAll(sel, evt, handler) {
    qa(sel).forEach(el => el.addEventListener(evt, handler));
}

// --- Storage helper (sessionStorage fallback like your original) ---
const storage = {
    get(key, defaultVal) {
        try {
            const val = sessionStorage.getItem(key);
            return val ? JSON.parse(val) : defaultVal;
        } catch {
            return defaultVal;
        }
    },
    set(key, val) {
        try {
            sessionStorage.setItem(key, JSON.stringify(val));
        } catch { }
    }
};

// Wrap everything to avoid global leaks (keeps compatibility)
(() => {

    // --- DATABASE MENU INTEGRATION ---
    let menu = []; // will come from database


    async function loadMenuFromDB() {
        try {
            const res = await fetch(`backend/get_menu.php?nocache=${Date.now()}`, {
                cache: 'no-store'
            });
            if (!res.ok) throw new Error('Network response was not ok');
            const data = await res.json();


            // Map DB fields to UI model
            menu = (Array.isArray(data) ? data : []).map(i => ({
                id: Number(i.id),
                name: i.name,
                price: Number(i.price),
                cat: i.category,
                displayCat:
                    i.category === 'ready' ? 'Ready to Eat' :
                        i.category === 'bread' ? 'Bread/Pastry' :
                            i.category === 'beverage' ? 'Beverages' :
                                'Cooked Food',
                soldOut: Number(i.sold_out) === 1,
                image: i.image ? "uploads/" + i.image : ""
            }));

            // Re-render UI
            renderAdmin();
            renderPreview();
            renderMenu();
            renderFeaturedMenu();
            renderIncomingOrders();



        } catch (err) {
            console.error(" Failed to load menu:", err);
        }
    }
    window.loadMenuFromDB = loadMenuFromDB;

    // Add new item (admin) -> backend
    async function addItemToDB() {
        const nameEl = q("#itemName");
        const priceEl = q("#itemPrice");
        const catEl = q("#itemCategory");
        const imageEl = q("#itemImage");

        if (!nameEl || !priceEl || !catEl) {
            toast("⚠️ Form not found");
            return;
        }
        if (!nameEl.value || !priceEl.value) {
            toast(" Please fill all fields");
            return;
        }

        const formData = new FormData();
        formData.append("name", nameEl.value.trim());
        formData.append("price", priceEl.value);
        formData.append("category", catEl.value);
        if (imageEl && imageEl.files && imageEl.files[0]) formData.append("image", imageEl.files[0]);

        try {
            const res = await fetch("backend/add_item.php", { method: "POST", body: formData });
            const json = await res.json();
            if (json.status === "success") {
                toast(" Item added successfully!");
                // reload menu live
                await loadMenuFromDB();
                // clear form
                nameEl.value = "";
                priceEl.value = "";
                if (imageEl) imageEl.value = "";
            } else {
                toast(" " + (json.message || "Failed to add item"));
            }
        } catch (err) {
            console.error(err);
            toast("Server error. Please try again later.");
        }
    }

    // ✅ Toggle Sold Out → backend (real-time fix)
    async function toggleSoldOutDB(id, isSoldOut) {
        try {
            const form = new FormData();
            form.append("id", id);
            form.append("sold_out", isSoldOut ? 1 : 0);

            // 🔁 send update to backend
            const res = await fetch(`backend/update_item.php?_=${Date.now()}`, {
                method: "POST",
                body: form,
                cache: "no-store",
            });

            const json = await res.json();

            if (json.status === "success" || res.ok) {
                toast(isSoldOut ? " Marked as sold out" : " Now available");

                // 🧮 reload menu instantly
                await loadMenuFromDB();

                // 🔁 now that backend is updated, refresh both panels
                if (typeof renderIncomingOrders === "function") {
                    await renderIncomingOrders();
                }
                if (typeof renderAdminHistory === "function") {
                    await renderAdminHistory(document.querySelector("#historySearch")?.value || "");
                }

                // 🧾 update summary too
                if (typeof updateSalesSummary === "function") {
                    const res2 = await fetch(`backend/get_orders.php?_=${Date.now()}`, { cache: "no-store" });
                    const orders = await res2.json();
                    updateSalesSummary(orders);
                }
            } else {
                toast(" Update failed");
                console.error(json);
            }
        } catch (err) {
            console.error(" Server error updating item:", err);
            toast("⚠️ Server error updating item");
        }
    }


    // --- Themed Delete Menu Item (with sold-out kept) ---
    async function deleteItemDB(id) {
        // Create confirmation modal
        const modal = document.createElement('div');
        modal.className = 'center-toast';
        modal.innerHTML = `
        <div style="
            position: relative;
            padding: 24px;
            background: #fff;
            color: #333;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            min-width: 320px;
            max-width: 400px;
            text-align: center;
            font-family: Arial, sans-serif;">
            <h3 style="margin:0 0 12px 0; font-size:18px; font-weight:600; color:#333;">Delete Menu Item</h3>
            <p style="margin:0 0 20px 0; font-size:14px; color:#666; line-height:1.5;">
                Are you sure you want to permanently delete this menu item?
            </p>
            <div style="display:flex; gap:8px; justify-content:center;">
                <button id="confirmDeleteItem" style="
                    background:#d9534f;
                    color:#fff;
                    border:none;
                    border-radius:6px;
                    padding:10px 20px;
                    font-size:14px;
                    cursor:pointer;
                    transition:background 0.2s;"
                    onmouseover="this.style.backgroundColor='#c9302c'"
                    onmouseout="this.style.backgroundColor='#d9534f'">
                    Yes, Delete
                </button>
                <button id="cancelDeleteItem" style="
                    background:#f0f0f0;
                    color:#333;
                    border:none;
                    border-radius:6px;
                    padding:10px 20px;
                    font-size:14px;
                    cursor:pointer;
                    transition:background 0.2s;"
                    onmouseover="this.style.backgroundColor='#e0e0e0'"
                    onmouseout="this.style.backgroundColor='#f0f0f0'">
                    Cancel
                </button>
            </div>
        </div>
    `;
        document.body.appendChild(modal);

        // ✅ Handle confirm delete
        modal.querySelector('#confirmDeleteItem').addEventListener('click', async () => {
            try {
                const form = new FormData();

                // ✅ keep sold-out checkbox reference
                const checkbox = document.querySelector(`input[type='checkbox'][data-id='${id}']`);
                const soldOutValue = checkbox && checkbox.checked ? 1 : 0;

                form.append("id", id);
                form.append("sold_out", soldOutValue);

                // ✅ correct endpoint for delete
                const res = await fetch("backend/delete_item.php", {
                    method: "POST",
                    body: form,
                    cache: "no-store"
                });

                const json = await res.json();
                if (json.status === "success") {
                    await loadMenuFromDB();
                    toast(" Item deleted successfully!", 2000);
                } else {
                    toast(" Delete failed: " + json.message);
                }
            } catch (err) {
                console.error(err);
                toast("⚠️ Server error deleting item");
            }
            modal.remove();
        });

        // Cancel
        modal.querySelector('#cancelDeleteItem').addEventListener('click', () => {
            modal.remove();
        });
    }


    // --- Initialization for orders/cart/admin flag (kept as original) ---
    let orders = storage.get('canteen_orders', []);
    let cart = storage.get('canteen_cart', []);
    let isAdminLoggedIn = storage.get('canteen_admin', false);

    // --- UI rendering ---
    function formatP(n) { return '₱' + Number(n).toFixed(2); }

    function renderPreview() {
        const el = q('#preview');
        if (!el) return;
        el.innerHTML = '';
        menu.slice(0, 4).forEach(item => {
            const div = document.createElement('div');
            div.className = 'menu-item';
            if (item.soldOut) div.classList.add('sold-out');

            const imageHTML = item.image
                ? `<img src="${item.image}" alt="${item.name}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:8px">`
                : '';

            div.innerHTML = `
                ${imageHTML}
                <h4>${item.name}</h4>
                <div class="meta">${item.cat} · ${formatP(item.price)}</div>
                ${item.soldOut ? '<div class="sold-out-overlay">SOLD OUT</div>' : ''}
                <div class="menu-action">
                    <div class="meta">${item.soldOut ? '<strong>Sold out</strong>' : ''}</div>
                    <div><button data-id="${item.id}" class="btn btn-primary small"${item.soldOut ? ' disabled' : ''}>Add</button></div>
                </div>`;
            el.appendChild(div);
        });
    }

    function renderMenu(filter = 'all') {
        const el = q('#menuList');
        if (!el) return;

        const currentUser = JSON.parse(localStorage.getItem("canteenUser") || "null");
        const userKey = currentUser ? `favoriteItems_${currentUser.username}` : "favoriteItems_guest";
        const favs = JSON.parse(localStorage.getItem(userKey) || "[]");

        let filtered = menu.filter(m => filter === 'all' ? true : m.cat === filter);

        filtered.sort((a, b) => {
            const aFav = favs.includes(a.id);
            const bFav = favs.includes(b.id);
            if (aFav && !bFav) return -1;
            if (!aFav && bFav) return 1;
            return 0;
        });

        el.innerHTML = '';

        filtered.forEach(item => {
            const div = document.createElement('div');
            div.className = 'menu-item';
            if (item.soldOut) div.classList.add('sold-out');

            const imageHTML = item.image
                ? `<img src="${item.image}" alt="${item.name}"
                style="width:100%;height:180px;object-fit:cover;border-radius:8px;margin-bottom:12px;">`
                : '';

            const isFav = favs.includes(item.id);

            div.innerHTML = `
            <div style="position:relative">
                ${imageHTML}
                <div class="favorite-toggle" data-id="${item.id}"
                    style="position:absolute;top:10px;right:10px;font-size:22px;cursor:pointer;
                    color:${isFav ? '#FFD700' : '#FFFFFF'};text-shadow:0 0 3px rgba(0,0,0,0.6);transition:color 0.2s ease;">
                    ★
                </div>
            </div>
            <h4>${item.name}</h4>
            <div class="meta">${item.cat} · ${formatP(item.price)}</div>
            ${item.soldOut ? '<div class="sold-out-overlay">THIS ITEM IS SOLD OUT</div>' : ''}
            <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
                <input type="number" min="1" value="1"
                    style="width:76px;border-radius:8px;padding:8px;border:1px solid rgba(0,0,0,0.06)" data-qty/>
                <div style="margin-left:auto">
                    <button data-id="${item.id}" class="btn btn-primary"${item.soldOut ? ' disabled' : ''}>
                        Add to cart
                    </button>
                </div>
            </div>
        `;
            el.appendChild(div);
        });

        // ⭐ Click event for star toggle
        onAll('.favorite-toggle', 'click', (e) => {
            const id = Number(e.target.dataset.id);
            let favs = JSON.parse(localStorage.getItem(userKey) || "[]");

            if (favs.includes(id)) {
                favs = favs.filter(f => f !== id);
            } else {
                favs.push(id);
            }

            localStorage.setItem(userKey, JSON.stringify(favs));
            renderMenu(q('#categoryFilter')?.value || 'all');
        });
    }

    // ✅ Move these 2 lines OUTSIDE (below the function)
    window.loadMenuFromDB = loadMenuFromDB;
    window.renderMenu = renderMenu;

    // ✅ Render admin order history (no retry spam, safe for #historyList)
    async function renderAdminHistory(searchTerm = "") {
        console.log("🔍 renderAdminHistory called - VERSION 2024"); // Debug marker

        // 🧠 Run only when on admin page
        if (!window.location.pathname.includes("admin.php")) {
            console.log("⏭️ Skipped renderAdminHistory — not on admin.php.");
            return;
        }

        // Try both possible IDs (historyList and adminHistoryList)
        const list = document.getElementById("historyList") || document.getElementById("adminHistoryList");

        // ⛔ If the element doesn't exist yet, skip quietly (no retries)
        if (!list) {
            // Check what elements actually exist for debugging
            const allIds = Array.from(document.querySelectorAll('[id]')).map(el => el.id);
            console.warn(" Skipped renderAdminHistory — history list element not found. Available IDs:", allIds.filter(id => id.includes('history') || id.includes('History')));
            return;
        }

        list.innerHTML = "<div class='muted'>Loading...</div>";

        try {
            // 🧩 Fetch fresh data
            const res = await fetch(`backend/get_orders.php?_=${Date.now()}`, {
                cache: "no-store",
                headers: { "Cache-Control": "no-cache" }
            });
            const orders = await res.json();

            // ✅ Validate data type
            if (!Array.isArray(orders) || orders.length === 0) {
                list.innerHTML = "<div class='muted'>No order history yet.</div>";
                return;
            }

            // ✅ Filter by status and search term
            const filtered = orders.filter(o => {
                const isHistory = ["Complete", "Cancelled"].includes(o.status);
                const matches =
                    searchTerm === "" ||
                    o.order_number.toLowerCase().includes(searchTerm.toLowerCase()) ||
                    (o.fullname || "").toLowerCase().includes(searchTerm.toLowerCase()) ||
                    (o.status || "").toLowerCase().includes(searchTerm.toLowerCase());
                return isHistory && matches;
            });

            if (filtered.length === 0) {
                list.innerHTML = "<div class='muted'>No matching orders found.</div>";
                return;
            }

            // 🔁 Clear and rebuild DOM
            list.innerHTML = "";
            filtered.forEach(o => {
                const div = document.createElement("div");
                div.className = "card";
                div.style.marginBottom = "10px";
                div.innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <strong>#${o.order_number}</strong> — ${o.fullname || "Guest"}<br>
                    <span class="muted">
                        ${o.pickup} · ${o.status === "Ready" ? "Ready for Pick Up" : o.status}
                    </span>
                    <small>${new Date(o.created_at).toLocaleString()}</small>
                </div>
                <div style="text-align:right;">
                    <div>₱${Number(o.total).toFixed(2)}</div>
                    <button data-number="${o.order_number}"
                            class="btn btn-danger btn-delete-order"
                            style="margin-top:6px;">🗑 Delete</button>
                </div>
            </div>`;
                list.appendChild(div);
            });

            // 🧮 Update summary
            if (typeof updateSalesSummary === "function") {
                updateSalesSummary(orders);
            }

        } catch (err) {
            console.error("⚠️ Failed to load admin history:", err);
            list.innerHTML = "<div class='muted'>Failed to load history.</div>";
        }
    }

    // ✅ Make it globally accessible
    window.renderAdminHistory = renderAdminHistory;
    // ✅ Delete handler (bound once globally)
    if (!window.deleteHistoryBound) {
        document.body.addEventListener("click", async (e) => {
            const btn = e.target.closest(".btn-delete-order");
            if (!btn) return;

            const orderNumber = btn.dataset.number;

            // 🟠 Confirmation popup
            const overlay = document.createElement("div");
            overlay.style.cssText = `
            position: fixed; inset: 0; background: rgba(0,0,0,0.6);
            display: flex; align-items: center; justify-content: center;
            z-index: 9999;
        `;
            overlay.innerHTML = `
            <div style="background:#fff;padding:24px;border-radius:12px;width:300px;text-align:center;">
                <p>Delete <b>#${orderNumber}</b>?</p>
                <div style="display:flex;justify-content:center;gap:10px;margin-top:14px;">
                    <button id="confirmDel" style="background:#dc3545;color:#fff;padding:6px 12px;border:none;border-radius:6px;">Yes</button>
                    <button id="cancelDel" style="background:#ccc;color:#000;padding:6px 12px;border:none;border-radius:6px;">Cancel</button>
                </div>
            </div>
        `;
            document.body.appendChild(overlay);

            overlay.querySelector("#cancelDel").onclick = () => overlay.remove();
            overlay.querySelector("#confirmDel").onclick = async () => {
                overlay.remove();
                btn.disabled = true;
                const oldText = btn.innerText;
                btn.innerText = "Deleting...";

                try {
                    const form = new FormData();
                    form.append("order_number", orderNumber);

                    const res = await fetch(`backend/delete_order.php?_=${Date.now()}`, {
                        method: "POST",
                        body: form,
                        cache: "no-store"
                    });
                    const json = await res.json();

                    if (json.status === "success") {
                        toast(` Order #${orderNumber} deleted successfully.`);

                        // 🔁 Auto refresh admin panels
                        if (typeof renderIncomingOrders === "function") await renderIncomingOrders();
                        if (typeof renderAdminHistory === "function") await renderAdminHistory();

                        // 🧹 Instantly remove from History UI
                        const card = btn.closest(".card");
                        if (card) {
                            card.style.transition = "opacity 0.3s ease";
                            card.style.opacity = "0";
                            setTimeout(() => card.remove(), 300);
                        }

                        // 🧮 Update sales summary
                        if (typeof updateSalesSummary === "function") {
                            const res2 = await fetch(`backend/get_orders.php?_=${Date.now()}`, { cache: "no-store" });
                            const orders = await res2.json();
                            updateSalesSummary(orders);
                        }
                    } else {
                        toast(" Failed to delete order.");
                    }

                } catch (err) {
                    console.error(" Delete error:", err);
                    toast(" Server error while deleting order.");
                } finally {
                    btn.disabled = false;
                    btn.innerText = oldText;
                }
            };

        });

        window.deleteHistoryBound = true;
    }


    // ✅ Make callable globally
    window.renderAdminHistory = renderAdminHistory;

    // 🔍 Search & clear handlers
    on("#historySearch", "input", (e) => renderAdminHistory(e.target.value));
    on("#clearHistorySearch", "click", () => {
        q("#historySearch").value = "";
        renderAdminHistory();
    });

    function updateSalesSummary(orders) {
        const totalOrdersEl = document.getElementById("totalOrders");
        const totalRevenueEl = document.getElementById("totalRevenue");
        const topItemsEl = document.getElementById("topItems");
        if (!totalOrdersEl || !totalRevenueEl || !topItemsEl) return;

        // only completed orders count toward sales
        const completed = orders.filter(o => o.status === "Complete");
        const totalRevenue = completed.reduce((sum, o) => sum + Number(o.total || 0), 0);

        totalOrdersEl.textContent = completed.length;
        totalRevenueEl.textContent = totalRevenue.toFixed(2);

        // Calculate most ordered foods
        const itemCounts = {};
        completed.forEach(o => {
            const items = o.items || [];
            items.forEach(i => {
                itemCounts[i.name] = (itemCounts[i.name] || 0) + Number(i.qty);
            });
        });

        const topItems = Object.entries(itemCounts)
            .sort((a, b) => b[1] - a[1])
            .slice(0, 5)
            .map(([name, qty]) => `<li>${name} (${qty})</li>`);

        topItemsEl.innerHTML = topItems.length ? topItems.join("") : "<li>None yet</li>";
    }

    function renderCart() {
        const el = q('#cartItems');
        if (!el) return;
        el.innerHTML = '';
        const totalWrap = q('#cartTotalWrap');

        if (cart.length === 0) {
            el.innerHTML = '<div class="muted">Cart is empty</div>';
            if (totalWrap) totalWrap.style.display = 'none';
            return;
        }

        cart.forEach(ci => {
            const item = menu.find(m => m.id === ci.id) || { name: '(removed)', price: 0 };
            const row = document.createElement('div');
            row.className = 'item';
            row.innerHTML = `<div style="flex:1"><strong>${item.name}</strong><div class="muted">${formatP(item.price)} × ${ci.qty}</div></div><div style="text-align:right"><div>${formatP(item.price * ci.qty)}</div><div style="margin-top:8px"><button data-action="minus" data-id="${ci.id}" class="btn btn-ghost">-</button><button data-action="plus" data-id="${ci.id}" class="btn btn-ghost">+</button><button data-action="remove" data-id="${ci.id}" class="btn btn-ghost">Remove</button></div></div>`;
            el.appendChild(row);
        });

        const total = cart.reduce((s, c) => {
            const it = menu.find(m => m.id === c.id) || { price: 0 };
            return s + it.price * c.qty;
        }, 0);

        const totalEl = q('#cartTotal');
        if (totalEl) totalEl.textContent = formatP(total);
        if (totalWrap) totalWrap.style.display = 'flex';
    }





    // ----------------------------
    // STATUS DISPLAY HELPER
    // ----------------------------
    function displayStatus(status) {
        const map = {
            Placed: { text: " Order Placed", color: "#007bff" },
            Preparing: { text: " Preparing Order", color: "#ffc107" },
            Ready: { text: " Ready for Pick Up", color: "#28a745" },
            Complete: { text: " Order Completed", color: "#6f42c1" },
            Cancelled: { text: " Order Cancelled", color: "#dc3545" }
        };
        const { text, color } = map[status] || { text: status, color: "#666" };
        return `<span style="color:${color};font-weight:600">${text}</span>`;
    }

    // ----------------------------
    // Render User Order History
    // ----------------------------
    async function renderHistory() {
        const el = document.getElementById('historyList');
        if (!el) return;

        const currentUser = JSON.parse(localStorage.getItem("canteenUser") || "null");
        if (!currentUser) {
            el.innerHTML = '<div class="muted">Please login to see your order history.</div>';
            return;
        }

        try {
            const res = await fetch(`backend/get_user_orders.php?username=${currentUser.username}&_=${Date.now()}`, {
                cache: "no-store",
                headers: { "Cache-Control": "no-cache" }
            });

            const text = await res.text();
            console.log("🔍 Raw history response:", text);

            let orders;
            try {
                orders = JSON.parse(text);
            } catch {
                el.innerHTML = '<div class="muted">Failed to parse orders.</div>';
                return;
            }

            if (!Array.isArray(orders)) {
                el.innerHTML = `<div class="muted">${orders.message || 'Failed to load orders.'}</div>`;
                return;
            }

            if (orders.length === 0) {
                el.innerHTML = '<div class="muted">No orders yet.</div>';
                return;
            }

            el.innerHTML = "";

            orders.forEach(o => {
                const rawStatus = (o.status || "").trim();
                const lower = rawStatus.toLowerCase();

                // 🟢 Button logic
                let actionButtons = "";
                if (lower === "placed") {
                    actionButtons = `
                <button data-action="cancel" data-number="${o.order_number}" style="
                    background: var(--blue-primary);
                    color: white;
                    border: none;
                    border-radius: 8px;
                    padding: 8px 16px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: background 0.2s ease, transform 0.2s ease;
                "
                onmouseover="this.style.background='var(--blue-medium)'; this.style.transform='scale(1.03)'"
                onmouseout="this.style.background='var(--blue-primary)'; this.style.transform='scale(1)'">
                    Cancel
                </button>`;
                } else if (lower === "complete" || lower === "cancelled") {
                    actionButtons = `
                <button data-action="delete" data-number="${o.order_number}" style="
                    background: #d9534f;
                    color: #fff;
                    border: none;
                    border-radius: 8px;
                    padding: 8px 16px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: background 0.2s ease, transform 0.2s ease;
                "
                onmouseover="this.style.background='#c9302c'; this.style.transform='scale(1.03)'"
                onmouseout="this.style.background='#d9534f'; this.style.transform='scale(1)'">
                    Delete
                </button>`;
                }

                const div = document.createElement("div");
                div.className = "card";
                div.style.marginBottom = "8px";
                div.innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <strong>Order #${o.order_number}</strong><br>
                    <div class="muted">${o.pickup} · ${displayStatus(rawStatus)}</div>
                    <div>₱${Number(o.total).toFixed(2)}</div>
                </div>
                <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-end;">
                    ${actionButtons}
                </div>
            </div>
        `;
                el.appendChild(div);
            });
        } catch (err) {
            console.error(err);
            el.innerHTML = '<div class="muted">Failed to load orders.</div>';
        }
    }

    function displayStatus(status) {
        if (status === "Ready") return "Ready for Pick Up";
        return status; // default for others (Placed, Preparing, Complete, Cancelled)
    }

    let orderToDelete = null;
    let orderToCancel = null;

    function renderAdmin(searchTerm = "") {
        const manageList = q('#manageList');
        if (manageList) {

            // --- Add search bar once (aligned to the right) ---
            let searchWrap = document.querySelector('#manageSearchWrap');
            if (!searchWrap) {
                const container = document.querySelector('#manageList');
                if (container) {
                    searchWrap = document.createElement('div');
                    searchWrap.id = 'manageSearchWrap';
                    searchWrap.innerHTML = `
                    <div style="
                        display: flex;
                        justify-content: flex-end;
                        align-items: center;
                        margin-bottom: 14px;
                        gap: 6px;
                    ">
                        <input type="text" id="manageSearch" placeholder="Search item..."
                            style="
                                padding: 6px 10px;
                                border: 1px solid #ccc;
                                border-radius: 6px;
                                width: 180px;
                                font-size: 14px;
                            ">
                        <button id="manageSearchBtn" class="btn btn-primary" 
                            style="padding: 6px 12px; font-size: 14px;">Search</button>
                        <button id="manageSearchClear" class="btn btn-ghost"
                            style="padding: 6px 12px; font-size: 14px;">Clear</button>
                    </div>
                `;
                    container.before(searchWrap);

                    // Add listeners
                    const input = document.getElementById('manageSearch');
                    const searchBtn = document.getElementById('manageSearchBtn');
                    const clearBtn = document.getElementById('manageSearchClear');

                    const runSearch = () => {
                        const term = input.value.trim().toLowerCase();
                        renderAdmin(term);
                    };

                    searchBtn.addEventListener('click', runSearch);
                    input.addEventListener('input', runSearch);
                    clearBtn.addEventListener('click', () => {
                        input.value = '';
                        renderAdmin();
                    });
                }
            }

            // --- Render menu items (filtered) ---
            manageList.innerHTML = '';
            const filteredMenu = searchTerm
                ? menu.filter(it => it.name.toLowerCase().includes(searchTerm.toLowerCase()))
                : menu;

            filteredMenu.forEach(it => {
                const d = document.createElement('div');
                d.className = 'card';
                d.style.marginBottom = '8px';

                d.innerHTML = `
        <div class="admin-card-content">
            ${it.image ? `<img src="${it.image}" alt="${it.name}" class="admin-card-img">` : ''}
            <h4 class="admin-card-name">${it.name}</h4>
            <p class="admin-card-price">${formatP(it.price)}</p>
            <div class="admin-card-actions">
                <label class="muted">Sold out</label>
                <input type="checkbox" data-id="${it.id}" ${it.soldOut ? 'checked' : ''}>
                <button data-id="${it.id}" class="btn btn-ghost">Delete</button>
            </div>
        </div>`;
                manageList.appendChild(d);
            });
        }
        let incomingRenderLock = false;
        async function renderIncomingOrders() {
            if (incomingRenderLock) return;
            incomingRenderLock = true;

            const incoming = document.getElementById("incomingOrders");
            if (!incoming) {
                incomingRenderLock = false;
                return;
            }

            // --- 🔍 Add search bar once (right side) ---
            let searchWrap = document.querySelector('#incomingSearchWrap');
            if (!searchWrap) {
                const container = document.querySelector('#incomingOrders');
                if (container) {
                    searchWrap = document.createElement('div');
                    searchWrap.id = 'incomingSearchWrap';
                    searchWrap.innerHTML = `
                <div style="
                    display: flex;
                    justify-content: flex-end;
                    align-items: center;
                    margin-bottom: 12px;
                    gap: 6px;
                ">
                    <input type="text" id="incomingSearch" placeholder="Search order..."
                        style="
                            padding: 6px 10px;
                            border: 1px solid #ccc;
                            border-radius: 6px;
                            width: 200px;
                            font-size: 14px;
                        ">
                    <button id="incomingSearchBtn" class="btn btn-primary"
                        style="padding: 6px 12px; font-size: 14px;">Search</button>
                    <button id="incomingSearchClear" class="btn btn-ghost"
                        style="padding: 6px 12px; font-size: 14px;">Clear</button>
                </div>
            `;
                    container.before(searchWrap);

                    const input = document.getElementById('incomingSearch');
                    const searchBtn = document.getElementById('incomingSearchBtn');
                    const clearBtn = document.getElementById('incomingSearchClear');

                    const runSearch = () => {
                        const term = input.value.trim().toLowerCase();
                        document.querySelectorAll('#incomingOrders .card').forEach(card => {
                            const text = card.innerText.toLowerCase();
                            card.style.display = text.includes(term) ? '' : 'none';
                        });
                    };

                    searchBtn.addEventListener('click', runSearch);
                    input.addEventListener('input', runSearch);
                    clearBtn.addEventListener('click', () => {
                        input.value = '';
                        runSearch();
                    });
                }
            }

            try {
                const res = await fetch(`backend/get_orders.php?_=${Date.now()}`, { cache: "no-store" });
                const data = await res.json();

                const activeOrders = (Array.isArray(data) ? data : []).filter(o =>
                    ["Placed", "Preparing", "Ready"].includes(o.status)
                );
                const completedOrders = data.filter(o =>
                    ["Complete", "Cancelled"].includes(o.status)
                );

                // Only show active (Placed, Preparing, Ready)
                const allOrders = activeOrders;


                if (allOrders.length === 0) {
                    if (!incoming.querySelector(".muted")) {
                        incoming.innerHTML = "<div class='muted'>No orders found.</div>";
                    }
                    incomingRenderLock = false;
                    return;
                }

                allOrders.forEach(o => {
                    let card = incoming.querySelector(`.card[data-number="${o.order_number}"]`);

                    const html = `
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <strong>#${o.order_number}</strong> — ${o.fullname || "Guest"}<br>
                        <span class="muted">${o.pickup} · ${displayStatus(o.status)}</span><br>
                        <small>${new Date(o.created_at).toLocaleString()}</small>
                    </div>
                    <div style="text-align:right;">
                        <div>₱${Number(o.total).toFixed(2)}</div>
                        <button data-number="${o.order_number}" data-action="view"
                            class="btn btn-ghost mt-2">👁 View</button>
                    </div>
                </div>
                ${getActionButtons(o)}
            `;

                    if (!card) {
                        card = document.createElement("div");
                        card.className = "card mb-3";
                        card.dataset.number = o.order_number;
                        card.innerHTML = html;
                        incoming.appendChild(card);
                    } else if (card.innerHTML !== html) {
                        card.innerHTML = html;
                    }
                });

                // 🧹 Remove cards that no longer exist in the updated data
                incoming.querySelectorAll(".card").forEach(c => {
                    const num = c.dataset.number;
                    if (!allOrders.find(o => o.order_number == num)) {
                        c.remove();
                    }
                });

                // 🔄 Button actions
                incoming.querySelectorAll("[data-action]").forEach(btn => {
                    btn.onclick = async (e) => {
                        const action = e.target.dataset.action;
                        const num = e.target.dataset.number;

                        if (action === "view") {
                            showOrderDetails(num);
                            return;
                        }

                        await updateOrderStatus(num, action);
                    };
                });

            } catch (err) {
                console.error("⚠️ Failed to load incoming orders:", err);
            } finally {
                incomingRenderLock = false;
            }
        }


        // ✅ Helper: Show readable colored status
        function displayStatus(status) {
            const map = {
                Placed: { text: " Order Placed", color: "#007bff" },
                Preparing: { text: " Preparing Order", color: "#ffc107" },
                Ready: { text: " Ready for Pick Up", color: "#28a745" },
                Complete: { text: " Order Completed", color: "#6f42c1" },
                Cancelled: { text: " Order Cancelled", color: "#dc3545" }
            };
            const { text, color } = map[status] || { text: status, color: "#666" };
            return `<span style="color:${color};font-weight:600">${text}</span>`;
        }


        // ✅ Helper: Actions per status
        function getActionButtons(o) {
            let buttons = "";

            if (o.status === "Placed") {
                buttons += `<div style="display:flex;gap:14px;justify-content:flex-start;margin-top:8px;">
            <button data-number="${o.order_number}" data-action="prep"
                class="btn btn-primary">Mark as Preparing</button>
            <button data-number="${o.order_number}" data-action="cancel"
                class="btn btn-danger">Cancel Order</button>
        </div>`;
            }

            if (o.status === "Preparing") {
                buttons += `<div style="display:flex;gap:14px;justify-content:flex-start;margin-top:8px;">
            <button data-number="${o.order_number}" data-action="ready"
                class="btn btn-primary">Mark as Ready</button>
            <button data-number="${o.order_number}" data-action="cancel"
                class="btn btn-danger">Cancel Order</button>
        </div>`;
            }

            if (o.status === "Ready") {
                buttons += `<div style="display:flex;gap:14px;justify-content:flex-start;margin-top:8px;">
            <button data-number="${o.order_number}" data-action="complete"
                class="btn btn-success">Mark as Complete</button>
            <button data-number="${o.order_number}" data-action="cancel"
                class="btn btn-danger">Cancel Order</button>
        </div>`;
            }

            return buttons;
        }




        window.renderIncomingOrders = renderIncomingOrders;
    }
    async function updateOrderStatus(orderNumber, action) {
        let newStatus = "";

        if (action === "prep") newStatus = "Preparing";
        else if (action === "ready") newStatus = "Ready";
        else if (action === "complete") newStatus = "Complete";
        else if (action === "cancel") newStatus = "Cancelled";

        try {
            const form = new FormData();
            form.append("order_number", orderNumber);
            form.append("status", newStatus);

            const res = await fetch("backend/update_order_status.php", {
                method: "POST",
                body: form,
                cache: "no-store",
                headers: { "Cache-Control": "no-cache" }
            });

            const data = await res.json();

            if (data.status === "success") {
                toast(`✅ Order #${orderNumber} marked as ${newStatus}`);

                // 🟢 Fade out immediately if it's Complete or Cancelled
                if (["Complete", "Cancelled"].includes(newStatus)) {
                    const card = document.querySelector(`.card[data-number="${orderNumber}"]`);
                    if (card) {
                        card.style.transition = "opacity 0.3s ease, transform 0.3s ease";
                        card.style.opacity = "0";
                        card.style.transform = "translateY(-10px)";
                        setTimeout(() => card.remove(), 300);
                    }
                }

                // 🟢 Trigger popup for user ONLY when marked as Ready
                const isAdmin = localStorage.getItem("canteen_admin") === "true";
                if (newStatus === "Ready" && !isAdmin && typeof window.showOrderReady === "function") {
                    showOrderReady(`✅ Order #${orderNumber} is ready for pickup!`);
                }

                // 🕒 Full re-render after short delay (ensures consistency)
                setTimeout(async () => {
                    console.log("♻️ Refreshing admin panels...");
                    if (typeof renderIncomingOrders === "function") await renderIncomingOrders();
                    if (typeof renderAdminHistory === "function") await renderAdminHistory();
                }, 700);

            } else {
                toast(" Failed: " + (data.message || "Unknown error"));
            }
        } catch (err) {
            console.error(" Error updating order:", err);
            toast("⚠️ Network error while updating order.");
        }
    }
    window.updateOrderStatus = updateOrderStatus;





    // --- Actions (cart/orders) - kept as original ---
    function addToCart(id, qty = 1) {
        const it = menu.find(m => m.id === Number(id));
        if (!it) return toast(' Item not found');
        if (it.soldOut) return toast(' Item is sold out');
        const exists = cart.find(c => c.id === it.id);
        if (exists) exists.qty += Number(qty);
        else cart.push({ id: it.id, qty: Number(qty) });
        storage.set('canteen_cart', cart);
        renderCart();
    }

    function changeQty(id, delta) {
        const idx = cart.findIndex(c => c.id === Number(id));
        if (idx === -1) return;
        cart[idx].qty += delta;
        if (cart[idx].qty < 1) cart.splice(idx, 1);
        storage.set('canteen_cart', cart);
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(c => c.id !== Number(id));
        storage.set('canteen_cart', cart);
        renderCart();
    }

    function placeOrder() {
        if (cart.length === 0) return toast(' Cart is empty');
        //  Check if any item in cart is sold out
        const soldOutItems = cart.filter(c => {
            const item = menu.find(m => m.id === c.id);
            return item && item.soldOut;
        });

        if (soldOutItems.length > 0) {
            const names = soldOutItems.map(c => {
                const item = menu.find(m => m.id === c.id);
                return item ? item.name : '';
            }).join(', ');
            toast(`Cannot place order. Sold out: ${names}`);
            return;
        }


        const pickupEl = q('#pickupTime');
        const pickup = pickupEl ? pickupEl.value : 'ASAP';
        const number = Math.floor(1000 + Math.random() * 8000);
        const total = cart.reduce((s, c) => {
            const it = menu.find(m => m.id === c.id) || { price: 0 };
            return s + it.price * c.qty;
        }, 0);

        const orderItemsHTML = cart.map(c => {
            const it = menu.find(m => m.id === c.id) || { name: '(removed)', price: 0, image: '' };
            return `
                <div style="display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #e5e5e5;">
                    <img src="${it.image || 'img/placeholder.jpg'}" alt="${it.name}" 
                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <div style="font-weight: 500; color: #333; margin-bottom: 4px;">${it.name}</div>
                        <div style="font-size: 13px; color: #666; margin-bottom: 4px;">Qty ${c.qty}</div>
                        <div style="font-weight: 600; color: #1e4db7;">${formatP(it.price * c.qty)}</div>
                    </div>
                </div>`;
        }).join('');

        const popup = document.createElement('div');
        popup.className = 'center-toast';
        popup.innerHTML = `
    <div style="position: relative; padding: 0; background: #fff; color: #333; border-radius: 12px;box-shadow: 0 4px 20px rgba(0,0,0,0.15);min-width: 320px;max-width: 420px; font-family: Arial, sans-serif;font-size: 14px; line-height: 1.5;">
        <button class="close-toast" style="position: absolute;top: 12px;right: 12px;border: none;background: transparent;color: #666;font-size: 20px; cursor: pointer;z-index: 10;width: 28px;height: 28px;display: flex;align-items: center;justify-content: center;border-radius: 50%;transition: background 0.2s;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='transparent'">✖</button>
        <div style="padding: 20px 24px;border-bottom: 2px solid #f0f0f0;">
            <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: #1e4db7;">Please review your order</h3>
        </div>
        <div style="padding: 8px 24px;max-height: 300px;overflow-y: auto;">
            <div style="font-size: 15px;font-weight: 600;color: #333;margin: 12px 0 8px 0;text-align: left;">Order:</div>
            <div style="text-align: justify;padding-left: 12px;line-height: 1.5;">${orderItemsHTML}</div>
        </div>
        <div style="padding: 16px 24px;background: #fafafa;border-top: 1px solid #e5e5e5;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #666;">Subtotal</span>
                <span style="font-weight: 500;">${formatP(total)}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #666;">Pickup</span>
                <span style="font-weight: 500; color: #1e4db7;">${pickup}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e5e5;">
                <span style="color: #666;">Payment Method</span>
                <span style="font-weight: 500;">Cash on Pickup</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 16px;">
                <span style="font-weight: 600; color: #333;">Estimated total</span>
                <span style="font-weight: 700; color: #1e4db7;">${formatP(total)}</span>
            </div>
        </div>
        <div style="padding: 16px 24px;">
            <button id="confirmPlaceOrder" style="width: 100%;padding: 14px;background: #1e4db7;color: white;border: none;border-radius: 8px;font-size: 15px;font-weight: 600;cursor: pointer;transition: background 0.2s;" onmouseover="this.style.background='#1640a0'" onmouseout="this.style.background='#1e4db7'">Place Order</button>
        </div>
    </div>`;

        document.body.appendChild(popup);

        popup.querySelector('.close-toast').addEventListener('click', () => popup.remove());

        popup.querySelector('#confirmPlaceOrder').addEventListener('click', async () => {
            const currentUser = JSON.parse(localStorage.getItem("canteenUser") || "null");
            if (!currentUser) {
                toast("⚠️ Please login first before placing an order.");
                return;
            }

            const orderData = {
                user: currentUser,
                items: [...cart],
                total,
                pickup
            };

            try {
                const res = await fetch("backend/place_order.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(orderData)
                });

                const json = await res.json();

                if (json.status === "success") {
                    toast(`🎉 Order placed! #${json.orderNumber}`, 2000);
                    cart = [];
                    storage.set('canteen_cart', []);
                    renderCart();
                    renderHistory();
                    popup.remove();
                } else {
                    toast(" " + json.message, 2000);
                }
            } catch (err) {
                console.error(err);
                toast("⚠️ Server error.", 2000);
            }
        });



    }
    // === ADD ANNOUNCEMENT ===
    async function addAnnouncement(event) {
        if (event && event.preventDefault) event.preventDefault();

        const text = document.getElementById("announcementText");
        const imageInput = document.getElementById("announcementImage");

        if (!text || !text.value.trim()) {
            toast("⚠️ Please enter an announcement message.");
            return;
        }

        const formData = new FormData();
        formData.append("text", text.value.trim());
        if (imageInput && imageInput.files && imageInput.files[0]) {
            formData.append("image", imageInput.files[0]);
        }

        try {
            console.log("📤 Sending announcement to backend...");
            const res = await fetch("backend/add_announcement.php", {
                method: "POST",
                body: formData
            });

            const data = await res.json();
            console.log("📥 Response from backend:", data);

            if (data.status === "success") {
                toast(" Announcement posted successfully!");
                text.value = "";
                if (imageInput) imageInput.value = "";

                // 🔁 Realtime refresh for both admin and user
                if (typeof loadAnnouncementsAdmin === "function") loadAnnouncementsAdmin();
                if (typeof loadAnnouncements === "function") loadAnnouncements();

                console.log(" Realtime announcement refresh triggered!");
            } else {
                toast(" Failed: " + (data.message || "Unknown error"));
            }

        } catch (err) {
            console.error("Error sending announcement:", err);
            toast(" Network or server error. Check console.");
        }
    }

    // ⚠️ REMOVED: Auto refresh disabled to prevent database query limit errors
    // SSE (Server-Sent Events) handles real-time updates instead



    // === SEE MORE / SEE LESS ===
    function handleSeeMore(textElement, fullText) {
        const maxLength = 180;
        if (fullText.length <= maxLength) {
            textElement.textContent = fullText;
            return;
        }

        const shortText = fullText.substring(0, maxLength) + "...";
        textElement.textContent = shortText;

        const toggle = document.createElement("span");
        toggle.className = "see-more";
        toggle.textContent = " See more";
        toggle.onclick = () => {
            if (toggle.textContent.includes("more")) {
                textElement.textContent = fullText;
                toggle.textContent = " See less";
            } else {
                textElement.textContent = shortText;
                toggle.textContent = " See more";
            }
        };
        textElement.after(toggle);
    }

    // === MODERN POPUP CONFIRMATION (DELETE ANNOUNCEMENT) ===
    function toastConfirm(message, onConfirm) {
        // 🟣 Create semi-transparent background
        const overlay = document.createElement("div");
        overlay.style.position = "fixed";
        overlay.style.inset = "0";
        overlay.style.background = "rgba(0, 0, 0, 0.55)";
        overlay.style.display = "flex";
        overlay.style.alignItems = "center";
        overlay.style.justifyContent = "center";
        overlay.style.zIndex = "9999";
        overlay.style.backdropFilter = "blur(3px)";

        // 🟦 Create popup box
        const box = document.createElement("div");
        box.style.background = "#fff";
        box.style.padding = "26px 30px";
        box.style.borderRadius = "14px";
        box.style.textAlign = "center";
        box.style.width = "320px";
        box.style.boxShadow = "0 8px 25px rgba(0,0,0,0.25)";
        box.style.animation = "popupFade 0.25s ease";

        box.innerHTML = `
        <p style="font-size:16px;font-weight:500;color:#333;margin-bottom:18px;">
            ${message}
        </p>
        <div style="display:flex;justify-content:center;gap:12px;">
            <button id="confirmYes" 
                style="background:#dc3545;color:#fff;padding:8px 14px;border:none;
                border-radius:6px;cursor:pointer;font-size:14px;transition:0.2s;">
                Yes, Delete
            </button>
            <button id="confirmNo" 
                style="background:#ccc;color:#000;padding:8px 14px;border:none;
                border-radius:6px;cursor:pointer;font-size:14px;transition:0.2s;">
                Cancel
            </button>
        </div>
    `;

        overlay.appendChild(box);
        document.body.appendChild(overlay);

        // 🧩 Button Events
        box.querySelector("#confirmYes").onclick = () => {
            onConfirm();
            overlay.remove();
        };
        box.querySelector("#confirmNo").onclick = () => overlay.remove();

        // Optional: close on click outside
        overlay.addEventListener("click", (e) => {
            if (e.target === overlay) overlay.remove();
        });
    }

    // Add simple fade animation
    const style = document.createElement("style");
    style.textContent = `
@keyframes popupFade {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
`;
    document.head.appendChild(style);


    // === LOAD ANNOUNCEMENTS (USER PAGE) ===
    async function loadAnnouncements(searchTerm = "", retryCount = 0) {
        const list = document.querySelector("#announcementFeed");
        if (!list) {
            // Retry only if user is actually on a page that should have announcements
            if (retryCount < 3 && document.body.innerHTML.includes("announcementFeed")) {
                console.warn("Announcement feed not yet ready, retrying...");
                setTimeout(() => loadAnnouncements(searchTerm, retryCount + 1), 500);
            }
            return;
        }

        console.log("📢 Loading user announcements...");

        try {
            const res = await fetch(`backend/get_announcements.php?nocache=${Date.now()}`, {
                cache: 'no-store'
            });
            const data = await res.json();

            if (!Array.isArray(data) || data.length === 0) {
                list.innerHTML = "<p style='color:#777;'>No announcements yet.</p>";
                return;
            }

            const filtered = data.filter(a =>
                a.text.toLowerCase().includes(searchTerm.toLowerCase())
            );

            list.innerHTML = filtered.map(a => {
                const imageHTML = a.image
                    ? `<img src="uploads/${a.image}" class="announcement-img">`
                    : "";
                return `
                <div class="announcement-card">
                    <p class="announcement-text">${a.text}</p>
                    ${imageHTML}
                    <small class="announcement-date">${new Date(a.created_at).toLocaleString()}</small>
                </div>
            `;
            }).join("");

            // Apply see-more logic
            list.querySelectorAll(".announcement-text").forEach(el => {
                const fullText = el.textContent;
                el.textContent = "";
                handleSeeMore(el, fullText);
            });
        } catch (err) {
            console.error(err);
            list.innerHTML = "<p style='color:#777;'> Failed to load announcements.</p>";
        }
    }


    // === LOAD ANNOUNCEMENTS (ADMIN PANEL) ===
    async function loadAnnouncementsAdmin(searchTerm = "") {
        const list = document.querySelector("#announcementList");
        if (!list) {
            console.warn("Admin announcement list not found");
            return;
        }

        console.log(" Loading admin announcements...");
        list.innerHTML = "<p style='color:#777;'>Loading...</p>";

        try {
            const res = await fetch(`backend/get_announcements.php?nocache=${Date.now()}`, {
                cache: 'no-store'
            });
            const data = await res.json();

            if (!Array.isArray(data) || data.length === 0) {
                list.innerHTML = "<p style='color:#777;'>No announcements yet.</p>";
                return;
            }

            const filtered = data.filter(a =>
                a.text.toLowerCase().includes(searchTerm.toLowerCase())
            );

            list.innerHTML = filtered.map(a => {
                const imageHTML = a.image
                    ? `<img src="uploads/${a.image}" class="announcement-img" style="max-width:200px;">`
                    : "";
                return `
                <div class="announcement-card" style="background:#f9f9f9;">
                    <p class="announcement-text">${a.text}</p>
                    ${imageHTML}
                    <small class="announcement-date">${new Date(a.created_at).toLocaleString()}</small>
                    <button type="button" onclick="deleteAnnouncement(${a.id})" 
                        style="background:#e74c3c;color:white;border:none;padding:6px 12px;border-radius:4px;margin-top:8px;cursor:pointer;font-size:13px;">
                        🗑️ Delete
                    </button>
                </div>
            `;
            }).join("");

            list.querySelectorAll(".announcement-text").forEach(el => {
                const fullText = el.textContent;
                el.textContent = "";
                handleSeeMore(el, fullText);
            });
        } catch (err) {
            console.error(err);
            list.innerHTML = "<p style='color:#777;'>⚠️ Failed to load announcements.</p>";
        }
    }

    // === DELETE ANNOUNCEMENT (ADMIN ONLY) ===
    async function deleteAnnouncement(id) {
        toastConfirm("Delete this announcement?", async () => {
            try {
                const formData = new FormData();
                formData.append("id", id);

                const res = await fetch("backend/delete_announcement.php", {
                    method: "POST",
                    body: formData
                });

                const data = await res.json();

                if (data.status === "success") {
                    toast(" Announcement deleted successfully!");
                    loadAnnouncementsAdmin();
                } else {
                    toast(" Failed to delete: " + (data.message || "Unknown error"));
                }
            } catch (err) {
                console.error("Error deleting announcement:", err);
                toast(" Network or server error.");
            }
        });
    }
    window.deleteAnnouncement = deleteAnnouncement;

    // === SEARCH BAR HELPER ===
    function setupAnnouncementSearch(isAdmin) {
        const inputId = isAdmin ? "adminSearch" : "userSearch";
        const listFunc = isAdmin ? loadAnnouncementsAdmin : loadAnnouncements;
        const input = document.getElementById(inputId);
        if (!input) return;
        input.addEventListener("input", () => {
            const term = input.value.trim();
            listFunc(term);
        });
    }

    // === DOM READY ===
    document.addEventListener("DOMContentLoaded", () => {
        const isAdminPanel = window.location.pathname.includes("admin.php");

        if (isAdminPanel) {
            console.log("🧩 Admin panel detected");
            const form = document.querySelector("#announcementForm");
            if (form) {
                form.addEventListener("submit", addAnnouncement);
                console.log("✅ Admin announcement form listener attached");
            }

            const list = document.querySelector("#announcementList");
            if (list && !document.getElementById("adminSearch")) {
                const bar = document.createElement("div");
                bar.className = "search-bar";
                bar.innerHTML = `<input type="text" id="adminSearch" placeholder="Search announcements...">`;
                list.before(bar);
            }
            setupAnnouncementSearch(true);
            loadAnnouncementsAdmin();
        } else {
            console.log(" User page detected");
            const feed = document.querySelector("#announcementFeed");
            if (feed && !document.getElementById("userSearch")) {
                const bar = document.createElement("div");
                bar.className = "search-bar";
                bar.innerHTML = `<input type="text" id="userSearch" placeholder="Search announcements...">`;
                feed.before(bar);
            }
            setupAnnouncementSearch(false);
            loadAnnouncements();
        }
    });


    // === REALTIME ANNOUNCEMENT UPDATES (SSE) ===
    function startAnnouncementStream() {
        if (window.announcementStream) return; // avoid duplicates
        console.log("📡 Starting realtime announcement listener...");

        const source = new EventSource("backend/announcement_stream.php");
        window.announcementStream = source;

        source.onmessage = (event) => {
            if (event.data === "update") {
                console.log("🔔 New announcement detected! Refreshing feed...");
                loadAnnouncements();
            }
        };

        source.onerror = (err) => {
            console.log("ℹ️ SSE temporarily disconnected, retrying...");
            source.close();
            window.announcementStream = null;
            setTimeout(startAnnouncementStream, 5000);
        };

    }
    function startUserOrderStream() {
        if (window.userOrderStream) return; // 🛑 Prevent duplicate connections
        console.log("📡 Starting realtime user order stream...");

        const source = new EventSource("backend/order_stream.php");
        window.userOrderStream = source;

        // 🟢 confirm connection
        source.onopen = () => console.log("✅ SSE connected.");

        source.onmessage = async (event) => {
            console.log("📨 SSE Event Received:", event.data); // debug

            if (event.data === "update") {
                console.log("🔔 Detected update event");

                // 🧠 reload the order history in real-time
                if (typeof window.loadOrderHistory === "function") {
                    console.log("♻️ Reloading order history...");
                    await window.loadOrderHistory();
                }

                if (typeof window.showOrderReady === "function") {
                    try {
                        const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
                        if (!user) {
                            console.warn(" No logged-in user found in localStorage");
                            return;
                        }

                        console.log("📡 Fetching updated orders for:", user.username);

                        const res = await fetch(
                            `backend/get_user_orders.php?username=${encodeURIComponent(user.username)}&_=${Date.now()}`
                        );

                        const orders = await res.json();
                        console.log("📦 Orders fetched:", orders);

                        if (!Array.isArray(orders)) {
                            console.warn(" Invalid order list:", orders);
                            return;
                        }

                        const newReady = orders.filter(
                            o => o.status?.toLowerCase() === "ready" && !window.lastReadyOrders?.has(o.order_number)
                        );
                        console.log("🟢 Found new Ready orders:", newReady);

                        if (newReady.length > 0) {
                            newReady.forEach(o =>
                                showOrderReady(` Order #${o.order_number} is ready for pickup!`)
                            );
                        } else {
                            console.log(" No new Ready orders detected.");
                        }

                        // Update the remembered list
                        window.lastReadyOrders = new Set(
                            orders
                                .filter(o => o.status?.toLowerCase() === "ready")
                                .map(o => o.order_number)
                        );

                    } catch (err) {
                        console.error(" Error checking new Ready orders:", err);
                    }
                }

            }
        };

        // ♻️ Auto-reconnect with cleaner logs
        source.onerror = (err) => {
            console.warn("⚠️ SSE disconnected — retrying in 5s...", err);
            source.close();
            window.userOrderStream = null;
            setTimeout(startUserOrderStream, 5000);
        };
    }

    // ✅ Start stream when the user page loads
    document.addEventListener("DOMContentLoaded", () => startUserOrderStream());


    // Note: toggleSoldOut and deleteItem functions above (DB versions) are used for admin actions.
    // The legacy local versions are removed to avoid conflict.

    // --- Toasts ---
    function toast(msg, timeout = 2500) {
        const wrap = q('#toasts');
        if (!wrap) return;
        const t = document.createElement('div');
        t.className = 'toast';
        t.textContent = msg;
        wrap.appendChild(t);
        setTimeout(() => { t.remove(); }, timeout);
    }
    // === ORDER READY POPUP (upper center with X) ===
    function showOrderReady(message = "Your order is ready for pick up!") {
        // alisin muna kung meron na
        document.querySelectorAll(".order-ready-popup").forEach(el => el.remove());

        const popup = document.createElement("div");
        popup.className = "order-ready-popup";
        popup.innerHTML = `
        <div style="
            position: fixed;
            top: 25px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e4db7;
            color: #fff;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            animation: fadeInDown 0.3s ease;">
            <span>${message}</span>
            <button style="
                background: transparent;
                border: none;
                color: #fff;
                font-size: 18px;
                cursor: pointer;">✖</button>
        </div>
    `;
        document.body.appendChild(popup);

        popup.querySelector("button").addEventListener("click", () => popup.remove());
        setTimeout(() => popup.remove(), 10000);
    }

    // animation style
    const popupAnim = document.createElement("style");
    popupAnim.textContent = `
@keyframes fadeInDown {
    from { opacity: 0; transform: translate(-50%, -20px); }
    to { opacity: 1; transform: translate(-50%, 0); }
}
`;
    document.head.appendChild(popupAnim);

    // --- Navigation ---
    function goto(page) {
        if (!page) return;

        qa('.page').forEach(p => p.classList.remove('active'));

        const el = q('#' + page);
        if (el) el.classList.add('active');

        if (typeof window !== 'undefined') {
            window.location.hash = page;
        }

        const hideSections = ['home', 'intro-section', 'provide-section', 'featured-menu', 'menu'];

        const isolatedPages = ['menu', 'history', 'login', 'announcement'];

        if (isolatedPages.includes(page)) {
            hideSections.forEach(sel => {
                const s = q(sel.startsWith('#') || sel.startsWith('.') ? sel : '.' + sel);
                if (s) s.style.display = 'none';
            });
        } else {
            hideSections.forEach(sel => {
                const s = q(sel.startsWith('#') || sel.startsWith('.') ? sel : '.' + sel);
                if (s) s.style.display = '';
            });
        }

        const header = q('header') || q('.header') || q('#header');
        if (header) {
            if (page === 'home') {
                header.classList.remove('scrolled');
            } else if (['menu', 'history', 'announcement'].includes(page)) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }



        // ✅ Always hide the menu by default
        const menuSection = document.querySelector('#menuList') || document.querySelector('.menu');
        if (menuSection) menuSection.style.display = 'none';

        // ✅ Only show and render when user is actually on Menu page
        if (page === 'menu') {
            if (menuSection) menuSection.style.display = '';
            renderMenu(q('#categoryFilter')?.value || 'all');
        }

        if (page === 'history') loadOrderHistory();
        if (page === 'admin') renderAdmin();

    }

    // --- Preview expansion ---
    let previewExpanded = false;

    function renderPreviewItems(count = 4) {
        const el = q('#preview');
        if (!el) return;

        el.innerHTML = '';
        menu.slice(0, count).forEach(item => {
            const div = document.createElement('div');
            div.className = 'menu-item';
            if (item.soldOut) div.classList.add('sold-out');

            const imageHTML = item.image
                ? `<img src="${item.image}" alt="${item.name}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:8px">`
                : '';
            div.innerHTML = `
    ${imageHTML}
    <h4>${item.name}</h4>
    <div class="meta">${item.cat} · ${formatP(item.price)}</div>
    ${item.soldOut ? `
        <div class="sold-out-overlay"
            style="
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 18px;
                letter-spacing: 1px;
                text-transform: uppercase;
                border-radius: 8px;
                text-align: center;
                z-index: 10;
                pointer-events: none;
                text-shadow: 0 2px 6px rgba(0,0,0,0.6);
            ">
            SOLD OUT
        </div>
    ` : ''}
    <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
        <input type="number" min="1" value="1"
            style="width:76px;border-radius:8px;padding:8px;
            border:1px solid rgba(0,0,0,0.06)" data-qty/>
        <div style="margin-left:auto">
            <button data-id="${item.id}" class="btn btn-primary"${item.soldOut ? ' disabled' : ''}>
                Add to cart
            </button>
        </div>
    </div>
`;

            el.appendChild(div);
        });


    }
    window.showOrderReady = showOrderReady;

    // --- Event wiring (DOMContentLoaded) ---
    document.addEventListener('DOMContentLoaded', async () => {

        // First, load menu from DB (live) before initial render
        await loadMenuFromDB();

        // Navigation wiring
        qa('.nav-links button, [data-nav]').forEach(b => {
            b.addEventListener('click', () => {
                const page = b.dataset.nav;
                if (!page) return;
                goto(page);
                qa('.nav-links button').forEach(x => x.classList.remove('active'));
                b.classList.add('active');
            });
        });

        // Category filter
        const catFilter = q('#categoryFilter');
        if (catFilter) {
            catFilter.addEventListener('change', e => renderMenu(e.target.value));
        }

        // Menu list clicks
        on('#menuList', 'click', e => {
            const btn = e.target.closest('button');
            if (!btn) return;
            const id = btn.dataset.id;
            if (!id) return;
            if (btn.textContent.includes('Add to cart')) {
                const qtyInput = btn.closest('.menu-item').querySelector('input[type=number]');
                const qty = qtyInput ? Number(qtyInput.value) : 1;
                addToCart(id, qty);
                toast(' Added to cart!', 1500);
            }
        });

        // Preview clicks
        on('#preview', 'click', e => {
            const btn = e.target.closest('button');
            if (!btn) return;
            const item = menu.find(m => m.id === Number(btn.dataset.id));
            if (item && item.soldOut) {
                toast('⚠️ Item is sold out', 1500);
                return;
            }
            const qtyInput = btn.closest('.menu-item').querySelector('input[type=number]');
            const qty = qtyInput ? Number(qtyInput.value) : 1;
            addToCart(btn.dataset.id, qty);
            toast(' Added to cart!', 1500);
        });

        // Cart actions
        on('#cartItems', 'click', e => {
            const btn = e.target.closest('button');
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;
            if (action === 'plus') {
                changeQty(id, 1);
                toast('➕ Quantity updated', 1000);
            }
            if (action === 'minus') {
                changeQty(id, -1);
                toast('➖ Quantity updated', 1000);
            }
            if (action === 'remove') {
                removeFromCart(id);
                toast('🗑️ Removed from cart', 1500);
            }
        });

        // Place order
        on('#placeOrder', 'click', () => {
            placeOrder();
        });

        // View orders
        on('#viewOrders', 'click', async () => {
            goto('history');
            qa('.nav-links button').forEach(x => x.classList.remove('active'));
            const btn = q('.nav-links button[data-nav="history"]');
            if (btn) btn.classList.add('active');

            // 🟩 Immediately load colored order history
            if (typeof window.loadOrderHistory === "function") {
                await window.loadOrderHistory();
            }
        });


        // Add item (admin form) -> uses DB add
        on('#addItem', 'click', () => {
            // call DB add function
            addItemToDB();
        });

        // Manage list: sold out checkbox and delete button -> call DB functions
        on('#manageList', 'click', e => {
            const cb = e.target;
            if (cb.tagName === 'INPUT' && cb.type === 'checkbox') {
                toggleSoldOutDB(cb.dataset.id, cb.checked);
                return;
            }
            const del = e.target.closest('button');
            if (del && del.dataset.id) deleteItemDB(del.dataset.id);
        });
        // --- Incoming Orders Control (Fat Fullscreen Modal Version) ---
        on('#incomingOrders', 'click', async (e) => {
            const btn = e.target.closest('button');
            if (!btn) return;

            const num = btn.dataset.number;
            const action = btn.dataset.action;

            e.preventDefault();
            e.stopPropagation();
            document.querySelectorAll('.center-toast').forEach(m => m.remove());

            // --- Update Order Status (Admin) ---
            if (['placed', 'prep', 'ready', 'complete'].includes(action)) {
                const newStatus = {
                    placed: 'Placed',
                    prep: 'Preparing',
                    ready: 'Ready',
                    complete: 'Complete'
                }[action];

                try {
                    const form = new FormData();
                    form.append('order_number', num);
                    form.append('status', newStatus);

                    const res = await fetch('backend/update_order_status.php', {
                        method: 'POST',
                        body: form,
                        cache: 'no-store'
                    });

                    const text = await res.text();
                    let json;
                    try {
                        json = JSON.parse(text);
                    } catch {
                        toast(' Server returned invalid JSON.');
                        console.error('Invalid JSON from update_order_status.php:', text);
                        return;
                    }

                    if (json.status === 'success') {
                        toast(` Order #${num} marked as ${newStatus}`);

                        // 🔹 Visual feedback for button highlight
                        const clickedBtn = e.target.closest('button[data-action]');
                        if (clickedBtn) {
                            const siblings = clickedBtn.parentElement.querySelectorAll('button');
                            siblings.forEach(b => b.classList.remove('btn-primary'));
                            siblings.forEach(b => b.classList.add('btn-ghost'));
                            clickedBtn.classList.remove('btn-ghost');
                            clickedBtn.classList.add('btn-primary');
                        }

                        // 🔸 No need to force manual refresh
                        // SSE will automatically update admin & user UI
                        console.log(`📡 SSE will handle refresh for Order #${num}`);

                    } else {
                        toast(` ${json.message || 'Failed to update order'}`);
                    }

                } catch (err) {
                    console.error('⚠️ Failed to update order:', err);
                    toast(' Network error while updating order.');
                }

                return;
            }


            // --- View Order Info ---
            if (action === 'view') {
                try {
                    const res = await fetch(`backend/get_order_details.php?order_number=${num}`);
                    const order = await res.json();
                    if (!order || order.status === 'error') return toast(' Order not found.');

                    const items = JSON.parse(order.items_json || '[]');
                    const itemsHTML = items.map(i => `
                <div style="display:flex;justify-content:space-between;
                            padding:12px 0;border-bottom:1px solid #ddd;">
                    <div>
                        <div style="font-weight:600;font-size:18px;">${i.name}</div>
                        <div style="font-size:14px;color:#666;">Qty: ${i.qty}</div>
                    </div>
                    <div style="font-weight:700;color:#1e4db7;font-size:16px;">
                        ₱${(i.price * i.qty).toFixed(2)}
                    </div>
                </div>`).join('');

                    // 🔥 Dark Overlay
                    const overlay = document.createElement('div');
                    overlay.classList.add('order-modal-overlay'); // ✅ para madetect natin sa refresh check
                    overlay.style.cssText = `
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.75);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                backdrop-filter: blur(3px);
                animation: fadeIn 0.3s ease;
            `;

                    // 🔵 Big Thick Modal
                    const modal = document.createElement('div');
                    modal.style.cssText = `
                position: relative;
                background: #fff;
                width: 95%;
                max-width: 950px;
                height: 85vh;
                border-radius: 20px;
                padding: 50px 60px;
                overflow-y: auto;
                box-shadow: 0 8px 40px rgba(0,0,0,0.3);
                font-family: 'Poppins', Arial, sans-serif;
                animation: slideIn 0.3s ease;
            `;

                    modal.innerHTML = `
                <button style="position:absolute;top:25px;right:35px;border:none;
                               background:transparent;font-size:30px;cursor:pointer;
                               color:#333;font-weight:bold;">✖</button>

                <h1 style="color:#1e4db7;margin-top:0;border-bottom:3px solid #1e4db7;
                           padding-bottom:8px;font-size:26px;">
                    Order #${order.order_number}
                </h1>

                <div style="font-size:17px;line-height:1.7;margin-bottom:25px;">
                    <p><b>Name:</b> ${order.fullname}</p>
                    <p><b>Pickup Time:</b> ${order.pickup}</p>
                    <p><b>Type:</b> ${order.pickup === 'recess' ? 'Recess' : 'Lunch'}</p>
                </div>

                <h2 style="font-size:22px;margin-bottom:10px;"> Items Ordered</h2>
                <div style="padding:20px;background:#fafafa;border-radius:12px;">
                    ${itemsHTML}
                </div>

                <div style="margin-top:25px;text-align:right;
                            font-size:22px;font-weight:700;color:#1e4db7;">
                    Total: ₱${Number(order.total).toFixed(2)}
                </div>
            `;

                    overlay.appendChild(modal);
                    document.body.appendChild(overlay);

                    // 🔴 Close Button & Outside Click
                    const closeBtn = modal.querySelector('button');
                    closeBtn.addEventListener('click', () => {
                        modal.style.animation = 'fadeOut 0.25s ease';
                        overlay.style.animation = 'fadeOut 0.25s ease';
                        setTimeout(() => overlay.remove(), 250);
                    });
                    overlay.addEventListener('click', (ev) => {
                        if (ev.target === overlay) closeBtn.click();
                    });

                    // 🔹 Animations
                    const style = document.createElement('style');
                    style.innerHTML = `
                @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
                @keyframes fadeOut { from {opacity:1;} to {opacity:0;} }
                @keyframes slideIn { from {transform:translateY(30px);opacity:0;}
                                     to {transform:translateY(0);opacity:1;} }
            `;
                    document.head.appendChild(style);

                } catch (err) {
                    console.error(err);
                    toast(' Failed to load order info.');
                }
            }
        });


        // Toggle preview
        const togglePreviewBtn = q('#togglePreview');
        if (togglePreviewBtn) {
            togglePreviewBtn.addEventListener('click', () => {
                if (previewExpanded) {
                    renderPreviewItems(4);
                    togglePreviewBtn.textContent = 'See More';
                } else {
                    renderPreviewItems(menu.length);
                    togglePreviewBtn.textContent = 'See Less';
                }
                previewExpanded = !previewExpanded;
            });
        }

        // Auth modal variables (some used later)
        const loginBtn = q('#loginBtn');
        const authModal = q('#authModal');
        const closeModal = q('.auth-content .close');
        const loginForm = q('#loginForm');
        const signupForm = q('#signupForm');
        const showSignup = q('#showSignup');
        const showLogin = q('#showLogin');

        if (loginBtn && authModal && loginForm && signupForm) {
            loginBtn.addEventListener('click', () => {
                const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
                const isAdmin = localStorage.getItem("canteen_admin") === "true";

                // if already logged in, show dropdown instead
                if (user || isAdmin) return;

                // otherwise, open login modal
                authModal.style.display = 'flex';
                loginForm.style.display = 'block';
                signupForm.style.display = 'none';
            });
        }

        if (closeModal && authModal) {
            closeModal.addEventListener('click', () => {
                authModal.style.display = 'none';
            });
        }

        if (showSignup && loginForm && signupForm) {
            showSignup.addEventListener('click', () => {
                loginForm.style.display = 'none';
                signupForm.style.display = 'block';
            });
        }

        if (showLogin && loginForm && signupForm) {
            showLogin.addEventListener('click', () => {
                loginForm.style.display = 'block';
                signupForm.style.display = 'none';
            });
        }

        // Menu search
        const menuSearch = q('#menuSearch');
        if (menuSearch) {
            menuSearch.addEventListener('input', () => {
                const term = menuSearch.value.toLowerCase();
                qa('#menuList .menu-item').forEach(itemEl => {
                    const h4 = itemEl.querySelector('h4');
                    if (h4) {
                        const name = h4.textContent.toLowerCase();
                        itemEl.style.display = name.includes(term) ? '' : 'none';
                    }
                });
            });
        }

        // Header scroll effect — only affects home page so it won't override goto()
        const header = q('header') || q('.header') || q('#header');
        if (header) {
            window.addEventListener('scroll', () => {
                const currentPage = (window.location.hash || 'home').replace('#', '');
                if (currentPage !== 'home') return; // only home reacts to scroll
                if (window.scrollY > 20) header.classList.add('scrolled');
                else header.classList.remove('scrolled');
            });
        }


        // Admin login modal
        const openAdmin = q('#openAdmin');
        const adminModal = q('#adminLoginModal');
        const closeAdminModal = q('#closeAdminModal');

        if (openAdmin && adminModal) {
            openAdmin.addEventListener('click', (e) => {
                e.preventDefault();

                // Always re-check current storage state
                const isAdmin = localStorage.getItem("canteen_admin") === "true";

                if (isAdmin) {
                    // Redirect to admin page directly
                    window.location.href = "admin.php";
                } else {
                    // Ensure modal is clean before showing
                    adminModal.style.display = 'flex';
                    const adminUsername = q('#adminUsername');
                    const adminPassword = q('#adminPassword');
                    if (adminUsername) adminUsername.value = "";
                    if (adminPassword) adminPassword.value = "";
                }
            });
        }



        if (closeAdminModal && adminModal) {
            closeAdminModal.addEventListener('click', () => {
                adminModal.style.display = 'none';
            });
        }

        // Logout (simple)
        const logoutBtn = q('#logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => {
                // Properly clear admin data
                isAdminLoggedIn = false;
                storage.set('canteen_admin', false);
                localStorage.removeItem("canteen_admin");
                localStorage.removeItem("admin_data");

                // Hide admin login modal if open
                const adminModal = q('#adminLoginModal');
                if (adminModal) adminModal.style.display = 'none';

                toast(' Logged out successfully', 2000);

                // Refresh state and reset login button text
                const loginBtn = q('#loginBtn');
                if (loginBtn) {
                    loginBtn.textContent = "Login";
                    loginBtn.style.color = "";
                    loginBtn.style.fontWeight = "";
                }

                goto('home');
            });
        }



        // Close admin
        const closeAdmin = q('#closeAdmin');
        if (closeAdmin) {
            closeAdmin.addEventListener('click', () => {
                goto('home');
            });
        }

        // Close modals on outside click
        window.addEventListener('click', (e) => {
            if (e.target === authModal) {
                authModal.style.display = 'none';
            }
            if (e.target === adminModal) {
                adminModal.style.display = 'none';
            }
        });

        // Initial render calls (menu already loaded above)
        renderPreviewItems(4);
        renderPreview();
        renderMenu();
        renderCart();
        renderHistory();

        // Keyboard shortcut (dev)
        document.addEventListener('keydown', e => {
            if (e.key === 'a') addToCart(1, 1);
        });
    });

    // Expose for debugging (keeps original variable names)
    window._canteen = { getMenu: () => menu, orders, cart, addToCart };
    window.goto = goto;
    window.renderAdmin = renderAdmin;
    window.toast = toast;

})(); // end wrapper


// === USER AUTHENTICATION MODULE ===
// Keep as separate IIFE to preserve original behavior (unchanged logic)
(() => {
    document.addEventListener("DOMContentLoaded", () => {
        const signupForm = document.querySelector("#signupForm");
        const loginForm = document.querySelector("#loginForm");
        const authModal = document.querySelector("#authModal");
        const loginBtn = document.querySelector("#loginBtn");
        const showLogin = document.querySelector("#showLogin");
        const showSignup = document.querySelector("#showSignup");

        function updateLoginButton() {
            const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
            const isAdmin = localStorage.getItem("canteen_admin") === "true";
            const adminData = JSON.parse(localStorage.getItem("admin_data") || "null");

            if (isAdmin && adminData && loginBtn) {
                // Admin logged in
                loginBtn.textContent = adminData.username || "Admin";
                loginBtn.style.color = "#F0f0f0";
                loginBtn.style.fontWeight = "600";
            } else if (user && loginBtn) {
                // Normal user logged in
                loginBtn.textContent = user.fullname;
                loginBtn.style.color = "#F0f0f0";
                loginBtn.style.fontWeight = "600";
            } else if (loginBtn) {
                // Default (not logged in)
                loginBtn.textContent = "Login";
                loginBtn.style.color = "";
                loginBtn.style.fontWeight = "";
            }
        }

        updateLoginButton();
        renderNavbar();
        // ✅ SIGN UP (safe version)
        if (signupForm) {
            let isSubmitting = false;

            signupForm.addEventListener("submit", async (e) => {
                e.preventDefault();

                if (isSubmitting) return; // prevent double submit
                isSubmitting = true;

                const submitBtn = signupForm.querySelector("button[type='submit']");
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = "Submitting...";
                }

                const data = new FormData(signupForm);

                try {
                    const res = await fetch("backend/signup.php", {
                        method: "POST",
                        body: data
                    });
                    const json = await res.json();

                    if (json.status === "success") {
                        toast(" " + json.message, 2000);
                        signupForm.reset();
                        if (showLogin) showLogin.click();
                    } else {
                        toast(" " + json.message, 2000);
                    }
                } catch (err) {
                    console.error(err);
                    toast(" Server error. Please try again later.", 2000);
                } finally {
                    isSubmitting = false;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = "Sign Up";
                    }
                }
            });
        }

        // LOGIN
        if (loginForm) {
            loginForm.addEventListener("submit", async (e) => {
                e.preventDefault();
                const data = new FormData(loginForm);

                try {
                    const res = await fetch("backend/login.php", {
                        method: "POST",
                        body: data
                    });
                    const json = await res.json();

                    if (json.status === "success") {
                        toast(`👋 Welcome back, ${json.user.fullname}!`, 2000);
                        localStorage.setItem("canteenUser", JSON.stringify(json.user));
                        updateLoginButton();
                        if (authModal) authModal.style.display = "none";
                        loginForm.reset();
                        renderNavbar();

                        attachDropdownEvents();
                    } else {
                        toast(` ${json.message}`, 2000);
                    }
                } catch (err) {
                    console.error(err);
                    toast(" Server error. Please try again later.", 2000);
                }
            });
        }
        function centerToast(message, duration = 2500) {
            // Remove existing toast if visible
            const existing = document.querySelector('.center-toast');
            if (existing) existing.remove();

            const toastDiv = document.createElement('div');
            toastDiv.className = 'center-toast';
            toastDiv.textContent = message;

            Object.assign(toastDiv.style, {
                position: 'fixed',
                top: '50%',
                left: '50%',
                transform: 'translate(-50%, -50%)',
                background: '#333',
                color: '#fff',
                padding: '16px 24px',
                borderRadius: '10px',
                fontSize: '16px',
                textAlign: 'center',
                zIndex: '9999',
                boxShadow: '0 4px 20px rgba(0,0,0,0.2)',
                opacity: '0',
                transition: 'opacity 0.3s ease'
            });

            document.body.appendChild(toastDiv);
            setTimeout(() => (toastDiv.style.opacity = '1'), 10);

            setTimeout(() => {
                toastDiv.style.opacity = '0';
                setTimeout(() => toastDiv.remove(), 300);
            }, duration);
        }

        // ADMIN LOGIN
        const adminLoginBtn = document.getElementById("adminLoginBtn");
        const adminUsername = document.getElementById("adminUsername");
        const adminPassword = document.getElementById("adminPassword");
        const adminModal = document.getElementById("adminLoginModal");

        if (adminLoginBtn && adminUsername && adminPassword) {
            adminLoginBtn.addEventListener("click", async (e) => {
                e.preventDefault();

                const formData = new FormData();
                formData.append("username", adminUsername.value.trim());
                formData.append("password", adminPassword.value.trim());

                try {
                    const res = await fetch("backend/admin_login.php", {
                        method: "POST",
                        body: formData
                    });
                    const json = await res.json();

                    if (json.status === "success") {
                        localStorage.setItem("canteen_admin", "true");
                        localStorage.setItem("admin_data", JSON.stringify(json.admin));
                        toast(" Welcome, Admin!", 2000);
                        renderNavbar();
                        attachDropdownEvents();
                        if (adminModal) adminModal.style.display = "none";

                        // ✅ Only redirect if not already viewing index.php
                        if (!sessionStorage.getItem("came_from_admin")) {
                            window.location.href = "admin.php";
                        }

                        loginBtn.textContent = json.admin.username || "Admin";


                        adminUsername.value = "";
                        adminPassword.value = "";
                    } else {
                        toast(" " + json.message, 2000);
                    }
                } catch (err) {
                    console.error(err);
                    toast(" Server error. Please try again later.", 2000);
                }
            });
        }


    });
    // Auto-hide login modals if already logged in
    const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
    const isAdmin = localStorage.getItem("canteen_admin") === "true";
    const authModal = document.querySelector("#authModal");
    const adminModal = document.getElementById("adminLoginModal");
    if ((user || isAdmin) && authModal) authModal.style.display = "none";
    if (isAdmin && adminModal) adminModal.style.display = "none";

})();// ✅ Create dropdown container once (lagi nang meron)

// ✅ Create dropdown container once (lagi nang meron)
if (!document.querySelector(".user-dropdown")) {
    const dropdown = document.createElement("div");
    dropdown.className = "user-dropdown";
    dropdown.style.position = "fixed";
    dropdown.style.background = "#1e4db7";
    dropdown.style.border = "1px solid #ccc";
    dropdown.style.borderRadius = "8px";
    dropdown.style.display = "none";
    dropdown.style.flexDirection = "column";
    dropdown.style.boxShadow = "0 4px 12px rgba(0,0,0,0.15)";
    dropdown.style.zIndex = "9999";
    dropdown.style.minWidth = "120px";
    document.body.appendChild(dropdown);
}

// ✅ RENDER NAVBAR BASED ON LOGIN STATE
function renderNavbar() {
    const nav = document.getElementById("navbarLinks");
    if (!nav) return;

    const isAdmin = localStorage.getItem("canteen_admin") === "true";
    const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
    const adminData = JSON.parse(localStorage.getItem("admin_data") || "null");

    // clear all buttons first
    nav.innerHTML = "";

    // always visible
    nav.innerHTML += `
        <button data-nav="home" class="active">Home</button>
        <button data-nav="announcement">Announcement</button>
    `;

    if (isAdmin && adminData) {
        // ✅ Admin navbar
        nav.innerHTML += `
            <button id="loginBtn">${adminData.username}</button>
        `;
    } else if (user) {
        // ✅ Normal user navbar
        nav.innerHTML += `
            <button data-nav="menu">Menu</button>
            <button data-nav="history">History</button>
            <button id="loginBtn">${user.fullname}</button>
        `;
    } else {
        // ✅ Guest navbar
        nav.innerHTML += `
            <button id="loginBtn">Login</button>
        `;
    }

    // ✅ Reattach navigation + dropdown after each render
    attachNavbarNavigation();
    attachDropdownEvents();
}

// ✅ HANDLE NAVIGATION BUTTONS
function attachNavbarNavigation() {
    const navButtons = document.querySelectorAll('#navbarLinks button[data-nav]');
    navButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const page = btn.dataset.nav;
            if (!page) return;

            if (typeof goto === "function") goto(page);

            document.querySelectorAll('#navbarLinks button')
                .forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
}

// ✅ DROPDOWN FUNCTION (Admin Panel / Logout / Login)
function attachDropdownEvents() {
    const loginBtn = document.querySelector("#loginBtn");
    const userDropdown = document.querySelector(".user-dropdown");
    const authModal = document.querySelector("#authModal");
    const loginForm = document.querySelector("#loginForm");
    const signupForm = document.querySelector("#signupForm");

    if (!loginBtn || !userDropdown) return;

    // Remove old event to prevent double click bug
    const newLoginBtn = loginBtn.cloneNode(true);
    loginBtn.parentNode.replaceChild(newLoginBtn, loginBtn);

    newLoginBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
        const isAdmin = localStorage.getItem("canteen_admin") === "true";

        if (user || isAdmin) {
            userDropdown.innerHTML = isAdmin
                ? `
                    <button id="goAdminPanel" style="padding:8px 12px;border:none;background:none;width:100%;text-align:left;color:#FDB813;">Admin Panel</button>
                    <button id="userLogoutBtn" style="padding:8px 12px;border:none;background:none;width:100%;text-align:left;color:#FDB813;">Logout</button>
                  `
                : `
                    <button id="userLogoutBtn" style="padding:8px 12px;border:none;background:none;width:100%;text-align:left;color:#FDB813;">Logout</button>
                  `;

            const rect = newLoginBtn.getBoundingClientRect();
            userDropdown.style.top = rect.bottom + "px";
            userDropdown.style.left = rect.left + "px";
            userDropdown.style.width = rect.width + "px";
            userDropdown.style.display =
                userDropdown.style.display === "block" ? "none" : "block";
        } else {
            authModal.style.display = "flex";
            loginForm.style.display = "block";
            signupForm.style.display = "none";
        }
    });
    userDropdown.addEventListener("click", (e) => {
        const id = e.target.id;

        if (id === "userLogoutBtn") {
            localStorage.removeItem("canteenUser");
            localStorage.removeItem("canteen_admin");
            localStorage.removeItem("admin_data");
            userDropdown.style.display = "none";
            renderNavbar();
            toast(" Logged out successfully", 2000);
            if (typeof goto === "function") goto("home");
        }

        if (id === "goAdminPanel") {
            userDropdown.style.display = "none";
            window.location.href = "admin.php";
        }
    });

    document.addEventListener("click", (e) => {
        if (!userDropdown.contains(e.target) && e.target.id !== "loginBtn") {
            userDropdown.style.display = "none";
        }
    });
}

function renderFeaturedMenu() {
    const featuredList = document.getElementById('featuredMenuList');
    if (!featuredList) return;

    featuredList.innerHTML = '';

    // Get menu data from DB
    const menuData = (window._canteen && window._canteen.getMenu())
        ? window._canteen.getMenu().slice(0, 20) // ✅ only first 20
        : [];

    if (menuData.length === 0) {
        featuredList.innerHTML = '<div class="muted" style="text-align:center;width:100%">No featured items available</div>';
        return;
    }

    // ✅ Style container for side scroll (not wrap)
    featuredList.style.display = 'flex';
    featuredList.style.overflowX = 'auto';
    featuredList.style.scrollBehavior = 'smooth';
    featuredList.style.padding = '10px'; // ✅ 10px padding total
    featuredList.style.gap = '12px';
    featuredList.style.boxSizing = 'border-box';
    featuredList.style.scrollSnapType = 'x mandatory';

    menuData.forEach(item => {
        const div = document.createElement('div');
        div.className = 'menu-item'; // keep your existing card design
        div.style.flex = '0 0 180px'; // ✅ fixed width for horizontal scroll
        div.style.scrollSnapAlign = 'start';
        div.innerHTML = `
            ${item.image ? `<img src="${item.image}" alt="${item.name}" style="width:100%;height:140px;object-fit:cover;border-radius:8px;margin-bottom:8px;">` : ''}
            <h4>${item.name}</h4>
            <div class="meta">${item.cat} · ₱${Number(item.price).toFixed(2)}</div>
            ${item.soldOut ? '<div class="sold-out-overlay">SOLD OUT</div>' : ''}
        `;
        featuredList.appendChild(div);
    });
}

document.addEventListener("DOMContentLoaded", () => {
    const container = document.querySelector('.menu-preview');
    const left = document.getElementById('scrollLeft');
    const right = document.getElementById('scrollRight');
    if (container && left && right) {
        left.addEventListener('click', () => container.scrollBy({ left: -300, behavior: 'smooth' }));
        right.addEventListener('click', () => container.scrollBy({ left: 300, behavior: 'smooth' }));
    }
});
// ⚠️ REMOVED: Automatic polling disabled to prevent database query limit errors
// SSE streams handle real-time updates. Manual refresh available if needed.


const ws = new WebSocket('ws://localhost:8080');

ws.onopen = () => console.log('🔗 Connected to WebSocket server');
ws.onmessage = (event) => {
    const feed = document.getElementById('announcementFeed');
    const msg = JSON.parse(event.data);
    const div = document.createElement('div');
    div.style = "padding:12px;border:1px solid #ddd;border-radius:8px;margin-bottom:10px;";
    div.innerHTML = `<div style="white-space:pre-wrap;">${msg.text}</div>
                     <small style="color:#777;">${msg.date}</small>`;
    feed.prepend(div);
};
// ===== TOAST HELPER =====
function toast(message, type = "success") {
    const toast = document.createElement("div");
    toast.className = `toast ${type}`;
    toast.textContent = message;

    document.body.appendChild(toast);
    // Trigger animation
    setTimeout(() => toast.classList.add("show"), 100);

    // Auto hide after 4s
    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}
// ===== CUSTOM CONFIRM MODAL (pure JS, auto-create) =====
function showConfirm(message = "Are you sure?", onConfirm) {
    // Create backdrop
    const backdrop = document.createElement("div");
    backdrop.style.cssText = `
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
  `;

    // Create modal box
    const box = document.createElement("div");
    box.style.cssText = `
    background: #fff;
    border-radius: 12px;
    padding: 25px 30px;
    text-align: center;
    width: 340px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    animation: fadeIn 0.2s ease-out;
  `;
    box.innerHTML = `
    <h3 style="margin:0 0 10px;color:#333;">Confirm Action</h3>
    <p style="font-size:15px;color:#555;">${message}</p>
    <div style="display:flex;gap:10px;justify-content:center;margin-top:20px;">
      <button id="confirmYes" style="background:#e74c3c;color:#fff;border:none;
          padding:8px 18px;border-radius:8px;cursor:pointer;font-weight:600;">
        Yes
      </button>
      <button id="confirmNo" style="background:#ccc;color:#333;border:none;
          padding:8px 18px;border-radius:8px;cursor:pointer;font-weight:600;">
        Cancel
      </button>
    </div>
  `;

    backdrop.appendChild(box);
    document.body.appendChild(backdrop);

    // Add button actions
    const yesBtn = box.querySelector("#confirmYes");
    const noBtn = box.querySelector("#confirmNo");

    yesBtn.onclick = () => {
        document.body.removeChild(backdrop);
        onConfirm?.();
    };
    noBtn.onclick = () => {
        document.body.removeChild(backdrop);
    };

    // Allow ESC key to close
    document.addEventListener("keydown", function escHandler(e) {
        if (e.key === "Escape") {
            document.body.removeChild(backdrop);
            document.removeEventListener("keydown", escHandler);
        }
    });
}

// (Optional fade animation)
const style = document.createElement("style");
style.textContent = `
@keyframes fadeIn {
  from {opacity: 0; transform: scale(0.9);}
  to {opacity: 1; transform: scale(1);}
}`;
document.head.appendChild(style);

// === USER MANAGEMENT (Admin) ===
async function loadUsers(searchTerm = "") {
    try {
        const res = await fetch("backend/get_users.php");
        const users = await res.json();
        const list = document.getElementById("userList");
        if (!list) return;

        const filtered = users.filter(u =>
            u.fullname.toLowerCase().includes(searchTerm.toLowerCase()) ||
            u.username.toLowerCase().includes(searchTerm.toLowerCase()) ||
            u.email.toLowerCase().includes(searchTerm.toLowerCase())
        );

        if (filtered.length === 0) {
            list.innerHTML = "<p class='muted'>No users found.</p>";
            return;
        }

        list.innerHTML = filtered.map(u => `
  <div class="user-card">
    <div class="user-info">
      <h4>${u.fullname}</h4>
      <p>
        <b>${u.username}</b> • ${u.email}<br>
        Grade: ${u.grade_level || '-'} | Section: ${u.section || '-'}<br>
        <span class="muted">Status: 
          <b style="color:${u.status === 'approved' ? '#27ae60' : '#f39c12'};">
            ${u.status}
          </b>
        </span>
      </p>
    </div>
    <div class="user-actions">
      <button class="view-btn" onclick="viewUserInfo(${u.id})">View Info</button>
      <button class="edit-btn" onclick="editUserInfo(${u.id})">Edit Info</button>
      ${u.status === "pending" ? `
        <button class="approve-btn" onclick="approveUser(${u.id}, this)">Approve</button>
      ` : ""}
      <button class="delete-btn" onclick="deleteUser(${u.id}, this)">Delete</button>
    </div>
  </div>
`).join("");

    } catch (err) {
        console.error("Error loading users:", err);
    }
}

// ✅ Approve user instantly
async function approveUser(id, btn) {
    btn.disabled = true;
    btn.textContent = "Approving...";
    const form = new FormData();
    form.append("id", id);
    const res = await fetch("backend/approve_user.php", { method: "POST", body: form });
    const json = await res.json();
    if (json.status === "success") {
        btn.parentElement.parentElement.querySelector(".muted b").textContent = "approved";
        btn.parentElement.parentElement.querySelector(".muted b").style.color = "green";
        btn.remove(); // remove approve button
        toast("✅ User approved successfully!");
    } else {
        toast("⚠️ Failed to approve user.");
    }
}

function deleteUser(id, btn) {
    // Create modal overlay
    const modal = document.createElement("div");
    modal.style.position = "fixed";
    modal.style.top = "0";
    modal.style.left = "0";
    modal.style.width = "100%";
    modal.style.height = "100%";
    modal.style.background = "rgba(0,0,0,0.4)";
    modal.style.display = "flex";
    modal.style.justifyContent = "center";
    modal.style.alignItems = "center";
    modal.style.zIndex = "9999";

    modal.innerHTML = `
    <div style="
      background:#fff;
      padding:24px;
      border-radius:12px;
      text-align:center;
      box-shadow:0 4px 20px rgba(0,0,0,0.15);
      min-width:320px;
      max-width:400px;
    ">
      <h3 style="margin:0 0 12px;font-size:18px;font-weight:600;">Delete this user?</h3>
      <p style="margin:0 0 20px;font-size:14px;color:#666;">
        Are you sure you want to permanently delete this user?
      </p>
      <div style="display:flex;gap:10px;justify-content:center;">
        <button id="confirmDeleteUser" style="
          background:#d9534f;
          color:#fff;
          border:none;
          border-radius:6px;
          padding:10px 20px;
          font-weight:500;
        ">Yes, Delete</button>
        <button id="cancelDeleteUser" style="
          background:#f0f0f0;
          border:none;
          border-radius:6px;
          padding:10px 20px;
          font-weight:500;
        ">Cancel</button>
      </div>
    </div>
  `;
    document.body.appendChild(modal);

    // Cancel button
    modal.querySelector("#cancelDeleteUser").addEventListener("click", () => {
        modal.remove();
    });

    // Confirm delete
    modal.querySelector("#confirmDeleteUser").addEventListener("click", async () => {
        try {
            const res = await fetch("backend/delete_user.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "id=" + encodeURIComponent(id)
            });
            const json = await res.json();

            if (json.status === "success") {
                toast("User deleted successfully", 2000);
                const card = btn.closest(".card, .user-card");
                if (card) {
                    card.style.transition = "opacity 0.3s ease";
                    card.style.opacity = "0";
                    setTimeout(() => card.remove(), 300);
                }
            } else {
                toast("⚠️ " + json.message, 2000);
            }
        } catch (err) {
            console.error("Delete error:", err);
            toast("⚠️ Failed to delete user.", 2000);
        } finally {
            modal.remove();
        }
    });
}



// 🔍 Search bar event
document.addEventListener("DOMContentLoaded", () => {
    const search = document.getElementById("userSearch");
    if (search) {
        search.addEventListener("input", () => loadUsers(search.value));
        loadUsers(); // initial load
    }
});

// === VIEW USER INFO (Styled like Order Modal) ===
async function viewUserInfo(id) {
    try {
        const res = await fetch(`backend/get_user.php?id=${id}`);
        const user = await res.json();

        if (!user) return toast("⚠️ User not found.", 2000);

        // Overlay background
        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(3px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        `;

        // Modal box
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: relative;
            background: #fff;
            width: 90%;
            max-width: 800px;
            height: auto;
            max-height: 85vh;
            overflow-y: auto;
            border-radius: 20px;
            padding: 40px 50px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.3);
            font-family: 'Poppins', Arial, sans-serif;
            animation: slideIn 0.3s ease;
        `;

        modal.innerHTML = `
            <button style="position:absolute;top:25px;right:35px;border:none;
                background:transparent;font-size:28px;cursor:pointer;color:#333;font-weight:bold;">✖</button>

            <h1 style="color:#1e4db7;margin-top:0;border-bottom:3px solid #1e4db7;
                padding-bottom:8px;"> User Information</h1>

            <div style="font-size:17px;line-height:1.8;margin-top:10px;">
                <p><b>Full Name:</b> ${user.fullname}</p>
                <p><b>Email:</b> ${user.email}</p>
                <p><b>Username:</b> ${user.username}</p>
                <p><b>Password:</b> ••••••••</p>
                <p><b>LRN:</b> ${user.lrn || '-'}</p>
                <p><b>Grade Level:</b> ${user.grade_level || '-'}</p>
                <p><b>Section:</b> ${user.section || '-'}</p>
                <p><b>Status:</b> 
                    <span style="color:${user.status === 'approved' ? '#27ae60' : '#f39c12'};">
                        ${user.status}
                    </span>
                </p>
            </div>
        `;

        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        // Close button & click outside
        const closeBtn = modal.querySelector('button');
        closeBtn.addEventListener('click', () => {
            modal.style.animation = 'fadeOut 0.25s ease';
            overlay.style.animation = 'fadeOut 0.25s ease';
            setTimeout(() => overlay.remove(), 250);
        });
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeBtn.click();
        });

        // Add animations
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
            @keyframes fadeOut { from {opacity:1;} to {opacity:0;} }
            @keyframes slideIn { from {transform:translateY(30px);opacity:0;} to {transform:translateY(0);opacity:1;} }
        `;
        document.head.appendChild(style);

    } catch (err) {
        console.error(err);
        toast(" Failed to load user info.", 2000);
    }
}
// === EDIT USER INFO (Styled like Order Modal) ===
async function editUserInfo(id) {
    try {
        const res = await fetch(`backend/get_user.php?id=${id}`);
        const user = await res.json();

        if (!user) return toast("⚠️ User not found.", 2000);

        // Overlay background
        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(3px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        `;

        // Modal box
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: relative;
            background: #fff;
            width: 90%;
            max-width: 800px;
            height: auto;
            max-height: 85vh;
            overflow-y: auto;
            border-radius: 20px;
            padding: 40px 50px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.3);
            font-family: 'Poppins', Arial, sans-serif;
            animation: slideIn 0.3s ease;
        `;

        modal.innerHTML = `
            <button style="position:absolute;top:25px;right:35px;border:none;
                background:transparent;font-size:28px;cursor:pointer;color:#333;font-weight:bold;">✖</button>

            <h1 style="color:#1e4db7;margin-top:0;border-bottom:3px solid #1e4db7;
                padding-bottom:8px;"> Edit User Information</h1>

            <form id="editUserForm" style="font-size:16px;line-height:1.8;margin-top:10px;">
                <label><b>Full Name</b></label>
                <input type="text" name="fullname" value="${user.fullname}" required style="width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:8px;">

                <label><b>Email</b></label>
                <input type="email" name="email" value="${user.email}" required style="width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:8px;">

                <label><b>Username</b></label>
                <input type="text" name="username" value="${user.username}" required style="width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:8px;">

                <label><b>Password</b></label>
                <input type="password" name="password" placeholder="Enter new password (optional)" style="width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:8px;">

                <label><b>LRN</b></label>
                <input type="text" name="lrn" value="${user.lrn || ''}" style="width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:8px;">

                <label><b>Grade Level</b></label>
                <input type="text" name="grade_level" value="${user.grade_level || ''}" style="width:100%;padding:10px;margin:5px 0 15px;border:1px solid #ccc;border-radius:8px;">

                <label><b>Section</b></label>
                <input type="text" name="section" value="${user.section || ''}" style="width:100%;padding:10px;margin:5px 0 25px;border:1px solid #ccc;border-radius:8px;">

                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button type="submit" style="background:#1e4db7;color:#fff;border:none;
                        padding:10px 22px;border-radius:8px;cursor:pointer;font-weight:600;">Save Changes</button>
                    <button type="button" class="close-btn" style="background:#ccc;border:none;
                        padding:10px 22px;border-radius:8px;cursor:pointer;font-weight:600;">Cancel</button>
                </div>
            </form>
        `;

        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        // Close button & click outside
        const closeBtn = modal.querySelector('button.close-btn') || modal.querySelector('button:nth-of-type(1)');
        const topCloseBtn = modal.querySelector('button:nth-of-type(1)');
        [topCloseBtn, closeBtn].forEach(btn => {
            if (btn) btn.addEventListener('click', () => {
                modal.style.animation = 'fadeOut 0.25s ease';
                overlay.style.animation = 'fadeOut 0.25s ease';
                setTimeout(() => overlay.remove(), 250);
            });
        });
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) topCloseBtn.click();
        });

        // Save handler
        const form = modal.querySelector('#editUserForm');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            formData.append("id", id);

            try {
                const updateRes = await fetch("backend/update_user.php", {
                    method: "POST",
                    body: formData
                });
                const json = await updateRes.json();

                toast(json.message, 2000);
                if (json.status === "success") {
                    overlay.remove();
                    loadUsers();
                }
            } catch (err) {
                console.error(err);
                toast(" Failed to update user info.", 2000);
            }
        });

        // Add animations
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
            @keyframes fadeOut { from {opacity:1;} to {opacity:0;} }
            @keyframes slideIn { from {transform:translateY(30px);opacity:0;} to {transform:translateY(0);opacity:1;} }
        `;
        document.head.appendChild(style);

    } catch (err) {
        console.error(err);
        toast(" Failed to load user info.", 2000);
    }
}

// === SIMPLE MODAL SYSTEM ===
function showUserModal(contentHTML) {
    const modal = document.createElement("div");
    modal.id = "dynamicUserModal";
    modal.innerHTML = `
    <div class="modal-overlay" onclick="closeUserModal()"></div>
    <div class="modal-box">
      ${contentHTML}
    </div>
  `;
    document.body.appendChild(modal);
}

function closeUserModal() {
    const modal = document.getElementById("dynamicUserModal");
    if (modal) modal.remove();
}

// ===================== SIGN UP HANDLER =====================
document.addEventListener("submit", async (e) => {
    if (e.target.id !== "signupForm") return;
    e.preventDefault();

    const form = e.target;
    const btn = form.querySelector("button[type='submit']");
    btn.disabled = true;
    const originalText = btn.textContent;
    btn.textContent = "Signing up...";

    try {
        const formData = new FormData(form);
        const res = await fetch("backend/signup.php", { method: "POST", body: formData });
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch {
            console.error("Invalid JSON:", text);
            alert("Server error. Please check backend.");
            return;
        }

        if (data.status === "success") {
            // hide signup form
            form.style.display = "none";

            // insert congrats message in the same modal
            const modalContent = document.querySelector(".auth-content");
            const msgBox = document.createElement("div");
            msgBox.innerHTML = `
        <div style="text-align:center;padding:20px;">
          <h3 style="color:green;margin-bottom:10px;"> Congrats!</h3>
          <p style="font-size:15px;color:#333;">You have been signed up successfully.<br>Please wait for admin confirmation before logging in.</p>
          <button id="goLoginAfterSignup" class="btn btn-primary" style="margin-top:15px;">OK</button>
        </div>
      `;
            modalContent.appendChild(msgBox);

            // reset form fields
            form.reset();

            // when user clicks OK → show login form again
            document.querySelector("#goLoginAfterSignup").addEventListener("click", () => {
                msgBox.remove();
                document.getElementById("signupForm").style.display = "none";
                document.getElementById("loginForm").style.display = "block";
            });
        } else {
            alert("⚠️ " + data.message);
        }
    } catch (err) {
        console.error(err);
        alert("Network or server error.");
    } finally {
        btn.disabled = false;
        btn.textContent = originalText;
    }
});
// Unified user-side Cancel / Delete (uses overlay UI)
document.addEventListener("click", async (e) => {
    const btn = e.target.closest("button[data-action]");
    if (!btn) return;

    // skip admin hard-delete buttons (they use class .btn-delete-order)
    if (btn.classList.contains("btn-delete-order")) return;

    const action = btn.dataset.action;
    const orderNumber = btn.dataset.number;
    if (!action || !orderNumber) return;

    // Build overlay confirmation (same look you had)
    const overlay = document.createElement("div");
    overlay.style.cssText = `
        position: fixed; inset: 0; background: rgba(0,0,0,0.6);
        display: flex; align-items: center; justify-content: center;
        z-index: 9999;
    `;
    overlay.innerHTML = `
        <div style="background:#fff;padding:24px;border-radius:12px;width:320px;text-align:center;
                    box-shadow:0 8px 24px rgba(0,0,0,0.2);animation:fadeIn 0.2s ease;">
            <p style="font-size:16px;font-weight:500;margin-bottom:16px;">
                ${action === "cancel"
            ? `Cancel order <b>#${orderNumber}</b>?`
            : `Delete order <b>#${orderNumber}</b> from your history?`}
            </p>
            <div style="display:flex;justify-content:center;gap:10px;">
                <button id="confirmAction" style="background:#1e4db7;color:#fff;
                        padding:8px 14px;border:none;border-radius:6px;cursor:pointer;">
                    Yes
                </button>
                <button id="cancelAction" style="background:#ccc;color:#000;
                        padding:8px 14px;border:none;border-radius:6px;cursor:pointer;">
                    Cancel
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);

    overlay.querySelector("#cancelAction").onclick = () => overlay.remove();

    overlay.querySelector("#confirmAction").onclick = async () => {
        overlay.remove();

        // hide the clicked button instantly for UX while request runs
        btn.style.display = "none";

        const form = new FormData();
        form.append("order_number", orderNumber);
        if (action === "cancel") form.append("status", "Cancelled");

        // IMPORTANT: user-side Delete must call user_delete_order.php (soft delete)
        const endpoint = action === "cancel"
            ? "backend/cancel_order.php"
            : "backend/user_delete_order.php";

        try {
            const res = await fetch(`${endpoint}?_=${Date.now()}`, {
                method: "POST",
                body: form,
                cache: "no-store"
            });

            const json = await res.json();
            if (json.status === "success") {
                toast(`${action === "cancel" ? "🚫 Cancelled" : "🗑️ Hidden"} #${orderNumber} successfully.`);
                // refresh the user's history to ensure soft-deleted items stay hidden
                if (typeof loadOrderHistory === "function") await loadOrderHistory();
                if (typeof renderHistory === "function") renderHistory();
                if (typeof renderIncomingOrders === "function") renderIncomingOrders();
            } else {
                toast(" Failed to update order.");
                // restore button visibility if failed
                btn.style.display = "";
            }
        } catch (err) {
            console.error(err);
            toast("⚠️ Server error while updating order.");
            btn.style.display = "";
        }
    };
});
// === REALTIME MENU UPDATES (SSE) ===
function startMenuStream() {
    if (window.menuStream) return; // Prevent duplicate listeners
    console.log("📡 Starting realtime menu listener...");

    const source = new EventSource("backend/menu_stream.php");
    window.menuStream = source;

    source.onmessage = async (event) => {
        if (event.data === "update") {
            console.log("🍽️ Menu update detected! Refreshing items...");
            await loadMenuFromDB();
            renderMenu(document.querySelector("#categoryFilter")?.value || "all");
        }
    };

    source.onerror = (err) => {
        console.log("ℹ️ SSE temporarily disconnected, retrying...", err);
        source.close();
        window.menuStream = null; // ✅ correct variable name
        setTimeout(startMenuStream, 5000); // ✅ correct retry function
    };
}

// Auto-start the listener
document.addEventListener("DOMContentLoaded", () => {
    startMenuStream();
});
window.addEventListener("hashchange", () => {
    if (location.hash.includes("menu")) startMenuStream();
});


document.addEventListener("DOMContentLoaded", () => {
    console.log("🚀 Initializing realtime streams...");
    if (typeof startOrderStream === "function") startOrderStream(); // Admin
    if (typeof startUserOrderStream === "function") startUserOrderStream(); // User
});

async function loadOrderHistory() {
    const el = document.getElementById("historyList");
    if (!el) return;

    el.style.opacity = "0.6";

    try {
        const user = JSON.parse(localStorage.getItem("canteenUser") || "null");
        if (!user) {
            el.innerHTML = `<div class="muted">Please login to see your order history.</div>`;
            el.style.opacity = "1";
            return;
        }

        // ✅ Fetch all user orders
        const res = await fetch(
            `backend/get_user_orders.php?username=${encodeURIComponent(user.username)}&_=${Date.now()}`,
            { cache: "no-store" }
        );
        const myOrders = await res.json();

        if (!Array.isArray(myOrders) || myOrders.length === 0) {
            el.innerHTML = `<div class="muted">No orders yet.</div>`;
            el.style.opacity = "1";
            return;
        }

        // ✅ Render colored + emoji statuses immediately
        el.innerHTML = myOrders.map(o => `
            <div class="card" data-number="${o.order_number}" style="margin-bottom:10px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <strong>Order #${o.order_number}</strong><br>
                        <small>${o.pickup} · 
                            <span class="order-status">${displayStatus(o.status)}</span>
                        </small><br>
                        <small>${new Date(o.created_at).toLocaleString()}</small>
                    </div>
                    <div style="text-align:right;">
                        <div>₱${Number(o.total).toFixed(2)}</div>
                        ${o.status === "Placed"
                ? `<button data-action="cancel" data-number="${o.order_number}" class="btn-cancel" style="margin-top:6px;">Cancel</button>`
                : (o.status === "Complete" || o.status === "Cancelled")
                    ? `<button data-action="delete" data-number="${o.order_number}" class="btn-delete" style="margin-top:6px;">Delete</button>`
                    : ""
            }
                    </div>
                </div>
            </div>
        `).join("");

    } catch (err) {
        console.error(" Failed to load order history:", err);
        el.innerHTML = `<div class="muted">Error loading orders.</div>`;
    } finally {
        el.style.opacity = "1";
    }
}

// ✅ Color + Emoji display helper
function displayStatus(status) {
    const map = {
        Placed: { text: " Order Placed", color: "#007bff" },
        Preparing: { text: " Preparing Order", color: "#ffc107" },
        Ready: { text: " Ready for Pick Up", color: "#28a745" },
        Complete: { text: " Order Completed", color: "#6f42c1" },
        Cancelled: { text: " Order Cancelled", color: "#dc3545" }
    };
    const { text, color } = map[status] || { text: status, color: "#555" };
    return `<span style="color:${color};font-weight:600">${text}</span>`;
}
window.loadOrderHistory = loadOrderHistory;




// === DELETE ORDER (ADMIN SIDE) ===
// 🧹 Global variable to track pending deletion
let pendingDeleteOrder = null;

// 🗑 Open confirmation modal when clicking delete
document.addEventListener("click", (e) => {
    if (e.target.classList.contains("btn-delete-order")) {
        e.preventDefault();
        pendingDeleteOrder = e.target.dataset.number;
        const modal = document.getElementById("deleteConfirmModal");
        if (modal) modal.style.display = "flex";
    }
});

// ✅ Confirm delete (Yes button)
document.getElementById("confirmDeleteBtn")?.addEventListener("click", async () => {
    if (!pendingDeleteOrder) return;

    try {
        const form = new FormData();
        form.append("order_number", pendingDeleteOrder);

        const res = await fetch("backend/delete_order.php", { method: "POST", body: form });
        const data = await res.json();

        if (data.status === "success") {
            toast("🗑 Order deleted successfully!");
            const modal = document.getElementById("deleteConfirmModal");
            if (modal) modal.style.display = "none";

            // 🔄 Refresh admin history list
            if (typeof renderAdminHistory === "function") renderAdminHistory();
        } else {
            toast("⚠️ Failed to delete: " + data.message);
        }
    } catch (err) {
        console.error("Error deleting order:", err);
        toast("⚠️ Network error.");
    } finally {
        pendingDeleteOrder = null;
    }
});

// ❌ Cancel delete (No button)
document.getElementById("cancelDeleteBtn")?.addEventListener("click", () => {
    const modal = document.getElementById("deleteConfirmModal");
    if (modal) modal.style.display = "none";
    pendingDeleteOrder = null;
});
function displayStatus(status) {
    const map = {
        Placed: { text: " Order Placed", color: "#007bff" },
        Preparing: { text: " Preparing Order", color: "#ffc107" },
        Ready: { text: " Ready for Pick Up", color: "#28a745" },
        Complete: { text: " Order Completed", color: "#6f42c1" },
        Cancelled: { text: " Order Cancelled", color: "#dc3545" }
    };
    const { text, color } = map[status] || { text: status, color: "#555" };
    return `<span style="color:${color};font-weight:600">${text}</span>`;
}
document.addEventListener("DOMContentLoaded", () => {
    loadOrderHistory();
});
document.addEventListener("DOMContentLoaded", () => {
    const burger = document.getElementById("burgerBtn");
    const nav = document.getElementById("navbarLinks");

    if (burger && nav) {
        burger.addEventListener("click", () => {
            const isOpen = nav.classList.toggle("show"); // toggle sidebar

            // Palitan ang icon
            if (isOpen) {
                burger.textContent = "✕"; // X button
                burger.style.position = "fixed";
                burger.style.top = "15px";
                burger.style.right = "15px";
                burger.style.zIndex = "3000";
            } else {
                burger.textContent = "☰"; // hamburger
                burger.style.position = "";
                burger.style.top = "";
                burger.style.right = "";
                burger.style.zIndex = "";
            }
        });
    }
});
document.addEventListener('DOMContentLoaded', () => {
    const floatingBtn = document.getElementById('goToCartBtn');
    const cartSection = document.getElementById('cartSection');

    if (!floatingBtn || !cartSection) return;

    function handleFloatingBtn() {
        const activePage = document.querySelector('.page.active');
        if (!activePage) return;

        const cartTop = cartSection.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        const isMobile = window.innerWidth <= 1024; // ✅ tablet & phone only

        // 🔒 Hide button completely on PC
        if (!isMobile) {
            floatingBtn.style.display = 'none';
            return;
        }

        if (activePage.id === 'menu') {
            floatingBtn.style.display = 'flex';
            if (cartTop < windowHeight * 0.7) {
                floatingBtn.querySelector('img').src = 'img/menu.png';
                floatingBtn.querySelector('span').textContent = 'Go to Menu';
                floatingBtn.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                floatingBtn.querySelector('img').src = 'img/cart.png';
                floatingBtn.querySelector('span').textContent = 'Go to Cart';
                floatingBtn.onclick = () => cartSection.scrollIntoView({ behavior: 'smooth' });
            }
        } else if (activePage.id === 'history') {
            floatingBtn.style.display = 'flex';
            floatingBtn.querySelector('img').src = 'img/menu.png';
            floatingBtn.querySelector('span').textContent = 'Go to Menu';
            floatingBtn.onclick = () => {
                document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
                document.getElementById('menu').classList.add('active');
                window.scrollTo({ top: 0, behavior: 'smooth' });
                handleFloatingBtn();
            };
        } else {
            floatingBtn.style.display = 'none';
        }
    }

    // Run on load
    handleFloatingBtn();

    // Run on scroll
    window.addEventListener('scroll', handleFloatingBtn);

    // Run when navigating
    document.querySelectorAll('[data-nav]').forEach(btn => {
        btn.addEventListener('click', () => setTimeout(handleFloatingBtn, 100));
    });

    // ✅ Also re-check on resize (when user resizes window)
    window.addEventListener('resize', handleFloatingBtn);
});
