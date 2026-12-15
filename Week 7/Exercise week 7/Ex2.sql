USE shop_db;

-- 1. Revenue by category
SELECT
    c.name AS category_name,
    SUM(oi.price * oi.quantity) AS total_revenue
FROM categories c
INNER JOIN products p
    ON c.id = p.category_id
INNER JOIN order_items oi
    ON p.id = oi.product_id
INNER JOIN orders o
    ON oi.order_id = o.id
WHERE o.status = 'delivered'
GROUP BY c.id, c.name
ORDER BY total_revenue DESC;

-- 2. Top 5 customers by total spending
SELECT
    u.id,
    u.email,
    SUM(o.total) AS total_spending
FROM users u
INNER JOIN orders o
    ON u.id = o.user_id
WHERE o.status != 'cancelled'
GROUP BY u.id, u.email
ORDER BY total_spending DESC
LIMIT 5;

-- 3. Products that have never been sold
SELECT
    p.id,
    p.name,
    p.price,
    p.stock
FROM products p
LEFT JOIN order_items oi
    ON p.id = oi.product_id
WHERE oi.product_id IS NULL;