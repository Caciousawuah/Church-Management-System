<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$evStmt = $db->prepare('SELECT * FROM events WHERE id = ?');
$evStmt->execute([$id]);
$event = $evStmt->fetch();
if (!$event) { flash('danger','Event not found.'); header('Location: index.php'); exit; }

$errors = [];
$types    = ['Service','Meeting','Outreach','Conference','Other'];
$statuses = ['Upcoming','Ongoing','Completed','Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title'       => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'event_date'  => $_POST['event_date'] ?? '',
        'event_time'  => $_POST['event_time'] ?: null,
        'venue'       => trim($_POST['venue'] ?? ''),
        'type'        => $_POST['type'] ?? 'Service',
        'status'      => $_POST['status'] ?? 'Upcoming',
    ];
    if (empty($data['title']))      $errors[] = 'Title is required.';
    if (empty($data['event_date'])) $errors[] = 'Date is required.';
    if (empty($errors)) {
        $db->prepare("UPDATE events SET title=?,description=?,event_date=?,event_time=?,venue=?,type=?,status=? WHERE id=?")
           ->execute([$data['title'],$data['description'],$data['event_date'],$data['event_time'],$data['venue'],$data['type'],$data['status'],$id]);
        flash('success','Event updated!');
        header('Location: index.php');
        exit;
    }
} else {
    $data = $event;
}

$pageTitle  = 'Edit Event';
$active     = 'events';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Events', 'url' => 'index.php'], ['label' => 'Edit']];
require_once '../../includes/header.php';
?>
<div class="page-header">
    <div><h1><i class="bi bi-pencil-fill me-2 text-gold"></i>Edit Event</h1></div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>
<?php if (!empty($errors)): ?><div class="alert-cms alert-danger-cms mb-4"><i class="bi bi-exclamation-circle-fill"></i> <?= e($errors[0]) ?></div><?php endif; ?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0" style="font-size:14px;"><i class="bi bi-calendar-event me-2"></i>Event Details</h6></div>
            <div class="card-body">
                <form method="POST" action="?id=<?= $id ?>" data-validate>
                    <div class="form-group">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="<?= e($data['title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($data['description'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Date *</label>
                                <input type="date" name="event_date" class="form-control" value="<?= e($data['event_date'] ?? '') ?>" required></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Time</label>
                                <input type="time" name="event_time" class="form-control" value="<?= e($data['event_time'] ?? '') ?>"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-group"><label class="form-label">Venue</label>
                                <input type="text" name="venue" class="form-control" value="<?= e($data['venue'] ?? '') ?>"></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <?php foreach ($types as $t): ?><option value="<?= $t ?>" <?= ($data['type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
                                </select></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group"><label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= ($data['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
                                </select></div>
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
