<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

if (utilisateurConnecte()) {
    header('Location: index.php');
    exit;
}

$titrePage = 'Connexion';
$descriptionPage = 'Connectez-vous à votre compte SPORTIFY.';
$pageActive = 'connexion';
$email = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf();
    $email = isset($_POST['email']) && is_string($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $motDePasse = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254 || $motDePasse === '' || strlen($motDePasse) > 72) {
        $erreur = 'Vérifiez votre email et votre mot de passe.';
    } else {
        $requete = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1');
        $requete->execute(array(':email' => $email));
        $utilisateur = $requete->fetch();

        if ($utilisateur === false || !password_verify($motDePasse, $utilisateur['password_hash'])) {
            $erreur = 'Email ou mot de passe incorrect.';
        } else {
            session_regenerate_id(true);
            unset($_SESSION['jeton_csrf']);
            $_SESSION['utilisateur'] = array(
                'id' => (int) $utilisateur['id'],
                'name' => $utilisateur['name'],
                'email' => $utilisateur['email'],
                'role' => $utilisateur['role']
            );
            flash('Vous êtes connecté à votre compte SPORTIFY.');
            header('Location: index.php');
            exit;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-contact">
    <div class="container page-hero-content">
        <p class="eyebrow eyebrow-light">VOTRE ESPACE SPORTIFY</p>
        <h1>Content de<br><span>vous revoir.</span></h1>
        <p>Connectez-vous pour retrouver vos favoris et vos informations.</p>
    </div>
</section>
<section class="section auth-section">
    <div class="container auth-card">
        <p class="eyebrow">MEMBRE SPORTIFY</p>
        <h2>Se connecter</h2>
        <?php if ($erreur !== ''): ?><div class="notice notice-error" role="alert"><?= e($erreur) ?></div><?php endif; ?>
        <form class="contact-form" method="post" action="connexion.php">
            <?= champCsrf() ?>
            <div class="form-field"><label for="email">Votre email</label><input id="email" type="email" name="email" maxlength="254" autocomplete="email" value="<?= e($email) ?>" required></div>
            <div class="form-field"><label for="password">Mot de passe</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
            <button class="button button-dark" type="submit">Se connecter <span aria-hidden="true">↗</span></button>
        </form>
        <p class="auth-switch">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
