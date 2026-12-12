<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\ImageUpload;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use InvalidArgumentException;
use PDOException;
use Throwable;

final class ProductController
{
    public function __construct(private ProductModel $products, private CategoryModel $categories)
    {
    }

    public function index(): void
    {
        $search = textField($_GET, 'q');
        $categoryId = positiveInt(textField($_GET, 'category_id'));
        $page = positiveInt(textField($_GET, 'page')) ?? 1;
        $results = $this->products->paginate($search, $categoryId, $page);
        $categories = $this->categories->all();

        view('products/index', compact('search', 'categoryId', 'results', 'categories') + ['title' => 'Products']);
    }

    public function filter(): void
    {
        redirectTo('/products', [
            'q' => textField($_POST, 'q'),
            'category_id' => positiveInt(textField($_POST, 'category_id')) ?? '',
        ]);
    }

    public function image(): void
    {
        $id = positiveInt(textField($_GET, 'id'));
        $product = $id === null ? null : $this->products->find($id);

        if (!ImageUpload::send($product['image'] ?? null)) {
            abortPage(404, 'Image not found.');
        }
    }

    public function show(): void
    {
        $id = positiveInt(textField($_GET, 'id'));
        $product = $id === null ? null : $this->products->find($id);

        if ($product === null) {
            abortPage(404, 'Product not found.');
            return;
        }

        view('products/show', ['title' => $product['name'], 'product' => $product]);
    }

    public function create(): void
    {
        $this->form(null, [
            'name' => '', 'description' => '', 'price' => '', 'category_id' => '', 'image' => null,
        ]);
    }

    public function edit(): void
    {
        $id = positiveInt(textField($_GET, 'id'));
        $product = $id === null ? null : $this->products->find($id);

        if ($product === null) {
            abortPage(404, 'Product not found.');
            return;
        }

        $this->form($id, $product);
    }

    public function save(?int $id = null): void
    {
        $current = $id === null ? null : $this->products->find($id);
        if ($id !== null && $current === null) {
            abortPage(404, 'Product not found.');
            return;
        }

        $categoryInput = textField($_POST, 'category_id');
        $categoryId = positiveInt($categoryInput);
        $product = [
            'name' => textField($_POST, 'name'),
            'description' => textField($_POST, 'description'),
            'price' => textField($_POST, 'price'),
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
                $newImage = ImageUpload::store($_FILES['image'] ?? null);
            } catch (InvalidArgumentException $error) {
                $errors['image'] = $error->getMessage();
            }
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->form($id, $product + ['image' => $current['image'] ?? null], $errors);
            return;
        }

        $change = null;
        try {
            if ($id === null) {
                $this->products->create($product, $newImage);
            } else {
                $change = $this->products->change($id, $product, $newImage);
            }
        } catch (Throwable $error) {
            ImageUpload::remove($newImage);
            if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1452) {
                http_response_code(422);
                $errors['category_id'] = 'That category is no longer available. Choose another category.';
                $this->form($id, $product + ['image' => $current['image'] ?? null], $errors);
                return;
            }

            throw $error;
        }

        if ($change !== null && !$change['found']) {
            ImageUpload::remove($newImage);
            abortPage(404, 'Product not found.');
            return;
        }

        ImageUpload::remove($change['obsolete_image'] ?? null);
        flash($id === null ? 'Product created successfully.' : 'Product updated successfully.');
        redirectTo('/products');
    }

    public function delete(int $id): void
    {
        $change = $this->products->change($id, null);

        if (!$change['found']) {
            abortPage(404, 'Product not found.');
            return;
        }

        ImageUpload::remove($change['obsolete_image']);
        flash('Product deleted successfully.');
        redirectTo('/products');
    }

    private function form(?int $id, array $product, array $errors = []): void
    {
        $title = $id === null ? 'Add product' : 'Edit product';
        $template = $id === null ? 'products/create' : 'products/edit';
        $categories = $this->categories->all();
        view($template, compact('title', 'id', 'product', 'errors', 'categories'));
    }
}
