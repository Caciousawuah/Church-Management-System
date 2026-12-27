<?php
// ============================================================
// LOGIN PAGE — index.php
// ============================================================
session_start();

// If already logged in, redirect to dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session to prevent fixation
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['username']  = $user['username'];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Grace Chapel Church Management System — Secure Login">
    <title>Login — Grace Chapel Church Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Background orbs -->
<div class="login-bg-orb orb1"></div>
<div class="login-bg-orb orb2"></div>
<div class="login-bg-orb orb3"></div>

<div class="login-wrapper">
    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <div class="logo-icon">⛪</div>
            <h4>Grace Chapel Church</h4>
            <p>Management System</p>
        </div>

        <!-- Error Alert -->
        <?php if ($error): ?>
        <div class="alert-cms alert-danger-cms mb-4">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= e($error) ?>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="" data-validate id="loginForm">
            <div class="form-group">
                <label class="form-label" for="username">
                    <i class="bi bi-person-fill me-1"></i>Username
                </label>
                <div class="input-group-icon">
                    <i class="bi bi-person"></i>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-control"
                           placeholder="Enter your username"
                           value="<?= e($_POST['username'] ?? '') ?>"
                           required
                           autocomplete="username"
                           autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">
                    <i class="bi bi-lock-fill me-1"></i>Password
                </label>
                <div class="input-group-icon" style="position:relative;">
                    <i class="bi bi-lock"></i>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required
                           autocomplete="current-password"
                           style="padding-right:44px;">
                    <button type="button" id="togglePass"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:16px;"
                            aria-label="Toggle password visibility">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2" style="padding:12px;font-size:14px;letter-spacing:0.3px;">
                <i class="bi bi-box-arrow-in-right"></i> Sign In to Dashboard
            </button>
        </form>

        <!-- Footer note -->
        <div class="text-center mt-4" style="font-size:11px;color:var(--text-muted);">
            <i class="bi bi-shield-lock-fill me-1" style="color:var(--primary-light);"></i>
            Secured with PHP Sessions &amp; Password Hashing
        </div>

        <div class="separator"></div>

        <div class="text-center" style="font-size:11px;color:var(--text-muted);">
            Developed by <span style="color:var(--primary-light);">Awuah Cacious Atta</span>
            &bull; ICT243 — AAMUSTED <?= date('Y') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<script>
    // Toggle password visibility
    document.getElementById('togglePass').addEventListener('click', function () {
        const pass = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (pass.type === 'password') {
            pass.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pass.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
</script>
</body>
</html>
