<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');
wajib_post('dosen/nilai_krs.php');

$jadwalId = (int) input_post('jadwalId');
$kiriman  = is_array($_POST['nilai'] ?? null) ? $_POST['nilai'] : [];

// Daftar idKrs yang benar-benar milik kelas ini DAN kelasnya diampu dosen yang login.
// Walaupun isi form diubah lewat browser, idKrs dari kelas dosen lain tidak akan lolos.
$idSah = array_column(ambil_semua(
    'SELECT k.idKrs FROM krskhs k JOIN jadwal j ON j.jadwalId = k.jadwalId
     WHERE j.jadwalId = ? AND j.nik = ?',
    [$jadwalId, $_SESSION['nik']]
), 'idKrs');

foreach ($kiriman as $idKrs => $nilai) {
    if (!in_array($idKrs, $idSah, true)) {
        flash_set('danger', 'Penyimpanan ditolak: ada data yang bukan milik kelas Anda.');
        alihkan('dosen/nilai_krs.php');
    }
    if (!is_string($nilai) || ($nilai !== '' && bobot_nilai($nilai) === null)) {
        flash_set('danger', 'Penyimpanan ditolak: ada nilai yang tidak valid.');
        alihkan("dosen/nilai_krs.php?jadwalId=$jadwalId");
    }
}

try {
    $koneksi->begin_transaction();
    foreach ($kiriman as $idKrs => $nilai) {
        // Pilihan kosong disimpan sebagai NULL = belum dinilai
        db_query('UPDATE krskhs SET nilai = ? WHERE idKrs = ?', [$nilai === '' ? null : $nilai, $idKrs]);
    }
    $koneksi->commit();
    flash_set('success', 'Nilai berhasil disimpan.');
} catch (mysqli_sql_exception $e) {
    $koneksi->rollback();
    flash_set('danger', pesan_error_db($e));
}
alihkan("dosen/nilai_krs.php?jadwalId=$jadwalId");
