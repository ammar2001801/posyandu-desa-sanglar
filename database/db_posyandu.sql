-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_posyandu
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `balita`
--

DROP TABLE IF EXISTS `balita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `balita`
--

LOCK TABLES `balita` WRITE;
/*!40000 ALTER TABLE `balita` DISABLE KEYS */;
INSERT INTO `balita` VALUES (1,'3201011201240001','Muhammad Al Fatih','L','Bogor','2026-01-12','Ahmad Ridwan','Siti Maryam','Jl. Flamboyan No. 10 RT 01/RW 04','081298451234',3.20,49.0,34.0,1,'O',1,'2026-01-20','2026-11-19 13:32:56','2026-11-19 14:24:38'),(2,'3201015503230002','Aisyah Putri Azzahra','P','Bogor','2025-03-15','Budi Santoso','Anisa Rahmawati','Jl. Dahlia No. 14 RT 02/RW 04','085712398456',2.90,48.0,33.5,2,'A',1,'2025-03-25','2026-11-19 13:32:56','2026-11-19 14:24:38'),(3,'3201012507230003','Kenzo Danendra','L','Jakarta','2025-07-25','Denny Kusuma','Rina Wulandari','Jl. Melati No. 22 RT 03/RW 04','081389456123',3.40,50.0,34.5,1,'B',1,'2025-08-01','2026-11-19 13:32:56','2026-11-19 14:24:38'),(4,'3201016010230004','Anindita Keisha Zahra','P','Bogor','2025-10-20','Hendra Wijaya','Fitri Handayani','Jl. Cempaka No. 05 RT 01/RW 04','087812345678',2.40,46.0,32.0,1,'AB',1,'2025-10-28','2026-11-19 13:32:56','2026-11-19 14:24:38'),(5,'3201010505240005','Rafka Aditya Pratama','L','Bogor','2026-05-05','Eko Prasetyo','Nurul Hidayah','Jl. Anggrek No. 17 RT 04/RW 04','089612378945',3.10,49.5,34.0,2,'O',1,'2026-05-15','2026-11-19 13:32:56','2026-11-19 14:24:38'),(6,'3201014812220006','Naura Salsabila','P','Bandung','2024-12-08','Fajar Ramadhan','Dian Permatasari','Jl. Mawar No. 31 RT 02/RW 04','081234567890',3.00,48.5,33.0,1,'A',1,'2024-12-20','2026-11-19 13:32:56','2026-11-19 14:24:38'),(7,'3201011802240007','Arkan Daniswara','L','Bogor','2026-02-18','Guntur Wibowo','Maya Indah','Jl. Teratai No. 09 RT 03/RW 04','085698741235',3.30,49.0,34.2,3,'B',1,'2026-02-28','2026-11-19 13:32:56','2026-11-19 14:24:38'),(8,'3201017006230008','Zahra Bilqis Maulida','P','Bogor','2025-06-30','Irfan Hakim','Kartika Sari','Jl. Kenanga No. 11 RT 01/RW 04','087789456123',2.70,47.0,33.0,2,'O',1,'2025-07-05','2026-11-19 13:32:56','2026-11-19 14:24:38'),(9,'3201010909230009','Rizky Bilal Maulana','L','Bogor','2025-09-09','Joko Susilo','Tini Hartini','Jl. Flamboyan No. 25 RT 02/RW 04','081378945612',2.20,45.0,31.5,1,'O',1,'2025-09-18','2026-11-19 13:32:56','2026-11-19 14:24:38'),(10,'3201015111230010','Chelsea Olivia Putri','P','Jakarta','2025-11-11','Lukman Hakim','Siska Amelia','Jl. Melati No. 04 RT 04/RW 04','089856123478',3.50,50.5,35.0,1,'B',1,'2025-11-20','2026-11-19 13:32:56','2026-11-19 14:24:38');
/*!40000 ALTER TABLE `balita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ibu_hamil`
--

DROP TABLE IF EXISTS `ibu_hamil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ibu_hamil` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `nama_suami` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date NOT NULL,
  `usia_kehamilan` int NOT NULL COMMENT 'dalam minggu',
  `hpl` date NOT NULL COMMENT 'Hari Perkiraan Lahir',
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ibu_hamil`
--

