<?php
// FILE: user/verified_reports.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

// Fetch all reports that have been 'Approved'
$res = $conn->query("SELECT r.*, u.name as user_name 
                     FROM reports r 
                     LEFT JOIN users u ON r.user_id = u.id 
                     WHERE r.status = 'Approved' 
                     ORDER BY r.created_at DESC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-check-circle"></i> Verified Disaster Reports</h2>
  <p>View reports that have been reviewed and verified by the administration.</p>
</div>

<div class="card">
  <h3>Verified Reports (<?= $res->num_rows ?>)</h3>
  <div class="grid three-col-responsive">
    <?php if ($res->num_rows > 0): ?>
      <?php while ($r = $res->fetch_assoc()): ?>
        <div class="report-card">
          <h4><?= htmlspecialchars($r['disaster_type']) ?> - <?= htmlspecialchars($r['location']) ?></h4>
          <p class="report-description"><?= htmlspecialchars(substr($r['description'], 0, 100)) ?>...</p>
          <p>
            <span class="status-badge status-approved"><?= htmlspecialchars($r['status']) ?></span>
            <small>by <?= htmlspecialchars($r['user_name'] ?? 'Guest') ?></small>
          </p>
          <?php if (!empty($r['image'])): ?>
            <div class="report-image-preview">
              <a href="/DPIH/uploads/<?= htmlspecialchars($r['image']) ?>" target="_blank">View Image</a>
            </div>
          <?php endif; ?>
          <small>Reported: <?= $r['created_at'] ?></small>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No verified reports available at this time.</p>
    <?php endif; ?>
  </div>
</div>

<style>
  .grid.three-col-responsive {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
  }
  .report-card {
    border: 1px solid #eee;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }
  .report-card h4 {
    margin-top: 0;
    font-size: 1.1em;
    color: var(--danger-color);
  }
  .report-description {
    font-style: italic;
    color: #555;
    margin-bottom: 10px;
  }
  .report-image-preview a {
    display: block;
    margin-bottom: 10px;
    color: var(--primary-color);
    font-size: 0.9em;
  }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>