<?php

// Menentukan namespace untuk class dalam folder Controllers.
namespace App\Controllers;

// Mengimpor class MahasiswaModel dari namespace App\Models.
use App\Models\MahasiswaModel;

// Class MahasiswaController untuk mengatur alur pengolahan data mahasiswa.
class MahasiswaController {

    // Method indeks() untuk mengambil dan menampilkan data mahasiswa.
    public function indeks() {

        // 1. Membuat objek dari class MahasiswaModel.
        $model = new MahasiswaModel();

        // Mengambil seluruh data mahasiswa dari model.
        $data = $model->getDataMahasiswa();

        // 2. Memanggil file View untuk menampilkan data mahasiswa.
        // Variabel $data diteruskan agar dapat digunakan di dalam View.
        require_once __DIR__ . '/../Views/mahasiswa_view.php';
    }
}

?>