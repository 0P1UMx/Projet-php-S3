# SPORTIFY project instructions

## Project purpose

SPORTIFY is a French-language sports equipment and clothing shop built as a university PHP project. Keep the code understandable enough for a student to explain and reproduce.

## Technology and structure

- Use native PHP, HTML5, CSS3, MySQL/MariaDB through XAMPP, and only small amounts of JavaScript when needed.
- Do not add Python, PHP frameworks, frontend frameworks, CSS frameworks, or UI libraries.
- Keep the existing structure modular: page files at the project root, shared PHP in `includes/`, styles in `css/style.css`, and database schema/sample data in `database.sql`.
- Add a new file only when a project requirement needs it. Keep static presentation copy in PHP and CSS; keep changing catalogue and contact records in MySQL. The temporary cart belongs in the PHP session.
- Keep visible website text in natural French. Use simple procedural PHP and short comments for important operations.

## PHP and database rules

- Use the existing `includes/config.php` PDO connection and the helpers in `includes/fonctions.php` where appropriate.
- Use prepared statements for queries that include submitted or otherwise variable values. Do not build SQL by concatenating user input.
- Validate request values on the server, including their type and allowed range. Treat GET and POST input as untrusted.
- Escape dynamic HTML output with the existing `e()` helper, which uses `htmlspecialchars()`.
- Keep cart changes in the session, validate product IDs against the database-backed catalogue, and enforce sensible quantity limits.
- Save contact messages to MySQL. Do not claim that an email, payment, order, or delivery has been processed unless that functionality is actually implemented.
- Keep `database.sql` in sync with schema and sample-data changes. Prefer additive, repeatable SQL imports. Do not drop tables, erase records, or reset a database without the user’s explicit instruction.
- Show a useful error if MySQL is unavailable. Do not claim that the site or import was live-tested unless XAMPP was running and it was actually checked.

## Student learning and project documentation

- Explain changes in beginner-friendly terms and point out the PHP concepts they demonstrate.
- Do not invent the student’s learning, decisions, manual checks, or test results. For `JOURNAL-IA.md`, help prepare an honest draft for the student to review and confirm.
- When a task changes project behavior, remind the student to record the AI-assisted mission and what they personally verified.
- Keep the README, SQL export, and any audit documentation consistent with the actual project. Never describe planned functionality as completed.

## Verification

- When the student asks for verification, run PHP syntax checks on changed PHP files and check the SQL/data relationships relevant to the change.
- Separate static checks from live XAMPP checks in reports. State clearly when Apache or MySQL was unavailable.
- Do not add tests or run extra test suites unless requested.
