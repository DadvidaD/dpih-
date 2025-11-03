<?php
// FILE: user/profile.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

// Fetch existing info (if any)
$stmt = $conn->prepare("SELECT * FROM user_emergency_info WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ec1 = $_POST['emergency_contact_name_1'] ?? '';
  $ep1 = $_POST['emergency_contact_phone_1'] ?? '';
  $ec2 = $_POST['emergency_contact_name_2'] ?? '';
  $ep2 = $_POST['emergency_contact_phone_2'] ?? '';
  $allergies = $_POST['medical_allergies'] ?? '';
  $conditions = $_POST['medical_conditions'] ?? '';
  $meds = $_POST['medical_medications'] ?? '';

  if ($info) {
    $stmt = $conn->prepare("UPDATE user_emergency_info SET 
      emergency_contact_name_1=?, emergency_contact_phone_1=?, 
      emergency_contact_name_2=?, emergency_contact_phone_2=?, 
      medical_allergies=?, medical_conditions=?, medical_medications=? 
      WHERE user_id=?");
    $stmt->bind_param("sssssssi", $ec1, $ep1, $ec2, $ep2, $allergies, $conditions, $meds, $user_id);
  } else {
    $stmt = $conn->prepare("INSERT INTO user_emergency_info 
      (user_id, emergency_contact_name_1, emergency_contact_phone_1, emergency_contact_name_2, emergency_contact_phone_2, medical_allergies, medical_conditions, medical_medications)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $user_id, $ec1, $ep1, $ec2, $ep2, $allergies, $conditions, $meds);
  }
  $stmt->execute();
  $stmt->close();
  header("Location: profile.php?saved=1");
  exit;
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card">
  <h2><i class="fas fa-id-card"></i> Emergency Profile Information</h2>
  <p>Provide essential contact and medical details to assist first responders in case of emergency.</p>

  <form method="POST" class="form">
    <h3>🧍 Emergency Contacts</h3>
    <label>Primary Contact Name</label>
    <input type="text" name="emergency_contact_name_1" value="<?= htmlspecialchars($info['emergency_contact_name_1'] ?? '') ?>">

    <label>Primary Contact Phone</label>
    <input type="text" name="emergency_contact_phone_1" value="<?= htmlspecialchars($info['emergency_contact_phone_1'] ?? '') ?>">

    <label>Secondary Contact Name</label>
    <input type="text" name="emergency_contact_name_2" value="<?= htmlspecialchars($info['emergency_contact_name_2'] ?? '') ?>">

    <label>Secondary Contact Phone</label>
    <input type="text" name="emergency_contact_phone_2" value="<?= htmlspecialchars($info['emergency_contact_phone_2'] ?? '') ?>">

    <h3>💊 Medical Information</h3>
    <label>Allergies</label>
    <textarea name="medical_allergies"><?= htmlspecialchars($info['medical_allergies'] ?? '') ?></textarea>

    <label>Pre-existing Conditions</label>
    <textarea name="medical_conditions"><?= htmlspecialchars($info['medical_conditions'] ?? '') ?></textarea>

    <label>Essential Medications</label>
    <textarea name="medical_medications"><?= htmlspecialchars($info['medical_medications'] ?? '') ?></textarea>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Information</button>
    </div>
  </form>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>
