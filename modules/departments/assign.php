<?php
// Assign / manage members for a department
require_once '../../config/database.php';
requireLogin();
$db  = getDB();
$id  = (int)($_GET['id'] ?? 0);
$deptStmt = $db->prepare('SELECT * FROM departments WHERE id = ?');
$deptStmt->execute([$id]);
$dept = $deptStmt->fetch();
if (!$dept) { flash('danger','Department not found.'); header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = array_map('intval', $_POST['members'] ?? []);
    // Remove all and re-insert
    $db->prepare('DELETE FROM member_departments WHERE department_id = ?')->execute([$id]);
    foreach ($selected as $mid) {
        if ($mid > 0) {
            $db->prepare('INSERT IGNORE INTO member_departments (member_id, department_id, joined_at) VALUES (?,?,CURDATE())')
               ->execute([$mid, $id]);
        }
    }
    flash('success', 'Members updated for "' . $dept['name'] . '"!');
    header('Location: index.php');
    exit;
}

$allMembers = $db->query("SELECT id, first_name, last_name, member_code FROM members WHERE status='Active' ORDER BY first_name")->fetchAll();
$assigned   = $db->prepare('SELECT member_id FROM member_departments WHERE department_id = ?');
$assigned->execute([$id]);
$assignedIds = array_column($assigned->fetchAll(), 'member_id');

$pageTitle  = 'Manage Members — ' . $dept['name'];
$active     = 'departments';
$depth      = 2;
$breadcrumb = [
    ['label' => 'Home',        'url' => '../../dashboard.php'],
    ['label' => 'Departments', 'url' => 'index.php'],
    ['label' => 'Manage Members'],
];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-person-lines-fill me-2 text-primary-cms"></i>Manage Members</h1>
        <p>Assign members to: <strong><?= e($dept['name']) ?></strong></p>
    </div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0" style="font-size:14px;">
                    <i class="bi bi-people me-2 text-primary-cms"></i>
                    Select Members (<?= count($assignedIds) ?> currently assigned)
                </h6>
                <div style="font-size:12px;color:var(--text-muted);">
                    Check members to assign to this department
                </div>
            </div>
            <div class="card-body">
                <!-- Search within form -->
                <div class="mb-3">
                    <div class="input-group-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="memberSearch" class="form-control" placeholder="Search members...">
                    </div>
                </div>
                <form method="POST" action="?id=<?= $id ?>">
                    <div id="memberList" style="max-height:400px;overflow-y:auto;padding-right:6px;">
                        <?php if (empty($allMembers)): ?>
                            <div style="text-align:center;padding:40px;color:var(--text-muted);">No active members available.</div>
                        <?php else: ?>
                        <?php foreach ($allMembers as $m): ?>
                        <label style="display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:8px;cursor:pointer;border:1px solid transparent;margin-bottom:4px;transition:all 0.2s;"
                               class="member-check-row <?= in_array($m['id'], $assignedIds) ? 'assigned' : '' ?>"
                               onmouseover="this.style.background='rgba(79,70,229,0.08)'"
                               onmouseout="this.style.background=this.querySelector('input').checked ? 'rgba(79,70,229,0.12)' : ''">
                            <input type="checkbox" name="members[]"
                                   value="<?= $m['id'] ?>"
                                   <?= in_array($m['id'], $assignedIds) ? 'checked' : '' ?>
                                   style="width:18px;height:18px;accent-color:var(--primary);"
                                   onchange="this.closest('label').style.background = this.checked ? 'rgba(79,70,229,0.12)' : ''">
                            <div class="member-avatar" style="width:32px;height:32px;font-size:12px;">
                                <?= strtoupper(substr($m['first_name'],0,1) . substr($m['last_name'],0,1)) ?>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:13px;font-weight:600;color:var(--text-primary);">
                                    <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);font-family:monospace;">
                                    <?= e($m['member_code']) ?>
                                </div>
                            </div>
                            <?php if (in_array($m['id'], $assignedIds)): ?>
                                <span class="badge-cms badge-active" style="font-size:10px;">Assigned</span>
                            <?php endif; ?>
                        </label>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="separator"></div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <i class="bi bi-floppy"></i> Save Assignments
                        </button>
                        <a href="index.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('memberSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.member-check-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>
