<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('dosen');

$data = ambil_semua('SELECT * FROM dosen ORDER BY nik');
$isi  = tabel_pdf(['No' => '#', 'NIK' => 'nik', 'Nama Dosen' => 'namaDosen'], $data, ['nik'])
      . '<p>Total dosen: ' . count($data) . '</p>';
cetak_pdf('Laporan Data Dosen', $isi, 'portrait', 'dosen.pdf');
