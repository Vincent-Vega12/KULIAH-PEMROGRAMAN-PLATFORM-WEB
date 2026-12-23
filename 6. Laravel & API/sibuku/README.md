# SiBuku – Sistem Informasi Pengelolaan Buku

**SiBuku** merupakan aplikasi web sederhana berbasis Laravel yang dikembangkan untuk mengelola data buku perpustakaan. Aplikasi ini dibuat sebagai bagian dari pembelajaran Pemrograman Platform Web, khususnya penerapan framework Laravel, konsep CRUD, pengelolaan database MySQL, serta validasi data.

## Fitur Utama

- **Dashboard:** Menampilkan ringkasan jumlah judul buku, total eksemplar, dan jumlah buku yang stoknya habis.
- **Tambah Buku (Create):** Menambahkan data buku baru ke dalam database.
- **Lihat Buku (Read):** Menampilkan daftar buku yang tersimpan di database.
- **Edit Buku (Update):** Mengubah informasi buku yang sudah tersimpan.
- **Hapus Buku (Delete):** Menghapus data buku dari database dengan konfirmasi sebelum penghapusan.
- **Validasi Data:** Memastikan data yang dimasukkan sesuai dengan ketentuan.
- **Pagination:** Membagi daftar buku menjadi beberapa halaman agar lebih mudah dibaca.
- **Notifikasi:** Menampilkan pesan ketika proses penambahan, perubahan, atau penghapusan data berhasil.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.2 | Bahasa pemrograman backend |
| Laravel 12 | Framework aplikasi web |
| MySQL | Sistem manajemen database |
| Blade | Template engine Laravel |
| HTML | Struktur halaman web |
| CSS | Mengatur tampilan dan tata letak |
| JavaScript | Konfirmasi sebelum menghapus data |
| Composer | Manajemen dependensi PHP |
| Vite & NPM | Perangkat pendukung aset frontend |

## Data Buku

Informasi buku yang dikelola meliputi:

| Kolom | Keterangan |
|---|---|
| Kode | Kode unik setiap buku |
| Judul | Judul buku |
| Penulis | Nama penulis buku |
| Kategori | Kategori buku |
| Tahun | Tahun terbit |
| Stok | Jumlah buku yang tersedia |

Kategori buku yang tersedia:
- Pemrograman
- Basis Data
- Umum

## Validasi Data

Aplikasi menerapkan validasi pada formulir tambah dan edit buku, di antaranya:

- Kode buku wajib diisi, unik, dan hanya boleh menggunakan huruf, angka, serta tanda hubung.
- Judul dan penulis wajib diisi.
- Kategori harus dipilih dari pilihan yang tersedia.
- Tahun terbit harus berupa angka bulat dengan batas tahun yang ditentukan.
- Stok harus berupa angka bulat dan tidak boleh bernilai negatif.

## Struktur Proyek

```text
sibuku/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BukuController.php
│   │   │   └── DashboardController.php
│   │   └── Requests/
│   │       └── SimpanBukuRequest.php
│   └── Models/
│       └── Buku.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── BukuSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── buku/
│       │   ├── _form.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── index.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       └── dashboard.blade.php
└── routes/
    └── web.php
```

## Cara Menjalankan Aplikasi

Pastikan PHP, Composer, dan MySQL sudah tersedia. Jika menggunakan XAMPP, aktifkan Apache dan MySQL.

**1. Masuk ke direktori proyek**

```bash
cd Laravel/sibuku
```

**2. Instal dependensi**

```bash
composer install
```

**3. Buat file konfigurasi environment**

```bash
cp .env.example .env
```

Untuk pengguna Windows Command Prompt, gunakan:

```cmd
copy .env.example .env
```

**4. Generate application key**

```bash
php artisan key:generate
```

**5. Buat database MySQL**

Buat database dengan nama:

```text
db_sibuku
```

Kemudian sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sibuku
DB_USERNAME=root
DB_PASSWORD=
```

**6. Jalankan migration dan seeder**

```bash
php artisan migrate --seed
```

**7. Jalankan aplikasi**

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Pengembangan

SiBuku dikembangkan sebagai proyek pembelajaran untuk menerapkan konsep pengembangan aplikasi web menggunakan Laravel, mulai dari pengelolaan route, controller, model, view, validasi formulir, hingga operasi CRUD yang terhubung dengan database MySQL.

---

**SiBuku – Sistem Informasi Pengelolaan Buku**

Dikembangkan sebagai proyek pembelajaran Pemrograman Platform Web.
