<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('mahasiswa');

$nim     = $_SESSION['nim'];
$reg     = registrasi_aktif($nim);
$krs     = $reg ? ambil_krs($reg['noReg']) : [];
$hariIni = array_filter($krs, fn($k) => $k['hari'] === hari_ini());

$judul = 'Dashboard Mahasiswa';
require '../includes/header.php';
?>
<h1 class="h4">Selamat datang, <?= e($_SESSION['nama']) ?></h1>
<p class="text-muted">NIM <?= e($nim) ?> &middot; <?= hari_ini() ?>, <?= format_tanggal(date('Y-m-d')) ?></p>

<div class="row g-3 mb-4">
    <?php
    kartu_angka('Mata kuliah diambil', count($krs), 'book');
    kartu_angka('SKS diambil', array_sum(array_column($krs, 'sks')) . ' / ' . MAKS_SKS, 'stack');
    kartu_angka('IPS', format_ip(hitung_ip($krs)), 'graph-up');
    kartu_angka('IPK', format_ip(hitung_ipk($nim)), 'award');
    ?>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Status registrasi</div>
            <div class="card-body">
                <?php if ($reg): ?>
                    <p>Terdaftar dengan nomor registrasi <strong><?= e($reg['noReg']) ?></strong> pada <?= format_tanggal($reg['tanggal']) ?>.</p>
                    <a href="registrasi_krs.php" class="btn btn-danger">Isi KRS</a>
                    <a href="lihat_krs.php" class="btn btn-outline-danger">Lihat KRS/KHS</a>
                <?php else: ?>
                    <p>Anda belum melakukan registrasi semester.</p>
                    <a href="registrasi_krs.php" class="btn btn-danger">Registrasi Sekarang</a>
                <?php endif ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Kuliah hari ini</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($hariIni as $k): ?>
                    <li class="list-group-item"><?= e("{$k['waktu']} - {$k['namaMk']} (grup {$k['grup']}), {$k['ruang']}") ?></li>
                <?php endforeach ?>
                <?php if (!$hariIni): ?><li class="list-group-item text-muted">Tidak ada kuliah hari ini.</li><?php endif ?>
            </ul>
        </div>
    </div>
</div>
<?php require '../includes/footer.php';
