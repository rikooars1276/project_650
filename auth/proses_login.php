<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
wajib_post('auth/login.php');

function login_gagal(string $pesan): never
{
    unset($_POST['password']); // password tidak boleh ikut tersimpan di session
    kembali_ke_form('auth/login.php', $pesan);
}

$akun = ambil_satu('SELECT * FROM pengguna WHERE username = ?', [input_post('username')]);
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

// Pesan dibuat sama agar orang lain tidak bisa menebak username mana yang terdaftar
if (!$akun || !password_verify($password, $akun['password_hash'])) {
    login_gagal('Username atau password salah.');
}

$role = PETA_ROLE[$akun['role']] ?? null;
if (!$role) {
    login_gagal('Role akun tidak dikenali. Hubungi Biro Akademik.');
}

// Tabel pengguna tidak punya kolom nik/nim: username dosen = NIK, username mahasiswa = NIM
$nama = $akun['nama_lengkap'];
$nik = $nim = null;
if ($role === 'dosen') {
    $dosen = ambil_satu('SELECT nik, namaDosen FROM dosen WHERE nik = ?', [$akun['username']]);
    if (!$dosen) {
        login_gagal('Akun ini tidak terhubung dengan data dosen.');
    }
    [$nik, $nama] = [$dosen['nik'], $dosen['namaDosen']];
} elseif ($role === 'mahasiswa') {
    $mhs = ambil_satu('SELECT nim, nama FROM mahasiswa WHERE nim = ?', [$akun['username']]);
    if (!$mhs) {
        login_gagal('Akun ini tidak terhubung dengan data mahasiswa.');
    }
    [$nim, $nama] = [$mhs['nim'], $mhs['nama']];
}

session_regenerate_id(true); // ID session baru setelah login (mencegah session fixation)
$_SESSION = ['role' => $role, 'username' => $akun['username'], 'nama' => $nama, 'nik' => $nik, 'nim' => $nim];
alihkan(dashboard_role());
