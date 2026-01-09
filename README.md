# 🎫 Plateforme de Billetterie Sportive

Une plateforme complète de réservation de billets pour événements sportifs, développée en PHP orienté objet pur.

## 🚀 Fonctionnalités

### Pour les Visiteurs
- ✅ Consulter les matchs disponibles
- ✅ Filtrer par lieu et date
- ✅ Voir les détails des matchs
- ✅ S'inscrire et se connecter

### Pour les Acheteurs
- ✅ Acheter jusqu'à 4 billets par match
- ✅ Choisir catégorie et place numérotée
- ✅ Télécharger billets PDF avec QR code
- ✅ Recevoir billets par email
- ✅ Consulter l'historique des achats
- ✅ Laisser commentaires et avis

### Pour les Organisateurs
- ✅ Créer des événements sportifs
- ✅ Définir équipes, lieu, catégories et prix
- ✅ Consulter statistiques de ventes
- ✅ Voir commentaires des spectateurs

### Pour les Administrateurs
- ✅ Gérer les utilisateurs (activer/désactiver)
- ✅ Valider ou rejeter les matchs
- ✅ Consulter statistiques globales
- ✅ Superviser toute la plateforme

## 🛠️ Technologies Utilisées

- **Backend**: PHP 7.4+ (POO pure)
- **Base de données**: MySQL avec PDO
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Bibliothèques**:
  - PHPMailer (envoi d'emails)
  - DomPDF (génération de PDF)

## 📋 Concepts POO Implémentés

### ✅ Encapsulation
- Propriétés privées/protégées dans toutes les classes
- Getters et Setters pour l'accès contrôlé

### ✅ Héritage
- Classe abstraite `User` héritée par `Buyer`, `Organizer`, `Administrator`

### ✅ Polymorphisme
- Méthode `register()` implémentée différemment dans chaque classe enfant

### ✅ Abstraction
- Classe abstraite `User` avec méthode abstraite `register()`

### ✅ Composition & Agrégation
- `Match` compose des `Team` et agrège des `Category`

### ✅ Singleton
- Pattern Singleton pour la classe `Database`

## 📁 Structure du Projet
```
sport-ticketing/
├── .htaccess
├── index.php
├── composer.json
├── config/
│   ├── database.php
│   └── config.php
├── classes/
│   ├── Database.php
│   ├── User.php (abstract)
│   ├── Buyer.php
│   ├── Organizer.php
│   ├── Administrator.php
│   ├── Matches.php
│   ├── Ticket.php
│   ├── Category.php
│   ├── Team.php
│   ├── Comment.php
│   ├── PDFGenerator.php
│   └── EmailSender.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── pages/
│   ├── home.php
│   ├── matches.php
│   ├── match-details.php
│   ├── register.php
│   ├── login.php
│   ├── profile.php
│   ├── buy-ticket.php
│   ├── my-tickets.php
│   ├── organizer-dashboard.php
│   ├── create-match.php
│   ├── organizer-stats.php
│   ├── admin-dashboard.php
│   ├── admin-users.php
│   ├── admin-matches.php
│   ├── process-ticket.php
│   └── 404.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
└── uploads/
    ├── logos/
    └── tickets/
```

## 🔧 Installation

### 1. Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Composer

### 2. Configuration de la base de données
```sql
-- Créer la base de données
CREATE DATABASE sport_ticketing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Importer le schéma SQL fourni
```

### 3. Configuration du projet
```bash
# Cloner le projet
git clone [url-du-repo]
cd sport-ticketing

# Installer les dépendances
composer install

# Configurer la base de données
# Éditer config/database.php avec vos identifiants

# Configurer l'email
# Éditer config/config.php avec vos paramètres SMTP
```

### 4. Configuration Apache

Assurez-vous que `mod_rewrite` est activé:
```apache
# Activer mod_rewrite
sudo a2enmod rewrite

# Redémarrer Apache
sudo service apache2 restart
```

### 5. Permissions
```bash
# Donner les permissions d'écriture
chmod -R 755 uploads/
chmod -R 755 vendor/
```

## 🔐 Comptes de test

### Administrateur
- Email: `admin@sporttickets.ma`
- Mot de passe: `admin123`

### Organisateur
- Email: `organizer@example.com`
- Mot de passe: `org123`

### Acheteur
- Email: `buyer@example.com`
- Mot de passe: `buyer123`

## 📊 Base de données

### Tables principales
- `users` - Utilisateurs du système
- `teams` - Équipes sportives
- `matches` - Matchs/événements
- `categories` - Catégories de billets
- `tickets` - Billets achetés
- `comments` - Avis et commentaires

### Vue SQL
- `match_statistics` - Statistiques des matchs

### Procédure stockée
- `buy_ticket()` - Processus d'achat de billet

## 🎨 Personnalisation

### Couleurs (dans style.css)
```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
}
```

### Limites (dans config.php)
```php
define('MAX_TICKETS_PER_USER', 4);
define('MAX_SEATS_PER_MATCH', 2000);
define('MAX_CATEGORIES', 3);
```

## 📧 Configuration Email

Pour Gmail, activer les "mots de passe d'application":
1. Aller dans paramètres Google
2. Sécurité > Validation en deux étapes
3. Mots de passe des applications
4. Générer un mot de passe
5. Utiliser ce mot de passe dans `config.php`

## 🐛 Débogage

### Mode Debug
Dans `config.php`:
```php
// Activer l'affichage des erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### Logs
Les erreurs sont enregistrées dans le fichier de logs PHP par défaut.

## 📝 License

Ce projet est sous licence MIT.

## 👨‍💻 Auteur

Développé avec ❤️ pour apprendre PHP OOP

## 🤝 Contribution

Les contributions sont les bienvenues! N'hésitez pas à:
1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📞 Support

Pour toute question ou problème:
- Ouvrir une issue sur GitHub
- Email: support@sporttickets.ma

## 🔄 Mises à jour futures

- [ ] Intégration paiement en ligne
- [ ] Application mobile
- [ ] Système de notifications push
- [ ] Chat en direct support
- [ ] API REST
- [ ] Multi-langues
```

## 📄 .gitignore
```
# Vendor
/vendor/

# Configuration
config/database.php
config/config.php

# Uploads
/uploads/tickets/*.pdf
/uploads/logos/*
!/uploads/tickets/.gitkeep
!/uploads/logos/.gitkeep

# Composer
composer.lock

# IDE
.vscode/
.idea/
*.sublime-*

# OS
.DS_Store
Thumbs.db

# Logs
*.log
error_log

# Temporary files
*.tmp
*.swp
*~
