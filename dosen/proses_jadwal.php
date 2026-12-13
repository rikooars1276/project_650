<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');
wajib_post('dosen/jadwal.php');

$aksi     = input_post('aksi');
$jadwalId = (int) input_post('jadwalId');

try {
    if ($aksi === 'hapus') {
        db_query('DELETE FROM jadwal WHERE jadwalId = ?', [$jadwalId]);
        flash_set('success', 'Jadwal berhasil dihapus.');
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $form   = 'dosen/form_jadwal.php' . ($aksi === 'edit' ? "?id=$jadwalId" : '');
        $hari   = input_post('hari');
        $waktu  = input_post('waktu');
        $kodeMk = input_post('kodeMk');
        $grup   = input_post('grup');
        $nik    = input_post('nik');
        $ruang  = input_post('ruang');

        if (!in_array($hari, DAFTAR_HARI, true) || !in_array($waktu, DAFTAR_WAKTU, true) || !in_array($grup, DAFTAR_GRUP, true)) {
            kembali_ke_form($form, 'Hari, waktu, atau grup tidak valid.');
        }
        if ($kodeMk === '' || $nik === '') {
            kembali_ke_form($form, 'Mata kuliah dan dosen wajib dipilih.');
        }
        if ($ruang === '' || mb_strlen($ruang) > 25) {
            kembali_ke_form($form, 'Ruang wajib diisi, maksimal 25 karakter.');
        }

        // Cek bentrok ruang/dosen pada hari dan waktu yang sama.
        // jadwalId <> ? supaya saat edit, jadwal tidak dianggap bentrok dengan dirinya sendiri.
        $bentrok = ambil_satu(
            'SELECT * FROM view_jadwal
             WHERE hari = ? AND waktu = ? AND jadwalId <> ? AND (ruang = ? OR nik = ?) LIMIT 1',
            [$hari, $waktu, $aksi === 'edit' ? $jadwalId : 0, $ruang, $nik]
        );
        if ($bentrok) {
            $penyebab = $bentrok['nik'] === $nik
                ? "dosen {$bentrok['namaDosen']} sudah mengajar"
                : "ruang {$bentrok['ruang']} sudah dipakai untuk";
            kembali_ke_form($form, "Jadwal bentrok: $penyebab {$bentrok['namaMk']} grup {$bentrok['grup']} pada $hari, $waktu.");
        }

        $isi = [$hari, $waktu, $kodeMk, $grup, $nik, $ruang];
        if ($aksi === 'tambah') {
            db_query('INSERT INTO jadwal (hari, waktu, kodeMk, grup, nik, ruang) VALUES (?, ?, ?, ?, ?, ?)', $isi);
            flash_set('success', 'Jadwal berhasil ditambahkan.');
        } else {
            db_query(
                'UPDATE jadwal SET hari = ?, waktu = ?, kodeMk = ?, grup = ?, nik = ?, ruang = ? WHERE jadwalId = ?',
                [...$isi, $jadwalId]
            );
            flash_set('success', 'Jadwal berhasil diperbarui.');
        }
    }
} catch (mysqli_sql_exception $e) {
    if ($aksi !== 'hapus') {
        kembali_ke_form($form, pesan_error_db($e));
    }
    flash_set('danger', pesan_error_db($e));
}
alihkan('dosen/jadwal.php');
