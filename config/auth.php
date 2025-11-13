<?php

return [
    'defaults' => [
        'guard' => 'persona',
        'passwords' => 'personas',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'persona' => [
            'driver' => 'session',
            'provider' => 'personas',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'personas' => [
            'driver' => 'eloquent',
            'model' => App\Models\Persona::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'personas' => [
            'provider' => 'personas',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
