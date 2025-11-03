<?php
session_start();
include 'includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $name, $email, $hashed);
            if ($stmt->execute()) {
                $success = "Account created successfully! You can now log in.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DPIH - Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      display: flex;
      height: 100vh;
    }
    .left {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #f8f9fb;
    }
    .right {
      flex: 1;
      background: linear-gradient(135deg, #0d47a1, #1565c0);
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: left;
      padding: 40px;
      flex-direction: column;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 18px;
      cursor: pointer;
    }
    .brand img {
      width: 90px;
      height: 90px;
      object-fit: contain;
    }
    .brand h1 {
      font-size: 1.9rem;
      font-weight: 800;
      line-height: 1.3;
      margin: 0;
      text-transform: uppercase;
    }
    .register-box {
      background: white;
      padding: 40px 50px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }
    h2 {
      margin-bottom: 25px;
      font-weight: 700;
      color: #111;
    }
    label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      text-align: left;
    }
    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 18px;
      border-radius: 6px;
      border: 1px solid #ddd;
      font-size: 1rem;
      background: #f7f9fc;
    }
    input:focus {
      border-color: #1976d2;
      outline: none;
      box-shadow: 0 0 0 2px rgba(25,118,210,0.2);
    }
    .btn {
      width: 100%;
      background: #1e5ef2;
      color: white;
      border: none;
      border-radius: 25px;
      padding: 12px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .btn:hover {
      background: #0d47a1;
    }
    .error {
      color: #c62828;
      text-align: center;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }
    .success {
      color: #1b5e20;
      text-align: center;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }
    .login-link {
      margin-top: 18px;
      font-size: 0.9rem;
      color: #555;
    }
    .login-link a {
      color: #0d47a1;
      text-decoration: none;
      font-weight: 600;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="left">
    <div class="register-box">
      <h2>Create Account</h2>
      <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <?php if ($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

      <form method="POST">
        <label for="name">Full Name</label>
        <input type="text" name="name" required>

        <label for="email">Email</label>
        <input type="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" name="password" required>

        <label for="confirm">Confirm Password</label>
        <input type="password" name="confirm" required>

        <button type="submit" class="btn">Register</button>
      </form>

      <div class="login-link">
        Already have an account? <a href="login.php">Sign in</a>
      </div>
    </div>
  </div>

  <div class="right">
    <div class="brand" onclick="window.location.href='index.php'">
      <img src="assets/shield.png" alt="DPIH Logo">
      <h1>Disaster Preparedness<br>Information Hub</h1>
    </div>
  </div>
</body>
</html>
