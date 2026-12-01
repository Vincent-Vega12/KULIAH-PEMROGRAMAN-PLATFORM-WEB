<?php
    echo "<h2>1. Logika Kondisional Dasar (if, else, dan elseif)</h2>";
    $umur = 18;
    $punyaSim = true;

    if ($umur >= 17 && $punyaSim) {
        echo "Status: Diizinkan Mengendarai Kendaraan. <br>";
    } elseif ($umur >= 17 && !$punyaSim) {
        echo "Status: Usia Mencukupi, tetapi belum Memiliki SIM! <br>";
    } else {
        echo "Status: Belum cukup Umur untuk MEngendarai Kendaraan. <br>";
    }
?>

<?php
    echo "<h2>2: Penggunaan Ternary & Null Coalescing</h2>";
    $nilaiUjian = 78;

    // Menggunakan Ternary Operator
    $statusLulus = ($nilaiUjian >= 75) ? "LULUS" : "TIDAK LULUS";
    echo "Hasil Ujian: " . $statusLulus . "<br>";

    // Menggunakan Null Coalescing Operator
    // Memeriksa parameter 'user' dari URL ($_GET), jika tidak ada maka gunakan 'Tamu'
    $namaPengguna = $_GET['user'] ?? 'Tamu';
    echo "Selamat Datang, " . htmlspecialchars($namaPengguna) . "!";
?>

<?php
    echo "<h2>3. Percabangan Banyakan Kondisi (Switch Case)</h2>";

    $kodeHari = 7; // 1 = senin dst.
    $namaHari = "";

    switch ($kodeHari) {
        case 1:
            $namaHari = "Senin - Jadwal: Pemrograman Web";
            break;
        case 2:
            $namaHari = "Selasa - Jadwal: Pemrograman Desktop";
            break;
        case 3:
            $namaHari = "Rabu - Jadwal: Rekayasa Perangkat Lunak";
            break;
        case 4:
            $namaHari = "Kamis - Jadwal: Pengembangan Perangkat Lunak";
            break;
        case 5:
            $namaHari = "Jumat - Jadwal: Seni Rupa";
            break;
        case 6:
            $namaHari = "Sabtu - Jadwal: Gowes";
            break;
        case 7:
            $namaHari = "Minggu - Jadwal: Turu";
            break;
    }

    echo "Informasi Kegiatan Hari ini: " . $namaHari;
?>

<?php
    echo "<h2>4. Menggunakan Match Expression</h2>";

    $roleUser = 'admin';

    // Match Expression langsung mengembalikan nilai
    $hakAkses = match ($roleUser) {
        'admin', 'superadmin' => "Akses Penuh: Tambah, Edit, Hapus Data",
        'editor' => "Akses Terbatas: Tambah dan Edit Data",
        'user' => "AKses Read Only: Hanya Lihat Data",
        default => "Akses Ditolak: Role tidak dikenal!"
    };

    echo "Role: " . ucfirst($roleUser) . "<br>";
    echo "Hak Akses: " . $hakAkses;
?>

<?php
    echo "<h2>5. Nested Conditionals (Percabangan Bersarang)</h2>";

    $usernameInput = "admin";
    $passwordInput = "123456";
    $isAccountActive = false;

    if ($usernameInput === "admin" && $passwordInput === "123456") {
        // Kondisi bersarang di dalam pengecekan kredensial
        if ($isAccountActive) {
            echo "Login Berhasil! Selamat datang di Dashboard.";
        } else { 
            echo "Login Gagal: Akun Anda dalam status non-aktif!";
        }
    } else {
         echo "Login Gagal: Username atau Password salah!";
    }
?>

<?php
    echo "<h2>6. Mempercantik Tampilan HTML dengan Sintaks Alternatif</h2>";

    $isLoggedIn = true;
    $namaMember = "Siti Aminah";
    $poin = 120;
?>

    // Penggunaan sintaks alternatif if : endif;
    <?php if ($isLoggedIn): ?>
        <div style="background: #d4edda; padding: 10px; border-radius: 4px;">
            <h4 style="margin: 0;">Selamat Datang Kembali, <?php echo htmlspecialchars($namaMember); ?>!</h4>

            <?php if ($poin >= 100): ?>
                <p>Status: <strong style="color: gold;">Member VIP (Poin: <?php echo $poin; ?>)</strong></p>
            <?php else: ?>
                <p>Status: Member Reguler (Poin: <?php echo $poin; ?>)</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="background: #f8d7da; padding: 10px; border-radius: 4px;">
            <p style="margin: 0;">Silahkan <a href="#">Login</a>untuk mengakses halaman ini.</p>
        </div>
    <?php endif; ?>
