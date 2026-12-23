<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/validation.php';

$titrePage = 'Contactez SPORTIFY';
$descriptionPage = 'Une question sur un produit ou besoin d’un conseil ? Contactez l’équipe SPORTIFY.';
$pageActive = 'contact';
$messageContact = '';
$typeMessage = 'success';
$formContact = array('name' => '', 'email' => '', 'subject' => '', 'message' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf();
    foreach ($formContact as $champ => $valeur) {
        if (isset($_POST[$champ]) && is_string($_POST[$champ])) {
            $formContact[$champ] = trim($_POST[$champ]);
        }
    }

    $erreursContact = validerContact(
        $formContact['name'], $formContact['email'], $formContact['subject'], $formContact['message']
    );
    if (count($erreursContact) > 0) {
        $typeMessage = 'error';
        $messageContact = implode(' ', $erreursContact);
    } else {
        try {
            $requeteContact = $pdo->prepare(
                'INSERT INTO contact_inquiries (name, email, subject, message) VALUES (:name, :email, :subject, :message)'
            );
            $requeteContact->execute(array(
                ':name' => $formContact['name'],
                ':email' => $formContact['email'],
                ':subject' => $formContact['subject'],
                ':message' => $formContact['message']
            ));
            flash('Votre message a bien été enregistré. Aucun email automatique n’est envoyé dans cette version du site.');
            header('Location: contact.php#formulaire-contact');
            exit;
        } catch (PDOException $erreur) {
            $typeMessage = 'error';
            $messageContact = 'La table des messages est introuvable. Réimportez le fichier database.sql dans phpMyAdmin puis réessayez.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-contact">
    <div class="container page-hero-content">
        <p class="eyebrow eyebrow-light">ON EST À VOTRE ÉCOUTE</p>
        <h1>Parlons<br><span>sport.</span></h1>
        <p>Une question sur un équipement ou besoin d’un conseil ? Écrivez-nous.</p>
    </div>
</section>

<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-details">
            <p class="eyebrow">RESTONS EN CONTACT</p>
            <h2>Un mot suffit<br>pour <span>commencer.</span></h2>
            <p>Notre équipe vous répond au sujet de la sélection, des tailles ou de votre pratique sportive.</p>
            <div class="contact-detail"><span class="detail-icon">01</span><div><small>EMAIL</small><a href="mailto:<?= e(EMAIL_BOUTIQUE) ?>"><?= e(EMAIL_BOUTIQUE) ?></a></div></div>
            <div class="contact-detail"><span class="detail-icon">02</span><div><small>TÉLÉPHONE</small><a href="tel:+212522000000"><?= e(TELEPHONE_BOUTIQUE) ?></a></div></div>
            <p class="contact-hours">Casablanca, Maroc · Du lundi au vendredi</p>
        </div>

        <div class="contact-form-card" id="formulaire-contact">
            <?php if ($messageContact !== ''): ?>
                <div class="notice notice-<?= e($typeMessage) ?>" role="status"><?= e($messageContact) ?></div>
            <?php endif; ?>
            <form class="contact-form" method="post" action="contact.php">
                <?= champCsrf() ?>
                <div class="form-field"><label for="name">Votre nom</label><input type="text" id="name" name="name" maxlength="100" autocomplete="name" value="<?= e($formContact['name']) ?>" required></div>
                <div class="form-field"><label for="email">Votre email</label><input type="email" id="email" name="email" maxlength="254" autocomplete="email" value="<?= e($formContact['email']) ?>" required></div>
                <div class="form-field"><label for="subject">Objet</label><input type="text" id="subject" name="subject" maxlength="140" value="<?= e($formContact['subject']) ?>" required></div>
                <div class="form-field"><label for="message">Votre message</label><textarea id="message" name="message" maxlength="3000" required><?= e($formContact['message']) ?></textarea><small>Votre message sera enregistré afin que notre équipe puisse vous répondre.</small></div>
                <button class="button button-dark" type="submit">Envoyer le message <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
