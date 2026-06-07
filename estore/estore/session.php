<?php
// session.php — Gestion des sessions utilisateur
// À inclure en tête de chaque page protégée

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Vérifie si l'utilisateur est connecté.
 * Redirige vers login si non authentifié.
 */
function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }
}

/**
 * Vérifie si l'utilisateur connecté est admin.
 * Redirige vers accueil si non autorisé.
 */
function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: index.php?page=home');
        exit;
    }
}

/**
 * Connecte un utilisateur : enregistre ses infos en session.
 */
function loginUser(array $user): void {
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['nom']     = $user['nom'];
    $_SESSION['prenom']  = $user['prenom'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
}

/**
 * Déconnecte l'utilisateur courant.
 */
function logoutUser(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Retourne true si l'utilisateur est connecté.
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

/**
 * Retourne true si l'utilisateur est admin.
 */
function isAdmin(): bool {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}
