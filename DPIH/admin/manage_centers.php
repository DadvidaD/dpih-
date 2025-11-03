<?php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
// Handle add evacuation center
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $capacity = intval($_POST['capacity']);
    $latitude = floatval($_POST['latitude']);
    $longitude = floatval($_POST['longitude']);
    $status = $_POST['status'] ?? 'Open';
    $stmt = $conn->prepare("INSERT INTO evacuation_centers (name, address, capacity, latitude, longitude, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssidds", $name, $address, $capacity, $latitude, $longitude, $status);
    $stmt->execute();

    echo "<div class='success'>✅ Evacuation center added successfully!</div>";
}

// Fetch all centers for display
$result = $conn->query("SELECT * FROM evacuation_centers ORDER BY id DESC");
$centers = [];
while ($row = $result->fetch_assoc()) $centers[] = $row;
?>

<div class="card header-card">
  <h2><i class="fas fa-map-marked-alt"></i> Manage Evacuation Centers</h2>
  <p>Add, view, and manage evacuation center locations on the map.</p>
</div>

<div class="card" style="margin-bottom: 20px;">
  <h3>Add New Center</h3>
  <p>Search or click on the map to set a location.</p>
  
  <form method="POST" class="form">
    <div class="grid two-col">
      <div>
        <label>Center Name</label>
        <input type="text" name="name" required>
      </div>
      <div>
        <label>Address</label>
        <input type="text" name="address" id="addressInput" required>
      </div>
      <div>
        <label>Capacity</label>
        <input type="number" name="capacity" required>
      </div>
      <div>
        <label>Status</label>
        <select name="status">
          <option value="Open">Open</option>
          <option value="Full">Full</option>
          <option value="Closed">Closed</option>
        </select>
      </div>
    </div> <label>Set Location</label>
    <div id="adminMap"></div>

    <input type="hidden" name="latitude" id="latitude" required>
    <input type="hidden" name="longitude" id="longitude" required>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save Evacuation Center</button>
    </div>
  </form>
</div>

<div class="card">
  <h3>📋 Existing Evacuation Centers</h3>
  <?php if (count($centers) === 0): ?>
    <p>No centers added yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="table">
        <tr><th>Name</th><th>Address</th><th>Status</th><th>Capacity</th></tr>
        <?php foreach ($centers as $c): ?>
       
         <tr>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td><?= htmlspecialchars($c['address']) ?></td>
            <td><?= htmlspecialchars($c['status']) ?></td>
            <td><?= intval($c['capacity']) ?></td>
          </tr>
        <?php endforeach;
?>
      </table>
    </div>
  <?php endif; ?>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const map = L.map("adminMap").setView([14.5995, 120.9842], 12);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 18,
    attribution: "© OpenStreetMap"
  }).addTo(map);

  let marker;
  // Load saved centers
  const centers = <?= json_encode($centers) ?>;
  centers.forEach(c => {
    if (c.latitude && c.longitude) {
      const m = L.marker([c.latitude, c.longitude]).addTo(map)
        .bindPopup(`<strong>${c.name}</strong><br>${c.address}<br>Status: ${c.status}`);
    }
  });

  // 
  // Click map
  map.on("click", function (e) {
    const { lat, lng } = e.latlng;
    document.getElementById("latitude").value = lat.toFixed(6);
    document.getElementById("longitude").value = lng.toFixed(6);
    if (marker) map.removeLayer(marker);
    marker = L.marker([lat, lng]).addTo(map).bindPopup("New evacuation center here").openPopup();
  });
  // Add search bar in map
  const geocoder = L.Control.geocoder({ defaultMarkGeocode: false })
    .on("markgeocode", function (e) {
      const latlng = e.geocode.center;
      const name = e.geocode.name;
      map.setView(latlng, 16);
      if (marker) map.removeLayer(marker);
      marker = L.marker(latlng).addTo(map).bindPopup(name).openPopup();
      document.getElementById("latitude").value = latlng.lat.toFixed(6);
      document.getElementById("longitude").value = latlng.lng.toFixed(6);
      document.getElementById("addressInput").value = name;
    })
    .addTo(map);
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>