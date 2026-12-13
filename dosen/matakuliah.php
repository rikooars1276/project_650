<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

$pola  = pola_cari(input_get('cari'));
$where = 'WHERE kodeMk LIKE ? OR namaMk LIKE ?';
$hal   = hitung_halaman(ambil_angka("SELECT COUNT(*) FROM matakuliah $where", [$pola, $pola]));
$data  = ambil_semua(
    "SELECT * FROM matakuliah $where ORDER BY kodeMk LIMIT ? OFFSET ?",
    [$pola, $pola, PER_HALAMAN, $hal['offset']]
);

$judul = 'Data Matakuliah';
require '../includes/header.php';
judul_halaman($judul, 'form_matakuliah.php', '../laporan/cetak_matakuliah.php');
kotak_cari('Cari kode atau nama matakuliah');
?>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>No</th><th>Kode MK</th><th>Nama Matakuliah</th><th>SKS</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $i => $mk): ?>
                <tr>
                    <td><?= $hal['offset'] + $i + 1 ?></td>
                    <td><?= e($mk['kodeMk']) ?></td>
                    <td><?= e($mk['namaMk']) ?></td>
                    <td><?= e($mk['sks']) ?></td>
                    <td class="kolom-aksi">
                        <a href="form_matakuliah.php?id=<?= urlencode($mk['kodeMk']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <?php tombol_hapus('proses_matakuliah.php', 'kodeMk', $mk['kodeMk'], "matakuliah {$mk['namaMk']}") ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$data) { baris_kosong(5); } ?>
            </tbody>
        </table>
    </div>
</div>
<?php
tampil_paginasi($hal);
require '../includes/footer.php';
