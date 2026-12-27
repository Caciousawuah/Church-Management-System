<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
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
    if (empty($data['title']))      $errors[] = 'Event title is required.';
    if (empty($data['event_date'])) $errors[] = 'Event date is required.';

    if (empty($errors)) {
        $db->prepare("INSERT INTO events (title, description, event_date, event_time, venue, type, status, created_by)
                      VALUES (?,?,?,?,?,?,?,?)")
           ->execute([$data['title'],$data['description'],$data['event_date'],$data['event_time'],$data['venue'],$data['type'],$data['status'],$_SESSION['user_id']]);
        flash('success', 'Event "' . $data['title'] . '" created!');
        header('Location: index.php');
        exit;
    }
} else {
    $data = ['status' => 'Upcoming', 'type' => 'Service', 'event_date' => date('Y-m-d')];
}

$pageTitle  = 'Add Event';
$active     = 'events';
$depth      = 2;
$breadcrumb = [['label' => 'Home', 'url' => '../../dashboard.php'], ['label' => 'Events', 'url' => 'index.php'], ['label' => 'Add']];
require_once '../../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="bi bi-calendar-plus-fill me-2 text-primary-cms"></i>Add Event</h1><p>Schedule a new church event or programme</p></div>
    <a href="index.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert-cms alert-danger-cms mb-4"><i class="bi bi-exclamation-circle-fill"></i> <?= e($errors[0]) ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0" style="font-size:14px;"><i class="bi bi-calendar-event me-2 text-primary-cms"></i>Event Details</h6></div>
            <div class="card-body">
                <form method="POST" data-validate>
                    <div class="form-group">
                        <label class="form-label">Event Title *</label>
                        <input type="text" name="title" class="form-control"
                               value="<?= e($data['title'] ?? '') ?>"
                               placeholder="e.g. Sunday Worship Service" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Brief description of the event..."><?= e($data['description'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Event Date *</label>
                                <input type="date" name="event_date" class="form-control"
                                       value="<?= e($data['event_date'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Event Time</label>
                                <input type="time" name="event_time" class="form-control"
                                       value="<?= e($data['event_time'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">Venue / Location</label>
                                <input type="text" name="venue" class="form-control"
                                       value="<?= e($data['venue'] ?? '') ?>"
                                       placeholder="e.g. Main Sanctuary">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Event Type</label>
                                <select name="type" class="form-select">
                                    <?php foreach ($types as $t): ?>
                                    <option value="<?= $t ?>" <?= ($data['type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <?php foreach ($statuses as $s): ?>
                                    <option value="<?= $s ?>" <?= ($data['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="separator"></div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">
                            <i class="bi bi-calendar-plus"></i> Save Event
                        </button>
                        <a href="index.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
