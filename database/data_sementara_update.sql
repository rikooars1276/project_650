-- DATA SEMENTARA + UPDATE untuk db_650rikoo
-- Data yang belum ada DITAMBAH, data yang sudah ada DIPERBARUI sesuai modul.
-- JANGAN dijalankan di db_650: jadwalId 1-6 di sana berisi kelas lain yang sudah punya KRS.

-- Betulkan NIK dosen yang salah (FK ON UPDATE CASCADE ikut mengubah jadwal)
UPDATE IGNORE dosen SET nik = '20E0003' WHERE nik = '21E0003';
UPDATE IGNORE dosen SET nik = '20E0004' WHERE nik = '21E0004';
UPDATE IGNORE dosen SET nik = '20E0005' WHERE nik = '22E0005';

INSERT INTO dosen (nik, namaDosen) VALUES
('20E0001', 'Prof. Dr. Budi Santoso'),
('20E0002', 'Andi Wijaya, M.Kom'),
('20E0003', 'Maria Susanti, M.T'),
('20E0004', 'Daniel Hartono, M.Cs'),
('20E0005', 'Agustinus Prasetyo, M.Kom'),
('21E0006', 'Stefani Kusuma, M.Kom'),
('21E0007', 'Rudi Hermawan, M.T'),
('21E0008', 'Lukas Adi Nugroho, M.Kom'),
('21E0009', 'Yohanes Saputra, M.Kom'),
('22E0010', 'Clara Natalia, M.Cs'),
('22E0011', 'Hendra Gunawan, M.T'),
('22E0012', 'Felicia Tanoto, M.Kom'),
('23E0013', 'Bambang Setiawan, M.Kom'),
('23E0014', 'Cynthia Angelina, M.Cs'),
('24E0015', 'Jonathan Halim, M.T')
ON DUPLICATE KEY UPDATE namaDosen = VALUES(namaDosen);

INSERT INTO mahasiswa (nim, nama, kota) VALUES
('72220001', 'Andi Saputra', 'Yogyakarta'),
('72220002', 'Budi Hartono', 'Solo'),
('72220003', 'Citra Lestari', 'Semarang'),
('72220004', 'Dewi Anggraini', 'Magelang'),
('72220005', 'Eko Prasetyo', 'Klaten'),
('72230006', 'Fajar Nugroho', 'Purwokerto'),
('72230007', 'Gina Marlina', 'Yogyakarta'),
('72230008', 'Hendra Wijaya', 'Surabaya'),
('72230009', 'Intan Permata', 'Madiun'),
('72230010', 'Joko Susilo', 'Bantul'),
('72240011', 'Kevin Gunawan', 'Semarang'),
('72240012', 'Lidia Natalia', 'Salatiga'),
('72240013', 'Michael Jonathan', 'Jakarta'),
('72240014', 'Nadia Putri', 'Bandung'),
('72240015', 'Oscar Pradana', 'Yogyakarta'),
('72240016', 'Putri Maharani', 'Klaten'),
('72240017', 'Rizky Maulana', 'Purworejo'),
('72240018', 'Stefani Kusuma', 'Solo'),
('72240019', 'Thomas Wijaya', 'Magelang'),
('72240020', 'Uli Natalia', 'Semarang'),
('72250021', 'Vincent Halim', 'Jakarta'),
('72250022', 'Wahyu Saputro', 'Yogyakarta'),
('72250023', 'Xavier Jonathan', 'Surabaya'),
('72250024', 'Yessica Angelina', 'Bandung'),
('72250025', 'Zefanya Christian', 'Salatiga')
ON DUPLICATE KEY UPDATE nama = VALUES(nama), kota = VALUES(kota);

