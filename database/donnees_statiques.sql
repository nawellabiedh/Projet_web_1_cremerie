-- =====================================================================
-- Données de démonstration — Cône
-- Association des glaciers et des glacières du Canada
--
-- À exécuter APRÈS schema.sql.
-- Le script peut être relancé autant de fois que nécessaire :
-- il vide les tables avant de les remplir.
--
-- Mot de passe de tous les comptes de démonstration : Password1
-- =====================================================================

USE cremerie;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE reviews;
TRUNCATE TABLE favorites;
TRUNCATE TABLE products;
TRUNCATE TABLE shop_images;
TRUNCATE TABLE shops;
TRUNCATE TABLE customer_profiles;
TRUNCATE TABLE users;
TRUNCATE TABLE cities;
TRUNCATE TABLE provinces;
SET FOREIGN_KEY_CHECKS = 1;


-- ---------------------------------------------------------------------
-- Provinces et territoires
-- ---------------------------------------------------------------------
INSERT INTO provinces (id, name, code) VALUES
(1,  'Québec',                    'QC'),
(2,  'Ontario',                   'ON'),
(3,  'Colombie-Britannique',      'BC'),
(4,  'Alberta',                   'AB'),
(5,  'Manitoba',                  'MB'),
(6,  'Saskatchewan',              'SK'),
(7,  'Nouvelle-Écosse',           'NS'),
(8,  'Nouveau-Brunswick',         'NB'),
(9,  'Terre-Neuve-et-Labrador',   'NL'),
(10, 'Île-du-Prince-Édouard',     'PE'),
(11, 'Yukon',                     'YT'),
(12, 'Territoires du Nord-Ouest', 'NT'),
(13, 'Nunavut',                   'NU');


-- ---------------------------------------------------------------------
-- Villes
-- ---------------------------------------------------------------------
INSERT INTO cities (id, province_id, name) VALUES
(1,  1, 'Montréal'),
(2,  1, 'Québec'),
(3,  1, 'Sherbrooke'),
(4,  1, 'Trois-Rivières'),
(5,  1, 'Laval'),
(6,  1, 'Gatineau'),
(7,  1, 'Magog'),
(8,  2, 'Toronto'),
(9,  2, 'Ottawa'),
(10, 2, 'Hamilton'),
(11, 3, 'Vancouver'),
(12, 3, 'Victoria'),
(13, 4, 'Calgary'),
(14, 4, 'Edmonton'),
(15, 5, 'Winnipeg'),
(16, 7, 'Halifax'),
(17, 8, 'Moncton');


-- ---------------------------------------------------------------------
-- Comptes
-- Mot de passe commun : Password1
-- ---------------------------------------------------------------------
INSERT INTO users (id, first_name, last_name, email, password_hash, role) VALUES
(1, 'Alex',      'Admin',    'admin@cone.ca',
    '$2y$10$zcKMk9uDVBCMiRDbY/JJneZbN2kHIri1i0j9zZjgdQyi7yWI2fDdW', 'admin'),
(2, 'Caramelia', 'Gonzales', 'caramelia@cone.ca',
    '$2y$10$kU84U0.2KyGFPBPKFeDfBuYdXBc9PWfz8a3nTfiJzBj8o1IrvPRQS', 'proprietaire'),
(3, 'Marc',      'Tremblay', 'marc@cone.ca',
    '$2y$10$J49HGcLrWjabab3N/I5Of.xol8OA/HqwlMgqngta3nM42lSREhe2O', 'proprietaire'),
(4, 'Étienne',   'Boucher',  'etienne@cone.ca',
    '$2y$10$u.4h32gFYb690VXvKt9TVuFu/HFEsIMXY/K7Qjfa4.JF7SoLiAXeG', 'client'),
(5, 'Sophie',    'Nadeau',   'sophie@cone.ca',
    '$2y$10$u.4h32gFYb690VXvKt9TVuFu/HFEsIMXY/K7Qjfa4.JF7SoLiAXeG', 'client');


-- ---------------------------------------------------------------------
-- Profils clients
-- Seuls les clients en ont un : c'est volontaire, ça permet de vérifier
-- que les requêtes utilisent bien LEFT JOIN et non JOIN.
-- ---------------------------------------------------------------------
INSERT INTO customer_profiles (id, user_id, city_id, phone, address, birth_date, postal_code) VALUES
(1, 4, 5, '450 555-0142', '1820, boulevard Curé-Labelle', '1987-03-14', 'H7T 1L4'),
(2, 5, 3, '819 555-0198', '455, rue King Ouest',          '1995-11-02', 'J1H 1R4');


