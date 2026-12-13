<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');

$pola = pola_cari(input_get('cari'));
$dari = 'FROM registrasi r JOIN mahasiswa m ON m.nim = r.nim';
$hal  = hitung_halaman(ambil_angka("SELECT COUNT(*) $dari WHERE r.nim LIKE ? OR m.nama LIKE ?", [$pola, $pola]));
// LEFT JOIN: registrasi yang KRS-nya masih kosong tetap tampil dengan jumlah 0
$data = ambil_semua(
    "SELECT r.noReg, r.tanggal, m.nim, m.nama, COUNT(k.idKrs) AS jumlahMk, COALESCE(SUM(v.sks), 0) AS totalSks
     $dari
     LEFT JOIN krskhs k ON k.noReg = r.noReg
     LEFT JOIN view_jadwal v ON v.jadwalId = k.jadwalId
     WHERE r.nim LIKE ? OR m.nama LIKE ?
     GROUP BY r.noReg, r.tanggal, m.nim, m.nama
     ORDER BY r.tanggal DESC, r.noReg DESC LIMIT ? OFFSET ?",
    [$pola, $pola, PER_HALAMAN, $hal['offset']]
);
$opsiKelas = [];
foreach (ambil_semua('SELECT * FROM view_jadwal ORDER BY ' . URUT_JADWAL) as $k) {
    $opsiKelas[$k['jadwalId']] = "{$k['hari']}, {$k['waktu']} - {$k['namaMk']} (grup {$k['grup']})";
}

$judul = 'Data Registrasi';
require '../includes/header.php';
judul_halaman($judul, 'form_registrasi.php');
kotak_cari('Cari NIM atau nama mahasiswa');
?>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>No</th><th>No. Reg</th><th>Tanggal</th><th>NIM</th><th>Nama</th><th>Jumlah MK</th><th>Total SKS</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $i => $r): ?>
                <tr>
                    <td><?= $hal['offset'] + $i + 1 ?></td>
                    <td><?= e($r['noReg']) ?></td>
                    <td><?= format_tanggal($r['tanggal']) ?></td>
                    <td><?= e($r['nim']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['jumlahMk']) ?></td>
                    <td><?= e($r['totalSks']) ?></td>
                    <td class="kolom-aksi">
                        <a href="detail_registrasi.php?noReg=<?= e($r['noReg']) ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-eye"></i> Detail</a>
                        <a href="form_registrasi.php?id=<?= e($r['noReg']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <?php tombol_hapus('proses_registrasi.php', 'noReg', $r['noReg'], "registrasi no. {$r['noReg']} milik {$r['nama']}") ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$data) { baris_kosong(8); } ?>
            </tbody>
        </table>
    </div>
</div>
<?php tampil_paginasi($hal); ?>

<form method="get" action="../laporan/cetak_presensi.php" target="_blank" class="card shadow-sm mt-4">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-8">
            <label for="jadwalId" class="form-label">Cetak presensi kelas</label>
            <select id="jadwalId" name="jadwalId" class="form-select" required>
                <option value="">-- Pilih kelas --</option>
                <?php opsi($opsiKelas, null) ?>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak PDF</button></div>
    </div>
</form>
<?php require '../includes/footer.php';
