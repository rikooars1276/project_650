-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_650rikoo
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dosen` (
  `nik` char(7) NOT NULL,
  `namaDosen` varchar(35) DEFAULT NULL,
  PRIMARY KEY (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dosen`
--

LOCK TABLES `dosen` WRITE;
/*!40000 ALTER TABLE `dosen` DISABLE KEYS */;
INSERT INTO `dosen` VALUES ('20E0001','Prof. Dr. Budi Santoso'),('20E0002','Andi Wijaya, M.Kom'),('20E0003','Maria Susanti, M.T'),('20E0004','Daniel Hartono, M.Cs'),('20E0005','Agustinus Prasetyo, M.Kom'),('21E0006','Stefani Kusuma, M.Kom'),('21E0007','Rudi Hermawan, M.T'),('21E0008','Lukas Adi Nugroho, M.Kom'),('21E0009','Yohanes Saputra, M.Kom'),('22E0010','Clara Natalia, M.Cs'),('22E0011','Hendra Gunawan, M.T'),('22E0012','Felicia Tanoto, M.Kom'),('23E0013','Bambang Setiawan, M.Kom'),('23E0014','Cynthia Angelina, M.Cs'),('24E0015','Jonathan Halim, M.T');
/*!40000 ALTER TABLE `dosen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal`
--

DROP TABLE IF EXISTS `jadwal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jadwal` (
  `jadwalId` int(11) NOT NULL AUTO_INCREMENT,
  `hari` varchar(6) DEFAULT NULL,
  `waktu` char(11) DEFAULT '07:30-10:00',
  `kodeMk` char(6) DEFAULT NULL,
  `grup` char(1) DEFAULT 'A',
  `nik` char(7) DEFAULT NULL,
  `ruang` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`jadwalId`),
  KEY `FK_MatakuliahJadwal` (`kodeMk`),
  KEY `FK_DosenJadwal` (`nik`),
  CONSTRAINT `FK_DosenJadwal` FOREIGN KEY (`nik`) REFERENCES `dosen` (`nik`) ON UPDATE CASCADE,
  CONSTRAINT `FK_MatakuliahJadwal` FOREIGN KEY (`kodeMk`) REFERENCES `matakuliah` (`kodeMk`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal`
--

LOCK TABLES `jadwal` WRITE;
/*!40000 ALTER TABLE `jadwal` DISABLE KEYS */;
INSERT INTO `jadwal` VALUES (1,'Senin','07:30-10:00','MDSI01','A','20E0001','Gedung Agape Lab A'),(2,'Senin','07:30-10:00','TPSI13','A','20E0002','Gedung Agape Lab B'),(3,'Senin','07:30-10:00','PKSI31','A','20E0003','Ruang C.3.8.'),(4,'Senin','07:30-10:00','PBSI41','A','20E0004','Ruang C.3.9.'),(5,'Senin','07:30-10:00','MDSI02','B','20E0005','Ruang D.2.2.'),(6,'Senin','10:30-13:00','MDSI03','A','21E0006','Gedung Agape Lab A'),(7,'Senin','10:30-13:00','TPSI14','A','21E0007','Gedung Agape Lab B'),(8,'Senin','10:30-13:00','PKSI32','A','21E0008','Ruang C.3.8.'),(9,'Senin','10:30-13:00','PBSI42','A','21E0009','Ruang C.3.9.'),(10,'Senin','10:30-13:00','MDSI04','B','22E0010','Ruang D.3.1.'),(11,'Selasa','07:30-10:00','MDSI05','A','22E0011','Gedung Agape Lab A'),(12,'Selasa','07:30-10:00','TPSI15','A','22E0012','Gedung Agape Lab B'),(13,'Selasa','07:30-10:00','PKSI33','A','23E0013','Ruang C.3.8.'),(14,'Selasa','07:30-10:00','PBSI43','A','23E0014','Ruang C.3.9.'),(15,'Selasa','07:30-10:00','MDSI06','B','24E0015','Ruang D.2.2.'),(16,'Selasa','10:30-13:00','MDSI07','A','20E0001','Gedung Agape Lab A'),(17,'Selasa','10:30-13:00','TPSI16','A','20E0002','Gedung Agape Lab B'),(18,'Selasa','10:30-13:00','PKSI34','A','20E0003','Ruang C.3.8.'),(19,'Selasa','10:30-13:00','PBSI44','A','20E0004','Ruang C.3.9.'),(20,'Selasa','10:30-13:00','MDSI08','B','20E0005','Ruang D.3.1.'),(21,'Rabu','07:30-10:00','MDSI09','A','21E0006','Gedung Agape Lab A'),(22,'Rabu','07:30-10:00','TPSI17','A','21E0007','Gedung Agape Lab B'),(23,'Rabu','07:30-10:00','PKSI35','A','21E0008','Ruang C.3.8.'),(24,'Rabu','07:30-10:00','PBSI45','A','21E0009','Ruang C.3.9.'),(25,'Rabu','07:30-10:00','MDSI10','B','22E0010','Ruang D.2.2.'),(26,'Rabu','10:30-13:00','MDSI11','A','22E0011','Gedung Agape Lab A'),(27,'Rabu','10:30-13:00','TPSI18','A','22E0012','Gedung Agape Lab B'),(28,'Rabu','10:30-13:00','PKSI36','A','23E0013','Ruang C.3.8.'),(29,'Rabu','10:30-13:00','PBSI46','A','23E0014','Ruang C.3.9.'),(30,'Rabu','10:30-13:00','MDSI12','B','24E0015','Ruang D.3.1.'),(31,'Kamis','07:30-10:00','TPSI19','A','20E0001','Gedung Agape Lab A'),(32,'Kamis','07:30-10:00','TPSI20','A','20E0002','Gedung Agape Lab B'),(33,'Kamis','07:30-10:00','PKSI37','A','20E0003','Ruang C.3.8.'),(34,'Kamis','07:30-10:00','PBSI47','A','20E0004','Ruang C.3.9.'),(35,'Kamis','07:30-10:00','TPSI21','B','20E0005','Ruang D.2.2.'),(36,'Kamis','10:30-13:00','TPSI22','A','21E0006','Gedung Agape Lab A'),(37,'Kamis','10:30-13:00','TPSI23','A','21E0007','Gedung Agape Lab B'),(38,'Kamis','10:30-13:00','PKSI38','A','21E0008','Ruang C.3.8.'),(39,'Kamis','10:30-13:00','PBSI48','A','21E0009','Ruang C.3.9.'),(40,'Kamis','10:30-13:00','TPSI24','B','22E0010','Ruang D.3.1.'),(41,'Jumat','07:30-10:00','TPSI25','A','22E0011','Gedung Agape Lab A'),(42,'Jumat','07:30-10:00','TPSI26','A','22E0012','Gedung Agape Lab B'),(43,'Jumat','07:30-10:00','PKSI39','A','23E0013','Ruang C.3.8.'),(44,'Jumat','07:30-10:00','PBSI49','A','23E0014','Ruang C.3.9.'),(45,'Jumat','07:30-10:00','TPSI27','B','24E0015','Ruang D.2.2.'),(46,'Jumat','10:30-13:00','TPSI28','A','20E0001','Gedung Agape Lab A'),(47,'Jumat','10:30-13:00','TPSI29','A','20E0002','Gedung Agape Lab B'),(48,'Jumat','10:30-13:00','PKSI40','A','20E0003','Ruang C.3.8.'),(49,'Jumat','10:30-13:00','PBSI50','A','20E0004','Ruang C.3.9.'),(50,'Jumat','10:30-13:00','TPSI30','B','20E0005','Ruang D.3.1.');
/*!40000 ALTER TABLE `jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `krskhs`
--

DROP TABLE IF EXISTS `krskhs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `krskhs` (
  `idKrs` int(11) NOT NULL AUTO_INCREMENT,
  `noReg` int(11) DEFAULT NULL,
  `jadwalId` int(11) DEFAULT NULL,
  `nilai` char(2) DEFAULT NULL,
  PRIMARY KEY (`idKrs`),
  KEY `FK_RegistrasiKrskhs` (`noReg`),
  KEY `FK_JadwalKrskhs` (`jadwalId`),
  CONSTRAINT `FK_JadwalKrskhs` FOREIGN KEY (`jadwalId`) REFERENCES `jadwal` (`jadwalId`) ON UPDATE CASCADE,
  CONSTRAINT `FK_RegistrasiKrskhs` FOREIGN KEY (`noReg`) REFERENCES `registrasi` (`noReg`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `krskhs`
--

LOCK TABLES `krskhs` WRITE;
/*!40000 ALTER TABLE `krskhs` DISABLE KEYS */;
/*!40000 ALTER TABLE `krskhs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mahasiswa` (
  `nim` char(8) NOT NULL,
  `nama` varchar(35) NOT NULL,
  `kota` varchar(25) NOT NULL DEFAULT 'Yogyakarta',
  `prodi` varchar(50) DEFAULT NULL,
  `hobi` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mahasiswa`
--

LOCK TABLES `mahasiswa` WRITE;
/*!40000 ALTER TABLE `mahasiswa` DISABLE KEYS */;
INSERT INTO `mahasiswa` VALUES ('72220001','Andi Saputra','Yogyakarta',NULL,NULL,NULL),('72220002','Budi Hartono','Solo',NULL,NULL,NULL),('72220003','Citra Lestari','Semarang',NULL,NULL,NULL),('72220004','Dewi Anggraini','Magelang',NULL,NULL,NULL),('72220005','Eko Prasetyo','Klaten',NULL,NULL,NULL),('72230006','Fajar Nugroho','Purwokerto',NULL,NULL,NULL),('72230007','Gina Marlina','Yogyakarta',NULL,NULL,NULL),('72230008','Hendra Wijaya','Surabaya',NULL,NULL,NULL),('72230009','Intan Permata','Madiun',NULL,NULL,NULL),('72230010','Joko Susilo','Bantul',NULL,NULL,NULL),('72240011','Kevin Gunawan','Semarang',NULL,NULL,NULL),('72240012','Lidia Natalia','Salatiga',NULL,NULL,NULL),('72240013','Michael Jonathan','Jakarta',NULL,NULL,NULL),('72240014','Nadia Putri','Bandung',NULL,NULL,NULL),('72240015','Oscar Pradana','Yogyakarta',NULL,NULL,NULL),('72240016','Putri Maharani','Klaten',NULL,NULL,NULL),('72240017','Rizky Maulana','Purworejo',NULL,NULL,NULL),('72240018','Stefani Kusuma','Solo',NULL,NULL,NULL),('72240019','Thomas Wijaya','Magelang',NULL,NULL,NULL),('72240020','Uli Natalia','Semarang',NULL,NULL,NULL),('72250021','Vincent Halim','Jakarta',NULL,NULL,NULL),('72250022','Wahyu Saputro','Yogyakarta',NULL,NULL,NULL),('72250023','Xavier Jonathan','Surabaya',NULL,NULL,NULL),('72250024','Yessica Angelina','Bandung',NULL,NULL,NULL),('72250025','Zefanya Christian','Salatiga',NULL,NULL,NULL);
/*!40000 ALTER TABLE `mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `matakuliah`
--

DROP TABLE IF EXISTS `matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `matakuliah` (
  `kodeMk` char(6) NOT NULL,
  `namaMk` varchar(40) DEFAULT NULL,
  `sks` int(11) DEFAULT NULL,
  PRIMARY KEY (`kodeMk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `matakuliah`
--

LOCK TABLES `matakuliah` WRITE;
/*!40000 ALTER TABLE `matakuliah` DISABLE KEYS */;
INSERT INTO `matakuliah` VALUES ('MDSI01','Pengantar Teknologi Informasi',2),('MDSI02','Dasar Pemrograman',3),('MDSI03','Algoritma dan Struktur Data',3),('MDSI04','Matematika Diskrit',3),('MDSI05','Statistika Dasar',2),('MDSI06','Logika Informatika',2),('MDSI07','Basis Data Dasar',3),('MDSI08','Sistem Digital',2),('MDSI09','Arsitektur Komputer',2),('MDSI10','Etika Profesi TI',2),('MDSI11','Bahasa Inggris Teknologi',2),('MDSI12','Kalkulus Informatika',3),('PBSI41','Technopreneurship',2),('PBSI42','Desain UI/UX',2),('PBSI43','Fotografi Digital',2),('PBSI44','Multimedia Interaktif',2),('PBSI45','Video Editing',2),('PBSI46','Public Speaking Teknologi',2),('PBSI47','Digital Marketing',2),('PBSI48','Penulisan Ilmiah',2),('PBSI49','Kepemimpinan Digital',2),('PBSI50','Manajemen Startup',2),('PKSI31','Business Intelligence',3),('PKSI32','Enterprise Resource Planning',3),('PKSI33','Sistem Pendukung Keputusan',3),('PKSI34','Audit Sistem Informasi',3),('PKSI35','Forensik Digital',3),('PKSI36','Analisis Media Sosial',2),('PKSI37','Blockchain Technology',2),('PKSI38','Pemrograman Game',3),('PKSI39','Augmented Reality',3),('PKSI40','Virtual Reality',3),('TPSI13','Pemrograman Web',3),('TPSI14','Pemrograman Berorientasi Objek',3),('TPSI15','Pemrograman Mobile',3),('TPSI16','Framework Web',3),('TPSI17','Rekayasa Perangkat Lunak',3),('TPSI18','Sistem Operasi',3),('TPSI19','Jaringan Komputer',3),('TPSI20','Cloud Computing',3),('TPSI21','Internet of Things',3),('TPSI22','Keamanan Sistem Informasi',3),('TPSI23','Manajemen Proyek TI',2),('TPSI24','Interaksi Manusia dan Komputer',2),('TPSI25','Data Mining',3),('TPSI26','Kecerdasan Buatan',3),('TPSI27','Komputasi Visual',2),('TPSI28','Big Data Analytics',3),('TPSI29','Machine Learning',3),('TPSI30','DevOps dan Deployment',2);
/*!40000 ALTER TABLE `matakuliah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'admin','Admin Biro Akademik','$2y$10$aWt4iA5h5Aq4U2noGBNVFujWCUIR9C1LMEMxK73HSIeqV4GHpHqxK','biro_akademik','2026-12-13 10:07:31'),(2,'20E0001','Prof. Dr. Budi Santoso','$2y$10$0l3UM1MSHUi8Vx/7IqhIMOMhuCawb51saM6ERyUi6PdtiAlRMtxiu','dosen','2026-12-13 10:07:31'),(3,'20E0002','Andi Wijaya, M.Kom','$2y$10$lL5F07F9SlPfssYj3sQb1ujUhL2S5CjLHIQ4ZKeXL83xIZlmBKoR2','dosen','2026-12-13 10:07:31'),(4,'20E0003','Maria Susanti, M.T','$2y$10$HswHqImA6fILFJd7mbrL6eeJe9QqcLiK5WtqmVx7Gx/kPVFRDjBay','dosen','2026-12-13 10:07:31'),(5,'20E0004','Daniel Hartono, M.Cs','$2y$10$zGnOJzzjyvYR30h/xCsP2.tCN8lu4.ZgZ1ND8VlmLEV3AyOgQTNqm','dosen','2026-12-13 10:07:31'),(6,'20E0005','Agustinus Prasetyo, M.Kom','$2y$10$ii7tnrB.OkVRFdsAOvjvVeN5NYiDY9VJvCoCXQ9V/I9m7YXx4/oFK','dosen','2026-12-13 10:07:31'),(7,'21E0006','Stefani Kusuma, M.Kom','$2y$10$7DUf3D3f5sQxWdbbfssY9uGvOy3ISI9jo/6DRgjOmlh8d0xgqc77a','dosen','2026-12-13 10:07:31'),(8,'21E0007','Rudi Hermawan, M.T','$2y$10$wtYEDeD6q.2XUe7rLkAgtOCv6p2hJRORxPMy2qIBcUvXHNFwwRnu2','dosen','2026-12-13 10:07:31'),(9,'21E0008','Lukas Adi Nugroho, M.Kom','$2y$10$TM9ll1mgdoKNsN4mwhPwle83dNIyA2dQdZURMaD5NikVaQRdGogF6','dosen','2026-12-13 10:07:31'),(10,'21E0009','Yohanes Saputra, M.Kom','$2y$10$qcWQr9Jm7dIPK/qE72t4n.g1kmcgDmgkPmGO1WySPcZAR9H/C3zVm','dosen','2026-12-13 10:07:31'),(11,'22E0010','Clara Natalia, M.Cs','$2y$10$LP5kCLkDmK7FsIThkuFOye8tUjI3RfFCSCHsfQBFh9PbFpbs/ZY6e','dosen','2026-12-13 10:07:31'),(12,'22E0011','Hendra Gunawan, M.T','$2y$10$XLwDzlpHF9ir33NyXHrWqu7HbJNbFnP2wif/b5c.Ar5bgcXxCrRAm','dosen','2026-12-13 10:07:31'),(13,'22E0012','Felicia Tanoto, M.Kom','$2y$10$om2bDqIe/NL6kL8b1ivP5.S5kfCT2CAdDx3Vhp8kxXvJUKs3bLNSS','dosen','2026-12-13 10:07:31'),(14,'23E0013','Bambang Setiawan, M.Kom','$2y$10$pFJ4ZpA39FCCpWdrORdLA.ykF2xEx2Bm1bGpMdUYtv9jEtWid8Mc2','dosen','2026-12-13 10:07:32'),(15,'23E0014','Cynthia Angelina, M.Cs','$2y$10$kXfOKFavF705GAxmzmUMHufUl9tLce61AbF4o8E80npirpG2chmuG','dosen','2026-12-13 10:07:32'),(16,'24E0015','Jonathan Halim, M.T','$2y$10$BSo6z..gxTVsOOSyPckYlunW0EHJlZQy2dYin795plmweuMYs1/XO','dosen','2026-12-13 10:07:32'),(17,'72220001','Andi Saputra','$2y$10$/zo3pMSlb5qhZGELCas.FurDBqG3JUnQiRU.d7PatmJGr8.ZKqQH6','mahasiswa','2026-12-13 10:07:32'),(18,'72220002','Budi Hartono','$2y$10$dGxAlgPhXt4EtBmWYR1RE.oUO9dfGiXMn3kBDIxDURI33CsWGboUm','mahasiswa','2026-12-13 10:07:32'),(19,'72220003','Citra Lestari','$2y$10$yk4n2H2lubiPeBFFcQK0A.9.ZnPjDD0qEH9p56wkZuy.58J1wNwbe','mahasiswa','2026-12-13 10:07:32'),(20,'72220004','Dewi Anggraini','$2y$10$nyUX1Nram.HXZaoXM8ZVdupID3/h2eSFYUdCku7s/DLa0fGruEZhe','mahasiswa','2026-12-13 10:07:32'),(21,'72220005','Eko Prasetyo','$2y$10$w/M3m9UoRTinvZwq.FDvwe9A3TPA/2VmNLfE/EzfINI5xHFxjLKqK','mahasiswa','2026-12-13 10:07:32'),(22,'72230006','Fajar Nugroho','$2y$10$bwc2sa/A9LcRQVsJlSFvL.FBpqsFV0pZ3Fm6wSAaPe2KhYapU6ywW','mahasiswa','2026-12-13 10:07:32'),(23,'72230007','Gina Marlina','$2y$10$hp0LDIDRgZsC39v.cgjY1.hw9XQ1NoniMLPtSspi1hjqe9s6huT.W','mahasiswa','2026-12-13 10:07:32'),(24,'72230008','Hendra Wijaya','$2y$10$UPMUO/r23L9AhSIAGGuwReU3L74kiUvELAg35U76rMZ8C6SaHUVA6','mahasiswa','2026-12-13 10:07:32'),(25,'72230009','Intan Permata','$2y$10$rq8M3gU/uYjKquz3VtQXfO5fyDPYqRh8uPcZ49A5KSeNiF44BlozC','mahasiswa','2026-12-13 10:07:32'),(26,'72230010','Joko Susilo','$2y$10$d6l8wh41xkxqxPmMBWhsUukaVV4n8Pwx0nuEfMsg/.TW.HgQo0R0i','mahasiswa','2026-12-13 10:07:32'),(27,'72240011','Kevin Gunawan','$2y$10$u1ts3QbpXZHUCLMo4uK7y.EpIRoq0bSNaChSuBqwVqGuGJsr6zZLq','mahasiswa','2026-12-13 10:07:32'),(28,'72240012','Lidia Natalia','$2y$10$QYKA8jXQaTLxrptOqPBh4eRGCdOqV5NcwuH4CT3j1rO17FztBK/Pe','mahasiswa','2026-12-13 10:07:32'),(29,'72240013','Michael Jonathan','$2y$10$RG1s1b31268I4mPVdHbBZ.QPqmyfh4isvdW6j7MHK0BnRxrc1qLci','mahasiswa','2026-12-13 10:07:33'),(30,'72240014','Nadia Putri','$2y$10$pdF8LTXojq699DV2FNc4NewMAGqU8d32kca65XTmluvMwvecOQmSu','mahasiswa','2026-12-13 10:07:33'),(31,'72240015','Oscar Pradana','$2y$10$xwyJedbsIzq2rqr295dWKuepCTurfIoL/kkZSaShXqD2IrscEGdHS','mahasiswa','2026-12-13 10:07:33'),(32,'72240016','Putri Maharani','$2y$10$TxtMDCyutcrPL9H2vjKqW.bG3SOmp/QNlkDmpUk/L2KlGO2.yYjK6','mahasiswa','2026-12-13 10:07:33'),(33,'72240017','Rizky Maulana','$2y$10$WZHczlfh2zZpeUNBxYbokeofzqPkRQx2miDoIxBX1mqtcSaic/FkK','mahasiswa','2026-12-13 10:07:33'),(34,'72240018','Stefani Kusuma','$2y$10$WawjA1SiIFOU01wcLGsLBuTPoMbzt7mJIEt/DQrD2eI.xts.57cU2','mahasiswa','2026-12-13 10:07:33'),(35,'72240019','Thomas Wijaya','$2y$10$1hwHA7n9yHFCyolG12FskOiTWn6SPxAktAK3pUk2xO7HrocXLfop.','mahasiswa','2026-12-13 10:07:33'),(36,'72240020','Uli Natalia','$2y$10$yR5jwO00JmexYNghVA5ykuVvnzSRAXD5e8Gut5LCzX4weYdUx4G5y','mahasiswa','2026-12-13 10:07:33'),(37,'72250021','Vincent Halim','$2y$10$IOeHXNgKMbP5wLcjVAh8bOzpV/MQqMyYk2VganfWiRP3y2gGM53rW','mahasiswa','2026-12-13 10:07:33'),(38,'72250022','Wahyu Saputro','$2y$10$2..Xroj37V3bwpaV4A/wuOgzn5GPxmKpMeJn2Gt01FXQVKEXiyGly','mahasiswa','2026-12-13 10:07:33'),(39,'72250023','Xavier Jonathan','$2y$10$59WuaqXVvU66kZDadViXE.LS0E6oYOa0C2Uk16.y29/6.3AwAP.uO','mahasiswa','2026-12-13 10:07:33'),(40,'72250024','Yessica Angelina','$2y$10$zevF/TZ9ujH6UrW833Dhnun2xjYFJa8rij8lQbqvjd0d1QKFsMuRm','mahasiswa','2026-12-13 10:07:33'),(41,'72250025','Zefanya Christian','$2y$10$Kkn730QMuClvj./JjpBdb./0pJufyyI/2xITsJHGiMnUdMX24af.W','mahasiswa','2026-12-13 10:07:33');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registrasi`
--

DROP TABLE IF EXISTS `registrasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `registrasi` (
  `noReg` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date DEFAULT NULL,
  `nim` char(8) DEFAULT NULL,
  PRIMARY KEY (`noReg`),
  KEY `FK_MahasiswaRegistrasi` (`nim`),
  CONSTRAINT `FK_MahasiswaRegistrasi` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registrasi`
--

LOCK TABLES `registrasi` WRITE;
/*!40000 ALTER TABLE `registrasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `registrasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `view_jadwal`
--

DROP TABLE IF EXISTS `view_jadwal`;
/*!50001 DROP VIEW IF EXISTS `view_jadwal`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `view_jadwal` AS SELECT
 1 AS `jadwalId`,
  1 AS `hari`,
  1 AS `waktu`,
  1 AS `kodeMk`,
  1 AS `namaMk`,
  1 AS `sks`,
  1 AS `grup`,
  1 AS `nik`,
  1 AS `namaDosen`,
  1 AS `ruang` */;
SET character_set_client = @saved_cs_client;

--
-- Final view structure for view `view_jadwal`
--

/*!50001 DROP VIEW IF EXISTS `view_jadwal`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50001 VIEW `view_jadwal` AS select `j`.`jadwalId` AS `jadwalId`,`j`.`hari` AS `hari`,`j`.`waktu` AS `waktu`,`j`.`kodeMk` AS `kodeMk`,`m`.`namaMk` AS `namaMk`,`m`.`sks` AS `sks`,`j`.`grup` AS `grup`,`j`.`nik` AS `nik`,`d`.`namaDosen` AS `namaDosen`,`j`.`ruang` AS `ruang` from ((`jadwal` `j` join `matakuliah` `m` on(`j`.`kodeMk` = `m`.`kodeMk`)) join `dosen` `d` on(`j`.`nik` = `d`.`nik`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 17:07:56
