<?php
/**
 * Page d'accueil
 */
$pageTitle = "Accueil - Billetterie Sportive";
require_once __DIR__ . '/../includes/header.php';

// Récupérer les prochains matchs
$matches = Matches::getAllPublished();
$upcomingMatches = array_slice($matches, 0, 6);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Réservez vos billets pour les meilleurs matchs</h1>
            <p>Achetez vos places en ligne et profitez du spectacle sportif</p>
            <div class="hero-buttons">
                <a href="<?php echo BASE_URL; ?>matches" class="btn-primary btn-large">
                    <i class="fas fa-search"></i> Explorer les matchs
                </a>
                <?php if (!isLoggedIn()): ?>
                    <a href="<?php echo BASE_URL; ?>register" class="btn-secondary btn-large">
                        <i class="fas fa-user-plus"></i> S'inscrire
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Statistiques -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-futbol"></i>
                <h3><?php 
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->query("SELECT COUNT(*) FROM matches WHERE status = 'approved'");
                    echo $stmt->fetchColumn();
                ?></h3>
                <p>Matchs disponibles</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php 
                    $stmt = $db->query("SELECT COUNT(*) FROM users WHERE user_type = 'buyer'");
                    echo $stmt->fetchColumn();
                ?></h3>
                <p>Utilisateurs inscrits</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-ticket-alt"></i>
                <h3><?php 
                    $stmt = $db->query("SELECT COUNT(*) FROM tickets");
                    echo $stmt->fetchColumn();
                ?></h3>
                <p>Billets vendus</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-star"></i>
                <h3>4.8/5</h3>
                <p>Note moyenne</p>
            </div>
        </div>
    </div>
</section>


<section class="matches-section">
    <div class="container">
        <div class="section-header">
            <h2>Prochains Matchs</h2>
            <a href="<?php echo BASE_URL; ?>matches" class="btn-link">
                Voir tous les matchs <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <?php if (!empty($upcomingMatches)): ?>
            <div class="matches-grid">
                <?php foreach ($upcomingMatches as $match): ?>
                    <div class="match-card">
                        <div class="match-date">
                            <span class="day"><?php echo date('d', strtotime($match['match_date'])); ?></span>
                            <span class="month"><?php echo date('M', strtotime($match['match_date'])); ?></span>
                        </div>
                        
                        <div class="match-teams">
                            <div class="team">
                                <?php if ($match['team1_logo']): ?>
                                    <img src="<?php echo BASE_URL . 'uploads/' . escape($match['team1_logo']); ?>" 
                                         alt="<?php echo escape($match['team1_name']); ?>">
                                <?php endif; ?>
                                <span><?php echo escape($match['team1_name']); ?></span>
                            </div>
                            
                            <div class="vs">VS</div>
                            
                            <div class="team">
                                <?php if ($match['team2_logo']): ?>
                                    <img src="<?php echo BASE_URL . 'uploads/' . escape($match['team2_logo']); ?>" 
                                         alt="<?php echo escape($match['team2_name']); ?>">
                                <?php endif; ?>
                                <span><?php echo escape($match['team2_name']); ?></span>
                            </div>
                        </div>
                        
                        <div class="match-info">
                            <p><i class="fas fa-calendar"></i> <?php echo formatDate($match['match_date']); ?></p>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo escape($match['venue']); ?></p>
                        </div>
                        
                        <a href="<?php echo BASE_URL; ?>match-details/<?php echo $match['id']; ?>" 
                           class="btn-primary btn-block">
                            Voir les détails
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>Aucun match disponible pour le moment</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Comment ça marche -->
<section class="how-it-works">
    <div class="container">
        <h2>Comment ça marche ?</h2>
        
        <div class="steps-grid">
            <div class="step">
                <div class="step-number">1</div>
                <i class="fas fa-user-plus"></i>
                <h3>Inscrivez-vous</h3>
                <p>Créez votre compte gratuitement en quelques secondes</p>
            </div>
            
            <div class="step">
                <div class="step-number">2</div>
                <i class="fas fa-search"></i>
                <h3>Choisissez votre match</h3>
                <p>Parcourez les matchs disponibles et sélectionnez celui qui vous intéresse</p>
            </div>
            
            <div class="step">
                <div class="step-number">3</div>
                <i class="fas fa-shopping-cart"></i>
                <h3>Réservez vos places</h3>
                <p>Choisissez votre catégorie et vos places (max 4 billets)</p>
            </div>
            
            <div class="step">
                <div class="step-number">4</div>
                <i class="fas fa-ticket-alt"></i>
                <h3>Recevez vos billets</h3>
                <p>Téléchargez vos billets PDF et recevez-les par email</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<?php if (!isLoggedIn()): ?>
<section class="cta-section">
    <div class="container">
        <h2>Prêt à vivre l'expérience ?</h2>
        <p>Rejoignez des milliers de fans et ne manquez aucun match</p>
        <a href="<?php echo BASE_URL; ?>register" class="btn-primary btn-large">
            Créer mon compte gratuitement
        </a>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>