<?php
// pages/commande_historique.php - Pour les clients (seulement leurs commandes)
require_once __DIR__ . '/../includes/header.php';
?>

<h2 style="margin-bottom: 1.5rem;">📦 Mes commandes</h2>

<?php if (empty($commandes)): ?>
    <p>Vous n'avez pas encore passé de commande.</p>
    <a href="index.php?page=produits" class="btn btn-primary">Découvrir nos parfums</a>
<?php else: ?>
    <?php foreach ($commandes as $cmd): ?>
    <div style="background: white; border-radius: 12px; padding: 1rem; margin-bottom: 1rem; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div>
                <strong>Commande #<?= $cmd['id_commande'] ?></strong><br>
                <small>Date: <?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></small><br>
                <small>Total: <?= number_format($cmd['total'], 0, ',', ' ') ?> MAD</small>
            </div>
            <div>
                <span class="status-badge status-<?= $cmd['statut'] ?>">
                    <?= strtoupper(str_replace('_', ' ', $cmd['statut'])) ?>
                </span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>