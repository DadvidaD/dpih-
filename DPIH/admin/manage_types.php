<?php
// FILE: admin/manage_types.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

$success_msg = '';
if (isset($_SESSION['flash_success'])) {
    $success_msg = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
$err = '';
$edit_type = null;

// --- 1. HANDLE ADD ---
if (isset($_POST['add_type'])) {
    $name = trim($_POST['name'] ?? '');
    $icon = trim($_POST['icon_class'] ?? '');

    try {
        $stmt = $conn->prepare("INSERT INTO disaster_types (name, icon_class) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $icon);
        $stmt->execute();
        $stmt->close();

        $_SESSION['flash_success'] = "Disaster type '" . htmlspecialchars($name) . "' added.";
    } catch (Exception $e) {
        $err = "Error: This type may already exist or input is invalid.";
    }
    header("Location: /DPIH/admin/manage_types.php");
    exit();
}

// --- 2. HANDLE DELETE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM disaster_types WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Disaster type deleted.";
    header("Location: /DPIH/admin/manage_types.php");
    exit();
}

// --- 3. HANDLE EDIT (Fetch) ---
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM disaster_types WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_type = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- 4. HANDLE UPDATE (Save) ---
if (isset($_POST['update_type'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name'] ?? '');
    $icon = trim($_POST['icon_class'] ?? '');
    $stmt = $conn->prepare("UPDATE disaster_types SET name=?, icon_class=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $icon, $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Disaster type updated.";
    header("Location: /DPIH/admin/manage_types.php");
    exit();
}

// --- 5. FETCH ALL ---
$res = $conn->query("SELECT * FROM disaster_types ORDER BY name ASC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card">
  <h2>Manage Disaster Types</h2>
  <p>Manage the categories users can select when submitting reports. Find icons at Font Awesome.</p>
  
  <?php if ($success_msg): ?><div class="success"><?= htmlspecialchars($success_msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert"><?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div class="grid two-col-form">
    <div class="card card-light">
      <h3><?= $edit_type ? 'Edit Type' : 'Add New Type' ?></h3>
      <form class="form" method="POST">
        <?php if ($edit_type): ?>
          <input type="hidden" name="id" value="<?= (int)$edit_type['id'] ?>">
        <?php endif; ?>
        
        <label>Type Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($edit_type['name'] ?? '') ?>" required>
        
        <label>Font Awesome Icon Class (e.g., fas fa-water)</label>
        <input type="text" name="icon_class" value="<?= htmlspecialchars($edit_type['icon_class'] ?? 'fas fa-exclamation-triangle') ?>">
        
        <div class="form-actions">
          <?php if ($edit_type): ?>
            <button class="btn" name="update_type" type="submit">Update Type</button>
            <a class="text-link" href="/DPIH/admin/manage_types.php">Cancel Edit</a>
          <?php else: ?>
            <button class="btn" name="add_type" type="submit">Add Type</button>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card card-light">
      <h3>Existing Types</h3>
      <div class="table-wrap-simple">
        <table class="table">
          <thead>
            <tr>
              <th>Icon</th>
              <th>Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res && $res->num_rows > 0): ?>
              <?php while ($t = $res->fetch_assoc()): ?>
                <tr>
                  <td><i class="<?= htmlspecialchars($t['icon_class']) ?>"></i></td>
                  <td><?= htmlspecialchars($t['name']) ?></td>
                  <td>
                    <a class="text-link" href="?edit=<?= (int)$t['id'] ?>"><i class="fas fa-edit"></i></a>
                    <a class="text-link danger" href="?delete=<?= (int)$t['id'] ?>" onclick="return confirm('Delete this type?')">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="3">No types found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>
