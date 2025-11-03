<?php
// FILE: user/contacts.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

// Fetch all emergency contacts
$res = $conn->query("SELECT * FROM emergency_contacts ORDER BY agency_name ASC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-headset"></i> Emergency Contacts & Hotlines</h2>
  <p>A list of essential contact numbers for various emergency and disaster response agencies.</p>
</div>

<div class="card">
  <h3>Contact List (<?= $res->num_rows ?>)</h3>
  <div class="table-wrap">
    <table class="table striped-table">
      <thead>
        <tr>
          <th>Agency Name</th>
          <th>Contact Number</th>
          <th>Address / Location</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($c = $res->fetch_assoc()): ?>
          <tr>
            <td><strong><?= htmlspecialchars($c['agency_name']) ?></strong></td>
            <td>
              <a href="tel:<?= htmlspecialchars($c['contact_number']) ?>">
                <?= htmlspecialchars($c['contact_number']) ?>
              </a>
            </td>
            <td><?= htmlspecialchars($c['address']) ?></td>
          </tr>
        <?php endwhile; ?>
        <?php if ($res->num_rows === 0): ?>
          <tr><td colspan="3">No emergency contacts listed.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
  .striped-table tbody tr:nth-child(odd) {
    background-color: #f7f7f7;
  }
  .striped-table a {
    color: var(--success-color);
    font-weight: bold;
    text-decoration: none;
  }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>