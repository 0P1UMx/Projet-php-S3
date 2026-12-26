# SPORTIFY — Boutique sportive

SPORTIFY est une boutique de matériel et de vêtements de sport destinée aux visiteurs qui souhaitent trouver des équipements adaptés à leur pratique.

## Équipe

**Membres du groupe** — Omar, Ismail, Ikram et Safaa.

Nous avons travaillé ensemble sur SPORTIFY. Le travail du groupe comprend la création des pages PHP, la gestion de la base MySQL, la présentation du site et la vérification des fonctionnalités. Nous partageons nos idées et nous relisons le projet pour pouvoir l’expliquer à la soutenance.

## Fonctionnalités

- **Visiteur** — consulter le catalogue, rechercher et filtrer les produits, utiliser le panier et recevoir des suggestions selon le sport, l’objectif, le terrain et le budget.
- **Membre connecté** — retrouver et retirer ses favoris, gérer son panier et envoyer un message de contact.
- **Administrateur** — consulter les messages, ajouter, modifier, masquer et supprimer des produits. La liste des produits est paginée.

Le panier est conservé dans la session PHP. Les recommandations sont calculées à partir des réponses de la visite. Le formulaire de contact enregistre un message consultable par l’administrateur. Aucun envoi de courriel ni paiement n’est intégré.

## Installation (XAMPP)

1. Copier le dossier du projet dans le dossier htdocs de XAMPP.
2. Démarrer Apache et MySQL dans le panneau XAMPP.
3. Ouvrir [phpMyAdmin](http://localhost/phpmyadmin), créer la base **sportify** avec l’interclassement **utf8mb4_unicode_ci**, puis sélectionner cette base.
4. Dans l’onglet **Importer**, choisir [sql/base.sql](sql/base.sql) et lancer l’import. Le fichier utilise la base sélectionnée.
5. Vérifier la connexion dans [includes/config.php](includes/config.php). Avec les paramètres XAMPP habituels, aucun changement n’est nécessaire. Si les identifiants diffèrent, copier [includes/config.exemple.php](includes/config.exemple.php) vers includes/config.local.php et renseigner les valeurs locales. Ce fichier local est ignoré par Git.
6. Ouvrir [http://localhost/devweb/projet/](http://localhost/devweb/projet/) si le dossier porte ce chemin. Adapter l’adresse au nom du dossier installé.

Pour essayer un import dans une base vide, créer par exemple **test_import**, la sélectionner et importer le même fichier. Éviter de réimporter le fichier dans une base contenant des modifications utiles, car les données de démonstration peuvent être mises à jour.

Le fichier [database.sql](database.sql) est une copie de compatibilité de base.sql. Un seul import suffit.

### Mettre à jour les images d’une base existante

Les 120 illustrations du catalogue sont enregistrées dans `images/products/` et fonctionnent sans connexion Internet. Pour une base déjà installée, sélectionnez `sportify` dans phpMyAdmin, puis importez [sql/update-product-images.sql](sql/update-product-images.sql). Ce script remplace uniquement les liens d’images d’origine qui n’ont pas été modifiés. Il conserve les produits, comptes et messages existants. Il n’est pas nécessaire de réimporter `base.sql`.

Dans l’administration, le champ image accepte une URL HTTP(S) ou le chemin d’un fichier local existant dans `images/products/`. Si une image distante ne charge pas, une illustration de remplacement apparaît.

## Comptes de test

| Rôle | Email | Mot de passe |
| --- | --- | --- |
| Administrateur | admin@sportify.ma | SportifyAdmin2026! |
| Membre | membre@sportify.ma | SportifyMembre2026! |

Ces comptes sont réservés à la démonstration locale du projet.

## Structure de la base de données

- **categories** — catégories du catalogue. Une catégorie possède plusieurs produits.
- **products** — produits, prix en dirhams, descriptions et disponibilité. La clé category_id référence une catégorie.
- **sports** — disciplines proposées dans le questionnaire.
- **product_sports** — associations entre produits et sports.
- **users** — comptes membres et administrateurs.
- **favorites** — associations entre membres et produits favoris.
- **contact_inquiries** — messages reçus depuis le formulaire de contact.

Les clés étrangères relient les tables. La suppression d’un produit retire aussi ses associations sport et favoris.

## Sécurité

Les pages utilisent PDO et des requêtes préparées. Les entrées sont validées côté serveur et les valeurs affichées passent par la fonction e(). Les formulaires qui modifient des données utilisent un jeton CSRF. Les pages de gestion vérifient le rôle administrateur. Les mots de passe sont hachés avec password_hash(). Voir [AUDIT.md](AUDIT.md) pour les contrôles effectués et les limites.

## Usage de l’IA

GitHub Copilot a proposé une première version de tronquer(). Codex a aidé à développer les fonctionnalités, la base de données, la documentation et les vérifications décrites dans [JOURNAL-IA.md](JOURNAL-IA.md). Chaque membre doit relire le code, compléter ses observations personnelles et pouvoir expliquer les choix du projet.

## Organisation et révision

Les pages PHP chargent la configuration, les données et les fonctions nécessaires. Les éléments communs se trouvent dans includes/ et les styles dans [css/style.css](css/style.css). Les requêtes de gestion sont regroupées dans includes/requetes.php. Les validations partagées se trouvent dans includes/validation.php.

[EXAMEN-BLANC.md](EXAMEN-BLANC.md) propose des questions et exercices corrigés. [AGENTS.md](AGENTS.md) décrit les règles du projet. Les illustrations du catalogue sont locales. Les polices et certaines images de présentation externes nécessitent une connexion à Internet.

## Vérification

L’import et les parcours vérifiés sont détaillés dans [AUDIT.md](AUDIT.md). Après installation, vérifier aussi sur chaque poste les comptes de test, la recherche, le panier, les recommandations, les favoris, le contact et la gestion des produits.

Les modifications faites dans MySQL depuis l’administration ne mettent pas à jour automatiquement le fichier SQL du dépôt. Avant le rendu, vérifier que les données de test à partager sont à jour et exclure les données personnelles.

## Préparation du rendu

Le point d’étape était prévu le 25 décembre. Pour le rendu du 26 décembre à 23 h 59, répartir les tâches ci-dessous entre les membres du groupe. Les responsables restent à renseigner.

| Tâche | Responsable |
| --- | --- |
| Vérifier l’installation sur un autre poste et la connexion | À attribuer |
| Relire le code et compléter les observations du journal IA | Chaque membre |
| Vérifier le dépôt en navigation privée et les contributions | À attribuer |
| Préparer la démonstration de deux minutes et le dépôt sur Classroom | À attribuer |

Le message sur Classroom doit contenir le nom du groupe, les noms des membres, une phrase sur SPORTIFY, le lien GitHub et les identifiants du compte administrateur de test. Un seul membre dépose le message.

Chaque membre doit utiliser son propre compte GitHub pour ses contributions, puis synchroniser son travail. Ajoutez les noms de famille à la section Équipe si le professeur les demande.
