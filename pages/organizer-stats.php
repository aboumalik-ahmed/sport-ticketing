<?php
/**
 * Statistiques détaillées pour un match (organisateur)
 */

// Protéger la page
requireUserType('organizer');

// Vérifier le paramètre match
if (!isset($_GET['match']) || !is_numeric($_GET['match'])) {
    redirect('organizer-dashboard');
}

$matchId = (int)$_GET['match'];

// Vérifier que le match appartient à cet organisateur
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM matches WHERE id = ? AND organizer_id = ?");
$stmt->execute([$matchId, $_SESSION['user_id']]);
$match = $stmt->fetch();

if (!$match) {
    setFlashMessage("Match non trouvé", "error");
    redirect('organizer-dashboard');
}

// Récupérer les détails du match
$stmt = $db->prepare("
    SELECT m.*, t1.name AS team1, t2.name AS team2
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.id = ?
");
$stmt->execute([$matchId]);
$matchDetails = $stmt->fetch();

// Récupérer les statistiques depuis la vue
$stmt = $db->prepare("SELECT * FROM match_statistics WHERE match_id = ?");
$stmt->execute([$matchId]);
$stats = $stmt->fetch();

// Récupérer les ventes par catégorie
$stmt = $db->prepare("
    SELECT c.name, c.price, c.available_seats,
           COUNT(t.id) as tickets_sold,
           SUM(t.price) as revenue
    FROM categories c
    LEFT JOIN tickets t ON c.id = t.category_id
    WHERE c.match_id = ?
    GROUP BY c.id
");
$stmt->execute([$matchId]);
$categoryStats = $stmt->fetchAll();

// Récupérer les commentaires
$comments = Comment::getByMatchId($matchId);

$pageTitle = "Statistiques - " . $matchDetails['team1'] . " vs " . $matchDetails['team2'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="stats-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-chart-bar"></i> Statistiques détaillées</h1>
            <a href="<?php echo BASE_URL; ?>organizer-dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Informations du match -->
        <div class="match-info-card">
            <h2><?php echo escape($matchDetails['team1']); ?> vs <?php echo escape($matchDetails['team2']); ?></h2>
            <div class="match-meta">
                <span><i class="fas fa-calendar"></i> <?php echo formatDate($matchDetails['match_date']); ?></span>
                <span><i class="fas fa-map-marker-alt"></i> <?php echo escape($matchDetails['venue']); ?></span>
            </div>
        </div>

        <!-- Statistiques globales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['tickets_sold'] ?? 0; ?> / <?php echo $matchDetails['total_seats']; ?></h3>
                    <p>Billets vendus</p>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo ($stats['tickets_sold'] ?? 0) / $matchDetails['total_seats'] * 100; ?>%"></div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo formatPrice($stats['revenue'] ?? 0); ?></h3>
                    <p>Chiffre d'affaires</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-chair"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['remaining_seats'] ?? $matchDetails['total_seats']; ?></h3>
                    <p>Places restantes</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo Comment::getAverageRating($matchId) ?? 'N/A'; ?></h3>
                    <p>Note moyenne</p>
                </div>
            </div>
        </div>

        <!-- Ventes par catégorie -->
        <div class="stats-section">
            <h3><i class="fas fa-chart-pie"></i> Ventes par catégorie</h3>
            
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Prix unitaire</th>
                            <th>Billets vendus</th>
                            <th>Places restantes</th>
                            <th>Revenus</th>
                            <th>Taux de remplissage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categoryStats as $cat): ?>
                            <?php 
                            $totalSeats = $cat['tickets_sold'] + $cat['available_seats'];
                            $fillRate = $totalSeats > 0 ? ($cat['tickets_sold'] / $totalSeats * 100) : 0;
                            ?>
                            <tr>
                                <td><strong><?php echo escape($cat['name']); ?></strong></td>
                                <td><?php echo formatPrice($cat['price']); ?></td>
                                <td><?php echo $cat['tickets_sold']; ?></td>
                                <td><?php echo $cat['available_seats']; ?></td>
                                <td><?php echo formatPrice($cat['revenue'] ?? 0); ?></td>
                                <td>
                                    <div class="progress-bar-small">
                                        <div class="progress-fill" style="width: <?php echo $fillRate; ?>%"></div>
                                    </div>
                                    <span><?php echo round($fillRate, 1); ?>%</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Commentaires -->
        <div class="stats-section">
            <h3><i class="fas fa-comments"></i> Commentaires des spectateurs</h3>
            
            <?php if (!empty($comments)): ?>
                <div class="comments-list">
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-card">
                            <div class="comment-header">
                                <div class="comment-author">
                                    <i class="fas fa-user-circle"></i>
                                    <span><?php echo escape($comment['first_name'] . ' ' . substr($comment['last_name'], 0, 1) . '.'); ?></span>
                                </div>
                                <div class="comment-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $comment['rating'] ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="comment-text"><?php echo nl2br(escape($comment['comment'])); ?></p>
                            <small class="comment-date">
                                <i class="fas fa-clock"></i>
                                <?php echo formatDate($comment['created_at'], 'd/m/Y à H:i'); ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-comments">Aucun commentaire pour le moment</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>