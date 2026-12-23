LAB10WEB - PRAKTIKUM 13
Pagination dan Pencarian Artikel Menggunakan AJAX Fetch API

FITUR
- Menampilkan daftar artikel dari database MySQL.
- Pagination maksimal 10 artikel per halaman.
- Pencarian artikel berdasarkan judul tanpa reload halaman (Fetch API).
- Debounce pencarian 350 milidetik.
- Menampilkan pesan ketika data kosong atau terjadi kesalahan.
- Prepared statement untuk query dan textContent untuk menampilkan teks dengan aman.

CARA MENJALANKAN
1. Ekstrak folder Lab10Web_Praktikum13 ke C:\xampp\htdocs\.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin/.
4. Pilih menu Import, lalu pilih file database.sql dari folder proyek.
5. Klik Import/Go dan pastikan database db_lab13 berhasil dibuat.
6. Buka alamat berikut di browser:
   http://localhost/Lab10Web_Praktikum13/module/artikel/

KONFIGURASI DATABASE
Pengaturan koneksi ada di config.php:
- Host: localhost
- Username: root
- Password: kosong
- Database: db_lab13

Jika konfigurasi MySQL berbeda, sesuaikan nilai pada file config.php.

STRUKTUR FOLDER
Lab10Web_Praktikum13/
|-- config.php
|-- database.sql
|-- README.txt
|-- api/
|   `-- artikel-list.php
|-- assets/
|   `-- js/
|       `-- artikel-list.js
`-- module/
    `-- artikel/
        `-- index.php

CATATAN PENGUJIAN
- Halaman pertama menampilkan maksimal 10 artikel.
- Tombol Berikutnya/Sebelumnya berpindah halaman.
- Ketik kata kunci pada kolom pencarian untuk memfilter judul artikel.
- Database contoh berisi 15 artikel sehingga pagination dapat diuji.
