<?php
// FILE: admin/manage_users.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';

// Fetch all users
$result = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");
?>

<div class="card header-card">
  <h2><i class="fas fa-users"></i> Manage Users</h2>
  <p>View user profiles, including their emergency contact and medical information.</p>
</div>

<div class="card table-card">
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Registered</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars(ucfirst($row['role'])) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td>
          <a href="manage_users_edit.php?id=<?= $row['id'] ?>" class="btn btn-small btn-primary">
            <i class="fas fa-id-card"></i> View Profile
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>
