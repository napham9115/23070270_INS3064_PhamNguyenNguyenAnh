<?php

namespace App\Models;

class CategoryModel extends Model
{
    public function all(): array
    {
        $statement = $this->db->prepare('SELECT id, name, description, created_at FROM categories ORDER BY name ASC');
        $statement->execute();
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, name, description, created_at FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public function create(string $name, string $description): bool
    {
        $statement = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        return $statement->execute(['name' => $name, 'description' => $description === '' ? null : $description]);
    }

    public function update(int $id, string $name, string $description): bool
    {
        $statement = $this->db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
        return $statement->execute(['name' => $name, 'description' => $description === '' ? null : $description, 'id' => $id]);
    }

    public function hasProducts(int $id): bool
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM products WHERE category_id = :id');
        $statement->execute(['id' => $id]);
        return (int) $statement->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
