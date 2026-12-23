<?php
// Configuration partagee par toutes les pages.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $parametresCookie = session_get_cookie_params();
    $connexionSecurisee = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(array(
        'lifetime' => 0,
        'path' => $parametresCookie['path'],
        'domain' => $parametresCookie['domain'],
        'secure' => $connexionSecurisee,
        'httponly' => true,
        'samesite' => 'Lax'
    ));
    session_start();
}
require_once __DIR__ . '/session.php';

define('NOM_BOUTIQUE', 'SPORTIFY');
define('DEVISE', 'DH');
define('EMAIL_BOUTIQUE', 'bonjour@sportify.ma');
define('TELEPHONE_BOUTIQUE', '+212 5 22 00 00 00');

// Connexion MySQL du catalogue (XAMPP : utilisateur root, sans mot de passe par défaut).
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=sportify;charset=utf8mb4',
        'root',
        '',
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $erreur) {
    http_response_code(503);
    exit('La base SPORTIFY est indisponible. Démarrez MySQL dans XAMPP puis importez le fichier database.sql avec phpMyAdmin.');
}

// Le panier est initialise une seule fois et reste disponible entre les pages.
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
}
