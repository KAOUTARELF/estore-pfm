<?php
// router.php — Routeur central corrigé
require_once 'session.php';

// Détermination de la page demandée
$page = isset($_GET['page']) ? preg_replace('/[^a-z0-9_]/', '', strtolower($_GET['page'])) : 'home';

// Table de routage
$routes = [
    'home'      => 'pages/home.php',
    'produits'  => 'produits.php',
    'produit'   => 'pages/produit_detail.php',
    'panier'    => 'panier.php',
    'commande'  => 'commande.php',
    'recherche' => 'recherche.php',
    'filtres'   => 'filtres.php',
    'login'     => 'pages/login.php',
    'register'  => 'pages/register.php',
    'logout'    => 'pages/logout.php',
    'profil'    => 'pages/profil.php',
    'admin'     => 'pages/admin.php',
    'upload'    => 'upload.php',
];

// Vérifier si la page existe
if (!isset($routes[$page]) || !file_exists($routes[$page])) {
    http_response_code(404);
    require 'pages/404.php';
    exit;
}

require_once 'db.php';
require_once 'session.php';

// Pages réservées aux admins
$adminPages = ['admin', 'upload'];
// Pages réservées aux utilisateurs connectés
$protectedPages = ['panier', 'commande', 'profil'];

// Vérifications d'accès
if (in_array($page, $adminPages)) {
    requireAdmin();
}
if (in_array($page, $protectedPages)) {
    requireLogin();
}

// Inclure le fichier de la vue
require $routes[$page];
?>