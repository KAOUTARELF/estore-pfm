<?php
// pages/produit_detail.php — Détail d'un produit
require_once __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { 
    header('Location: index.php?page=produits'); 
    exit; 
}

$stmt = $pdo->prepare("
    SELECT p.*, c.nom_categorie
    FROM produits p
    JOIN categories c ON p.id_categorie = c.id_categorie
    WHERE p.id_produit = :id
");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();
if (!$p) { 
    header('Location: index.php?page=produits'); 
    exit; 
}
?>

<div class="product-detail-container" style="max-width: 1000px; margin: 0 auto;">
    <a href="index.php?page=produits" class="back-link" style="display: inline-block; margin-bottom: 1rem; color: #e94560; text-decoration: none;">← Retour aux produits</a>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; background: white; border-radius: 16px; padding: 2rem;">
        <div class="product-image" style="background: #f5f5f5; border-radius: 12px; display: flex; align-items: center; justify-content: center; min-height: 300px;">
            <?php if (!empty($p['image'])) : ?>
                <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom_produit']) ?>" style="width: 100%; border-radius: 12px;">
            <?php else : ?>
                <span style="font-size: 5rem;">🛍️</span>
            <?php endif; ?>
        </div>
        
        <div class="product-info">
            <div class="category" style="font-size: 0.8rem; color: #e94560; text-transform: uppercase; margin-bottom: 0.5rem;"><?= htmlspecialchars($p['nom_categorie']) ?></div>
            <h1 style="font-size: 1.8rem; margin-bottom: 1rem;"><?= htmlspecialchars($p['nom_produit']) ?></h1>
            <div class="price" style="font-size: 2rem; font-weight: bold; color: #e94560; margin-bottom: 1rem;"><?= $p['prix'] ?> <small style="font-size: 0.9rem;">MAD</small></div>
            <div class="stock" style="margin-bottom: 1rem; color: #27ae60;">✅ En stock — <?= $p['stock'] ?> disponibles</div>
            
            <?php if (!empty($p['description'])) : ?>
                <div class="description" style="margin-bottom: 1.5rem; color: #666; line-height: 1.6;"><?= nl2br(htmlspecialchars($p['description'])) ?></div>
            <?php endif; ?>
            
            <div class="details" style="display: flex; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                <?php if (!empty($p['couleur'])) : ?>
                    <span class="badge" style="background: #f0f4f8; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">🎨 <?= htmlspecialchars($p['couleur']) ?></span>
                <?php endif; ?>
                <?php if (!empty($p['taille'])) : ?>
                    <span class="badge" style="background: #f0f4f8; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">📐 Taille <?= htmlspecialchars($p['taille']) ?></span>
                <?php endif; ?>
                <?php if (!empty($p['nouvelle_collection'])) : ?>
                    <span class="badge" style="background: #fef3c7; color: #92400e; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">✨ Nouvelle collection</span>
                <?php endif; ?>
            </div>
            
            <?php if ($p['stock'] > 0) : ?>
                <div style="display: flex; gap: 1rem;">
                    <form method="POST" action="index.php?page=panier" style="flex: 1;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id_produit" value="<?= $p['id_produit'] ?>">
                        <input type="hidden" name="quantite" value="1">
                        <button type="submit" style="width: 100%; background: #1a1a1a; color: white; padding: 0.8rem; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem;">
                            🛍️ Ajouter au panier
                        </button>
                    </form>
                    <a href="index.php?page=commande&id=<?= $p['id_produit'] ?>" class="btn" style="background: #e94560; color: white; padding: 0.8rem 1.5rem; border-radius: 8px; text-decoration: none; text-align: center;">
                        Acheter maintenant
                    </a>
                </div>
            <?php else : ?>
                <button disabled style="width: 100%; padding: 0.8rem; background: #ccc; border: none; border-radius: 8px; color: #666;">Rupture de stock</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>