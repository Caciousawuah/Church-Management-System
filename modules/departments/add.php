<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$errors = [];

$members = $db->query("SELECT id, first_name, last_name FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $leader_id   = !empty($_POST['leader_id']) ? (int)$_POST['leader_id'] : null;

    if (empty($name)) $errors[] = 'Department name is required.';

    if (empty($errors)) {
        $chk = $db->prepare("SELECT id FROM departments WHERE name = ?");
        $chk->execute([$name]);
        if ($chk->fetch()) $errors[] = 'A department with this name already exists.';
    }

    if (empty($errors)) {
        $db->prepare("INSERT INTO departments (name, description, leader_id) VALUES (?,?,?)")
           ->execute([$name, $description ?: null, $leader_id]);
        flash('success', "Department \"$name\" created successfully!");
        header('Location: index.php');
        exit;
    }
}

$pageTitle  = 'Add Department';
$active     = 'departments';
$depth      = 2;
$breadcrumb = [
    ['label' => 'Home',        'url' => '../../dashboard.php'],
    ['label' => 'Departments', 'url' => 'index.php'],
    ['label' => 'Add'],
];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-plus-circle-fill me-2 text-primary-cms"></i>Add Department</h1>
        <p>Create a new church department or ministry</p>
    </div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert-cms alert-danger-cms mb-4">
    <i class="bi bi-exclamation-circle-fill"></i>
    <?= e($errors[0]) ?>
</div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-building me-2 text-primary-cms"></i>Department Details</h6>
            </div>
            <div class="card-body">
                <form method="POST" data-validate>
                    <div class="form-group">
                        <label class="form-label">Department Name *</label>
                        <input type="text" name="name" class="form-control"
                               value="<?= e($_POST['name'] ?? '') ?>"
                               placeholder="e.g. Choir & Worship" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Brief description of this department's role..."><?= e($_POST['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Department Leader</label>
                        <select name="leader_id" class="form-select">
                            <option value="">-- Select a Leader (Optional) --</option>
                            <?php foreach ($members as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= ($_POST['leader_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="separator"></div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <i class="bi bi-building-add"></i> Create Department
                        </button>
                        <a href="index.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
