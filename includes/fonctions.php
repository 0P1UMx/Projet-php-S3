<?php
// Protege les valeurs affichees dans la page contre les caracteres HTML.
function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/** Prépare l’image et affiche une illustration locale si son chargement échoue. */
function attributsImageProduit(string $image): string
{
    return 'src="' . e($image) . '" onerror="this.onerror=null;this.src=\'images/product-placeholder.svg\'"';
}

/**
 * Retourne le nom d’une catégorie ou un libellé de secours.
 */
function nomCategorie($codeCategorie, $categories)
{
    if (isset($categories[$codeCategorie])) {
        return $categories[$codeCategorie];
    }
    return 'Autre';
}

/**
 * Filtre une liste de produits par nom et catégorie.
 */
function rechercherProduits($produits, $recherche, $categorie)
{
    $resultats = array();
    $motRecherche = trim($recherche);

    foreach ($produits as $produit) {
        $correspondAuNom = ($motRecherche === '')
            || (mb_stripos($produit['nom'], $motRecherche, 0, 'UTF-8') !== false);
        $correspondALaCategorie = ($categorie === '') || ($produit['categorie'] === $categorie);

        if ($correspondAuNom && $correspondALaCategorie) {
            $resultats[] = $produit;
        }
    }

    return $resultats;
}

function afficherCarteProduit($produit, $categories, $raison = '')
{
    $nom = e($produit['nom']);
    $description = e($produit['description']);
    $image = attributsImageProduit($produit['image']);
    $categorie = e(nomCategorie($produit['categorie'], $categories));
    $badge = trim($produit['badge']) !== ''
        ? '<span class="product-badge">' . e($produit['badge']) . '</span>'
        : '';

    echo '<article class="product-card">';
    echo '<div class="product-image-wrap">';
    echo '<img ' . $image . ' alt="' . $nom . '" loading="lazy">';
    echo $badge;
    echo '</div>';
    echo '<div class="product-info">';
    echo '<p class="product-category">' . $categorie . '</p>';
    echo '<h3><a href="produit.php?id=' . (int) $produit['id'] . '">' . $nom . '</a></h3>';
    echo '<p class="product-description">' . $description . '</p>';
    echo '<a class="product-detail-link" href="produit.php?id=' . (int) $produit['id'] . '">Voir le détail <span aria-hidden="true">↗</span></a>';
    if ($raison !== '') {
        echo '<p class="product-match-note">' . e($raison) . '</p>';
    }
    echo '<div class="product-buy-row">';
    echo '<strong class="product-price">' . number_format((float) $produit['prix'], 0, ',', ' ') . ' DH</strong>';
    echo '<form method="post" action="catalogue.php" class="add-form">';
    echo '<input type="hidden" name="action" value="ajouter">';
    echo '<input type="hidden" name="produit_id" value="' . (int) $produit['id'] . '">';
    echo champCsrf();
    echo '<button class="button button-small" type="submit" aria-label="Ajouter ' . $nom . ' au panier">Ajouter <span aria-hidden="true">+</span></button>';
    echo '</form>';
    echo '</div>';
    echo '</div>';
    echo '</article>';
}

function trouverProduit($produits, $id)
{
    foreach ($produits as $produit) {
        if ((int) $produit['id'] === (int) $id) {
            return $produit;
        }
    }
    return null;
}

function ajouterAuPanier($idProduit, $produits)
{
    if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }
    $produit = trouverProduit($produits, $idProduit);
    if ($produit !== null) {
        $cleProduit = (string) $produit['id'];
        $quantite = isset($_SESSION['panier'][$cleProduit]) ? (int) $_SESSION['panier'][$cleProduit] : 0;
        if ($quantite >= 99) {
            $_SESSION['message_panier'] = 'La quantité maximale de 99 articles est déjà atteinte.';
            return;
        }
        $_SESSION['panier'][$cleProduit] = $quantite + 1;
        $_SESSION['message_panier'] = $produit['nom'] . ' a été ajouté au panier.';
    }
}

function mettreAJourPanier($quantites, $produits)
{
    if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }
    foreach ($quantites as $idProduit => $quantiteBrute) {
        if (!ctype_digit((string) $idProduit) || !is_scalar($quantiteBrute)) {
            continue;
        }

        $idProduit = (int) $idProduit;
        if (trouverProduit($produits, $idProduit) === null) {
            continue;
        }

        $quantite = filter_var($quantiteBrute, FILTER_VALIDATE_INT);
        if ($quantite === false) {
            continue;
        }
        if ($quantite <= 0) {
            unset($_SESSION['panier'][$idProduit]);
        } else {
            $_SESSION['panier'][$idProduit] = min($quantite, 99);
        }
    }
    $_SESSION['message_panier'] = 'Votre panier a été mis à jour.';
}

