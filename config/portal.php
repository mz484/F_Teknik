<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Nilai ini dibaca oleh AdminSeeder. Isi ADMIN_EMAIL dan ADMIN_PASSWORD
    | pada .env sebelum menjalankan `php artisan db:seed`.
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
