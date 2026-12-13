<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('mahasiswa', 'akademik');

$reg = registrasi_untuk_cetak();
$krs = ambil_krs($reg['noReg']);

$isi = info_pdf([
    'NIM'                => $reg['nim'],
    'Nama'               => $reg['nama'],
    'Program Studi'      => $reg['prodi'] ?? '-',
    'No. Registrasi'     => $reg['noReg'],
    'Tanggal Registrasi' => format_tanggal($reg['tanggal']),
]);
$kolom = ['No' => '#', 'Kode' => 'kodeMk', 'Mata Kuliah' => 'namaMk', 'SKS' => 'sks', 'Grup' => 'grup',
          'Hari' => 'hari', 'Waktu' => 'waktu', 'Ruang' => 'ruang', 'Dosen' => 'namaDosen'];
$isi .= tabel_pdf($kolom, $krs, ['kodeMk', 'sks', 'grup', 'waktu']);
$isi .= '<p>Total SKS: <strong>' . array_sum(array_column($krs, 'sks')) . '</strong></p>';

cetak_pdf('Kartu Rencana Studi (KRS)', $isi, 'portrait', "KRS_{$reg['nim']}_{$reg['noReg']}.pdf");
