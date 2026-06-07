<?php
// pages/admin.php - Tableau de bord Admin
require_once __DIR__ . '/../includes/header.php';

// Statistiques
$stmt = $pdo->query("SELECT COUNT(*) FROM produits");
$nb_produits = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'");
$nb_clients = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM commandes");
$nb_commandes = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(total) FROM commandes WHERE statut != 'annulee'");
$ca_total = $stmt->fetchColumn() ?? 0;

// Récupérer toutes les commandes avec infos client
$stmt = $pdo->query("
    SELECT c.*, u.nom, u.prenom, u.email 
    FROM commandes c
    JOIN users u ON c.id_user = u.id_user
    ORDER BY c.date_commande DESC
");
$commandes = $stmt->fetchAll();
?>

<style>
    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #e94560;
    }
    .stat-label {
        color: #666;
        margin-top: 0.5rem;
    }
    .admin-table {
        width: 100%;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .admin-table th {
        background: #1a1a2e;
        color: white;
        padding: 12px;
        text-align: left;
    }
    .admin-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
    }
    .status-en_attente { background: #fff3cd; color: #856404; }
    .status-confirmee { background: #cce5ff; color: #004085; }
    .status-expediee { background: #d4edda; color: #155724; }
    .status-livree { background: #d1fae5; color: #065f46; }
    .status-annulee { background: #f8d7da; color: #721c24; }
    .btn-sm {
        padding: 4px 10px;
        font-size: 0.7rem;
        border-radius: 5px;
        border: none;
        cursor: pointer;
    }
    select.btn-sm {
        background: #f0f0f0;
        border: 1px solid #ddd;
    }
</style>

<div class="admin-container">
    <h1 style="margin-bottom: 1.5rem;">⚙️ Tableau de bord Admin</h1>
    
    <!-- Statistiques -->
    <div class="admin-stats">
        <div class="stat-card">
            <div class="stat-number"><?= $nb_produits ?></div>
            <div class="stat-label">📦 Produits</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $nb_clients ?></div>
            <div class="stat-label">👥 Clients</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $nb_commandes ?></div>
            <div class="stat-label">📋 Commandes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($ca_total, 0, ',', ' ') ?> MAD</div>
            <div class="stat-label">💰 Chiffre d'affaires</div>
        </div>
    </div>
    
    <!-- Actions rapides -->
    <div style="margin-bottom: 2rem;">
        <a href="index.php?page=produits&action=add" style="background: #28a745; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; margin-right: 1rem;">
            ➕ Ajouter un produit
        </a>
        <a href="index.php?page=produits&admin=1" style="background: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">📦 Gérer les produits</a>
    </div>
    
    <!-- Liste de toutes les commandes -->
    <h2 style="margin: 1.5rem 0 1rem;">📋 Toutes les commandes clients</h2>
    
    <?php if (empty($commandes)): ?>
        <p>Aucune commande pour le moment.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Adresse</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $cmd): ?>
                <tr>
                    <td>#<?= $cmd['id_commande'] ?></td>
                    <td><?= htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']) ?></td>
                    <td><?= htmlspecialchars($cmd['email']) ?></td>
                    <td><?= number_format($cmd['total'], 0, ',', ' ') ?> MAD</td>
                    <td><?= htmlspecialchars(substr($cmd['adresse_livraison'], 0, 30)) ?>...</td>
                    <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                    <td>
                        <span class="status-badge status-<?= $cmd['statut'] ?>">
                            <?= strtoupper(str_replace('_', ' ', $cmd['statut'])) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="traitement_formulaire.php" style="display: flex; gap: 5px;">
                            <input type="hidden" name="form" value="update_statut_commande">
                            <input type="hidden" name="id_commande" value="<?= $cmd['id_commande'] ?>">
                            <select name="statut" class="btn-sm" onchange="this.form.submit()">
                                <option value="en_attente" <?= $cmd['statut'] == 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="confirmee" <?= $cmd['statut'] == 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                                <option value="expediee" <?= $cmd['statut'] == 'expediee' ? 'selected' : '' ?>>Expédiée</option>
                                <option value="livree" <?= $cmd['statut'] == 'livree' ? 'selected' : '' ?>>Livrée</option>
                                <option value="annulee" <?= $cmd['statut'] == 'annulee' ? 'selected' : '' ?>>Annulée</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>