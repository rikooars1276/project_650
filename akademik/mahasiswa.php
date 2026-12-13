<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');

// Angkatan = digit ke-3 dan ke-4 NIM, contoh 72220001 => 22
$opsiAngkatan = [];
foreach (ambil_semua('SELECT DISTINCT SUBSTRING(nim, 3, 2) AS a FROM mahasiswa ORDER BY a') as $baris) {
    $opsiAngkatan[$baris['a']] = 'Angkatan 20' . $baris['a'];
}

$pola     = pola_cari(input_get('cari'));
$angkatan = input_get('angkatan');
$where    = 'WHERE (nim LIKE ? OR nama LIKE ? OR kota LIKE ?)';
$params   = [$pola, $pola, $pola];
if ($angkatan !== '') {
    $where   .= ' AND SUBSTRING(nim, 3, 2) = ?';
    $params[] = $angkatan;
}
$hal  = hitung_halaman(ambil_angka("SELECT COUNT(*) FROM mahasiswa $where", $params));
$data = ambil_semua("SELECT * FROM mahasiswa $where ORDER BY nim LIMIT ? OFFSET ?", [...$params, PER_HALAMAN, $hal['offset']]);

$judul = 'Data Mahasiswa';
require '../includes/header.php';
judul_halaman($judul, 'form_mahasiswa.php', '../laporan/cetak_mahasiswa.php');
kotak_cari('Cari NIM, nama, atau kota', 'angkatan', $opsiAngkatan, 'Semua angkatan');
?>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Kota</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $i => $m): ?>
                <tr>
                    <td><?= $hal['offset'] + $i + 1 ?></td>
                    <td><?= e($m['nim']) ?></td>
                    <td><?= e($m['nama']) ?></td>
                    <td><?= e($m['prodi'] ?? '-') ?></td>
                    <td><?= e($m['kota']) ?></td>
                    <td class="kolom-aksi">
                        <a href="form_mahasiswa.php?id=<?= urlencode($m['nim']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <?php tombol_hapus('proses_mahasiswa.php', 'nim', $m['nim'], "mahasiswa {$m['nama']} beserta akun loginnya") ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$data) { baris_kosong(6); } ?>
            </tbody>
        </table>
    </div>
</div>
<?php
tampil_paginasi($hal);
require '../includes/footer.php';
