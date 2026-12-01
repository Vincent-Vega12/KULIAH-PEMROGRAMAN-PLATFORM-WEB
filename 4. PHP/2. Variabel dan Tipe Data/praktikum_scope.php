<?php
    echo "<h2>1. Memahami Variable Scope (Global & Static)</h2>";
    $hargaGlobal = 50000;

    function hitungTotal() {
        // Mengakses variabel dari luar fungsi menggunakan kata kunci global
        global $hargaGlobal;
        $jumlah = 2;
        echo "Total Harga: Rp" . ($hargaGlobal * $jumlah) . "<br>"; 
    }

    function penghitungVisitor() {
        // Variabel static nilainya terus dipertahankan antar pemanggilan
        static $counter =1;
        echo "Pengunjung ke: " . $counter . "<br>";

        $counter++;
    }

    hitungTotal();
    penghitungVisitor();
    penghitungVisitor();
    penghitungVisitor();
?>

<?php
    echo "<h2>2. Deklarasi dan Penggunaan Konstanta</h2>";
    // Menggunakan define ()
    define("SITE_NAME", "Web Edukasi kampus");
    define("VERSION", "2.1.0");

    // Menggunakan Const
    const PI = 3.14159;

    echo "<h3>Selamat Datang di " . SITE_NAME . " (v" . VERSION . ")</h3>";

    // Contoh kalkulasi matematika dengan konstanta
    $jariJari = 7;
    $luas = PI * ($jariJari ** 2);
    echo "Luas Lingkaran: " . $luas;
?>

<?php
    echo "<h2> 3. Pengecekan dan Debugging Tipe Data (var_dump)</h2>";
    $teks = "Halo PHP";
    $angka = 100;
    $desimal = 99.9;
    $status = false;
    $kosong = NULL;
    $listWarna = ["Merah", "Hijau", "Biru"];

    echo "<pre>";
    var_dump($teks);
    var_dump($angka);
    var_dump($desimal);
    var_dump($status);
    var_dump($kosong);
    var_dump($listWarna);
    echo "</pre>";
?>

<?php
    echo "<h2>4. Konversi Tipe Data (Type Casting & Type Juggling)</h2>";
    // Type Juggling (Otomatis oleh PHP)
    $strAngka = "10";
    $total = $strAngka + 5;
    echo "Hasil Juggling: " . $total . "<br>";

    // Type Casting (Manual)
    $nilaiFloat = 87.65;
    $nilaiInt = (int) $nilaiFloat;

    $strTeks = "123.45ABC";
    $angkaCasted = (float) $strTeks;

    echo "Float ke Int: " . $nilaiInt . "<br>";
    echo "String Ke Float: " . $angkaCasted . "<br>";
    
?>

<?php
    echo "<h2>6. Fungsi Pemeriksa Tipe Data (Type Checking Functions)</h2>";

    $inputNilai = "85.5";
    $dataUser = null;

    // Validasi Angka
    if (is_numeric($inputNilai)) {
        $nilaiValid = (float) $inputNilai;
        echo "Input Valid BErupa Angka: " . $nilaiValid . "<br>";
    } else {
        echo "Input Bukan Angka!<br>";
    }

    // Pengecekan isset dan empty
    if (isset($dataUser)) {
        echo "Variabel dataUser terdefinisi.<br>";
    } else {
        echo "Variabel dataUser bernilai NULL atau belum dibuat.<br>";
    }
?>
