<?php
// FILE: user/home.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login(); // Ensure user is logged in

// Fetch latest active alerts (e.g., top 3)
$alerts_res = $conn->query("SELECT * FROM alerts ORDER BY created_at DESC LIMIT 3");
$alerts = $alerts_res->fetch_all(MYSQLI_ASSOC);

// Fetch pending reports count by the user
$user_id = $_SESSION['user_id'];
$pending_reports_q = $conn->query("SELECT COUNT(*) AS c FROM reports WHERE user_id = {$user_id} AND status = 'Pending'");
$pending_count = $pending_reports_q->fetch_assoc()['c'] ?? 0;

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2>Welcome to DPIH, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>!</h2>
  <p>Your hub for disaster preparedness information and reporting.</p>
</div>

<div class="dashboard-grid four-col" style="margin-bottom: 20px;">
  <div class="dashboard-card action-card">
    <i class="fas fa-exclamation-circle" style="color:var(--danger-color);"></i>
    <h3>Report a Disaster</h3>
    <p>Submit a new incident report immediately.</p>
    <a href="report.php" class="btn btn-primary">File Report</a>
  </div>
  <div class="dashboard-card action-card">
    <i class="fas fa-map-marker-alt" style="color:var(--info-color);"></i>
    <h3>Find Evacuation Centers</h3>
    <p>Locate the nearest safe shelters.</p>
    <a href="evacuation_finder.php" class="btn btn-outline">Find Centers</a>
  </div>
  <div class="dashboard-card stat-card">
    <i class="fas fa-clock" style="color:var(--warning-color);"></i>
    <div class="stat-num"><?= (int)$pending_count ?></div>
    <p>Pending Reports</p>
    <a href="my_reports.php" class="btn btn-small btn-ghost">View My Reports</a>
  </div>
  <div class="dashboard-card stat-card">
    <i class="fas fa-book-open" style="color:var(--success-color);"></i>
    <div class="stat-num">Preparedness</div>
    <p>Safety Guides</p>
    <a href="guides.php" class="btn btn-small btn-ghost">Browse Guides</a>
  </div>
</div>

<div class="card">
  <h3><i class="fas fa-bullhorn"></i> Latest Active Alerts</h3>
  
  <?php if (!empty($alerts)): ?>
    <?php foreach ($alerts as $alert): ?>
      <div class="alert-item alert-<?= strtolower(htmlspecialchars($alert['level'])) ?>">
        <div class="alert-header">
          <strong><?= htmlspecialchars($alert['title']) ?></strong>
          <span class="status-badge status-<?= strtolower(htmlspecialchars($alert['level'])) ?>">
            <?= htmlspecialchars($alert['level']) ?>
          </span>
        </div>
        <p><?= nl2br(htmlspecialchars($alert['description'])) ?></p>
        <small>Posted: <?= $alert['created_at'] ?></small>
      </div>
    <?php endforeach; ?>
    <div style="text-align: right; margin-top: 10px;">
      <a href="alerts.php" class="text-link">View All Alerts &rarr;</a>
    </div>
  <?php else: ?>
    <p>No active alerts at this time. Stay safe!</p>
  <?php endif; ?>
</div>

<style>
  .alert-item {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    border-left: 5px solid;
  }
  .alert-item.alert-low { border-left-color: var(--success-color); }
  .alert-item.alert-medium { border-left-color: var(--warning-color); }
  .alert-item.alert-high { border-left-color: var(--danger-color); }
  .alert-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
  }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>