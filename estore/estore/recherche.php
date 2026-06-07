<?php
// recherche.php — Recherche simple et avancée des produits

require_once __DIR__ . '/db.php';

/**
 * Recherche simple par mot-clé (nom + description).
 */
function rechercheSimple(PDO $pdo, string $motCle): array {
    $like = '%' . $motCle . '%';
    $stmt = $pdo->prepare("
        SELECT p.*, c.nom_categorie
        FROM produits p
        JOIN categories c ON p.id_categorie = c.id_categorie
        WHERE p.nom_produit LIKE :mc OR p.description LIKE :mc2
        ORDER BY p.nom_produit ASC
    ");
    $stmt->execute([':mc' => $like, ':mc2' => $like]);
    return $stmt->fetchAll();
}

/**
 * Recherche avancée avec filtres multiples.
 * Tous les paramètres sont optionnels sauf la connexion PDO.
 */
function rechercheAvancee(PDO $pdo, array $filtres): array {
    $sql    = "
        SELECT p.*, c.nom_categorie
        FROM produits p
        JOIN categories c ON p.id_categorie = c.id_categorie
        WHERE 1=1
    ";
    $params = [];

    // Mot-clé
    if (!empty($filtres['q'])) {
        $sql .= " AND (p.nom_produit LIKE :q OR p.description LIKE :q2)";
        $like = '%' . $filtres['q'] . '%';
        $params[':q']  = $like;
        $params[':q2'] = $like;
    }

    // Catégorie
    if (!empty($filtres['id_categorie'])) {
        $sql .= " AND p.id_categorie = :cat";
        $params[':cat'] = (int)$filtres['id_categorie'];
    }

    // Prix minimum
    if (isset($filtres['prix_min']) && $filtres['prix_min'] !== '') {
        $sql .= " AND p.prix >= :pmin";
        $params[':pmin'] = (float)$filtres['prix_min'];
    }

    // Prix maximum
    if (isset($filtres['prix_max']) && $filtres['prix_max'] !== '') {
        $sql .= " AND p.prix <= :pmax";
        $params[':pmax'] = (float)$filtres['prix_max'];
    }

    // Couleur
    if (!empty($filtres['couleur'])) {
        $sql .= " AND p.couleur = :couleur";
        $params[':couleur'] = $filtres['couleur'];
    }

    // Taille
    if (!empty($filtres['taille'])) {
        $sql .= " AND p.taille = :taille";
        $params[':taille'] = $filtres['taille'];
    }

    // Nouvelle collection
    if (isset($filtres['nouvelle_collection']) && $filtres['nouvelle_collection'] !== '') {
        $sql .= " AND p.nouvelle_collection = :nc";
        $params[':nc'] = (int)$filtres['nouvelle_collection'];
    }

    // Stock disponible uniquement
    if (!empty($filtres['en_stock'])) {
        $sql .= " AND p.stock > 0";
    }

    // Tri
    $tris = ['prix_asc' => 'p.prix ASC', 'prix_desc' => 'p.prix DESC', 'nom' => 'p.nom_produit ASC', 'recent' => 'p.created_at DESC'];
    $tri  = $tris[$filtres['tri'] ?? ''] ?? 'p.created_at DESC';
    $sql .= " ORDER BY $tri";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/* ================================================================
   TRAITEMENT DE LA REQUÊTE
   ================================================================ */
$resultats  = [];
$motCle     = trim($_GET['q'] ?? '');
$rechAvance = isset($_GET['avancee']);

if ($motCle || $rechAvance) {
    if ($rechAvance) {
        $filtres = [
            'q'                  => $motCle,
            'id_categorie'       => $_GET['id_categorie'] ?? '',
            'prix_min'           => $_GET['prix_min'] ?? '',
            'prix_max'           => $_GET['prix_max'] ?? '',
            'couleur'            => $_GET['couleur'] ?? '',
            'taille'             => $_GET['taille'] ?? '',
            'nouvelle_collection'=> $_GET['nouvelle_collection'] ?? '',
            'en_stock'           => $_GET['en_stock'] ?? '',
            'tri'                => $_GET['tri'] ?? '',
        ];
        $resultats = rechercheAvancee($pdo, $filtres);
    } else {
        $resultats = rechercheSimple($pdo, $motCle);
    }
}

// Données pour les filtres du formulaire
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom_categorie")->fetchAll();
$couleurs   = $pdo->query("SELECT DISTINCT couleur FROM produits WHERE couleur IS NOT NULL ORDER BY couleur")->fetchAll(PDO::FETCH_COLUMN);
$tailles    = $pdo->query("SELECT DISTINCT taille FROM produits WHERE taille IS NOT NULL ORDER BY taille")->fetchAll(PDO::FETCH_COLUMN);

require 'pages/recherche_view.php';
