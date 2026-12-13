<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');
wajib_post('dosen/matakuliah.php');

$aksi   = input_post('aksi');
$kodeMk = strtoupper(input_post('kodeMk'));

try {
    if ($aksi === 'hapus') {
        db_query('DELETE FROM matakuliah WHERE kodeMk = ?', [$kodeMk]);
        flash_set('success', 'Matakuliah berhasil dihapus.');
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $form   = 'dosen/form_matakuliah.php' . ($aksi === 'edit' ? '?id=' . urlencode($kodeMk) : '');
        $namaMk = input_post('namaMk');
        $sks    = (int) input_post('sks');

        // Validasi di server, karena validasi HTML bisa dilewati
        if (!preg_match('/^[A-Z0-9]{6}$/D', $kodeMk)) {
            kembali_ke_form($form, 'Kode MK harus tepat 6 huruf/angka.');
        }
        if ($namaMk === '' || mb_strlen($namaMk) > 40) {
            kembali_ke_form($form, 'Nama matakuliah wajib diisi, maksimal 40 karakter.');
        }
        if ($sks < 1 || $sks > 6) {
            kembali_ke_form($form, 'SKS harus antara 1 sampai 6.');
        }

        if ($aksi === 'tambah') {
            db_query('INSERT INTO matakuliah (kodeMk, namaMk, sks) VALUES (?, ?, ?)', [$kodeMk, $namaMk, $sks]);
            flash_set('success', 'Matakuliah berhasil ditambahkan.');
        } else {
            db_query('UPDATE matakuliah SET namaMk = ?, sks = ? WHERE kodeMk = ?', [$namaMk, $sks, $kodeMk]);
            flash_set('success', 'Matakuliah berhasil diperbarui.');
        }
    }
} catch (mysqli_sql_exception $e) {
    if ($aksi !== 'hapus') {
        kembali_ke_form($form, pesan_error_db($e));
    }
    flash_set('danger', pesan_error_db($e));
}
alihkan('dosen/matakuliah.php');
