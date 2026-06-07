<?php
// pages/filtres_view.php
require_once __DIR__ . '/../includes/header.php';
?>

<div class="filters-container">
    <h1 style="margin-bottom: 1.5rem;">🔍 Catalogue des parfums</h1>
    
    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem;">
        
        <!-- Panneau des filtres -->
        <div style="background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); height: fit-content;">
            <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #e94560; padding-bottom: 0.5rem;">🔎 Filtrer</h3>
            
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="filtres">
                
                <!-- Catégorie -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.3rem;">Catégorie</label>
                    <select name="id_categorie" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id_categorie'] ?>" <?= (($criteres['id_categorie'] ?? '') == $cat['id_categorie']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom_categorie']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Prix min -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.3rem;">Prix minimum</label>
                    <input type="number" name="prix_min" class="form-control" value="<?= htmlspecialchars($criteres['prix_min'] ?? '') ?>" placeholder="0" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                
                <!-- Prix max -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.3rem;">Prix maximum</label>
                    <input type="number" name="prix_max" class="form-control" value="<?= htmlspecialchars($criteres['prix_max'] ?? '') ?>" placeholder="10000" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                
                <!-- Couleur -->
                <?php if (!empty($couleurs)): ?>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.3rem;">Couleur</label>
                    <select name="couleur" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Toutes</option>
                        <?php foreach ($couleurs as $coul): ?>
                            <option value="<?= htmlspecialchars($coul) ?>" <?= (($criteres['couleur'] ?? '') == $coul) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($coul) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <!-- Taille -->
                <?php if (!empty($tailles)): ?>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.3rem;">Taille</label>
                    <select name="taille" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="">Toutes</option>
                        <?php foreach ($tailles as $tail): ?>
                            <option value="<?= htmlspecialchars($tail) ?>" <?= (($criteres['taille'] ?? '') == $tail) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tail) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <!-- Nouvelle collection -->
                <div style="margin-bottom: 0.8rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="nouvelle_collection" value="1" <?= isset($criteres['nouvelle_collection']) && $criteres['nouvelle_collection'] == '1' ? 'checked' : '' ?>>
                        ✨ Nouvelle collection
                    </label>
                </div>
                
                <!-- En stock -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="en_stock" value="1" <?= isset($criteres['en_stock']) && $criteres['en_stock'] == '1' ? 'checked' : '' ?>>
                        📦 En stock uniquement
                    </label>
                </div>
                
                <!-- Tri -->
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.3rem;">Trier par</label>
                    <select name="tri" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                        <option value="recent" <?= ($criteres['tri'] ?? '') == 'recent' ? 'selected' : '' ?>>Plus récent</option>
                        <option value="prix_asc" <?= ($criteres['tri'] ?? '') == 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="prix_desc" <?= ($criteres['tri'] ?? '') == 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                        <option value="nom_asc" <?= ($criteres['tri'] ?? '') == 'nom_asc' ? 'selected' : '' ?>>Nom A-Z</option>
                        <option value="nom_desc" <?= ($criteres['tri'] ?? '') == 'nom_desc' ? 'selected' : '' ?>>Nom Z-A</option>
                    </select>
                </div>
                
                <button type="submit" style="background: #e94560; color: white; padding: 0.6rem; border: none; border-radius: 8px; width: 100%; cursor: pointer; font-weight: bold;">Appliquer</button>
                
                <a href="index.php?page=filtres" style="display: block; text-align: center; margin-top: 0.5rem; color: #666; text-decoration: none;">Réinitialiser</a>
            </form>
        </div>
        
        <!-- Liste des produits -->
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3>✨ Produits trouvés : <strong><?= count($produits) ?></strong></h3>
            </div>
            
            <?php if (empty($produits)): ?>
                <div style="background: white; border-radius: 16px; padding: 3rem; text-align: center;">
                    <p>Aucun produit ne correspond à vos critères.</p>
                    <a href="index.php?page=filtres" style="color: #e94560;">Réinitialiser les filtres</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($produits as $p): ?>
                        <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s;">
                            <div style="height: 200px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                                <?php if (!empty($p['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    🧴
                                <?php endif; ?>
                            </div>
                            <div style="padding: 1rem;">
                                <div style="font-size: 0.7rem; color: #e94560; text-transform: uppercase;"><?= htmlspecialchars($p['nom_categorie'] ?? 'Parfum') ?></div>
                                <div style="font-size: 1rem; font-weight: bold; margin: 0.5rem 0;"><?= htmlspecialchars($p['nom_produit']) ?></div>
                                <div style="font-size: 1.2rem; font-weight: bold; color: #e94560;"><?= number_format($p['prix'], 0, ',', ' ') ?> MAD</div>
                                <?php if (!empty($p['couleur'])): ?>
                                    <div style="font-size: 0.7rem; color: #666;">🎨 <?= htmlspecialchars($p['couleur']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($p['taille'])): ?>
                                    <div style="font-size: 0.7rem; color: #666;">📏 <?= htmlspecialchars($p['taille']) ?></div>
                                <?php endif; ?>
                                <a href="index.php?page=produit&id=<?= $p['id_produit'] ?>" style="display: inline-block; margin-top: 0.8rem; background: #1a1a2e; color: white; padding: 0.4rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.8rem; width: 100%; text-align: center;">
                                    Voir le parfum
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>