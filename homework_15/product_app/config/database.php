<?php
declare(strict_types=1);

return [
    'host' => getenv('PRODUCT15_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('PRODUCT15_DB_PORT') ?: '3306',
    'name' => getenv('PRODUCT15_DB_NAME') ?: 'product_app_week15',
    'user' => getenv('PRODUCT15_DB_USER') ?: 'root',
    'password' => getenv('PRODUCT15_DB_PASSWORD') ?: '',
];
