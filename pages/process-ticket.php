<?php
/**
 * Traitement des actions (AJAX et formulaires)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Autoloader
spl_autoload_register(function($className) {
    $file = __DIR__ . '/../classes/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'create_team':
        // Vérifier la connexion
        if (!isLoggedIn() || !isUserType('organizer')) {
            setFlashMessage("Action non autorisée", "error");
            redirect('home');
        }
        
        // Vérifier le token CSRF
        if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
            setFlashMessage("Token de sécurité invalide", "error");
            redirect('create-match');
        }
        
        $teamName = sanitize($_POST['team_name']);
        $logoPath = null;
        
        // Upload du logo si fourni
        if (isset($_FILES['team_logo']) && $_FILES['team_logo']['error'] === 0) {
            $logoPath = uploadImage($_FILES['team_logo'], 'logos');
            if (!$logoPath) {
                setFlashMessage("Erreur lors de l'upload du logo", "error");
                redirect('create-match');
            }
        }
        
        // Créer l'équipe
        $team = new Team();
        $team->setName($teamName);
        $team->setLogo($logoPath);
        
        if ($team->create()) {
            setFlashMessage("Équipe créée avec succès !", "success");
        } else {
            setFlashMessage("Erreur lors de la création de l'équipe", "error");
        }
        
        redirect('create-match');
        break;
        
    case 'add_comment':
        // Vérifier la connexion
        if (!isLoggedIn() || !isUserType('buyer')) {
            setFlashMessage("Action non autorisée", "error");
            redirect('home');
        }
        
        // Vérifier le token CSRF
        if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
            setFlashMessage("Token de sécurité invalide", "error");
            redirect('my-tickets');
        }
        
        $matchId = (int)$_POST['match_id'];
        $rating = (int)$_POST['rating'];
        $comment = sanitize($_POST['comment']);
        
        // Validation
        if ($rating < 1 || $rating > 5) {
            setFlashMessage("Note invalide", "error");
            redirect('my-tickets');
        }
        
        $buyer = new Buyer();
        $buyer->setId($_SESSION['user_id']);
        
        if ($buyer->addComment($matchId, $rating, $comment)) {
            setFlashMessage("Commentaire ajouté avec succès !", "success");
        } else {
            setFlashMessage("Erreur : Le match n'est pas encore terminé ou vous avez déjà commenté", "error");
        }
        
        redirect('my-tickets');
        break;
        
    default:
        redirect('home');
}
?>