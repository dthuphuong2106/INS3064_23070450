CREATE DATABASE IF NOT EXISTS product_app_week15 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app_week15;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Seed a fresh installation without changing an existing catalog.
START TRANSACTION;
SET @product_app_week15_seed = NOT EXISTS (SELECT 1 FROM categories)
    AND NOT EXISTS (SELECT 1 FROM products);

INSERT INTO categories (name, description)
SELECT 'Stationery', 'Writing and study supplies' WHERE @product_app_week15_seed = 1
UNION ALL SELECT 'Electronics', 'Accessories for everyday devices' WHERE @product_app_week15_seed = 1
UNION ALL SELECT 'Office', 'Tools for desks and workspaces' WHERE @product_app_week15_seed = 1;

INSERT INTO products (name, description, price, category_id)
SELECT sample.name, sample.description, sample.price, categories.id
FROM (
    SELECT 'A5 Grid Notebook' AS name, 'Grid paper notebook with 80 sheets.' AS description,
    4.50 AS price, 'Stationery' AS category
    UNION ALL SELECT 'Black Gel Pen', 'Fine-tip black ink pen.', 2.25, 'Stationery'
    UNION ALL SELECT 'Desk Organizer', 'Compact tray with three compartments.', 12.00, 'Office'
    UNION ALL SELECT 'USB-C Cable', 'One-meter USB-C charging cable.', 8.50, 'Electronics'
    UNION ALL SELECT 'Wireless Mouse', 'Compact wireless optical mouse.', 19.90, 'Electronics'
    UNION ALL SELECT 'Highlighter Set', 'Pack of four pastel highlighters.', 5.60, 'Stationery'
    UNION ALL SELECT 'Weekly Planner', 'Undated weekly planning pad.', 6.75, 'Stationery'
    UNION ALL SELECT 'Laptop Stand', 'Adjustable aluminum stand.', 25.50, 'Office'
    UNION ALL SELECT 'USB Hub', 'Four-port USB hub.', 14.90, 'Electronics'
    UNION ALL SELECT 'Binder Clips', 'Pack of twelve medium binder clips.', 3.10, 'Office'
    UNION ALL SELECT 'Mechanical Pencil', 'Mechanical pencil with 0.5 mm lead.', 3.40, 'Stationery'
    UNION ALL SELECT 'Desk Mat', 'Large fabric desk mat.', 11.00, 'Office'
) AS sample
JOIN categories ON categories.name = sample.category
WHERE @product_app_week15_seed = 1;
COMMIT;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    remember_expires_at BIGINT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_remember_token (remember_token)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_rate_limits (
    ip_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    failures VARCHAR(128) CHARACTER SET ascii NOT NULL DEFAULT '[]',
    updated_at BIGINT UNSIGNED NOT NULL,
    KEY ix_login_rate_limits_updated (updated_at)
) ENGINE=InnoDB;
