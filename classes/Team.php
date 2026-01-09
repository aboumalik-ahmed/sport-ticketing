<?php
/**
 * Classe Team - Représente une équipe
 */
class Team {
    private $id;
    private $name;
    private $logo;
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getLogo() { return $this->logo; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setName($name) { $this->name = $name; }
    public function setLogo($logo) { $this->logo = $logo; }
    
    /**
     * Créer une nouvelle équipe
     */
    public function create() {
        $stmt = $this->db->prepare("INSERT INTO teams (name, logo) VALUES (?, ?)");
        $result = $stmt->execute([$this->name, $this->logo]);
        if ($result) {
            $this->id = $this->db->lastInsertId();
        }
        return $result;
    }
    
    /**
     * Récupérer toutes les équipes
     */
    public static function getAll() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM teams ORDER BY name");
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer une équipe par ID
     */
    public static function getById($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM teams WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>