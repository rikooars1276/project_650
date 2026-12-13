<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');

$noReg = (int) input_get('noReg');
$reg   = ambil_registrasi($noReg);
if (!$reg) {
    flash_set('danger', 'Registrasi tidak ditemukan.');
    alihkan('akademik/registrasi.php');
}
$krs = ambil_krs($noReg);

$judul = "Detail Registrasi No. $noReg";
require '../includes/header.php';
judul_halaman($judul);
tampil_krs($reg, $krs);
?>
<div class="d-flex flex-wrap gap-2 mt-3">
    <a href="registrasi.php" class="btn btn-outline-secondary">Kembali</a>
    <a href="../laporan/cetak_krs.php?noReg=<?= $noReg ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak KRS</a>
    <a href="../laporan/cetak_khs.php?noReg=<?= $noReg ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak KHS</a>
</div>
<?php require '../includes/footer.php';