function retirerDuPanier($idProduit, $produits)
{
    if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }
    if (trouverProduit($produits, $idProduit) !== null && isset($_SESSION['panier'][$idProduit])) {
        unset($_SESSION['panier'][$idProduit]);
        $_SESSION['message_panier'] = 'Le produit a été retiré du panier.';
    }
}

function nombreArticlesPanier()
{
    $nombre = 0;
    if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
        foreach ($_SESSION['panier'] as $quantite) {
            if (is_scalar($quantite)) {
                $nombre += max(0, min((int) $quantite, 99));
            }
        }
    }
    return $nombre;
}

function obtenirLignesPanier($produits)
{
    $lignes = array();
    if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }
    foreach ($_SESSION['panier'] as $idProduit => $quantite) {
        $produit = trouverProduit($produits, $idProduit);
        if ($produit !== null) {
            $produit['quantite'] = (int) $quantite;
            $produit['sous_total'] = (float) $produit['prix'] * (int) $quantite;
            $lignes[] = $produit;
        }
    }
    return $lignes;
}

function totalPanier($produits)
{
    $total = 0;
    foreach (obtenirLignesPanier($produits) as $ligne) {
        $total += $ligne['sous_total'];
    }
    return $total;
}

function recupererMessagePanier()
{
    if (!isset($_SESSION['message_panier'])) {
        return '';
    }
    $message = $_SESSION['message_panier'];
    unset($_SESSION['message_panier']);
    return $message;
}
/**
 * Raccourcit un texte à la longueur demandée sans couper de mot.
 * L’ellipse compte dans la limite ; si aucun mot entier ne tient, renvoie « … ».
 */
function tronquer(string $texte, int $longueur = 80): string
{
    if ($longueur <= 0) {
        return '';
    }

    if (mb_strlen($texte, 'UTF-8') <= $longueur) {
        return $texte;
    }

    if ($longueur === 1) {
        return '…';
    }

    // Regroupe les espaces dans le texte trop long.
    $texteNormalise = preg_replace('/\s+/u', ' ', trim($texte));
    if ($texteNormalise === null) {
        return '…';
    }

    $longueurDisponible = $longueur - 1;
    // Un texte très espacé peut tenir une fois ses espaces regroupés.
    if (mb_strlen($texteNormalise, 'UTF-8') <= $longueurDisponible) {
        return $texteNormalise . '…';
    }
    $texteTronque = mb_substr($texteNormalise, 0, $longueurDisponible, 'UTF-8');
    $dernierEspace = mb_strrpos($texteTronque, ' ', 0, 'UTF-8');

    if ($dernierEspace === false) {
        // Le premier mot tient exactement avant l’ellipse.
        $caractereSuivant = mb_substr($texteNormalise, $longueurDisponible, 1, 'UTF-8');
        if ($caractereSuivant === ' ') {
            return $texteTronque . '…';
        }

        // Aucun mot complet ne tient dans la place disponible.
        return '…';
    }

    $texteTronque = mb_substr($texteTronque, 0, $dernierEspace, 'UTF-8');
    $texteTronque = rtrim($texteTronque);

    return $texteTronque === '' ? '…' : $texteTronque . '…';
}

/**
 * Formate une date SQL en âge relatif ou en date JJ/MM/AAAA.
 * Renvoie « Date inconnue » si la valeur SQL n’est pas une date valide.
 */
function depuisQuand(string $dateSql): string
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $dateSql);

    // Le contrôle de format évite d’accepter une date que PHP a corrigée.
    if ($date === false || $date->format('Y-m-d H:i:s') !== $dateSql) {
        return 'Date inconnue';
    }

    $maintenant = new DateTimeImmutable();
    $secondesEcoulees = $maintenant->getTimestamp() - $date->getTimestamp();

    // Une date future ne doit pas produire un âge négatif.
    if ($secondesEcoulees < 0) {
        return 'le ' . $date->format('d/m/Y');
    }

    if ($secondesEcoulees < 60) {
        return 'il y a moins d’une minute';
    }

    if ($secondesEcoulees < 3600) {
        $minutes = intdiv($secondesEcoulees, 60);
        $unite = $minutes === 1 ? 'minute' : 'minutes';
        return 'il y a ' . $minutes . ' ' . $unite;
    }

    if ($secondesEcoulees < 86400) {
        $heures = intdiv($secondesEcoulees, 3600);
        $unite = $heures === 1 ? 'heure' : 'heures';
        return 'il y a ' . $heures . ' ' . $unite;
    }

    return 'le ' . $date->format('d/m/Y');
}
