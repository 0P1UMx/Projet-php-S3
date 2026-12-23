<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdministrateur();
$titrePage = 'Gestion des produits';
$descriptionPage = 'Gestion protégée du catalogue SPORTIFY.';
$pageActive = 'admin';
$parPage = 10;
$nombreProduits = compterProduitsAdmin($pdo);
$nombrePages = max(1, (int) ceil($nombreProduits / $parPage));
$pageBrute = isset($_GET['page']) && is_string($_GET['page']) ? filter_var($_GET['page'], FILTER_VALIDATE_INT) : 1;
$page = $pageBrute === false ? 1 : max(1, min((int) $pageBrute, $nombrePages));
$decalage = ($page - 1) * $parPage;
$produitsAdmin = listerProduitsAdmin($pdo, $parPage, $decalage);
include __DIR__ . '/includes/header.php';
?>
<section class="section admin-section">
    <div class="container">
        <div class="admin-toolbar">
            <div><p class="eyebrow">ESPACE ADMINISTRATEUR</p><h2>Gestion du catalogue</h2><p><?= $nombreProduits ?> produit<?= $nombreProduits > 1 ? 's' : '' ?> au total · page <?= $page ?> sur <?= $nombrePages ?></p></div>
            <div class="admin-actions"><a class="button button-dark" href="admin-produit.php">Ajouter un produit <span aria-hidden="true">+</span></a><a class="text-link" href="messages.php">Messages reçus <span aria-hidden="true">↗</span></a></div>
        </div>
        <?php if (count($produitsAdmin) > 0): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>État</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($produitsAdmin as $produitAdmin): ?>
                        <tr>
                            <td><strong><?= e($produitAdmin['name']) ?></strong><small><?= e($produitAdmin['slug']) ?></small></td>
                            <td><?= e($produitAdmin['categorie']) ?></td>
                            <td><?= number_format((float) $produitAdmin['price'], 0, ',', ' ') ?> DH</td>
                            <td><?= (int) $produitAdmin['available'] === 1 ? 'En ligne' : 'Masqué' ?></td>
                            <td><div class="admin-actions"><a class="text-link text-link-small" href="admin-produit.php?id=<?= (int) $produitAdmin['id'] ?>">Modifier</a>
                                <form method="post" action="admin-produit-supprimer.php" onsubmit="return confirm('Supprimer ce produit et ses liens favoris ?');">
                                    <?= champCsrf() ?>
                                    <input type="hidden" name="id" value="<?= (int) $produitAdmin['id'] ?>">
                                    <button class="remove-button" type="submit">Supprimer</button>
                                </form></div></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($nombrePages > 1): ?>
                <nav class="pagination" aria-label="Pagination des produits">
                    <?php for ($numero = 1; $numero <= $nombrePages; $numero++): ?>
                        <?php if ($numero === $page): ?><span class="is-current" aria-current="page"><?= $numero ?></span>
                        <?php else: ?><a href="admin-produits.php?page=<?= $numero ?>"><?= $numero ?></a><?php endif; ?>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state"><h3>Aucun produit enregistré</h3><p>Ajoutez la première référence du catalogue.</p></div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
