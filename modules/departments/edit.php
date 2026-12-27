<?php
require_once '../../config/database.php';
requireLogin();
$db  = getDB();
$id  = (int)($_GET['id'] ?? 0);
$dept = $db->prepare('SELECT * FROM departments WHERE id = ?');
$dept->execute([$id]);
$dept = $dept->fetch();
if (!$dept) { flash('danger','Department not found.'); header('Location: index.php'); exit; }

$members = $db->query("SELECT id, first_name, last_name FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $leader_id   = !empty($_POST['leader_id']) ? (int)$_POST['leader_id'] : null;
    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($errors)) {
        $chk = $db->prepare("SELECT id FROM departments WHERE name = ? AND id != ?");
        $chk->execute([$name, $id]);
        if ($chk->fetch()) $errors[] = 'Name already used by another department.';
    }
    if (empty($errors)) {
        $db->prepare("UPDATE departments SET name=?, description=?, leader_id=? WHERE id=?")
           ->execute([$name, $description ?: null, $leader_id, $id]);
        flash('success', 'Department updated!');
        header('Location: index.php');
        exit;
    }
} else {
    $_POST = $dept;
}

$pageTitle  = 'Edit Department';
$active     = 'departments';
$depth      = 2;
$breadcrumb = [
    ['label' => 'Home',        'url' => '../../dashboard.php'],
    ['label' => 'Departments', 'url' => 'index.php'],
    ['label' => 'Edit'],
];
require_once '../../includes/header.php';
?>
<div class="page-header">
    <div><h1><i class="bi bi-pencil-fill me-2 text-gold"></i>Edit Department</h1></div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<?php if (!empty($errors)): ?>
<div class="alert-cms alert-danger-cms mb-4"><i class="bi bi-exclamation-circle-fill"></i> <?= e($errors[0]) ?></div>
<?php endif; ?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0" style="font-size:14px;"><i class="bi bi-building me-2"></i>Department Details</h6></div>
            <div class="card-body">
                <form method="POST" action="?id=<?= $id ?>" data-validate>
                    <div class="form-group">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($_POST['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Leader</label>
                        <select name="leader_id" class="form-select">
                            <option value="">-- None --</option>
                            <?php foreach ($members as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= ($_POST['leader_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="separator"></div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1"><i class="bi bi-floppy"></i> Save</button>
                        <a href="index.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>
