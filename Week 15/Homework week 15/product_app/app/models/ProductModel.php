<?php

namespace App\Models;

class ProductModel extends Model
{
    public function search(string $search, int $categoryId): array
    {
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = 'p.name LIKE :search';
            $params['search'] = '%' . $search . '%';
        }
        if ($categoryId > 0) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $statement = $this->db->prepare('SELECT p.*, c.name AS category_name
            FROM products p LEFT JOIN categories c ON c.id = p.category_id' . $whereSql . '
            ORDER BY p.created_at DESC, p.id DESC');
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function paginate(string $search, int $categoryId, int $page, int $perPage): array
    {
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = 'p.name LIKE :search';
            $params['search'] = '%' . $search . '%';
        }
        if ($categoryId > 0) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $count = $this->db->prepare('SELECT COUNT(*) FROM products p' . $whereSql);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id' . $whereSql . '
                ORDER BY p.created_at DESC, p.id DESC
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);
        foreach ($params as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }
        $statement->execute();

        return [
            'items' => $statement->fetchAll(),
            'total' => $total,
            'totalPages' => $totalPages,
            'page' => $page,
        ];
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $values): bool
    {
        $statement = $this->db->prepare('INSERT INTO products (name, description, price, category_id, image) VALUES (:name, :description, :price, :category_id, :image)');
        return $statement->execute([
            'name' => $values['name'],
            'description' => $values['description'] === '' ? null : $values['description'],
            'price' => $values['price'],
            'category_id' => $values['category_id'],
            'image' => $values['image'],
        ]);
    }

    public function insert(array $values): int
    {
        $statement = $this->db->prepare('INSERT INTO products (name, description, price, category_id, image) VALUES (:name, :description, :price, :category_id, :image)');
        $ok = $statement->execute([
            'name' => $values['name'],
            'description' => $values['description'] === '' ? null : $values['description'],
            'price' => $values['price'],
            'category_id' => $values['category_id'],
            'image' => $values['image'],
        ]);
        return $ok ? (int) $this->db->lastInsertId() : 0;
    }

    public function update(int $id, array $values): bool
    {
        $statement = $this->db->prepare('UPDATE products SET name = :name, description = :description, price = :price, category_id = :category_id, image = :image WHERE id = :id');
        return $statement->execute([
            'name' => $values['name'],
            'description' => $values['description'] === '' ? null : $values['description'],
            'price' => $values['price'],
            'category_id' => $values['category_id'],
            'image' => $values['image'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
