<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Équipement sportif au Maroc';
$descriptionPage = 'Découvrez les équipements SPORTIFY pour le football, le fitness, la course, le basket, la natation, le yoga et plus.';
$pageActive = 'accueil';
$categoriesAccueil = array(
    array('code' => 'football', 'texte' => 'Le jeu commence ici.', 'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=900&q=85'),
    array('code' => 'fitness', 'texte' => 'À chaque répétition.', 'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=85'),
    array('code' => 'running', 'texte' => 'Prenez votre élan.', 'image' => 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=900&q=85'),
    array('code' => 'basket', 'texte' => 'Jouez plus haut.', 'image' => 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=85')
);
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-photo" role="img" aria-label="Joueuse de football sur un terrain"></div>
    <div class="hero-shade"></div>
    <div class="container hero-content">
        <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span> SPORTIFY — COLLECTION 2026</p>
        <h1>Le sport vous va<br><span>si bien.</span></h1>
        <p class="hero-copy">De l’entraînement au jour de match, trouvez l’équipement qui vous donne envie de bouger.</p>
        <div class="hero-actions"><a class="button button-primary" href="catalogue.php">Découvrir la collection <span aria-hidden="true">↗</span></a><a class="button button-outline-light" href="#conseils">Trouver mon équipement <span aria-hidden="true">↓</span></a></div>
        <div class="hero-caption"><span class="caption-number">01</span><span>Du mouvement. Du sens. Du style.</span></div>
    </div>
    <div class="hero-index" aria-hidden="true">SPORTIFY / 01</div>
</section>

<section class="trust-strip">
    <div class="container trust-items">
        <div><span class="trust-icon">01</span><p>Sélection pensée<br>pour le mouvement</p></div>
        <div><span class="trust-icon">02</span><p>Des essentiels<br>pour chaque discipline</p></div>
        <div><span class="trust-icon">03</span><p>Votre prochaine<br>aventure commence ici</p></div>
        <a class="trust-link" href="apropos.php">Notre engagement <span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="section quiz-section" id="conseils">
    <div class="container quiz-layout">
        <div class="quiz-intro">
            <p class="eyebrow">VOTRE SÉLECTION PERSONNALISÉE</p>
            <h2>Quel est votre<br><span>prochain objectif ?</span></h2>
            <p>Choisissez votre sport, votre priorité, votre terrain et votre budget. Nous classerons les équipements, vêtements et accessoires qui correspondent le mieux à votre pratique.</p>
            <div class="quiz-note"><span>SPORTIFY / 01</span><p>Les articles hors de votre discipline ou de votre budget sont écartés de la sélection.</p></div>
        </div>
        <form class="quiz-form" method="post" action="conseils.php">
            <fieldset class="quiz-question">
                <legend><span>01</span> Quel sport pratiquez-vous ?</legend>
                <div class="choice-grid">
                    <?php foreach ($sports as $codeSport => $nomSport): ?>
                        <label class="choice-card"><input type="radio" name="sport" value="<?= e($codeSport) ?>" required><span class="choice-card-copy"><strong><?= e($nomSport) ?></strong><small>Des articles reliés à cette discipline</small></span><span class="choice-check" aria-hidden="true">✓</span></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <fieldset class="quiz-question">
                <legend><span>02</span> Que souhaitez-vous travailler ?</legend>
                <div class="choice-grid choice-grid-compact">
                    <label class="choice-pill"><input type="radio" name="objectif" value="performance" required><span>Performance</span></label>
                    <label class="choice-pill"><input type="radio" name="objectif" value="comfort" required><span>Confort</span></label>
                    <label class="choice-pill"><input type="radio" name="objectif" value="strength" required><span>Force</span></label>
                    <label class="choice-pill"><input type="radio" name="objectif" value="endurance" required><span>Endurance</span></label>
                    <label class="choice-pill"><input type="radio" name="objectif" value="agility" required><span>Agilité</span></label>
                    <label class="choice-pill"><input type="radio" name="objectif" value="recovery" required><span>Mobilité</span></label>
                    <label class="choice-pill"><input type="radio" name="objectif" value="progression" required><span>Condition physique générale</span></label>
                </div>
            </fieldset>
            <fieldset class="quiz-question">
                <legend><span>03</span> Où vous entraînez-vous le plus souvent ?</legend>
                <div class="choice-grid choice-grid-compact">
                    <label class="choice-pill"><input type="radio" name="terrain" value="indoor" required><span>En salle ou à l’intérieur</span></label>
                    <label class="choice-pill"><input type="radio" name="terrain" value="outdoor" required><span>En extérieur</span></label>
                    <label class="choice-pill"><input type="radio" name="terrain" value="any" required><span>Un peu partout</span></label>
                </div>
            </fieldset>
            <fieldset class="quiz-question">
                <legend><span>04</span> Quel budget maximal par article ?</legend>
                <div class="choice-grid choice-grid-compact">
                    <label class="choice-pill"><input type="radio" name="budget" value="350" required><span>Jusqu’à 350 DH</span></label>
                    <label class="choice-pill"><input type="radio" name="budget" value="800" required><span>Jusqu’à 800 DH</span></label>
                    <label class="choice-pill"><input type="radio" name="budget" value="2500" required><span>Jusqu’à 2 500 DH</span></label>
                </div>
            </fieldset>
            <button class="button button-dark" type="submit">Voir mes recommandations <span aria-hidden="true">↗</span></button>
        </form>
    </div>
</section>

<section class="section section-categories">
    <div class="container">
        <div class="section-heading heading-with-link">
            <div><p class="eyebrow">TROUVEZ VOTRE TERRAIN</p><h2>Chaque discipline,<br><span>son terrain de jeu.</span></h2></div>
            <a class="text-link" href="catalogue.php">Toutes les catégories <span aria-hidden="true">↗</span></a>
        </div>
        <div class="category-grid">
            <?php foreach ($categoriesAccueil as $indexCategorie => $categorieAccueil): ?>
                <a class="category-tile" href="catalogue.php?categorie=<?= e($categorieAccueil['code']) ?>" style="--tile-image: url('<?= e($categorieAccueil['image']) ?>')">
                    <span class="category-tile-number">0<?= $indexCategorie + 1 ?></span>
                    <span class="category-tile-bottom"><span><strong><?= e(nomCategorie($categorieAccueil['code'], $categories)) ?></strong><small><?= e($categorieAccueil['texte']) ?></small></span><span class="tile-arrow" aria-hidden="true">↗</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-products">
    <div class="container">
        <div class="section-heading heading-with-link">
            <div><p class="eyebrow">LES FAVORIS DU MOMENT</p><h2>Prêts à faire<br><span>la différence.</span></h2></div>
            <a class="text-link" href="catalogue.php">Voir tous les produits <span aria-hidden="true">↗</span></a>
        </div>
        <div class="product-grid">
            <?php for ($i = 0; $i < 4 && $i < count($produits); $i++): ?>
                <?php afficherCarteProduit($produits[$i], $categories); ?>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="promo-section">
    <div class="promo-image" role="img" aria-label="Entraînement de course en plein air"></div>
    <div class="promo-content">
        <p class="eyebrow eyebrow-light">VOTRE PROCHAIN DÉFI VOUS ATTEND</p>
        <h2>Ce n’est pas<br>qu’une tenue.<br><span>C’est un départ.</span></h2>
        <p>Des pièces techniques, confortables et prêtes à suivre chacun de vos mouvements.</p>
        <a class="button button-outline-light" href="catalogue.php?categorie=vetements">Découvrir les vêtements <span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="closing-cta">
    <div class="container closing-cta-inner">
        <p class="eyebrow">ET MAINTENANT ?</p>
        <h2>Votre prochain objectif<br>commence <span>ici.</span></h2>
        <a class="button button-dark" href="catalogue.php">Explorer le catalogue <span aria-hidden="true">↗</span></a>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
