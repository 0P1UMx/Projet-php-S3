<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

if (utilisateurConnecte()) {
    header('Location: index.php');
    exit;
}

$titrePage = 'Créer un compte';
$descriptionPage = 'Créez votre compte SPORTIFY pour enregistrer vos produits favoris.';
$pageActive = 'inscription';
$nom = '';
$email = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf();
    $nom = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $motDePasse = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmation = isset($_POST['password_confirmation']) && is_string($_POST['password_confirmation']) ? $_POST['password_confirmation'] : '';

    if (preg_match('/\A.{1,100}\z/us', $nom) !== 1) {
        $erreur = 'Saisissez votre nom (100 caractères maximum).';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254) {
        $erreur = 'Saisissez une adresse email valide.';
    } elseif (strlen($motDePasse) < 10 || strlen($motDePasse) > 72) {
        $erreur = 'Choisissez un mot de passe de 10 à 72 caractères.';
    } elseif ($motDePasse !== $confirmation) {
        $erreur = 'Les deux mots de passe ne correspondent pas.';
    } else {
        try {
            $requete = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, \'member\')'
            );
            $requete->execute(array(
                ':name' => $nom,
                ':email' => $email,
                ':hash' => password_hash($motDePasse, PASSWORD_DEFAULT)
            ));
            session_regenerate_id(true);
            unset($_SESSION['jeton_csrf']);
            $_SESSION['utilisateur'] = array(
                'id' => (int) $pdo->lastInsertId(),
                'name' => $nom,
                'email' => $email,
                'role' => 'member'
            );
            flash('Votre compte a été créé. Bienvenue chez SPORTIFY !');
            header('Location: index.php');
            exit;
        } catch (PDOException $exception) {
            $erreur = 'Cette adresse email est déjà utilisée, ou le compte n’a pas pu être créé.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero-contact">
    <div class="container page-hero-content">
        <p class="eyebrow eyebrow-light">REJOIGNEZ SPORTIFY</p>
        <h1>Votre sport,<br><span>votre espace.</span></h1>
        <p>Créez un compte pour retrouver vos produits favoris.</p>
    </div>
</section>
<section class="section auth-section">
    <div class="container auth-card">
        <p class="eyebrow">NOUVEAU MEMBRE</p>
        <h2>Créer un compte</h2>
        <?php if ($erreur !== ''): ?><div class="notice notice-error" role="alert"><?= e($erreur) ?></div><?php endif; ?>
        <form class="contact-form" method="post" action="inscription.php">
            <?= champCsrf() ?>
            <div class="form-field"><label for="name">Votre nom</label><input id="name" name="name" maxlength="100" autocomplete="name" value="<?= e($nom) ?>" required></div>
            <div class="form-field"><label for="email">Votre email</label><input id="email" type="email" name="email" maxlength="254" autocomplete="email" value="<?= e($email) ?>" required></div>
            <div class="form-field"><label for="password">Mot de passe</label><input id="password" type="password" name="password" minlength="10" maxlength="72" autocomplete="new-password" required><small>10 caractères minimum.</small></div>
            <div class="form-field"><label for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="10" maxlength="72" autocomplete="new-password" required></div>
            <button class="button button-dark" type="submit">Créer mon compte <span aria-hidden="true">↗</span></button>
        </form>
        <p class="auth-switch">Déjà membre ? <a href="connexion.php">Se connecter</a></p>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
