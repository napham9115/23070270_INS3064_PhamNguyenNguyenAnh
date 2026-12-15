-- 1. Get list of users who have placed orders
SELECT DISTINCT
    u.id,
    u.email
FROM users u
INNER JOIN orders o
    ON u.id = o.user_id;

-- 2. Calculate total revenue by month
SELECT
    DATE_FORMAT(o.created_at, '%Y-%m') AS month,
    SUM(oi.price * oi.quantity) AS total_revenue
FROM orders o
INNER JOIN order_items oi
    ON o.id = oi.order_id
WHERE o.status = 'delivered'
GROUP BY DATE_FORMAT(o.created_at, '%Y-%m')
ORDER BY month DESC;

-- 3. Top 5 best-selling products
SELECT
    p.id,
    p.name,
    SUM(oi.quantity) AS total_sold
FROM products p
INNER JOIN order_items oi
    ON p.id = oi.product_id
INNER JOIN orders o
    ON oi.order_id = o.id
WHERE o.status = 'delivered'
GROUP BY p.id, p.name
ORDER BY total_sold DESC
LIMIT 5;