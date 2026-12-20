CREATE DATABASE IF NOT EXISTS product_management_week13 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_management_week13;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO categories (name, description) VALUES
('Electronics', 'Phones, computers, and electronic accessories'),
('Office', 'Products for work and study'),
('Home', 'Household and everyday items');

INSERT INTO products (name, description, price, category_id) VALUES
('Wireless Mouse', 'Compact ergonomic wireless mouse', 18.50, 1),
('Mechanical Keyboard', 'RGB mechanical keyboard', 79.90, 1),
('USB-C Hub', '7-in-1 USB-C adapter', 29.99, 1),
('Notebook', 'A5 lined notebook', 4.50, 2),
('Desk Organizer', 'Wooden desk organizer', 16.00, 2),
('Ballpoint Pen Set', 'Set of 12 blue pens', 8.25, 2),
('Desk Lamp', 'Adjustable LED desk lamp', 24.80, 2),
('Ceramic Mug', 'Large ceramic coffee mug', 10.50, 3),
('Storage Basket', 'Woven storage basket', 19.75, 3),
('Table Clock', 'Minimal desk clock', 22.00, 3),
('Bluetooth Speaker', 'Portable Bluetooth speaker', 35.00, 1),
('Laptop Stand', 'Foldable aluminum stand', 31.40, 1),
('Webcam', '1080p USB webcam', 44.90, 1),
('Index Cards', 'Pack of 100 index cards', 5.20, 2),
('File Folder Set', 'Set of 10 file folders', 12.60, 2),
('Stapler', 'Heavy-duty desktop stapler', 14.20, 2),
('Whiteboard', 'Small magnetic whiteboard', 21.30, 2),
('Planter', 'Small ceramic plant pot', 13.40, 3),
('Kitchen Timer', 'Digital countdown timer', 9.80, 3),
('Towel Set', 'Set of cotton towels', 27.50, 3),
('Phone Charger', 'Fast USB-C wall charger', 17.90, 1),
('Cable Set', 'Assorted charging cables', 11.50, 1),
('Calendar', '2026 desktop calendar', 7.25, 2),
('Wall Hook', 'Decorative adhesive hook set', 6.75, 3),
('Monitor Cleaning Kit', 'Screen cleaning solution and cloth', 15.60, 1);
