<?php
declare(strict_types=1);

return [
    'host' => getenv('PRODUCT_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('PRODUCT_DB_PORT') ?: '3306',
    'name' => getenv('PRODUCT_DB_NAME') ?: 'product_app',
    'user' => getenv('PRODUCT_DB_USER') ?: 'root',
    'password' => getenv('PRODUCT_DB_PASSWORD') ?: '',
];
