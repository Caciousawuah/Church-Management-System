<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();

$filterDate    = $_GET['date']    ?? '';
$filterService = $_GET['service'] ?? '';
$filterMember  = $_GET['member']  ?? '';

// Build query
$where = []; $params = [];
if ($filterDate)    { $where[] = 'a.attendance_date = ?'; $params[] = $filterDate; }
if ($filterService) { $where[] = 'a.service_type = ?';    $params[] = $filterService; }
if ($filterMember)  { $where[] = 'a.member_id = ?';       $params[] = $filterMember; }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$records = $db->prepare(
    "SELECT a.*, m.first_name, m.last_name, m.member_code
     FROM attendance a
     JOIN members m ON a.member_id = m.id
     $whereSQL
     ORDER BY a.attendance_date DESC, m.first_name ASC
     LIMIT 100"
);
$records->execute($params);
$records = $records->fetchAll();

$members = $db->query("SELECT id, first_name, last_name FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();

// Stats
$totalRecords   = $db->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
$totalPresent   = $db->query("SELECT COUNT(*) FROM attendance WHERE status='Present'")->fetchColumn();
$thisWeekCount  = $db->query("SELECT COUNT(*) FROM attendance WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND status='Present'")->fetchColumn();

$serviceTypes = ['Sunday Service','Midweek Service','Prayer Meeting','Special Event','Other'];

$pageTitle  = 'Attendance';
$active     = 'attendance';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Attendance']];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-clipboard2-check-fill me-2 text-primary-cms"></i>Attendance Records</h1>
        <p>Track and manage church service attendance</p>
    </div>
    <a href="record.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Record Attendance
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-clipboard2"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $totalRecords ?>"><?= $totalRecords ?></div>
                <div class="stat-label">Total Records</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card emerald">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $totalPresent ?>"><?= $totalPresent ?></div>
                <div class="stat-label">Total Present</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card amber">
            <div class="stat-icon"><i class="bi bi-calendar-week"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $thisWeekCount ?>"><?= $thisWeekCount ?></div>
                <div class="stat-label">This Week (Present)</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= e($filterDate) ?>">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Service Type</label>
                <select name="service" class="form-select">
                    <option value="">All Services</option>
                    <?php foreach ($serviceTypes as $st): ?>
                    <option value="<?= $st ?>" <?= $filterService === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Member</label>
                <select name="member" class="form-select">
                    <option value="">All Members</option>
                    <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $filterMember == $m['id'] ? 'selected' : '' ?>>
                        <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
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
        <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-list-ul me-2"></i>Attendance Records (<?= count($records) ?> shown)</h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($records)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-clipboard2-x"></i></div>
            <h5>No records found</h5>
            <p>Try a different filter or record new attendance.</p>
            <a href="record.php" class="btn btn-primary"><i class="bi bi-plus"></i> Record Attendance</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Date</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($records as $i => $r): ?>
                <tr>
                    <td style="color:var(--text-muted);"><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="member-avatar">
                                <?= strtoupper(substr($r['first_name'],0,1) . substr($r['last_name'],0,1)) ?>
                            </div>
                            <div>
                                <div style="font-weight:600;color:var(--text-primary);font-size:13px;">
                                    <?= e($r['first_name'] . ' ' . $r['last_name']) ?>
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);"><?= e($r['member_code']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= formatDate($r['attendance_date']) ?></td>
                    <td><?= e($r['service_type']) ?></td>
                    <td>
                        <span class="badge-cms <?= $r['status'] === 'Present' ? 'badge-active' : ($r['status'] === 'Excused' ? 'badge-transferred' : 'badge-inactive') ?>">
                            <?= e($r['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="delete.php?id=<?= $r['id'] ?>"
                           class="btn btn-icon btn-danger"
                           data-confirm="Delete this attendance record?"
                           data-bs-toggle="tooltip" title="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
