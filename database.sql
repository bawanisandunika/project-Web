-- ============================================================================
-- GreenLeaf Nursery & Agro Equipment Store — database setup
-- ============================================================================
-- Import with:  mysql < database.sql
-- (or: mysql -u root -p < database.sql, then enter your MySQL password)
--
-- Creates the `nursery_agro` database and exactly 5 tables:
-- users, categories, products, orders, order_items.
-- The shopping cart is NOT a table: it is held in the PHP session only
-- ($_SESSION['cart']) and is written to orders/order_items at checkout.
--
-- Demo accounts (fictional demo credentials — no real customer data):
--   Admin:    admin@nursery.demo   / Admin@123    (role: admin)
--   Customer: nimal@example.com    / Customer@123 (role: customer)
-- The password_hash values below were generated with PHP password_hash()
-- (bcrypt, cost 10) for those demo passwords. No plaintext password is
-- stored in this file. Change or remove these demo accounts before any
-- real deployment.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS nursery_agro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nursery_agro;

-- Users are created in dependency order: users and categories first,
-- then products (references categories), then orders (references users),
-- then order_items (references orders and products).
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL CHECK (price > 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image_url VARCHAR(255) NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Preparing','Delivered','Cancelled') DEFAULT 'Pending',
    payment_method VARCHAR(20) DEFAULT 'Cash on Delivery',
    delivery_name VARCHAR(100),
    delivery_phone VARCHAR(20),
    delivery_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    line_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    data MEDIUMTEXT NOT NULL,
    last_access INT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------------------
-- Seed data: demo users (bcrypt hashes, see header comment)
-- ----------------------------------------------------------------------------
INSERT INTO users (full_name, email, phone, address, password_hash, role) VALUES
('Demo Administrator', 'admin@nursery.demo', '0771234567', 'No. 12, Galle Road, Galle, Sri Lanka', '$2y$10$dmKXgoZQZYDxz8/ZVA9IbuQ0zH3QPamYEhcNjiDP63V9ED18fKQfe', 'admin'),
('Nimal Perera', 'nimal@example.com', '0712345678', 'No. 45, Main Street, Matara, Sri Lanka', '$2y$10$fLIg3HlNkBj9YqD0pcBQ4eTbRAjP7sxXEnZgpH7Vn0l19Cdc/KaCC', 'customer')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- ----------------------------------------------------------------------------
-- Seed data: 5 categories
-- ----------------------------------------------------------------------------
INSERT INTO categories (id, name, description) VALUES
(1, 'Plants', 'Indoor and outdoor plants for homes and gardens.'),
(2, 'Seedlings', 'Young seedlings ready for transplanting.'),
(3, 'Gardening Tools', 'Hand tools and equipment for everyday gardening.'),
(4, 'Watering Accessories', 'Hoses, cans and fittings for watering plants.'),
(5, 'Agro Equipment', 'Larger equipment for farms and home gardens.')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description);

-- ----------------------------------------------------------------------------
-- Seed data: 16 products (image_url is NULL — the site shows a coloured
-- tile with the product initial instead of an external image).
-- Includes 1 out-of-stock product (stock 0) and 1 low-stock product
-- (stock 2).
-- ----------------------------------------------------------------------------
INSERT INTO products (id, category_id, name, description, price, stock, image_url, is_active) VALUES
(1, 1, 'Mango Plant (Grafted)', 'Grafted mango plant, about 2 feet tall, ready for planting in home gardens.', 850.00, 25, NULL, 1),
(2, 1, 'Rose Plant (Red)', 'Healthy red rose plant in a nursery bag, ready to flower within a few weeks.', 450.00, 40, NULL, 1),
(3, 1, 'Money Plant in Pot', 'Indoor money plant in a decorative plastic pot. Needs indirect sunlight and little water.', 650.00, 18, NULL, 1),
(4, 1, 'Orchid Plant (Purple)', 'Purple orchid plant in a small pot. Ideal as an indoor decorative plant.', 1200.00, 12, NULL, 1),
(5, 2, 'Tomato Seedlings (Pack of 10)', 'Pack of 10 healthy tomato seedlings, about 4 weeks old and ready to transplant.', 350.00, 60, NULL, 1),
(6, 2, 'Chilli Seedlings (Pack of 10)', 'Pack of 10 chilli seedlings suitable for home gardens and pots.', 300.00, 55, NULL, 1),
(7, 2, 'Lettuce Seedlings (Pack of 12)', 'Pack of 12 lettuce seedlings for salads and home vegetable gardens.', 280.00, 30, NULL, 1),
(8, 3, 'Garden Hand Trowel', 'Strong steel hand trowel with a comfortable grip for digging and planting.', 550.00, 35, NULL, 1),
(9, 3, 'Pruning Shears', 'Sharp pruning shears for cutting small branches and trimming plants safely.', 950.00, 20, NULL, 1),
(10, 3, 'Gardening Gloves (Pair)', 'Durable gardening gloves that protect hands from thorns, soil and cuts. One size.', 480.00, 50, NULL, 1),
(11, 4, 'Watering Can (10 Litre)', '10 litre plastic watering can with a rose head for gentle watering.', 1100.00, 15, NULL, 1),
(12, 4, 'Garden Hose Pipe (15m)', '15 metre flexible garden hose pipe with fittings for a standard tap.', 1850.00, 10, NULL, 1),
(13, 4, 'Spray Bottle (1 Litre)', '1 litre hand spray bottle for watering seedlings and indoor plants.', 320.00, 45, NULL, 1),
(14, 5, 'Organic Compost (5kg Bag)', '5kg bag of organic compost to improve soil fertility for vegetables and flowers.', 750.00, 2, NULL, 1),
(15, 5, 'Knapsack Sprayer (16 Litre)', '16 litre knapsack sprayer for spraying fertiliser and pesticides on crops.', 4850.00, 8, NULL, 1),
(16, 5, 'Wheelbarrow (Steel)', 'Steel wheelbarrow for carrying soil, compost and garden waste. Assembly required.', 12500.00, 0, NULL, 1)
ON DUPLICATE KEY UPDATE
    category_id = VALUES(category_id), name = VALUES(name),
    description = VALUES(description), price = VALUES(price),
    stock = VALUES(stock), image_url = VALUES(image_url),
    is_active = VALUES(is_active);

-- No seed orders are included: orders are created only when a customer
-- checks out. The demo customer account has an empty order history
-- until an order is placed.
