// adminCemeteryMap.js
document.addEventListener("DOMContentLoaded", () => {

    const endpoints = {
        get: `/stJohnCmsApp/cms.api/get_lots.php`,
        update: `/stJohnCmsApp/cms.api/update_lot.php`,
        delete: `/stJohnCmsApp/cms.api/delete_lot.php`,
    };

    /* ---------------------- DOM ELEMENTS ---------------------- */
    const elements = {
        logout: document.getElementById("logoutLink"),
        expandMap: document.getElementById("expandMapBtn"),
        cemeteryMap: document.getElementById("cemeteryMap"),
        lotList: document.querySelector(".lot-list"),
        lotSearch: document.getElementById("lotSearch"),
        prevPage: document.getElementById("prevPageBtn"),
        nextPage: document.getElementById("nextPageBtn"),
        pageInfo: document.getElementById("pageInfo"),
        editModal: document.getElementById("editLotModal"),
        deleteModal: document.getElementById("deleteLotModal"),
        confirmDelete: document.getElementById("confirmDeleteBtn"),
        cancelDelete: document.getElementById("cancelDeleteBtn"),
        editForm: document.getElementById("editLotForm"),
    };

    /* ---------------------- STATE ---------------------- */
    let lots = [];
    let filteredLots = [];
    let currentPage = 1;
    const lotsPerPage = 5;
    let lotToDelete = null;
    let cachedVectorSource = null;
    let markerSource = null;
    let markerLayer = null;

    /* ---------------------- MODAL HANDLERS ---------------------- */
    function setupModal(modal) {
        if (!modal) return;
        modal.querySelector(".close-button")?.addEventListener("click", () => (modal.style.display = "none"));
        window.addEventListener("click", (e) => {
            if (e.target === modal) modal.style.display = "none";
        });
    }

    setupModal(elements.editModal);
    setupModal(elements.deleteModal);

    /* ---------------------- MAP HELPERS ---------------------- */
    function findVectorSource() {
        if (cachedVectorSource) return cachedVectorSource;

        // QGIS2Web variable name (confirmed from layers.js)
        if (typeof jsonSource_geo_2 !== "undefined") {
            return (cachedVectorSource = jsonSource_geo_2);
        }

        // Fallback: get from map layers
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

    async function ensureVectorSource(maxRetries = 20, interval = 300) {
        return new Promise((resolve) => {
            let tries = 0;
            const check = () => {
                const src = findVectorSource();
                if (src) return resolve(src);
                if (++tries >= maxRetries) return resolve(null);
                setTimeout(check, interval);
            };
            check();
        });
    }
    /* ============================================================
       STATUS NORMALIZER - New Color Scheme
    ============================================================ */
    const normalizeStatus = (status) => {
        const s = String(status || "").trim().toLowerCase();

        if (s === "available") return "Available";
        // All reserved/payment statuses become "Reserved" (Yellow)
        // Include "Reserved Slot", "Reserved", "On Process", "Paid", etc.
        if (s.includes("reserved") || s.includes("reserved slot") || s.includes("pending reservation") || s.includes("on process") || s.includes("processing") || s.includes("paid")) return "Reserved";
        if (s.includes("occupied") || s.includes("burial")) return "Occupied";
        // Hide pending items (but not "Pending Reservation" which should be Reserved)
        if (s.includes("pending") && !s.includes("reservation")) return null; // Will be hidden

        return "Available";
    };

    /* ============================================================
       NEW COLOR SCHEME
       Green = Available (no buyer yet)
       Yellow = Reserved (payment made)
       Red = Occupied (burial added)
    ============================================================ */
    const statusColors = {
        Available: "rgba(0,255,0,0.7)",      // Green
        Reserved: "rgba(255,255,0,0.8)",      // Yellow
        Occupied: "rgba(255,0,0,0.8)"         // Red
    };

    /* ============================================================
       GENERATE UNIQUE COLOR PER USER ID
       For identifying different users' lots
    ============================================================ */
    function getUserColor(userId) {
        if (!userId) return null;
        
        // Generate a consistent color based on userId
        const hue = (parseInt(userId) * 137.508) % 360; // Golden angle for distribution
        const saturation = 70;
        const lightness = 50;
        
        const h = hue / 360;
        const s = saturation / 100;
        const l = lightness / 100;
        
        const c = (1 - Math.abs(2 * l - 1)) * s;
        const x = c * (1 - Math.abs((h * 6) % 2 - 1));
        const m = l - c / 2;
        
        let r, g, b;
        if (h < 1/6) {
            r = c; g = x; b = 0;
        } else if (h < 2/6) {
            r = x; g = c; b = 0;
        } else if (h < 3/6) {
            r = 0; g = c; b = x;
        } else if (h < 4/6) {
            r = 0; g = x; b = c;
        } else if (h < 5/6) {
            r = x; g = 0; b = c;
        } else {
            r = c; g = 0; b = x;
        }
        
        r = Math.round((r + m) * 255);
        g = Math.round((g + m) * 255);
        b = Math.round((b + m) * 255);
        
        return `rgba(${r},${g},${b},0.8)`;
    }



    /* ---------------------- MAP UPDATER ---------------------- */
    async function updateMap(lotData) {
        lots = lotData;
        filteredLots = [...lots];

        const src = await ensureVectorSource();
        if (!src) return console.warn("No vector source found.");


        src.getFeatures().forEach((f) => {
            // Try multiple ways to get the lot ID
            const id = f.get("lotId") || f.get("id") || f.get("LotID") || f.get("LOT_ID") ||
                       (f.getProperties() && f.getProperties().lotId) ||
                       (f.getProperties() && f.getProperties().LotID);
            
            // If still no ID, try to get it from feature properties
            let lotId = id;
            if (!lotId && f.getProperties()) {
                const props = f.getProperties();
                lotId = props.lotId || props.LotID || props.id || props.LOT_ID;
            }
            
            const lot = lots.find((l) => String(l.lotId) === String(lotId || id));

            // If lot not found in database, show as Available (Green) instead of hiding
            if (!lot) {
                f.setProperties({
                    status: "Available",
                    lotId: id || ""
                });
                f.setStyle(
                    new ol.style.Style({
                        stroke: new ol.style.Stroke({ color: "#333", width: 2 }),
                        fill: new ol.style.Fill({ color: statusColors["Available"] || "rgba(0,255,0,0.7)" }),
                        text: new ol.style.Text({
                            text: id ? `Lot ${id}` : "",
                            font: "12px Calibri,sans-serif",
                            fill: new ol.style.Fill({ color: "#000" }),
                            stroke: new ol.style.Stroke({ color: "#fff", width: 2 })
                        })
                    })
                );
                return;
            }

            const status = normalizeStatus(lot.status);

            // Hide pending items (normalizeStatus returns null for pending)
            if (!status) {
                f.setStyle(null); // Hide the feature
                return;
            }

            // =========================================================
            //  ADDITION: Set userId property on the OpenLayers feature.
            //  This ensures the data is available for pop-ups and styles.
            // =========================================================
            f.setProperties({
                lotId: lot.lotId,
                status,
                // Add userId from lotData to the OpenLayers feature properties
                userId: lot.userId || ""
            });
            // =========================================================

            // Determine color - use unique user color for Reserved lots
            let color;
            if (lot.userId && status === "Reserved") {
                color = getUserColor(lot.userId);
            } else {
                color = statusColors[status] || "rgba(180,180,180,0.6)";
            }

            // Dynamically recolor polygon
            f.setStyle(
                new ol.style.Style({
                    stroke: new ol.style.Stroke({ color: "#333", width: 2 }),
                    fill: new ol.style.Fill({ color: color }),
                    text: new ol.style.Text({
                        text: lot.lotNumber ? `Lot ${lot.lotNumber}` : "",
                        font: "12px Calibri,sans-serif",
                        fill: new ol.style.Fill({ color: "#000" }),
                        stroke: new ol.style.Stroke({ color: "#fff", width: 2 }),
                    }),
                })
            );
        });

        // IMPORTANT: Disable layer style function to prevent it from overriding manual styles
        // This ensures our manual color assignments (yellow for Reserved) are not overridden
        // BUT: Make sure ALL features have a style set before disabling
        if (typeof lyr_geo_2 !== "undefined") {
            // Double-check: ensure any features without styles get a default Available style
            src.getFeatures().forEach(f => {
                if (!f.getStyle()) {
                    f.setStyle(
                        new ol.style.Style({
                            stroke: new ol.style.Stroke({ color: "#333", width: 2 }),
                            fill: new ol.style.Fill({ color: statusColors["Available"] || "rgba(0,255,0,0.7)" })
                        })
                    );
                }
            });
            
            lyr_geo_2.setStyle(null); // Disable layer-level style function
            lyr_geo_2.changed(); // Force layer to refresh
        }

        refreshLotList();
    }

    /* ---------------------- LOT DATA HANDLING ---------------------- */
    async function loadLots() {
        try {
            const res = await fetch(endpoints.get);
            const data = await res.json();
            if (!data.success) throw new Error(data.message);
            await updateMap(data.data);
        } catch (err) {
            console.error("Load error:", err);
            alert("Failed to load lot data.");
        }
    }

    /* ---------------------- UPDATE LOT HANDLER ---------------------- */
    async function updateLot(lotData) {
        try {
            const res = await fetch(endpoints.update, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(lotData),
            });
            const result = await res.json();

            if (result.success) {
                alert("Lot updated successfully!");
                elements.editModal.style.display = "none";
                await loadLots(); // Reload list and recolor polygons
            } else {
                alert("Update failed: " + (result.message || "Unknown error"));
            }
        } catch (err) {
            console.error("Error updating lot:", err);
            alert("Failed to update lot.");
        }
    }

    /* ---------------------- MARKER OVERLAY ---------------------- */
    function createMarkerOverlay() {
        if (!window.map) return;

        markerSource = new ol.source.Vector();
        markerLayer = new ol.layer.Vector({
            source: markerSource,
            style: function(feature) {
                const lotId = feature.get('lotId');
                const lot = lots.find(l => String(l.lotId) === String(lotId));
                const lotNumber = lot ? (lot.lotNumber || lotId) : lotId;
                
                return new ol.style.Style({
                    image: new ol.style.Icon({
                        anchor: [0.5, 1],
                        anchorXUnits: 'fraction',
                        anchorYUnits: 'fraction',
                        src: 'data:image/svg+xml;base64,' + btoa(`
                            <svg width="32" height="48" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 0C7.163 0 0 7.163 0 16c0 10.5 16 32 16 32s16-21.5 16-32C32 7.163 24.837 0 16 0z" fill="#FF0000" stroke="#FFFFFF" stroke-width="2"/>
                                <circle cx="16" cy="16" r="6" fill="#FFFFFF"/>
                            </svg>
                        `),
                        scale: 1.2
                    }),
                    text: new ol.style.Text({
                        text: `Lot ${lotNumber}\nHere`,
                        font: 'bold 12px Arial',
                        fill: new ol.style.Fill({ color: '#000' }),
                        stroke: new ol.style.Stroke({ color: '#fff', width: 3 }),
                        offsetY: -50,
                        textAlign: 'center',
                        textBaseline: 'bottom'
                    })
                });
            }
        });

        window.map.addLayer(markerLayer);
    }

    function addMarkerToMap(lotId) {
        if (!markerSource || !window.map) return;

        markerSource.clear();

        const lot = lots.find(l => String(l.lotId) === String(lotId));
        if (!lot) return;

        const src = window.map.getLayers().getArray().find(layer => 
            layer instanceof ol.layer.Vector && 
            layer.getSource().getFeatures().some(f => {
                const id = f.get("lotId") || f.get("LotID");
                return String(id) === String(lotId);
            })
        );

        if (!src) return;

        const feature = src.getSource().getFeatures().find(f => {
            const id = f.get("lotId") || f.get("LotID");
            return String(id) === String(lotId);
        });

        if (!feature) return;

        const geometry = feature.getGeometry();
        if (!geometry) return;

        const extent = geometry.getExtent();
        const center = ol.extent.getCenter(extent);

        const markerFeature = new ol.Feature({
            geometry: new ol.geom.Point(center),
            lotId: lotId
        });

        markerSource.addFeature(markerFeature);
    }

    // Add click handler for secretary map
    setTimeout(() => {
        if (!window.map) return;

        createMarkerOverlay();

        window.map.on('singleclick', (evt) => {
            const feature = window.map.forEachFeatureAtPixel(evt.pixel, (f) => f);
            
            if (!feature) {
                if (markerSource) markerSource.clear();
                return;
            }

            const lotId = feature.get('lotId') || feature.get('LotID');
            if (lotId) {
                addMarkerToMap(lotId);
            }
        });
    }, 1000);

    // Form submit for "Save Changes"
    elements.editForm?.addEventListener("submit", async (e) => {
        e.preventDefault();

        const lotData = {
            lotId: document.getElementById("editLotId").value,
            userId: document.getElementById("editUserId").value || null,
            block: document.getElementById("editBlock").value,
            area: document.getElementById("editArea").value,
            rowNumber: document.getElementById("editRowNumber").value,
            lotNumber: document.getElementById("editLotNumber").value,
            lotTypeId: document.getElementById("editLotType").value,
            buryDepth: document.getElementById("editDepth").value,
            status: document.getElementById("editStatus").value,
        };

        await updateLot(lotData);
    });

    /* ---------------------- PAGINATION ---------------------- */
    function updatePagination() {
        const total = Math.ceil(filteredLots.length / lotsPerPage);
        elements.pageInfo.textContent = `Page ${currentPage} of ${total || 1}`;
        elements.prevPage.disabled = currentPage === 1;
        elements.nextPage.disabled = currentPage >= total;
    }

    function renderLotList() {
        const start = (currentPage - 1) * lotsPerPage;
        const pageLots = filteredLots.slice(start, start + lotsPerPage);
        elements.lotList.innerHTML = "";

        pageLots.forEach((lot) => {
            const item = document.createElement("div");
            item.className = "lot-item";
            Object.entries(lot).forEach(([k, v]) => (item.dataset[k] = v || ""));
            const statusLabel = normalizeStatus(lot.status);
            // statusLabel won't be null here since we filtered in refreshLotList
            item.innerHTML = `
                <span>${lot.lotId} | Block ${lot.block}, Area ${lot.area}, Row ${lot.rowNumber}, Lot ${lot.lotNumber} (${statusLabel || 'Available'})</span>
                <div class="lot-item-actions">
                    <button class="btn-icon btn-edit"><i class="fas fa-edit"></i></button>
                    <button class="btn-icon btn-delete"><i class="fas fa-trash-alt"></i></button>
                </div>`;
            elements.lotList.appendChild(item);
        });

        attachLotActions();
        updatePagination();
    }

    function refreshLotList() {
        const term = elements.lotSearch?.value.toLowerCase() || "";
        filteredLots = lots.filter((l) => {
            const status = normalizeStatus(l.status);
            // Hide pending items (normalizeStatus returns null for pending)
            if (!status) {
                return false;
            }

            const owner = `${l.ownerName || ""} ${l.clientName || ""} ${l.userFullName || ""}`;
            const haystack = `${l.lotId} ${l.userId} ${owner} ${l.block} ${l.area} ${l.rowNumber} ${l.lotNumber} ${l.status}`;

            return haystack.toLowerCase().includes(term);
        });

        currentPage = 1;
        renderLotList();

        // 🔍 If search term exists and only one lot matches → zoom to that lot
        if (term && filteredLots.length === 1) {
            const onlyLot = filteredLots[0];
            if (onlyLot.lotId) {
                focusOnLotById(onlyLot.lotId);
            }
        }
    }

    /* ---------------------- LOT ACTIONS ---------------------- */
    // 🔍 Zoom/center map to a specific lotId
    async function focusOnLotById(lotId) {
        const src = await ensureVectorSource();
        if (!src || !window.map) return;

        const features = src.getFeatures();
        const feature = features.find((f) => {
            const id =
                f.get("lotId") ||
                f.get("LotID") ||
                f.get("id") ||
                f.get("LOT_ID");
            return String(id) === String(lotId);
        });

        if (!feature) {
            console.warn("No feature found for lotId:", lotId);
            return;
        }

        const geom = feature.getGeometry();
        if (!geom) return;

        const extent = geom.getExtent();
        window.map.getView().fit(extent, {
            maxZoom: 20,
            duration: 500,
        });
    }

    function attachLotActions() {
        // Click on lot item → navigate to map location
        elements.lotList.querySelectorAll(".lot-item").forEach((item) => {
            item.addEventListener("click", (e) => {
                // If button clicked, don't navigate
                if (e.target.closest(".btn-icon")) return;

                const lotId = item.dataset.lotid || item.dataset.lotId;
                if (lotId) focusOnLotById(lotId);
            });
        });

        elements.lotList.querySelectorAll(".btn-edit").forEach((b) =>
            b.addEventListener("click", (e) => {
                e.stopPropagation();
                openEditModal(e.target.closest(".lot-item"));
            })
        );
        elements.lotList.querySelectorAll(".btn-delete").forEach((b) =>
            b.addEventListener("click", (e) => {
                e.stopPropagation();
                openDeleteModal(e.target.closest(".lot-item"));
            })
        );
    }

    function openEditModal(item) {
        const form = elements.editForm;
        Object.entries(item.dataset).forEach(([k, v]) => {
            const input = form.querySelector(`#edit${k.charAt(0).toUpperCase() + k.slice(1)}`);
            if (input) input.value = v;
        });
        elements.editModal.style.display = "flex";
    }

    function openDeleteModal(item) {
        lotToDelete = { id: item.dataset.lotid }; // Note: Using lotid from dataset
        elements.deleteModal.style.display = "flex";
    }

    elements.confirmDelete.addEventListener("click", async () => {
        if (!lotToDelete) return;
        try {
            const res = await fetch(endpoints.delete, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ lotId: lotToDelete.id }),
            });
            const data = await res.json();
            if (data.success) {
                elements.deleteModal.style.display = "none";
                await loadLots(); // Reload and update polygon colors
            } else alert(data.message);
        } catch (err) {
            console.error(err);
        }
    });

    elements.cancelDelete.addEventListener("click", () => {
        elements.deleteModal.style.display = "none";
        lotToDelete = null;
    });

    /* ---------------------- UI EVENTS ---------------------- */
    elements.lotSearch?.addEventListener("input", refreshLotList);
    elements.prevPage.addEventListener("click", () => {
        if (currentPage > 1) {
            currentPage--;
            renderLotList();
        }
    });
    elements.nextPage.addEventListener("click", () => {
        if (currentPage < Math.ceil(filteredLots.length / lotsPerPage)) {
            currentPage++;
            renderLotList();
        }
    });

    elements.expandMap?.addEventListener("click", () => {
        elements.cemeteryMap.classList.toggle("expanded");
        elements.expandMap.innerHTML = elements.cemeteryMap.classList.contains("expanded")
            ? '<i class="fas fa-compress"></i> Collapse Map'
            : '<i class="fas fa-expand"></i> Expand Map';
        setTimeout(() => window.map?.updateSize?.(), 300);
    });

    elements.logout?.addEventListener("click", (e) => {
        e.preventDefault();
        if (confirm("Log out?")) window.location.href = "../../auth/login/login.php";
    });

    /* ---------------------- INIT ---------------------- */
    loadLots();
});