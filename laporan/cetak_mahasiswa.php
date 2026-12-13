<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('akademik');

$data  = ambil_semua('SELECT * FROM mahasiswa ORDER BY nim');
$kolom = ['No' => '#', 'NIM' => 'nim', 'Nama' => 'nama', 'Program Studi' => 'prodi', 'Kota' => 'kota'];
$isi   = tabel_pdf($kolom, $data, ['nim']) . '<p>Total mahasiswa: ' . count($data) . '</p>';
cetak_pdf('Laporan Data Mahasiswa', $isi, 'portrait', 'mahasiswa.pdf');
