CREATE DATABASE IF NOT EXISTS jquery_practice;
USE jquery_practice;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price) VALUES
('Laptop', 15000000),
('Keyboard', 500000),
('Mouse', 250000),
('Monitor', 4500000);