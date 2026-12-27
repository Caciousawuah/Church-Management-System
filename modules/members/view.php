<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare('SELECT * FROM members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    flash('danger', 'Member not found.');
    header('Location: index.php');
    exit;
}

// Member's departments
$depts = $db->prepare(
    'SELECT d.name FROM departments d
     JOIN member_departments md ON d.id = md.department_id
     WHERE md.member_id = ?'
);
$depts->execute([$id]);
$departments = $depts->fetchAll(PDO::FETCH_COLUMN);

// Attendance stats
$totalPresent = $db->prepare("SELECT COUNT(*) FROM attendance WHERE member_id = ? AND status = 'Present'");
$totalPresent->execute([$id]);
$totalPresent = $totalPresent->fetchColumn();

$totalAbsent = $db->prepare("SELECT COUNT(*) FROM attendance WHERE member_id = ? AND status = 'Absent'");
$totalAbsent->execute([$id]);
$totalAbsent = $totalAbsent->fetchColumn();

// Total offerings
$totalOff = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM offerings WHERE member_id = ?");
$totalOff->execute([$id]);
$totalOffering = $totalOff->fetchColumn();

// Recent attendance
$recentAtt = $db->prepare(
    "SELECT * FROM attendance WHERE member_id = ? ORDER BY attendance_date DESC LIMIT 5"
);
$recentAtt->execute([$id]);
$recentAttendance = $recentAtt->fetchAll();

$pageTitle  = 'Member Profile';
$active     = 'members';
$depth      = 2;
$breadcrumb = [
    ['label' => 'Home',    'url' => '../../dashboard.php'],
    ['label' => 'Members', 'url' => 'index.php'],
    ['label' => e($member['first_name'] . ' ' . $member['last_name'])],
];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-person-circle me-2 text-primary-cms"></i>Member Profile</h1>
        <p>Detailed information for this member</p>
    </div>
    <div class="d-flex gap-2">
        <a href="edit.php?id=<?= $id ?>" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="index.php" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Card -->
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body text-center" style="padding:32px;">
                <div class="member-avatar xl mx-auto mb-3">
                    <?= strtoupper(substr($member['first_name'],0,1) . substr($member['last_name'],0,1)) ?>
                </div>
                <h4 style="font-size:20px;font-weight:700;margin-bottom:4px;">
                    <?= e($member['first_name'] . ' ' . $member['last_name']) ?>
                </h4>
                <div style="font-family:monospace;font-size:12px;color:var(--primary-light);margin-bottom:12px;">
                    <?= e($member['member_code']) ?>
                </div>
                <span class="badge-cms badge-<?= strtolower($member['status']) ?> mb-3">
                    <?= e($member['status']) ?>
                </span>

                <div class="separator"></div>

                <!-- Quick Stats -->
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div style="font-size:20px;font-weight:700;color:var(--primary-light);"><?= $totalPresent ?></div>
                        <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;">Present</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:20px;font-weight:700;color:#fca5a5;"><?= $totalAbsent ?></div>
                        <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;">Absent</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:14px;font-weight:700;color:var(--accent-light);">
                            <?= number_format((float)$totalOffering, 0) ?>
                        </div>
                        <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;">GHS Given</div>
                    </div>
                </div>

                <div class="separator"></div>

                <!-- Departments -->
                <div class="text-start">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:var(--text-muted);letter-spacing:0.8px;margin-bottom:8px;">
                        Departments
                    </div>
                    <?php if (empty($departments)): ?>
                        <div style="font-size:12px;color:var(--text-muted);">Not assigned to any department</div>
                    <?php else: ?>
                        <?php foreach ($departments as $dept): ?>
                            <span class="badge-cms badge-upcoming mb-1 d-inline-block"><?= e($dept) ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Details -->
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-info-circle me-2 text-primary-cms"></i>Personal Details</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php
                    $fields = [
                        ['Gender',         $member['gender']],
                        ['Date of Birth',  $member['date_of_birth'] ? formatDate($member['date_of_birth']) : '—'],
                        ['Marital Status', $member['marital_status'] ?? '—'],
                        ['Occupation',     $member['occupation'] ?? '—'],
                        ['Phone',          $member['phone'] ?? '—'],
                        ['Email',          $member['email'] ?? '—'],
                        ['Address',        $member['address'] ?? '—'],
                        ['Join Date',      formatDate($member['join_date'])],
                        ['Baptism Date',   $member['baptism_date'] ? formatDate($member['baptism_date']) : '—'],
                    ];
                    foreach ($fields as [$label, $value]):
                    ?>
                    <div class="col-12 col-sm-6">
                        <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);">
                            <?= e($label) ?>
                        </div>
                        <div style="color:var(--text-primary);font-size:13.5px;margin-top:3px;">
                            <?= e($value) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <?php if ($member['notes']): ?>
                    <div class="col-12">
                        <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);">Notes</div>
                        <div style="color:var(--text-secondary);font-size:13px;margin-top:3px;background:rgba(255,255,255,0.03);padding:10px;border-radius:8px;">
                            <?= nl2br(e($member['notes'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0" style="font-size:14px;"><i class="bi bi-clipboard2-check me-2 text-gold"></i>Recent Attendance</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentAttendance)): ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-clipboard2-x"></i></div>
                        <h5>No attendance records</h5>
                    </div>
                <?php else: ?>
                <table class="table-custom">
                    <thead>
                        <tr><th>Date</th><th>Service</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentAttendance as $att): ?>
                    <tr>
                        <td><?= formatDate($att['attendance_date']) ?></td>
                        <td><?= e($att['service_type']) ?></td>
                        <td>
                            <span class="badge-cms <?= $att['status'] === 'Present' ? 'badge-active' : ($att['status'] === 'Excused' ? 'badge-transferred' : 'badge-inactive') ?>">
                                <?= e($att['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
