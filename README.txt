SISTEM INFORMASI KAS KELAS - PHP NATIVE + MYSQL

CARA MENJALANKAN:
1. Extract folder kas_kelas_web ke dalam C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, lalu pilih file database.sql dari folder ini.
5. Klik Go/Import.
6. Buka browser: http://localhost/kas_kelas_web/login.php

LOGIN DEFAULT:
Username: admin
Password: admin123

PENGATURAN DATABASE:
Jika username/password MySQL kamu berbeda, ubah file config/koneksi.php.

FITUR:
- Login dan logout
- Dashboard saldo, pemasukan, pengeluaran
- CRUD data siswa (tambah, edit, hapus, cari)
- Input pembayaran kas
- Input pengeluaran kas
- Laporan pembayaran, pengeluaran, saldo
- Cetak laporan melalui fitur print browser

CATATAN:
- Ini versi awal PHP Native untuk dijalankan di komputer lokal.
- Gunakan PHP 7.4+ atau PHP 8.x dan MySQL/MariaDB.
- Akun awal dibuat dari database.sql. Ganti password setelah aplikasi mulai digunakan.
