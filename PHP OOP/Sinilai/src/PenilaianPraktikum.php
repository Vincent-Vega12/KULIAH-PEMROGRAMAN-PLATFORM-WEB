<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk class dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Class PenilaianPraktikum mewarisi class PenilaianDasar.
final class PenilaianPraktikum extends PenilaianDasar {

    // Menentukan bobot penilaian praktikum untuk tugas, UTS, dan UAS.
    protected function bobot(): array {
        return [0.6, 0.2, 0.2];
    }
}