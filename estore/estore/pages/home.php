<?php
// pages/home.php
require_once __DIR__ . '/../includes/header.php';

$stmt = $pdo->query("SELECT p.*, c.nom_categorie FROM produits p JOIN categories c ON p.id_categorie = c.id_categorie WHERE p.stock > 0 ORDER BY p.created_at DESC LIMIT 8");
$produits_vedette = $stmt->fetchAll();

$stmt2 = $pdo->query("SELECT * FROM categories ORDER BY nom_categorie");
$categories = $stmt2->fetchAll();
?>

<!-- Hero -->
<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 3rem; text-align: center; color: white; margin-bottom: 2rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Bienvenue chez E-STORE Parfums</h1>
    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">Découvrez notre collection exclusive de parfums de luxe</p>
    <a href="index.php?page=produits" style="background: white; color: #764ba2; padding: 0.7rem 1.5rem; border-radius: 30px; text-decoration: none;">Découvrir nos parfums</a>
</div>

<!-- Categories -->
<h2 style="text-align: center; margin-bottom: 1rem;">Nos catégories</h2>
<p style="text-align: center; color: #666; margin-bottom: 1.5rem;">Trouvez le parfum qui vous correspond</p>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?page=filtres&id_categorie=<?= $cat['id_categorie'] ?>" style="background: white; padding: 1rem; border-radius: 12px; text-align: center; text-decoration: none; color: #333; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <?= htmlspecialchars($cat['nom_categorie']) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Produits vedette -->
<h2 style="text-align: center; margin-bottom: 1rem;">⭐ Nos parfums en vedette</h2>
<p style="text-align: center; color: #666; margin-bottom: 1.5rem;">Les fragrances les plus populaires</p>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
    <?php foreach ($produits_vedette as $p): ?>
    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="height: 180px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
            <?php if (!empty($p['image'])): ?>
                <img src="uploads/<?= $p['image'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
                🧴
            <?php endif; ?>
        </div>
        <div style="padding: 1rem;">
            <div style="font-size: 0.7rem; color: #e94560;"><?= $p['nom_categorie'] ?></div>
            <div style="font-weight: bold;"><?= $p['nom_produit'] ?></div>
            <div style="font-size: 1.1rem; font-weight: bold; color: #e94560;"><?= $p['prix'] ?> MAD</div>
            <a href="index.php?page=produit&id=<?= $p['id_produit'] ?>" style="display: inline-block; margin-top: 0.5rem; background: #1a1a2e; color: white; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 0.8rem;">Voir</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>