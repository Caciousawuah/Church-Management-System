<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$errors = [];

$members = $db->query("SELECT id, first_name, last_name FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();
$types   = ['Tithe','General Offering','Special Offering','Pledge','Building Fund','Missions','Other'];
$methods = ['Cash','Mobile Money','Bank Transfer','Cheque'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'member_id'     => !empty($_POST['member_id']) ? (int)$_POST['member_id'] : null,
        'offering_date' => $_POST['offering_date'] ?? date('Y-m-d'),
        'amount'        => (float)($_POST['amount'] ?? 0),
        'type'          => $_POST['type'] ?? 'General Offering',
        'payment_method'=> $_POST['payment_method'] ?? 'Cash',
        'description'   => trim($_POST['description'] ?? ''),
    ];

    if ($data['amount'] <= 0) $errors[] = 'Amount must be greater than zero.';
    if (empty($data['offering_date'])) $errors[] = 'Date is required.';

    if (empty($errors)) {
        $db->prepare("INSERT INTO offerings (member_id, offering_date, amount, type, payment_method, description, received_by)
                      VALUES (?,?,?,?,?,?,?)")
           ->execute([$data['member_id'],$data['offering_date'],$data['amount'],$data['type'],$data['payment_method'],$data['description'],$_SESSION['user_id']]);
        flash('success', 'Offering of GHS ' . number_format($data['amount'], 2) . ' recorded!');
        header('Location: index.php');
        exit;
    }
} else {
    $data = ['offering_date' => date('Y-m-d'), 'type' => 'General Offering', 'payment_method' => 'Cash'];
}

$pageTitle  = 'Record Offering';
$active     = 'offerings';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Offerings', 'url' => 'index.php'], ['label' => 'Add']];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="bi bi-cash-coin me-2 text-primary-cms"></i>Record Offering</h1><p>Record a financial contribution</p></div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert-cms alert-danger-cms mb-4"><i class="bi bi-exclamation-circle-fill"></i> <?= e($errors[0]) ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0" style="font-size:14px;"><i class="bi bi-cash me-2 text-gold"></i>Offering Details</h6></div>
            <div class="card-body">
                <form method="POST" data-validate>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Date *</label>
                                <input type="date" name="offering_date" class="form-control"
                                       value="<?= e($data['offering_date'] ?? date('Y-m-d')) ?>" data-today required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Amount (GHS) *</label>
                                <input type="number" name="amount" class="form-control" min="0.01" step="0.01"
                                       value="<?= e($data['amount'] ?? '') ?>" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Offering Type</label>
                                <select name="type" class="form-select">
                                    <?php foreach ($types as $t): ?>
                                    <option value="<?= $t ?>" <?= ($data['type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select">
                                    <?php foreach ($methods as $m): ?>
                                    <option value="<?= $m ?>" <?= ($data['payment_method'] ?? '') === $m ? 'selected' : '' ?>><?= $m ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Member (Optional — leave blank for anonymous)</label>
                                <select name="member_id" class="form-select">
                                    <option value="">-- Anonymous / General --</option>
                                    <?php foreach ($members as $m): ?>
                                    <option value="<?= $m['id'] ?>" <?= ($data['member_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                        <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="form-label">Description / Notes</label>
                                <textarea name="description" class="form-control" rows="2"
                                          placeholder="Optional notes about this contribution..."><?= e($data['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="separator"></div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <i class="bi bi-cash-coin"></i> Save Offering
                        </button>
                        <a href="index.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
