<?php
// Router for PHP's built-in server (php -S).
// This emulates basic .htaccess behavior for clean URLs.

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$fullPath = __DIR__ . $path;

if ($path !== '/' && file_exists($fullPath) && !is_dir($fullPath)) {
    return false;
}

// Let index.php default to home when the path is root.
$page = trim($path, '/');
if ($page !== '') {
    $_GET['page'] = $page;
}
require __DIR__ . '/index.php';
