INSERT INTO products (name, description, price, category) VALUES
('Rice', 'High quality Basmati rice', 40.00, 'Food'),
('Shampoo', 'Herbal shampoo for all hair types', 120.00, 'Personal Care'),
('LED Bulb', 'Energy saving LED bulb', 80.00, 'Electronics'),
('Toothpaste', 'Fluoride-rich for strong teeth', 60.00, 'Personal Care'),
('Cooking Oil', '1L Soybean oil pack', 160.00, 'Food');

ALTER TABLE orders
ADD COLUMN delivery_person_id INT DEFAULT NULL,
ADD COLUMN status ENUM('Pending', 'Shipped', 'Delivered') DEFAULT 'Pending';

INSERT INTO products (name, description, price, category, image) VALUES
('Bluetooth Speaker', 'Portable speaker with rich bass.', 1500.00, 'Electronics', 'assets/products/bluetooth speaker.jpg'),
('Yoga Mat', 'Eco-friendly non-slip mat.', 900.00, 'Fitness', 'assets/products/yoga mat.jpg'),
('Leather Wallet', 'Premium genuine leather wallet.', 1200.00, 'Accessories', 'assets/products/leather wallet.jpg'),
('Cookware Set', 'Non-stick pots and pans.', 3500.00, 'Home & Kitchen', 'assets/products/cookware.jpg'),
('Running Shoes', 'Lightweight and breathable.', 2700.00, 'Footwear', 'assets/products/shoes.jpg'),
('Wireless Mouse', 'Rechargeable ergonomic design.', 800.00, 'Computers', 'assets/products/wireless mouse.jpg');

UPDATE products SET image = 'assets/products/basmati rice.jpg' WHERE id = 1;
UPDATE products SET image = 'assets/products/bluetooth speaker.jpg' WHERE name = 'Bluetooth Speaker';
UPDATE products SET image = 'assets/products/yoga mat.jpg' WHERE name = 'Yoga Mat';
UPDATE products SET image = 'assets/products/leather wallet.jpg' WHERE name = 'Leather Wallet';
UPDATE products SET image = 'assets/products/cookware set.jpg' WHERE name = 'Cookware Set';
UPDATE products SET image = 'assets/products/shoes.jpg' WHERE name = 'Running Shoes';
UPDATE products SET image = 'assets/products/wireless mouse.jpg' WHERE name = 'Wireless Mouse';


ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL;
