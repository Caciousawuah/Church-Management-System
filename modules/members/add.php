<?php
// ============================================================
// MEMBERS — Add New Member
// ============================================================
require_once '../../config/database.php';
requireLogin();

$db = getDB();
$errors = [];
$data   = [];

// Generate next member code
$lastCode = $db->query("SELECT member_code FROM members ORDER BY id DESC LIMIT 1")->fetchColumn();
if ($lastCode) {
    preg_match('/(\d+)$/', $lastCode, $m);
    $nextNum = str_pad((int)$m[1] + 1, 3, '0', STR_PAD_LEFT);
} else {
    $nextNum = '001';
}
$suggestedCode = 'MBR-' . $nextNum;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'member_code'    => strtoupper(trim($_POST['member_code'] ?? '')),
        'first_name'     => trim($_POST['first_name'] ?? ''),
        'last_name'      => trim($_POST['last_name'] ?? ''),
        'gender'         => $_POST['gender'] ?? '',
        'date_of_birth'  => $_POST['date_of_birth'] ?: null,
        'phone'          => trim($_POST['phone'] ?? ''),
        'email'          => trim($_POST['email'] ?? ''),
        'address'        => trim($_POST['address'] ?? ''),
        'occupation'     => trim($_POST['occupation'] ?? ''),
        'marital_status' => $_POST['marital_status'] ?? null,
        'join_date'      => $_POST['join_date'] ?? date('Y-m-d'),
        'baptism_date'   => $_POST['baptism_date'] ?: null,
        'status'         => $_POST['status'] ?? 'Active',
        'notes'          => trim($_POST['notes'] ?? ''),
    ];

    // Validation
    if (empty($data['member_code']))  $errors[] = 'Member code is required.';
    if (empty($data['first_name']))   $errors[] = 'First name is required.';
    if (empty($data['last_name']))    $errors[] = 'Last name is required.';
    if (empty($data['gender']))       $errors[] = 'Gender is required.';
    if (empty($data['join_date']))    $errors[] = 'Join date is required.';

    // Check duplicate code
    if (empty($errors)) {
        $chk = $db->prepare("SELECT id FROM members WHERE member_code = ?");
        $chk->execute([$data['member_code']]);
        if ($chk->fetch()) $errors[] = 'Member code already exists. Please use a different code.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO members
                (member_code, first_name, last_name, gender, date_of_birth, phone, email,
                 address, occupation, marital_status, join_date, baptism_date, status, notes)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $data['member_code'], $data['first_name'], $data['last_name'],
            $data['gender'], $data['date_of_birth'], $data['phone'], $data['email'],
            $data['address'], $data['occupation'], $data['marital_status'] ?: null,
            $data['join_date'], $data['baptism_date'], $data['status'], $data['notes'],
        ]);
        flash('success', 'Member "' . $data['first_name'] . ' ' . $data['last_name'] . '" added successfully!');
        header('Location: index.php');
        exit;
    }
} else {
    $data = ['member_code' => $suggestedCode, 'status' => 'Active', 'join_date' => date('Y-m-d'), 'gender' => ''];
}

$pageTitle  = 'Add Member';
$active     = 'members';
$depth      = 2;
$breadcrumb = [
    ['label' => 'Home',    'url' => '../../dashboard.php'],
    ['label' => 'Members', 'url' => 'index.php'],
    ['label' => 'Add Member'],
];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-person-plus-fill me-2 text-primary-cms"></i>Add New Member</h1>
        <p>Register a new church member</p>
    </div>
    <a href="index.php" class="btn btn-outline">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert-cms alert-danger-cms mb-4">
    <div>
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-1" style="padding-left:20px;">
            <?php foreach ($errors as $e): ?>
                <li><?= e($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<form method="POST" action="" data-validate>
    <div class="row g-4">
        <!-- Personal Info -->
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0" style="font-size:14px;">
                        <i class="bi bi-person-vcard me-2 text-primary-cms"></i>
                        Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label class="form-label">Member Code *</label>
                                <input type="text" name="member_code" class="form-control"
                                       value="<?= e($data['member_code'] ?? $suggestedCode) ?>" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control"
                                       value="<?= e($data['first_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control"
                                       value="<?= e($data['last_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label class="form-label">Gender *</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <option value="Male"   <?= ($data['gender'] ?? '') === 'Male'   ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($data['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control"
                                       value="<?= e($data['date_of_birth'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group">
                                <label class="form-label">Marital Status</label>
                                <select name="marital_status" class="form-select">
                                    <option value="">-- Select --</option>
                                    <?php foreach (['Single','Married','Divorced','Widowed'] as $ms): ?>
                                    <option value="<?= $ms ?>" <?= ($data['marital_status'] ?? '') === $ms ? 'selected' : '' ?>>
                                        <?= $ms ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control"
                                       value="<?= e($data['phone'] ?? '') ?>" placeholder="e.g. 0244123456">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= e($data['email'] ?? '') ?>" placeholder="e.g. name@email.com">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Residential Address</label>
                                <textarea name="address" class="form-control" rows="2"
                                          placeholder="Town, Region"><?= e($data['address'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Occupation</label>
                                <input type="text" name="occupation" class="form-control"
                                       value="<?= e($data['occupation'] ?? '') ?>" placeholder="e.g. Teacher, Nurse">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="form-label">Notes / Remarks</label>
                                <textarea name="notes" class="form-control" rows="2"><?= e($data['notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Church Info -->
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0" style="font-size:14px;">
                        <i class="bi bi-building-fill me-2 text-gold"></i>
                        Church Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Join Date *</label>
                        <input type="date" name="join_date" class="form-control"
                               value="<?= e($data['join_date'] ?? date('Y-m-d')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Baptism Date</label>
                        <input type="date" name="baptism_date" class="form-control"
                               value="<?= e($data['baptism_date'] ?? '') ?>">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="Active"      <?= ($data['status'] ?? '') === 'Active'      ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive"    <?= ($data['status'] ?? '') === 'Inactive'    ? 'selected' : '' ?>>Inactive</option>
                            <option value="Transferred" <?= ($data['status'] ?? '') === 'Transferred' ? 'selected' : '' ?>>Transferred</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card mt-3">
                <div class="card-body d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-person-plus-fill"></i> Save Member
                    </button>
                    <a href="index.php" class="btn btn-outline w-100">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once '../../includes/footer.php'; ?>
