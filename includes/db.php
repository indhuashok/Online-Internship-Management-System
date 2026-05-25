<?php
/**
 * Database Connection
 * Internship Management System
 * Uses PDO for secure database access
 */

// ── Load central configuration ───────────────
if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
} else {
    // Inline fallback if config.php is missing
    define('DB_HOST',    'localhost');
    define('DB_NAME',    'internship_db');
    define('DB_USER',    'root');
    define('DB_PASS',    '');
    define('DB_CHARSET', 'utf8mb4');
}

// ── Start Session (only if not already started) ─────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Create PDO Connection ────────────────────────────────
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Show a user-friendly error message
    die("
    <div style='font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f0f4ff;'>
      <div style='background:#fff;padding:40px;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,.1);max-width:500px;text-align:center;'>
        <div style='font-size:48px;margin-bottom:16px;'>🔌</div>
        <h2 style='color:#1a237e;margin-bottom:12px;'>Database Connection Failed</h2>
        <p style='color:#555;margin-bottom:20px;'>Could not connect to the MySQL database. Please check your configuration in <code>includes/db.php</code>.</p>
        <code style='background:#f5f5f5;padding:10px;border-radius:8px;display:block;text-align:left;font-size:13px;'>" . htmlspecialchars($e->getMessage()) . "</code>
        <p style='color:#888;margin-top:20px;font-size:13px;'>Make sure XAMPP/WAMP is running and the database <strong>internship_db</strong> is imported.</p>
      </div>
    </div>");
}

// ── Utility Helper Functions ─────────────────────────────

/**
 * Sanitize output to prevent XSS
 */
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if student is logged in
 */
function requireStudentLogin() {
    if (!isset($_SESSION['student_id'])) {
        redirect('login.php?msg=Please login to continue.');
    }
}

/**
 * Check if admin is logged in
 */
function requireAdminLogin() {
    if (!isset($_SESSION['admin_id'])) {
        redirect('admin-login.php?msg=Admin access required.');
    }
}

/**
 * Flash message helper - set
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Flash message helper - get and clear
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
