/* ===============================
   LOT MAP INITIALIZATION (PUBLIC)
================================== */

const endpoints = {
    get: '/stJohnCmsApp/cms.api/get_lots.php?public=1',
    update: '/stJohnCmsApp/cms.api/update_lot.php',
};

let cachedVectorSource = null;

/* Find the OpenLayers vector source */
function findVectorSource() {
    if (cachedVectorSource) return cachedVectorSource;

    if (typeof jsonSource_geo_2 !== "undefined") {
        return (cachedVectorSource = jsonSource_geo_2);
    }

    if (window.map?.getLayers) {
        for (const layer of window.map.getLayers().getArray()) {
            if (layer instanceof ol.layer.Vector) {
                const src = layer.getSource();
                if (src) return (cachedVectorSource = src);
            }
        }
    }
    return null;
}

/* Re-check source until loaded */
async function ensureVectorSource(maxRetries = 50, interval = 100) {
    return new Promise((resolve) => {
        let tries = 0;
        const check = () => {
            const src = findVectorSource();
            if (src && src.getFeatures().length > 0) return resolve(src);
            if (++tries >= maxRetries) return resolve(null);
            setTimeout(check, interval);
        };
        check();
    });
}

/* Normalize statuses */
function normalizeStatus(status) {
    if (!status) return "Available";

    const s = status.toString().trim().toLowerCase();

    if (["available", "vacant", "free"].includes(s)) return "Available";
    if (["pending"].includes(s)) return "Pending";
    if (["on process", "processing", "pending reservation"].includes(s)) return "On Process";
    if (["reserved", "booked"].includes(s)) return "Reserved";
    if (["occupied", "buried"].includes(s)) return "Occupied";
    if (["rejected", "cancelled", "void"].includes(s)) return "Rejected";

    return "Available";
}

/* ===============================
   UPDATE MAP COLORS
================================== */

async function updateMap(lotData) {
    lots = lotData;
    filteredLots = [...lots];

    const colors = {
        Available: "rgba(0,255,0,0.7)",
        Pending: "rgba(0,200,0,0.8)",
        "On Process": "rgba(0,0,255,0.7)",
        Reserved: "rgba(255,255,0,0.8)",
        Occupied: "rgba(255,0,0,0.8)",
        Rejected: "rgba(0,255,0,0.7)"
    };

    const src = await ensureVectorSource();
    if (!src) return console.warn("No vector source found.");

    src.getFeatures().forEach((f) => {
        const id = f.get("lotId") || f.get("id") || f.get("LotID") || f.get("LOT_ID");
        const lot = lots.find((l) => String(l.lotId) === String(id));

        if (!lot) return;

        const status = normalizeStatus(lot.status);

        f.setProperties({
            lotId: lot.lotId,
            status,
            userId: lot.userId || ""
        });

        f.setStyle(
            new ol.style.Style({
                stroke: new ol.style.Stroke({ color: "#333", width: 1 }),
                fill: new ol.style.Fill({ color: colors[status] || "rgba(180,180,180,0.6)" }),
                text: new ol.style.Text({
                    text: lot.lotNumber ? `Lot ${lot.lotNumber}` : "",
                    font: "12px Calibri,sans-serif",
                    fill: new ol.style.Fill({ color: "#000" }),
                    stroke: new ol.style.Stroke({ color: "#fff", width: 2 }),
                }),
            })
        );
    });

    if (typeof lyr_geo_2 !== "undefined") lyr_geo_2.changed();

    refreshLotList();
}

/* ===============================
   LOAD LOTS FROM API
================================== */

async function loadLots() {
    try {
        const res = await fetch(endpoints.get);
        if (!res.ok) throw new Error(`HTTP ${res.status}: ${res.statusText}`);

        const text = await res.text();
        const data = JSON.parse(text);

        if (!data.success) throw new Error(data.message || "Server error");

        await updateMap(data.data);

        return data.data;
    } catch (err) {
        console.error("Load Lots Error:", err);
        return [];
    }
}

/* No list in public page */
function refreshLotList() {
    console.log("refreshLotList() called — no list on public page.");
}

/* ===============================
   LOGIN FORM HANDLING
================================== */

const loginFormEl = document.getElementById("loginForm");

if (loginFormEl) {
    loginFormEl.addEventListener("submit", async function (e) {
        e.preventDefault();

        const emailEl = document.getElementById("email");
        const passEl = document.getElementById("password");
        const serverMessageEl = document.getElementById("serverMessage");
        serverMessageEl.textContent = "";

        const email = emailEl.value.trim();
        const password = passEl.value.trim();

        if (!email) return (serverMessageEl.textContent = "Email is required");
        if (!/^\S+@\S+\.\S+$/.test(email)) return (serverMessageEl.textContent = "Invalid email format");
        if (!password) return (serverMessageEl.textContent = "Password is required");
        if (password.length < 6) return (serverMessageEl.textContent = "Password must be at least 6 characters");

        const formData = new FormData();
        formData.append("email", email);
        formData.append("password", password);

        try {
            const res = await fetch("/stJohnCmsApp/cms.api/login.php", {
                method: "POST",
                body: formData,
            });

            const data = await res.json();

            if (data.status === "success") {
                serverMessageEl.style.color = "green";
                serverMessageEl.textContent = data.message;

                setTimeout(() => {
                    const role = data.role?.toLowerCase();
                    if (["admin", "secretary"].includes(role))
                        window.location.href = "../../admin/adminDashboard/adminDashboard.php";
                    else if (role === "client")
                        window.location.href = "../../client/clientDashboard/clientDashboard.php";
                }, 1000);
            } else {
                serverMessageEl.style.color = "red";
                serverMessageEl.textContent = data.message || "Invalid credentials";
            }
        } catch (err) {
            console.error("Login Error:", err);
            serverMessageEl.style.color = "red";
            serverMessageEl.textContent = "Login failed.";
        }
    });
}

/* Password toggle */
function togglePassword() {
    const passwordField = document.getElementById("password");
    const toggleIcon = document.querySelector(".password-toggle-icon");

    if (!passwordField) return;

    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.replace("bi-eye-slash", "bi-eye");
    } else {
        passwordField.type = "password";
        toggleIcon.classList.replace("bi-eye", "bi-eye-slash");
    }
}

/* Image modal viewer */
function openModal(element) {
    document.getElementById("modal").style.display = "block";
    document.getElementById("modal-img").src = element.src;
}
function closeModal() {
    document.getElementById("modal").style.display = "none";
}

/* Initialize */
document.addEventListener("DOMContentLoaded", () => {
    loadLots();
});
