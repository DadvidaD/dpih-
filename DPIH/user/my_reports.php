<?php
// FILE: user/my_reports.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

// Fetch all reports submitted by the current user
$stmt = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-history"></i> My Submitted Reports</h2>
  <p>View the status and details of the disaster reports you have submitted.</p>
</div>

<div class="card">
  <h3>Your Reports (<?= $res->num_rows ?>)</h3>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Type</th>
          <th>Location</th>
          <th>Reported At</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($r = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['disaster_type']) ?></td>
            <td><?= htmlspecialchars($r['location']) ?></td>
            <td><?= $r['created_at'] ?></td>
            <td>
              <span class="status-badge status-<?= strtolower(htmlspecialchars($r['status'])) ?>">
                <?= htmlspecialchars($r['status']) ?>
              </span>
            </td>
            <td class="actions-inline">
              <?php 
              $has_location = isset($r['latitude']) && isset($r['longitude']) && !empty($r['latitude']) && !empty($r['longitude']);
              if ($has_location): 
              ?>
                <a class="text-link" href="/DPIH/map.php?id=<?= $r['id'] ?>">
                  <i class="fas fa-map-pin"></i> View Location
                </a>
              <?php else: ?>
                <span class="text-link" style="color:#999;">No Map Data</span>
              <?php endif; ?>
              
              <span style="color:#ccc;">|</span>
              
              <button class="text-link" 
                      onclick="alert('Description:\n<?= htmlspecialchars($r['description']) ?>\n\nLatitude: <?= htmlspecialchars(isset($r['latitude']) ? $r['latitude'] : 'N/A') ?>\nLongitude: <?= htmlspecialchars(isset($r['longitude']) ? $r['longitude'] : 'N/A') ?>\n\nImage: <?= !empty($r['image']) ? 'Viewable in uploads/' . htmlspecialchars($r['image']) : 'N/A' ?>')">
                <i class="fas fa-eye"></i> Details
              </button>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if ($res->num_rows === 0): ?>
          <tr><td colspan="6">You have not submitted any reports yet. <a href="report.php">Submit one now.</a></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
  .status-badge.status-pending { background-color: var(--warning-color); }
  .status-badge.status-approved { background-color: var(--success-color); }
  .status-badge.status-rejected { background-color: var(--danger-color); }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>