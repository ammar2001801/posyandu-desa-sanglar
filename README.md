# SISTEM INFORMASI POSYANDU DIGITAL (SIPOSYANDU)

Aplikasi web modern, profesional, dan responsif untuk membantu kader Posyandu dalam mengelola administrasi, pendataan masyarakat, pemantauan status gizi dan stunting balita, pemeriksaan antenatal care (ANC) ibu hamil, pencatatan imunisasi, agenda kegiatan, serta rekapitulasi laporan resmi.

---

## 🌟 Fitur Utama Sistem

1. **Dashboard Statistik Interaktif:**
   - Ringkasan total balita, ibu hamil, kader, dan pemeriksaan bulan berjalan.
   - Indikator khusus deteksi risiko stunting dan gizi buruk balita.
   - Grafik interaktif pertumbuhan balita (Rata-rata BB & TB menurut kelompok usia).
   - Grafik donat komposisi status gizi balita.
   - Tabel aktivitas pemeriksaan terkini & agenda posyandu terdekat.

2. **Manajemen Data Balita (CRUD Lengkap):**
   - Pendataan NIK, nama balita, jenis kelamin, tanggal lahir, nama ayah/ibu, kontak WhatsApp, data antropometri lahir (BB, TB, LK), dan tanggal pendaftaran.
   - Pencarian cerdas, filter jenis kelamin, dan filter status aktif.
   - **Buku KMS Digital & Halaman Detail Balita:**
     - Profil lengkap balita.
     - **Grafik Tumbuh Kembang Individu (KMS)** interaktif (kurva BB & TB per tanggal penimbangan).
     - Riwayat pemeriksaan fisik berkala.
     - Riwayat kelengkapan imunisasi.

3. **Manajemen Data Ibu Hamil (CRUD Lengkap):**
   - Pendataan NIK, nama ibu & suami, usia kehamilan (minggu), Hari Perkiraan Lahir (HPL), tinggi badan, golongan darah, kontak, dan alamat.
   - **Kalkulator HPL Otomatis** saat registrasi kehamilan.
   - Deteksi kehamilan berisiko tinggi (Resti) dan Kekurangan Energi Kronis (KEK).
   - **Kartu Pemeriksaan Antenatal Care (ANC):**
     - Pencatatan berkala tekanan darah, berat badan, tinggi fundus uteri (TFU), denyut jantung janin (DJJ), dan lingkar lengan atas (LiLA).

4. **Pemeriksaan Kesehatan Balita:**
   - Input tanggal periksa, usia bulan, BB (kg), TB (cm), Lingkar Kepala (cm), LiLA (cm).
   - **Kalkulator Analisis Status Gizi & Stunting Realtime:**
     - Otomatis menghitung deviasi standar (Z-score) WHO/Kemenkes RI dan memberikan rekomendasi status gizi secara langsung saat mengetik.
   - Pencatatan ASI Eksklusif, Vitamin A kapsul, dan Obat Cacing.

5. **Data Imunisasi Balita:**
   - Pencatatan jenis vaksin: HB0, BCG, Polio 1-4, DPT-HB-Hib 1-3, IPV, PCV, Rotavirus, Campak/MR, hingga Booster 18 bulan.
   - Rekomendasi otomatis jadwal imunisasi berikutnya sesuai kalender vaksinasi Kemenkes.

6. **Jadwal Kegiatan Posyandu:**
   - Agenda penimbangan rutin, senam ibu hamil, sosialisasi stunting, dan Pekan Imunisasi Nasional.
   - Status kegiatan (Akan Datang, Sedang Berjalan, Selesai).

7. **Manajemen Kader & Akun (Khusus Administrator):**
   - Registrasi data kader beserta pembuatan akun login sistem.
   - Pengaturan hak akses (Role: Administrator atau Kader).
   - Keamanan hashing password menggunakan `password_hash()`.

8. **Pusat Laporan & Rekapitulasi Data:**
   - Laporan Pemeriksaan Balita, Ibu Hamil, Imunisasi, dan Kegiatan.
   - Filter berdasarkan rentang tanggal, status gizi, atau status kehamilan.
   - **Fitur Cetak & Export PDF:** Pratinjau cetak resmi dengan Kop Surat Posyandu dan kolom tanda tangan.
   - **Fitur Export ke Excel (.xls):** Unduh langsung ke format spreadsheet Excel.

---

## 💻 Teknologi yang Digunakan

- **Frontend:** HTML5, CSS3, JavaScript (ES6+), Bootstrap 5.3.3, Bootstrap Icons, Font Awesome 6, Chart.js.
- **Backend:** PHP (Native Modular, Clean Architecture, Session Authentication, Prepared Statements PDO).
- **Database:** MySQL / MariaDB (`db_posyandu`).

---

## 🚀 Panduan Instalasi & Menjalankan di XAMPP

1. **Salin Folder Proyek:**
   - Salin atau pindahkan folder `posyandu` ke direktori root htdocs XAMPP:
     ```
     C:\xampp\htdocs\posyandu
     ```

2. **Jalankan Apache & MySQL:**
   - Buka aplikasi **XAMPP Control Panel**.
   - Klik tombol **Start** pada modul **Apache** dan **MySQL**.

