<?php
/**
 * Page 404 - Page non trouvée
 */

$pageTitle = "Page non trouvée - 404";
http_response_code(404);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="error-page">
    <div class="container">
        <div class="error-content">
            <div class="error-code">404</div>
            <h1>Page non trouvée</h1>
            <p>Désolé, la page que vous recherchez n'existe pas ou a été déplacée.</p>
            
            <div class="error-actions">
                <a href="<?php echo BASE_URL; ?>" class="btn-primary btn-large">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <a href="<?php echo BASE_URL; ?>matches" class="btn-secondary btn-large">
                    <i class="fas fa-search"></i> Voir les matchs
                </a>
            </div>
            
            <div class="error-illustration">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>