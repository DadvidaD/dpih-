<?php
// FILE: admin/analytics.php
include $_SERVER['DOCUMENT_ROOT'] .
'/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

$error_msg = null;
$counts = [
    'alerts' => 0,
    'reports_total' => 0,
    'guides' => 0,
    'users' => 0
];
try {
    $counts['alerts'] = $conn->query("SELECT COUNT(*) AS c FROM alerts")->fetch_assoc()['c'] ?? 0;
    $counts['reports_total'] = $conn->query("SELECT COUNT(*) AS c FROM reports")->fetch_assoc()['c'] ?? 0;
    $counts['guides'] = $conn->query("SELECT COUNT(*) AS c FROM guides")->fetch_assoc()['c'] ?? 0;
    $counts['users'] = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='user'")->fetch_assoc()['c'] ?? 0;

    $report_status = [];
    $q1 = $conn->query("SELECT status, COUNT(*) AS c FROM reports GROUP BY status");
    while ($row = $q1->fetch_assoc()) $report_status[$row['status']] = $row['c'];
    $report_types = [];
    $q2 = $conn->query("SELECT disaster_type, COUNT(*) AS c FROM reports GROUP BY disaster_type");
    while ($row = $q2->fetch_assoc()) $report_types[$row['disaster_type']] = $row['c'];

} catch (Exception $e) {
    error_log("Analytics error: " . $e->getMessage());
    $error_msg = "Unable to load analytics data.";
}

/**
 * ✅ DOCX EXPORT - With shield logo and DPIH beside it
 */
