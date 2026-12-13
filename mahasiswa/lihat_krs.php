<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('mahasiswa');

$nim    = $_SESSION['nim'];
$daftar = ambil_semua('SELECT noReg, tanggal FROM registrasi WHERE nim = ? ORDER BY tanggal DESC, noReg DESC', [$nim]);

$opsiReg = [];
foreach ($daftar as $r) {
    $opsiReg[$r['noReg']] = "No. {$r['noReg']} - " . format_tanggal($r['tanggal']);
}
// Tanpa pilihan: tampilkan registrasi terbaru. noReg milik orang lain ditolak.
$noReg = (int) input_get('noReg') ?: ($daftar[0]['noReg'] ?? 0);
if ($noReg && !isset($opsiReg[$noReg])) {
    flash_set('danger', 'Registrasi tersebut bukan milik Anda.');
    alihkan('mahasiswa/lihat_krs.php');
}

$judul = 'KRS & KHS Saya';
require '../includes/header.php';
judul_halaman($judul);

if (!$noReg): ?>
    <div class="alert alert-info">Anda belum memiliki registrasi. <a href="registrasi_krs.php" class="alert-link">Buat registrasi semester</a> terlebih dahulu.</div>
<?php else: ?>
    <?php if (count($daftar) > 1): ?>
        <form method="get" class="row g-2 mb-3">
            <div class="col-sm-7 col-lg-5">
                <select name="noReg" class="form-select" aria-label="Pilih registrasi"><?php opsi($opsiReg, (string) $noReg) ?></select>
            </div>
            <div class="col-auto"><button class="btn btn-secondary">Tampilkan</button></div>
        </form>
    <?php endif ?>
    <?php tampil_krs(ambil_registrasi($noReg), ambil_krs($noReg)) ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <span>IPK (semua registrasi): <strong><?= format_ip(hitung_ipk($nim)) ?></strong></span>
        <div class="d-flex gap-2">
            <a href="../laporan/cetak_krs.php?noReg=<?= $noReg ?>" target="_blank" class="btn btn-danger"><i class="bi bi-printer"></i> Cetak KRS</a>
            <a href="../laporan/cetak_khs.php?noReg=<?= $noReg ?>" target="_blank" class="btn btn-outline-danger"><i class="bi bi-printer"></i> Cetak KHS</a>
        </div>
    </div>
<?php endif;
require '../includes/footer.php';
