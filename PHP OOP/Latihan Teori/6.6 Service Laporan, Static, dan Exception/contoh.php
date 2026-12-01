<?php

echo "<h2>1. Service: Mengatur Proses Bisnis</h2>";
class PenilaiSederhanaContoh {
    public function hitung(float $tugas, float $ujian): float {
        return $tugas * 0.4 + $ujian * 0.6;
    }
}
class LaporanSederhanaContoh {
    private PenilaiSederhanaContoh $penilai;
    public function __construct(PenilaiSederhanaContoh $penilai) { $this->penilai = $penilai; }
    public function buat(string $nama): array {
        return ['nama'=>$nama, 'akhir'=>$this->penilai->hitung(80, 90)];
    }
}
$service = new LaporanSederhanaContoh(new PenilaiSederhanaContoh());
$hasil = $service->buat('Budi');
echo $hasil['nama'] . ': ' . $hasil['akhir'];

?>

<?php

echo "<h2>2. Dependency Injection: Mengatur Dependensi</h2>";

// Kelas bawahan (Dependensi)
class PrinterKertas {
    public function cetak(string $dokumen) {
        return "Mencetak dokumen: " . $dokumen;
    }
}

// Kelas utama yang menerima suntikan dependensi
class Laporan {
    private PrinterKertas $printer;

    // DEPENDENCY INJECTION via Constructor
    public function __construct(PrinterKertas $printer) {
        $this->printer = $printer;
    }

    public function buatLaporan(string $namaFile) {
        return $this->printer->cetak($namaFile);
    }
}

// --- Cara Menjalankannya ---
$printerHp = new PrinterKertas();          // Buat dependensi di luar
$laporan = new Laporan($printerHp);        // Suntikkan ke dalam kelas utama
echo $laporan->buatLaporan("Keuangan.pdf");  // Jalankan proses
?>

<?php

echo "<h2>3. Static dan Konstanta Class</h2>";

class KonfigurasiSistem {
    // Konstanta Class (Nilai tetap, tidak bisa diubah)
    public const NAMA_APLIKASI = "SiNilai Versi 2.0";
    
    // Properti Statis
    public static int $jumlahAkses = 0;

    // Metode Statis
    public static function getInfoApp(): string {
        // Mengakses konstanta menggunakan keyword self::
        return "Selamat datang di " . self::NAMA_APLIKASI;
    }

    public static function tambahAkses(): void {
        // Mengakses properti statis
        self::$jumlahAkses++;
    }
}

// --- Cara Mengakses Tanpa Menggunakan 'new' ---

// Memanggil Konstanta Class
echo KonfigurasiSistem::NAMA_APLIKASI; 
// Output: SiNilai Versi 2.0

echo "<br>";

// Memanggil Metode Statis
echo KonfigurasiSistem::getInfoApp(); 
// Output: Selamat datang di SiNilai Versi 2.0

echo "<br>";

// Memanggil dan mengubah Properti Statis
KonfigurasiSistem::tambahAkses();
KonfigurasiSistem::tambahAkses();
echo "Total Akses: " . KonfigurasiSistem::$jumlahAkses; 
// Output: Total Akses: 2

?>

<?php

echo "<h2>4. Exception: Menangani Kesalahan</h2>";

class PendaftaranKursus {
    public function daftar(int $umur): string {
        // Jika umur kurang dari 17 tahun, lemparkan Exception
        if ($umur < 17) {
            throw new Exception("Maaf, pendaftar harus berusia minimal 17 tahun.");
        }
        
        return "Pendaftaran berhasil! Selamat datang.";
    }
}

// --- Cara Menggunakan Try-Catch ---

$kursus = new PendaftaranKursus();

try {
    // Blok kode yang berisiko memicu error
    echo $kursus->daftar(15); 

} catch (Exception $e) {
    // Blok kode yang dijalankan saat terjadi Exception
    echo "Terjadi Kesalahan: " . $e->getMessage();
}

// Output: Terjadi Kesalahan: Maaf, pendaftar harus berusia minimal 17 tahun.
?>