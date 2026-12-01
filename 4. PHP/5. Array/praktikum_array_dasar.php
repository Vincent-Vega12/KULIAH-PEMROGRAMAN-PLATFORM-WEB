<?php
    echo "<h2>1. Deklarasi Indexed dan Associative Array</h2>";
    // 1. Indexed Array
    echo "<h3>1.1 Indexed Array</h3>";

    $buah = ["Apel", "Jeruk", "Mangga"];
    echo "Buah Favorit: " . $buah[0] . "<br>"; //Outpul Apel

    // 2.Associative Array
    echo "<h3>1.2 Associative Array</h3>";
    $mahasiswa = [
        "nama" => "Budi Santoso",
        "nim" => "24106050021",
        "ipk" => 3.85
    ];
    echo "Nama Mahasiswa: " . $mahasiswa["nama"] . " (IPK: " . $mahasiswa["ipk"] . ")";
?>

<?php
    echo "<h2>2. Iterasi dan Perulangan Array (foreach)</h2>";

    $hobi = ["Membaca", "Koding", "Mendengarkan Musik"];
    $profil = [
        "Username" => "alex99",
        "Email" => "alex666@gmail.com",
        "Status" => "Aktif"
    ];

    echo "<h4>Daftar Hobi:</h4><ol>";
    foreach ($hobi as $item) {
        echo "<li>" . $item . "</li>";
    }
    echo "</ol>";

    echo "<h4>Profil Pengguna:</h4>";
    foreach ($profil as $kunci => $nilai) {
        echo "<li><strong>" . $kunci .":</strong>" . $nilai ."</li>";
    }
    echo "</ul>";
?>

<?php
    echo "<h2>3.  Manipulasi Elemen Array (Tambah, Edit, Hapus)</h2>";

    $listTugas =["Tugas1", "Tugas2"];

    // Menambah elemen baru
    array_push($listTugas, "Tugas 3"); // Menambah di Akhir
    $listTugas[] = "Tugas 4"; // Cara Singkat Menambah Di Akhir

    // Menghapus Elemen
    unset($listTugas[1]); //Menghapus Tugas 2

    echo "<pre>";
    print_r($listTugas);
    echo"</pre>";
?>

<?php
    echo "<h2>4. Fungsi-Fungsi Pengurutan Array (Sorting)</h2>";

    $nilaiMahasiswa = [
        "Budi" => 85,
        "Siti" => 95,
        "Andi" => 78,
        "Dewi" => 90
    ];

    // Mengurutkan berdasarkan Nilai (Value) dari tertinggi ke terendah
    asort($nilaiMahasiswa);

    echo "<h4>Peringkat Nilai Mahasiswa:</h4><ol>";
    foreach ($nilaiMahasiswa as $mhs => $nilai) {
        echo "<li>" . $mhs . " - " . $nilai . "</li>";
    }
    echo"</ol>";
?>


<?php
    echo "<h2>5. Array Multidimensi (Multidimensional Array)</h2>";

    $daftarBuku = [
        ["judul" => "Pemrograman PHP", "penulis" => "Rian H", "stok" => 12],
        ["judul" => "Mastering jQuery", "penulis" => "Siti A.", "stok" => 5],
        ["judul" => "Desain Database", "penulis" => "Budi S.", "stok" => 8]
    ];

    echo "<table border='1' cellpadding='8' cellspacing='0'>
        <tr style='background:#eee;'>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Stok</th>
        </tr>";

    foreach ($daftarBuku as $index => $buku) {
        echo "<tr>
                <td>" . ($index + 1) . "</td>
                <td>" . $buku['judul'] . "</td>
                <td>" . $buku['penulis'] . "</td>
                <td>" . $buku['stok'] . "</td>
              </tr>";
    }

    echo "</table>";
?>

<?php 
    echo "<h2>6. Memfilter Angka Genap dengan array_filter()</h2>";

    $angka = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

    // Memfilter Hanya Angka Genap
    $angkaGenap = array_filter($angka, function($n) {
        return $n % 2 === 0;
    });

    echo "Angka Genap: " . implode(", ", $angkaGenap);
?>
