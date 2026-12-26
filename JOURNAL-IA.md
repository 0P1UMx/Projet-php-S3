# Journal de bord IA — SPORTIFY

Les contrôles indiqués ci-dessous ont été exécutés par Codex. Les phrases « Ce que j’ai appris » sont des propositions à relire et à adapter par Omar, Ismail, Ikram et Safaa. Chaque membre doit vérifier qu’elles correspondent à ce qu’il a compris et fait. Les dates indiquent la date de consignation. Ajoutez séparément les missions antérieures si votre groupe doit aussi les journaliser.

## Entrée n° 1 — 16/12/2026 — Instructions du projet

- **Outil et mode :** Codex (conversation, mode chat).
- **Ma demande :** « Create it » après avoir demandé un fichier d’instructions projet.
- **Ce que l’IA a produit :** `AGENTS.md`, avec les règles SPORTIFY : PHP natif, XAMPP/MySQL, pages modulaires, contenu visible en français, sécurité PDO/CSRF, et explications adaptées à un étudiant.
- **Ce que j’ai vérifié :** Codex a relu le fichier créé et a pu en restituer les règles. L’étudiant doit refaire la vérification demandée par le cours en posant « Quelles sont les règles de ce projet ? ».
- **Ce que j’ai modifié ou refusé, et pourquoi :** Aucune règle du projet n’autorise Python ou un framework; le fichier précise de ne pas en ajouter.
- **Ce que j’ai appris :** J’ai appris que le fichier `AGENTS.md` aide à garder les mêmes règles dans tout le projet. Il précise les outils à utiliser et explique comment organiser les fichiers PHP.

## Entrée n° 2 — 16/12/2026 — Complétion et fonctions PHP

- **Outil et mode :** GitHub Copilot (suggestion de complétion pour `tronquer()`), puis Codex (revue et correction en conversation).
- **Ma demande :** Revoir la suggestion Copilot pour `tronquer()`, la comparer aux exigences, puis ajouter `depuisQuand()` et des exemples de test.
- **Ce que l’IA a produit :** `tronquer()` et `depuisQuand()` dans `includes/fonctions.php`, plus les exemples de `test-fonctions.php`.
- **Ce que j’ai vérifié :** Codex a exécuté `php -l` sur les deux fichiers et `test-fonctions.php`. Sorties observées : `Probabilités…`, `Court`, `…`, un âge en minutes, un âge en heures, une date ancienne, `Date inconnue` et une date future. Le troisième cas a d’abord révélé que Copilot coupait un mot et dépassait la limite; la correction choisie garde les mots entiers et renvoie uniquement `…` si aucun mot entier ne tient.
- **Ce que j’ai modifié ou refusé, et pourquoi :** La suggestion Copilot initiale n’a pas été conservée telle quelle, car le test du mot sans espace prouvait qu’elle ne respectait pas la limite et coupait un mot.
- **Ce que j’ai appris :** J’ai appris que `mb_strlen()` et `mb_substr()` sont utiles pour les textes avec des accents. La fonction `tronquer()` garde les mots entiers et compte aussi le caractère « … » dans la limite.

## Entrée n° 3 — 16/12/2026 — Sécurisation et complétion de SPORTIFY

- **Outil et mode :** Codex (conversation, mode chat et édition du projet).
- **Ma demande :** « finish the whole, all of the things that the professor asks for » et fournir une explication complète de chaque étape.
- **Ce que l’IA a produit :** comptes membre/admin, hachage de mots de passe, CSRF, favoris privés, fiche produit, CRUD admin paginé, boîte de réception protégée, validation, requêtes préparées, schéma SQL complet, README, audit et ce journal.
- **Ce que j’ai vérifié :** Codex a contrôlé la syntaxe PHP et les fonctions de démonstration. Une revue statique a vérifié les usages de CSRF, les requêtes préparées, les clés étrangères et la pagination. L’import SQL dans une base vide et les parcours de navigateur restent à effectuer dans XAMPP, qui n’était pas démarré pendant cette revue.
- **Ce que j’ai modifié ou refusé, et pourquoi :** L’exemple du cours utilise des livres et `messages.php` n’existait pas dans SPORTIFY. Il a été adapté aux produits; `messages.php` affiche maintenant les messages de contact et est réservé aux administrateurs. Le site ne prétend pas envoyer des emails, traiter des paiements ou créer des commandes.
- **Ce que j’ai appris :** J’ai appris que PDO permet de relier PHP à MySQL. Les requêtes préparées aident à protéger les données. Les sessions gardent le panier et les jetons CSRF protègent les formulaires qui modifient des données.

