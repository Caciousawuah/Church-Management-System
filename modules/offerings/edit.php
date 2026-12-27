<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$ofStmt = $db->prepare('SELECT * FROM offerings WHERE id = ?');
$ofStmt->execute([$id]);
$offering = $ofStmt->fetch();
if (!$offering) { flash('danger','Record not found.'); header('Location: index.php'); exit; }

$members = $db->query("SELECT id, first_name, last_name FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();
$types   = ['Tithe','General Offering','Special Offering','Pledge','Building Fund','Missions','Other'];
$methods = ['Cash','Mobile Money','Bank Transfer','Cheque'];
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'member_id'      => !empty($_POST['member_id']) ? (int)$_POST['member_id'] : null,
        'offering_date'  => $_POST['offering_date'] ?? '',
        'amount'         => (float)($_POST['amount'] ?? 0),
        'type'           => $_POST['type'] ?? 'General Offering',
        'payment_method' => $_POST['payment_method'] ?? 'Cash',
        'description'    => trim($_POST['description'] ?? ''),
    ];
    if ($data['amount'] <= 0)         $errors[] = 'Amount must be greater than zero.';
    if (empty($data['offering_date'])) $errors[] = 'Date is required.';
    if (empty($errors)) {
        $db->prepare("UPDATE offerings SET member_id=?,offering_date=?,amount=?,type=?,payment_method=?,description=? WHERE id=?")
           ->execute([$data['member_id'],$data['offering_date'],$data['amount'],$data['type'],$data['payment_method'],$data['description'],$id]);
        flash('success','Offering updated!');
        header('Location: index.php');
        exit;
    }
} else {
    $data = $offering;
}

$pageTitle  = 'Edit Offering';
$active     = 'offerings';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Offerings', 'url' => 'index.php'], ['label' => 'Edit']];
require_once '../../includes/header.php';
?>
<div class="page-header">
    <div><h1><i class="bi bi-pencil-fill me-2 text-gold"></i>Edit Offering</h1></div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<?php if (!empty($errors)): ?><div class="alert-cms alert-danger-cms mb-4"><i class="bi bi-exclamation-circle-fill"></i> <?= e($errors[0]) ?></div><?php endif; ?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0" style="font-size:14px;"><i class="bi bi-cash me-2 text-gold"></i>Edit Offering Details</h6></div>
            <div class="card-body">
                <form method="POST" action="?id=<?= $id ?>" data-validate>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Date *</label>
                                <input type="date" name="offering_date" class="form-control" value="<?= e($data['offering_date'] ?? '') ?>" required></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Amount (GHS) *</label>
                                <input type="number" name="amount" class="form-control" min="0.01" step="0.01" value="<?= e($data['amount'] ?? '') ?>" required></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <?php foreach ($types as $t): ?><option value="<?= $t ?>" <?= ($data['type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
                                </select></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Method</label>
                                <select name="payment_method" class="form-select">
                                    <?php foreach ($methods as $m): ?><option value="<?= $m ?>" <?= ($data['payment_method'] ?? '') === $m ? 'selected' : '' ?>><?= $m ?></option><?php endforeach; ?>
                                </select></div>
                        </div>
                        <div class="col-12">
                            <div class="form-group"><label class="form-label">Member (Optional)</label>
                                <select name="member_id" class="form-select">
                                    <option value="">-- Anonymous --</option>
                                    <?php foreach ($members as $m): ?><option value="<?= $m['id'] ?>" <?= ($data['member_id'] ?? '') == $m['id'] ? 'selected' : '' ?>><?= e($m['first_name'] . ' ' . $m['last_name']) ?></option><?php endforeach; ?>
                                </select></div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0"><label class="form-label">Notes</label>
                                <textarea name="description" class="form-control" rows="2"><?= e($data['description'] ?? '') ?></textarea></div>
                        </div>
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
