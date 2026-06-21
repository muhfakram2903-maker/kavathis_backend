<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    /*
     * Paths yang akan diizinkan CORS.
     * 'api/*' mencakup semua endpoint API.
     */
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
     * HTTP methods yang diizinkan.
     * '*' = semua (GET, POST, PUT, DELETE, OPTIONS, PATCH)
     */
    'allowed_methods' => ['*'],

    /*
     * Origin (domain) yang diizinkan mengakses API.
     * '*' = semua origin (cocok untuk development).
     * Untuk production, ganti dengan IP/domain frontend spesifik,
     * contoh: ['http://192.168.1.101', 'https://kavathis.com']
     */
    'allowed_origins' => ['*'],

    /*
     * Pola regex untuk allowed origins (opsional).
     */
    'allowed_origins_patterns' => [],

    /*
     * HTTP headers yang diizinkan dikirim oleh client.
     * '*' = semua headers (termasuk Authorization, Content-Type, dll.)
     */
    'allowed_headers' => ['*'],

    /*
     * Headers yang boleh diekspos ke browser.
     */
    'exposed_headers' => [],

    /*
     * Waktu (detik) browser menyimpan cache hasil preflight OPTIONS.
     * 0 = tidak di-cache (gunakan nilai lebih tinggi di production)
     */
    'max_age' => 0,

    /*
     * Set ke true jika frontend mengirim cookies/credentials.
     * Jika true, 'allowed_origins' TIDAK boleh '*', harus domain spesifik.
     */
    'supports_credentials' => false,

];
