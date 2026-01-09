<?php
/**
 * Page "Mes billets" pour l'acheteur
 */

// Protéger la page
requireUserType('buyer');

$pageTitle = "Mes Billets";

// Créer un objet Buyer et récupérer les billets
$buyer = new Buyer();
$buyer->setId($_SESSION['user_id']);
$tickets = $buyer->getTicketHistory();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="my-tickets-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-ticket-alt"></i> Mes Billets</h1>
            <a href="<?php echo BASE_URL; ?>matches" class="btn-primary">
                <i class="fas fa-plus"></i> Acheter un nouveau billet
            </a>
        </div>
        
        <?php if (!empty($tickets)): ?>
            <div class="tickets-list">
                <?php foreach ($tickets as $ticket): ?>
                    <?php 
                    $isCompleted = isMatchCompleted($ticket['match_date']);
                    $canComment = $isCompleted;
                    ?>
                    
                    <div class="ticket-card <?php echo $isCompleted ? 'completed' : ''; ?>">
                        <div class="ticket-status">
                            <?php if ($isCompleted): ?>
                                <span class="badge badge-secondary">
                                    <i class="fas fa-check-circle"></i> Terminé
                                </span>
                            <?php else: ?>
                                <span class="badge badge-success">
                                    <i class="fas fa-clock"></i> À venir
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="ticket-content">
                            <div class="ticket-header">
                                <h3><?php echo escape($ticket['team1']); ?> vs <?php echo escape($ticket['team2']); ?></h3>
                                <span class="ticket-number">#<?php echo $ticket['id']; ?></span>
                            </div>
                            
                            <div class="ticket-details">
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo formatDate($ticket['match_date']); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo escape($ticket['venue']); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-tag"></i>
                                    <span><?php echo escape($ticket['category_name']); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-chair"></i>
                                    <span>Place <?php echo escape($ticket['seat_number']); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-money-bill"></i>
                                    <span><?php echo formatPrice($ticket['price']); ?></span>
                                </div>
                            </div>
                            
                            <div class="ticket-qr">
                                <div class="qr-code">
                                    <?php if ($ticket['qr_code']): ?>
                                        <strong><?php echo escape($ticket['qr_code']); ?></strong>
                                        <small>Code de vérification</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="ticket-actions">
                                <?php if ($ticket['ticket_pdf']): ?>
                                    <a href="<?php echo BASE_URL; ?>uploads/tickets/<?php echo escape($ticket['ticket_pdf']); ?>" 
                                       class="btn-primary" download>
                                        <i class="fas fa-download"></i> Télécharger le PDF
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($canComment): ?>
                                    <button class="btn-secondary" onclick="openCommentModal(<?php echo $ticket['match_id']; ?>)">
                                        <i class="fas fa-comment"></i> Laisser un avis
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-ticket-alt"></i>
                <h3>Vous n'avez aucun billet</h3>
                <p>Commencez par réserver un billet pour un match</p>
                <a href="<?php echo BASE_URL; ?>matches" class="btn-primary">
                    <i class="fas fa-search"></i> Explorer les matchs
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal pour ajouter un commentaire -->
<div id="commentModal" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <h3><i class="fas fa-comment"></i> Laisser un avis</h3>
        
        <form id="commentForm" method="POST" action="<?php echo BASE_URL; ?>process-ticket">
            <input type="hidden" name="action" value="add_comment">
            <input type="hidden" name="match_id" id="comment_match_id">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label>Note *</label>
                <div class="rating-input">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" required>
                        <label for="star<?php echo $i; ?>"><i class="fas fa-star"></i></label>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="form-group">
                <label for="comment">Votre commentaire *</label>
                <textarea name="comment" id="comment" rows="5" required></textarea>
            </div>
            
            <button type="submit" class="btn-primary btn-block">
                <i class="fas fa-paper-plane"></i> Envoyer mon avis
            </button>
        </form>
    </div>
</div>

<script>
function openCommentModal(matchId) {
    document.getElementById('comment_match_id').value = matchId;
    document.getElementById('commentModal').style.display = 'block';
}

document.querySelector('.modal-close').addEventListener('click', function() {
    document.getElementById('commentModal').style.display = 'none';
});

window.addEventListener('click', function(event) {
    const modal = document.getElementById('commentModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>