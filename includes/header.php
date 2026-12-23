<?php
$flashEntete = lireFlash();
$utilisateurEntete = utilisateurCourant();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(isset($descriptionPage) ? $descriptionPage : 'SPORTIFY, votre boutique d’équipement sportif au Maroc.') ?>">
    <title><?= e(isset($titrePage) ? $titrePage : NOM_BOUTIQUE) ?> | SPORTIFY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body id="top">
<div class="announcement-bar">La performance commence avec le bon équipement <span>—</span> SPORTIFY, votre partenaire sportif</div>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="SPORTIFY, accueil">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span class="brand-name">SPORTIFY<span class="brand-dot">.</span></span>
        </a>
        <nav class="main-nav" aria-label="Navigation principale">
            <a class="<?= (isset($pageActive) && $pageActive === 'accueil') ? 'is-active' : '' ?>" href="index.php">Accueil</a>
            <a class="<?= (isset($pageActive) && $pageActive === 'catalogue') ? 'is-active' : '' ?>" href="catalogue.php">Catalogue</a>
            <a class="<?= (isset($pageActive) && $pageActive === 'conseils') ? 'is-active' : '' ?>" href="index.php#conseils">Mon sport</a>
            <a class="<?= (isset($pageActive) && $pageActive === 'apropos') ? 'is-active' : '' ?>" href="apropos.php">À propos</a>
            <a class="<?= (isset($pageActive) && $pageActive === 'contact') ? 'is-active' : '' ?>" href="contact.php">Contact</a>
        </nav>
        <div class="header-actions">
            <?php if ($utilisateurEntete !== null): ?>
                <?php if (estAdministrateur()): ?><a class="account-link" href="admin-produits.php">Administration</a><?php endif; ?>
                <a class="account-link" href="mes-favoris.php">Mes favoris</a>
                <span class="header-user">Bonjour, <?= e($utilisateurEntete['name']) ?></span>
                <form class="logout-form" method="post" action="deconnexion.php">
                    <?= champCsrf() ?>
                    <button class="account-link" type="submit">Déconnexion</button>
                </form>
            <?php else: ?>
                <a class="account-link" href="connexion.php">Connexion</a>
                <a class="account-link account-register" href="inscription.php">Créer un compte</a>
            <?php endif; ?>
            <a class="cart-link" href="catalogue.php#panier" aria-label="Voir le panier, <?= nombreArticlesPanier() ?> article(s)">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 1.9-1.4L22 8H6M10 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg>
                <span>Panier</span><span class="cart-count"><?= nombreArticlesPanier() ?></span>
            </a>
        </div>
    </div>
</header>
<?php if ($flashEntete !== null): ?>
    <div class="container message-stack"><div class="notice notice-<?= e($flashEntete['type']) ?>" role="status"><?= e($flashEntete['message']) ?></div></div>
<?php endif; ?>
<main>
