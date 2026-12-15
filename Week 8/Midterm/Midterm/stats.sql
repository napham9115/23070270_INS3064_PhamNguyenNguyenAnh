
-- Select the database to use
USE midterm;

-- Query 1: INNER JOIN
-- Display document requests together with their corresponding document type information
SELECT
    dr.request_code,
    dr.purpose,
    dr.copies_count,
    dr.status,
    dt.type_code,
    dt.name AS document_name
FROM document_requests dr
INNER JOIN document_types dt
    ON dr.type_code = dt.type_code;

-- Query 2: LEFT JOIN + COUNT + GROUP BY
-- Count the total number of requests for each document type, including types with no requests
SELECT
    dt.type_code,
    dt.name AS document_name,
    COUNT(dr.request_code) AS total_requests
FROM document_types dt
LEFT JOIN document_requests dr
    ON dt.type_code = dr.type_code
GROUP BY dt.type_code, dt.name
ORDER BY dt.type_code ASC;

-- Query 3: GROUP BY + COUNT + SUM + HAVING
-- Count requests and calculate total copies for each status
-- Only display statuses with at least two requests
SELECT
    status,
    COUNT(request_code) AS total_requests,
    SUM(copies_count) AS total_copies
FROM document_requests
GROUP BY status
HAVING COUNT(request_code) >= 2
ORDER BY total_requests DESC;
