<?php
/**
 * Gestion des utilisateurs par l'administrateur
 */

// Protéger la page
requireUserType('admin');

$pageTitle = "Administration - Utilisateurs";

$admin = new Administrator();
$admin->setId($_SESSION['user_id']);

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage("Token de sécurité invalide", "error");
        redirect('admin-users');
    }
    
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    
    if ($action === 'toggle_status' && $userId > 0) {
        if ($admin->toggleUserStatus($userId)) {
            setFlashMessage("Statut de l'utilisateur modifié", "success");
        } else {
            setFlashMessage("Erreur lors de la modification", "error");
        }
        redirect('admin-users');
    }
}

// Récupérer les filtres
$filterType = isset($_GET['type']) ? sanitize($_GET['type']) : null;

// Récupérer les utilisateurs
$users = $admin->getAllUsers($filterType);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-users"></i> Gestion des utilisateurs</h1>
            <a href="<?php echo BASE_URL; ?>admin-dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <h3><i class="fas fa-filter"></i> Filtrer par type</h3>
            <div class="filter-buttons">
                <a href="<?php echo BASE_URL; ?>admin-users" 
                   class="btn-filter <?php echo !$filterType ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Tous
                </a>
                <a href="<?php echo BASE_URL; ?>admin-users?type=buyer" 
                   class="btn-filter <?php echo $filterType === 'buyer' ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> Acheteurs
                </a>
                <a href="<?php echo BASE_URL; ?>admin-users?type=organizer" 
                   class="btn-filter <?php echo $filterType === 'organizer' ? 'active' : ''; ?>">
                    <i class="fas fa-user-tie"></i> Organisateurs
                </a>
            </div>
        </div>

        <!-- Liste des utilisateurs -->
        <?php if (!empty($users)): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="<?php echo !$user['is_active'] ? 'user-inactive' : ''; ?>">
                                <td><?php echo $user['id']; ?></td>
                                <td>
                                    <strong><?php echo escape($user['first_name'] . ' ' . $user['last_name']); ?></strong>
                                </td>
                                <td><?php echo escape($user['email']); ?></td>
                                <td><?php echo escape($user['phone']); ?></td>
                                <td>
                                    <?php if ($user['user_type'] === 'buyer'): ?>
                                        <span class="badge badge-primary">
                                            <i class="fas fa-user"></i> Acheteur
                                        </span>
                                    <?php elseif ($user['user_type'] === 'organizer'): ?>
                                        <span class="badge badge-info">
                                            <i class="fas fa-user-tie"></i> Organisateur
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle"></i> Actif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">
                                            <i class="fas fa-ban"></i> Désactivé
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo formatDate($user['created_at'], 'd/m/Y'); ?></td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <button type="submit" 
                                                class="btn-sm <?php echo $user['is_active'] ? 'btn-danger' : 'btn-success'; ?>"
                                                title="<?php echo $user['is_active'] ? 'Désactiver' : 'Activer'; ?>"
                                                onclick="return confirm('Confirmer cette action ?')">
                                            <i class="fas <?php echo $user['is_active'] ? 'fa-ban' : 'fa-check'; ?>"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-summary">
                <p>Total : <strong><?php echo count($users); ?></strong> utilisateur(s)</p>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h3>Aucun utilisateur trouvé</h3>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>