<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'À propos de SPORTIFY';
$descriptionPage = 'Découvrez la mission SPORTIFY et les valeurs qui guident notre sélection sportive.';
$pageActive = 'apropos';
$valeurs = array(
    array('numero' => '01', 'titre' => 'Le mouvement pour tous', 'texte' => 'Le sport se pratique à son rythme. Nous choisissons du matériel pour les débutants curieux comme pour les passionnés.'),
    array('numero' => '02', 'titre' => 'Des choix qui ont du sens', 'texte' => 'Une sélection lisible, des conseils simples et des produits adaptés à la discipline que vous aimez.'),
    array('numero' => '03', 'titre' => 'Le plaisir de progresser', 'texte' => 'Le meilleur équipement est celui qui donne envie de revenir demain. C’est cette énergie qui nous guide.')
);
$raisons = array('Un catalogue clair pour trouver rapidement votre discipline.', 'Des descriptions utiles pour choisir en confiance.', 'Un panier simple, sans création de compte ni paiement en ligne dans cette version.');
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-about">
    <div class="container page-hero-content">
        <p class="eyebrow eyebrow-light">NOTRE HISTOIRE</p>
        <h1>Du premier pas<br><span>au prochain record.</span></h1>
        <p>SPORTIFY est née d’une idée simple : rendre le bon équipement accessible à toutes les envies de bouger.</p>
    </div>
</section>

<section class="section about-intro">
    <div class="container about-intro-grid">
        <div class="about-intro-title"><p class="eyebrow">QUI NOUS SOMMES</p><h2>Le sport change<br>la journée.<br><span>Parfois la vie.</span></h2></div>
        <div class="about-intro-copy">
            <p class="lead">Nous croyons que le mouvement appartient à tout le monde. Qu’il s’agisse de votre première course, d’un match entre amis ou d’une nouvelle routine, chaque départ compte.</p>
            <p>SPORTIFY rassemble des équipements de football, de fitness, de running, de basketball et des essentiels du quotidien. Notre ambition est de vous aider à choisir facilement ce qui vous accompagnera dans votre prochaine aventure sportive.</p>
            <a class="text-link" href="catalogue.php">Trouver mon équipement <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>

<section class="about-image-band" role="img" aria-label="Sportifs qui s’entraînent ensemble">
    <div class="about-image-caption"><span>LE BON RYTHME EST LE VÔTRE.</span><span>SPORTIFY / MAROC</span></div>
</section>

<section class="section values-section">
    <div class="container">
        <div class="section-heading"><p class="eyebrow">CE QUI NOUS ANIME</p><h2>Nos valeurs en <span>mouvement.</span></h2></div>
        <div class="values-grid">
            <?php foreach ($valeurs as $valeur): ?>
                <article class="value-card">
                    <span class="value-number"><?= e($valeur['numero']) ?></span>
                    <h3><?= e($valeur['titre']) ?></h3>
                    <p><?= e($valeur['texte']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container why-grid">
        <div><p class="eyebrow eyebrow-light">POURQUOI SPORTIFY</p><h2>Votre énergie.<br>Notre <span>terrain.</span></h2></div>
        <div class="why-list">
            <?php foreach ($raisons as $index => $raison): ?>
                <div class="why-item"><span>0<?= $index + 1 ?></span><p><?= e($raison) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="closing-cta">
    <div class="container closing-cta-inner">
        <p class="eyebrow">PRÊT À COMMENCER ?</p>
        <h2>Le prochain chapitre<br>se joue <span>maintenant.</span></h2>
        <a class="button button-dark" href="catalogue.php">Découvrir nos produits <span aria-hidden="true">↗</span></a>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>