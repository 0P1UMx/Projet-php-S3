<?php
/**
 * Vérifie les champs du formulaire de contact et retourne les erreurs en français.
 */
function validerContact(string $nom, string $email, string $objet, string $message): array
{
    $erreurs = array();

    if (preg_match('/\A.{1,100}\z/us', $nom) !== 1) {
        $erreurs['name'] = 'Le nom est obligatoire et limité à 100 caractères.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254) {
        $erreurs['email'] = 'Saisissez une adresse email valide.';
    }
    if (preg_match('/\A.{1,140}\z/us', $objet) !== 1) {
        $erreurs['subject'] = 'L’objet est obligatoire et limité à 140 caractères.';
    }
    if (preg_match('/\A.{1,3000}\z/us', $message) !== 1) {
        $erreurs['message'] = 'Le message est obligatoire et limité à 3 000 caractères.';
    }

    return $erreurs;
}

/**
 * Vérifie les champs d’un produit avant une insertion ou une mise à jour.
 */
function validerProduit(array $donnees, array $idsCategories, array $idsSports): array
{
    $erreurs = array();
    $nom = isset($donnees['name']) && is_string($donnees['name']) ? trim($donnees['name']) : '';
    $slug = isset($donnees['slug']) && is_string($donnees['slug']) ? trim($donnees['slug']) : '';
    $description = isset($donnees['description']) && is_string($donnees['description']) ? trim($donnees['description']) : '';
    $image = isset($donnees['image_url']) && is_string($donnees['image_url']) ? trim($donnees['image_url']) : '';
    $prix = isset($donnees['price']) && is_scalar($donnees['price']) ? (string) $donnees['price'] : '';

    if (preg_match('/\A.{1,140}\z/us', $nom) !== 1) {
        $erreurs['name'] = 'Le nom est obligatoire et limité à 140 caractères.';
    }
    if (preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug) !== 1 || strlen($slug) > 140) {
        $erreurs['slug'] = 'Le slug doit contenir des minuscules, chiffres et tirets.';
    }
    if (preg_match('/\A.{1,260}\z/us', $description) !== 1) {
        $erreurs['description'] = 'La description est obligatoire et limitée à 260 caractères.';
    }
    if (!is_numeric($prix) || (float) $prix <= 0 || (float) $prix > 99999999.99) {
        $erreurs['price'] = 'Saisissez un prix supérieur à 0 DH.';
    }
    $categorieId = isset($donnees['category_id']) ? filter_var($donnees['category_id'], FILTER_VALIDATE_INT) : false;
    if ($categorieId === false || !in_array((int) $categorieId, array_map('intval', $idsCategories), true)) {
        $erreurs['category_id'] = 'Choisissez une catégorie existante.';
    }
    $urlValide = filter_var($image, FILTER_VALIDATE_URL) !== false;
    $schemaImage = $urlValide ? parse_url($image, PHP_URL_SCHEME) : '';
    $imageLocale = preg_match('/\Aimages\/products\/[a-z0-9-]+\.(jpg|jpeg|png|svg)\z/', $image) === 1
        && is_file(__DIR__ . '/../' . $image);
    $imageDistante = $urlValide && in_array(strtolower((string) $schemaImage), array('http', 'https'), true);
    if ((!$imageLocale && !$imageDistante) || strlen($image) > 700) {
        $erreurs['image_url'] = 'Saisissez une URL HTTP ou HTTPS valide, ou le chemin d’une image locale existante.';
    }

    $sportsChoisis = isset($donnees['sport_ids']) && is_array($donnees['sport_ids']) ? $donnees['sport_ids'] : array();
    $idsSportsValides = array_map('intval', $idsSports);
    $sportValide = false;
    foreach ($sportsChoisis as $idSport) {
        if (is_scalar($idSport) && ctype_digit((string) $idSport) && in_array((int) $idSport, $idsSportsValides, true)) {
            $sportValide = true;
            break;
        }
    }
    if (!$sportValide) {
        $erreurs['sport_ids'] = 'Associez le produit à au moins un sport existant.';
    }

    $objectifsAutorises = array('performance', 'comfort', 'strength', 'endurance', 'agility', 'recovery', 'progression');
    $objectifsChoisis = isset($donnees['goals']) && is_array($donnees['goals']) ? $donnees['goals'] : array();
    foreach ($objectifsChoisis as $objectif) {
        if (!is_string($objectif) || !in_array($objectif, $objectifsAutorises, true)) {
            $erreurs['goals'] = 'Un objectif sélectionné est invalide.';
            break;
        }
    }

    $environnementsAutorises = array('indoor', 'outdoor', 'any');
    $environnement = isset($donnees['environment']) && is_string($donnees['environment']) ? $donnees['environment'] : '';
    if (!in_array($environnement, $environnementsAutorises, true)) {
        $erreurs['environment'] = 'Choisissez un environnement valide.';
    }

    return $erreurs;
}
