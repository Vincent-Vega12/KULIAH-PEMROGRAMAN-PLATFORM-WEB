<?php

// Menentukan namespace untuk class dalam folder Models.
namespace App\Models;

// Class MahasiswaModel untuk mengelola data mahasiswa.
class MahasiswaModel {

    // Method untuk mengambil data mahasiswa dan mengembalikannya dalam bentuk array.
    public function getDataMahasiswa(): array {

        // Simulasi data mahasiswa yang seolah-olah diambil dari database.
        return [
            // Data mahasiswa pertama.
            ["nama" => "Budi Santoso", "nim" => "M012022001", "jurusan" => "Teknik Informatika"],

            // Data mahasiswa kedua.
            ["nama" => "Siti Aminah", "nim" => "M012022002", "jurusan" => "Sistem Informasi"],

            // Data mahasiswa ketiga.
            ["nama" => "Joko Anwar", "nim" => "M012022003", "jurusan" => "Teknik Komputer"]
        ];
    }
}