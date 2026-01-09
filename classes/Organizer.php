<?php
/**
 * Classe Organizer - Organisateur d'événements
 * Démontre : Héritage, Polymorphisme
 */
class Organizer extends User {
    
    /**
     * Implémentation polymorphe de register
     */
    public function register($data) {
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password, first_name, last_name, phone, user_type)
            VALUES (?, ?, ?, ?, ?, 'organizer')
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
     * Créer un match
     */
    public function createMatch($matchData, $categories) {
        try {
            $this->db->beginTransaction();
            
            // Créer le match
            $stmt = $this->db->prepare("
                INSERT INTO matches (organizer_id, team1_id, team2_id, match_date, venue, duration, total_seats)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $this->getId(),
                $matchData['team1_id'],
                $matchData['team2_id'],
                $matchData['match_date'],
                $matchData['venue'],
                $matchData['duration'],
                $matchData['total_seats']
            ]);
            
            $matchId = $this->db->lastInsertId();
            
            // Créer les catégories
            $stmt = $this->db->prepare("
                INSERT INTO categories (match_id, name, price, available_seats)
                VALUES (?, ?, ?, ?)
            ");
            
            foreach($categories as $category) {
                $stmt->execute([
                    $matchId,
                    $category['name'],
                    $category['price'],
                    $category['available_seats']
                ]);
            }
            
            $this->db->commit();
            return $matchId;
        } catch(Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Récupérer les statistiques (utilise la vue SQL)
     */
    public function getStatistics() {
        $stmt = $this->db->prepare("
            SELECT * FROM match_statistics
            WHERE match_id IN (
                SELECT id FROM matches WHERE organizer_id = ?
            )
        ");
        $stmt->execute([$this->getId()]);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer les matchs de l'organisateur
     */
    public function getMyMatches() {
        $stmt = $this->db->prepare("
            SELECT m.*, t1.name AS team1, t2.name AS team2
            FROM matches m
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            WHERE m.organizer_id = ?
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([$this->getId()]);
        return $stmt->fetchAll();
    }
}
?>