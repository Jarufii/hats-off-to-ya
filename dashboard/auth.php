<?php
/**
 * auth.php  –  include at the top of every protected page.
 * Usage:  require __DIR__ . '/auth.php';
 *         requireRole('admin');         // optional role gate
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$_authUser      = $_SESSION['user'];
$userName       = htmlspecialchars($_authUser['name']  ?? '');
$userEmail      = htmlspecialchars($_authUser['email'] ?? '');
$userRole       = htmlspecialchars($_authUser['role']  ?? '');
$userId         = (int)($_authUser['id'] ?? 0);

// Initials helper
$_nameParts     = explode(' ', trim($_authUser['name'] ?? 'U'));
$userInitials   = strtoupper(substr($_nameParts[0], 0, 1) . substr(end($_nameParts), 0, 1));

/**
 * Redirect non-matching roles back to their home page.
 * Pass a single role string or an array of allowed roles.
 */
function requireRole(string|array $allowed): void {
    global $userRole;
    $allowed = (array) $allowed;
    if (!in_array($userRole, $allowed, true)) {
        header('Location: dashboard.php');
        exit;
    }
}
