<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT COUNT(*) as total FROM produits");
$total = $stmt->fetch();

echo "<h1>Test Base de données</h1>";
echo "<p>Nombre total de produits : <strong>" . $total['total'] . "</strong></p>";

if ($total['total'] > 0) {
    $stmt = $pdo->query("SELECT * FROM produits LIMIT 5");
    $produits = $stmt->fetchAll();
    
    echo "<h2>Liste des produits :</h2>";
    echo "<ul>";
    foreach ($produits as $p) {
        echo "<li>" . $p['nom_produit'] . " - " . $p['prix'] . " MAD</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>Aucun produit trouvé dans la base de données !</p>";
}
?>