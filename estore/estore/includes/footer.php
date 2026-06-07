<?php
// includes/footer.php
?>
</main>

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <!-- Colonne 1 : Logo et description -->
            <div class="footer-col">
                <div class="footer-logo">✨ E-STORE Parfums</div>
                <p class="footer-description">
                    Découvrez l'excellence des parfums de luxe. 
                    Des fragrances uniques pour chaque personnalité.
                </p>
                <div class="footer-social">
                    <a href="#" class="social-link">📘</a>
                    <a href="#" class="social-link">📸</a>
                    <a href="#" class="social-link">🐦</a>
                    <a href="#" class="social-link">💼</a>
                </div>
            </div>
            
            <!-- Colonne 2 : Liens rapides -->
            <div class="footer-col">
                <h4>Liens rapides</h4>
                <ul class="footer-links">
                    <li><a href="index.php?page=home">🏠 Accueil</a></li>
                    <li><a href="index.php?page=produits">🛍️ Nos parfums</a></li>
                    <li><a href="index.php?page=filtres">🔍 Filtrer</a></li>
                    <li><a href="index.php?page=recherche">🔎 Recherche</a></li>
                </ul>
            </div>
            
            <!-- Colonne 3 : Compte client -->
            <div class="footer-col">
                <h4>Mon compte</h4>
                <ul class="footer-links">
                    <?php if (isLoggedIn()): ?>
                        <li><a href="index.php?page=profil">👤 Mon profil</a></li>
                        <li><a href="index.php?page=panier">🛒 Mon panier</a></li>
                        <li><a href="index.php?page=commande&action=historique">📦 Mes commandes</a></li>
                        <li><a href="index.php?page=wishlist">❤️ Ma liste d'envies</a></li>
                    <?php else: ?>
                        <li><a href="index.php?page=login">🔑 Connexion</a></li>
                        <li><a href="index.php?page=register">📝 Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Colonne 4 : Contact & Newsletter -->
            <div class="footer-col">
                <h4>Contactez-nous</h4>
                <ul class="footer-contact">
                    <li>📞 +212 5XX XXX XXX</li>
                    <li>✉️ contact@estore-parfums.ma</li>
                    <li>📍 Casablanca, Maroc</li>
                </ul>
                <div class="footer-newsletter">
                    <h4>Newsletter</h4>
                    <form method="POST" action="newsletter.php" class="newsletter-form">
                        <input type="email" name="email" placeholder="Votre email" required>
                        <button type="submit">📧</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-payment">
                <span>💳 Visa</span>
                <span>💳 Mastercard</span>
                <span>💳 PayPal</span>
                <span>📱 CMI</span>
            </div>
            <div class="footer-copyright">
                &copy; <?= date('Y') ?> E-STORE Parfums — Tous droits réservés
            </div>
            <div class="footer-legal">
                <a href="#">Mentions légales</a>
                <a href="#">CGV</a>
                <a href="#">Confidentialité</a>
            </div>
        </div>
    </div>
</footer>

<style>
    .site-footer {
        background: #0f0f1a;
        color: #888;
        margin-top: 3rem;
        font-size: 0.85rem;
    }
    
    .footer-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 2rem 2rem 1rem;
    }
    
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .footer-col h4 {
        color: #fff;
        font-size: 1rem;
        margin-bottom: 1rem;
        position: relative;
        padding-bottom: 0.5rem;
    }
    
    .footer-col h4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: #e94560;
    }
    
    .footer-logo {
        font-size: 1.3rem;
        font-weight: bold;
        color: #e94560;
        margin-bottom: 0.8rem;
    }
    
    .footer-description {
        line-height: 1.6;
        margin-bottom: 1rem;
        color: #999;
    }
    
    .footer-social {
        display: flex;
        gap: 0.8rem;
    }
    
    .social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: #1a1a2e;
        border-radius: 50%;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .social-link:hover {
        background: #e94560;
        transform: translateY(-3px);
    }
    
    .footer-links {
        list-style: none;
    }
    
    .footer-links li {
        margin-bottom: 0.6rem;
    }
    
    .footer-links a {
        color: #999;
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .footer-links a:hover {
        color: #e94560;
    }
    
    .footer-contact li {
        margin-bottom: 0.6rem;
        color: #999;
    }
    
    .footer-newsletter h4 {
        margin-top: 1rem;
    }
    
    .newsletter-form {
        display: flex;
        margin-top: 0.5rem;
    }
    
    .newsletter-form input {
        flex: 1;
        padding: 0.5rem;
        border: 1px solid #333;
        background: #1a1a2e;
        color: #fff;
        border-radius: 5px 0 0 5px;
        outline: none;
    }
    
    .newsletter-form input:focus {
        border-color: #e94560;
    }
    
    .newsletter-form button {
        padding: 0.5rem 0.8rem;
        background: #e94560;
        border: none;
        color: white;
        cursor: pointer;
        border-radius: 0 5px 5px 0;
        transition: background 0.2s;
    }
    
    .newsletter-form button:hover {
        background: #c2185b;
    }
    
    .footer-bottom {
        border-top: 1px solid #1a1a2e;
        padding-top: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .footer-payment {
        display: flex;
        gap: 1rem;
    }
    
    .footer-payment span {
        background: #1a1a2e;
        padding: 0.3rem 0.8rem;
        border-radius: 5px;
        font-size: 0.75rem;
    }
    
    .footer-copyright {
        color: #666;
        font-size: 0.75rem;
    }
    
    .footer-legal {
        display: flex;
        gap: 1rem;
    }
    
    .footer-legal a {
        color: #666;
        text-decoration: none;
        font-size: 0.75rem;
    }
    
    .footer-legal a:hover {
        color: #e94560;
    }
    
    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }
        
        .footer-col h4::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .footer-social {
            justify-content: center;
        }
        
        .footer-bottom {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-payment {
            justify-content: center;
        }
        
        .footer-legal {
            justify-content: center;
        }
    }
</style>

</body>
</html>