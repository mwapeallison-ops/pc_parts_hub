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
