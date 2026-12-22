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

    /*
    |--------------------------------------------------------------------------
    | Identitas & Kontak Fakultas
    |--------------------------------------------------------------------------
    |
    | Informasi institusional yang tidak disimpan di tabel settings.
    |
    */

    'faculty' => [
        'address' => 'Jl. Prof. Dr. Ir. Soetami No. 12, Kampus Terpadu Teknik, Kota Bandung 40352, Jawa Barat',
        'email' => 'dekanat@ft.univ-nusantara.ac.id',
        'phone' => '(022) 250-4128',
        'hours' => 'Senin–Jumat, 08.00–16.00 WIB',
    ],

];
