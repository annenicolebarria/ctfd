// adminCemeteryMap.js

// Password visibility toggle function - globally accessible for onclick handlers
window.togglePasswordVisibility = function(inputId, buttonId) {
    const input = document.getElementById(inputId);
    const button = document.getElementById(buttonId);
    
    if (!input || !button) {
        console.error('Password visibility toggle: Element not found', { inputId, buttonId });
        return;
    }
    
    const icon = button.querySelector('i');
    if (!icon) {
        console.error('Password visibility toggle: Icon not found in button', buttonId);
        return;
    }
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
};

document.addEventListener("DOMContentLoaded", () => {
    window.validateForm = function (form) {
        let valid = true;
        const requiredFields = form.querySelectorAll("[required]");
        requiredFields.forEach((input) => {
            if (input.hasAttribute("readonly")) return;
            if (input.type === "file" && (!input.files || input.files.length === 0)) valid = false;
            else if (!input.value || input.value.trim() === "") valid = false;
        });
        return valid;
    };

    const endpoints = {
        get: '/stJohnCmsApp/cms.api/get_lots.php',
        update: '/stJohnCmsApp/cms.api/update_lot.php',
        delete: '/stJohnCmsApp/cms.api/delete_lot.php',
    };

    /* ---------------------- DOM ELEMENTS ---------------------- */
    const elements = {
        logout: document.getElementById("logoutLink"),
        expandMap: document.getElementById("expandMapBtn"),
        cemeteryMap: document.getElementById("cemeteryMap"),
        lotList: document.getElementById("lotList"),

        lotSearch: document.getElementById("lotSearch"),
        prevPage: document.getElementById("prevPageBtn"),
        nextPage: document.getElementById("nextPageBtn"),
        pageInfo: document.getElementById("pageInfo"),
        editModal: document.getElementById("editLotModal"),
        deleteModal: document.getElementById("deleteLotModal"),
        confirmDelete: document.getElementById("confirmDeleteBtn"),
        cancelDelete: document.getElementById("cancelDeleteBtn"),
        editForm: document.getElementById("editLotForm"),
        toggleAvailable: document.getElementById("toggleAvailableBtn"),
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
    
    // Make lots accessible globally for openWalkInModalWithLot function
    window.adminLots = lots;

    /* ---------------------- MODAL HANDLERS ---------------------- */
    function setupModal(modal) {
        if (!modal) return;
        modal.querySelector(".close-button")?.addEventListener("click", () => {
            modal.style.display = "none";
            hideEditButtonOverlay(); // Hide edit button when modal closes
        });
        window.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.style.display = "none";
                hideEditButtonOverlay(); // Hide edit button when modal closes
            }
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

    // Helper function to safely update/refresh the map
    // OpenLayers doesn't have a render() method - we trigger changes instead
    function refreshMap() {
        if (!window.map) return;
        
        try {
            // Update map size if needed (handles container resizing)
            if (window.map.updateSize) {
                window.map.updateSize();
            }
            
            // Trigger change events on layers to force re-render
            if (window.map.getLayers) {
                window.map.getLayers().forEach(layer => {
                    if (layer && layer.changed) {
                        layer.changed();
                    }
                });
            }
            
            // Trigger change on vector sources
            if (window.jsonSource_geo_2 && window.jsonSource_geo_2.changed) {
                window.jsonSource_geo_2.changed();
            }
        } catch (err) {
            console.warn('Error refreshing map:', err);
        }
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

    // 🔍 Zoom/center map to a specific lotId and add pin marker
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

        // Get lot data
        const lot = lots.find(l => String(l.lotId) === String(lotId));
        if (!lot) {
            console.warn("Lot data not found for lotId:", lotId);
            return;
        }

        // Get extent for proper centering
        const extent = geom.getExtent();
        const center = ol.extent.getCenter(extent);
        
        // Center map first with proper padding to ensure lot, popup, and buttons are all visible
        const padding = [180, 120, 250, 120]; // top, right, bottom, left padding (less top, more bottom for pin/buttons)
        const view = window.map.getView();
        
        view.fit(extent, {
            padding: padding,
            duration: 600,
            maxZoom: 20, // Maximum zoom level
            minZoom: Math.max(view.getZoom() - 2, 18) // Don't zoom out too much, but ensure visibility
        });
        
        // After fit, adjust center to position lot slightly higher in viewport
        setTimeout(() => {
            const currentCenter = view.getCenter();
            const resolution = view.getResolution();
            // Shift center down (increase Y) to move lot up in viewport
            const adjustedCenter = [
                currentCenter[0],
                currentCenter[1] + (resolution * 100) // Shift 100 pixels: moves lot up in viewport
            ];
            view.animate({
                center: adjustedCenter,
                duration: 300
            });
        }, 650);

        // Add pin marker with "I'm here" text (skip centering since we already centered above)
        addMarkerToMap(lotId, true); // true = skip centering

        // Generate and show popup with lot details after centering
        setTimeout(() => {
            showLotDetailsPopup(feature, lot, geom);
        }, 600); // Wait for fit animation to complete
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

    async function showLotDetailsPopup(feature, lot, geometry) {
        if (!window.map || !window.overlayPopup) return;

        // Get center coordinate of the feature
        const extent = geometry.getExtent();
        const center = ol.extent.getCenter(extent);
        
        // Generate popup HTML content
        let popupHtml = '<ul><li><table>';
        
        // Get normalized status for display (only 3 statuses: Available, Reserved, Occupied)
        // Pass lot object to check for userId/owner
        const normalizedStatus = normalizeStatus(lot.status || 'Available', lot);
        
        // Add lot details - always show important fields
        const details = [
            { label: 'lotId', value: lot.lotId, alwaysShow: true },
            { label: 'userId', value: lot.userId || '', alwaysShow: false },
            { label: 'area', value: lot.area || '', alwaysShow: true },
            { label: 'block', value: lot.block || '', alwaysShow: true },
            { label: 'rowNumber', value: lot.rowNumber || '', alwaysShow: false },
            { label: 'lotNumber', value: lot.lotNumber || '', alwaysShow: true },
            { label: 'type', value: lot.type || 'N/A', alwaysShow: true },
            { label: 'status', value: normalizedStatus, alwaysShow: true } // Show normalized status, not raw status
        ];

        details.forEach(detail => {
            // Always show if alwaysShow is true, or if value is not empty
            if (detail.alwaysShow || (detail.value !== null && detail.value !== '')) {
                popupHtml += `<tr><th>${detail.label}</th><td>${detail.value || 'N/A'}</td></tr>`;
            }
        });

        // Add owner/buyer information for Reserved or Occupied lots
        const ownerName = lot.ownerName || lot.clientName || lot.userFullName || '';
        const totalPrice = parseFloat(lot.totalPrice || 0);
        
        // Format price as currency
        const formatPrice = (price) => {
            return price > 0 ? `₱${price.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}` : 'N/A';
        };
        
        // For Reserved lots, show buyer and purchased price
        if (normalizedStatus === 'Reserved' && ownerName) {
            popupHtml += `<tr><th>Owner/Buyer</th><td>${ownerName}</td></tr>`;
            if (totalPrice > 0) {
                popupHtml += `<tr><th>Purchased Price</th><td>${formatPrice(totalPrice)}</td></tr>`;
            }
        }
        
        // For Occupied lots, fetch and show deceased name, buyer, and purchased price
        if (normalizedStatus === 'Occupied') {
            try {
                // Use deceasedName from lot object if available, otherwise fetch from API
                let deceasedName = lot.deceasedName || lot.burialDeceasedName || null;
                
                // Trim and check if it's a valid non-empty string
                if (deceasedName && typeof deceasedName === 'string') {
                    deceasedName = deceasedName.trim();
                    if (deceasedName === '') {
                        deceasedName = null;
                    }
                } else {
                    deceasedName = null;
                }
                
                // If still not found, fetch from API
                if (!deceasedName) {
                    const burialInfo = await fetchBurialInfoForLot(lot.lotId);
                    if (burialInfo && burialInfo.deceasedName) {
                        deceasedName = burialInfo.deceasedName.trim() || null;
                    }
                }
                
                // Always show deceased name row for Occupied lots, even if empty (for debugging)
                popupHtml += `<tr><th>Deceased Name</th><td>${deceasedName || 'N/A'}</td></tr>`;
                
                if (ownerName) {
                    popupHtml += `<tr><th>Buyer</th><td>${ownerName}</td></tr>`;
                }
                if (totalPrice > 0) {
                    popupHtml += `<tr><th>Purchased Price</th><td>${formatPrice(totalPrice)}</td></tr>`;
                }
            } catch (err) {
                console.error('Error fetching burial info:', err);
                console.error('Lot object:', lot);
                // On error, show what we have
                const deceasedName = lot.deceasedName || lot.burialDeceasedName || 'N/A';
                popupHtml += `<tr><th>Deceased Name</th><td>${deceasedName}</td></tr>`;
                if (ownerName) {
                    popupHtml += `<tr><th>Buyer</th><td>${ownerName}</td></tr>`;
                }
                if (totalPrice > 0) {
                    popupHtml += `<tr><th>Purchased Price</th><td>${formatPrice(totalPrice)}</td></tr>`;
                }
            }
        }

        popupHtml += '</table></li></ul>';
        
        // Add Edit and Buy buttons
        popupHtml += `
            <div style="margin-top: 10px; display: flex; gap: 8px; justify-content: center;">
                <button class="btn btn-primary btn-sm" id="popupEditBtn" data-lot-id="${lot.lotId}" style="padding: 5px 15px;">
                    <i class="fas fa-edit me-1"></i>Edit
                </button>
                <button class="btn btn-success btn-sm" id="popupBuyBtn" data-lot-id="${lot.lotId}" style="padding: 5px 15px;">
                    <i class="fas fa-shopping-cart me-1"></i>Buy
                </button>
            </div>
        `;

        // Set popup content and position
        if (window.popupContent !== undefined) {
            window.popupContent = popupHtml;
        }
        
        const popupContentElement = document.getElementById('popup-content');
        if (popupContentElement) {
            popupContentElement.innerHTML = popupHtml;
            
            // Attach event handlers for Edit and Buy buttons
            const editBtn = document.getElementById('popupEditBtn');
            const buyBtn = document.getElementById('popupBuyBtn');
            
            if (editBtn) {
                editBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openEditModalFromLot(lot);
                });
            }
            
            if (buyBtn) {
                buyBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openWalkInModalWithLotData(lot);
                });
            }
        }

        // Set popup position at the center of the feature
        // The overlay offset (set in qgis2web.js) will position it above the pin/buttons
        window.overlayPopup.setPosition(center);
        
        // Make sure popup is visible
        const popupContainer = document.getElementById('popup');
        if (popupContainer) {
            popupContainer.style.display = 'block';
        }
        
        // Show lot details in Lot Management panel
        displayLotDetailsInPanel(lot);
    }
    
    // Function to display lot details in the Lot Management panel
    function displayLotDetailsInPanel(lot) {
        const lotList = elements.lotList;
        if (!lotList) return;
        
        // Create a highlighted lot details section
        const detailsHtml = `
            <div id="selectedLotDetails" class="selected-lot-details" style="background: #f8f9fa; border: 2px solid #007bff; border-radius: 8px; padding: 15px; margin-bottom: 15px;">
                <h5 style="color: #007bff; margin-bottom: 10px;">
                    <i class="fas fa-map-marker-alt me-2"></i>Selected Lot Details
                </h5>
                <table class="table table-sm table-bordered" style="margin-bottom: 0;">
                    <tr>
                        <th style="width: 40%;">Lot ID:</th>
                        <td>${lot.lotId || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Area:</th>
                        <td>${lot.area || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Block:</th>
                        <td>${lot.block || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Row Number:</th>
                        <td>${lot.rowNumber || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Lot Number:</th>
                        <td>${lot.lotNumber || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Type:</th>
                        <td>${lot.type || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><strong>${normalizeStatus(lot.status || 'Available', lot)}</strong></td>
                    </tr>
                    ${lot.ownerName || lot.clientName ? `
                    <tr>
                        <th>Owner/Buyer:</th>
                        <td>${lot.ownerName || lot.clientName || 'N/A'}</td>
                    </tr>
                    ` : ''}
                    ${lot.deceasedName ? `
                    <tr>
                        <th>Deceased Name:</th>
                        <td>${lot.deceasedName}</td>
                    </tr>
                    ` : ''}
                </table>
                <div style="margin-top: 10px; display: flex; gap: 8px;">
                    <button class="btn btn-primary btn-sm" id="panelEditBtn" data-lot-id="${lot.lotId}">
                        <i class="fas fa-edit me-1"></i>Edit
                    </button>
                    ${normalizeStatus(lot.status, lot) === 'Available' ? `
                    <button class="btn btn-success btn-sm" id="panelBuyBtn" data-lot-id="${lot.lotId}">
                        <i class="fas fa-shopping-cart me-1"></i>Buy
                    </button>
                    ` : ''}
                </div>
            </div>
        `;
        
        // Remove existing selected lot details if any
        const existingDetails = document.getElementById('selectedLotDetails');
        if (existingDetails) {
            existingDetails.remove();
        }
        
        // Insert at the top of lot list
        lotList.insertAdjacentHTML('afterbegin', detailsHtml);
        
        // Attach event handlers
        const panelEditBtn = document.getElementById('panelEditBtn');
        const panelBuyBtn = document.getElementById('panelBuyBtn');
        
        if (panelEditBtn) {
            panelEditBtn.addEventListener('click', () => {
                openEditModalFromLot(lot);
            });
        }
        
        if (panelBuyBtn) {
            panelBuyBtn.addEventListener('click', () => {
                openWalkInModalWithLotData(lot);
            });
        }
    }
    
    // Helper function to open edit modal from lot object
    function openEditModalFromLot(lot) {
        if (!lot || !lot.lotId) return;
        
        // Find the lot item in the list
        const lotItem = elements.lotList.querySelector(`[data-lot-id="${lot.lotId}"]`);
        if (lotItem) {
            openEditModal(lotItem);
        } else {
            // If not in list, create a temporary item
            const tempItem = document.createElement('div');
            Object.entries(lot).forEach(([k, v]) => {
                tempItem.dataset[k] = v || "";
            });
            openEditModal(tempItem);
        }
    }
    
    // Helper function to open walk-in modal from lot object
    function openWalkInModalWithLotData(lot) {
        if (!lot || !lot.lotId) return;
        
        // Find the lot item in the list
        const lotItem = elements.lotList.querySelector(`[data-lot-id="${lot.lotId}"]`);
        if (lotItem) {
            openWalkInModalWithLot(lotItem);
        } else {
            // If not in list, create a temporary item
            const tempItem = document.createElement('div');
            Object.entries(lot).forEach(([k, v]) => {
                tempItem.dataset[k] = v || "";
            });
            openWalkInModalWithLot(tempItem);
        }
    }

    // === STATUS NORMALIZER - Only 3 Statuses: Available, Reserved, Occupied ===
    // IMPORTANT: This function can also accept a lot object to check for userId/owner
    function normalizeStatus(status, lot = null) {
        const s = String(status || "").trim().toLowerCase();

        // CRITICAL: If lot has userId/owner/reservationUserId but status is "Available", treat as Reserved
        // This handles cases where walk-in payment creates a reservation but status hasn't updated yet
        // Check for: userId, reservationUserId, ownerName, clientName, userFullName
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

    // Helper function to sort lots: Available first, then Reserved, then Occupied
    function sortLotsByStatus(lotsArray) {
        return [...lotsArray].sort((a, b) => {
            const statusA = normalizeStatus(a.status, a);
            const statusB = normalizeStatus(b.status, b);
            
            // Define priority order: Available = 1, Reserved = 2, Occupied = 3
            const priority = {
                'Available': 1,
                'Reserved': 2,
                'Occupied': 3
            };
            
            const priorityA = priority[statusA] || 3;
            const priorityB = priority[statusB] || 3;
            
            // Sort by priority first
            if (priorityA !== priorityB) {
                return priorityA - priorityB;
            }
            
            // If same priority, sort by lotId (ascending)
            return (a.lotId || 0) - (b.lotId || 0);
        });
    }

    /* ============================================================
       NEW COLOR SCHEME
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



    async function updateMap(lotData) {
        lots = lotData;
        // Update global reference
        window.adminLots = lots;

        // Show all lots (including unlinked) - sort by status (Available first, then Reserved, then Occupied)
        filteredLots = sortLotsByStatus(lotData);
        
        console.log(`updateMap called with ${lotData.length} lots`);
        // Debug: Log reserved lots
        const reservedLots = lotData.filter(l => {
            const s = String(l.status || "").toLowerCase();
            return s.includes('reserved') || s === 'reserved';
        });
        if (reservedLots.length > 0) {
            console.log(`Found ${reservedLots.length} reserved lots:`, reservedLots.map(l => ({
                lotId: l.lotId,
                status: l.status,
                ownerName: l.ownerName
            })));
        }

        // Use the same color scheme as defined above

        const src = await ensureVectorSource();
        if (!src) {
            console.warn('Vector source not ready yet.');
            return;
        }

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

            // 🩶 If missing from DB, show as Available (Green) but still editable
            if (!lot || !lot.status) {
                const existingProps = f.getProperties();
                const existingLotNumber = existingProps.lotNumber || existingProps.LotNumber || '';
                
                // NEVER use lotId as display text - only use lotNumber
                let displayText = '';
                if (existingLotNumber) {
                    displayText = `Lot ${existingLotNumber}`;
                } else {
                    // If no lot number, show empty (don't use lotId!)
                    displayText = '';
                }
                
                f.setProperties({
                    ...existingProps, // Preserve existing properties
                    lotId: id,
                    status: "Available", // allow admin to edit it as new
                    userId: "",
                });

                f.setStyle(
                    new ol.style.Style({
                        stroke: new ol.style.Stroke({ color: '#333', width: 1 }),
                        fill: new ol.style.Fill({ color: colors["Available"] || 'rgba(0,255,0,0.7)' }), // Green for Available
                        text: new ol.style.Text({
                            text: displayText, // Use lotNumber, not lotId
                            font: '12px Calibri,sans-serif',
                            fill: new ol.style.Fill({ color: '#000' }),
                            stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                        }),
                    })
                );
                return;
            }

            // ✅ Otherwise, color normally
            // normalizeStatus ALWAYS returns one of: "Available", "Reserved", or "Occupied"
            // Pass lot object to check for userId/owner (handles walk-in payment case)
            const status = normalizeStatus(lot.status, lot);

            // Get owner name for Reserved/Occupied lots
            const ownerName = lot.ownerName || lot.clientName || lot.userFullName || '';
            
            // Debug: Log if this is a reserved lot
            if (status === "Reserved") {
                console.log(`Setting lot ${lot.lotId} to Reserved: status="${lot.status}", normalized="${status}", ownerName="${ownerName}", userId="${lot.userId}"`);
            }
            
            // CRITICAL: NEVER change lotId or lotNumber - only update status and color
            const existingProps = f.getProperties();
            
            // Get existing text style FIRST - preserve it EXACTLY as it is
            const currentStyle = f.getStyle();
            const existingTextStyle = currentStyle ? currentStyle.getText() : null;
            let existingText = existingTextStyle ? existingTextStyle.getText() : '';
            
            // If no existing text, try to extract lot number from feature properties
            // NEVER use lotId as display text - only use lotNumber
            if (!existingText || existingText.trim() === '') {
                const featureLotNumber = existingProps.lotNumber || existingProps.LotNumber || '';
                if (featureLotNumber) {
                    existingText = `Lot ${featureLotNumber}`;
                } else if (lot.lotNumber) {
                    // Use lot number from database if feature doesn't have it
                    existingText = `Lot ${lot.lotNumber}`;
                } else {
                    // If no lot number at all, show empty (don't use lotId!)
                    existingText = '';
                }
            } else {
                // Extract lot number from existing text (e.g., "Lot 44" -> "44")
                // This ensures we preserve the original lot number display
                const match = existingText.match(/Lot\s+(\d+)/i);
                if (match && match[1]) {
                    const extractedLotNumber = match[1];
                    // Safety check: ensure we're not using lotId as lotNumber
                    if (String(extractedLotNumber) !== String(lotId) && String(extractedLotNumber) !== String(existingProps.lotId)) {
                        // Good - we have a valid lot number
                        existingText = `Lot ${extractedLotNumber}`;
                    } else {
                        // Bad - text contains lotId, try to use lotNumber from props or DB
                        const featureLotNumber = existingProps.lotNumber || lot.lotNumber || '';
                        if (featureLotNumber) {
                            existingText = `Lot ${featureLotNumber}`;
                        } else {
                            existingText = ''; // Don't show lotId
                        }
                    }
                }
            }
            
            // Preserve existing lotId - DO NOT CHANGE IT
            const preservedLotId = existingProps.lotId || existingProps.id || existingProps.LotID || lotId;
            
            // Set properties - CRITICAL: Set status property FIRST so layer style function (if it runs) uses correct status
            f.setProperties({
                ...existingProps, // Keep ALL existing properties (lotId, lotNumber, etc.)
                status: status, // Set status property - this is what style_geo_2 checks
                'Lot Status': status,
                Status: status, // Also set Status (capitalized) for popup
                userId: lot.userId || '', // Only update userId
                ownerName: ownerName, // Only update ownerName - CRITICAL for popup display
                lotNumber: existingProps.lotNumber || lot.lotNumber || '', // Preserve lotNumber
                // DO NOT touch lotId - it stays as it is
            });

            // Always use standard status colors - Reserved should be YELLOW
            // Use EXACT same colors as client-side
            let color = colors[status] || 'rgba(180,180,180,0.6)';
            
            // Debug logging for color application
            if (status === "Reserved" || status === "Occupied") {
                console.log(`🎨 Applying color to lot ${lot.lotId}: status="${status}", color="${color}", lot.status="${lot.status}"`);
            }
            
            // Apply style directly to feature - same as client-side
            const newStyle = new ol.style.Style({
                stroke: new ol.style.Stroke({ color: '#333', width: 2 }),
                fill: new ol.style.Fill({ color: color }), // This makes it YELLOW for Reserved
                text: new ol.style.Text({
                    text: existingText || (lot.lotNumber ? `Lot ${lot.lotNumber}` : ''), // Use lot number
                    font: '12px Calibri,sans-serif',
                    fill: new ol.style.Fill({ color: '#000' }),
                    stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                }),
            });
            
            // CRITICAL: Set style directly on feature to override layer style function
            f.setStyle(newStyle);
            
            // Force feature change
            f.changed();
        });

        // IMPORTANT: Disable layer style function to prevent it from overriding manual styles
        // This ensures our manual color assignments (yellow for Reserved) are not overridden
        // EXACT same approach as client-side
        if (typeof lyr_geo_2 !== 'undefined') {
            // Double-check: ensure any features without styles get a default Available style
            src.getFeatures().forEach(f => {
                if (!f.getStyle()) {
                    const existingProps = f.getProperties();
                    const existingLotNumber = existingProps.lotNumber || existingProps.LotNumber || '';
                    const displayText = existingLotNumber ? `Lot ${existingLotNumber}` : '';
                    
                    f.setStyle(
                        new ol.style.Style({
                            stroke: new ol.style.Stroke({ color: '#333', width: 2 }),
                            fill: new ol.style.Fill({ color: colors["Available"] || 'rgba(0,255,0,0.7)' }),
                            text: new ol.style.Text({
                                text: displayText,
                                font: '12px Calibri,sans-serif',
                                fill: new ol.style.Fill({ color: '#000' }),
                                stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                            }),
                        })
                    );
                }
            });
            
            // CRITICAL: Disable layer-level style function - same as client-side
            // This prevents style_geo_2 from overriding our manual styles
            lyr_geo_2.setStyle(null);
            lyr_geo_2.changed(); // Force layer to refresh
            
            // Force map refresh to ensure colors are visible
            refreshMap();
            
            // Additional refresh after delay to ensure colors stick
            setTimeout(() => {
                refreshMap();
                // Double-check layer style is still disabled
                if (typeof lyr_geo_2 !== 'undefined') {
                    lyr_geo_2.setStyle(null);
                }
            }, 200);
        }

        // Ensure lot list is refreshed
        refreshLotList();
    }



    async function loadLots() {
        try {
            // Add cache-busting parameter to ensure fresh data
            const cacheBuster = '?t=' + Date.now();
            const res = await fetch(endpoints.get + cacheBuster, {
                credentials: 'include' // Include cookies for session
            });
            
            // Check if HTTP response is OK
            if (!res.ok) {
                const errorText = await res.text();
                let errorMessage = `HTTP ${res.status}: ${res.statusText}`;
                try {
                    const errorData = JSON.parse(errorText);
                    errorMessage = errorData.message || errorMessage;
                } catch (e) {
                    // If not JSON, use the text as is
                    if (errorText) errorMessage = errorText;
                }
                
                if (res.status === 401) {
                    errorMessage = 'Session expired. Please log in again.';
                    // Optionally redirect to login
                    setTimeout(() => {
                        window.location.href = '../../auth/login/login.php';
                    }, 2000);
                }
                
                throw new Error(errorMessage);
            }
            
            const text = await res.text();
            console.log('[get_lots.php raw response]', text);
            
            // Check if response is empty
            if (!text || text.trim() === '') {
                throw new Error('Empty response from server');
            }
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (parseErr) {
                console.error('JSON parse error:', parseErr);
                console.error('Response text:', text);
                throw new Error('Invalid JSON response from server. Check console for details.');
            }
            
            if (!data.success) {
                throw new Error(data.message || 'API returned success=false');
            }
            
            if (!Array.isArray(data.data)) {
                console.warn('Data is not an array:', data.data);
                data.data = [];
            }
            
            await updateMap(data.data);
        } catch (err) {
            console.error('Load error:', err);
            const errorMessage = err.message || 'Failed to load lot data.';
            alert(`Failed to load lot data.\n\nError: ${errorMessage}\n\nPlease check:\n1. Database connection\n2. Session/login status\n3. Browser console for details`);
        }
    }
    /* ---------------------- MARKER OVERLAY ---------------------- */
    function createMarkerOverlay() {
        if (!window.map) {
            console.warn('Map not available for marker overlay');
            return;
        }

        // Check if map has addLayer method (OpenLayers map object)
        if (typeof window.map.addLayer !== 'function') {
            console.warn('Map object does not have addLayer method. Map may not be initialized yet.');
            return;
        }

        // Only create if it doesn't exist
        if (markerSource && markerLayer) {
            return;
        }

        markerSource = new ol.source.Vector();
        markerLayer = new ol.layer.Vector({
            source: markerSource,
            zIndex: 5000, // Much higher z-index to appear in front of popup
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
                        text: `Lot ${lotNumber}\nI'm here`,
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

        try {
            window.map.addLayer(markerLayer);
            console.log('Marker overlay created and added to map');
        } catch (err) {
            console.error('Error adding marker layer to map:', err);
        }
    }

    // Store current selected lot ID for Edit button
    let currentSelectedLotId = null;
    let editButtonOverlay = null;

    function addMarkerToMap(lotId, skipCentering = false) {
        // Ensure marker overlay is created first
        if (!markerSource || !markerLayer) {
            createMarkerOverlay();
        }
        
        if (!markerSource || !window.map) {
            console.error('Marker source or map not available');
            return;
        }

        markerSource.clear();

        let lot = lots.find(l => String(l.lotId) === String(lotId));
        if (!lot) {
            console.warn('⚠️ Lot not found in lots array:', lotId);
            // Try to find lot by other means - maybe it's a new lot not yet in the array
            // But we still need to find the feature on the map
            // Create a minimal lot object for display purposes
            lot = {
                lotId: lotId,
                status: 'Available' // Default to Available if not found
            };
        }

        // Try to find the feature in the map layers
        let feature = null;
        let center = null;
        
        // First, try to find in jsonSource_geo_2 (main lot layer) by lotId
        if (window.jsonSource_geo_2) {
            feature = window.jsonSource_geo_2.getFeatures().find(f => {
                const id = f.get("lotId") || f.get("LotID") || f.get("id") || f.get("LOT_ID");
                return String(id) === String(lotId);
            });
        }
        
        // If not found by lotId, try to find by area, block, and lotNumber if lot data is available
        if (!feature && lot && window.jsonSource_geo_2) {
            feature = window.jsonSource_geo_2.getFeatures().find(f => {
                const fArea = f.get("area") || f.get("Area");
                const fBlock = f.get("block") || f.get("Block");
                const fLotNumber = f.get("lotNumber") || f.get("LotNumber");
                
                return String(fArea) === String(lot.area) &&
                       String(fBlock) === String(lot.block) &&
                       String(fLotNumber) === String(lot.lotNumber);
            });
            if (feature) {
                console.log(`✅ Found feature by area/block/lotNumber for lotId ${lotId}`);
            }
        }
        
        // If still not found, try other vector layers
        if (!feature) {
            const allVectorLayers = window.map.getLayers().getArray().filter(layer => 
                layer instanceof ol.layer.Vector
            );
            
            for (const layer of allVectorLayers) {
                const src = layer.getSource();
                if (!src) continue;
                
                // Try by lotId first
                feature = src.getFeatures().find(f => {
                    const id = f.get("lotId") || f.get("LotID") || f.get("id") || f.get("LOT_ID");
                    return String(id) === String(lotId);
                });
                
                if (feature) break;
                
                // Try by area/block/lotNumber if lot data is available
                if (lot) {
                    feature = src.getFeatures().find(f => {
                        const fArea = f.get("area") || f.get("Area");
                        const fBlock = f.get("block") || f.get("Block");
                        const fLotNumber = f.get("lotNumber") || f.get("LotNumber");
                        
                        return String(fArea) === String(lot.area) &&
                               String(fBlock) === String(lot.block) &&
                               String(fLotNumber) === String(lot.lotNumber);
                    });
                    if (feature) {
                        console.log(`✅ Found feature by area/block/lotNumber in other layer for lotId ${lotId}`);
                        break;
                    }
                }
            }
        }

        // If still no feature found, log warning but try to proceed if we have lot data with coordinates
        if (!feature) {
            console.warn(`⚠️ Feature not found on map for lotId: ${lotId}`);
            if (lot && lot.geo) {
                try {
                    // Try to parse geo JSON and create a point from it
                    const geoData = typeof lot.geo === 'string' ? JSON.parse(lot.geo) : lot.geo;
                    if (geoData && geoData.coordinates) {
                        // Get center from coordinates
                        const coords = geoData.coordinates;
                        let centerCoords = null;
                        
                        if (geoData.type === 'Polygon' && coords[0] && coords[0].length > 0) {
                            // Calculate center of polygon
                            const points = coords[0];
                            let sumX = 0, sumY = 0;
                            points.forEach(coord => {
                                sumX += coord[0];
                                sumY += coord[1];
                            });
                            centerCoords = [sumX / points.length, sumY / points.length];
                        } else if (geoData.type === 'MultiPolygon' && coords[0] && coords[0][0] && coords[0][0].length > 0) {
                            // Calculate center of first polygon in MultiPolygon
                            const points = coords[0][0];
                            let sumX = 0, sumY = 0;
                            points.forEach(coord => {
                                sumX += coord[0];
                                sumY += coord[1];
                            });
                            centerCoords = [sumX / points.length, sumY / points.length];
                        }
                        
                        if (centerCoords) {
                            // Convert to map projection if needed
                            center = ol.proj.fromLonLat(centerCoords);
                            console.log(`✅ Using lot coordinates from database for lotId ${lotId}`);
                            
                            // Create a temporary feature for marker
                            const markerFeature = new ol.Feature({
                                geometry: new ol.geom.Point(center),
                                lotId: lotId
                            });
                            
                            markerSource.addFeature(markerFeature);
                            if (markerLayer) {
                                markerLayer.changed();
                            }
                            
                            currentSelectedLotId = lotId;
                            showEditButtonOverlay(center, lot.status);
                            
                            // Show popup with lot details
                            if (lot) {
                                // Create a simple popup HTML
                                const popupHtml = `
                                    <table>
                                        <tr><th>lotId</th><td>${lot.lotId || ''}</td></tr>
                                        <tr><th>area</th><td>${lot.area || ''}</td></tr>
                                        <tr><th>block</th><td>${lot.block || ''}</td></tr>
                                        <tr><th>lotNumber</th><td>${lot.lotNumber || ''}</td></tr>
                                        <tr><th>type</th><td>${lot.type || ''}</td></tr>
                                        <tr><th>status</th><td>${normalizeStatus(lot.status || 'Available', lot)}</td></tr>
                                    </table>
                                `;
                                
                                const popupContentElement = document.getElementById('popup-content');
                                if (popupContentElement) {
                                    popupContentElement.innerHTML = popupHtml;
                                }
                                
                                if (window.overlayPopup) {
                                    window.overlayPopup.setPosition(center);
                                    const popupContainer = document.getElementById('popup');
                                    if (popupContainer) {
                                        popupContainer.style.display = 'block';
                                    }
                                }
                            }
                            
                            return; // Exit early since we handled it
                        }
                    }
                } catch (err) {
                    console.error('Error parsing lot geo data:', err);
                }
            }
            
            // If we still don't have a feature or center, return
            if (!feature && !center) {
                console.error('❌ Cannot display lot - no feature found and no coordinates available');
                return;
            }
        }

        const geometry = feature.getGeometry();
        if (!geometry) {
            console.warn('Feature has no geometry');
            return;
        }

        const extent = geometry.getExtent();
        center = ol.extent.getCenter(extent);

        const markerFeature = new ol.Feature({
            geometry: new ol.geom.Point(center),
            lotId: lotId
        });

        markerSource.addFeature(markerFeature);
        
        // Force layer to refresh
        if (markerLayer) {
            markerLayer.changed();
        }
        
        // Store current selected lot ID
        currentSelectedLotId = lotId;
        
        // Show Edit button overlay next to the pin
        // Pass lot status so Buy button can be conditionally shown (only for Available)
        // Always show Edit button, even if lot is not in array
        const lotStatus = lot ? lot.status : 'Available';
        console.log(`📍 Showing edit button for lotId ${lotId}, status: ${lotStatus}, center:`, center);
        showEditButtonOverlay(center, lotStatus);
        
        // Center map to the clicked lot with animation (only if not skipped)
        if (!skipCentering) {
            const padding = [100, 100, 150, 100]; // top, right, bottom, left padding
            const view = window.map.getView();
            
            // Fit the extent with padding to ensure lot is clearly visible
            view.fit(extent, {
                padding: padding,
                duration: 500,
                maxZoom: 20, // Maximum zoom level
                minZoom: Math.max(view.getZoom(), 18) // Minimum zoom level
            });
            
            // After animation completes, ensure Edit button is visible in front and show popup
            setTimeout(() => {
                if (editButtonOverlay) {
                    editButtonOverlay.setPosition(center);
                    // Update button visibility based on status
                    showEditButtonOverlay(center, lot.status);
                }
                // Force marker layer refresh after animation
                if (markerLayer) {
                    markerLayer.changed();
                }
                // Show popup with lot details
                if (feature && lot) {
                    showLotDetailsPopup(feature, lot, geometry);
                }
            }, 600); // Wait for fit animation to complete
        } else {
            // If centering is skipped, just update edit button position and show popup
            setTimeout(() => {
                if (editButtonOverlay) {
                    editButtonOverlay.setPosition(center);
                    // Update button visibility based on status
                    showEditButtonOverlay(center, lot.status);
                }
                if (markerLayer) {
                    markerLayer.changed();
                }
                // Show popup with lot details even when centering is skipped
                if (feature && lot) {
                    showLotDetailsPopup(feature, lot, geometry);
                }
            }, 100);
        }
    }

    function showEditButtonOverlay(coordinate, lotStatus = null) {
        if (!window.map) {
            console.error('❌ Map not available in showEditButtonOverlay');
            return;
        }
        
        console.log(`🔘 showEditButtonOverlay called with status: ${lotStatus}, coordinate:`, coordinate);
        
        // Get the overlay element first
        const editButtonElement = document.getElementById('editButtonOverlay');
        if (!editButtonElement) {
            console.error('❌ Edit button overlay element not found in DOM!');
            // Try to create it if it doesn't exist
            const mapContainer = document.getElementById('map');
            if (mapContainer) {
                const newOverlay = document.createElement('div');
                newOverlay.id = 'editButtonOverlay';
                newOverlay.className = 'edit-button-overlay';
                newOverlay.style.display = 'none';
                newOverlay.innerHTML = `
                    <button id="editLotBtn" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit me-1"></i>Edit
                    </button>
                    <button id="buyLotBtn" class="btn btn-success btn-sm">
                        <i class="fas fa-shopping-cart me-1"></i>Buy
                    </button>
                `;
                mapContainer.appendChild(newOverlay);
                console.log('✅ Created edit button overlay element');
            } else {
                return;
            }
        }
        
        // Create overlay if it doesn't exist
        if (!editButtonOverlay) {
            console.log('🔧 Creating editButtonOverlay...');
            editButtonOverlay = new ol.Overlay({
                element: editButtonElement,
                positioning: 'bottom-left',
                stopEvent: false,
                offset: [50, -10] // Position to the right of the pin (more offset to avoid covering)
            });
            window.map.addOverlay(editButtonOverlay);
            console.log('✅ editButtonOverlay created and added to map');
        }
        
        // ALWAYS show the overlay container for all statuses
        editButtonElement.style.display = 'block';
        editButtonElement.style.visibility = 'visible';
        editButtonElement.style.opacity = '1';
        editButtonElement.style.zIndex = '10000';
        
        // Set position
        if (coordinate && coordinate.length === 2 && !isNaN(coordinate[0]) && !isNaN(coordinate[1])) {
            editButtonOverlay.setPosition(coordinate);
            console.log(`📍 Edit button overlay positioned at:`, coordinate);
        } else {
            console.warn('⚠️ Invalid coordinate provided:', coordinate);
        }
        
        // Show/hide Buy button based on status
        // Buy button only shows for Available lots
        const buyLotBtn = document.getElementById('buyLotBtn');
        if (buyLotBtn) {
            // Get lot object if available to check for userId/owner
            const lotObj = lot || (lotId ? lots.find(l => String(l.lotId) === String(lotId)) : null);
            const normalizedStatus = lotStatus ? normalizeStatus(lotStatus, lotObj) : null;
            console.log(`🔘 Normalized status: ${normalizedStatus}`);
            if (normalizedStatus === 'Available') {
                buyLotBtn.style.display = 'block';
                buyLotBtn.style.visibility = 'visible';
                buyLotBtn.style.opacity = '1';
                console.log('✅ Buy button shown (Available)');
            } else {
                buyLotBtn.style.display = 'none';
                console.log('❌ Buy button hidden (not Available)');
            }
        } else {
            console.warn('⚠️ Buy button element not found');
        }
        
        // Edit button ALWAYS visible for ALL statuses (Available, Reserved, Occupied)
        const editLotBtn = document.getElementById('editLotBtn');
        if (editLotBtn) {
            editLotBtn.style.display = 'block';
            editLotBtn.style.visibility = 'visible';
            editLotBtn.style.opacity = '1';
            editLotBtn.style.zIndex = '10001';
            console.log(`✅ Edit button shown for status: ${lotStatus || 'unknown'}`);
        } else {
            console.error('❌ Edit button element not found!');
        }
        
        // Force a re-render to ensure visibility
        setTimeout(() => {
            if (editButtonOverlay && coordinate && coordinate.length === 2) {
                editButtonOverlay.setPosition(coordinate);
            }
            refreshMap();
        }, 50);
    }

    function hideEditButtonOverlay() {
        const editButtonElement = document.getElementById('editButtonOverlay');
        if (editButtonElement) {
            editButtonElement.style.display = 'none';
        }
        if (editButtonOverlay) {
            editButtonOverlay.setPosition(undefined);
        }
    }

    // 🖱️ Allow admin to click any polygon (even gray ones) to edit
    // Wait for map to be fully initialized
    function waitForMap(callback, maxRetries = 100, interval = 300) {
        let tries = 0;
        const check = () => {
            // Check if window.map exists and has all required OpenLayers map methods
            const isMapReady = window.map && 
                typeof window.map.on === 'function' && 
                typeof window.map.addLayer === 'function' &&
                typeof window.map.forEachFeatureAtPixel === 'function' &&
                typeof window.map.getView === 'function';
            
            if (isMapReady) {
                console.log('✅ Map is ready, initializing event listeners');
                callback();
            } else if (++tries >= maxRetries) {
                console.warn('⚠️ Map not initialized after maximum retries');
                console.warn('⚠️ Map object:', window.map);
                console.warn('⚠️ Map type:', typeof window.map);
                if (window.map) {
                    console.warn('⚠️ Available methods:', Object.getOwnPropertyNames(window.map).filter(m => typeof window.map[m] === 'function').slice(0, 15));
                }
            } else {
                setTimeout(check, interval);
            }
        };
        check();
    }

    waitForMap(() => {
        // Create marker overlay
        createMarkerOverlay();

        window.map.on('singleclick', (evt) => {
            const feature = window.map.forEachFeatureAtPixel(evt.pixel, (f) => f);
            
            if (!feature) {
                if (markerSource) markerSource.clear();
                hideEditButtonOverlay();
                // Hide popup when clicking empty space
                if (window.overlayPopup) {
                    const popupContainer = document.getElementById('popup');
                    if (popupContainer) {
                        popupContainer.style.display = 'none';
                    }
                }
                return;
            }

            // Try multiple ways to get lotId from feature
            let lotId = feature.get('lotId') || 
                       feature.get('LotID') || 
                       feature.get('id') || 
                       feature.get('LOT_ID');
            
            // If still no lotId, try to find lot by area/block/lotNumber
            if (!lotId) {
                const fArea = feature.get('area') || feature.get('Area');
                const fBlock = feature.get('block') || feature.get('Block');
                const fLotNumber = feature.get('lotNumber') || feature.get('LotNumber');
                
                if (fArea && fBlock && fLotNumber) {
                    const matchingLot = lots.find(l => 
                        String(l.area) === String(fArea) &&
                        String(l.block) === String(fBlock) &&
                        String(l.lotNumber) === String(fLotNumber)
                    );
                    if (matchingLot) {
                        lotId = matchingLot.lotId;
                        console.log(`✅ Found lotId ${lotId} by area/block/lotNumber: ${fArea}/${fBlock}/${fLotNumber}`);
                    }
                }
            }
            
            if (!lotId) {
                console.warn('⚠️ No lotId found for clicked feature. Feature properties:', feature.getProperties());
                return;
            }

            console.log(`🖱️ Clicked lot with lotId: ${lotId}`);

            // Don't hide popup - let it show but position it so it doesn't cover pin/edit button
            // The popup will be positioned at bottom with higher offset

            // Center map to the clicked lot and add marker with Edit button
            // Always center when clicking (skipCentering = false)
            addMarkerToMap(lotId, false);
        });

        // Handle Edit button click - opens the modal
        const editLotBtn = document.getElementById('editLotBtn');
        if (editLotBtn) {
            // Remove any existing event listeners by cloning the element
            const newEditLotBtn = editLotBtn.cloneNode(true);
            editLotBtn.parentNode.replaceChild(newEditLotBtn, editLotBtn);
            
            newEditLotBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                console.log('🔘 Edit button clicked!');
                console.log('📍 currentSelectedLotId:', currentSelectedLotId);
                console.log('📊 lots array length:', lots.length);
                
                if (!currentSelectedLotId) {
                    console.error('❌ No currentSelectedLotId set!');
                    alert('⚠️ Please select a lot first by clicking on it on the map.');
                    return;
                }
                
                // Find the lot data
                let lot = lots.find(l => String(l.lotId) === String(currentSelectedLotId));
                
                // If lot not found in array, create a minimal lot object
                if (!lot) {
                    console.warn('⚠️ Lot not found in lots array, creating minimal lot object');
                    lot = {
                        lotId: currentSelectedLotId,
                        status: 'Available',
                        userId: '',
                        block: '',
                        area: '',
                        rowNumber: '',
                        lotNumber: '',
                        type: '',
                        depth: ''
                    };
                }
                
                // Use normalized status for edit modal dropdown (only 3 statuses: Available, Reserved, Occupied)
                const normalizedStatus = normalizeStatus(lot.status || 'Available', lot);
                const userId = lot.userId || '';
                
                console.log('📝 Opening edit modal for lot:', lot);
                console.log('📝 Raw status:', lot.status, '→ Normalized:', normalizedStatus);
                
                // 🧩 Fill the edit form with info
                const form = document.getElementById("editLotForm");
                if (!form) {
                    console.error('❌ Edit form not found!');
                    return;
                }

                const editLotIdInput = document.getElementById("editLotId");
                const editUserIdInput = document.getElementById("editUserId");
                const editStatusSelect = document.getElementById("editStatus");
                
                if (!editLotIdInput || !editUserIdInput || !editStatusSelect) {
                    console.error('❌ Edit form inputs not found!');
                    return;
                }

                editLotIdInput.value = currentSelectedLotId || "";
                editUserIdInput.value = userId || "";
                // Use normalized status in dropdown (Available, Reserved, or Occupied)
                editStatusSelect.value = normalizedStatus;

                // Fill other fields if available
                const editBlockInput = document.getElementById("editBlock");
                const editAreaInput = document.getElementById("editArea");
                const editRowNumberInput = document.getElementById("editRowNumber");
                const editLotNumberInput = document.getElementById("editLotNumber");
                const editLotTypeSelect = document.getElementById("editLotType");
                const editDepthSelect = document.getElementById("editDepth");
                
                if (editBlockInput) editBlockInput.value = lot.block || "";
                if (editAreaInput) editAreaInput.value = lot.area || "";
                if (editRowNumberInput) editRowNumberInput.value = lot.rowNumber || "";
                if (editLotNumberInput) editLotNumberInput.value = lot.lotNumber || "";
                
                // Set lot type if available
                if (editLotTypeSelect && lot.lotTypeId) {
                    editLotTypeSelect.value = lot.lotTypeId;
                } else if (editLotTypeSelect && normalizedStatus === 'Available') {
                    editLotTypeSelect.selectedIndex = 0;
                }
                
                // Set depth if available
                if (editDepthSelect && lot.buryDepth) {
                    editDepthSelect.value = lot.buryDepth;
                } else if (editDepthSelect && normalizedStatus === 'Available') {
                    editDepthSelect.selectedIndex = 0;
                }

                // Optionally clear other inputs for Available lots
                if (normalizedStatus === 'Available') {
                    if (editBlockInput) editBlockInput.value = "";
                    if (editAreaInput) editAreaInput.value = "";
                    if (editRowNumberInput) editRowNumberInput.value = "";
                    if (editLotNumberInput) editLotNumberInput.value = "";
                    if (editLotTypeSelect) editLotTypeSelect.selectedIndex = 0;
                    if (editDepthSelect) editDepthSelect.selectedIndex = 0;
                }

                // 🧭 Reload lot types when modal opens to ensure latest values
                if (typeof window.loadLotTypes === 'function') {
                    window.loadLotTypes().then(() => {
                    // After lot types are loaded, set the lot type value again
                    if (editLotTypeSelect && lot.lotTypeId) {
                        editLotTypeSelect.value = lot.lotTypeId;
                    }
                    
                    // Show the modal
                    const editLotModal = document.getElementById("editLotModal");
                    if (editLotModal) {
                        editLotModal.style.display = "flex";
                        console.log('✅ Edit modal opened');
                    } else {
                        console.error('❌ Edit modal element not found!');
                    }
                    }).catch(err => {
                        console.error('Error loading lot types for edit modal:', err);
                        // Still show modal even if lot types fail to load
                        const editLotModal = document.getElementById("editLotModal");
                        if (editLotModal) {
                            editLotModal.style.display = "flex";
                        }
                    });
                } else {
                    // If loadLotTypes is not available, just show modal
                    const editLotModal = document.getElementById("editLotModal");
                    if (editLotModal) {
                        editLotModal.style.display = "flex";
                        console.log('✅ Edit modal opened');
                    }
                }
            });
            console.log('✅ Edit button event listener attached');
        } else {
            console.error('❌ Edit button element not found in DOM!');
        }

        // Handle Buy button click - opens walk-in reservation form
        const buyLotBtn = document.getElementById('buyLotBtn');
        if (buyLotBtn) {
            buyLotBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                
                if (!currentSelectedLotId) return;
                
                // Find the lot data
                const lot = lots.find(l => String(l.lotId) === String(currentSelectedLotId));
                if (!lot) return;
                
                // Get lot details for walk-in reservation form
                const lotId = currentSelectedLotId;
                const block = lot.block || '';
                const area = lot.area || '';
                const rowNumber = lot.rowNumber || '';
                const lotNumber = lot.lotNumber || '';
                const lotTypeId = lot.lotTypeId || lot.typeId || lot.type || '';
                const buryDepth = lot.buryDepth || lot.depth || '';
                
                // Open walk-in reservation form with pre-filled lot details
                // Use the existing openWalkInModalWithLot pattern but with direct lot object
                openWalkInReservationFormWithLot(lotId, block, area, rowNumber, lotNumber, lotTypeId, buryDepth);
            });
        }
    });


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
                hideEditButtonOverlay(); // Hide edit button when modal closes
                await loadLots(); // Reload list and recolor polygons
            } else {
                alert("Update failed: " + (result.message || "Unknown error"));
            }
        } catch (err) {
            console.error("Error updating lot:", err);
            alert("Failed to update lot.");
        }
    }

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
        if (!elements.lotList) {
            console.warn('Lot list element not found');
            return;
        }
        
        const start = (currentPage - 1) * lotsPerPage;
        const pageLots = filteredLots.slice(start, start + lotsPerPage);
        elements.lotList.innerHTML = "";

        if (pageLots.length === 0) {
            elements.lotList.innerHTML = '<div class="text-center text-muted p-3">No lots found</div>';
            updatePagination();
            return;
        }

        pageLots.forEach((lot) => {
            const item = document.createElement("div");
            item.className = "lot-item";
            Object.entries(lot).forEach(([k, v]) => (item.dataset[k] = v || ""));
            const statusLabel = normalizeStatus(lot.status, lot);

            // Get buyer/owner name
            const buyerName =
                lot.ownerName || lot.clientName || lot.userFullName || "";

            // Determine status badge color and text
            let statusBadgeClass = "";
            let statusIcon = "";
            if (statusLabel === "Available") {
                statusBadgeClass = "badge bg-success";
                statusIcon = '<i class="fas fa-circle text-success me-1"></i>';
            } else if (statusLabel === "Reserved") {
                statusBadgeClass = "badge bg-warning text-dark";
                statusIcon = '<i class="fas fa-circle text-warning me-1"></i>';
            } else if (statusLabel === "Occupied") {
                statusBadgeClass = "badge bg-danger";
                statusIcon = '<i class="fas fa-circle text-danger me-1"></i>';
            }

            // Show deceased name if available (for occupied lots)
            const deceasedName = lot.deceasedName || "";
            const deceasedText = deceasedName && statusLabel === "Occupied"
                ? `<small class="text-muted d-block mt-1"><i class="fas fa-cross me-1"></i>Deceased: ${deceasedName}</small>`
                : "";

            // Show walk-in button only for Available lots
            const isAvailable = statusLabel === "Available";
            const walkInButton = isAvailable ? `
                <button class="btn-icon btn-walkin" title="Walk-in Reservation" style="color: #ffc107;">
                    <i class="fas fa-hand-holding-usd"></i>
                </button>
            ` : '';

            // Format lot details
            const lotDetails = `Block ${lot.block}, Area ${lot.area}${lot.rowNumber ? `, Row ${lot.rowNumber}` : ''}, Lot ${lot.lotNumber}`;

            item.innerHTML = `
    <div class="lot-item-content" style="flex: 1; display: grid; grid-template-columns: 2fr 1fr 1.5fr auto; gap: 1rem; align-items: center;">
        <div class="lot-details">
            <strong>Lot ID: ${lot.lotId}</strong><br>
            <span class="text-muted">${lotDetails}</span>
            ${deceasedText}
        </div>
        <div class="lot-status">
            <span class="${statusBadgeClass}">${statusIcon}${statusLabel}</span>
        </div>
        <div class="lot-buyer">
            ${buyerName && (statusLabel === "Reserved" || statusLabel === "Occupied")
                ? `<strong>${buyerName}</strong>`
                : '<span class="text-muted">-</span>'
            }
        </div>
        <div class="lot-item-actions" style="display: flex; gap: 0.5rem;">
            ${walkInButton}
            <button class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
            ${CURRENT_ROLE === "Admin"
                    ? `<button class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash-alt"></i></button>`
                    : ""
                }
        </div>
    </div>`;


            elements.lotList.appendChild(item);
        });

        attachLotActions();
        updatePagination();
    }

    function refreshLotList() {
        const term = elements.lotSearch?.value.toLowerCase() || "";

        filteredLots = lots.filter((l) => {
            // normalizeStatus ALWAYS returns one of: "Available", "Reserved", or "Occupied"
            const status = normalizeStatus(l.status, l);

            const owner =
                `${l.ownerName || ""} ${l.clientName || ""} ${l.userFullName || ""}`;
            
            // Include deceased name in search
            const deceasedName = l.deceasedName || "";

            const haystack = `${l.lotId} ${l.userId} ${owner} ${l.block} ${l.area} ${l.rowNumber} ${l.lotNumber} ${l.status} ${status} ${deceasedName}`;

            return haystack.toLowerCase().includes(term);
        });

        // Sort lots: Available first, then Reserved, then Occupied
        filteredLots = sortLotsByStatus(filteredLots);

        currentPage = 1;
        renderLotList();

        // 🔍 Kung may search term at iisang lot lang ang match → zoom sa lot na 'yon
        if (term && filteredLots.length === 1) {
            const onlyLot = filteredLots[0];
            if (onlyLot.lotId) {
                focusOnLotById(onlyLot.lotId);
            }
        }
    }

    /* ---------------------- TOGGLE SHOW AVAILABLE ---------------------- */
    let showAvailableOnly = false;

    elements.toggleAvailable?.addEventListener("click", () => {
        showAvailableOnly = !showAvailableOnly;

        if (showAvailableOnly) {
            // Filter only available
            filteredLots = lots.filter(
                (l) => String(l.status).trim().toLowerCase() === "available"
            );
            elements.toggleAvailable.textContent = "Show All Lots";
        } else {
            // Show all lots - sort by status (Available first, then Reserved, then Occupied)
            filteredLots = sortLotsByStatus(lots);
            elements.toggleAvailable.textContent = "Show Available Only";
        }

        currentPage = 1;
        renderLotList();
    });

    /* ---------------------- LOT ACTIONS ---------------------- */
    function attachLotActions() {
        // click sa buong row → focus sa mapa
        elements.lotList.querySelectorAll(".lot-item").forEach((item) => {
            item.addEventListener("click", (e) => {
                // kung button ang clinick, huwag mag-zoom
                if (e.target.closest(".btn-icon")) return;

                const lotId = item.dataset.lotId; // tama: lotId (camelCase)
                if (lotId) focusOnLotById(lotId);
            });
        });

        // edit button – huwag mag-trigger ng zoom
        elements.lotList.querySelectorAll(".btn-edit").forEach((b) =>
            b.addEventListener("click", (e) => {
                e.stopPropagation();
                openEditModal(e.target.closest(".lot-item"));
            })
        );

        // delete button – huwag mag-trigger ng zoom
        elements.lotList.querySelectorAll(".btn-delete").forEach((b) =>
            b.addEventListener("click", (e) => {
                e.stopPropagation();
                openDeleteModal(e.target.closest(".lot-item"));
            })
        );

        // Walk-in reservation button - opens modal with pre-filled lot details
        elements.lotList.querySelectorAll(".btn-walkin").forEach((b) =>
            b.addEventListener("click", (e) => {
                e.stopPropagation();
                const lotItem = e.target.closest(".lot-item");
                openWalkInModalWithLot(lotItem);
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
        lotToDelete = { id: item.dataset.lotId }; // gumamit ng lotId
        elements.deleteModal.style.display = "flex";
    }


    elements.confirmDelete.addEventListener("click", async () => {
        if (CURRENT_ROLE !== "Admin") {
            alert("You don’t have permission to delete lots.");
            elements.deleteModal.style.display = "none";
            return;
        }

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

    /* ---------------------- LOAD LOT TYPES ---------------------- */
    // Load lot types from API and populate dropdowns
    // Make it globally accessible
    window.loadLotTypes = async function loadLotTypes() {
        try {
            const response = await fetch('/stJohnCmsApp/cms.api/getLotTypes.php', {
                credentials: 'include'
            });
            
            if (!response.ok) {
                console.error('Failed to load lot types:', response.status);
                return;
            }
            
            const data = await response.json();
            
            if (data.status === 'success' && Array.isArray(data.data)) {
                // Format currency helper
                const formatCurrency = (amount) => {
                    return new Intl.NumberFormat('en-PH', {
                        style: 'currency',
                        currency: 'PHP',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(amount);
                };
                
                // Update walkInType dropdown
                const walkInTypeSelect = document.getElementById('walkInType');
                if (walkInTypeSelect) {
                    walkInTypeSelect.innerHTML = '<option value="">-- Select Type --</option>';
                    data.data.forEach(lotType => {
                        const option = document.createElement('option');
                        option.value = lotType.lotTypeId;
                        // Display format: "Type Name - Price - Monthly Payment/month (Payment Months months)"
                        const paymentMonths = lotType.paymentMonths || 50;
                        option.textContent = `${lotType.typeName} - ${formatCurrency(lotType.price)} - ${formatCurrency(lotType.monthlyPayment)}/month (${paymentMonths} months)`;
                        option.dataset.price = lotType.price;
                        option.dataset.monthly = lotType.monthlyPayment;
                        option.dataset.paymentMonths = paymentMonths; // Include payment months
                        walkInTypeSelect.appendChild(option);
                    });
                }
                
                // Update editLotType dropdown
                const editLotTypeSelect = document.getElementById('editLotType');
                if (editLotTypeSelect) {
                    editLotTypeSelect.innerHTML = '<option value="">-- Select Type --</option>';
                    data.data.forEach(lotType => {
                        const option = document.createElement('option');
                        option.value = lotType.lotTypeId;
                        option.textContent = `${lotType.typeName} - ${formatCurrency(lotType.price)}`;
                        editLotTypeSelect.appendChild(option);
                    });
                }
            }
        } catch (error) {
            console.error('Error loading lot types:', error);
        }
    }
    
    // Load lot types on page load
    window.loadLotTypes();
    
    /* ---------------------- INIT ---------------------- */
    // Ensure layer style is disabled on page load
    setTimeout(() => {
        if (typeof lyr_geo_2 !== 'undefined') {
            console.log('🔧 Disabling layer style function on init...');
            lyr_geo_2.setStyle(null);
            refreshMap();
        }
    }, 500);
    
    // Wrap loadLots to ensure lot list is refreshed after loading
    const originalLoadLots = loadLots;
    loadLots = async function() {
        try {
            await originalLoadLots();
        } catch (err) {
            console.error('Error loading lots:', err);
        }
        // Force refresh of lot list after loading
        setTimeout(() => {
            if (typeof refreshLotList === 'function') {
                refreshLotList();
            }
            // Ensure layer style is still disabled after loading
            if (typeof lyr_geo_2 !== 'undefined') {
                lyr_geo_2.setStyle(null);
                refreshMap();
            }
        }, 300);
    };
    
    loadLots();
});
/* ---------------------- WALK-IN RESERVATION SUBMIT ---------------------- */
document.getElementById("walkInFormStep3")?.addEventListener("submit", async (e) => {
    e.preventDefault();

    // ✅ Simple validation check
    const isValid = [...document.querySelectorAll("#walkInFormStep3 [required]")].every((input) => {
        if (input.type === "file") return input.files.length > 0;
        return input.value.trim() !== "";
    });

    if (!isValid) {
        alert("⚠ Please complete all payment fields before submitting.");
        return;
    }

    // Get account type and user ID
    const accountType = document.querySelector('input[name="clientAccountType"]:checked')?.value || 'existing';
    const existingUserId = document.getElementById("walkInUserId")?.value || '';
    
    // Get new client info if creating new account
    const newClientInfo = accountType === 'new' ? {
        firstName: document.getElementById("walkInFirstName")?.value.trim() || '',
        lastName: document.getElementById("walkInLastName")?.value.trim() || '',
        email: document.getElementById("walkInClientEmail")?.value.trim() || '',
        role: document.getElementById("walkInUserRole")?.value || 'Client',
        status: document.getElementById("walkInAccountStatus")?.value || 'Active',
        password: document.getElementById("walkInInitialPassword")?.value || ''
    } : null;

    const payload = {
        lotId: document.getElementById("walkInLotId").value,
        clientName: document.getElementById("walkInClientName").value.trim(),
        address: document.getElementById("walkInClientAddress").value.trim(),
        contact: document.getElementById("walkInClientContact").value.trim(),
        lotTypeId: document.getElementById("walkInType").value,
        burialDepth: document.getElementById("walkInDepth").value,
        paymentMethod: document.getElementById("walkInPaymentMethod").value,
        amount: parseFloat(document.getElementById("walkInPaymentAmount").value),
        remarks: document.getElementById("walkInRemarks").value.trim(),
        notes: document.getElementById("walkInNotesFinal").value.trim(),
        accountType: accountType,
        existingUserId: existingUserId || null,
        newClientInfo: newClientInfo
    };

    try {
        const res = await fetch("/stJohnCmsApp/cms.api/createWalkInReservation.php", {



            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload),
        });

        const json = await res.json();
        console.log("Walk-in reservation response:", json);

        if (json.status === "success") {
            console.log("✅ Walk-in Reservation created successfully!");
            const reservedLotId = json.lotId || document.getElementById("walkInLotId")?.value;
            const reservationId = json.reservationId;
            const contractNumber = json.contractNumber;
            
            // Show success message
            alert(`Walk-in reservation created successfully!\n\nReservation ID: ${reservationId}\nContract Number: ${contractNumber}\n\nThe lot will now appear as Reserved (Yellow) on the map.`);
            
            document.getElementById("walkInModal").style.display = "none";
            
            // Reset form
            const walkInForm = document.getElementById("walkInFormStep3");
            if (walkInForm) walkInForm.reset();
            
            // Helper function to update specific lot feature (moved outside setTimeout for scope)
            function updateSpecificLotFeature(lotId) {
                const src = window.jsonSource_geo_2;
                if (!src) {
                    console.warn('Vector source not available');
                    return;
                }
                
                const feature = src.getFeatures().find(f => {
                    const id = f.get('lotId') || f.get('id') || f.get('LotID');
                    return String(id) === String(lotId);
                });
                
                if (!feature) {
                    console.warn(`Feature for lot ${lotId} not found on map`);
                    return;
                }
                
                // Find the lot in the updated lots array
                const lot = (window.adminLots || lots).find(l => String(l.lotId) === String(lotId));
                
                if (!lot) {
                    console.warn(`Lot ${lotId} not found in lots array`);
                    return;
                }
                
                // Pass lot object to check for userId/owner
                const status = normalizeStatus(lot.status, lot);
                const color = colors[status] || 'rgba(180,180,180,0.6)';
                const ownerName = lot.ownerName || lot.clientName || lot.userFullName || '';
                
                console.log(`🎨 Updating lot ${lotId} to ${status} (${color === colors.Reserved ? 'YELLOW' : status})`);
                
                // Get existing properties
                const existingProps = feature.getProperties();
                const existingLotNumber = existingProps.lotNumber || existingProps.LotNumber || lot.lotNumber || '';
                const displayText = existingLotNumber ? `Lot ${existingLotNumber}` : '';
                
                // Update feature properties
                feature.setProperties({
                    ...existingProps,
                    status: status,
                    'Lot Status': status,
                    Status: status,
                    userId: lot.userId || '',
                    ownerName: ownerName,
                    lotNumber: existingLotNumber
                });
                
                // Apply new style with correct color
                const newStyle = new ol.style.Style({
                    stroke: new ol.style.Stroke({ color: '#333', width: 2 }),
                    fill: new ol.style.Fill({ color: color }),
                    text: new ol.style.Text({
                        text: displayText,
                        font: '12px Calibri,sans-serif',
                        fill: new ol.style.Fill({ color: '#000' }),
                        stroke: new ol.style.Stroke({ color: '#fff', width: 2 }),
                    }),
                });
                
                feature.setStyle(newStyle);
                feature.changed();
                
                // Force map refresh
                refreshMap();
                if (lyr_geo_2) {
                    lyr_geo_2.changed();
                }
                
                console.log(`✅ Updated lot ${lotId} to ${status} - Color: ${color}`);
            }
            
            // Wait for database to commit, then reload lots and force map refresh
            setTimeout(async () => {
                console.log(`🔄 Reloading lots after walk-in reservation for lotId: ${reservedLotId}`);
                
                // Reload lots with cache-busting - this will trigger updateMap()
                await loadLots();
                
                // Also refresh the lot list to show updated status and owner name
                if (typeof refreshLotList === 'function') {
                    refreshLotList();
                }
                
                // Force immediate map refresh
                refreshMap();
                
                // Force map refresh by triggering change events on all features
                if (window.jsonSource_geo_2) {
                    window.jsonSource_geo_2.getFeatures().forEach(f => {
                        f.changed();
                    });
                    window.jsonSource_geo_2.changed();
                }
                if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                    lyr_geo_2.changed();
                    // Force re-render multiple times to ensure update
                    refreshMap();
                    setTimeout(() => refreshMap(), 100);
                    setTimeout(() => refreshMap(), 300);
                }
                
                // If we know the lot ID, force update that specific feature immediately
                if (reservedLotId) {
                    // First attempt - immediate update after loadLots completes
                    setTimeout(() => {
                        updateSpecificLotFeature(reservedLotId);
                    }, 200);
                    
                    // Second attempt - after longer delay to ensure database is fully committed
                    setTimeout(() => {
                        updateSpecificLotFeature(reservedLotId);
                    }, 1000);
                }
                
                // Second reload attempt after longer delay to ensure database is fully committed
                setTimeout(async () => {
                    console.log(`🔄 Second reload attempt after walk-in reservation for lotId: ${reservedLotId}`);
                    await loadLots();
                    if (typeof refreshLotList === 'function') {
                        refreshLotList();
                    }
                    
                    // Update the specific lot again after second reload
                    if (reservedLotId) {
                        updateSpecificLotFeature(reservedLotId);
                    }
                    
                    // Force map refresh again
                    if (window.jsonSource_geo_2) {
                        window.jsonSource_geo_2.getFeatures().forEach(f => {
                            f.changed();
                        });
                        window.jsonSource_geo_2.changed();
                    }
                    if (typeof lyr_geo_2 !== 'undefined' && lyr_geo_2) {
                        lyr_geo_2.changed();
                        if (window.map) {
                            refreshMap();
                        }
                    }
                }, 2000); // Second reload after 2 more seconds
            }, 1000); // First reload after 1 second
        } else {
            console.error("❌ Error:", json.message);
        }

    } catch (err) {
        console.error("Network error:", err);
        console.error("❌ Network error — please try again.");

    }
});

// 🖼️ Image Preview for Walk-In Payment
const walkInPaymentImage = document.getElementById("walkInPaymentImage");
const paymentPreview = document.getElementById("paymentPreview");
const paymentPreviewImg = document.getElementById("paymentPreviewImg");

walkInPaymentImage?.addEventListener("change", (e) => {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (event) {
            paymentPreviewImg.src = event.target.result;
            paymentPreview.style.display = "block";
        };
        reader.readAsDataURL(file);
    } else {
        paymentPreview.style.display = "none";
    }
});
// Removed - walkInMonthsToPay element no longer exists
// Payment amount is now entered directly with minimum validation
async function loadUsersDropdown() {
    const dropdown = document.getElementById("walkInUserSelect");
    const nameInput = document.getElementById("walkInClientName");
    const contactInput = document.getElementById("walkInClientContact");
    const hiddenId = document.getElementById("walkInUserId");

    if (!dropdown) return;

    // Reset dropdown
    dropdown.innerHTML = `<option value="">-- Search Client by Name --</option>`;

    try {
        const res = await fetch("/stJohnCmsApp/cms.api/get_users.php");

        // Read raw response first
        const text = await res.text();
        console.log("[get_users.php RAW RESPONSE]", text);

        // Convert to JSON (will throw if HTML error appears)
        const data = JSON.parse(text);

        if (!data.success || !Array.isArray(data.data)) {
            console.error("Invalid user data", data);
            return;
        }

        // Populate dropdown - Display name only, store full details in data attributes
        data.data.forEach(u => {
            const opt = document.createElement("option");
            opt.value = u.userId;
            // Display name only instead of email
            opt.textContent = u.fullName || `${u.firstName || ''} ${u.lastName || ''}`.trim();
            // Store all details in data attributes for later use
            opt.dataset.name = u.fullName || `${u.firstName || ''} ${u.lastName || ''}`.trim();
            opt.dataset.email = u.email || "";
            opt.dataset.contact = u.contactNumber || "";
            opt.dataset.firstName = u.firstName || "";
            opt.dataset.lastName = u.lastName || "";
            dropdown.appendChild(opt);
        });

        // Initialize Select2 for searchable dropdown
        if (typeof $ !== 'undefined' && $.fn.select2) {
            // Destroy existing Select2 instance if it exists
            if ($(dropdown).hasClass('select2-hidden-accessible')) {
                $(dropdown).select2('destroy');
            }

            // Initialize Select2 with search functionality
            $(dropdown).select2({
                theme: 'bootstrap-5',
                placeholder: '-- Search Client by Name --',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#walkInModal'),
                minimumInputLength: 0, // Allow searching immediately
                language: {
                    noResults: function() {
                        return "No clients found";
                    },
                    searching: function() {
                        return "Searching...";
                    }
                }
            });

            // Remove existing change handlers to avoid duplicates
            $(dropdown).off('change');

            // Auto-fill fields on selection using Select2 change event
            $(dropdown).on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const selectedValue = $(this).val();

                if (!selectedValue || selectedValue === '') {
                    if (hiddenId) hiddenId.value = "";
                    if (nameInput) nameInput.value = "";
                    if (contactInput) contactInput.value = "";
                    return;
                }

                // Get full details from data attributes
                if (hiddenId) hiddenId.value = selectedValue;
                if (nameInput) nameInput.value = selectedOption.data('name') || "";
                if (contactInput) contactInput.value = selectedOption.data('contact') || "";
            });
        } else {
            // Fallback if Select2 is not loaded - use regular change event
            // Remove existing event listeners to avoid duplicates
            const newDropdown = dropdown.cloneNode(true);
            dropdown.parentNode.replaceChild(newDropdown, dropdown);
            const updatedDropdown = document.getElementById("walkInUserSelect");

            updatedDropdown.addEventListener("change", () => {
                const selected = updatedDropdown.selectedOptions[0];

                if (!selected || !selected.value) {
                    if (hiddenId) hiddenId.value = "";
                    if (nameInput) nameInput.value = "";
                    if (contactInput) contactInput.value = "";
                    return;
                }

                if (hiddenId) hiddenId.value = selected.value;
                if (nameInput) nameInput.value = selected.dataset.name || "";
                if (contactInput) contactInput.value = selected.dataset.contact || "";
            });
        }

    } catch (err) {
        console.error("❌ User load error:", err);
    }
}


// ✅ Make sure this is global
window.jsonSource_geo_2 = jsonSource_geo_2;

/* ============================================================
   OPEN WALK-IN MODAL WITH PRE-FILLED LOT DETAILS
============================================================ */
async function openWalkInModalWithLot(lotItem) {
    if (!lotItem) return;

    // Reload lot types when modal opens to ensure latest values
    if (typeof window.loadLotTypes === 'function') {
        await window.loadLotTypes();
    }

    const lotId = lotItem.dataset.lotId;
    
    // Get lot data from the lots array (more reliable than dataset)
    // Use window.adminLots if lots is not in scope
    const lotsArray = typeof lots !== 'undefined' ? lots : (window.adminLots || []);
    const lot = lotsArray.find(l => String(l.lotId) === String(lotId));
    
    const block = lot?.block || lotItem.dataset.block || "";
    const area = lot?.area || lotItem.dataset.area || "";
    const rowNumber = lot?.rowNumber || lotItem.dataset.rowNumber || "";
    const lotNumber = lot?.lotNumber || lotItem.dataset.lotNumber || "";
    const lotTypeId = lot?.lotTypeId || lotItem.dataset.lotTypeId || "";
    const buryDepth = lot?.buryDepth || lotItem.dataset.buryDepth || "";

    // Get walk-in modal elements
    const walkInModal = document.getElementById("walkInModal");
    const availableLotsDropdown = document.getElementById("availableLotsDropdown");
    const walkInLotId = document.getElementById("walkInLotId");
    const walkInBlock = document.getElementById("walkInBlock");
    const walkInArea = document.getElementById("walkInArea");
    const walkInRow = document.getElementById("walkInRow");
    const walkInLotNum = document.getElementById("walkInLotNum");
    const walkInType = document.getElementById("walkInType");
    const walkInDepth = document.getElementById("walkInDepth");

    if (!walkInModal) {
        console.error("Walk-in modal not found");
        return;
    }

    // Populate lot details
    if (walkInLotId) walkInLotId.value = lotId || "";
    if (walkInBlock) walkInBlock.value = block;
    if (walkInArea) walkInArea.value = area;
    if (walkInRow) walkInRow.value = rowNumber;
    if (walkInLotNum) walkInLotNum.value = lotNumber;
    if (walkInType && lotTypeId) walkInType.value = lotTypeId;
    if (walkInDepth && buryDepth) walkInDepth.value = buryDepth;
    
    // If rowNumber or lotNumber is empty, make fields optional or set default
    if (walkInRow && !rowNumber) {
        walkInRow.removeAttribute('required');
        walkInRow.value = ""; // Allow empty
    } else if (walkInRow && rowNumber) {
        walkInRow.setAttribute('required', 'required');
    }
    
    if (walkInLotNum && !lotNumber) {
        walkInLotNum.removeAttribute('required');
        walkInLotNum.value = ""; // Allow empty
    } else if (walkInLotNum && lotNumber) {
        walkInLotNum.setAttribute('required', 'required');
    }

    // Set dropdown to selected lot if available
    // First, make sure dropdown is populated
    if (availableLotsDropdown) {
        // If dropdown is empty, populate it first
        if (availableLotsDropdown.options.length <= 1) {
            if (typeof populateAvailableLotsDropdown === 'function') {
                populateAvailableLotsDropdown().then(() => {
                    // After populating, select the lot
                    for (let i = 0; i < availableLotsDropdown.options.length; i++) {
                        if (availableLotsDropdown.options[i].value === lotId) {
                            availableLotsDropdown.selectedIndex = i;
                            // Trigger change event to auto-fill other fields
                            availableLotsDropdown.dispatchEvent(new Event('change'));
                            break;
                        }
                    }
                });
            }
        } else {
            // Dropdown already has options, just select the lot
            for (let i = 0; i < availableLotsDropdown.options.length; i++) {
                if (availableLotsDropdown.options[i].value === lotId) {
                    availableLotsDropdown.selectedIndex = i;
                    // Trigger change event to auto-fill other fields
                    availableLotsDropdown.dispatchEvent(new Event('change'));
                    break;
                }
            }
        }
    }

    // Show modal and go to step 1
    walkInModal.style.display = "flex";
    
    // Show step 1 (Lot Details)
    const step1 = document.getElementById("walkInFormStep1");
    const step2 = document.getElementById("walkInFormStep2");
    const step3 = document.getElementById("walkInFormStep3");
    const walkInModalTitle = document.getElementById("walkInModalTitle");

    if (step1) step1.style.display = "block";
    if (step2) step2.style.display = "none";
    if (step3) step3.style.display = "none";
    if (walkInModalTitle) walkInModalTitle.textContent = "Lot Details";

    // Load users dropdown for step 2
    if (typeof loadUsersDropdown === 'function') {
        loadUsersDropdown();
    }
}

/* ============================================================
   OPEN WALK-IN RESERVATION FORM WITH LOT DETAILS (Helper function)
   Takes individual parameters instead of lotItem object
============================================================ */
async function openWalkInReservationFormWithLot(lotId, block, area, rowNumber, lotNumber, lotTypeId, buryDepth) {
    if (!lotId) return;

    // Reload lot types when modal opens to ensure latest values
    if (typeof window.loadLotTypes === 'function') {
        await window.loadLotTypes();
    }

    // Get walk-in modal elements
    const walkInModal = document.getElementById("walkInModal");
    const availableLotsDropdown = document.getElementById("availableLotsDropdown");
    const walkInLotId = document.getElementById("walkInLotId");
    const walkInBlock = document.getElementById("walkInBlock");
    const walkInArea = document.getElementById("walkInArea");
    const walkInRow = document.getElementById("walkInRow");
    const walkInLotNum = document.getElementById("walkInLotNum");
    const walkInType = document.getElementById("walkInType");
    const walkInDepth = document.getElementById("walkInDepth");

    if (!walkInModal) {
        console.error("Walk-in modal not found");
        return;
    }

    // Populate lot details
    if (walkInLotId) walkInLotId.value = lotId || "";
    if (walkInBlock) walkInBlock.value = block || "";
    if (walkInArea) walkInArea.value = area || "";
    if (walkInRow) walkInRow.value = rowNumber || "";
    if (walkInLotNum) walkInLotNum.value = lotNumber || "";
    if (walkInType && lotTypeId) walkInType.value = lotTypeId;
    if (walkInDepth && buryDepth) walkInDepth.value = buryDepth;
    
    // If rowNumber or lotNumber is empty, make fields optional
    if (walkInRow && !rowNumber) {
        walkInRow.removeAttribute('required');
        walkInRow.value = "";
    } else if (walkInRow && rowNumber) {
        walkInRow.setAttribute('required', 'required');
    }
    
    if (walkInLotNum && !lotNumber) {
        walkInLotNum.removeAttribute('required');
        walkInLotNum.value = "";
    } else if (walkInLotNum && lotNumber) {
        walkInLotNum.setAttribute('required', 'required');
    }

    // Set dropdown to selected lot if available
    if (availableLotsDropdown) {
        // If dropdown is empty, populate it first
        if (availableLotsDropdown.options.length <= 1) {
            if (typeof populateAvailableLotsDropdown === 'function') {
                populateAvailableLotsDropdown().then(() => {
                    // After populating, select the lot
                    for (let i = 0; i < availableLotsDropdown.options.length; i++) {
                        if (availableLotsDropdown.options[i].value === String(lotId)) {
                            availableLotsDropdown.selectedIndex = i;
                            // Trigger change event to auto-fill other fields
                            availableLotsDropdown.dispatchEvent(new Event('change'));
                            break;
                        }
                    }
                });
            }
        } else {
            // Dropdown already has options, just select the lot
            for (let i = 0; i < availableLotsDropdown.options.length; i++) {
                if (availableLotsDropdown.options[i].value === String(lotId)) {
                    availableLotsDropdown.selectedIndex = i;
                    // Trigger change event to auto-fill other fields
                    availableLotsDropdown.dispatchEvent(new Event('change'));
                    break;
                }
            }
        }
    }

    // Show modal and go to step 1
    walkInModal.style.display = "flex";
    
    // Show step 1 (Lot Details)
    const step1 = document.getElementById("walkInFormStep1");
    const step2 = document.getElementById("walkInFormStep2");
    const step3 = document.getElementById("walkInFormStep3");
    const walkInModalTitle = document.getElementById("walkInModalTitle");

    if (step1) step1.style.display = "block";
    if (step2) step2.style.display = "none";
    if (step3) step3.style.display = "none";
    if (walkInModalTitle) walkInModalTitle.textContent = "Lot Details";

    // Load users dropdown for step 2
    if (typeof loadUsersDropdown === 'function') {
        loadUsersDropdown();
    }
}

// ============================================================
// WALK-IN PURCHASE ENHANCEMENTS
// ============================================================

// Handle account type toggle
document.addEventListener('DOMContentLoaded', () => {
    const existingRadio = document.getElementById('existingClientRadio');
    const newRadio = document.getElementById('newClientRadio');
    const existingSection = document.getElementById('existingClientSection');
    const newSection = document.getElementById('newClientSection');
    const userSelect = document.getElementById('walkInUserSelect');
    const emailInput = document.getElementById('walkInClientEmail');

    if (existingRadio && newRadio) {
        existingRadio.addEventListener('change', () => {
            if (existingRadio.checked) {
                existingSection.style.display = 'block';
                newSection.style.display = 'none';
                if (userSelect) userSelect.required = true;
                if (emailInput) emailInput.required = false;
            }
        });

        newRadio.addEventListener('change', () => {
            if (newRadio.checked) {
                existingSection.style.display = 'none';
                newSection.style.display = 'block';
                if (userSelect) userSelect.required = false;
                // Set required for new account fields
                const firstName = document.getElementById('walkInFirstName');
                const lastName = document.getElementById('walkInLastName');
                const email = document.getElementById('walkInClientEmail');
                const userRole = document.getElementById('walkInUserRole');
                const initialPassword = document.getElementById('walkInInitialPassword');
                const confirmPassword = document.getElementById('walkInConfirmPassword');
                if (firstName) firstName.required = true;
                if (lastName) lastName.required = true;
                if (email) email.required = true;
                if (userRole) userRole.required = true;
                if (initialPassword) initialPassword.required = true;
                if (confirmPassword) confirmPassword.required = true;
            }
        });
        
        // Password match validation
        const initialPassword = document.getElementById('walkInInitialPassword');
        const confirmPassword = document.getElementById('walkInConfirmPassword');
        const passwordMatchError = document.getElementById('passwordMatchError');
        
        if (confirmPassword && initialPassword && passwordMatchError) {
            confirmPassword.addEventListener('input', () => {
                if (confirmPassword.value && initialPassword.value) {
                    if (confirmPassword.value !== initialPassword.value) {
                        passwordMatchError.style.display = 'block';
                        confirmPassword.setCustomValidity('Passwords do not match');
                    } else {
                        passwordMatchError.style.display = 'none';
                        confirmPassword.setCustomValidity('');
                    }
                }
            });
            
            initialPassword.addEventListener('input', () => {
                if (confirmPassword.value && initialPassword.value) {
                    if (confirmPassword.value !== initialPassword.value) {
                        passwordMatchError.style.display = 'block';
                        confirmPassword.setCustomValidity('Passwords do not match');
                    } else {
                        passwordMatchError.style.display = 'none';
                        confirmPassword.setCustomValidity('');
                    }
                }
            });
        }
    }

    // Update monthly payment minimum when lot type changes
    const walkInType = document.getElementById('walkInType');
    const walkInPaymentAmount = document.getElementById('walkInPaymentAmount');
    const walkInMinPayment = document.getElementById('walkInMinPayment');
    const walkInPaymentError = document.getElementById('walkInPaymentError');

    if (walkInType && walkInPaymentAmount && walkInMinPayment) {
        walkInType.addEventListener('change', (e) => {
            const selected = e.target.selectedOptions[0];
            if (selected && selected.dataset.monthly) {
                const monthly = parseFloat(selected.dataset.monthly);
                const paymentMonths = parseInt(selected.dataset.paymentMonths || 50);
                const price = parseFloat(selected.dataset.price || 0);
                
                // Update minimum payment display
                walkInMinPayment.textContent = `Minimum: ₱${monthly.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})} (monthly payment) | Payment Period: ${paymentMonths} months | Total: ₱${price.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                walkInPaymentAmount.min = monthly;
                walkInPaymentAmount.placeholder = `Enter amount (minimum: ₱${monthly.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})})`;
                
                // Update walkInTypeInfo to show payment months
                const walkInTypeInfo = document.getElementById('walkInTypeInfo');
                if (walkInTypeInfo) {
                    walkInTypeInfo.textContent = `Payable within ${paymentMonths} months. Interest (24% annual) applies after this period.`;
                    walkInTypeInfo.style.color = '#0d6efd';
                    walkInTypeInfo.style.fontWeight = '500';
                }
            } else {
                // Reset when no lot type selected
                const walkInTypeInfo = document.getElementById('walkInTypeInfo');
                if (walkInTypeInfo) {
                    walkInTypeInfo.textContent = 'Select lot type to see pricing details';
                    walkInTypeInfo.style.color = '';
                    walkInTypeInfo.style.fontWeight = '';
                }
            }
        });

        // Validate payment amount
        walkInPaymentAmount.addEventListener('input', (e) => {
            const amount = parseFloat(e.target.value) || 0;
            const selected = walkInType.selectedOptions[0];
            if (selected && selected.dataset.monthly) {
                const monthly = parseFloat(selected.dataset.monthly);
                if (amount > 0 && amount < monthly) {
                    walkInPaymentError.textContent = `Amount must be at least ₱${monthly.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                    walkInPaymentError.style.display = 'block';
                    walkInPaymentAmount.setCustomValidity(`Amount must be at least ₱${monthly.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`);
                } else {
                    walkInPaymentError.style.display = 'none';
                    walkInPaymentAmount.setCustomValidity('');
                }
            }
        });
    }
}); 