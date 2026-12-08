-- Fresh database for the completed CS 3311 project. Does not erase the old database.
CREATE DATABASE IF NOT EXISTS pc_parts_hub_simple CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pc_parts_hub_simple;
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL,
 name VARCHAR(100) NOT NULL, brand VARCHAR(60) NOT NULL,
 price DECIMAL(10,2) NOT NULL, stock INT NOT NULL DEFAULT 0,
 description TEXT NOT NULL, specifications TEXT NOT NULL,
 compatibility VARCHAR(200) NOT NULL DEFAULT '',
 active BOOLEAN NOT NULL DEFAULT TRUE,
 FOREIGN KEY (category_id) REFERENCES categories(id), CHECK (stock >= 0), CHECK (price > 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS cart_items (
 user_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL,
 PRIMARY KEY(user_id,product_id), FOREIGN KEY(user_id) REFERENCES users(id),
 FOREIGN KEY(product_id) REFERENCES products(id), CHECK(quantity > 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL,
 customer_name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL,
 fulfillment ENUM('shipping','pickup') NOT NULL, address VARCHAR(300) NOT NULL DEFAULT '',
 status ENUM('pending','shipped','delivered','ready for pickup','picked up') NOT NULL DEFAULT 'pending',
 total DECIMAL(12,2) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS order_items (
 order_id INT NOT NULL, product_id INT NOT NULL, product_name VARCHAR(100) NOT NULL,
 quantity INT NOT NULL, unit_price DECIMAL(10,2) NOT NULL,
 PRIMARY KEY(order_id,product_id), FOREIGN KEY(order_id) REFERENCES orders(id),
 FOREIGN KEY(product_id) REFERENCES products(id), CHECK(quantity > 0)
) ENGINE=InnoDB;
-- Sample inventory. Run this script once on a new database.
INSERT IGNORE INTO categories (id,name) VALUES (1,'CPU'),(2,'GPU'),(3,'RAM'),(4,'Motherboard'),(5,'Storage'),(6,'PSU'),(7,'Case'),(8,'Console'),(9,'Games');
INSERT IGNORE INTO products (id,category_id,name,brand,price,stock,description,specifications,compatibility) VALUES
(1,1,'Ryzen 5 7600','AMD',189.99,12,'Six-core processor for a gaming build.','Socket: AM5\nCores: 6\nThreads: 12\nTDP: 65 W','AM5 motherboard, DDR5 memory'),
(2,2,'GeForce RTX 4060','NVIDIA',299.99,8,'1080p graphics card.','Memory: 8 GB GDDR6\nInterface: PCIe 4.0','PCIe x16 slot; check card dimensions and PSU'),
(3,3,'Vengeance 32GB DDR5','Corsair',89.99,15,'Two memory modules for a desktop.','Capacity: 32 GB (2 x 16 GB)\nType: DDR5\nSpeed: 5600 MT/s','DDR5 motherboard'),
(4,4,'B650 AM5 Motherboard','MSI',149.99,6,'Motherboard for an AM5 build.','Socket: AM5\nChipset: B650\nMemory: DDR5','AM5 CPU and DDR5 memory'),
(5,5,'1TB NVMe SSD','Kingston',64.99,20,'Solid state storage for games and applications.','Capacity: 1 TB\nForm factor: M.2\nInterface: NVMe','M.2 NVMe slot'),
(6,6,'650W Gold Power Supply','Corsair',79.99,5,'Power supply for a desktop PC.','Power: 650 W\nEfficiency: 80 PLUS Gold','ATX case; check component power requirements'),
(7,7,'ATX Gaming Case','NZXT',89.99,4,'Mid-tower desktop case.','Form factor: ATX mid tower','Check motherboard, GPU length and cooler height'),
(8,1,'Core i5-12400F','Intel',119.99,0,'Six-core Intel processor.','Socket: LGA1700\nCores: 6\nThreads: 12','LGA1700 motherboard; discrete GPU required'),
(9,8,'Home Gaming Console','Demo Brand',349.99,5,'Sample console listing for the store.','Storage: 1 TB\nOutput: HDMI','Check game platform and accessories'),
(10,9,'Physical Racing Game','Demo Brand',39.99,10,'Sample physical game listing.','Format: Disc\nPlatform: Demo console','Requires a compatible console with disc drive');

-- Run on an existing Picker Edition database to prepare the demo inventory.
-- Does not remove accounts, carts, orders or existing stock.
USE pc_parts_hub_simple;
START TRANSACTION;

-- Add missing size information only to the original, unchanged sample listings.
UPDATE products SET specifications = CONCAT(specifications, CHAR(10), 'Form factor: ATX')
WHERE id=4 AND name='B650 AM5 Motherboard' AND specifications=CONCAT('Socket: AM5',CHAR(10),'Chipset: B650',CHAR(10),'Memory: DDR5');
UPDATE products SET specifications = CONCAT(specifications, CHAR(10), 'Supported motherboards: ATX, Micro-ATX, Mini-ITX')
WHERE id=7 AND name='ATX Gaming Case' AND specifications='Form factor: ATX mid tower';

-- Additional sample listings. Skip names already present in the same category.
INSERT INTO products(category_id,name,brand,price,stock,description,specifications,compatibility)
SELECT c.id,'Core i5-13400F','Intel',159.99,7,'Sample Intel processor listing.',CONCAT('Socket: LGA1700',CHAR(10),'Cores: 10',CHAR(10),'Threads: 16'),'LGA1700 motherboard; discrete GPU required'
FROM categories c WHERE c.name='CPU' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Core i5-13400F');
INSERT INTO products(category_id,name,brand,price,stock,description,specifications,compatibility)
SELECT c.id,'B760 DDR4 Motherboard','MSI',119.99,6,'Sample Intel motherboard listing.',CONCAT('Socket: LGA1700',CHAR(10),'Chipset: B760',CHAR(10),'Memory: DDR4',CHAR(10),'Form factor: Micro-ATX'),'LGA1700 CPU and DDR4 memory'
FROM categories c WHERE c.name='Motherboard' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='B760 DDR4 Motherboard');
INSERT INTO products(category_id,name,brand,price,stock,description,specifications,compatibility)
SELECT c.id,'Vengeance 16GB DDR4','Corsair',39.99,12,'Sample desktop memory kit.',CONCAT('Capacity: 16 GB (2 x 8 GB)',CHAR(10),'Type: DDR4',CHAR(10),'Speed: 3200 MT/s'),'DDR4 motherboard'
FROM categories c WHERE c.name='RAM' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Vengeance 16GB DDR4');
INSERT INTO products(category_id,name,brand,price,stock,description,specifications,compatibility)
SELECT c.id,'Compact Micro-ATX Case','Demo Brand',59.99,5,'Sample compact desktop case.',CONCAT('Form factor: Micro-ATX tower',CHAR(10),'Supported motherboards: Micro-ATX, Mini-ITX'),'Micro-ATX and Mini-ITX motherboards only'
FROM categories c WHERE c.name='Case' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Compact Micro-ATX Case');
COMMIT;
