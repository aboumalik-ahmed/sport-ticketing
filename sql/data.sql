-- Insérer un administrateur par défaut
INSERT INTO users (email, password, first_name, last_name, phone, user_type, is_active) 
VALUES ('admin@sporttickets.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Principal', '+212 6 12 34 56 78', 'admin', 1);
-- Mot de passe: password

-- Insérer quelques équipes
INSERT INTO teams (name, logo) VALUES 
('Wydad AC', 'logos/wydad.png'),
('Raja CA', 'logos/raja.png'),
('FAR Rabat', 'logos/far.png'),
('RS Berkane', 'logos/rsberkane.png'),
('Hassania Agadir', 'logos/hassania.png');

-- Insérer un organisateur de test
INSERT INTO users (email, password, first_name, last_name, phone, user_type, is_active) 
VALUES ('organizer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mohammed', 'Alami', '+212 6 98 76 54 32', 'organizer', 1);

-- Insérer un acheteur de test
INSERT INTO users (email, password, first_name, last_name, phone, user_type, is_active) 
VALUES ('buyer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatima', 'Benali', '+212 6 11 22 33 44', 'buyer', 1);


