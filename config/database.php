<?php
// ============================================================
// CHURCH MANAGEMENT SYSTEM - DATABASE CONFIGURATION
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'church_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'Grace Chapel Church');
define('SITE_SHORT', 'GCC');
define('SITE_VERSION', '1.0.0');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('
            <!DOCTYPE html>
            <html>
            <head>
                <title>Database Error</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            </head>
            <body class="bg-danger text-white d-flex align-items-center justify-content-center vh-100">
                <div class="text-center p-5">
                    <h2><i class="bi bi-exclamation-triangle"></i> Database Connection Failed</h2>
                    <p class="lead">Please ensure XAMPP MySQL is running and the database <strong>' . DB_NAME . '</strong> has been imported.</p>
                    <p class="small">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
                </div>
            </body>
            </html>');
        }
    }
    return $pdo;
}

// Auth helper — call at top of every protected page
function requireLogin(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . getBaseUrl() . 'index.php');
        exit;
    }
}

function getBaseUrl(): string {
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    // Walk up until we hit the app root (contains index.php)
    $parts = explode('/', trim($script, '/'));
    // Find the project folder index
    $base = '';
    foreach ($parts as $p) {
        $base .= '/' . $p;
        if (strtolower($p) === 'church management system' || strtolower($p) === 'church_management_system' || strtolower($p) === 'church-management-system') {
            break;
        }
    }
    return $base . '/';
}

function baseUrl(string $path = ''): string {
    return getBaseUrl() . ltrim($path, '/');
}

function e(mixed $val): string {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

function formatDate(?string $date, string $format = 'd M Y'): string {
    if (!$date) return '—';
    return (new DateTime($date))->format($format);
}

function formatMoney(float $amount): string {
    return 'GHS ' . number_format($amount, 2);
}

function flash(string $type, string $message): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
