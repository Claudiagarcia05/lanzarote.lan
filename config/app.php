<?php

return [
    'app_url' => getenv('APP_URL') ?: 'http://lanzarote.lan',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3307),
        'database' => getenv('DB_DATABASE') ?: 'zonzamas',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    ],
];