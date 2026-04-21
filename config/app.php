<?php

return [
    'app_url' => getenv('APP_URL') ?: 'http://lanzarote.lan',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'database' => getenv('DB_DATABASE') ?: 'cifpzonzamas',
        'username' => getenv('DB_USERNAME') ?: 'claudia_autoelectro',
        'password' => getenv('DB_PASSWORD') ?: '1979',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    ],
];