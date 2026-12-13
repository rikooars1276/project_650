<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');

// Hanya kelas yang diampu dosen yang sedang login
$nik       = $_SESSION['nik'];
$opsiKelas = [];
foreach (ambil_semua('SELECT * FROM view_jadwal WHERE nik = ? ORDER BY ' . URUT_JADWAL, [$nik]) as $k) {
    $opsiKelas[$k['jadwalId']] = "{$k['hari']}, {$k['waktu']} - {$k['kodeMk']} {$k['namaMk']} (grup {$k['grup']})";
}

$jadwalId = (int) input_get('jadwalId');
$peserta  = [];
if ($jadwalId) {
    if (!isset($opsiKelas[$jadwalId])) {
        flash_set('danger', 'Anda tidak mengampu kelas tersebut.');
        alihkan('dosen/nilai_krs.php');
    }
    $peserta = ambil_semua(
        'SELECT k.idKrs, k.nilai, m.nim, m.nama FROM krskhs k
         JOIN registrasi r ON r.noReg = k.noReg
         JOIN mahasiswa m ON m.nim = r.nim
         WHERE k.jadwalId = ? ORDER BY m.nim, k.idKrs',
        [$jadwalId]
    );
}

$judul = 'Input Nilai KRS/KHS';
require '../includes/header.php';
judul_halaman($judul);
?>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-9 col-lg-7">
        <select name="jadwalId" class="form-select" aria-label="Pilih kelas" required>
            <option value="">-- Pilih kelas yang Anda ampu --</option>
            <?php opsi($opsiKelas, (string) $jadwalId) ?>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Tampilkan</button>
        <?php if ($jadwalId): ?>
            <a href="../laporan/cetak_presensi.php?jadwalId=<?= $jadwalId ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak PDF Presensi</a>
        <?php endif ?>
    </div>
</form>

<?php if ($jadwalId): ?>
<form method="post" action="proses_nilai.php" class="card shadow-sm">
    <input type="hidden" name="jadwalId" value="<?= $jadwalId ?>">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Nilai</th></tr></thead>
            <tbody>
            <?php foreach ($peserta as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($p['nim']) ?></td>
                    <td><?= e($p['nama']) ?></td>
                    <td>
                        <select name="nilai[<?= e($p['idKrs']) ?>]" class="form-select form-select-sm w-auto" aria-label="Nilai <?= e($p['nama']) ?>">
                            <option value="">Belum dinilai</option>
                            <?php opsi_sama(array_keys(BOBOT), $p['nilai']) ?>
                        </select>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$peserta) { baris_kosong(4, 'Belum ada mahasiswa yang mengambil kelas ini.'); } ?>
            </tbody>
        </table>
    </div>
    <?php if ($peserta): ?>
        <div class="card-footer text-end"><button class="btn btn-success"><i class="bi bi-save"></i> Simpan Semua Nilai</button></div>
    <?php endif ?>
</form>
<?php endif;
require '../includes/footer.php';
