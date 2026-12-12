<?php
declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function textField(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function positiveInt(string $value): ?int
{
    $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $number === false ? null : $number;
}

function url(string $route, array $parameters = []): string
{
    return 'index.php?' . http_build_query(['route' => $route] + $parameters);
}

function redirectTo(string $route, array $parameters = []): never
{
    header('Location: ' . url($route, $parameters), true, 303);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['product_app_flash'] = ['message' => $message, 'type' => $type];
}

function csrfToken(): string
{
    return $_SESSION['product_app_csrf'] ??= bin2hex(random_bytes(32));
}

function validCsrfToken(): bool
{
    return hash_equals(csrfToken(), textField($_POST, 'csrf_token'));
}

function view(string $template, array $data = []): void
{
    $notice = $_SESSION['product_app_flash'] ?? null;
    unset($_SESSION['product_app_flash']);
    extract($data, EXTR_SKIP);
    require dirname(__DIR__) . '/views/layout.php';
}

function abortPage(int $status, string $message): void
{
    http_response_code($status);
    view('error', ['title' => 'Product Management', 'message' => $message]);
}

function textLength(string $value): int
{
    return preg_match_all('/./us', $value) ?: 0;
}

function passwordField(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function validNewPassword(string $password): bool
{
    return textLength($password) >= 8 && strlen($password) <= 72 && !str_contains($password, "\0");
}

function validAccountEmail(string $email): bool
{
    return strlen($email) <= 100 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function duplicateAccountValue(PDOException $error): bool
{
    return (int) ($error->errorInfo[1] ?? 0) === 1062;
}
