<?php
/**
 * Tableau de bord administrateur
 */

// Protéger la page
requireUserType('admin');

$pageTitle = "Administration - Tableau de bord";

// Créer l'objet Administrator
$admin = new Administrator();
$admin->setId($_SESSION['user_id']);

// Récupérer les statistiques globales
$stats = $admin->getGlobalStatistics();

// Récupérer les matchs en attente
$pendingMatches = $admin->getPendingMatches();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-dashboard">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-user-shield"></i> Tableau de bord Administrateur</h1>
        </div>

        <!-- Statistiques globales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo isset($stats['users']['buyer']) ? $stats['users']['buyer'] : 0; ?></h3>
                    <p>Acheteurs</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo isset($stats['users']['organizer']) ? $stats['users']['organizer'] : 0; ?></h3>
                    <p>Organisateurs</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo isset($stats['matches']['approved']) ? $stats['matches']['approved'] : 0; ?></h3>
                    <p>Matchs approuvés</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo isset($stats['matches']['pending']) ? $stats['matches']['pending'] : 0; ?></h3>
                    <p>En attente</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-purple">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['tickets_sold'] ?? 0; ?></h3>
                    <p>Billets vendus</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-green">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo formatPrice($stats['revenue'] ?? 0); ?></h3>
                    <p>Revenus totaux</p>
                </div>
            </div>
        </div>

        <!-- Menu d'administration -->
        <div class="admin-menu">
            <a href="<?php echo BASE_URL; ?>admin-users" class="admin-menu-item">
                <i class="fas fa-users"></i>
                <span>Gérer les utilisateurs</span>
            </a>
            <a href="<?php echo BASE_URL; ?>admin-matches" class="admin-menu-item">
                <i class="fas fa-calendar-check"></i>
                <span>Gérer les matchs</span>
            </a>
        </div>

        <!-- Matchs en attente de validation -->
        <div class="dashboard-section">
            <h2>
                <i class="fas fa-clock"></i> Matchs en attente de validation
                <?php if (count($pendingMatches) > 0): ?>
                    <span class="badge badge-warning"><?php echo count($pendingMatches); ?></span>
                <?php endif; ?>
            </h2>

            <?php if (!empty($pendingMatches)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Match</th>
                                <th>Organisateur</th>
                                <th>Date</th>
                                <th>Lieu</th>
                                <th>Places</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingMatches as $match): ?>
                                <tr>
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
                                        <div class="action-buttons">
                                            <form method="POST" action="<?php echo BASE_URL; ?>admin-matches" style="display: inline;">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="match_id" value="<?php echo $match['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn-sm btn-success" title="Approuver"
                                                        onclick="return confirm('Approuver ce match ?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>

                                            <form method="POST" action="<?php echo BASE_URL; ?>admin-matches" style="display: inline;">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="match_id" value="<?php echo $match['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <button type="submit" class="btn-sm btn-danger" title="Rejeter"
                                                        onclick="return confirm('Rejeter ce match ?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>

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
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>Aucun match en attente</h3>
                    <p>Tous les matchs sont traités</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>