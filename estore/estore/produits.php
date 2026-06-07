<?php
// produits.php — CRUD produits et affichage

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

/* ================================================================
   FONCTIONS DE LECTURE
   ================================================================ */
// Si admin=1 dans l'URL, on force l'affichage admin
$is_admin_mode = isset($_GET['admin']) && $_GET['admin'] == 1 && isAdmin();
/**
 * Retourne tous les produits avec leur catégorie.
 */
function getAllProduits(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT p.*, c.nom_categorie
        FROM produits p
        JOIN categories c ON p.id_categorie = c.id_categorie
        ORDER BY p.created_at DESC
    ");
    return $stmt->fetchAll();
}

/**
 * Retourne un produit par son ID.
 */
function getProduitById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT p.*, c.nom_categorie
        FROM produits p
        JOIN categories c ON p.id_categorie = c.id_categorie
        WHERE p.id_produit = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/**
 * Retourne les produits d'une catégorie donnée.
 */
function getProduitsByCategorie(PDO $pdo, int $idCategorie): array {
    $stmt = $pdo->prepare("
        SELECT p.*, c.nom_categorie
        FROM produits p
        JOIN categories c ON p.id_categorie = c.id_categorie
        WHERE p.id_categorie = :id
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([':id' => $idCategorie]);
    return $stmt->fetchAll();
}

/**
 * Retourne les produits de la nouvelle collection.
 */
function getNouvelleCollection(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT p.*, c.nom_categorie
        FROM produits p
        JOIN categories c ON p.id_categorie = c.id_categorie
        WHERE p.nouvelle_collection = 1
        ORDER BY p.created_at DESC
    ");
    return $stmt->fetchAll();
}

/**
 * Retourne toutes les catégories.
 */
function getAllCategories(PDO $pdo): array {
    return $pdo->query("SELECT * FROM categories ORDER BY nom_categorie")->fetchAll();
}

/* ================================================================
   FONCTIONS D'ÉCRITURE (admin uniquement)
   ================================================================ */

/**
 * Ajoute un nouveau produit.
 */
function addProduit(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO produits
            (nom_produit, description, prix, stock, couleur, taille, image, nouvelle_collection, id_categorie)
        VALUES
            (:nom, :desc, :prix, :stock, :couleur, :taille, :image, :new_col, :id_cat)
    ");
    $stmt->execute([
        ':nom'     => htmlspecialchars(trim($data['nom_produit'])),
        ':desc'    => htmlspecialchars(trim($data['description'] ?? '')),
        ':prix'    => (float)$data['prix'],
        ':stock'   => (int)$data['stock'],
        ':couleur' => $data['couleur'] ?? null,
        ':taille'  => $data['taille'] ?? null,
        ':image'   => $data['image'] ?? null,
        ':new_col' => isset($data['nouvelle_collection']) ? 1 : 0,
        ':id_cat'  => (int)$data['id_categorie'],
    ]);
    return (int)$pdo->lastInsertId();
}

/**
 * Met à jour un produit existant.
 */
function updateProduit(PDO $pdo, int $id, array $data): bool {
    $stmt = $pdo->prepare("
        UPDATE produits SET
            nom_produit       = :nom,
            description       = :desc,
            prix              = :prix,
            stock             = :stock,
            couleur           = :couleur,
            taille            = :taille,
            image             = :image,
            nouvelle_collection = :new_col,
            id_categorie      = :id_cat
        WHERE id_produit = :id
    ");
    return $stmt->execute([
        ':nom'     => htmlspecialchars(trim($data['nom_produit'])),
        ':desc'    => htmlspecialchars(trim($data['description'] ?? '')),
        ':prix'    => (float)$data['prix'],
        ':stock'   => (int)$data['stock'],
        ':couleur' => $data['couleur'] ?? null,
        ':taille'  => $data['taille'] ?? null,
        ':image'   => $data['image'] ?? null,
        ':new_col' => isset($data['nouvelle_collection']) ? 1 : 0,
        ':id_cat'  => (int)$data['id_categorie'],
        ':id'      => $id,
    ]);
}

/**
 * Supprime un produit.
 */
function deleteProduit(PDO $pdo, int $id): bool {
    // D'abord supprimer les références dans panier_items
    $stmt = $pdo->prepare("DELETE FROM panier_items WHERE id_produit = :id");
    $stmt->execute([':id' => $id]);
    
    // Ensuite supprimer le produit
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id_produit = :id");
    return $stmt->execute([':id' => $id]);
}

/* ================================================================
   AFFICHAGE SI PAGE APPELÉE DIRECTEMENT VIA ROUTER
   ================================================================ */

// Récupérer l'action depuis GET ou POST
$action = $_GET['action'] ?? $_POST['action'] ?? 'list';

// Traitement des actions
if ($action === 'list' || $action === '') {
    // Afficher tous les produits
    $stmt = $pdo->query("
        SELECT p.*, c.nom_categorie 
        FROM produits p 
        JOIN categories c ON p.id_categorie = c.id_categorie 
        ORDER BY p.created_at DESC
    ");
    $produits = $stmt->fetchAll();
    require 'pages/produits_list.php';
}
elseif ($action === 'add') {
    // Vérifier admin
    requireAdmin();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require 'traitement_formulaire.php';
    } else {
        $categories = getAllCategories($pdo);
        require 'pages/produit_form.php';
    }
}
elseif ($action === 'edit') {
    // Vérifier admin
    requireAdmin();
    
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id_produit = :id");
    $stmt->execute([':id' => $id]);
    $produit = $stmt->fetch();
    
    if (!$produit) { 
        header('Location: index.php?page=produits'); 
        exit; 
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require 'traitement_formulaire.php';
    } else {
        $categories = getAllCategories($pdo);
        require 'pages/produit_form.php';
    }
}
elseif ($action === 'delete') {
    // Vérifier admin
    requireAdmin();
    
    $id = (int)($_GET['id'] ?? 0);
    deleteProduit($pdo, $id);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Produit supprimé avec succès'];
    header('Location: index.php?page=produits');
    exit;
}
else {
    // Par défaut, afficher la liste
    $stmt = $pdo->query("
        SELECT p.*, c.nom_categorie 
        FROM produits p 
        JOIN categories c ON p.id_categorie = c.id_categorie 
        ORDER BY p.created_at DESC
    ");
    $produits = $stmt->fetchAll();
    require 'pages/produits_list.php';
}
?>