3. **Import Database:**
   - Buka browser dan buka phpMyAdmin di: `http://localhost/phpmyadmin`
   - Buat database baru bernama: `db_posyandu` (atau biarkan script SQL membuatnya otomatis).
   - Klik tab **Import**, pilih file:
     ```
     C:\xampp\htdocs\posyandu\database\db_posyandu.sql
     ```
   - Klik **Go / Kirim** untuk mengeksekusi import.

4. **Akses Aplikasi:**
   - Buka browser dan akses:
     ```
     http://localhost/posyandu
     ```

---

## 🚀 Panduan Instalasi di Laragon

1. Salin folder `posyandu` ke direktori root Laragon:
   ```
   C:\laragon\www\posyandu
   ```
2. Buka Laragon dan klik **Start All**.
3. Buka HeidiSQL atau phpMyAdmin dari menu Laragon.
4. Import file database `database/db_posyandu.sql`.
5. Buka browser pada URL:
   ```
   http://posyandu.test
   atau
   http://localhost/posyandu
   ```

---

## 🔐 Akun Login Default

Sistem menyediakan 2 jenis akun demo yang dapat langsung digunakan (atau klik chip akun di halaman login):

| Role | Username | Password | Hak Akses |
|---|---|---|---|
| **Administrator** | `admin` | `admin123` | Akses penuh seluruh sistem termasuk manajemen kader & pengguna |
| **Kader Posyandu** | `kader` | `kader123` | Pelayanan balita, ibu hamil, pemeriksaan, imunisasi, kegiatan, dan laporan |

---

## 📁 Struktur Direktori Proyek

```text
posyandu/
├── assets/
│   ├── css/
│   │   ├── style.css             # Tema modern pastel green, responsif
│   │   └── print.css             # Gaya cetak resmi kop surat posyandu
│   ├── js/
│   │   ├── main.js               # Kontrol sidebar, alert, konfirmasi hapus
│   │   └── nutrition-calc.js     # Analisis cerdas status gizi & stunting realtime
│   └── img/
├── auth/
│   ├── login.php                 # Halaman login modern dengan validasi session
│   └── logout.php                # Keluar dari sesi sistem
├── config/
│   ├── database.php              # Koneksi PDO MySQL & fallback screen
│   └── functions.php             # Helper autentikasi, CSRF, format tanggal, Z-Score
├── database/
│   └── db_posyandu.sql           # Skema tabel & seed dummy data lengkap
├── layouts/
│   ├── header.php                # Head meta, font Poppins, Bootstrap 5, FontAwesome
│   ├── sidebar.php               # Navigasi kiri responsif
│   ├── navbar.php                # Header atas, profil dropdown, shortcut cepat
│   └── footer.php                # Chart.js, script controller, hak cipta
├── modules/
│   ├── dashboard/
│   │   └── index.php             # Dashboard ringkasan statistik & grafik interaktif
│   ├── balita/
│   │   ├── index.php             # List data balita, pencarian & filter
│   │   ├── tambah.php            # Form registrasi balita baru
│   │   ├── edit.php              # Form edit balita
│   │   ├── detail.php            # Profil, grafik perkembangan individual KMS & tab
│   │   └── hapus.php             # Hapus data balita
│   ├── ibu-hamil/
│   │   ├── index.php             # List data ibu hamil & status kehamilan
│   │   ├── tambah.php            # Registrasi ibu hamil & auto kalkulasi HPL
│   │   ├── edit.php              # Form edit ibu hamil
│   │   ├── detail.php            # Kartu ANC, riwayat periksa, modal periksa baru
│   │   └── hapus.php             # Hapus data ibu hamil
│   ├── pemeriksaan/
│   │   ├── index.php             # List pemeriksaan balita
│   │   ├── tambah.php            # Input penimbangan dengan auto status gizi
│   │   ├── edit.php              # Form edit pemeriksaan
│   │   └── hapus.php             # Hapus data pemeriksaan
│   ├── imunisasi/
│   │   ├── index.php             # List riwayat & jadwal vaksin
│   │   ├── tambah.php            # Form imunisasi & auto saran jadwal selanjutnya
│   │   ├── edit.php              # Form edit catatan imunisasi
│   │   └── hapus.php             # Hapus data imunisasi
│   ├── kegiatan/
│   │   ├── index.php             # Jadwal & agenda kegiatan posyandu
│   │   ├── tambah.php            # Form tambah kegiatan
│   │   ├── edit.php              # Form edit kegiatan
│   │   └── hapus.php             # Hapus kegiatan
│   ├── kader/
│   │   ├── index.php             # Admin only: manajemen kader posyandu
│   │   ├── tambah.php            # Registrasi kader & user account
│   │   ├── edit.php              # Form edit kader & akses
│   │   └── hapus.php             # Hapus kader & user
│   └── laporan/
│       ├── index.php             # Pusat rekapitulasi 4 modul dengan filter
│       ├── cetak.php             # Halaman pratinjau cetak & print to PDF
│       └── export-excel.php      # Export spreadsheet Excel (.xls)
├── index.php                     # Gerbang utama redirector
└── README.md                     # Dokumentasi petunjuk penggunaan
```
