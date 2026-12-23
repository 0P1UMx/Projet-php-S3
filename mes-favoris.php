<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerConnexion();
$idUtilisateur = (int) utilisateurCourant()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf();
    $idProduitBrut = isset($_POST['produit_id']) && is_string($_POST['produit_id']) ? $_POST['produit_id'] : '';
    $idProduit = filter_var($idProduitBrut, FILTER_VALIDATE_INT);
    if ($idProduit !== false && $idProduit > 0) {
        // L’identifiant utilisateur vient de la session, jamais du formulaire.
        retirerFavori($pdo, $idUtilisateur, (int) $idProduit);
        flash('Produit retiré de vos favoris.');
    } else {
        flash('Produit invalide.', 'error');
    }
    header('Location: mes-favoris.php');
    exit;
}

$titrePage = 'Mes favoris';
$descriptionPage = 'Retrouvez les produits que vous avez enregistrés.';
$pageActive = 'favoris';
$favoris = listerFavoris($pdo, $idUtilisateur);
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-catalogue">
    <div class="container page-hero-content">
        <p class="eyebrow eyebrow-light">VOTRE SÉLECTION PERSONNELLE</p>
        <h1>Mes<br><span>favoris.</span></h1>
        <p>Les équipements que vous souhaitez retrouver facilement.</p>
    </div>
</section>
<section class="section catalogue-section">
    <div class="container">
        <?php if (count($favoris) > 0): ?>
            <div class="product-grid catalogue-grid">
                <?php foreach ($favoris as $produit): ?>
                    <div class="favorite-item">
                        <?php afficherCarteProduit($produit, $categories); ?>
                        <form class="favorite-remove-form" method="post" action="mes-favoris.php">
                            <?= champCsrf() ?>
                            <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">
                            <button class="remove-button" type="submit">Retirer de mes favoris</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><span class="empty-state-mark">♡</span><h3>Votre liste est encore vide</h3><p>Ouvrez la fiche d’un produit pour l’ajouter à vos favoris.</p><a class="button button-dark" href="catalogue.php">Parcourir le catalogue</a></div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
