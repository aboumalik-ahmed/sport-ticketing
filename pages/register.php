<?php
/**
 * Page d'inscription
 */

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect('home');
}

$pageTitle = "Inscription - Billetterie Sportive";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // Validation
    if (empty($_POST['first_name'])) {
        $errors[] = "Le prénom est requis";
    }
    if (empty($_POST['last_name'])) {
        $errors[] = "Le nom est requis";
    }
    if (empty($_POST['email']) || !isValidEmail($_POST['email'])) {
        $errors[] = "Email invalide";
    }
    if (empty($_POST['password']) || strlen($_POST['password']) < 6) {
        $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
    }
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    if (empty($_POST['phone'])) {
        $errors[] = "Le téléphone est requis";
    }
    if (empty($_POST['user_type']) || !in_array($_POST['user_type'], ['buyer', 'organizer'])) {
        $errors[] = "Type d'utilisateur invalide";
    }
    
    // Vérifier le token CSRF
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = "Token de sécurité invalide";
    }
    
    if (empty($errors)) {
        // Créer l'utilisateur selon son type
        if ($_POST['user_type'] === 'buyer') {
            $user = new Buyer();
        } else {
            $user = new Organizer();
        }
        
        $data = [
            'email' => sanitize($_POST['email']),
            'password' => $_POST['password'],
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'phone' => sanitize($_POST['phone'])
        ];
        
        if ($user->register($data)) {
            // Envoyer l'email de bienvenue
            $emailSender = new EmailSender();
            $emailSender->sendWelcomeEmail($data['email'], $data['first_name']);
            
            setFlashMessage("Inscription réussie ! Vous pouvez maintenant vous connecter.", "success");
            redirect('login');
        } else {
            $errors[] = "Cette adresse email est déjà utilisée";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1><i class="fas fa-user-plus"></i> Inscription</h1>
                <p>Créez votre compte pour commencer à réserver vos billets</p>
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
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">
                            <i class="fas fa-user"></i> Prénom *
                        </label>
                        <input type="text" id="first_name" name="first_name" 
                               value="<?php echo isset($_POST['first_name']) ? escape($_POST['first_name']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">
                            <i class="fas fa-user"></i> Nom *
                        </label>
                        <input type="text" id="last_name" name="last_name" 
                               value="<?php echo isset($_POST['last_name']) ? escape($_POST['last_name']) : ''; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email *
                    </label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i> Téléphone *
                    </label>
                    <input type="tel" id="phone" name="phone" 
                           placeholder="+212 6 12 34 56 78"
                           value="<?php echo isset($_POST['phone']) ? escape($_POST['phone']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Mot de passe *
                        </label>
                        <input type="password" id="password" name="password" 
                               minlength="6" required>
                        <small>Au moins 6 caractères</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">
                            <i class="fas fa-lock"></i> Confirmer *
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               minlength="6" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>
                        <i class="fas fa-user-tag"></i> Je suis *
                    </label>
                    <div class="radio-group">
                        <label class="radio-card">
                            <input type="radio" name="user_type" value="buyer" 
                                   <?php echo (!isset($_POST['user_type']) || $_POST['user_type'] === 'buyer') ? 'checked' : ''; ?>>
                            <div class="radio-content">
                                <i class="fas fa-ticket-alt"></i>
                                <strong>Acheteur</strong>
                                <small>Je veux acheter des billets</small>
                            </div>
                        </label>
                        
                        <label class="radio-card">
                            <input type="radio" name="user_type" value="organizer"
                                   <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'organizer') ? 'checked' : ''; ?>>
                            <div class="radio-content">
                                <i class="fas fa-calendar-plus"></i>
                                <strong>Organisateur</strong>
                                <small>Je veux créer des événements</small>
                            </div>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary btn-large btn-block">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>
                
                <p class="auth-link">
                    Vous avez déjà un compte ? 
                    <a href="<?php echo BASE_URL; ?>login">Se connecter</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>