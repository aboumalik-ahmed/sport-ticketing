<?php
/**
 * Header commun à toutes les pages
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? escape($pageTitle) : 'Billetterie Sportive'; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="<?php echo BASE_URL; ?>">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Sport Tickets</span>
                </a>
            </div>
            
            <ul class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                <li><a href="<?php echo BASE_URL; ?>matches">Matchs</a></li>
                
                <?php if (isLoggedIn()): ?>
                    
                    <?php if (isUserType('buyer')): ?>
                        <li><a href="<?php echo BASE_URL; ?>my-tickets">Mes Billets</a></li>
                        <li><a href="<?php echo BASE_URL; ?>profile">Profil</a></li>
                    <?php elseif (isUserType('organizer')): ?>
                        <li><a href="<?php echo BASE_URL; ?>organizer-dashboard">Tableau de bord</a></li>
                        <li><a href="<?php echo BASE_URL; ?>create-match">Créer un match</a></li>
                    <?php elseif (isUserType('admin')): ?>
                        <li><a href="<?php echo BASE_URL; ?>admin-dashboard">Administration</a></li>
                    <?php endif; ?>
                    
                    <li class="user-info">
                        <span><i class="fas fa-user"></i> <?php echo escape($_SESSION['user_name']); ?></span>
                    </li>
                    <li><a href="<?php echo BASE_URL; ?>logout" class="btn-logout">Déconnexion</a></li>
                    
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>login" class="btn-secondary">Connexion</a></li>
                    <li><a href="<?php echo BASE_URL; ?>register" class="btn-primary">Inscription</a></li>
                <?php endif; ?>
            </ul>
            
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Messages Flash -->
    <?php 
    $flash = getFlashMessage();
    if ($flash): 
    ?>
        <div class="flash-message flash-<?php echo $flash['type']; ?>">
            <div class="container">
                <p><?php echo escape($flash['message']); ?></p>
                <button class="close-flash">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <main class="main-content">