<?php
// pages/login.php
require_once __DIR__ . '/../includes/header.php';
?>

<div style="max-width: 400px; margin: 0 auto; background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 1.5rem;">🔐 Connexion</h2>
    
    <form method="POST" action="traitement_formulaire.php">
        <input type="hidden" name="form" value="login">
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required placeholder="exemple@email.com">
        </div>
        
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        
        <button type="submit" style="width: 100%; background: #e94560; color: white; padding: 0.8rem; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem;">
            Se connecter
        </button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem;">
        Pas encore de compte ? <a href="index.php?page=register">Inscrivez-vous</a>
    </p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>