<?php
// FILE: admin/manage_contacts.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

$success_msg = '';
if (isset($_SESSION['flash_success'])) {
    $success_msg = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
$edit_contact = null;

// --- 1. HANDLE ADD ---
if (isset($_POST['add_contact'])) {
    $agency = $_POST['agency_name'];
    $number = $_POST['contact_number'];
    $address = $_POST['address'];
    
    $stmt = $conn->prepare("INSERT INTO emergency_contacts (agency_name, contact_number, address) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $agency, $number, $address);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Contact added successfully.";
    header("Location: /DPIH/admin/manage_contacts.php");
    exit();
}

// --- 2. HANDLE DELETE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM emergency_contacts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Contact deleted successfully.";
    header("Location: /DPIH/admin/manage_contacts.php");
    exit();
}

// --- 3. HANDLE EDIT (Fetch) ---
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM emergency_contacts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_contact = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- 4. HANDLE UPDATE (Save) ---
if (isset($_POST['update_contact'])) {
    $id = intval($_POST['id']);
    $agency = $_POST['agency_name'];
    $number = $_POST['contact_number'];
    $address = $_POST['address'];
    
    $stmt = $conn->prepare("UPDATE emergency_contacts SET agency_name=?, contact_number=?, address=? WHERE id=?");
    $stmt->bind_param("sssi", $agency, $number, $address, $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Contact updated successfully.";
    header("Location: /DPIH/admin/manage_contacts.php");
    exit();
}

// --- 5. FETCH ALL CONTACTS ---
$res = $conn->query("SELECT * FROM emergency_contacts ORDER BY agency_name ASC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card">
  <h2>Manage Emergency Contacts</h2>
  
  <?php if ($success_msg): ?><div class="success"><?= htmlspecialchars($success_msg) ?></div><?php endif; ?>

  <h3><?= $edit_contact ? 'Edit Contact' : 'Add New Contact' ?></h3>
  <form class="form" method="POST">
    <?php if ($edit_contact): ?>
      <input type="hidden" name="id" value="<?= $edit_contact['id'] ?>">
    <?php endif; ?>
    
    <div class="grid two-col">
      <div>
        <label>Agency Name</label>
        <input type="text" name="agency_name" value="<?= htmlspecialchars($edit_contact['agency_name'] ?? '') ?>" required>
      </div>
      <div>
        <label>Contact Number</label>
        <input type="text" name="contact_number" value="<?= htmlspecialchars($edit_contact['contact_number'] ?? '') ?>" required>
      </div>
    </div>
    <label>Address / Location</label>
    <input type="text" name="address" value="<?= htmlspecialchars($edit_contact['address'] ?? '') ?>">
    
    <div class="form-actions">
      <?php if ($edit_contact): ?>
        <button class="btn" name="update_contact" type="submit">Update Contact</button>
        <a class="text-link" href="/DPIH/admin/manage_contacts.php">Cancel Edit</a>
      <?php else: ?>
        <button class="btn" name="add_contact" type="submit">Add Contact</button>
      <?php endif; ?>
    </div>
  </form>

  <hr>

  <h3>Existing Contacts</h3>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Agency</th>
          <th>Contact Number</th>
          <th>Address</th>
          <th>Last Updated</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($c = $res->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($c['agency_name']) ?></td>
            <td><?= htmlspecialchars($c['contact_number']) ?></td>
            <td><?= htmlspecialchars($c['address']) ?></td>
            <td><?= $c['updated_at'] ?></td>
            <td>
              <a class="text-link" href="?edit=<?= $c['id'] ?>"><i class="fas fa-edit"></i> Edit</a> |
              <a class="text-link danger" href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete this contact?')">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        <?php if ($res->num_rows === 0): ?>
          <tr><td colspan="5">No contacts found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>