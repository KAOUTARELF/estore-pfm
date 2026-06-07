<?php
// db.php — Fourni par Membre 1
// Connexion PDO sécurisée à la base de données estore_db

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'estore_db');
define('DB_USER', 'root');
define('DB_PASS', 'amghar');;
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die(json_encode(['error' => 'Connexion BD échouée : ' . $e->getMessage()]));
}
