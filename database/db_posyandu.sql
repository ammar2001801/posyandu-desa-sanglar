-- ==========================================================
-- SISTEM INFORMASI POSYANDU DIGITAL - DESA SANGLAR
-- File: database/db_posyandu_bersih.sql
-- Versi PRODUKSI BERSIH (Tanpa Data Dummy Warga)
-- Siap di-import langsung ke phpMyAdmin Hosting Berbayar (cPanel)
-- ==========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabel Pengaturan Profil Posyandu
DROP TABLE IF EXISTS `pengaturan_posyandu`;
CREATE TABLE `pengaturan_posyandu` (
  `kunci` varchar(64) NOT NULL,
  `nilai` text NOT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pengaturan_posyandu` (`kunci`, `nilai`) VALUES
('nama_posyandu', 'Posyandu Desa Sanglar'),
('nama_desa', 'Desa Sanglar'),
('kecamatan', 'Kecamatan Reteh'),
('kabupaten', 'Kabupaten Indragiri Hilir'),
('alamat', 'Balai Posyandu Desa Sanglar'),
('no_wa', '0812-8912-3456'),
('jadwal_rutin', 'Setiap Hari Rabu Minggu ke-2 & ke-3'),
('nama_ketua', 'Ketua Posyandu Desa Sanglar'),
('nip_ketua', '-'),
('nama_bidan', 'Bidan Desa Sanglar');

-- 2. Tabel Kader Posyandu
DROP TABLE IF EXISTS `kader`;
CREATE TABLE `kader` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `nama_kader` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'P',
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `jabatan` varchar(50) NOT NULL DEFAULT 'Kader Posyandu',
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Users (Login Admin & Kader)
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kader_id` int DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','kader') NOT NULL DEFAULT 'kader',
  `avatar` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_users_kader` (`kader_id`),
  CONSTRAINT `fk_users_kader` FOREIGN KEY (`kader_id`) REFERENCES `kader` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun Admin Awal (Username: admin | Password awal: admin123 — SEGERA GANTI di menu Profil & Ganti Password!)
INSERT INTO `users` (`id`, `kader_id`, `username`, `password`, `nama_lengkap`, `role`, `avatar`, `status`) VALUES
(1, NULL, 'admin', '$2y$10$gWbtGf4dmb5pIayerSCDa.DhR1q5SJQcJLwi.DIML4DAb5yYOHrsa', 'Administrator Posyandu Sanglar', 'admin', NULL, 1);

-- 4. Tabel Balita
DROP TABLE IF EXISTS `balita`;
CREATE TABLE `balita` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `nama_balita` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp_ortu` varchar(20) NOT NULL,
  `bb_lahir` decimal(4,2) NOT NULL DEFAULT '3.00',
  `tb_lahir` decimal(4,1) NOT NULL DEFAULT '48.0',
  `lingkar_kepala_lahir` decimal(4,1) DEFAULT '34.0',
  `anak_ke` int DEFAULT '1',
  `golongan_darah` varchar(5) DEFAULT '-',
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `tanggal_daftar` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`),
  KEY `idx_nama_balita` (`nama_balita`),
  KEY `idx_nik_balita` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Ibu Hamil
DROP TABLE IF EXISTS `ibu_hamil`;
CREATE TABLE `ibu_hamil` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `nama_suami` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date NOT NULL,
  `usia_kehamilan` int NOT NULL,
  `hpl` date NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `golongan_darah` varchar(5) DEFAULT '-',
  `tinggi_badan` decimal(4,1) DEFAULT '155.0',
  `status_kehamilan` enum('Normal','Risiko Tinggi (Resti)','Kekurangan Energi Kronis (KEK)','Melahirkan','Selesai') NOT NULL DEFAULT 'Normal',
  `catatan_kesehatan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`),
  KEY `idx_nama_ibu` (`nama_ibu`),
  KEY `idx_nik_ibu` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Pemeriksaan Balita
DROP TABLE IF EXISTS `pemeriksaan_balita`;
CREATE TABLE `pemeriksaan_balita` (
  `id` int NOT NULL AUTO_INCREMENT,
  `balita_id` int NOT NULL,
  `kader_id` int DEFAULT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `usia_bulan` int NOT NULL,
  `berat_badan` decimal(4,2) NOT NULL,
  `tinggi_badan` decimal(4,1) NOT NULL,
  `lingkar_kepala` decimal(4,1) DEFAULT NULL,
  `lingkar_lengan` decimal(4,1) DEFAULT NULL,
  `status_gizi` enum('Gizi Baik (Normal)','Berisiko Stunting','Gizi Kurang','Gizi Buruk','Gizi Lebih','Obesitas') NOT NULL DEFAULT 'Gizi Baik (Normal)',
  `asi_eksklusif` enum('Ya','Tidak') DEFAULT 'Ya',
  `vitamin_a` enum('Ya','Tidak') DEFAULT 'Tidak',
  `obat_cacing` enum('Ya','Tidak') DEFAULT 'Tidak',
  `keluhan` varchar(255) DEFAULT '-',
  `catatan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_periksa_balita` (`balita_id`),
  KEY `fk_periksa_kader` (`kader_id`),
  KEY `idx_tgl_periksa` (`tanggal_pemeriksaan`),
  KEY `idx_status_gizi` (`status_gizi`),
  CONSTRAINT `fk_periksa_balita` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_periksa_kader` FOREIGN KEY (`kader_id`) REFERENCES `kader` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Pemeriksaan Ibu Hamil (ANC)
DROP TABLE IF EXISTS `pemeriksaan_ibu_hamil`;
CREATE TABLE `pemeriksaan_ibu_hamil` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ibu_hamil_id` int NOT NULL,
  `kader_id` int DEFAULT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `usia_kehamilan_minggu` int NOT NULL,
  `berat_badan` decimal(4,1) NOT NULL,
  `tekanan_darah` varchar(10) NOT NULL,
  `tinggi_fundus` decimal(4,1) DEFAULT NULL,
  `djj` int DEFAULT NULL,
  `lila` decimal(4,1) DEFAULT NULL,
  `status_kesehatan` varchar(50) DEFAULT 'Sehat',
  `keluhan` varchar(255) DEFAULT '-',
  `saran` text,
  `nama_pemeriksa` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_periksa_bumil` (`ibu_hamil_id`),
  KEY `fk_periksa_bumil_kader` (`kader_id`),
  CONSTRAINT `fk_periksa_bumil` FOREIGN KEY (`ibu_hamil_id`) REFERENCES `ibu_hamil` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_periksa_bumil_kader` FOREIGN KEY (`kader_id`) REFERENCES `kader` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel Imunisasi
DROP TABLE IF EXISTS `imunisasi`;
CREATE TABLE `imunisasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `balita_id` int NOT NULL,
  `kader_id` int DEFAULT NULL,
  `jenis_imunisasi` varchar(50) NOT NULL,
  `tanggal_pemberian` date NOT NULL,
  `dosis` varchar(30) DEFAULT '0.5 ml',
  `nama_petugas` varchar(100) NOT NULL,
  `jadwal_berikutnya` date DEFAULT NULL,
  `status_imunisasi` enum('Selesai','Tertunda','Terjadwal') DEFAULT 'Selesai',
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_imunisasi_balita` (`balita_id`),
  KEY `fk_imunisasi_kader` (`kader_id`),
  KEY `idx_tgl_imunisasi` (`tanggal_pemberian`),
  CONSTRAINT `fk_imunisasi_balita` FOREIGN KEY (`balita_id`) REFERENCES `balita` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_imunisasi_kader` FOREIGN KEY (`kader_id`) REFERENCES `kader` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabel Jadwal Kegiatan Posyandu
DROP TABLE IF EXISTS `kegiatan_posyandu`;
CREATE TABLE `kegiatan_posyandu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` varchar(150) NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `nama_petugas` varchar(150) NOT NULL,
  `target_peserta` varchar(100) DEFAULT 'Balita & Ibu Hamil',
  `status_kegiatan` enum('Akan Datang','Sedang Berjalan','Selesai') NOT NULL DEFAULT 'Akan Datang',
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tgl_kegiatan` (`tanggal_kegiatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Tabel Data Lansia (Posyandu Lansia)
DROP TABLE IF EXISTS `lansia`;
CREATE TABLE `lansia` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `nama_lansia` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'P',
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(20) DEFAULT '',
  `nama_keluarga` varchar(100) DEFAULT '',
  `golongan_darah` varchar(5) DEFAULT '-',
  `riwayat_penyakit` varchar(255) DEFAULT 'Tidak Ada',
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `tanggal_daftar` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_nik_lansia` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Tabel Pemeriksaan Posyandu Lansia
DROP TABLE IF EXISTS `pemeriksaan_lansia`;
CREATE TABLE `pemeriksaan_lansia` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lansia_id` int NOT NULL,
  `kader_id` int DEFAULT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `berat_badan` decimal(5,1) DEFAULT NULL,
  `tinggi_badan` decimal(5,1) DEFAULT NULL,
  `imt` decimal(4,1) DEFAULT NULL,
  `tekanan_darah` varchar(15) DEFAULT '120/80',
  `gula_darah` int DEFAULT NULL,
  `kolesterol` int DEFAULT NULL,
  `asam_urat` decimal(4,1) DEFAULT NULL,
  `status_kesehatan` varchar(50) DEFAULT 'Sehat / Terkontrol',
  `keluhan` varchar(255) DEFAULT '-',
  `tindakan_saran` text,
  `nama_pemeriksa` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_periksa_lansia` (`lansia_id`),
  KEY `fk_periksa_lansia_kader` (`kader_id`),
  CONSTRAINT `fk_periksa_lansia` FOREIGN KEY (`lansia_id`) REFERENCES `lansia` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_periksa_lansia_kader` FOREIGN KEY (`kader_id`) REFERENCES `kader` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
