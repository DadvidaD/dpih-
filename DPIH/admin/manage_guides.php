<?php
// FILE: admin/manage_guides.php
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/auth.php';
require_role('admin');

// Flash message
$success_msg = '';
if (isset($_SESSION['flash_success'])) {
    $success_msg = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
$error_msg = '';
$edit_guide = null;

// --- ADD GUIDE ---
if (isset($_POST['add_guide'])) {
    $category = trim($_POST['category'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($category === '' || $title === '' || $content === '') {
        $error_msg = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO guides (category, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $category, $title, $content);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_success'] = "Guide added successfully.";
        header("Location: /DPIH/admin/manage_guides.php");
        exit();
    }
}

// --- DELETE GUIDE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM guides WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash_success'] = "Guide deleted successfully.";
    header("Location: /DPIH/admin/manage_guides.php");
    exit();
}

// --- FETCH GUIDE TO EDIT ---
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM guides WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_guide = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- UPDATE GUIDE ---
if (isset($_POST['update_guide'])) {
    $id = intval($_POST['id']);
    $category = trim($_POST['category'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($category === '' || $title === '' || $content === '') {
        $error_msg = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE guides SET category=?, title=?, content=? WHERE id=?");
        $stmt->bind_param("sssi", $category, $title, $content, $id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_success'] = "Guide updated successfully.";
        header("Location: /DPIH/admin/manage_guides.php");
        exit();
    }
}

// --- FETCH ALL GUIDES ---
$res = $conn->query("SELECT * FROM guides ORDER BY uploaded_at DESC");

include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/header.php';
?>

<div class="card">
    <h2>Manage Preparedness Guides</h2>
    <p>Add, update, or delete safety and disaster preparedness guides shown to users.</p>

    <?php if ($success_msg): ?>
        <div class="success"><?= htmlspecialchars($success_msg) ?></div>
    <?php endif; ?>
    <?php if ($error_msg): ?>
        <div class="alert"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <div class="grid two-col-form">
        <div class="card card-light">
            <h3><?= $edit_guide ? 'Edit Guide' : 'Add New Guide' ?></h3>
            <form class="form" method="POST">
                <?php if ($edit_guide): ?>
                    <input type="hidden" name="id" value="<?= (int)$edit_guide['id'] ?>">
                <?php endif; ?>
                
                <label>Category</label>
                <input type="text" name="category" value="<?= htmlspecialchars($edit_guide['category'] ?? '') ?>" required>
                
                <label>Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($edit_guide['title'] ?? '') ?>" required>
                
                <label>Content</label>
                <textarea name="content" rows="8" required><?= htmlspecialchars($edit_guide['content'] ?? '') ?></textarea>
                
                <div class="form-actions">
                    <?php if ($edit_guide): ?>
                        <button class="btn btn-primary" name="update_guide" type="submit">
                            <i class="fas fa-save"></i> Update Guide
                        </button>
                        <a class="btn btn-ghost" href="/DPIH/admin/manage_guides.php">Cancel</a>
                    <?php else: ?>
                        <button class="btn btn-primary" name="add_guide" type="submit">
                            <i class="fas fa-plus"></i> Add Guide
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card card-light">
            <h3>Existing Guides</h3>
            <div class="table-wrap-simple">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($res && $res->num_rows > 0): ?>
                            <?php while ($g = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($g['title']) ?></td>
                                    <td><?= htmlspecialchars($g['category']) ?></td>
                                    <td><?= htmlspecialchars($g['uploaded_at']) ?></td>
                                    <td>
                                        <a class="text-link" href="?edit=<?= (int)$g['id'] ?>"><i class="fas fa-edit"></i></a>
                                        <a class="text-link danger" href="?delete=<?= (int)$g['id'] ?>" onclick="return confirm('Delete this guide?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4">No guides found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/DPIH/includes/footer.php'; ?>