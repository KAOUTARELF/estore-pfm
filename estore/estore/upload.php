<?php
// upload.php — Upload et validation des images produits

require_once __DIR__ . '/session.php';

define('UPLOAD_DIR',     __DIR__ . '/uploads/');
define('UPLOAD_MAX_MB',  5);
define('UPLOAD_MAX_SIZE', UPLOAD_MAX_MB * 1024 * 1024);
define('UPLOAD_ALLOWED', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('UPLOAD_EXT',     ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif']);

/**
 * Traite l'upload d'une image produit.
 * Retourne le nom du fichier enregistré ou lève une exception en cas d'erreur.
 *
 * @param  array  $file   Élément de $_FILES (ex: $_FILES['image'])
 * @return string         Nom du fichier sauvegardé dans /uploads/
 * @throws RuntimeException
 */
function uploadImage(array $file): string {
    // 1. Vérifier qu'un fichier a bien été envoyé
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Aucun fichier reçu ou erreur d\'upload (code ' . ($file['error'] ?? '?') . ').');
    }

    // 2. Taille
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        throw new RuntimeException('Fichier trop lourd. Limite : ' . UPLOAD_MAX_MB . ' Mo.');
    }

    // 3. Type MIME réel (via finfo, pas $_FILES['type'])
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, UPLOAD_ALLOWED, true)) {
        throw new RuntimeException('Type de fichier non autorisé. Formats acceptés : JPEG, PNG, WEBP, GIF.');
    }

    // 4. Extension
    $ext = array_search($mimeType, UPLOAD_EXT, true);
    if (!$ext) $ext = 'jpg';

    // 5. Nom unique pour éviter les collisions
    $nomFichier = uniqid('prod_', true) . '.' . $ext;
    $destination = UPLOAD_DIR . $nomFichier;

    // 6. Créer le dossier si besoin
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // 7. Déplacer le fichier
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Impossible de sauvegarder le fichier. Vérifiez les permissions du dossier uploads/.');
    }

    return $nomFichier;
}

/**
 * Supprime une image existante du dossier uploads.
 */
function deleteImage(?string $nomFichier): void {
    if (!$nomFichier) return;
    $path = UPLOAD_DIR . basename($nomFichier); // basename() sécurise contre path traversal
    if (file_exists($path)) {
        unlink($path);
    }
}

/**
 * Retourne le chemin web relatif d'une image ou l'image par défaut.
 */
function imageUrl(?string $nomFichier, string $defaut = 'css/no-image.png'): string {
    if ($nomFichier && file_exists(UPLOAD_DIR . $nomFichier)) {
        return 'uploads/' . htmlspecialchars($nomFichier);
    }
    return $defaut;
}

/* ================================================================
   TRAITEMENT DIRECT (appel via form admin)
   ================================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    requireAdmin();
    try {
        $nomFichier = uploadImage($_FILES['image']);
        echo json_encode(['success' => true, 'fichier' => $nomFichier]);
    } catch (RuntimeException $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
