<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

// Les actions du panier arrivent par POST, puis la page revient en GET.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf();
    $actionPanier = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
    $idProduitBrut = isset($_POST['produit_id']) && is_scalar($_POST['produit_id']) ? (string) $_POST['produit_id'] : '';
    if ($actionPanier === 'ajouter' && ctype_digit($idProduitBrut)) {
        ajouterAuPanier((int) $idProduitBrut, $produits);
    } elseif ($actionPanier === 'mettre_a_jour' && isset($_POST['quantites']) && is_array($_POST['quantites'])) {
        mettreAJourPanier($_POST['quantites'], $produits);
    } elseif ($actionPanier === 'retirer' && ctype_digit($idProduitBrut)) {
        retirerDuPanier((int) $idProduitBrut, $produits);
    }
    header('Location: catalogue.php#panier');
    exit;
}

$recherche = isset($_GET['recherche']) && is_string($_GET['recherche']) ? trim($_GET['recherche']) : '';
$categorieChoisie = isset($_GET['categorie']) && is_string($_GET['categorie']) ? $_GET['categorie'] : '';
if (!array_key_exists($categorieChoisie, $categories)) {
    $categorieChoisie = '';
}
$produitsAffiches = rechercherProduits($produits, $recherche, $categorieChoisie);
$titrePage = 'Catalogue de produits';
$descriptionPage = 'Parcourez les équipements SPORTIFY pour le football, le fitness, le running et plus.';
$pageActive = 'catalogue';
$messagePanier = recupererMessagePanier();
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-catalogue">
    <div class="container page-hero-content">
        <p class="eyebrow eyebrow-light">FAITES DE LA PLACE AU MOUVEMENT</p>
        <h1>Le catalogue<br><span>SPORTIFY.</span></h1>
        <p>Des essentiels bien choisis, pour vos entraînements comme pour vos jours de match.</p>
    </div>
    <div class="page-hero-count"><strong><?= count($produits) ?></strong><span>produits<br>à découvrir</span></div>
</section>

