# Rental Bejo — Fleet & Rental Management System

Aplikasi manajemen rental mobil berbasis web yang dibangun menggunakan **PHP Native (PDO)** dan **MySQL**, dirancang dengan antarmuka *Cockpit Telemetry Dark Mode*.

## Fitur Utama
- **Autentikasi Operator:** Sistem Registrasi (`register.php`), Login (`login.php`), dan Logout (`logout.php`) berbasis PHP Session & `password_hash`.
- **Command Center & Transaksi Sewa:** Pencatatan kontrak sewa, kalkulasi otomatis total biaya berdasarkan tarif harian, serta pembaruan status unit (`Tersedia` / `Disewa`) secara otomatis.
- **Garasi Armada (CRUD):** Tambah, ubah, dan hapus data unit kendaraan beserta pelat nomor dan tarif sewa.
- **Database Penyewa (CRUD):** Manajemen identitas pelanggan (Nama, No. WhatsApp, NIK KTP, dan Alamat).

## Teknologi yang Digunakan
- **Backend:** PHP 8+ (PDO Prepared Statements)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Custom Cockpit Bento Theme), Bootstrap 5.3, Bootstrap Icons

## Cara Menjalankan di Lokal (XAMPP)
1. Clone repositori ini ke dalam folder `htdocs` XAMPP:
   ```bash
   git clone [https://github.com/username-kamu/rental-si-bejo.git](https://github.com/username-kamu/rental-si-bejo.git)
