<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DPIH - Disaster Preparedness & Information Hub</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="landing-page">

  <header>
    <h1 onclick="window.location.href='index.php'">
      <i class="fas fa-shield-alt"></i> DPIH
    </h1>

    <div class="nav-buttons">
      <?php if (!$isLoggedIn): ?>
        <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login Account</a>
        <a href="register.php" class="register-btn"><i class="fa-solid fa-user-plus"></i> Register Account</a>
      <?php else: ?>
        <?php if ($userRole === 'admin'): ?>
      
           <a href="admin/dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <?php elseif ($userRole === 'user'): ?>
          <a href="user/home.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </header>

  <main>
    <h2>Disaster Preparedness & Information Hub (DPIH)</h2>
    <p>
      The <strong>DPIH</strong> is a centralized platform built to strengthen community preparedness, 
      disaster awareness, and emergency response coordination.
      It provides timely updates, maps of evacuation centers, 
      and serves as a bridge between citizens and local authorities during crises.
    </p>

    <div class="section">
      <h3>System Purpose</h3>
      <ul>
        <li>Deliver real-time alerts and disaster information to the public.</li>
        <li>Assist users in finding the nearest safe evacuation centers.</li>
        <li>Centralize disaster-related data for improved coordination.</li>
        <li>Promote proactive disaster risk reduction practices.</li>
      </ul>
    </div>

    <div class="section">
      <h3>System Objectives</h3>
  
       <ul>
        <li>Enhance community preparedness and disaster awareness.</li>
        <li>Improve coordination between citizens and authorities.</li>
        <li>Provide accessible, accurate disaster data and communication tools.</li>
        <li>Support quick and organized emergency response efforts.</li>
      </ul>
    </div>

    <div class="section">
      <h3>What This System Is Used For</h3>
      <ul>
        <li>Monitoring 
        and reporting disaster events.</li>
        <li>Tracking evacuation centers and their capacities.</li>
        <li>Disseminating safety instructions and alerts.</li>
        <li>Providing a unified disaster management information hub.</li>
      </ul>
    </div>
  </main>

  <footer>
    &copy;
    <?php echo date('Y'); ?> DPIH - Disaster Preparedness & Information Hub. All Rights Reserved.
  </footer>

</body>
</html>