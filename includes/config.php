<?php
// Buffer output so pages can still redirect after header.php has printed HTML
ob_start();

// FINUPS Database Configuration
define('DB_HOST', getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost');
define('DB_USER', getenv('DB_USER') !== false ? getenv('DB_USER') : 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'finups_db');
define('SITE_NAME', 'FINUPS');
define('SITE_TAGLINE', 'Express Delivery, Courier & Shipping Services');
define('SITE_URL', getenv('SITE_URL') !== false ? getenv('SITE_URL') : 'http://localhost/finups');
define('SITE_EMAIL', 'support@finups.com');
define('SITE_PHONE', '+1 800 346 8771');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

function generateTrackingNumber() {
    return 'FNX-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
}

function generateAccountNumber() {
    return 'FN-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    if (!$date) return 'N/A';
    return date('M j, Y', strtotime($date));
}

function formatDateTime($datetime) {
    if (!$datetime) return 'N/A';
    return date('M j, Y g:i A', strtotime($datetime));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}


function getStatusColor($status) {
    $colors = [
        'pending' => '#f59e0b',
        'picked_up' => '#3b82f6',
        'in_transit' => '#8b5cf6',
        'out_for_delivery' => '#f97316',
        'delivered' => '#10b981',
        'exception' => '#ef4444',
        'cancelled' => '#6b7280',
    ];
    return $colors[$status] ?? '#6b7280';
}

function getStatusLabel($status) {
    $labels = [
        'pending' => 'Pending',
        'picked_up' => 'Picked Up',
        'in_transit' => 'In Transit',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'exception' => 'Exception',
        'cancelled' => 'Cancelled',
    ];
    return $labels[$status] ?? ucfirst($status);
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// ---------- "Remember me" ----------
define('REMEMBER_COOKIE', 'finups_remember');
define('REMEMBER_DAYS', 30);

function setRememberCookie($value, $expires) {
    setcookie(REMEMBER_COOKIE, $value, [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function loginUser(array $user) {
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['role']      = $user['role'];
}

function rememberUser($userId) {
    $selector  = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(32));
    $expires   = time() + REMEMBER_DAYS * 86400;
    getDB()->prepare("INSERT INTO remember_tokens (user_id, selector, validator_hash, expires_at) VALUES (?,?,?,?)")
           ->execute([$userId, $selector, hash('sha256', $validator), date('Y-m-d H:i:s', $expires)]);
    setRememberCookie($selector . ':' . $validator, $expires);
}

function forgetUser() {
    $cookie = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (!is_string($cookie) || $cookie === '') return;
    $selector = explode(':', $cookie)[0];
    getDB()->prepare("DELETE FROM remember_tokens WHERE selector=?")->execute([$selector]);
    setRememberCookie('', time() - 3600);
    unset($_COOKIE[REMEMBER_COOKIE]);
}

function restoreRememberedLogin() {
    $cookie = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (isLoggedIn() || !is_string($cookie) || substr_count($cookie, ':') !== 1) return;
    [$selector, $validator] = explode(':', $cookie);

    $stmt = getDB()->prepare(
        "SELECT t.validator_hash, t.expires_at, u.id, u.full_name, u.role
         FROM remember_tokens t JOIN users u ON u.id = t.user_id
         WHERE t.selector=? AND u.is_active=1");
    $stmt->execute([$selector]);
    $row = $stmt->fetch();

    if ($row && strtotime($row['expires_at']) > time()
        && hash_equals($row['validator_hash'], hash('sha256', $validator))) {
        loginUser($row);
    } else {
        forgetUser();
    }
}

if (session_status() === PHP_SESSION_ACTIVE) {
    restoreRememberedLogin();
}