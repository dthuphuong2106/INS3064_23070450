<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class UserModel
{
    public function __construct(private PDO $pdo)
    {
    }

    public function find(int $id): ?array
    {
        return $this->one('SELECT * FROM users WHERE id = :id', ['id' => $id]);
    }

    public function findByUsername(string $username): ?array
    {
        return $this->one('SELECT * FROM users WHERE username = :name', ['name' => $username]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->one('SELECT * FROM users WHERE email = :email', ['email' => $email]);
    }

    public function create(string $username, string $email, string $passwordHash): void
    {
        $this->pdo->prepare(
            'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
        )->execute(['username' => $username, 'email' => $email, 'password' => $passwordHash]);
    }

    public function updateEmail(int $id, string $email): void
    {
        $this->pdo->prepare('UPDATE users SET email = :email WHERE id = :id')
            ->execute(['email' => $email, 'id' => $id]);
    }

    public function updatePassword(int $id, string $oldHash, string $newHash): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET password = :new_hash, remember_token = NULL, remember_expires_at = NULL
             WHERE id = :id AND BINARY password = :old_hash'
        );
        $statement->execute(['id' => $id, 'old_hash' => $oldHash, 'new_hash' => $newHash]);
        return $statement->rowCount() === 1;
    }

    public function findByRememberToken(string $hash, int $now): ?array
    {
        return $this->one(
            'SELECT * FROM users WHERE remember_token = :token AND remember_expires_at > :now',
            ['token' => $hash, 'now' => $now]
        );
    }

    public function saveRememberToken(int $id, string $passwordHash, string $hash, int $expires): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET remember_token = :token, remember_expires_at = :expires
             WHERE id = :id AND BINARY password = :password'
        );
        $statement->execute(['id' => $id, 'password' => $passwordHash, 'token' => $hash, 'expires' => $expires]);
        return $statement->rowCount() === 1;
    }

    public function rotateRememberToken(int $id, string $previous, string $next, int $now): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET remember_token = :next
             WHERE id = :id AND remember_token = :previous AND remember_expires_at > :now'
        );
        $statement->execute(['id' => $id, 'previous' => $previous, 'next' => $next, 'now' => $now]);
        return $statement->rowCount() === 1;
    }

    public function clearRememberToken(int $id): void
    {
        $this->pdo->prepare(
            'UPDATE users SET remember_token = NULL, remember_expires_at = NULL WHERE id = :id'
        )->execute(['id' => $id]);
    }

    private function one(string $sql, array $parameters): ?array
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetch() ?: null;
    }
}
