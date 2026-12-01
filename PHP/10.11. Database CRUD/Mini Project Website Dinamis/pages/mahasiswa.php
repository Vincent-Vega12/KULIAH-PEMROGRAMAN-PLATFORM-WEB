
<?php
require_once __DIR__ . '/../koneksi.php';

$query = "SELECT * FROM biodata_mhs ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$listMhs = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $listMhs[] = $row;
    }
} else {
    echo "<p style='color:red;'>Gagal memuat data: " . mysqli_error($conn) . "</p>";
}
?>

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background-color: white;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
    }

    th {
        background-color: #2c3e50;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #eaf2f8;
    }
</style>

<h2 style="color:#2c3e50; margin-top:0;">
    Daftar Mahasiswa Aktif (CRUD)
</h2>

<p>Berikut adalah data mahasiswa yang dikelola secara penuh melalui operasi database MySQLi.</p>

<a href="index.php?modul=mahasiswa_tambah"
   style="background:#27ae60; color:white; padding:8px 12px; text-decoration:none; border-radius:4px; font-weight:bold; display:inline-block; margin-bottom:15px;">
    + Tambah Mahasiswa Baru
</a>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama Lengkap</th>
        <th>Program Studi</th>
        <th>IPK</th>
        <th style="text-align:center;">Aksi</th>
    </tr>

    <?php if (!empty($listMhs)): ?>
        <?php $no = 1; foreach ($listMhs as $m): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($m['nim']); ?></strong></td>
                <td><?= htmlspecialchars($m['nama']); ?></td>
                <td><?= htmlspecialchars($m['prodi']); ?></td>
                <td><?= htmlspecialchars($m['ipk']); ?></td>
                <td style="text-align:center;">
                    <a href="index.php?modul=mahasiswa_edit&id=<?= $m['id']; ?>">Edit</a>
                    |
                    <a href="index.php?modul=mahasiswa_hapus&id=<?= $m['id']; ?>"
                       onclick="return confirm('Yakin ingin menghapus data ini?');">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" style="text-align:center; color:red;">
                Belum ada rekaman data mahasiswa di database.
            </td>
        </tr>
    <?php endif; ?>
</table>
