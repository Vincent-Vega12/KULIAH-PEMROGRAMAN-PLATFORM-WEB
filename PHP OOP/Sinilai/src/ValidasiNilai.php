<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk class dan trait dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Trait untuk menyediakan fungsi validasi nilai.
trait ValidasiNilai {

    // Memvalidasi satu atau beberapa nilai dengan tipe data float.
    protected function validasi(float ...$daftar): void {

        // Melakukan perulangan untuk memeriksa setiap nilai.
        foreach ($daftar as $nilai) {

            // Memastikan nilai bukan INF, -INF, atau NAN,
            // serta berada dalam rentang 0 sampai 100.
            if (!is_finite($nilai) || $nilai < 0 || $nilai > 100)

                // Melempar exception jika nilai tidak memenuhi ketentuan.
                throw new InvalidArgumentException('Nilai harus 0–100.');
        }
    }
}