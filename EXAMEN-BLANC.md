# Examen blanc — SPORTIFY

Ce support aide à réviser le projet. Essayez de répondre sans regarder la correction, puis comparez avec le code réel.

## Comprendre le projet

### 1. Comment les fichiers communiquent-ils ?

Une page racine comme `catalogue.php` charge `includes/config.php` avec `require_once`. La configuration démarre la session et ouvre la connexion PDO. La page charge ensuite les données avec `includes/donnees.php`, puis utilise les fonctions de `includes/fonctions.php`. `includes/header.php` et `includes/footer.php` fournissent le cadre HTML partagé. Les pages d’administration utilisent aussi `includes/session.php`, `includes/validation.php` et `includes/requetes.php` selon leur besoin.

### 2. Expliquer `rechercherProduits()`

Dans `includes/fonctions.php`, cette fonction reçoit la liste des produits, le texte cherché et la catégorie choisie. Elle retire les espaces au début et à la fin du texte recherché, puis parcourt les produits avec `foreach`. `mb_stripos()` cherche le texte sans tenir compte des majuscules et sait traiter les accents UTF-8. Une condition vérifie le nom et une autre la catégorie. Le produit est ajouté au tableau de résultats uniquement si les deux conditions correspondent. La fonction retourne ce nouveau tableau.

La recherche s’effectue sur les produits déjà lus depuis MySQL. Elle ne construit donc pas une requête SQL. Les requêtes qui lisent ou modifient directement les données sont regroupées dans `includes/requetes.php` et utilisent PDO préparé.

### 3. Pourquoi `bindValue()` et `PDO::PARAM_INT` dans la pagination ?

`bindValue(':limite', $limite, PDO::PARAM_INT)` associe la valeur entière `$limite` au marqueur `:limite` de la requête préparée. `OFFSET` est lié de la même façon. Cela garde les données séparées du texte SQL et indique à PDO le type entier attendu. Les numéros de page sont validés avant le calcul de ces valeurs.

## Questions courtes avec réponses

1. **Pourquoi utiliser `require_once` ?** Pour charger un fichier partagé une seule fois pendant la requête, par exemple la connexion PDO.
2. **Où est conservé le panier ?** Dans `$_SESSION['panier']`, donc il reste disponible pendant la navigation du même visiteur.
3. **Pourquoi utiliser une requête préparée ?** Pour garder les valeurs reçues séparées du code SQL et réduire le risque d’injection SQL.
4. **Pourquoi appeler `e()` avant d’afficher une valeur ?** Elle applique `htmlspecialchars()` pour afficher le texte comme du texte et éviter qu’un contenu soit interprété comme HTML.
5. **Comment le site vérifie un mot de passe ?** Il stocke un hachage créé avec `password_hash()` et vérifie la saisie avec `password_verify()`.
6. **Pourquoi une clé primaire composée dans `favorites` ?** La paire `(user_id, product_id)` ne peut apparaître qu’une seule fois pour empêcher un doublon.
7. **Pourquoi ne pas mettre l’identifiant du membre dans le formulaire favori ?** L’identifiant vient de la session authentifiée; l’utilisateur ne peut donc pas choisir le compte à modifier.
8. **Quel est le lien un-à-plusieurs ?** Une catégorie peut contenir plusieurs produits. `products.category_id` référence `categories.id` par une clé étrangère.
9. **Que fait une transaction dans `enregistrerProduit()` ?** Elle enregistre le produit et ses associations sport ensemble; si une étape échoue, les changements sont annulés.
10. **Le formulaire de contact envoie-t-il un email ?** Non. Il enregistre un message en base, que l’administrateur consulte sur `messages.php`.

## Exercices pratiques corrigés

### Exercice 1 — Limiter chaque article du panier à 20 unités

**À faire :** Trouvez les contrôles côté PHP et le champ HTML de quantité. Expliquez pourquoi changer seulement `max="99"` ne suffit pas.

**Correction :** Dans `includes/fonctions.php`, modifiez la limite de `ajouterAuPanier()` (`$quantite >= 99`) en 20. Dans `mettreAJourPanier()`, remplacez `min($quantite, 99)` par `min($quantite, 20)`. Dans `nombreArticlesPanier()`, remplacez également le plafond 99 par 20. Dans `catalogue.php`, remplacez `max="99"` par `max="20"`. Le navigateur améliore l’interface; le contrôle PHP impose la règle même si la requête est envoyée manuellement.

### Exercice 2 — Limiter l’objet du formulaire de contact à 120 caractères

**À faire :** Synchronisez la validation PHP et la limite affichée par le navigateur.

**Correction :** Dans `includes/validation.php`, remplacez `{1,140}` par `{1,120}` pour l’objet et corrigez le message d’erreur. Dans `contact.php`, remplacez `maxlength="140"` par `maxlength="120"`. La colonne MySQL peut rester en `VARCHAR(140)` : elle accepte les valeurs plus courtes sans changement de schéma.

### Exercice 3 — Décrire un ajout aux favoris

**À faire :** Expliquez le chemin du clic sur « Ajouter aux favoris » jusqu’au retour à la fiche produit.

**Correction :** Le formulaire envoie un POST à `produit.php` avec un jeton CSRF et une action. La page exige une connexion, vérifie le jeton, puis prend l’identifiant du membre dans la session. `ajouterFavori()` envoie un `INSERT IGNORE` avec une requête préparée. La clé primaire composée empêche les doublons. Enfin, la page redirige vers la fiche; le prochain affichage détecte le favori et propose de le retirer.

### Exercice 4 — Sécuriser une suppression de produit

**À faire :** Citez les contrôles avant que l’administrateur puisse supprimer un produit.

**Correction :** `admin-produit-supprimer.php` exige d’abord le rôle administrateur, refuse les méthodes autres que POST, appelle `exigerCsrf()`, valide l’identifiant entier, puis passe cet identifiant à `supprimerProduit()`, qui utilise une requête préparée. La page de liste demande aussi une confirmation dans l’interface. Les clés étrangères suppriment les associations sport et favoris rattachés au produit.

## Vérifications à refaire dans XAMPP

Après avoir démarré Apache et MySQL, importez uniquement `sql/base.sql` dans phpMyAdmin. Testez inscription/connexion, panier, recherche, formulaire de contact, recommandations, favoris avec deux comptes, protection CSRF et CRUD/pagination administrateur. Les sorties de tests déjà exécutés par Codex sont indiquées dans `AUDIT.md`; l’import SQL et les parcours navigateur restent à confirmer localement.