<?php
/**
 * Helper Functions
 */

require_once APP_PATH . '/config/config.php';

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Get base URL
 */
function base_url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function get_current_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Get current user role
 */
function get_current_user_role() {
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
}

/**
 * Check if user has a specific role
 */
function has_role($role) {
    return get_current_user_role() === $role;
}

/**
 * Hash password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Format date
 */
function format_date($date, $format = DATE_FORMAT) {
    return date($format, strtotime($date));
}

/**
 * Calculate age from date of birth
 */
function calculate_age($dob) {
    $dob = new DateTime($dob);
    $now = new DateTime();
    $age = $now->diff($dob);
    return $age->y;
}

/**
 * Generate random string
 */
function generate_random_string($length = 10) {
    return bin2hex(random_bytes($length));
}

/**
 * Send JSON response
 */
function send_json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number (Nigerian format)
 */
function validate_phone($phone) {
    return preg_match('/^(\+234|0)[789]\d{9}$/', $phone);
}

/**
 * Format phone number
 */
function format_phone($phone) {
    // Remove all non-digit characters
    $phone = preg_replace('/\D/', '', $phone);
    
    // If it starts with 0, replace with +234
    if (substr($phone, 0, 1) === '0') {
        $phone = '+234' . substr($phone, 1);
    }
    
    // If it doesn't start with +234, add it
    if (substr($phone, 0, 4) !== '+234') {
        $phone = '+234' . $phone;
    }
    
    return $phone;
}

/**
 * Format currency
 */
function format_currency($amount, $currency = '₦') {
    return $currency . number_format($amount, 2);
}

/**
 * Log activity
 */
function log_activity($message) {
    $log_file = STORAGE_PATH . '/logs/activity.log';
    $timestamp = date('Y-m-d H:i:s');
    $user_id = get_current_user_id() ?: 'Guest';
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $log_message = "[{$timestamp}] [User: {$user_id}] [IP: {$ip_address}] {$message}" . PHP_EOL;
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}
?>