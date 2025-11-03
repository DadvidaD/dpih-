<?php
// FILE: user/guides.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_login();

// Fetch all guides
$res = $conn->query("SELECT * FROM guides ORDER BY category ASC, title ASC");

// Group guides by category
$guides_by_category = [];
while ($g = $res->fetch_assoc()) {
    $guides_by_category[$g['category']][] = $g;
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-book"></i> Disaster Preparedness Guides</h2>
  <p>Essential safety and survival guides for various disaster scenarios.</p>
</div>

<div class="guides-container">
  <?php if (!empty($guides_by_category)): ?>
    <?php foreach ($guides_by_category as $category => $guides): ?>
      <div class="card guide-category">
        <h3><i class="fas fa-folder"></i> <?= htmlspecialchars($category) ?></h3>
        <div class="guide-list">
          <?php foreach ($guides as $g): ?>
            <div class="guide-item" onclick="document.getElementById('guide-<?= $g['id'] ?>').classList.toggle('open')">
              <div class="guide-title">
                <strong><?= htmlspecialchars($g['title']) ?></strong>
                <i class="fas fa-chevron-down"></i>
              </div>
              <div class="guide-content" id="guide-<?= $g['id'] ?>">
                <hr>
                <p><?= nl2br(htmlspecialchars($g['content'])) ?></p>
                <small>Last Updated: <?= $g['updated_at'] ?? $g['uploaded_at'] ?></small>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="card"><p>No preparedness guides are available at this time.</p></div>
  <?php endif; ?>
</div>

<style>
  .guide-category {
    margin-bottom: 20px;
    padding: 20px;
  }
  .guide-item {
    border: 1px solid #eee;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.2s;
  }
  .guide-item:hover {
    background-color: #f9f9f9;
  }
  .guide-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .guide-title .fa-chevron-down {
    transition: transform 0.3s;
  }
  .guide-item.open .guide-title .fa-chevron-down {
    transform: rotate(180deg);
  }
  .guide-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
  }
  .guide-item.open .guide-content {
    max-height: 1000px; /* Adjust as needed */
    transition: max-height 0.3s ease-in;
  }
  .guide-content p {
    white-space: pre-wrap;
  }
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>