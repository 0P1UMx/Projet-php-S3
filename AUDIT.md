# SPORTIFY — Audit de livraison

Date de la revue du 26 décembre 2026

## Périmètre

Pages PHP, base MySQL, comptes, catalogue, panier, recommandations, favoris, contact, administration et documentation.

## Import SQL vérifié

Le fichier [sql/base.sql](sql/base.sql) a été importé sans erreur dans une nouvelle base vide, sportify_test_import_20261226193230_7957, avec MariaDB de XAMPP.

Le contrôle effectué juste après l’import a donné 7 tables, 120 produits, 12 catégories, 5 clés étrangères et un compte de démonstration pour chacun des rôles administrateur et membre. Les essais suivants ont ajouté des données fictives à cette base de test. Elle a été conservée pour permettre de vérifier le résultat.

Le catalogue local sportify contenait 40 produits. Les 80 produits manquants et leurs associations ont été ajoutés sans remplacer les produits existants. Les anciens libellés de démonstration ont été actualisés uniquement lorsque la valeur locale correspondait encore au texte initial. Le contrôle final a trouvé 120 produits et aucune différence de champs produit ou de liens produit-sport avec le jeu de démonstration testé.

## Contrôles PHP et parcours

- Les 24 fichiers PHP passent la vérification de syntaxe avec PHP de XAMPP.
- Les exemples de tronquer() et depuisQuand() ont été exécutés avec des textes accentués et plusieurs cas de dates.
- Sur une copie temporaire reliée à la base de test, le serveur PHP a servi les pages d’accueil, catalogue, présentation, contact, connexion, inscription et fiche produit.
- L’inscription, la déconnexion et la reconnexion d’un membre ont réussi. Un membre a reçu un refus en ouvrant l’administration.
- L’ajout et le retrait d’un favori, la recherche, le panier, les recommandations et le formulaire de contact ont été vérifiés.
- L’administration a permis la connexion, la pagination, la consultation des messages ainsi que l’ajout, la modification et la suppression d’un produit de test.
- Les valeurs d’un formulaire de contact invalide ont été conservées. Une action sans jeton CSRF a été refusée.
- Une exception de test a affiché une page générique sans détail technique.
- Les pages d’accueil, connexion et inscription du site XAMPP local ont répondu avec un statut HTTP 200.

## Mesures présentes

- Les requêtes utilisent PDO et des paramètres préparés.
- Les affichages dynamiques utilisent la fonction e() ou une conversion numérique adaptée.
- Les formulaires de modification vérifient un jeton CSRF et les pages d’administration vérifient le rôle.
- Les mots de passe sont hachés avec password_hash() et vérifiés avec password_verify().
- Les favoris sont associés à l’identifiant de la session. Les clés étrangères retirent les liens lors de la suppression d’un produit.
- Les erreurs techniques non traitées sont enregistrées dans le journal PHP et une réponse générique est affichée au visiteur.

## Limites

Les contrôles réalisés couvrent les parcours décrits et les cas indiqués. Ils ne constituent pas un audit exhaustif de sécurité ni une vérification sur chaque ordinateur du groupe. Les photos et polices externes nécessitent une connexion Internet. Le panier reste en session et aucun paiement ou envoi de courriel n’est intégré.

Chaque membre doit encore vérifier l’installation sur son poste, relire le code et compléter ses observations personnelles dans [JOURNAL-IA.md](JOURNAL-IA.md).