<?php
// admin_logout.php

session_start();

// Check if the admin is logged in (good practice)
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    
    // 1. Unset only the specific admin session variables
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_logged_in']);

    // 2. We do NOT use session_destroy() here, as that would destroy the *client* session if one exists.
    // By only unsetting admin-specific variables, the user session (if active) remains intact.
}

// Redirect the admin to the admin login page
header("Location: admin_login.php");
exit;
?>