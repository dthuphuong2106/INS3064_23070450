<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use Throwable;

final class ProductModel
{
    public function __construct(private PDO $pdo)
    {
    }

    public function paginate(string $search, ?int $categoryId, int $page): array
    {
        $pageSize = 10;
        $filters = [];
        $values = [];

        if ($search !== '') {
            $filters[] = "p.name LIKE :search ESCAPE '!'";
            $values['search'] = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }

        if ($categoryId !== null) {
            $filters[] = 'p.category_id = :category';
            $values['category'] = $categoryId;
        }

        // Only fixed predicates become part of the SQL. User values are bound.
        $where = $filters === [] ? '' : ' WHERE ' . implode(' AND ', $filters);
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM products p' . $where);
        $count->execute($values);
        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $pageSize));
        $page = min($page, $pages);

        $statement = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON c.id = p.category_id' . $where .
            ' ORDER BY p.id DESC LIMIT :page_size OFFSET :page_offset'
        );

        foreach ($values as $key => $value) {
            $statement->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }

        $statement->bindValue(':page_size', $pageSize, PDO::PARAM_INT);
        $statement->bindValue(':page_offset', ($page - 1) * $pageSize, PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = :id'
        );
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $product, ?string $image): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO products (name, description, price, category_id, image)
             VALUES (:name, :description, :price, :category_id, :image)'
        );
        $statement->execute($product + ['image' => $image]);
    }

    // Lock the record so concurrent edits and deletes agree on which image to remove.
    public function change(int $id, ?array $data, ?string $newImage = null): array
    {
        $this->pdo->beginTransaction();

        try {
            $lookup = $this->pdo->prepare('SELECT image FROM products WHERE id = :id FOR UPDATE');
            $lookup->execute(['id' => $id]);
            $current = $lookup->fetch();

            if ($current === false) {
                $this->pdo->rollBack();
                return ['found' => false, 'obsolete_image' => null];
            }

            if ($data === null) {
                $this->pdo->prepare('DELETE FROM products WHERE id = :id')->execute(['id' => $id]);
            } else {
                $statement = $this->pdo->prepare(
                    'UPDATE products SET name = :name, description = :description, price = :price,
                     category_id = :category_id, image = :image WHERE id = :id'
                );
                $statement->execute($data + ['id' => $id, 'image' => $newImage ?? $current['image']]);
            }

            $this->pdo->commit();
            return [
                'found' => true,
                'obsolete_image' => $data === null || $newImage !== null ? $current['image'] : null,
            ];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $error;
        }
    }
}
