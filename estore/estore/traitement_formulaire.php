<?php
// traitement_formulaire.php — Traitement centralisé des formulaires POST

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

/**
 * Nettoie une chaîne de caractères reçue en POST.
 */
function clean(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige avec un message flash en session.
 */
function redirectWith(string $url, string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: ' . $url);
    exit;
}

// Récupération du formulaire cible
$form = $_POST['form'] ?? '';

/* ================================================================
   INSCRIPTION UTILISATEUR
   ================================================================ */
if ($form === 'register') {
    $nom    = clean($_POST['nom'] ?? '');
    $prenom = clean($_POST['prenom'] ?? '');
    $email  = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $mdp    = $_POST['mot_de_passe'] ?? '';
    $mdp2   = $_POST['mot_de_passe2'] ?? '';
    $tel    = clean($_POST['telephone'] ?? '');
    $adresse = clean($_POST['adresse'] ?? '');

    if (!$nom || !$prenom || !$email || !$mdp) {
        redirectWith('index.php?page=register', 'error', 'Tous les champs obligatoires doivent être remplis.');
    }
    if ($mdp !== $mdp2) {
        redirectWith('index.php?page=register', 'error', 'Les mots de passe ne correspondent pas.');
    }
    if (strlen($mdp) < 8) {
        redirectWith('index.php?page=register', 'error', 'Le mot de passe doit contenir au moins 8 caractères.');
    }

    // Vérifier unicité email
    $check = $pdo->prepare("SELECT id_user FROM users WHERE email = :email");
    $check->execute([':email' => $email]);
    if ($check->fetch()) {
        redirectWith('index.php?page=register', 'error', 'Cette adresse email est déjà utilisée.');
    }

    $hash = password_hash($mdp, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("
        INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, adresse, role, statut)
        VALUES (:nom, :prenom, :email, :mdp, :tel, :adresse, 'client', 'actif')
    ");
    $stmt->execute([
        ':nom'     => $nom,
        ':prenom'  => $prenom,
        ':email'   => $email,
        ':mdp'     => $hash,
        ':tel'     => $tel,
        ':adresse' => $adresse,
    ]);

    redirectWith('index.php?page=login', 'success', 'Compte créé avec succès. Connectez-vous.');
}

/* ================================================================
   CONNEXION UTILISATEUR
   ================================================================ */
if ($form === 'login') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (!$email || !$mdp) {
        redirectWith('index.php?page=login', 'error', 'Email et mot de passe requis.');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND statut = 'actif'");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($mdp, $user['mot_de_passe'])) {
        redirectWith('index.php?page=login', 'error', 'Email ou mot de passe incorrect.');
    }

    // Fonction loginUser (si pas définie)
    if (!function_exists('loginUser')) {
        function loginUser($user) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nom']     = $user['nom'];
            $_SESSION['prenom']  = $user['prenom'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];
        }
    }
    
    loginUser($user);

    // Fusionner le panier session dans la BD
    require_once __DIR__ . '/panier.php';
    if (function_exists('mergeSessionCartToDB')) {
        mergeSessionCartToDB($pdo, $user['id_user']);
    }

    redirectWith('index.php?page=home', 'success', 'Bienvenue ' . $user['prenom'] . ' !');
}

/* ================================================================
   DÉCONNEXION
   ================================================================ */
if ($form === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    redirectWith('index.php?page=home', 'success', 'Vous êtes déconnecté.');
}

/* ================================================================
   AJOUT PRODUIT (admin)
   ================================================================ */
if ($form === 'add_produit') {
    // Vérifier admin
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirectWith('index.php?page=home', 'error', 'Accès non autorisé.');
    }
    
    require_once __DIR__ . '/produits.php';

    $data = [
        'nom_produit'        => clean($_POST['nom_produit'] ?? ''),
        'description'        => clean($_POST['description'] ?? ''),
        'prix'               => (float)($_POST['prix'] ?? 0),
        'stock'              => (int)($_POST['stock'] ?? 0),
        'couleur'            => clean($_POST['couleur'] ?? ''),
        'taille'             => clean($_POST['taille'] ?? ''),
        'nouvelle_collection'=> isset($_POST['nouvelle_collection']) ? 1 : 0,
        'id_categorie'       => (int)($_POST['id_categorie'] ?? 0),
        'image'              => null,
    ];

    if (!$data['nom_produit'] || !$data['prix'] || !$data['id_categorie']) {
        redirectWith('index.php?page=produits&action=add', 'error', 'Nom, prix et catégorie sont obligatoires.');
    }

    // Upload image si fournie
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        require_once __DIR__ . '/upload.php';
        try {
            $data['image'] = uploadImage($_FILES['image']);
        } catch (RuntimeException $e) {
            redirectWith('index.php?page=produits&action=add', 'error', $e->getMessage());
        }
    }

    addProduit($pdo, $data);
    redirectWith('index.php?page=produits&admin=1', 'success', 'Produit ajouté avec succès.');
}

/* ================================================================
   MODIFICATION PRODUIT (admin)
   ================================================================ */
