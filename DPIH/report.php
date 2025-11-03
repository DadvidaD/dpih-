<?php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('user');

$err = '';
$success = '';
if (isset($_POST['submit_report'])) {
    $user_id = $_SESSION['user_id'];
    $disaster_type = $_POST['disaster_type'];
    $location = $conn->real_escape_string($_POST['location']);
    $description = $conn->real_escape_string($_POST['description']);
    $image_name = '';

    if (!empty($_FILES['image']['name'])) {
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/DPIH/uploads/';
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, $target_dir . $image_name);
    }

    $stmt = $conn->prepare("INSERT INTO reports (user_id, disaster_type, location, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $disaster_type, $location, $description, $image_name);
    if ($stmt->execute()) {
        $success = "Report submitted successfully.";
    } else {
        $err = "Error submitting report.";
    }
    $stmt->close();
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>
<div class="card form-card">
  <h2>Submit Community Report</h2>
  <?php if ($err): ?><div class="alert"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

  <form class="form" method="POST" enctype="multipart/form-data">
    <label>Disaster Type</label>
    <select name="disaster_type" required>
      <option value="">Select</option>
      <option value="Flood">Flood</option>
      <option value="Fire">Fire</option>
      <option value="Earthquake">Earthquake</option>
      <option value="Typhoon">Typhoon</option>
      <option value="Landslide">Landslide</option>
    </select>

    <label>Location</label>
    <input type="text" name="location" required placeholder="e.g. Brgy. Mabini, Batangas">

    <label>Description</label>
    <textarea name="description" rows="5" required></textarea>

    <label>Image (optional)</label>
    <input type="file" name="image" accept="image/*">

    <div class="form-actions">
      <button class="btn" type="submit" name="submit_report">Submit Report</button>
    </div>
  </form>
</div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>
