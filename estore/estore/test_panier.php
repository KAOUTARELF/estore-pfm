<?php
session_start();
require_once 'db.php';
require_once 'panier.php';

echo "<h1>Diagnostic Panier</h1>";

// Afficher la session
echo "<h2>Session actuelle :</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Si utilisateur connecté, vérifier le panier BD
if (isLoggedIn()) {
    echo "<h2>Utilisateur connecté :</h2>";
    echo "ID: " . $_SESSION['user_id'] . "<br>";
    
    $idPanier = getOrCreatePanier($pdo, $_SESSION['user_id']);
    echo "ID Panier: " . $idPanier . "<br>";
    
    $stmt = $pdo->prepare("SELECT * FROM panier_items WHERE id_panier = :panier");
    $stmt->execute([':panier' => $idPanier]);
    $items = $stmt->fetchAll();
    
    echo "<h2>Items dans le panier BD :</h2>";
    echo "<pre>";
    print_r($items);
    echo "</pre>";
} else {
    echo "<h2>Utilisateur NON connecté</h2>";
    echo "<a href='index.php?page=login'>Se connecter</a>";
}

// Liens
echo "<h2>Actions :</h2>";
echo "<ul>";
echo "<li><a href='index.php?page=produits'>Voir les produits</a></li>";
echo "<li><a href='index.php?page=panier'>Voir le panier</a></li>";
echo "</ul>";
?>