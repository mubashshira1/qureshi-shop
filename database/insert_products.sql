INSERT INTO products (name, description, price, category) VALUES
('Rice', 'High quality Basmati rice', 40.00, 'Food'),
('Shampoo', 'Herbal shampoo for all hair types', 120.00, 'Personal Care'),
('LED Bulb', 'Energy saving LED bulb', 80.00, 'Electronics'),
('Toothpaste', 'Fluoride-rich for strong teeth', 60.00, 'Personal Care'),
('Cooking Oil', '1L Soybean oil pack', 160.00, 'Food');

ALTER TABLE orders
ADD COLUMN delivery_person_id INT DEFAULT NULL,
ADD COLUMN status ENUM('Pending', 'Shipped', 'Delivered') DEFAULT 'Pending';
