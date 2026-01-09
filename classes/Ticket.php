<?php
/**
 * Classe Ticket - Représente un billet
 */
class Ticket {
    private $id;
    private $buyerId;
    private $matchId;
    private $categoryId;
    private $seatNumber;
    private $price;
    private $qrCode;
    private $ticketPdf;
    private $purchaseDate;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getBuyerId() { return $this->buyerId; }
    public function getMatchId() { return $this->matchId; }
    public function getSeatNumber() { return $this->seatNumber; }
    public function getPrice() { return $this->price; }
    public function getQrCode() { return $this->qrCode; }
    public function getTicketPdf() { return $this->ticketPdf; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setBuyerId($id) { $this->buyerId = $id; }
    public function setMatchId($id) { $this->matchId = $id; }
    public function setCategoryId($id) { $this->categoryId = $id; }
    public function setSeatNumber($number) { $this->seatNumber = $number; }
    public function setPrice($price) { $this->price = $price; }
    public function setQrCode($qr) { $this->qrCode = $qr; }
    public function setTicketPdf($pdf) { $this->ticketPdf = $pdf; }
    
    /**
     * Récupérer un billet par ID
     */
    public static function getById($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT t.*, m.match_date, m.venue,
                   t1.name AS team1, t2.name AS team2,
                   c.name AS category_name,
                   u.email AS buyer_email
            FROM tickets t
            JOIN matches m ON t.match_id = m.id
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            JOIN categories c ON t.category_id = c.id
            JOIN users u ON t.buyer_id = u.id
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Générer un code QR unique
     */
    public function generateQRCode() {
        $this->qrCode = uniqid('QR-', true);
        return $this->qrCode;
    }
    
    /**
     * Mettre à jour le PDF du billet
     */
    public function updatePdfPath($pdfPath) {
        $stmt = $this->db->prepare("UPDATE tickets SET ticket_pdf = ? WHERE id = ?");
        return $stmt->execute([$pdfPath, $this->id]);
    }
}
?>