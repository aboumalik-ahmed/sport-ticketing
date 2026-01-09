<?php
/**
 * Page d'achat de billet
 */

// Protéger la page (réservée aux acheteurs)
requireUserType('buyer');

// Vérifier les paramètres
if (!isset($_GET['match']) || !isset($_GET['category'])) {
    redirect('matches');
}

$matchId = (int)$_GET['match'];
$categoryId = (int)$_GET['category'];

// Récupérer les informations du match
$match = Match::getById($matchId);
if (!$match || $match['status'] !== 'approved') {
    redirect('matches');
}

// Vérifier que le match n'est pas terminé
if (isMatchCompleted($match['match_date'])) {
    setFlashMessage("Ce match est terminé, vous ne pouvez plus acheter de billets", "error");
    redirect('match-details/' . $matchId);
}

// Récupérer la catégorie
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM categories WHERE id = ? AND match_id = ?");
$stmt->execute([$categoryId, $matchId]);
$category = $stmt->fetch();

if (!$category || $category['available_seats'] <= 0) {
    setFlashMessage("Cette catégorie n'est plus disponible", "error");
    redirect('match-details/' . $matchId);
}

// Vérifier combien de billets l'utilisateur a déjà acheté pour ce match
$stmt = $db->prepare("SELECT COUNT(*) FROM tickets WHERE buyer_id = ? AND match_id = ?");
$stmt->execute([$_SESSION['user_id'], $matchId]);
$userTickets = $stmt->fetchColumn();

if ($userTickets >= MAX_TICKETS_PER_USER) {
    setFlashMessage("Vous avez atteint la limite de " . MAX_TICKETS_PER_USER . " billets par match", "error");
    redirect('match-details/' . $matchId);
}

$remainingTickets = MAX_TICKETS_PER_USER - $userTickets;
$seatRows = range('A', 'H');
$seatMaxNumber = 20;

// Traitement de l'achat
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = "Token de sécurité invalide";
    }
    
    if (empty($_POST['seat_number'])) {
        $errors[] = "Veuillez choisir un numéro de place";
    }
    
    $seatNumber = sanitize($_POST['seat_number']);
    if (!preg_match('/^[A-H](?:[1-9]|1\d|20)$/', $seatNumber)) {
        $errors[] = "Numéro de place invalide";
    }
    
    // Vérifier que la place n'est pas déjà prise
    $stmt = $db->prepare("SELECT id FROM tickets WHERE match_id = ? AND seat_number = ?");
    $stmt->execute([$matchId, $seatNumber]);
    if ($stmt->fetch()) {
        $errors[] = "Cette place est déjà réservée";
    }
    
    if (empty($errors)) {
        try {
            // Utiliser la procédure stockée pour acheter le billet
            $buyer = new Buyer();
            $buyer->setId($_SESSION['user_id']);
            
            $result = $buyer->buyTicket($matchId, $categoryId, $seatNumber);
            
            if ($result['ticket_id']) {
                // Récupérer les détails du billet
                $ticketData = Ticket::getById($result['ticket_id']);
                
                // Générer le QR code
                $ticket = new Ticket();
                $ticket->setId($result['ticket_id']);
                $qrCode = $ticket->generateQRCode();
                
                // Mettre à jour le QR code dans la base de données
                $stmt = $db->prepare("UPDATE tickets SET qr_code = ? WHERE id = ?");
                $stmt->execute([$qrCode, $result['ticket_id']]);
                
                // Ajouter le QR code aux données du billet
                $ticketData['qr_code'] = $qrCode;
                
                // Générer le PDF
                $pdfGenerator = new PDFGenerator();
                $pdfFilename = $pdfGenerator->generateTicket($ticketData);
                
                // Mettre à jour le chemin du PDF
                $ticket->updatePdfPath($pdfFilename);
                
                // Envoyer le billet par email
                $emailSender = new EmailSender();
                $pdfPath = UPLOAD_PATH . 'tickets/' . $pdfFilename;
                $emailSender->sendTicket($_SESSION['user_email'], $ticketData, $pdfPath);
                
                setFlashMessage("Billet acheté avec succès ! Consultez votre email.", "success");
                redirect('my-tickets');
            } else {
                setFlashMessage($result['message'], "error");
            }
        } catch (Exception $e) {
            $errors[] = "Erreur lors de l'achat : " . $e->getMessage();
        }
    }
}

$pageTitle = "Acheter un billet";
require_once __DIR__ . '/../includes/header.php';
?>

