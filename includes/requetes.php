<?php
/**
 * Charge un produit disponible avec le nom de sa catégorie.
 */
function chargerProduitParId(PDO $pdo, int $idProduit): ?array
{
    $requete = $pdo->prepare(
        'SELECT p.id, p.slug, p.name AS nom, p.description, p.price AS prix,
                c.slug AS categorie, p.image_url AS image, p.badge, p.goals,
                p.environment, p.featured
         FROM products p
         INNER JOIN categories c ON c.id = p.category_id
         WHERE p.id = :id AND p.available = 1'
    );
    $requete->bindValue(':id', $idProduit, PDO::PARAM_INT);
    $requete->execute();
    $produit = $requete->fetch();
    return $produit === false ? null : $produit;
}

/**
 * Charge les sports associés à un produit.
 */
function chargerSportsProduit(PDO $pdo, int $idProduit): array
{
    $requete = $pdo->prepare(
        'SELECT s.id, s.slug, s.name FROM product_sports ps
         INNER JOIN sports s ON s.id = ps.sport_id
         WHERE ps.product_id = :id ORDER BY s.name'
    );
    $requete->bindValue(':id', $idProduit, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

/**
 * Vérifie si un produit est déjà dans les favoris d’un membre.
 */
function produitEstFavori(PDO $pdo, int $idUtilisateur, int $idProduit): bool
{
    $requete = $pdo->prepare(
        'SELECT 1 FROM favorites WHERE user_id = :utilisateur AND product_id = :produit LIMIT 1'
    );
    $requete->bindValue(':utilisateur', $idUtilisateur, PDO::PARAM_INT);
    $requete->bindValue(':produit', $idProduit, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchColumn() !== false;
}

/**
 * Ajoute un produit aux favoris sans créer de doublon.
 */
function ajouterFavori(PDO $pdo, int $idUtilisateur, int $idProduit): bool
{
    $requete = $pdo->prepare(
        'INSERT IGNORE INTO favorites (user_id, product_id) VALUES (:utilisateur, :produit)'
    );
    $requete->bindValue(':utilisateur', $idUtilisateur, PDO::PARAM_INT);
    $requete->bindValue(':produit', $idProduit, PDO::PARAM_INT);
    $requete->execute();
    return $requete->rowCount() > 0;
}

/**
 * Retire un produit des favoris du membre indiqué.
 */
function retirerFavori(PDO $pdo, int $idUtilisateur, int $idProduit): void
{
    $requete = $pdo->prepare(
        'DELETE FROM favorites WHERE user_id = :utilisateur AND product_id = :produit'
    );
    $requete->bindValue(':utilisateur', $idUtilisateur, PDO::PARAM_INT);
    $requete->bindValue(':produit', $idProduit, PDO::PARAM_INT);
    $requete->execute();
}

/**
 * Liste les favoris d’un membre du plus récent au plus ancien.
 */
function listerFavoris(PDO $pdo, int $idUtilisateur): array
{
    $requete = $pdo->prepare(
        'SELECT p.id, p.slug, p.name AS nom, p.description, p.price AS prix,
                c.slug AS categorie, p.image_url AS image, p.badge, f.created_at
         FROM favorites f
         INNER JOIN products p ON p.id = f.product_id
         INNER JOIN categories c ON c.id = p.category_id
         WHERE f.user_id = :utilisateur AND p.available = 1
         ORDER BY f.created_at DESC, p.name ASC'
    );
    $requete->bindValue(':utilisateur', $idUtilisateur, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

/**
 * Compte les produits, y compris ceux masqués du catalogue public.
 */
function compterProduitsAdmin(PDO $pdo): int
{
    $requete = $pdo->prepare('SELECT COUNT(*) FROM products');
    $requete->execute();
    return (int) $requete->fetchColumn();
}

/**
 * Charge une page de produits pour le tableau d’administration.
 */
function listerProduitsAdmin(PDO $pdo, int $limite, int $decalage): array
{
    $requete = $pdo->prepare(
        'SELECT p.id, p.name, p.slug, p.price, p.available, c.name AS categorie
         FROM products p INNER JOIN categories c ON c.id = p.category_id
         ORDER BY p.id DESC LIMIT :limite OFFSET :decalage'
    );
    $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
    $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

/**
 * Enregistre un produit et remplace ses associations sport dans une transaction.
 */
function enregistrerProduit(PDO $pdo, array $produit, ?int $idProduit = null): int
{
    $pdo->beginTransaction();
    try {
        $parametres = array(
            ':slug' => $produit['slug'],
            ':name' => $produit['name'],
            ':description' => $produit['description'],
            ':price' => $produit['price'],
            ':category_id' => (int) $produit['category_id'],
            ':image_url' => $produit['image_url'],
            ':badge' => $produit['badge'],
            ':goals' => implode(',', $produit['goals']),
            ':environment' => $produit['environment'],
            ':featured' => !empty($produit['featured']) ? 1 : 0,
            ':available' => !empty($produit['available']) ? 1 : 0
        );

        if ($idProduit === null) {
            $requete = $pdo->prepare(
                'INSERT INTO products (slug, name, description, price, category_id, image_url, badge, goals, environment, featured, available)
                 VALUES (:slug, :name, :description, :price, :category_id, :image_url, :badge, :goals, :environment, :featured, :available)'
            );
            $requete->execute($parametres);
            $idProduit = (int) $pdo->lastInsertId();
        } else {
            $parametres[':id'] = $idProduit;
            $requete = $pdo->prepare(
                'UPDATE products SET slug = :slug, name = :name, description = :description,
                    price = :price, category_id = :category_id, image_url = :image_url,
                    badge = :badge, goals = :goals, environment = :environment,
                    featured = :featured, available = :available WHERE id = :id'
            );
            $requete->execute($parametres);
        }

        $suppressionSports = $pdo->prepare('DELETE FROM product_sports WHERE product_id = :id');
        $suppressionSports->execute(array(':id' => $idProduit));
        $ajoutSport = $pdo->prepare('INSERT INTO product_sports (product_id, sport_id) VALUES (:produit, :sport)');
        foreach (array_unique(array_map('intval', $produit['sport_ids'])) as $idSport) {
            $ajoutSport->execute(array(':produit' => $idProduit, ':sport' => $idSport));
        }

        $pdo->commit();
        return $idProduit;
    } catch (Throwable $erreur) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erreur;
    }
}

/**
 * Supprime un produit ; les clés étrangères effacent ses liens et favoris.
 */
function supprimerProduit(PDO $pdo, int $idProduit): void
{
    $requete = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $requete->bindValue(':id', $idProduit, PDO::PARAM_INT);
    $requete->execute();
}

/**
 * Compte les messages de contact enregistrés.
 */
function compterMessagesContact(PDO $pdo): int
{
    $requete = $pdo->prepare('SELECT COUNT(*) FROM contact_inquiries');
    $requete->execute();
    return (int) $requete->fetchColumn();
}

/**
 * Charge une page de messages de contact, du plus récent au plus ancien.
 */
function listerMessagesContact(PDO $pdo, int $limite, int $decalage): array
{
    $requete = $pdo->prepare(
        'SELECT id, name, email, subject, message, created_at
         FROM contact_inquiries ORDER BY created_at DESC, id DESC LIMIT :limite OFFSET :decalage'
    );
    $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
    $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}
