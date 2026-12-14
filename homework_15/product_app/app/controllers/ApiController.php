<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\JsonResponse;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\ProductService;

final class ApiController
{
    public function __construct(
        private ProductModel $products,
        private CategoryModel $categories,
        private ProductService $service
    ) {
    }

    public function products(): void
    {
        $search = textField($_GET, 'search');
        $category = textField($_GET, 'category_id');
        $categoryId = positiveInt($category);
        $page = positiveInt(textField($_GET, 'page')) ?? 1;

        if ($category !== '' && $categoryId === null) {
            JsonResponse::error(400, 'Select a valid category.');
            return;
        }

        $results = $this->products->paginate($search, $categoryId, $page);
        $results['items'] = array_map($this->represent(...), $results['items']);
        JsonResponse::success($results, 'Products loaded.');
    }

    public function categories(): void
    {
        $items = array_map(
            static fn (array $category): array => ['id' => (int) $category['id'], 'name' => $category['name']],
            $this->categories->all()
        );
        JsonResponse::success(['items' => $items], 'Categories loaded.');
    }

    public function save(?int $id = null): void
    {
        $result = $this->service->save($id, $_POST, $_FILES['image'] ?? null);
        if ($result === null) {
            JsonResponse::error(404, 'Product not found.');
            return;
        }

        if ($result['errors'] !== []) {
            JsonResponse::error(422, 'Check the highlighted fields.', $result['errors']);
            return;
        }

        $product = $this->products->find($result['id']);
        JsonResponse::success(
            ['product' => $product === null ? null : $this->represent($product)],
            $id === null ? 'Product created successfully.' : 'Product updated successfully.',
            $id === null ? 201 : 200
        );
    }

    public function delete(int $id): void
    {
        if (!$this->service->delete($id)) {
            JsonResponse::error(404, 'This product no longer exists.');
            return;
        }

        JsonResponse::success(['id' => $id], 'Product deleted successfully.');
    }

    private function represent(array $product): array
    {
        $id = (int) $product['id'];
        return [
            'id' => $id,
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => $product['price'],
            'category_id' => $product['category_id'] === null ? null : (int) $product['category_id'],
            'category_name' => $product['category_name'],
            'image_url' => $product['image'] === null ? null : url('/products/image', ['id' => $id]),
            'detail_url' => url('/products/show', ['id' => $id]),
        ];
    }
}
