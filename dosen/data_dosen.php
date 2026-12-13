<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

$pola  = pola_cari(input_get('cari'));
$where = 'WHERE nik LIKE ? OR namaDosen LIKE ?';
$hal   = hitung_halaman(ambil_angka("SELECT COUNT(*) FROM dosen $where", [$pola, $pola]));
$data  = ambil_semua(
    "SELECT * FROM dosen $where ORDER BY nik LIMIT ? OFFSET ?",
    [$pola, $pola, PER_HALAMAN, $hal['offset']]
);

$judul = 'Data Dosen';
require '../includes/header.php';
judul_halaman($judul, 'form_dosen.php', '../laporan/cetak_dosen.php');
kotak_cari('Cari NIK atau nama dosen');
?>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>No</th><th>NIK</th><th>Nama Dosen</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $i => $d): ?>
                <tr>
                    <td><?= $hal['offset'] + $i + 1 ?></td>
                    <td><?= e($d['nik']) ?></td>
                    <td><?= e($d['namaDosen']) ?></td>
                    <td class="kolom-aksi">
                        <a href="form_dosen.php?id=<?= urlencode($d['nik']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <?php tombol_hapus('proses_dosen.php', 'nik', $d['nik'], "dosen {$d['namaDosen']} beserta akun loginnya") ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$data) { baris_kosong(4); } ?>
            </tbody>
        </table>
    </div>
</div>
<?php
tampil_paginasi($hal);
require '../includes/footer.php';
