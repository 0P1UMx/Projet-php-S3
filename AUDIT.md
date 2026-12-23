# SPORTIFY — audit de livraison

Date de la revue : 16/12/2026

## Périmètre contrôlé

Pages PHP, connexion PDO, requêtes SQL, comptes, favoris, panier de session, formulaires, routes d’administration, import SQL, documentation et tests des fonctions `tronquer()` et `depuisQuand()`.

## Vérifications effectuées

- Vérification de syntaxe PHP avec `php -l` sur les pages et les fichiers inclus.
- Exécution de `test-fonctions.php` : texte accentué, texte plus court que la limite, mot unique trop long, âge en minutes/heures, date ancienne, date invalide et date future.
- Revue statique des requêtes : les valeurs variables passent par PDO préparé; `LIMIT` et `OFFSET` sont liés comme entiers.
- Revue statique des relations SQL : catégories-produits en 1-N; favoris et sports reliés par des clés étrangères; suppression en cascade des liens favoris et sportifs.
- Revue des formulaires qui modifient des données : jeton CSRF vérifié côté serveur; changements de panier et favoris rattachés au membre/session approprié.

## Résultat de la revue de sécurité

- Les mots de passe des membres sont créés avec `password_hash()` et contrôlés avec `password_verify()`.
- Le rôle administrateur est attribué uniquement par la base; le formulaire d’inscription ne reçoit pas de champ de rôle.
- Les pages d’administration et la boîte de réception exigent une session administrateur.
- Le propriétaire des favoris est déterminé à partir de la session, jamais d’un champ de formulaire.
- Les valeurs dynamiques affichées sont échappées avec `e()`/`htmlspecialchars()`.
- La suppression de produit est une requête POST protégée par CSRF, avec confirmation dans l’interface.
- Les messages de contact sont enregistrés en base et ne prétendent pas être envoyés par email.

## Limites restantes avant dépôt

- Apache et MySQL n’étaient pas à l’écoute sur les ports locaux lors de la revue. L’import dans une base vide, la connexion avec les comptes, les scénarios CSRF et les parcours navigateur doivent encore être vérifiés dans XAMPP.
- Le compte administrateur et son mot de passe sont des identifiants de démonstration imposés par la consigne. Ils sont réservés à l’environnement local de correction.
- Le site ne propose pas de commande, paiement, suivi de stock unitaire ni envoi de mail. Ces fonctions ne sont pas annoncées comme actives.
- Les photos et polices sont chargées depuis des services externes et nécessitent une connexion internet.
- L’étudiant doit relire l’implémentation, compléter sa réflexion personnelle dans `JOURNAL-IA.md`, importer `sql/base.sql` dans une base vide et réaliser la checklist du README avant le dépôt.

## Vérification documentaire et dernière correction

Le manuel PHP a été consulté pour `PDOStatement::bindValue()` : il décrit le lien entre la valeur fournie et un marqueur de requête préparée, ainsi que le paramètre de type PDO. Référence : [manuel PHP — PDOStatement::bindValue](https://www.php.net/manual/en/pdostatement.bindvalue.php). La balise `<main>` partagée a aussi été corrigée afin qu’elle englobe le contenu de chaque page jusqu’au pied de page.
## Derniers résultats locaux

- Les 23 fichiers PHP passent `php -l` avec le PHP fourni par XAMPP.
- `test-fonctions.php` affiche les résultats attendus pour les exemples imposés et les dates; un test direct supplémentaire confirme le comportement avec des espaces répétés.
- Le script SQL contient 120 produits, 12 catégories, 10 sports et 143 associations produit-sport. `database.sql` et `sql/base.sql` ont le même SHA-256.
- Aucun appel direct à `PDO::query()` n’a été trouvé; les requêtes PHP passent par `prepare()` et `execute()`.
- Aucun fichier Python n’est présent dans le projet.
- Apache et MySQL ne sont pas en écoute localement pendant cette vérification; le test d’import et les scénarios navigateur ne sont donc pas certifiés.
## Dernier contrôle des formulaires et sessions

- Le formulaire de contact utilise maintenant POST/Redirect/GET après enregistrement; actualiser la page de succès ne renvoie pas une deuxième fois le même message.
- `utilisateurCourant()` vérifie la forme des données de session avant de les utiliser dans l’en-tête et les contrôles d’accès.
- La page de modification refuse les identifiants non textuels ou invalides au lieu de les interpréter comme une création.