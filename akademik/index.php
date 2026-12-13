<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');

$angkatan = ambil_semua(
    'SELECT SUBSTRING(nim, 3, 2) AS angkatan, COUNT(*) AS jumlah FROM mahasiswa GROUP BY angkatan ORDER BY angkatan'
);
$terbaru = ambil_semua(
    'SELECT r.noReg, r.tanggal, m.nim, m.nama FROM registrasi r
     JOIN mahasiswa m ON m.nim = r.nim ORDER BY r.tanggal DESC, r.noReg DESC LIMIT 5'
);

$judul = 'Dashboard Biro Akademik';
require '../includes/header.php';
?>
<h1 class="h4">Selamat datang, <?= e($_SESSION['nama']) ?></h1>
<p class="text-muted"><?= hari_ini() ?>, <?= format_tanggal(date('Y-m-d')) ?></p>

<div class="row g-3 mb-4">
    <?php
    kartu_angka('Total mahasiswa', ambil_angka('SELECT COUNT(*) FROM mahasiswa'), 'people');
    kartu_angka('Total registrasi', ambil_angka('SELECT COUNT(*) FROM registrasi'), 'journal-check');
    kartu_angka('Belum registrasi', ambil_angka(
        'SELECT COUNT(*) FROM mahasiswa m WHERE NOT EXISTS (SELECT 1 FROM registrasi r WHERE r.nim = m.nim)'
    ), 'person-exclamation');
    kartu_angka('Kelas dijadwalkan', ambil_angka('SELECT COUNT(*) FROM jadwal'), 'calendar-week');
    ?>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Registrasi terbaru</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>No. Reg</th><th>Tanggal</th><th>NIM</th><th>Nama</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($terbaru as $r): ?>
                        <tr>
                            <td><?= e($r['noReg']) ?></td>
                            <td><?= format_tanggal($r['tanggal']) ?></td>
                            <td><?= e($r['nim']) ?></td>
                            <td><?= e($r['nama']) ?></td>
                            <td class="kolom-aksi"><a class="btn btn-sm btn-outline-dark" href="detail_registrasi.php?noReg=<?= e($r['noReg']) ?>">Detail</a></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if (!$terbaru) { baris_kosong(5, 'Belum ada registrasi.'); } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Mahasiswa per angkatan</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($angkatan as $a): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <a class="link-dark" href="mahasiswa.php?angkatan=<?= e($a['angkatan']) ?>">20<?= e($a['angkatan']) ?></a>
                        <span class="badge text-bg-warning"><?= e($a['jumlah']) ?></span>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</div>
<?php require '../includes/footer.php';
