<?php
// FILE: user/evacuation_finder.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

// Fetch all OPEN evacuation centers for display on map/list
$result = $conn->query("SELECT * FROM evacuation_centers WHERE status='Open' ORDER BY name ASC");
$centers = [];
while ($row = $result->fetch_assoc()) $centers[] = $row;

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-map-marker-alt"></i> Evacuation Center Finder</h2>
  <p>Use the map to find the nearest open evacuation centers in your area.</p>
</div>

<div class="card" style="margin-bottom: 20px;">
  <h3>Nearest Centers</h3>
  <p>Search your current location or click on the map to find centers near you.</p>
  
  <div id="userMap" style="height: 450px; margin-bottom: 15px;"></div>
  
  <h4 style="margin-top:20px;">Closest Open Shelters:</h4>
  <div id="nearestCentersList" class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Center Name</th>
          <th>Address</th>
          <th>Distance</th>
          <th>Capacity</th>
        </tr>
      </thead>
      <tbody>
        <tr><td colspan="4">Click on the map or use the search bar to see nearest centers.</td></tr>
      </tbody>
    </table>
  </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
// Centers data from PHP
const centersData = <?= json_encode($centers) ?>;

// Haversine formula to calculate distance between two lat/lng points
function haversine_distance(lat1, lon1, lat2, lon2) {
    const R = 6371; // Radius of Earth in kilometers
    const dLat = (lat2 - lat1) * (Math.PI / 180);
    const dLon = (lon2 - lon1) * (Math.PI / 180);
    const a = 
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c; // Distance in km
}

function updateNearestCenters(userLat, userLng) {
    const listBody = document.querySelector('#nearestCentersList tbody');
    listBody.innerHTML = '';
    
    let nearestCenters = centersData.map(c => {
        const distance = haversine_distance(userLat, userLng, c.latitude, c.longitude);
        return { ...c, distance: distance };
    });

    // Sort by distance and take the top 10
    nearestCenters.sort((a, b) => a.distance - b.distance);
    nearestCenters = nearestCenters.slice(0, 10);

    if (nearestCenters.length === 0) {
        listBody.innerHTML = '<tr><td colspan="4">No open evacuation centers found.</td></tr>';
        return;
    }

    nearestCenters.forEach(c => {
        const row = listBody.insertRow();
        row.insertCell().textContent = c.name;
        row.insertCell().textContent = c.address;
        row.insertCell().textContent = `${c.distance.toFixed(2)} km`;
        row.insertCell().textContent = c.capacity;
    });
}

document.addEventListener("DOMContentLoaded", function () {
    // Default view is Manila, Philippines
    const map = L.map("userMap").setView([14.5995, 120.9842], 12); 
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 18,
        attribution: "© OpenStreetMap"
    }).addTo(map);

    let userMarker;
    
    // Load evacuation center markers
    centersData.forEach(c => {
        if (c.latitude && c.longitude) {
            const marker = L.marker([c.latitude, c.longitude]).addTo(map)
                .bindPopup(`<strong>${c.name}</strong><br>${c.address}<br>Status: ${c.status}<br>Capacity: ${c.capacity}`);
        }
    });

    // Handle map click for user location
    map.on("click", function (e) {
        const { lat, lng } = e.latlng;
        if (userMarker) map.removeLayer(userMarker);
        
        userMarker = L.marker([lat, lng], {
            icon: L.icon({
                iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            })
        }).addTo(map).bindPopup("Your Location").openPopup();
        
        map.setView([lat, lng], 14);
        updateNearestCenters(lat, lng);
    });

    // Add search bar
    L.Control.geocoder({ defaultMarkGeocode: false })
        .on("markgeocode", function (e) {
            const latlng = e.geocode.center;
            map.setView(latlng, 14);
            if (userMarker) map.removeLayer(userMarker);
            userMarker = L.marker(latlng, {
                icon: L.icon({
                    iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map).bindPopup(e.geocode.name).openPopup();
            
            updateNearestCenters(latlng.lat, latlng.lng);
        })
        .addTo(map);
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>