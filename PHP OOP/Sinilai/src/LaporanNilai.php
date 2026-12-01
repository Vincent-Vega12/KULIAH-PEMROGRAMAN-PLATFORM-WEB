<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk class dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Class LaporanNilai untuk membuat laporan hasil penilaian mahasiswa.
final class LaporanNilai {

    // Mendeklarasikan properti strategi dengan tipe interface Penilaian.
    private Penilaian $strategi;

    // Constructor untuk menerima dan menyimpan objek strategi penilaian.
    public function __construct(Penilaian $strategi) {
        $this->strategi = $strategi;
    }

    // Method untuk membuat laporan berdasarkan data mahasiswa.
    public function buat(Mahasiswa $m): array {

        // Menghitung nilai akhir berdasarkan nilai tugas, UTS, dan UAS.
        $akhir = $this->strategi->hitung($m->getTugas(), $m->getUts(), $m->getUas());

        // Menentukan grade berdasarkan nilai akhir.
        $grade = Nilai::grade($akhir);

        // Mengembalikan data mahasiswa beserta hasil penilaiannya dalam bentuk array.
        return [
            'nim' => $m->getNim(),
            'nama' => $m->getNama(),
            'skema' => $m->getSkema(),
            'tugas' => $m->getTugas(),
            'uts' => $m->getUts(),
            'uas' => $m->getUas(),
            'akhir' => $akhir,
            'grade' => $grade,

            // Menentukan status kelulusan berdasarkan batas minimal nilai.
            'status' => $akhir >= Nilai::BATAS_LULUS ? 'Lulus' : 'Tidak lulus'
        ];
    }
}