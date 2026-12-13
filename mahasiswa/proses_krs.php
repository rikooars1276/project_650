<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('mahasiswa');
wajib_post('mahasiswa/registrasi_krs.php');

$aksi = input_post('aksi');
$nim  = $_SESSION['nim']; // sumber NIM satu-satunya, isi form tidak bisa menggantinya

try {
    $koneksi->begin_transaction();
    // Kunci baris mahasiswa ini sampai transaksi selesai, supaya klik ganda
    // tidak bisa melewati validasi (misalnya mengambil dua kelas bersamaan).
    db_query('SELECT nim FROM mahasiswa WHERE nim = ? FOR UPDATE', [$nim])->get_result();
    $reg = registrasi_aktif($nim);

    if ($aksi === 'registrasi') {
        if ($reg) {
            flash_set('warning', 'Anda sudah memiliki registrasi semester.');
        } else {
            db_query('INSERT INTO registrasi (tanggal, nim) VALUES (?, ?)', [date('Y-m-d'), $nim]);
            flash_set('success', 'Registrasi semester berhasil dibuat. Silakan isi KRS.');
        }
    } elseif ($aksi === 'ambil' && $reg) {
        $jadwal = ambil_satu('SELECT * FROM view_jadwal WHERE jadwalId = ?', [(int) input_post('jadwalId')]);
        // Validasi: kelas sama, mata kuliah sama, bentrok waktu, dan batas SKS
        $alasan = $jadwal ? alasan_tolak_krs($jadwal, ambil_krs($reg['noReg'])) : 'Jadwal tidak ditemukan';
        if ($alasan) {
            flash_set('danger', "Gagal mengambil kelas: $alasan.");
        } else {
            // nilai sengaja NULL = belum dinilai dosen
            db_query('INSERT INTO krskhs (noReg, jadwalId, nilai) VALUES (?, ?, NULL)', [$reg['noReg'], $jadwal['jadwalId']]);
            flash_set('success', "{$jadwal['namaMk']} berhasil ditambahkan ke KRS.");
        }
    } elseif ($aksi === 'batal' && $reg) {
        // noReg berasal dari registrasi milik sendiri, jadi idKrs milik orang lain tidak akan terhapus
        $stmt = db_query(
            'DELETE FROM krskhs WHERE idKrs = ? AND noReg = ? AND nilai IS NULL',
            [(int) input_post('idKrs'), $reg['noReg']]
        );
        if ($stmt->affected_rows > 0) {
            flash_set('success', 'Mata kuliah berhasil dibatalkan.');
        } else {
            flash_set('danger', 'Mata kuliah tidak dapat dibatalkan karena sudah dinilai atau bukan milik Anda.');
        }
    }
    $koneksi->commit();
} catch (mysqli_sql_exception $e) {
    $koneksi->rollback();
    flash_set('danger', pesan_error_db($e));
}
alihkan('mahasiswa/registrasi_krs.php');
