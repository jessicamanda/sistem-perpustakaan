# Sistem Perpustakaan

Sistem Perpustakaan berbasis PHP native yang menampilkan dashboard perpustakaan dan halaman navigasi untuk pengelolaan pengguna, buku, peminjaman, pengembalian, serta laporan.

## Fitur

- Login dengan sesi PHP
- Dashboard perpustakaan
- Menu Data User
- CRUD Data Buku (tambah, ubah, hapus, dan cari)
- Menu Peminjaman
- Menu Pengembalian
- Menu Laporan Peminjaman
- Logout
- Bootstrap, Bootstrap Icons, ApexCharts, dan Flatpickr yang disimpan secara lokal

Saat ini, dashboard sudah tersedia beserta tampilan login. Beberapa halaman menu masih berupa file kosong dan dapat dikembangkan lebih lanjut.

## Persyaratan

- XAMPP atau paket Apache, PHP, dan MariaDB/MySQL
- PHP 8.x
- MariaDB/MySQL
- Browser modern

## Instalasi

1. Letakkan folder proyek ini di dalam direktori web XAMPP:

   ```text
   D:\xampp\htdocs\sistem-perpus
   ```

2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.

3. Buka phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

4. Buat database bernama `perpus`.

5. Import file `perpus.sql` ke database `perpus`, atau jalankan isi SQL-nya melalui tab **SQL** di phpMyAdmin.

6. Pastikan konfigurasi koneksi database di `koneksi.php` sesuai dengan environment Anda:

   ```php
   $con = mysqli_connect("localhost", "root", "", "perpus");
   ```

7. Buka aplikasi di browser:

   ```text
   http://localhost/sistem-perpus/login.php
   ```

## Akun Demo

| Username | Password | Role |
| --- | --- | --- |
| `admin` | `admin` | `admin` |

## Struktur Proyek

```text
sistem-perpus/
├── assets/
│   ├── css/
│   ├── js/
│   └── libs/
├── dashboard.php
├── data-buku.php
├── data-user.php
├── index.php
├── koneksi.php
├── login.php
├── logout.php
├── peminjaman.php
├── pengembalian.php
├── perpus.sql
└── sidebar.php
```

## Alur Penggunaan

1. Buka halaman login.
2. Masukkan username dan password.
3. Setelah berhasil, pengguna diarahkan ke dashboard.
4. Gunakan menu sidebar untuk membuka halaman aplikasi.
5. Pilih **Logout** untuk mengakhiri sesi.

## Catatan Pengembangan

- Data demo saat ini hanya tersedia pada tabel `users`.
- Login menggunakan perbandingan password langsung dan belum menggunakan password hashing.
- Koneksi database menggunakan user `root` tanpa password sesuai konfigurasi XAMPP bawaan.
- Untuk penggunaan produksi, tambahkan hashing password, validasi input, prepared statements pada seluruh query, penanganan koneksi database, dan kontrol hak akses berbasis peran.