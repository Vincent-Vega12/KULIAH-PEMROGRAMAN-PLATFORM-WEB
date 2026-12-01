<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Menentukan namespace untuk class dalam proyek SiNilai.
namespace SiNilai;

// Mengimpor InvalidArgumentException untuk menangani kesalahan validasi.
use InvalidArgumentException;

// Class Mahasiswa untuk menyimpan dan mengelola data mahasiswa.
class Mahasiswa {

    // Menggunakan trait ValidasiNilai untuk memvalidasi nilai mahasiswa.
    use ValidasiNilai;

    // Mendeklarasikan properti dengan akses private.
    private string $nim;
    private string $nama;
    private float $tugas;
    private float $uts;
    private float $uas;
    private string $skema;

    // Constructor untuk menginisialisasi data mahasiswa.
    public function __construct(string $nim, string $nama, float $tugas, float $uts, float $uas, string $skema = 'reguler') {

        // Menghapus spasi di awal dan akhir NIM serta nama.
        $nim = trim($nim);
        $nama = trim($nama);

        // Memastikan NIM terdiri dari 7 sampai 15 digit angka.
        if (!preg_match('/^[0-9]{7,15}$/D', $nim)) throw new InvalidArgumentException('NIM harus 7–15 digit.');

        // Memastikan nama tidak kosong dan maksimal 100 byte.
        if ($nama === '' || strlen($nama) > 100) throw new InvalidArgumentException('Nama wajib diisi, maksimal 100 byte.');

        // Memvalidasi nilai tugas, UTS, dan UAS.
        $this->validasi($tugas, $uts, $uas);

        // Memastikan skema penilaian sesuai pilihan yang tersedia.
        if (!in_array($skema, ['reguler', 'praktikum'], true)) throw new InvalidArgumentException('Skema tidak dikenal.');

        // Menyimpan data ke dalam properti class.
        $this->nim = $nim;
        $this->nama = $nama;
        $this->tugas = $tugas;
        $this->uts = $uts;
        $this->uas = $uas;
        $this->skema = $skema;
    }

    // Method static untuk membuat objek Mahasiswa dari data array.
    public static function dariArray(array $data): self {

        // Menyiapkan array untuk menampung nilai mahasiswa.
        $nilai = [];

        // Melakukan perulangan untuk mengambil nilai tugas, UTS, dan UAS.
        foreach (['tugas', 'uts', 'uas'] as $key) {

            // Mengambil data berdasarkan key menggunakan fungsi teks().
            $raw = teks($data, $key);

            // Memastikan nilai tidak kosong dan berupa angka.
            if ($raw === '' || !is_numeric($raw)) throw new InvalidArgumentException('Nilai ' . $key . ' wajib berupa angka.');

            // Mengubah nilai menjadi tipe data float.
            $nilai[$key] = (float) $raw;
        }

        // Membuat dan mengembalikan objek Mahasiswa berdasarkan data array.
        return new self(teks($data, 'nim'), teks($data, 'nama'), $nilai['tugas'], $nilai['uts'], $nilai['uas'], teks($data, 'skema', 'reguler'));
    }

    // Getter untuk mengambil NIM mahasiswa.
    public function getNim(): string { return $this->nim; }

    // Getter untuk mengambil nama mahasiswa.
    public function getNama(): string { return $this->nama; }

    // Getter untuk mengambil nilai tugas.
    public function getTugas(): float { return $this->tugas; }

    // Getter untuk mengambil nilai UTS.
    public function getUts(): float { return $this->uts; }

    // Getter untuk mengambil nilai UAS.
    public function getUas(): float { return $this->uas; }

    // Getter untuk mengambil skema penilaian.
    public function getSkema(): string { return $this->skema; }
}