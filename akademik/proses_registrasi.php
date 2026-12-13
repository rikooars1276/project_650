<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');
wajib_post('akademik/registrasi.php');

$aksi  = input_post('aksi');
$noReg = (int) input_post('noReg');

try {
    if ($aksi === 'hapus') {
        db_query('DELETE FROM registrasi WHERE noReg = ?', [$noReg]);
        flash_set('success', 'Registrasi berhasil dihapus.');
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $form    = 'akademik/form_registrasi.php' . ($aksi === 'edit' ? "?id=$noReg" : '');
        $nim     = input_post('nim');
        $tanggal = input_post('tanggal');

        $t = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$t || $t->format('Y-m-d') !== $tanggal) {
            kembali_ke_form($form, 'Tanggal registrasi tidak valid.');
        }
        if ($nim === '') {
            kembali_ke_form($form, 'Mahasiswa wajib dipilih.');
        }

        if ($aksi === 'tambah') {
            db_query('INSERT INTO registrasi (tanggal, nim) VALUES (?, ?)', [$tanggal, $nim]);
            flash_set('success', 'Registrasi berhasil ditambahkan.');
        } else {
            // Mengganti NIM akan memindahkan KRS dan nilai ke mahasiswa lain, jadi ditolak
            $berubah = ambil_angka('SELECT COUNT(*) FROM registrasi WHERE noReg = ? AND nim <> ?', [$noReg, $nim]);
            if ($berubah && ambil_angka('SELECT COUNT(*) FROM krskhs WHERE noReg = ?', [$noReg])) {
                kembali_ke_form($form, 'Mahasiswa tidak dapat diganti karena registrasi ini sudah berisi KRS.');
            }
            db_query('UPDATE registrasi SET tanggal = ?, nim = ? WHERE noReg = ?', [$tanggal, $nim, $noReg]);
            flash_set('success', 'Registrasi berhasil diperbarui.');
        }
    }
} catch (mysqli_sql_exception $e) {
    if ($aksi !== 'hapus') {
        kembali_ke_form($form, pesan_error_db($e));
    }
    flash_set('danger', pesan_error_db($e));
}
alihkan('akademik/registrasi.php');
