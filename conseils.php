<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#conseils');
    exit;
}

$lireReponse = function ($cle) {
    return isset($_POST[$cle]) && is_string($_POST[$cle]) ? trim($_POST[$cle]) : '';
};
$sportChoisi = $lireReponse('sport');
$objectifChoisi = $lireReponse('objectif');
$terrainChoisi = $lireReponse('terrain');
$budgetChoisi = $lireReponse('budget');

$objectifsValides = array('performance', 'comfort', 'strength', 'endurance', 'agility', 'recovery', 'progression');
$terrainsValides = array('indoor', 'outdoor', 'any');
$budgets = array(
    '350' => array('maximum' => 350, 'libelle' => 'jusqu’à 350 DH'),
    '800' => array('maximum' => 800, 'libelle' => 'jusqu’à 800 DH'),
    '2500' => array('maximum' => 2500, 'libelle' => 'jusqu’à 2 500 DH')
);

if (!array_key_exists($sportChoisi, $sports)
    || !in_array($objectifChoisi, $objectifsValides, true)
    || !in_array($terrainChoisi, $terrainsValides, true)
    || !array_key_exists($budgetChoisi, $budgets)) {
    header('Location: index.php#conseils');
    exit;
}

$budgetMaximum = $budgets[$budgetChoisi]['maximum'];
$objectifLibelles = array(
    'performance' => 'performance', 'comfort' => 'confort', 'strength' => 'force',
    'endurance' => 'endurance', 'agility' => 'agilité', 'recovery' => 'mobilité',
    'progression' => 'condition physique générale'
);
$terrainLibelles = array('indoor' => 'en salle', 'outdoor' => 'en extérieur', 'any' => 'partout');
$produitsClasses = array();
foreach ($produits as $produit) {
    if (!in_array($sportChoisi, $produit['sports'], true) || (float) $produit['prix'] > $budgetMaximum) {
        continue;
    }

    $objectifsProduit = array_filter(explode(',', (string) $produit['goals']));
    $motifs = array('Associé à votre sport', 'Dans votre budget');
    $score = 0;
    if (in_array($objectifChoisi, $objectifsProduit, true)) {
        $score += 4;
        $motifs[] = 'Répond à votre objectif : ' . $objectifLibelles[$objectifChoisi];
    }
    if ($terrainChoisi === 'any' || $produit['environment'] === 'any' || $produit['environment'] === $terrainChoisi) {
        $score += 2;
        if ($produit['environment'] === 'any') {
            $motifs[] = 'Convient à plusieurs terrains';
        } elseif ($terrainChoisi === 'any') {
            $motifs[] = 'Compatible avec votre pratique';
        } else {
            $motifs[] = 'Adapté à vos séances ' . $terrainLibelles[$terrainChoisi];
        }
    }
    if (!empty($produit['featured'])) {
        $score += 1;
        $motifs[] = 'Sélection SPORTIFY';
    }
    $produit['_score_recommandation'] = $score;
    $produit['_raison_recommandation'] = implode(' · ', $motifs);
    $produitsClasses[] = $produit;
}

usort($produitsClasses, function ($a, $b) {
    if ($a['_score_recommandation'] !== $b['_score_recommandation']) {
        return $b['_score_recommandation'] - $a['_score_recommandation'];
    }
    return (float) $a['prix'] <=> (float) $b['prix'];
});
$produitsRecommandes = array_slice($produitsClasses, 0, 6);

$titrePage = 'Vos recommandations sportives';
$descriptionPage = 'Une sélection SPORTIFY selon votre sport, votre objectif, votre terrain et votre budget.';
$pageActive = 'conseils';
include __DIR__ . '/includes/header.php';
?>
<section class="recommendation-intro">
    <div class="container">
        <p class="eyebrow eyebrow-light">VOTRE SÉLECTION SPORTIFY</p>
        <h1>Suggestions pour<br><span><?= e($sports[$sportChoisi]) ?>.</span></h1>
        <p>Priorité : <?= e($objectifLibelles[$objectifChoisi]) ?> · <?= e($terrainLibelles[$terrainChoisi]) ?> · <?= e($budgets[$budgetChoisi]['libelle']) ?></p>
        <a class="button button-outline-light" href="index.php#conseils">Modifier mes réponses</a>
    </div>
</section>

<section class="section recommendation-section">
    <div class="container">
        <div class="section-heading heading-with-link">
            <div><p class="eyebrow">SÉLECTION PERSONNALISÉE</p><h2>Des pièces pour<br><span>votre pratique.</span></h2></div>
            <a class="text-link" href="catalogue.php">Explorer tout le catalogue <span aria-hidden="true">↗</span></a>
        </div>
        <p class="recommendation-explainer">Tous les articles ci-dessous correspondent à votre sport et restent dans votre budget. Les meilleurs accords avec votre objectif et votre terrain arrivent en premier, avec la raison du conseil affichée sur chaque carte.</p>
        <?php if (count($produitsRecommandes) > 0): ?>
            <div class="product-grid catalogue-grid">
                <?php foreach ($produitsRecommandes as $produit): ?>
                    <?php afficherCarteProduit($produit, $categories, $produit['_raison_recommandation']); ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><span class="empty-state-mark">↗</span><h3>Élargissons un peu la sélection</h3><p>Nous n’avons pas trouvé de produit pour <?= e($sports[$sportChoisi]) ?> dans cette tranche. Choisissez un budget supérieur ou parcourez la collection complète.</p><a class="button button-dark" href="index.php#conseils">Ajuster mon budget</a></div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
