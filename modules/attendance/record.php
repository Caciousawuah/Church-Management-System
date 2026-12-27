<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();

$members = $db->query("SELECT id, first_name, last_name, member_code FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();
$serviceTypes = ['Sunday Service','Midweek Service','Prayer Meeting','Special Event','Other'];
$statusTypes  = ['Present','Absent','Excused'];

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date        = $_POST['attendance_date'] ?? '';
    $serviceType = $_POST['service_type'] ?? '';
    $entries     = $_POST['entries'] ?? [];

    if (empty($date))        $errors[] = 'Date is required.';
    if (empty($serviceType)) $errors[] = 'Service type is required.';
    if (empty($entries))     $errors[] = 'Select at least one member.';

    if (empty($errors)) {
        $stmt = $db->prepare(
            "INSERT INTO attendance (member_id, attendance_date, service_type, status)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE status = VALUES(status)"
        );
        foreach ($entries as $memberId => $status) {
            if (in_array($status, $statusTypes) && (int)$memberId > 0) {
                $stmt->execute([(int)$memberId, $date, $serviceType, $status]);
            }
        }
        flash('success', 'Attendance recorded for ' . count($entries) . ' member(s)!');
        header('Location: index.php');
        exit;
    }
}

$pageTitle  = 'Record Attendance';
$active     = 'attendance';
$depth      = 2;
$breadcrumb = [
    ['label' => 'Home',       'url' => '../../dashboard.php'],
    ['label' => 'Attendance', 'url' => 'index.php'],
    ['label' => 'Record'],
];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-clipboard2-plus-fill me-2 text-primary-cms"></i>Record Attendance</h1>
        <p>Mark attendance for a service session</p>
    </div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert-cms alert-danger-cms mb-4">
    <i class="bi bi-exclamation-circle-fill"></i>
    <?= e($errors[0]) ?>
</div>
<?php endif; ?>

<form method="POST" data-validate>
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-calendar me-2 text-gold"></i>Session Details</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label">Date *</label>
                    <input type="date" name="attendance_date" class="form-control"
                           value="<?= e($_POST['attendance_date'] ?? date('Y-m-d')) ?>" data-today required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Service Type *</label>
                    <select name="service_type" class="form-select" required>
                        <option value="">-- Select Service --</option>
                        <?php foreach ($serviceTypes as $st): ?>
                        <option value="<?= $st ?>" <?= ($_POST['service_type'] ?? '') === $st ? 'selected' : '' ?>>
                            <?= $st ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end gap-2">
                    <button type="button" id="markAllPresent" class="btn btn-success flex-1">
                        <i class="bi bi-check-all"></i> Mark All Present
                    </button>
                    <button type="button" id="markAllAbsent" class="btn btn-outline flex-1">
                        <i class="bi bi-x-circle"></i> Mark All Absent
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Member List -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-people me-2"></i>Active Members (<?= count($members) ?>)</h6>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="memberFilter" placeholder="Filter members..." class="form-control">
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($members)): ?>
            <div class="empty-state"><div class="empty-icon"><i class="bi bi-person-x"></i></div><h5>No active members</h5></div>
            <?php else: ?>
            <div id="memberAttTable">
            <?php foreach ($members as $m): ?>
            <?php $curStatus = $_POST['entries'][$m['id']] ?? 'Present'; ?>
            <div class="member-att-row" style="display:flex;align-items:center;gap:14px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                <div class="member-avatar">
                    <?= strtoupper(substr($m['first_name'],0,1) . substr($m['last_name'],0,1)) ?>
                </div>
                <div style="flex:1;">
                    <div style="font-size:13px;font-weight:600;color:var(--text-primary);">
                        <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                    </div>
                    <div style="font-size:11px;color:var(--text-muted);font-family:monospace;"><?= e($m['member_code']) ?></div>
                </div>
                <div class="d-flex gap-2">
                    <?php foreach ($statusTypes as $st):
                        $stClass = $st === 'Present' ? 'btn-success' : ($st === 'Excused' ? 'btn-warning' : 'btn-danger');
                    ?>
                    <label style="cursor:pointer;">
                        <input type="radio" name="entries[<?= $m['id'] ?>]" value="<?= $st ?>"
                               class="d-none att-radio"
                               <?= $curStatus === $st ? 'checked' : '' ?>
                               data-status="<?= strtolower($st) ?>">
                        <span class="btn btn-sm <?= $curStatus === $st ? $stClass : 'btn-outline' ?> att-btn-label">
                            <?= $st ?>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <div style="padding:16px 20px;border-top:1px solid var(--border-color);display:flex;gap:12px;">
            <button type="submit" class="btn btn-primary" style="min-width:160px;">
                <i class="bi bi-floppy"></i> Save Attendance
            </button>
            <a href="index.php" class="btn btn-outline">Cancel</a>
        </div>
    </div>
</form>

<script>
// Radio button visual toggle
document.querySelectorAll('.att-radio').forEach(radio => {
    radio.addEventListener('change', function () {
        const row = this.closest('.member-att-row');
        const labels = row.querySelectorAll('.att-btn-label');
        const radios = row.querySelectorAll('.att-radio');
        labels.forEach((lbl, i) => {
            const s = radios[i].dataset.status;
            lbl.className = 'btn btn-sm ' + (radios[i].checked
                ? (s === 'present' ? 'btn-success' : s === 'excused' ? 'btn-warning' : 'btn-danger')
                : 'btn-outline') + ' att-btn-label';
        });
    });
});

// Mark all
document.getElementById('markAllPresent')?.addEventListener('click', () => {
    document.querySelectorAll('.att-radio[value="Present"]').forEach(r => { r.checked = true; r.dispatchEvent(new Event('change')); });
});
document.getElementById('markAllAbsent')?.addEventListener('click', () => {
    document.querySelectorAll('.att-radio[value="Absent"]').forEach(r => { r.checked = true; r.dispatchEvent(new Event('change')); });
});

// Filter
document.getElementById('memberFilter')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.member-att-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>
