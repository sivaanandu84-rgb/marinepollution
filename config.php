<?php
// config.php - Main configuration file
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ocean_guard');

// Site configuration
define('SITE_NAME', 'OceanGuard');
define('SITE_URL', 'http://localhost/marine-pollution-website/');
define('ADMIN_EMAIL', 'admin@oceanguard.org');
define('SITE_DESCRIPTION', 'Marine Pollution Awareness Website');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Include database connection and functions
require_once __DIR__ . '/includes/db_connection.php';
require_once __DIR__ . '/includes/functions.php';

// Initialize database connection
$database = new Database(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn = $database->connect();

// Track page view (optional)
track_page_view($conn, $_SERVER['REQUEST_URI'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'] ?? '');
?>