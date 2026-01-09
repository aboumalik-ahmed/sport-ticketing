<?php
/**
 * Footer commun à toutes les pages
 */
?>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-ticket-alt"></i> Sport Tickets</h3>
                    <p>Votre plateforme de billetterie sportive de confiance</p>
                </div>
                
                <div class="footer-section">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>">Accueil</a></li>
                        <li><a href="<?php echo BASE_URL; ?>matches">Matchs</a></li>
                        <li><a href="<?php echo BASE_URL; ?>register">Inscription</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope"></i> contact@sporttickets.ma</p>
                    <p><i class="fas fa-phone"></i> +212 6 12 34 56 78</p>
                </div>
                
                <div class="footer-section">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Sport Tickets. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>