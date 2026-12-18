# Original Plavon PVC - Sistem Informasi Pabrik

Aplikasi web PHP 8 + MySQL untuk laporan stok, bahan baku, produksi, manajemen akun, dan ekspor Excel.

## Kebutuhan
- XAMPP (Apache + MySQL) atau PHP 8.1+
- Composer
- MySQL 5.7+/MariaDB 10.4+

## Instalasi di XAMPP
1. Ekstrak folder `original_plavon_pvc` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, import file `database.sql`.
4. Buka terminal pada folder project, jalankan:
   `composer install`
   (Perintah ini memasang PhpSpreadsheet untuk ekspor .xlsx.)
5. Sesuaikan koneksi database di `config.php` jika username/password MySQL berbeda.
6. Buka `http://localhost/original_plavon_pvc/`.
7. Login awal:
   - Admin: `admin` / `Admin123!`
   - Karyawan contoh: `karyawan` / `Karyawan123!`

**Segera ganti password contoh setelah login.** Password awal di-hash pada database, bukan disimpan sebagai teks biasa.

## Fitur
- Role admin dan karyawan.
- Admin mengelola akun, mengaktifkan/nonaktifkan akun.
- Master bahan baku mengikuti nama pada workbook stok yang diberikan.
- Input laporan stok per tanggal dan shift. Stok akhir dihitung otomatis: stok awal - pemakaian + bahan masuk.
- Input laporan produksi, rincian ukuran/tipe, dan bahan pendukung.
- Admin dapat melihat seluruh laporan; karyawan hanya laporan yang dibuatnya.
- Ekspor laporan stok dan produksi ke Excel (.xlsx).

## Catatan operasional
Ini adalah starter aplikasi yang siap dikembangkan dan diuji lokal. Sebelum dipakai di jaringan/produksi:
- ganti kredensial admin dan konfigurasi database;
- gunakan HTTPS, backup database, dan batasi akses server;
- lakukan uji coba alur stok dan validasi silang dengan SOP pabrik;
- tentukan kebijakan approval laporan dan koreksi data bersama penanggung jawab pabrik.

## Struktur
- `index.php`: halaman utama dan routing.
- `auth.php`: login/logout dan pemeriksaan role.
- `stock.php`: form laporan stok.
- `production.php`: form laporan produksi.
- `reports.php`: daftar laporan dan tautan ekspor.
- `export.php`: ekspor Excel.
- `users.php`: manajemen akun (admin).
- `database.sql`: skema dan data master awal.
