<?php

return [
    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'name' => getenv('DB_NAME') ?: 'blog',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'title' => 'Titulo de la aplicacion',
        'subtitle' => 'Subtitulo de la aplicacion'
    ],
    'auth' => [
        'username' => getenv('AUTH_USERNAME') ?: 'roberto',
        'password' => getenv('AUTH_PASSWORD') ?: '3bc2e28ca8940090c3d80c851784a5d5' // MD5 hash
    ]
];
