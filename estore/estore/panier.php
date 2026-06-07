<?php
// panier.php - Version simplifiée et corrigée
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

// Initialiser le panier session si nécessaire
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// TRAITEMENT DES ACTIONS
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add') {
    $idProduit = (int)($_POST['id_produit'] ?? 0);
    $quantite = max(1, (int)($_POST['quantite'] ?? 1));
    
    // Récupérer le produit
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id_produit = :id");
    $stmt->execute([':id' => $idProduit]);
    $produit = $stmt->fetch();
    
    if ($produit && $produit['stock'] >= $quantite) {
        if (isLoggedIn()) {
            // Utilisateur connecté : panier en BD
            $idPanier = getOrCreatePanier($pdo, $_SESSION['user_id']);
            
            // Vérifier si le produit est déjà dans le panier
            $stmt = $pdo->prepare("SELECT id_item FROM panier_items WHERE id_panier = :panier AND id_produit = :produit");
            $stmt->execute([':panier' => $idPanier, ':produit' => $idProduit]);
            $existant = $stmt->fetch();
            
            if ($existant) {
                // Mettre à jour la quantité
                $stmt = $pdo->prepare("UPDATE panier_items SET quantite = quantite + :qty WHERE id_item = :id");
                $stmt->execute([':qty' => $quantite, ':id' => $existant['id_item']]);
            } else {
                // Ajouter au panier
                $stmt = $pdo->prepare("INSERT INTO panier_items (id_panier, id_produit, quantite, prix_unitaire) VALUES (:panier, :produit, :qty, :prix)");
                $stmt->execute([
                    ':panier' => $idPanier,
                    ':produit' => $idProduit,
                    ':qty' => $quantite,
                    ':prix' => $produit['prix']
                ]);
            }
        } else {
            // Utilisateur non connecté : panier en session
            if (isset($_SESSION['panier'][$idProduit])) {
                $_SESSION['panier'][$idProduit]['quantite'] += $quantite;
            } else {
                $_SESSION['panier'][$idProduit] = [
                    'id_produit' => $idProduit,
                    'quantite' => $quantite,
                    'prix_unitaire' => $produit['prix']
                ];
            }
        }
        $_SESSION['flash'] = ['type' => 'success', 'message' => '✅ Produit ajouté au panier'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Stock insuffisant'];
    }
    header('Location: index.php?page=panier');
    exit;
}

if ($action === 'remove') {
    $idProduit = (int)($_POST['id_produit'] ?? 0);
    
    if (isLoggedIn()) {
        $idPanier = getOrCreatePanier($pdo, $_SESSION['user_id']);
        $stmt = $pdo->prepare("DELETE FROM panier_items WHERE id_panier = :panier AND id_produit = :produit");
        $stmt->execute([':panier' => $idPanier, ':produit' => $idProduit]);
    } else {
        unset($_SESSION['panier'][$idProduit]);
    }
    header('Location: index.php?page=panier');
    exit;
}

// RÉCUPÉRATION DES ITEMS DU PANIER POUR AFFICHAGE
if (isLoggedIn()) {
    $idPanier = getOrCreatePanier($pdo, $_SESSION['user_id']);
    $stmt = $pdo->prepare("
        SELECT pi.*, p.nom_produit, p.image, p.stock 
        FROM panier_items pi
        JOIN produits p ON pi.id_produit = p.id_produit
        WHERE pi.id_panier = :panier
    ");
    $stmt->execute([':panier' => $idPanier]);
    $items = $stmt->fetchAll();
    
    $stmt = $pdo->prepare("SELECT SUM(quantite * prix_unitaire) as total FROM panier_items WHERE id_panier = :panier");
    $stmt->execute([':panier' => $idPanier]);
    $total = (float)($stmt->fetchColumn() ?? 0);
} else {
    $items = $_SESSION['panier'] ?? [];
    $total = 0;
    foreach ($items as $item) {
        $total += $item['prix_unitaire'] * $item['quantite'];
    }
}

// Fonctions
function getOrCreatePanier($pdo, $idUser) {
    $stmt = $pdo->prepare("SELECT id_panier FROM paniers WHERE id_user = :id AND statut = 'actif' LIMIT 1");
    $stmt->execute([':id' => $idUser]);
    $panier = $stmt->fetch();
    
    if ($panier) {
        return $panier['id_panier'];
    }
    
    $stmt = $pdo->prepare("INSERT INTO paniers (id_user, statut) VALUES (:id, 'actif')");
    $stmt->execute([':id' => $idUser]);
    return $pdo->lastInsertId();
}
function getPanierItems($pdo, $idPanier) {
    $stmt = $pdo->prepare("
        SELECT pi.*, p.nom_produit, p.image, p.stock 
        FROM panier_items pi
        JOIN produits p ON pi.id_produit = p.id_produit
        WHERE pi.id_panier = :panier
    ");
    $stmt->execute([':panier' => $idPanier]);
    return $stmt->fetchAll();
}

function getPanierTotal($pdo, $idPanier) {
    $stmt = $pdo->prepare("SELECT SUM(quantite * prix_unitaire) as total FROM panier_items WHERE id_panier = :panier");
    $stmt->execute([':panier' => $idPanier]);
    return (float)($stmt->fetchColumn() ?? 0);
}


require 'pages/panier_view.php';
?>