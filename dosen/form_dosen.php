<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

$id   = input_get('id');
$data = ['nik' => '', 'namaDosen' => ''];
if ($id !== '') {
    $data = ambil_satu('SELECT * FROM dosen WHERE nik = ?', [$id]);
    if (!$data) {
        flash_set('danger', 'Dosen tidak ditemukan.');
        alihkan('dosen/data_dosen.php');
    }
}
$data = array_merge($data, isian_lama());

$judul = $id !== '' ? 'Edit Dosen' : 'Tambah Dosen';
require '../includes/header.php';
judul_halaman($judul);
?>
<form method="post" action="proses_dosen.php" class="card shadow-sm">
    <div class="card-body">
        <input type="hidden" name="aksi" value="<?= $id !== '' ? 'edit' : 'tambah' ?>">
        <div class="mb-3">
            <label for="nik" class="form-label">NIK</label>
            <input type="text" id="nik" name="nik" class="form-control" required minlength="7" maxlength="7"
                   pattern="[A-Za-z0-9]{7}" value="<?= e($data['nik']) ?>" <?= $id !== '' ? 'readonly' : '' ?>>
            <div class="form-text">Tepat 7 huruf/angka, contoh 20E0001.<?= $id === '' ? ' Akun login dibuat otomatis dengan username dan password awal = NIK.' : '' ?></div>
        </div>
        <div class="mb-3">
            <label for="namaDosen" class="form-label">Nama Dosen</label>
            <input type="text" id="namaDosen" name="namaDosen" class="form-control" required maxlength="35" value="<?= e($data['namaDosen']) ?>">
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="data_dosen.php" class="btn btn-outline-secondary">Kembali</a>
        <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
<?php require '../includes/footer.php';
