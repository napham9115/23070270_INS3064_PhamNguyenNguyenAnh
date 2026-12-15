USE shop_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

# Exercise 1: Basic CRUD
-- 1. Insert 10 products
INSERT INTO products (name, price, stock, category_id)
VALUES
('Laptop', 1200, 15, 1),
('Mouse', 25, 50, 2),
('Keyboard', 80, 30, 2),
('Monitor', 250, 12, 1),
('Phone', 900, 20, 1),
('Headphones', 150, 8, 2),
('Desk', 180, 5, 3),
('Chair', 120, 0, 3),
('Notebook', 10, 100, 4),
('Pen', 5, 0, 4);

-- 2. Select products with price > 100
SELECT * FROM products
WHERE price > 100;

-- 3. Update product price
UPDATE products
SET price = 1100
WHERE name = 'Laptop';

-- 4. Delete out-of-stock products
DELETE FROM products
WHERE stock = 0;

# Exercise 2: Advanced Queries
-- 1. Get the 5 most expensive products
SELECT * FROM products
ORDER BY price DESC
LIMIT 5;

-- 2. Search products by name
SELECT * FROM products
WHERE name LIKE '%phone%';

-- 3. Count products by category
SELECT category, COUNT(*) AS total_products
FROM products
GROUP BY category;

-- 4. Pagination: 10 products per page

-- Page 1
SELECT * FROM products
LIMIT 0, 10;

-- Page 2
SELECT * FROM products
LIMIT 10, 10;

-- Page 3
SELECT * FROM products
LIMIT 20, 10;

# Exercise 3: Reporting 
-- 1. Total number of products
SELECT COUNT(*) AS total_products
FROM products;

-- 2. Total inventory value
SELECT SUM(price * stock) AS inventory_value
FROM products;

-- 3. Products that are almost out of stock
SELECT * FROM products
WHERE stock < 10;

-- 4. Rank products by price
SELECT
    name,
    price,
    RANK() OVER (ORDER BY price DESC) AS price_rank
FROM products;
