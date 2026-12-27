<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();

$filterType   = $_GET['type']    ?? '';
$filterMonth  = $_GET['month']   ?? '';
$filterMethod = $_GET['method']  ?? '';
$page  = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$where = []; $params = [];
if ($filterType)   { $where[] = 'o.type = ?';           $params[] = $filterType; }
if ($filterMonth)  { $where[] = "DATE_FORMAT(o.offering_date, '%Y-%m') = ?"; $params[] = $filterMonth; }
if ($filterMethod) { $where[] = 'o.payment_method = ?'; $params[] = $filterMethod; }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = $db->prepare("SELECT COUNT(*) FROM offerings o $whereSQL");
$total->execute($params);
$total = $total->fetchColumn();
$pages = max(1, ceil($total / $limit));

$offerings = $db->prepare(
    "SELECT o.*, m.first_name, m.last_name, m.member_code
     FROM offerings o
     LEFT JOIN members m ON o.member_id = m.id
     $whereSQL
     ORDER BY o.offering_date DESC, o.id DESC
     LIMIT $limit OFFSET $offset"
);
$offerings->execute($params);
$offerings = $offerings->fetchAll();

// Summary stats
$totalAmount   = $db->query("SELECT COALESCE(SUM(amount),0) FROM offerings")->fetchColumn();
$monthAmount   = $db->query("SELECT COALESCE(SUM(amount),0) FROM offerings WHERE MONTH(offering_date)=MONTH(CURDATE()) AND YEAR(offering_date)=YEAR(CURDATE())")->fetchColumn();
$totalRecords  = $db->query("SELECT COUNT(*) FROM offerings")->fetchColumn();
$avgOffering   = $totalRecords > 0 ? $totalAmount / $totalRecords : 0;

$types   = ['Tithe','General Offering','Special Offering','Pledge','Building Fund','Missions','Other'];
$methods = ['Cash','Mobile Money','Bank Transfer','Cheque'];

$pageTitle  = 'Offerings';
$active     = 'offerings';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Offerings']];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-cash-coin me-2 text-primary-cms"></i>Offerings & Contributions</h1>
        <p>Record and manage all financial contributions</p>
    </div>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Record Offering</a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div>
                <div class="stat-value" style="font-size:18px;">GHS <?= number_format((float)$totalAmount, 0) ?></div>
                <div class="stat-label">Total Received</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card emerald">
            <div class="stat-icon"><i class="bi bi-calendar-month"></i></div>
            <div>
                <div class="stat-value" style="font-size:18px;">GHS <?= number_format((float)$monthAmount, 0) ?></div>
                <div class="stat-label">This Month</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card amber">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $totalRecords ?>"><?= $totalRecords ?></div>
                <div class="stat-label">Total Records</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card blue">
            <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
            <div>
                <div class="stat-value" style="font-size:18px;">GHS <?= number_format((float)$avgOffering, 0) ?></div>
                <div class="stat-label">Average Offering</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <?php foreach ($types as $t): ?>
                    <option value="<?= $t ?>" <?= $filterType === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Payment Method</label>
                <select name="method" class="form-select">
                    <option value="">All Methods</option>
                    <?php foreach ($methods as $m): ?>
                    <option value="<?= $m ?>" <?= $filterMethod === $m ? 'selected' : '' ?>><?= $m ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Month</label>
                <input type="month" name="month" class="form-control" value="<?= e($filterMonth) ?>">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-list-ul me-2"></i>Offering Records</h6>
        <span style="font-size:12px;color:var(--text-muted);"><?= $total ?> records found</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($offerings)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-cash-x"></i></div>
            <h5>No offerings recorded</h5>
            <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Record First Offering</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr><th>#</th><th>Date</th><th>Member</th><th>Type</th><th>Method</th><th>Amount</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($offerings as $i => $o): ?>
                <tr>
                    <td style="color:var(--text-muted);"><?= $offset + $i + 1 ?></td>
                    <td style="font-weight:600;"><?= formatDate($o['offering_date']) ?></td>
                    <td>
                        <?php if ($o['first_name']): ?>
                        <div class="d-flex align-items-center gap-2">
                            <div class="member-avatar" style="width:28px;height:28px;font-size:10px;">
                                <?= strtoupper(substr($o['first_name'],0,1) . substr($o['last_name'],0,1)) ?>
                            </div>
                            <div>
                                <div style="font-size:12px;font-weight:600;color:var(--text-primary);">
                                    <?= e($o['first_name'] . ' ' . $o['last_name']) ?>
                                </div>
                                <div style="font-size:10px;color:var(--text-muted);"><?= e($o['member_code']) ?></div>
                            </div>
                        </div>
                        <?php else: ?>
                            <span style="font-size:12px;color:var(--text-muted);">Anonymous</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge-cms badge-upcoming"><?= e($o['type']) ?></span></td>
                    <td>
                        <span style="font-size:12px;color:var(--text-secondary);">
                            <i class="bi bi-<?= $o['payment_method'] === 'Cash' ? 'cash' : ($o['payment_method'] === 'Mobile Money' ? 'phone' : 'bank') ?> me-1"></i>
                            <?= e($o['payment_method']) ?>
                        </span>
                    </td>
                    <td>
                        <span style="font-weight:700;font-size:14px;color:var(--accent-light);">
                            GHS <?= number_format((float)$o['amount'], 2) ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="edit.php?id=<?= $o['id'] ?>" class="btn btn-icon btn-warning" data-bs-toggle="tooltip" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete.php?id=<?= $o['id'] ?>"
                               class="btn btn-icon btn-danger"
                               data-confirm="Delete this offering record?"
                               data-bs-toggle="tooltip" title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:rgba(255,255,255,0.03);">
                        <td colspan="5" style="padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-secondary);">
                            Page Total:
                        </td>
                        <td style="padding:12px 16px;font-weight:700;color:var(--accent);">
                            GHS <?= number_format(array_sum(array_column($offerings, 'amount')), 2) ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if ($pages > 1): ?>
        <div class="d-flex justify-content-between align-items-center" style="padding:14px 20px;border-top:1px solid var(--border-color);">
            <div style="font-size:12px;color:var(--text-muted);">
                Showing <?= $offset+1 ?>–<?= min($offset+$limit,$total) ?> of <?= $total ?>
            </div>
            <div class="pagination-cms">
                <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&type=<?= urlencode($filterType) ?>&month=<?= urlencode($filterMonth) ?>"><i class="bi bi-chevron-left"></i></a><?php endif; ?>
                <?php for ($p = max(1,$page-2); $p <= min($pages,$page+2); $p++): ?>
                <?php if ($p===$page): ?><span class="active"><?= $p ?></span>
                <?php else: ?><a href="?page=<?= $p ?>&type=<?= urlencode($filterType) ?>&month=<?= urlencode($filterMonth) ?>"><?= $p ?></a><?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $pages): ?><a href="?page=<?= $page+1 ?>&type=<?= urlencode($filterType) ?>&month=<?= urlencode($filterMonth) ?>"><i class="bi bi-chevron-right"></i></a><?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
