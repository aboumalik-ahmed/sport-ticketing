<?php
/**
 * Classe Category - Catégorie de billets
 */
class Category {
    private $id;
    private $matchId;
    private $name;
    private $price;
    private $availableSeats;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getMatchId() { return $this->matchId; }
    public function getName() { return $this->name; }
    public function getPrice() { return $this->price; }
    public function getAvailableSeats() { return $this->availableSeats; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setMatchId($matchId) { $this->matchId = $matchId; }
    public function setName($name) { $this->name = $name; }
    public function setPrice($price) { $this->price = $price; }
    public function setAvailableSeats($seats) { $this->availableSeats = $seats; }
    
    /**
     * Récupérer les catégories d'un match
     */
    public static function getByMatchId($matchId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM categories WHERE match_id = ?");
        $stmt->execute([$matchId]);
        return $stmt->fetchAll();
    }
}
?>