-- ---------------------------------------------------------------------
-- Crèmeries
-- ---------------------------------------------------------------------
INSERT INTO shops (id, owner_id, city_id, name, description, address, postal_code, latitude, longitude) VALUES
(1, 3, 1, 'La Glacière du Vieux-Port',
   'Crème glacée molle préparée chaque matin, dans une ancienne boutique de quai. Les parfums changent selon les arrivages des producteurs du Québec.',
   '112, rue de la Commune Ouest', 'H2Y 2C7', 45.50194000, -73.55365000),

(2, 2, 4, 'Crèmerie Caramelia',
   'Petite crèmerie de quartier ouverte d''avril à octobre. Spécialité maison : le caramel à la fleur de sel, fait sur place en petites quantités.',
   '1425, rue Notre-Dame Centre', 'G9A 4X5', 46.34390000, -72.54180000),

(3, 3, 1, 'Gelato Bella',
   'Gelato à l''italienne, sans colorant ni arôme artificiel. Options véganes offertes toute l''année.',
   '6810, boulevard Saint-Laurent', 'H2S 3C7', 45.52980000, -73.60450000),

(4, 2, 2, 'Sorbets du Fleuve',
   'Sorbets aux fruits du Québec, sans produits laitiers. Idéal pour les intolérances et les régimes véganes.',
   '88, rue Saint-Paul', 'G1K 3V9', 46.81390000, -71.21080000),

(5, 3, 3, 'Le Cornet Doré',
   'Crème glacée artisanale et yogourt glacé, avec une grande terrasse donnant sur la rivière Magog.',
   '240, rue Dufferin', 'J1H 4M2', 45.40420000, -71.88930000),

(6, 2, 8, 'Arctic Scoop',
   'Artisan ice cream shop with rotating seasonal flavours and a dedicated gluten-free counter.',
   '455 Queen Street West', 'M5V 2A9', 43.64810000, -79.39620000);


-- ---------------------------------------------------------------------
-- Catégories des crèmeries
-- ---------------------------------------------------------------------
INSERT INTO shop_categories (shop_id, category) VALUES
(1, 'Molle'),
(1, 'Crème glacée'),
(2, 'Crème glacée'),
(3, 'Gelato'),
(3, 'Végane'),
(4, 'Sorbet'),
(4, 'Sans produits laitiers'),
(4, 'Végane'),
(5, 'Crème glacée'),
(5, 'Yogourt glacé'),
(6, 'Crème glacée'),
(6, 'Sans gluten');


-- ---------------------------------------------------------------------
-- Images des crèmeries
-- Adresses réelles et stables, pour que l'aperçu fonctionne.
-- ---------------------------------------------------------------------
-- ---------------------------------------------------------------------
-- Images des cremeries : photos reelles de glaces et gelato
-- ---------------------------------------------------------------------

-- ---------------------------------------------------------------------
-- Images des cremeries : photos reelles de glaces et gelato
-- ---------------------------------------------------------------------

INSERT INTO shop_images (shop_id, image_url, caption, position) VALUES

-- La Glaciere du Vieux-Port
(1, 'https://images.unsplash.com/photo-1752962639070-54f854d78aff?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Vitrine de glaces artisanales', 1),

(1, 'https://images.unsplash.com/photo-1756728504462-931c45d550ad?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Cornets et glaces molles', 2),

(1, 'https://images.pexels.com/photos/5061192/pexels-photo-5061192.jpeg?auto=compress&dpr=1&h=750&w=1260',
    'Selection de parfums de gelato', 3),

-- Cremerie Caramelia
(2, 'https://images.unsplash.com/photo-1753997737223-a54d0834a12e?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Comptoir de glaces', 1),

(2, 'https://images.unsplash.com/photo-1752962639070-54f854d78aff?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Vitrine de parfums', 2),

-- Gelato Bella
(3, 'https://images.unsplash.com/photo-1765478006783-2df9698dfef6?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Assortiment de gelato italien', 1),

(3, 'https://images.unsplash.com/photo-1753997737223-a54d0834a12e?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Presentation des parfums', 2),

-- Sorbets du Fleuve
(4, 'https://images.unsplash.com/photo-1753997738771-59eb766c75df?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Vitrine de sorbets', 1),

-- Le Cornet Dore
(5, 'https://images.unsplash.com/photo-1756728504462-931c45d550ad?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Cornets de glaces artisanales', 1),

(5, 'https://images.unsplash.com/photo-1753997738771-59eb766c75df?auto=format&fit=crop&fm=jpg&ixlib=rb-4.1.0&q=60&w=3000',
    'Parfums de glaces', 2),

