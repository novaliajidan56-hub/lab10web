# Lab10Web - PHP OOP dan Framework Modular

- **Nama:** Nauvali Ajidan Pratama Putra
- **Kelas:** I252A
- **NIM:** 312510177

## Deskripsi Project
Implementasi konsep Object-Oriented Programming (OOP) pada PHP, pembuatan Class Library (`Form` dan `Database` dengan Prepared Statement), serta kerangka aplikasi CRUD modular menggunakan Front Controller (`index.php`), Routing Whitelist, Template, dan URL Rewrite (`.htaccess`).

## Kebutuhan Perangkat
- PHP 8.x & Apache (XAMPP)
- MySQL / MariaDB
- Visual Studio Code & Web Browser

## Instalasi & Konfigurasi
1. Clone atau ekstrak project ini ke dalam folder `htdocs/lab10_php_oop`.
2. Jalankan Apache dan MySQL pada XAMPP.
3. Import file `database.sql` ke phpMyAdmin untuk membuat database `latihan_oop` beserta tabel `users` dan `artikel`.
4. Sesuaikan kredensial database pada `config.php`.

## Daftar Route
- `/lab10_php_oop/artikel/index` : Menampilkan daftar artikel
- `/lab10_php_oop/artikel/tambah` : Form tambah artikel
- `/lab10_php_oop/artikel/ubah?id=X` : Form ubah artikel
- `/lab10_php_oop/artikel/hapus?id=X` : Hapus artikel
- `/lab10_php_oop/admin/rahasia` : Uji halaman 404 (tidak terdaftar di whitelist)
