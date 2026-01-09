<?php
/**
 * Gestion des matchs par l'administrateur
 */

// Protéger la page
requireUserType('admin');

$pageTitle = "Administration - Matchs";

$admin = new Administrator();
$admin->setId($_SESSION['user_id']);

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage("Token de sécurité invalide", "error");
        redirect('admin-matches');
    }
    
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $matchId = isset($_POST['match_id']) ? (int)$_POST['match_id'] : 0;
    
    if ($matchId > 0) {
        switch ($action) {
            case 'approve':
                if ($admin->approveMatch($matchId)) {
                    setFlashMessage("Match approuvé avec succès", "success");
                } else {
                    setFlashMessage("Erreur lors de l'approbation", "error");
                }
                break;
                
            case 'reject':
                if ($admin->rejectMatch($matchId)) {
                    setFlashMessage("Match rejeté", "success");
                } else {
                    setFlashMessage("Erreur lors du rejet", "error");
                }
                break;
        }
        redirect('admin-matches');
    }
}

// Récupérer les filtres
$filterStatus = isset($_GET['status']) ? sanitize($_GET['status']) : null;

// Récupérer tous les matchs
$db = Database::getInstance()->getConnection();
$sql = "
    SELECT m.*, t1.name AS team1, t2.name AS team2,
           u.first_name, u.last_name, u.email
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    JOIN users u ON m.organizer_id = u.id
";

if ($filterStatus) {
    $sql .= " WHERE m.status = ?";
    $stmt = $db->prepare($sql . " ORDER BY m.created_at DESC");
    $stmt->execute([$filterStatus]);
} else {
    $stmt = $db->prepare($sql . " ORDER BY m.created_at DESC");
    $stmt->execute();
}

$matches = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-calendar-check"></i> Gestion des matchs</h1>
            <a href="<?php echo BASE_URL; ?>admin-dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <h3><i class="fas fa-filter"></i> Filtrer par statut</h3>
            <div class="filter-buttons">
                <a href="<?php echo BASE_URL; ?>admin-matches" 
                   class="btn-filter <?php echo !$filterStatus ? 'active' : ''; ?>">
                    <i class="fas fa-calendar"></i> Tous
                </a>
                <a href="<?php echo BASE_URL; ?>admin-matches?status=pending" 
                   class="btn-filter <?php echo $filterStatus === 'pending' ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i> En attente
                </a>
                <a href="<?php echo BASE_URL; ?>admin-matches?status=approved" 
                   class="btn-filter <?php echo $filterStatus === 'approved' ? 'active' : ''; ?>">
                    <i class="fas fa-check"></i> Approuvés
                </a>
                <a href="<?php echo BASE_URL; ?>admin-matches?status=rejected" 
                   class="btn-filter <?php echo $filterStatus === 'rejected' ? 'active' : ''; ?>">
                    <i class="fas fa-times"></i> Rejetés
                </a>
            </div>
        </div>

        <!-- Liste des matchs -->
        <?php if (!empty($matches)): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Match</th>
                            <th>Organisateur</th>
                            <th>Date</th>
                            <th>Lieu</th>
                            <th>Places</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matches as $match): ?>
                            <tr>
                                <td><?php echo $match['id']; ?></td>
                                <td>
                                    <strong><?php echo escape($match['team1']); ?></strong>
                                    <span class="vs-small">vs</span>
                                    <strong><?php echo escape($match['team2']); ?></strong>
                                </td>
                                <td>
                                    <?php echo escape($match['first_name'] . ' ' . $match['last_name']); ?>
                                    <br>
                                    <small><?php echo escape($match['email']); ?></small>
                                </td>
                                <td><?php echo formatDate($match['match_date']); ?></td>
                                <td><?php echo escape($match['venue']); ?></td>
                                <td><?php echo $match['total_seats']; ?></td>
                                <td>
                                    <?php
                                    $statusBadges = [
                                        'pending' => '<span class="badge badge-warning"><i class="fas fa-clock"></i> En attente</span>',
                                        'approved' => '<span class="badge badge-success"><i class="fas fa-check"></i> Approuvé</span>',
                                        'rejected' => '<span class="badge badge-danger"><i class="fas fa-times"></i> Rejeté</span>',
                                        'completed' => '<span class="badge badge-secondary"><i class="fas fa-flag-checkered"></i> Terminé</span>'
                                    ];
                                    echo $statusBadges[$match['status']];
                                    ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($match['status'] === 'pending'): ?>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="match_id" value="<?php echo $match['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn-sm btn-success" title="Approuver"
                                                        onclick="return confirm('Approuver ce match ?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>

                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="match_id" value="<?php echo $match['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn-sm btn-danger" title="Rejeter"
                                                        onclick="return confirm('Rejeter ce match ?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <a href="<?php echo BASE_URL; ?>match-details/<?php echo $match['id']; ?>"
                                           class="btn-sm btn-primary" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-summary">
                <p>Total : <strong><?php echo count($matches); ?></strong> match(s)</p>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <h3>Aucun match trouvé</h3>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>