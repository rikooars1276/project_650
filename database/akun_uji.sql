-- Akun uji untuk database db_650 (password sudah di-hash).
-- admin / admin123 = Biro Akademik; dosen = NIK / NIK; mahasiswa = NIM / NIM.
-- INSERT IGNORE: akun yang sudah ada tidak diubah, jadi aman dijalankan berulang.
-- JANGAN dipakai apa adanya di hosting publik: password-nya mudah ditebak.
INSERT IGNORE INTO pengguna (username, nama_lengkap, password_hash, role) VALUES
('admin', 'Admin Biro Akademik', '$2y$10$xbA/NRF2TiIy146fRqOnaOANJ6Ak7ZsHR8p0LQDI36QKdkTYRlOhm', 'biro_akademik'),
('20E0002', 'Andi Wijaya, M.Kom', '$2y$10$eyr8SraaYWozIpMqANI2B.s/Y/kQlUoW19JTSzxbUImI4NX5VQr1u', 'dosen'),
('21E0003', 'Maria Susanti, M.T', '$2y$10$nw0BWSQjbqGZRtO41GtuOuojZfDECCh5uDlsEFfczjdh9/QUdSuka', 'dosen'),
('21E0004', 'Daniel Hartono, M.Cs', '$2y$10$NQiblSiuSTR5FSnX1HDcS.nUl4xC1v6MzKBwRNkEEVJ2/Se4KzQwW', 'dosen'),
('22E0005', 'Agustinus Prasetyo, M.Kom', '$2y$10$CwBO6tCFhNddM9HA73ImDuLRwl3xJR9/Jar3RidrLPG.3VzX3lpI.', 'dosen'),
('72220002', 'Budi Hartono', '$2y$10$eCLuOyq5CRMLANTDxIRjIevLap4u8eewjkaTw6hBnG30QZ5mg4a4m', 'mahasiswa'),
('72220003', 'Citra Lestari', '$2y$10$Jt3mgaz/Un8mrRW5rbGWo.WyZQbawo/Mf2CZwzHnp0G88LQenCcGa', 'mahasiswa'),
('72230004', 'Dewi Anggraini', '$2y$10$ty.CZ7J4XHEI8nrbPhGWKOHIzHtrhkTU6l6UK.PuPkf8Eallys7La', 'mahasiswa'),
('72230005', 'Eko Prasetyo', '$2y$10$FzVdZlGOcWKfxJgsy5FlVuYlAt0Z3rwbQ0VJ8g7VqC.Lb/AFB5WA6', 'mahasiswa'),
('72230650', 'Natanael Rikoo Arisandi', '$2y$10$ouSQtDfeW0dX98jxuDJDWOBaad8fb1v2KB3CAV9ENp0xZ/oz5.iXW', 'mahasiswa'),
('72240006', 'Fajar Nugroho', '$2y$10$aoE7SjdPDv5mMVVPfLhVU.2MbSAxG7buC3ZP/fULnfFouKS8N8idK', 'mahasiswa'),
('72240007', 'Gina Marlina', '$2y$10$ky8WTx6.oAm2KkLKOjutquROpQznvLTp6DdwLXTQGmGGuMffZB2YC', 'mahasiswa');
