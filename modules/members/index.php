<?php
// ============================================================
// MEMBERS — List / Search
// ============================================================
require_once '../../config/database.php';
requireLogin();

$db = getDB();

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$gender = $_GET['gender'] ?? '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 15;
$offset = ($page - 1) * $limit;

// Build query
$where  = [];
$params = [];

if ($search !== '') {
    $where[]  = '(m.first_name LIKE ? OR m.last_name LIKE ? OR m.phone LIKE ? OR m.email LIKE ? OR m.member_code LIKE ?)';
    $like     = "%$search%";
    $params   = array_merge($params, [$like, $like, $like, $like, $like]);
}
if ($status !== '') {
    $where[]  = 'm.status = ?';
    $params[] = $status;
}
if ($gender !== '') {
    $where[]  = 'm.gender = ?';
    $params[] = $gender;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countSQL  = "SELECT COUNT(*) FROM members m $whereSQL";
$selectSQL = "SELECT m.* FROM members m $whereSQL ORDER BY m.first_name ASC LIMIT $limit OFFSET $offset";

$cStmt = $db->prepare($countSQL);
$cStmt->execute($params);
$total = $cStmt->fetchColumn();
$pages = max(1, ceil($total / $limit));

$stmt = $db->prepare($selectSQL);
$stmt->execute($params);
$members = $stmt->fetchAll();

// Active stats
$activeCount   = $db->query("SELECT COUNT(*) FROM members WHERE status='Active'")->fetchColumn();
$inactiveCount = $db->query("SELECT COUNT(*) FROM members WHERE status='Inactive'")->fetchColumn();
$maleCount     = $db->query("SELECT COUNT(*) FROM members WHERE gender='Male'")->fetchColumn();
$femaleCount   = $db->query("SELECT COUNT(*) FROM members WHERE gender='Female'")->fetchColumn();

$pageTitle  = 'Members';
$active     = 'members';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Members']];

require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-people-fill me-2 text-primary-cms"></i>Church Members</h1>
        <p>Manage all church member records</p>
    </div>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-person-plus-fill"></i> Add Member
    </a>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $total ?>"><?= $total ?></div>
                <div class="stat-label">Total Members</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card emerald">
            <div class="stat-icon"><i class="bi bi-person-check"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $activeCount ?>"><?= $activeCount ?></div>
                <div class="stat-label">Active</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card blue">
            <div class="stat-icon"><i class="bi bi-gender-male"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $maleCount ?>"><?= $maleCount ?></div>
                <div class="stat-label">Male</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card rose">
            <div class="stat-icon"><i class="bi bi-gender-female"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $femaleCount ?>"><?= $femaleCount ?></div>
                <div class="stat-label">Female</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label">Search</label>
                <div class="input-group-icon">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control"
                           placeholder="Name, phone, email or member code..."
                           value="<?= e($search) ?>">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Active"      <?= $status === 'Active'      ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive"    <?= $status === 'Inactive'    ? 'selected' : '' ?>>Inactive</option>
                    <option value="Transferred" <?= $status === 'Transferred' ? 'selected' : '' ?>>Transferred</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="">All</option>
                    <option value="Male"   <?= $gender === 'Male'   ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-1">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="index.php" class="btn btn-outline">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Members Table -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0" style="font-size:14px;">
            <i class="bi bi-list-ul me-2"></i>
            Members List
            <span style="color:var(--text-muted);font-weight:400;font-size:12px;margin-left:8px;">
                (<?= $total ?> found)
            </span>
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($members)): ?>
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-person-x"></i></div>
                <h5>No members found</h5>
                <p>Try adjusting your search filters or add a new member.</p>
                <a href="add.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Add First Member</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-custom" id="searchableTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Code</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($members as $i => $m): ?>
                <tr>
                    <td style="color:var(--text-muted);"><?= $offset + $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="member-avatar">
                                <?= strtoupper(substr($m['first_name'],0,1) . substr($m['last_name'],0,1)) ?>
                            </div>
                            <div>
                                <div style="font-weight:600;color:var(--text-primary);font-size:13px;">
                                    <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);">
                                    <?= e($m['email'] ?: '—') ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="font-family:monospace;font-size:12px;color:var(--primary-light);">
                        <?= e($m['member_code']) ?>
                    </td>
                    <td>
                        <span class="badge-cms badge-<?= strtolower($m['gender']) ?>">
                            <?= e($m['gender']) ?>
                        </span>
                    </td>
                    <td><?= e($m['phone'] ?: '—') ?></td>
                    <td><?= formatDate($m['join_date']) ?></td>
                    <td>
                        <span class="badge-cms badge-<?= strtolower(str_replace(' ', '', $m['status'])) ?>">
                            <?= e($m['status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="view.php?id=<?= $m['id'] ?>"
                               class="btn btn-icon btn-outline"
                               data-bs-toggle="tooltip" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="edit.php?id=<?= $m['id'] ?>"
                               class="btn btn-icon btn-warning"
                               data-bs-toggle="tooltip" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete.php?id=<?= $m['id'] ?>"
                               class="btn btn-icon btn-danger"
                               data-confirm="Are you sure you want to delete this member? This action cannot be undone."
                               data-bs-toggle="tooltip" title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <div class="d-flex justify-content-between align-items-center" style="padding:14px 20px;border-top:1px solid var(--border-color);">
            <div style="font-size:12px;color:var(--text-muted);">
                Showing <?= $offset + 1 ?>–<?= min($offset + $limit, $total) ?> of <?= $total ?>
            </div>
            <div class="pagination-cms">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&gender=<?= urlencode($gender) ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($p = max(1,$page-2); $p <= min($pages,$page+2); $p++): ?>
                    <?php if ($p === $page): ?>
                        <span class="active"><?= $p ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&gender=<?= urlencode($gender) ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $pages): ?>
                    <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&gender=<?= urlencode($gender) ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
