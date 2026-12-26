<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

$idProduit = isset($_GET['id']) && is_string($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
if ($idProduit === false || $idProduit < 1) {
    http_response_code(404);
    exit('Produit introuvable.');
}
$produit = chargerProduitParId($pdo, (int) $idProduit);
if ($produit === null) {
    http_response_code(404);
    exit('Produit introuvable ou indisponible.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerConnexion();
    exigerCsrf();
    $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
    $idUtilisateur = (int) utilisateurCourant()['id'];
    if ($action === 'ajouter_favori') {
        ajouterFavori($pdo, $idUtilisateur, (int) $idProduit);
        flash('Produit ajouté à vos favoris.');
    } elseif ($action === 'retirer_favori') {
        retirerFavori($pdo, $idUtilisateur, (int) $idProduit);
        flash('Produit retiré de vos favoris.');
    } else {
        flash('Action non reconnue.', 'error');
    }
    header('Location: produit.php?id=' . (int) $idProduit);
    exit;
}

$titrePage = $produit['nom'];
$descriptionPage = $produit['description'];
$pageActive = 'catalogue';
$sportsProduit = chargerSportsProduit($pdo, (int) $idProduit);
$estFavori = utilisateurConnecte()
    ? produitEstFavori($pdo, (int) utilisateurCourant()['id'], (int) $idProduit)
    : false;
include __DIR__ . '/includes/header.php';
?>
<section class="section product-detail-section">
    <div class="container product-detail-layout">
        <div class="product-detail-image"><img <?= attributsImageProduit($produit['image']) ?> alt="<?= e($produit['nom']) ?>"></div>
        <div class="product-detail-copy">
            <p class="eyebrow"><?= e(nomCategorie($produit['categorie'], $categories)) ?></p>
            <h1><?= e($produit['nom']) ?></h1>
            <p class="product-detail-price"><?= number_format((float) $produit['prix'], 0, ',', ' ') ?> DH</p>
            <p><?= e($produit['description']) ?></p>
            <?php if (count($sportsProduit) > 0): ?>
                <p class="product-sport-list"><strong>Disciplines :</strong>
                    <?php foreach ($sportsProduit as $index => $sport): ?><?= $index > 0 ? ' · ' : '' ?><?= e($sport['name']) ?><?php endforeach; ?>
                </p>
            <?php endif; ?>
            <form method="post" action="catalogue.php" class="product-detail-cart">
                <?= champCsrf() ?>
                <input type="hidden" name="action" value="ajouter">
                <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">
                <button class="button button-dark" type="submit">Ajouter au panier <span aria-hidden="true">+</span></button>
            </form>
            <?php if (utilisateurConnecte()): ?>
                <form method="post" action="produit.php?id=<?= (int) $produit['id'] ?>">
                    <?= champCsrf() ?>
                    <input type="hidden" name="action" value="<?= $estFavori ? 'retirer_favori' : 'ajouter_favori' ?>">
                    <button class="button button-light" type="submit"><?= $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' ?></button>
                </form>
            <?php else: ?>
                <p class="favorite-login-note"><a href="connexion.php">Connectez-vous</a> pour ajouter ce produit à vos favoris.</p>
            <?php endif; ?>
            <a class="text-link" href="catalogue.php">Retour au catalogue <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
