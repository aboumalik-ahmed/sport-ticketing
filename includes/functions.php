<?php
/**
 * Fonctions utilitaires globales
 */

/**
 * Échapper les données HTML
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Rediriger vers une page
 */
function redirect($page) {
    header("Location: " . BASE_URL . $page);
    exit();
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Vérifier le type d'utilisateur
 */
function isUserType($type) {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === $type;
}

/**
 * Protéger une page (nécessite connexion)
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login');
    }
}

/**
 * Protéger une page par type d'utilisateur
 */
function requireUserType($type) {
    requireLogin();
    if (!isUserType($type)) {
        redirect('home');
    }
}

/**
 * Afficher un message flash
 */
function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

/**
 * Récupérer et supprimer le message flash
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'];
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

/**
 * Formater une date
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

/**
 * Formater un prix
 */
function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' MAD';
}

/**
 * Valider un email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Générer un token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifier le token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Upload d'une image
 */
function uploadImage($file, $directory = 'logos') {
    $targetDir = UPLOAD_PATH . $directory . '/';
    
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newFilename = uniqid() . '.' . $imageFileType;
    $targetFile = $targetDir . $newFilename;
    
    // Vérifier si c'est une vraie image
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return false;
    }
    
    // Vérifier la taille (max 5MB)
    if ($file['size'] > 5000000) {
        return false;
    }
    
    // Formats autorisés
    $allowedFormats = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowedFormats)) {
        return false;
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return $directory . '/' . $newFilename;
    }
    
    return false;
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return trim(strip_tags($data));
}

/**
 * Vérifier si un match est terminé
 */
function isMatchCompleted($matchDate) {
    return strtotime($matchDate) < time();
}
?>