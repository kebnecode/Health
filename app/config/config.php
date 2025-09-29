<?php
/**
 * Main Configuration File
 */

// Site configuration
define('SITE_NAME', 'Health SaaS');
define('SITE_URL', 'http://localhost/Health');
define('SITE_EMAIL', 'info@healthsaas.com');

// Paths
define('ROOT_PATH', dirname(dirname(__DIR__)));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Upload paths
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('PROFILE_PIC_PATH', UPLOAD_PATH . '/profile_pics');

// API Keys (Replace with your actual keys)
define('PAYSTACK_PUBLIC_KEY', 'pk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
define('PAYSTACK_SECRET_KEY', 'sk_test_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
define('MONNIFY_API_KEY', 'xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
define('MONNIFY_CONTRACT_CODE', 'xxxxxxxxxxxxxxxx');

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour

// Pagination
define('ITEMS_PER_PAGE', 10);

// Date format
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');

// Timezone
date_default_timezone_set('Africa/Lagos');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once 'database.php';

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>