INSERT INTO matakuliah (kodeMk, namaMk, sks) VALUES
-- Matakuliah Dasar (MD)
('MDSI01', 'Pengantar Teknologi Informasi', 2),
('MDSI02', 'Dasar Pemrograman', 3),
('MDSI03', 'Algoritma dan Struktur Data', 3),
('MDSI04', 'Matematika Diskrit', 3),
('MDSI05', 'Statistika Dasar', 2),
('MDSI06', 'Logika Informatika', 2),
('MDSI07', 'Basis Data Dasar', 3),
('MDSI08', 'Sistem Digital', 2),
('MDSI09', 'Arsitektur Komputer', 2),
('MDSI10', 'Etika Profesi TI', 2),
('MDSI11', 'Bahasa Inggris Teknologi', 2),
('MDSI12', 'Kalkulus Informatika', 3),
-- Teknologi dan Pemrograman (TP)
('TPSI13', 'Pemrograman Web', 3),
('TPSI14', 'Pemrograman Berorientasi Objek', 3),
('TPSI15', 'Pemrograman Mobile', 3),
('TPSI16', 'Framework Web', 3),
('TPSI17', 'Rekayasa Perangkat Lunak', 3),
('TPSI18', 'Sistem Operasi', 3),
('TPSI19', 'Jaringan Komputer', 3),
('TPSI20', 'Cloud Computing', 3),
('TPSI21', 'Internet of Things', 3),
('TPSI22', 'Keamanan Sistem Informasi', 3),
('TPSI23', 'Manajemen Proyek TI', 2),
('TPSI24', 'Interaksi Manusia dan Komputer', 2),
('TPSI25', 'Data Mining', 3),
('TPSI26', 'Kecerdasan Buatan', 3),
('TPSI27', 'Komputasi Visual', 2),
('TPSI28', 'Big Data Analytics', 3),
('TPSI29', 'Machine Learning', 3),
('TPSI30', 'DevOps dan Deployment', 2),
-- Pilihan Konsentrasi (PK)
('PKSI31', 'Business Intelligence', 3),
('PKSI32', 'Enterprise Resource Planning', 3),
('PKSI33', 'Sistem Pendukung Keputusan', 3),
('PKSI34', 'Audit Sistem Informasi', 3),
('PKSI35', 'Forensik Digital', 3),
('PKSI36', 'Analisis Media Sosial', 2),
('PKSI37', 'Blockchain Technology', 2),
('PKSI38', 'Pemrograman Game', 3),
('PKSI39', 'Augmented Reality', 3),
('PKSI40', 'Virtual Reality', 3),
-- Pilihan Bebas (PB)
('PBSI41', 'Technopreneurship', 2),
('PBSI42', 'Desain UI/UX', 2),
('PBSI43', 'Fotografi Digital', 2),
('PBSI44', 'Multimedia Interaktif', 2),
('PBSI45', 'Video Editing', 2),
('PBSI46', 'Public Speaking Teknologi', 2),
('PBSI47', 'Digital Marketing', 2),
('PBSI48', 'Penulisan Ilmiah', 2),
('PBSI49', 'Kepemimpinan Digital', 2),
('PBSI50', 'Manajemen Startup', 2)
ON DUPLICATE KEY UPDATE namaMk = VALUES(namaMk), sks = VALUES(sks);

