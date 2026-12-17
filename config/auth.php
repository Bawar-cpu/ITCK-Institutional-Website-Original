<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Authentication Guard & Password Reset Options
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'guard' => 'web',       // د ډیفالټ guard نوم
        'passwords' => 'users', // د ډیفالټ password provider
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */
'guards' => [
    'super_admin' => [
        'driver' => 'session',
        'provider' => 'superadmins',
    ],

        'superadmin' => [        // د SuperAdmin login لپاره guard
            'driver' => 'session',
            'provider' => 'superadmins',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        'teacher' => [
            'driver' => 'session',
            'provider' => 'teachers',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'superadmins' => [
            'driver' => 'eloquent',
            'model' => App\Models\SuperAdmin::class, // ستاسو super_admins table
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],

        'teachers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Teacher::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

        'superadmins' => [       // د SuperAdmin password reset اضافه کول
            'provider' => 'superadmins',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

        'admins' => [
            'provider' => 'admins',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

        'teachers' => [
            'provider' => 'teachers',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */
    'password_timeout' => 10800, // 3 hours

];
