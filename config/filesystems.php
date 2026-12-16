<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Diubah default-nya ke "public" agar upload gambar otomatis masuk ke
    | storage/app/public (yang ter-mount ke volume Wasmer), bukan ke
    | storage/app/private.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'), // -> /app/storage/app/public di Wasmer
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Dikosongkan karena di Wasmer Edge symlink absolut Windows/Linux lokal
    | menyebabkan error saat deploy:
    | "symlink target ... must be relative and stay within the volume".
    |
    | Akses file publik dilayani lewat Route::get('/storage/{path}', ...)
    | di routes/web.php menggunakan Storage::disk('public')->response().
    |
    */

    'links' => [
        // public_path('storage') => storage_path('app/public'),
    ],

];