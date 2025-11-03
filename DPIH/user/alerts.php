<?php
// FILE: user/alerts.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

// Fetch all active alerts
$res = $conn->query("SELECT a.*, u.name as admin_name 
                     FROM alerts a 
                     LEFT JOIN users u ON a.posted_by = u.id 
                     ORDER BY a.created_at DESC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-bullhorn"></i> Disaster Alerts</h2>
  <p>Official announcements and warnings regarding current or potential disasters.</p>
</div>

<div class="card">
  <h3>All Active Alerts (<?= $res->num_rows ?>)</h3>
  
  <?php if ($res->num_rows > 0): ?>
    <?php while ($a = $res->fetch_assoc()): ?>
      <div class="alert-item alert-<?= strtolower(htmlspecialchars($a['level'])) ?>">
        <div class="alert-header">
          <strong><?= htmlspecialchars($a['title']) ?></strong>
          <span class="status-badge status-<?= strtolower(htmlspecialchars($a['level'])) ?>">
            <?= htmlspecialchars($a['level']) ?>
          </span>
        </div>
        <p><?= nl2br(htmlspecialchars($a['description'])) ?></p>
        <small>Posted by: <?= htmlspecialchars($a['admin_name'] ?? 'Admin') ?> on <?= $a['created_at'] ?></small>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>There are no active alerts at this time.</p>
  <?php endif; ?>
</div>

<style>
  .alert-item {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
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
  .alert-header strong { font-size: 1.1em; }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>