LOCK TABLES `ibu_hamil` WRITE;
/*!40000 ALTER TABLE `ibu_hamil` DISABLE KEYS */;
INSERT INTO `ibu_hamil` VALUES (1,'3201014506970001','Dewi Anggraini','Rian Hidayat','Bogor','1997-06-15',32,'2026-12-15','Jl. Melati No. 07 RT 01/RW 04','081289345612','A',158.0,'Normal','Kondisi janin baik, DJJ normal 142 bpm','2026-11-19 13:32:56','2026-11-19 14:24:38'),(2,'3201015802990002','Siti Nurjanah','Dedi Kurniawan','Cianjur','1999-02-18',24,'2027-02-10','Jl. Kenanga No. 18 RT 02/RW 04','085712347890','O',150.0,'Kekurangan Energi Kronis (KEK)','LiLA 22.5 cm (<23.5 cm), perlu suplemen PMT dan tablet tambah darah','2026-11-19 13:32:56','2026-11-19 14:24:38'),(3,'3201016508940003','Ratna Sari','Bambang Irawan','Bogor','1994-08-25',14,'2027-04-20','Jl. Dahlia No. 30 RT 03/RW 04','081398761234','B',162.0,'Normal','Trimester awal mual ringan, kondisi janin stabil','2026-11-19 13:32:56','2026-11-19 14:24:38'),(4,'3201014101920004','Yulia Safitri','Ferry Gunawan','Bandung','1992-01-01',36,'2026-11-28','Jl. Mawar No. 15 RT 04/RW 04','087845678901','AB',154.0,'Risiko Tinggi (Resti)','Riwayat hipertensi gestasional, tekanan darah 135/90 mmHg, rujukan FKTP disiapkan','2026-11-19 13:32:56','2026-11-19 14:24:38'),(5,'3201015012980005','Nabila Zahra','Agus Supriatna','Jakarta','1998-12-10',20,'2027-03-05','Jl. Cempaka No. 09 RT 01/RW 04','089678901234','O',156.0,'Normal','Pemeriksaan rutin USG baik, perkembangan janin sesuai usia','2026-11-19 13:32:56','2026-11-19 14:24:38'),(6,'3201016705960006','Mega Utami','Rudi Hermanto','Sukabumi','1996-05-27',38,'2026-11-20','Jl. Teratai No. 12 RT 02/RW 04','081290876543','B',160.0,'Normal','Mendekati HPL, tanda-tanda persalinan dipantau ketat','2026-11-19 13:32:56','2026-11-19 14:24:38');
/*!40000 ALTER TABLE `ibu_hamil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `imunisasi`
--

DROP TABLE IF EXISTS `imunisasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `imunisasi`
--

LOCK TABLES `imunisasi` WRITE;
/*!40000 ALTER TABLE `imunisasi` DISABLE KEYS */;
INSERT INTO `imunisasi` VALUES (1,1,1,'Hepatitis B0 (HB0)','2026-01-12','0.5 ml','Sri Wahyuni, A.Md.Keb','2026-02-12','Selesai','Diberikan segera setelah lahir','2026-11-19 13:32:56','2026-11-19 14:24:38'),(2,1,1,'BCG & Polio 1','2026-02-15','0.05 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-03-15','Selesai','Tidak ada efek samping panas tinggi','2026-11-19 13:32:56','2026-11-19 14:24:38'),(3,1,1,'DPT-HB-Hib 1 & Polio 2','2026-03-15','0.5 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-04-16','Selesai','Reaksi demam ringan 1 hari, paracetamol diberikan','2026-11-19 13:32:56','2026-11-19 14:24:38'),(4,1,1,'DPT-HB-Hib 2 & Polio 3','2026-04-16','0.5 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-05-15','Selesai','Kondisi anak baik','2026-11-19 13:32:56','2026-11-19 14:24:38'),(5,1,1,'DPT-HB-Hib 3 & Polio 4','2026-05-15','0.5 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-06-15','Selesai','Imunisasi dasar polio lengkap','2026-11-19 13:32:56','2026-11-19 14:24:38'),(6,1,1,'IPV (Polio Suntik)','2026-06-15','0.5 ml','Sri Wahyuni, A.Md.Keb','2026-10-15','Selesai','Pemberian IPV pertama','2026-11-19 13:32:56','2026-11-19 14:24:38'),(7,1,1,'Campak / MR','2026-10-15','0.5 ml','Sri Wahyuni, A.Md.Keb','2027-07-15','Selesai','Imunisasi dasar lengkap usia 9 bulan tercapai','2026-11-19 13:32:56','2026-11-19 14:24:38'),(8,2,1,'Campak / MR','2025-12-15','0.5 ml','Sri Wahyuni, A.Md.Keb','2026-09-15','Selesai','Vaksin MR tepat waktu','2026-11-19 13:32:56','2026-11-19 14:24:38'),(9,2,1,'Booster DPT-HB-Hib','2026-09-17','0.5 ml','Sri Wahyuni, A.Md.Keb','2027-03-15','Selesai','Booster 18 bulan berhasil disuntikkan','2026-11-19 13:32:56','2026-11-19 14:24:38'),(10,4,1,'BCG & Polio 1','2025-11-15','0.05 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2025-12-15','Selesai','Scar BCG terbentuk baik','2026-11-19 13:32:56','2026-11-19 14:24:38'),(11,4,1,'DPT-HB-Hib 1 & Polio 2','2025-12-15','0.5 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-01-15','Selesai','Aman terkendali','2026-11-19 13:32:56','2026-11-19 14:24:38'),(12,4,1,'Campak / MR','2026-08-15','0.5 ml','Sri Wahyuni, A.Md.Keb','2027-04-15','Selesai','Diberikan saat Posyandu','2026-11-19 13:32:56','2026-11-19 14:24:38'),(13,5,1,'Hepatitis B0 (HB0)','2026-05-05','0.5 ml','Sri Wahyuni, A.Md.Keb','2026-06-05','Selesai','Langsung setelah lahir','2026-11-19 13:32:56','2026-11-19 14:24:38'),(14,5,1,'BCG & Polio 1','2026-06-15','0.05 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-07-16','Selesai','Bagus tanpa kendala','2026-11-19 13:32:56','2026-11-19 14:24:38'),(15,5,1,'DPT-HB-Hib 1 & Polio 2','2026-07-16','0.5 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-08-15','Selesai','Sehat','2026-11-19 13:32:56','2026-11-19 14:24:38'),(16,5,1,'DPT-HB-Hib 2 & Polio 3','2026-08-15','0.5 ml / 2 tetes','Sri Wahyuni, A.Md.Keb','2026-09-17','Selesai','Sesuai jadwal','2026-11-19 13:32:56','2026-11-19 14:24:38'),(17,2,2,'PCV 3','2026-11-15','0.5 ml','Bidan Sri Wahyuni','2027-05-15','Selesai','Kondisi anak sehat tidak ada keluhan','2026-11-19 14:25:05','2026-11-19 14:25:05'),(18,3,3,'Campak / MR','2026-11-16','0.5 ml','Bidan Sri Wahyuni','2027-08-16','Selesai','Vaksin MR usia 9 bulan terlaksana dengan baik','2026-11-19 14:25:05','2026-11-19 14:25:05'),(19,4,1,'DPT-HB-Hib 3 & Polio 4','2026-11-16','0.5 ml / 2 tetes','Bidan Sri Wahyuni','2027-04-16','Selesai','Diberikan edukasi kompres hangat bila demam ringan','2026-11-19 14:25:05','2026-11-19 14:25:05');
/*!40000 ALTER TABLE `imunisasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kader`
--

DROP TABLE IF EXISTS `kader`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kader`
--

LOCK TABLES `kader` WRITE;
/*!40000 ALTER TABLE `kader` DISABLE KEYS */;
INSERT INTO `kader` VALUES (1,'3201016503850001','Sri Wahyuni, A.Md.Keb','P','Bogor','1985-03-25','Jl. Melati No. 12 RT 02/RW 04, Desa Sanglar','081289123456','Bidan Desa',1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(2,'3201014207900002','Ratna Dewi Kusuma','P','Bandung','1990-07-02','Jl. Kenanga No. 45 RT 01/RW 04, Desa Sanglar','081398765432','Ketua Posyandu',1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(3,'3201015511920003','Nur Halimah','P','Jakarta','1992-11-15','Jl. Dahlia No. 08 RT 03/RW 04, Desa Sanglar','085712349876','Sekretaris',1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(4,'3201014804950004','Dewi Lestari','P','Depok','1995-04-08','Jl. Anggrek No. 19 RT 04/RW 04, Desa Sanglar','087845612398','Kader Balita',1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(5,'3201016209880005','Endang Rahayu','P','Sukabumi','1988-09-22','Jl. Mawar No. 03 RT 02/RW 04, Desa Sanglar','089678123450','Kader Ibu Hamil',1,'2026-11-19 13:32:56','2026-11-19 13:32:56');
/*!40000 ALTER TABLE `kader` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kegiatan_posyandu`
--

DROP TABLE IF EXISTS `kegiatan_posyandu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kegiatan_posyandu`
--

LOCK TABLES `kegiatan_posyandu` WRITE;
/*!40000 ALTER TABLE `kegiatan_posyandu` DISABLE KEYS */;
INSERT INTO `kegiatan_posyandu` VALUES (1,'Penimbangan Rutin & Pemeriksaan Tumbuh Kembang Balita','2026-11-20','08:00:00','11:30:00','Balai Desa Sanglar','Ratna Dewi Kusuma & Sri Wahyuni, A.Md.Keb','50 Balita & Ibu','Akan Datang','Pemeriksaan rutin bulanan, pengukuran BB, TB, LiLA, LK, dan edukasi stunting','2026-11-19 13:32:56','2026-11-19 14:24:38'),(2,'Kelas Ibu Hamil & Senam Hamil Sehat','2026-11-23','09:00:00','11:00:00','Poskesdes Desa Sanglar','Sri Wahyuni, A.Md.Keb & Endang Rahayu','15 Ibu Hamil','Akan Datang','Pemberian materi tanda bahaya kehamilan, persiapan persalinan, dan senam hamil bersama','2026-11-19 13:32:56','2026-11-19 14:24:38'),(3,'Pekan Imunisasi Nasional (PIN) Tambahan Polio','2026-10-15','08:00:00','12:00:00','Balai Desa Sanglar','Tim Puskesmas & Seluruh Kader','80 Balita','Selesai','Tetes polio massal berjalan lancar dengan tingkat kehadiran 95%','2026-11-19 13:32:56','2026-11-19 14:24:38'),(4,'Pemberian Vitamin A & Obat Cacing Serentak','2026-08-15','08:30:00','12:00:00','Posyandu Desa Sanglar','Sri Wahyuni, A.Md.Keb & Kader Posyandu','75 Balita','Selesai','Bulan Vitamin A kapsul biru dan merah serta Albendazole untuk anak di atas 1 tahun','2026-11-19 13:32:56','2026-11-19 14:24:38'),(5,'Sosialisasi Pencegahan Stunting & Demo Masak PMT Lokal','2026-09-17','09:00:00','12:00:00','Aula Desa Sanglar','Ahli Gizi Puskesmas & Kader Posyandu','40 Orang Tua Balita','Selesai','Pembuatan bubur singkong ikan kembung dan puding daun kelor kaya mikronutrien','2026-11-19 13:32:56','2026-11-19 14:24:38');
/*!40000 ALTER TABLE `kegiatan_posyandu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemeriksaan_balita`
--

DROP TABLE IF EXISTS `pemeriksaan_balita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan_balita`
--

LOCK TABLES `pemeriksaan_balita` WRITE;
/*!40000 ALTER TABLE `pemeriksaan_balita` DISABLE KEYS */;
INSERT INTO `pemeriksaan_balita` VALUES (1,1,1,'2026-02-15',1,4.20,53.0,36.0,11.5,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Pertumbuhan sangat baik, ASI eksklusif dilanjutkan','2026-11-19 13:32:56','2026-11-19 14:24:38'),(2,1,2,'2026-03-15',2,5.10,56.5,38.0,12.5,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Kenaikan BB di atas KBM','2026-11-19 13:32:56','2026-11-19 14:24:38'),(3,1,4,'2026-04-16',3,6.00,59.8,39.5,13.2,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Pertumbuhan optimal','2026-11-19 13:32:56','2026-11-19 14:24:38'),(4,1,2,'2026-05-15',4,6.70,62.5,41.0,13.8,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Respon motorik aktif','2026-11-19 13:32:56','2026-11-19 14:24:38'),(5,1,4,'2026-06-15',5,7.30,64.5,42.0,14.1,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Bayi sehat dan aktif','2026-11-19 13:32:56','2026-11-19 14:24:38'),(6,1,1,'2026-07-16',6,7.80,66.8,43.0,14.5,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Mulai perkenalan MPASI bergizi','2026-11-19 13:32:56','2026-11-19 14:24:38'),(7,1,2,'2026-08-15',7,8.30,68.5,43.8,14.8,'Gizi Baik (Normal)','Tidak','Ya','Tidak','Tidak ada','Diberikan Vitamin A Kapsul Biru','2026-11-19 13:32:56','2026-11-19 14:24:38'),(8,1,4,'2026-09-17',8,8.70,70.2,44.2,15.0,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Batuk pilek ringan','Konseling gizi seimbang','2026-11-19 13:32:56','2026-11-19 14:24:38'),(9,1,2,'2026-10-15',9,9.10,71.8,44.8,15.2,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Tidak ada','Perkembangan motorik duduk mandiri lancar','2026-11-19 13:32:56','2026-11-19 14:24:38'),(10,2,2,'2026-07-16',16,9.80,78.5,45.0,15.0,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Tidak ada','Pertumbuhan normal','2026-11-19 13:32:56','2026-11-19 14:24:38'),(11,2,4,'2026-08-15',17,10.10,79.8,45.3,15.2,'Gizi Baik (Normal)','Tidak','Ya','Ya','Tidak ada','Vitamin A Merah dan Obat Cacing diberikan','2026-11-19 13:32:56','2026-11-19 14:24:38'),(12,2,2,'2026-09-17',18,10.30,81.0,45.6,15.4,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Tidak ada','Bisa berjalan lancar','2026-11-19 13:32:56','2026-11-19 14:24:38'),(13,2,1,'2026-10-15',19,10.60,82.2,45.8,15.5,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Nafsu makan baik','Pertahankan asupan protein hewani','2026-11-19 13:32:56','2026-11-19 14:24:38'),(14,4,1,'2026-07-16',9,6.20,64.0,41.5,11.8,'Berisiko Stunting','Tidak','Tidak','Tidak','Sulit makan MPASI','Tinggi badan di bawah -2SD, rujukan edukasi PMT','2026-11-19 13:32:56','2026-11-19 14:24:38'),(15,4,2,'2026-08-15',10,6.40,64.8,41.8,12.0,'Berisiko Stunting','Tidak','Ya','Tidak','Berat badan naik sedikit','Diberikan PMT Biskuit Posyandu & Telur','2026-11-19 13:32:56','2026-11-19 14:24:38'),(16,4,1,'2026-09-17',11,6.70,65.5,42.0,12.2,'Berisiko Stunting','Tidak','Tidak','Tidak','Ada kemajuan nafsu makan','Pendampingan khusus kader posyandu','2026-11-19 13:32:56','2026-11-19 14:24:38'),(17,4,4,'2026-10-15',12,7.00,66.5,42.4,12.5,'Berisiko Stunting','Tidak','Tidak','Tidak','Mulai aktif merangkak','Lanjutkan intervensi PMT stunting','2026-11-19 13:32:56','2026-11-19 14:24:38'),(18,9,2,'2026-08-15',11,7.10,70.0,43.0,12.3,'Gizi Kurang','Tidak','Ya','Tidak','Sering diare','Edukasi kebersihan sanitasi dan MPASI kaya kalori','2026-11-19 13:32:56','2026-11-19 14:24:38'),(19,9,1,'2026-09-17',12,7.30,71.0,43.3,12.5,'Gizi Kurang','Tidak','Tidak','Tidak','Pemulihan pasca diare','Diberikan suplemen zink dan oralit','2026-11-19 13:32:56','2026-11-19 14:24:38'),(20,9,4,'2026-10-15',13,7.60,72.2,43.6,12.8,'Gizi Kurang','Tidak','Tidak','Tidak','BB mulai naik','Pantau mingguan oleh Bidan Desa','2026-11-19 13:32:56','2026-11-19 14:24:38'),(21,3,2,'2026-08-15',13,10.50,79.5,46.0,15.8,'Gizi Baik (Normal)','Tidak','Ya','Tidak','Tidak ada','Pertumbuhan sangat prima','2026-11-19 13:32:56','2026-11-19 14:24:38'),(22,3,4,'2026-09-17',14,10.80,80.8,46.3,16.0,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Tidak ada','Motorik kasar berkembang baik','2026-11-19 13:32:56','2026-11-19 14:24:38'),(23,3,2,'2026-10-15',15,11.20,82.0,46.5,16.2,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Tidak ada','Sangat aktif','2026-11-19 13:32:56','2026-11-19 14:24:38'),(24,5,1,'2026-08-15',3,5.80,59.0,39.0,13.0,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','ASI lancar','2026-11-19 13:32:56','2026-11-19 14:24:38'),(25,5,4,'2026-09-17',4,6.50,62.0,40.5,13.5,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Kenaikan berat badan sesuai KMS','2026-11-19 13:32:56','2026-11-19 14:24:38'),(26,5,2,'2026-10-15',5,7.10,64.0,41.5,13.9,'Gizi Baik (Normal)','Ya','Tidak','Tidak','Tidak ada','Sehat walafiat','2026-11-19 13:32:56','2026-11-19 14:24:38'),(27,1,1,'2026-11-15',23,12.80,89.5,48.0,15.6,'Gizi Baik (Normal)','Tidak','Ya','Tidak','Sehat aktif','Tumbuh kembang optimal, pertahankan pola makan gizi seimbang.','2026-11-19 14:25:05','2026-11-19 14:25:05'),(28,2,2,'2026-11-15',16,10.40,80.2,46.5,14.8,'Gizi Baik (Normal)','Tidak','Ya','Tidak','Nafsu makan baik','Pertumbuhan fisik sesuai standar KMS.','2026-11-19 14:25:05','2026-11-19 14:25:05'),(29,3,3,'2026-11-16',11,8.90,74.0,44.5,13.9,'Gizi Baik (Normal)','Tidak','Tidak','Tidak','Sehat','Imunisasi campak telah terjadwal.','2026-11-19 14:25:05','2026-11-19 14:25:05'),(30,4,1,'2026-11-16',10,7.40,69.5,43.0,12.1,'Berisiko Stunting','Tidak','Ya','Tidak','Nafsu makan agak kurang','Diberikan PMT pemulihan biskuit dan telur. Edukasi protein hewani kepada ibu.','2026-11-19 14:25:05','2026-11-19 14:25:05'),(31,5,2,'2026-11-17',18,11.20,83.0,47.0,15.2,'Gizi Baik (Normal)','Tidak','Ya','Ya','Sehat','Obat cacing dan vitamin A dosis kedua berhasil diberikan.','2026-11-19 14:25:05','2026-11-19 14:25:05'),(32,6,4,'2026-11-18',8,6.80,68.0,42.5,11.8,'Gizi Kurang','Tidak','Tidak','Tidak','Berat badan seret','Konseling gizi intensif untuk pendampingan MPASI.','2026-11-19 14:25:05','2026-11-19 14:25:05'),(33,7,3,'2026-11-18',14,9.60,77.0,45.2,14.3,'Gizi Baik (Normal)','Tidak','Ya','Tidak','Sehat','Pertumbuhan stabil mengikuti kurva hijau KMS.','2026-11-19 14:25:05','2026-11-19 14:25:05');
/*!40000 ALTER TABLE `pemeriksaan_balita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemeriksaan_ibu_hamil`
--

DROP TABLE IF EXISTS `pemeriksaan_ibu_hamil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pemeriksaan_ibu_hamil` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ibu_hamil_id` int NOT NULL,
  `kader_id` int DEFAULT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `usia_kehamilan_minggu` int NOT NULL,
  `berat_badan` decimal(4,1) NOT NULL,
  `tekanan_darah` varchar(10) NOT NULL,
  `tinggi_fundus` decimal(4,1) DEFAULT NULL,
  `djj` int DEFAULT NULL COMMENT 'Denyut Jantung Janin bpm',
  `lila` decimal(4,1) DEFAULT NULL COMMENT 'Lingkar Lengan Atas cm',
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan_ibu_hamil`
--

LOCK TABLES `pemeriksaan_ibu_hamil` WRITE;
/*!40000 ALTER TABLE `pemeriksaan_ibu_hamil` DISABLE KEYS */;
INSERT INTO `pemeriksaan_ibu_hamil` VALUES (1,1,1,'2026-10-15',28,62.5,'115/75',26.0,140,26.5,'Sehat','Sering buang air kecil di malam hari','Istirahat cukup, batasi minum berlebih sebelum tidur','Sri Wahyuni, A.Md.Keb','2026-11-19 13:32:56','2026-11-19 13:32:56'),(2,2,1,'2026-10-15',20,48.0,'110/70',18.0,144,22.5,'Kurang Gizi / KEK','Cepat lelah dan pusing','Konsumsi PMT rutin setiap hari, tambahkan telur 2 butir dan susu hamil','Sri Wahyuni, A.Md.Keb','2026-11-19 13:32:56','2026-11-19 13:32:56'),(3,4,1,'2026-10-15',32,65.0,'138/88',30.0,146,28.0,'Risiko Tinggi (Hipertensi)','Kaki sedikit bengkak sore hari','Kurangi asupan garam, kontrol tensi berkala ke Puskesmas','Sri Wahyuni, A.Md.Keb','2026-11-19 13:32:56','2026-11-19 13:32:56');
/*!40000 ALTER TABLE `pemeriksaan_ibu_hamil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'admin','$2y$10$gWbtGf4dmb5pIayerSCDa.DhR1q5SJQcJLwi.DIML4DAb5yYOHrsa','Administrator Posyandu','admin',NULL,1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(2,2,'kader','$2y$10$MW6lyet0SwfnAuSVHZEar.olHFZ1cTZHYZ5Ve5CqP0oLf6DZ5yup.','Ratna Dewi Kusuma','kader',NULL,1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(3,1,'bidan_sri','$2y$10$MW6lyet0SwfnAuSVHZEar.olHFZ1cTZHYZ5Ve5CqP0oLf6DZ5yup.','Sri Wahyuni, A.Md.Keb','kader',NULL,1,'2026-11-19 13:32:56','2026-11-19 13:32:56'),(4,3,'nur_halimah','$2y$10$MW6lyet0SwfnAuSVHZEar.olHFZ1cTZHYZ5Ve5CqP0oLf6DZ5yup.','Nur Halimah','kader',NULL,1,'2026-11-19 13:32:56','2026-11-19 13:32:56');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-19 21:25:37
