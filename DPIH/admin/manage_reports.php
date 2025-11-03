<?php
// FILE: admin/manage_reports.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

$success_msg = '';
if (isset($_SESSION['flash_success'])) {
    $success_msg = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

// --- 1. HANDLE STATUS UPDATE ---
if (isset($_POST['update_status'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status']; 
    $allowed_statuses = ['Pending', 'Approved', 'Rejected'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE reports SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_success'] = "Report #" . $id . " status updated to " . $status;
    }
    header("Location: /DPIH/admin/manage_reports.php");
    exit();
}

// --- 2. HANDLE DELETE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete associated image file
    $stmt_img = $conn->prepare("SELECT image FROM reports WHERE id=?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $img_res = $stmt_img->get_result();
    if ($img_res->num_rows > 0) {
        $img_file = $img_res->fetch_assoc()['image'];
        if (!empty($img_file)) {
            $filepath = $_SERVER['DOCUMENT_ROOT'] . '/DPIH/uploads/' . $img_file;
            if (file_exists($filepath)) unlink($filepath);
        }
    }
    $stmt_img->close();

    $stmt = $conn->prepare("DELETE FROM reports WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['flash_success'] = "Report deleted successfully.";
    header("Location: /DPIH/admin/manage_reports.php");
    exit();
}

// --- 3. FETCH ALL REPORTS ---
$res = $conn->query("SELECT r.*, u.name as user_name 
                     FROM reports r 
                     LEFT JOIN users u ON r.user_id = u.id 
                     ORDER BY r.created_at DESC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-flag"></i> Manage User Reports</h2>
  <p>Review, verify, and manage incoming disaster reports from users.</p>
</div>

<?php if ($success_msg): ?>
  <div class="success"><?= htmlspecialchars($success_msg) ?></div>
<?php endif; ?>

<div class="card">
  <h3>All Disaster Reports (<?= $res->num_rows ?>)</h3>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Type</th>
          <th>Location</th>
          <th>User</th>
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
            <td><?= htmlspecialchars($r['user_name'] ?? 'Guest') ?></td>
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
                <a class="text-link" href="/DPIH/map.php?id=<?= $r['id'] ?>" target="_blank">
                  <i class="fas fa-map-pin"></i> Location
                </a>
                <span style="color:#ccc;">|</span>
              <?php endif; ?>

              <button class="text-link" 
                      onclick="alert('Description:\n<?= htmlspecialchars($r['description']) ?>\n\nLatitude: <?= htmlspecialchars(isset($r['latitude']) ? $r['latitude'] : 'N/A') ?>\nLongitude: <?= htmlspecialchars(isset($r['longitude']) ? $r['longitude'] : 'N/A') ?>\n\nImage: <?= !empty($r['image']) ? 'Viewable in uploads/' . htmlspecialchars($r['image']) : 'N/A' ?>')">
                <i class="fas fa-eye"></i> Details
              </button>
              
              <form method="POST" class="inline-form" onchange="this.submit()">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <input type="hidden" name="update_status" value="1">
                <select name="status" class="status-select">
                  <option value="Pending" <?= $r['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="Approved" <?= $r['status'] == 'Approved' ? 'selected' : '' ?>>Approved</option>
                  <option value="Rejected" <?= $r['status'] == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
              </form>
              
              <span style="color:#ccc;">|</span>
              <a class="text-link danger" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete this report?')">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if ($res->num_rows === 0): ?>
          <tr><td colspan="7">No reports found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
  .status-select { padding: 5px; border-radius: 4px; border: 1px solid #ccc; }
  .inline-form { display: inline-block; margin-left: 10px; }
  .status-badge.status-pending { background-color: var(--warning-color); }
  .status-badge.status-approved { background-color: var(--success-color); }
  .status-badge.status-rejected { background-color: var(--danger-color); }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>