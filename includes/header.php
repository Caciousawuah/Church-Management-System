<?php
// includes/header.php — included at the top of every protected page
if (session_status() === PHP_SESSION_NONE) session_start();

$depth  = isset($depth)  ? $depth  : 0;          // how many dirs deep from root
$active = isset($active) ? $active : '';          // which nav item is active

// Build relative root path
$root = str_repeat('../', $depth);

// Site name from config (fallback)
$siteName  = defined('SITE_NAME') ? SITE_NAME : 'Church Management System';
$siteShort = defined('SITE_SHORT') ? SITE_SHORT : 'CMS';

$userName = htmlspecialchars($_SESSION['user_name'] ?? 'Admin');
$userRole = htmlspecialchars($_SESSION['user_role'] ?? 'admin');
$userInit = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $siteName ?> — Church Administration System">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?><?= e($siteName) ?></title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
</head>
<body>

<!-- Sidebar overlay for mobile -->
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:999;backdrop-filter:blur(4px);"
     onclick="document.querySelector('.sidebar').classList.remove('open');this.style.display='none';"></div>

<div class="cms-wrapper">
    <!-- ==================== SIDEBAR ==================== -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">⛪</div>
            <div class="brand-text">
                <h6><?= e($siteName) ?></h6>
                <span>Management System</span>
            </div>
        </div>

        <div class="sidebar-nav">
            <div class="nav-section-label">Main</div>

            <a href="<?= $root ?>dashboard.php"
               class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>

            <div class="nav-section-label">Church Records</div>

            <a href="<?= $root ?>modules/members/index.php"
               class="nav-link <?= $active === 'members' ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i> Members
            </a>

            <a href="<?= $root ?>modules/departments/index.php"
               class="nav-link <?= $active === 'departments' ? 'active' : '' ?>">
                <i class="bi bi-building-fill"></i> Departments
            </a>

            <div class="nav-section-label">Activity</div>

            <a href="<?= $root ?>modules/attendance/index.php"
               class="nav-link <?= $active === 'attendance' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-check-fill"></i> Attendance
            </a>

            <a href="<?= $root ?>modules/events/index.php"
               class="nav-link <?= $active === 'events' ? 'active' : '' ?>">
                <i class="bi bi-calendar-event-fill"></i> Events
            </a>

            <div class="nav-section-label">Finance</div>

            <a href="<?= $root ?>modules/offerings/index.php"
               class="nav-link <?= $active === 'offerings' ? 'active' : '' ?>">
                <i class="bi bi-cash-coin"></i> Offerings
            </a>

        </div>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar"><?= $userInit ?></div>
                <div class="user-info flex-1">
                    <div class="name"><?= $userName ?></div>
                    <div class="role"><?= $userRole ?></div>
                </div>
                <a href="<?= $root ?>logout.php"
                   data-bs-toggle="tooltip" title="Logout"
                   style="color:var(--text-muted);font-size:16px;padding:4px;">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </nav><!-- /sidebar -->

    <!-- ==================== MAIN ==================== -->
    <div class="main-content">
        <!-- Top bar -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="topbar-btn" id="sidebarToggle" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="page-title"><?= isset($pageTitle) ? e($pageTitle) : e($siteName) ?></div>
                    <?php if (!empty($breadcrumb)): ?>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <?php foreach ($breadcrumb as $i => $crumb): ?>
                                <?php if ($i < count($breadcrumb) - 1 && isset($crumb['url'])): ?>
                                    <li class="breadcrumb-item"><a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item active"><?= e($crumb['label']) ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
            <div class="topbar-right">
                <span class="badge-cms badge-active" style="font-size:11px;">
                    <i class="bi bi-circle-fill" style="font-size:7px;"></i> Live
                </span>
            </div>
        </div>

        <div class="content-area">
<?php
// Display flash message if any
$flash = getFlash();
if ($flash):
    $fType = $flash['type'] === 'success' ? 'alert-success-cms'
           : ($flash['type'] === 'danger'  ? 'alert-danger-cms'
           : ($flash['type'] === 'warning' ? 'alert-warning-cms' : 'alert-info-cms'));
    $fIcon = $flash['type'] === 'success' ? 'bi-check-circle-fill'
           : ($flash['type'] === 'danger'  ? 'bi-exclamation-circle-fill'
           : ($flash['type'] === 'warning' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill'));
?>
    <div class="alert-cms <?= $fType ?>" data-auto-dismiss>
        <i class="bi <?= $fIcon ?>"></i>
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