### Complément à l’entrée n° 3 — Explication et documentation

- **Documentation consultée par Codex :** le manuel PHP confirme que `PDOStatement::bindValue()` associe une valeur à un marqueur nommé ou positionnel et que le troisième argument peut préciser un type PDO. Dans SPORTIFY, `includes/requetes.php` passe `PDO::PARAM_INT` pour `LIMIT` et `OFFSET`. Source : [manuel PHP — PDOStatement::bindValue](https://www.php.net/manual/en/pdostatement.bindvalue.php).
- **Vérification personnelle encore à faire :** la consigne demandait d’écrire trois lignes expliquant d’abord `rechercherLivres()` avant de lire l’explication de l’assistant. Cette étape n’a pas été faite avant l’aide de Codex et ne peut pas être reconstituée honnêtement après coup. Écrivez maintenant, de mémoire et avec vos propres mots, trois lignes sur l’équivalent du projet (`rechercherProduits()`), puis comparez avec `EXAMEN-BLANC.md` et notez ce que vous aviez oublié.

## Entrée n° 4 — 26/12/2026 — Mise en ligne et réparation de la base

Cette entrée consigne les actions précédentes dont la date exacte n’a pas été notée ici.

- **Outil et mode** — Codex en conversation et édition du projet.
- **Ma demande** — Ajouter SPORTIFY au dépôt GitHub existant, puis corriger les erreurs de connexion et d’inscription.
- **Ce que l’IA a produit** — Le projet a été ajouté au dépôt Projet-php-S3 sur main. Les tables users, favorites et contact_inquiries manquantes ont été ajoutées à la base locale.
- **Ce qui a été vérifié** — Les pages de connexion et d’inscription ont répondu après la création des tables. Le catalogue existant a été conservé.
- **Choix effectués** — Les tables ont été ajoutées à la base existante sans réimporter tout le catalogue.
- **Ce que j’ai appris** — J’ai appris qu’une page de connexion peut afficher une erreur si une table manque. Il faut vérifier la structure de la base et les noms des tables utilisés dans le code PHP.

## Entrée n° 5 — 26/12/2026 — Finalisation du rendu

- **Outil et mode** — Codex en conversation et édition du projet.
- **Ma demande** — Corriger les points possibles de la checklist du professeur et expliquer les tâches restantes.
- **Ce que l’IA a produit** — README selon le modèle fourni, .gitignore complété, import SQL sélectionnable dans une base vide, compte membre de démonstration, configuration locale facultative et messages d’erreur génériques.
- **Ce qui a été vérifié** — Import dans une base vide, syntaxe PHP, parcours de compte et d’administration sur une copie isolée, panier, favoris, contact, recommandations et refus d’une action sans jeton. Les résultats détaillés figurent dans AUDIT.md.
- **Choix effectués** — Les produits manquants ont été ajoutés à la base locale. Les anciens libellés ont été actualisés lorsque leur valeur correspondait au texte initial. Les comptes et messages personnels n’ont pas été exportés dans Git.
- **Ce que j’ai appris** — J’ai appris à quoi sert le fichier SQL. Il permet de créer les tables et d’ajouter des données de test. Le README aide une autre personne à installer le projet et à le vérifier.

## Entrée n° 6 — 26/12/2026 — Images du catalogue

- **Outil et mode** — Codex, conversation et modification du projet.
- **Ma demande** — Corriger les images manquantes et répétées des produits.
- **Ce que l’IA a produit** — 120 illustrations SVG locales, des chemins d’images mis à jour dans les exports SQL, une migration ciblée pour la base existante et une image de remplacement en cas d’échec. Le formulaire d’administration accepte aussi les chemins locaux.
- **Ce qui a été vérifié par Codex** — Les fichiers PHP modifiés passent `php -l`. Les 120 SVG ont été analysés comme XML et leurs empreintes sont distinctes. La mise à jour ciblée a été appliquée à la base locale, puis les 120 chemins ont été comptés. Apache a répondu avec les pages et les images sélectionnées.
- **Choix effectués** — Les photos libres trouvées montraient parfois des scènes ou du matériel inadapté. Des illustrations originales ont été retenues pour garder une représentation cohérente et disponible hors ligne.
- **Ce que j’ai appris** — J’ai appris que les images peuvent être stockées dans le projet. La base garde le chemin de chaque image. Si une image ne charge pas, le site peut afficher une image de remplacement.
