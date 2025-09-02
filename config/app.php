<?php

return [
    'app' => [
        'name' => 'MVC Framework',
        'desc' => '',
        'env' => 'local', // local, production
        'debug' => true,
        'url' => 'http://localhost/mvc', // Your app URL
        'locale' => '',
        'timezone' => '',
    ],
    'maintenance' => [
        'enabled' => false,
        'secret' => 'password', // URL: ?bypass=password
    ],
    'paths' => [
        'base' => dirname(__DIR__),
        'public' => dirname(__DIR__).'/public',
        'storage' => dirname(__DIR__).'/storage',
        'views' => dirname(__DIR__).'/views',
        'uploads' => dirname(__DIR__).'/public/uploads'
    ],
    'upload' => [
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
        'max_size' => 2 * 1024 * 1024, // 2MB
        'path' => 'uploads/'
    ],
    'mail' => [
        'host' => 'smtp.gmail.com',
        'port' => 25,
        'from_email' => 'your_email@gmail.com',
        'from_name' => 'Your App'
    ]
];