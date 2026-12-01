<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk class dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Class Nilai untuk menentukan grade berdasarkan hasil penilaian.
final class Nilai {

    // Konstanta untuk menentukan batas minimal kelulusan.
    public const BATAS_LULUS = 60;

    // Method static untuk menentukan grade berdasarkan nilai.
    public static function grade(float $nilai): string {

        // Memastikan nilai valid dan berada dalam rentang 0 sampai 100.
        if (!is_finite($nilai) || $nilai < 0 || $nilai > 100) throw new InvalidArgumentException('Hasil penilaian tidak valid.');

        // Menentukan grade A untuk nilai 85 ke atas.
        if ($nilai >= 85) return 'A';

        // Menentukan grade B untuk nilai 75 sampai kurang dari 85.
        if ($nilai >= 75) return 'B';

        // Menentukan grade C untuk nilai 60 sampai kurang dari 75.
        if ($nilai >= self::BATAS_LULUS) return 'C';

        // Menentukan grade D untuk nilai 50 sampai kurang dari 60.
        if ($nilai >= 50) return 'D';

        // Menentukan grade E untuk nilai di bawah 50.
        return 'E';
    }
}