<?php
// Include database connection
require_once 'db.php';

// Start session
session_start();

// Site Configuration
define('SITE_NAME', 'The FISHERMAN');
define('SITE_DESCRIPTION', 'Official Student Publication of Batangas State University, ARASOF Nasugbu');
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Theme Colors
define('PRIMARY_COLOR', '#1e40af'); // Blue
define('SECONDARY_COLOR', '#ea580c'); // Orange
define('ACCENT_COLOR', '#94a3b8'); // Silver

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
