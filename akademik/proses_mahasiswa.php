<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('akademik');
wajib_post('akademik/mahasiswa.php');

$aksi = input_post('aksi');
$nim  = input_post('nim');

// Data mahasiswa dan akun loginnya diubah dalam satu transaksi
try {
    if ($aksi === 'hapus') {
        $koneksi->begin_transaction();
        db_query('DELETE FROM mahasiswa WHERE nim = ?', [$nim]);
        db_query("DELETE FROM pengguna WHERE username = ? AND role = 'mahasiswa'", [$nim]);
        $koneksi->commit();
        flash_set('success', 'Mahasiswa dan akun loginnya berhasil dihapus.');
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $form  = 'akademik/form_mahasiswa.php' . ($aksi === 'edit' ? '?id=' . urlencode($nim) : '');
        $nama  = input_post('nama');
        $kota  = input_post('kota');
        $prodi = input_post('prodi');

        if (!preg_match('/^[0-9]{8}$/D', $nim)) {
            kembali_ke_form($form, 'NIM harus tepat 8 angka.');
        }
        if ($nama === '' || mb_strlen($nama) > 35) {
            kembali_ke_form($form, 'Nama wajib diisi, maksimal 35 karakter.');
        }
        if ($kota === '' || mb_strlen($kota) > 25) {
            kembali_ke_form($form, 'Kota wajib diisi, maksimal 25 karakter.');
        }
        if (!in_array($prodi, DAFTAR_PRODI, true)) {
            kembali_ke_form($form, 'Program studi tidak valid.');
        }

        $koneksi->begin_transaction();
        if ($aksi === 'tambah') {
            db_query('INSERT INTO mahasiswa (nim, nama, kota, prodi) VALUES (?, ?, ?, ?)', [$nim, $nama, $kota, $prodi]);
            buat_akun($nim, $nama, 'mahasiswa');
            $pesan = "Mahasiswa berhasil ditambahkan. Akun login: username dan password awal = $nim.";
        } else {
            // Kolom hobi dan foto tidak disentuh
            db_query('UPDATE mahasiswa SET nama = ?, kota = ?, prodi = ? WHERE nim = ?', [$nama, $kota, $prodi, $nim]);
            db_query("UPDATE pengguna SET nama_lengkap = ? WHERE username = ? AND role = 'mahasiswa'", [$nama, $nim]);
            $pesan = 'Mahasiswa berhasil diperbarui.';
        }
        $koneksi->commit();
        flash_set('success', $pesan);
    }
} catch (mysqli_sql_exception $e) {
    $koneksi->rollback();
    if ($aksi !== 'hapus') {
        kembali_ke_form($form, pesan_error_db($e));
    }
    flash_set('danger', pesan_error_db($e));
}
alihkan('akademik/mahasiswa.php');
