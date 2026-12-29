# Rental si Bejo — Sistem Manajemen Rental Mobil

Aplikasi manajemen rental mobil berbasis web yang dibangun menggunakan **PHP Native (PDO)** dan **MySQL**, dengan antarmuka datar (*flat minimalist*) yang bersih dan mudah digunakan.

## Fitur Utama

- **Autentikasi Pengguna:** Registrasi (`register.php`), Login (`login.php`), dan Logout (`logout.php`) berbasis PHP Session & `password_hash()`.
- **Transaksi Sewa Mobil:** Pencatatan transaksi sewa, perhitungan otomatis total biaya berdasarkan tarif harian, serta pembaruan status mobil (`Tersedia` / `Disewa`) secara otomatis.
- **Data Mobil (CRUD):** Tambah, ubah, dan hapus data kendaraan beserta pelat nomor, tarif sewa harian, dan status ketersediaan.
- **Data Penyewa (CRUD):** Manajemen identitas pelanggan (Nama, No. HP/WhatsApp, NIK KTP, dan Alamat).

## Teknologi yang Digunakan

- **Backend:** PHP 8+ (PDO Prepared Statements)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (`assets/style.css`), Bootstrap 5.3