<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role('dosen', 'akademik');

$jadwalId = (int) input_get('jadwalId');
$kelas    = ambil_satu('SELECT * FROM view_jadwal WHERE jadwalId = ?', [$jadwalId]);

// Dosen hanya boleh mencetak presensi kelasnya sendiri; Biro Akademik boleh semua kelas
if (!$kelas || ($_SESSION['role'] === 'dosen' && $kelas['nik'] !== $_SESSION['nik'])) {
    flash_set('danger', 'Kelas tidak ditemukan atau bukan kelas yang Anda ampu.');
    alihkan(dashboard_role());
}

$peserta = ambil_semua(
    'SELECT m.nim, m.nama FROM krskhs k
     JOIN registrasi r ON r.noReg = k.noReg
     JOIN mahasiswa m ON m.nim = r.nim
     WHERE k.jadwalId = ? ORDER BY m.nim',
    [$jadwalId]
);

$isi = info_pdf([
    'Mata Kuliah' => "{$kelas['kodeMk']} - {$kelas['namaMk']} ({$kelas['sks']} SKS), Grup {$kelas['grup']}",
    'Dosen'       => "{$kelas['nik']} - {$kelas['namaDosen']}",
    'Jadwal'      => "{$kelas['hari']}, {$kelas['waktu']}, {$kelas['ruang']}",
]);

// Tabel dengan 14 kolom pertemuan kosong untuk diparaf
$isi .= '<table class="data"><thead><tr><th rowspan="2">No</th><th rowspan="2">NIM</th><th rowspan="2">Nama</th>'
      . '<th colspan="14">Pertemuan</th></tr><tr>';
for ($p = 1; $p <= 14; $p++) {
    $isi .= "<th style=\"width: 32px\">$p</th>";
}
$isi .= '</tr></thead><tbody>';
foreach ($peserta as $i => $m) {
    $isi .= '<tr><td class="tengah">' . ($i + 1) . '</td><td class="tengah">' . e($m['nim']) . '</td><td>' . e($m['nama']) . '</td>'
          . str_repeat('<td style="height: 18px"></td>', 14) . '</tr>';
}
if (!$peserta) {
    $isi .= '<tr><td colspan="17" class="tengah">Belum ada peserta</td></tr>';
}
$isi .= '</tbody></table><p>Jumlah peserta: ' . count($peserta) . '</p>';

cetak_pdf('Daftar Hadir Perkuliahan', $isi, 'landscape', "presensi_$jadwalId.pdf");
