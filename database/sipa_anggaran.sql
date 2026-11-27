-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: sipa_anggaran
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anggaran_kas`
--

DROP TABLE IF EXISTS `anggaran_kas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggaran_kas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `sub_kegiatan_id` bigint unsigned NOT NULL,
  `januari` decimal(20,2) NOT NULL DEFAULT '0.00',
  `februari` decimal(20,2) NOT NULL DEFAULT '0.00',
  `maret` decimal(20,2) NOT NULL DEFAULT '0.00',
  `april` decimal(20,2) NOT NULL DEFAULT '0.00',
  `mei` decimal(20,2) NOT NULL DEFAULT '0.00',
  `juni` decimal(20,2) NOT NULL DEFAULT '0.00',
  `juli` decimal(20,2) NOT NULL DEFAULT '0.00',
  `agustus` decimal(20,2) NOT NULL DEFAULT '0.00',
  `september` decimal(20,2) NOT NULL DEFAULT '0.00',
  `oktober` decimal(20,2) NOT NULL DEFAULT '0.00',
  `november` decimal(20,2) NOT NULL DEFAULT '0.00',
  `desember` decimal(20,2) NOT NULL DEFAULT '0.00',
  `total` decimal(20,2) NOT NULL DEFAULT '0.00',
  `status` enum('DRAFT','VALIDASI','BALANCE','FINAL') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `bulan_terkunci` json DEFAULT NULL,
  `is_terkunci` tinyint(1) NOT NULL DEFAULT '0',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `anggaran_kas_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `anggaran_kas_sub_kegiatan_id_foreign` (`sub_kegiatan_id`),
  CONSTRAINT `anggaran_kas_sub_kegiatan_id_foreign` FOREIGN KEY (`sub_kegiatan_id`) REFERENCES `sub_kegiatan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `anggaran_kas_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggaran_kas`
--

