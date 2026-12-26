<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdministrateur();
$idBrut = null;
if (array_key_exists('id', $_GET)) {
    if (!is_string($_GET['id'])) {
        http_response_code(400);
        exit('Identifiant de produit invalide.');
    }
    $idBrut = filter_var($_GET['id'], FILTER_VALIDATE_INT);
}
if ($idBrut === false || ($idBrut !== null && $idBrut < 1)) {
    http_response_code(400);
    exit('Identifiant de produit invalide.');
}
$idProduit = $idBrut === null ? null : (int) $idBrut;
$requeteCategories = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$requeteCategories->execute();
$listeCategories = $requeteCategories->fetchAll();
$requeteListeSports = $pdo->prepare('SELECT id, name FROM sports ORDER BY name');
$requeteListeSports->execute();
$listeSports = $requeteListeSports->fetchAll();
$idsCategories = array_column($listeCategories, 'id');
$idsSports = array_column($listeSports, 'id');
$produitExistant = null;
$sportsAssocies = array();

if ($idProduit !== null) {
    $requeteProduit = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $requeteProduit->bindValue(':id', $idProduit, PDO::PARAM_INT);
    $requeteProduit->execute();
    $produitExistant = $requeteProduit->fetch();
    if ($produitExistant === false) {
        http_response_code(404);
        exit('Produit introuvable.');
    }
    $sportsAssocies = array_column(chargerSportsProduit($pdo, $idProduit), 'id');
    if (count($sportsAssocies) === 0) {
        $requeteSports = $pdo->prepare('SELECT sport_id FROM product_sports WHERE product_id = :id');
        $requeteSports->execute(array(':id' => $idProduit));
        $sportsAssocies = $requeteSports->fetchAll(PDO::FETCH_COLUMN);
    }
}

$formulaire = array(
    'name' => '', 'slug' => '', 'description' => '', 'price' => '', 'category_id' => '',
    'image_url' => '', 'badge' => '', 'goals' => array(), 'environment' => 'any',
    'sport_ids' => array(), 'featured' => false, 'available' => true
);
if ($produitExistant !== null) {
    $formulaire = array(
        'name' => $produitExistant['name'], 'slug' => $produitExistant['slug'],
        'description' => $produitExistant['description'], 'price' => $produitExistant['price'],
        'category_id' => $produitExistant['category_id'], 'image_url' => $produitExistant['image_url'],
        'badge' => $produitExistant['badge'], 'goals' => array_filter(explode(',', $produitExistant['goals'])),
        'environment' => $produitExistant['environment'], 'sport_ids' => $sportsAssocies,
        'featured' => (bool) $produitExistant['featured'], 'available' => (bool) $produitExistant['available']
    );
}

$erreurs = array();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf();
    foreach (array('name', 'slug', 'description', 'price', 'category_id', 'image_url', 'badge', 'environment') as $champ) {
        if (isset($_POST[$champ]) && is_string($_POST[$champ])) {
            $formulaire[$champ] = trim($_POST[$champ]);
        }
    }
    $formulaire['goals'] = isset($_POST['goals']) && is_array($_POST['goals'])
        ? array_values(array_filter($_POST['goals'], 'is_string'))
        : array();
    $formulaire['sport_ids'] = isset($_POST['sport_ids']) && is_array($_POST['sport_ids'])
        ? array_values(array_filter($_POST['sport_ids'], 'is_scalar'))
        : array();
    $formulaire['featured'] = isset($_POST['featured']) && is_string($_POST['featured']) && $_POST['featured'] === '1';
    $formulaire['available'] = isset($_POST['available']) && is_string($_POST['available']) && $_POST['available'] === '1';
    $erreurs = validerProduit($formulaire, $idsCategories, $idsSports);
    if (preg_match('/\A.{0,40}\z/us', $formulaire['badge']) !== 1) {
        $erreurs['badge'] = 'Le badge est limité à 40 caractères.';
    }

    if (count($erreurs) === 0) {
        $sportsValides = array();
        foreach ($formulaire['sport_ids'] as $idSport) {
            if (is_scalar($idSport) && ctype_digit((string) $idSport) && in_array((int) $idSport, array_map('intval', $idsSports), true)) {
                $sportsValides[] = (int) $idSport;
            }
        }
        $objectifsAutorises = array('performance', 'comfort', 'strength', 'endurance', 'agility', 'recovery', 'progression');
        $objectifsValides = array_values(array_filter($formulaire['goals'], function ($objectif) use ($objectifsAutorises) {
            return is_string($objectif) && in_array($objectif, $objectifsAutorises, true);
        }));
        $donneesProduit = array(
            'name' => trim($formulaire['name']), 'slug' => trim($formulaire['slug']),
            'description' => trim($formulaire['description']), 'price' => number_format((float) $formulaire['price'], 2, '.', ''),
            'category_id' => (int) $formulaire['category_id'], 'image_url' => trim($formulaire['image_url']),
            'badge' => trim($formulaire['badge']), 'goals' => $objectifsValides,
            'environment' => $formulaire['environment'], 'sport_ids' => $sportsValides,
            'featured' => $formulaire['featured'], 'available' => $formulaire['available']
        );
        try {
            enregistrerProduit($pdo, $donneesProduit, $idProduit);
            flash($idProduit === null ? 'Produit ajouté au catalogue.' : 'Produit mis à jour.');
            header('Location: admin-produits.php');
            exit;
        } catch (PDOException $exception) {
            $erreurs['database'] = 'Enregistrement impossible. Vérifiez que le slug n’est pas déjà utilisé.';
        }
    }
}

