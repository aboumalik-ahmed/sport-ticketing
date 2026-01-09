<?php

// Chemins
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '.') {
    $basePath = '';
}
define('BASE_URL', $scheme . '://' . $host . $basePath . '/');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Configuration Email (SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'votre-email@gmail.com');
define('SMTP_PASSWORD', 'votre-mot-de-passe-app');
define('SMTP_FROM_EMAIL', 'votre-email@gmail.com');
define('SMTP_FROM_NAME', 'Billetterie Sportive');

// Limites
define('MAX_TICKETS_PER_USER', 4);
define('MAX_SEATS_PER_MATCH', 2000);
define('MAX_CATEGORIES', 3);

// Session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Mettre à 1 en HTTPS

session_start();
?>
