<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

$id   = (int) input_get('id');
$data = ['hari' => '', 'waktu' => '', 'kodeMk' => '', 'grup' => 'A', 'nik' => '', 'ruang' => ''];
if ($id) {
    $data = ambil_satu('SELECT * FROM jadwal WHERE jadwalId = ?', [$id]);
    if (!$data) {
        flash_set('danger', 'Jadwal tidak ditemukan.');
        alihkan('dosen/jadwal.php');
    }
}
$data = array_merge($data, isian_lama());

// Isi dropdown Foreign Key: value = kode, label = teks yang mudah dibaca
$opsiMk = [];
foreach (ambil_semua('SELECT * FROM matakuliah ORDER BY kodeMk') as $mk) {
    $opsiMk[$mk['kodeMk']] = "{$mk['kodeMk']} - {$mk['namaMk']} ({$mk['sks']} SKS)";
}
$opsiDosen = [];
foreach (ambil_semua('SELECT * FROM dosen ORDER BY nik') as $d) {
    $opsiDosen[$d['nik']] = "{$d['nik']} - {$d['namaDosen']}";
}

$judul = $id ? 'Edit Jadwal' : 'Tambah Jadwal';
require '../includes/header.php';
judul_halaman($judul);
?>
<form method="post" action="proses_jadwal.php" class="card shadow-sm">
    <div class="card-body">
        <input type="hidden" name="aksi" value="<?= $id ? 'edit' : 'tambah' ?>">
        <input type="hidden" name="jadwalId" value="<?= $id ?>">
        <div class="mb-3">
            <label for="kodeMk" class="form-label">Mata Kuliah</label>
            <select id="kodeMk" name="kodeMk" class="form-select" required>
                <option value="">-- Pilih mata kuliah --</option>
                <?php opsi($opsiMk, $data['kodeMk']) ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="nik" class="form-label">Dosen Pengampu</label>
            <select id="nik" name="nik" class="form-select" required>
                <option value="">-- Pilih dosen --</option>
                <?php opsi($opsiDosen, $data['nik']) ?>
            </select>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="hari" class="form-label">Hari</label>
                <select id="hari" name="hari" class="form-select" required>
                    <option value="">-- Pilih hari --</option>
                    <?php opsi_sama(DAFTAR_HARI, $data['hari']) ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="waktu" class="form-label">Waktu Kuliah</label>
                <select id="waktu" name="waktu" class="form-select" required>
                    <option value="">-- Pilih waktu --</option>
                    <?php opsi_sama(DAFTAR_WAKTU, $data['waktu']) ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="grup" class="form-label">Grup</label>
                <select id="grup" name="grup" class="form-select" required><?php opsi_sama(DAFTAR_GRUP, $data['grup']) ?></select>
            </div>
        </div>
        <div class="mb-3">
            <label for="ruang" class="form-label">Ruang</label>
            <input type="text" id="ruang" name="ruang" class="form-control" required maxlength="25" value="<?= e($data['ruang']) ?>">
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a href="jadwal.php" class="btn btn-outline-secondary">Kembali</a>
        <button class="btn btn-success"><i class="bi bi-save"></i> <?= $id ? 'Update Jadwal' : 'Simpan Jadwal' ?></button>
    </div>
</form>
<?php require '../includes/footer.php';
