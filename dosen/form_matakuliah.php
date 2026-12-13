<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

// ?id= berarti mode edit, tanpa id berarti tambah
$id   = input_get('id');
$data = ['kodeMk' => '', 'namaMk' => '', 'sks' => '3'];
if ($id !== '') {
    $data = ambil_satu('SELECT * FROM matakuliah WHERE kodeMk = ?', [$id]);
    if (!$data) {
        flash_set('danger', 'Matakuliah tidak ditemukan.');
        alihkan('dosen/matakuliah.php');
    }
}
$data = array_merge($data, isian_lama());

$judul = $id !== '' ? 'Edit Matakuliah' : 'Tambah Matakuliah';
require '../includes/header.php';
judul_halaman($judul);
?>
<form method="post" action="proses_matakuliah.php" class="card shadow-sm">
    <div class="card-body">
        <input type="hidden" name="aksi" value="<?= $id !== '' ? 'edit' : 'tambah' ?>">
        <div class="mb-3">
            <label for="kodeMk" class="form-label">Kode MK</label>
            <input type="text" id="kodeMk" name="kodeMk" class="form-control" required minlength="6" maxlength="6"
                   pattern="[A-Za-z0-9]{6}" value="<?= e($data['kodeMk']) ?>" <?= $id !== '' ? 'readonly' : '' ?>>
            <div class="form-text">Tepat 6 huruf/angka, contoh MDSI01.</div>
        </div>
        <div class="mb-3">
            <label for="namaMk" class="form-label">Nama Matakuliah</label>
            <input type="text" id="namaMk" name="namaMk" class="form-control" required maxlength="40" value="<?= e($data['namaMk']) ?>">
        </div>
        <div class="mb-3">
            <label for="sks" class="form-label">SKS</label>
            <input type="number" id="sks" name="sks" class="form-control" required min="1" max="6" value="<?= e($data['sks']) ?>">
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="matakuliah.php" class="btn btn-outline-secondary">Kembali</a>
        <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
<?php require '../includes/footer.php';
