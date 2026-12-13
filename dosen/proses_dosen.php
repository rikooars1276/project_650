<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role('dosen');
wajib_post('dosen/data_dosen.php');

$aksi = input_post('aksi');
$nik  = strtoupper(input_post('nik'));

// Tabel dosen dan pengguna diubah bersamaan, jadi dibungkus transaksi:
// berhasil semua, atau dibatalkan semua.
try {
    if ($aksi === 'hapus') {
        if ($nik === $_SESSION['nik']) {
            flash_set('danger', 'Anda tidak dapat menghapus data Anda sendiri.');
            alihkan('dosen/data_dosen.php');
        }
        $koneksi->begin_transaction();
        db_query('DELETE FROM dosen WHERE nik = ?', [$nik]);
        db_query("DELETE FROM pengguna WHERE username = ? AND role = 'dosen'", [$nik]);
        $koneksi->commit();
        flash_set('success', 'Dosen dan akun loginnya berhasil dihapus.');
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $form = 'dosen/form_dosen.php' . ($aksi === 'edit' ? '?id=' . urlencode($nik) : '');
        $nama = input_post('namaDosen');

        if (!preg_match('/^[A-Z0-9]{7}$/D', $nik)) {
            kembali_ke_form($form, 'NIK harus tepat 7 huruf/angka.');
        }
        if ($nama === '' || mb_strlen($nama) > 35) {
            kembali_ke_form($form, 'Nama dosen wajib diisi, maksimal 35 karakter.');
        }

        $koneksi->begin_transaction();
        if ($aksi === 'tambah') {
            db_query('INSERT INTO dosen (nik, namaDosen) VALUES (?, ?)', [$nik, $nama]);
            buat_akun($nik, $nama, 'dosen');
            $pesan = "Dosen berhasil ditambahkan. Akun login: username dan password awal = $nik.";
        } else {
            db_query('UPDATE dosen SET namaDosen = ? WHERE nik = ?', [$nama, $nik]);
            db_query("UPDATE pengguna SET nama_lengkap = ? WHERE username = ? AND role = 'dosen'", [$nama, $nik]);
            $pesan = 'Dosen berhasil diperbarui.';
        }
        $koneksi->commit();
        flash_set('success', $pesan);
        if ($nik === $_SESSION['nik']) {
            $_SESSION['nama'] = $nama; // nama di navbar ikut berubah
        }
    }
} catch (mysqli_sql_exception $e) {
    $koneksi->rollback();
    if ($aksi !== 'hapus') {
        kembali_ke_form($form, pesan_error_db($e));
    }
    flash_set('danger', pesan_error_db($e));
}
alihkan('dosen/data_dosen.php');
