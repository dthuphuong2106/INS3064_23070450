<?php
declare(strict_types=1);

return [
    'host' => getenv('PRODUCT13_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('PRODUCT13_DB_PORT') ?: '3306',
    'name' => getenv('PRODUCT13_DB_NAME') ?: 'product_app_week13',
    'user' => getenv('PRODUCT13_DB_USER') ?: 'root',
    'password' => getenv('PRODUCT13_DB_PASSWORD') ?: '',
];
