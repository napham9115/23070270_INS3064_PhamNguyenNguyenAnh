<?php

namespace App\Models;

use PDO;

final class UserModel extends Model
{
    public function create(string $username, string $email, string $passwordHash): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password' => $passwordHash,
        ]);
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();
        return $result ?: null;
    }

    public function findByUsernameOrEmail(string $value): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1'
        );
        $statement->execute(['username' => $value, 'email' => $value]);
        $result = $statement->fetch();
        return $result ?: null;
    }

    public function findByRememberToken(string $hash): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE remember_token = :token LIMIT 1');
        $statement->execute(['token' => $hash]);
        $result = $statement->fetch();
        return $result ?: null;
    }

    public function updateRememberToken(int $id, ?string $hash): void
    {
        $statement = $this->db->prepare('UPDATE users SET remember_token = :token WHERE id = :id');
        $statement->execute(['token' => $hash, 'id' => $id]);
    }

    public function updateEmail(int $id, string $email): void
    {
        $statement = $this->db->prepare('UPDATE users SET email = :email WHERE id = :id');
        $statement->execute(['email' => $email, 'id' => $id]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $statement = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        $statement->execute(['password' => $passwordHash, 'id' => $id]);
    }

    public function usernameExists(string $username, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE username = :username';
        if ($exceptId !== null) $sql .= ' AND id != :id';
        $statement = $this->db->prepare($sql);
        $params = ['username' => $username];
        if ($exceptId !== null) $params['id'] = $exceptId;
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = :email';
        if ($exceptId !== null) $sql .= ' AND id != :id';
        $statement = $this->db->prepare($sql);
        $params = ['email' => $email];
        if ($exceptId !== null) $params['id'] = $exceptId;
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }
}
