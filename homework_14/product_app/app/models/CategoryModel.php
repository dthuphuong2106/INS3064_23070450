<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class CategoryModel
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        $statement = $this->pdo->prepare('SELECT * FROM categories ORDER BY name, id');
        $statement->execute();
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function save(?int $id, array $category): void
    {
        if ($id === null) {
            $sql = 'INSERT INTO categories (name, description) VALUES (:name, :description)';
        } else {
            $sql = 'UPDATE categories SET name = :name, description = :description WHERE id = :id';
            $category['id'] = $id;
        }

        $this->pdo->prepare($sql)->execute($category);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() === 1;
    }
}
