<?php
/**
 * Page de connexion
 */

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect('home');
}

$pageTitle = "Connexion - Billetterie Sportive";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // Validation
    if (empty($_POST['email']) || !isValidEmail($_POST['email'])) {
        $errors[] = "Email invalide";
    }
    if (empty($_POST['password'])) {
        $errors[] = "Mot de passe requis";
    }
    
    // Vérifier le token CSRF
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = "Token de sécurité invalide";
    }
    
    if (empty($errors)) {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        // Essayer de connecter l'utilisateur
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $userData = $stmt->fetch();
        
        if ($userData && password_verify($password, $userData['password'])) {
            session_regenerate_id(true);
            // Créer la session
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['user_email'] = $userData['email'];
            $_SESSION['user_name'] = $userData['first_name'] . ' ' . $userData['last_name'];
            $_SESSION['user_type'] = $userData['user_type'];
            
            setFlashMessage("Bienvenue " . $userData['first_name'] . " !", "success");
            
            // Rediriger selon le type d'utilisateur
            switch ($userData['user_type']) {
                case 'buyer':
                    redirect('home');
                    break;
                case 'organizer':
                    redirect('organizer-dashboard');
                    break;
                case 'admin':
                    redirect('admin-dashboard');
                    break;
                default:
                    redirect('home');
            }
        } else {
            $errors[] = "Email ou mot de passe incorrect";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1><i class="fas fa-sign-in-alt"></i> Connexion</h1>
                <p>Connectez-vous pour accéder à votre compte</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo escape($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" 
                           required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-primary btn-large btn-block">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
                
                <p class="auth-link">
                    Pas encore de compte ? 
                    <a href="<?php echo BASE_URL; ?>register">S'inscrire gratuitement</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
