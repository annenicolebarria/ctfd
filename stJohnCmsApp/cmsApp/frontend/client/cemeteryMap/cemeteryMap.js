document.addEventListener("DOMContentLoaded", () => {
    console.log("cemeteryMap.js Loaded");

    /* ============================================================
       SAFE ELEMENT GETTER
    ============================================================ */
    const $ = (id) => document.getElementById(id);
    const $$ = (sel) => document.querySelector(sel);

    /* ============================================================
       ELEMENTS (NULL SAFE)
    ============================================================ */
    const elements = {
        logout: $("logoutLinkDesktop") || $("logoutLinkMobile"),
        expandMap: $("expandMapBtn"),
        cemeteryMap: $("cemeteryMap"),
        editModal: $("editLotModal"),
        editForm: $("editLotForm"),

        toast: $("liveToast"),
        toastBody: $$("#liveToast .toast-body"),
        toastTime: $$("#liveToast .toast-time"),

        nameDesktop: $("user-name-display-desktop"),
        nameMobile: $("user-name-display-mobile"),

        reservationForm: $("reservationForm"),
        reservationModal: $("reservationModal"),
        successModal: $("successModal"),
        closeSuccessModal: $("closeSuccessModal"),

        // 🔻 bagong ids galing sa HTML dropdown
        contractContainer: $("contractButtonContainer"),
        contractBtn: $("contractDropdownBtn"),
        contractMenu: $("contractDropdownMenu")
    };

    /* ============================================================
       STATE
    ============================================================ */
    let lots = [];
    let currentUserId = null;
    let pendingCountdownInterval = null;

    /* ============================================================
       TOAST INITIALIZATION
    ============================================================ */
    const lotToast = (elements.toast && window.bootstrap)
        ? new bootstrap.Toast(elements.toast, { autohide: false })
        : null;

    /* ============================================================
       NORMALIZE STATUS - Only 3 Statuses: Available, Reserved, Occupied
    ============================================================ */
    // IMPORTANT: This function can also accept a lot object to check for userId/owner
    function normalizeStatus(status, lot = null) {
        const s = String(status || "").trim().toLowerCase();

        // CRITICAL: If lot has userId/owner/reservationUserId but status is "Available", treat as Reserved
        // This handles cases where reservation exists but status hasn't updated yet
        // Check for: userId, reservationUserId, ownerName, clientName, userFullName, buyerName, contractNumber
        if (lot) {
            const hasOwner = lot.userId || 
                           lot.reservationUserId || 
                           lot.ownerName || 
                           lot.clientName || 
                           lot.userFullName ||
                           (lot.buyerName && lot.buyerName.trim() !== '') ||
                           (lot.contractNumber && lot.contractNumber.trim() !== '');
            
            if (hasOwner) {
                const statusLower = String(lot.status || "").trim().toLowerCase();
                // Only override if status is truly "available" (not already reserved/occupied)
                if (statusLower === "available" || s === "available") {
                    // Check if it's occupied first (has burial or deceasedName)
                    if (statusLower.includes("occupied") || 
                        statusLower.includes("burial") || 
                        statusLower.includes("buried") ||
                        (lot.deceasedName && lot.deceasedName.trim() !== '')) {
                        return "Occupied";
                    }
                    // Otherwise, if it has an owner/reservation, it's Reserved
                    return "Reserved";
                }
            }
        }
        
        // STRICT: Only return these 3 statuses - nothing else
        
        // 1. Available - Green
        if (s === "available") {
            return "Available";
        }
        
        // 2. Reserved - Yellow (all payment/reservation statuses)
        if (s.includes("reserved") || 
            s.includes("reserved slot") || 
            s.includes("pending reservation") || 
            s.includes("on process") || 
            s.includes("paid") || 
            s.includes("active") || 
            s.includes("pending")) {
            return "Reserved";
        }
        
        // 3. Occupied - Red (all burial statuses)
        if (s.includes("occupied") || 
            s.includes("burial") ||
            s.includes("buried")) {
            return "Occupied";
        }
        
        // Default: Everything else becomes "Available" (Green)
        return "Available";
    }

    /* ============================================================
       COLOR SCHEME - Exact copy from admin side
       Green = Available (no buyer yet)
       Yellow = Reserved (payment made)
       Red = Occupied (burial added)
    ============================================================ */
    const colors = {
        Available: "rgba(0, 255, 0, 0.7)",      // Green
        Reserved: "rgba(255, 255, 0, 0.8)",      // Yellow
        Occupied: "rgba(255, 0, 0, 0.8)"         // Red
    };

    /* ============================================================
       GENERATE UNIQUE COLOR PER USER ID
       For client identification of their own lots
    ============================================================ */
    function getUserColor(userId) {
        if (!userId) return null;
        
        // Generate a consistent color based on userId
        // Using HSL for better color distribution
        const hue = (parseInt(userId) * 137.508) % 360; // Golden angle for distribution
        const saturation = 70; // 70% saturation
        const lightness = 50; // 50% lightness
        
        // Convert HSL to RGB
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

    /* ============================================================
       LOAD USER NAME + USER ID
    ============================================================ */
    async function loadUserName() {
        try {
            const res = await fetch(`/stJohnCmsApp/cms.api/displayname.php`, {
                method: "GET",
                credentials: "include"
            });
            const data = await res.json();

            const name = data?.fullName ?? "Guest";
            currentUserId = data?.userId ?? null;

            if (elements.nameDesktop) elements.nameDesktop.textContent = name;
            if (elements.nameMobile) elements.nameMobile.textContent = name;
            
            console.log("Current User ID:", currentUserId); // Debug
        } catch (err) {
            console.error("Error fetching username", err);
        }
    }

    /* ============================================================
       FETCH LOTS
    ============================================================ */
    async function loadLots() {
        try {
            const res = await fetch("/stJohnCmsApp/cms.api/get_lots.php");
            const data = await res.json();

            if (!data.success) throw new Error(data.message);

            lots = data.data;

            updateMap();
            checkPendingTimer();
        } catch (err) {
            console.error("Error loading lots:", err);
        }
    }


    /* ============================================================
       UPDATE OPENLAYERS MAP COLORS
       Exact copy from admin side - simple and clean
    ============================================================ */
    async function updateMap() {
        if (!window.jsonSource_geo_2) {
            console.warn('Vector source not ready yet.');
            return;
        }

        const src = window.jsonSource_geo_2;

        src.getFeatures().forEach((f) => {
            // Try multiple ways to get the lot ID
            const id = f.get('lotId') || f.get('id') || f.get('LotID') || f.get('LOT_ID') ||
                       (f.getProperties() && f.getProperties().lotId) ||
                       (f.getProperties() && f.getProperties().LotID);
            
            // If still no ID, try to get it from feature properties
            let lotId = id;
            if (!lotId && f.getProperties()) {
                const props = f.getProperties();
                lotId = props.lotId || props.LotID || props.id || props.LOT_ID;
            }
            
            const lot = lots.find((l) => String(l.lotId) === String(lotId || id));

            // If missing from DB, show as Available (Green) but still editable
            if (!lot || !lot.status) {
                f.setProperties({
                    lotId: id,
                    status: "Available", // allow admin to edit it as new
                    userId: "",
                });

                f.setStyle(
                    new ol.style.Style({
                        stroke: new ol.style.Stroke({ color: '#333', width: 1 }),
                        fill: new ol.style.Fill({ color: colors["Available"] || 'rgba(0,255,0,0.7)' }), // Green for Available
                        text: new ol.style.Text({
                            text: id ? `Lot ${id}` : '',
                            font: '12px Calibri,sans-serif',
                            fill: new ol.style.Fill({ color: '#000' }),
                            stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                        }),
                    })
                );
                return;
            }

            // Otherwise, color normally
            // Pass lot object to check for userId/owner (handles reservation case)
            const status = normalizeStatus(lot.status, lot);

            // Get owner name for Reserved/Occupied lots
            const ownerName = lot.ownerName || lot.clientName || lot.userFullName || '';
            
            f.setProperties({
                lotId: lot.lotId,
                status,
                userId: lot.userId || '',
                ownerName: ownerName, // Add owner name to feature properties
            });

            // Always use standard status colors - Reserved should be YELLOW
            // Removed user-specific color for Reserved status to ensure it's always yellow
            let color = colors[status] || 'rgba(180,180,180,0.6)';

            f.setStyle(
                new ol.style.Style({
                    stroke: new ol.style.Stroke({ color: '#333', width: 2 }),
                    fill: new ol.style.Fill({ color: color }),
                    text: new ol.style.Text({
                        text: lot.lotNumber ? `Lot ${lot.lotNumber}` : '',
                        font: '12px Calibri,sans-serif',
                        fill: new ol.style.Fill({ color: '#000' }),
                        stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                    }),
                })
            );
        });

        // IMPORTANT: Disable layer style function to prevent it from overriding manual styles
        // This ensures our manual color assignments (yellow for Reserved) are not overridden
        // BUT: Make sure ALL features have a style set before disabling
        if (typeof lyr_geo_2 !== 'undefined') {
            // Double-check: ensure any features without styles get a default Available style
            src.getFeatures().forEach(f => {
                if (!f.getStyle()) {
                    f.setStyle(
                        new ol.style.Style({
                            stroke: new ol.style.Stroke({ color: '#333', width: 1 }),
                            fill: new ol.style.Fill({ color: colors["Available"] || 'rgba(0,255,0,0.7)' })
                        })
                    );
                }
            });
            
            lyr_geo_2.setStyle(null); // Disable layer-level style function
            lyr_geo_2.changed(); // Force layer to refresh
        }
    }

    /* ============================================================
       PENDING TIMER LOGIC
    ============================================================ */
    function checkPendingTimer() {
        if (!currentUserId) {
            lotToast?.hide();
            return;
        }

        const pendingLot = lots.find(l =>
            l.userId == currentUserId &&
            normalizeStatus(l.status, l) === "Pending" &&
            l.datePending
        );

        if (!pendingLot) {
            lotToast?.hide();
            clearInterval(pendingCountdownInterval);
            return;
        }

        startPendingCountdown(pendingLot.lotId, pendingLot.datePending);
    }

    function startPendingCountdown(lotId, datePending) {
        const start = new Date(datePending).getTime();
        const end = start + (24 * 60 * 60 * 1000);

        clearInterval(pendingCountdownInterval);

        pendingCountdownInterval = setInterval(() => {
            const now = Date.now();
            const diff = end - now;

            if (diff <= 0) {
                if (elements.toastBody)
                    elements.toastBody.innerHTML = `⚠️ Time expired for Lot ${lotId}.`;
                if (elements.toastTime)
                    elements.toastTime.textContent = "Expired";

                elements.toast?.classList.add("bg-danger", "text-white");
                lotToast?.show();
                clearInterval(pendingCountdownInterval);
                return;
            }

            const h = Math.floor(diff / 3600000).toString().padStart(2, "0");
            const m = Math.floor((diff % 3600000) / 60000).toString().padStart(2, "0");
            const s = Math.floor((diff % 60000) / 1000).toString().padStart(2, "0");

            if (elements.toastBody)
                elements.toastBody.textContent = `You have ${h}:${m}:${s} remaining to secure Lot ${lotId}`;
            if (elements.toastTime)
                elements.toastTime.textContent = "Counting...";

            lotToast?.show();
        }, 1000);
    }


    function openEditModal(item) {
        if (!elements.editModal || !elements.editForm) return;

        const form = elements.editForm;

        form.querySelector("#editLotId").value = item.dataset.lotId;
        form.querySelector("#editBlock").value = item.dataset.block;
        form.querySelector("#editArea").value = item.dataset.area;
        form.querySelector("#editRowNumber").value = item.dataset.rowNumber;
        form.querySelector("#editLotNumber").value = item.dataset.lotNumber;
        form.querySelector("#editStatus").value = item.dataset.status;

        const btn = form.querySelector("button[type='submit']");
        btn.textContent = "Reserve Now";

        elements.editModal.style.display = "flex";
    }

    /* ============================================================
       RESERVATION FORM AJAX
    ============================================================ */
    if (elements.reservationForm) {
        elements.reservationForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            const formData = new FormData(elements.reservationForm);

            const res = await fetch("/stJohnCmsApp/cms.api/clientLotReservation.php", {
                method: "POST",
                body: formData
            });

            const data = await res.json();

            if (data.status === "success") {
                elements.reservationModal?.classList.remove("show");
                elements.successModal?.classList.add("show");
                elements.reservationForm.reset();
                loadLots();
            }
        });
    }

    if (elements.closeSuccessModal) {
        elements.closeSuccessModal.onclick = () => elements.successModal?.classList.remove("show");
    }

    /* ============================================================
       OWNED LOTS (DROPDOWN CONTRACT LIST)
    ============================================================ */
    async function loadOwnedLot() {
        try {
            if (!elements.contractContainer || !elements.contractMenu) return;

            // hide & clear muna
            elements.contractContainer.style.display = "none";
            elements.contractMenu.innerHTML = "";

            const res = await fetch("/stJohnCmsApp/cms.api/get_owned_lot.php", {
                method: "GET",
                credentials: "include"
            });

            const data = await res.json();
            console.log("Owned Lot(s):", data);

            // Support both:
            // 1) { success:true, contracts:[...] }
            // 2) { success:true, lot:{...} }
            let contracts = [];

            if (Array.isArray(data.contracts)) {
                contracts = data.contracts;
            } else if (data.lot) {
                contracts = [data.lot];
            }

            if (!data.success || contracts.length === 0) {
                console.log("No reserved contract for this user.");
                return;
            }

            const userName =
                (elements.nameDesktop?.textContent || "").trim() || "Client";

            contracts.forEach(contract => {
                const li = document.createElement("li");
                const a = document.createElement("a");

                a.href = "#";
                a.className = "dropdown-item";
                
                // Display contract number if available, otherwise show lot details
                if (contract.contractNumber) {
                    a.textContent = `${contract.contractNumber} - Area ${contract.area} - Block ${contract.block} - Lot ${contract.lotNumber}`;
                } else {
                    a.textContent = `Area ${contract.area} - Block ${contract.block} - Lot ${contract.lotNumber}`;
                }

                a.addEventListener("click", (e) => {
                    e.preventDefault();

                    const url =
                        `/stJohnCmsApp/cms.api/contract_pdf.php?` +
                        `area=${encodeURIComponent(contract.area || 'N/A')}` +
                        `&block=${encodeURIComponent(contract.block || 'N/A')}` +
                        `&lot=${encodeURIComponent(contract.lotNumber || 'N/A')}` +
                        `&name=${encodeURIComponent(userName)}`;

                    window.open(url, "_blank");
                });

                li.appendChild(a);
                elements.contractMenu.appendChild(li);
            });

            // show container pag may laman
            elements.contractContainer.style.display = "block";

        } catch (err) {
            console.error("Error loading contracts:", err);
        }
    }

    /* ============================================================
       MARKER OVERLAY FOR CLICKED LOTS
    ============================================================ */
    let markerOverlay = null;
    let markerSource = null;
    let markerLayer = null;

    function createMarkerOverlay() {
        if (!window.map) return;

        // Create a vector source for markers
        markerSource = new ol.source.Vector();
        
        // Create a vector layer for markers
        markerLayer = new ol.layer.Vector({
            source: markerSource,
            style: function(feature) {
                const lotId = feature.get('lotId');
                const lot = lots.find(l => String(l.lotId) === String(lotId));
                const lotNumber = lot ? (lot.lotNumber || lotId) : lotId;
                const text = feature.get('text') || "I'm here";
                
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
                        text: text,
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

        // Add marker layer to map
        window.map.addLayer(markerLayer);
    }

    function addMarkerToMap(lotId, coordinate) {
        if (!markerSource || !window.map) return;

        // Clear previous markers
        markerSource.clear();

        // Get lot information
        const lot = lots.find(l => String(l.lotId) === String(lotId));
        if (!lot) return;

        // Get feature geometry to get center coordinate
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

        // Get center point of the geometry
        const extent = geometry.getExtent();
        const center = ol.extent.getCenter(extent);

        // Create marker feature with "I'm here" text
        const markerFeature = new ol.Feature({
            geometry: new ol.geom.Point(center),
            lotId: lotId,
            text: "I'm here"
        });

        // Add marker to source
        markerSource.addFeature(markerFeature);

        // Pan to marker with animation
        window.map.getView().animate({
            center: center,
            duration: 500,
            zoom: Math.max(window.map.getView().getZoom(), 18)
        });
    }

    // Function to fetch burial information for a lot
    async function fetchBurialInfoForLot(lotId) {
        try {
            const res = await fetch(`/stJohnCmsApp/cms.api/getBurialsByLotId.php?lotId=${lotId}`);
            const data = await res.json();
            
            if (data.status === 'success' && data.data && data.data.length > 0) {
                // Return the first (most recent) burial
                return data.data[0];
            }
            return null;
        } catch (err) {
            console.error('Error fetching burial info:', err);
            return null;
        }
    }

    // Function to show lot details with pin and all information
    async function showLotDetailsWithPin(lotId, contract) {
        if (!window.map) {
            console.error('Map not available');
            return;
        }

        // Ensure marker overlay is created
        if (!markerSource || !markerLayer) {
            createMarkerOverlay();
        }

        // Get lot information - try multiple ways to find it
        let lot = lots.find(l => String(l.lotId) === String(lotId));
        
        // If not found, try to find by contract data
        if (!lot && contract) {
            // Try to find by matching area, block, lotNumber from contract
            lot = lots.find(l => 
                String(l.area) === String(contract.area) &&
                String(l.block) === String(contract.block) &&
                String(l.lotNumber) === String(contract.lotNumber)
            );
            
            if (lot) {
                console.log('Found lot by contract details:', lot);
                // Update lotId to match the found lot
                lotId = lot.lotId;
            }
        }
        
        // If still not found, log for debugging but continue to try finding feature directly
        if (!lot) {
            console.warn('Lot not found in lots array:', lotId, 'Contract:', contract);
            console.log('Will try to find feature directly on map');
        } else {
            console.log('Found lot:', lot);
        }

        // Get feature geometry - try multiple ways to find the feature
        let feature = null;
        let geometry = null;
        let center = null;
        let extent = null;

        // Try to find feature in all vector layers
        const vectorLayers = window.map.getLayers().getArray().filter(layer => layer instanceof ol.layer.Vector);
        
        // First, try to find by lotId
        for (const layer of vectorLayers) {
            const source = layer.getSource();
            if (!source) continue;
            
            const features = source.getFeatures();
            feature = features.find(f => {
                const id = f.get("lotId") || f.get("LotID") || f.get("id") || f.get("LOT_ID");
                return String(id) === String(lotId);
            });
            
            if (feature) {
                geometry = feature.getGeometry();
                if (geometry) {
                    extent = geometry.getExtent();
                    center = ol.extent.getCenter(extent);
                    console.log('Found feature by lotId:', lotId);
                    break;
                }
            }
        }
        
        // If not found by lotId, try to find by contract data (area, block, lotNumber)
        if (!feature && contractData) {
            console.log('Trying to find feature by contract data:', contractData);
            for (const layer of vectorLayers) {
                const source = layer.getSource();
                if (!source) continue;
                
                const features = source.getFeatures();
                feature = features.find(f => {
                    const fArea = f.get("area") || f.get("Area");
                    const fBlock = f.get("block") || f.get("Block");
                    const fLotNum = f.get("lotNumber") || f.get("LotNumber");
                    
                    return String(fArea) === String(contractData.area) &&
                           String(fBlock) === String(contractData.block) &&
                           String(fLotNum) === String(contractData.lotNumber);
                });
                
                if (feature) {
                    geometry = feature.getGeometry();
                    if (geometry) {
                        extent = geometry.getExtent();
                        center = ol.extent.getCenter(extent);
                        // Get the actual lotId from the feature
                        const foundLotId = feature.get("lotId") || feature.get("LotID") || feature.get("id") || feature.get("LOT_ID");
                        if (foundLotId) {
                            lotId = foundLotId;
                            console.log('Found feature by contract data, updated lotId to:', lotId);
                        }
                        break;
                    }
                }
            }
        }

        if (!feature || !geometry || !center) {
            console.error('Feature not found for lotId:', lotId);
            console.log('Searched in', vectorLayers.length, 'vector layers');
            console.log('Available feature IDs:', vectorLayers.map(layer => {
                const src = layer.getSource();
                if (!src) return [];
                return src.getFeatures().map(f => ({
                    lotId: f.get("lotId"),
                    LotID: f.get("LotID"),
                    id: f.get("id"),
                    LOT_ID: f.get("LOT_ID")
                }));
            }).flat());
            
            // Try one more time with the lot data if we have it
            if (lot) {
                console.log('Retrying with lot data:', lot);
                // Try finding by area, block, lotNumber
                for (const layer of vectorLayers) {
                    const source = layer.getSource();
                    if (!source) continue;
                    
                    const features = source.getFeatures();
                    // Try to find by any matching property
                    feature = features.find(f => {
                        const fArea = f.get("area") || f.get("Area");
                        const fBlock = f.get("block") || f.get("Block");
                        const fLotNum = f.get("lotNumber") || f.get("LotNumber");
                        
                        return String(fArea) === String(lot.area) &&
                               String(fBlock) === String(lot.block) &&
                               String(fLotNum) === String(lot.lotNumber);
                    });
                    
                    if (feature) {
                        geometry = feature.getGeometry();
                        if (geometry) {
                            extent = geometry.getExtent();
                            center = ol.extent.getCenter(extent);
                            console.log('Found feature by area/block/lotNumber!');
                            break;
                        }
                    }
                }
            }
            
            if (!feature || !geometry || !center) {
                console.error('Still could not find feature after retry');
                alert('Lot location not found on map. Please try again or contact support.');
                return;
            }
        }

        // Center map on the lot using view.fit (like admin side)
        const view = window.map.getView();
        const padding = [100, 100, 150, 100]; // top, right, bottom, left
        
        view.fit(extent, {
            padding: padding,
            duration: 600,
            maxZoom: 20,
            minZoom: Math.max(view.getZoom() - 2, 18)
        });

        // Add marker to map after centering animation
        setTimeout(() => {
            // Recalculate center after fit animation (geometry might have changed)
            const updatedGeometry = feature.getGeometry();
            if (updatedGeometry) {
                const updatedExtent = updatedGeometry.getExtent();
                const updatedCenter = ol.extent.getCenter(updatedExtent);
                
                if (markerSource) {
                    markerSource.clear();
                    
                    // Create marker feature with "I'm here" text
                    const markerFeature = new ol.Feature({
                        geometry: new ol.geom.Point(updatedCenter),
                        lotId: lotId,
                        text: "I'm here"
                    });
                    
                    markerSource.addFeature(markerFeature);
                }
                
                // Update center for popup positioning
                center = updatedCenter;
            }
        }, 650);

        // Fetch contract if not provided
        let contractData = contract;
        if (!contractData) {
            try {
                const contractRes = await fetch(`/stJohnCmsApp/cms.api/get_contract.php?lotId=${lotId}`, {
                    credentials: "include"
                });
                const contractResponse = await contractRes.json();
                if (contractResponse.status === 'success' && contractResponse.data) {
                    contractData = contractResponse.data;
                }
            } catch (err) {
                console.error("Error fetching contract:", err);
            }
        }

        // Fetch burial info if lot is occupied
        let burialInfo = null;
        const lotStatus = lot ? lot.status : (contractData?.status || 'Reserved');
        // Get lot object if available to check for userId/owner
        const lotObj = lot || (lotId ? lots.find(l => String(l.lotId) === String(lotId)) : null);
        const normalizedStatus = normalizeStatus(lotStatus, lotObj);
        if (normalizedStatus === 'Occupied') {
            burialInfo = await fetchBurialInfoForLot(lotId);
        }

        // Get purchase price from contract or lot type
        const purchasePrice = contractData?.lotPrice || (lot ? lot.price : null) || 'N/A';
        const buyerName = contractData?.clientName || (lot ? (lot.ownerName || lot.clientName) : null) || 'N/A';
        const deceasedName = burialInfo?.deceasedName || null;
        
        // Use lot data if available, otherwise use contract data
        const displayLot = lot || {
            lotId: lotId || contractData?.lotId || 'N/A',
            area: contractData?.area || 'N/A',
            block: contractData?.block || 'N/A',
            rowNumber: contractData?.rowNumber || 'N/A',
            lotNumber: contractData?.lotNumber || 'N/A',
            type: contractData?.lotType || 'N/A',
            status: contractData?.status || 'Reserved'
        };
        
        // Always use normalized status for display (Available, Reserved, or Occupied only)
        const displayStatus = normalizedStatus || normalizeStatus(displayLot.status, displayLot) || 'Available';

        // Update popup content
        const popupContent = document.getElementById('popup-content');
        if (popupContent) {
            let detailsHtml = `
                <div style="max-width: 260px; padding: 5px;">
                    <h6 style="margin-bottom: 5px; color: #d4af37; font-size: 13px;">Lot Details</h6>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Lot ID:</strong> ${displayLot.lotId || 'N/A'}</div>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Area:</strong> ${displayLot.area || 'N/A'}</div>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Block:</strong> ${displayLot.block || 'N/A'}</div>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Row:</strong> ${displayLot.rowNumber || 'N/A'}</div>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Lot Number:</strong> ${displayLot.lotNumber || 'N/A'}</div>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Type:</strong> ${displayLot.type || 'N/A'}</div>
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Status:</strong> ${displayStatus}</div>
                    <hr style="margin: 5px 0;">
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Buyer Name:</strong> ${buyerName}</div>
            `;

            if (deceasedName) {
                detailsHtml += `<div style="margin-bottom: 4px; font-size: 11px;"><strong>Deceased Name:</strong> ${deceasedName}</div>`;
            }

            if ((normalizedStatus === 'Reserved' || normalizedStatus === 'Occupied') && purchasePrice !== 'N/A') {
                const formattedPrice = typeof purchasePrice === 'number' 
                    ? `₱${purchasePrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`
                    : purchasePrice;
                detailsHtml += `<div style="margin-bottom: 4px; font-size: 11px;"><strong>Purchase Price:</strong> ${formattedPrice}</div>`;
            }

            if (contractData?.contractNumber) {
                detailsHtml += `
                    <hr style="margin: 5px 0;">
                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Contract #:</strong> ${contractData.contractNumber}</div>
                    <a href="/stJohnCmsApp/cms.api/contract_pdf.php?area=${contractData.area || displayLot.area}&block=${contractData.block || displayLot.block}&lot=${contractData.lotNumber || displayLot.lotNumber}&name=${encodeURIComponent(buyerName)}&reservationId=${contractData.reservationId || ''}" 
                       target="_blank" 
                       style="display: inline-block; margin-top: 5px; padding: 3px 8px; background: #d4af37; color: #000; text-decoration: none; border-radius: 3px; font-size: 10px;">
                        <i class="fas fa-file-pdf me-1"></i>View Contract PDF
                    </a>
                `;
            }

            detailsHtml += `</div>`;
            popupContent.innerHTML = detailsHtml;

            // Show popup after map animation completes
            setTimeout(() => {
                // Recalculate center for popup positioning
                const updatedGeometry = feature.getGeometry();
                let popupCenter = center;
                if (updatedGeometry) {
                    const updatedExtent = updatedGeometry.getExtent();
                    popupCenter = ol.extent.getCenter(updatedExtent);
                }
                
                if (window.overlayPopup) {
                    window.overlayPopup.setPosition(popupCenter);
                    const popupContainer = document.getElementById('popup');
                    if (popupContainer) {
                        popupContainer.style.display = 'block';
                    }
                } else {
                    // Fallback: use the popup element directly
                    const popupContainer = document.getElementById('popup');
                    if (popupContainer) {
                        popupContainer.style.display = 'block';
                        // Position popup manually if overlayPopup is not available
                        const popupElement = document.getElementById('popup');
                        if (popupElement && window.map) {
                            const pixel = window.map.getPixelFromCoordinate(popupCenter);
                            popupElement.style.left = pixel[0] + 'px';
                            popupElement.style.top = (pixel[1] - 60) + 'px';
                        }
                    }
                }
            }, 700); // Wait for fit animation to complete
        }

        // Fetch payment summary if reservationId is available
        let paymentSummary = null;
        if (contractData?.reservationId) {
            try {
                const paymentRes = await fetch(`/stJohnCmsApp/cms.api/getClientReservationPaymentSummary.php?reservationId=${contractData.reservationId}`, {
                    credentials: "include"
                });
                const paymentData = await paymentRes.json();
                if (paymentData.status === 'success' && paymentData.data) {
                    paymentSummary = paymentData.data;
                }
            } catch (err) {
                console.error("Error fetching payment summary:", err);
            }
        }
        
        // Format currency helper
        const formatCurrency = (amount) => {
            return `₱${parseFloat(amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        };
        
        // Format date helper
        const formatDate = (dateString) => {
            if (!dateString) return 'N/A';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-PH', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            } catch (e) {
                return dateString;
            }
        };

        // Update side panel
        const lotDetailsPanel = document.getElementById('lotDetailsPanel');
        const lotDetailsContent = document.getElementById('lotDetailsContent');
        if (lotDetailsPanel && lotDetailsContent) {
            let sidePanelHtml = `
                <div class="mb-3">
                    <h6 class="text-primary"><i class="fas fa-map-marker-alt me-2"></i>Lot Information</h6>
                </div>
                <div class="mb-3">
                    <strong>Lot ID:</strong><br>
                    <span>${displayLot.lotId || 'N/A'}</span>
                </div>
                <div class="mb-3">
                    <strong>Location:</strong><br>
                    <span>Area ${displayLot.area || 'N/A'}, Block ${displayLot.block || 'N/A'}, Row ${displayLot.rowNumber || 'N/A'}, Lot ${displayLot.lotNumber || 'N/A'}</span>
                </div>
                <div class="mb-3">
                    <strong>Type:</strong><br>
                    <span>${displayLot.type || 'N/A'}</span>
                </div>
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    <span>${displayStatus}</span>
                </div>
                <hr>
                <div class="mb-3">
                    <strong>Buyer Name:</strong><br>
                    <span>${buyerName}</span>
                </div>
            `;

            if (deceasedName) {
                sidePanelHtml += `
                    <div class="mb-3">
                        <strong>Deceased Name:</strong><br>
                        <span>${deceasedName}</span>
                    </div>
                `;
            }

            if ((normalizedStatus === 'Reserved' || normalizedStatus === 'Occupied') && purchasePrice !== 'N/A') {
                const formattedPrice = typeof purchasePrice === 'number' 
                    ? formatCurrency(purchasePrice)
                    : purchasePrice;
                sidePanelHtml += `
                    <div class="mb-3">
                        <strong>Total Price:</strong><br>
                        <span class="h5 text-success">${formattedPrice}</span>
                    </div>
                `;
            }

            if (contractData?.contractNumber) {
                sidePanelHtml += `
                    <hr>
                    <div class="mb-3">
                        <strong>Contract #:</strong><br>
                        <span>${contractData.contractNumber}</span>
                    </div>
                `;
            }
            
            // Add payment summary if available
            if (paymentSummary) {
                sidePanelHtml += `
                    <hr>
                    <div class="mb-3">
                        <h6 class="text-info"><i class="fas fa-money-bill-wave me-2"></i>Payment Summary</h6>
                    </div>
                    <div class="mb-3">
                        <strong>Total Paid:</strong><br>
                        <span class="h5 text-success">${formatCurrency(paymentSummary.totalPaid)}</span>
                    </div>
                    <div class="mb-3">
                        <strong>Remaining Balance:</strong><br>
                        <span class="h5 text-warning">${formatCurrency(paymentSummary.remainingBalance)}</span>
                    </div>
                    ${paymentSummary.hasPenalty ? `
                        <div class="mb-3">
                            <strong>Penalty:</strong><br>
                            <span class="h5 text-danger">${formatCurrency(paymentSummary.penalty)}</span>
                            <small class="text-muted d-block">(2% per month × ${paymentSummary.monthsLate.toFixed(1)} months late)</small>
                        </div>
                        <div class="mb-3">
                            <strong>Total Due:</strong><br>
                            <span class="h5 text-danger fw-bold">${formatCurrency(paymentSummary.totalWithPenalty)}</span>
                        </div>
                    ` : ''}
                    <div class="mb-3">
                        <strong>Last Payment Date:</strong><br>
                        <span>${formatDate(paymentSummary.lastPaymentDate)}</span>
                    </div>
                    <hr>
                `;
            }

            if (contractData?.contractNumber) {
                sidePanelHtml += `
                    <div class="d-grid gap-2">
                        <a href="/stJohnCmsApp/cms.api/contract_pdf.php?area=${contractData.area || displayLot.area}&block=${contractData.block || displayLot.block}&lot=${contractData.lotNumber || displayLot.lotNumber}&name=${encodeURIComponent(buyerName)}" 
                           target="_blank" 
                           class="btn btn-warning mb-2">
                            <i class="fas fa-file-pdf me-2"></i>View Contract PDF
                        </a>
                    </div>
                `;
            }

            sidePanelHtml += `</div>`;
            lotDetailsContent.innerHTML = sidePanelHtml;
            lotDetailsPanel.style.display = 'block';
        }
    }

    /* ============================================================
       ENHANCE MAP POPUP WITH CONTRACT DETAILS
    ============================================================ */
    function enhanceMapPopup() {
        if (!window.map) return;

        // Create marker overlay
        createMarkerOverlay();

        // Override the popup content when lot is clicked
        window.map.on('singleclick', async (evt) => {
            const pixel = evt.pixel;
            const feature = window.map.forEachFeatureAtPixel(pixel, (f) => f);
            
            if (!feature) {
                // Clear marker if clicking on empty space
                if (markerSource) markerSource.clear();
                return;
            }
            
            const lotId = feature.get("lotId") || feature.get("LotID");
            if (!lotId) return;
            
            const lot = lots.find(l => String(l.lotId) === String(lotId));
            if (!lot) return;

            // Add marker to map
            addMarkerToMap(lotId, evt.coordinate);
            
            // Check if this lot belongs to current user
            if (currentUserId && lot.userId && String(lot.userId) === String(currentUserId)) {
                try {
                    // Fetch contract details
                    const contractRes = await fetch(`/stJohnCmsApp/cms.api/get_contract.php?lotId=${lotId}`, {
                        credentials: "include"
                    });
                    const contractData = await contractRes.json();
                    
                    if (contractData.status === 'success' && contractData.data) {
                        const contract = contractData.data;
                        const popupContent = document.getElementById('popup-content');
                        const lotDetailsPanel = document.getElementById('lotDetailsPanel');
                        const lotDetailsContent = document.getElementById('lotDetailsContent');
                        
                        const validIdDisplay = contract.clientValidId 
                            ? `<a href="/stJohnCmsApp/cms.api/getDocument.php?table=reservations&column=clientValidId&id=${contract.reservationId || ''}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> View Valid ID</a>`
                            : '<span class="text-muted">N/A</span>';
                        
                        // Fetch payment summary if reservationId is available
                        let paymentSummary = null;
                        if (contract.reservationId) {
                            try {
                                const paymentRes = await fetch(`/stJohnCmsApp/cms.api/getClientReservationPaymentSummary.php?reservationId=${contract.reservationId}`, {
                                    credentials: "include"
                                });
                                const paymentData = await paymentRes.json();
                                if (paymentData.status === 'success' && paymentData.data) {
                                    paymentSummary = paymentData.data;
                                }
                            } catch (err) {
                                console.error("Error fetching payment summary:", err);
                            }
                        }
                        
                        // Format currency helper
                        const formatCurrency = (amount) => {
                            return `₱${parseFloat(amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                        };
                        
                        // Format date helper
                        const formatDate = (dateString) => {
                            if (!dateString) return 'N/A';
                            try {
                                const date = new Date(dateString);
                                return date.toLocaleDateString('en-PH', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric'
                                });
                            } catch (e) {
                                return dateString;
                            }
                        };
                        
                        // Update popup
                        if (popupContent) {
                            const contractHtml = `
                                <div style="max-width: 260px; padding: 5px;">
                                    <h6 style="margin-bottom: 5px; color: #d4af37; font-size: 13px;">Contract Information</h6>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Contract #:</strong> ${contract.contractNumber || 'N/A'}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Owner:</strong> ${contract.clientName || 'N/A'}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Username:</strong> ${contract.username || contract.email || 'N/A'}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Contact:</strong> ${contract.contactNumber || 'N/A'}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Address:</strong> ${contract.address || 'N/A'}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Valid ID:</strong> ${validIdDisplay}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Lot Details:</strong> Area ${contract.area}, Block ${contract.block}, Row ${contract.rowNumber}, Lot ${contract.lotNumber}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Lot Type:</strong> ${contract.lotType || 'N/A'}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Amount:</strong> ${formatCurrency(contract.lotPrice)}</div>
                                    <div style="margin-bottom: 4px; font-size: 11px;"><strong>Issued Date:</strong> ${contract.issuedDate ? new Date(contract.issuedDate).toLocaleDateString() : 'N/A'}</div>
                                    ${contract.contractNumber ? `<a href="/stJohnCmsApp/cms.api/contract_pdf.php?area=${contract.area}&block=${contract.block}&lot=${contract.lotNumber}&name=${encodeURIComponent(contract.clientName)}" target="_blank" style="display: inline-block; margin-top: 5px; padding: 3px 8px; background: #d4af37; color: #000; text-decoration: none; border-radius: 3px; font-size: 10px;">View Contract PDF</a>` : ''}
                                </div>
                            `;
                            popupContent.innerHTML = contractHtml;
                        }
                        
                        // Update side panel
                        if (lotDetailsPanel && lotDetailsContent) {
                            let sidePanelHtml = `
                                <div class="mb-3">
                                    <h6 class="text-primary"><i class="fas fa-file-contract me-2"></i>Contract #: ${contract.contractNumber || 'N/A'}</h6>
                                </div>
                                <div class="mb-3">
                                    <strong>Owner:</strong><br>
                                    <span>${contract.clientName || 'N/A'}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Username:</strong><br>
                                    <span>${contract.username || contract.email || 'N/A'}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Contact:</strong><br>
                                    <span>${contract.contactNumber || 'N/A'}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Address:</strong><br>
                                    <span>${contract.address || 'N/A'}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Valid ID:</strong><br>
                                    ${validIdDisplay}
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <strong>Lot Details:</strong><br>
                                    <span>Area ${contract.area}, Block ${contract.block}, Row ${contract.rowNumber}, Lot ${contract.lotNumber}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Lot Type:</strong><br>
                                    <span>${contract.lotType || 'N/A'}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Total Price:</strong><br>
                                    <span class="h5 text-success">${formatCurrency(contract.lotPrice)}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Issued Date:</strong><br>
                                    <span>${contract.issuedDate ? new Date(contract.issuedDate).toLocaleDateString() : 'N/A'}</span>
                                </div>
                                <hr>
                            `;
                            
                            // Add payment summary if available
                            if (paymentSummary) {
                                sidePanelHtml += `
                                    <div class="mb-3">
                                        <h6 class="text-info"><i class="fas fa-money-bill-wave me-2"></i>Payment Summary</h6>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Total Paid:</strong><br>
                                        <span class="h5 text-success">${formatCurrency(paymentSummary.totalPaid)}</span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Remaining Balance:</strong><br>
                                        <span class="h5 text-warning">${formatCurrency(paymentSummary.remainingBalance)}</span>
                                    </div>
                                    ${paymentSummary.hasPenalty ? `
                                        <div class="mb-3">
                                            <strong>Penalty:</strong><br>
                                            <span class="h5 text-danger">${formatCurrency(paymentSummary.penalty)}</span>
                                            <small class="text-muted d-block">(2% per month × ${paymentSummary.monthsLate.toFixed(1)} months late)</small>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Total Due:</strong><br>
                                            <span class="h5 text-danger fw-bold">${formatCurrency(paymentSummary.totalWithPenalty)}</span>
                                        </div>
                                    ` : ''}
                                    <div class="mb-3">
                                        <strong>Last Payment Date:</strong><br>
                                        <span>${formatDate(paymentSummary.lastPaymentDate)}</span>
                                    </div>
                                    <hr>
                                `;
                            }
                            
                            sidePanelHtml += `
                                ${contract.contractNumber ? `
                                    <div class="d-grid gap-2">
                                        <a href="/stJohnCmsApp/cms.api/contract_pdf.php?area=${contract.area}&block=${contract.block}&lot=${contract.lotNumber}&name=${encodeURIComponent(contract.clientName)}&reservationId=${contract.reservationId || ''}" target="_blank" class="btn btn-warning mb-2">
                                            <i class="fas fa-file-pdf me-2"></i>View Contract PDF
                                        </a>
                                    </div>
                                ` : ''}
                            `;
                            
                            lotDetailsContent.innerHTML = sidePanelHtml;
                            lotDetailsPanel.style.display = 'block';
                        }
                    }
                } catch (err) {
                    console.error("Error fetching contract:", err);
                }
            } else {
                // Hide side panel if lot doesn't belong to user
                const lotDetailsPanel = document.getElementById('lotDetailsPanel');
                if (lotDetailsPanel) lotDetailsPanel.style.display = 'none';
            }
        });
    }

    /* ============================================================
       LOAD ALL PURCHASED LOTS FOR CLIENT
    ============================================================ */
    async function loadPurchasedLots() {
        const purchasedLotsList = document.getElementById('purchasedLotsList');
        if (!purchasedLotsList || !currentUserId) return;

        try {
            const res = await fetch(`/stJohnCmsApp/cms.api/get_contract.php`, {
                credentials: "include"
            });
            const data = await res.json();

            if (data.status === 'success' && Array.isArray(data.data)) {
                const contracts = data.data;
                
                if (contracts.length === 0) {
                    purchasedLotsList.innerHTML = '<div class="text-center text-muted py-3">No purchased lots found.</div>';
                    return;
                }

                purchasedLotsList.innerHTML = contracts.map(contract => {
                    const lotDetails = `Area ${contract.area || 'N/A'}, Block ${contract.block || 'N/A'}, Row ${contract.rowNumber || 'N/A'}, Lot ${contract.lotNumber || 'N/A'}`;
                    const contractNumber = contract.contractNumber || '';
                    
                    return `
                        <div class="list-group-item lot-item-clickable" data-lot-id="${contract.lotId || ''}" data-contract-number="${contractNumber}" style="cursor: pointer;">
                            <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${contractNumber || 'No Contract'}</h6>
                                    <small class="text-muted">${contract.issuedDate ? new Date(contract.issuedDate).toLocaleDateString() : ''}</small>
                                </div>
                            </div>
                            <div>
                                <p class="mb-1">${contract.clientName || 'N/A'}</p>
                                <small>${lotDetails}</small>
                            </div>
                        </div>
                    `;
                }).join('');

                // Add click handlers to entire list item
                purchasedLotsList.querySelectorAll('.lot-item-clickable').forEach(item => {
                    item.addEventListener('click', async (e) => {
                        const lotId = item?.dataset.lotId;
                        console.log('Clicked contract item, lotId:', lotId);
                        
                        if (lotId) {
                            // Get contract data from the item
                            const contractNumber = item?.dataset.contractNumber || item.querySelector('h6')?.textContent?.trim() || '';
                            const contractData = contracts.find(c => c.contractNumber === contractNumber);
                            
                            console.log('Contract data:', contractData);
                            console.log('Available lots count:', lots.length);
                            
                            // Show lot details with pin
                            await showLotDetailsWithPin(lotId, contractData);
                        } else {
                            console.error('No lotId found in clicked item');
                        }
                    });
                });
            } else {
                purchasedLotsList.innerHTML = '<div class="text-center text-muted py-3">No purchased lots found.</div>';
            }
        } catch (err) {
            console.error("Error loading purchased lots:", err);
            purchasedLotsList.innerHTML = '<div class="text-center text-danger py-3">Error loading purchased lots.</div>';
        }
    }

    /* ============================================================
       CONTRACT SEARCH FUNCTIONALITY
    ============================================================ */
    function setupContractSearch() {
        const contractSearch = document.getElementById('contractSearch');
        if (!contractSearch) return;

        contractSearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const purchasedLotsList = document.getElementById('purchasedLotsList');
            if (!purchasedLotsList) return;

            const items = purchasedLotsList.querySelectorAll('.list-group-item');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(searchTerm) ? 'block' : 'none';
            });
        });
    }

    /* ============================================================
       EVENTS
    ============================================================ */
    elements.lotSearch?.addEventListener("input", refreshLotList);
    
    // Load purchased lots and setup search
    if (currentUserId) {
        loadPurchasedLots();
        setupContractSearch();
    }

    elements.prevPage?.addEventListener("click", () => {
        currentPage--;
        renderLotList();
    });

    elements.nextPage?.addEventListener("click", () => {
        currentPage++;
        renderLotList();
    });

    elements.logout?.addEventListener("click", () => {
        window.location.href = "../../auth/login/login.php";
    });

    elements.expandMap?.addEventListener("click", () => {
        elements.cemeteryMap.classList.toggle("expanded");
        elements.expandMap.innerHTML = elements.cemeteryMap.classList.contains("expanded")
            ? `<i class="fas fa-compress"></i> Collapse Map`
            : `<i class="fas fa-expand"></i> Expand Map`;
    });

    /* ============================================================
       BURIAL MODAL FUNCTIONS
    ============================================================ */
    window.openBurialModal = function(reservationId, lotId, area, block, lotNumber, rowNumber) {
        if (!reservationId || !lotId) {
            alert('Lot information is missing. Please try again.');
            return;
        }

        const modal = new bootstrap.Modal(document.getElementById('burialRequestModal'));
        
        // Set hidden form fields
        document.getElementById('burialReservationId').value = reservationId;
        document.getElementById('burialLotId').value = lotId;
        
        // Display lot info
        document.getElementById('burialLotArea').textContent = area || 'N/A';
        document.getElementById('burialLotBlock').textContent = block || 'N/A';
        document.getElementById('burialLotRow').textContent = rowNumber || 'N/A';
        document.getElementById('burialLotNumber').textContent = lotNumber || 'N/A';
        document.getElementById('selectedLotInfoBurial').style.display = 'block';
        
        // Reset form
        document.getElementById('burialRequestFormMap').reset();
        document.getElementById('burialPlaceOfDeath').value = 'Mangatarem, Pangasinan';
        
        modal.show();
    };

    // Submit burial request
    document.getElementById('submitBurialRequestBtn')?.addEventListener('click', async function() {
        const form = document.getElementById('burialRequestFormMap');
        
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            alert('Please fill in all required fields and upload all required documents.');
            return;
        }

        const formData = new FormData();
        formData.append('reservationId', document.getElementById('burialReservationId').value);
        formData.append('lotId', document.getElementById('burialLotId').value);
        formData.append('deceasedName', document.getElementById('burialDeceasedName').value.trim());
        formData.append('dateOfDeath', document.getElementById('burialDateOfDeath').value);
        formData.append('placeOfDeath', document.getElementById('burialPlaceOfDeath').value.trim());
        formData.append('burialDate', document.getElementById('burialBurialDate').value);
        formData.append('deceasedValidId', document.getElementById('burialDeceasedValidId').files[0]);
        formData.append('deathCertificate', document.getElementById('burialDeathCertificate').files[0]);
        formData.append('burialPermit', document.getElementById('burialBurialPermit').files[0]);
        formData.append('notes', document.getElementById('burialNotes').value.trim());

        try {
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';

            const res = await fetch('/stJohnCmsApp/cms.api/submitBurialRequest.php', {
                method: 'POST',
                body: formData,
                credentials: 'include'
            });

            const data = await res.json();

            if (data.status === 'success') {
                alert('✅ Burial request submitted successfully!\n\nYour request is pending admin confirmation. The lot will remain as Reserved (Yellow) until approved by an admin.');
                
                // Hide modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('burialRequestModal'));
                if (modal) modal.hide();

                // Reset form
                form.reset();
                form.classList.remove('was-validated');
                document.getElementById('selectedLotInfoBurial').style.display = 'none';

                // Reload lots to update status to Occupied
                setTimeout(async () => {
                    console.log('🔄 Reloading lots after burial submission');
                    // Reload lots data which will trigger updateMap()
                    if (typeof loadLots === 'function') {
                        await loadLots();
                    }
                    // Refresh purchased lots list
                    if (typeof loadPurchasedLots === 'function') {
                        loadPurchasedLots();
                    }
                    // Force map layer refresh
                    if (window.jsonSource_geo_2) {
                        window.jsonSource_geo_2.getFeatures().forEach(f => f.changed());
                        window.jsonSource_geo_2.changed();
                    }
                    if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                        lyr_geo_2.changed();
                    }
                    // Force map view update
                    if (window.map && typeof window.map.render === 'function') {
                        window.map.render();
                    }
                }, 1000);
            } else {
                throw new Error(data.message || 'Unknown error');
            }
        } catch (err) {
            console.error('Error submitting burial request:', err);
            alert('❌ Error: ' + (err.message || 'Failed to submit burial request. Please try again.'));
        } finally {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Burial Request';
        }
    });

    /* ============================================================
       INIT
    ============================================================ */
    window.addEventListener("load", async () => {
        await loadUserName();
        await loadLots();
        await loadOwnedLot();
        
        // Load purchased lots after user is loaded
        if (currentUserId) {
            loadPurchasedLots();
            setupContractSearch();
        }
        // Enhance popup after map is loaded
        setTimeout(() => enhanceMapPopup(), 1000);
    });

});

