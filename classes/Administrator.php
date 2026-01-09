<?php
/**
 * Classe Administrator - Administrateur du système
 * Démontre : Héritage, Polymorphisme
 */
class Administrator extends User {
    
    /**
     * Implémentation polymorphe de register
     */
    public function register($data) {
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password, first_name, last_name, phone, user_type)
            VALUES (?, ?, ?, ?, ?, 'admin')
        ");
        
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        try {
            $stmt->execute([
                $data['email'],
                $hashedPassword,
                $data['first_name'],
                $data['last_name'],
                $data['phone']
            ]);
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    /**
     * Récupérer tous les utilisateurs
     */
    public function getAllUsers($userType = null) {
        $sql = "SELECT * FROM users WHERE user_type != 'admin'";
        $params = [];
        
        if ($userType) {
            $sql .= " AND user_type = ?";
            $params[] = $userType;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Activer/Désactiver un utilisateur
     */
    public function toggleUserStatus($userId) {
        $stmt = $this->db->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
        return $stmt->execute([$userId]);
    }
    
    /**
     * Récupérer les matchs en attente de validation
     */
    public function getPendingMatches() {
        $stmt = $this->db->prepare("
            SELECT m.*, t1.name AS team1, t2.name AS team2,
                   u.first_name, u.last_name, u.email
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            JOIN users u ON m.organizer_id = u.id
            WHERE m.status = 'pending'
            ORDER BY m.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Approuver un match
     */
    public function approveMatch($matchId) {
        $stmt = $this->db->prepare("UPDATE matches SET status = 'approved' WHERE id = ?");
        return $stmt->execute([$matchId]);
    }
    
    /**
     * Rejeter un match
     */
    public function rejectMatch($matchId) {
        $stmt = $this->db->prepare("UPDATE matches SET status = 'rejected' WHERE id = ?");
        return $stmt->execute([$matchId]);
    }
    
    /**
     * Statistiques globales
     */
    public function getGlobalStatistics() {
        $stats = [];
        
        // Nombre total d'utilisateurs
        $stmt = $this->db->query("SELECT user_type, COUNT(*) as count FROM users GROUP BY user_type");
        $stats['users'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        // Nombre de matchs par statut
        $stmt = $this->db->query("SELECT status, COUNT(*) as count FROM matches GROUP BY status");
        $stats['matches'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        // Revenus totaux
        $stmt = $this->db->query("SELECT SUM(price) as total FROM tickets");
        $stats['revenue'] = $stmt->fetch()['total'];
        
        // Billets vendus
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM tickets");
        $stats['tickets_sold'] = $stmt->fetch()['count'];
        
        return $stats;
    }
}
?>