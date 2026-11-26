CREATE DATABASE IF NOT EXISTS oja_market CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oja_market;
CREATE TABLE admins(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE products(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, category VARCHAR(60) NOT NULL, price INT NOT NULL, stock INT NOT NULL DEFAULT 0, emoji VARCHAR(8) DEFAULT '📦', description VARCHAR(255) DEFAULT '');
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY, ref VARCHAR(12) UNIQUE NOT NULL, name VARCHAR(100) NOT NULL, phone VARCHAR(30) NOT NULL, address VARCHAR(255) NOT NULL, payment VARCHAR(30) NOT NULL, total INT NOT NULL, status ENUM('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE order_items(id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT, name VARCHAR(150) NOT NULL, price INT NOT NULL, qty INT NOT NULL, FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE);
-- Default admin: username admin / password "password". CHANGE IT after first login.
INSERT INTO admins(username,password_hash) VALUES('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
INSERT INTO products(name,category,price,stock,emoji,description) VALUES
('Smartphone 128GB, dual SIM','Phones & Gadgets',185000,20,'📱','6.5-inch display, 5000mAh battery'),
('Wireless noise-cancelling headphones','Phones & Gadgets',64000,35,'🎧','30-hour battery'),
('20,000mAh power bank','Phones & Gadgets',17500,80,'🔋','Fast charging, dual USB'),
('14-inch laptop, 16GB RAM, 512GB SSD','Computers',610000,10,'💻','Lightweight, all-day battery'),
('27-inch 4K monitor','Computers',235000,12,'🖥️','IPS panel, HDMI and USB-C'),
('Mechanical keyboard','Computers',32000,40,'⌨️','Hot-swappable switches'),
('Non-stick cookware set, 10 pieces','Home & Kitchen',58000,25,'🍳','Induction-ready'),
('Standing fan, 18-inch','Home & Kitchen',34000,30,'🌀','3 speeds, remote control'),
('Orthopedic mattress, queen','Home & Kitchen',189000,8,'🛏️','Medium-firm, 10-year warranty'),
('Running sneakers','Fashion',42000,50,'👟','Breathable mesh, all sizes'),
('Leather handbag','Fashion',35000,18,'👜','Genuine leather'),
('Ankara dress','Fashion',27500,22,'👗','Tailored fit'),
('Shea butter body cream, 500ml','Beauty & Care',6500,100,'🧴','Unrefined, fragrance-free'),
('Hair dryer, 2200W','Beauty & Care',21000,28,'🪮','Ionic, 3 heat settings'),
('Long-grain parboiled rice, 25kg','Groceries',52000,60,'🍚','Stone-free, sealed bag'),
('Vegetable oil, 5 litres','Groceries',13500,90,'🫒','Cholesterol-free'),
('Digital blood pressure monitor','Health',19500,26,'🩺','Memory for 90 readings'),
('Car tyre 205/55 R16','Auto',68000,16,'🛞','All-season'),
('Dash camera, 1080p','Auto',26500,24,'📹','Night vision, loop recording'),
('21-speed mountain bike','Sports',165000,7,'🚲','Aluminium frame'),
('Ergonomic office chair','Books & Office',98000,14,'🪑','Lumbar support'),
('Baby stroller, lightweight','Baby & Kids',72000,11,'🚼','One-hand fold'),
('Cordless drill, 18V, 2 batteries','Tools & Garden',56000,19,'🔨','Includes 20-piece bit set'),
('200W solar panel kit','Tools & Garden',185000,9,'☀️','Controller and cables included');
