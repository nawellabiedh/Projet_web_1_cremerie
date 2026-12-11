CREATE DATABASE IF NOT EXISTS cremerie
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cremerie;

CREATE TABLE provinces (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    code CHAR(2)     NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cities (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    province_id INT          NOT NULL,
    name        VARCHAR(100) NOT NULL,
    CONSTRAINT fk_cities_province
        FOREIGN KEY (province_id) REFERENCES provinces(id)
        ON DELETE RESTRICT,
    UNIQUE KEY uq_city_province (province_id, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    first_name    VARCHAR(100) NOT NULL,
    last_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('client', 'proprietaire', 'admin') NOT NULL DEFAULT 'client',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                           ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customer_profiles (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL UNIQUE,
    city_id     INT NULL,
    phone       VARCHAR(20),
    address     VARCHAR(255),
    birth_date  DATE,
    postal_code VARCHAR(10),
    CONSTRAINT fk_profiles_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_profiles_city
        FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE shops (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    owner_id    INT          NOT NULL,
    city_id     INT          NOT NULL,
    name        VARCHAR(150) NOT NULL,
    description TEXT,
    address     VARCHAR(255) NOT NULL,
    postal_code VARCHAR(10),
    latitude    DECIMAL(10,8),
    longitude   DECIMAL(11,8),
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                         ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_shops_owner
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_shops_city
        FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE shop_images (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    shop_id   INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    caption   VARCHAR(255),
    position  TINYINT NOT NULL DEFAULT 1,
    CONSTRAINT fk_images_shop
        FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name    VARCHAR(150) NOT NULL,
    price   DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_products_shop
        FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE favorites (
    user_id    INT NOT NULL,
    shop_id    INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, shop_id),
    CONSTRAINT fk_favorites_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_favorites_shop
        FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    user_id    INT NOT NULL,
    shop_id    INT NOT NULL,
    rating     TINYINT NOT NULL,
    comment    TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, shop_id),
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_reviews_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_shop
        FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE orders (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    status       ENUM('payee', 'annulee') NOT NULL DEFAULT 'payee',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_items_quantity CHECK (quantity > 0),
    CONSTRAINT fk_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- =====================================================================
--  Ajout des catégories de crèmeries
--  À exécuter une seule fois sur la base « cremerie » déjà en place.
--  Le script ne touche à aucune donnée existante.
-- =====================================================================

USE cremerie;

-- ---------------------------------------------------------------------
--  Table de référence : la liste des catégories possibles.
--  Elle existe pour elle-même : les filtres de la page d'accueil et les
--  cases du formulaire la lisent, même quand aucune crèmerie n'est encore
--  rattachée à une catégorie.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    name VARCHAR(50) NOT NULL,
    PRIMARY KEY (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (name) VALUES
('Crème glacée'),
('Gelato'),
('Granita'),
('Kulfi'),
('Molle'),
('Paletas'),
('Roulée'),
('Sans gluten'),
('Sans noix'),
('Sans produits laitiers'),
('Sorbet'),
('Végane'),
('Yogourt glacé');

-- ---------------------------------------------------------------------
--  Table de liaison : quelles catégories chaque crèmerie propose.
--  Clé primaire composée (shop_id, category) : une même catégorie ne peut
--  pas être enregistrée deux fois pour une crèmerie.
--  ON DELETE CASCADE côté crèmerie : les liens partent avec elle.
--  ON DELETE RESTRICT côté catégorie : on ne peut pas supprimer une
--  catégorie encore utilisée.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS shop_categories (
    shop_id  INT         NOT NULL,
    category VARCHAR(50) NOT NULL,
    PRIMARY KEY (shop_id, category),
    CONSTRAINT fk_shop_categories_shop
        FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    CONSTRAINT fk_shop_categories_category
        FOREIGN KEY (category) REFERENCES categories(name) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Vérification
-- ---------------------------------------------------------------------
SELECT (SELECT COUNT(*) FROM categories)      AS categories_disponibles,
       (SELECT COUNT(*) FROM shop_categories) AS liaisons_existantes;
