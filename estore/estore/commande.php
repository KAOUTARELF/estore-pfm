<?php
// commande.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/panier.php';

requireLogin();

$action = $_GET['action'] ?? 'checkout';

if ($action === 'checkout') {
    if (isLoggedIn()) {
        $idPanier = getOrCreatePanier($pdo, $_SESSION['user_id']);
        $items = getPanierItems($pdo, $idPanier);
        $total = getPanierTotal($pdo, $idPanier);
    } else {
        $items = $_SESSION['panier'] ?? [];
        $total = 0;
        foreach ($items as $item) {
            $total += $item['prix_unitaire'] * $item['quantite'];
        }
    }
    
    if (empty($items)) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Votre panier est vide'];
        header('Location: index.php?page=panier');
        exit;
    }
    
    require 'pages/commande_checkout.php';
    
} elseif ($action === 'confirm' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse_livraison = trim($_POST['adresse_livraison'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $mode_paiement = trim($_POST['mode_paiement'] ?? 'cash');
    
    if (empty($adresse_livraison)) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Adresse de livraison requise'];
        header('Location: index.php?page=commande');
        exit;
    }
    
    $idPanier = getOrCreatePanier($pdo, $_SESSION['user_id']);
    $items = getPanierItems($pdo, $idPanier);
    $total = getPanierTotal($pdo, $idPanier);
    
    if (empty($items)) {
        header('Location: index.php?page=panier');
        exit;
    }
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            INSERT INTO commandes (id_user, total, adresse_livraison, telephone, mode_paiement, statut, date_commande)
            VALUES (:id_user, :total, :adresse, :tel, :paiement, 'en_attente', NOW())
        ");
        $stmt->execute([
            ':id_user' => $_SESSION['user_id'],
            ':total' => $total,
            ':adresse' => $adresse_livraison,
            ':tel' => $telephone,
            ':paiement' => $mode_paiement
        ]);
        $idCommande = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("
            INSERT INTO commande_items (id_commande, id_produit, quantite, prix_unitaire)
            VALUES (:id_commande, :id_produit, :quantite, :prix)
        ");
        
        foreach ($items as $item) {
            $stmt->execute([
                ':id_commande' => $idCommande,
                ':id_produit' => $item['id_produit'],
                ':quantite' => $item['quantite'],
                ':prix' => $item['prix_unitaire']
            ]);
            
            $upd = $pdo->prepare("UPDATE produits SET stock = stock - :qty WHERE id_produit = :id");
            $upd->execute([':qty' => $item['quantite'], ':id' => $item['id_produit']]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM panier_items WHERE id_panier = :panier");
        $stmt->execute([':panier' => $idPanier]);
        
        $pdo->commit();
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => '✅ Commande confirmée avec succès !'];
        header('Location: index.php?page=commande&action=historique');
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur: ' . $e->getMessage()];
        header('Location: index.php?page=commande');
        exit;
    }
    
} elseif ($action === 'historique') {
    $stmt = $pdo->prepare("
        SELECT * FROM commandes 
        WHERE id_user = :id 
        ORDER BY date_commande DESC
    ");
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $commandes = $stmt->fetchAll();
    
    require 'pages/commande_historique.php';
}
?>