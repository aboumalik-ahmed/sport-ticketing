<?php
/**
 * Page de déconnexion
 */

// Détruire la session
session_unset();
session_destroy();
session_start();
session_regenerate_id(true);

// Rediriger vers l'accueil
setFlashMessage("Vous avez été déconnecté avec succès", "success");
redirect('home');
?>
