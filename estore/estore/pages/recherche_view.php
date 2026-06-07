<?php
// pages/recherche_view.php — Vue de recherche
require_once __DIR__ . '/../includes/header.php';
?>

<div class="search-container">
    <h1 style="margin-bottom: 1.5rem;">🔍 Recherche de produits</h1>
    
    <!-- Formulaire de recherche simple -->
    <div class="search-bar" style="margin-bottom: 2rem;">
        <form method="GET" action="index.php" style="display: flex; gap: 0.5rem; width: 100%;">
            <input type="hidden" name="page" value="recherche">
            <input type="text" name="q" placeholder="Rechercher un produit..." value="<?= htmlspecialchars($motCle ?? '') ?>" class="form-control" style="flex: 1;">
            <button type="submit" class="btn btn-dark">Rechercher</button>
            <button type="submit" name="avancee" value="1" class="btn btn-outline">Recherche avancée</button>
        </form>
    </div>
    
    <!-- Formulaire de recherche avancée -->
    <?php if ($rechAvance || !empty($motCle)): ?>
    <div class="filters-sidebar" style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem;">
        <div class="filter-panel">
            <h3>Filtres avancés</h3>
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="recherche">
                <input type="hidden" name="avancee" value="1">
                
                <?php if (!empty($motCle)): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($motCle) ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="id_categorie" class="form-control">
                        <option value="">Toutes</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id_categorie'] ?>" <?= (($_GET['id_categorie'] ?? '') == $cat['id_categorie']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom_categorie']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Prix minimum</label>
                    <input type="number" name="prix_min" class="form-control" value="<?= htmlspecialchars($_GET['prix_min'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Prix maximum</label>
                    <input type="number" name="prix_max" class="form-control" value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>">
                </div>
                
                <?php if (!empty($couleurs)): ?>
                <div class="form-group">
                    <label>Couleur</label>
                    <select name="couleur" class="form-control">
                        <option value="">Toutes</option>
                        <?php foreach ($couleurs as $coul): ?>
                            <option value="<?= htmlspecialchars($coul) ?>" <?= (($_GET['couleur'] ?? '') == $coul) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($coul) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($tailles)): ?>
                <div class="form-group">
                    <label>Taille</label>
                    <select name="taille" class="form-control">
                        <option value="">Toutes</option>
                        <?php foreach ($tailles as $tail): ?>
                            <option value="<?= htmlspecialchars($tail) ?>" <?= (($_GET['taille'] ?? '') == $tail) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tail) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="nouvelle_collection" value="1" <?= isset($_GET['nouvelle_collection']) ? 'checked' : '' ?>>
                        Nouvelle collection
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="en_stock" value="1" <?= isset($_GET['en_stock']) ? 'checked' : '' ?>>
                        En stock uniquement
                    </label>
                </div>
                
                <div class="form-group">
                    <label>Trier par</label>
                    <select name="tri" class="form-control">
                        <option value="recent" <?= (($_GET['tri'] ?? '') == 'recent') ? 'selected' : '' ?>>Plus récent</option>
                        <option value="prix_asc" <?= (($_GET['tri'] ?? '') == 'prix_asc') ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="prix_desc" <?= (($_GET['tri'] ?? '') == 'prix_desc') ? 'selected' : '' ?>>Prix décroissant</option>
                        <option value="nom" <?= (($_GET['tri'] ?? '') == 'nom') ? 'selected' : '' ?>>Nom A-Z</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-dark" style="width: 100%;">Appliquer les filtres</button>
            </form>
        </div>
        
        <div>
            <h3>Résultats (<?= count($resultats) ?> produits)</h3>
            
            <?php if (empty($resultats)): ?>
                <p>Aucun produit ne correspond à votre recherche.</p>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($resultats as $p): ?>
                        <div class="product-card">
                            <div class="card-img" style="height: 200px; background: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                                <?php if (!empty($p['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom_produit']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <span style="font-size: 3rem;">🛍️</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="card-cat" style="font-size: 0.8rem; color: #e94560;"><?= htmlspecialchars($p['nom_categorie'] ?? 'Produit') ?></div>
                                <div class="card-nom" style="font-weight: bold; margin: 0.5rem 0;"><?= htmlspecialchars($p['nom_produit']) ?></div>
                                <div class="card-prix" style="font-size: 1.2rem; font-weight: bold;"><?= $p['prix'] ?> MAD</div>
                                <a href="index.php?page=produit&id=<?= $p['id_produit'] ?>" class="btn" style="display: inline-block; margin-top: 0.5rem; background: #1a1a1a; color: white; padding: 0.4rem 0.8rem; border-radius: 4px; text-decoration: none;">Voir le produit</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>