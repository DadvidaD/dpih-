<?php
// FILE: DPIH/user/report.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

$err = '';
$success = '';

// Fetch disaster types for the dropdown
$type_res = $conn->query("SELECT name FROM disaster_types ORDER BY name ASC");
$disaster_types = [];
while ($row = $type_res->fetch_assoc()) {
    $disaster_types[] = $row['name'];
}

// --- HANDLE REPORT SUBMISSION ---
if (isset($_POST['submit_report'])) {
    $user_id = $_SESSION['user_id'];
    $disaster_type = trim($_POST['disaster_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $latitude = trim($_POST['latitude'] ?? '');
    $longitude = trim($_POST['longitude'] ?? '');
    $status = 'Pending';

    if (empty($disaster_type) || empty($location) || empty($description)) {
        $err = "Disaster Type, Location, and Description are required.";
    } elseif (empty($latitude) || empty($longitude)) {
        $err = "Please mark the disaster location on the map. Coordinates are required.";
    } else {
        $image_file = '';
        
        // Handle image upload (similar to existing files)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/DPIH/uploads/';
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_file_name = uniqid('report_') . '.' . $file_extension;
            $target_file = $target_dir . $new_file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_file = $new_file_name;
            } else {
                $err = "Error uploading image.";
            }
        }
        
        if (!$err) {
            $stmt = $conn->prepare("INSERT INTO reports (user_id, disaster_type, location, description, latitude, longitude, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssddss", $user_id, $disaster_type, $location, $description, $latitude, $longitude, $image_file, $status);
            
            if ($stmt->execute()) {
                $_SESSION['flash_success'] = "Report submitted successfully! It is now pending verification.";
                header("Location: /DPIH/user/my_reports.php");
                exit();
            } else {
                $err = "Database error: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-exclamation-circle"></i> Submit Disaster Report</h2>
  <p>Pin the exact location on the map and provide details about the incident.</p>
</div>

<?php if ($err): ?><div class="alert danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if ($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="card form-card">
  <form method="POST" class="form" enctype="multipart/form-data">
    <div class="grid two-col">
      <div>
        <label>Disaster Type</label>
        <select name="disaster_type" required>
          <option value="">-- Select Type --</option>
          <?php foreach ($disaster_types as $type): ?>
            <option value="<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($type) ?></option>
          <?php endforeach; ?>
        </select>
        
        <label>Location Name (e.g., Barangay/Street)</label>
        <input type="text" name="location" placeholder="e.g., St. Peter Street, Zone 1" required>

        <label>Detailed Description</label>
        <textarea name="description" rows="5" required></textarea>
        
        <label>Attach Image (Optional)</label>
        <input type="file" name="image" accept="image/*">
        
        <input type="hidden" name="latitude" id="latitude" required>
        <input type="hidden" name="longitude" id="longitude" required>
        
        <div style="margin-top: 15px;">
            <p><strong>Pinned Coordinates:</strong></p>
            <p id="coordsDisplay">Not set <span style="color:var(--danger-color);">(Required)</span></p>
        </div>
      </div>
      
      <div>
        <label>Pin Location on Map</label>
        <div id="reportMap" style="height: 400px; border-radius: 8px;"></div>
        <small class="text-hint">Click on the map to mark the exact spot of the disaster.</small>
      </div>
    </div>
    
    <div class="form-actions" style="margin-top: 20px;">
      <button class="btn btn-primary" name="submit_report" type="submit">
        <i class="fas fa-paper-plane"></i> Submit Report
      </button>
    </div>
  </form>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const defaultLat = 14.5995; 
    const defaultLng = 120.9842; 
    
    const map = L.map('reportMap').setView([defaultLat, defaultLng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    let marker;
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordsDisplay = document.getElementById('coordsDisplay');

    function updateMarker(lat, lng) {
        if (marker) {
            map.removeLayer(marker);
        }
        marker = L.marker([lat, lng]).addTo(map);
        latInput.value = lat;
        lngInput.value = lng;
        coordsDisplay.innerHTML = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)} <span style="color:var(--success-color);">(Set)</span>`;
    }
    
    // Listen for map clicks
    map.on('click', function(e) {
        updateMarker(e.latlng.lat, e.latlng.lng);
    });

    // Try to get user's current location initially
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;
            map.setView([userLat, userLng], 14);
            // Optionally set initial pin to current location
            // updateMarker(userLat, userLng);
        }, function(error) {
            console.warn("Geolocation failed: " + error.message);
        }, { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 });
    }
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>