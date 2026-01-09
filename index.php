<?php

// Charger les configurations
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Autoloader pour les classes
spl_autoload_register(function($className) {
    $file = __DIR__ . '/classes/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Récupérer la page demandée
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';

// Pages autorisées
$allowedPages = [
    'home',
    'matches',
    'match-details',
    'register',
    'login',
    'logout',
    'profile',
    'buy-ticket',
    'my-tickets',
    'organizer-dashboard',
    'create-match',
    'organizer-stats',
    'admin-dashboard',
    'admin-users',
    'admin-matches',
    'process-ticket',
    '404'
];

// Vérifier si la page existe
if (!in_array($page, $allowedPages)) {
    $page = '404';
}

// Charger la page
$pageFile = __DIR__ . '/pages/' . $page . '.php';

if (file_exists($pageFile)) {
    require_once $pageFile;
} else {
    require_once __DIR__ . '/pages/404.php';
}
?>