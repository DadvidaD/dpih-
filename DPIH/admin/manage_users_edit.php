<?php
// FILE: admin/manage_users_edit.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: manage_users.php");
  exit();
}
$user_id = intval($_GET['id']);

// Fetch main user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
  echo "<div class='card'><p>User not found.</p></div>";
  exit;
}

// Fetch emergency info
$stmt = $conn->prepare("SELECT * FROM user_emergency_info WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();
$stmt->close();

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-id-card"></i> User Details</h2>
  <p>Account and emergency info for <strong><?= htmlspecialchars($user['name']) ?></strong></p>
</div>

<div class="grid two-col">
  <!-- User Info -->
  <div class="card">
    <h3>👤 Account Information</h3>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
    <p><strong>Registered:</strong> <?= htmlspecialchars($user['created_at']) ?></p>
  </div>

  <!-- Emergency Info -->
  <div class="card">
    <h3>🆘 Emergency Information</h3>

    <?php if ($info): ?>
      <h4>Emergency Contacts</h4>
      <ul>
        <?php if ($info['emergency_contact_name_1']): ?>
          <li><strong><?= htmlspecialchars($info['emergency_contact_name_1']) ?>:</strong> <?= htmlspecialchars($info['emergency_contact_phone_1']) ?></li>
        <?php endif; ?>
        <?php if ($info['emergency_contact_name_2']): ?>
          <li><strong><?= htmlspecialchars($info['emergency_contact_name_2']) ?>:</strong> <?= htmlspecialchars($info['emergency_contact_phone_2']) ?></li>
        <?php endif; ?>
      </ul>

      <h4>Medical Information</h4>
      <p><strong>Allergies:</strong><br><?= nl2br(htmlspecialchars($info['medical_allergies'] ?? 'None')) ?></p>
      <p><strong>Conditions:</strong><br><?= nl2br(htmlspecialchars($info['medical_conditions'] ?? 'None')) ?></p>
      <p><strong>Medications:</strong><br><?= nl2br(htmlspecialchars($info['medical_medications'] ?? 'None')) ?></p>
      <small><em>Last updated: <?= htmlspecialchars($info['updated_at']) ?></em></small>
    <?php else: ?>
      <p>No emergency information provided by this user.</p>
    <?php endif; ?>
  </div>
</div>

<div style="margin-top:20px;">
  <a href="manage_users.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Users</a>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>