-- Arctic Scoop
(6, 'https://images.pexels.com/photos/5061192/pexels-photo-5061192.jpeg?auto=compress&dpr=1&h=750&w=1260',
    'Vitrine de gelato', 1);-- ---------------------------------------------------------------------
-- Produits
-- ---------------------------------------------------------------------
INSERT INTO products (id, shop_id, name, price) VALUES
(1,  1, 'Cornet simple vanille',        4.50),
(2,  1, 'Cornet double chocolat',       6.75),
(3,  1, 'Trempette au chocolat noir',   1.25),
(4,  1, 'Banana split',                 9.95),
(5,  2, 'Cornet caramel fleur de sel',  5.50),
(6,  2, 'Sundae caramel maison',        7.95),
(7,  2, 'Pot de caramel (250 ml)',     11.00),
(8,  3, 'Gelato pistache (petit)',      5.25),
(9,  3, 'Gelato stracciatella (grand)', 7.50),
(10, 3, 'Gelato végane mangue',         6.00),
(11, 4, 'Sorbet fraise du Québec',      4.95),
(12, 4, 'Sorbet bleuet sauvage',        5.25),
(13, 5, 'Yogourt glacé nature',         4.75),
(14, 5, 'Cornet trempé érable',         6.25),
(15, 6, 'Gluten-free waffle cone',      6.50),
(16, 6, 'Seasonal scoop',               5.00);


-- ---------------------------------------------------------------------
-- Favoris
-- Clé primaire composée : un client ne peut pas enregistrer deux fois
-- la même crèmerie.
-- ---------------------------------------------------------------------
INSERT INTO favorites (user_id, shop_id) VALUES
(4, 1),
(4, 3),
(4, 5),
(5, 2),
(5, 1);


-- ---------------------------------------------------------------------
-- Avis
-- Un seul avis par client et par crèmerie.
-- ---------------------------------------------------------------------
INSERT INTO reviews (user_id, shop_id, rating, comment) VALUES
(4, 1, 5, 'On y va en famille depuis trois étés. Les enfants adorent la trempette au chocolat, et le personnel prend le temps d''expliquer les allergènes.'),
(4, 2, 4, 'Le caramel à la fleur de sel vaut le détour. Un peu d''attente le week-end, mais ça avance vite.'),
(4, 3, 5, 'Enfin du gelato végane qui a du goût. La mangue est excellente.'),
(5, 1, 4, 'Très bon produit, portions généreuses. Dommage qu''il n''y ait pas de places assises.'),
(5, 3, 5, 'Ma crèmerie préférée à Montréal. La pistache est la vraie, pas l''aromatisée.'),
(5, 5, 3, 'La terrasse est magnifique, mais le service était lent le jour de ma visite.');


-- ---------------------------------------------------------------------
-- Commandes
-- Aucun total n'est enregistré : il se calcule à partir des lignes.
-- ---------------------------------------------------------------------
INSERT INTO orders (id, user_id, order_number, status, created_at) VALUES
(1, 4, 'CMD-2026-0001', 'payee',   '2026-06-14 18:42:00'),
(2, 4, 'CMD-2026-0007', 'payee',   '2026-07-02 14:15:00'),
(3, 5, 'CMD-2026-0012', 'payee',   '2026-07-19 20:05:00'),
(4, 5, 'CMD-2026-0015', 'annulee', '2026-08-03 16:30:00');


-- ---------------------------------------------------------------------
-- Lignes de commande
-- unit_price est le prix AU MOMENT de l'achat : la ligne 3 conserve
-- un ancien prix, plus bas que le prix actuel du produit.
-- ---------------------------------------------------------------------
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
-- Commande 1 : total = 4.50*2 + 6.75 + 1.25*2 = 18.25
(1, 1, 2, 4.50),
(1, 2, 1, 6.75),
(1, 3, 2, 1.25),
-- Commande 2 : total = 5.25 + 7.50 = 12.75  (le gelato a augmenté depuis)
(2, 8, 1, 4.95),
(2, 9, 1, 7.50),
-- Commande 3 : total = 5.50*3 + 7.95 = 24.45
(3, 5, 3, 5.50),
(3, 6, 1, 7.95),
-- Commande 4 (annulée) : total = 9.95
(4, 4, 1, 9.95);


-- ---------------------------------------------------------------------
-- Vérifications rapides
-- ---------------------------------------------------------------------
-- SELECT COUNT(*) FROM shops;
-- SELECT o.order_number, SUM(oi.quantity * oi.unit_price) AS total
-- FROM orders o
-- JOIN order_items oi ON oi.order_id = o.id
-- GROUP BY o.id, o.order_number;
