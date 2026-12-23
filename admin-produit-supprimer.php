<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdministrateur();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}
exigerCsrf();
$idBrut = isset($_POST['id']) && is_string($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
if ($idBrut === false || $idBrut < 1) {
    flash('Identifiant de produit invalide.', 'error');
} else {
    supprimerProduit($pdo, (int) $idBrut);
    flash('Produit supprimé. Ses liens sportifs et favoris ont également été supprimés.');
}
header('Location: admin-produits.php');
exit;
