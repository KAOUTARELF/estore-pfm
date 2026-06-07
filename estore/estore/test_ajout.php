<?php
require_once 'db.php';
session_start();

// Test avec l'ID 1 (Dior J'adore)
$id_produit = 1;
$quantite = 1;

// Récupérer le produit
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id_produit = :id");
$stmt->execute([':id' => $id_produit]);
$produit = $stmt->fetch();

if ($produit) {
    echo "Produit trouvé : " . $produit['nom_produit'] . "<br>";
    echo "Prix : " . $produit['prix'] . "<br>";
    
    // Ajouter à la session
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    
    $_SESSION['panier'][$id_produit] = [
        'id_produit' => $id_produit,
        'quantite' => $quantite,
        'prix_unitaire' => $produit['prix']
    ];
    
    echo "<br>✅ Produit ajouté au panier en session !<br>";
    echo "<pre>";
    print_r($_SESSION['panier']);
    echo "</pre>";
    
    echo "<br><a href='index.php?page=panier'>Voir le panier</a>";
} else {
    echo "❌ Produit ID $id_produit non trouvé !";
}
?>