<section class="buy-ticket-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-shopping-cart"></i> Acheter un billet</h1>
            <a href="<?php echo BASE_URL; ?>match-details/<?php echo $matchId; ?>" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au match
            </a>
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
        
        <div class="buy-ticket-container">
            <!-- Résumé du match -->
            <div class="match-summary">
                <h3>Informations du match</h3>
                
                <div class="summary-item">
                    <strong>Match :</strong>
                    <span><?php echo escape($match['team1_name']); ?> vs <?php echo escape($match['team2_name']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Date :</strong>
                    <span><?php echo formatDate($match['match_date']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Lieu :</strong>
                    <span><?php echo escape($match['venue']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Catégorie :</strong>
                    <span><?php echo escape($category['name']); ?></span>
                </div>
                
                <div class="summary-item highlight">
                    <strong>Prix :</strong>
                    <span class="price"><?php echo formatPrice($category['price']); ?></span>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Vous pouvez acheter <?php echo $remainingTickets; ?> billet(s) supplémentaire(s) pour ce match
                </div>
            </div>
            
            <!-- Formulaire d'achat -->
            <div class="ticket-form">
                <h3>Choisissez votre place</h3>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="seat_number">
                            <i class="fas fa-chair"></i> Numéro de place *
                        </label>
                        <select name="seat_number" id="seat_number" required>
                            <option value="">-- Choisissez une place --</option>
                            <?php
                            // Générer les numéros de places disponibles
                            // Pour simplifier, on génère des places de A1 à Z99
                            $stmt = $db->prepare("SELECT seat_number FROM tickets WHERE match_id = ?");
                            $stmt->execute([$matchId]);
                            $takenSeats = $stmt->fetchAll(PDO::FETCH_COLUMN);
                            
                            for ($row = 0; $row < count($seatRows); $row++) {
                                for ($num = 1; $num <= $seatMaxNumber; $num++) {
                                    $seatNumber = $seatRows[$row] . $num;
                                    if (!in_array($seatNumber, $takenSeats)) {
                                        echo '<option value="' . $seatNumber . '">' . $seatNumber . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                        <small>Places disponibles : <?php echo $category['available_seats']; ?></small>
                    </div>
                    
                    <div class="stadium-map">
                        <div class="stadium-section">
                            <div class="field">
                                <span>TERRAIN</span>
                            </div>
                            <div class="seats-grid">
                                <?php
                                // Afficher une grille visuelle des places
                                for ($row = 0; $row < count($seatRows); $row++) {
                                    echo '<div class="seat-row">';
                                    echo '<span class="row-label">' . $seatRows[$row] . '</span>';
                                    for ($num = 1; $num <= $seatMaxNumber; $num++) {
                                        $seatNumber = $seatRows[$row] . $num;
                                        $isTaken = in_array($seatNumber, $takenSeats);
                                        $class = $isTaken ? 'seat taken' : 'seat available';
                                        echo '<div class="' . $class . '" data-seat="' . $seatNumber . '">';
                                        echo '<i class="fas fa-chair"></i>';
                                        echo '</div>';
                                    }
                                    echo '</div>';
                                }
                                ?>
                            </div>
                        </div>
                        
                        <div class="legend">
                            <div class="legend-item">
                                <div class="seat available"><i class="fas fa-chair"></i></div>
                                <span>Disponible</span>
                            </div>
                            <div class="legend-item">
                                <div class="seat taken"><i class="fas fa-chair"></i></div>
                                <span>Occupée</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary btn-large btn-block">
                            <i class="fas fa-credit-card"></i> Confirmer l'achat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// Script pour la sélection visuelle des places
document.addEventListener('DOMContentLoaded', function() {
    const seats = document.querySelectorAll('.seat.available');
    const seatSelect = document.getElementById('seat_number');
    
    seats.forEach(seat => {
        seat.addEventListener('click', function() {
            // Désélectionner toutes les places
            seats.forEach(s => s.classList.remove('selected'));
            
            // Sélectionner cette place
            this.classList.add('selected');
            
            // Mettre à jour le select
            const seatNumber = this.dataset.seat;
            seatSelect.value = seatNumber;
        });
    });
    
    // Synchroniser le select avec la visualisation
    seatSelect.addEventListener('change', function() {
        seats.forEach(s => s.classList.remove('selected'));
        const selectedSeat = document.querySelector(`.seat[data-seat="${this.value}"]`);
        if (selectedSeat) {
            selectedSeat.classList.add('selected');
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
