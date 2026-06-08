<?php
/**
 * UnityCare NGO Management System
 * Application Configuration
 */

define('APP_NAME', 'UnityCare');
define('APP_TAGLINE', 'Empowering Communities, Transforming Lives');
define('APP_VERSION', '1.0.0');

/**
 * Auto-detect application base URL so the system works both under XAMPP
 * (e.g. http://localhost/NGO_manage) and the PHP built-in server.
 */
if (!defined('APP_URL')) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    // Base path = directory of the front controller relative to docroot.
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    // Walk up from known subfolders (admin/donor/volunteer) to the app root.
    $scriptDir = preg_replace('#/(admin|donor|volunteer)$#', '', $scriptDir);
    $basePath = rtrim($scriptDir, '/');
    define('APP_URL', $scheme . '://' . $host . $basePath);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database config
require_once __DIR__ . '/database.php';

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Check user role
 */
function hasRole($role) {
    return isLoggedIn() && $_SESSION['role'] === $role;
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Flash message helper
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
