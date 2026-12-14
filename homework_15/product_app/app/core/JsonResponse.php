<?php
declare(strict_types=1);

namespace App\Core;

final class JsonResponse
{
    public static function success(array $data, string $message, int $status = 200): void
    {
        self::send($status, ['success' => true, 'data' => $data, 'message' => $message]);
    }

    public static function error(int $status, string $message, array $errors = []): void
    {
        self::send($status, ['success' => false, 'errors' => (object) $errors, 'message' => $message]);
    }

    private static function send(int $status, array $payload): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }
}
