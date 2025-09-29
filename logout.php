<?php
/**
 * Logout Script
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';

// Log activity
if (is_logged_in()) {
    log_activity("User logged out: " . $_SESSION['email']);
}

// Destroy all session data
session_destroy();

// Redirect to login page
redirect('login.php');
?>