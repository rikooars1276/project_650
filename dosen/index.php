<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

$nik   = $_SESSION['nik'];
$kelas = ambil_semua(
    'SELECT v.*, (SELECT COUNT(*) FROM krskhs k WHERE k.jadwalId = v.jadwalId) AS peserta,
            (SELECT COUNT(*) FROM krskhs k WHERE k.jadwalId = v.jadwalId AND k.nilai IS NULL) AS belumDinilai
     FROM view_jadwal v WHERE v.nik = ? ORDER BY ' . URUT_JADWAL,
    [$nik]
);
$hariIni = array_filter($kelas, fn($k) => $k['hari'] === hari_ini());

$judul = 'Dashboard Dosen';
require '../includes/header.php';
?>
<h1 class="h4">Selamat datang, <?= e($_SESSION['nama']) ?></h1>
<p class="text-muted">NIK <?= e($nik) ?> &middot; <?= hari_ini() ?>, <?= format_tanggal(date('Y-m-d')) ?></p>

<div class="row g-3 mb-4">
    <?php
    kartu_angka('Kelas yang diampu', count($kelas), 'easel');
    kartu_angka('Nilai belum diisi', array_sum(array_column($kelas, 'belumDinilai')), 'pencil-square');
    kartu_angka('Total matakuliah', ambil_angka('SELECT COUNT(*) FROM matakuliah'), 'book');
    kartu_angka('Total dosen', ambil_angka('SELECT COUNT(*) FROM dosen'), 'people');
    ?>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header fw-semibold">Jadwal mengajar hari ini</div>
    <ul class="list-group list-group-flush">
        <?php foreach ($hariIni as $k): ?>
            <li class="list-group-item"><?= e("{$k['waktu']} - {$k['namaMk']} (grup {$k['grup']}), {$k['ruang']}") ?></li>
        <?php endforeach ?>
        <?php if (!$hariIni): ?><li class="list-group-item text-muted">Tidak ada jadwal mengajar hari ini.</li><?php endif ?>
    </ul>
</div>

<div class="card shadow-sm">
    <div class="card-header fw-semibold">Kelas yang saya ampu</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Hari</th><th>Waktu</th><th>Mata Kuliah</th><th>Grup</th><th>Ruang</th><th>Peserta</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($kelas as $k): ?>
                <tr>
                    <td><?= e($k['hari']) ?></td>
                    <td><?= e($k['waktu']) ?></td>
                    <td><?= e("{$k['kodeMk']} - {$k['namaMk']}") ?></td>
                    <td><?= e($k['grup']) ?></td>
                    <td><?= e($k['ruang']) ?></td>
                    <td><?= e($k['peserta']) ?></td>
                    <td class="kolom-aksi"><a class="btn btn-sm btn-outline-success" href="nilai_krs.php?jadwalId=<?= e($k['jadwalId']) ?>">Input Nilai</a></td>
                </tr>
            <?php endforeach ?>
            <?php if (!$kelas) { baris_kosong(7, 'Anda belum mengampu kelas.'); } ?>
            </tbody>
        </table>
    </div>
</div>
<?php require '../includes/footer.php';
