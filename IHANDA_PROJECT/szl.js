
const ORS_API_KEY = "eyJvcmciOiI1YjNjZTM1OTc4NTExMTAwMDFjZjYyNDgiLCJpZCI6IjFiYzFlZGUxNzk5NTQxOWZhOGFjMmRkZTQ2OWZkNjc3IiwiaCI6Im11cm11cjY0In0=";

const zonesData = [
    { name: "Rogaciano M. Mercado Memorial General Hospital", desc: "Poblacion, Sta. Maria, Bulacan", lat: 14.9121, lng: 120.9175, type: "Hospital" },
    { name: "Sta. Maria General Hospital", desc: "Municipal Hall Drive, Santa Maria, Bulacan", lat: 14.9145, lng: 120.9190, type: "Hospital" },
    { name: "Mendoza General Hospital Inc.", desc: "F. Santiago St. corner Morales St., Poblacion, Santa Maria", lat: 14.9160, lng: 120.9200, type: "Hospital" },
    { name: "Mateos Diagnostic Clinic & General Hospital, Inc.", desc: "Santa Maria, Bulacan", lat: 14.9150, lng: 120.9210, type: "Hospital" },
    { name: "Santa Maria Rural Health Unit V", desc: "Barangay Catmon, Santa Maria, Bulacan", lat: 14.9175, lng: 120.9225, type: "Health Center" },
    { name: "Santa Maria Fire Station", desc: "M. Del Leon, Santa Maria, Bulacan", lat: 14.9180, lng: 120.9230, type: "Fire Station" },
    { name: "BFP Maria FS (Region 3)", desc: "(044) 328-2107, 0956-0935-872", lat: 14.9190, lng: 120.9240, type: "Fire Station" },
    { name: "Barangay Balasing", desc: "Designated evacuation area", lat: 14.9200, lng: 120.9250, type: "Evacuation Center" },
    { name: "Barangay Bulac", desc: "Designated evacuation area", lat: 14.9210, lng: 120.9260, type: "Evacuation Center" },
    { name: "Pulong Buhangin Elementary School", desc: "Listed as an evacuation center", lat: 14.9300, lng: 120.9350, type: "Evacuation Center" }
];

