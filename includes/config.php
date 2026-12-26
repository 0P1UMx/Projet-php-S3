<?php
// Configuration partagée par toutes les pages.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Les détails techniques restent dans le journal PHP.
set_exception_handler(function (Throwable $erreur): void {
    error_log('SPORTIFY : ' . get_class($erreur) . ' : ' . $erreur->getMessage());
    if (!headers_sent()) {
        http_response_code($erreur instanceof PDOException ? 503 : 500);
        header('Content-Type: text/html; charset=utf-8');
    }
    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><title>SPORTIFY indisponible</title>'
        . '<h1>Page momentanément indisponible</h1><p>Réessayez plus tard ou vérifiez la configuration dans XAMPP.</p></html>';
});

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

// Les identifiants XAMPP peuvent être remplacés dans un fichier local ignoré par Git.
$identifiantsBase = array('utilisateur' => 'root', 'mot_de_passe' => '');
if (is_file(__DIR__ . '/config.local.php')) {
    $configurationLocale = require __DIR__ . '/config.local.php';
    if (is_array($configurationLocale)) {
        $identifiantsBase = array_merge($identifiantsBase, $configurationLocale);
    }
}

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=sportify;charset=utf8mb4',
        $identifiantsBase['utilisateur'],
        $identifiantsBase['mot_de_passe'],
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $erreur) {
    error_log('SPORTIFY : connexion MySQL indisponible.');
    http_response_code(503);
    exit('La base SPORTIFY est indisponible. Démarrez MySQL et vérifiez la base sportify dans phpMyAdmin.');
}

// Le panier reste disponible pendant la navigation.
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
}