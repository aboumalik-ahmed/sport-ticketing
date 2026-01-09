<?php
/**
 * Tableau de bord de l'organisateur
 */

// Protéger la page
requireUserType('organizer');

$pageTitle = "Tableau de bord Organisateur";

// Créer l'objet Organizer
$organizer = new Organizer();
$organizer->setId($_SESSION['user_id']);

// Récupérer les matchs de l'organisateur
$matches = $organizer->getMyMatches();

// Récupérer les statistiques
$statistics = $organizer->getStatistics();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="dashboard-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-tachometer-alt"></i> Tableau de bord</h1>
            <a href="<?php echo BASE_URL; ?>create-match" class="btn-primary">
                <i class="fas fa-plus"></i> Créer un nouveau match
            </a>
        </div>

        <!-- Statistiques globales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($matches); ?></h3>
                    <p>Matchs créés</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3><?php 
                        echo count(array_filter($matches, function($m) { 
                            return $m['status'] === 'approved'; 
                        })); 
                    ?></h3>
                    <p>Matchs approuvés</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-content">
                    <h3><?php 
                        $totalTickets = array_sum(array_column($statistics, 'tickets_sold'));
                        echo $totalTickets;
                    ?></h3>
                    <p>Billets vendus</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3><?php 
                        $totalRevenue = array_sum(array_column($statistics, 'revenue'));
                        echo formatPrice($totalRevenue);
                    ?></h3>
                    <p>Chiffre d'affaires</p>
                </div>
            </div>
        </div>

        <!-- Liste des matchs -->
        <div class="dashboard-section">
            <h2><i class="fas fa-list"></i> Mes Matchs</h2>

            <?php if (!empty($matches)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Match</th>
                                <th>Date</th>
                                <th>Lieu</th>
                                <th>Statut</th>
                                <th>Billets vendus</th>
                                <th>Revenus</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matches as $match): ?>
                                <?php
                                // Trouver les stats pour ce match
                                $matchStats = array_filter($statistics, function($s) use ($match) {
                                    return $s['match_id'] == $match['id'];
                                });
                                $matchStats = !empty($matchStats) ? reset($matchStats) : null;
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo escape($match['team1']); ?></strong>
                                        <span class="vs-small">vs</span>
                                        <strong><?php echo escape($match['team2']); ?></strong>
                                    </td>
                                    <td><?php echo formatDate($match['match_date'], 'd/m/Y H:i'); ?></td>
                                    <td><?php echo escape($match['venue']); ?></td>
                                    <td>
                                        <?php
                                        $statusLabels = [
                                            'pending' => '<span class="badge badge-warning"><i class="fas fa-clock"></i> En attente</span>',
                                            'approved' => '<span class="badge badge-success"><i class="fas fa-check"></i> Approuvé</span>',
                                            'rejected' => '<span class="badge badge-danger"><i class="fas fa-times"></i> Rejeté</span>',
                                            'completed' => '<span class="badge badge-secondary"><i class="fas fa-flag-checkered"></i> Terminé</span>'
                                        ];
                                        echo $statusLabels[$match['status']];
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($matchStats): ?>
                                            <?php echo $matchStats['tickets_sold']; ?> / <?php echo $match['total_seats']; ?>
                                        <?php else: ?>
                                            0 / <?php echo $match['total_seats']; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($matchStats && $matchStats['revenue']): ?>
                                            <?php echo formatPrice($matchStats['revenue']); ?>
                                        <?php else: ?>
                                            0 MAD
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?php echo BASE_URL; ?>match-details/<?php echo $match['id']; ?>" 
                                               class="btn-sm btn-primary" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($match['status'] === 'approved'): ?>
                                                <a href="<?php echo BASE_URL; ?>organizer-stats?match=<?php echo $match['id']; ?>" 
                                                   class="btn-sm btn-secondary" title="Statistiques">
                                                    <i class="fas fa-chart-bar"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Aucun match créé</h3>
                    <p>Commencez par créer votre premier événement sportif</p>
                    <a href="<?php echo BASE_URL; ?>create-match" class="btn-primary">
                        <i class="fas fa-plus"></i> Créer un match
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>