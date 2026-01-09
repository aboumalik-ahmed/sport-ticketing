<?php
/**
 * Classe Match - Représente un match sportif
 * Démontre : Composition, Agrégation
 */
class Matches {
    private $id;
    private $organizerId;
    private $team1; // Composition : Match possède des équipes
    private $team2;
    private $matchDate;
    private $venue;
    private $duration;
    private $totalSeats;
    private $status;
    private $categories; // Agrégation : Collection de catégories
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->categories = [];
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getMatchDate() { return $this->matchDate; }
    public function getVenue() { return $this->venue; }
    public function getStatus() { return $this->status; }
    public function getTeam1() { return $this->team1; }
    public function getTeam2() { return $this->team2; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setMatchDate($date) { $this->matchDate = $date; }
    public function setVenue($venue) { $this->venue = $venue; }
    public function setStatus($status) { $this->status = $status; }
    
    /**
     * Composition : Ajouter une équipe au match
     */
    public function setTeam1(Team $team) {
        $this->team1 = $team;
    }
    
    public function setTeam2(Team $team) {
        $this->team2 = $team;
    }
    
    /**
     * Agrégation : Ajouter une catégorie
     */
    public function addCategory(Category $category) {
        $this->categories[] = $category;
    }
    
    /**
     * Récupérer tous les matchs publiés
     */
    public static function getAllPublished($filters = []) {
        $db = Database::getInstance()->getConnection();
        
        $sql = "
            SELECT m.*, t1.name AS team1_name, t1.logo AS team1_logo,
                   t2.name AS team2_name, t2.logo AS team2_logo
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            WHERE m.status = 'approved'
        ";
        
        $params = [];
        
        // Filtre par lieu
        if (!empty($filters['venue'])) {
            $sql .= " AND m.venue LIKE ?";
            $params[] = '%' . $filters['venue'] . '%';
        }
        
        // Filtre par date
        if (!empty($filters['date_from'])) {
            $sql .= " AND m.match_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        $sql .= " ORDER BY m.match_date ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer les détails d'un match
     */
    public static function getById($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT m.*, t1.name AS team1_name, t1.logo AS team1_logo,
                   t2.name AS team2_name, t2.logo AS team2_logo
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            WHERE m.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Récupérer les catégories d'un match
     */
    public function getCategories() {
        $stmt = $this->db->prepare("
            SELECT * FROM categories WHERE match_id = ?
        ");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll();
    }
}
?>