LOCK TABLES `anggaran_kas` WRITE;
/*!40000 ALTER TABLE `anggaran_kas` DISABLE KEYS */;
INSERT INTO `anggaran_kas` VALUES (16,1,16,6265000.00,6265000.00,12530000.00,12530000.00,12530000.00,18795000.00,12530000.00,12530000.00,12530000.00,6265000.00,6265000.00,6265000.00,125300000.00,'BALANCE',NULL,0,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(17,1,17,257977475.00,257977475.00,515954950.00,515954950.00,515954950.00,773932425.00,515954950.00,515954950.00,515954950.00,257977475.00,257977475.00,257977475.00,5159549500.00,'BALANCE',NULL,0,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(18,1,18,2226637.60,2226637.60,4453275.20,4453275.20,4453275.20,6679912.80,4453275.20,4453275.20,4453275.20,2226637.60,2226637.60,2226637.60,44532752.00,'BALANCE',NULL,0,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(19,1,19,11256450.00,11256450.00,22512900.00,22512900.00,22512900.00,33769350.00,22512900.00,22512900.00,22512900.00,11256450.00,11256450.00,11256450.00,225129000.00,'BALANCE',NULL,0,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(20,1,20,25396225.00,25396225.00,50792450.00,50792450.00,50792450.00,76188675.00,50792450.00,50792450.00,50792450.00,25396225.00,25396225.00,25396225.00,507924500.00,'BALANCE',NULL,0,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(21,1,21,75737947.50,75737947.50,151475895.00,151475895.00,151475895.00,227213842.50,151475895.00,151475895.00,151475895.00,75737947.50,75737947.50,75737947.50,1514758950.00,'BALANCE',NULL,0,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13');
/*!40000 ALTER TABLE `anggaran_kas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dinas`
--

DROP TABLE IF EXISTS `dinas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dinas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_anggaran` decimal(20,2) NOT NULL DEFAULT '0.00',
  `nama_kepala` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip_kepala` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pangkat_kepala` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pejabat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip_pejabat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pangkat_pejabat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dinas_kode_unique` (`kode`),
  KEY `dinas_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  CONSTRAINT `dinas_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dinas`
--

LOCK TABLES `dinas` WRITE;
/*!40000 ALTER TABLE `dinas` DISABLE KEYS */;
INSERT INTO `dinas` VALUES (2,1,'2.16.2.20.2.21.01.0000','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',485000000.00,'CHRISTIANUS LUMANO, SE, M.Si','197112021997031003','Pembina Utama Muda (IV/c)',NULL,NULL,NULL,'2026-09-28 04:04:13','2026-11-25 03:44:19');
/*!40000 ALTER TABLE `dinas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokumen_dpa`
--

DROP TABLE IF EXISTS `dokumen_dpa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokumen_dpa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `tahun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('MURNI','PERUBAHAN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_dpa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_berkas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path_berkas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_berkas` bigint unsigned NOT NULL DEFAULT '0',
  `jumlah_halaman` int DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('RESMI','DRAF_FINAL','DIARSIPKAN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'RESMI',
  `diunggah_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_dpa_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `dokumen_dpa_diunggah_oleh_foreign` (`diunggah_oleh`),
  CONSTRAINT `dokumen_dpa_diunggah_oleh_foreign` FOREIGN KEY (`diunggah_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dokumen_dpa_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokumen_dpa`
--

LOCK TABLES `dokumen_dpa` WRITE;
/*!40000 ALTER TABLE `dokumen_dpa` DISABLE KEYS */;
INSERT INTO `dokumen_dpa` VALUES (1,1,'2026','MURNI','Dokumen Pelaksanaan Anggaran (DPA) Murni SKPD Diskominfo Kalbar TA 2026','DPA/A.1/2.16.0.00.0.00.01.0000/001/2026','DPA_Murni_2026_Diskominfo_Kalbar.pdf','dpa/dpa_murni_2026.pdf',5242880,48,'DPA Induk telah disahkan oleh Tim Anggaran Pemerintah Daerah (TAPD)','RESMI',1,'2026-09-16 19:27:41','2026-09-16 19:27:41'),(2,1,'2026','MURNI','DPA 2.16.03.1.01.0004 — Pengelolaan Nama Domain dan Sub Domain','DPA/A.1/2.16.03.1.01.0004/001/2026','2.16.03.1.01.0004 Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah.pdf','dpa/2.16.03.1.01.0004 Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah.pdf',205279,NULL,'Pagu DPA Rp 125.300.000 (1 Rekening Belanja)','RESMI',1,'2026-09-28 04:10:25','2026-09-28 04:10:25'),(3,1,'2026','MURNI','DPA 2.16.03.1.02.0032 — Penyediaan Akses Internet','DPA/A.1/2.16.03.1.02.0032/001/2026','2.16.03.1.02.0032 Penyediaan Akses Internet.pdf','dpa/2.16.03.1.02.0032 Penyediaan Akses Internet.pdf',335620,NULL,'Pagu DPA Rp 6.136.657.402 (13 Rekening Belanja)','RESMI',1,'2026-09-28 04:10:25','2026-09-28 04:10:25'),(4,1,'2026','MURNI','DPA 2.16.03.1.02.0033 — Pembangunan & Pengembangan Aplikasi Khusus SPBE','DPA/A.1/2.16.03.1.02.0033/001/2026','2.16.03.1.02.0033 Koordinasi pembangunan dan_atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SP.pdf','dpa/2.16.03.1.02.0033 Koordinasi pembangunan dan_atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SP.pdf',256146,NULL,'Pagu DPA Rp 257.653.200 (6 Rekening Belanja)','RESMI',1,'2026-09-28 04:10:25','2026-09-28 04:10:25'),(5,1,'2026','MURNI','DPA 2.16.03.1.02.0034 — Kebijakan & Tata Kelola SPBE Pemprov Kalbar','DPA/A.1/2.16.03.1.02.0034/001/2026','2.16.03.1.02.0034 Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyu.pdf','dpa/2.16.03.1.02.0034 Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyu.pdf',239323,NULL,'Pagu DPA Rp 282.802.700 (9 Rekening Belanja)','RESMI',1,'2026-09-28 04:10:25','2026-09-28 04:10:25'),(6,1,'2026','MURNI','DPA 2.16.03.1.02.0035 — Promosi Literasi & Kolaborasi SPBE','DPA/A.1/2.16.03.1.02.0035/001/2026','2.16.03.1.02.0035 Koordinasi dan Fasilitasi Promosi Literasi SPBEdan_atau kolaborasi penyelenggaraan SPBE.pdf','dpa/2.16.03.1.02.0035 Koordinasi dan Fasilitasi Promosi Literasi SPBEdan_atau kolaborasi penyelenggaraan SPBE.pdf',248821,NULL,'Pagu DPA Rp 265.481.400 (6 Rekening Belanja)','RESMI',1,'2026-09-28 04:10:25','2026-09-28 04:10:25'),(7,1,'2026','MURNI','DPA 2.16.03.1.02.0037 — Penyelenggaraan Pusat Kendali (Command Center)','DPA/A.1/2.16.03.1.02.0037/001/2026','2.16.03.1.02.0037 Penyelenggaraan pusat kendali Pemerintah Daerah.pdf','dpa/2.16.03.1.02.0037 Penyelenggaraan pusat kendali Pemerintah Daerah.pdf',357012,NULL,'Pagu DPA Rp 509.300.000 (7 Rekening Belanja)','RESMI',1,'2026-09-28 04:10:25','2026-09-28 04:10:25'),(8,2,'2027','MURNI','DPA 2.16.03.1.01.0004 — Pengelolaan Nama Domain dan Sub Domain','DPA/A.1/2.16.03.1.01.0004/001/2026','2.16.03.1.01.0004 Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah.pdf','dpa/2.16.03.1.01.0004 Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah.pdf',205279,NULL,'Pagu DPA Rp 125.300.000 (1 Rekening Belanja)','RESMI',1,'2026-11-23 02:53:49','2026-11-23 02:53:49'),(9,2,'2027','MURNI','DPA 2.16.03.1.02.0032 — Penyediaan Akses Internet','DPA/A.1/2.16.03.1.02.0032/001/2026','2.16.03.1.02.0032 Penyediaan Akses Internet.pdf','dpa/2.16.03.1.02.0032 Penyediaan Akses Internet.pdf',335620,NULL,'Pagu DPA Rp 6.136.657.402 (13 Rekening Belanja)','RESMI',1,'2026-11-23 02:53:49','2026-11-23 02:53:49'),(10,2,'2027','MURNI','DPA 2.16.03.1.02.0033 — Pembangunan & Pengembangan Aplikasi Khusus SPBE','DPA/A.1/2.16.03.1.02.0033/001/2026','2.16.03.1.02.0033 Koordinasi pembangunan dan_atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SP.pdf','dpa/2.16.03.1.02.0033 Koordinasi pembangunan dan_atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SP.pdf',256146,NULL,'Pagu DPA Rp 257.653.200 (6 Rekening Belanja)','RESMI',1,'2026-11-23 02:53:49','2026-11-23 02:53:49'),(11,2,'2027','MURNI','DPA 2.16.03.1.02.0034 — Kebijakan & Tata Kelola SPBE Pemprov Kalbar','DPA/A.1/2.16.03.1.02.0034/001/2026','2.16.03.1.02.0034 Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyu.pdf','dpa/2.16.03.1.02.0034 Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyu.pdf',239323,NULL,'Pagu DPA Rp 282.802.700 (9 Rekening Belanja)','RESMI',1,'2026-11-23 02:53:49','2026-11-23 02:53:49'),(12,2,'2027','MURNI','DPA 2.16.03.1.02.0035 — Promosi Literasi & Kolaborasi SPBE','DPA/A.1/2.16.03.1.02.0035/001/2026','2.16.03.1.02.0035 Koordinasi dan Fasilitasi Promosi Literasi SPBEdan_atau kolaborasi penyelenggaraan SPBE.pdf','dpa/2.16.03.1.02.0035 Koordinasi dan Fasilitasi Promosi Literasi SPBEdan_atau kolaborasi penyelenggaraan SPBE.pdf',248821,NULL,'Pagu DPA Rp 265.481.400 (6 Rekening Belanja)','RESMI',1,'2026-11-23 02:53:49','2026-11-23 02:53:49'),(13,2,'2027','MURNI','DPA 2.16.03.1.02.0037 — Penyelenggaraan Pusat Kendali (Command Center)','DPA/A.1/2.16.03.1.02.0037/001/2026','2.16.03.1.02.0037 Penyelenggaraan pusat kendali Pemerintah Daerah.pdf','dpa/2.16.03.1.02.0037 Penyelenggaraan pusat kendali Pemerintah Daerah.pdf',357012,NULL,'Pagu DPA Rp 509.300.000 (7 Rekening Belanja)','RESMI',1,'2026-11-23 02:53:49','2026-11-23 02:53:49');
/*!40000 ALTER TABLE `dokumen_dpa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokumen_excel_studio`
--

DROP TABLE IF EXISTS `dokumen_excel_studio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokumen_excel_studio` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_bytes` bigint unsigned NOT NULL DEFAULT '0',
  `tipe_format` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SPJ',
  `jumlah_baris` int NOT NULL DEFAULT '0',
  `jumlah_transaksi` int NOT NULL DEFAULT '0',
  `total_nominal` decimal(20,2) NOT NULL DEFAULT '0.00',
  `workbook_json` longtext COLLATE utf8mb4_unicode_ci,
  `dibuat_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_excel_studio_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `dokumen_excel_studio_dibuat_oleh_foreign` (`dibuat_oleh`),
  CONSTRAINT `dokumen_excel_studio_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dokumen_excel_studio_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokumen_excel_studio`
--

LOCK TABLES `dokumen_excel_studio` WRITE;
/*!40000 ALTER TABLE `dokumen_excel_studio` DISABLE KEYS */;
INSERT INTO `dokumen_excel_studio` VALUES (4,1,'Data_Contoh_SPJ_5_Baris (1).xlsx',0,'SPJ',5,5,3244000.00,'{\"sheets\":{\"Data SPJ\":{\"rows\":[[\"No. SPJ\",\"Tanggal\",\"Kode Sub Kegiatan\",\"Kode Rekening\",\"Uraian / Keperluan\",\"Jumlah (Rp)\",\"Penerima / Vendor\",\"Catatan\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"SPJ/APTIKA/SPBE/001/2026\",\"2026-11-29\",\"2.16.03.1.02.0034\",\"5.1.02.01.001.00024\",\"Belanja alat tulis kantor (ballpoint, sticky note, map) untuk kegiatan koordinasi penyusunan kebijakan tata kelola SPBE\",\"499,000\",\"CV. Maju Jaya Abadi\",\"Pembelian tahap 1, faktur dan kuitansi terlampir\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"SPJ/APTIKA/SPBE/002/2026\",\"2026-11-28\",\"2.16.03.1.02.0034\",\"5.1.02.01.001.00052\",\"Belanja makan minum rapat koordinasi internal tata kelola SPBE (15 peserta)\",\"765,000\",\"RM. Kapuas Raya\",\"Rapat koordinasi tahap 1, daftar hadir terlampir\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"SPJ/APTIKA/SPBE/003/2026\",\"2026-11-27\",\"2.16.03.1.02.0034\",\"5.1.02.02.001.00003\",\"Honorarium moderator kegiatan koordinasi penyusunan kebijakan SPBE\",\"700,000\",\"Rina Marlina, S.Kom\",\"Kegiatan ke-1, pajak sudah dipotong\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"SPJ/APTIKA/SPBE/004/2026\",\"2026-11-30\",\"2.16.03.1.02.0034\",\"5.1.02.01.001.00029\",\"Pembelian tinta printer 003 (Black, Cyan, Magenta, Yellow) untuk penggandaan dokumen SPBE\",\"520,000\",\"CV. Teknik Prima\",\"Lunas, BAST terlampir\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"SPJ/APTIKA/SPBE/005/2026\",\"2026-11-26\",\"2.16.03.1.02.0034\",\"5.1.02.04.001.00001\",\"Uang harian perjalanan dinas ke Singkawang (2 orang, 1 hari) untuk koordinasi SPBE\",\"760,000\",\"Pegawai a.n. Budi Santoso, dkk\",\"SPD No. 045/SPD/APTIKA/2026\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"],[\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\",\"\"]],\"cols\":26,\"widths\":[\"224.79999999999998px\",\"110px\",\"167.39999999999998px\",\"183.79999999999998px\",\"650px\",\"85.39999999999999px\",\"274px\",\"421.59999999999997px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\"],\"merges\":[],\"fileRows\":6,\"fileCols\":8}},\"activeSheet\":\"Data SPJ\",\"merges\":[],\"formulas\":{},\"widths\":[\"224.79999999999998px\",\"110px\",\"167.39999999999998px\",\"183.79999999999998px\",\"650px\",\"85.39999999999999px\",\"274px\",\"421.59999999999997px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\",\"85px\"]}',1,'2026-11-25 03:23:26','2026-11-25 03:24:34');
/*!40000 ALTER TABLE `dokumen_excel_studio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `indikator_kinerja`
--

DROP TABLE IF EXISTS `indikator_kinerja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `indikator_kinerja` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `sub_kegiatan_id` bigint unsigned NOT NULL,
  `jenis` enum('OUTPUT','OUTCOME') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tolok_ukur` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_teks` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_nilai` decimal(15,2) DEFAULT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `realisasi_teks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `realisasi_nilai` decimal(15,2) DEFAULT NULL,
  `diperbarui_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `indikator_kinerja_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `indikator_kinerja_sub_kegiatan_id_foreign` (`sub_kegiatan_id`),
  KEY `indikator_kinerja_diperbarui_oleh_foreign` (`diperbarui_oleh`),
  CONSTRAINT `indikator_kinerja_diperbarui_oleh_foreign` FOREIGN KEY (`diperbarui_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `indikator_kinerja_sub_kegiatan_id_foreign` FOREIGN KEY (`sub_kegiatan_id`) REFERENCES `sub_kegiatan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `indikator_kinerja_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `indikator_kinerja`
--

LOCK TABLES `indikator_kinerja` WRITE;
/*!40000 ALTER TABLE `indikator_kinerja` DISABLE KEYS */;
INSERT INTO `indikator_kinerja` VALUES (1,1,16,'OUTPUT','Persentase ketersediaan layanan nama domain dan sub-domain Pemprov Kalbar','100%',100.00,'%','100%',100.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(2,1,16,'OUTPUT','Jumlah domain dan sub-domain OPD yang aktif dan terkelola aman','48 Subdomain',48.00,'Subdomain','48 Subdomain',48.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(3,1,17,'OUTPUT','Tingkat ketersediaan (uptime) jaringan intranet & internet OPD Provinsi Kalbar','99.5%',99.50,'%','98.8%',98.80,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(4,1,17,'OUTPUT','Jumlah titik lokasi OPD dan instansi yang terlayani akses jaringan','52 Lokasi',52.00,'Lokasi','52 Lokasi',52.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(5,1,18,'OUTPUT','Jumlah sistem aplikasi layanan publik & administrasi pemerintahan terintegrasi','8 Aplikasi',8.00,'Aplikasi','6 Aplikasi',6.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(6,1,18,'OUTCOME','Indeks Kepuasan Pengguna terhadap Layanan Aplikasi Terintegrasi','85 Poin',85.00,'Poin','82.5 Poin',82.50,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(7,1,19,'OUTPUT','Dokumen Arsitektur & Peta Rencana SPBE Pemerintah Daerah Terpadu','1 Dokumen',1.00,'Dokumen','1 Dokumen',1.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(8,1,19,'OUTCOME','Nilai Indeks SPBE (Sistem Pemerintahan Berbasis Elektronik) Pemprov Kalbar','3.5 Indeks',3.50,'Indeks','3.38 Indeks',3.38,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(9,1,20,'OUTPUT','Persentase kesiapan modul sistem Govirtual Kalbar dan fasilitas ruang kolaborasi','100%',100.00,'%','85%',85.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(10,1,20,'OUTPUT','Jumlah sesi fasilitasi literasi digital SPBE dan ruang rapat virtual OPD','40 Sesi',40.00,'Sesi','32 Sesi',32.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(11,1,21,'OUTPUT','Persentase ketersediaan fasilitas pusat data server (Data Center uptime)','99.8%',99.80,'%','99.2%',99.20,1,'2026-10-08 01:14:06','2026-10-08 01:14:06'),(12,1,21,'OUTCOME','Tingkat keamanan dan mitigasi kerentanan pusat kendali data Pemprov','100%',100.00,'%','95%',95.00,1,'2026-10-08 01:14:06','2026-10-08 01:14:06');
/*!40000 ALTER TABLE `indikator_kinerja` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jejak_audit`
--

DROP TABLE IF EXISTS `jejak_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jejak_audit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned DEFAULT NULL,
  `pengguna_id` bigint unsigned DEFAULT NULL,
  `nama_pengguna` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_pengguna` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_entitas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_entitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_lama` text COLLATE utf8mb4_unicode_ci,
  `nilai_baru` text COLLATE utf8mb4_unicode_ci,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `alamat_ip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terjadi_pada` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jejak_audit_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `jejak_audit_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `jejak_audit_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `jejak_audit_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=290 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jejak_audit`
--

LOCK TABLES `jejak_audit` WRITE;
/*!40000 ALTER TABLE `jejak_audit` DISABLE KEYS */;
INSERT INTO `jejak_audit` VALUES (1,1,NULL,'Sistem','-','SINKRONISASI','Database','Import Data Master Awal',NULL,NULL,'Berhasil meng-import seluruh data Program, Kegiatan, Sub Kegiatan, dan SPJ ke MySQL sipa_anggaran.','127.0.0.1','2026-09-16 19:27:41','2026-09-16 19:27:41','2026-09-16 19:27:41'),(2,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 19:27:55','2026-09-16 19:27:55','2026-09-16 19:27:55'),(3,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 19:28:18','2026-09-16 19:28:18','2026-09-16 19:28:18'),(4,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 19:28:18','2026-09-16 19:28:18','2026-09-16 19:28:18'),(5,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 19:32:39','2026-09-16 19:32:39','2026-09-16 19:32:39'),(6,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 19:34:07','2026-09-16 19:34:07','2026-09-16 19:34:07'),(7,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 19:34:15','2026-09-16 19:34:15','2026-09-16 19:34:15'),(8,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 19:34:15','2026-09-16 19:34:15','2026-09-16 19:34:15'),(9,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 19:34:18','2026-09-16 19:34:18','2026-09-16 19:34:18'),(10,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 19:39:59','2026-09-16 19:39:59','2026-09-16 19:39:59'),(11,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 192.168.66.115','192.168.66.115','2026-09-16 19:41:47','2026-09-16 19:41:47','2026-09-16 19:41:47'),(12,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 22:56:48','2026-09-16 22:56:48','2026-09-16 22:56:48'),(13,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:01:08','2026-09-16 23:01:08','2026-09-16 23:01:08'),(14,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:01:09','2026-09-16 23:01:09','2026-09-16 23:01:09'),(15,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:14:48','2026-09-16 23:14:48','2026-09-16 23:14:48'),(16,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:14:49','2026-09-16 23:14:49','2026-09-16 23:14:49'),(17,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:21:16','2026-09-16 23:21:16','2026-09-16 23:21:16'),(18,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:21:23','2026-09-16 23:21:23','2026-09-16 23:21:23'),(19,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:22:14','2026-09-16 23:22:14','2026-09-16 23:22:14'),(20,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:22:15','2026-09-16 23:22:15','2026-09-16 23:22:15'),(21,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:23:13','2026-09-16 23:23:13','2026-09-16 23:23:13'),(22,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:23:14','2026-09-16 23:23:14','2026-09-16 23:23:14'),(23,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:30:55','2026-09-16 23:30:55','2026-09-16 23:30:55'),(24,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:30:56','2026-09-16 23:30:56','2026-09-16 23:30:56'),(25,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:35:46','2026-09-16 23:35:46','2026-09-16 23:35:46'),(26,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:36:01','2026-09-16 23:36:01','2026-09-16 23:36:01'),(27,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:42:24','2026-09-16 23:42:24','2026-09-16 23:42:24'),(28,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:42:26','2026-09-16 23:42:26','2026-09-16 23:42:26'),(29,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-16 23:52:11','2026-09-16 23:52:11','2026-09-16 23:52:11'),(30,NULL,6,'Budi Santoso, Ak., M.Si.','viewer','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-16 23:52:13','2026-09-16 23:52:13','2026-09-16 23:52:13'),(31,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGIN','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-28 04:07:33','2026-09-28 04:07:33','2026-09-28 04:07:33'),(32,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-09-28 04:07:56','2026-09-28 04:07:56','2026-09-28 04:07:56'),(33,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-28 04:07:59','2026-09-28 04:07:59','2026-09-28 04:07:59'),(34,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 01:45:32','2026-09-30 01:45:32','2026-09-30 01:45:32'),(35,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 01:47:59','2026-09-30 01:47:59','2026-09-30 01:47:59'),(36,NULL,1,'Super Administrator','SUPERADMIN','IMPORT','Sub Kegiatan','Import 32 Data',NULL,NULL,'Meng-import 32 baris Sub Kegiatan dari berkas CSV/Excel','127.0.0.1','2026-09-30 02:06:11','2026-09-30 02:06:11','2026-09-30 02:06:11'),(37,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 02:13:41','2026-09-30 02:13:41','2026-09-30 02:13:41'),(38,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 02:14:13','2026-09-30 02:14:13','2026-09-30 02:14:13'),(39,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGIN','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 02:14:18','2026-09-30 02:14:18','2026-09-30 02:14:18'),(40,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 02:17:09','2026-09-30 02:17:09','2026-09-30 02:17:09'),(41,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 02:17:37','2026-09-30 02:17:37','2026-09-30 02:17:37'),(42,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGIN','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-09-30 02:17:44','2026-09-30 02:17:44','2026-09-30 02:17:44'),(43,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-01 01:43:54','2026-10-01 01:43:54','2026-10-01 01:43:54'),(44,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-01 01:44:15','2026-10-01 01:44:15','2026-10-01 01:44:15'),(45,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGIN','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-01 01:44:22','2026-10-01 01:44:22','2026-10-01 01:44:22'),(46,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-05 02:01:57','2026-10-05 02:01:57','2026-10-05 02:01:57'),(47,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-05 02:02:37','2026-10-05 02:02:37','2026-10-05 02:02:37'),(48,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-05 04:09:41','2026-10-05 04:09:41','2026-10-05 04:09:41'),(49,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-05 04:09:44','2026-10-05 04:09:44','2026-10-05 04:09:44'),(50,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-05 06:28:30','2026-10-05 06:28:30','2026-10-05 06:28:30'),(51,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-08 00:57:53','2026-10-08 00:57:53','2026-10-08 00:57:53'),(52,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-08 00:58:27','2026-10-08 00:58:27','2026-10-08 00:58:27'),(53,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-13 01:04:02','2026-10-13 01:04:02','2026-10-13 01:04:02'),(54,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-13 01:05:24','2026-10-13 01:05:24','2026-10-13 01:05:24'),(55,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-13 01:05:27','2026-10-13 01:05:27','2026-10-13 01:05:27'),(56,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-13 01:16:10','2026-10-13 01:16:10','2026-10-13 01:16:10'),(57,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-13 01:18:18','2026-10-13 01:18:18','2026-10-13 01:18:18'),(58,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-13 01:36:59','2026-10-13 01:36:59','2026-10-13 01:36:59'),(59,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGIN','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-13 01:37:03','2026-10-13 01:37:03','2026-10-13 01:37:03'),(60,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-10-13 01:37:11','2026-10-13 01:37:11','2026-10-13 01:37:11'),(61,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-13 01:37:15','2026-10-13 01:37:15','2026-10-13 01:37:15'),(62,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-13 01:57:09','2026-10-13 01:57:09','2026-10-13 01:57:09'),(63,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-13 02:03:25','2026-10-13 02:03:25','2026-10-13 02:03:25'),(64,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:18:41','2026-10-20 01:18:41','2026-10-20 01:18:41'),(65,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:19:07','2026-10-20 01:19:07','2026-10-20 01:19:07'),(66,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:19:29','2026-10-20 01:19:29','2026-10-20 01:19:29'),(67,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:19:31','2026-10-20 01:19:31','2026-10-20 01:19:31'),(68,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:19:39','2026-10-20 01:19:39','2026-10-20 01:19:39'),(69,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:19:42','2026-10-20 01:19:42','2026-10-20 01:19:42'),(70,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:23:46','2026-10-20 01:23:46','2026-10-20 01:23:46'),(71,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:23:59','2026-10-20 01:23:59','2026-10-20 01:23:59'),(72,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:30:39','2026-10-20 01:30:39','2026-10-20 01:30:39'),(73,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:30:57','2026-10-20 01:30:57','2026-10-20 01:30:57'),(74,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:31:12','2026-10-20 01:31:12','2026-10-20 01:31:12'),(75,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGIN','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:31:25','2026-10-20 01:31:25','2026-10-20 01:31:25'),(76,NULL,6,'Budi Santoso, Ak., M.Si.','VIEWER','LOGOUT','Autentikasi','Budi Santoso, Ak., M.Si.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:47:31','2026-10-20 01:47:31','2026-10-20 01:47:31'),(77,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:47:37','2026-10-20 01:47:37','2026-10-20 01:47:37'),(78,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGOUT','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:55:49','2026-10-20 01:55:49','2026-10-20 01:55:49'),(79,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGIN','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:56:01','2026-10-20 01:56:01','2026-10-20 01:56:01'),(80,NULL,5,'Siti Nurhaliza, S.E.','OPERATOR','LOGOUT','Autentikasi','Siti Nurhaliza, S.E.',NULL,NULL,NULL,'127.0.0.1','2026-10-20 01:56:44','2026-10-20 01:56:44','2026-10-20 01:56:44'),(81,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-20 01:56:49','2026-10-20 01:56:49','2026-10-20 01:56:49'),(82,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-10-29 01:12:58','2026-10-29 01:12:58','2026-10-29 01:12:58'),(83,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-02 01:34:32','2026-11-02 01:34:32','2026-11-02 01:34:32'),(84,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-02 01:42:57','2026-11-02 01:42:57','2026-11-02 01:42:57'),(85,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-02 02:00:28','2026-11-02 02:00:28','2026-11-02 02:00:28'),(86,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-02 02:00:34','2026-11-02 02:00:34','2026-11-02 02:00:34'),(87,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-02 02:05:34','2026-11-02 02:05:34','2026-11-02 02:05:34'),(88,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-02 02:08:02','2026-11-02 02:08:02','2026-11-02 02:08:02'),(89,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-02 02:11:14','2026-11-02 02:11:14','2026-11-02 02:11:14'),(90,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2027',NULL,NULL,'Mengaktifkan tahun anggaran 2027 sebagai tahun aktif sistem.','127.0.0.1','2026-11-02 02:17:24','2026-11-02 02:17:24','2026-11-02 02:17:24'),(91,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2026',NULL,NULL,'Mengaktifkan tahun anggaran 2026 sebagai tahun aktif sistem.','127.0.0.1','2026-11-02 02:17:30','2026-11-02 02:17:30','2026-11-02 02:17:30'),(92,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-17 10:09:35','2026-11-17 10:09:35','2026-11-17 10:09:35'),(93,NULL,4,'Rian Pratama, S.Kom., M.Eng.','SUPERADMIN','LOGIN','Autentikasi','Rian Pratama, S.Kom., M.Eng.',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-17 10:13:53','2026-11-17 10:13:53','2026-11-17 10:13:53'),(94,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-17 11:07:00','2026-11-17 11:07:00','2026-11-17 11:07:00'),(95,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-17 11:37:33','2026-11-17 11:37:33','2026-11-17 11:37:33'),(96,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-17 11:40:14','2026-11-17 11:40:14','2026-11-17 11:40:14'),(97,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-17 11:40:18','2026-11-17 11:40:18','2026-11-17 11:40:18'),(98,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-17 12:35:44','2026-11-17 12:35:44','2026-11-17 12:35:44'),(99,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-17 12:35:49','2026-11-17 12:35:49','2026-11-17 12:35:49'),(100,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-17 15:20:06','2026-11-17 15:20:06','2026-11-17 15:20:06'),(101,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-17 17:37:53','2026-11-17 17:37:53','2026-11-17 17:37:53'),(102,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:21:16','2026-11-18 01:21:16','2026-11-18 01:21:16'),(103,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:28:36','2026-11-18 01:28:36','2026-11-18 01:28:36'),(104,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:31:29','2026-11-18 01:31:29','2026-11-18 01:31:29'),(105,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:31:33','2026-11-18 01:31:33','2026-11-18 01:31:33'),(106,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:32:05','2026-11-18 01:32:05','2026-11-18 01:32:05'),(107,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:32:31','2026-11-18 01:32:31','2026-11-18 01:32:31'),(108,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGIN','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:32:42','2026-11-18 01:32:42','2026-11-18 01:32:42'),(109,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGOUT','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:36:25','2026-11-18 01:36:25','2026-11-18 01:36:25'),(110,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:36:41','2026-11-18 01:36:41','2026-11-18 01:36:41'),(111,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:37:42','2026-11-18 01:37:42','2026-11-18 01:37:42'),(112,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGIN','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:39:07','2026-11-18 01:39:07','2026-11-18 01:39:07'),(113,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGOUT','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:45:48','2026-11-18 01:45:48','2026-11-18 01:45:48'),(114,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:46:57','2026-11-18 01:46:57','2026-11-18 01:46:57'),(115,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:57:22','2026-11-18 01:57:22','2026-11-18 01:57:22'),(116,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:57:43','2026-11-18 01:57:43','2026-11-18 01:57:43'),(117,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-18 01:58:15','2026-11-18 01:58:15','2026-11-18 01:58:15'),(118,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGIN','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 01:58:26','2026-11-18 01:58:26','2026-11-18 01:58:26'),(119,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGOUT','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,NULL,'127.0.0.1','2026-11-18 02:02:22','2026-11-18 02:02:22','2026-11-18 02:02:22'),(120,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 02:02:40','2026-11-18 02:02:40','2026-11-18 02:02:40'),(121,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi Fisik','7',NULL,NULL,'Memperbarui realisasi fisik nyata PPTK untuk Argentina','127.0.0.1','2026-11-18 02:23:16','2026-11-18 02:23:16','2026-11-18 02:23:16'),(122,NULL,1,'Super Administrator','SUPERADMIN','EXPORT','Database','Backup JSON',NULL,NULL,'Mengunduh cadangan basis data lengkap (backup_sipa_20261118_093625.json)','127.0.0.1','2026-11-18 02:36:25','2026-11-18 02:36:25','2026-11-18 02:36:25'),(123,NULL,1,'Super Administrator','SUPERADMIN','EXPORT','Database','Backup JSON',NULL,NULL,'Mengunduh cadangan basis data lengkap (backup_sipa_20261118_093627.json)','127.0.0.1','2026-11-18 02:36:27','2026-11-18 02:36:27','2026-11-18 02:36:27'),(124,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-18 06:25:42','2026-11-18 06:25:42','2026-11-18 06:25:42'),(125,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-19 03:31:08','2026-11-19 03:31:08','2026-11-19 03:31:08'),(126,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-19 03:41:37','2026-11-19 03:41:37','2026-11-19 03:41:37'),(127,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-19 03:45:12','2026-11-19 03:45:12','2026-11-19 03:45:12'),(128,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-19 03:45:16','2026-11-19 03:45:16','2026-11-19 03:45:16'),(129,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGIN','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-19 03:45:20','2026-11-19 03:45:20','2026-11-19 03:45:20'),(130,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGOUT','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,NULL,'127.0.0.1','2026-11-19 03:45:31','2026-11-19 03:45:31','2026-11-19 03:45:31'),(131,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-19 03:46:03','2026-11-19 03:46:03','2026-11-19 03:46:03'),(132,NULL,1,'Super Administrator','SUPERADMIN','TAMBAH','Rekening Belanja','belaja',NULL,NULL,'Menambahkan Rekening Belanja awjdadna - belaja','127.0.0.1','2026-11-19 03:47:31','2026-11-19 03:47:31','2026-11-19 03:47:31'),(133,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Rekening Belanja','belaja',NULL,NULL,'Menghapus Rekening Belanja awjdadna - belaja (Pagu: Rp 43.300.000)','127.0.0.1','2026-11-19 03:47:50','2026-11-19 03:47:50','2026-11-19 03:47:50'),(134,NULL,1,'Super Administrator','SUPERADMIN','UNDUH','Dokumen DPA','DPA 2.16.03.1.01.0004 — Pengelolaan Nama Domain dan Sub Domain',NULL,NULL,'Mengunduh berkas DPA: 2.16.03.1.01.0004 Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah.pdf','127.0.0.1','2026-11-19 08:08:55','2026-11-19 08:08:55','2026-11-19 08:08:55'),(135,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 1 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 1 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 14, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-19 08:25:57','2026-11-19 08:25:57','2026-11-19 08:25:57'),(136,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','SPJ/APTIKA/001/2026',NULL,NULL,'Menghapus SPJ SPJ/APTIKA/001/2026','127.0.0.1','2026-11-19 08:26:42','2026-11-19 08:26:42','2026-11-19 08:26:42'),(137,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 1 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 1 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 14, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-19 08:30:13','2026-11-19 08:30:13','2026-11-19 08:30:13'),(138,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-23 01:18:13','2026-11-23 01:18:13','2026-11-23 01:18:13'),(139,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-23 01:18:18','2026-11-23 01:18:18','2026-11-23 01:18:18'),(140,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-23 01:18:23','2026-11-23 01:18:23','2026-11-23 01:18:23'),(141,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','SPJ/APTIKA/001/2026',NULL,NULL,'Menghapus SPJ SPJ/APTIKA/001/2026','127.0.0.1','2026-11-23 01:37:35','2026-11-23 01:37:35','2026-11-23 01:37:35'),(142,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 1 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 1 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 14, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-23 01:38:35','2026-11-23 01:38:35','2026-11-23 01:38:35'),(143,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 1 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 1 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 14, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-23 01:39:40','2026-11-23 01:39:40','2026-11-23 01:39:40'),(144,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','SPJ/APTIKA/001/2026',NULL,NULL,'Menghapus SPJ SPJ/APTIKA/001/2026','127.0.0.1','2026-11-23 01:42:08','2026-11-23 01:42:08','2026-11-23 01:42:08'),(146,NULL,1,'Super Administrator','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2027',NULL,NULL,'Mengaktifkan tahun anggaran 2027 sebagai tahun aktif sistem.','127.0.0.1','2026-11-23 02:53:22','2026-11-23 02:53:22','2026-11-23 02:53:22'),(147,NULL,1,'Super Administrator','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2026',NULL,NULL,'Tahun Anggaran 2026 dikunci','127.0.0.1','2026-11-23 02:53:29','2026-11-23 02:53:29','2026-11-23 02:53:29'),(148,NULL,1,'Super Administrator','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2026',NULL,NULL,'Tahun Anggaran 2026 dibuka kuncinya','127.0.0.1','2026-11-23 02:53:33','2026-11-23 02:53:33','2026-11-23 02:53:33'),(149,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Program','Program Keamanan Informasi Terintegrasi dan Sovereign Cloud',NULL,NULL,'Menghapus Program 2.16.03 - Program Keamanan Informasi Terintegrasi dan Sovereign Cloud (Pagu: Rp 4.000.000.000)','127.0.0.1','2026-11-23 02:55:15','2026-11-23 02:55:15','2026-11-23 02:55:15'),(150,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Target Bulanan','Target Serapan TA 2027',NULL,NULL,'Menyesuaikan target penyerapan bulanan (Total kumulatif: 100.00%)','127.0.0.1','2026-11-23 02:59:33','2026-11-23 02:59:33','2026-11-23 02:59:33'),(151,NULL,1,'Super Administrator','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2026',NULL,NULL,'Mengaktifkan tahun anggaran 2026 sebagai tahun aktif sistem.','127.0.0.1','2026-11-23 03:03:20','2026-11-23 03:03:20','2026-11-23 03:03:20'),(152,NULL,1,'Super Administrator','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2027',NULL,NULL,'Mengaktifkan tahun anggaran 2027 sebagai tahun aktif sistem.','127.0.0.1','2026-11-23 03:03:28','2026-11-23 03:03:28','2026-11-23 03:03:28'),(153,NULL,1,'Super Administrator','SUPERADMIN','UBAH_STATUS','Tahun Anggaran','2026',NULL,NULL,'Mengaktifkan tahun anggaran 2026 sebagai tahun aktif sistem.','127.0.0.1','2026-11-23 03:05:00','2026-11-23 03:05:00','2026-11-23 03:05:00'),(154,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Target Bulanan','Target Serapan TA 2026',NULL,NULL,'Menyesuaikan target penyerapan bulanan (Total kumulatif: 100.00%)','127.0.0.1','2026-11-23 03:11:07','2026-11-23 03:11:07','2026-11-23 03:11:07'),(155,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-23 04:13:53','2026-11-23 04:13:53','2026-11-23 04:13:53'),(156,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-23 04:14:15','2026-11-23 04:14:15','2026-11-23 04:14:15'),(157,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-23 04:15:24','2026-11-23 04:15:24','2026-11-23 04:15:24'),(158,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGIN','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-23 04:15:27','2026-11-23 04:15:27','2026-11-23 04:15:27'),(159,NULL,3,'CHRISTIANUS LUMANO, SE, M.Si','VIEWER','LOGOUT','Autentikasi','CHRISTIANUS LUMANO, SE, M.Si',NULL,NULL,NULL,'127.0.0.1','2026-11-23 04:15:56','2026-11-23 04:15:56','2026-11-23 04:15:56'),(160,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-23 04:19:19','2026-11-23 04:19:19','2026-11-23 04:19:19'),(161,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-25 01:42:44','2026-11-25 01:42:44','2026-11-25 01:42:44'),(162,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-25 01:54:09','2026-11-25 01:54:09','2026-11-25 01:54:09'),(163,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGIN','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-25 01:54:16','2026-11-25 01:54:16','2026-11-25 01:54:16'),(164,NULL,2,'Staff Pengelola Anggaran Aptika','OPERATOR','LOGOUT','Autentikasi','Staff Pengelola Anggaran Aptika',NULL,NULL,NULL,'127.0.0.1','2026-11-25 02:01:46','2026-11-25 02:01:46','2026-11-25 02:01:46'),(165,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-25 02:01:49','2026-11-25 02:01:49','2026-11-25 02:01:49'),(166,NULL,1,'Super Administrator','SUPERADMIN','TAMBAH','Realisasi SPJ','SPJ/027/APTIKA/XI/2026',NULL,NULL,'Mencatat SPJ SPJ/027/APTIKA/XI/2026 sebesar Rp 1.250.000','127.0.0.1','2026-11-25 02:08:32','2026-11-25 02:08:32','2026-11-25 02:08:32'),(167,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:19:41','2026-11-25 02:19:41','2026-11-25 02:19:41'),(168,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:20:26','2026-11-25 02:20:26','2026-11-25 02:20:26'),(169,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:22:49','2026-11-25 02:22:49','2026-11-25 02:22:49'),(170,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/INET/002/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/INET/002/2026','127.0.0.1','2026-11-25 02:23:07','2026-11-25 02:23:07','2026-11-25 02:23:07'),(171,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/027/APTIKA/XI/2026',NULL,NULL,'Memperbarui SPJ SPJ/027/APTIKA/XI/2026','127.0.0.1','2026-11-25 02:26:37','2026-11-25 02:26:37','2026-11-25 02:26:37'),(172,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:27:13','2026-11-25 02:27:13','2026-11-25 02:27:13'),(173,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 1 SPJ (Berkas: Screenshot (3).png)',NULL,NULL,'Menyimpan 1 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: Screenshot (3).png)','127.0.0.1','2026-11-25 02:39:22','2026-11-25 02:39:22','2026-11-25 02:39:22'),(174,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:43:27','2026-11-25 02:43:27','2026-11-25 02:43:27'),(175,NULL,1,'Super Administrator','SUPERADMIN','LOGOUT','Autentikasi','Super Administrator',NULL,NULL,NULL,'127.0.0.1','2026-11-25 02:44:22','2026-11-25 02:44:22','2026-11-25 02:44:22'),(176,NULL,1,'Super Administrator','SUPERADMIN','LOGIN','Autentikasi','Super Administrator',NULL,NULL,'Login berhasil dari IP: 127.0.0.1','127.0.0.1','2026-11-25 02:45:07','2026-11-25 02:45:07','2026-11-25 02:45:07'),(177,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Target Bulanan','Target Serapan TA 2026',NULL,NULL,'Menyesuaikan target penyerapan bulanan (Total kumulatif: 100.00%)','127.0.0.1','2026-11-25 02:49:14','2026-11-25 02:49:14','2026-11-25 02:49:14'),(178,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Target Bulanan','Target Serapan TA 2026',NULL,NULL,'Menyesuaikan target penyerapan bulanan (Total kumulatif: 100.00%)','127.0.0.1','2026-11-25 02:49:21','2026-11-25 02:49:21','2026-11-25 02:49:21'),(179,NULL,1,'Super Administrator','SUPERADMIN','UNGGAH','Dokumen DPA','DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE',NULL,NULL,'Mengunggah Dokumen DPA MURNI: DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE','127.0.0.1','2026-11-25 02:53:36','2026-11-25 02:53:36','2026-11-25 02:53:36'),(180,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Dokumen DPA','DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE',NULL,NULL,'Menghapus arsip DPA DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE','127.0.0.1','2026-11-25 02:54:06','2026-11-25 02:54:06','2026-11-25 02:54:06'),(181,NULL,1,'Super Administrator','SUPERADMIN','UNGGAH','Dokumen DPA','DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE',NULL,NULL,'Mengunggah Dokumen DPA MURNI: DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE','127.0.0.1','2026-11-25 02:54:23','2026-11-25 02:54:23','2026-11-25 02:54:23'),(182,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Dokumen DPA','DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE',NULL,NULL,'Menghapus arsip DPA DPA 2.16.03.1.02.0034 - Koordinasi Penyusunan Kebijakan Tata Kelola SPBE','127.0.0.1','2026-11-25 02:54:30','2026-11-25 02:54:30','2026-11-25 02:54:30'),(183,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:56:54','2026-11-25 02:56:54','2026-11-25 02:56:54'),(184,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Realisasi SPJ','SPJ/APTIKA/DATACENTER/005/2026',NULL,NULL,'Memperbarui SPJ SPJ/APTIKA/DATACENTER/005/2026','127.0.0.1','2026-11-25 02:57:13','2026-11-25 02:57:13','2026-11-25 02:57:13'),(185,NULL,1,'Super Administrator','SUPERADMIN','HAPUS_BERKAS_EXCEL','Realisasi Keuangan','Hapus Berkas Excel Studio: laporan_karir_alumni_admin.xlsx',NULL,NULL,'Menghapus berkas laporan_karir_alumni_admin.xlsx dari daftar riwayat Excel Studio','127.0.0.1','2026-11-25 03:00:01','2026-11-25 03:00:01','2026-11-25 03:00:01'),(186,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 42 SPJ (Berkas: Screenshot (3).png)',NULL,NULL,'Menyimpan 42 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: Screenshot (3).png)','127.0.0.1','2026-11-25 03:01:06','2026-11-25 03:01:06','2026-11-25 03:01:06'),(187,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020201500002-B11',NULL,NULL,'Menghapus SPJ DPA-51020201500002-B11','127.0.0.1','2026-11-25 03:02:45','2026-11-25 03:02:45','2026-11-25 03:02:45'),(188,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R38',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R38','127.0.0.1','2026-11-25 03:03:00','2026-11-25 03:03:00','2026-11-25 03:03:00'),(189,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020400100001-R35',NULL,NULL,'Menghapus SPJ DPA-51020400100001-R35','127.0.0.1','2026-11-25 03:03:11','2026-11-25 03:03:11','2026-11-25 03:03:11'),(190,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020201500002-B02',NULL,NULL,'Menghapus SPJ DPA-51020201500002-B02','127.0.0.1','2026-11-25 03:03:24','2026-11-25 03:03:24','2026-11-25 03:03:24'),(191,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R13',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R13','127.0.0.1','2026-11-25 03:03:30','2026-11-25 03:03:30','2026-11-25 03:03:30'),(192,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R12',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R12','127.0.0.1','2026-11-25 03:03:36','2026-11-25 03:03:36','2026-11-25 03:03:36'),(193,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R8',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R8','127.0.0.1','2026-11-25 03:03:43','2026-11-25 03:03:43','2026-11-25 03:03:43'),(194,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R7',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R7','127.0.0.1','2026-11-25 03:03:48','2026-11-25 03:03:48','2026-11-25 03:03:48'),(195,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R6',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R6','127.0.0.1','2026-11-25 03:04:06','2026-11-25 03:04:06','2026-11-25 03:04:06'),(196,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R5',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R5','127.0.0.1','2026-11-25 03:04:11','2026-11-25 03:04:11','2026-11-25 03:04:11'),(197,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R4',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R4','127.0.0.1','2026-11-25 03:04:17','2026-11-25 03:04:17','2026-11-25 03:04:17'),(198,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-52060100100005-B04',NULL,NULL,'Menghapus SPJ DPA-52060100100005-B04','127.0.0.1','2026-11-25 03:04:23','2026-11-25 03:04:23','2026-11-25 03:04:23'),(199,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200900014-B03',NULL,NULL,'Menghapus SPJ DPA-51020200900014-B03','127.0.0.1','2026-11-25 03:07:33','2026-11-25 03:07:33','2026-11-25 03:07:33'),(200,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200100063-B02',NULL,NULL,'Menghapus SPJ DPA-51020200100063-B02','127.0.0.1','2026-11-25 03:07:40','2026-11-25 03:07:40','2026-11-25 03:07:40'),(201,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R32',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R32','127.0.0.1','2026-11-25 03:08:19','2026-11-25 03:08:19','2026-11-25 03:08:19'),(202,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R31',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R31','127.0.0.1','2026-11-25 03:08:24','2026-11-25 03:08:24','2026-11-25 03:08:24'),(203,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R30',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R30','127.0.0.1','2026-11-25 03:08:33','2026-11-25 03:08:33','2026-11-25 03:08:33'),(204,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R29',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R29','127.0.0.1','2026-11-25 03:08:40','2026-11-25 03:08:40','2026-11-25 03:08:40'),(205,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R28',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R28','127.0.0.1','2026-11-25 03:08:45','2026-11-25 03:08:45','2026-11-25 03:08:45'),(206,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020201500002-R26',NULL,NULL,'Menghapus SPJ DPA-51020201500002-R26','127.0.0.1','2026-11-25 03:08:50','2026-11-25 03:08:50','2026-11-25 03:08:50'),(207,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R25',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R25','127.0.0.1','2026-11-25 03:09:04','2026-11-25 03:09:04','2026-11-25 03:09:04'),(208,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R23',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R23','127.0.0.1','2026-11-25 03:09:05','2026-11-25 03:09:05','2026-11-25 03:09:05'),(209,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R21',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R21','127.0.0.1','2026-11-25 03:09:05','2026-11-25 03:09:05','2026-11-25 03:09:05'),(210,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020400100001-R19',NULL,NULL,'Menghapus SPJ DPA-51020400100001-R19','127.0.0.1','2026-11-25 03:09:11','2026-11-25 03:09:11','2026-11-25 03:09:11'),(211,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R22',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R22','127.0.0.1','2026-11-25 03:09:13','2026-11-25 03:09:13','2026-11-25 03:09:13'),(212,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R24',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R24','127.0.0.1','2026-11-25 03:09:15','2026-11-25 03:09:15','2026-11-25 03:09:15'),(213,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R15',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R15','127.0.0.1','2026-11-25 03:09:20','2026-11-25 03:09:20','2026-11-25 03:09:20'),(214,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200900014-R18',NULL,NULL,'Menghapus SPJ DPA-51020200900014-R18','127.0.0.1','2026-11-25 03:09:22','2026-11-25 03:09:22','2026-11-25 03:09:22'),(215,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R14',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R14','127.0.0.1','2026-11-25 03:09:24','2026-11-25 03:09:24','2026-11-25 03:09:24'),(216,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-B11',NULL,NULL,'Menghapus SPJ DPA-51020100100052-B11','127.0.0.1','2026-11-25 03:09:34','2026-11-25 03:09:34','2026-11-25 03:09:34'),(217,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-52021000200004-R51',NULL,NULL,'Menghapus SPJ DPA-52021000200004-R51','127.0.0.1','2026-11-25 03:09:40','2026-11-25 03:09:40','2026-11-25 03:09:40'),(218,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100031-R48',NULL,NULL,'Menghapus SPJ DPA-51020100100031-R48','127.0.0.1','2026-11-25 03:09:51','2026-11-25 03:09:51','2026-11-25 03:09:51'),(219,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R47',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R47','127.0.0.1','2026-11-25 03:09:59','2026-11-25 03:09:59','2026-11-25 03:09:59'),(220,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R46',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R46','127.0.0.1','2026-11-25 03:10:06','2026-11-25 03:10:06','2026-11-25 03:10:06'),(221,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-52020300200005-R50',NULL,NULL,'Menghapus SPJ DPA-52020300200005-R50','127.0.0.1','2026-11-25 03:10:19','2026-11-25 03:10:19','2026-11-25 03:10:19'),(222,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R44',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R44','127.0.0.1','2026-11-25 03:10:24','2026-11-25 03:10:24','2026-11-25 03:10:24'),(223,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R45',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R45','127.0.0.1','2026-11-25 03:10:30','2026-11-25 03:10:30','2026-11-25 03:10:30'),(224,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R41',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R41','127.0.0.1','2026-11-25 03:10:36','2026-11-25 03:10:36','2026-11-25 03:10:36'),(225,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R39',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R39','127.0.0.1','2026-11-25 03:10:41','2026-11-25 03:10:41','2026-11-25 03:10:41'),(226,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R37',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R37','127.0.0.1','2026-11-25 03:10:46','2026-11-25 03:10:46','2026-11-25 03:10:46'),(227,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200100003-R33',NULL,NULL,'Menghapus SPJ DPA-51020200100003-R33','127.0.0.1','2026-11-25 03:10:52','2026-11-25 03:10:52','2026-11-25 03:10:52'),(228,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R40',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R40','127.0.0.1','2026-11-25 03:10:57','2026-11-25 03:10:57','2026-11-25 03:10:57'),(229,NULL,1,'Super Administrator','SUPERADMIN','HAPUS_BERKAS_EXCEL','Realisasi Keuangan','Hapus Berkas Excel Studio: Screenshot (3).png',NULL,NULL,'Menghapus berkas Screenshot (3).png dari daftar riwayat Excel Studio','127.0.0.1','2026-11-25 03:11:33','2026-11-25 03:11:33','2026-11-25 03:11:33'),(230,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 42 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 42 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-25 03:12:39','2026-11-25 03:12:39','2026-11-25 03:12:39'),(231,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 42 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 42 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-25 03:12:40','2026-11-25 03:12:40','2026-11-25 03:12:40'),(232,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 42 SPJ (Berkas: laporan_karir_alumni_admin.xlsx)',NULL,NULL,'Menyimpan 42 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: laporan_karir_alumni_admin.xlsx)','127.0.0.1','2026-11-25 03:12:40','2026-11-25 03:12:40','2026-11-25 03:12:40'),(233,NULL,1,'Super Administrator','SUPERADMIN','HAPUS_BERKAS_EXCEL','Realisasi Keuangan','Hapus Berkas Excel Studio: laporan_karir_alumni_admin.xlsx',NULL,NULL,'Menghapus berkas laporan_karir_alumni_admin.xlsx dari daftar riwayat Excel Studio','127.0.0.1','2026-11-25 03:13:07','2026-11-25 03:13:07','2026-11-25 03:13:07'),(234,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020400100001-R35',NULL,NULL,'Menghapus SPJ DPA-51020400100001-R35','127.0.0.1','2026-11-25 03:13:31','2026-11-25 03:13:31','2026-11-25 03:13:31'),(235,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R37',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R37','127.0.0.1','2026-11-25 03:13:33','2026-11-25 03:13:33','2026-11-25 03:13:33'),(236,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R38',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R38','127.0.0.1','2026-11-25 03:13:35','2026-11-25 03:13:35','2026-11-25 03:13:35'),(237,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R39',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R39','127.0.0.1','2026-11-25 03:13:36','2026-11-25 03:13:36','2026-11-25 03:13:36'),(238,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R40',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R40','127.0.0.1','2026-11-25 03:13:38','2026-11-25 03:13:38','2026-11-25 03:13:38'),(239,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R41',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R41','127.0.0.1','2026-11-25 03:13:40','2026-11-25 03:13:40','2026-11-25 03:13:40'),(240,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R44',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R44','127.0.0.1','2026-11-25 03:13:42','2026-11-25 03:13:42','2026-11-25 03:13:42'),(241,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020201500002-B11',NULL,NULL,'Menghapus SPJ DPA-51020201500002-B11','127.0.0.1','2026-11-25 03:13:48','2026-11-25 03:13:48','2026-11-25 03:13:48'),(242,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-B11',NULL,NULL,'Menghapus SPJ DPA-51020100100052-B11','127.0.0.1','2026-11-25 03:13:49','2026-11-25 03:13:49','2026-11-25 03:13:49'),(243,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-52021000200004-R51',NULL,NULL,'Menghapus SPJ DPA-52021000200004-R51','127.0.0.1','2026-11-25 03:13:54','2026-11-25 03:13:54','2026-11-25 03:13:54'),(244,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-52020300200005-R50',NULL,NULL,'Menghapus SPJ DPA-52020300200005-R50','127.0.0.1','2026-11-25 03:13:55','2026-11-25 03:13:55','2026-11-25 03:13:55'),(245,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100031-R48',NULL,NULL,'Menghapus SPJ DPA-51020100100031-R48','127.0.0.1','2026-11-25 03:14:00','2026-11-25 03:14:00','2026-11-25 03:14:00'),(246,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R47',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R47','127.0.0.1','2026-11-25 03:14:01','2026-11-25 03:14:01','2026-11-25 03:14:01'),(247,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R46',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R46','127.0.0.1','2026-11-25 03:14:03','2026-11-25 03:14:03','2026-11-25 03:14:03'),(248,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R45',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R45','127.0.0.1','2026-11-25 03:14:05','2026-11-25 03:14:05','2026-11-25 03:14:05'),(249,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200100003-R33',NULL,NULL,'Menghapus SPJ DPA-51020200100003-R33','127.0.0.1','2026-11-25 03:14:09','2026-11-25 03:14:09','2026-11-25 03:14:09'),(250,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R32',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R32','127.0.0.1','2026-11-25 03:14:11','2026-11-25 03:14:11','2026-11-25 03:14:11'),(251,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R31',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R31','127.0.0.1','2026-11-25 03:14:12','2026-11-25 03:14:12','2026-11-25 03:14:12'),(252,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R30',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R30','127.0.0.1','2026-11-25 03:14:17','2026-11-25 03:14:17','2026-11-25 03:14:17'),(253,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R29',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R29','127.0.0.1','2026-11-25 03:14:18','2026-11-25 03:14:18','2026-11-25 03:14:18'),(254,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R28',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R28','127.0.0.1','2026-11-25 03:14:21','2026-11-25 03:14:21','2026-11-25 03:14:21'),(255,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020201500002-R26',NULL,NULL,'Menghapus SPJ DPA-51020201500002-R26','127.0.0.1','2026-11-25 03:14:23','2026-11-25 03:14:23','2026-11-25 03:14:23'),(256,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R12',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R12','127.0.0.1','2026-11-25 03:14:44','2026-11-25 03:14:44','2026-11-25 03:14:44'),(257,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R13',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R13','127.0.0.1','2026-11-25 03:14:44','2026-11-25 03:14:44','2026-11-25 03:14:44'),(258,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R14',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R14','127.0.0.1','2026-11-25 03:14:46','2026-11-25 03:14:46','2026-11-25 03:14:46'),(259,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R15',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R15','127.0.0.1','2026-11-25 03:14:47','2026-11-25 03:14:47','2026-11-25 03:14:47'),(260,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200900014-R18',NULL,NULL,'Menghapus SPJ DPA-51020200900014-R18','127.0.0.1','2026-11-25 03:14:49','2026-11-25 03:14:49','2026-11-25 03:14:49'),(261,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020400100001-R19',NULL,NULL,'Menghapus SPJ DPA-51020400100001-R19','127.0.0.1','2026-11-25 03:14:54','2026-11-25 03:14:54','2026-11-25 03:14:54'),(262,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R22',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R22','127.0.0.1','2026-11-25 03:14:57','2026-11-25 03:14:57','2026-11-25 03:14:57'),(263,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R21',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R21','127.0.0.1','2026-11-25 03:14:58','2026-11-25 03:14:58','2026-11-25 03:14:58'),(264,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R7',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R7','127.0.0.1','2026-11-25 03:15:00','2026-11-25 03:15:00','2026-11-25 03:15:00'),(265,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R6',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R6','127.0.0.1','2026-11-25 03:15:01','2026-11-25 03:15:01','2026-11-25 03:15:01'),(266,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020201500002-B02',NULL,NULL,'Menghapus SPJ DPA-51020201500002-B02','127.0.0.1','2026-11-25 03:15:15','2026-11-25 03:15:15','2026-11-25 03:15:15'),(267,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200100063-B02',NULL,NULL,'Menghapus SPJ DPA-51020200100063-B02','127.0.0.1','2026-11-25 03:15:16','2026-11-25 03:15:16','2026-11-25 03:15:16'),(268,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020200900014-B03',NULL,NULL,'Menghapus SPJ DPA-51020200900014-B03','127.0.0.1','2026-11-25 03:15:17','2026-11-25 03:15:17','2026-11-25 03:15:17'),(269,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R25',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R25','127.0.0.1','2026-11-25 03:15:42','2026-11-25 03:15:42','2026-11-25 03:15:42'),(270,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100029-R24',NULL,NULL,'Menghapus SPJ DPA-51020100100029-R24','127.0.0.1','2026-11-25 03:15:45','2026-11-25 03:15:45','2026-11-25 03:15:45'),(271,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100026-R23',NULL,NULL,'Menghapus SPJ DPA-51020100100026-R23','127.0.0.1','2026-11-25 03:15:45','2026-11-25 03:15:45','2026-11-25 03:15:45'),(272,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100025-R5',NULL,NULL,'Menghapus SPJ DPA-51020100100025-R5','127.0.0.1','2026-11-25 03:15:54','2026-11-25 03:15:54','2026-11-25 03:15:54'),(273,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100052-R8',NULL,NULL,'Menghapus SPJ DPA-51020100100052-R8','127.0.0.1','2026-11-25 03:15:56','2026-11-25 03:15:56','2026-11-25 03:15:56'),(274,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-51020100100024-R4',NULL,NULL,'Menghapus SPJ DPA-51020100100024-R4','127.0.0.1','2026-11-25 03:15:58','2026-11-25 03:15:58','2026-11-25 03:15:58'),(275,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Realisasi SPJ','DPA-52060100100005-B04',NULL,NULL,'Menghapus SPJ DPA-52060100100005-B04','127.0.0.1','2026-11-25 03:16:18','2026-11-25 03:16:18','2026-11-25 03:16:18'),(276,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 5 SPJ (Berkas: Data_Contoh_SPJ_5_Baris (1).xlsx)',NULL,NULL,'Menyimpan 5 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: Data_Contoh_SPJ_5_Baris (1).xlsx)','127.0.0.1','2026-11-25 03:23:26','2026-11-25 03:23:26','2026-11-25 03:23:26'),(277,NULL,1,'Super Administrator','SUPERADMIN','SIMPAN_MASSAL','Realisasi Keuangan','Simpan Massal 5 SPJ (Berkas: Data_Contoh_SPJ_5_Baris (1).xlsx)',NULL,NULL,'Menyimpan 5 transaksi SPJ dari Spreadsheet Editor In-App (Dilewati: 0, Berkas: Data_Contoh_SPJ_5_Baris (1).xlsx)','127.0.0.1','2026-11-25 03:24:34','2026-11-25 03:24:34','2026-11-25 03:24:34'),(278,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Memperbarui profil SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:40:59','2026-11-25 03:40:59','2026-11-25 03:40:59'),(279,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Memperbarui profil SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:42:06','2026-11-25 03:42:06','2026-11-25 03:42:06'),(280,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Memperbarui profil SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:42:18','2026-11-25 03:42:18','2026-11-25 03:42:18'),(281,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Memperbarui profil SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:42:24','2026-11-25 03:42:24','2026-11-25 03:42:24'),(282,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Menghapus SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:43:11','2026-11-25 03:43:11','2026-11-25 03:43:11'),(283,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Memperbarui profil SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:43:39','2026-11-25 03:43:39','2026-11-25 03:43:39'),(284,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Dinas','DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT',NULL,NULL,'Memperbarui profil SKPD DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:44:19','2026-11-25 03:44:19','2026-11-25 03:44:19'),(285,NULL,1,'Super Administrator','SUPERADMIN','TAMBAH','Dinas','DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT',NULL,NULL,'Menambahkan data SKPD DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:48:52','2026-11-25 03:48:52','2026-11-25 03:48:52'),(286,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Dinas','DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT',NULL,NULL,'Menghapus SKPD DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:49:07','2026-11-25 03:49:07','2026-11-25 03:49:07'),(287,NULL,1,'Super Administrator','SUPERADMIN','TAMBAH','Dinas','DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT',NULL,NULL,'Menambahkan data SKPD DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:49:31','2026-11-25 03:49:31','2026-11-25 03:49:31'),(288,NULL,1,'Super Administrator','SUPERADMIN','HAPUS','Dinas','DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT',NULL,NULL,'Menghapus SKPD DINAS PENDIDIKAN DAN KEBUDAYAAN PROVINSI KALIMANTAN BARAT','127.0.0.1','2026-11-25 03:58:46','2026-11-25 03:58:46','2026-11-25 03:58:46'),(289,NULL,1,'Super Administrator','SUPERADMIN','UBAH','Target Bulanan','Target Serapan TA 2026',NULL,NULL,'Menyesuaikan target penyerapan bulanan (Total kumulatif: 100.00%)','127.0.0.1','2026-11-25 06:56:19','2026-11-25 06:56:19','2026-11-25 06:56:19');
/*!40000 ALTER TABLE `jejak_audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kegiatan`
--

DROP TABLE IF EXISTS `kegiatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kegiatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `program_id` bigint unsigned NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pagu` decimal(20,2) NOT NULL DEFAULT '0.00',
  `target` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Belum Dimulai','Dalam Proses','Selesai','Ditunda') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Dimulai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kegiatan_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `kegiatan_program_id_foreign` (`program_id`),
  CONSTRAINT `kegiatan_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `program` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kegiatan_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kegiatan`
--

LOCK TABLES `kegiatan` WRITE;
/*!40000 ALTER TABLE `kegiatan` DISABLE KEYS */;
INSERT INTO `kegiatan` VALUES (4,1,2,'2.16.03.1.01','Pengelolaan Nama Domain yang Telah ditetapkan oleh Pemerintah Pusat dan Sub Domain di Lingkup Pemerintah Daerah Provinsi',125300000.00,'1 Dokumen Pengelolaan Domain dan Sub Domain','Kegiatan Domain Pemerintah Daerah','Belum Dimulai','2026-09-16 19:27:41','2026-09-28 04:04:13'),(5,1,2,'2.16.03.1.02','Pengelolaan E-government di Lingkup Pemerintah Daerah Provinsi',7451894702.00,'Layanan E-Government, SPBE, Pusat Kendali, dan Akses Internet','Kegiatan E-Government dan Infrastruktur SPBE','Belum Dimulai','2026-09-16 19:27:41','2026-09-28 04:04:13');
/*!40000 ALTER TABLE `kegiatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_09_10_005826_create_years_table',1),(5,'2026_09_10_005827_create_departments_table',1),(6,'2026_09_10_005828_create_programs_table',1),(7,'2026_09_10_005829_create_activities_table',1),(8,'2026_09_10_005829_create_sub_activities_table',1),(9,'2026_09_10_005830_create_accounts_table',1),(10,'2026_09_10_005830_create_cash_budgets_table',1),(11,'2026_09_10_005831_create_monthly_targets_table',1),(12,'2026_09_10_005831_create_realization_transactions_table',1),(13,'2026_09_10_005832_create_performance_indicators_table',1),(14,'2026_09_10_005832_create_physical_realizations_table',1),(15,'2026_09_10_005833_create_audit_trails_table',1),(16,'2026_09_10_005833_create_dpa_documents_table',1),(17,'2026_09_21_172134_create_dokumen_excel_studio_table',2),(18,'2026_10_29_000001_add_jenis_to_realisasi_fisik_table',3),(19,'2026_10_07_140609_add_jenis_to_realisasi_fisik_table',4),(20,'2026_10_07_142304_change_default_jenis_on_realisasi_fisik_table',4),(21,'2026_10_07_142755_update_transaksi_realisasi_constraints',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('SUPERADMIN','OPERATOR','VIEWER') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VIEWER',
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_username_unique` (`username`),
  UNIQUE KEY `pengguna_email_unique` (`email`),
  UNIQUE KEY `pengguna_nip_unique` (`nip`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'superadmin','Super Administrator','superadmin@sipa.go.id','$2y$12$sLaddb0X24yhr79hw.pvOeEMySh2N5ky6pViKseQ27VCjgqa0BBZa','SUPERADMIN','19850101 201001 1 001','Pranata Komputer Ahli Muda / Admin Sistem','Bidang Aplikasi Informatika',1,'KaxO6jlUtuPlW70rtRiijvB0WnhU5ZVCHpoIcxNFNiQMsKeKtt5WaFHMZMKt','2026-09-16 19:27:39','2026-09-16 19:27:39'),(2,'operator_aptika','Staff Pengelola Anggaran Aptika','operator.aptika@sipa.go.id','$2y$12$pMzurMccwJXNtrWeKfXgFumorj9BSA/EQeZl84V3uHaeE9OEyGG3O','OPERATOR','19920315 201502 1 003','Pengadministrasi Keuangan Aptika','Bidang Aplikasi Informatika',1,NULL,'2026-09-16 19:27:40','2026-09-16 19:27:40'),(3,'kepala_dinas','CHRISTIANUS LUMANO, SE, M.Si','kadis@diskominfo.kalbarprov.go.id','$2y$12$rskEDxPsdMPMzx1W2NjiSuObA2vZwRyTVuOrk2kVR7l3JwQFqFeJy','VIEWER','197112021997031003','Kepala Dinas Komunikasi dan Informatika','Sekretariat / Pimpinan',1,NULL,'2026-09-16 19:27:40','2026-09-28 04:04:13'),(4,'admin_aptika','Rian Pratama, S.Kom., M.Eng.','admin@kalbarprov.go.id','$2y$04$pzH4aNyQBPZ.bUd0tGdT2ODXsvLkSDvvLUG.S/4mSmLbW8JvokqYi','SUPERADMIN','19880514 201101 1 003','Administrator Sistem Pengendalian Anggaran','Bidang Aplikasi Informatika',1,'fGYFa5OGCQGvzXe8PceqagPnUeXKx4Gr95KQHY0qqBUJf8LS626MQo0EO8ng','2026-09-16 19:27:40','2026-09-16 23:52:11'),(5,'operator_keuangan','Siti Nurhaliza, S.E.','siti@kalbarprov.go.id','$2y$04$0aV.lwL2GYaQ6Hf7wyFfoemh0IVQUJyGXSIw2iDCnmKQGn9806n5a','OPERATOR','19920321 201502 2 004','Pengelola Keuangan & PPTK Belanja','Bidang Aplikasi Informatika',1,'BaxY1E5IoKLntMc9fQLMN6sxXNlZNVPPOrfombYu0q2O4oBBEwwqIKbZa6Xu','2026-09-16 19:27:41','2026-09-16 23:52:11'),(6,'auditor_inspektorat','Budi Santoso, Ak., M.Si.','budi@kalbarprov.go.id','$2y$04$1TJ7nW2aCvyxOMRS29KXdu2K/5Rpdt9W0WOaTzUhuPaLdw7Gl.u9C','VIEWER','19810915 200604 1 008','Auditor Madya Inspektorat Prov. Kalbar','Inspektorat Daerah',1,NULL,'2026-09-16 19:27:41','2026-09-16 23:52:13');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program`
--

DROP TABLE IF EXISTS `program`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `program` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `dinas_id` bigint unsigned NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pagu` decimal(20,2) NOT NULL DEFAULT '0.00',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Aktif','Tidak Aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `program_dinas_id_foreign` (`dinas_id`),
  CONSTRAINT `program_dinas_id_foreign` FOREIGN KEY (`dinas_id`) REFERENCES `dinas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `program_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program`
--

LOCK TABLES `program` WRITE;
/*!40000 ALTER TABLE `program` DISABLE KEYS */;
INSERT INTO `program` VALUES (2,1,2,'2.16.03','PROGRAM PENGELOLAAN APLIKASI INFORMATIKA',7577194702.00,'Program Utama DPA Bidang Aptika TA 2026','Aktif','2026-09-16 19:27:41','2026-09-28 04:04:13');
/*!40000 ALTER TABLE `program` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `realisasi_fisik`
--

DROP TABLE IF EXISTS `realisasi_fisik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `realisasi_fisik` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `sub_kegiatan_id` bigint unsigned NOT NULL,
  `jenis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'RENCANA',
  `tahapan_pelaksanaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bobot_tahapan` decimal(8,2) NOT NULL DEFAULT '0.00',
  `januari` decimal(8,2) NOT NULL DEFAULT '0.00',
  `februari` decimal(8,2) NOT NULL DEFAULT '0.00',
  `maret` decimal(8,2) NOT NULL DEFAULT '0.00',
  `april` decimal(8,2) NOT NULL DEFAULT '0.00',
  `mei` decimal(8,2) NOT NULL DEFAULT '0.00',
  `juni` decimal(8,2) NOT NULL DEFAULT '0.00',
  `juli` decimal(8,2) NOT NULL DEFAULT '0.00',
  `agustus` decimal(8,2) NOT NULL DEFAULT '0.00',
  `september` decimal(8,2) NOT NULL DEFAULT '0.00',
  `oktober` decimal(8,2) NOT NULL DEFAULT '0.00',
  `november` decimal(8,2) NOT NULL DEFAULT '0.00',
  `desember` decimal(8,2) NOT NULL DEFAULT '0.00',
  `diperbarui_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `realisasi_fisik_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `realisasi_fisik_sub_kegiatan_id_foreign` (`sub_kegiatan_id`),
  KEY `realisasi_fisik_diperbarui_oleh_foreign` (`diperbarui_oleh`),
  CONSTRAINT `realisasi_fisik_diperbarui_oleh_foreign` FOREIGN KEY (`diperbarui_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `realisasi_fisik_sub_kegiatan_id_foreign` FOREIGN KEY (`sub_kegiatan_id`) REFERENCES `sub_kegiatan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `realisasi_fisik_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `realisasi_fisik`
--

LOCK TABLES `realisasi_fisik` WRITE;
/*!40000 ALTER TABLE `realisasi_fisik` DISABLE KEYS */;
INSERT INTO `realisasi_fisik` VALUES (1,1,16,'REALISASI','Tahapan Pelaksanaan Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah','TW I - IV',100.00,8.00,15.00,25.00,35.00,48.00,60.00,70.00,78.00,85.00,90.00,95.00,100.00,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(2,1,17,'REALISASI','Tahapan Pelaksanaan Penyediaan Akses Internet','TW I - IV',100.00,8.00,15.00,25.00,35.00,48.00,60.00,70.00,78.00,85.00,90.00,95.00,100.00,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(3,1,18,'REALISASI','Tahapan Pelaksanaan Koordinasi pembangunan dan/atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SPBE pemerintah daerah, serta pemanfaatan Aplikasi Umum SPBE','TW I - IV',100.00,8.00,15.00,25.00,35.00,48.00,60.00,70.00,78.00,85.00,90.00,95.00,100.00,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(4,1,19,'REALISASI','Tahapan Pelaksanaan Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyusunan rencana dan anggaran SPBE Pemerintah Daerah','TW I - IV',100.00,8.00,15.00,25.00,35.00,48.00,60.00,70.00,78.00,85.00,90.00,95.00,100.00,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(5,1,20,'REALISASI','Tahapan Pelaksanaan Koordinasi dan Fasilitasi Promosi Literasi SPBEdan/atau kolaborasi penyelenggaraan SPBE','TW I - IV',100.00,8.00,15.00,25.00,35.00,48.00,60.00,70.00,78.00,85.00,90.00,95.00,100.00,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(6,1,21,'REALISASI','Tahapan Pelaksanaan Penyelenggaraan pusat kendali Pemerintah Daerah','TW I - IV',100.00,8.00,15.00,25.00,35.00,48.00,60.00,70.00,78.00,85.00,90.00,95.00,100.00,NULL,'2026-09-28 04:04:13','2026-09-28 04:04:13');
/*!40000 ALTER TABLE `realisasi_fisik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rekening_belanja`
--

DROP TABLE IF EXISTS `rekening_belanja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rekening_belanja` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `sub_kegiatan_id` bigint unsigned NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pagu` decimal(20,2) NOT NULL DEFAULT '0.00',
  `jenis_belanja` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `januari` decimal(20,2) NOT NULL DEFAULT '0.00',
  `februari` decimal(20,2) NOT NULL DEFAULT '0.00',
  `maret` decimal(20,2) NOT NULL DEFAULT '0.00',
  `april` decimal(20,2) NOT NULL DEFAULT '0.00',
  `mei` decimal(20,2) NOT NULL DEFAULT '0.00',
  `juni` decimal(20,2) NOT NULL DEFAULT '0.00',
  `juli` decimal(20,2) NOT NULL DEFAULT '0.00',
  `agustus` decimal(20,2) NOT NULL DEFAULT '0.00',
  `september` decimal(20,2) NOT NULL DEFAULT '0.00',
  `oktober` decimal(20,2) NOT NULL DEFAULT '0.00',
  `november` decimal(20,2) NOT NULL DEFAULT '0.00',
  `desember` decimal(20,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rekening_belanja_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `rekening_belanja_sub_kegiatan_id_foreign` (`sub_kegiatan_id`),
  CONSTRAINT `rekening_belanja_sub_kegiatan_id_foreign` FOREIGN KEY (`sub_kegiatan_id`) REFERENCES `sub_kegiatan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rekening_belanja_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rekening_belanja`
--

LOCK TABLES `rekening_belanja` WRITE;
/*!40000 ALTER TABLE `rekening_belanja` DISABLE KEYS */;
INSERT INTO `rekening_belanja` VALUES (31,1,16,'5.1.02.01.001.00024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor',839000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(32,1,16,'5.1.02.01.001.00025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover',936000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(33,1,16,'5.1.02.01.001.00026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak',375000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(34,1,16,'5.1.02.01.001.00029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer',650000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(35,1,16,'5.1.02.01.001.00052','Belanja Makanan dan Minuman Rapat',3400000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(36,1,16,'5.1.02.02.015.00002','Belanja Sewa Aset Tidak Berwujud-Lisensi dan Franchise',119100000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(37,1,17,'5.1.02.01.001.00024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor',839000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(38,1,17,'5.1.02.01.001.00025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover',936000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(39,1,17,'5.1.02.01.001.00026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak',375000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(40,1,17,'5.1.02.01.001.00029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer',650000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(41,1,17,'5.1.02.01.001.00052','Belanja Makanan dan Minuman Rapat',4080000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(42,1,17,'5.1.02.02.001.00063','Belanja Kawat/Faksimili/Internet/TV Berlangganan',4823000000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(43,1,17,'5.1.02.02.009.00014','Belanja Jasa Konsultansi Berorientasi Layanan-Jasa Khusus',191075500.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(44,1,17,'5.1.02.04.001.00001','Belanja Perjalanan Dinas Biasa',138594000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(45,1,18,'5.1.02.01.001.00024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor',950000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(46,1,18,'5.1.02.01.001.00025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover',936000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(47,1,18,'5.1.02.01.001.00026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak',318000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(48,1,18,'5.1.02.01.001.00029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer',1170000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(49,1,18,'5.1.02.01.001.00052','Belanja Makanan dan Minuman Rapat',11900000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(50,1,18,'5.1.02.02.015.00002','Belanja Sewa Aset Tidak Berwujud-Lisensi dan Franchise',29258752.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(51,1,19,'5.1.02.01.001.00024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor',1046000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(52,1,19,'5.1.02.01.001.00025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover',1102000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(53,1,19,'5.1.02.01.001.00026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak',495000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(54,1,19,'5.1.02.01.001.00029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer',1560000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(55,1,19,'5.1.02.01.001.00052','Belanja Makanan dan Minuman Rapat',13600000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(56,1,19,'5.1.02.02.001.00003','Honorarium Narasumber atau Pembahas, Moderator, Pembawa Acara, dan Panitia',10350000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(57,1,19,'5.1.02.02.009.00014','Belanja Jasa Konsultansi Berorientasi Layanan-Jasa Khusus',170000000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(58,1,19,'5.1.02.04.001.00001','Belanja Perjalanan Dinas Biasa',26976000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(59,1,20,'5.1.02.01.001.00024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor',836500.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(60,1,20,'5.1.02.01.001.00025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover',1473000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(61,1,20,'5.1.02.01.001.00026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak',525000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(62,1,20,'5.1.02.01.001.00029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer',1690000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(63,1,20,'5.1.02.01.001.00052','Belanja Makanan dan Minuman Rapat',3400000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(64,1,20,'5.2.06.01.001.00005','Belanja Modal Aset Tidak Berwujud-Software (Pembangunan Aplikasi Govirtual)',500000000.00,'Belanja Modal',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(65,1,21,'5.1.02.01.001.00024','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Tulis Kantor',554000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(66,1,21,'5.1.02.01.001.00025','Belanja Alat/Bahan untuk Kegiatan Kantor- Kertas dan Cover',1019000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(67,1,21,'5.1.02.01.001.00026','Belanja Alat/Bahan untuk Kegiatan Kantor- Bahan Cetak',368700.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(68,1,21,'5.1.02.01.001.00029','Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Komputer',24605000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(69,1,21,'5.1.02.01.001.00031','Belanja Alat/Bahan untuk Kegiatan Kantor-Alat Listrik',3740000.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(70,1,21,'5.1.02.02.015.00002','Belanja Sewa Aset Tidak Berwujud-Lisensi dan Franchise',201302250.00,'Belanja Barang dan Jasa',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(71,1,21,'5.2.02.03.002.00005','Belanja Modal Perkakas Standard (Standard Tools)',6900000.00,'Belanja Modal',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(72,1,21,'5.2.02.10.002.00004','Belanja Modal Peralatan Jaringan (Storage, Server, Switch)',1276270000.00,'Belanja Modal',NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'2026-09-28 04:04:13','2026-09-28 04:04:13');
/*!40000 ALTER TABLE `rekening_belanja` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sesi`
--

DROP TABLE IF EXISTS `sesi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sesi` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sesi_user_id_index` (`user_id`),
  KEY `sesi_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sesi`
--

LOCK TABLES `sesi` WRITE;
/*!40000 ALTER TABLE `sesi` DISABLE KEYS */;
/*!40000 ALTER TABLE `sesi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_kegiatan`
--

DROP TABLE IF EXISTS `sub_kegiatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_kegiatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `kegiatan_id` bigint unsigned NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pagu` decimal(20,2) NOT NULL DEFAULT '0.00',
  `target` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Belum Dimulai','Dalam Proses','Selesai','Ditunda') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Dimulai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sub_kegiatan_tahun_anggaran_id_foreign` (`tahun_anggaran_id`),
  KEY `sub_kegiatan_kegiatan_id_foreign` (`kegiatan_id`),
  CONSTRAINT `sub_kegiatan_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sub_kegiatan_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_kegiatan`
--

LOCK TABLES `sub_kegiatan` WRITE;
/*!40000 ALTER TABLE `sub_kegiatan` DISABLE KEYS */;
INSERT INTO `sub_kegiatan` VALUES (16,1,4,'2.16.03.1.01.0004','Pengelolaan Nama Domain dan Sub Domain Penyelenggaraan Pemerintah Daerah',125300000.00,'1 Dokumen Pengelolaan Nama Domain dan Sub Domain','DPA Murni 2026','Dalam Proses','2026-09-28 04:04:13','2026-09-28 04:04:13'),(17,1,5,'2.16.03.1.02.0032','Penyediaan Akses Internet',5159549500.00,'35 Perangkat Daerah dan UPTD yang memanfaatkan akses internet','DPA Murni 2026','Dalam Proses','2026-09-28 04:04:13','2026-09-28 04:04:13'),(18,1,5,'2.16.03.1.02.0033','Koordinasi pembangunan dan/atau pengembangan Aplikasi Khusus yang sesuai dengan arsitektur dan peta rencana SPBE pemerintah daerah, serta pemanfaatan Aplikasi Umum SPBE',44532752.00,'3 Aplikasi Khusus SPBE Terbangun / Terintegrasi','DPA Murni 2026','Dalam Proses','2026-09-28 04:04:13','2026-09-28 04:04:13'),(19,1,5,'2.16.03.1.02.0034','Koordinasi penyusunan kebijakan tata kelola SPBE meliputi arsitektur, peta rencana, proses bisnis, serta penyusunan rencana dan anggaran SPBE Pemerintah Daerah',225129000.00,'1 Dokumen Kebijakan Tata Kelola SPBE Daerah','DPA Murni 2026','Dalam Proses','2026-09-28 04:04:13','2026-09-28 04:04:13'),(20,1,5,'2.16.03.1.02.0035','Koordinasi dan Fasilitasi Promosi Literasi SPBEdan/atau kolaborasi penyelenggaraan SPBE',507924500.00,'1 Laporan Pelaksanaan Fasilitasi Promosi Literasi SPBE','DPA Murni 2026','Dalam Proses','2026-09-28 04:04:13','2026-09-28 04:04:13'),(21,1,5,'2.16.03.1.02.0037','Penyelenggaraan pusat kendali Pemerintah Daerah',1514758950.00,'1 Laporan Operasionalisasi Pusat Kendali & Data Center','DPA Murni 2026','Dalam Proses','2026-09-28 04:04:13','2026-09-28 04:04:13');
/*!40000 ALTER TABLE `sub_kegiatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun_anggaran`
--

DROP TABLE IF EXISTS `tahun_anggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tahun_anggaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `is_terkunci` tinyint(1) NOT NULL DEFAULT '0',
  `status_anggaran` enum('DRAFT','VALIDASI','BALANCE','FINAL') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `finalisasi_pada` timestamp NULL DEFAULT NULL,
  `finalisasi_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_anggaran_tahun_unique` (`tahun`),
  KEY `tahun_anggaran_finalisasi_oleh_foreign` (`finalisasi_oleh`),
  CONSTRAINT `tahun_anggaran_finalisasi_oleh_foreign` FOREIGN KEY (`finalisasi_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_anggaran`
--

LOCK TABLES `tahun_anggaran` WRITE;
/*!40000 ALTER TABLE `tahun_anggaran` DISABLE KEYS */;
INSERT INTO `tahun_anggaran` VALUES (1,2026,'Tahun Anggaran 2026',1,0,'FINAL','DPA Murni TA 2026 - Diskominfo Prov. Kalbar',NULL,NULL,'2026-09-16 19:27:41','2026-11-23 03:05:00'),(2,2027,'Tahun Anggaran 2027 (Rancangan)',0,0,'FINAL','RKA / Prakiraan Maju TA 2027',NULL,NULL,'2026-09-16 19:27:41','2026-11-23 03:05:00');
/*!40000 ALTER TABLE `tahun_anggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `target_bulanan`
--

DROP TABLE IF EXISTS `target_bulanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `target_bulanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `bulan` tinyint NOT NULL,
  `nama_bulan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_persentase` decimal(8,2) NOT NULL DEFAULT '0.00',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `target_bulanan_tahun_anggaran_id_bulan_unique` (`tahun_anggaran_id`,`bulan`),
  CONSTRAINT `target_bulanan_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `target_bulanan`
--

LOCK TABLES `target_bulanan` WRITE;
/*!40000 ALTER TABLE `target_bulanan` DISABLE KEYS */;
INSERT INTO `target_bulanan` VALUES (1,1,1,'Januari',8.33,'Awal tahun, penyiapan administrasi DPA','2026-09-16 19:27:41','2026-11-25 02:49:21'),(2,1,2,'Februari',8.33,'Kontrak tenaga ahli & sewa data center','2026-09-16 19:27:41','2026-11-25 02:49:21'),(3,1,3,'Maret',8.33,'Uang muka pengadaan & termin 1 SPBE','2026-09-16 19:27:41','2026-11-25 02:49:21'),(4,1,4,'April',8.33,'Serapan triwulan II','2026-09-16 19:27:41','2026-11-25 02:49:21'),(5,1,5,'Mei',8.33,'Audit keamanan & bandwidth','2026-09-16 19:27:41','2026-11-25 02:49:21'),(6,1,6,'Juni',8.33,'Tutup Semester I (Target 50%)','2026-09-16 19:27:41','2026-11-25 02:49:21'),(7,1,7,'Juli',8.33,'Awal Semester II','2026-09-16 19:27:41','2026-11-25 02:49:21'),(8,1,8,'Agustus',8.33,'Realisasi Agustus (Target 72%)','2026-09-16 19:27:41','2026-11-25 02:49:21'),(9,1,9,'September',8.33,'Triwulan III','2026-09-16 19:27:41','2026-11-25 02:49:21'),(10,1,10,'Oktober',8.33,'Penyelesaian kontrak fisik & pelatihan','2026-09-16 19:27:41','2026-11-25 02:49:21'),(11,1,11,'November',8.33,'Penyelesaian SPJ akhir tahun','2026-09-16 19:27:41','2026-11-25 02:49:21'),(12,1,12,'Desember',8.37,'Penutupan Buku & Pertanggungjawaban DPA','2026-09-16 19:27:41','2026-11-25 02:49:21'),(13,2,1,'Januari',10.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(14,2,2,'Februari',10.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(15,2,3,'Maret',5.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(16,2,4,'April',5.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(17,2,5,'Mei',10.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(18,2,6,'Juni',5.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(19,2,7,'Juli',5.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(20,2,8,'Agustus',5.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(21,2,9,'September',10.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(22,2,10,'Oktober',10.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(23,2,11,'November',10.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33'),(24,2,12,'Desember',15.00,NULL,'2026-09-16 19:27:41','2026-11-23 02:59:33');
/*!40000 ALTER TABLE `target_bulanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi_realisasi`
--

DROP TABLE IF EXISTS `transaksi_realisasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaksi_realisasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_anggaran_id` bigint unsigned NOT NULL,
  `rekening_belanja_id` bigint unsigned NOT NULL,
  `sub_kegiatan_id` bigint unsigned NOT NULL,
  `kegiatan_id` bigint unsigned NOT NULL,
  `program_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `nomor_spj` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uraian` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(20,2) NOT NULL,
  `penerima_atau_vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `nama_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_transaksi_tahun_spj` (`tahun_anggaran_id`,`nomor_spj`),
  KEY `transaksi_realisasi_kegiatan_id_foreign` (`kegiatan_id`),
  KEY `transaksi_realisasi_program_id_foreign` (`program_id`),
  KEY `transaksi_realisasi_dibuat_oleh_foreign` (`dibuat_oleh`),
  KEY `transaksi_realisasi_rekening_belanja_id_foreign` (`rekening_belanja_id`),
  KEY `transaksi_realisasi_sub_kegiatan_id_foreign` (`sub_kegiatan_id`),
  CONSTRAINT `transaksi_realisasi_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transaksi_realisasi_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_realisasi_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `program` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_realisasi_rekening_belanja_id_foreign` FOREIGN KEY (`rekening_belanja_id`) REFERENCES `rekening_belanja` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transaksi_realisasi_sub_kegiatan_id_foreign` FOREIGN KEY (`sub_kegiatan_id`) REFERENCES `sub_kegiatan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transaksi_realisasi_tahun_anggaran_id_foreign` FOREIGN KEY (`tahun_anggaran_id`) REFERENCES `tahun_anggaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi_realisasi`
--

LOCK TABLES `transaksi_realisasi` WRITE;
/*!40000 ALTER TABLE `transaksi_realisasi` DISABLE KEYS */;
INSERT INTO `transaksi_realisasi` VALUES (1,1,36,16,4,2,'2026-02-10','SPJ/APTIKA/DOMAIN/001/2026','Pembayaran Sewa Lisensi Domain & SSL Cloudflare Pemerintah Provinsi Kalimantan Barat',50000000.00,'PT. Cloudflare Indonesia Tech',NULL,NULL,NULL,1,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(2,1,42,17,5,2,'2026-02-25','SPJ/APTIKA/INET/002/2026','Pembayaran Langganan Bandwidth Internet OPD Pemprov Kalbar Bulan Januari-Februari 2026',800000000.00,'PT. Telkom Indonesia (Persero) Tbk',NULL,NULL,NULL,1,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(3,1,57,19,5,2,'2026-03-15','SPJ/APTIKA/TATA-KELOLA/003/2026','Pembayaran Termin 1 Jasa Konsultansi Penyusunan Arsitektur & Peta Rencana SPBE',50000000.00,'PT. Konsultan Transformasi Digital Nusantara',NULL,NULL,NULL,1,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(4,1,64,20,5,2,'2026-04-10','SPJ/APTIKA/GOVIRTUAL/004/2026','Pembayaran Termin 1 Belanja Modal Software Pembangunan Aplikasi Govirtual Kalbar',150000000.00,'PT. Kreasi Digital Utama',NULL,NULL,NULL,1,'2026-09-28 04:04:13','2026-09-28 04:04:13'),(5,1,70,21,5,2,'2026-11-27','SPJ/APTIKA/DATACENTER/005/2026','Pembayaran Lisensi Virtualisasi Server & Sistem Keamanan Pusat Data Kalbar',6400000.00,'PT. Solusi Jaringan Mandiri','catatan contoh saja 2','Screenshot (3).png','[{\"nama\":\"Screenshot (3).png\",\"path\":\"bukti_spj\\/xW9t4bFYjoAfmXGH29wEwQOMdEgVwWwtBcWbBFh7.png\"}]',1,'2026-09-28 04:04:13','2026-11-25 02:57:13'),(9,1,41,17,5,2,'2026-11-26','SPJ/027/APTIKA/XI/2026','belanja akses internet',125000.00,'PT. Kalbar Solusindo Digital','catatan contoh saja','Screenshot (2).png','[{\"nama\":\"Screenshot (2).png\",\"path\":\"bukti_spj\\/npl6ioOtDPaPUUzbYdOOmqHsNKDIX2zXq4M6OSDP.png\"}]',1,'2026-11-25 02:08:32','2026-11-25 02:26:37'),(94,1,51,19,5,2,'2026-11-29','SPJ/APTIKA/SPBE/001/2026','Belanja alat tulis kantor (ballpoint, sticky note, map) untuk kegiatan koordinasi penyusunan kebijakan tata kelola SPBE',499000.00,'CV. Maju Jaya Abadi','Pembelian tahap 1, faktur dan kuitansi terlampir','Data_Contoh_SPJ_5_Baris (1).xlsx',NULL,1,'2026-11-25 03:23:25','2026-11-25 03:24:34'),(95,1,55,19,5,2,'2026-11-28','SPJ/APTIKA/SPBE/002/2026','Belanja makan minum rapat koordinasi internal tata kelola SPBE (15 peserta)',765000.00,'RM. Kapuas Raya','Rapat koordinasi tahap 1, daftar hadir terlampir','Data_Contoh_SPJ_5_Baris (1).xlsx',NULL,1,'2026-11-25 03:23:26','2026-11-25 03:24:34'),(96,1,56,19,5,2,'2026-11-27','SPJ/APTIKA/SPBE/003/2026','Honorarium moderator kegiatan koordinasi penyusunan kebijakan SPBE',700000.00,'Rina Marlina, S.Kom','Kegiatan ke-1, pajak sudah dipotong','Data_Contoh_SPJ_5_Baris (1).xlsx',NULL,1,'2026-11-25 03:23:26','2026-11-25 03:24:34'),(97,1,54,19,5,2,'2026-11-30','SPJ/APTIKA/SPBE/004/2026','Pembelian tinta printer 003 (Black, Cyan, Magenta, Yellow) untuk penggandaan dokumen SPBE',520000.00,'CV. Teknik Prima','Lunas, BAST terlampir','Data_Contoh_SPJ_5_Baris (1).xlsx',NULL,1,'2026-11-25 03:23:26','2026-11-25 03:24:34'),(98,1,58,19,5,2,'2026-11-26','SPJ/APTIKA/SPBE/005/2026','Uang harian perjalanan dinas ke Singkawang (2 orang, 1 hari) untuk koordinasi SPBE',760000.00,'Pegawai a.n. Budi Santoso, dkk','SPD No. 045/SPD/APTIKA/2026','Data_Contoh_SPJ_5_Baris (1).xlsx',NULL,1,'2026-11-25 03:23:26','2026-11-25 03:24:34');
/*!40000 ALTER TABLE `transaksi_realisasi` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 21:21:15
