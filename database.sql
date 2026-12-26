-- SPORTIFY catalog for XAMPP / MySQL / MariaDB.
-- Select an empty database in phpMyAdmin before importing. The script seeds 120 products.

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sports (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(140) NOT NULL UNIQUE,
    name VARCHAR(140) NOT NULL,
    description VARCHAR(260) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    image_url VARCHAR(700) NOT NULL,
    badge VARCHAR(40) NOT NULL DEFAULT '',
    goals VARCHAR(180) NOT NULL DEFAULT '',
    environment VARCHAR(20) NOT NULL DEFAULT 'any',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    available TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_products_category (category_id),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_sports (
    product_id INT UNSIGNED NOT NULL,
    sport_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (product_id, sport_id),
    CONSTRAINT fk_product_sports_product FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_product_sports_sport FOREIGN KEY (sport_id) REFERENCES sports(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_inquiries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    subject VARCHAR(140) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS favorites (
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, product_id),
    KEY idx_favorites_product (product_id),
    CONSTRAINT fk_favorites_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_favorites_product FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compte de démonstration exigé pour la correction ; changez son mot de passe après le premier accès.
INSERT IGNORE INTO users (name, email, password_hash, role) VALUES
    ('Administrateur SPORTIFY', 'admin@sportify.ma', '$2y$10$CtG056okQ06N/szpoVzV8e.U4Wgu/TKkYgnDa0Rl/r.eKPMffcjly', 'admin'),
    ('Membre de démonstration', 'membre@sportify.ma', '$2y$10$6z4AxZWQZB0BkWq6o4L32ej2FKDR9U7jvnoTqCBiZL/eGDHv9qwKK', 'member');

INSERT INTO categories (id, slug, name) VALUES
    (1, 'football', 'Football'),
    (2, 'fitness', 'Fitness et musculation'),
    (3, 'running', 'Course à pied'),
    (4, 'basket', 'Basket'),
    (5, 'vetements', 'Vêtements'),
    (6, 'accessoires', 'Accessoires'),
    (7, 'natation', 'Natation'),
    (8, 'yoga', 'Yoga et mobilité')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO categories (id, slug, name) VALUES
    (9, 'tennis', 'Tennis'),
    (10, 'cyclisme', 'Cyclisme'),
    (11, 'randonnee', 'Randonnée'),
    (12, 'volley', 'Volley-ball')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO sports (id, slug, name) VALUES
    (1, 'football', 'Football'),
    (2, 'fitness', 'Fitness'),
    (3, 'running', 'Course à pied'),
    (4, 'basket', 'Basket'),
    (5, 'natation', 'Natation'),
    (6, 'yoga', 'Yoga et mobilité')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO sports (id, slug, name) VALUES
    (7, 'tennis', 'Tennis'),
    (8, 'cyclisme', 'Cyclisme'),
    (9, 'randonnee', 'Randonnée'),
    (10, 'volley', 'Volley-ball')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (id, slug, name, description, price, category_id, image_url, badge, goals, environment, featured) VALUES
    (1, 'ballon-match-pro', 'Ballon Match Pro', 'Ballon de football taille 5, toucher précis et finition résistante.', 349, 1, 'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0aab?auto=format&fit=crop&w=900&q=85', 'Bestseller', 'performance', 'outdoor', 1),
    (2, 'chaussures-sprint-x', 'Chaussures Sprint X', 'Crampons légers pour une accélération et une accroche fiables.', 899, 1, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,agility', 'outdoor', 1),
    (3, 'gants-gardien-grip', 'Gants Gardien Grip', 'Paume en latex haute adhérence et maintien ajusté au poignet.', 429, 1, 'https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=900&q=85', '', 'performance,comfort', 'outdoor', 0),
    (4, 'halteres-ajustables-20-kg', 'Haltères ajustables 20 kg', 'Jeu compact avec range-disques, idéal pour progresser chez soi.', 1190, 2, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85', 'Choix coach', 'strength', 'indoor', 1),
    (5, 'tapis-training-studio', 'Tapis Training Studio', 'Tapis antidérapant de 8 mm pour yoga, gainage et mobilité.', 299, 2, 'https://images.unsplash.com/photo-1599447421416-3414500d18a5?auto=format&fit=crop&w=900&q=85', '', 'comfort,recovery', 'indoor', 0),
    (6, 'corde-a-sauter-speed', 'Corde à sauter Speed', 'Câble réglable avec poignées confort pour le cardio au quotidien.', 159, 2, 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=900&q=85', '', 'endurance,agility', 'any', 0),
    (7, 'chaussures-route-tempo', 'Chaussures Route Tempo', 'Amorti réactif et empeigne respirante pour vos sorties route.', 1090, 3, 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,endurance', 'outdoor', 1),
    (8, 'gourde-endurance-750', 'Gourde Endurance 750 ml', 'Gourde légère et facile à transporter pour garder le rythme.', 119, 3, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'any', 0),
    (9, 'ballon-basket-indoor', 'Ballon Basket Indoor', 'Grip agréable et rebond régulier pour le jeu en salle.', 329, 4, 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'indoor', 0),
    (10, 'maillot-training-essential', 'Maillot Training Essential', 'Tissu respirant et coupe confortable pour toutes vos séances.', 279, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', 'Essentiel', 'comfort', 'any', 1),
    (11, 'veste-coupe-vent-active', 'Veste coupe-vent Active', 'Protection légère contre le vent avec capuche ajustable.', 649, 5, 'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85', '', 'comfort,performance', 'outdoor', 0),
    (12, 'sac-sport-urban-35', 'Sac de sport Urban 35 L', 'Compartiment chaussures séparé et poches faciles d’accès.', 499, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (13, 'kit-elastiques-resistance', 'Kit élastiques Résistance', 'Trois bandes de résistance pour varier vos exercices à la maison.', 189, 2, 'https://images.unsplash.com/photo-1598971639058-fab3c3109a00?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'strength,recovery', 'indoor', 1),
    (14, 'kettlebell-core-8', 'Kettlebell Core 8 kg', 'Une charge compacte pour vos mouvements de renforcement.', 349, 2, 'https://images.unsplash.com/photo-1517838277536-fc4e1b6a49cf?auto=format&fit=crop&w=900&q=85', '', 'strength', 'indoor', 0),
    (15, 'short-running-air', 'Short Running Air', 'Short léger avec taille ajustable pour courir sans gêne.', 249, 5, 'https://images.unsplash.com/photo-1506629905607-d2a49d5f036d?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (16, 'chaussettes-running-crew', 'Chaussettes Running Crew', 'Maille respirante et maintien doux pour vos sorties.', 99, 6, 'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?auto=format&fit=crop&w=900&q=85', 'Essentiel', 'comfort', 'any', 0),
    (17, 'veste-pluie-trail', 'Veste Pluie Trail', 'Couche légère qui se range facilement dans votre sac.', 799, 5, 'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,comfort', 'outdoor', 0),
    (18, 'plots-agilite-foot', 'Plots Agilité Football', 'Lot de dix repères pour structurer vos exercices de pied.', 129, 6, 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=900&q=85', '', 'agility,performance', 'outdoor', 0),
    (19, 'protege-tibias-flex', 'Protège-tibias Flex', 'Coque légère et maintien confortable pour les entraînements.', 149, 1, 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (20, 'pompe-ballon-compacte', 'Pompe ballon compacte', 'Pompe manuelle avec aiguille de rechange, facile à emporter.', 79, 6, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=85', '', 'performance', 'any', 0),
    (21, 'maillot-foot-aerolite', 'Maillot Foot Aerolite', 'Coupe sportive et tissu aéré pour les séances sur le terrain.', 329, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'comfort,performance', 'outdoor', 0),
    (22, 'debardeur-training-move', 'Débardeur Training Move', 'Une couche souple pour les séances les plus rythmées.', 229, 5, 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0),
    (23, 'chaussures-basket-court', 'Chaussures Basket Court', 'Semelle adhérente et maintien confortable pour les appuis.', 999, 4, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,agility', 'indoor', 1),
    (24, 'maillot-basket-play', 'Maillot Basket Play', 'Tissu respirant et coupe libre pour jouer à votre rythme.', 299, 5, 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (25, 'genouilleres-basket-flex', 'Genouillères Basket Flex', 'Maintien souple pour accompagner vos déplacements sur le terrain.', 219, 6, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', '', 'comfort,performance', 'indoor', 0),
    (26, 'lunettes-natation-clear', 'Lunettes Natation Clear', 'Joints souples et pont nasal ajustable pour vos longueurs.', 189, 7, 'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,comfort', 'indoor', 1),
    (27, 'maillot-natation-one', 'Maillot Natation One', 'Coupe confortable pensée pour vos séances en piscine.', 349, 7, 'https://images.unsplash.com/photo-1509255929945-586a420363cf?auto=format&fit=crop&w=900&q=85', '', 'performance,comfort', 'indoor', 0),
    (28, 'bonnet-natation-souple', 'Bonnet Natation Souple', 'Bonnet extensible facile à enfiler pour l’entraînement.', 89, 7, 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=900&q=85', 'Essentiel', 'comfort', 'indoor', 0),
    (29, 'serviette-microfibre-pool', 'Serviette Microfibre Pool', 'Serviette compacte à séchage rapide pour le sac de piscine.', 159, 6, 'https://images.unsplash.com/photo-1600369671236-e74521d4b6ad?auto=format&fit=crop&w=900&q=85', '', 'comfort,recovery', 'any', 0),
    (30, 'tapis-yoga-equilibre', 'Tapis Yoga Équilibre', 'Surface confortable et antidérapante pour vos enchaînements.', 399, 8, 'https://images.unsplash.com/photo-1599447421416-3414500d18a5?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'comfort,recovery', 'indoor', 1),
    (31, 'blocs-yoga-duo', 'Duo de blocs Yoga', 'Deux blocs légers pour adapter vos postures et vos étirements.', 149, 8, 'https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?auto=format&fit=crop&w=900&q=85', '', 'recovery,comfort', 'indoor', 0),
    (32, 'sangle-yoga-stretch', 'Sangle Yoga Stretch', 'Un accessoire simple pour accompagner vos étirements.', 99, 8, 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=900&q=85', '', 'recovery', 'indoor', 0),
    (33, 'legging-yoga-flow', 'Legging Yoga Flow', 'Tissu extensible et taille haute pour bouger librement.', 449, 5, 'https://images.unsplash.com/photo-1506629905607-d2a49d5f036d?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0),
    (34, 'montre-course-essentielle', 'Montre Course Essentielle', 'Chronomètre et suivi du temps pour vos séances de course.', 699, 6, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'endurance,performance', 'outdoor', 0),
    (35, 'sac-ceinture-running', 'Ceinture Running légère', 'Poche ajustée pour emporter vos essentiels en courant.', 179, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (36, 'gants-musculation-grip', 'Gants Musculation Grip', 'Paume renforcée et poignet ajustable pour vos exercices.', 159, 6, 'https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=900&q=85', '', 'strength,comfort', 'indoor', 0),
    (37, 'bouteille-training-1l', 'Bouteille Training 1 L', 'Format pratique avec bouchon sport pour vos entraînements.', 139, 6, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (38, 't-shirt-running-breeze', 'T-shirt Running Breeze', 'Une maille légère pour rester à l’aise sur la route.', 299, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (39, 'short-training-multi', 'Short Training Multi', 'Une coupe polyvalente pour le fitness et le sport en salle.', 259, 5, 'https://images.unsplash.com/photo-1506629905607-d2a49d5f036d?auto=format&fit=crop&w=900&q=85', '', 'comfort,agility', 'indoor', 0),
    (40, 'sac-natation-wet-dry', 'Sac Natation Wet & Dry', 'Compartiment séparé pour ranger vos affaires de piscine.', 229, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0)
ON DUPLICATE KEY UPDATE
    name = VALUES(name), description = VALUES(description), price = VALUES(price),
    category_id = VALUES(category_id), image_url = VALUES(image_url), badge = VALUES(badge),
    goals = VALUES(goals), environment = VALUES(environment), featured = VALUES(featured), available = 1;

-- 40 références supplémentaires : le catalogue atteint 120 produits au total.
INSERT INTO products (id, slug, name, description, price, category_id, image_url, badge, goals, environment, featured) VALUES
    (81, 'ballon-football-entrainement-texture', 'Ballon de football à texture renforcée', 'Ballon taille 5 conçu pour des séances régulières sur différents terrains.', 279, 1, 'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0aab?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (82, 'chasubles-football-lot-cinq', 'Lot de cinq chasubles de football', 'Chasubles légères pour distinguer les équipes pendant l’entraînement.', 179, 6, 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (83, 'brassard-capitaine-football', 'Brassard de capitaine', 'Brassard ajustable et visible pour identifier le capitaine de l’équipe.', 69, 6, 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (84, 'mini-but-football-pliable', 'Mini-buts de football pliables', 'Paire de buts légers à installer pour les exercices et les jeux en plein air.', 499, 1, 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,agility', 'outdoor', 0),
    (85, 'maillot-gardien-rembourre', 'Maillot de gardien rembourré', 'Maillot à zones rembourrées pour les séances et les matchs.', 449, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', '', 'comfort,performance', 'outdoor', 0),
    (86, 'banc-abdominaux-compact', 'Banc à abdominaux compact', 'Banc réglable pour varier les exercices de gainage à domicile.', 499, 2, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85', '', 'strength,progression', 'indoor', 0),
    (87, 'disques-glissants-fitness', 'Duo de disques glissants', 'Disques faciles à transporter pour ajouter des mouvements à vos exercices au sol.', 89, 2, 'https://images.unsplash.com/photo-1598971639058-fab3c3109a00?auto=format&fit=crop&w=900&q=85', '', 'agility,progression', 'indoor', 0),
    (88, 'medecine-ball-4kg', 'Ballon lesté 4 kg', 'Ballon de renforcement pour les exercices de lancer et de gainage.', 349, 2, 'https://images.unsplash.com/photo-1517838277536-fc4e1b6a49cf?auto=format&fit=crop&w=900&q=85', '', 'strength,progression', 'indoor', 0),
    (89, 'step-aerobic-antiderapant', 'Step aérobique antidérapant', 'Plateforme stable pour le cardio et les exercices de coordination.', 299, 2, 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=85', '', 'endurance,progression', 'indoor', 0),
    (90, 'roue-abdominaux-double', 'Roue abdominale double', 'Roue à deux bandes de roulement pour accompagner le travail du tronc.', 129, 2, 'https://images.unsplash.com/photo-1598971639058-fab3c3109a00?auto=format&fit=crop&w=900&q=85', '', 'strength', 'indoor', 0),
    (91, 'chaussures-trail-amorti', 'Chaussures de trail avec amorti', 'Semelle crantée et amorti confortable pour les chemins et sentiers.', 1190, 3, 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,endurance', 'outdoor', 0),
    (92, 'ceinture-hydratation-course', 'Ceinture d’hydratation de course', 'Ceinture réglable avec poche pour emporter une petite gourde et vos essentiels.', 349, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'endurance,comfort', 'outdoor', 0),
    (93, 'brassiere-sport-maintien', 'Brassière de sport à maintien', 'Brassière souple pour accompagner les séances de course et de fitness.', 399, 5, 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (94, 'chaussettes-compression-course', 'Chaussettes de compression', 'Chaussettes montantes pour un maintien ajusté pendant la course.', 179, 6, 'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (95, 'ballon-basket-entrainement-salle', 'Ballon de basket pour la salle', 'Ballon à rebond régulier pour les exercices et les matchs en intérieur.', 299, 4, 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'indoor', 0),
    (96, 'panier-basket-entrainement-mobile', 'Panier de basket mobile', 'Panier à hauteur réglable avec base à remplir pour les jeux à domicile.', 1490, 4, 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'outdoor', 0),
    (97, 'manchettes-basket-respirantes', 'Manchettes de basket respirantes', 'Paire de manchettes légères pour accompagner les entraînements.', 149, 6, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0),
    (98, 'short-basket-tisse', 'Short de basket tissé', 'Short léger avec taille ajustable pour bouger librement sur le terrain.', 279, 5, 'https://images.unsplash.com/photo-1506629905607-d2a49d5f036d?auto=format&fit=crop&w=900&q=85', '', 'comfort,agility', 'indoor', 0),
    (99, 'ballon-basket-taille-six', 'Ballon de basket taille 6', 'Ballon à prise en main confortable pour les séances et les matchs.', 329, 4, 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=85', '', 'performance', 'any', 0),
    (100, 'pull-buoy-natation', 'Pull-buoy de natation', 'Flotteur à placer entre les jambes pour isoler le travail du haut du corps.', 129, 7, 'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=900&q=85', '', 'strength,performance', 'indoor', 0),
    (101, 'tuba-frontal-natation', 'Tuba frontal de natation', 'Tuba réglable pour travailler la technique de nage en gardant le visage dans l’eau.', 199, 7, 'https://images.unsplash.com/photo-1509255929945-586a420363cf?auto=format&fit=crop&w=900&q=85', '', 'performance', 'indoor', 0),
    (102, 'sac-etanche-piscine', 'Sac étanche pour la piscine', 'Pochette légère pour séparer les affaires humides dans votre sac.', 179, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (103, 'tapis-yoga-liege', 'Tapis de yoga en liège', 'Surface antidérapante et confortable pour vos postures et étirements.', 549, 8, 'https://images.unsplash.com/photo-1599447421416-3414500d18a5?auto=format&fit=crop&w=900&q=85', '', 'comfort,recovery', 'indoor', 0),
    (104, 'coussin-meditation-yoga', 'Coussin de méditation', 'Coussin ferme pour vous installer confortablement lors de vos exercices de respiration.', 179, 8, 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=900&q=85', '', 'recovery,comfort', 'indoor', 0),
    (105, 'balle-massage-yoga', 'Balle de massage', 'Balle compacte pour accompagner vos étirements et votre récupération.', 79, 8, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', '', 'recovery', 'any', 0),
    (106, 'raquette-tennis-junior', 'Raquette de tennis junior', 'Raquette légère adaptée aux jeunes joueurs qui découvrent le tennis.', 499, 9, 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (107, 'cordage-raquette-tennis', 'Cordage pour raquette de tennis', 'Cordage polyvalent pour remplacer un cordage usé et retrouver de bonnes sensations.', 129, 9, 'https://images.unsplash.com/photo-1617083934555-ac7a1f6bc2d1?auto=format&fit=crop&w=900&q=85', '', 'performance', 'any', 0),
    (108, 'surgrips-tennis-lot-trois', 'Lot de trois surgrips de tennis', 'Surgrips absorbants à enrouler sur le manche de votre raquette.', 69, 6, 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (109, 'jupe-tennis-legere', 'Jupe de tennis légère', 'Jupe avec short intégré pour bouger librement sur le court.', 349, 5, 'https://images.unsplash.com/photo-1506629905607-d2a49d5f036d?auto=format&fit=crop&w=900&q=85', '', 'comfort,agility', 'outdoor', 0),
    (110, 'filet-tennis-entrainement', 'Filet de tennis d’entraînement', 'Filet réglable pour installer des exercices de précision sur un court.', 799, 9, 'https://images.unsplash.com/photo-1617083934555-ac7a1f6bc2d1?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (111, 'pompe-velo-pied', 'Pompe à pied pour vélo', 'Pompe stable avec manomètre pour ajuster la pression des pneus.', 299, 10, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=85', '', 'performance', 'any', 0),
    (112, 'support-telephone-velo', 'Support de téléphone pour vélo', 'Support réglable qui maintient votre téléphone sur le guidon.', 159, 6, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (113, 'veste-cyclisme-impermeable', 'Veste imperméable de cyclisme', 'Veste légère qui aide à vous protéger du vent et des averses.', 999, 5, 'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85', '', 'comfort,performance', 'outdoor', 0),
    (114, 'lunettes-cyclisme-route', 'Lunettes de cyclisme', 'Lunettes légères pour protéger vos yeux lors des sorties à vélo.', 249, 6, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=85', '', 'performance,comfort', 'outdoor', 0),
    (115, 'antivol-velo-compact', 'Antivol compact pour vélo', 'Antivol à câble avec fermeture simple pour les arrêts de courte durée.', 199, 6, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (116, 'sac-couchage-randonnee', 'Sac de couchage de randonnée', 'Sac compact à emporter lors de vos sorties avec nuit en plein air.', 799, 11, 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (117, 'gourde-inox-randonnee', 'Gourde en inox de randonnée', 'Gourde réutilisable pour emporter une boisson lors de vos marches.', 149, 6, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', '', 'endurance,comfort', 'outdoor', 0),
    (118, 'trousse-secours-randonnee', 'Trousse de premiers secours', 'Trousse compacte avec les essentiels pour vos sorties en randonnée.', 129, 11, 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (119, 'pantalon-randonnee-convertible', 'Pantalon de randonnée convertible', 'Pantalon léger dont les jambes se retirent pour s’adapter à la météo.', 499, 5, 'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (120, 'boussole-randonnee', 'Boussole de randonnée', 'Boussole compacte pour vous orienter lors de vos sorties en nature.', 89, 11, 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0)
ON DUPLICATE KEY UPDATE
    name = VALUES(name), description = VALUES(description), price = VALUES(price),
    category_id = VALUES(category_id), image_url = VALUES(image_url), badge = VALUES(badge),
    goals = VALUES(goals), environment = VALUES(environment), featured = VALUES(featured), available = 1;

-- Articles complémentaires pour diversifier la collection.
INSERT INTO products (id, slug, name, description, price, category_id, image_url, badge, goals, environment, featured) VALUES
    (41, 'raquette-tennis-control', 'Raquette Tennis Control', 'Raquette équilibrée pour travailler la précision et la régularité.', 799, 9, 'https://images.unsplash.com/photo-1617083934555-ac7a1f6bc2d1?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,agility', 'outdoor', 1),
    (42, 'balles-tennis-lot-3', 'Lot de 3 balles de tennis', 'Balles pressurisées pour les entraînements et les matchs.', 99, 9, 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=900&q=85', '', 'performance', 'any', 0),
    (43, 'chaussures-tennis-court', 'Chaussures Tennis Court', 'Maintien latéral et semelle adhérente pour les déplacements rapides.', 899, 9, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'outdoor', 0),
    (44, 'sac-raquettes-compact', 'Sac à raquettes Compact', 'Compartiment matelassé pour transporter votre raquette et vos essentiels.', 399, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (45, 'polo-tennis-respirant', 'Polo Tennis Respirant', 'Maille légère et coupe souple pour rester à l’aise sur le court.', 329, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (46, 'bandeau-tennis-confort', 'Bandeau Tennis Confort', 'Bandeau doux qui aide à garder le visage dégagé pendant le jeu.', 69, 6, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', 'Essentiel', 'comfort', 'any', 0),
    (47, 'housse-raquette-tennis', 'Housse de raquette Tennis', 'Housse rembourrée pour protéger votre raquette entre deux séances.', 149, 9, 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (48, 'casque-velo-urbain', 'Casque Vélo Urbain', 'Coque légère avec aérations et réglage simple pour vos sorties.', 699, 10, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,comfort', 'outdoor', 1),
    (49, 'gants-cyclisme-grip', 'Gants Cyclisme Grip', 'Paume rembourrée pour une prise en main confortable du guidon.', 199, 6, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (50, 'maillot-cyclisme-route', 'Maillot Cyclisme Route', 'Coupe ajustée avec poches arrière pour les sorties à vélo.', 499, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', '', 'performance,endurance', 'outdoor', 0),
    (51, 'cuissard-velo-endurance', 'Cuissard Vélo Endurance', 'Matière extensible et assise rembourrée pour les longues distances.', 599, 5, 'https://images.unsplash.com/photo-1506629905607-d2a49d5f036d?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (52, 'bidon-velo-750', 'Bidon Vélo 750 ml', 'Bidon souple à saisir et à nettoyer pour vos sorties.', 119, 6, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'any', 0),
    (53, 'eclairage-velo-led', 'Éclairage Vélo LED', 'Éclairage avant compact pour améliorer votre visibilité sur la route.', 179, 6, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (54, 'pompe-velo-compacte', 'Pompe Vélo Compacte', 'Pompe à main légère compatible avec les valves courantes.', 149, 6, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=85', '', 'performance', 'any', 0),
    (55, 'chaussures-randonnee-trail', 'Chaussures Randonnée Trail', 'Semelle crantée et maintien confortable pour les sentiers.', 1290, 11, 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,endurance', 'outdoor', 1),
    (56, 'sac-randonnee-25l', 'Sac Randonnée 25 L', 'Sac à dos réglable avec poches pratiques pour une journée dehors.', 699, 11, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort,endurance', 'outdoor', 0),
    (57, 'batons-randonnee-pliables', 'Bâtons Randonnée Pliables', 'Paire de bâtons légers pour accompagner vos marches en terrain varié.', 399, 11, 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85', '', 'performance,endurance', 'outdoor', 0),
    (58, 'veste-randonnee-legere', 'Veste Randonnée Légère', 'Couche extérieure légère pour les sorties lorsque le temps change.', 899, 5, 'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'outdoor', 0),
    (59, 'lampe-frontale-trail', 'Lampe Frontale Trail', 'Lampe réglable pour garder les mains libres lors des départs matinaux.', 249, 6, 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (60, 'poche-hydratation-rando', 'Poche Hydratation Randonnée', 'Réservoir compact avec tuyau pour boire en marchant.', 279, 6, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', '', 'endurance', 'outdoor', 0),
    (61, 'ballon-volley-plage', 'Ballon Volley Plage', 'Ballon souple et résistant pour jouer sur le sable.', 249, 12, 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (62, 'genouilleres-volley-flex', 'Genouillères Volley Flex', 'Protection souple pour accompagner les plongeons et les réceptions.', 169, 6, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0),
    (63, 'maillot-volley-play', 'Maillot Volley Play', 'Tissu léger et coupe confortable pour les échanges en salle.', 279, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0),
    (64, 'chaussures-volley-salle', 'Chaussures Volley Salle', 'Semelle adhérente et amorti adaptés aux appuis en salle.', 849, 12, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', 'Nouveau', 'performance,agility', 'indoor', 1),
    (65, 'filet-volley-portable', 'Filet Volley Portable', 'Filet réglable pour organiser une partie en extérieur.', 899, 12, 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=900&q=85', '', 'performance', 'outdoor', 0),
    (66, 'ballon-volley-match', 'Ballon Volley Match', 'Ballon de taille officielle au toucher souple pour les matchs.', 349, 12, 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=900&q=85', '', 'performance', 'indoor', 0),
    (67, 'banc-musculation-pliable', 'Banc Musculation Pliable', 'Banc réglable qui se replie pour les entraînements à domicile.', 1290, 2, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85', '', 'strength,progression', 'indoor', 0),
    (68, 'bandes-resistance-forte', 'Bandes Résistance Forte', 'Bandes solides pour varier les exercices de renforcement.', 299, 2, 'https://images.unsplash.com/photo-1598971639058-fab3c3109a00?auto=format&fit=crop&w=900&q=85', '', 'strength,progression', 'indoor', 0),
    (69, 'rouleau-massage-musculaire', 'Rouleau de Massage Musculaire', 'Rouleau texturé pour accompagner vos routines de récupération.', 189, 8, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', '', 'recovery,comfort', 'indoor', 0),
    (70, 't-shirt-fitness-respirant', 'T-shirt Fitness Respirant', 'Maille souple et respirante pour les séances de renforcement.', 259, 5, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85', '', 'comfort,progression', 'indoor', 0),
    (71, 'sangles-suspension-training', 'Sangles Suspension Training', 'Sangles réglables pour des exercices au poids du corps.', 349, 2, 'https://images.unsplash.com/photo-1598971639058-fab3c3109a00?auto=format&fit=crop&w=900&q=85', '', 'strength,progression', 'any', 0),
    (72, 'sac-sport-50l', 'Sac de Sport 50 L', 'Grand compartiment et poches séparées pour vos affaires de sport.', 599, 6, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'any', 0),
    (73, 'mini-haies-agilite', 'Mini-haies Agilité', 'Lot de haies basses pour travailler les appuis et la coordination.', 199, 6, 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=900&q=85', '', 'agility,performance', 'outdoor', 0),
    (74, 'coussin-bolster-yoga', 'Coussin Bolster Yoga', 'Coussin ferme pour soutenir les postures et les étirements.', 349, 8, 'https://images.unsplash.com/photo-1599447421416-3414500d18a5?auto=format&fit=crop&w=900&q=85', '', 'recovery,comfort', 'indoor', 0),
    (75, 'ballon-football-taille-4', 'Ballon Football Taille 4', 'Ballon d’entraînement plus léger pour les jeunes joueurs.', 299, 1, 'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0aab?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'outdoor', 0),
    (76, 'crampons-football-synthetique', 'Crampons Football Synthétique', 'Crampons moulés pour une accroche régulière sur terrain synthétique.', 799, 1, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'outdoor', 0),
    (77, 'ballon-basket-exterieur', 'Ballon Basket Extérieur', 'Revêtement résistant conçu pour jouer sur les surfaces extérieures.', 349, 4, 'https://images.unsplash.com/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=900&q=85', '', 'performance,agility', 'outdoor', 0),
    (78, 'chevillere-basket-maintien', 'Chevillère Basket Maintien', 'Maintien souple pour accompagner les appuis et les changements de direction.', 119, 6, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85', '', 'comfort', 'indoor', 0),
    (79, 'palmes-natation-training', 'Palmes Natation Training', 'Palmes courtes pour travailler le rythme et la technique en piscine.', 249, 7, 'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=900&q=85', '', 'performance,endurance', 'indoor', 0),
    (80, 'planche-natation-piscine', 'Planche de Natation', 'Planche légère pour isoler le travail des jambes et progresser en piscine.', 99, 7, 'https://images.unsplash.com/photo-1509255929945-586a420363cf?auto=format&fit=crop&w=900&q=85', '', 'endurance,progression', 'indoor', 0)
ON DUPLICATE KEY UPDATE
    name = VALUES(name), description = VALUES(description), price = VALUES(price),
    category_id = VALUES(category_id), image_url = VALUES(image_url), badge = VALUES(badge),
    goals = VALUES(goals), environment = VALUES(environment), featured = VALUES(featured), available = 1;

-- Ajoute la condition physique générale aux articles de progression existants.
UPDATE products SET goals = CONCAT(goals, ',progression')
WHERE id IN (4,5,6,13,14,30,31,32) AND FIND_IN_SET('progression', goals) = 0;

-- Libellés français pour les noms et badges visibles dans le catalogue.
UPDATE products SET name = CASE id
    WHEN 1 THEN 'Ballon de football Match Pro'
    WHEN 3 THEN 'Gants de gardien à adhérence renforcée'
    WHEN 5 THEN 'Tapis d’entraînement Studio'
    WHEN 6 THEN 'Corde à sauter rapide'
    WHEN 9 THEN 'Ballon de basket pour salle'
    WHEN 10 THEN 'Maillot d’entraînement essentiel'
    WHEN 12 THEN 'Sac de sport urbain 35 L'
    WHEN 14 THEN 'Poids russe Core 8 kg'
    WHEN 16 THEN 'Chaussettes de running Crew'
    WHEN 20 THEN 'Pompe à ballon compacte'
    WHEN 22 THEN 'Débardeur d’entraînement Move'
    WHEN 24 THEN 'Maillot de basketball Play'
    WHEN 26 THEN 'Lunettes de natation transparentes'
    WHEN 27 THEN 'Maillot de bain pour piscine'
    WHEN 28 THEN 'Bonnet de bain souple'
    WHEN 29 THEN 'Serviette de piscine en microfibre'
    WHEN 34 THEN 'Montre de course essentielle'
    WHEN 35 THEN 'Ceinture de course légère'
    WHEN 37 THEN 'Gourde d’entraînement 1 L'
    WHEN 39 THEN 'Short d’entraînement polyvalent'
    WHEN 40 THEN 'Sac de natation à compartiment étanche'
    ELSE name
END,
badge = CASE WHEN id = 1 THEN 'Meilleure vente' ELSE badge END
WHERE id IN (1,3,5,6,9,10,12,14,16,20,22,24,26,27,28,29,34,35,37,39,40);

UPDATE products SET name = CASE id
    WHEN 2 THEN 'Chaussures de football Sprint X'
    WHEN 4 THEN 'Haltères ajustables 20 kg'
    WHEN 7 THEN 'Chaussures de course Tempo'
    WHEN 8 THEN 'Gourde d’endurance 750 ml'
    WHEN 11 THEN 'Veste coupe-vent Active'
    WHEN 13 THEN 'Kit d’élastiques de résistance'
    WHEN 15 THEN 'Short de course léger'
    WHEN 17 THEN 'Veste de pluie pour le trail'
    WHEN 18 THEN 'Plots d’agilité pour le football'
    WHEN 19 THEN 'Protège-tibias flexibles'
    WHEN 21 THEN 'Maillot de football Aerolite'
    WHEN 23 THEN 'Chaussures de basket Court'
    WHEN 25 THEN 'Genouillères de basket flexibles'
    WHEN 30 THEN 'Tapis de yoga Équilibre'
    WHEN 31 THEN 'Duo de blocs de yoga'
    WHEN 32 THEN 'Sangle d’étirement pour le yoga'
    WHEN 33 THEN 'Legging de yoga Flow'
    WHEN 36 THEN 'Gants de musculation à adhérence renforcée'
    WHEN 38 THEN 'T-shirt de course Breeze'
    WHEN 41 THEN 'Raquette de tennis précise'
    WHEN 43 THEN 'Chaussures de tennis à semelle adhérente'
    WHEN 44 THEN 'Sac compact pour raquettes'
    WHEN 45 THEN 'Polo de tennis respirant'
    WHEN 47 THEN 'Housse pour raquette de tennis'
    WHEN 48 THEN 'Casque urbain pour vélo'
    WHEN 49 THEN 'Gants de cyclisme rembourrés'
    WHEN 50 THEN 'Maillot de cyclisme pour la route'
    WHEN 51 THEN 'Cuissard de cyclisme endurance'
    WHEN 53 THEN 'Éclairage LED pour vélo'
    WHEN 54 THEN 'Pompe compacte pour vélo'
    WHEN 55 THEN 'Chaussures de randonnée tout terrain'
    WHEN 56 THEN 'Sac à dos de randonnée 25 L'
    WHEN 57 THEN 'Bâtons de randonnée pliables'
    WHEN 58 THEN 'Veste légère de randonnée'
    WHEN 59 THEN 'Lampe frontale pour le trail'
    WHEN 60 THEN 'Poche d’hydratation de randonnée'
    WHEN 61 THEN 'Ballon de volley de plage'
    WHEN 62 THEN 'Genouillères de volley flexibles'
    WHEN 63 THEN 'Maillot de volley'
    WHEN 64 THEN 'Chaussures de volley pour la salle'
    WHEN 65 THEN 'Filet de volley transportable'
    WHEN 66 THEN 'Ballon officiel de volley'
    WHEN 67 THEN 'Banc de musculation pliable'
    WHEN 68 THEN 'Bandes de forte résistance'
    WHEN 69 THEN 'Rouleau de massage musculaire'
    WHEN 70 THEN 'T-shirt de fitness respirant'
    WHEN 71 THEN 'Sangles d’entraînement en suspension'
    WHEN 72 THEN 'Sac de sport 50 L'
    WHEN 73 THEN 'Mini-haies d’agilité'
    WHEN 74 THEN 'Coussin de soutien pour le yoga'
    WHEN 75 THEN 'Ballon de football taille 4'
    WHEN 76 THEN 'Crampons pour terrain synthétique'
    WHEN 77 THEN 'Ballon de basket pour l’extérieur'
    WHEN 78 THEN 'Chevillère de maintien pour le basket'
    WHEN 79 THEN 'Palmes d’entraînement pour la natation'
    WHEN 80 THEN 'Planche de natation'
    ELSE name
END
WHERE id IN (2,4,7,8,11,13,15,17,18,19,21,23,25,30,31,32,33,36,38,41,43,44,45,47,48,49,50,51,53,54,55,56,57,58,59,60,61,62,63,64,65,66,67,68,69,70,71,72,73,74,75,76,77,78,79,80);

INSERT INTO product_sports (product_id, sport_id) VALUES
    (1,1),(2,1),(3,1),(4,2),(5,2),(5,6),(6,2),(7,3),(8,2),(8,3),(9,4),
    (10,1),(10,2),(10,3),(10,4),(11,1),(11,3),
    (12,1),(12,2),(12,3),(12,4),(12,5),(12,6),
    (13,2),(14,2),(15,3),(16,3),(17,3),(18,1),(19,1),(20,1),(20,4),
    (21,1),(22,2),(22,4),(23,4),(24,4),(25,4),
    (26,5),(27,5),(28,5),(29,2),(29,5),
    (30,6),(31,6),(32,6),(33,2),(33,6),
    (34,3),(35,3),(36,2),(37,1),(37,2),(37,4),(38,3),(39,2),(39,4),(40,5),
    (41,7),(42,7),(43,7),(44,7),(45,7),(46,7),(47,7),
    (48,8),(49,8),(50,8),(51,8),(52,8),(53,8),(54,8),
    (55,9),(56,9),(57,9),(58,9),(59,9),(60,9),
    (61,10),(62,10),(63,10),(64,10),(65,10),(66,10),
    (67,2),(68,2),(69,2),(69,6),(70,2),(71,2),(72,1),(72,2),(72,4),
    (73,1),(73,3),(74,6),(75,1),(76,1),(77,4),(78,4),(79,5),(80,5),
    (81,1),(82,1),(83,1),(84,1),(85,1),
    (86,2),(87,2),(88,2),(89,2),(90,2),
    (91,3),(92,3),(93,2),(93,3),(94,3),
    (95,4),(96,4),(97,4),(98,4),(99,4),
    (100,5),(101,5),(102,5),(103,6),(104,6),(105,6),
    (106,7),(107,7),(108,7),(109,7),(110,7),
    (111,8),(112,8),(113,8),(114,8),(115,8),
    (116,9),(117,9),(118,9),(119,9),(120,9)
ON DUPLICATE KEY UPDATE sport_id = VALUES(sport_id);
