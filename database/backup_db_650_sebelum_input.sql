-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_650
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
INSERT INTO `dosen` VALUES ('20E0001','Prof. Dr. Budi Santoso'),('20E0002','Andi Wijaya, M.Kom'),('21E0003','Maria Susanti, M.T'),('21E0004','Daniel Hartono, M.Cs'),('22E0005','Agustinus Prasetyo, M.Kom');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal`
--

LOCK TABLES `jadwal` WRITE;
/*!40000 ALTER TABLE `jadwal` DISABLE KEYS */;
INSERT INTO `jadwal` VALUES (1,'Senin','07:30-10:00','MDSI01','A','20E0001','Lab A'),(2,'Senin','10:30-13:00','TPSI13','A','20E0002','Lab B'),(3,'Selasa','07:30-10:00','MDSI02','A','21E0003','Lab A'),(4,'Selasa','10:30-13:00','TPSI14','A','21E0004','Lab B'),(5,'Rabu','07:30-10:00','MDSI03','A','22E0005','C.3.8'),(6,'Rabu','10:30-13:00','TPSI17','A','20E0001','C.3.9');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `krskhs`
--

LOCK TABLES `krskhs` WRITE;
/*!40000 ALTER TABLE `krskhs` DISABLE KEYS */;
INSERT INTO `krskhs` VALUES (1,1,1,'A'),(2,1,2,'B+'),(3,2,1,NULL),(4,2,3,NULL),(5,3,2,'A-');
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
INSERT INTO `mahasiswa` VALUES ('72220001','Andi Saputra','Yogyakarta','Sistem Informasi','Coding PHP, Membaca Buku',NULL),('72220002','Budi Hartono','Solo','Informatika','Ngobrol Dengan AI',NULL),('72220003','Citra Lestari','Semarang','Sistem Informasi',NULL,NULL),('72230004','Dewi Anggraini','Magelang','Informatika','Membaca Buku',NULL),('72230005','Eko Prasetyo','Klaten','Sistem Informasi',NULL,NULL),('72230650','Natanael Rikoo Arisandi','Yogyakarta','Sistem Informasi','Coding PHP',NULL),('72240006','Fajar Nugroho','Purwokerto','Informatika',NULL,NULL),('72240007','Gina Marlina','Yogyakarta','Sistem Informasi','Ngobrol Dengan AI, Membaca Buku',NULL);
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
INSERT INTO `matakuliah` VALUES ('MDSI01','Pengantar Teknologi Informasi',2),('MDSI02','Dasar Pemrograman',3),('MDSI03','Algoritma dan Struktur Data',3),('TPSI13','Pemrograman Web',3),('TPSI14','Pemrograman Berorientasi Objek',3),('TPSI17','Rekayasa Perangkat Lunak',3);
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'biro','Admin Biro Akademik','$2y$10$mo0oO5vewzuG/X62/4bdX.jPsbEnJ7Kr8Hj0Vv5J1TL8RUqVGXhLW','biro_akademik','2026-12-07 12:17:30'),(2,'20E0001','Prof. Dr. Budi Santoso','$2y$10$IUUIua9VbE7i3cjTjME6PuYcLXbnU6x5Fx0UWhFZJr3EcW.yWlD7a','dosen','2026-12-07 12:17:30'),(3,'72220001','Andi Saputra','$2y$10$9gJiBo8LtleepPxak4IuCOKEI8OsGByfazBYb0yo251OusyBDirmq','mahasiswa','2026-12-07 12:17:30'),(4,'admin','Admin Biro Akademik','$2y$10$8s3H89Vw/ryel/41bpJKu.n4QZrRvS31i2zrh8/fK1i0HiYMPs/W2','biro_akademik','2026-12-13 09:52:17');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registrasi`
--

LOCK TABLES `registrasi` WRITE;
/*!40000 ALTER TABLE `registrasi` DISABLE KEYS */;
INSERT INTO `registrasi` VALUES (1,'2026-09-01','72220001'),(2,'2026-09-01','72230650'),(3,'2026-09-02','72220002');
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

-- Dump completed on 2026-12-13 16:59:04
