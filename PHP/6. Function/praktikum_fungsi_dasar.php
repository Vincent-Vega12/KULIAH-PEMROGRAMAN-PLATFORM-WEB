<?php
    echo "<h2>1. Membuat dan Memanggil Fungsi Sederhana</h2>";

    // Definisi Fungsi
    function sapaPengunjung() {
        echo "Selamat datang di sistem Informasi Akademik!<br>";
        echo "Silahkan pilih menu yang tersedia.<hr>";
    }

    // Memanggil Fungsi
    sapaPengunjung();
    sapaPengunjung();

    echo "<h2>2. Parameter, Default Value, dan Return Value</h2>";

    //  Fungsi dengan default parameter value
    function salam($nama, $waktu = "Pagi") {
        return "Selamat {$waktu}, {$nama}";
    }

    // Fungsi perhitungan nilai
    function hitungDiskon($totalBelanja, $persenDiskon =10) {
        $potongan = $totalBelanja * ($persenDiskon / 100);
        return $totalBelanja - $potongan;
    }

    echo salam("Budi", "Siang") . "<br>";
    echo salam("SIti") . "<br><br>"; // Menggunakan default value $waktu = "Pagi"

    $total = 200000;
    $bayar = hitungDiskon($total, 15);
    echo "Total Belanja: Rp" . number_format($total, 0, ',', '.') . "<br>";
    echo "Total Bayar (Setelah Diskon 15%): Rp " . number_format($bayar, 0, ',', '.');

    echo"<h2>3. Scope Variabel (Global vs Local)</h2>";

    $namaAplikasi ="Portal Kampus";

    function tampikanInfo() {
        // Mengakses variabel dari luar fungsi menggunakan kata kunci 'global'
        global $namaAplikasi;
        $versi = "v2.1"; //Variabel Lokal

        echo "Aplikasi:" . $namaAplikasi . " (" . $versi . ")<br>";
    }

    tampikanInfo();
    // echo $versi;// Error: $versi tidak bisa diakses dari luar fungsi!

    echo "<h2>4. Menggunakan Pass by Reference (&)</h2>";

    function tambahPoinPassByValue($poin) {
        $poin += 10;
    }

    function tambahPoinPassByReference(&$poin) {
        $poin +=10;
    }

    $poinUser = 50;

    tambahPoinPassByValue($poinUser);
    echo "Poin Setelah Pass By Value: " . $poinUser . "<br>"; //Nilai Tetap 50

    tambahPoinPassByReference($poinUser);
    echo "Poin setelah Pass by Reference: " . $poinUser; // Nilai berubah jadi 60

    echo "<h2>5. Type Hinting & Anonymous Function</h2>";

    // Function dengan Strict Type Hinting (Parameter float/int, Return string)
    function formatRupiah(float $nominal): string {
        return "Rp" . number_format($nominal, 0, ',','.');
    }

    echo formatRupiah(150000) . "<br><br>";

    // Anonymous Function (Closure)
    $hitungLuas = function(int $p, int $l): int {
        return $p * $l;
    };

    echo "Luas Persegi Panjang (5*4): " . $hitungLuas(5, 4) . "cm²";


    echo "<h2>6. Eksplorasi Built-in Function PHP</h2>";

    // 1. Fungsi String
    $teks = "  belajar php menyenangkan  ";
    echo "<h4>Fungsi String:</h4>";
    echo "Teks Asli: '" . $teks . "'<br>";
    echo "Trim: '" . trim($teks) . "'<br>"; //trim : hapus spaci
    echo "Uppercase: " . strtoupper(trim($teks)) . "<br>"; // Ubah Kapital
    echo "Jumlah Karakter: " . strlen(trim($teks)) . "<br>"; //hitung jumlah karakter

    // 2. Fungsi Array
    $buah = ["Apel", "Jeruk"];
    array_push($buah, "Mangga", "Pisang"); // Menambah elemen
    echo "<h4>Fungsi Array:</h4>";
    echo "Jumlah Buah: " . count($buah) . "<br>"; //hitung jumlah
    echo "Cetak Array: " . implode(", ", $buah) . "<br>"; //cetak array

    // 3. Fungsi Waktu & Tanggal
    echo "<h4>Fungsi Tanggal:</h4>";
    echo "Tanggal Sekarang: " . date("d-m-Y H:i:s") . "<br>";
?>
