<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();

$filterType   = $_GET['type']   ?? '';
$filterStatus = $_GET['status'] ?? '';
$filterMonth  = $_GET['month']  ?? '';

$where = []; $params = [];
if ($filterType)   { $where[] = 'type = ?';   $params[] = $filterType; }
if ($filterStatus) { $where[] = 'status = ?'; $params[] = $filterStatus; }
if ($filterMonth)  { $where[] = "DATE_FORMAT(event_date, '%Y-%m') = ?"; $params[] = $filterMonth; }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$events = $db->prepare("SELECT * FROM events $whereSQL ORDER BY event_date DESC, event_time ASC LIMIT 100");
$events->execute($params);
$events = $events->fetchAll();

$types    = ['Service','Meeting','Outreach','Conference','Other'];
$statuses = ['Upcoming','Ongoing','Completed','Cancelled'];

// Auto-update overdue events
$db->query("UPDATE events SET status='Completed' WHERE event_date < CURDATE() AND status='Upcoming'");

$upcomingCount  = $db->query("SELECT COUNT(*) FROM events WHERE status='Upcoming' AND event_date >= CURDATE()")->fetchColumn();
$completedCount = $db->query("SELECT COUNT(*) FROM events WHERE status='Completed'")->fetchColumn();
$totalEvents    = $db->query("SELECT COUNT(*) FROM events")->fetchColumn();

$pageTitle  = 'Events';
$active     = 'events';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Events']];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-calendar-event-fill me-2 text-primary-cms"></i>Events & Programmes</h1>
        <p>Manage all church events and activities</p>
    </div>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Event</a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-calendar-plus"></i></div>
            <div><div class="stat-value" data-count="<?= $totalEvents ?>"><?= $totalEvents ?></div><div class="stat-label">Total Events</div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card amber">
            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div><div class="stat-value" data-count="<?= $upcomingCount ?>"><?= $upcomingCount ?></div><div class="stat-label">Upcoming</div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card emerald">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div><div class="stat-value" data-count="<?= $completedCount ?>"><?= $completedCount ?></div><div class="stat-label">Completed</div></div>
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
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <?php foreach ($statuses as $s): ?>
                    <option value="<?= $s ?>" <?= $filterStatus === $s ? 'selected' : '' ?>><?= $s ?></option>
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

<!-- Events Table -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-list-ul me-2"></i>Events (<?= count($events) ?> shown)</h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($events)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
            <h5>No events found</h5>
            <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Event</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr><th>#</th><th>Event</th><th>Date & Time</th><th>Venue</th><th>Type</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($events as $i => $ev): ?>
                <tr>
                    <td style="color:var(--text-muted);"><?= $i+1 ?></td>
                    <td>
                        <div style="font-weight:600;color:var(--text-primary);font-size:13px;"><?= e($ev['title']) ?></div>
                        <?php if ($ev['description']): ?>
                        <div style="font-size:11px;color:var(--text-muted);"><?= e(substr($ev['description'],0,60)) ?>...</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="font-weight:600;"><?= formatDate($ev['event_date']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);">
                            <?= $ev['event_time'] ? date('g:i A', strtotime($ev['event_time'])) : 'Time TBD' ?>
                        </div>
                    </td>
                    <td><?= e($ev['venue'] ?: '—') ?></td>
                    <td><span class="badge-cms badge-upcoming"><?= e($ev['type']) ?></span></td>
                    <td>
                        <span class="badge-cms badge-<?= strtolower($ev['status']) ?>">
                            <?= e($ev['status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="edit.php?id=<?= $ev['id'] ?>" class="btn btn-icon btn-warning" data-bs-toggle="tooltip" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="delete.php?id=<?= $ev['id'] ?>"
                               class="btn btn-icon btn-danger"
                               data-confirm="Delete event '<?= e($ev['title']) ?>'?"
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
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
