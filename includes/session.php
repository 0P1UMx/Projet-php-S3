<?php
/**
 * Retourne les informations minimales de la personne connectée.
 */
function utilisateurCourant(): ?array
{
    $utilisateur = isset($_SESSION['utilisateur']) && is_array($_SESSION['utilisateur'])
        ? $_SESSION['utilisateur']
        : null;
    if ($utilisateur === null) {
        return null;
    }

    $id = isset($utilisateur['id']) ? filter_var($utilisateur['id'], FILTER_VALIDATE_INT) : false;
    $nom = isset($utilisateur['name']) && is_string($utilisateur['name']) ? $utilisateur['name'] : '';
    $email = isset($utilisateur['email']) && is_string($utilisateur['email']) ? $utilisateur['email'] : '';
    $role = isset($utilisateur['role']) && is_string($utilisateur['role']) ? $utilisateur['role'] : '';
    if ($id === false || $id < 1 || trim($nom) === '' || $email === '' || !in_array($role, array('member', 'admin'), true)) {
        return null;
    }

    return array('id' => (int) $id, 'name' => $nom, 'email' => $email, 'role' => $role);
}

/**
 * Indique si une session contient un utilisateur connecté.
 */
function utilisateurConnecte(): bool
{
    $utilisateur = utilisateurCourant();
    return $utilisateur !== null && isset($utilisateur['id']);
}

/**
 * Indique si la personne connectée possède le rôle administrateur.
 */
function estAdministrateur(): bool
{
    $utilisateur = utilisateurCourant();
    return $utilisateur !== null && isset($utilisateur['role']) && $utilisateur['role'] === 'admin';
}

/**
 * Redirige vers la connexion lorsqu’une page nécessite une session membre.
 */
function exigerConnexion(): void
{
    if (!utilisateurConnecte()) {
        flash('Connectez-vous pour accéder à cette page.', 'error');
        header('Location: connexion.php');
        exit;
    }
}

/**
 * Protège une page réservée aux administrateurs.
 */
function exigerAdministrateur(): void
{
    exigerConnexion();
    if (!estAdministrateur()) {
        http_response_code(403);
        exit('Accès réservé à l’administration SPORTIFY.');
    }
}

/**
 * Crée ou retourne le jeton CSRF de la session actuelle.
 */
function jetonCsrf(): string
{
    if (!isset($_SESSION['jeton_csrf']) || !is_string($_SESSION['jeton_csrf'])) {
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

/**
 * Génère le champ caché à ajouter aux formulaires qui modifient des données.
 */
function champCsrf(): string
{
    return '<input type="hidden" name="jeton_csrf" value="'
        . htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Vérifie le jeton CSRF reçu avec une requête POST.
 */
function verifierCsrf(): bool
{
    $jetonRecu = isset($_POST['jeton_csrf']) && is_string($_POST['jeton_csrf'])
        ? $_POST['jeton_csrf']
        : '';
    return $jetonRecu !== ''
        && isset($_SESSION['jeton_csrf'])
        && is_string($_SESSION['jeton_csrf'])
        && hash_equals($_SESSION['jeton_csrf'], $jetonRecu);
}

/**
 * Arrête une requête POST dont le jeton CSRF est absent ou invalide.
 */
function exigerCsrf(): void
{
    if (!verifierCsrf()) {
        http_response_code(403);
        header('Content-Type: text/html; charset=utf-8');
        exit('<!doctype html><html lang="fr"><meta charset="utf-8"><title>Requête refusée</title><h1>Requête refusée</h1><p>Le formulaire a expiré. Revenez à la page précédente et réessayez.</p></html>');
    }
}

/**
 * Enregistre un message temporaire à afficher sur la page suivante.
 */
function flash(string $message, string $type = 'success'): void
{
    if (!in_array($type, array('success', 'error'), true)) {
        $type = 'success';
    }
    $_SESSION['flash'] = array('message' => $message, 'type' => $type);
}

/**
 * Retourne puis efface le message temporaire de la session.
 */
function lireFlash(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }
    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $message;
}
