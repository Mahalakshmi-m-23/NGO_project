<?php
/**
 * Role-based access guard.
 * Usage: require this file, then call requireRole('admin').
 */
require_once __DIR__ . '/../config/app.php';

function requireRole($role) {
    if (!isLoggedIn()) {
        redirect(APP_URL . '/login.php');
    }
    if ($_SESSION['role'] !== $role) {
        // Logged in but wrong role -> send to their own dashboard.
        redirect(APP_URL . '/' . $_SESSION['role'] . '/dashboard.php');
    }
}
