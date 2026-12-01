<?php
    // Menangkap parameter 'modul' dari URL (contoh: index.php?modul=profil)
    // Jika parameter tidak ada, berikan nilai default "beranda"
    $modul = $_GET['modul'] ?? 'beranda';

    echo "Modul yang diminta saat ini: <strong>" . htmlspecialchars($modul) . "</strong>";

    echo "<h2>2. Validasi Whitelisting Modul yang Diizinkan</h2>";

    $modul = $_GET['modul'] ?? 'beranda';
    // Daftar whitelist file halaman konten yang aman untuk dimuat
    $allowedModules = ['beranda', 'profil', 'mahasiswa', 'kontak'];


    if (in_array($modul, $allowedModules)) {
        $fileTarget = $modul . "php";
        // Contoh: include $fileTarget;
        echo "File <code>[$fileTarget]</code> aman dan akan dimuat.";
    } else {
         echo "<p style='color:red;'>Error 404: Halaman tidak ditemukan!</p>";
    }
?>
