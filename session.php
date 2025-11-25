<?php
// session.php
// Global session handler for the system

// Start secure session
session_start([
    'cookie_lifetime' => 0,
    'cookie_httponly' => true,
    'cookie_secure' => isset($_SERVER['HTTPS']),
    'use_strict_mode' => true,
    'cache_limiter' => 'nocache'
]);

// Regenerate session ID occasionally to prevent fixation
if (!isset($_SESSION['regen'])) {
    $_SESSION['regen'] = time();
} elseif ($_SESSION['regen'] < time() - 300) { // every 5 minutes
    session_regenerate_id(true);
    $_SESSION['regen'] = time();
}

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Optional: role-based access protection
function require_role($role)
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("HTTP/1.1 403 Forbidden");
        echo "Access denied.";
        exit();
    }
}
?>