if ($form === 'edit_produit') {
    // Vérifier admin
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirectWith('index.php?page=home', 'error', 'Accès non autorisé.');
    }
    
    require_once __DIR__ . '/produits.php';

    $id = (int)($_POST['id_produit'] ?? 0);
    $ancien = getProduitById($pdo, $id);
    if (!$ancien) {
        redirectWith('index.php?page=produits&admin=1', 'error', 'Produit introuvable.');
    }

    $data = [
        'nom_produit'        => clean($_POST['nom_produit'] ?? ''),
        'description'        => clean($_POST['description'] ?? ''),
        'prix'               => (float)($_POST['prix'] ?? 0),
        'stock'              => (int)($_POST['stock'] ?? 0),
        'couleur'            => clean($_POST['couleur'] ?? ''),
        'taille'             => clean($_POST['taille'] ?? ''),
        'nouvelle_collection'=> isset($_POST['nouvelle_collection']) ? 1 : 0,
        'id_categorie'       => (int)($_POST['id_categorie'] ?? 0),
        'image'              => $ancien['image'],
    ];

    // Nouvelle image uploadée ?
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        require_once __DIR__ . '/upload.php';
        try {
            $data['image'] = uploadImage($_FILES['image']);
            // Supprimer l'ancienne image
            if ($ancien['image'] && file_exists(UPLOAD_DIR . $ancien['image'])) {
                unlink(UPLOAD_DIR . $ancien['image']);
            }
        } catch (RuntimeException $e) {
            redirectWith('index.php?page=produits&action=edit&id=' . $id, 'error', $e->getMessage());
        }
    }

    updateProduit($pdo, $id, $data);
    redirectWith('index.php?page=produits&admin=1', 'success', 'Produit modifié avec succès.');
}

/* ================================================================
   MODIFICATION PRODUIT SIMPLE (prix et stock seulement)
   ================================================================ */
if ($form === 'edit_produit_simple') {
    // Vérifier admin
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirectWith('index.php?page=home', 'error', 'Accès non autorisé.');
    }
    
    $id = (int)($_POST['id_produit'] ?? 0);
    $prix = (float)($_POST['prix'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $nom_produit = clean($_POST['nom_produit'] ?? '');
    $description = clean($_POST['description'] ?? '');
    
    $stmt = $pdo->prepare("
        UPDATE produits SET 
            prix = :prix, 
            stock = :stock,
            nom_produit = :nom,
            description = :desc
        WHERE id_produit = :id
    ");
    $stmt->execute([
        ':prix' => $prix,
        ':stock' => $stock,
        ':nom' => $nom_produit,
        ':desc' => $description,
        ':id' => $id
    ]);
    
    redirectWith('index.php?page=produits&admin=1', 'success', 'Produit modifié avec succès.');
}

/* ================================================================
   SUPPRESSION PRODUIT (admin)
   ================================================================ */
if ($form === 'delete_produit') {
    // Vérifier admin
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirectWith('index.php?page=home', 'error', 'Accès non autorisé.');
    }
    
    $id = (int)($_POST['id_produit'] ?? 0);
    
    // Supprimer les références dans panier_items
    $stmt = $pdo->prepare("DELETE FROM panier_items WHERE id_produit = :id");
    $stmt->execute([':id' => $id]);
    
    // Supprimer le produit
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id_produit = :id");
    $stmt->execute([':id' => $id]);
    
    redirectWith('index.php?page=produits&admin=1', 'success', 'Produit supprimé avec succès.');
}

/* ================================================================
   MISE À JOUR PROFIL UTILISATEUR
   ================================================================ */
if ($form === 'update_profil') {
    if (empty($_SESSION['user_id'])) {
        redirectWith('index.php?page=login', 'error', 'Veuillez vous connecter.');
    }

    $nom     = clean($_POST['nom'] ?? '');
    $prenom  = clean($_POST['prenom'] ?? '');
    $tel     = clean($_POST['telephone'] ?? '');
    $adresse = clean($_POST['adresse'] ?? '');
    $mdp     = $_POST['nouveau_mdp'] ?? '';

    if (!$nom || !$prenom) {
        redirectWith('index.php?page=profil', 'error', 'Nom et prénom sont obligatoires.');
    }

    $stmt = $pdo->prepare("
        UPDATE users SET nom = :nom, prenom = :prenom, telephone = :tel, adresse = :adresse
        WHERE id_user = :id
    ");
    $stmt->execute([
        ':nom'     => $nom,
        ':prenom'  => $prenom,
        ':tel'     => $tel,
        ':adresse' => $adresse,
        ':id'      => $_SESSION['user_id'],
    ]);

    // Changement de mot de passe optionnel
    if (!empty($mdp)) {
        if (strlen($mdp) < 8) {
            redirectWith('index.php?page=profil', 'error', 'Nouveau mot de passe trop court (min 8 caractères).');
        }
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        $pdo->prepare("UPDATE users SET mot_de_passe = :mdp WHERE id_user = :id")
            ->execute([':mdp' => $hash, ':id' => $_SESSION['user_id']]);
    }

    $_SESSION['nom']    = $nom;
    $_SESSION['prenom'] = $prenom;

    redirectWith('index.php?page=profil', 'success', 'Profil mis à jour avec succès.');
}

/* ================================================================
   MISE À JOUR STATUT COMMANDE (admin)
   ================================================================ */
if ($form === 'update_statut_commande') {
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirectWith('index.php?page=home', 'error', 'Accès non autorisé.');
    }
    
    $id     = (int)($_POST['id_commande'] ?? 0);
    $statut = clean($_POST['statut'] ?? '');

    $stmt = $pdo->prepare("UPDATE commandes SET statut = :statut WHERE id_commande = :id");
    if ($stmt->execute([':statut' => $statut, ':id' => $id])) {
        redirectWith('index.php?page=admin', 'success', 'Statut de la commande mis à jour.');
    } else {
        redirectWith('index.php?page=admin', 'error', 'Impossible de mettre à jour le statut.');
    }
}

// Formulaire non reconnu
redirectWith('index.php?page=home', 'error', 'Action inconnue.');
?>