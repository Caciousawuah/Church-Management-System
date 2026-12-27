<?php
// ============================================================
// DASHBOARD — dashboard.php
// ============================================================
require_once 'config/database.php';
requireLogin();

$db = getDB();

// ---- Stats ----
$totalMembers     = $db->query('SELECT COUNT(*) FROM members WHERE status = "Active"')->fetchColumn();
$totalDepartments = $db->query('SELECT COUNT(*) FROM departments')->fetchColumn();
$upcomingEvents   = $db->query('SELECT COUNT(*) FROM events WHERE status = "Upcoming" AND event_date >= CURDATE()')->fetchColumn();

$monthlyOffering  = $db->query(
    'SELECT COALESCE(SUM(amount),0) FROM offerings
     WHERE MONTH(offering_date) = MONTH(CURDATE()) AND YEAR(offering_date) = YEAR(CURDATE())'
)->fetchColumn();

$totalOffering    = $db->query('SELECT COALESCE(SUM(amount),0) FROM offerings')->fetchColumn();
$totalMembersAll  = $db->query('SELECT COUNT(*) FROM members')->fetchColumn();

// ---- Recent Members (5) ----
$recentMembers = $db->query(
    'SELECT id, first_name, last_name, gender, phone, status, join_date
     FROM members ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

// ---- Upcoming Events (5) ----
$events = $db->query(
    'SELECT * FROM events WHERE event_date >= CURDATE()
     ORDER BY event_date ASC LIMIT 5'
)->fetchAll();

// ---- Offering by Type (chart) ----
$offeringTypes = $db->query(
    'SELECT type, SUM(amount) as total FROM offerings
     WHERE YEAR(offering_date) = YEAR(CURDATE())
     GROUP BY type ORDER BY total DESC'
)->fetchAll();

// ---- Monthly Offering (last 6 months for bar chart) ----
$monthlyData = $db->query(
    "SELECT DATE_FORMAT(offering_date,'%b') as month,
            MONTH(offering_date) as m,
            SUM(amount) as total
     FROM offerings
     WHERE offering_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY MONTH(offering_date), DATE_FORMAT(offering_date,'%b')
     ORDER BY m ASC"
)->fetchAll();

// ---- Attendance this week ----
$weekAttendance = $db->query(
    "SELECT COUNT(*) FROM attendance
     WHERE status = 'Present'
     AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"
)->fetchColumn();

// ---- Department member counts ----
$deptCounts = $db->query(
    'SELECT d.name, COUNT(md.member_id) as cnt
     FROM departments d
     LEFT JOIN member_departments md ON d.id = md.department_id
     GROUP BY d.id ORDER BY cnt DESC LIMIT 6'
)->fetchAll();

// Page meta
$pageTitle = 'Dashboard';
$active    = 'dashboard';
$depth     = 0;
$breadcrumb = [['label' => 'Dashboard']];

require_once 'includes/header.php';
?>

<!-- ==================== STATS ROW ==================== -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $totalMembers ?>">0</div>
                <div class="stat-label">Active Members</div>
                <span class="stat-trend up mt-1 d-inline-block">
                    <i class="bi bi-arrow-up-short"></i> Total: <?= $totalMembersAll ?>
                </span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card emerald">
            <div class="stat-icon"><i class="bi bi-building-fill"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $totalDepartments ?>">0</div>
                <div class="stat-label">Departments</div>
                <span class="stat-trend up mt-1 d-inline-block">Ministries</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card amber">
            <div class="stat-icon"><i class="bi bi-calendar-event-fill"></i></div>
            <div>
                <div class="stat-value" data-count="<?= $upcomingEvents ?>">0</div>
                <div class="stat-label">Upcoming Events</div>
                <span class="stat-trend up mt-1 d-inline-block">Scheduled</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card rose">
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="stat-value" style="font-size:20px;">
                    GHS <?= number_format((float)$monthlyOffering, 0) ?>
                </div>
                <div class="stat-label">Monthly Offerings</div>
                <span class="stat-trend up mt-1 d-inline-block">
                    Total: GHS <?= number_format((float)$totalOffering, 0) ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ==================== CHARTS ROW ==================== -->
<div class="row g-3 mb-4">
    <!-- Monthly Offerings Bar Chart -->
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-0" style="font-size:14px;">
                        <i class="bi bi-bar-chart-fill me-2 text-primary-cms"></i>
                        Monthly Offerings (Last 6 Months)
                    </h6>
                </div>
                <a href="modules/offerings/index.php" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="offeringBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Offering Types Doughnut -->
    <div class="col-12 col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0" style="font-size:14px;">
                    <i class="bi bi-pie-chart-fill me-2 text-gold"></i>
                    Offering Types (This Year)
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="offeringDoughnut"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== TABLES ROW ==================== -->
<div class="row g-3">
    <!-- Recent Members -->
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0" style="font-size:14px;">
                    <i class="bi bi-person-plus-fill me-2 text-primary-cms"></i>
                    Recent Members
                </h6>
                <a href="modules/members/index.php" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-custom" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>Joined</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($recentMembers)): ?>
                            <tr><td colspan="5" class="text-center py-4" style="color:var(--text-muted);">No members yet</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentMembers as $m): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="member-avatar">
                                            <?= strtoupper(substr($m['first_name'],0,1) . substr($m['last_name'],0,1)) ?>
                                        </div>
                                        <div>
                                            <div style="font-weight:600;color:var(--text-primary);font-size:13px;">
                                                <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-cms badge-<?= strtolower($m['gender']) ?>">
                                        <?= e($m['gender']) ?>
                                    </span>
                                </td>
                                <td><?= e($m['phone'] ?: '—') ?></td>
                                <td><?= formatDate($m['join_date']) ?></td>
                                <td>
                                    <span class="badge-cms badge-<?= strtolower($m['status']) ?>">
                                        <?= e($m['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0" style="font-size:14px;">
                    <i class="bi bi-calendar-check-fill me-2 text-gold"></i>
                    Upcoming Events
                </h6>
                <a href="modules/events/index.php" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="card-body p-0" style="padding:0 !important;">
                <?php if (empty($events)): ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                        <h5>No upcoming events</h5>
                        <p>Schedule an event to see it here</p>
                        <a href="modules/events/add.php" class="btn btn-primary btn-sm">Add Event</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($events as $ev): ?>
                    <div style="padding:14px 20px;border-bottom:1px solid var(--border-color);display:flex;gap:14px;align-items:flex-start;">
                        <div style="min-width:44px;text-align:center;background:rgba(79,70,229,0.12);border-radius:10px;padding:8px 6px;border:1px solid rgba(79,70,229,0.2);">
                            <div style="font-size:18px;font-weight:700;color:var(--primary-light);line-height:1;">
                                <?= date('d', strtotime($ev['event_date'])) ?>
                            </div>
                            <div style="font-size:9px;text-transform:uppercase;color:var(--text-muted);letter-spacing:0.5px;">
                                <?= date('M', strtotime($ev['event_date'])) ?>
                            </div>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= e($ev['title']) ?>
                            </div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">
                                <i class="bi bi-clock me-1"></i>
                                <?= $ev['event_time'] ? date('g:i A', strtotime($ev['event_time'])) : 'TBD' ?>
                                <?php if ($ev['venue']): ?>
                                &bull; <i class="bi bi-geo-alt me-1"></i><?= e($ev['venue']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="badge-cms badge-upcoming" style="font-size:10px;white-space:nowrap;">
                            <?= e($ev['type']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ==================== INLINE CHART SCRIPTS ==================== -->
<?php
$barLabels = json_encode(array_column($monthlyData, 'month'));
$barData   = json_encode(array_column($monthlyData, 'total'));
$dLabels   = json_encode(array_column($offeringTypes, 'type'));
$dData     = json_encode(array_column($offeringTypes, 'total'));
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Bar chart
    createBarChart('offeringBarChart',
        <?= $barLabels ?>,
        [{
            label: 'Offerings (GHS)',
            data: <?= $barData ?>,
            backgroundColor: 'rgba(79,70,229,0.5)',
            borderColor: '#4f46e5',
            borderWidth: 2,
            borderRadius: 6,
            hoverBackgroundColor: 'rgba(79,70,229,0.8)'
        }]
    );

    // Doughnut chart
    createDoughnutChart(
        'offeringDoughnut',
        <?= $dLabels ?>,
        <?= $dData ?>,
        ['#4f46e5','#7c3aed','#10b981','#f59e0b','#ef4444','#3b82f6','#ec4899']
    );
});
</script>

<?php require_once 'includes/footer.php'; ?>
