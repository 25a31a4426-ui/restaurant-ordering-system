<?php
// logout.php - User Logout for Restaurant Ordering System
require_once 'config.php';

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Optional: Set logout message for login page
// You can pass a message through URL parameter
header("Location: login.php?logout=success");
exit();
?>