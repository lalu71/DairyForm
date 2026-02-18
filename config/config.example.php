<?php
/**
 * Application Configuration
 * PM Dairy Farm
 *
 * SETUP: Copy this file to config.php and fill in your actual values
 * cp config.example.php config.php
 */

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site settings
define('SITE_NAME', 'PM Dairy');
define('SITE_TAGLINE', 'Pure Milk, Pure Life — Farm Fresh Daily');
define('SITE_URL', 'http://localhost/DairyForm');
define('SITE_EMAIL', 'info@pmdairy.com');
define('SITE_PHONE', '+91-9876543210');
define('SITE_WHATSAPP', '919876543210');
define('SITE_ADDRESS', 'Village Khanpur, Tehsil Pehowa, District Kurukshetra, Haryana - 136128');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('CONFIG_PATH', ROOT_PATH . 'config/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('PAGES_PATH', ROOT_PATH . 'pages/');
define('ADMIN_PATH', ROOT_PATH . 'admin/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');
define('ASSETS_PATH', ROOT_PATH . 'assets/');
define('COMPONENTS_PATH', ROOT_PATH . 'components/');

// Upload URLs
define('UPLOADS_URL', SITE_URL . '/uploads');
define('ASSETS_URL', SITE_URL . '/assets');

// JWT Secret (CHANGE THIS IN PRODUCTION)
define('JWT_SECRET', 'your_jwt_secret_key_here');
define('JWT_EXPIRY', 86400 * 7); // 7 days

// Cashfree Payment Gateway
define('CASHFREE_APP_ID', 'your_cashfree_app_id');
define('CASHFREE_SECRET_KEY', 'your_cashfree_secret_key');
define('CASHFREE_MODE', 'TEST'); // TEST or PRODUCTION
define('CASHFREE_API_URL', CASHFREE_MODE === 'TEST' ? 'https://sandbox.cashfree.com/pg' : 'https://api.cashfree.com/pg');

// SMTP Email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Image sizes
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

// Include core files
require_once CONFIG_PATH . 'database.php';
require_once INCLUDES_PATH . 'functions.php';
require_once INCLUDES_PATH . 'auth.php';
