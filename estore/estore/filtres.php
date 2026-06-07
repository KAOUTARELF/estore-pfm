<?php
// filtres.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

// Récupérer les critères
$criteres = [
    'id_categorie' => $_GET['id_categorie'] ?? '',
    'prix_min' => $_GET['prix_min'] ?? '',
    'prix_max' => $_GET['prix_max'] ?? '',
    'couleur' => $_GET['couleur'] ?? '',
    'taille' => $_GET['taille'] ?? '',
    'nouvelle_collection' => $_GET['nouvelle_collection'] ?? '',
    'en_stock' => $_GET['en_stock'] ?? '',
    'tri' => $_GET['tri'] ?? 'recent',
];

// Construire la requête
$sql = "SELECT p.*, c.nom_categorie FROM produits p JOIN categories c ON p.id_categorie = c.id_categorie WHERE 1=1";
$params = [];

if (!empty($criteres['id_categorie'])) {
    $sql .= " AND p.id_categorie = :cat";
    $params[':cat'] = $criteres['id_categorie'];
}
if (!empty($criteres['prix_min'])) {
    $sql .= " AND p.prix >= :pmin";
    $params[':pmin'] = $criteres['prix_min'];
}
if (!empty($criteres['prix_max'])) {
    $sql .= " AND p.prix <= :pmax";
    $params[':pmax'] = $criteres['prix_max'];
}
if (!empty($criteres['couleur'])) {
    $sql .= " AND p.couleur = :couleur";
    $params[':couleur'] = $criteres['couleur'];
}
if (!empty($criteres['taille'])) {
    $sql .= " AND p.taille = :taille";
    $params[':taille'] = $criteres['taille'];
}
if (!empty($criteres['nouvelle_collection'])) {
    $sql .= " AND p.nouvelle_collection = 1";
}
if (!empty($criteres['en_stock'])) {
    $sql .= " AND p.stock > 0";
}

// Tri
$order = match($criteres['tri']) {
    'prix_asc' => 'p.prix ASC',
    'prix_desc' => 'p.prix DESC',
    'nom_asc' => 'p.nom_produit ASC',
    'nom_desc' => 'p.nom_produit DESC',
    default => 'p.created_at DESC'
};
$sql .= " ORDER BY $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll();

// Récupérer les données pour les filtres
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom_categorie")->fetchAll();
$couleurs = $pdo->query("SELECT DISTINCT couleur FROM produits WHERE couleur IS NOT NULL ORDER BY couleur")->fetchAll(PDO::FETCH_COLUMN);
$tailles = $pdo->query("SELECT DISTINCT taille FROM produits WHERE taille IS NOT NULL ORDER BY taille")->fetchAll(PDO::FETCH_COLUMN);

require 'pages/filtres_view.php';
?>