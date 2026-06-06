<?php
// logout.php
session_start();

$_SESSION = array();

// Destroy the tracking cookie on the browser
if (ini_get("session_use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Kill the session completely from the web server engine
session_destroy();

// Safely bounce user back to the login page
header("Location: login.php");
exit();
?>