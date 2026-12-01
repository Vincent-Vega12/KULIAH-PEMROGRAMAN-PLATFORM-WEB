<?php
// FILE 1: Service/LaporanNilai.php
namespace Aplikasi\Service; // Mendefinisikan ruang nama file ini

class LaporanNilai {
    public function generate(): string {
        return "Membuat dokumen laporan nilai.";
    }
}


//FILE 2: index.php (File Utama)
namespace Aplikasi\Main;

// Mengimpor kelas dari namespace lain menggunakan 'use'
use Aplikasi\Service\LaporanNilai; 

// Tanpa 'use', Anda harus menulis lengkap: new \Aplikasi\Service\LaporanNilai()
$laporan = new LaporanNilai(); 

echo $laporan->generate(); 
// Output: Membuat dokumen laporan nilai.
?>

<?php
// Mendaftarkan fungsi autoloader
spl_autoload_register(function ($namaKelas) {
    // __DIR__ memastikan pencarian file selalu berpatokan pada folder file ini berada
    // Mengubah nama kelas menjadi path file fisik (misal: "Model\User" jadi "Model/User.php")
    $file = __DIR__ . '/' . str_replace('\\', '/', $namaKelas) . '.php';

    // Jika file kelasnya benar-benar ada, muat secara otomatis
    if (file_exists($file)) {
        require_once $file;
    }
});

// --- CARA MENGGUNAKANNYA ---
// Kita tidak perlu menulis require_once 'Service/LaporanNilai.php';
// PHP akan otomatis mencari file berdasarkan nama kelas yang dipanggil di bawah ini:

// $laporan = new \Aplikasi\Service\LaporanNilai();
?>