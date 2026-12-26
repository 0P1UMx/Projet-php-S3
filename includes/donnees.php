<?php
// Les produits, catégories et disciplines sont des données relationnelles MySQL.
$categories = array();
$sports = array();
$produits = array();

try {
    $requeteCategories = $pdo->prepare('SELECT id, slug, name FROM categories ORDER BY id');
    $requeteCategories->execute();
    foreach ($requeteCategories->fetchAll() as $ligneCategorie) {
        $categories[$ligneCategorie['slug']] = $ligneCategorie['name'];
    }

    $requeteSports = $pdo->prepare('SELECT slug, name FROM sports ORDER BY id');
    $requeteSports->execute();
    foreach ($requeteSports->fetchAll() as $ligneSport) {
        $sports[$ligneSport['slug']] = $ligneSport['name'];
    }

    $requeteProduits = $pdo->prepare(
        'SELECT p.id, p.name AS nom, p.description, p.price AS prix,
                c.slug AS categorie, p.image_url AS image, p.badge,
                p.goals, p.environment, p.featured
         FROM products p
         INNER JOIN categories c ON c.id = p.category_id
         WHERE p.available = 1
         ORDER BY p.featured DESC, p.id ASC'
    );
    $requeteProduits->execute();
    $produits = $requeteProduits->fetchAll();

    // La table de jointure permet d’associer un produit à plusieurs sports.
    $indicesProduits = array();
    foreach ($produits as $indexProduit => $produit) {
        $produits[$indexProduit]['sports'] = array();
        $indicesProduits[(int) $produit['id']] = $indexProduit;
    }

    $requeteSportsProduits = $pdo->prepare(
        'SELECT ps.product_id, s.slug
         FROM product_sports ps
         INNER JOIN sports s ON s.id = ps.sport_id'
    );
    $requeteSportsProduits->execute();
    foreach ($requeteSportsProduits->fetchAll() as $liaisonSport) {
        $idProduit = (int) $liaisonSport['product_id'];
        if (isset($indicesProduits[$idProduit])) {
            $produits[$indicesProduits[$idProduit]]['sports'][] = $liaisonSport['slug'];
        }
    }
} catch (PDOException $erreur) {
    http_response_code(503);
    exit('Les tables SPORTIFY sont introuvables ou inaccessibles. Importez sql/base.sql dans phpMyAdmin puis actualisez cette page.');
}
