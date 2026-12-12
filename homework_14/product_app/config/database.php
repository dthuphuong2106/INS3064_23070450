<?php
declare(strict_types=1);

return [
    'host' => getenv('PRODUCT14_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('PRODUCT14_DB_PORT') ?: '3306',
    'name' => getenv('PRODUCT14_DB_NAME') ?: 'product_app_week14',
    'user' => getenv('PRODUCT14_DB_USER') ?: 'root',
    'password' => getenv('PRODUCT14_DB_PASSWORD') ?: '',
];
