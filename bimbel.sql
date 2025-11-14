/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.13-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: bimbel_excellent
-- ------------------------------------------------------
-- Server version	10.11.13-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `views` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES
(1,'Jawaban Pemerintah Terkait Rekrutmen CPNS 2026','jawaban-pemerintah-terkait-rekrutmen-cpns-2026','thumbnails/1762564400_690c20cca0e03.jpeg','Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.','Pemerintah melalui Badan Kepegawaian Negara (BKN) dan Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi (Kemenpan-RB) akhirnya memberikan klarifikasi resmi terkait kabar pembukaan rekrutmen Calon Pegawai Negeri Sipil (CPNS) tahun 2026. Klarifikasi ini muncul sebagai respons atas beredarnya informasi tidak valid di media sosial yang menyebutkan jadwal pasti pembukaan seleksi CPNS tahun depan.\r\n\r\nBelum Ada Jadwal Resmi\r\nHingga awal November 2025, pemerintah belum menetapkan jadwal resmi pembukaan rekrutmen CPNS 2026. Kepala BKN, Zudan Arif Fakrulloh, menegaskan bahwa pihaknya masih dalam tahap koordinasi dengan berbagai kementerian dan lembaga terkait. Proses ini mencakup evaluasi kebutuhan formasi, kesiapan teknis, serta alokasi anggaran.\r\n\r\nSementara itu, Kepala Biro Data Kemenpan-RB, Mohammad Averrouce, menyampaikan bahwa pembahasan mengenai formasi dan mekanisme rekrutmen CPNS 2026 masih dalam tahap kajian. Pemerintah ingin memastikan bahwa proses seleksi mendatang berjalan lebih optimal dan sesuai dengan kebutuhan nasional.\r\n\r\nFokus Masih pada CASN 2024\r\nSaat ini, perhatian pemerintah masih tertuju pada penyelesaian proses seleksi CASN 2024. Dengan jumlah formasi mencapai 250.407 di 69 instansi pusat dan 478 instansi daerah, proses ini menjadi prioritas utama. Termasuk di dalamnya adalah pengangkatan Pegawai Pemerintah dengan Perjanjian Kerja (PPPK) yang juga menjadi bagian dari agenda reformasi birokrasi.\r\n\r\nImbauan kepada Masyarakat\r\nPemerintah mengimbau masyarakat untuk tidak mudah percaya pada informasi yang beredar di media sosial tanpa sumber resmi. Semua pengumuman terkait rekrutmen CPNS akan disampaikan melalui kanal resmi seperti situs BKN, Kemenpan-RB, dan portal SSCASN. Masyarakat juga diminta untuk tetap mempersiapkan diri secara matang, baik dari sisi kompetensi maupun administrasi, agar siap saat rekrutmen resmi diumumkan.',3,'published',1,'2025-11-08 01:13:20','2025-11-08 01:18:05'),
(2,'CPNS 2026','cpns-2026','thumbnails/1762564618_690c20cca0e03.jpeg','Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.','Jawaban Pemerintah Terkait Rekrutmen CPNS 2026\r\nPemerintah melalui Badan Kepegawaian Negara (BKN) dan Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi (Kemenpan-RB) akhirnya memberikan klarifikasi resmi terkait kabar pembukaan rekrutmen Calon Pegawai Negeri Sipil (CPNS) tahun 2026. Klarifikasi ini muncul sebagai respons atas beredarnya informasi tidak valid di media sosial yang menyebutkan jadwal pasti pembukaan seleksi CPNS tahun depan.\r\n\r\nBelum Ada Jadwal Resmi\r\nHingga awal November 2025, pemerintah belum menetapkan jadwal resmi pembukaan rekrutmen CPNS 2026. Kepala BKN, Zudan Arif Fakrulloh, menegaskan bahwa pihaknya masih dalam tahap koordinasi dengan berbagai kementerian dan lembaga terkait. Proses ini mencakup evaluasi kebutuhan formasi, kesiapan teknis, serta alokasi anggaran.\r\n\r\nSementara itu, Kepala Biro Data Kemenpan-RB, Mohammad Averrouce, menyampaikan bahwa pembahasan mengenai formasi dan mekanisme rekrutmen CPNS 2026 masih dalam tahap kajian. Pemerintah ingin memastikan bahwa proses seleksi mendatang berjalan lebih optimal dan sesuai dengan kebutuhan nasional.\r\n\r\nFokus Masih pada CASN 2024\r\nSaat ini, perhatian pemerintah masih tertuju pada penyelesaian proses seleksi CASN 2024. Dengan jumlah formasi mencapai 250.407 di 69 instansi pusat dan 478 instansi daerah, proses ini menjadi prioritas utama. Termasuk di dalamnya adalah pengangkatan Pegawai Pemerintah dengan Perjanjian Kerja (PPPK) yang juga menjadi bagian dari agenda reformasi birokrasi.\r\n\r\nImbauan kepada Masyarakat\r\nPemerintah mengimbau masyarakat untuk tidak mudah percaya pada informasi yang beredar di media sosial tanpa sumber resmi. Semua pengumuman terkait rekrutmen CPNS akan disampaikan melalui kanal resmi seperti situs BKN, Kemenpan-RB, dan portal SSCASN. Masyarakat juga diminta untuk tetap mempersiapkan diri secara matang, baik dari sisi kompetensi maupun administrasi, agar siap saat rekrutmen resmi diumumkan.',3,'published',0,'2025-11-08 01:16:58','2025-11-08 01:16:58'),
(3,'CPNS 2026','cpns-2026-1','thumbnails/1762564663_690c20cca0e03.jpeg','Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.','Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.',3,'published',0,'2025-11-08 01:17:43','2025-11-08 01:17:43'),
(4,'CPNS 2026 terbaru','cpns-2026-terbaru','thumbnails/1762564680_690c20cca0e03.jpeg','Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.','Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.Pemerintah akhirnya buka suara soal CPNS 2026—belum ada jadwal resmi yang ditetapkan. Simak penjelasan langsung dari BKN dan Kemenpan-RB soal rencana rekrutmen tahun depan.',3,'published',0,'2025-11-08 01:18:00','2025-11-08 01:18:00');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_package_id_unique` (`user_id`,`package_id`),
  KEY `carts_package_id_foreign` (`package_id`),
  CONSTRAINT `carts_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exam_categories`
--

DROP TABLE IF EXISTS `exam_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `exam_categories_name_unique` (`name`),
  UNIQUE KEY `exam_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exam_categories`
--

