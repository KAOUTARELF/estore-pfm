<?php
// pages/produits_list.php
require_once __DIR__ . '/../includes/header.php';

// Vérifier si on est en mode admin
$is_admin_mode = isset($_GET['admin']) && $_GET['admin'] == 1 && isAdmin();

// Récupérer tous les produits
$stmt = $pdo->query("
    SELECT p.*, c.nom_categorie 
    FROM produits p 
    JOIN categories c ON p.id_categorie = c.id_categorie 
    ORDER BY p.created_at DESC
");
$produits = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2>🛍️ Nos Parfums</h2>
    <?php if ($is_admin_mode): ?>
        <a href="index.php?page=produits&action=add" style="background: #28a745; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none;">➕ Ajouter un produit</a>
    <?php endif; ?>
</div>

<?php if ($is_admin_mode): ?>
    <div style="background: #e3f2fd; padding: 10px; border-radius: 8px; margin-bottom: 1rem;">
        🔧 Mode administration - Vous pouvez modifier ou supprimer les produits
    </div>
<?php endif; ?>

<?php if (empty($produits)): ?>
    <p>Aucun produit trouvé.</p>
<?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
        <?php foreach ($produits as $p): ?>
            <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="height: 200px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                    <?php if (!empty($p['image'])): ?>
                        <img src="uploads/<?= $p['image'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        🧴
                    <?php endif; ?>
                </div>
                <div style="padding: 1rem;">
                    <div style="font-size: 0.7rem; color: #e94560;"><?= $p['nom_categorie'] ?></div>
                    <div style="font-size: 1rem; font-weight: bold; margin: 0.5rem 0;"><?= $p['nom_produit'] ?></div>
                    <div style="font-size: 1.2rem; font-weight: bold; color: #e94560;"><?= number_format($p['prix'], 0, ',', ' ') ?> MAD</div>
                    <div style="font-size: 0.7rem; color: #27ae60;">Stock: <?= $p['stock'] ?></div>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.8rem;">
                        <a href="index.php?page=produit&id=<?= $p['id_produit'] ?>" style="flex: 1; background: #1a1a2e; color: white; padding: 5px; border-radius: 8px; text-decoration: none; text-align: center; font-size: 0.8rem;">Voir</a>
                        
                        <?php if ($p['stock'] > 0): ?>
                            <form method="POST" action="index.php?page=panier" style="flex: 1;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id_produit" value="<?= $p['id_produit'] ?>">
                                <input type="hidden" name="quantite" value="1">
                                <button type="submit" style="width: 100%; background: #28a745; color: white; padding: 5px; border: none; border-radius: 8px; cursor: pointer; font-size: 0.8rem;">Ajouter</button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($is_admin_mode): ?>
                            <a href="index.php?page=produits&action=edit&id=<?= $p['id_produit'] ?>" style="background: #ffc107; color: #333; padding: 5px 10px; border-radius: 8px; text-decoration: none; font-size: 0.8rem;">✏️</a>
                            <a href="index.php?page=produits&action=delete&id=<?= $p['id_produit'] ?>" style="background: #dc3545; color: white; padding: 5px 10px; border-radius: 8px; text-decoration: none; font-size: 0.8rem;" onclick="return confirm('Supprimer ce produit ?')">🗑️</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>