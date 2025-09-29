<?php
/**
 * Authentication Middleware
 */

require_once APP_PATH . '/helpers/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    // Store the requested page in session to redirect after login
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    // Redirect to login page
    redirect(base_url('login.php'));
}

// Get current user role
$current_user_role = get_current_user_role();
?>