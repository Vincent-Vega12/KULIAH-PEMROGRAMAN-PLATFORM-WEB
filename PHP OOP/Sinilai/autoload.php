<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Mendaftarkan fungsi autoloader untuk memuat class secara otomatis.
spl_autoload_register(function (string $class): void {

    // Menentukan prefix namespace yang digunakan dalam proyek.
    $prefix = 'SiNilai\\';

    // Memeriksa apakah nama class diawali dengan prefix SiNilai.
    // Jika tidak sesuai, proses autoload dihentikan.
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;

    // Menghapus prefix namespace dari nama class.
    $relative = substr($class, strlen($prefix));

    // Mengubah namespace menjadi struktur direktori
    // dan menentukan lokasi file class di dalam folder src.
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';

    // Memeriksa apakah file class tersedia.
    // Jika tersedia, file dimuat satu kali.
    if (is_file($file)) require_once $file;
});