if (isset($_GET['export']) && $_GET['export'] === 'reports') {
    $autoloadPath = $_SERVER['DOCUMENT_ROOT'] .
    '/DPIH/vendor/autoload.php';
    if (!file_exists($autoloadPath)) {
        http_response_code(500);
        echo "Word export dependency missing. Please run: composer require phpoffice/phpword";
        exit();
    }

    require_once $autoloadPath;
    $phpWord = new \PhpOffice\PhpWord\PhpWord();
    $section = $phpWord->addSection();

    // === HEADER (Shield logo + DPIH beside it) ===
    $headerTable = $section->addTable(['alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER]);
    $headerTable->addRow();

    // 🛡️ Path to shield logo
    $shieldPath = $_SERVER['DOCUMENT_ROOT'] . '/DPIH/assets/shield.png';
    // <-- place your logo here

    // Left cell: Shield logo
    if (file_exists($shieldPath)) {
        $headerTable->addCell(2000)->addImage($shieldPath, [
            'width' => 100,
            'height' => 100,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);
    } else {
        $headerTable->addCell(2000)->addText('[Shield Missing]', ['italic' => true, 'color' => '999999']);
    }

    // Right cell: DPIH text beside logo
    $cell = $headerTable->addCell(8000);
    $cell->addText('D P I H', [
        'bold' => true,
        'size' => 26,
        'color' => '0d47a1',
        'name' => 'Calibri'
    ], ['alignment' => 'left']);
    $cell->addText('Disaster Preparedness Information Hub', [
        'italic' => true,
        'size' => 14,
        'color' => '333333'
    ], ['alignment' => 'left']);
    $cell->addText('Official Report Summary', [
        'size' => 12,
        'color' => '666666'
    ], ['alignment' => 'left']);
    $section->addTextBreak(1);
    $section->addText('Date Generated: ' . date('F d, Y h:i A'), ['italic' => true], ['alignment' => 'right']);
    $section->addTextBreak(1);
    // === TITLE ===
    $section->addText('DPIH REPORT SUMMARY', [
        'bold' => true, 'size' => 14, 'allCaps' => true, 'underline' => 'single'
    ], ['alignment' => 'center']);
    $section->addTextBreak(2);

    // === REPORT CONTENT ===
    $res = $conn->query("SELECT r.*, u.name AS user_name FROM reports r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         ORDER BY r.created_at DESC");
    $count = 1;
    while ($row = $res->fetch_assoc()) {
        $section->addText("Report #{$count}", ['bold' => true, 'size' => 13]);
        $section->addText(str_repeat('─', 35));
        $section->addText("User: " . ($row['user_name'] ?? 'Guest'));
        $section->addText("Disaster Type: " . $row['disaster_type']);
        $section->addText("Location: " . $row['location']);
        $section->addText("Status: " . ucfirst($row['status']));
        $section->addText("Reported At: " . $row['created_at']);
        $section->addText("Description:");
        $section->addText($row['description'], ['italic' => true]);
        $section->addTextBreak(1);
        $count++;
    }

    if ($count === 1) {
        $section->addText("No reports found.", ['italic' => true]);
    }

    // === SIGNATURE SECTION ===
    $section->addTextBreak(2);
    $section->addText("Prepared by:", ['bold' => true]);
    $section->addText("_____________________________");
    $section->addText("Administrator", ['italic' => true]);
    $section->addTextBreak(1);

    // === FOOTER ===
    $footer = $section->addFooter();
    $footer->addPreserveText('DPIH Confidential Report | Page {PAGE} of {NUMPAGES}', null, ['alignment' => 'center']);
    // === OUTPUT ===
    $filename = 'DPIH_Report_Summary_' . date('Ymd_His') . '.docx';
    header("Content-Description: File Transfer");
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save("php://output");
    exit();
}

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card header-card">
  <h2><i class="fas fa-chart-line"></i> Analytics Overview</h2>
  <p>System insights and summarized reports.</p>
</div>

<?php if ($error_msg): ?>
  <div class="alert danger"><?= htmlspecialchars($error_msg) ?></div>
<?php endif;
?>

<div class="dashboard-grid" style="margin-top:10px;">
  <div class="dashboard-card">
    <i class="fas fa-flag" style="color:var(--danger-color);"></i>
    <div class="stat-num"><?= (int)$counts['reports_total'] ?></div>
    <div>Total Reports</div>
  </div>
  <div class="dashboard-card">
    <i class="fas fa-bullhorn" style="color:var(--warning-color);"></i>
    <div class="stat-num"><?= (int)$counts['alerts'] ?></div>
    <div>Active Alerts</div>
  </div>
  <div class="dashboard-card">
    <i class="fas fa-users" style="color:var(--primary-color);"></i>
    <div class="stat-num"><?= (int)$counts['users'] ?></div>
    <div>Users</div>
  </div>
  <div class="dashboard-card">
    <i class="fas fa-book" style="color:var(--success-color);"></i>
    <div class="stat-num"><?= (int)$counts['guides'] ?></div>
    <div>Guides</div>
  </div>
</div>

<div class="download-btn" style="margin-top: 20px;">
  <a 
    href="?export=reports" class="btn btn-primary">
    <i class="fas fa-file-word"></i> Download Reports (Word)
  </a>
</div>

<div class="grid two-col" style="margin-top: 20px;">
  <div class="chart-wrap">
    <h3>Reports by Status</h3>
    <canvas id="statusChart"></canvas>
  </div>
  <div class="chart-wrap">
    <h3>Reports by Type</h3>
    <canvas id="typeChart"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const statusData = <?= json_encode($report_status) ?>;
const typeData = <?= json_encode($report_types) ?>;

new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: Object.keys(statusData),
    datasets: [{
      data: Object.values(statusData),
      backgroundColor: ['#ffc107','#28a745','#dc3545','#6c757d'],
      borderWidth: 1
    }]
  },
  options: {
    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
    maintainAspectRatio: false
  }
});
new Chart(document.getElementById('typeChart'), {
  type: 'bar',
  data: {
    labels: Object.keys(typeData),
    datasets: [{
      data: Object.values(typeData),
      backgroundColor: '#0d47a1'
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } },
    maintainAspectRatio: false
  }
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>