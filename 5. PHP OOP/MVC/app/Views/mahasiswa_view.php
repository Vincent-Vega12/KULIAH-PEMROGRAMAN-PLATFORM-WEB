<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur encoding karakter agar mendukung berbagai karakter. -->
    <meta charset="UTF-8">

    <!-- Menentukan judul halaman pada tab browser. -->
    <title>Daftar Mahasiswa</title>

    <!-- CSS untuk mengatur tampilan halaman dan tabel. -->
    <style>
        /* Mengatur jenis font dan jarak tepi halaman. */
        body { font-family: Arial, sans-serif; margin: 30px; }

        /* Mengatur lebar tabel, menggabungkan garis batas, dan jarak atas. */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }

        /* Mengatur garis batas, jarak dalam sel, dan posisi teks. */
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }

        /* Memberikan warna latar dan warna teks pada header tabel. */
        th { background-color: #2980b9; color: white; }
    </style>
</head>
<body>

    <!-- Judul halaman daftar mahasiswa. -->
    <h2>Data Mahasiswa (MVC Sederhana)</h2>

    <!-- Keterangan mengenai sumber data mahasiswa. -->
    <p>Berikut adalah daftar mahasiswa yang diambil melalui arsitektur MVC:</p>

    <!-- Tabel untuk menampilkan data mahasiswa. -->
    <table>

        <!-- Baris header tabel. -->
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama Lengkap</th>
            <th>Jurusan</th>
        </tr>

        <!-- Melakukan perulangan untuk menampilkan setiap data mahasiswa. -->
        <?php $no = 1; foreach ($data as $mhs): ?>
        <tr>
            <!-- Menampilkan nomor urut mahasiswa. -->
            <td><?= $no++; ?></td>

            <!-- Menampilkan NIM mahasiswa. -->
            <td><?= $mhs['nim']; ?></td>

            <!-- Menampilkan nama lengkap mahasiswa. -->
            <td><?= $mhs['nama']; ?></td>

            <!-- Menampilkan jurusan mahasiswa. -->
            <td><?= $mhs['jurusan']; ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</body>
</html>