$titrePage = $idProduit === null ? 'Ajouter un produit' : 'Modifier un produit';
$descriptionPage = 'Formulaire de gestion du catalogue SPORTIFY.';
$pageActive = 'admin';
$objectifs = array(
    'performance' => 'Performance', 'comfort' => 'Confort', 'strength' => 'Force',
    'endurance' => 'Endurance', 'agility' => 'Agilité', 'recovery' => 'Mobilité / récupération',
    'progression' => 'Condition physique générale'
);
include __DIR__ . '/includes/header.php';
?>
<section class="section admin-section">
    <div class="container">
        <p class="eyebrow">ESPACE ADMINISTRATEUR</p>
        <h1><?= $idProduit === null ? 'Ajouter un produit' : 'Modifier un produit' ?></h1>
        <form class="admin-form" method="post" action="admin-produit.php<?= $idProduit === null ? '' : '?id=' . $idProduit ?>">
            <?= champCsrf() ?>
            <?php if (count($erreurs) > 0): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($erreurs as $erreur): ?><li><?= e($erreur) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <div class="admin-form-grid">
                <div><label for="name">Nom</label><input id="name" name="name" maxlength="140" value="<?= e($formulaire['name']) ?>" required></div>
                <div><label for="slug">Slug (minuscules et tirets)</label><input id="slug" name="slug" maxlength="140" pattern="[a-z0-9]+(-[a-z0-9]+)*" value="<?= e($formulaire['slug']) ?>" required></div>
                <div class="admin-field-full"><label for="description">Description</label><textarea id="description" name="description" maxlength="260" required><?= e($formulaire['description']) ?></textarea></div>
                <div><label for="price">Prix (DH)</label><input id="price" type="number" name="price" min="0.01" step="0.01" value="<?= e($formulaire['price']) ?>" required></div>
                <div><label for="category_id">Catégorie</label><select id="category_id" name="category_id" required><option value="">Choisir une catégorie</option><?php foreach ($listeCategories as $categorie): ?><option value="<?= (int) $categorie['id'] ?>" <?= (string) $formulaire['category_id'] === (string) $categorie['id'] ? 'selected' : '' ?>><?= e($categorie['name']) ?></option><?php endforeach; ?></select></div>
                <div class="admin-field-full"><label for="image_url">Image du produit</label><input id="image_url" type="text" name="image_url" maxlength="700" value="<?= e($formulaire['image_url']) ?>" aria-describedby="image-aide" required><small id="image-aide">URL HTTP(S) ou chemin local, par exemple images/products/1.svg.</small></div>
                <div><label for="badge">Badge (facultatif)</label><input id="badge" name="badge" maxlength="40" value="<?= e($formulaire['badge']) ?>"></div>
                <div><label for="environment">Environnement</label><select id="environment" name="environment"><option value="indoor" <?= $formulaire['environment'] === 'indoor' ? 'selected' : '' ?>>En salle</option><option value="outdoor" <?= $formulaire['environment'] === 'outdoor' ? 'selected' : '' ?>>En extérieur</option><option value="any" <?= $formulaire['environment'] === 'any' ? 'selected' : '' ?>>Tous terrains</option></select></div>
                <fieldset class="admin-field-full"><legend>Sports associés (au moins un)</legend><div class="admin-choice-list"><?php foreach ($listeSports as $sport): ?><label><input type="checkbox" name="sport_ids[]" value="<?= (int) $sport['id'] ?>" <?= in_array((string) $sport['id'], array_map('strval', $formulaire['sport_ids']), true) || in_array((int) $sport['id'], array_map('intval', $formulaire['sport_ids']), true) ? 'checked' : '' ?>><?= e($sport['name']) ?></label><?php endforeach; ?></div></fieldset>
                <fieldset class="admin-field-full"><legend>Objectifs conseillés</legend><div class="admin-choice-list"><?php foreach ($objectifs as $code => $libelle): ?><label><input type="checkbox" name="goals[]" value="<?= e($code) ?>" <?= in_array($code, $formulaire['goals'], true) ? 'checked' : '' ?>><?= e($libelle) ?></label><?php endforeach; ?></div></fieldset>
                <div class="admin-field-full admin-choice-list"><label><input type="checkbox" name="featured" value="1" <?= $formulaire['featured'] ? 'checked' : '' ?>>Mettre en avant</label><label><input type="checkbox" name="available" value="1" <?= $formulaire['available'] ? 'checked' : '' ?>>Afficher dans le catalogue</label></div>
            </div>
            <p><button class="button button-dark" type="submit">Enregistrer le produit <span aria-hidden="true">↗</span></button> <a class="text-link" href="admin-produits.php">Annuler</a></p>
        </form>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
