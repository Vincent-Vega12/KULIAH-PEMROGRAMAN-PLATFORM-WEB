<?php

// Mendaftarkan autoloader sederhana untuk memuat class secara otomatis berdasarkan namespace.
spl_autoload_register(function ($class) {

    // Mengubah namespace App\Controllers menjadi struktur folder app/Controllers.
    $file = __DIR__ . '/app/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';

    // Memeriksa apakah file class tersedia.
    if (file_exists($file)) {

        // Memuat file class jika ditemukan.
        require_once $file;
    }
});

// Mengimpor class MahasiswaController dari namespace App\Controllers.
use App\Controllers\MahasiswaController;

// Membuat objek dari class MahasiswaController.
$controller = new MahasiswaController();

// Memanggil method indeks() untuk menjalankan halaman daftar mahasiswa.
$controller->indeks();

?>