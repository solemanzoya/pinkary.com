<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Migration Target Database
    |--------------------------------------------------------------------------
    |
    | Connection settings for the target MySQL database used by the
    | migrate:sqlite-to-mysql command. Set these TARGET_DB_* values
    | in your .env on the Forge server before running the migration.
    |
    */

    'target_db' => [
        'host' => env('TARGET_DB_HOST', '127.0.0.1'),
        'port' => env('TARGET_DB_PORT', '3306'),
        'database' => env('TARGET_DB_DATABASE', 'laravel'),
        'username' => env('TARGET_DB_USERNAME', 'root'),
        'password' => env('TARGET_DB_PASSWORD', ''),
    ],

];
