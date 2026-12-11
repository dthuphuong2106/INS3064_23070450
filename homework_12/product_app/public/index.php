<?php
declare(strict_types=1);

use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Core\Database;
use App\Core\Router;
use App\Models\CategoryModel;
use App\Models\ProductModel;

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
header('X-Content-Type-Options: nosniff');
require dirname(__DIR__) . '/app/core/functions.php';

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        [$namespace, $name] = explode('\\', substr($class, 4), 2);
        require dirname(__DIR__) . '/app/' . strtolower($namespace) . '/' . $name . '.php';
    }
});

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$route = textField($_GET, 'route') ?: '/products';

if ($method === 'POST' && $_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    abortPage(413, 'The submitted file is too large. Choose an image no larger than 2 MB.');
    return;
}

if ($method === 'POST' && !validCsrfToken()) {
    abortPage(403, 'Your form has expired. Return to the page and try again.');
    return;
}

$withId = static function (callable $action): void {
    $id = positiveInt(textField($_POST, 'id'));
    if ($id === null) {
        abortPage(400, 'A valid record ID is required.');
        return;
    }

    $action($id);
};

try {
    $db = Database::connect();
    $categoryModel = new CategoryModel($db);
    $categories = new CategoryController($categoryModel);
    $products = new ProductController(new ProductModel($db), $categoryModel);

    $router = new Router([
        '/products' => ['GET' => [$products, 'index']],
        '/products/show' => ['GET' => [$products, 'show']],
        '/products/create' => ['GET' => [$products, 'create'], 'POST' => [$products, 'save']],
        '/products/edit' => [
            'GET' => [$products, 'edit'],
            'POST' => static fn () => $withId([$products, 'save']),
        ],
        '/products/delete' => ['POST' => static fn () => $withId([$products, 'delete'])],
        '/categories' => ['GET' => [$categories, 'index']],
        '/categories/create' => ['GET' => [$categories, 'create'], 'POST' => [$categories, 'save']],
        '/categories/edit' => [
            'GET' => [$categories, 'edit'],
            'POST' => static fn () => $withId([$categories, 'save']),
        ],
        '/categories/delete' => ['POST' => static fn () => $withId([$categories, 'delete'])],
    ]);

    $router->dispatch($method, $route);
} catch (Throwable $error) {
    error_log((string) $error);
    abortPage(500, 'The application could not complete the request. Check the database and local server configuration.');
}
