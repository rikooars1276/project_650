<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('dosen');

$data = ambil_semua('SELECT * FROM matakuliah ORDER BY kodeMk');
$isi  = tabel_pdf(['No' => '#', 'Kode MK' => 'kodeMk', 'Nama Matakuliah' => 'namaMk', 'SKS' => 'sks'], $data, ['kodeMk', 'sks'])
      . '<p>Total matakuliah: ' . count($data) . '</p>';
cetak_pdf('Laporan Data Matakuliah', $isi, 'portrait', 'matakuliah.pdf');
