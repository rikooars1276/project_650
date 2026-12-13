<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('mahasiswa');

// NIM selalu dari session, tidak pernah dari URL atau form
$reg = registrasi_aktif($_SESSION['nim']);
$krs = $reg ? ambil_krs($reg['noReg']) : [];

$jadwal = [];
if ($reg) {
    $pola   = pola_cari(input_get('cari'));
    $where  = 'WHERE (kodeMk LIKE ? OR namaMk LIKE ? OR namaDosen LIKE ?)';
    $params = [$pola, $pola, $pola];
    if (in_array(input_get('hari'), DAFTAR_HARI, true)) {
        $where   .= ' AND hari = ?';
        $params[] = input_get('hari');
    }
    $jadwal = ambil_semua("SELECT * FROM view_jadwal $where ORDER BY " . URUT_JADWAL, $params);
}

$judul = 'Registrasi & KRS';
require '../includes/header.php';
judul_halaman($judul);

if (!$reg): ?>
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <p>Anda belum memiliki registrasi semester. Buat registrasi terlebih dahulu untuk mengisi KRS.</p>
            <form method="post" action="proses_krs.php">
                <input type="hidden" name="aksi" value="registrasi">
                <button class="btn btn-danger"><i class="bi bi-journal-plus"></i> Buat Registrasi Semester</button>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between gap-2">
            <span class="fw-semibold">KRS saat ini (No. Reg <?= e($reg['noReg']) ?>, <?= format_tanggal($reg['tanggal']) ?>)</span>
            <span>Total: <strong><?= array_sum(array_column($krs, 'sks')) ?></strong> / <?= MAKS_SKS ?> SKS</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Hari</th><th>Waktu</th><th>Mata Kuliah</th><th>SKS</th><th>Grup</th><th>Dosen</th><th>Ruang</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($krs as $k): ?>
                    <tr>
                        <td><?= e($k['hari']) ?></td>
                        <td class="text-nowrap"><?= e($k['waktu']) ?></td>
                        <td><?= e("{$k['kodeMk']} - {$k['namaMk']}") ?></td>
                        <td><?= e($k['sks']) ?></td>
                        <td><?= e($k['grup']) ?></td>
                        <td><?= e($k['namaDosen']) ?></td>
                        <td><?= e($k['ruang']) ?></td>
                        <td class="kolom-aksi">
                            <?php if ($k['nilai'] === null): ?>
                                <form method="post" action="proses_krs.php" data-konfirmasi="Batalkan mata kuliah <?= e($k['namaMk']) ?>?">
                                    <input type="hidden" name="aksi" value="batal">
                                    <input type="hidden" name="idKrs" value="<?= e($k['idKrs']) ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Batal</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">Sudah dinilai</span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if (!$krs) { baris_kosong(8, 'KRS masih kosong. Pilih kelas dari daftar di bawah.'); } ?>
                </tbody>
            </table>
        </div>
    </div>

    <h2 class="h5">Jadwal yang ditawarkan</h2>
    <?php kotak_cari('Cari mata kuliah atau dosen', 'hari', array_combine(DAFTAR_HARI, DAFTAR_HARI), 'Semua hari') ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Hari</th><th>Waktu</th><th>Mata Kuliah</th><th>SKS</th><th>Grup</th><th>Dosen</th><th>Ruang</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($jadwal as $j): $alasan = alasan_tolak_krs($j, $krs); ?>
                    <tr>
                        <td><?= e($j['hari']) ?></td>
                        <td class="text-nowrap"><?= e($j['waktu']) ?></td>
                        <td><?= e("{$j['kodeMk']} - {$j['namaMk']}") ?></td>
                        <td><?= e($j['sks']) ?></td>
                        <td><?= e($j['grup']) ?></td>
                        <td><?= e($j['namaDosen']) ?></td>
                        <td><?= e($j['ruang']) ?></td>
                        <td>
                            <?php if ($alasan): ?>
                                <span class="text-muted small"><?= e($alasan) ?></span>
                            <?php else: ?>
                                <form method="post" action="proses_krs.php">
                                    <input type="hidden" name="aksi" value="ambil">
                                    <input type="hidden" name="jadwalId" value="<?= e($j['jadwalId']) ?>">
                                    <button class="btn btn-sm btn-danger text-nowrap"><i class="bi bi-plus-lg"></i> Ambil</button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if (!$jadwal) { baris_kosong(8); } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif;
require '../includes/footer.php';