INSERT INTO jadwal
(jadwalId, hari, waktu, kodeMk, grup, nik, ruang)
VALUES
-- ================= SENIN =================
(1, 'Senin','07:30-10:00','MDSI01','A','20E0001','Gedung Agape Lab A'),
(2, 'Senin','07:30-10:00','TPSI13','A','20E0002','Gedung Agape Lab B'),
(3, 'Senin','07:30-10:00','PKSI31','A','20E0003','Ruang C.3.8.'),
(4, 'Senin','07:30-10:00','PBSI41','A','20E0004','Ruang C.3.9.'),
(5, 'Senin','07:30-10:00','MDSI02','B','20E0005','Ruang D.2.2.'),
(6, 'Senin','10:30-13:00','MDSI03','A','21E0006','Gedung Agape Lab A'),
(7, 'Senin','10:30-13:00','TPSI14','A','21E0007','Gedung Agape Lab B'),
(8, 'Senin','10:30-13:00','PKSI32','A','21E0008','Ruang C.3.8.'),
(9, 'Senin','10:30-13:00','PBSI42','A','21E0009','Ruang C.3.9.'),
(10, 'Senin','10:30-13:00','MDSI04','B','22E0010','Ruang D.3.1.'),
-- ================= SELASA =================
(11, 'Selasa','07:30-10:00','MDSI05','A','22E0011','Gedung Agape Lab A'),
(12, 'Selasa','07:30-10:00','TPSI15','A','22E0012','Gedung Agape Lab B'),
(13, 'Selasa','07:30-10:00','PKSI33','A','23E0013','Ruang C.3.8.'),
(14, 'Selasa','07:30-10:00','PBSI43','A','23E0014','Ruang C.3.9.'),
(15, 'Selasa','07:30-10:00','MDSI06','B','24E0015','Ruang D.2.2.'),
(16, 'Selasa','10:30-13:00','MDSI07','A','20E0001','Gedung Agape Lab A'),
(17, 'Selasa','10:30-13:00','TPSI16','A','20E0002','Gedung Agape Lab B'),
(18, 'Selasa','10:30-13:00','PKSI34','A','20E0003','Ruang C.3.8.'),
(19, 'Selasa','10:30-13:00','PBSI44','A','20E0004','Ruang C.3.9.'),
(20, 'Selasa','10:30-13:00','MDSI08','B','20E0005','Ruang D.3.1.'),
-- ================= RABU =================
(21, 'Rabu','07:30-10:00','MDSI09','A','21E0006','Gedung Agape Lab A'),
(22, 'Rabu','07:30-10:00','TPSI17','A','21E0007','Gedung Agape Lab B'),
(23, 'Rabu','07:30-10:00','PKSI35','A','21E0008','Ruang C.3.8.'),
(24, 'Rabu','07:30-10:00','PBSI45','A','21E0009','Ruang C.3.9.'),
(25, 'Rabu','07:30-10:00','MDSI10','B','22E0010','Ruang D.2.2.'),
(26, 'Rabu','10:30-13:00','MDSI11','A','22E0011','Gedung Agape Lab A'),
(27, 'Rabu','10:30-13:00','TPSI18','A','22E0012','Gedung Agape Lab B'),
(28, 'Rabu','10:30-13:00','PKSI36','A','23E0013','Ruang C.3.8.'),
(29, 'Rabu','10:30-13:00','PBSI46','A','23E0014','Ruang C.3.9.'),
(30, 'Rabu','10:30-13:00','MDSI12','B','24E0015','Ruang D.3.1.'),
-- ================= KAMIS =================
(31, 'Kamis','07:30-10:00','TPSI19','A','20E0001','Gedung Agape Lab A'),
(32, 'Kamis','07:30-10:00','TPSI20','A','20E0002','Gedung Agape Lab B'),
(33, 'Kamis','07:30-10:00','PKSI37','A','20E0003','Ruang C.3.8.'),
(34, 'Kamis','07:30-10:00','PBSI47','A','20E0004','Ruang C.3.9.'),
(35, 'Kamis','07:30-10:00','TPSI21','B','20E0005','Ruang D.2.2.'),
(36, 'Kamis','10:30-13:00','TPSI22','A','21E0006','Gedung Agape Lab A'),
(37, 'Kamis','10:30-13:00','TPSI23','A','21E0007','Gedung Agape Lab B'),
(38, 'Kamis','10:30-13:00','PKSI38','A','21E0008','Ruang C.3.8.'),
(39, 'Kamis','10:30-13:00','PBSI48','A','21E0009','Ruang C.3.9.'),
(40, 'Kamis','10:30-13:00','TPSI24','B','22E0010','Ruang D.3.1.'),
-- ================= JUMAT =================
(41, 'Jumat','07:30-10:00','TPSI25','A','22E0011','Gedung Agape Lab A'),
(42, 'Jumat','07:30-10:00','TPSI26','A','22E0012','Gedung Agape Lab B'),
(43, 'Jumat','07:30-10:00','PKSI39','A','23E0013','Ruang C.3.8.'),
(44, 'Jumat','07:30-10:00','PBSI49','A','23E0014','Ruang C.3.9.'),
(45, 'Jumat','07:30-10:00','TPSI27','B','24E0015','Ruang D.2.2.'),
(46, 'Jumat','10:30-13:00','TPSI28','A','20E0001','Gedung Agape Lab A'),
(47, 'Jumat','10:30-13:00','TPSI29','A','20E0002','Gedung Agape Lab B'),
(48, 'Jumat','10:30-13:00','PKSI40','A','20E0003','Ruang C.3.8.'),
(49, 'Jumat','10:30-13:00','PBSI50','A','20E0004','Ruang C.3.9.'),
(50, 'Jumat','10:30-13:00','TPSI30','B','20E0005','Ruang D.3.1.')
ON DUPLICATE KEY UPDATE hari = VALUES(hari), waktu = VALUES(waktu), kodeMk = VALUES(kodeMk),
  grup = VALUES(grup), nik = VALUES(nik), ruang = VALUES(ruang);
