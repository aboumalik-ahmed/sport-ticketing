<?php
/**
 * Page de profil utilisateur
 */

// Protéger la page
requireLogin();

$pageTitle = "Mon Profil";

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = "Token de sécurité invalide";
    }
    
    if (empty($_POST['first_name'])) {
        $errors[] = "Le prénom est requis";
    }
    if (empty($_POST['last_name'])) {
        $errors[] = "Le nom est requis";
    }
    if (empty($_POST['phone'])) {
        $errors[] = "Le téléphone est requis";
    }
    
    if (empty($errors)) {
        // Créer un objet utilisateur selon le type
        $userType = $_SESSION['user_type'];
        if ($userType === 'buyer') {
            $user = new Buyer();
        } elseif ($userType === 'organizer') {
            $user = new Organizer();
        } else {
            $user = new Administrator();
        }
        
        $user->setId($_SESSION['user_id']);
        
        $data = [
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'phone' => sanitize($_POST['phone'])
        ];
        
        if ($user->updateProfile($data)) {
            $_SESSION['user_name'] = $data['first_name'] . ' ' . $data['last_name'];
            setFlashMessage("Profil mis à jour avec succès", "success");
            redirect('profile');
        } else {
            $errors[] = "Erreur lors de la mise à jour";
        }
    }
}

// Récupérer les informations de l'utilisateur
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="profile-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-user-circle"></i> Mon Profil</h1>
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

        <div class="profile-container">
            <!-- Informations du profil -->
            <div class="profile-info">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2><?php echo escape($userData['first_name'] . ' ' . $userData['last_name']); ?></h2>
                <p class="profile-type">
                    <?php
                    $typeLabels = [
                        'buyer' => '<i class="fas fa-user"></i> Acheteur',
                        'organizer' => '<i class="fas fa-user-tie"></i> Organisateur',
                        'admin' => '<i class="fas fa-user-shield"></i> Administrateur'
                    ];
                    echo $typeLabels[$userData['user_type']];
                    ?>
                </p>
                <p class="profile-email">
                    <i class="fas fa-envelope"></i> <?php echo escape($userData['email']); ?>
                </p>
                <p class="profile-date">
                    Membre depuis le <?php echo formatDate($userData['created_at'], 'd/m/Y'); ?>
                </p>
            </div>

            <!-- Formulaire de modification -->
            <div class="profile-form">
                <h3><i class="fas fa-edit"></i> Modifier mes informations</h3>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="first_name">Prénom *</label>
                        <input type="text" name="first_name" id="first_name"
                               value="<?php echo escape($userData['first_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Nom *</label>
                        <input type="text" name="last_name" id="last_name"
                               value="<?php echo escape($userData['last_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone *</label>
                        <input type="tel" name="phone" id="phone"
                               value="<?php echo escape($userData['phone']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email"
                               value="<?php echo escape($userData['email']); ?>" disabled>
                        <small>L'email ne peut pas être modifié</small>
                    </div>
                    
                    <button type="submit" class="btn-primary btn-large">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>