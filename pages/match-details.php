<?php

// Vérifier que l'ID est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('matches');
}

$matchId = (int)$_GET['id'];

// Récupérer les détails du match
$match = Matches::getById($matchId);

if (!$match || $match['status'] !== 'approved') {
    redirect('matches');
}

// Récupérer les catégories
$categories = Category::getByMatchId($matchId);

// Récupérer les commentaires
$comments = Comment::getByMatchId($matchId);
$averageRating = Comment::getAverageRating($matchId);

// Vérifier si le match est terminé
$isCompleted = isMatchCompleted($match['match_date']);

$pageTitle = $match['team1_name'] . ' vs ' . $match['team2_name'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="match-details">
    <div class="container">
        <!-- En-tête du match -->
        <div class="match-header">
            <div class="match-teams-large">
                <div class="team-large">
                    <?php if ($match['team1_logo']): ?>
                        <img src="<?php echo BASE_URL . 'uploads/' . escape($match['team1_logo']); ?>" 
                             alt="<?php echo escape($match['team1_name']); ?>">
                    <?php else: ?>
                        <div class="team-placeholder-large">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                    <?php endif; ?>
                    <h2><?php echo escape($match['team1_name']); ?></h2>
                </div>
                
                <div class="vs-large">
                    <span>VS</span>
                </div>
                
                <div class="team-large">
                    <?php if ($match['team2_logo']): ?>
                        <img src="<?php echo BASE_URL . 'uploads/' . escape($match['team2_logo']); ?>" 
                             alt="<?php echo escape($match['team2_name']); ?>">
                    <?php else: ?>
                        <div class="team-placeholder-large">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                    <?php endif; ?>
                    <h2><?php echo escape($match['team2_name']); ?></h2>
                </div>
            </div>
            
            <div class="match-meta">
                <div class="meta-item">
                    <i class="fas fa-calendar"></i>
                    <span><?php echo formatDate($match['match_date'], 'd/m/Y'); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span><?php echo formatDate($match['match_date'], 'H:i'); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo escape($match['venue']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-hourglass-half"></i>
                    <span><?php echo $match['duration']; ?> minutes</span>
                </div>
            </div>
            
            <?php if ($averageRating): ?>
                <div class="match-rating">
                    <i class="fas fa-star"></i>
                    <span><?php echo $averageRating; ?>/5</span>
                    <small>(<?php echo count($comments); ?> avis)</small>
                </div>
            <?php endif; ?>
        </div>

        <div class="match-content">
            <!-- Catégories et billets -->
            <div class="categories-section">
                <h3><i class="fas fa-ticket-alt"></i> Catégories disponibles</h3>
                
                <?php if (!$isCompleted): ?>
                    <?php if (!empty($categories)): ?>
                        <div class="categories-grid">
                            <?php foreach ($categories as $category): ?>
                                <div class="category-card">
                                    <div class="category-header">
                                        <h4><?php echo escape($category['name']); ?></h4>
                                        <span class="category-price"><?php echo formatPrice($category['price']); ?></span>
                                    </div>
                                    
                                    <div class="category-info">
                                        <p>
                                            <i class="fas fa-chair"></i>
                                            <?php echo $category['available_seats']; ?> places disponibles
                                        </p>
                                    </div>
                                    
                                    <?php if ($category['available_seats'] > 0): ?>
                                        <?php if (isLoggedIn() && isUserType('buyer')): ?>
                                            <a href="<?php echo BASE_URL; ?>buy-ticket?match=<?php echo $matchId; ?>&category=<?php echo $category['id']; ?>" 
                                               class="btn-primary btn-block">
                                                <i class="fas fa-shopping-cart"></i> Acheter
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo BASE_URL; ?>login" class="btn-secondary btn-block">
                                                <i class="fas fa-sign-in-alt"></i> Connectez-vous pour acheter
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <button class="btn-disabled btn-block" disabled>
                                            <i class="fas fa-times"></i> Complet
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="no-categories">Aucune catégorie disponible pour ce match</p>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Ce match est terminé. Vous ne pouvez plus acheter de billets.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Commentaires -->
            <div class="comments-section">
                <h3><i class="fas fa-comments"></i> Avis et commentaires</h3>
                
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
                    <p class="no-comments">Aucun commentaire pour le moment. Soyez le premier à donner votre avis !</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>