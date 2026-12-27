<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();

$departments = $db->query(
    'SELECT d.*, m.first_name, m.last_name,
     (SELECT COUNT(*) FROM member_departments md WHERE md.department_id = d.id) AS member_count
     FROM departments d
     LEFT JOIN members m ON d.leader_id = m.id
     ORDER BY d.name ASC'
)->fetchAll();

$pageTitle  = 'Departments';
$active     = 'departments';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Departments']];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-building-fill me-2 text-primary-cms"></i>Departments & Ministries</h1>
        <p>Manage church departments and assign members</p>
    </div>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Department
    </a>
</div>

<?php if (empty($departments)): ?>
<div class="empty-state">
    <div class="empty-icon"><i class="bi bi-building-x"></i></div>
    <h5>No departments yet</h5>
    <p>Add your first department or ministry to get started.</p>
    <a href="add.php" class="btn btn-primary">Add Department</a>
</div>
<?php else: ?>

<div class="row g-3">
    <?php
    $icons = ['⛪','🎵','🤝','🙏','👶','📡','❤️'];
    $colors = ['purple','emerald','amber','rose','blue','purple','emerald'];
    foreach ($departments as $i => $dept):
        $colorClass = $colors[$i % count($colors)];
    ?>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body" style="padding:24px;">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon <?= $colorClass ?>" style="width:48px;height:48px;font-size:20px;">
                        <?= $icons[$i % count($icons)] ?>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="edit.php?id=<?= $dept['id'] ?>" class="btn btn-icon btn-warning" data-bs-toggle="tooltip" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="delete.php?id=<?= $dept['id'] ?>"
                           class="btn btn-icon btn-danger"
                           data-confirm="Delete department '<?= e($dept['name']) ?>'? Members will be unassigned."
                           data-bs-toggle="tooltip" title="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>

                <h5 style="font-size:15px;font-weight:700;margin-bottom:6px;"><?= e($dept['name']) ?></h5>

                <?php if ($dept['description']): ?>
                <p style="font-size:12px;color:var(--text-muted);margin-bottom:12px;line-height:1.5;">
                    <?= e(substr($dept['description'], 0, 100)) ?><?= strlen($dept['description']) > 100 ? '...' : '' ?>
                </p>
                <?php endif; ?>

                <div class="separator"></div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size:22px;font-weight:700;color:var(--primary-light);">
                            <?= $dept['member_count'] ?>
                        </div>
                        <div style="font-size:11px;color:var(--text-muted);">Members</div>
                    </div>
                    <?php if ($dept['first_name']): ?>
                    <div class="text-end">
                        <div style="font-size:11px;color:var(--text-muted);">Leader</div>
                        <div style="font-size:12px;font-weight:600;color:var(--text-primary);">
                            <?= e($dept['first_name'] . ' ' . $dept['last_name']) ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <span style="font-size:11px;color:var(--text-muted);">No leader assigned</span>
                    <?php endif; ?>
                </div>

                <!-- Assign Member Button -->
                <div class="mt-3">
                    <a href="assign.php?id=<?= $dept['id'] ?>" class="btn btn-outline btn-sm w-100">
                        <i class="bi bi-person-plus"></i> Manage Members
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once '../../includes/footer.php'; ?>
