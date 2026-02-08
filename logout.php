<?php
// logout.php

session_start();

// Check if the user is logged in (optional check, but good practice)
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    
    // 1. Unset all session variables
    $_SESSION = array();

    // 2. Destroy the session
    session_destroy();
    
    // 3. Clear the session cookie if necessary (not always required, but safe)
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
}

// Redirect the user to the homepage
header("Location: index.php");
exit;
?>