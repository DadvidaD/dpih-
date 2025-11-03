<?php
// FILE: includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath = '/DPIH';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>DPIH - Disaster Preparedness Information Hub</title>
  <link rel="stylesheet" href="<?= $basePath ?>/assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="layout">
  <!-- ===== SIDEBAR ===== -->
  <div class="sidebar">
    <div>
      <div class="sidebar-header">
        <img src="<?= $basePath ?>/assets/shield.png" class="sidebar-logo" alt="DPIH Logo">
        <!-- ✅ Only DPIH text is clickable -->
        <a href="<?= $basePath ?>/index.php" class="sidebar-title" style="text-decoration:none; color:inherit;">DPIH</a>
      </div>

      <div class="sidebar-menu">
        <?php if ($_SESSION['role'] === 'admin'): ?>
          <a href="<?= $basePath ?>/admin/dashboard.php"><i class="fas fa-gauge"></i> Dashboard</a>
          <a href="<?= $basePath ?>/admin/manage_reports.php"><i class="fas fa-flag"></i> Reports</a>
          <a href="<?= $basePath ?>/admin/manage_users.php"><i class="fas fa-users"></i> Users</a>
          <a href="<?= $basePath ?>/admin/manage_alerts.php"><i class="fas fa-bullhorn"></i> Alerts</a>
          <a href="<?= $basePath ?>/admin/manage_guides.php"><i class="fas fa-book"></i> Guides</a>
          <a href="<?= $basePath ?>/admin/manage_centers.php"><i class="fas fa-warehouse"></i> Centers</a>
          <a href="<?= $basePath ?>/admin/manage_contacts.php"><i class="fas fa-headset"></i> Contacts</a>
          <a href="<?= $basePath ?>/admin/analytics.php"><i class="fas fa-chart-line"></i> Analytics</a>
        <?php else: ?>
          <a href="<?= $basePath ?>/user/home.php"><i class="fas fa-house"></i> Home</a>
          <a href="<?= $basePath ?>/user/alerts.php"><i class="fas fa-bullhorn"></i> Alerts</a>
          <a href="<?= $basePath ?>/user/guides.php"><i class="fas fa-book"></i> Guides</a>
          <a href="<?= $basePath ?>/user/contacts.php"><i class="fas fa-headset"></i> Emergency Lines</a>
          <a href="<?= $basePath ?>/user/report.php"><i class="fas fa-flag"></i> Report</a>
          <a href="<?= $basePath ?>/user/profile.php"><i class="fas fa-id-card"></i> Profile (Emergency Info)</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="sidebar-footer">
      <div class="role-label"><?= htmlspecialchars($_SESSION['role'] ?? 'guest') ?></div>
      <a href="<?= $basePath ?>/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>

  <!-- ===== MAIN CONTENT ===== -->
  <div class="main-content">
