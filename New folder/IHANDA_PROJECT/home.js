
// Navbar active effect
const links = document.querySelectorAll('.navbar a');
const logo = document.querySelector('.logo');

links.forEach(link => {
    link.addEventListener('click', function () {
        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
        logo.classList.add('active');
    });
});

// Leaflet Map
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

const typeColors = {
    "Hospital": "black",
    "Health Center": "lightgreen",
    "Fire Station": "#1d4ed8",
    "Evacuation Center": "maroon"
};

const map = L.map('map-container').setView([14.917, 120.922], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Show current location
let userLocation = null;
map.locate({ setView: true, maxZoom: 16 });
map.on('locationfound', e => {
    userLocation = e.latlng;
    L.marker(userLocation).addTo(map).bindPopup("You are here").openPopup();
    L.circle(userLocation, e.accuracy / 2).addTo(map);
});

// Array to store multiple routes
let routingControls = [];

// Add safe zone markers with routing button
zonesData.forEach(zone => {
    const marker = L.circleMarker([zone.lat, zone.lng], {
        radius: 8,
        color: typeColors[zone.type],
        fillColor: typeColors[zone.type],
        fillOpacity: 0.8
    }).addTo(map).bindPopup(`
            <b>${zone.name}</b><br>${zone.type}<br>${zone.desc}<br>
            <button onclick="routeTo(${zone.lat}, ${zone.lng})">Get Route</button>
        `);
});

function routeTo(lat, lng) {
    if (!userLocation) {
        alert("Location not found yet!");
        return;
    }

    const newRoute = L.Routing.control({
        waypoints: [
            L.latLng(userLocation.lat, userLocation.lng),
            L.latLng(lat, lng)
        ],
        lineOptions: {
            styles: [{ color: 'blue', opacity: 0.6, weight: 6 }]
        },
        router: L.Routing.osrmv1({ serviceUrl: 'https://router.project-osrm.org/route/v1' }),
        createMarker: () => null,
        routeWhileDragging: false
    }).addTo(map);

    routingControls.push(newRoute);
}

document.getElementById("clear-route").addEventListener("click", () => {
    routingControls.forEach(route => map.removeControl(route));
    routingControls = [];
});

// Hamburger & Close Button toggle
const hamburger = document.getElementById('hamburger');
const closeBtn = document.getElementById('close-btn');
const navbar = document.getElementById('navbar');

hamburger.addEventListener('click', () => {
    navbar.classList.add('active');
    hamburger.style.display = 'none';
    closeBtn.style.display = 'block';
});

closeBtn.addEventListener('click', () => {
    navbar.classList.remove('active');
    closeBtn.style.display = 'none';
    hamburger.style.display = 'block';
});

const backToTopBtn = document.getElementById("backToTop");

window.onscroll = function () {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        backToTopBtn.style.display = "block";
    } else {
        backToTopBtn.style.display = "none";
    }
};

backToTopBtn.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});
