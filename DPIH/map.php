<?php
// FILE: DPIH/map.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
// Ensure that /DPIH/includes/auth.php exists and defines is_admin() and require_login()
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php'; 
require_login(); // Requires user to be logged in

$title = "Disaster Map: Global View";
$latitude = null;
$longitude = null;
$location_name = "Global View (Click Map for Coordinates)";
$zoom_level = 7; // Default zoom level

if (isset($_GET['id'])) {
    $report_id = intval($_GET['id']);
    
    // Check role for access control
    // FIX APPLIED: is_admin() must be defined in included auth.php
    $is_admin = is_admin(); 
    $user_id = $_SESSION['user_id'];
    
    $sql = "SELECT * FROM reports WHERE id = ?";
    if (!$is_admin) {
        // Non-admins can only see reports they submitted
        $sql .= " AND user_id = ?";
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!$is_admin) {
        $stmt->bind_param("ii", $report_id, $user_id);
    } else {
        $stmt->bind_param("i", $report_id);
    }
    
    $stmt->execute();
    $report = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($report && (isset($report['latitude']) && isset($report['longitude']))) {
        $latitude = $report['latitude'];
        $longitude = $report['longitude'];
        $location_name = htmlspecialchars($report['disaster_type'] . " at " . $report['location']);
        $title = "Report #" . $report_id . " Location";
        $zoom_level = 14; // Zoom in for a specific location
    } else {
        // If report not found or no location data, redirect to the general map view
        header("Location: /DPIH/map.php");
        exit();
    }
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-map-marked-alt"></i> <?= $title ?></h2>
  <p><?= $location_name ?></p>
</div>

<div class="card">
  <div id="reportMap" style="height: 600px; width: 100%;"></div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const defaultLat = 14.5995; // Manila, Philippines
    const defaultLng = 120.9842;
    const initialZoom = <?= $zoom_level ?>;
    
    // Use PHP values if available, otherwise use defaults
    const mapLat = <?= $latitude ?? 'defaultLat' ?>;
    const mapLng = <?= $longitude ?? 'defaultLng' ?>;

    const map = L.map('reportMap').setView([mapLat, mapLng], initialZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    <?php if ($latitude && $longitude): ?>
        // Pinned location for a specific report
        const marker = L.marker([mapLat, mapLng]).addTo(map)
            .bindPopup("<strong>Disaster Location:</strong><br><?= $location_name ?>")
            .openPopup();
        
        map.panTo([mapLat, mapLng]);
    <?php else: ?>
        // General map functionality for coordinate lookup if no ID is passed
        map.on('click', function(e) {
            alert(`Latitude: ${e.latlng.lat.toFixed(6)}, Longitude: ${e.latlng.lng.toFixed(6)}`);
        });
    <?php endif; ?>
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>