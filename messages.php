<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdministrateur();
$titrePage = 'Messages reçus';
$descriptionPage = 'Messages de contact accessibles à l’administration SPORTIFY.';
$pageActive = 'admin';
$parPage = 10;
$totalMessages = compterMessagesContact($pdo);
$nombrePages = max(1, (int) ceil($totalMessages / $parPage));
$pageBrute = isset($_GET['page']) && is_string($_GET['page']) ? filter_var($_GET['page'], FILTER_VALIDATE_INT) : 1;
$page = $pageBrute === false ? 1 : max(1, min((int) $pageBrute, $nombrePages));
$messages = listerMessagesContact($pdo, $parPage, ($page - 1) * $parPage);
include __DIR__ . '/includes/header.php';
?>
<section class="section admin-section">
    <div class="container">
        <div class="admin-toolbar"><div><p class="eyebrow">ESPACE ADMINISTRATEUR</p><h2>Messages reçus</h2><p><?= $totalMessages ?> message<?= $totalMessages > 1 ? 's' : '' ?> enregistré<?= $totalMessages > 1 ? 's' : '' ?></p></div><a class="text-link" href="admin-produits.php">Gestion des produits <span aria-hidden="true">↗</span></a></div>
        <?php if (count($messages) > 0): ?>
            <?php foreach ($messages as $message): ?>
                <article class="message-card">
                    <h3><?= e($message['subject']) ?></h3>
                    <p class="message-card-meta"><?= e($message['name']) ?> · <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a> · <?= e(depuisQuand($message['created_at'])) ?></p>
                    <p class="message-card-text"><?= e(tronquer($message['message'], 180)) ?></p>
                    <?php if (mb_strlen($message['message'], 'UTF-8') > 180): ?><details><summary>Lire le message complet</summary><p class="message-card-text"><?= e($message['message']) ?></p></details><?php endif; ?>
                </article>
            <?php endforeach; ?>
            <?php if ($nombrePages > 1): ?><nav class="pagination" aria-label="Pagination des messages"><?php for ($numero = 1; $numero <= $nombrePages; $numero++): ?><?php if ($numero === $page): ?><span class="is-current" aria-current="page"><?= $numero ?></span><?php else: ?><a href="messages.php?page=<?= $numero ?>"><?= $numero ?></a><?php endif; ?><?php endfor; ?></nav><?php endif; ?>
        <?php else: ?>
            <div class="empty-state"><h3>Aucun message pour le moment</h3><p>Les messages envoyés depuis la page Contact apparaîtront ici.</p></div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
