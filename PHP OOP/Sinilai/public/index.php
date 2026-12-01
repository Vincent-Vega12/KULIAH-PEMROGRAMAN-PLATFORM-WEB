<?php

// Mengaktifkan strict typing agar tipe data diperiksa secara ketat.
declare(strict_types=1);

// Memanggil file helper dan autoloader.
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../autoload.php';

// Mengimpor class dari namespace SiNilai agar dapat digunakan langsung.
use SiNilai\Mahasiswa;
use SiNilai\PenilaianReguler;
use SiNilai\PenilaianPraktikum;
use SiNilai\LaporanNilai;

// Menyiapkan data awal form dengan nilai kosong dan skema reguler.
$data = ['nim'=>'','nama'=>'','tugas'=>'','uts'=>'','uas'=>'','skema'=>'reguler'];

// Menyiapkan variabel untuk menyimpan pesan error dan hasil laporan.
$error = '';
$hasil = null;

// Memeriksa apakah form dikirim menggunakan metode POST.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    try {

        // Mengambil data dari POST dan membersihkannya menggunakan fungsi teks().
        foreach (array_keys($data) as $key) $data[$key] = teks($_POST, $key, $data[$key]);

        // Membuat objek Mahasiswa berdasarkan data yang diterima.
        $m = Mahasiswa::dariArray($data);

        // Memilih strategi penilaian berdasarkan skema mahasiswa.
        $strategi = $m->getSkema() === 'reguler' ? new PenilaianReguler() : new PenilaianPraktikum();

        // Membuat objek LaporanNilai dengan strategi penilaian yang dipilih.
        $laporan = new LaporanNilai($strategi);

        // Membuat laporan hasil penilaian mahasiswa.
        $hasil = $laporan->buat($m);

    } catch (InvalidArgumentException $ex) {

        // Menyimpan pesan kesalahan jika terjadi kesalahan validasi.
        $error = $ex->getMessage();
    }
}

// Memuat file view untuk menampilkan form dan hasil penilaian.
require __DIR__ . '/../views/kalkulator.php';