const map = L.map('map-container').setView([14.917, 120.922], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

const typeColors = {
    "Hospital": "black",
    "Health Center": "lightgreen",
    "Fire Station": "#1d4ed8",
    "Evacuation Center": "maroon"
};

const markers = {};
let selectedMarker = null;
let routingControl = null;
let currentLocation = null;

// Add markers
zonesData.forEach(zone => {
    const marker = L.circleMarker([zone.lat, zone.lng], {
        radius: 8,
        color: typeColors[zone.type],
        fillColor: typeColors[zone.type],
        fillOpacity: 0.8,
        cursor: 'pointer'
    }).addTo(map).bindPopup(`<b>${zone.name}</b><br>${zone.desc}`);
    markers[zone.name] = marker;
});

// Get current location
map.locate({ setView: true, maxZoom: 16 });
map.on('locationfound', e => {
    currentLocation = e.latlng;
    L.marker(e.latlng).addTo(map).bindPopup("You are here").openPopup();
    L.circle(e.latlng, e.accuracy / 2).addTo(map);
});

async function showRoute(name) {
    const zone = zonesData.find(z => z.name === name);
    if (!zone || !currentLocation) return;

    try {
        const url = "https://api.openrouteservice.org/v2/directions/driving-car/geojson";
        const body = { coordinates: [[currentLocation.lng, currentLocation.lat], [zone.lng, zone.lat]] };
        const response = await fetch(url, {
            method: "POST",
            headers: { "Authorization": ORS_API_KEY, "Content-Type": "application/json" },
            body: JSON.stringify(body)
        });
        const data = await response.json();

        // Remove old route layer if exists
        if (routingControl && routingControl.layer) map.removeLayer(routingControl.layer);

        // Use GeoJSON to render route line
        const routeLayer = L.geoJSON(data, {
            style: { color: 'orange', weight: 5 },
            pointToLayer: (feature, latlng) => L.circleMarker(latlng, { radius: 0 }) // hide points
        }).addTo(map);

        map.fitBounds(routeLayer.getBounds());

        // Update routingControl
        routingControl = {
            layer: routeLayer,
            getWaypoints: () => [
                { latLng: currentLocation },
                { latLng: L.latLng(zone.lat, zone.lng) }
            ],
            getRouter: () => ({
                _routes: [{
                    summary: {
                        totalDistance: data.features[0].properties.summary.distance,
                        totalTime: data.features[0].properties.summary.duration
                    },
                    instructions: data.features[0].properties.segments[0].steps.map(s => ({
                        text: s.instruction,
                        distance: s.distance
                    }))
                }]
            })
        };

        // Highlight selected marker
        if (selectedMarker) selectedMarker.setStyle({ radius: 8 });
        const marker = markers[name];
        marker.setStyle({ radius: 14 });
        marker.openPopup();
        selectedMarker = marker;

    } catch (err) {
        console.error(err);
        alert("Failed to fetch route: " + err.message);
    }
}

// Click on safezone list
document.querySelectorAll(".safezones .zone").forEach(zone => {
    zone.addEventListener("click", () => {
        const name = zone.querySelector("h3").textContent;
        showRoute(name);
    });
});

// PDF download button (without map image / yellow line)
document.querySelector(".download-btn").addEventListener("click", async e => {
    e.preventDefault();
    if (!routingControl) return alert("Please select a safe zone first!");
    const btn = e.target;
    const originalText = btn.textContent;
    btn.textContent = "Generating PDF...";
    btn.style.opacity = "0.6";
    btn.style.pointerEvents = "none";

    try {
        const { jsPDF } = window.jspdf;

        const waypoints = routingControl.getWaypoints().map(wp => [wp.latLng.lat, wp.latLng.lng]);
        const dest = zonesData.find(z =>
            Math.abs(z.lat - waypoints[waypoints.length - 1][0]) < 0.001 &&
            Math.abs(z.lng - waypoints[waypoints.length - 1][1]) < 0.001
        );
        const destinationName = dest ? dest.name : "Selected Safe Zone";

        const routes = routingControl.getRouter()._routes || [];
        let instructions = [], totalDistance = 0, totalTime = 0;
        if (routes.length) {
            const route = routes[0];
            totalDistance = (route.summary.totalDistance / 1000).toFixed(2);
            totalTime = Math.round(route.summary.totalTime / 60);
            route.instructions.forEach((instr, idx) => instructions.push({
                step: idx + 1,
                text: instr.text,
                distance: (instr.distance / 1000).toFixed(2) + " km"
            }));
        }

        const pdf = new jsPDF('portrait', 'mm', 'a4');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 15;
        let currentY = margin;

        pdf.setFontSize(20);
        pdf.setTextColor(128, 0, 0);
        pdf.text("iHANDA", margin, currentY); currentY += 10;
        pdf.setFontSize(16); pdf.setTextColor(0, 0, 0);
        pdf.text("Safe Zone Route Guide", margin, currentY); currentY += 10;

        pdf.setFontSize(11); pdf.setTextColor(60, 60, 60);
        pdf.text(`Destination: ${destinationName}`, margin, currentY); currentY += 6;
        pdf.text(`Total Distance: ${totalDistance} km`, margin, currentY); currentY += 6;
        pdf.text(`Estimated Time: ${totalTime} minutes`, margin, currentY); currentY += 10;

        // ✅ Removed the map image / yellow route line
        // const canvasAspectRatio = canvas.width / canvas.height;
        // const mapWidth = pageWidth - 2 * margin;
        // const mapHeight = mapWidth / canvasAspectRatio;
        // pdf.addImage(imgData, 'PNG', margin, currentY, mapWidth, mapHeight);
        // currentY += mapHeight + 10;

        pdf.setFontSize(14); pdf.setTextColor(128, 0, 0);
        pdf.text("Turn-by-Turn Directions", margin, currentY); currentY += 8;
        pdf.setFontSize(10); pdf.setTextColor(0, 0, 0);

        instructions.forEach(instr => {
            if (currentY > pageHeight - 20) { pdf.addPage(); currentY = margin; }
            pdf.setFont(undefined, 'bold'); pdf.text(`${instr.step}.`, margin, currentY);
            pdf.setFont(undefined, 'normal');
            const lines = pdf.splitTextToSize(instr.text, pageWidth - margin - 30);
            pdf.text(lines, margin + 8, currentY);
            pdf.setTextColor(100, 100, 100);
            pdf.text(instr.distance, pageWidth - margin - 20, currentY);
            pdf.setTextColor(0, 0, 0);
            currentY += (lines.length * 5) + 3;
        });

        currentY += 10;
        pdf.setFontSize(8); pdf.setTextColor(150, 150, 150);
        pdf.text("iHANDA - KNOW. ACT. SURVIVE.", margin, pageHeight - 10);
        pdf.text("This route is for emergency evacuation purposes only.", margin, pageHeight - 6);

        pdf.save("SafeZone_RouteGuide.pdf");
        alert("Route guide PDF downloaded successfully!");

    } catch (err) {
        console.error(err);
        alert("Failed to generate PDF: " + err.message);
    } finally {
        btn.textContent = originalText;
        btn.style.opacity = "1";
        btn.style.pointerEvents = "auto";
    }


});

// SEARCH BAR & TYPE FILTER
const searchInput = document.querySelector(".search-bar input");
const typeSelect = document.querySelector(".search-bar select");
const zoneElements = document.querySelectorAll(".safezones .zone");

function filterZones() {
    const query = searchInput.value.toLowerCase();
    const typeFilter = typeSelect.value;

    zoneElements.forEach(zoneEl => {
        const name = zoneEl.querySelector("h3").textContent.toLowerCase();
        const desc = zoneEl.querySelector("p").textContent.toLowerCase();
        const zoneType = zonesData.find(z => z.name.toLowerCase() === name)?.type || "";

        const matchesText = name.includes(query) || desc.includes(query);
        const matchesType = typeFilter === "All" || zoneType === typeFilter.replace(/s$/, ""); // remove plural

        if (matchesText && matchesType) {
            zoneEl.style.display = "block";
            // Show marker on map
            markers[zoneEl.querySelector("h3").textContent].addTo(map);
        } else {
            zoneEl.style.display = "none";
            // Hide marker from map
            map.removeLayer(markers[zoneEl.querySelector("h3").textContent]);
        }
    });
}

// Trigger filter when typing or changing dropdown
searchInput.addEventListener("input", filterZones);
typeSelect.addEventListener("change", filterZones);

const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
const navbarCloseBtn = document.getElementById('close-btn'); // X button

// Hamburger click: show menu + show X, hide hamburger
hamburger.addEventListener('click', () => {
    navbar.classList.add('active');           // Show menu
    hamburger.style.display = 'none';         // Hide hamburger
    navbarCloseBtn.style.display = 'block';   // Show X button
});

// X button click: hide menu + hide X, show hamburger
navbarCloseBtn.addEventListener('click', () => {
    navbar.classList.remove('active');        // Hide menu
    navbarCloseBtn.style.display = 'none';    // Hide X button
    hamburger.style.display = 'block';        // Show hamburger
});

const backToTopBtn = document.getElementById("backToTop");

// Show button when scrolling down
window.onscroll = function () {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        backToTopBtn.style.display = "block";
    } else {
        backToTopBtn.style.display = "none";
    }
};

// Scroll smoothly to top when button clicked
backToTopBtn.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});


