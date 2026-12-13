<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('dosen');

$data  = ambil_semua('SELECT * FROM view_jadwal ORDER BY ' . URUT_JADWAL);
$kolom = ['No' => '#', 'Hari' => 'hari', 'Waktu' => 'waktu', 'Kode' => 'kodeMk', 'Nama Mata Kuliah' => 'namaMk',
          'SKS' => 'sks', 'Grup' => 'grup', 'NIK' => 'nik', 'Nama Dosen' => 'namaDosen', 'Ruang' => 'ruang'];
$isi   = tabel_pdf($kolom, $data, ['waktu', 'kodeMk', 'sks', 'grup', 'nik'])
       . '<p>Total kelas dijadwalkan: ' . count($data) . '</p>';
cetak_pdf('Laporan Jadwal Perkuliahan', $isi, 'landscape', 'jadwal.pdf');
