<?php
/**
 * Classe Comment - Gestion des commentaires
 */
class Comment {
    private $id;
    private $matchId;
    private $buyerId;
    private $rating;
    private $comment;
    private $createdAt;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getRating() { return $this->rating; }
    public function getComment() { return $this->comment; }
    
    /**
     * Récupérer les commentaires d'un match
     */
    public static function getByMatchId($matchId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT c.*, u.first_name, u.last_name
            FROM comments c
            JOIN users u ON c.buyer_id = u.id
            WHERE c.match_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$matchId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Calculer la note moyenne d'un match
     */
    public static function getAverageRating($matchId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT AVG(rating) as avg_rating FROM comments WHERE match_id = ?");
        $stmt->execute([$matchId]);
        $result = $stmt->fetch();
        return round($result['avg_rating'], 1);
    }
}
?>