<?php
// CrunchTrack Configuration for XAMPP
// Base Path - automatically detects the folder name
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptPath == '/' || $scriptPath == '\\') {
    define('BASE_PATH', '');
} else {
    define('BASE_PATH', $scriptPath);
}

// MySQL Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'crunchtrack');
define('DB_USER', 'root');
define('DB_PASS', '');

// Timezone
date_default_timezone_set('Asia/Manila');

// Helper function for URLs
function url($path = '') {
    return BASE_PATH . ($path ? '/' . ltrim($path, '/') : '');
}

// Helper function for assets
function asset($path) {
    return BASE_PATH . '/assets/' . ltrim($path, '/');
}
?>
