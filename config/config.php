<?php
// Base URL Configuration
// Sesuaikan dengan URL aplikasi Anda
// Jika menggunakan virtual host: http://desain.test
// Jika menggunakan subfolder: http://localhost/desain

// Auto-detect base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

// Get the full path of this config file
$config_file = str_replace('\\', '/', __FILE__);
$document_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

// Config is always at: app_root/config/config.php
// So app root is one level up from config folder
$config_dir = dirname($config_file);
$app_root = dirname($config_dir);

// Get relative path from document root to app root
$relative_path = str_replace($document_root, '', $app_root);
$relative_path = str_replace('\\', '/', $relative_path);
$relative_path = trim($relative_path, '/');

// Build base path
if (empty($relative_path)) {
    $base_path = '';
} else {
    $base_path = '/' . $relative_path;
}

$base_url = $protocol . '://' . $host . $base_path;

// Define base path untuk include/require
define('BASE_PATH', $base_path);
define('BASE_URL', $base_url);

// Helper function untuk URL
function base_url($path = '') {
    $path = ltrim($path, '/');
    if (empty($path)) {
        return BASE_URL;
    }
    // Handle case where BASE_URL ends with / and path starts without /
    $base = rtrim(BASE_URL, '/');
    return $base . '/' . $path;
}

// Helper function untuk asset URL
function asset_url($path = '') {
    return base_url('assets/' . ltrim($path, '/'));
}

// Helper function untuk upload URL
function upload_url($path = '') {
    return base_url('uploads/' . ltrim($path, '/'));
}
?>

