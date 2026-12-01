<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk interface dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Interface sebagai kontrak yang harus diterapkan oleh class yang menggunakannya.
interface Penilaian {

    // Mendefinisikan method hitung dengan tiga parameter bertipe float
    // dan wajib mengembalikan nilai bertipe float.
    public function hitung(float $tugas, float $uts, float $uas): float;
}