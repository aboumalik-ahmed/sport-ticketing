<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Classe PDFGenerator - Génération de billets PDF
 */
class PDFGenerator {
    private $dompdf;
    
    public function __construct() {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $this->dompdf = new Dompdf($options);
    }
    
    /**
     * Générer un billet PDF
     */
    public function generateTicket($ticketData) {
        $html = $this->getTicketHTML($ticketData);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        // Générer le nom du fichier
        $filename = 'ticket_' . $ticketData['id'] . '_' . time() . '.pdf';
        $filepath = __DIR__ . '/../uploads/tickets/' . $filename;
        
        // Créer le dossier si nécessaire
        if (!file_exists(dirname($filepath))) {
            mkdir(dirname($filepath), 0777, true);
        }
        
        // Sauvegarder le PDF
        file_put_contents($filepath, $this->dompdf->output());
        
        return $filename;
    }
    
    /**
     * Générer le HTML du billet
     */
    private function getTicketHTML($data) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 20px;
                }
                .ticket {
                    border: 3px solid #333;
                    padding: 30px;
                    max-width: 600px;
                    margin: 0 auto;
                }
                .header {
                    text-align: center;
                    border-bottom: 2px dashed #333;
                    padding-bottom: 20px;
                    margin-bottom: 20px;
                }
                .title {
                    font-size: 28px;
                    font-weight: bold;
                    color: #333;
                    margin-bottom: 10px;
                }
                .match-info {
                    margin: 20px 0;
                }
                .info-row {
                    display: flex;
                    justify-content: space-between;
                    margin: 10px 0;
                    padding: 10px;
                    background: #f5f5f5;
                }
                .label {
                    font-weight: bold;
                    color: #666;
                }
                .value {
                    color: #333;
                }
                .qr-section {
                    text-align: center;
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 2px dashed #333;
                }
                .qr-code {
                    font-size: 24px;
                    font-weight: bold;
                    background: #000;
                    color: #fff;
                    padding: 15px;
                    display: inline-block;
                    letter-spacing: 3px;
                }
                .footer {
                    text-align: center;
                    margin-top: 20px;
                    font-size: 12px;
                    color: #999;
                }
            </style>
        </head>
        <body>
            <div class="ticket">
                <div class="header">
                    <div class="title">🎫 BILLET MATCH</div>
                    <p style="margin: 5px 0; color: #666;">Ticket #' . $data['id'] . '</p>
                </div>
                
                <div class="match-info">
                    <div class="info-row">
                        <span class="label">Match:</span>
                        <span class="value">' . htmlspecialchars($data['team1']) . ' vs ' . htmlspecialchars($data['team2']) . '</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Date:</span>
                        <span class="value">' . date('d/m/Y H:i', strtotime($data['match_date'])) . '</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Lieu:</span>
                        <span class="value">' . htmlspecialchars($data['venue']) . '</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Catégorie:</span>
                        <span class="value">' . htmlspecialchars($data['category_name']) . '</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Place:</span>
                        <span class="value">' . htmlspecialchars($data['seat_number']) . '</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Prix:</span>
                        <span class="value">' . number_format($data['price'], 2) . ' MAD</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">Acheteur:</span>
                        <span class="value">' . htmlspecialchars($data['buyer_email']) . '</span>
                    </div>
                </div>
                
                <div class="qr-section">
                    <p style="margin-bottom: 10px; font-weight: bold;">Code de vérification:</p>
                    <div class="qr-code">' . $data['qr_code'] . '</div>
                    <p style="margin-top: 10px; font-size: 12px; color: #666;">
                        Présentez ce code à l\'entrée du stade
                    </p>
                </div>
                
                <div class="footer">
                    <p>Merci d\'avoir acheté votre billet sur notre plateforme</p>
                    <p>Ce billet est personnel et non transférable</p>
                </div>
            </div>
        </body>
        </html>
        ';
    }
}
?>