<?php
ob_start(); // Buffer all output to prevent "headers already sent" errors

// Suppress non-fatal errors from appearing inline on the page
ini_set('display_errors', 0);
error_reporting(E_ALL);

// ── Database ────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aniexpress_db');

define('SITE_NAME', 'AniExpress');
define('SITE_URL',  'http://localhost/AniExpress');
define('CURRENCY',  '₱');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
                 PDO::ATTR_EMULATE_PREPARES=>false]
            );
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:32px;background:#fef2f2;border-radius:16px;border:1px solid #fca5a5">
                <h2 style="color:#991b1b;margin-bottom:10px">⚠ Database Connection Failed</h2>
                <p style="color:#7f1d1d;font-size:14px;margin-bottom:8px">Check your settings in <code>includes/config.php</code> and make sure you have imported <code>database.sql</code>.</p>
                <code style="font-size:12px;color:#991b1b">'.htmlspecialchars($e->getMessage()).'</code>
            </div>');
        }
    }
    return $pdo;
}

if (session_status() === PHP_SESSION_NONE) session_start();

// ── Auth helpers ────────────────────────────────────────────
function isLoggedIn(): bool  { return !empty($_SESSION['user_id']); }
function isBuyer(): bool     { return ($_SESSION['role'] ?? '') === 'buyer'; }
function isFarmer(): bool    { return ($_SESSION['role'] ?? '') === 'farmer'; }
function isAdmin(): bool     { return ($_SESSION['role'] ?? '') === 'admin'; }

function requireLogin(string $redirect = ''): void {
    if (!isLoggedIn()) {
        $q = $redirect ? '?redirect='.urlencode($redirect) : '';
        header('Location: '.SITE_URL.'/pages/login.php'.$q); exit;
    }
}
function requireAdmin(): void {
    if (!isAdmin()) { header('Location: '.SITE_URL.'/index.php'); exit; }
}
function requireFarmer(): void {
    if (!isFarmer() && !isAdmin()) { header('Location: '.SITE_URL.'/index.php'); exit; }
}

function redirect(string $url): void { header("Location: $url"); exit; }

// ── Sanitize / format ───────────────────────────────────────
function sanitize($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function formatPrice($amount): string {
    return CURRENCY.number_format((float)$amount, 2);
}

// ── Flash messages ──────────────────────────────────────────
function flash(string $msg, string $type = 'success'): void {
    $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type];
}
function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f;
    }
    return null;
}

// ── Cart ────────────────────────────────────────────────────
function getCartCount(): int {
    if (!isLoggedIn()) {
        return empty($_SESSION['cart']) ? 0 : array_sum($_SESSION['cart']);
    }
    try {
        $s = getDB()->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id=?");
        $s->execute([$_SESSION['user_id']]);
        return (int)$s->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}
function getCartTotal(): float {
    if (!isLoggedIn()) return 0;
    try {
        $s = getDB()->prepare("SELECT COALESCE(SUM(p.price*c.quantity),0) FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
        $s->execute([$_SESSION['user_id']]);
        return (float)$s->fetchColumn();
    } catch (Exception $e) {
        return 0.0;
    }
}

// ── Farmer profile helper ───────────────────────────────────
function getFarmerProfile(int $userId): ?array {
    $s = getDB()->prepare("SELECT fp.*, u.email, u.phone, u.full_name, u.avatar, u.avatar_color AS user_avatar_color FROM farmer_profiles fp JOIN users u ON fp.user_id=u.id WHERE fp.user_id=?");
    $s->execute([$userId]);
    return $s->fetch() ?: null;
}

function initials(string $name): string {
    $parts = explode(' ', trim($name));
    return strtoupper(substr($parts[0],0,1).(isset($parts[1])?substr($parts[1],0,1):''));
}

$AVATAR_COLORS = ['#2D6A4F','#52B788','#E9A84C','#1C3A2B','#457b9d','#e76f51','#6a994e','#8338ec'];
