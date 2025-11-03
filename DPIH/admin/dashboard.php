<?php
// FILE: admin/dashboard.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');
// --- Fetch dashboard counts ---
$counts = [
  'reports_pending' => 0,
  'users' => 0,
  'alerts_active' => 0,
  'guides' => 0,
  'centers_open' => 0
];
try {
  $counts['reports_pending'] = $conn->query("SELECT COUNT(*) AS c FROM reports WHERE status='Pending'")->fetch_assoc()['c'] ?? 0;
  $counts['users'] = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='user'")->fetch_assoc()['c'] ?? 0;
  $counts['alerts_active'] = $conn->query("SELECT COUNT(*) AS c FROM alerts")->fetch_assoc()['c'] ?? 0;
  $counts['guides'] = $conn->query("SELECT COUNT(*) AS c FROM guides")->fetch_assoc()['c'] ?? 0;
  $counts['centers_open'] = $conn->query("SELECT COUNT(*) AS c FROM evacuation_centers WHERE status='Open'")->fetch_assoc()['c'] ?? 0;
} catch (Exception $e) {
  error_log("Dashboard fetch error: " . $e->getMessage());
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2>Admin Dashboard</h2>
  <p>
    Welcome, <strong><?= htmlspecialchars($_SESSION['name'] ?? 'Administrator') ?></strong>!
    Manage DPIH operations efficiently.
  </p>
</div>

<div class="dashboard-grid">
  <div class="dashboard-card">
    <i class="fas fa-exclamation-triangle" style="color:var(--danger-color);"></i>
    <h3><?= (int)$counts['reports_pending'] ?></h3>
    <p>Pending Reports</p>
    <a href="manage_reports.php" class="btn btn-small btn-outline">Manage</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-users" style="color:var(--primary-color);"></i>
    <h3><?= (int)$counts['users'] ?></h3>
    <p>Registered Users</p>
    <a href="manage_users.php" class="btn btn-small btn-outline">Manage</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-bullhorn" style="color:var(--warning-color);"></i>
    <h3><?= (int)$counts['alerts_active'] ?></h3>
    <p>Active Alerts</p>
    <a href="manage_alerts.php" 
      class="btn btn-small btn-outline">View</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-book" style="color:var(--success-color);"></i>
    <h3><?= (int)$counts['guides'] ?></h3>
    <p>Preparedness Guides</p>
    <a href="manage_guides.php" class="btn btn-small btn-outline">Edit</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-warehouse" style="color:var(--info-color);"></i>
    <h3><?= (int)$counts['centers_open'] ?></h3>
    <p>Evacuation Centers</p>
    <a href="manage_centers.php" class="btn btn-small btn-outline">Manage</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-chart-line" style="color:var(--primary-dark);"></i>
    <h3>Analytics</h3>
    <p>System Insights</p>
    <a href="analytics.php" class="btn btn-small btn-outline">View</a>
  </div>

  <div class="dashboard-card">
  
    <i class="fas fa-tags" style="color:var(--primary-color);"></i>
    <h3>Disaster Types</h3>
    <p>Classification</p>
    <a href="manage_types.php" class="btn btn-small btn-outline">Edit</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-headset" style="color:var(--success-color);"></i>
    <h3>Contacts</h3>
    <p>Emergency Lines</p>
    <a href="manage_contacts.php" class="btn btn-small btn-outline">Manage</a>
  </div>

  <div class="dashboard-card">
    <i class="fas fa-plus-circle" style="color:var(--warning-color);"></i>
    <h3>Post Alert</h3>
    <p>New Disaster Info</p>
    <a href="manage_alerts.php" class="btn btn-small btn-outline">Post</a>
  </div>
</div>

<div class="chart-container">
  <h3 style="margin-bottom:10px;">System Overview</h3>
  <canvas id="miniChart" height="80"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('miniChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Reports', 'Users', 'Alerts', 'Guides', 'Centers'],
    datasets: [{
      label: 'Count',
      data: [
        <?= (int)$counts['reports_pending'] ?>,
        <?= (int)$counts['users'] ?>,
        <?= (int)$counts['alerts_active'] ?>,
        <?= (int)$counts['guides'] ?>,
        <?= (int)$counts['centers_open'] ?>
     
       ],
      backgroundColor: [
        'rgba(220,53,69,0.7)',
        'rgba(13,110,253,0.7)',
        'rgba(255,193,7,0.7)',
        'rgba(25,135,84,0.7)',
        'rgba(23,162,184,0.7)'
      ],
      borderColor: [
        'rgba(220,53,69,1)',
        'rgba(13,110,253,1)',
        'rgba(255,193,7,1)',
        'rgba(25,135,84,1)',
       
         'rgba(23,162,184,1)'
      ],
      borderWidth: 1
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>