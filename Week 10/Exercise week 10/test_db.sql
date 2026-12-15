
CREATE DATABASE IF NOT EXISTS test_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE test_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price, stock) VALUES
('Laptop', 'Dell laptop', 15000000, 10),
('Mouse', 'Wireless mouse', 250000, 30),
('Keyboard', 'Mechanical keyboard', 850000, 15),
('Monitor', '24 inch monitor', 3200000, 8),
('Headphones', 'Bluetooth headphones', 1200000, 20);
