<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');

$id   = input_get('id');
$data = ['nim' => '', 'nama' => '', 'kota' => 'Yogyakarta', 'prodi' => 'Sistem Informasi'];
if ($id !== '') {
    $data = ambil_satu('SELECT * FROM mahasiswa WHERE nim = ?', [$id]);
    if (!$data) {
        flash_set('danger', 'Mahasiswa tidak ditemukan.');
        alihkan('akademik/mahasiswa.php');
    }
}
$data = array_merge($data, isian_lama());

$judul = $id !== '' ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
require '../includes/header.php';
judul_halaman($judul);
?>
<form method="post" action="proses_mahasiswa.php" class="card shadow-sm">
    <div class="card-body">
        <input type="hidden" name="aksi" value="<?= $id !== '' ? 'edit' : 'tambah' ?>">
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" id="nim" name="nim" class="form-control" required maxlength="8" inputmode="numeric"
                   pattern="[0-9]{8}" value="<?= e($data['nim']) ?>" <?= $id !== '' ? 'readonly' : '' ?>>
            <div class="form-text">Tepat 8 angka, contoh 72220001.<?= $id === '' ? ' Akun login dibuat otomatis dengan username dan password awal = NIM.' : '' ?></div>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" id="nama" name="nama" class="form-control" required maxlength="35" value="<?= e($data['nama']) ?>">
        </div>
        <div class="mb-3">
            <label for="prodi" class="form-label">Program Studi</label>
            <select id="prodi" name="prodi" class="form-select" required>
                <option value="">-- Pilih program studi --</option>
                <?php opsi_sama(DAFTAR_PRODI, $data['prodi']) ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="kota" class="form-label">Kota</label>
            <input type="text" id="kota" name="kota" class="form-control" required maxlength="25" value="<?= e($data['kota']) ?>">
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="mahasiswa.php" class="btn btn-outline-secondary">Kembali</a>
        <button class="btn btn-warning"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>
<?php require '../includes/footer.php';
