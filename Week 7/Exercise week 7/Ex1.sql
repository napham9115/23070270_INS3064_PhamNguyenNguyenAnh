USE shop_db;

-- 1. Get the list of orders with customer information
SELECT
    o.id AS order_id,
    u.email AS customer_email,
    o.total,
    o.status,
    o.created_at
FROM orders o
INNER JOIN users u
    ON o.user_id = u.id;

-- 2. Get products with category name
SELECT
    p.id,
    p.name AS product_name,
    p.price,
    p.stock,
    c.name AS category_name
FROM products p
LEFT JOIN categories c
    ON p.category_id = c.id;

-- 3. Get categories that have no products
SELECT
    c.id,
    c.name AS category_name
FROM categories c
LEFT JOIN products p
    ON c.id = p.category_id
WHERE p.id IS NULL;