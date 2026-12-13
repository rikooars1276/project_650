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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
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
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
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

-- Dump completed on 2026-12-13 17:07:30
