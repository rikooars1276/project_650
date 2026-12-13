<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

$pola   = pola_cari(input_get('cari'));
$hari   = input_get('hari');
$where  = 'WHERE (namaMk LIKE ? OR namaDosen LIKE ?)';
$params = [$pola, $pola];
if (in_array($hari, DAFTAR_HARI, true)) {
    $where   .= ' AND hari = ?';
    $params[] = $hari;
}
$hal  = hitung_halaman(ambil_angka("SELECT COUNT(*) FROM view_jadwal $where", $params));
$data = ambil_semua(
    "SELECT * FROM view_jadwal $where ORDER BY " . URUT_JADWAL . ' LIMIT ? OFFSET ?',
    [...$params, PER_HALAMAN, $hal['offset']]
);

$judul = 'Data Jadwal Kuliah';
require '../includes/header.php';
judul_halaman($judul, 'form_jadwal.php', '../laporan/cetak_jadwal.php');
kotak_cari('Cari nama matakuliah atau dosen', 'hari', array_combine(DAFTAR_HARI, DAFTAR_HARI), 'Semua hari');
?>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>No</th><th>Hari</th><th>Waktu</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th>
                <th>Grup</th><th>NIK</th><th>Nama Dosen</th><th>Ruang</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php foreach ($data as $i => $j): ?>
                <tr>
                    <td><?= $hal['offset'] + $i + 1 ?></td>
                    <td><?= e($j['hari']) ?></td>
                    <td class="text-nowrap"><?= e($j['waktu']) ?></td>
                    <td><?= e($j['kodeMk']) ?></td>
                    <td><?= e($j['namaMk']) ?></td>
                    <td><?= e($j['sks']) ?></td>
                    <td><?= e($j['grup']) ?></td>
                    <td><?= e($j['nik']) ?></td>
                    <td><?= e($j['namaDosen']) ?></td>
                    <td><?= e($j['ruang']) ?></td>
                    <td class="kolom-aksi">
                        <a href="form_jadwal.php?id=<?= e($j['jadwalId']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <?php tombol_hapus('proses_jadwal.php', 'jadwalId', $j['jadwalId'], "jadwal {$j['namaMk']} grup {$j['grup']}") ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$data) { baris_kosong(11); } ?>
            </tbody>
        </table>
    </div>
</div>
<?php
tampil_paginasi($hal);
require '../includes/footer.php';