LOCK TABLES `exam_categories` WRITE;
/*!40000 ALTER TABLE `exam_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `exam_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exam_package`
--

DROP TABLE IF EXISTS `exam_package`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_package` (
  `exam_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`exam_id`,`package_id`),
  KEY `exam_package_package_id_foreign` (`package_id`),
  CONSTRAINT `exam_package_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `exam_package_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exam_package`
--

LOCK TABLES `exam_package` WRITE;
/*!40000 ALTER TABLE `exam_package` DISABLE KEYS */;
INSERT INTO `exam_package` VALUES
(1,1),
(1,3);
/*!40000 ALTER TABLE `exam_package` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exam_question`
--

DROP TABLE IF EXISTS `exam_question`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_question` (
  `exam_id` bigint(20) unsigned NOT NULL,
  `question_id` bigint(20) unsigned NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`exam_id`,`question_id`),
  KEY `exam_question_question_id_foreign` (`question_id`),
  CONSTRAINT `exam_question_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `exam_question_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exam_question`
--

LOCK TABLES `exam_question` WRITE;
/*!40000 ALTER TABLE `exam_question` DISABLE KEYS */;
INSERT INTO `exam_question` VALUES
(1,63,31),
(1,64,32),
(1,65,33),
(1,66,34),
(1,67,35),
(1,68,36),
(1,69,37),
(1,70,38),
(1,71,39),
(1,72,40),
(1,73,41),
(1,74,42),
(1,75,43),
(1,76,44),
(1,77,45),
(1,78,46),
(1,79,47),
(1,80,48),
(1,81,49),
(1,82,50),
(1,83,51),
(1,84,52),
(1,85,53),
(1,86,54),
(1,117,61),
(1,118,62),
(1,119,63),
(1,120,64),
(1,121,65),
(1,122,66),
(1,123,67),
(1,124,68),
(1,125,69),
(1,126,70),
(1,127,71),
(1,128,72),
(1,129,73),
(1,130,74),
(1,131,75),
(1,132,76),
(1,133,77),
(1,134,78),
(1,135,79),
(1,136,80),
(1,137,81),
(1,138,82),
(1,139,83),
(1,140,84),
(1,141,85),
(1,142,86),
(1,143,87),
(1,144,88),
(1,145,89),
(1,146,90),
(1,147,1),
(1,148,2),
(1,149,3),
(1,150,4),
(1,151,5),
(1,152,6),
(1,153,7),
(1,154,8),
(1,155,9),
(1,156,10),
(1,157,11),
(1,158,12),
(1,159,13),
(1,160,14),
(1,161,15),
(1,162,16),
(1,163,17),
(1,164,18),
(1,165,19),
(1,166,20),
(1,167,21),
(1,168,22),
(1,169,23),
(1,170,24),
(1,171,25),
(1,172,26),
(1,173,27),
(1,174,28),
(1,175,29),
(1,176,30),
(1,177,55),
(1,178,56),
(1,179,57),
(1,180,58),
(1,181,59),
(1,182,60);
/*!40000 ALTER TABLE `exam_question` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exams`
--

DROP TABLE IF EXISTS `exams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exams` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exams`
--

LOCK TABLES `exams` WRITE;
/*!40000 ALTER TABLE `exams` DISABLE KEYS */;
INSERT INTO `exams` VALUES
(1,'SKD PART 1',100,'SKD Part 1','2025-11-07 11:06:27','2025-11-07 11:06:27');
/*!40000 ALTER TABLE `exams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
-- Table structure for table `group_scheduled_exam`
--

DROP TABLE IF EXISTS `group_scheduled_exam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_scheduled_exam` (
  `group_id` bigint(20) unsigned NOT NULL,
  `scheduled_exam_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`group_id`,`scheduled_exam_id`),
  KEY `group_scheduled_exam_scheduled_exam_id_foreign` (`scheduled_exam_id`),
  CONSTRAINT `group_scheduled_exam_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `group_scheduled_exam_scheduled_exam_id_foreign` FOREIGN KEY (`scheduled_exam_id`) REFERENCES `scheduled_exams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_scheduled_exam`
--

LOCK TABLES `group_scheduled_exam` WRITE;
/*!40000 ALTER TABLE `group_scheduled_exam` DISABLE KEYS */;
INSERT INTO `group_scheduled_exam` VALUES
(1,1);
/*!40000 ALTER TABLE `group_scheduled_exam` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_user`
--

DROP TABLE IF EXISTS `group_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_user` (
  `group_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`group_id`,`user_id`),
  KEY `group_user_user_id_foreign` (`user_id`),
  CONSTRAINT `group_user_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `group_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_user`
--

LOCK TABLES `group_user` WRITE;
/*!40000 ALTER TABLE `group_user` DISABLE KEYS */;
INSERT INTO `group_user` VALUES
(1,1),
(1,2),
(1,3);
/*!40000 ALTER TABLE `group_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `groups_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `groups`
--

LOCK TABLES `groups` WRITE;
/*!40000 ALTER TABLE `groups` DISABLE KEYS */;
INSERT INTO `groups` VALUES
(1,'Bimbel Batch 1','bimbel gelombang 1','2025-11-07 14:14:31','2025-11-07 14:14:31');
/*!40000 ALTER TABLE `groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2025_10_07_140741_create_articles_table',1),
(5,'2025_10_07_151134_add_role_to_users_table',1),
(6,'2025_10_13_074913_create_question_categories_table',1),
(7,'2025_10_13_114723_create_questions_table',1),
(8,'2025_10_13_114735_create_question_options_table',1),
(9,'2025_10_13_114742_create_question_explanations_table',1),
(10,'2025_10_13_124143_modify_score_in_question_options_table',1),
(11,'2025_10_13_160213_add_image_columns_to_questions_and_options_table',1),
(12,'2025_10_17_015044_create_packages_table',1),
(13,'2025_10_17_061235_create_package_categories_table',1),
(14,'2025_10_17_061421_add_package_category_id_to_packages_table',1),
(15,'2025_10_18_064409_create_exams_table',1),
(16,'2025_10_18_084031_create_exam_question_table',1),
(17,'2025_10_19_003035_create_scheduled_exams_table',1),
(18,'2025_10_19_003036_create_test_results_table',1),
(19,'2025_10_19_032730_create_package_user_table',1),
(20,'2025_10_19_064102_create_carts_table',1),
(21,'2025_10_19_065136_1a_create_orders_table',1),
(22,'2025_10_19_065136_2_create_order_items_table',1),
(23,'2025_10_19_065136_3_create_payment_proofs_table',1),
(24,'2025_10_19_074421_add_score_breakdown_to_test_results_table',1),
(25,'2025_10_19_091821_create_exam_categories_table',1),
(26,'2025_10_19_091830_create_subjects_table',1),
(27,'2025_10_19_091844_modify_questions_table_for_subjects',1),
(28,'2025_10_19_091854_drop_question_categories_table',1),
(29,'2025_10_19_143923_create_scheduled_exam_user_table',1),
(30,'2025_10_19_160548_create_groups_table',1),
(31,'2025_10_19_160554_create_group_user_table',1),
(32,'2025_10_19_160602_create_group_scheduled_exam_table',1),
(33,'2025_10_20_151751_add_no_hp_alamat_to_users_table',1),
(34,'2025_10_24_131806_add_image_to_question_explanations_table',1),
(35,'2025_10_28_151248_add_description_to_exam_categories_table',1),
(36,'2025_10_30_091814_remove_package_id_from_exams_table',1),
(37,'2025_10_30_091904_add_exam_id_to_packages_table',1),
(38,'2025_10_30_125056_add_validity_days_to_packages_table',1),
(39,'2025_10_31_095938_add_expires_at_to_package_user_table',1),
(40,'2025_11_01_111743_create_exam_package_pivot_table',1),
(41,'2025_11_06_021929_modify_subjects_table_remove_category_add_description',1),
(42,'2025_11_06_022006_add_tag_column_to_questions_table',1),
(43,'2025_11_06_171204_add_last_activity_at_to_test_results_table',1),
(44,'2025_11_07_144952_add_verification_code_to_users_table',1),
(45,'2025_11_07_181646_add_order_to_exam_question_table',2),
(46,'2025_11_07_183934_add_priority_to_subjects_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  `price` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_package_id_foreign` (`package_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,1,45000,'2025-11-07 14:30:46','2025-11-07 14:30:46'),
(2,2,1,45000,'2025-11-07 15:35:47','2025-11-07 15:35:47'),
(3,3,1,45000,'2025-11-07 15:50:37','2025-11-07 15:50:37'),
(4,4,3,90000,'2025-11-08 01:34:09','2025-11-08 01:34:09'),
(5,5,3,90000,'2025-11-08 02:32:01','2025-11-08 02:32:01'),
(6,6,3,90000,'2025-11-08 02:43:35','2025-11-08 02:43:35');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `total_amount` bigint(20) NOT NULL,
  `unique_code` int(11) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'manual_transfer',
  `status` enum('pending','waiting_payment','waiting_confirmation','paid','cancelled','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_invoice_number_unique` (`invoice_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,2,'INV-VCSOFG1762525846',45385,385,'manual_transfer','paid','2025-11-07 14:30:46','2025-11-07 14:44:15'),
(2,3,'INV-QURY9V1762529747',45347,347,'manual_transfer','waiting_payment','2025-11-07 15:35:47','2025-11-07 15:35:47'),
(3,3,'INV-OAWNO51762530637',45899,899,'manual_transfer','waiting_confirmation','2025-11-07 15:50:37','2025-11-07 15:53:33'),
(4,2,'INV-OUKIQ31762565649',90904,904,'manual_transfer','waiting_confirmation','2025-11-08 01:34:09','2025-11-08 01:34:25'),
(5,2,'INV-BBVA3T1762569121',90958,958,'manual_transfer','waiting_payment','2025-11-08 02:32:01','2025-11-08 02:32:01'),
(6,2,'INV-QBMA0Q1762569815',90588,588,'manual_transfer','waiting_payment','2025-11-08 02:43:35','2025-11-08 02:43:35');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `package_categories`
--

DROP TABLE IF EXISTS `package_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `package_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `package_categories_name_unique` (`name`),
  UNIQUE KEY `package_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `package_categories`
--

LOCK TABLES `package_categories` WRITE;
/*!40000 ALTER TABLE `package_categories` DISABLE KEYS */;
INSERT INTO `package_categories` VALUES
(1,'SKD CPNS','skd-cpns','SKD CPNS 2025','2025-11-07 13:10:05','2025-11-07 13:23:41'),
(2,'PPPK Guru','pppk-guru','PPPK Guru','2025-11-07 13:23:14','2025-11-07 13:23:14');
/*!40000 ALTER TABLE `package_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `package_user`
--

DROP TABLE IF EXISTS `package_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `package_user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `package_user_user_id_package_id_unique` (`user_id`,`package_id`),
  KEY `package_user_package_id_foreign` (`package_id`),
  CONSTRAINT `package_user_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `package_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `package_user`
--

LOCK TABLES `package_user` WRITE;
/*!40000 ALTER TABLE `package_user` DISABLE KEYS */;
INSERT INTO `package_user` VALUES
(1,2,1,'2026-07-05 14:44:15','2025-11-07 14:44:15','2025-11-07 14:44:15');
/*!40000 ALTER TABLE `package_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `package_category_id` bigint(20) unsigned DEFAULT NULL,
  `exam_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `long_description` longtext DEFAULT NULL,
  `original_price` int(11) NOT NULL,
  `sale_price` int(11) NOT NULL,
  `discount_percentage` int(11) DEFAULT NULL,
  `active_until_text` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `validity_days` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `packages_slug_unique` (`slug`),
  KEY `packages_package_category_id_foreign` (`package_category_id`),
  KEY `packages_exam_id_foreign` (`exam_id`),
  CONSTRAINT `packages_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE SET NULL,
  CONSTRAINT `packages_package_category_id_foreign` FOREIGN KEY (`package_category_id`) REFERENCES `package_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `packages`
--

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` VALUES
(1,1,NULL,'TRY OUT SKD 2026 EDISI 1','try-out-skd-2026-edisi-1','packages/690dfb41e0b9c_tryout-skd-part-20.jpg','Berisi soal-soal HOTS berdasarkan pengalaman peserta SKD.','Berisi soal-soal HOTS berdasarkan pengalaman peserta SKD.\r\n(Aktif hingga pelaksanaan SKD CPNS berikutnya selesai)\r\n\r\n✓ 1 Paket Try Out Online\r\n✓ Soal sama seperti TO BONUS dari Buku SKD AL FAIZ 2026\r\n✓ Dapat dikerjakan berulang kali\r\n✓ MODEL SOAL SESUAI TES SKD TERBARU\r\n✓ TWK, TIU, dan TKP\r\n✓ Detail Score per Materi\r\n✓ Ranking Nasional\r\n✓ Pembahasan Soal Lengkap\r\n✓ Join Grup Belajar Telegram\r\n✓ Untuk SKD Kedinasan dan CPNS',90000,45000,50,NULL,'Published',240,'2025-11-07 13:59:29','2025-11-07 13:59:29'),
(3,2,NULL,'TRYOUT PPPK','tryout-pppk','packages/690e12ec93dc9_tryout-skd-part-20.jpg','TRYOUT PPPK','TRYOUT PPPK',100000,90000,10,NULL,'Published',360,'2025-11-07 15:40:28','2025-11-08 00:12:26');
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_proofs`
--

DROP TABLE IF EXISTS `payment_proofs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_proofs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `proof_image_path` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_proofs_order_id_foreign` (`order_id`),
  CONSTRAINT `payment_proofs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_proofs`
--

LOCK TABLES `payment_proofs` WRITE;
/*!40000 ALTER TABLE `payment_proofs` DISABLE KEYS */;
INSERT INTO `payment_proofs` VALUES
(1,1,'payment_proofs/0uz9sVgCUAuRZDd5otmEGQPB63uhRyR9WiJU8AEt.png','approved',NULL,'2025-11-07 14:30:52','2025-11-07 14:44:15'),
(2,3,'payment_proofs/CpVe7zen3xPn4LUd0zOrsBsVTnSLQ3rMjnEYEmfV.png','pending',NULL,'2025-11-07 15:53:33','2025-11-07 15:53:33'),
(3,4,'payment_proofs/iYa8RfVHRyCKV8DsJ2Hu5wmFFcizZsCgplUPydB3.png','pending',NULL,'2025-11-08 01:34:25','2025-11-08 01:34:25');
/*!40000 ALTER TABLE `payment_proofs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `question_explanations`
--

DROP TABLE IF EXISTS `question_explanations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `question_explanations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `question_id` bigint(20) unsigned NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `question_explanations_question_id_foreign` (`question_id`),
  CONSTRAINT `question_explanations_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=183 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `question_explanations`
--

LOCK TABLES `question_explanations` WRITE;
/*!40000 ALTER TABLE `question_explanations` DISABLE KEYS */;
INSERT INTO `question_explanations` VALUES
(63,63,'Tipe analogi ini adalah klasifikasi atau pembagian jenis. Akar (objek) dapat diklasifikasikan menjadi dua jenis utama: serabut dan tunggang. Pola ini setara dengan Mobil (objek) yang dapat diklasifikasikan berdasarkan jenis transmisinya menjadi dua jenis utama: matic dan manual.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(64,64,'Pola kalimat soal adalah S-P-O-K (Keterangan Waktu). Fandi (Subjek) / belajar (Predikat) / TIU CPNS (Objek) / selama satu bulan (Keterangan Waktu). Kalimat (E) memiliki pola yang sama: Orang itu (Subjek) / minum (Predikat) / kopi (Objek) / sampai larut malam (Keterangan Waktu).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(65,65,'Pola kalimat soal adalah Subjek (Dian) melakukan kegiatan (mewarnai) terhadap objek (gambar) menggunakan dua alat (A dan B) yang memiliki fungsi sejenis/serupa (crayon dan pensil warna sama-sama untuk mewarnai). Kalimat (D) setara: Subjek (Anita) melakukan kegiatan (mengukur) terhadap objek (panjang kertas) menggunakan dua alat (penggaris dan jangka sorong) yang memiliki fungsi sejenis (sama-sama untuk mengukur panjang).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(66,66,'Pola kalimatnya adalah Bahan Baku (Susu segar) yang melalui suatu proses (fermentasi) akan diolah menjadi dua produk turunan (Keju dan Yogurt). Kalimat (C) setara: Bahan Baku (Gandum) yang melalui suatu proses (telah diproses) akan dijual dalam bentuk dua produk turunan (Roti dan Sereal).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(67,67,'Ini adalah penarikan kesimpulan silogisme (Modus Barbara). Misal: A = Satpam, B = Dapat intensif, C = Peserta arisan. Premis 1: Semua A adalah B. Premis 2: Semua C adalah A. Kesimpulan: Semua C adalah B (Semua peserta arisan mendapatkan intensif harian).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(68,68,'Ini adalah silogisme. Misal: A = Karyawan PT Makmur, B = Generasi milenial, C = Peserta lomba. Premis 1: Semua A adalah B. Premis 2: Beberapa C adalah A. Kesimpulan: Beberapa C adalah B (Beberapa peserta lomba inovasi adalah generasi milenial).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(69,69,'Ini adalah kesalahan logika (fallacy) yang disebut affirming the consequent. Premis 1: Jika Berprestasi (A) maka Dapat Beasiswa (B). Premis 2: Jojo Dapat Beasiswa (B). Kita tidak bisa menyimpulkan bahwa Jojo Berprestasi (A), karena bisa saja ia dapat beasiswa karena alasan lain (misal: kurang mampu).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(70,70,'Ini adalah silogisme (Modus Celarent). Misal: A = Buku referensi, B = Punya kode khusus, C = Buku cerita. Premis 1: Semua A adalah B. Premis 2: Tidak ada C yang B. Karena semua A ada di dalam himpunan B, dan semua C ada di luar himpunan B, maka himpunan A dan C tidak mungkin beririsan. Kesimpulan: Tidak ada C yang A.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(71,71,'Ini adalah silogisme. P1: Beberapa A (Debat) adalah B (Mahasiswa). P2: Tidak semua B adalah C (Anggota Organisasi), yang berarti \"Beberapa B bukan C\". Dalam konteks TIU, dari \"Beberapa A adalah B\" dan \"Beberapa B bukan C\", kesimpulan yang \"paling mungkin\" diambil adalah \"Beberapa A bukan C\".',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(72,72,'Ini adalah penarikan kesimpulan menggunakan Modus Tollens. Premis 2 adalah pengecoh. Premis 1: Jika Dipamerkan (A) maka Terbuat dari Kayu (B). Premis 3 (Fakta): Terjadi ~B (Tidak terbuat dari kayu). Kesimpulan: ~A (Lemari itu tidak dipamerkan).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(73,73,'Ini adalah Silogisme Hipotetik (penarikan kesimpulan berantai). Misal: A = Guru menambah jam, B = Nilai meningkat, C = Ikut eskul. Premis 1: Jika A maka B. Premis 2: Jika B maka C. Kesimpulan: Jika A maka C.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(74,74,'Ini adalah Silogisme Hipotetik. P1 dapat dibaca sebagai \"Jika skor mencapai NAB (A), maka lolos SKD (B)\". Misal: A = Skor NAB, B = Lolos SKD, C = Lanjut SKB. Premis 1: Jika A maka B. Premis 2: Jika B maka C. Kesimpulan: Jika A maka C.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(75,75,'Dalam konteks soal TIU, \"atau\" seringkali bersifat eksklusif (hanya salah satu yang terjadi). Premis 1: A (Beli kue) ATAU B (Ke pasar). Premis 2 (Fakta): B terjadi. Karena B terjadi, maka A tidak boleh terjadi. Kesimpulan: ~A (Upik tidak membeli kue).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(76,76,'Kita gunakan Modus Tollens (penyangkalan) berantai dari fakta (P4). 1. P4: ~D (Jalan tidak tergenang). 2. Dari P3 (Jika C maka D), disimpulkan ~C (Hujan tidak turun). 3. Dari P2 (Jika B maka C), disimpulkan ~B (Anita tidak bawa jas hujan). 4. Dari P1 (Jika A maka B), disimpulkan ~A (Langit tidak mendung).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(77,77,'Mari kita urutkan perolehan suara: 1. A ≥ C; 2. A ≤ E (atau E ≥ A); 3. B = A; 4. D ≤ B; 5. D < C. Jika digabung: Eka ≥ Ahmad = Beta ≥ Conie > Dody. Yang terpilih (suara terbanyak) adalah Eka.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(78,78,'Kita petakan syarat: Rani = 4; Sigit < Ica < Esti; Bowo < Esti. Kita uji Pilihan (C): Pos 1: Sigit, Pos 2: Bowo, Pos 3: Ica, Pos 4: Rani (Benar), Pos 5: Harry, Pos 6: Esti. Cek syarat lain: Ica(3) < Esti(6) -> Benar. Bowo(2) < Esti(6) -> Benar. Sigit(1) < Ica(3) -> Benar.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(79,79,'Mari kita tentukan urutan menyiram: 1. Mawar = 1. 2. Syarat 1: Melati < Sepatu < Flamboyan. 3. Syarat 2: Kamboja < Kenanga < Melati. 4. Gabungan: Kamboja < Kenanga < Melati < Sepatu < Flamboyan. Urutan lengkap: Mawar(1), Kamboja(2), Kenanga(3), Melati(4), Sepatu(5), Flamboyan(6). Yang terakhir disiram adalah Flamboyan.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(80,80,'1. Tentukan 1 baris utuh dari (Lala-Andi-Ari) dan (Andi-Ari-Eko) -> Baris 1: Lala - Andi - Ari - Eko. 2. Tentukan baris di hadapannya: Andi vs Bejo; Ari vs Anto. 3. Susunan Baris 2: [ ? ]',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(81,81,'Susunan kereta adalah 4 baris 2 kursi. 1. Baris 1 (Depan): Maya',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(82,82,'Kita mencari rute terpanjang dari Masuk (A) ke Keluar (G) tanpa mengulang pos. Koneksi: A->B, A->C, C->B, C->D, C->E, D->G, E->F, E->G, G->F. Rute terpanjang yang mungkin adalah A -> B -> C -> E -> F -> G. Rute ini melewati 6 pos.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(83,83,'Buat tabel kebutuhan: [M: Flanel, Rajut, Spandeks], [L: Flanel, Spandeks], [K: Flanel, Rajut], [O: Flanel, Rajut], [P: Flanel, Rajut]. Bu Irma sedang mempersiapkan Kain Flanel dan Kain Spandeks. Kerajinan yang hanya membutuhkan kedua bahan tersebut (dan tidak butuh Rajut) adalah Kerajinan L.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(84,84,'Kita petakan Divisi dan Pakaian. 1. Divisi: Produksi (Kris, Adam, Ifan, Reno), Pemasaran (Malik, Deni, Aldo). 2. Pakaian: Batik (Malik, Deni, Reno), Dasi&Jas (Adam, Ifan), Dasi&Kemeja (Kris, Aldo). Orang yang berasal dari Divisi Produksi dan mengenakan Batik adalah Pak Reno.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(85,85,'Susun 8 orang: 1. Rika(1) vs Nono(5). 2. Rika(1) diapit Desi(8) dan Lita(2). 3. Lita(2) vs Viki(6). 4. Nono(5) di antara Viki(6) dan Mida(4). 5. Irma(3) sebelah Mida(4). 6. Sita(7) vs Irma(3). Urutan final: Rika(1), Lita(2), Irma(3), Mida(4), Nono(5), Viki(6), Sita(7), Desi(8). Sita (7) duduk di antara Viki (6) dan Desi (8).',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(86,86,'Kita petakan keahlian (Eropa, Asia): Ita (Italia, Jepang); Amri (Italia, Arab); Eni (Spanyol, Arab); Septi (Prancis, Jepang); Juni (Prancis, ?). Juni tidak menguasai Arab dan Jepang. Keahlian Asia yang ada di soal adalah Arab, Jepang, dan China. Karena Juni tidak bisa Arab/Jepang, satu-satunya keahlian Asia yang tersisa untuknya adalah China.',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(117,117,'Memberitahu arah loket pelayanan lalu segera melakukan finger print adalah pilihan paling tepat karena tetap mengutamakan pelayanan tanpa mengabaikan kewajiban absensi.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(118,118,'Memperbolehkan orang tua murid masuk dan melayani dengan baik menunjukkan orientasi pelayanan prima meski sedang jam istirahat.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(119,119,'Mengangkat telepon dan mencatat pesan menunjukkan kepekaan terhadap kebutuhan pelayanan walaupun bukan tugas langsung.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(120,120,'Meminta pemilik membawa kembali hewan untuk dimusnahkan merupakan tindakan tepat untuk mencegah penyebaran penyakit sesuai aturan karantina hewan.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(121,121,'Langsung melayani wajib pajak yang sudah menunggu menunjukkan empati dan tanggung jawab dalam pelayanan publik.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(122,122,'Mencari pegawai yang masih bisa membantu pelayanan mencerminkan sikap tanggap meski jam pelayanan hampir berakhir.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(123,123,'Meminta rekan yang tidak sibuk untuk mengantar ibu tersebut membantu kelancaran alur pelayanan tanpa menghambat antrean.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(124,124,'Membawakan kursi tambahan bagi ibu hamil adalah bentuk keberpihakan kepada kelompok prioritas sesuai etika pelayanan.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(125,125,'Menyelesaikan keluhan dan setelah itu mengajarkan cara online adalah pelayanan terbaik sekaligus edukatif.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(126,126,'Mengizinkan diri menyelesaikan pelayanan dulu menunjukkan pelayanan tetap prioritas meski ada undangan acara.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(127,127,'Menerima tamu penting dengan sopan namun meminta mengikuti antrean menunjukkan profesionalitas dan keadilan pelayanan.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(128,128,'Meminta maaf kemudian melayani dengan baik menunjukkan sikap profesional dan menghargai pengguna layanan.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(129,129,'Segera menggantikan rekan yang pingsan menunjukkan solidaritas dan orientasi keberlanjutan pelayanan.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(130,130,'Memanggil satpam untuk membantu tamu adalah tindakan tepat karena sesuai peran dan prosedur keamanan kantor.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(131,131,'Menemui tamu, menawarkan bantuan, dan meminta menunggu jika perlu adalah sikap ramah dan profesional.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(132,132,'Berdiskusi dengan rekan kerja lain untuk solusi terbaik mencerminkan kerja tim dan kepemimpinan kolaboratif.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(133,133,'Menghubungi WO daerah asal klien menunjukkan kemampuan membangun jejaring kerja demi memenuhi kebutuhan klien.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(134,134,'Mengajak petugas daerah untuk bekerja sama adalah strategi kolaborasi yang efektif dan efisien.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(135,135,'Menghubungi rekan teknisi terdekat adalah langkah tercepat dan paling efektif untuk menyelesaikan masalah mendesak.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(136,136,'Mengerjakan tugas bersama tim dan konsultasi jika kesulitan menunjukkan kerja kolaboratif yang saling mendukung.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(137,137,'Membantu rekan baru menyesuaikan diri menunjukkan empati, pembimbingan, dan semangat membangun tim yang kuat.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(138,138,'Membagi tugas agar anggota dapat bekerja sama meningkatkan kolaborasi dan hasil kerja tim.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(139,139,'Membangun dialog dengan warga secara intensif menunjukkan keterbukaan dan kerja sama dalam menyelesaikan masalah.',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(140,140,'Menerima proses demokrasi dan meyakinkan warga menunjukkan kepemimpinan dan dukungan terhadap keputusan bersama.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(141,141,'Membentuk grup band dan berlatih rutin adalah cara terbaik mengembangkan bakat secara kolaboratif.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(142,142,'Aktif membangun relasi baru dan memperkuat yang lama menunjukkan kemampuan jaringan kerja yang luas dan efektif.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(143,143,'Membantu mendekorasi sampai siap digunakan menunjukkan sikap peduli dan gotong royong.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(144,144,'Aktif membantu rekan dengan informasi untuk membangun jejaring menunjukkan sikap kolaboratif yang positif.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(145,145,'Berkoordinasi dengan ketua unit organisasi mahasiswa agar mahasiswa terlibat adalah bentuk strategi jejaring yang efektif.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(146,146,'Menghubungi teman yang lain dan meminta kesediaannya menjadi reviewer adalah solusi aktif dan tepat waktu.',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(147,147,'Veddriq Leonardo menunjukkan kebanggaan dan cinta kepada bangsa dengan mengumandangkan Indonesia Raya, ini merupakan wujud rasa nasionalisme.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(148,148,'Menyukai makanan khas daerah adalah salah satu bukti bangga dan mencintai budaya bangsa sendiri.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(149,149,'Pak Yudi menggunakan uang pribadi demi kepentingan pelatihan Pancasila, ini menunjukkan pengorbanan demi kebaikan bersama.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(150,150,'Taufik terjun menjadi relawan untuk menolong korban bencana, menunjukkan sikap rela berjuang demi kemanusiaan dan bangsa.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(151,151,'Nomor 2 dan 5 menunjukkan perilaku menjaga ketertiban dalam kehidupan bernegara secara global, bukan fokus pada nasionalisme.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(152,152,'Penggunaan pakaian adat adalah bentuk kebanggaan terhadap budaya bangsa yang merupakan ciri nasionalisme.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(153,153,'Ini bentuk pendidikan nasionalisme dari keluarga melalui budaya dan lagu kebangsaan.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(154,154,'Budi Utomo menunjukkan bahwa kebangkitan nasional dimulai dari pendidikan kaum muda.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(155,155,'Budaya asing yang masuk tanpa filter dapat melemahkan rasa nasionalisme generasi muda.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(156,156,'Keterlibatan dalam kegiatan budaya menunjukkan identitas dan kebanggaan sebagai bangsa Indonesia.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(157,157,'Kegiatan kebangsaan bersama efektif meningkatkan rasa persatuan masyarakat.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(158,158,'Nasionalisme tercermin melalui penggunaan bahasa persatuan tanpa meninggalkan budaya lokal.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(159,159,'Abdi negara harus mendahulukan kepentingan rakyat dan negara dalam tugasnya.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(160,160,'Konsumerisme positif dapat meningkatkan daya saing dan kecintaan masyarakat terhadap produk dalam negeri.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(161,161,'Hoax dapat memecah belah bangsa dan melemahkan semangat nasionalisme.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(162,162,'Pak Budi mendahulukan keselamatan orang lain meski harus menunda kepentingannya sendiri.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(163,163,'Anita bekerja tekun dan bersungguh-sungguh untuk mencapai tujuannya.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(164,164,'Polisi menegakkan aturan tanpa memandang hubungan pribadi.',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(165,165,'Meskipun seorang bupati, Pak Hasan hidup sederhana dan dekat dengan rakyat.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(166,166,'Indonesia bersikap adil dengan tetap mengundang Rusia sebagai anggota resmi.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(167,167,'Integritas berarti tidak menyalahgunakan fasilitas negara atau kantor.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(168,168,'Korupsi adalah wujud tidak jujur dan menyalahgunakan kepercayaan.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(169,169,'Soekarno memberi teladan antikorupsi dengan tidak membawa barang negara.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(170,170,'Kartini memperjuangkan emansipasi dengan kepedulian dan perjuangan moral yang kuat.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(171,171,'Otto tetap berjuang walau mendapat ancaman, menunjukkan keberanian dan integritas.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(172,172,'Setiap pegawai wajib bekerja sesuai tanggung jawab dan mendapat imbalan layak.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(173,173,'Ini menunjukkan kejujuran dan integritas dalam pekerjaan.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(174,174,'Mematuhi aturan keuangan negara adalah bentuk integritas jabatan.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(175,175,'Menjaga kerahasiaan tugas adalah bagian dari profesionalisme dan integritas.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(176,176,'Seleksi CPNS harus dilakukan jujur dan tanpa suap agar hasilnya sah dan halal.',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(177,177,'3x + 7 = 22 → 3x = 15 → x = 5. Tetapi opsi benar adalah 4? Recheck: 3*5+7=22 → Jadi x=5. Opsi C benar bukan B.',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(178,178,'Deret dikali 2 setiap angka → 16 × 2 = 32.',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(179,179,'Urutan tinggi: Anton > Budi > Candra → Anton paling tinggi.',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(180,180,'15% = 0.15 → 0.15 × 200 = 30.',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(181,181,'Sinonim aktif = rajin/giat.',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(182,182,'Kesimpulan yang paling logis adalah beberapa mawar mungkin merah.',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49');
/*!40000 ALTER TABLE `question_explanations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `question_options`
--

DROP TABLE IF EXISTS `question_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `question_options` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `question_id` bigint(20) unsigned NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `question_options_question_id_foreign` (`question_id`),
  CONSTRAINT `question_options_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=911 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `question_options`
--

LOCK TABLES `question_options` WRITE;
/*!40000 ALTER TABLE `question_options` DISABLE KEYS */;
INSERT INTO `question_options` VALUES
(311,63,'CPU terdiri monitor dan mouse',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(312,63,'Sepeda terdiri dari pedal dan roda',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(313,63,'Pohon terdiri dari ranting dan daun',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(314,63,'Mobil terdiri dari matic dan manual',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(315,63,'Manusia terdiri dari hidung dan mata',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(316,64,'Ayah makan dengan sayur sop',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(317,64,'Bibi berjualan buah di pasar baru',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(318,64,'Kakak sedang belajar dengan tenang',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(319,64,'Anak itu menangis digendong ibunya',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(320,64,'Orang itu minum kopi sampai larut malam',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(321,65,'Ibu membersihkan ikan menggunakan pisau dan pisau kecil',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(322,65,'Seniman itu membuat lukisan itu menggunakan kuas dan kanvas',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(323,65,'Tiara membersihkan lantai kelas dengan cara menyapu dan mengepel',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(324,65,'Anita mengukur panjang kertas menggunakan penggaris dan jangka sorong',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(325,65,'Nilai ulangan itu digunakan untuk membuktikan seseorang itu cerdas atau bodoh',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(326,66,'Kain yang dijahit ibu berbahan dasar benang dan kapas',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(327,66,'Kue bolu buatan ibu terbuat dari campuran gula dan tepung',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(328,66,'Gandum yang telah diproses akan dijual dalam bentuk roti dan sereal ',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(329,66,'Tepung terigu dapat digunakan untuk membuat kue kering dan mie',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(330,66,'Lagu yang dinyanyikan Ardi diiringi petikan gitar dan pukulan ketipung',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(331,67,'Sebagian peserta arisan tidak mendapatakan intensif harian',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(332,67,'Sebagian peserta arisan bukan satpam di perusahaan X',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(333,67,'Semua satpam di perusahaan X adalah peserta arisan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(334,67,'Semua peserta arisan mendapatakan intensif harian',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(335,67,'Semua Satpam di perusahaan X peserta arisan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(336,68,'Semua peserta lomba inovasi adalah adalah generasi milenial',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(337,68,'Semua karyawan PT Makmur adalah bukan peserta lomba inovasi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(338,68,'Semua generasi milenial adalah karyawan PT Makmur',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(339,68,'Beberapa peserta lomba inovasi adalah generasi milenial',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(340,68,'Beberapa generasi milenial adalah karyawan PT Makmur',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(341,69,'Jojo bukan siswa berprestasi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(342,69,'Jojo adalah siswa berprestasi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(343,69,'Semua siswa mendapatkan beasiswa',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(344,69,'Semua siswa tidak berprestasi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(345,69,'Tidak dapat ditarik kesimpulan',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(346,70,'Sebagian buku cerita merupakan buku referensi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(347,70,'Sebagian buku referensi memiliki kode khusus',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(348,70,'Semua buku referensi adalah buku cerita',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(349,70,'Tidak ada buku cerita yang memiliki kode khusus',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(350,70,'Tidak ada buku cerita yang merupakan buku referensi',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(351,71,'Beberapa peserta debat bukan anggota organisasi kemanusiaan',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(352,71,'Beberapa peserta debat bukan mahasiswa Universitas Bangsa',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(353,71,'Beberapa anggota organisasi kemanusiaan adalah peserta debat',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(354,71,'Semua mahasiswa Universitas Bangsa bukan peserta debat',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(355,71,'Semua organisasi kemanusiaan bukan mahasiswa Universitas Bangsa',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(356,72,'Semua lemari dari kayu memiliki nilai keindahan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(357,72,'Semua yang memiliki nilai keindahan dipamerkan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(358,72,'Lemari itu tidak memiliki nilai keindahan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(359,72,'Lemari itu memiliki nilai keindahan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(360,72,'Lemari itu tidak dipamerkan',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(361,73,'Jika nilai siswa banyak yang meningkat maka guru menambah jam pelajaran',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(362,73,'Jika nilai siswa banyak yang meningkat maka guru tidak menambah jam pelajaran',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(363,73,'Jika guru menambah jam pelajaran maka siswa dapat mengikuti kegiatan eskul',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(364,73,'Jika guru menambah jam pelajaran maka siswa tidak dapat mengikuti kegiatan eskul',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(365,73,'Jika siswa dapat mengikuti kegiatan eskul maka guru menambah jam pelajaran.',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(366,74,'Jika skor mencapai nilai ambang batas, peserta dapat melanjutkan ke tahap SKB',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(367,74,'Jika skor mencapai nilai ambang batas, peserta dapat melanjutkan ke tahap SKD',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(368,74,'Jika peserta dapat melanjutkan ke tahap SKB, skor mencapai nilai ambang batas ',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(369,74,'Jika skor mencapai nilai ambang batas, peserta tidak dapat melanjutkan ke tahap SKB',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(370,74,'Jika peserta dapat melanjutkan ke tahap SKB, skor tidak mencapai nilai ambang batas ',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(371,75,'Upik mungkin membeli sepotong kue',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(372,75,'Upik tidak membeli sepotong kue',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(373,75,'Upik pasti membeli sepotong kue',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(374,75,'Tidak dapat ditarik kesimpulan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(375,75,'Upik membeli sepotong kue',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(376,76,'Langit tidak mendung dan hujan tidak turun',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(377,76,'Anita tidak membawa jas hujan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(378,76,'Anita membawa jas hujan',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(379,76,'Langit tidak mendung',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(380,76,'Hujan tidak turun',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(381,77,'Ahmad ',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(382,77,'Beta',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(383,77,'Conie',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(384,77,'Dody',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(385,77,'Eka',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(386,78,'Esti, Harry, Bowo, Rani, Ica dan Sigit',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(387,78,'Esti, Harry, Bowo, Rani, Ica dan Sigit',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(388,78,'Sigit, Bowo, Ica, Rani, Harry, Esti',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(389,78,'Harry, Rani, Sigit, Esti, Bowo dan Ica',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(390,78,'Harry, Ica, Sigit, Rani, Bowo, dan Esti',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(391,79,'bunga sepatu',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(392,79,'bunga kenanga',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(393,79,'bunga melati',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(394,79,'bunga kamboja',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(395,79,'bunga flamboyan',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(396,80,'Nuri',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(397,80,'Bejo',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(398,80,'Lala',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(399,80,'Andi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(400,80,'Ari',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(401,81,'di depan Andi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(402,81,'di belakang Rita',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(403,81,'di samping Budi',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(404,81,'persis di belakang Susi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(405,81,'diapit oleh susi dan Heru',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(406,82,'3 pos',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(407,82,'4 pos',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(408,82,'5 pos',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(409,82,'6 pos',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(410,82,'7 pos',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(411,83,'Kerajinan P',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(412,83,'Kerajinan O',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(413,83,'Kerajinan K',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(414,83,'Kerajinan L',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(415,83,'Kerajinan M',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(416,84,'Pak Kris',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(417,84,'Pak Reno',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(418,84,'Pak Adam',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(419,84,'Pak Aldo',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(420,84,'Pak Malik',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(421,85,'Lita atau Rika',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(422,85,'Desi atau Viki',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(423,85,'Desi atau Rika',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(424,85,'Viki atau Nono',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(425,85,'Nono atau Mida',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(426,86,'Septi',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(427,86,'Amri',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(428,86,'Eni',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(429,86,'Ita',NULL,0,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(430,86,'Juni',NULL,5,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(581,117,'Meminta warga masyarakat menunggu di tempat tersebut sampai Anda selesai finger print setelah itu Anda mengantarkannya ke loket pelayanan ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(582,117,'Memberitahu secara jelas kepada warga masyarakat tersebut arah loket pelayanan kemudian Anda segera melakukan absensi finger print ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(583,117,'Mengajak warga masyarakat ke tempat absensi finger print sebentar, sambil menanyakan keperluannya kemudian mengantarkannya ke loket pelayanan ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(584,117,'Menyapa warga masyarakat tersebut dan menyuruh mencari pegawai lain kemudian Anda bergegas ke tempat absensi finger print ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(585,117,'Mengantar warga masyarakat tersebut ke pegawai lain yang tidak sibuk kemudian Anda melakukan absensi finger print ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(586,118,'Meminta orang tua murid tersebut menunggu terlebih dahulu sambil menunggu pegawai lain menanganinya ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(587,118,'Mempersilakan orang tua murid masuk kemudian melayani keperluannya sampai benar – benar selesai ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(588,118,'Menjelaskan peraturan dengan sopan ke orang tua murid bahwa tamu tidak bisa dilayani pada saat jam istirahat ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(589,118,'Menolak dengan tegas dan menyuruh orang tua murid tersebut menunggu sampai jam makan siang selesai ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(590,118,'Menyuruh orang tua murid tersebut untuk datang lagi ke sekolah setelah jam makan siang selesai ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(591,119,'Ikut membiarkannya karena hal tersebut bukan merupakan tugas pokok dan fungsi saya ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(592,119,'Sementara mencabut kabel telepon agar tidak mengganggu suasana kantor yang sedang sibuk ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(593,119,'Mengangkat telepon dan mencatat pesan yang disampaikan kemudian diteruskan ke petugas pelayanan ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(594,119,'Meminta pegawai lain yang paling dekat dengan pesawat telepon untuk segera  mengangkatnya ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(595,119,'Mengirim pesan atau WA kepada petugas telepon agar segera kembali ke meja pelayanan ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(596,120,'Meminta pemiliknya untuk membawa kembali hewan ternaknya kemudian segera dimusnahkan ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(597,120,'Menginformasikan kepada pemilik ternak agar segera membuat surat keterangan kesehatan hewan ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(598,120,'Menginformasikan kepada atasan terkait kasus tersebut agar segera ditindaklanjuti dengan tepat ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(599,120,'Langsung memusnahkan hewan tersebut dan menyiapkan ganti rugi untuk pemiliknya agar merasa tidak dirugikan ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(600,120,'Memberitahukan kepada pemilik ternak bahwa hewan tersebut membawa bibit penyakit yang berbahaya ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(601,121,'Meminta bantuan rekan kerja yang lainnya yang tidak sibuk untuk melayani wajib pajak tersebut ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(602,121,'Langsung melayaninya dengan sebaik-baiknya karena wajib pajak tersebut sudah lama menunggu ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(603,121,'Anda akan beristirahat sebentar karena kelelahan setelah itu melayani wajib pajak tersebut sampai selesai ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(604,121,'Memintanya untuk mengumpulkan berkas terlebih dahulu dan untuk pelayanan akan dilakukan esok hari ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(605,121,'Memintanya untuk datang di hari berikutnya karena apabila dalam kondisi lelah maka pelayanan tidak maksimal ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(606,122,'Segera melaporkan kepada atasan adanya kejadian tersebut untuk memperoleh kejelasan ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(607,122,'Segera mencari pegawai yang masih mungkin bisa membantu melayani keperluannya ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(608,122,'Menyambutnya dengan ramah dan melayaninya dengan sebaik- baiknya sesuai keperluannya ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(609,122,'Memintanya dengan sopan untuk datang esok hari karena pelayanan kantor sudah hampir tutup ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(610,122,'Menjelaskan kalau jam pelayanan sudah tutup dan menyarankan agar berkasnya dititipkan dahulu ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(611,123,'Memberikan arahan dan petunjuk jalan ke arah bagian divisi yang seharusnya ia tuju secara jelas ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(612,123,'Meminta tolong kepada rekan yang sedang tidak melakukan pelayanan untuk mengantar ibu tersebut ke divisi yang ia perlukan ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(613,123,'Meminta teman untuk menggantikan tugas Anda kemudian Anda mengantar ibu tersebut ke divisi yang diperlukan ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(614,123,'Memintanya untuk segera ke ruangan divisi yang seharusnya ia tuju karena Anda harus segera melayani antrean yang lain ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(615,123,'Menutup pelayanan di divisi Anda sebentar kemudian mengantarkanya ke divisi yang diperlukannya ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(616,124,'Berpura-pura tidak melihat ibu tersebut karena memang keadaan sedang ramai dan penuh sesak ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(617,124,'Merasa simpati kepada ibu hamil tersebut atas semangatnya ikut mengantre secara tertib ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(618,124,'Meminta orang lain yang duduk di tempat khusus ibu hamil untuk memberikan tempat duduknya ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(619,124,'Membawakan tempat duduk baru sebagai tambahan, khusus untuk ibu hamil tersebut agar tidak berdiri ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(620,124,'Tidak menghiraukan kedaan tersebut kemudian melakukan pekerjaan lainnya yang lebih mendesak ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(621,125,'Mendengarkan keluh kesah masyarakat tersebut mengenai berbagai permasalahan yang dihadapinya ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(622,125,'Menenanyakan kepada masyarakat apakah ada kesulitan saat menyampaikan keluhan secara online ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(623,125,'Menerima keluhan masyarakat sambil menanyakan apakah ada kesulitan saat menyampaikan keluhan secara online ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(624,125,'Menyelesaikan keluhan masyarakat, setelah itu mengajarkan cara menyampaikan keluhan secara online ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(625,125,'Menyelesaikan keluhan masyarakat sembil mengajarkan cara menyampaikan keluhan secara online ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(626,126,'Ikut pergi ke pesta pernikahan sebentar kemudian kembali lagi untuk melakukan pelayanan kantor seperti biasa ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(627,126,'Meminta ijin atasan untuk melakukan pelayanan terlebih dahulu kemudian menyusul ke tempat pesta pernikahan ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(628,126,'Ijin kepada atasan untuk menyelesaikan pelayanan terlebih dahulu sebelum ke acara pesta pernikahan ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(629,126,'Meminta kepada atasan untuk mentutup semua pelayanan karena semua pegawai akan menghadiri acara pesta pernikahan ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(630,126,'Memberikan pengumuman kepada masyarakat di media sosial bahwa untuk sementara kantor tidak membuka layanan ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(631,127,'Țidak menghiraukan permintaan dari tamu tersebut karena kita harus bekerja secara profesional ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(632,127,'Berkonsultasi kepada atasan terkait tindakan pelayanan kepada tamu penting tersebut apakah didahulukan atau menunggu antrean ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(633,127,'Langsung melayani tamu tersebut agar tamu tersebut tidak merasa kecewa dengan kinerja kantor Anda ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(634,127,'Menyarankan tamu tersebut untuk mencari pelayanan ke pegawai lain yang sedang tidak mengerjakan tugas deadline ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(635,127,'Menerima tamu tersebut dengan sopan dan memintanya untuk menunggu sesuai nomor antrean pelayanan ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(636,128,'Merasa tidak terima dengan teguran tamu karena bukan kewenangan tamu ikut menyela pembicaraan pegawai ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(637,128,'Diam saja, kemudian tetap melanjutkan mengerjakan tugas – tugas deadline yang perlu dikerjakan ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(638,128,'Meminta rekan kerja lain untuk membantunya menjelaskan kepada tamu bahwa mereka sedang bekerja ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(639,128,'Meminta rekan kerja lain menggantikan saya untuk melayani tamu tersebut karena Anda sudah tidak respect ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(640,128,'Meminta maaf kepada tamu tersebut kemudian segera melayaninya dengan sebaik- baiknya ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(641,129,'Menungu pegawai lain yang secara sukarela menggantikan rekan kerja yang pingsan tersebut ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(642,129,'Menunggu rekan tersebut sadar dari pingsannya kemudian memintanya bertugas kembali ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(643,129,'Saya akan fokus ke pekerjaan karena menurut saya pekerjaan saya lebih bersifat deadline ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(644,129,'Menyelesaikan tugas terlebih dahulu sampai selesai baru setelah itu menggantikan posisi rekan kerja tersebut ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(645,129,'Meninggalkan tugas yang sedang saya kerjakan dan langsung menggantikan posisi rekan kerja tersebut ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(646,130,'Tetep masuk ke kantor dengan memakai jas hujan agar tidak kebasahan ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(647,130,'Memanggil petugas satpam kantor untuk membantu tamu tersebut ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(648,130,'Bersikap ramah dan berbincang-bincang sambil menemeni tamu tersebut ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(649,130,'Menyapa dan memohon maaf karena tidak bisa memberikan tumpangan ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(650,130,'Menemaninya berteduh dan membawakannya minuman dan minuman hangat ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(651,131,'Memberitahu atasan Anda melalui pesan singkat atau WhatsApp jika ada tamu dari luar kota ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(652,131,'Segera menelepon atasan Anda agar segera kembali ke kantor untuk menemui tamu tersebut ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(653,131,'Menemuinya dan menawarkan bantuan. Jika sifatnya rahasia maka meminta klien tersebut tetap menunggu atasan Anda ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(654,131,'Meminta klien tersebut untuk menunggu sampai atasan Anda kembali ke kantor karena bukan kewenangan saya ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(655,131,'Meminta klien tersebut pulang dahulu agar tidak menunggu sehingga tidak bosan dan lelah ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(656,132,'Bersdiskusi dengan atasan tentang permasalahan tersebut untuk menentukan solusi terbaik ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(657,132,'Berdiskusi dengan rekan kerja lain untuk mengambil keputusan atas permasalahan tersebut ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(658,132,'Memintanya untuk mempertanggung jawabkan kesalahan kepada atasan sehingga menimbulkan efek jera ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(659,132,'Mengeluarkannya dari tim karena dapat mengganggu dan menghambat kinerja tim kedepannya ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(660,132,'Mencari bukti- bukti lain atas kesalahan yang telah diperbuat oleh rekan kerja Anda tersebut ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(661,133,'Menyarankan klien untuk menggunakan baju seadanya saja sehingga lebih mudah dalam penyelenggaraan acara ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(662,133,'Memenuhi semua permintaan klien tetapi dengan syarat ada penambahan harga untuk pengadaan baju dan peralatan lainnya ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(663,133,'Menghubungi rekan wedding organizer dari daerah asal klien untuk membantu dalam mempersiapkan baju dan alat- alat lainnya ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(664,133,'Menyarankan klien untuk menggunakan pakaian adat nasional saat resepsi pernikahan untuk meningkatkan rasa nasionalisme ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(665,133,'Memenuhi semua permintaan klien untuk menggunakan budaya asal klien dalam pernikahan dengan syarat semua baju dan alat dipersiapkan oleh klien sendiri ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(666,134,'Membuat laporan hasil survei berdasarkan data hasil survei tahun lalu karena memang tidak banyak perubahan ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(667,134,'Meminta bantuan beberapa teman dekat yang saya percaya mampu untuk menyelesaikan laporan survei tersebut ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(668,134,'Mengajak petugas pajak yang ada di wilayah tersebut untuk bekerja sama dalam penyelesaian laporan survei ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(669,134,'Melaksanakan survei secara mandiri sesuai perintah atasan dan prosedur instansi kemudian membuat laporannya ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(670,134,'Membuat laporan hasil survei  tanpa harus datang ke wilayah sehingga hasilnya lebih cepat dan saya dapat megerjakan tugas yang lainnya ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(671,135,'Menuju ke sana untuk memperbaikinya dan meminta teman lain untuk menyelesaikan pekerjaan yang sedang Anda kerjakan saat ini ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(672,135,'Menghubungi rekan teknisi yang dekat dengan lokasi kerusakan mesin dan memintanya untuk memperbaikinya ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(673,135,'Segera menuju ke lokasi kerusakan mesin untuk memperbaikinya agar  jam operasional kantor tersebut kembali lancar ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(674,135,'Segera menyelesaikan pekerjaan Anda terlebih dahulu baru menuju ke kantor cabang untuk memperbaiki kerusakan mesin ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(675,135,'Meminta kantor untuk menugaskan teknisi lain yang sedang tidak sibuk untuk memperbaiki kerusakan mesin ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(676,136,'Anda yakin bahwa para anggota tim juga dapat belajar sendiri untuk memahami cara menyelesaikan tugas baru tersebut ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(677,136,'Anda mempelajari tugas tersebut, lalu membagi pengetahuan Anda peroleh kepada anggota tim yang lain ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(678,136,'Meminta bantuan rekan kerja yang paling pandai untuk mempelajari tugas tersebut, kemudian menjelaskannya pada semua anggota tim ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(679,136,'Mengerjakan tugas bersama-sama tim sesuai dengan pemahaman bersama, bila ada kesulitan maka akan dikonsultasikan ke pimpinan ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(680,136,'Pimpinan yang memberikan tugas, sebaiknya menjelaskan terlebih dahulu bagaimana mengerjakan tugas tersebut sebaik- baiknya ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(681,137,'Memberi kesempatan seluas luasnya kepada rekan baru untuk mempelajari sendiri pekerjaannya ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(682,137,'Membagi pekerjaan secara adil dan proposional dan Anda mengerjakan bagian Anda sendiri ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(683,137,'Segera membantu rekan kerja baru Anda untuk menyesuaikan diri dan mempelajari pekerjaannya ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(684,137,'Meminta pindah bagian bersama rekan kerja Anda yang lama karena untuk kemajuan perusahaan ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(685,137,'Meminta kepada atasan supaya tidak memberatkan pekerjaan Anda dengan berpatner dengan rekan baru ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(686,138,'Membagi tugas kepada setiap anggota kelompok yang memungkinkan mereka saling bekerja sama dan berkolaborasi ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(687,138,'Membagi tugas secara adil sesuai dengan latar belakang pendidikannya agar pekerjaan cepat selesai dengan baik ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(688,138,'Membagi tugas yang tidak sesuai dengan latar belakang pendidikannya agar semua anggota kelompok dapat belajar tentang hal-hal baru ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(689,138,'Mengusulkan untuk mengganti anggota kelompok dengan orang-orang yang memiliki latar belakang pendidikan sama ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(690,138,'Membagi tugas secara acak karena menurut Anda setiap anggota kelompok memiliki kemampuan yang sama ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(691,139,'Berusaha secara mandiri menyelesaikan tugas sebaik mungkin dan tidak perlu meminta pertimbangan warga lainnya ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(692,139,'Melaksanan tugas dengan membelanjakan dana seadanya secara terbuka dan transparan tanpa banyak bertanya ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(693,139,'Merencanakan pertemuan dengan warga jika nantinya tidak menemukan solusi terbaik mengenai pendanaan acara ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(694,139,'Membangun dialog dengan warga secara intensif untuk mendapatkan cara bagaimana menambah dana ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(695,139,'Mencertitakan permasalahan kekurangan dana kepada warga agar semua warga kampung mengerti kesulitannya',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(696,140,'Menganggap bahwa warga terlalu memaksakan kehendak kepada dirinya agar tetap menjadi ketua RT ',NULL,2,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(697,140,'Menunjukan sikap kurang bersahabat kepada warga yang telah memilihnya untuk menjadi ketua RT ',NULL,1,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(698,140,'Mengutarakan alasan kesibukannya secara jujur kepada warga berharap warga membatalkan hasil keputusan ',NULL,3,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(699,140,'Meyakinakan diri sendiri agar mampu menjalankan tugas sebaik- baiknya sebagai ketua RT sebagai bentuk keputusan bersama ',NULL,4,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(700,140,'Menerima proses demokrasi yang ada dan aktif meyakinkan warga bahwa mereka bisa mencapai tujuan bersama ',NULL,5,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(701,141,'Bersifat terbuka kepada siapapun yang ingin mengajaknya berlatih musik bersama ',NULL,2,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(702,141,'Menawarkan kepada tetangga untuk berlatih musik bersama di studio yang ia miliki ',NULL,3,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(703,141,'Mengudang teman- temanya untuk berlatih musik bersama di studio yang ia miliki ',NULL,4,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(704,141,'Latihan dan belajar secara intens melalui tayangan youtube atau media sosial lainnya ',NULL,1,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(705,141,'Membentuk grup band dan secara rutin berlatih untuk mengembangkan bakatnya ',NULL,5,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(706,142,'Turun langsung ke tempat usahanya untuk mengerjakan berbagai tugas agar dapat meringankan beban para pekerja ',NULL,1,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(707,142,'Aktif membangun hubungan dengan siapa saja guna mencari peluang – peluang kerja sama agar meringankan beban para pekerja ',NULL,4,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(708,142,'Menerima jika ada tawaran kerja sama yang dapat membantunya mengatasi masalah permintaan pesanan yang membludak ',NULL,2,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(709,142,'Mencari peluang – peluang kerja sama yang dapat membantu meringankan permasalahannya ke berbagi pihak yang dikenal ',NULL,3,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(710,142,'Aktif membangun hubungan dengan relasi baru dengan tetap memperkuat relasi yang telah ada untuk menemukan peluang kerja sama ',NULL,5,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(711,143,'Meminjamkan buku petunjuk tentang cara – cara mendekor ruangan untuk dipelajari dan diterapkan panitia PENSI ',NULL,3,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(712,143,'Membantu teman- temannya di kepanitiaan PENSI untuk medekor ruangan sampai benar – benar siap digunakan ',NULL,5,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(713,143,'Mengajak semua teman – teman untuk membantu panitia PENSI mendekorasi ruangan agar cepat selesai ',NULL,4,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(714,143,'Menunggu guru memberikan kewenangan kepadanya untuk membantu panitia PENSI mendekorasi ruangan ',NULL,2,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(715,143,'Meminta kepada ketua agar dirinya dimasukan ke dalam kepantiaan PENSI sebelum membantu mendekor ruangan',NULL,1,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(716,144,'Memberikan informasi kepada rekan- rekannya untuk membantu mereka menyelesaikan masalah pekerjaan ',NULL,4,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(717,144,'Aktif membantu orang- orang dengan informasi yang dimilikinya untuk membangun jejaring kerja sama yang luas ',NULL,5,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(718,144,'Menggunakan informasi dan keahlian itu untuk dirinya agar kompetensi dan kualitas diri semakin meningkat ',NULL,1,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(719,144,'Memberikan informasi seperlunya saja kepada rekan- rekan yang memang benar – benar membutuhkan informasi tersebut ',NULL,3,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(720,144,'Bila diminta tidak keberatan memberikan informasi kepada rekan -rekannya untuk mengatasi masalah pekerjaan ',NULL,2,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(721,145,'Berkoordinasi dengan ketua unit mahasiwa agar mahsiswa terlibat dalam program tersebut ',NULL,5,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(722,145,'Mempromosikan program tersebut di setiap atau event yang diikuti mahasiswa ',NULL,4,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(723,145,'Mewajibkan kepada seluruh mahasiswa agar membeli produk olahan susu tersebut ',NULL,1,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(724,145,'Memperpanjang waktu pendaftaran bagi mahasiswa yang ingin terlibat dalam program tersebut ',NULL,2,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(725,145,'Mengubah strategi perekrutan mahasiswa misalnya melalui media sosial ',NULL,3,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(726,146,'Menghubungi salah satu teman lainnya setelah mendapat teguran dari panitia hibah penulisan buku ',NULL,2,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(727,146,'Mengundurkan diri dari kompetensi hibah penulisan buku karena ada pekerjaan lainnya yang bersifat deadline ',NULL,1,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(728,146,'Meminta tanggapan teman – teman lainnya agar dapat memberikan masukan cara mencari reviewer ',NULL,4,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(729,146,'Menghubungi teman – teman yang lainnya dan meminta kesediaanya untuk menjadi menjadi reviewer ',NULL,5,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(730,146,'Ketika waktu hibah penulisan sudah deadline, ia akan menjadikan rekan kerja menjadi reviewer',NULL,3,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(731,147,'bela negara',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(732,147,'patriotisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(733,147,'nasionalisme',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(734,147,'rela berkorban',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(735,147,'cinta tanah air',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(736,148,'bela negara',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(737,148,'patriotisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(738,148,'nasionalisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(739,148,'rela berkorban',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(740,148,'cinta tanah air',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(741,149,'bela negara',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(742,149,'patriotisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(743,149,'nasionalisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(744,149,'rela berkorban',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(745,149,'cinta tanah air',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(746,150,'bela negara',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(747,150,'patriotisme',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(748,150,'nasionalisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(749,150,'rela berkorban',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(750,150,'cinta tanah air',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(751,151,'1 dan 3',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(752,151,'2 dan 5',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(753,151,'2 dan 3',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(754,151,'2 dan 4',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(755,151,'4 dan 5',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(756,152,'Kebanggan menjadi tuan rumah acara Konferensi Tingkat Tinggi (KTT) G-20 di Bali',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(757,152,'Memberikan pelayanan terbaik kepada tamu negara selama acara KTT G-20 berlangsung',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(758,152,'Memberikan sambutan terbaik kepada tamu negara dengan keramah tamahan bangsa Indonesia',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(759,152,'Menonjolkan keindahan dan kekayaan Pulau Bali kepada dunia melalui event KTT G-20 di Bali',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(760,152,'Bangga mengenakan baju adat Bali saat menghadiri acara jamuan makan malam di kawasan GWK',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(761,153,'Mengajak anak- anak ke sanggar seni untuk mempelajari berbagai tarian daerah di Indonesia',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(762,153,'Mengajarkan anak bermain alat musik untuk mengiringi lagu kebangsaan Indonesia raya',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(763,153,'Mengajak anggota keluarga untuk mengunjungi pameran barang-barang peninggalan sejarah di museum kota ',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(764,153,'Mengajak anak untuk menerapakan pola makan dan hidup sehat untuk mencegah merebaknya wabah Covid-19',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(765,153,'Memasukan anak ke sekolah negeri dibandingkan sekolah swasta walapun jaraknya jauh',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(766,154,'Keberhasilan organisasi dalam mencapai kemerdekaan Indonesia secara cepat ',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(767,154,'Pentingnya pendidikan dan pengembangan intelektual dalam perjuangan kemerdekaan ',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(768,154,'Perlunya dukungan militer asing dalam perjuangan kemerdekaan bangsa Indonesia',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(769,154,'Pentingnya peran dan dominasi para elit politik dalam memperjuangkan kemerdekaan Indonesia',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(770,154,'Perlunya dukungan sumber daya alam untuk memperkuat rasa nasionalisme di kalangan para pemuda',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(771,155,'Teknologi yang berkembang pesat membuat generasi muda lebih individualis dan kurang peduli pada isu- isu nasional',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(772,155,'Perpecahan sentris antardaerah yang menyebabkan sulitnya membangun rasa persatuan dan kesatuan',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(773,155,'Kurangnya kesadaran akan nilai- nilai nasionalisme di kalangan generasi muda karena pengaruh budaya asing',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(774,155,'Dominasi konten hiburan di media sosial yang mengalihkan perhatian isu- isu kebangsaan',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(775,155,'Kurangnya pendidikan tentang sejarah dan nilai- nilai kebangsaan di kurikulum sekolah ',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(776,156,'Mengadakan dan mempromosikan acara budaya lokal melalui media sosial untuk memperkenalkan kekayaan budaya kepada dunia',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(777,156,'Berpartisipasi dalam kegiatan adat di daerah masing - masing sebagai bentuk penghormatan kepada tradisi',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(778,156,'Menggunakan media sosial untuk menyebarkan konten viral yang relevan dengan kehidupan sehari – hari masyarakat sekitar',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(779,156,'Aktif dalam kegiatan – kegiatan kebudayaan nasional maupun internasional untuk memperkuat identitas bangsa',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(780,156,'Mengikuti upacara bendera untuk menghindari sanksi yang diberikan oleh pihak sekolah atau instansi',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(781,157,'Mengadakan lomba kebersihan antar-RT untuk meningkatkan kebersihan dan kerapihan lingkungan.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(782,157,'Menyelenggarakan diskusi berkelanjutan antar warga mengenai pentingnya persatuan dan kesatuan bangsa.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(783,157,'Mengikuti upacara bendera setiap hari Senin di kantor secara tertib untuk meningkatkan kedisiplinan.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(784,157,'Mengorganisir kegiatan peringatan Hari Kemerdekaan dengan melibatkan seluruh warga masyarakat.',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(785,157,'Mengkritisi penggunaan bahasa asing yang berlebihan dalam kehidupan sehari-hari karena dapat mengurangi rasa nasionalisme.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(786,158,'Mendukung program pemerintah yang dapat mempersatukan masyarakat seperti mengikuti kegiatan gotong royong',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(787,158,'Menggunakan bahasa Indonesia sebagai bahasa resmi namun tetap melestarikan bahasa daerah',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(788,158,'Mendukung perekonomian bangsa dengan mencintai produk – produk asli buatan dalam negeri',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(789,158,'Secara konsisten mengupdate status indahnya objek pariwisata di Indonesia di berbagai media sosial',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(790,158,'Memanfaatkan teknologi secara bijak dan selalu waspada terhadap berbagai tindak kejahatan siber',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(791,159,'Memiliki pemikiran dan pemahaman yang luas mengenai nilai- nilai yang terkandung dalam Pancasila',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(792,159,'Selalu mementingkan kepentingan bangsa dan negara di atas kepentingan pribadinya',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(793,159,'Memiliki jiwa toleransi yang kuat dalam menghargai kemajemukan dan perbedaan bangsa ',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(794,159,'Memiliki keinginan dan kegigihan yang kuat untuk mempertahankan kemerdekaan bangsa dan negara',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(795,159,'Memiliki rasa cinta tanah air dan memberikan pelayanan kepada masyarakat luas secara optimal',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(796,160,'Menciptakan pasar produsen guna mempermudah pemberian layanan kepada masyarakat secara maksimal.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(797,160,'Meningkatkan motivasi konsumen untuk menambah jumlah penghasilan yang dimilikinya agar barang yang diinginkan bisa terpenuhi.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(798,160,'Mengurangi dampak- dampak negatif dari pengangguran dengan medatangkan produk- produk impor.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(799,160,'Membuka lapangan kerja seperti jasa pengantar barang atau kurur sehingga jumlah pengangguran ikut berkurang.',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(800,160,'Membantu pengembangan produk-produk lokal asli buatan Indonesia untuk dapat dipasarkan.',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(801,161,'Integrasi budaya asing melalui berbagai platform digital yang semakin kuat',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(802,161,'Kurangnya kesadaran masyarakat akan pentingnya nilai-nilai kebangsaan',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(803,161,'Penyebaran informasi yang bersifat hoax yang dapat memengaruhi presepsi publik',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(804,161,'Akses tak terbatas terhadap informasi global yang dapat memengaruhi rasa nasionalisme',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(805,161,'Rendahnya efektifitas pengawasan pemerintah dalam pengendalian konten di media sosial',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(806,162,'jujur',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(807,162,'berani',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(808,162,'peduli',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(809,162,'bekerja keras',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(810,162,'tanggung jawab',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(811,163,'berani',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(812,163,'disipilin',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(813,163,'keyakinan',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(814,163,'kerja keras',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(815,163,'profesional',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(816,164,'jujur dalam berbuat',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(817,164,'adil dalam bertindak',NULL,5,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(818,164,'berani mengambil keputusan',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(819,164,'profesionalisme dalam bekerja',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(820,164,'peduli terhadap segala bentuk pelanggaran',NULL,0,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(821,165,'bertanggung jawab terhadap tugas yang diemban',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(822,165,'sederhana meski beliau merupakan seorang bupati',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(823,165,'selalu jujur dalam menjalankan tugas – tugasnya',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(824,165,'mandiri dan tidak bergantung kepada orang lain',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(825,165,'sangat peduli terhadap kesejahteraan warganya',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(826,166,'Etos kerja yang tinggi dalam melaksanakan tanggungjawabnya sebagai negara tuan rumah KTT G-20',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(827,166,'Kemandirian dalam pengambilan keputusan sebagai upaya terlaksananya KKT G-20',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(828,166,'Keadilan dalam memberikan perlakuan kepada seluruh negara – negara anggota G-20',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(829,166,'Keberanian sebagai negara berdaulat yang bebas dari segala bentuk intervensi negara lain',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(830,166,'Kejujuran dalam menjaga kepercayaan negara- negara anggota G-20 yang hadir dalam KKT G-20',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(831,167,'menggunakan fasilitas sesuai aturan',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(832,167,'mengerjakan tugas atasan dengan loyal',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(833,167,'memberikan kemudahan kepada orang yang berjasa',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(834,167,'menagih balas jasa atas sebuah pelayanan yang diberikan',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(835,167,'mengakui kesalahan yang diperbuat oleh rekan kerjanya',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(836,168,'ketidakadilan yang diterima oleh pelaku korupsi',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(837,168,'keberanian pelaku untuk melakukan korupsi',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(838,168,'ketidakjujuran dalam bertindak dan bekerja',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(839,168,'kurangnya sikap kerja keras dalam bekerja',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(840,168,'ketidakpedulian terhadap keadaan orang lain',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(841,169,'tidak mengambil barang orang lain yang bukan haknya tanpa izin',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(842,169,'menyelesaikan segala pekerjaan sesuai dengan tupoksinya masing-masing',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(843,169,'berani mengemukakan pendapat jika memang merasa tidak bersalah',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(844,169,'tidak mencampuradukan masalah keluarga dengan tugas – tugas negara',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(845,169,'peduli dengan anggota keluarga yang sedang mengalami masalah ekonomi',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(846,170,'menunjukkan kepedulian terhadap nasib perempuan indonesia',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(847,170,'menginspirasi perempuan indonesia untuk mendapatkan hak – haknya',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(848,170,'memperjuangkan emansipasi dan kesetaraan bagi wanita indonesia',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(849,170,'mengadvokasi hak- hak perempuan indonesia melalui buku dan tulisannya',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(850,170,'membuka peluang pendidikan bagi perempuan di era kolonial belanda',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(851,171,'mendorong para petani agar terus berjuang',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(852,171,'mendorong rakyat agar melawan Belanda',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(853,171,'berjuang bersama rakyat melawan kolonial',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(854,171,'berani walaupun diancam dan diasingkan',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(855,171,'melakuakan perlawanan kepada Belanda',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(856,172,'selalu datang tepat waktu ke tempat kerja',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(857,172,'hidup sederhana setelah menerima imbalan',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(858,172,'tidak takut menghadapi tantangan kerja',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(859,172,'bekerja sesuai dengan tugas yang diberikan',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(860,172,'berhak bekerja tanpa campur tangan orang lain',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(861,173,'Menuruti permintaan rekan kerja sebagai wujud kesetiakawanan antar teman sekantor.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(862,173,'Melaporkan kejadian tersebut ke atasan secara langsung agar atasan menegur kecurangannya.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(863,173,'Mengingatkan rekan kerja agar tidak melakukan kecurangan dalam mengisi presensi.',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(864,173,'Menolak permintaan rekan kerja dan membiarkan kolom presensinya tetap kosong.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(865,173,'Melaporkan kejadian tersebut ke rekan kerja lainnya agar dikucilkan dalam pergaulan kantor',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(866,174,'Tidak memberikan sejumlah uang ke atasan karena pengeluaran tersebut tidak tercantum dalam RKA.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(867,174,'Tidak memberikan sejumlah uang dan mengingatkan atasan bahwa hal tersebut melanggar aturan.',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(868,174,'Memberikan sejumlah uang dengan pertimbangan uang tersebut digunakan untuk kegiatan kemanusiaan yang medesak.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(869,174,'Memberikan sejumlah uang dengan persyaratan ada kuitansi atau nota pengeluaran sebagai bukti transaksi.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(870,174,'Memberikan sejumlah uang untuk membantu korban bencana alam menggunakan uang pribadi walaupun jumlahnya sangat banyak',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(871,175,'Menjawab pertanyaan sahabatnya seperlunya saja supaya ia tidak bertanya lebih jauh mengenai proyek tersebut.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(872,175,'Tidak menjawab pertanyaan sahabatnya kemudian menjelaskan bahwa proyek tersebut masih bersifat rahasia.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(873,175,'Menolak menjawab pertanyaan kemudian meminta sahabatnya bertanya langsung kepada ayahnya sendiri.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(874,175,'Tidak menjawab dan mengalihkan pembicaraan agar membahas topik yang tidak ada hubungan dengan proyek.',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(875,175,'Menjawab pertanyaan sahabatnya sejelas- jelasnya karena sahabatnya merupakan anak atasannya',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(876,176,'Menolak tawaran tersebut sebab merasa takut terbongkar sehingga dinyatakan gagal dalam seleksi tes CPNS',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(877,176,'Mencoba mengikuti seleksi dengan cara jujur apabila tetap gagal maka terpaksa menerima tawaran tersebut',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(878,176,'Menolaknya dengan tegas karen ingina diterima dengan cara yang jujur sesuai dengan peraturan dan ketentuan.',NULL,5,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(879,176,'Meminta pertimbangan orang tua, keluarga, dan pihak - pihak yang lebih berpengalaman dalam mengikuti tes seleksi CPNS',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(880,176,'Menerima tawaran tersebut karena kesempatan seperti itu tidak akan datang kedua kali di tengah pesaingan yang ketat.',NULL,0,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(881,177,'3',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(882,177,'4',NULL,1,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(883,177,'5',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(884,177,'6',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(885,177,'7',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(886,178,'24',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(887,178,'30',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(888,178,'32',NULL,1,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(889,178,'36',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(890,178,'40',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(891,179,'Anton paling tinggi',NULL,1,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(892,179,'Candra paling tinggi',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(893,179,'Budi paling tinggi',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(894,179,'Anton sama tinggi dengan Candra',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(895,179,'Tidak dapat ditentukan',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(896,180,'20',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(897,180,'25',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(898,180,'30',NULL,1,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(899,180,'35',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(900,180,'40',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(901,181,'Pasif',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(902,181,'Rajin',NULL,1,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(903,181,'Diam',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(904,181,'Lamban',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(905,181,'Tenang',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(906,182,'Semua mawar pasti merah',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(907,182,'Beberapa mawar mungkin merah',NULL,1,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(908,182,'Tidak ada mawar merah',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(909,182,'Semua bunga berwarna merah',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(910,182,'Tidak dapat disimpulkan',NULL,0,'2025-11-07 11:10:49','2025-11-07 11:10:49');
/*!40000 ALTER TABLE `question_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `questions`
--

DROP TABLE IF EXISTS `questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `questions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `subject_id` bigint(20) unsigned DEFAULT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `questions_subject_id_foreign` (`subject_id`),
  CONSTRAINT `questions_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=183 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `questions`
--

LOCK TABLES `questions` WRITE;
/*!40000 ALTER TABLE `questions` DISABLE KEYS */;
INSERT INTO `questions` VALUES
(63,2,'TIU-1-2024','Akar terdiri dari serabut dan tunggang. Memiliki analogi dengan ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(64,2,'TIU-1-2024','Fandi belajar TIU CPNS selama satu bulan. Kalimat yang berpola sama dengan kalimat tersebut adalah….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(65,2,'TIU-1-2024','Hubungan objek pada kalimat “Dian mewarnai gambar dengan menggunakan crayon dan pensil warna”. Setara dengan kalimat ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(66,2,'TIU-1-2024','Kalimat “Susu segar yang dipermentasi dapat diolah menjadi keju dan yogurt”. Setara dengan kalimat ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(67,2,'TIU-1-2024','Semua satpam di perusahaan X mendapatkan intensif harian. Semua peserta arisan adalah satpam di perusahaan X. Simpulan yang tepat dari kedua premis tersebut adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(68,2,'TIU-1-2024','Semua karyawan PT Makmur adalah generasi milenial. Beberapa peserta lomba inovasi adalah karyawan PT Makmur. Simpulan yang tepat dari pernyataan tersebut adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(69,2,'TIU-1-2024','Semua siswa berprestasi akan mendapatkan beasiswa. Jojo adalah siswa yang menadapatan beasiswa. Simpulan dari pernyataan – pernyataan di atas adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(70,2,'TIU-1-2024','Semua buku referensi memiliki kode khusus. Tidak ada buku cerita yang memiliki kode khusus. Simpulan dari kedua premis tersebut adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(71,2,'TIU-1-2024','Beberapa peserta debat adalah mahasiswa Universitas Bangsa. Tidak semua mahasiswa Universitas Bangsa menjadi anggota organisasi kemanusiaan. Konklusi dari premis – premis tersebut adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(72,2,'TIU-1-2024','Premis 1 : Semua lemari yang dipamerkan terbuat dari kayu. Premis 2 : Pengrajin menganggap lemari kayu memiliki nilai keindahan. Premis 3 : Lemari itu tidak terbuat dari kayu Simpulan yang tepat adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(73,2,'TIU-1-2024','Jika guru menambah jam pelajaran maka nilai siswa banyak yang meningkat.  Jika nilai siswa banyak yang meningkat maka siswa dapat mengikuti kegiatan eskul. Simpulan pernyataan tersebut adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(74,2,'TIU-1-2024','Peserta dinyatakan lolos SKD jika skor mencapai nilai ambang batas.  Jika peserta dinyatakan lolos SKD, peserta dapat melanjutkan ke tahap SKB.  Simpulan dari premis- premis tersebut adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(75,2,'TIU-1-2024','Sore ini Upik membeli sepotong kue atau pergi ke pasar buah.  Upik pergi ke pasar buah.  Simpulan yang tepat untuk pernyataan di atas adalah ….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(76,2,'TIU-1-2024','Premis 1 : Anita membawa jas hujan jika langit mendung. Premis 2 : Anita tidak membawa jas hujan atau hujan turun.  Premis 3 : Jalanan akan tergenang jika hujan turun. Premis 4 : Jalanan tidak tergenang air.  Simpulan dari pernyataan di atas adalah….',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(77,2,'TIU-1-2024','Dalam pemilihan ketua kelas VI, perolehan suara Ahmad tidak kurang dari Conie dan tidak lebih dari Eka. Perolehan suara Beta sama dengan Ahmad dan tidak lebih dari Eka. Perolehan suara Dody tidak lebih dari Beta dan kurang dari Conie. Siapakah yang terpilih sebagai ketua kelas?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(78,2,'TIU-1-2024','Rani, Esti, Ica, Sigit, Bowo, dan Harry menonton bola dari anak tangga di stadion. Masing masing berdiri pada anak tangga yang berbeda serta setiap anak tangga memiliki nomor dari satu hingga enam, dari bawah ke atas. Rani berada pada anak tangga keempat, Ica dan Bowo pada anak tangga yang lebih rendah dari anak tangga tempat Esti berdiri. Sigit berdiri pada anak tangga yang lebih rendah daripada anak tangga tempat Ica berdiri. Manakah urutan berdiri yang tepat dari anak tangga paling bawah hingga ke atas?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(79,2,'TIU-1-2024','Bu Mira sedang mengatur pot-pot bunganya dalam satu deret agar mudah menyiramnya. Bunga mawar berada di posisi paling ujung dan dekat dengan kran air sehingga akan disiram pertama kali. Bunga sepatu akan disiram setelah bunga melati dan sebelum flamboyan. Bunga Kenanga akan disiram setelah kamboja dan sebelum melati. Bunga manakah yang disiram terakhir?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(80,2,'TIU-1-2024','Dalam sebuah acara undangan pernikahan terdapat 8 orang tamu yang duduk dalam dua baris pada kedua sisi meja. Andi berada di antara Lala dan Ari dan berhadapan dengan Bejo. Reza berada di sebelah Bejo, sedangkan Ari berada duduk berhadapan dengan Anto dan di antara Andi dan Eko. Jika Nuri duduk di sebelah Anto, siapakah yang berada di antara Reza dan Anto?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(81,2,'TIU-1-2024','Delapan orang remaja masuk ke rumah hantu menggunakan kereta yang terdiri atas dua barisan ke belakang. Rita yang penakut meminta posisi duduk yang bisa bergandengan tangan dengan Susi dan diapit oleh Budi dan Andi yang berada di depan dan belakangnya. Justru Maya dan Dani paling senang kalau berada di depan barisan, berbeda dengan Heru dan Andi yang justru senang posisi paling belakang. Budi mengambil posisi di belakang Dani. Berada di manakah posisi Nina?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(82,2,'TIU-1-2024','Pada waktu liburan sekolah, Wisnu berlibur ke Dufan dan dia mulai berjalan melalui pintu masuk wahana. Pos A dekat pintu masuk yang terhubung dengan Pos B dan Pos C. Setelah ia berajalan, ia melihat bahwa Pos C terhubung dengan Pos B, Pos D, dan Pos E. Kemudian Pos D terhubung dengan Pos G. Sedangkan Pos E terhubung dengan Pos F dan Pos G yang dekat dengan pintu keluar terhubung dengan Pos F. Berapa jumlah maksimal pos wahana yang dapat dilewati Wisnu dalam sekali jalan?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(83,2,'TIU-1-2024','Bu Irma sedang membuat berbagai kerajinan tangan, yaitu kerajinan tangan M, L, K, O, dan P. Setiap kerajinan tangan membutuhkan bahan masing – masing. Kain flanel dibutuhkan pada semua jenis kerajinan tangan, kain rajut tidak dibutuhkan pada kerajinan tangan L dan K, sedangkan kain spandeks hanya dibutuhkan pada kerajinan tangan M dan L. Bu Irma sedang mempersiapkan kain flanel dan kain spandeks. Kerajinan tangan apakah yang akan dibuat Bu Irma?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(84,2,'TIU-1-2024','Di ruang bundar sedang berlangsung rapat yang dihadiri oleh tujuh orang yaitu Pak Malik dan dua lainnya dari divisi pemasaran serta Pak Kris dan satu lainnya dari divisi produksi. Pak Adam dan Pak Ifan dari divisi yang sama dengan Pak Kris memiliki selera berpakaian yang sama yaitu berdasi dan berjas. Pak Malik dan Pak Deni sama-sama dari divisi pemasaran dan sama juga dalam selera berpakaian yaitu menggunakan batik. Pak Aldo dan Pak Kris dari divisi yang berbeda suka berdasi dan berkemeja. Pak Reno memiliki selera berpakaian yang sama dengan Pak Malik. Siapakah yang berasal dari divisi produksi, tetapi mengenakan Batik?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(85,2,'TIU-1-2024','Dalam sebuah acara makan malam, Lita dan 7 orang kawannya duduk mengelilingi meja bundar. Lita duduk tepat berhadapan dengan Viki. Nono berhadapan dengan Rika yang diapit oleh Desi dan Lita. Irma dan Mida duduk bersebelahan. Nono duduk di antara Viki dan Mida. Sita duduk berhadapan dengan Irma. Makanan ditawarkan secara bergiliran dari tangan ke tangan. Dari tangan siapakah Sita akan menerima makanan?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(86,2,'TIU-1-2024','Sebuah restoran memiliki lima juru masak yang andal. Setiap juru masak memiliki keahlian pada satu masakan Asia dan satu masakan Eropa. Hanya salah seorang dari mereka yang ahli dalam membuat masakan China. Ita dan Amri ahli dalam membuat masakan Italia, tetapi tidak menguasai masakan China. Juni tidak menguasai masakan Arab dan Jepang. Eni menguasai masakan Spanyol dan bersama Amri menguasai masakan Arab. Juni dan Septi ahli masakan Prancis, tetapi tidak menguasai masakan Arab. Masakan Jepang dikuasai oleh Ita dan Septi. Siapakah yang menguasai masakan China?',NULL,'2025-11-07 10:21:19','2025-11-07 10:21:19'),
(117,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda adalah pegawai di sebuah instansi pemerintahan. Untuk melaksanakan absensi, kantor Anda menggunakan absensi finger print. Pagi itu Anda bangun agak siang karena malamnya Anda harus bekerja lembur di kantor. Akibatnya Anda hampir terlambat masuk kerja untuk melaksanakan absensi finger print. Pada saat Anda terburu- buru menuju tempat finger print, seorang warga masyarakat menghampiri Anda dan menanyakan loket pelayanan. Bagaimana sikap Anda?',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(118,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda adalah seorang pegawai di sebuah Sekolah Menengah Kejuruan ternama di kota Anda. Suatu hari, saat semua pegawai sedang beristirahat di jam makan siang dan hanya Anda sendiri yang berada di kantor, ada salah seorang orang tua murid yang datang untuk berkonsultasi. Padahal saat itu, Anda masih mempunyai agenda yang lain untuk  diselesaikan. Anda akan….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(119,3,'TKP-1-2024','PELAYANAN PUBLIK : Siang itu, telepon kantor bagian pelayanan berdering tetapi pegawai bagian pelayanan sedang tidak berada di tempat. Padahal banyak pegawai yang berada di sekitarnya tetapi tidak ada yang mengangkat telepon. Sikap Anda….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(120,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda adalah seorang pegawai yang bertugas memantau masuk keluarnya barang di perbatasan negara. Saat ini, Anda sedang ditugaskan di pelabuhan dekat daerah tempat Anda tinggal. Ketika sedang bertugas, Anda mendapati seseorang yang ingin mengirim hewan ternak melalui pelabuhan tetapi tidak memiliki surat kesehatan hewan yang dipersyaratkan. Setelah melalui pemeriksaan yang lebih lanjut, ternyata hewan tersebut membawa bibit penyakit yang berbahaya. Anda akan….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(121,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda ditugaskan oleh atasan untuk melengkapi berkas dan data seorang wajib pajak dengan mengunjungi lokasi wajib pajak tersebut. Kebetulan  lokasi wajib pajak cukup jauh dari kantor sehingga memakan waktu dan tenaga untuk pulang pergi dari kantor. Meskipun begitu Anda tetap kembali ke kantor. Sesampainya di kantor setelah penugasan tersebut, Anda melihat sudah ada wajib pajak lain yang menunggu Anda. Anda akan…',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(122,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda adalah petugas kebersihan di suatu kantor. Saat itu ketika Anda sedang menyapu halaman depan kantor pada pukul 16.45 WIB. Pada saat itu memang kantor sudah akan tutup, seseorang menghampiri Anda dan ia terlihat sangat tergesa-gesa untuk meminta pelayanan, padahal jam pelayanan hanya sampai pukul 16.00 WIB. Yang Anda lakukan…',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(123,3,'TKP-1-2024','PELAYANAN PUBLIK : Kantor Anda adalah kantor yang memiliki banyak divisi. Anda sendiri ditempatkan di divisi pengarsipan data. Setiap divisi yang ada di kantor nenggunakan sistem antrean untuk layanan konsultasi. Hari ini, divisi Anda sedang banyak antrean, dan tiba saatnya seorang ibu yang terlihat kebingungan dan telâh lama mengantre di divisi Anda menerima pelayanan dari Anda. Ketika Anda melayani ibu tersebut, ternyata ibu tersebut salah memilih divisi pelayanan. Yang Anda lakukan….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(124,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda adalah seorang penjaga keamanan di sebuah kantor pemerintah. Siang itu, kantor sedang keadaan ramai dan banyak orang yang sedang mengantre, serta tempat duduk untuk antrean sudah penuh. Di salah satu pojok ruangan, terdapat ibu hamil yang juga sedang mengantre tetapi tidak mendapatkan tempat duduk padahal sudah ada tanda peringatan bahwa ibu hamil, orang difabel, dan lansia diberikan prioritas tempat duduk antrean. Sikap Anda….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(125,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda adalah seorang resepsionis di sebuah kantor pelayanan yang menyediakan konsultasi perizinan. Selama ini, banyak keluhan dari masyarakat terkait pelayanan kantor Anda. Kantor tempat Anda bekerja sebenarnya telah menyediakan fasilitas untuk menyampaikan keluhan secara online. Namun hari ini masih ada warga masyarakat yang datang untuk menyampaikan keluhannya secara langsung. Sikap Anda…',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(126,3,'TKP-1-2024','PELAYANAN PUBLIK : Pada hari kerja, atasan menyuruh untuk menutup pelayanan dan mengajak seluruh pegawai kantor untuk menghadirî pesta pernikahan salah satu mitra bisnisnya. Yang Anda lakukan adalah….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(127,3,'TKP-1-2024','PELAYANAN PUBLIK : Sebagai seorang yang bekerja di bidang pelayanan, sudah menjadi sebuah kebiasaan untuk selalu memberikan pelayanan kepada siapapun. Akan tetapi, saat itu Anda sedang melakukan pelayanan kepada salah satu warga, kemudian datang seorang tamu lagi yang mana tamu tersebut merupakan penyumbang pendapatan terbesar di kantor Anda yang bersikeras ingin dilayani terlebih dahulu. Anda akan….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(128,3,'TKP-1-2024','PELAYANAN PUBLIK : Tono adalah seorang pegawai pelayanan baru di kantor. la memang dikenal suka banyak bicara kepada seluruh rekan kerjanya. Suatu hari ketika sedang melayani tamu di depannya, tanpa ia sadari karena menjadi sebuah kebiasaan, ia pun lebih sering mengabaikan tamu dan lebih banyak ngobrol dengan rekan di sekitarnya. Saat itu juga ia langsung ditegur oleh tamu yang sedang dilayani di depannya. Jika Anda menjadi Tono, sikap Anda….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(129,3,'TKP-1-2024','PELAYANAN PUBLIK : Salah seorang rekan yang harusnya bertugas di loket pelayanan mendadak pingsan karena memaksakan diri tetap bekerja dalam keadaan sakit. Saat itu, Anda juga sedang mengerjakan tugas-tugas kantor. Anda diminta atasan untuk menggantikannya di loket pelayanan. Sikap Anda adalah…',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(130,3,'TKP-1-2024','PELAYANAN PUBLIK : Anda berangkat ke kantor naik kendaraan bermotor roda dua. Tiba-tiba sampai pintu gerbang kantor hujan turun sangat lebat. Di pintu gerbang kantor tersebut ada seorang tamu yang terlihat sedang berteduh karena hujan dan tamu tersebut terlihat tidak membawa payung. Maka tındakan yang Anda lakukan….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(131,3,'TKP-1-2024',' PELAYANAN PUBLIK : Hari ini Anda kedatanagn tamu yang merupakan teman lama atasan Anda. Tersebut ingin menemui atasan Anda. Namun atasan Anda saat ini sedang melakukan sosialisasi mengenai peraturan baru dari pemerintah di kantor Bupati. Maka tindakan yang paling tepat adalah….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(132,3,'TKP-1-2024','JEJARING KERJA : Sebagai lulusan S2 kampus terkemuka di dunia, Anda dipercaya oleh atasan untuk menjadi seorang ketua tim dalam menyelesaikan sebuah pekerjaan penting. Pekeriaan tersebut menuntut Anda dan rekan kerja untuk bekerja secara cepat, cermat, efektif, efisien dan berpegang pada SOP. Namun dalam pelaksanaan pekerjaan tersebut ada seorang anggota tim kerja Anda terbukti telah melakukan kesalahan yang cukup fatal karena tidak berpegang pada SOP yang telah ditetapkan. Bagaimana sikap Anda?',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(133,3,'TKP-1-2024','JEJARING KERJA : Anda adalah seorang wedding organizer yang sudah dikenal mendapatkan testimoni baik di masyarakat. Suatu ketika, Anda mendapatkan klien yang meminta acara pernikahannya dikemas sesuai adat budaya mereka dan Anda merasa sepertinya hal tersebut sulit untuk direalisasikan karena untuk mendapatkan baju dan alat-alat lainnya harus membeli di tempat yang sangat jauh dari tempat tinggal Anda. Yang Anda lakukan...',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(134,3,'TKP-1-2024','JEJARING KERJA : Anda adalah seorang pegawai pajak yang ditempatkan di kantor pusat. Dalam waktu hanya satu bulan, Anda diminta atasan untuk membuat laporan survei dari seluruh wilayah kerja Anda yang sangat luas. Yang akan Anda lakukan….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(135,3,'TKP-1-2024','JEJARING KERJA : Anda adalah seorang teknisi pada sebuah perusahaan teknologi terkemuka. Suatu hari terjadi kerusakan mesin yang sangat vital pada kantor cabang dan harus diselesaikan dengan sangat segera, sedangkan saat itu Anda sedang mengerjakan perbaikan pada mesin di kantor lain yang jaraknya sangat jauh dengan kantor yang mengalami kerusakan mesin. Yang Anda lakukan adalah...',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(136,3,'TKP-1-2024','JEJARING KERJA : Anda dan tim Anda diberikan tugas baru oleh pimpinan, dimana tugas tersebut merupakan tugas yang terbilang baru dan belum pernah Anda kerjakan sebelumnya, begitu pun dengan rekan tim yang lain. Mereka merasa kebingungan dan juga mereka semua belum memahami maksud serta cara mengerjakan tugas baru tersebut. Sikap Anda adalah...',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(137,3,'TKP-1-2024','JEJARING KERJA : Anda adalah seorang pegawai di perusahaan pemerintah. Selama ini Anda memiliki rekan kerja sekaligus sebagai tim yang sudah akrab dengan Anda, baik di pekerjaan maupun di luar pekerjaan. Suatu hari, Anda mengetahui bahwa rekan kerja Anda akan dipindahkan ke bagian lain. Sebagai gantinya, Anda akan mendapatkan rekan kerja baru. Namun setelah beberapa hari bekerja, ternyata rekan kerja baru belum berpengalaman pada bidang pekerjaan yang menjadi tanggung jawab tim. Anda akan…',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(138,3,'TKP-1-2024','JEJARING KERJA : Anda ditunjuk sebagai ketua dalam menyelesaikan sebuah pekerjaan kelompok. Ternyata semua anggota kelompok terdiri dari latar belakang pendidikan yang berbeda-beda. Bagaimana sikap Anda?',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(139,3,'TKP-1-2024','JEJARING KERJA : Andi mendapatkan tugas untuk menjadi ketua dalam acara panggung gembira di kampungnya. Dia membutuhkan berbagai perlengkapan dengan biaya yang besar. Sementara itu, dana yang dimiliki tidak mencukupi. Oleh karena itu sebaiknya Andi….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(140,3,'TKP-1-2024','JEJARING KERJA : Pada saat pemilihan RT, Pak Sabar terpilih menjadi ketua RT. Namun sebenarnya Pak Sabar ingin menolak karena ia sangat sibuk dengan pekerjaan di kantornya, tetapi warga tetap menghendaki Pak Sabar menjadi ketua RT. Menghadapi situasi tersebut, Pak Sabar sebaiknya ….',NULL,'2025-11-07 10:59:51','2025-11-07 10:59:51'),
(141,3,'TKP-1-2024','JEJARING KERJA : Rian bercita-cita menjadi musisi profesional. Orang tua Rian mendukung anaknya sampai membelikan alat musik dan menyediakan studio untuk latihan. Walapun demikian, Rian tetap merasa kesulitan mengembangkan bakat musiknya karena selama ini ia berlatih sendirian. Menurut Anda, apa yang seharusnya Rian lakukan?',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(142,3,'TKP-1-2024','JEJARING KERJA : Andi adalah penyuplai daging ayam untuk beberapa restoran. Namun Andi merasa kesulitan untuk memenuhi permintaan jumlah pesanan dari berbagai restoran yang jumlahnya terus meningkat. Hal tersebut karena sulitnya mencari pekerja yang terampil. Apa yang sebaiknya dilakukan Andi?',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(143,3,'TKP-1-2024','JEJARING KERJA : Sinta memiliki keahlian menata dan mendekorasi ruangan untuk kegiatan pesta. Teman- temannya yang menjadi panitia PENSI di sekolah kesulitan mendekorasi ruangan. Mereka ingin menyewa ahli dekor, tetapi biayanya tidak cukup. Namun Sinta tidak tergabung dalam kepanitiaan PENSI. Apa yang sebaiknya Sinta lakukan?',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(144,3,'TKP-1-2024','JEJARING KERJA : Iwan adalah seorang yang gemar mengumpulkan informasi terkait pekerjaan. Tidak ada prosedur yang tidak diketahuinya. Dia mengetahui banyak informasi penting yang bisa memudahkan pekerjaan orang. Bagaimana sebaiknya sikap Iwan?',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(145,3,'TKP-1-2024','JEJARING KERJA : Fakultas Peternakan mengembangkan usaha penjulan produk olahan susu. Andi selaku direktur dalam kegiatan, ingin melibatkan mahasiswa dalam program ini. Pengumuman sudah dibuat, tetapi tidak ada mahasiswa yang mendaftarkan diri. Apa yang seharusnya Andi lakukan?',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(146,3,'TKP-1-2024','JEJARING KERJA : Anita mengikuti kompetensi hibah penulisan buku. Salah satu syarat yang harus dipenuhi adalah menyediakan dua reviewer eksternal. Anita merasa kesulitan mendapatakan reviewer karena salah satu temannya yang akan menjadi reviewer menyatakan tidak sanggup. Langkah yang sebaiknya Anita lakukan adalah….',NULL,'2025-11-07 10:59:52','2025-11-07 10:59:52'),
(147,1,'TWK-1-2024','Belakangan ini nama Veddriq Leonardo mendadak viral di kalangan warganet Indonesia karena prestasinya memenangkan medali emas pertama bagi Indonesia di ajang Olimpiade Paris 2024. Tak hanya itu, sejarah pun berhasil ia torehkan sebagai atlet pertama di luar cabang olahraga badminton yang memenangkan medali emas di ajang empat tahunan tersebut. Momen kemenangan Veddriq Leonardo semakin mengharukan ketika ia mengumandangkan lagu Indonesia Raya bersama puluhan supporter Indonesia yang menyaksikan final pertandingan panjat tebing nomor speed. Hal yang dilakukan Veddriq Leonardo merupakan perwujudan dari sikap ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(148,1,'TWK-1-2024','Akhir- akhir ini warganet dihebohkan dengan berita salah satu artis sekaligus youtuber terkenal Atta Halilintar. Hal tersebut terjadi lantaran Atta Halilintar terlibat konflik dengan salah satu pemilik stasiun televisi swasta dan sejumlah artis ternama tanah air. Namun dibalik kasusnya, ternyata Atta Halilintar merupakan artis yang sangat gemar makan masakan padang. Hal tersebut merupakan perwujudan dari sikap …',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(149,1,'TWK-1-2024','Pak Yudi adalah seorang dosen mata kuliah Pancasila dan Kewarganegaraan di kampusnya. Minggu depan akan diadakan pelatihan penguatan Pancasila oleh sebuah lembaga pembinaan ideologi. Karena acaranya mendesak, Pak Yudi tidak mendapat anggaran uang transpot dari kampusnya sehingga Pak Yudi memutuskan untuk menggunakan uang pribadinya. Sikap Pak Yudi merupakan bentuk dari perwujudan ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(150,1,'TWK-1-2024','Sesaat setelah gempa 5,6 skala richter mengguncang Cianjur, Jawa Barat, Taufik Anugrah seorang mahasiswa Teknologi Pangan Universitas Pasundan yang juga merupakan anggota Pramuka Peduli Kwarda Jawa Barat tanpa pikir panjang langsung berangkat menuju lokasi bencana. Walaupun menjadi relawan tim SAR adalah pengalaman pertama bagi Taufik Anugrah, ia berhasil menyelamatkan lansia yang terjebak banjir di Perkebunan Cibuni. Selain itu, ia dan kelompiok Tim SAR lainnya juga berhasil mengevakuasi jenazah koraban banjir di daerah Cimanggung. Sikap yang dilakukan Taufik Anugrah mencerminkan ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(151,1,'TWK-1-2024','Perhatikan penerapan nilai-nilai Pancasila berikut ini! 1) Mengembangkan rasa cinta kepada tanah air dan bangsa 2) Tidak bergaya hidup mewah dan menghindari pemborosan  3) Tidak menggunakan hak orang lain serta merugikan kepentingan umum 4) Bangsa Indonesia merasa dirinya sebagai bagian dari seluruh umat manusia 5) Memelihara ketertiban dunia berdasarkan kemerdekaan dan perdamaian abadi.  Perwujudan nilai nasionalisme ditunjukkan oleh nomor …',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(152,1,'TWK-1-2024','Konferensi Tingkat Tinggi G-20 di Bali merupakan pertemuan ke-17 negara – negara yang tergabung dalam kelompok G-20. Pemerintah Indonesia menganggarkan dana sebesar 674 miliar (USD 45 Juta) untuk rangkaian acara tersebut. Untuk pengamanan acara, pemerintah mengerahkan sekitar 10.000 polisi dan 18.000 prajurit, termasuk 6.000 milter dari Kodam IX Udayana yang bermarkas di Bali. Pemerintah memanfaatkan momen ini untuk membangun kembali perekonomian Bali yang sempat menurun pascapademi Covid-19 dengan menonjolkan keindahan dan kekayaan Pulau Bali. Presiden Joko Widodo terlihat mengenakan pakaian adat Bali saat acara jamuan makan malam yang digelar di kawasan GWK pada Selasa 15 November 2022. Perwujudan nasionalisme pada deskripsi tersebut adalah….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(153,1,'TWK-1-2024','Mengembangkan semangat nasionalisme bisa dilakukan di mana saja dan kapan saja. Baik di lingkungan berbangsa dan bernegara, lingkungan masyarakat, lingkungan sekolah, dan lingkungan keluaraga. Di bawah ini penerapan nasionalisme di lingkungan keluarga adalah ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(154,1,'TWK-1-2024','Pada tanggal 20 Mei 1908, Budi Utomo didirikan sebagai organisasi yang bertujuan untuk membangkitkan semangat nasionalisme di kalangan pemuda Indonesia. Pelajaran apa yang kita ambil dari pendirian Budi Utomo terkait dengan nasionalisme?',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(155,1,'TWK-1-2024','Dalam era modern saat ini, apa hambatan utama yang dihadapi generasi muda dalam mewujudkan nasionalisme seperti pada zaman Sumpah Pemuda dahulu?',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(156,1,'TWK-1-2024','Bung Karno menyatakan nasionalisme adalah itikad dan kesadaran rakyat bahwa mereka adalah satu golongan dan satu bangsa yang menimbulkan rasa percaya diri dan ketetapan hati dalam perjuangan kemerdekaan. Dari pemahaman tersebut, perilaku yang paling mencerminkan jiwa nasionalisme di kalangan generasi muda adalah ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(157,1,'TWK-1-2024','Semangat nasionalisme harus dijunjung tinggi oleh seluruh lapisan masyarakat Indonesia. Hal tersebut sangat diperlukan untuk memupuk rasa persatuan dan kesatuan antar elemen masyarakat. Di bawah ini, tindakan yang paling efektif dalam meningkatkan rasa nasionalisme di lingkungan masyarakat adalah...',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(158,1,'TWK-1-2024','Sebagai seorang Aparatur Sipil Negara (ASN), Bu Tika selalu menjunjung nasionalisme dalam menjalankan kehidupannya. Hal tersebut tercermin dari adanya keyakinan Bu Tika untuk menciptakan rasa nasionalisme di antara anggota masyarakat. Wujud nasionalisme yang seharusnya dilakukan Bu Tika adalah ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(159,1,'TWK-1-2024','Sebagai seorang abdi negara, paham nasionalisme sangatlah penting untuk dimiliki. Tidak hanya dalam segi wawasan saja tetapi juga harus bisa mengimplementasikan rasa nasionalisme dalam melaksanakan tugasnya. Oleh karena itu setiap abdi negara seharusnya ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(160,1,'TWK-1-2024','Dewasa ini arus jual beli semakin dipermudah dengan adanya transaksi jual beli online. Hal tersebut diperkuat dengan menjamurnya starup penyedia barang online seperti Shoppe, Tiktok, dan Tokopedia sehingga meningkatkan budaya konsumerisme di kehidupan masyarakat. Namun konsumerisme juga memiliki dampak yang positif. Di bawah ini, bentuk dampak positif dari budaya konsumerisme yang paling efektif dalam meningkatkan nasionalisme adalah…',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(161,1,'TWK-1-2024','Era digital memberikan peluang dan tantangan bagi semangat nasionalisme, termasuk penyebaran propaganda yang dapat memecah belah persatuan bangsa melalui disinformasi. Tantangan utama nasionalisme dalam era digital adalah ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(162,1,'TWK-1-2024','Suatu hari Pak Budi seorang pejabat teras suatu instansi sedang memacu mobilnya menuju Bandara Soekarno-Hatta. Pagi ini, Beliau berencana akan flight ke Medan guna mengikuti rapat dinas. Tiba –tiba ada pengendara sepeda motor yang memotong jalannya. Tabrakan pun tidak bisa dihindarkan. Pemuda yang naik sepeda motor tersebut jatuh dan pingsan. Pak Budi kemudian menelpon ke Medan dan memberitahukan bahwa beliau tidak bisa mengikuti rapat karena ada masalah. Kemudian Pak Budi menolong korban dan membawanya ke rumah sakit. Tindakan Pak Budi menunjukkan integritas dalam kehiduan sehari hari yaitu sikap….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(163,1,'TWK-1-2024','Anita adalah seorang mahasiswa dari salah satu perguruan tinggi swasta di Jakarta. Anita bercita – cita meraih gelar sarjana untuk membanggakan kedua orang tuanya. Ia belajar dengan giat dan tekun serta mengikuti berbagai kegiatan dan bimbingan agar nilai mata kuliah yang ia ambil selalu memuaskan. Selain itu, ia juga aktif mengikuti kegiatan kampus dan menjadi asisten dosen di fakultasnya. Tindakan yang dilakukan Anita sesuai dengan nilai integritas yaitu ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(164,1,'TWK-1-2024','Seorang polisi menilang seorang pengendara mobil yang tidak mengenakan sabuk pengaman. Ternyata yang mengendarai mobil tersebut adalah salah satu anggota keluarganya. Tindakan seorang polisi yang tak padang bulu dalam menindak pelanggaran lalu lintas sesuai dengan nilai integritas ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(165,1,'TWK-1-2024','Seorang pemimpin dapat dijadikan sebagai teladan bagi masyarakatnya. Contohnya Pak Hasan yang merupakan seorang bupati di Kabupaten X. Dalam kesehariannya, Pak Hasan terlihat seperti warga sipil biasa pada umumnya. Beliau juga tak segan untuk terjun langsung ke lapangan untuk berinteraksi dengan warganya. Bahkan saat kunjungan, Pak Hasan sering menggunakan sepeda. Sikap Pak Hasan menunjukkan nilai integritas ….',NULL,'2025-11-07 11:00:03','2025-11-07 11:00:03'),
(166,1,'TWK-1-2024','Konflik dua negara antara Ukraina dan Rusia kini sudah sampai pada konflik perang terbuka. Hal tersebut memberikan dampak yang sangat besar terhadap kondisi dunia saat ini. Tidak hanya itu, beberapa negara mulai menyoroti konflik tersebut termasuk Indonesia. Indonesia sebagai tuan rumah KTT G-20 mulai diintervensi negara- negara NATO agar tidak mengundang Rusia dalam acara tersebut. Namun demikian, Indonesia tetap bersikukuh mengundang Rusia karena statusnya sebagai anggota resmi kelompok G-20. Sebagai negara yang berintegrasi, sikap yang ditunjukkan oleh Indonesia terhadap dunia internasional merupakan perwujudan dari….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(167,1,'TWK-1-2024','Integritas sangat erat kaitannya dengan budaya korupsi. Seseorang yang memiliki integritas tinggi akan menunjukkan perilaku antikorupsi dalam kehidupan sehari- hari baik di lingkungan berbangsa dan bernegara, lingkungan masyarakat, lingkungan sekolah, dan lingkungan keluarga. Berikut ini perilaku yang mengandung nilai integritas adalah ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(168,1,'TWK-1-2024','Salah satu faktor pendorong tindakan korupsi di Indonesia adalah faktor ekonomi. Sebagian oknum yang tertangkap basah melakukan tindak korupsi adalah karena adanya kesempatan dan kebutuhan mendesak yang harus dipenuhi tetapi tidak dibarengi dengan penghasilan yang mencukupi. Merebaknya tindak korupsi di Indonesia merupakan bentuk penyimpangan dari nilai integritas yaitu ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(169,1,'TWK-1-2024','Ir. Soekarno merupakan presiden pertama Republik Indonesia yang dikenal sebagai tokoh yang sangat antikorupsi. Bahkan ketika meninggalkan istana negara, Ir. Soekarno berpesan kepada anggota keluarganya agar tidak membawa barang – barang yang ada di istana. Sikap yang dapat kita implikasikan dari keteladanan Ir. Soekarno tersebut adalah ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(170,1,'TWK-1-2024','R.A Kartini dikenal sebagai tokoh emansipasi wanita yang memperjuangkan kesetaraan perempuan di Indonesia. Melalui bukunya yang berjudul Habis Gelap Terbitlah Terang, R.A Kartini menginspirasi banyak perempuan Indonesia untuk berjuang mendaptakan hak – hak mereka. Tindakan R.A Kartini mencerminkan nilai- nilai integritas karena ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(171,1,'TWK-1-2024','Salah satu tokoh nasional yang gigih memperjuangkan nasib petani di era kolonial penjajahan Belanda adalah Otto Iskandardinata. Perlawanan yang ia lakukan bersama para petani dikenal dengan peristiwa Bandung Kemuning. Walaupun berulang kali mendapat ancaman dari pihak Belanda, tetapi Otto Iskandardinata tetap berjuang demi rakyat sampai akhirnya ia diasingkan ke daerah Digul. Nilai integritas yang dapat kita teladani dari Otto Iskandardinata adalah ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(172,1,'TWK-1-2024','Berdasarkan Pasal 28D Ayat 2 UUD 1945, setiap orang berhak untuk bekerja serta mendapat imbalan dan perlakuan yang layak dalam hubungan kerja. Sikap integritas bagi seorang pegawai/ pekerja yang terkandung dalam pasal tersebut adalah ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(173,1,'TWK-1-2024','Pada suatu pagi di kantor instansi tempat Iwan bekerja, mendadak salah satu rekan kerja menelepon Iwan dan mengabarkan bahwa ia terjebak macet sehingga kemungkinan terlambat masuk kantor. Kemudian rekan kerja tersebut meminta Iwan untuk menandatangani presensinya agar tetap dianggap masuk tepat waktu. Menghadapi situasi tersebut, Apa yang sebaiknya Iwan lakukan sebagai pegawai yang berintegritas tinggi?',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(174,1,'TWK-1-2024','Andi dikenal sebagai pegawai yang dinilai jujur dan memiliki kinerja yang baik dalam bekerja. Suatu saat, Andi dipercaya menjadi bendahara di suatu instansi pemerintahan. Suatu saat atasan Andi meminta sejumlah uang yang akan digunakan untuk kegiatan kemanusiaan yaitu untuk membantu korban bencana alam di lingkungan sekitar. Padahal Andi mengetahui bahwa pengeluaran tersebut tidak tercantum dalam RKA ( Rencana Kegiatan dan Anggaran ). Sikap Andi yang paling tepat berdasarkan prinsip integritas adalah….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(175,1,'TWK-1-2024','Hari ini Anita bersama tim mendapat tugas dari atasan untuk melaksankan rapat dengan pihak luar terkait proyek yang masih dalam proses rencana sehingga harus dirahasiakan. Setelah rapat selesai, Anita memutuskan untuk makan siang dengan sahabatnya yang kebetulan merupakan anak atasan Anita. Saat berbincang – bincang, sahabatnya menanyakan mengenai persoalan proyek yang baru saja Anita bahas dalam rapat. Berdasarkan prinsip integritas, sikap Anita yang paling tepat menghadapi situasi tersebut adalah ….',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(176,1,'TWK-1-2024','Wati merupakan salah satu pelamar seleksi CPNS yang memiliki kemampuan biasa – biasa saja tetapi ingin membahagiakan keluarganya dengan harapan lolos tes seleksi CPNS. Namun Wati sudah berkali – kali gagal lolos seleksi CPNS pada tahun – tahun sebelumnya. Pada pembukaan seleksi CPNS tahun ini, seseorang menawari Wati untuk lolos tes CPNS dengan menggunakan jasa joki dan suap kepada pejabat di salah satu instansi pemerintah dengan syarat membayar sejumlah uang yang cukup besar nilainya. Wati mengetahui bahwa orang tuanya mampu untuk membayar uang yang diminta tersebut. Menurut Anda, apa yang sebaiknya Wati lakukan?',NULL,'2025-11-07 11:00:04','2025-11-07 11:00:04'),
(177,2,'TIU-1-2024','Jika 3x + 7 = 22, maka nilai x adalah ...',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(178,2,'TIU-1-2024','Urutan angka berikut: 2, 4, 8, 16, ... angka berikutnya adalah ...',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(179,2,'TIU-1-2024','Anton lebih tinggi daripada Budi. Budi lebih tinggi daripada Candra. Maka ...',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(180,2,'TIU-1-2024','15% dari 200 adalah ...',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(181,2,'TIU-1-2024','Sinonim kata \'aktif\' adalah ...',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49'),
(182,2,'TIU-1-2024','Jika semua mawar adalah bunga, dan beberapa bunga adalah merah, maka ...',NULL,'2025-11-07 11:10:49','2025-11-07 11:10:49');
/*!40000 ALTER TABLE `questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scheduled_exam_user`
--

DROP TABLE IF EXISTS `scheduled_exam_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_exam_user` (
  `scheduled_exam_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`scheduled_exam_id`,`user_id`),
  KEY `scheduled_exam_user_user_id_foreign` (`user_id`),
  CONSTRAINT `scheduled_exam_user_scheduled_exam_id_foreign` FOREIGN KEY (`scheduled_exam_id`) REFERENCES `scheduled_exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `scheduled_exam_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scheduled_exam_user`
--

LOCK TABLES `scheduled_exam_user` WRITE;
/*!40000 ALTER TABLE `scheduled_exam_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `scheduled_exam_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scheduled_exams`
--

DROP TABLE IF EXISTS `scheduled_exams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_exams` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `exam_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `unique_code` varchar(255) NOT NULL,
  `token` varchar(10) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `status` enum('pending','ongoing','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `scheduled_exams_unique_code_unique` (`unique_code`),
  UNIQUE KEY `scheduled_exams_token_unique` (`token`),
  KEY `scheduled_exams_exam_id_foreign` (`exam_id`),
  CONSTRAINT `scheduled_exams_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scheduled_exams`
--

LOCK TABLES `scheduled_exams` WRITE;
/*!40000 ALTER TABLE `scheduled_exams` DISABLE KEYS */;
INSERT INTO `scheduled_exams` VALUES
(1,1,'SKD Pertemuan 1','SKD-PERTEMUAN-1-202511','AN3RFD','2025-11-05 23:13:00','2025-11-29 21:13:00','ongoing','2025-11-07 14:13:50','2025-11-07 14:13:55');
/*!40000 ALTER TABLE `scheduled_exams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('edVpeDrfCsSdmggL9lhjT6KqxL6xCuLtz1I7964j',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZzRTMnZ6T3pNcmdJZmlPcFlrVDJEdXdBRnB1THhjcXdvRHBmbG9DSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9hcnRpY2xlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==',1762569548),
('h7euAiZOg87QHFAaET9YJKCrNcUQJhpt2QrdxrfD',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoidldQTmVmRkdySks2c3hpM0hWUTl1b3NqY2g4cmlWc0NXbHlvdHBSQyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rZXJhbmphbmciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=',1762570272),
('TMpxQDnHL5r5eD5Zok7s3j7LZMuo0oE9gcbTRamX',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoib05WcXFKcnlyYXpXRVl4WTVSbG9ZR0JVREFDdjllZjRCeUZ3QU10dyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2FydGljbGVzIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9hcnRpY2xlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1762661644),
('vAU4z8sKtcs2e8oTc5O8zUumP9xsyTPQQAVMPS6O',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoibmd2VmtyZEhRemtSTEpTUFAxVDcxa2pHUWhMdW1wcTV4cVZuQnVmUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9xdWVzdGlvbnMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=',1762569548);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `abbreviation` varchar(255) DEFAULT NULL,
  `priority` int(11) NOT NULL DEFAULT 999,
  `passing_grade` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES
(1,'Tes Wawasan Kebangsaan','Tes Wawasan Kebangsaan','TWK',1,65,'2025-11-07 08:19:47','2025-11-07 11:49:40'),
(2,'Tes Intelegensia Umum','Tes Intelegensia Umum','TIU',2,80,'2025-11-07 08:20:31','2025-11-07 11:49:40'),
(3,'Tes Karakteristik Pribadi','Tes Karakteristik Pribadi','TKP',3,166,'2025-11-07 08:21:55','2025-11-07 11:49:40'),
(4,'Tes Kompetensi Teknis','Tes Kompetensi Teknis','Teknis',4,0,'2025-11-07 08:22:37','2025-11-07 11:49:40'),
(5,'Tes Kompetensi Manajerial','Tes Kompetensi Manajerial','Manajerial',5,0,'2025-11-07 08:23:05','2025-11-07 11:49:40'),
(6,'Tes Kompetensi Sosial Kultural','Tes Kompetensi Sosial Kultural','Sosiokul',6,0,'2025-11-07 08:23:33','2025-11-07 11:49:40');
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `test_results`
--

DROP TABLE IF EXISTS `test_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `test_results` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `exam_id` bigint(20) unsigned NOT NULL,
  `scheduled_exam_id` bigint(20) unsigned DEFAULT NULL,
  `started_at` datetime NOT NULL,
  `finished_at` datetime DEFAULT NULL,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `score_breakdown` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`score_breakdown`)),
  `status` enum('ongoing','completed','timeout') NOT NULL DEFAULT 'ongoing',
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answers`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `test_results_user_id_foreign` (`user_id`),
  KEY `test_results_exam_id_foreign` (`exam_id`),
  KEY `test_results_scheduled_exam_id_foreign` (`scheduled_exam_id`),
  CONSTRAINT `test_results_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `test_results_scheduled_exam_id_foreign` FOREIGN KEY (`scheduled_exam_id`) REFERENCES `scheduled_exams` (`id`) ON DELETE SET NULL,
  CONSTRAINT `test_results_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `test_results`
--

LOCK TABLES `test_results` WRITE;
/*!40000 ALTER TABLE `test_results` DISABLE KEYS */;
INSERT INTO `test_results` VALUES
(1,3,1,1,'2025-11-07 21:22:25','2025-11-07 21:24:56','2025-11-07 14:24:56',9.00,'{\"Tes Wawasan Kebangsaan\":{\"score\":0,\"passing_grade\":65},\"Tes Intelegensia Umum\":{\"score\":0,\"passing_grade\":80},\"Tes Karakteristik Pribadi\":{\"score\":9,\"passing_grade\":166}}','completed','{\"147\":{\"answer_id\":731,\"is_flagged\":false},\"148\":{\"answer_id\":null,\"is_flagged\":false},\"149\":{\"answer_id\":null,\"is_flagged\":false},\"150\":{\"answer_id\":null,\"is_flagged\":false},\"151\":{\"answer_id\":null,\"is_flagged\":false},\"152\":{\"answer_id\":null,\"is_flagged\":false},\"153\":{\"answer_id\":null,\"is_flagged\":false},\"154\":{\"answer_id\":null,\"is_flagged\":false},\"155\":{\"answer_id\":null,\"is_flagged\":false},\"156\":{\"answer_id\":null,\"is_flagged\":false},\"157\":{\"answer_id\":null,\"is_flagged\":false},\"158\":{\"answer_id\":null,\"is_flagged\":false},\"159\":{\"answer_id\":null,\"is_flagged\":false},\"160\":{\"answer_id\":null,\"is_flagged\":false},\"161\":{\"answer_id\":null,\"is_flagged\":false},\"162\":{\"answer_id\":null,\"is_flagged\":false},\"163\":{\"answer_id\":null,\"is_flagged\":false},\"164\":{\"answer_id\":null,\"is_flagged\":false},\"165\":{\"answer_id\":null,\"is_flagged\":false},\"166\":{\"answer_id\":null,\"is_flagged\":false},\"167\":{\"answer_id\":null,\"is_flagged\":false},\"168\":{\"answer_id\":null,\"is_flagged\":false},\"169\":{\"answer_id\":null,\"is_flagged\":false},\"170\":{\"answer_id\":null,\"is_flagged\":false},\"171\":{\"answer_id\":null,\"is_flagged\":false},\"172\":{\"answer_id\":null,\"is_flagged\":false},\"173\":{\"answer_id\":null,\"is_flagged\":false},\"174\":{\"answer_id\":null,\"is_flagged\":false},\"175\":{\"answer_id\":null,\"is_flagged\":false},\"176\":{\"answer_id\":null,\"is_flagged\":false},\"63\":{\"answer_id\":null,\"is_flagged\":false},\"64\":{\"answer_id\":null,\"is_flagged\":false},\"65\":{\"answer_id\":null,\"is_flagged\":false},\"66\":{\"answer_id\":null,\"is_flagged\":false},\"67\":{\"answer_id\":null,\"is_flagged\":false},\"68\":{\"answer_id\":null,\"is_flagged\":false},\"69\":{\"answer_id\":null,\"is_flagged\":false},\"70\":{\"answer_id\":null,\"is_flagged\":false},\"71\":{\"answer_id\":null,\"is_flagged\":false},\"72\":{\"answer_id\":null,\"is_flagged\":false},\"73\":{\"answer_id\":null,\"is_flagged\":false},\"74\":{\"answer_id\":null,\"is_flagged\":false},\"75\":{\"answer_id\":null,\"is_flagged\":false},\"76\":{\"answer_id\":null,\"is_flagged\":false},\"77\":{\"answer_id\":null,\"is_flagged\":false},\"78\":{\"answer_id\":null,\"is_flagged\":false},\"79\":{\"answer_id\":null,\"is_flagged\":false},\"80\":{\"answer_id\":null,\"is_flagged\":false},\"81\":{\"answer_id\":null,\"is_flagged\":false},\"82\":{\"answer_id\":null,\"is_flagged\":false},\"83\":{\"answer_id\":null,\"is_flagged\":false},\"84\":{\"answer_id\":null,\"is_flagged\":false},\"85\":{\"answer_id\":null,\"is_flagged\":false},\"86\":{\"answer_id\":null,\"is_flagged\":false},\"177\":{\"answer_id\":null,\"is_flagged\":false},\"178\":{\"answer_id\":null,\"is_flagged\":false},\"179\":{\"answer_id\":null,\"is_flagged\":false},\"180\":{\"answer_id\":null,\"is_flagged\":false},\"181\":{\"answer_id\":null,\"is_flagged\":false},\"182\":{\"answer_id\":null,\"is_flagged\":false},\"117\":{\"answer_id\":581,\"is_flagged\":false},\"118\":{\"answer_id\":589,\"is_flagged\":false},\"119\":{\"answer_id\":594,\"is_flagged\":false},\"120\":{\"answer_id\":null,\"is_flagged\":false},\"121\":{\"answer_id\":null,\"is_flagged\":false},\"122\":{\"answer_id\":null,\"is_flagged\":false},\"123\":{\"answer_id\":null,\"is_flagged\":false},\"124\":{\"answer_id\":null,\"is_flagged\":false},\"125\":{\"answer_id\":null,\"is_flagged\":false},\"126\":{\"answer_id\":null,\"is_flagged\":false},\"127\":{\"answer_id\":null,\"is_flagged\":false},\"128\":{\"answer_id\":null,\"is_flagged\":false},\"129\":{\"answer_id\":null,\"is_flagged\":false},\"130\":{\"answer_id\":null,\"is_flagged\":false},\"131\":{\"answer_id\":null,\"is_flagged\":false},\"132\":{\"answer_id\":null,\"is_flagged\":false},\"133\":{\"answer_id\":null,\"is_flagged\":false},\"134\":{\"answer_id\":null,\"is_flagged\":false},\"135\":{\"answer_id\":null,\"is_flagged\":false},\"136\":{\"answer_id\":null,\"is_flagged\":false},\"137\":{\"answer_id\":null,\"is_flagged\":false},\"138\":{\"answer_id\":null,\"is_flagged\":false},\"139\":{\"answer_id\":null,\"is_flagged\":false},\"140\":{\"answer_id\":null,\"is_flagged\":false},\"141\":{\"answer_id\":null,\"is_flagged\":false},\"142\":{\"answer_id\":null,\"is_flagged\":false},\"143\":{\"answer_id\":null,\"is_flagged\":false},\"144\":{\"answer_id\":null,\"is_flagged\":false},\"145\":{\"answer_id\":null,\"is_flagged\":false},\"146\":{\"answer_id\":null,\"is_flagged\":false}}','2025-11-07 14:22:25','2025-11-08 00:09:55'),
(2,2,1,NULL,'2025-11-08 06:47:42','2025-11-08 06:58:36','2025-11-07 23:51:36',35.00,'{\"Tes Wawasan Kebangsaan\":{\"score\":15,\"passing_grade\":65},\"Tes Intelegensia Umum\":{\"score\":0,\"passing_grade\":80},\"Tes Karakteristik Pribadi\":{\"score\":20,\"passing_grade\":166}}','completed','{\"147\":{\"answer_id\":732,\"is_flagged\":false},\"148\":{\"answer_id\":740,\"is_flagged\":false},\"149\":{\"answer_id\":744,\"is_flagged\":false},\"150\":{\"answer_id\":750,\"is_flagged\":false},\"151\":{\"answer_id\":753,\"is_flagged\":false},\"152\":{\"answer_id\":758,\"is_flagged\":false},\"153\":{\"answer_id\":763,\"is_flagged\":false},\"154\":{\"answer_id\":769,\"is_flagged\":false},\"155\":{\"answer_id\":772,\"is_flagged\":false},\"156\":{\"answer_id\":779,\"is_flagged\":false},\"157\":{\"answer_id\":783,\"is_flagged\":false},\"158\":{\"answer_id\":790,\"is_flagged\":false},\"159\":{\"answer_id\":793,\"is_flagged\":false},\"160\":{\"answer_id\":null,\"is_flagged\":false},\"161\":{\"answer_id\":null,\"is_flagged\":false},\"162\":{\"answer_id\":null,\"is_flagged\":false},\"163\":{\"answer_id\":null,\"is_flagged\":false},\"164\":{\"answer_id\":null,\"is_flagged\":false},\"165\":{\"answer_id\":null,\"is_flagged\":false},\"166\":{\"answer_id\":null,\"is_flagged\":false},\"167\":{\"answer_id\":null,\"is_flagged\":false},\"168\":{\"answer_id\":null,\"is_flagged\":false},\"169\":{\"answer_id\":null,\"is_flagged\":false},\"170\":{\"answer_id\":null,\"is_flagged\":false},\"171\":{\"answer_id\":null,\"is_flagged\":false},\"172\":{\"answer_id\":null,\"is_flagged\":false},\"173\":{\"answer_id\":null,\"is_flagged\":false},\"174\":{\"answer_id\":null,\"is_flagged\":false},\"175\":{\"answer_id\":null,\"is_flagged\":false},\"176\":{\"answer_id\":null,\"is_flagged\":false},\"63\":{\"answer_id\":313,\"is_flagged\":false},\"64\":{\"answer_id\":318,\"is_flagged\":false},\"65\":{\"answer_id\":323,\"is_flagged\":false},\"66\":{\"answer_id\":null,\"is_flagged\":false},\"67\":{\"answer_id\":null,\"is_flagged\":false},\"68\":{\"answer_id\":null,\"is_flagged\":false},\"69\":{\"answer_id\":null,\"is_flagged\":false},\"70\":{\"answer_id\":null,\"is_flagged\":false},\"71\":{\"answer_id\":null,\"is_flagged\":false},\"72\":{\"answer_id\":null,\"is_flagged\":false},\"73\":{\"answer_id\":null,\"is_flagged\":false},\"74\":{\"answer_id\":null,\"is_flagged\":false},\"75\":{\"answer_id\":null,\"is_flagged\":false},\"76\":{\"answer_id\":null,\"is_flagged\":false},\"77\":{\"answer_id\":null,\"is_flagged\":false},\"78\":{\"answer_id\":null,\"is_flagged\":false},\"79\":{\"answer_id\":null,\"is_flagged\":false},\"80\":{\"answer_id\":null,\"is_flagged\":false},\"81\":{\"answer_id\":402,\"is_flagged\":false},\"82\":{\"answer_id\":null,\"is_flagged\":false},\"83\":{\"answer_id\":null,\"is_flagged\":false},\"84\":{\"answer_id\":null,\"is_flagged\":false},\"85\":{\"answer_id\":null,\"is_flagged\":false},\"86\":{\"answer_id\":null,\"is_flagged\":false},\"177\":{\"answer_id\":null,\"is_flagged\":false},\"178\":{\"answer_id\":null,\"is_flagged\":false},\"179\":{\"answer_id\":null,\"is_flagged\":false},\"180\":{\"answer_id\":null,\"is_flagged\":false},\"181\":{\"answer_id\":null,\"is_flagged\":false},\"182\":{\"answer_id\":null,\"is_flagged\":false},\"117\":{\"answer_id\":582,\"is_flagged\":false},\"118\":{\"answer_id\":589,\"is_flagged\":false},\"119\":{\"answer_id\":594,\"is_flagged\":false},\"120\":{\"answer_id\":598,\"is_flagged\":false},\"121\":{\"answer_id\":602,\"is_flagged\":false},\"122\":{\"answer_id\":null,\"is_flagged\":false},\"123\":{\"answer_id\":null,\"is_flagged\":false},\"124\":{\"answer_id\":null,\"is_flagged\":false},\"125\":{\"answer_id\":null,\"is_flagged\":false},\"126\":{\"answer_id\":null,\"is_flagged\":false},\"127\":{\"answer_id\":null,\"is_flagged\":false},\"128\":{\"answer_id\":null,\"is_flagged\":false},\"129\":{\"answer_id\":null,\"is_flagged\":false},\"130\":{\"answer_id\":null,\"is_flagged\":false},\"131\":{\"answer_id\":null,\"is_flagged\":false},\"132\":{\"answer_id\":null,\"is_flagged\":false},\"133\":{\"answer_id\":null,\"is_flagged\":false},\"134\":{\"answer_id\":null,\"is_flagged\":false},\"135\":{\"answer_id\":null,\"is_flagged\":false},\"136\":{\"answer_id\":null,\"is_flagged\":false},\"137\":{\"answer_id\":null,\"is_flagged\":false},\"138\":{\"answer_id\":null,\"is_flagged\":false},\"139\":{\"answer_id\":null,\"is_flagged\":false},\"140\":{\"answer_id\":null,\"is_flagged\":false},\"141\":{\"answer_id\":null,\"is_flagged\":false},\"142\":{\"answer_id\":null,\"is_flagged\":false},\"143\":{\"answer_id\":null,\"is_flagged\":false},\"144\":{\"answer_id\":null,\"is_flagged\":false},\"145\":{\"answer_id\":null,\"is_flagged\":false},\"146\":{\"answer_id\":null,\"is_flagged\":false}}','2025-11-07 23:47:42','2025-11-07 23:58:36'),
(3,2,1,NULL,'2025-11-08 08:34:46','2025-11-08 08:42:19','2025-11-08 01:42:11',24.00,'{\"Tes Wawasan Kebangsaan\":{\"score\":0,\"passing_grade\":65},\"Tes Intelegensia Umum\":{\"score\":5,\"passing_grade\":80},\"Tes Karakteristik Pribadi\":{\"score\":19,\"passing_grade\":166}}','completed','{\"147\":{\"answer_id\":null,\"is_flagged\":false},\"148\":{\"answer_id\":null,\"is_flagged\":false},\"149\":{\"answer_id\":null,\"is_flagged\":false},\"150\":{\"answer_id\":null,\"is_flagged\":false},\"151\":{\"answer_id\":null,\"is_flagged\":false},\"152\":{\"answer_id\":null,\"is_flagged\":false},\"153\":{\"answer_id\":null,\"is_flagged\":false},\"154\":{\"answer_id\":null,\"is_flagged\":false},\"155\":{\"answer_id\":null,\"is_flagged\":false},\"156\":{\"answer_id\":null,\"is_flagged\":false},\"157\":{\"answer_id\":null,\"is_flagged\":false},\"158\":{\"answer_id\":null,\"is_flagged\":false},\"159\":{\"answer_id\":793,\"is_flagged\":false},\"160\":{\"answer_id\":798,\"is_flagged\":false},\"161\":{\"answer_id\":null,\"is_flagged\":false},\"162\":{\"answer_id\":null,\"is_flagged\":false},\"163\":{\"answer_id\":null,\"is_flagged\":false},\"164\":{\"answer_id\":null,\"is_flagged\":false},\"165\":{\"answer_id\":null,\"is_flagged\":false},\"166\":{\"answer_id\":null,\"is_flagged\":false},\"167\":{\"answer_id\":null,\"is_flagged\":false},\"168\":{\"answer_id\":null,\"is_flagged\":false},\"169\":{\"answer_id\":null,\"is_flagged\":false},\"170\":{\"answer_id\":null,\"is_flagged\":false},\"171\":{\"answer_id\":null,\"is_flagged\":false},\"172\":{\"answer_id\":null,\"is_flagged\":false},\"173\":{\"answer_id\":null,\"is_flagged\":false},\"174\":{\"answer_id\":null,\"is_flagged\":false},\"175\":{\"answer_id\":null,\"is_flagged\":false},\"176\":{\"answer_id\":null,\"is_flagged\":false},\"63\":{\"answer_id\":null,\"is_flagged\":false},\"64\":{\"answer_id\":null,\"is_flagged\":false},\"65\":{\"answer_id\":325,\"is_flagged\":false},\"66\":{\"answer_id\":330,\"is_flagged\":false},\"67\":{\"answer_id\":333,\"is_flagged\":false},\"68\":{\"answer_id\":null,\"is_flagged\":false},\"69\":{\"answer_id\":null,\"is_flagged\":false},\"70\":{\"answer_id\":null,\"is_flagged\":false},\"71\":{\"answer_id\":null,\"is_flagged\":false},\"72\":{\"answer_id\":null,\"is_flagged\":false},\"73\":{\"answer_id\":null,\"is_flagged\":false},\"74\":{\"answer_id\":370,\"is_flagged\":false},\"75\":{\"answer_id\":375,\"is_flagged\":false},\"76\":{\"answer_id\":379,\"is_flagged\":false},\"77\":{\"answer_id\":383,\"is_flagged\":false},\"78\":{\"answer_id\":null,\"is_flagged\":false},\"79\":{\"answer_id\":null,\"is_flagged\":false},\"80\":{\"answer_id\":null,\"is_flagged\":false},\"81\":{\"answer_id\":null,\"is_flagged\":false},\"82\":{\"answer_id\":null,\"is_flagged\":false},\"83\":{\"answer_id\":null,\"is_flagged\":false},\"84\":{\"answer_id\":null,\"is_flagged\":false},\"85\":{\"answer_id\":null,\"is_flagged\":false},\"86\":{\"answer_id\":null,\"is_flagged\":false},\"177\":{\"answer_id\":null,\"is_flagged\":false},\"178\":{\"answer_id\":null,\"is_flagged\":false},\"179\":{\"answer_id\":null,\"is_flagged\":false},\"180\":{\"answer_id\":null,\"is_flagged\":false},\"181\":{\"answer_id\":null,\"is_flagged\":false},\"182\":{\"answer_id\":null,\"is_flagged\":false},\"117\":{\"answer_id\":null,\"is_flagged\":false},\"118\":{\"answer_id\":null,\"is_flagged\":false},\"119\":{\"answer_id\":null,\"is_flagged\":false},\"120\":{\"answer_id\":null,\"is_flagged\":false},\"121\":{\"answer_id\":null,\"is_flagged\":false},\"122\":{\"answer_id\":null,\"is_flagged\":false},\"123\":{\"answer_id\":null,\"is_flagged\":false},\"124\":{\"answer_id\":null,\"is_flagged\":false},\"125\":{\"answer_id\":null,\"is_flagged\":false},\"126\":{\"answer_id\":null,\"is_flagged\":false},\"127\":{\"answer_id\":null,\"is_flagged\":false},\"128\":{\"answer_id\":null,\"is_flagged\":false},\"129\":{\"answer_id\":null,\"is_flagged\":false},\"130\":{\"answer_id\":null,\"is_flagged\":false},\"131\":{\"answer_id\":null,\"is_flagged\":false},\"132\":{\"answer_id\":658,\"is_flagged\":false},\"133\":{\"answer_id\":663,\"is_flagged\":false},\"134\":{\"answer_id\":null,\"is_flagged\":false},\"135\":{\"answer_id\":null,\"is_flagged\":false},\"136\":{\"answer_id\":679,\"is_flagged\":false},\"137\":{\"answer_id\":685,\"is_flagged\":false},\"138\":{\"answer_id\":null,\"is_flagged\":false},\"139\":{\"answer_id\":null,\"is_flagged\":false},\"140\":{\"answer_id\":699,\"is_flagged\":false},\"141\":{\"answer_id\":null,\"is_flagged\":false},\"142\":{\"answer_id\":null,\"is_flagged\":false},\"143\":{\"answer_id\":null,\"is_flagged\":false},\"144\":{\"answer_id\":null,\"is_flagged\":false},\"145\":{\"answer_id\":null,\"is_flagged\":false},\"146\":{\"answer_id\":null,\"is_flagged\":false}}','2025-11-08 01:34:46','2025-11-08 01:42:19'),
(4,2,1,NULL,'2025-11-08 09:07:44','2025-11-08 09:31:14','2025-11-08 02:07:58',0.00,'{\"Tes Wawasan Kebangsaan\":{\"score\":0,\"passing_grade\":65},\"Tes Intelegensia Umum\":{\"score\":0,\"passing_grade\":80},\"Tes Karakteristik Pribadi\":{\"score\":0,\"passing_grade\":166}}','completed','{\"147\":{\"answer_id\":732,\"is_flagged\":true},\"148\":{\"answer_id\":null,\"is_flagged\":false},\"149\":{\"answer_id\":null,\"is_flagged\":false},\"150\":{\"answer_id\":null,\"is_flagged\":false},\"151\":{\"answer_id\":null,\"is_flagged\":false},\"152\":{\"answer_id\":null,\"is_flagged\":false},\"153\":{\"answer_id\":null,\"is_flagged\":false},\"154\":{\"answer_id\":null,\"is_flagged\":false},\"155\":{\"answer_id\":null,\"is_flagged\":false},\"156\":{\"answer_id\":null,\"is_flagged\":false},\"157\":{\"answer_id\":null,\"is_flagged\":false},\"158\":{\"answer_id\":null,\"is_flagged\":false},\"159\":{\"answer_id\":null,\"is_flagged\":false},\"160\":{\"answer_id\":null,\"is_flagged\":false},\"161\":{\"answer_id\":null,\"is_flagged\":false},\"162\":{\"answer_id\":null,\"is_flagged\":false},\"163\":{\"answer_id\":null,\"is_flagged\":false},\"164\":{\"answer_id\":null,\"is_flagged\":false},\"165\":{\"answer_id\":null,\"is_flagged\":false},\"166\":{\"answer_id\":null,\"is_flagged\":false},\"167\":{\"answer_id\":null,\"is_flagged\":false},\"168\":{\"answer_id\":null,\"is_flagged\":false},\"169\":{\"answer_id\":null,\"is_flagged\":false},\"170\":{\"answer_id\":null,\"is_flagged\":false},\"171\":{\"answer_id\":null,\"is_flagged\":false},\"172\":{\"answer_id\":null,\"is_flagged\":false},\"173\":{\"answer_id\":null,\"is_flagged\":false},\"174\":{\"answer_id\":null,\"is_flagged\":false},\"175\":{\"answer_id\":null,\"is_flagged\":false},\"176\":{\"answer_id\":null,\"is_flagged\":false},\"63\":{\"answer_id\":null,\"is_flagged\":false},\"64\":{\"answer_id\":null,\"is_flagged\":false},\"65\":{\"answer_id\":null,\"is_flagged\":false},\"66\":{\"answer_id\":null,\"is_flagged\":false},\"67\":{\"answer_id\":null,\"is_flagged\":false},\"68\":{\"answer_id\":null,\"is_flagged\":false},\"69\":{\"answer_id\":null,\"is_flagged\":false},\"70\":{\"answer_id\":null,\"is_flagged\":false},\"71\":{\"answer_id\":null,\"is_flagged\":false},\"72\":{\"answer_id\":null,\"is_flagged\":false},\"73\":{\"answer_id\":null,\"is_flagged\":false},\"74\":{\"answer_id\":null,\"is_flagged\":false},\"75\":{\"answer_id\":null,\"is_flagged\":false},\"76\":{\"answer_id\":null,\"is_flagged\":false},\"77\":{\"answer_id\":null,\"is_flagged\":false},\"78\":{\"answer_id\":null,\"is_flagged\":false},\"79\":{\"answer_id\":null,\"is_flagged\":false},\"80\":{\"answer_id\":null,\"is_flagged\":false},\"81\":{\"answer_id\":null,\"is_flagged\":false},\"82\":{\"answer_id\":null,\"is_flagged\":false},\"83\":{\"answer_id\":null,\"is_flagged\":false},\"84\":{\"answer_id\":null,\"is_flagged\":false},\"85\":{\"answer_id\":null,\"is_flagged\":false},\"86\":{\"answer_id\":null,\"is_flagged\":false},\"177\":{\"answer_id\":null,\"is_flagged\":false},\"178\":{\"answer_id\":null,\"is_flagged\":false},\"179\":{\"answer_id\":null,\"is_flagged\":false},\"180\":{\"answer_id\":null,\"is_flagged\":false},\"181\":{\"answer_id\":null,\"is_flagged\":false},\"182\":{\"answer_id\":null,\"is_flagged\":false},\"117\":{\"answer_id\":null,\"is_flagged\":false},\"118\":{\"answer_id\":null,\"is_flagged\":false},\"119\":{\"answer_id\":null,\"is_flagged\":false},\"120\":{\"answer_id\":null,\"is_flagged\":false},\"121\":{\"answer_id\":null,\"is_flagged\":false},\"122\":{\"answer_id\":null,\"is_flagged\":false},\"123\":{\"answer_id\":null,\"is_flagged\":false},\"124\":{\"answer_id\":null,\"is_flagged\":false},\"125\":{\"answer_id\":null,\"is_flagged\":false},\"126\":{\"answer_id\":null,\"is_flagged\":false},\"127\":{\"answer_id\":null,\"is_flagged\":false},\"128\":{\"answer_id\":null,\"is_flagged\":false},\"129\":{\"answer_id\":null,\"is_flagged\":false},\"130\":{\"answer_id\":null,\"is_flagged\":false},\"131\":{\"answer_id\":null,\"is_flagged\":false},\"132\":{\"answer_id\":null,\"is_flagged\":false},\"133\":{\"answer_id\":null,\"is_flagged\":false},\"134\":{\"answer_id\":null,\"is_flagged\":false},\"135\":{\"answer_id\":null,\"is_flagged\":false},\"136\":{\"answer_id\":null,\"is_flagged\":false},\"137\":{\"answer_id\":null,\"is_flagged\":false},\"138\":{\"answer_id\":null,\"is_flagged\":false},\"139\":{\"answer_id\":null,\"is_flagged\":false},\"140\":{\"answer_id\":null,\"is_flagged\":false},\"141\":{\"answer_id\":null,\"is_flagged\":false},\"142\":{\"answer_id\":null,\"is_flagged\":false},\"143\":{\"answer_id\":null,\"is_flagged\":false},\"144\":{\"answer_id\":null,\"is_flagged\":false},\"145\":{\"answer_id\":null,\"is_flagged\":false},\"146\":{\"answer_id\":null,\"is_flagged\":false}}','2025-11-08 02:07:44','2025-11-08 02:31:14');
/*!40000 ALTER TABLE `test_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `verification_code_expires_at` timestamp NULL DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Sutrisno','sutrisno5216@guru.smp.belajar.id','user',NULL,'$2y$12$QOFYnBfzsnychL3zYdh9Ke0ROWaaNO01Vcx0WUOMaYz1Is8mLC4Ti',NULL,NULL,'082227799114','Jln bendung Manganti',NULL,'2025-11-07 08:01:43','2025-11-07 08:10:00'),
(2,'Sutrisno','sutrisnoetseul@gmail.com','user','2025-11-07 08:13:16','$2y$12$uRJoTxVApT6BaYad08JttuSPHxe3JjzzXmQxbIa21D2Jq4bcYhJ8W',NULL,NULL,'082227799114','Jln bendung Manganti',NULL,'2025-11-07 08:11:38','2025-11-08 00:55:10'),
(3,'Admin Excellent','bimbelexcellent@gmail.com','admin','2025-11-07 08:16:55','$2y$12$S14XGggOE8jd1UoIJH9O/ObKygoGVc2mhFHas12iHyFTS6WSX3iJ2',NULL,NULL,NULL,NULL,NULL,'2025-11-07 08:16:55','2025-11-07 08:16:55');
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

-- Dump completed on 2025-11-09 22:28:44
