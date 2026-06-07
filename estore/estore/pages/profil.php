<?php
// pages/profil.php — Page de profil utilisateur
// Ne pas mettre require_once ici car header.php les inclut déjà
require_once __DIR__ . '/../includes/header.php';

$client_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = :id");
$stmt->execute([':id' => $client_id]);
$client = $stmt->fetch();

$stmt = $pdo->prepare("
    SELECT c.*, GROUP_CONCAT(CONCAT(p.nom_produit, ' (x', ci.quantite, ')') SEPARATOR ', ') as produits
    FROM commandes c
    LEFT JOIN commande_items ci ON c.id_commande = ci.id_commande
    LEFT JOIN produits p ON ci.id_produit = p.id_produit
    WHERE c.id_user = :id
    GROUP BY c.id_commande
    ORDER BY c.date_commande DESC
");
$stmt->execute([':id' => $client_id]);
$commandes = $stmt->fetchAll();

$nb_commandes = count($commandes);
$total_depense = 0;
foreach ($commandes as $cmd) {
    $total_depense += $cmd['total'];
}
?>

<div class="profil-container" style="max-width: 1000px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>👤 Mon Profil</h1>
        <a href="index.php?page=home" class="btn btn-outline">← Retour accueil</a>
    </div>
    
    <!-- Statistiques -->
    <div class="stats" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 2rem;">
        <div class="stat" style="background: white; border-radius: 12px; padding: 1.5rem; text-align: center;">
            <div class="stat-num" style="font-size: 2rem; font-weight: bold; color: #e94560;"><?= $nb_commandes ?></div>
            <div class="stat-lib" style="color: #666;">Commandes</div>
        </div>
        <div class="stat" style="background: white; border-radius: 12px; padding: 1.5rem; text-align: center;">
            <div class="stat-num" style="font-size: 2rem; font-weight: bold; color: #e94560;"><?= $total_depense ?> MAD</div>
            <div class="stat-lib" style="color: #666;">Total dépensé</div>
        </div>
    </div>
    
    <!-- Informations du profil -->
    <div class="carte" style="background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
        <h2 style="margin-bottom: 1rem;">📋 Mes informations</h2>
        <form method="POST" action="traitement_formulaire.php">
            <input type="hidden" name="form" value="update_profil">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($client['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($client['prenom'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($client['email'] ?? '') ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($client['telephone'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label>Adresse</label>
                <textarea name="adresse" class="form-control" rows="3"><?= htmlspecialchars($client['adresse'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" name="nouveau_mdp" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-dark">Mettre à jour le profil</button>
        </form>
    </div>
    
    <!-- Historique des commandes -->
    <div class="carte" style="background: white; border-radius: 12px; padding: 1.5rem;">
        <h2 style="margin-bottom: 1rem;">🛒 Historique des commandes</h2>
        
        <?php if ($nb_commandes === 0): ?>
            <p class="vide" style="text-align: center; color: #999;">Vous n'avez pas encore passé de commande.</p>
            <div style="text-align: center;">
                <a href="index.php?page=produits" class="btn btn-primary">Découvrir nos produits</a>
            </div>
        <?php else: ?>
            <div class="commandes-list">
                <?php foreach ($commandes as $cmd): ?>
                    <div class="order-card" style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                            <div>
                                <strong>Commande #<?= $cmd['id_commande'] ?></strong><br>
                                <small>Date: <?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></small><br>
                                <small>Total: <?= $cmd['total'] ?> MAD</small>
                                <?php if (!empty($cmd['produits'])): ?>
                                    <br><small>Produits: <?= htmlspecialchars($cmd['produits']) ?></small>
                                <?php endif; ?>
                            </div>
                            <div>
                                <span class="status-badge status-<?= $cmd['statut'] ?>" style="padding: 0.3rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; 
                                    <?= $cmd['statut'] == 'livree' ? 'background: #d1fae5; color: #065f46;' : '' ?>
                                    <?= $cmd['statut'] == 'en_attente' ? 'background: #fef3c7; color: #92400e;' : '' ?>
                                    <?= $cmd['statut'] == 'confirmee' ? 'background: #dbeafe; color: #1e40af;' : '' ?>
                                    <?= $cmd['statut'] == 'expediee' ? 'background: #ede9fe; color: #5b21b6;' : '' ?>
                                    <?= $cmd['statut'] == 'annulee' ? 'background: #fee2e2; color: #991b1b;' : '' ?>
                                ">
                                    <?= strtoupper(str_replace('_', ' ', $cmd['statut'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>