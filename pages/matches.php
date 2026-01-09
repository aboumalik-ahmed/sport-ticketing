<?php

$pageTitle = "Tous les matchs - Billetterie Sportive";
require_once __DIR__ . '/../includes/header.php';

// Récupérer les filtres
$filters = [];
if (isset($_GET['venue']) && !empty($_GET['venue'])) {
    $filters['venue'] = sanitize($_GET['venue']);
}
if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
    $filters['date_from'] = sanitize($_GET['date_from']);
}

// Récupérer tous les matchs avec filtres
$matches = Matches::getAllPublished($filters);

// Récupérer les lieux uniques pour le filtre
$db = Database::getInstance()->getConnection();
$venues = $db->query("SELECT DISTINCT venue FROM matches WHERE status = 'approved' ORDER BY venue")->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-futbol"></i> Tous les Matchs</h1>
        <p>Découvrez tous les événements sportifs disponibles</p>
    </div>
</section>

<section class="matches-page">
    <div class="container">
        <!-- Filtres -->
        <div class="filters-section">
            <h3><i class="fas fa-filter"></i> Filtrer les matchs</h3>
            
            <form method="GET" action="" class="filters-form">
                <div class="filter-group">
                    <label for="venue">
                        <i class="fas fa-map-marker-alt"></i> Lieu
                    </label>
                    <select name="venue" id="venue">
                        <option value="">Tous les lieux</option>
                        <?php foreach ($venues as $venue): ?>
                            <option value="<?php echo escape($venue); ?>" 
                                    <?php echo (isset($filters['venue']) && $filters['venue'] === $venue) ? 'selected' : ''; ?>>
                                <?php echo escape($venue); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="date_from">
                        <i class="fas fa-calendar"></i> À partir du
                    </label>
                    <input type="date" name="date_from" id="date_from" 
                           value="<?php echo isset($filters['date_from']) ? escape($filters['date_from']) : ''; ?>">
                </div>
                
                <button type="submit" class="btn-primary">
                    <i class="fas fa-search"></i> Rechercher
                </button>
                
                <?php if (!empty($filters)): ?>
                    <a href="<?php echo BASE_URL; ?>matches" class="btn-secondary">
                        <i class="fas fa-times"></i> Réinitialiser
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Liste des matchs -->
        <div class="matches-list">
            <?php if (!empty($matches)): ?>
                <p class="results-count">
                    <?php echo count($matches); ?> match(s) trouvé(s)
                </p>
                
                <div class="matches-grid">
                    <?php foreach ($matches as $match): ?>
                        <div class="match-card">
                            <div class="match-date">
                                <span class="day"><?php echo date('d', strtotime($match['match_date'])); ?></span>
                                <span class="month"><?php echo date('M', strtotime($match['match_date'])); ?></span>
                                <span class="year"><?php echo date('Y', strtotime($match['match_date'])); ?></span>
                            </div>
                            
                            <div class="match-teams">
                                <div class="team">
                                    <?php if ($match['team1_logo']): ?>
                                        <img src="<?php echo BASE_URL . 'uploads/' . escape($match['team1_logo']); ?>" 
                                             alt="<?php echo escape($match['team1_name']); ?>">
                                    <?php else: ?>
                                        <div class="team-placeholder">
                                            <i class="fas fa-shield-alt"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span><?php echo escape($match['team1_name']); ?></span>
                                </div>
                                
                                <div class="vs">
                                    <span>VS</span>
                                    <small><?php echo date('H:i', strtotime($match['match_date'])); ?></small>
                                </div>
                                
                                <div class="team">
                                    <?php if ($match['team2_logo']): ?>
                                        <img src="<?php echo BASE_URL . 'uploads/' . escape($match['team2_logo']); ?>" 
                                             alt="<?php echo escape($match['team2_name']); ?>">
                                    <?php else: ?>
                                        <div class="team-placeholder">
                                            <i class="fas fa-shield-alt"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span><?php echo escape($match['team2_name']); ?></span>
                                </div>
                            </div>
                            
                            <div class="match-info">
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo escape($match['venue']); ?></p>
                                <p><i class="fas fa-clock"></i> <?php echo $match['duration']; ?> minutes</p>
                            </div>
                            
                            <div class="match-actions">
                                <a href="<?php echo BASE_URL; ?>match-details/<?php echo $match['id']; ?>" 
                                   class="btn-primary btn-block">
                                    <i class="fas fa-info-circle"></i> Voir les détails
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>Aucun match trouvé</h3>
                    <p>Essayez de modifier vos critères de recherche</p>
                    <a href="<?php echo BASE_URL; ?>matches" class="btn-secondary">
                        Voir tous les matchs
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>