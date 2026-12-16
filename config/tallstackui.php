<?php

/*
|--------------------------------------------------------------------------
| TallStackUI v2 — konfigurasi tema Malay Sport Centre
|--------------------------------------------------------------------------
|
| File ini adalah hasil publish konfigurasi TallStackUI v2
| (`php artisan vendor:publish --tag=tallstackui.config`). Kunci-kunci di
| bawah ini mengikuti struktur config bawaan paket v2; kunci yang tidak
| dikenal paket akan diabaikan dan kunci yang tidak ada di sini memakai
| nilai default paket. Setelah `composer update`, jalankan publish di atas
| sekali lagi dan bandingkan — kalau paket membawa kunci baru, gabungkan
| ke file ini tanpa mengubah pilihan tema di bawah.
|
| Tema: warna utama ("primary") adalah hijau #10C76B. Skala warna
| `primary` didefinisikan di tailwind.config.js (dan di blok
| `tailwind.config` inline pada halaman yang memakai Tailwind lewat CDN),
| jadi `color="primary"` pada komponen TallStackUI merender hijau tersebut.
| Font: Aspekta (fontFamily.sans di tailwind.config.js).
|
| Tidak ada prefix komponen: komponen dipakai apa adanya (`<x-button />`,
| `<x-input />`, ...). Tidak ada bentrok nama dengan komponen proyek di
| resources/views/components/* (compact-*, mobile-*, image-display,
| loading-screen, safe-image), jadi prefix tidak diperlukan.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Prefix
    |--------------------------------------------------------------------------
    |
    | Awalan untuk semua komponen, mis. 'ts' membuat <x-ts-button />.
    | null = tanpa prefix.
    |
    */
    'prefix' => null,

    /*
    |--------------------------------------------------------------------------
    | Debug
    |--------------------------------------------------------------------------
    |
    | Menampilkan informasi debug komponen saat terjadi error render.
    |
    */
    'debug' => env('TALLSTACKUI_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Default komponen
    |--------------------------------------------------------------------------
    |
    | Warna default tiap komponen. 'primary' menunjuk ke skala hijau
    | di tailwind.config.js. Atribut inline pada komponen selalu menang
    | atas nilai di sini.
    |
    */
    'alert' => [
        'color' => 'primary',
    ],

    'avatar' => [
        'color' => 'primary',
    ],

    'badge' => [
        'color' => 'primary',
    ],

    'button' => [
        'color' => 'primary',
    ],

    'card' => [
        'color' => 'primary',
    ],

    'dropdown' => [
        'color' => 'primary',
    ],

    'input' => [
        'color' => 'primary',
    ],

    'modal' => [
        'color' => 'primary',
    ],

    'select' => [
        'color' => 'primary',
    ],

    'table' => [
        'color' => 'primary',
    ],

    'toast' => [
        'color' => 'primary',
    ],

];
