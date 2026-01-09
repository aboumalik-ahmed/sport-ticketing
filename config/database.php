<?php
/**
 * Classe Database - Gestion de la connexion PDO (Singleton)
 */
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'sport_ticketing');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'ahmed');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', 'password');
}

if (!ini_get('date.timezone')) {
    date_default_timezone_set('Africa/Casablanca');
}

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
    
   
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    

    public function getConnection() {
        return $this->connection;
    }
    
    
    private function __clone() {}
    
    
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>
