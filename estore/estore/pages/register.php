<?php
// pages/register.php — Page d'inscription
require_once __DIR__ . '/../includes/header.php';
?>

<div class="register-container" style="max-width: 500px; margin: 0 auto;">
    <h2 style="margin-bottom: 1.5rem;">Inscription</h2>
    
    <form method="post" action="traitement_formulaire.php">
        <input type="hidden" name="form" value="register">
        
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="mot_de_passe">Mot de passe (min 8 caractères)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="mot_de_passe2">Confirmer le mot de passe</label>
            <input type="password" id="mot_de_passe2" name="mot_de_passe2" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" class="form-control">
        </div>
        
        <div class="form-group">
            <label for="adresse">Adresse</label>
            <textarea id="adresse" name="adresse" class="form-control" rows="3"></textarea>
        </div>
        
        <button type="submit" class="btn btn-dark" style="width: 100%;">S'inscrire</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem;">
        Déjà inscrit ? <a href="index.php?page=login">Connectez-vous</a>
    </p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>