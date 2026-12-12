<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\RateLimiter;
use App\Core\Security;
use App\Core\Router;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserModel;

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('zend.exception_ignore_args', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('INS3064W14');
$cookiePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/') . '/';
$isHttps = !in_array(strtolower((string) ($_SERVER['HTTPS'] ?? '')), ['', 'off', '0'], true);
session_set_cookie_params([
    'path' => $cookiePath,
    'secure' => $isHttps || getenv('PRODUCT14_FORCE_HTTPS') === '1',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
require dirname(__DIR__) . '/app/core/functions.php';

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        [$namespace, $name] = explode('\\', substr($class, 4), 2);
        require dirname(__DIR__) . '/app/' . strtolower($namespace) . '/' . $name . '.php';
    }
});

Security::sendHeaders();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$route = textField($_GET, 'route') ?: '/products';

$withId = static function (callable $action): void {
    $id = positiveInt(textField($_POST, 'id'));
    if ($id === null) {
        abortPage(400, 'A valid record ID is required.');
        return;
    }

    $action($id);
};

if ($method === 'POST' && !Csrf::valid($_POST[Csrf::FIELD] ?? null)) {
    abortPage(403, 'Your form has expired. Return to the page and try again.');
    return;
}

try {
    $db = Database::connect();
    $users = new UserModel($db);
    $auth = new Auth($users, new RateLimiter($db));
    $guestRoute = in_array($route, ['/login', '/register'], true);
    if (!$guestRoute && !$auth->check()) {
        redirectTo('/login');
    }

    if ($guestRoute && $auth->check()) {
        redirectTo('/products');
    }

    $authController = new AuthController($auth, $users);
    $userController = new UserController($auth, $users);
    $categoryModel = new CategoryModel($db);
    $categories = new CategoryController($categoryModel);
    $products = new ProductController(new ProductModel($db), $categoryModel);

    $router = new Router([
        '/login' => ['GET' => [$authController, 'loginForm'], 'POST' => [$authController, 'login']],
        '/register' => ['GET' => [$authController, 'registerForm'], 'POST' => [$authController, 'register']],
        '/logout' => ['POST' => [$authController, 'logout']],
        '/profile' => ['GET' => [$userController, 'profile'], 'POST' => [$userController, 'updateEmail']],
        '/change-password' => [
            'GET' => [$userController, 'passwordForm'],
            'POST' => [$userController, 'updatePassword'],
        ],
        '/products' => ['GET' => [$products, 'index'], 'POST' => [$products, 'filter']],
        '/products/image' => ['GET' => [$products, 'image']],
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
    abortPage(500, 'The application could not complete the request. Check that sql/schema.sql is imported into product_app_week14 and verify the database settings.');
}
