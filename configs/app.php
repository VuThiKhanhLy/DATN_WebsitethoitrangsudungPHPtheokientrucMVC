<?php
$config['app'] = [
    'globalMiddleware' => [
        Authentication::class
    ],
    'routeMiddleware' => [
        'my-account' => AuthIsLogin::class,
        'checkout' => AuthIsLogin::class,
        'orderDetail/(.+)' => AuthIsLogin::class,
        'updateUserCurrent' => AuthIsLogin::class,
        'checkout-final' => AuthIsLogin::class,
        'payment-final' => AuthIsLogin::class,
        'update-order-status' => AuthIsLogin::class,

        'admin/add-user' => Authorization::class,
        'admin/update-user/(.+)' => Authorization::class,
        'admin/delete-user' => Authorization::class,

        'admin/hide-product-rating' => Authorization::class,
        'admin/add-role' => Authorization::class,
        'admin/update-role/(.+)' => Authorization::class,
        'admin/delete-role' => Authorization::class,
    ],

    'boot' => [
        AppServiceProvider::class
    ],
    
    // Google OAuth Credentials
    'google_client_id' => env('GOOGLE_CLIENT_ID'),
    'google_client_secret' => env('GOOGLE_CLIENT_SECRET'),

    // Site Branding
    'site_name' => 'Bloom Chic',

    // JWT Configuration
    'jwt_secret_key' => env('JWT_SECRET_KEY')
];
