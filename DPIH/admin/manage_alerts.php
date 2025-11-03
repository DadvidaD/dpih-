<?php
// FILE: admin/manage_alerts.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

$success_msg = '';
if (isset($_SESSION['flash_success'])) {
    $success_msg = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
$err = '';
$edit_alert = null;

// --- 1. HANDLE ADD ALERT ---
if (isset($_POST['add_alert'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $level = $_POST['level'];
    $posted_by = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT INTO alerts (title, description, level, posted_by) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $title, $description, $level, $posted_by);
    if ($stmt->execute()) {
        $_SESSION['flash_success'] = "New alert posted successfully.";
    } else {
        $err = "Failed to post alert.";
    }
    $stmt->close();
    header("Location: /DPIH/admin/manage_alerts.php");
    exit();
}

// --- 2. HANDLE DELETE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM alerts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Alert deleted successfully.";
    header("Location: /DPIH/admin/manage_alerts.php");
    exit();
}

// --- 3. HANDLE EDIT (Fetch) ---
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM alerts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_alert = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- 4. HANDLE UPDATE (Save) ---
if (isset($_POST['update_alert'])) {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $description = $_POST['description'];
    $level = $_POST['level'];
    
    $stmt = $conn->prepare("UPDATE alerts SET title=?, description=?, level=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $description, $level, $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Alert updated successfully.";
    header("Location: /DPIH/admin/manage_alerts.php");
    exit();
}

// --- 5. FETCH ALL ALERTS ---
$res = $conn->query("SELECT a.*, u.name as admin_name 
                     FROM alerts a 
                     LEFT JOIN users u ON a.posted_by = u.id 
                     ORDER BY a.created_at DESC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-bullhorn"></i> Manage Disaster Alerts</h2>
  <p>Post, edit, and manage public disaster announcements.</p>
</div>

<div class="card" style="margin-bottom: 20px;">
    <h3><?= $edit_alert ? 'Edit Alert' : 'Post New Alert' ?></h3>
    
    <?php if ($success_msg): ?><div class="success"><?= htmlspecialchars($success_msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <form class="form" method="POST">
        <?php if ($edit_alert): ?>
            <input type="hidden" name="id" value="<?= $edit_alert['id'] ?>">
        <?php endif; ?>
        
        <label>Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($edit_alert['title'] ?? '') ?>" required>
        
        <label>Severity Level</label>
        <select name="level" required>
            <option value="Low" <?= ($edit_alert['level'] ?? '') === 'Low' ? 'selected' : '' ?>>Low</option>
            <option value="Medium" <?= ($edit_alert['level'] ?? '') === 'Medium' ? 'selected' : '' ?>>Medium</option>
            <option value="High" <?= ($edit_alert['level'] ?? '') === 'High' ? 'selected' : '' ?>>High</option>
        </select>
        
        <label>Description</label>
        <textarea name="description" rows="5" required><?= htmlspecialchars($edit_alert['description'] ?? '') ?></textarea>
        
        <div class="form-actions">
            <?php if ($edit_alert): ?>
                <button class="btn btn-primary" name="update_alert" type="submit">Update Alert</button>
                <a class="text-link" href="/DPIH/admin/manage_alerts.php">Cancel Edit</a>
            <?php else: ?>
                <button class="btn btn-primary" name="add_alert" type="submit">Post Alert</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
  <h3>Existing Alerts</h3>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Level</th>
          <th>Title</th>
          <th>Posted By</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($a = $res->fetch_assoc()): ?>
          <tr>
            <td>
              <span class="status-badge status-<?= strtolower(htmlspecialchars($a['level'])) ?>">
                <?= htmlspecialchars($a['level']) ?>
              </span>
            </td>
            <td><?= htmlspecialchars($a['title']) ?></td>
            <td><?= htmlspecialchars($a['admin_name']) ?></td>
            <td><?= $a['created_at'] ?></td>
            <td class="actions-inline">
              <a class="text-link" href="?edit=<?= $a['id'] ?>"><i class="fas fa-edit"></i> Edit</a> 
              <span style="color:#ccc;">|</span>
              <a class="text-link danger" href="?delete=<?= $a['id'] ?>" onclick="return confirm('Delete this alert?')">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if ($res->num_rows === 0): ?>
          <tr><td colspan="5">No alerts found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>