<section class="section catalogue-section">
    <div class="container">
        <div class="catalogue-toolbar">
            <div>
                <p class="eyebrow">CHOISISSEZ VOTRE ÉQUIPEMENT</p>
                <h2>La collection <span>complète.</span></h2>
            </div>
            <form class="search-form" method="get" action="catalogue.php">
                <label class="visually-hidden" for="recherche">Rechercher un produit</label>
                <input id="recherche" type="search" name="recherche" value="<?= e($recherche) ?>" placeholder="Ex. ballon, chaussures...">
                <?php if ($categorieChoisie !== ''): ?><input type="hidden" name="categorie" value="<?= e($categorieChoisie) ?>"><?php endif; ?>
                <button type="submit" aria-label="Rechercher">⌕</button>
            </form>
        </div>
        <div class="filter-row" aria-label="Filtrer par catégorie">
            <a class="filter-chip <?= $categorieChoisie === '' ? 'is-selected' : '' ?>" href="catalogue.php<?= $recherche !== '' ? '?recherche=' . urlencode($recherche) : '' ?>">Tout voir</a>
            <?php foreach ($categories as $codeCategorie => $libelleCategorie): ?>
                <?php $parametres = array('categorie' => $codeCategorie); if ($recherche !== '') { $parametres['recherche'] = $recherche; } ?>
                <a class="filter-chip <?= $categorieChoisie === $codeCategorie ? 'is-selected' : '' ?>" href="catalogue.php?<?= e(http_build_query($parametres)) ?>"><?= e($libelleCategorie) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="catalogue-result-line">
            <span><?= count($produitsAffiches) ?> résultat<?= count($produitsAffiches) > 1 ? 's' : '' ?></span>
            <?php if ($recherche !== '' || $categorieChoisie !== ''): ?>
                <a class="text-link text-link-small" href="catalogue.php">Effacer les filtres <span aria-hidden="true">×</span></a>
            <?php endif; ?>
        </div>
        <?php if (count($produitsAffiches) > 0): ?>
            <div class="product-grid catalogue-grid">
                <?php foreach ($produitsAffiches as $produit): ?>
                    <?php afficherCarteProduit($produit, $categories); ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-state-mark">?</span>
                <h3>Aucun produit trouvé</h3>
                <p>Essayez un autre mot ou choisissez une autre catégorie.</p>
                <a class="button button-dark" href="catalogue.php">Voir tout le catalogue</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="cart-section" id="panier">
    <div class="container cart-layout">
        <div class="cart-main">
            <div class="section-heading cart-heading">
                <div><p class="eyebrow">VOTRE SÉLECTION</p><h2>Mon panier <span>(<?= nombreArticlesPanier() ?>)</span></h2></div>
                <a class="text-link" href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">Continuer mes achats <span aria-hidden="true">↑</span></a>
            </div>
            <?php if ($messagePanier !== ''): ?><div class="notice notice-success" role="status"><?= e($messagePanier) ?></div><?php endif; ?>
            <?php $lignesPanier = obtenirLignesPanier($produits); ?>
            <?php if (count($lignesPanier) === 0): ?>
            <div class="cart-empty"><p>Votre panier attend son premier équipement.</p><a class="text-link" href="catalogue.php">Explorer la collection <span aria-hidden="true">↗</span></a></div>
            <?php else: ?>
                <form method="post" action="catalogue.php#panier" class="cart-update-form">
                    <?= champCsrf() ?>
                    <input type="hidden" name="action" value="mettre_a_jour">
                    <?php foreach ($lignesPanier as $ligne): ?>
                        <div class="cart-row">
                            <img <?= attributsImageProduit($ligne['image']) ?> alt="<?= e($ligne['nom']) ?>" loading="lazy">
                            <div class="cart-item-info">
                                <span class="product-category"><?= e(nomCategorie($ligne['categorie'], $categories)) ?></span>
                                <h3><?= e($ligne['nom']) ?></h3>
                                <span><?= number_format((float) $ligne['prix'], 0, ',', ' ') ?> DH / unité</span>
                            </div>
                            <label class="quantity-label">Qté
                                <input type="number" name="quantites[<?= (int) $ligne['id'] ?>]" min="0" max="99" value="<?= (int) $ligne['quantite'] ?>" aria-label="Quantité de <?= e($ligne['nom']) ?>">
                            </label>
                            <strong class="cart-subtotal"><?= number_format((float) $ligne['sous_total'], 0, ',', ' ') ?> DH</strong>
                            <button class="remove-button" type="submit" form="retirer-<?= (int) $ligne['id'] ?>" aria-label="Retirer <?= e($ligne['nom']) ?> du panier">Retirer</button>
                        </div>
                    <?php endforeach; ?>
                    <button class="button button-light button-small" type="submit">Mettre à jour les quantités</button>
                </form>
                <?php foreach ($lignesPanier as $ligne): ?>
                    <form id="retirer-<?= (int) $ligne['id'] ?>" method="post" action="catalogue.php#panier" class="hidden-form" onsubmit="return confirm('Retirer ce produit du panier ?');">
                        <?= champCsrf() ?>
                        <input type="hidden" name="action" value="retirer">
                        <input type="hidden" name="produit_id" value="<?= (int) $ligne['id'] ?>">
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <aside class="cart-summary">
            <p class="eyebrow">RÉCAPITULATIF</p>
            <h3>Total de la sélection</h3>
            <div class="summary-line"><span>Sous-total</span><strong><?= number_format((float) totalPanier($produits), 0, ',', ' ') ?> DH</strong></div>
            <div class="summary-line"><span>Livraison</span><span>Non incluse dans ce panier</span></div>
            <div class="summary-total"><span>Total estimé</span><strong><?= number_format((float) totalPanier($produits), 0, ',', ' ') ?> DH</strong></div>
            <p class="summary-note">Les frais de livraison sont confirmés avant toute commande.</p>
            <a class="button button-dark button-full" href="contact.php">Demander des informations <span aria-hidden="true">↗</span></a>
        </aside>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
