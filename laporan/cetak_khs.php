<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('mahasiswa', 'akademik');

$reg = registrasi_untuk_cetak();
$krs = ambil_krs($reg['noReg']);

// Kolom tambahan untuk KHS: bobot nilai dan mutu (SKS x bobot)
foreach ($krs as &$baris) {
    $bobot = bobot_nilai($baris['nilai']);
    $baris['bobot'] = $bobot === null ? '-' : number_format($bobot, 1);
    $baris['mutu']  = $bobot === null ? '-' : number_format($bobot * $baris['sks'], 1);
}
unset($baris);

$isi = info_pdf([
    'NIM'                => $reg['nim'],
    'Nama'               => $reg['nama'],
    'Program Studi'      => $reg['prodi'] ?? '-',
    'No. Registrasi'     => $reg['noReg'],
    'Tanggal Registrasi' => format_tanggal($reg['tanggal']),
]);
$kolom = ['No' => '#', 'Kode' => 'kodeMk', 'Mata Kuliah' => 'namaMk', 'SKS' => 'sks',
          'Nilai' => 'nilai', 'Bobot' => 'bobot', 'SKS x Bobot' => 'mutu'];
$isi .= tabel_pdf($kolom, $krs, ['kodeMk', 'sks', 'nilai', 'bobot', 'mutu']);
$isi .= '<p>Total SKS: <strong>' . array_sum(array_column($krs, 'sks')) . '</strong><br>'
      . 'Indeks Prestasi Semester (IPS): <strong>' . format_ip(hitung_ip($krs)) . '</strong><br>'
      . 'Indeks Prestasi Kumulatif (IPK): <strong>' . format_ip(hitung_ipk($reg['nim'])) . '</strong></p>'
      . '<p><small>Tanda "-" berarti belum dinilai dan tidak ikut dihitung dalam IPS/IPK.</small></p>';

cetak_pdf('Kartu Hasil Studi (KHS)', $isi, 'portrait', "KHS_{$reg['nim']}_{$reg['noReg']}.pdf");
