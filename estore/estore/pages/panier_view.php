<?php
// pages/panier_view.php
?>
<div class="cart-container">
    <h2 style="margin-bottom: 1.5rem;">🛒 Mon Panier</h2>
    
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash flash-<?= $_SESSION['flash']['type'] ?>">
            <?= $_SESSION['flash']['message'] ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <?php if (empty($items)) : ?>
        <div style="text-align: center; padding: 3rem;">
            <p>Votre panier est vide.</p>
            <a href="index.php?page=produits" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Voir les parfums</a>
        </div>
    <?php else : ?>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 12px; text-align: left; background: #f8f9fa; border-bottom: 2px solid #dee2e6;">Produit</th>
                    <th style="padding: 12px; text-align: left; background: #f8f9fa; border-bottom: 2px solid #dee2e6;">Prix</th>
                    <th style="padding: 12px; text-align: left; background: #f8f9fa; border-bottom: 2px solid #dee2e6;">Quantité</th>
                    <th style="padding: 12px; text-align: left; background: #f8f9fa; border-bottom: 2px solid #dee2e6;">Total</th>
                    <th style="padding: 12px; text-align: left; background: #f8f9fa; border-bottom: 2px solid #dee2e6;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 12px;">
                        <strong><?= htmlspecialchars($item['nom_produit'] ?? $item['id_produit']) ?></strong>
                    </td>
                    <td style="padding: 12px;">
                        <?= number_format($item['prix_unitaire'], 0, ',', ' ') ?> MAD
                    </td>
                    <td style="padding: 12px;">
                        <?= $item['quantite'] ?>
                    </td>
                    <td style="padding: 12px;">
                        <?= number_format($item['prix_unitaire'] * $item['quantite'], 0, ',', ' ') ?> MAD
                    </td>
                    <td style="padding: 12px;">
                        <form method="POST" action="index.php?page=panier" style="margin:0;">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="id_produit" value="<?= $item['id_produit'] ?>">
                            <?php if (isset($item['id_item'])): ?>
                                <input type="hidden" name="id_item" value="<?= $item['id_item'] ?>">
                            <?php endif; ?>
                            <button type="submit" style="background: #dc3545; color: white; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer;">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="text-align: right; padding: 15px; font-size: 1.2rem; font-weight: bold; border-top: 2px solid #dee2e6; margin-top: 10px;">
            Total : <?= number_format($total, 0, ',', ' ') ?> MAD
        </div>
        
        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem;">
            <a href="index.php?page=produits" style="background: #6c757d; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none;">Continuer</a>
            <a href="index.php?page=commande" style="background: #28a745; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none;">Passer commande →</a>
        </div>
    <?php endif; ?>
</div>