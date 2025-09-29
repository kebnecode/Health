<?php
/**
 * Role Middleware
 */

require_once APP_PATH . '/helpers/functions.php';

/**
 * Check if user has required role
 */
function checkRole($required_role) {
    $current_role = get_current_user_role();
    
    if ($current_role !== $required_role) {
        // Log unauthorized access attempt
        log_activity("Unauthorized access attempt to {$required_role} area by user with role: {$current_role}");
        
        // Show error message
        http_response_code(403);
        die("<h1>Access Denied</h1><p>You do not have permission to access this page.</p><a href='" . base_url('index.php') . "'>Go Home</a>");
    }
}

/**
 * Check if user has one of the allowed roles
 */
function checkRoles($allowed_roles) {
    $current_role = get_current_user_role();
    
    if (!in_array($current_role, $allowed_roles)) {
        // Log unauthorized access attempt
        log_activity("Unauthorized access attempt by user with role: {$current_role}");
        
        // Show error message
        http_response_code(403);
        die("<h1>Access Denied</h1><p>You do not have permission to access this page.</p><a href='" . base_url('index.php') . "'>Go Home</a>");
    }
}
?>