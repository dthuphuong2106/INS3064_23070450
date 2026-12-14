<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModel;

final class CategoryController
{
    public function __construct(private CategoryModel $categories)
    {
    }

    public function index(): void
    {
        view('categories/index', ['title' => 'Categories', 'categories' => $this->categories->all()]);
    }

    public function create(): void
    {
        $this->form(null, ['name' => '', 'description' => '']);
    }

    public function edit(): void
    {
        $id = positiveInt(textField($_GET, 'id'));
        $category = $id === null ? null : $this->categories->find($id);

        if ($category === null) {
            abortPage(404, 'Category not found.');
            return;
        }

        $this->form($id, $category);
    }

    public function save(?int $id = null): void
    {
        if ($id !== null && $this->categories->find($id) === null) {
            abortPage(404, 'Category not found.');
            return;
        }

        $category = [
            'name' => textField($_POST, 'name'),
            'description' => textField($_POST, 'description'),
        ];
        $errors = [];

        if (textLength($category['name']) < 1 || textLength($category['name']) > 100) {
            $errors['name'] = 'Enter a category name of 1 to 100 characters.';
        }

        if (textLength($category['description']) > 2000) {
            $errors['description'] = 'Shorten the description to 2,000 characters or fewer.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->form($id, $category, $errors);
            return;
        }

        $this->categories->save($id, $category);
        flash($id === null ? 'Category created successfully.' : 'Category updated successfully.');
        redirectTo('/categories');
    }

    public function delete(int $id): void
    {
        if (!$this->categories->delete($id)) {
            abortPage(404, 'Category not found.');
            return;
        }

        flash('Category deleted. Its products are now uncategorized.');
        redirectTo('/categories');
    }

    private function form(?int $id, array $category, array $errors = []): void
    {
        $title = $id === null ? 'Add category' : 'Edit category';
        $template = $id === null ? 'categories/create' : 'categories/edit';
        view($template, compact('id', 'category', 'errors', 'title'));
    }
}
