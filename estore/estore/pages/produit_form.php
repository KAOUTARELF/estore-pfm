<?php
// pages/produit_form.php — Formulaire ajout/modification produit
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../produits.php';

$categories = getAllCategories($pdo);
$isEdit = isset($produit);
$title = $isEdit ? 'Modifier le produit' : 'Ajouter un produit';
?>

<div class="form-container" style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin-bottom: 1.5rem;"><?= $title ?></h1>
    
    <form method="POST" action="traitement_formulaire.php" enctype="multipart/form-data">
        <input type="hidden" name="form" value="<?= $isEdit ? 'edit_produit' : 'add_produit' ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id_produit" value="<?= $produit['id_produit'] ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Nom du produit *</label>
            <input type="text" name="nom_produit" class="form-control" required value="<?= htmlspecialchars($produit['nom_produit'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Prix (MAD) *</label>
            <input type="number" step="0.01" name="prix" class="form-control" required value="<?= $produit['prix'] ?? '' ?>">
        </div>
        
        <div class="form-group">
            <label>Stock *</label>
            <input type="number" name="stock" class="form-control" required value="<?= $produit['stock'] ?? 0 ?>">
        </div>
        
        <div class="form-group">
            <label>Catégorie *</label>
            <select name="id_categorie" class="form-control" required>
                <option value="">Sélectionner une catégorie</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id_categorie'] ?>" <?= (($produit['id_categorie'] ?? '') == $cat['id_categorie']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom_categorie']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Couleur</label>
            <input type="text" name="couleur" class="form-control" value="<?= htmlspecialchars($produit['couleur'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label>Taille</label>
            <input type="text" name="taille" class="form-control" value="<?= htmlspecialchars($produit['taille'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="nouvelle_collection" value="1" <?= (isset($produit['nouvelle_collection']) && $produit['nouvelle_collection']) ? 'checked' : '' ?>>
                Nouvelle collection
            </label>
        </div>
        
        <div class="form-group">
            <label>Image du produit</label>
            <?php if ($isEdit && !empty($produit['image'])): ?>
                <div style="margin-bottom: 0.5rem;">
                    <img src="uploads/<?= htmlspecialchars($produit['image']) ?>" style="max-width: 100px;">
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small style="color: #666;">Formats acceptés: JPG, PNG, GIF, WEBP (max 5Mo)</small>
        </div>
        
        <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Mettre à jour' : 'Ajouter le produit' ?></button>
        <a href="index.php?page=produits" class="btn btn-outline">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>