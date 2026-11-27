<?php

return [
    'driver' => 'cookie',
    'lifetime' => 60 * 24 * 365,
    'expire_on_close' => true,
    'encrypt' => false,
    'lottery' => [0, 100],
    'cookie' => '_esignature_laravel_demo_session',
    'path' => '/',
    'domain' => null,
    'secure' => env('SESSION_SECURE_COOKIE'),
    'http_only' => true,
    'same_site' => 'lax',
    'partitioned' => false,
    'serialization' => 'json',
];
