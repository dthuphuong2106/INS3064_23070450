<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\ImageUpload;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use InvalidArgumentException;
use PDOException;
use Throwable;

final class ProductService
{
    public function __construct(private ProductModel $products, private CategoryModel $categories)
    {
    }

    public function save(?int $id, array $input, ?array $file): ?array
    {
        $current = $id === null ? null : $this->products->find($id);
        if ($id !== null && $current === null) {
            return null;
        }

        $categoryInput = textField($input, 'category_id');
        $categoryId = positiveInt($categoryInput);
        $product = [
            'name' => textField($input, 'name'),
            'description' => textField($input, 'description'),
            'price' => textField($input, 'price'),
            'category_id' => $categoryId,
        ];
        $errors = [];

        if (textLength($product['name']) < 1 || textLength($product['name']) > 200) {
            $errors['name'] = 'Enter a product name of 1 to 200 characters.';
        }

        if (textLength($product['description']) > 2000) {
            $errors['description'] = 'Shorten the description to 2,000 characters or fewer.';
        }

        if (!preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $product['price'])) {
            $errors['price'] = 'Enter a price from 0 to 99999999.99 with up to two decimal places.';
        }

        if ($categoryInput !== '' && ($categoryId === null || $this->categories->find($categoryId) === null)) {
            $errors['category_id'] = 'Select an existing category or leave the product uncategorized.';
        }

        $newImage = null;
        if ($errors === []) {
            try {
                $newImage = ImageUpload::store($file);
            } catch (InvalidArgumentException $error) {
                $errors['image'] = $error->getMessage();
            }
        }

        $invalid = static fn (array $errors): array => [
            'id' => $id,
            'values' => $product + ['image' => $current['image'] ?? null],
            'errors' => $errors,
        ];
        if ($errors !== []) {
            return $invalid($errors);
        }

        $change = null;
        try {
            if ($id === null) {
                $id = $this->products->create($product, $newImage);
            } else {
                $change = $this->products->change($id, $product, $newImage);
            }
        } catch (Throwable $error) {
            ImageUpload::remove($newImage);
            if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1452) {
                return $invalid(['category_id' => 'That category is no longer available. Choose another category.']);
            }

            throw $error;
        }

        if ($change !== null && !$change['found']) {
            ImageUpload::remove($newImage);
            return null;
        }

        ImageUpload::remove($change['obsolete_image'] ?? null);
        return ['id' => $id, 'errors' => []];
    }

    public function delete(int $id): bool
    {
        $change = $this->products->change($id, null);
        ImageUpload::remove($change['obsolete_image']);
        return $change['found'];
    }
}
