<?php
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/**
 * Classe EmailSender - Envoi d'emails avec PHPMailer
 */
class EmailSender {
    private $mailer;
    
    public function __construct() {
        $this->mailer = new PHPMailer(true);
        
        // Configuration SMTP
        $this->mailer->isSMTP();
        $this->mailer->Host = SMTP_HOST;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = SMTP_USERNAME;
        $this->mailer->Password = SMTP_PASSWORD;
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port = SMTP_PORT;
        $this->mailer->CharSet = 'UTF-8';
        
        // Expéditeur par défaut
        $this->mailer->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    }
    
    /**
     * Envoyer un billet par email
     */
    public function sendTicket($to, $ticketData, $pdfPath) {
        try {
            $this->mailer->addAddress($to);
            $this->mailer->Subject = 'Votre billet pour ' . $ticketData['team1'] . ' vs ' . $ticketData['team2'];
            
            $this->mailer->isHTML(true);
            $this->mailer->Body = $this->getTicketEmailBody($ticketData);
            
            // Attacher le PDF
            if (file_exists($pdfPath)) {
                $this->mailer->addAttachment($pdfPath);
            }
            
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            error_log("Erreur d'envoi d'email: " . $this->mailer->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Corps de l'email pour le billet
     */
    private function getTicketEmailBody($data) {
        return '
        <html>
        <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd;">
                <h2 style="color: #2c3e50; text-align: center;">🎫 Votre Billet</h2>
                
                <p>Bonjour,</p>
                
                <p>Merci pour votre achat ! Vous trouverez ci-joint votre billet pour le match :</p>
                
                <div style="background: #f5f5f5; padding: 15px; margin: 20px 0; border-left: 4px solid #3498db;">
                    <p><strong>' . htmlspecialchars($data['team1']) . ' vs ' . htmlspecialchars($data['team2']) . '</strong></p>
                    <p>📅 Date : ' . date('d/m/Y à H:i', strtotime($data['match_date'])) . '</p>
                    <p>📍 Lieu : ' . htmlspecialchars($data['venue']) . '</p>
                    <p>🎫 Catégorie : ' . htmlspecialchars($data['category_name']) . '</p>
                    <p>💺 Place : ' . htmlspecialchars($data['seat_number']) . '</p>
                </div>
                
                <p><strong>Informations importantes :</strong></p>
                <ul>
                    <li>Présentez votre billet (PDF ou imprimé) à l\'entrée</li>
                    <li>Arrivez au moins 30 minutes avant le début du match</li>
                    <li>Ce billet est personnel et non transférable</li>
                </ul>
                
                <p>Nous vous souhaitons un excellent match !</p>
                
                <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
                
                <p style="font-size: 12px; color: #999; text-align: center;">
                    Plateforme de Billetterie Sportive<br>
                    Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                </p>
            </div>
        </body>
        </html>
        ';
    }
    
    /**
     * Envoyer un email de bienvenue
     */
    public function sendWelcomeEmail($to, $firstName) {
        try {
            $this->mailer->addAddress($to);
            $this->mailer->Subject = 'Bienvenue sur notre plateforme !';
            
            $this->mailer->isHTML(true);
            $this->mailer->Body = '
            <html>
            <body style="font-family: Arial, sans-serif;">
                <h2>Bienvenue ' . htmlspecialchars($firstName) . ' !</h2>
                <p>Merci de vous être inscrit sur notre plateforme de billetterie sportive.</p>
                <p>Vous pouvez maintenant réserver vos billets pour vos matchs préférés.</p>
                <p>À bientôt !</p>
            </body>
            </html>
            ';
            
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>