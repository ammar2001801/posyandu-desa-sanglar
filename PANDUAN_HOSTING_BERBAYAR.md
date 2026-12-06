# Panduan Upload ke Hosting Berbayar (cPanel / Shared Hosting)

Website **Sistem Informasi Posyandu Desa Sanglar** sudah dipersiapkan penuh untuk hosting berbayar (Niagahoster, Rumahweb, Hostinger, IDCloudHost, dsb.) dengan PHP 8.1/8.2 dan MySQL.

## 1. Buat Database MySQL di cPanel
1. Login ke **cPanel** → buka **MySQL Databases**.
2. Buat database baru (contoh: `u123456_posyandu`).
3. Buat user database baru beserta password kuat, lalu hubungkan user ke database dengan **ALL PRIVILEGES**.
4. Buka **phpMyAdmin** → pilih database yang baru dibuat → klik tab **Import**:
   - Pilih `database/db_posyandu_bersih.sql` jika ingin mulai dari **data bersih (hanya akun Admin)** untuk data asli warga Desa Sanglar.
   - Atau pilih `database/db_posyandu.sql` jika masih ingin ada data contoh.

## 2. Upload File Website ke `public_html`
1. Kompres (ZIP) seluruh isi folder `posyandu` (**kecuali** folder `.git`, `api/`, `vercel.json`, `.vercelignore`, dan `database/posyandu.sqlite`).
2. Upload file ZIP ke **`public_html`** lewat **File Manager cPanel** lalu klik **Extract**.
3. Pastikan file `.htaccess` ikut ter-ekstrak (aktifkan *Show Hidden Files* di Settings File Manager). File `.htaccess` ini otomatis:
   - Memaksa koneksi **HTTPS** di domain publik.
   - Memblokir akses langsung ke folder `config/`, `database/`, `layouts/` dan semua file `.sql`.

## 3. Sesuaikan Koneksi Database (`config/database.php`)
Edit baris 41–45 pada `config/database.php` sesuai detail database cPanel Anda:
```php
$host     = getenv('DB_HOST') ?: 'localhost';
$port     = getenv('DB_PORT') ?: '3306';
$dbname   = getenv('DB_NAME') ?: 'NAMA_DATABASE_CPANEL';
$username = getenv('DB_USER') ?: 'USER_DATABASE_CPANEL';
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'PASSWORD_DATABASE_CPANEL';
```
*(Setelah import selesai, hapus file `.sql` dari folder `database/` di server agar semakin aman).*

## 4. Pengaturan Pertama Setelah Online
1. Buka domain Anda — halaman pertama langsung menampilkan **Form Login** (Portal Publik tetap bisa dibuka lewat `https://domainanda.com/portal.php`).
2. Login dengan akun awal: `admin` / `admin123`.
3. **WAJIB:** Buka dropdown pojok kanan atas → **Profil & Ganti Password** → segera ganti password `admin123` dengan password baru yang kuat!
4. Buka menu **Pengaturan & Backup** di sidebar kiri:
   - Lengkapi **Nama Posyandu, Desa, Kecamatan, Kabupaten, Alamat, Nomor WA Bidan, Nama Ketua Posyandu & NIP/NIK** (otomatis memperbarui Portal dan Kop Surat cetak PDF/Excel).
   - Gunakan tombol **Unduh Backup SQL** secara berkala setiap bulan untuk cadangan data.
