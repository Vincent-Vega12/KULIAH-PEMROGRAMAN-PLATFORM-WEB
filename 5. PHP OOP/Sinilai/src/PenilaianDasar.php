<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk class dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Abstract class sebagai class dasar yang menerapkan interface Penilaian.
abstract class PenilaianDasar implements Penilaian {

    // Menggunakan trait ValidasiNilai untuk memvalidasi nilai.
    use ValidasiNilai;

    // Method abstract yang wajib diimplementasikan oleh class turunan.
    // Mengembalikan array berisi bobot penilaian.
    abstract protected function bobot(): array;

    // Method final agar tidak dapat di-override oleh class turunan.
    // Menghitung nilai akhir berdasarkan bobot penilaian.
    final public function hitung(float $tugas, float $uts, float $uas): float {

        // Memvalidasi nilai tugas, UTS, dan UAS.
        $this->validasi($tugas, $uts, $uas);

        // Mengambil tiga bobot penilaian dan menyimpannya ke variabel.
        [$a, $b, $c] = $this->bobot();

        // Menghitung dan mengembalikan nilai akhir.
        return $tugas * $a + $uts * $b + $uas * $c;
    }
}