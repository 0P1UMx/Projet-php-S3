# Journal de bord IA — SPORTIFY

Les contrôles ci-dessous sont ceux exécutés par Codex. Avant le dépôt, chaque membre doit relire le code, refaire les vérifications XAMPP et reformuler sa propre partie « Ce que j’ai appris ». Les dates indiquent la date de consignation; ajoutez séparément les missions antérieures si votre groupe doit aussi les journaliser.

## Entrée n° 1 — 16/12/2026 — Instructions du projet

- **Outil et mode :** Codex (conversation, mode chat).
- **Ma demande :** « Create it » après avoir demandé un fichier d’instructions projet.
- **Ce que l’IA a produit :** `AGENTS.md`, avec les règles SPORTIFY : PHP natif, XAMPP/MySQL, pages modulaires, contenu visible en français, sécurité PDO/CSRF, et explications adaptées à un étudiant.
- **Ce que j’ai vérifié :** Codex a relu le fichier créé et a pu en restituer les règles. L’étudiant doit refaire la vérification demandée par le cours en posant « Quelles sont les règles de ce projet ? ».
- **Ce que j’ai modifié ou refusé, et pourquoi :** Aucune règle du projet n’autorise Python ou un framework; le fichier précise de ne pas en ajouter.
- **Ce que j’ai appris :** À écrire personnellement après avoir relu `AGENTS.md` et vérifié que je peux expliquer au moins trois règles.

## Entrée n° 2 — 16/12/2026 — Complétion et fonctions PHP

- **Outil et mode :** GitHub Copilot (suggestion de complétion pour `tronquer()`), puis Codex (revue et correction en conversation).
- **Ma demande :** Revoir la suggestion Copilot pour `tronquer()`, la comparer aux exigences, puis ajouter `depuisQuand()` et des exemples de test.
- **Ce que l’IA a produit :** `tronquer()` et `depuisQuand()` dans `includes/fonctions.php`, plus les exemples de `test-fonctions.php`.
- **Ce que j’ai vérifié :** Codex a exécuté `php -l` sur les deux fichiers et `test-fonctions.php`. Sorties observées : `Probabilités…`, `Court`, `…`, un âge en minutes, un âge en heures, une date ancienne, `Date inconnue` et une date future. Le troisième cas a d’abord révélé que Copilot coupait un mot et dépassait la limite; la correction choisie garde les mots entiers et renvoie uniquement `…` si aucun mot entier ne tient.
- **Ce que j’ai modifié ou refusé, et pourquoi :** La suggestion Copilot initiale n’a pas été conservée telle quelle, car le test du mot sans espace prouvait qu’elle ne respectait pas la limite et coupait un mot.
- **Ce que j’ai appris :** À écrire personnellement après avoir expliqué pourquoi le caractère `…` doit compter dans la limite et ce que signifie le résultat `string(3)` de `var_dump()` en UTF-8.

## Entrée n° 3 — 16/12/2026 — Sécurisation et complétion de SPORTIFY

- **Outil et mode :** Codex (conversation, mode chat et édition du projet).
- **Ma demande :** « finish the whole, all of the things that the professor asks for » et fournir une explication complète de chaque étape.
- **Ce que l’IA a produit :** comptes membre/admin, hachage de mots de passe, CSRF, favoris privés, fiche produit, CRUD admin paginé, boîte de réception protégée, validation, requêtes préparées, schéma SQL complet, README, audit et ce journal.
- **Ce que j’ai vérifié :** Codex a contrôlé la syntaxe PHP et les fonctions de démonstration. Une revue statique a vérifié les usages de CSRF, les requêtes préparées, les clés étrangères et la pagination. L’import SQL dans une base vide et les parcours de navigateur restent à effectuer dans XAMPP, qui n’était pas démarré pendant cette revue.
- **Ce que j’ai modifié ou refusé, et pourquoi :** L’exemple du cours utilise des livres et `messages.php` n’existait pas dans SPORTIFY. Il a été adapté aux produits; `messages.php` affiche maintenant les messages de contact et est réservé aux administrateurs. Le site ne prétend pas envoyer des emails, traiter des paiements ou créer des commandes.
- **Ce que j’ai appris :** À compléter personnellement après avoir refait l’import et les scénarios de connexion, favoris, CSRF et administration. Ne pas conserver cette phrase telle quelle dans le dépôt final.

### Complément à l’entrée n° 3 — Explication et documentation

- **Documentation consultée par Codex :** le manuel PHP confirme que `PDOStatement::bindValue()` associe une valeur à un marqueur nommé ou positionnel et que le troisième argument peut préciser un type PDO. Dans SPORTIFY, `includes/requetes.php` passe `PDO::PARAM_INT` pour `LIMIT` et `OFFSET`. Source : [manuel PHP — PDOStatement::bindValue](https://www.php.net/manual/en/pdostatement.bindvalue.php).
- **Vérification personnelle encore à faire :** la consigne demandait d’écrire trois lignes expliquant d’abord `rechercherLivres()` avant de lire l’explication de l’assistant. Cette étape n’a pas été faite avant l’aide de Codex et ne peut pas être reconstituée honnêtement après coup. Écrivez maintenant, de mémoire et avec vos propres mots, trois lignes sur l’équivalent du projet (`rechercherProduits()`), puis comparez avec `EXAMEN-BLANC.md` et notez ce que vous aviez oublié.