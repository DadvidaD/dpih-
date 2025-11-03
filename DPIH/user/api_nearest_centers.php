<?php
// FILE: user/api_nearest_centers.php
header('Content-Type: application/json; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['lat']) || !isset($_POST['lon'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request or missing coordinates']);
    exit();
}

$user_lat = floatval($_POST['lat']);
$user_lon = floatval($_POST['lon']);

// Fetch open centers
$query = "SELECT id, name, address, capacity, capacity_used, latitude, longitude, status, contact_person 
          FROM evacuation_centers 
          WHERE status='Open'";
$result = $conn->query($query);

if (!$result) {
    echo json_encode(['error' => 'Database error']);
    exit();
}

$centers = $result->fetch_all(MYSQLI_ASSOC);

// --- Distance Formula ---
function distance_km($lat1, $lon1, $lat2, $lon2) {
    $R = 6371; // Earth radius (km)
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return round($R * $c, 2);
}

// --- Smart AI Ranking ---
$results = [];
foreach ($centers as $c) {
    $distance = distance_km($user_lat, $user_lon, $c['latitude'], $c['longitude']);
    $used = intval($c['capacity_used'] ?? 0);
    $total = intval($c['capacity'] ?? 1);
    $space_ratio = max(0, min(1, 1 - ($used / $total)));

    // Smart AI-like scoring: closer + more available = higher
    $ai_score = (1 / (1 + $distance)) * 0.6 + ($space_ratio * 0.4);

    $c['distance_km'] = $distance;
    $c['space_ratio'] = $space_ratio;
    $c['ai_score'] = round($ai_score, 3);
    $results[] = $c;
}

// Sort by AI score (higher first)
usort($results, fn($a, $b) => $b['ai_score'] <=> $a['ai_score']);

// Return top 10
echo json_encode(array_slice($results, 0, 10));
exit();
