<?php
/**
 * Classe abstraite User - Base pour tous les types d'utilisateurs
 * Démontre : Abstraction, Encapsulation
 */
abstract class User {
    // Encapsulation : propriétés privées
    private $id;
    private $email;
    private $password;
    private $firstName;
    private $lastName;
    private $phone;
    private $userType;
    private $isActive;
    protected $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
    public function getFirstName() { return $this->firstName; }
    public function getLastName() { return $this->lastName; }
    public function getFullName() { return $this->firstName . ' ' . $this->lastName; }
    public function getPhone() { return $this->phone; }
    public function getUserType() { return $this->userType; }
    public function isActive() { return $this->isActive; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = password_hash($password, PASSWORD_DEFAULT); }
    public function setFirstName($firstName) { $this->firstName = $firstName; }
    public function setLastName($lastName) { $this->lastName = $lastName; }
    public function setPhone($phone) { $this->phone = $phone; }
    public function setUserType($userType) { $this->userType = $userType; }
    public function setIsActive($isActive) { $this->isActive = $isActive; }
    
    /**
     * Méthode abstraite - doit être implémentée par les classes enfants
     */
    abstract public function register($data);
    
    /**
     * Connexion de l'utilisateur
     */
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $this->loadUserData($user);
            return true;
        }
        return false;
    }
    
    /**
     * Charger les données de l'utilisateur
     */
    protected function loadUserData($data) {
        $this->id = $data['id'];
        $this->email = $data['email'];
        $this->firstName = $data['first_name'];
        $this->lastName = $data['last_name'];
        $this->phone = $data['phone'];
        $this->userType = $data['user_type'];
        $this->isActive = $data['is_active'];
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfile($data) {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET first_name = ?, last_name = ?, phone = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['phone'],
            $this->id
        ]);
    }
}
?>