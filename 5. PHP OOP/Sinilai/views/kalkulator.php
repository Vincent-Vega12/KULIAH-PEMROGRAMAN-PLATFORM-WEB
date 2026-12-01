<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur encoding karakter agar mendukung berbagai karakter. -->
    <meta charset="UTF-8">

    <!-- Mengatur tampilan halaman agar responsif di berbagai perangkat. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Menentukan judul halaman pada tab browser. -->
    <title>Form Nilai SiNilai</title>

    <!-- Menghubungkan halaman dengan file CSS. -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <!-- Header sebagai bagian kepala halaman. -->
    <header>
        <h1>SiNilai</h1>

        <!-- Navigasi menuju halaman form nilai. -->
        <nav>
            <a href="index.php">Form Nilai</a>
        </nav>
    </header>

    <!-- Main sebagai konten utama halaman. -->
    <main class="card">

        <h2>Form Nilai Mahasiswa</h2>

        <!-- Menampilkan pesan error jika terjadi kesalahan. -->
        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>

        <!-- Form untuk memasukkan data mahasiswa dan nilai. -->
        <form method="post">

            <!-- Input NIM mahasiswa. -->
            <label for="nim">NIM (7–15 digit)</label>
            <input class="field" id="nim" name="nim" inputmode="numeric" pattern="[0-9]{7,15}" required value="<?= e($data['nim']) ?>">

            <!-- Input nama mahasiswa. -->
            <label for="nama">Nama</label>
            <input class="field" id="nama" name="nama" required value="<?= e($data['nama']) ?>">

            <!-- Perulangan untuk menampilkan input nilai tugas, UTS, dan UAS. -->
            <?php foreach (['tugas'=>'Tugas','uts'=>'UTS','uas'=>'UAS'] as $key=>$label): ?>
                <label for="<?= e($key) ?>"><?= e($label) ?></label>
                <input class="field" id="<?= e($key) ?>" name="<?= e($key) ?>" type="number" min="0" max="100" step="0.01" required value="<?= e($data[$key]) ?>">
            <?php endforeach; ?>

            <!-- Pilihan skema penilaian mahasiswa. -->
            <label for="skema">Skema penilaian</label>
            <select class="field" id="skema" name="skema">

                <!-- Perulangan untuk menampilkan pilihan skema penilaian. -->
                <?php foreach (['reguler'=>'Reguler (40/30/30)', 'praktikum'=>'Praktikum (60/20/20)'] as $key=>$label): ?>
                    <option value="<?= e($key) ?>" <?= $data['skema'] === $key ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <!-- Tombol untuk mengirim form dan menghitung nilai. -->
            <p>
                <button type="submit">Hitung Nilai</button>
            </p>
        </form>

        <!-- Menampilkan hasil perhitungan jika tersedia. -->
        <?php if ($hasil !== null): ?>
            <section>
                <h2>Hasil Perhitungan</h2>

                <!-- Menampilkan nama mahasiswa dan nilai akhir. -->
                <p>
                    <?= e($hasil['nama']) ?>:
                    <?= number_format($hasil['akhir'], 2, ',', '.') ?>
                </p>

                <!-- Menampilkan grade dan status kelulusan. -->
                <p>
                    Grade: <?= e($hasil['grade']) ?> —
                    <?= e($hasil['status']) ?>
                </p>
            </section>
        <?php endif; ?>

        <!-- Informasi bahwa hasil belum disimpan ke database. -->
        <p>Hasil pada tahap ini belum disimpan. CRUD dan database ditambahkan pada tahap 8.</p>

    </main>
</body>
</html>