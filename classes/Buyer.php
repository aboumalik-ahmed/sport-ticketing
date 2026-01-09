<?php
/**
 * Classe Buyer - Acheteur de billets
 * Démontre : Héritage, Polymorphisme
 */
class Buyer extends User {
    
    /**
     * Implémentation de la méthode abstraite register
     * Polymorphisme : implémentation spécifique pour Buyer
     */
    public function register($data) {
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password, first_name, last_name, phone, user_type)
            VALUES (?, ?, ?, ?, ?, 'buyer')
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
     * Acheter un billet (utilise la procédure stockée)
     */
    public function buyTicket($matchId, $categoryId, $seatNumber) {
        $stmt = $this->db->prepare("CALL buy_ticket(?, ?, ?, ?, @ticket_id, @message)");
        $stmt->execute([$this->getId(), $matchId, $categoryId, $seatNumber]);
        
        $result = $this->db->query("SELECT @ticket_id AS ticket_id, @message AS message")->fetch();
        return $result;
    }
    
    /**
     * Récupérer l'historique des billets
     */
    public function getTicketHistory() {
        $stmt = $this->db->prepare("
            SELECT t.*, m.match_date, m.venue, 
                   t1.name AS team1, t2.name AS team2,
                   c.name AS category_name
            FROM tickets t
            JOIN matches m ON t.match_id = m.id
            JOIN teams t1 ON m.team1_id = t1.id
            JOIN teams t2 ON m.team2_id = t2.id
            JOIN categories c ON t.category_id = c.id
            WHERE t.buyer_id = ?
            ORDER BY t.purchase_date DESC
        ");
        $stmt->execute([$this->getId()]);
        return $stmt->fetchAll();
    }
    
    /**
     * Ajouter un commentaire
     */
    public function addComment($matchId, $rating, $comment) {
        // Vérifier que le match est terminé
        $stmt = $this->db->prepare("SELECT match_date FROM matches WHERE id = ?");
        $stmt->execute([$matchId]);
        $match = $stmt->fetch();

        if (!$match || strtotime($match['match_date']) > time()) {
            return false; // Match pas encore terminé
        }

        // Vérifier que l'acheteur a un billet pour ce match
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tickets WHERE match_id = ? AND buyer_id = ?");
        $stmt->execute([$matchId, $this->getId()]);
        if ($stmt->fetchColumn() == 0) {
            return false;
        }

        // Vérifier qu'il n'a pas déjà commenté
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM comments WHERE match_id = ? AND buyer_id = ?");
        $stmt->execute([$matchId, $this->getId()]);
        if ($stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->db->prepare("
            INSERT INTO comments (match_id, buyer_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$matchId, $this->getId(), $rating, $comment]);
    }
}
?>
