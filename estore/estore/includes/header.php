<?php
require_once __DIR__ . '/../session.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-STORE Parfums</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php?page=home" class="logo">✨ E-STORE Parfums</a>
        
        <nav class="main-nav">
            <a href="index.php?page=home">Accueil</a>
            <a href="index.php?page=produits">Parfums</a>
            <a href="index.php?page=filtres">Filtrer</a>
            <a href="index.php?page=recherche">Recherche</a>
        </nav>
        
        <div class="header-actions">
            <?php if (isLoggedIn()): ?>
                <!-- Lien panier sans badge -->
                <a href="index.php?page=panier">🛒 Panier</a>
                <a href="index.php?page=commande&action=historique">📦 Commandes</a>
                <a href="index.php?page=profil">👤 <?= htmlspecialchars($_SESSION['prenom'] ?? 'Profil') ?></a>
                <?php if (isAdmin()): ?>
                    <a href="index.php?page=admin" class="btn-outline">Admin</a>
                <?php endif; ?>
                <form method="post" action="traitement_formulaire.php" style="display:inline">
                    <input type="hidden" name="form" value="logout">
                    <button class="btn-link">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="index.php?page=panier">🛒 Panier</a>
                <a href="index.php?page=login" class="btn-outline">Connexion</a>
                <a href="index.php?page=register" class="btn-primary">Inscription</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="main-content">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="flash flash-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>