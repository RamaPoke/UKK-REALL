<?php

use PHPUnit\Framework\Constraint\IsFalse;

return [

    /*
    |--------------------------------------------------------------------------
    | Laravel CORS Configuration
    |--------------------------------------------------------------------------
    |
    | Atur pengaturan CORS untuk API kamu.
    | `allowed_origins` sementara gunakan '*' untuk menerima semua request.
    | Nanti ganti sesuai domain production.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
