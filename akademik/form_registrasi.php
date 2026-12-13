<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');

$id   = (int) input_get('id');
$data = ['tanggal' => date('Y-m-d'), 'nim' => ''];
if ($id) {
    $data = ambil_satu('SELECT * FROM registrasi WHERE noReg = ?', [$id]);
    if (!$data) {
        flash_set('danger', 'Registrasi tidak ditemukan.');
        alihkan('akademik/registrasi.php');
    }
}
$data = array_merge($data, isian_lama());

$opsiMhs = [];
foreach (ambil_semua('SELECT nim, nama FROM mahasiswa ORDER BY nim') as $m) {
    $opsiMhs[$m['nim']] = "{$m['nim']} - {$m['nama']}";
}

$judul = $id ? 'Edit Registrasi' : 'Tambah Registrasi';
require '../includes/header.php';
judul_halaman($judul);
?>
<form method="post" action="proses_registrasi.php" class="card shadow-sm">
    <div class="card-body">
        <input type="hidden" name="aksi" value="<?= $id ? 'edit' : 'tambah' ?>">
        <input type="hidden" name="noReg" value="<?= $id ?>">
        <div class="mb-3">
            <label for="nim" class="form-label">Mahasiswa</label>
            <select id="nim" name="nim" class="form-select" required>
                <option value="">-- Pilih mahasiswa --</option>
                <?php opsi($opsiMhs, $data['nim']) ?>
            </select>
            <?php if ($id): ?><div class="form-text">Mahasiswa tidak dapat diganti jika registrasi ini sudah berisi KRS.</div><?php endif ?>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Registrasi</label>
            <input type="date" id="tanggal" name="tanggal" class="form-control" required value="<?= e($data['tanggal']) ?>">
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="registrasi.php" class="btn btn-outline-secondary">Kembali</a>
        <button class="btn btn-warning"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
<?php require '../includes/footer.php';
