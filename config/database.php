<?php

return [
    'default' => 'main',

    'connections' => [
        'main' => [
            'driver' => 'mysql',
            'host' => 'localhost',
            'database' => 'myclaimv2',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
        ],
        'staff' => [
            'driver' => 'mysql',
            'host' => 'localhost',
            'database' => 'staff',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
        ],
    ],
];
