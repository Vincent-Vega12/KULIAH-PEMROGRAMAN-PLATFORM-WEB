<!DOCTYPE html>
<html>
    <head>
        <title>Praktikum PHP</title>
    </head>
    <body>
        <h1><?php echo "Halo! Selamat belajar PHP!"; ?></h1>

        <!-- Latihan Praktikum 2: Penggunaan Variabel dan Gabungan Teks (String Concatenation) -->
        <h2 style="color: orangered;">Penggunaan Variabel</h2>
        <?php
            $namaLengkap = "Budi Santoso";
            $umur = 20;
            $ipk = 3.75;
            $isAktif = true;

            echo "Nama: " . $namaLengkap . "<br>";
            echo "Umur: " . $umur . " tahun<br>";
            echo "IPK: " . $ipk . "<br>";
        ?>

        <!-- Latihan Praktikum 3: Penentuan Nilai Huruf (DECISION MAKING) -->
        <h2 style="color: orangered;">Decision Making</h2>
        <?php
            $nilai = 82;

            if ($nilai >= 85) {
                $grade = "A";
            } elseif ($nilai >= 75) {
                $grade = "B";
            } elseif ($nilai >= 60) {
                $grade = "C";
            } else {
                $grade = "D";
            }

            echo "Nilai Ujian: " . $nilai . "<br>";
            echo "Grade Anda: " . $grade;
        ?>

        <h2 style="color: orangered;">Perulangan (Looping)</h2>
        <!-- Latihan Praktikum 4: Menampilkan Data Array dengan Foreach -->
        <?php
            // Associative Array
            $mahasiswa = [
                "nama" => "Siti Aminah",
                "nim" => "2026101001",
                "prodi" => "Informatika"
            ];

            echo "<h3>Data Mahasiswa:</h3>";
            echo "<ul>";
            foreach ($mahasiswa as $key => $val) {
                echo "<li><strong>" . ucfirst($key) . ":</strong> " . $val . "</li>";
            }
            echo "</ul>";
        ?>

        <h2 style="color: orangered;"> Fungsi (Functions)</h2>
        <!-- Latihan Praktikum 5: Membuat Fungsi Kustom -->

        <?php
        // Deklarasi Fungsi
        function hitungDiskon($harga, $persenDiskon) {
            $potongan = $harga * ($persenDiskon / 100);
            $totalBayar = $harga - $potongan;
            return $totalBayar;
        }

        // Memanggil Fungsi
        $hargaAwal = 100000;
        $diskon = 20;
        $hargaAkhir = hitungDiskon($hargaAwal, $diskon);

        echo "Harga Awal: Rp" . number_format($hargaAwal) . "<br>";
        echo "Setelah Diskon: Rp" . $diskon . "%: Rp " . number_format($hargaAkhir);
        ?>

        <h2 style="color: orangered;">Penanganan Form (Superglobals $_GET dan $_POST)</h2>
        <!-- Latihan Praktikum 6: Form Input dengan Metode POST -->
        <form action="" method="POST">
            <label>Masukkan Nama:</label>
            <input type="text" name="input_nama" required>
            <button type="submit" name="btn_submit">Kirim</button>
        </form>

        <!-- Pemrosesan PHP pada berkas yang sama -->
        <?php
            if (isset($_POST['btn_submit'])) {
                $namaUser = $_POST['input_nama'];
                echo "<p>Selamat Datang, <strong>" . htmlspecialchars($namaUser) . "</strong>!</p>";
            }
        ?>
    </body>
</html>