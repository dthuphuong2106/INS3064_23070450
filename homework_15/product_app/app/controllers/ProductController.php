<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\ImageUpload;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\ProductService;

final class ProductController
{
    public function __construct(private ProductModel $products, private CategoryModel $categories, private ProductService $service)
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
        $result = $this->service->save($id, $_POST, $_FILES['image'] ?? null);
        if ($result === null) {
            abortPage(404, 'Product not found.');
            return;
        }

        if ($result['errors'] !== []) {
            http_response_code(422);
            $this->form($id, $result['values'], $result['errors']);
            return;
        }

        flash($id === null ? 'Product created successfully.' : 'Product updated successfully.');
        redirectTo('/products');
    }

    public function delete(int $id): void
    {
        if (!$this->service->delete($id)) {
            abortPage(404, 'Product not found.');
            return;
        }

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
