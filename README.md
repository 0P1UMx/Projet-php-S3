# SPORTIFY — Sports equipment shop

SPORTIFY is a beginner-friendly PHP/MySQL university project for XAMPP. The storefront is in French and includes a 120-product catalogue, a sport-and-goal recommendation form, a session cart, registration and login, product favorites, a contact form, and protected administration pages.

## Setup with XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel. If Windows blocks MySQL, start the panel as administrator and check that another MySQL service is not already using port 3306.
2. Open [phpMyAdmin](http://localhost/phpmyadmin), choose **Import**, select `sql/base.sql`, and run it. This creates the `sportify` database, its tables, sample data, and a test administrator. The import uses `CREATE TABLE IF NOT EXISTS`, upserts, and `INSERT IGNORE`; it does not drop tables.
3. Open [http://localhost/devweb/projet/](http://localhost/devweb/projet/).
4. XAMPP’s default MySQL user is `root` with an empty password. If you changed it, edit the PDO credentials in `includes/config.php`.

The root-level `database.sql` is kept in sync for compatibility with the earlier setup instructions. Import **one** SQL file, not both.

### Test administrator

- Email: `admin@sportify.ma`
- Password: `SportifyAdmin2026!`

This is a local correction/demo account. Do not use these credentials on a public server. New registrations always receive the `member` role; the registration form cannot create an administrator.

## What is stored where

- **MySQL:** products, prices, descriptions, availability, categories, sports, product-to-sport links, user accounts, favorites, and contact messages.
- **PHP files:** page text and presentation. These do not change as users shop.
- **PHP session:** the temporary cart, login state, CSRF token, and one-time notices. The cart is not a database order because checkout and payment are not implemented.
- **Recommendation form:** answers are validated and used to rank products for that request; answers are not stored.

The schema has seven tables. `categories` → `products` is a one-to-many relation. `products` ↔ `sports` uses `product_sports`. `users` ↔ `products` uses `favorites`, whose composite primary key prevents duplicate favorites and whose cascading foreign keys clean up links when an account or product is deleted.

## Main files

| File | Responsibility |
| --- | --- |
| `index.php` | Home page, featured products, categories, and sport finder. |
| `catalogue.php` | Search and category filters, product cards, and session cart actions. |
| `produit.php` | Product details, add-to-cart, and add/remove favorite actions. |
| `conseils.php` | Validates finder answers and ranks products by sport, goal, setting, and budget. |
| `apropos.php` | Presents SPORTIFY mission and values. |
| `mes-favoris.php` | Login-protected list and removal of the current member’s favorites. |
| `inscription.php`, `connexion.php`, `deconnexion.php` | Account creation, password verification, and safe logout. |
| `admin-produits.php` | Administrator-only, paginated product list. |
| `admin-produit.php`, `admin-produit-supprimer.php` | Administrator-only product create, edit, and delete. |
| `messages.php` | Administrator-only contact inbox; previews use `tronquer()` and timestamps use `depuisQuand()`. |
| `contact.php` | Validates and stores contact messages. It does not send email. |
| `includes/config.php` | Session cookie settings, store constants, and PDO connection. |
| `includes/session.php` | Login state, role checks, CSRF tokens, and one-time flash messages. |
| `includes/validation.php` | Server-side contact and product validation. |
| `includes/requetes.php` | Prepared queries for product details, favorites, pagination, and CRUD. |
| `includes/donnees.php` | Loads catalogue, category, and sport data from MySQL. |
| `includes/fonctions.php` | Escaping, product cards/search, cart helpers, text truncation, and date formatting. |
| `includes/header.php`, `includes/footer.php` | Shared navigation, account links, cart count, notices, and footer. |
| `css/style.css` | Responsive styling for storefront, account pages, favorites, and administration. |
| `test-fonctions.php` | Small command-line examples for `tronquer()` and `depuisQuand()`. |
| `sql/base.sql` | Complete importable schema, 120 products, and administrator test account. |
| `database.sql` | Compatibility copy of the complete SQL import. Import only one SQL file. |
| `contact_inquiries.sql` | Optional table-only setup for an existing database; not needed for a fresh import. |
| `AGENTS.md` | Project instructions and coding conventions for AI-assisted changes. |
| `JOURNAL-IA.md` | Draft log of AI-assisted work; each student must verify and personalize the reflection. |
| `AUDIT.md` | Security and delivery review, including checks that still require XAMPP. |
| `EXAMEN-BLANC.md` | Project explanations, practice questions, and solved coding exercises. |
| `.gitignore` | Excludes local temporary files and generated dependencies from Git. |

## How the files work together

Pages load `includes/config.php` first. It starts the session, loads the session helpers, then connects to MySQL through PDO. Pages that need catalogue data load `includes/donnees.php`; reusable output, search, and cart functions come from `includes/fonctions.php`.

For a cart action, a product form sends a product ID and CSRF token by POST. `catalogue.php` checks the token and product ID, changes the session cart, then redirects. For account forms, PHP validates the submitted values, uses a prepared query, and stores only the account ID, name, email, and role in the session. Passwords are stored with `password_hash()` and checked with `password_verify()`.

Favorite actions require a logged-in member and a valid CSRF token. The user ID comes from the session, not from the form. SQL also prevents duplicate favorites. Product administration requires the `admin` role, uses prepared statements, and saves product details and sport links in a transaction.

## Important PHP ideas for the examination

- **`require_once`:** loads shared files, such as `config.php`, once per request.
- **PDO and prepared statements:** `connexion.php` binds the email as a value; `admin-produits.php` binds `LIMIT` and `OFFSET` as integers with `PDO::PARAM_INT`.
- **GET and POST:** catalogue filters and page numbers use GET. Cart, contact, login, favorite, and administration actions use POST.
- **Sessions:** `$_SESSION['panier']` survives navigation; `$_SESSION['utilisateur']` holds the logged-in user’s identity and role.
- **Conditions and validation:** `if` checks request method, identifiers, password, role, and form errors before a change is saved.
- **Arrays and loops:** `$produits`, `$categories`, `$sports`, and form values are arrays; `foreach` displays products, sports, and errors.
- **Escaping:** `e()` calls `htmlspecialchars()` before dynamic values are placed in HTML.
- **Transactions:** `enregistrerProduit()` updates one product and its sport links together; if a query fails, it rolls the changes back.
- **CSRF:** forms that change data include `champCsrf()`; `exigerCsrf()` rejects a missing or invalid token with HTTP 403.
- **Foreign keys:** deleting a product removes its sport and favorite links automatically.

### Read the product search and pagination code

The course names `rechercherLivres()` and `filtresLivres()`, which belong to its bookstore example. SPORTIFY’s equivalent is `rechercherProduits()` in `includes/fonctions.php`:

1. It receives the product array, search text, and selected category.
2. It trims the search text so extra spaces at the beginning/end do not affect a match.
3. A `foreach` loop examines each product. `mb_stripos()` checks the name without case sensitivity and supports French accents; an empty search matches every name.
4. A second condition checks the category, or accepts every category when the category filter is empty.
5. Only products matching both conditions are appended to `$resultats`; the function returns that new array.

This search filters the product array already loaded from MySQL; it does not build SQL. `bindValue()` is used in `includes/requetes.php` for the database pagination and integer product IDs. For example, `bindValue(':limite', $limite, PDO::PARAM_INT)` tells PDO that the value is an integer. The query uses placeholders for values instead of joining user input into SQL.

### Short practice exam with answers

1. **Why use `password_hash()`?** It stores a one-way password hash, not the original password. Login checks it with `password_verify()`.
2. **How does the cart persist?** The POST handler updates `$_SESSION['panier']`; the browser sends the session cookie on later page requests.
3. **Why is the user ID not sent in the favorite form?** It is read from the authenticated session, so a member cannot submit another member’s ID.
4. **How does pagination avoid SQL injection?** Page numbers are validated as integers, and the query binds `LIMIT` and `OFFSET` with `PDO::PARAM_INT`.
5. **How are duplicate favorites prevented?** The favorites table uses `(user_id, product_id)` as its primary key, and insertion uses `INSERT IGNORE`.
6. **What does `e()` protect against?** It escapes HTML special characters so database or submitted text is displayed as text rather than interpreted as markup.
7. **How are contact messages delivered?** They are stored in MySQL and shown only on the administrator-protected `messages.php` page. The site does not send email.
8. **What happens when an admin deletes a product?** The prepared `DELETE` removes the product; foreign keys cascade to its sport and favorite links.

## Verification checklist

- Import `sql/base.sql` into an empty database in phpMyAdmin.
- Register a member, log out, then sign in again.
- Open a product, add it to favorites, refresh the page, and remove it. Test with a second member to confirm favorites are private.
- Submit a favorite or cart action without a CSRF token; it should return HTTP 403.
- Add, edit, hide, and delete a product as admin; confirm the product list paginates.
- Delete a product that is favorited and confirm deletion succeeds and removes the favorite link.
- Submit an invalid and a valid contact form; check messages in the admin inbox.
- Try the sport finder and compare recommendations for different answers.
- Run `C:\xampp\php\php.exe test-fonctions.php` and confirm the examples display.

The PHP syntax and helper examples were checked during development. The live SQL import, browser flows, and CSRF scenarios still need to be run in XAMPP before submission because Apache and MySQL were not running during the local verification pass.

## Usage of AI

Codex was used to review the existing SPORTIFY project, implement the account/favorite/admin flows, create the SQL and documentation files, and check PHP syntax and helper examples. GitHub Copilot suggested the first `tronquer()` implementation; the long unbroken-word example exposed a limit and word-boundary problem, which was corrected. Review the code yourself, repeat the XAMPP checks, and write your own learning reflection in `JOURNAL-IA.md` before presenting this work.
