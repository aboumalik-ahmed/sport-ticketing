
-- Base de données
CREATE DATABASE IF NOT EXISTS sport_ticketing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sport_ticketing;

-- Table des utilisateurs (parent)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    user_type ENUM('buyer', 'organizer', 'admin') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_type (user_type)
);

-- Table des équipes
CREATE TABLE teams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    logo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des matchs
CREATE TABLE matches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    organizer_id INT NOT NULL,
    team1_id INT NOT NULL,
    team2_id INT NOT NULL,
    match_date DATETIME NOT NULL,
    venue VARCHAR(255) NOT NULL,
    duration INT DEFAULT 90,
    total_seats INT NOT NULL CHECK (total_seats <= 2000),
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (team1_id) REFERENCES teams(id),
    FOREIGN KEY (team2_id) REFERENCES teams(id),
    INDEX idx_status (status),
    INDEX idx_date (match_date)
);

-- Table des catégories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    match_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    available_seats INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE
);

-- Table des billets
CREATE TABLE tickets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    buyer_id INT NOT NULL,
    match_id INT NOT NULL,
    category_id INT NOT NULL,
    seat_number VARCHAR(10) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    qr_code VARCHAR(255),
    ticket_pdf VARCHAR(255),
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    UNIQUE KEY unique_seat (match_id, seat_number)
);

-- Table des commentaires
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    match_id INT NOT NULL,
    buyer_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- VUE SQL : Statistiques des matchs
CREATE VIEW match_statistics AS
SELECT 
    m.id AS match_id,
    m.match_date,
    m.venue,
    t1.name AS team1,
    t2.name AS team2,
    COUNT(DISTINCT tk.id) AS tickets_sold,
    SUM(tk.price) AS revenue,
    m.total_seats - COUNT(DISTINCT tk.id) AS remaining_seats
FROM matches m
LEFT JOIN teams t1 ON m.team1_id = t1.id
LEFT JOIN teams t2 ON m.team2_id = t2.id
LEFT JOIN tickets tk ON m.id = tk.match_id
WHERE m.status = 'approved'
GROUP BY m.id;

-- PROCÉDURE STOCKÉE : Acheter un billet
DELIMITER //
CREATE PROCEDURE buy_ticket(
    IN p_buyer_id INT,
    IN p_match_id INT,
    IN p_category_id INT,
    IN p_seat_number VARCHAR(10),
    OUT p_ticket_id INT,
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_available_seats INT;
    DECLARE v_price DECIMAL(10,2);
    DECLARE v_buyer_tickets INT;
    
    -- Vérifier le nombre de billets déjà achetés
    SELECT COUNT(*) INTO v_buyer_tickets
    FROM tickets
    WHERE buyer_id = p_buyer_id AND match_id = p_match_id;
    
    IF v_buyer_tickets >= 4 THEN
        SET p_message = 'Maximum 4 billets par match atteint';
        SET p_ticket_id = NULL;
    ELSE
        -- Vérifier la disponibilité
        SELECT available_seats, price INTO v_available_seats, v_price
        FROM categories
        WHERE id = p_category_id;
        
        IF v_available_seats > 0 THEN
            -- Insérer le billet
            INSERT INTO tickets (buyer_id, match_id, category_id, seat_number, price)
            VALUES (p_buyer_id, p_match_id, p_category_id, p_seat_number, v_price);
            
            SET p_ticket_id = LAST_INSERT_ID();
            
            -- Mettre à jour les places disponibles
            UPDATE categories 
            SET available_seats = available_seats - 1
            WHERE id = p_category_id;
            
            SET p_message = 'Billet acheté avec succès';
        ELSE
            SET p_message = 'Plus de places disponibles';
            SET p_ticket_id = NULL;
        END IF;
    END IF;
END //
DELIMITER ;