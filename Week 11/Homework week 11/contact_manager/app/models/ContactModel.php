<?php

namespace App\Models;

class ContactModel extends Model
{
    private const SORTABLE_COLUMNS = [
        'name', 'email', 'phone', 'group_name', 'created_at',
    ];

    public function all(string $search = '', string $sort = 'name', string $direction = 'ASC'): array
    {
        $sort = in_array($sort, self::SORTABLE_COLUMNS, true) ? $sort : 'name';
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE name LIKE :name_search OR email LIKE :email_search';
            $params = [
                'name_search' => '%' . $search . '%',
                'email_search' => '%' . $search . '%',
            ];
        }

        $sql = 'SELECT id, name, email, phone, group_name, created_at
                FROM contacts' . $where .
            ' ORDER BY `' . $sort . '` ' . $direction . ', id ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, email, phone, group_name, notes, created_at, updated_at
             FROM contacts WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $contact = $statement->fetch();

        return $contact === false ? null : $contact;
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM contacts WHERE email = :email';
        $params = ['email' => $email];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :ignore_id';
            $params['ignore_id'] = $ignoreId;
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    public function create(array $values): bool
    {
        $statement = $this->db->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );

        return $statement->execute([
            'name' => $values['name'],
            'email' => $values['email'],
            'phone' => $values['phone'] === '' ? null : $values['phone'],
            'group_name' => $values['group_name'],
            'notes' => $values['notes'] === '' ? null : $values['notes'],
        ]);
    }

    public function update(int $id, array $values): bool
    {
        $statement = $this->db->prepare(
            'UPDATE contacts
             SET name = :name, email = :email, phone = :phone,
                 group_name = :group_name, notes = :notes
             WHERE id = :id'
        );

        return $statement->execute([
            'name' => $values['name'],
            'email' => $values['email'],
            'phone' => $values['phone'] === '' ? null : $values['phone'],
            'group_name' => $values['group_name'],
            'notes' => $values['notes'] === '' ? null : $values['notes'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
