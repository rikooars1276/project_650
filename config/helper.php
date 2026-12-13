<?php
// Kumpulan fungsi global yang dipakai di semua halaman.

// Alamat dasar aplikasi. Di hosting (file langsung di htdocs) ubah menjadi ''.
const BASE_URL = '/project_650';

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    // samesite=Lax: cookie login tidak ikut terkirim pada form POST dari situs lain
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// ---------------------------------------------------------------- Konstanta

// Nilai kolom pengguna.role di database => nama role (sekaligus nama folder) di aplikasi
const PETA_ROLE = ['dosen' => 'dosen', 'biro_akademik' => 'akademik', 'mahasiswa' => 'mahasiswa'];

const DAFTAR_HARI  = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const DAFTAR_WAKTU = ['07:30-10:00', '10:30-13:00', '13:30-16:00'];
const DAFTAR_GRUP  = ['A', 'B', 'C'];
const DAFTAR_PRODI = ['Sistem Informasi', 'Informatika'];
const BOBOT = ['A' => 4.0, 'A-' => 3.7, 'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7,
               'C+' => 2.3, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];

const MAKS_SKS    = 24;  // batas SKS per registrasi
const PER_HALAMAN = 10;  // jumlah baris per halaman tabel

// Potongan ORDER BY agar hari urut Senin..Sabtu, bukan urut abjad
const URUT_JADWAL = "FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), waktu, ruang";

// ---------------------------------------------------------------- Database

/** Menjalankan query sebagai prepared statement. Parameter angka di-bind sebagai integer. */
function db_query(string $sql, array $params = []): mysqli_stmt
{
    global $koneksi;
    $stmt = $koneksi->prepare($sql);
    if ($params) {
        $tipe = '';
        foreach ($params as $p) {
            $tipe .= is_int($p) ? 'i' : 's';
        }
        $stmt->bind_param($tipe, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

/** Mengambil semua baris hasil SELECT. */
function ambil_semua(string $sql, array $params = []): array
{
    return db_query($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
}

/** Mengambil satu baris, atau null jika tidak ada. */
function ambil_satu(string $sql, array $params = []): ?array
{
    return db_query($sql, $params)->get_result()->fetch_assoc() ?: null;
}

/** Mengambil satu angka, misalnya hasil COUNT(*) atau SUM(). */
function ambil_angka(string $sql, array $params = []): int
{
    return (int) (db_query($sql, $params)->get_result()->fetch_row()[0] ?? 0);
}

/** Mengubah error MySQL menjadi pesan yang mudah dipahami pengguna. */
function pesan_error_db(mysqli_sql_exception $e): string
{
    switch ($e->getCode()) {
        case 1451:
            return 'Data tidak dapat dihapus atau diubah karena masih dipakai oleh data lain.';
        case 1062:
            return 'Data dengan kode/nomor tersebut sudah terdaftar.';
        case 1452:
            return 'Data yang dipilih tidak ditemukan. Silakan pilih ulang dari daftar.';
    }
    error_log($e->getMessage()); // detail teknis hanya masuk log, tidak ditampilkan
    return 'Terjadi kesalahan pada database. Silakan coba lagi.';
}

// ---------------------------------------------------------------- Input & output

/** Escape output HTML (mencegah XSS). */
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

/** Membaca input GET/POST sebagai teks; input berbentuk array dianggap kosong. */
function input_get(string $nama): string
{
    return is_string($_GET[$nama] ?? null) ? trim($_GET[$nama]) : '';
}

function input_post(string $nama): string
{
    return is_string($_POST[$nama] ?? null) ? trim($_POST[$nama]) : '';
}

/** Membungkus kata kunci untuk LIKE; tanda % dan _ dari pengguna dianggap huruf biasa. */
function pola_cari(string $cari): string
{
    return '%' . addcslashes($cari, '%_\\') . '%';
}

function format_tanggal(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t);
}

function hari_ini(): string
{
    return ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w')];
}

// ---------------------------------------------------------------- Redirect & flash message

/** Pindah halaman. $path dihitung dari folder aplikasi, misalnya 'dosen/jadwal.php'. */
function alihkan(string $path): never
{
    header('Location: ' . BASE_URL . '/' . $path);
    exit;
}

/** Menyimpan pesan sekali tampil. $tipe = warna alert Bootstrap: success, danger, warning, info. */
function flash_set(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

/** Menampilkan pesan flash lalu menghapusnya dari session. */
function flash_show(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="alert alert-' . e($f['tipe']) . ' alert-dismissible fade show" role="alert">'
       . e($f['pesan'])
       . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
}

/** Kembali ke form dengan pesan error; isian tadi disimpan supaya tidak perlu diketik ulang. */
function kembali_ke_form(string $path, string $pesan): never
{
    $_SESSION['isian_lama'] = $_POST;
    flash_set('danger', $pesan);
    alihkan($path);
}

/** Mengambil isian form yang gagal disimpan (sekali pakai). */
function isian_lama(): array
{
    $data = $_SESSION['isian_lama'] ?? [];
    unset($_SESSION['isian_lama']);
    return array_filter($data, 'is_string');
}

// ---------------------------------------------------------------- Login & hak akses

function sudah_login(): bool
{
    return isset($_SESSION['role']);
}

function dashboard_role(): string
{
    return $_SESSION['role'] . '/index.php';
}

function cek_login(): void
{
    if (!sudah_login()) {
        flash_set('warning', 'Silakan login terlebih dahulu.');
        alihkan('auth/login.php');
    }
}

/** Membatasi halaman untuk role tertentu, misalnya cek_role('dosen', 'akademik'). */
function cek_role(string ...$roles): void
{
    cek_login();
    if (!in_array($_SESSION['role'], $roles, true)) {
        flash_set('danger', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        alihkan(dashboard_role());
    }
}

/** File proses hanya boleh dijalankan lewat form POST, bukan dengan membuka URL-nya. */
function wajib_post(string $kembali): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        alihkan($kembali);
    }
}

/** Warna tema Bootstrap tiap role, sesuai warna aktor pada Use Case Diagram. */
function warna_role(): string
{
    return ['dosen' => 'success', 'akademik' => 'warning', 'mahasiswa' => 'danger'][$_SESSION['role']];
}

// ---------------------------------------------------------------- Akun pengguna

/** Membuat akun login. Username dan password awal = NIK/NIM. */
function buat_akun(string $username, string $nama, string $role): void
{
    db_query(
        'INSERT INTO pengguna (username, nama_lengkap, password_hash, role) VALUES (?, ?, ?, ?)',
        [$username, $nama, password_hash($username, PASSWORD_DEFAULT), $role]
    );
}

// ---------------------------------------------------------------- Paginasi

/** Menghitung halaman aktif dan OFFSET dari jumlah data. */
function hitung_halaman(int $total): array
{
    $jumlah  = max(1, (int) ceil($total / PER_HALAMAN));
    $halaman = min(max(1, (int) input_get('hal')), $jumlah);
    return ['total' => $total, 'jumlah' => $jumlah, 'halaman' => $halaman,
            'offset' => ($halaman - 1) * PER_HALAMAN];
}

// ---------------------------------------------------------------- KRS, KHS, dan IP

/** Bobot angka sebuah nilai huruf; null jika belum dinilai. */
function bobot_nilai(?string $nilai): ?float
{
    return BOBOT[$nilai ?? ''] ?? null;
}

/** Isi KRS satu registrasi, lengkap dengan jadwal, SKS, dan nilainya. */
function ambil_krs(int $noReg): array
{
    return ambil_semua(
        'SELECT k.idKrs, k.nilai, v.* FROM krskhs k
         JOIN view_jadwal v ON v.jadwalId = k.jadwalId
         WHERE k.noReg = ? ORDER BY ' . URUT_JADWAL,
        [$noReg]
    );
}

/** Data registrasi beserta identitas mahasiswanya. */
function ambil_registrasi(int $noReg): ?array
{
    return ambil_satu(
        'SELECT r.noReg, r.tanggal, m.nim, m.nama, m.prodi
         FROM registrasi r JOIN mahasiswa m ON m.nim = r.nim WHERE r.noReg = ?',
        [$noReg]
    );
}

/** Registrasi aktif = registrasi terbaru milik mahasiswa; hanya KRS ini yang boleh diubah. */
function registrasi_aktif(string $nim): ?array
{
    return ambil_satu(
        'SELECT noReg, tanggal FROM registrasi WHERE nim = ? ORDER BY tanggal DESC, noReg DESC LIMIT 1',
        [$nim]
    );
}

/**
 * Indeks Prestasi = jumlah(SKS x bobot) / jumlah SKS.
 * Mata kuliah yang belum dinilai dilewati. Hasil null jika belum ada nilai sama sekali,
 * sehingga tidak pernah terjadi pembagian dengan nol.
 */
function hitung_ip(array $krs): ?float
{
    $sks = 0;
    $mutu = 0.0;
    foreach ($krs as $baris) {
        $bobot = bobot_nilai($baris['nilai']);
        if ($bobot !== null) {
            $sks  += $baris['sks'];
            $mutu += $baris['sks'] * $bobot;
        }
    }
    return $sks > 0 ? $mutu / $sks : null;
}

/** IPK dihitung dari nilai di semua registrasi milik mahasiswa. */
function hitung_ipk(string $nim): ?float
{
    return hitung_ip(ambil_semua(
        'SELECT k.nilai, v.sks FROM krskhs k
         JOIN registrasi r ON r.noReg = k.noReg
         JOIN view_jadwal v ON v.jadwalId = k.jadwalId
         WHERE r.nim = ?',
        [$nim]
    ));
}

function format_ip(?float $ip): string
{
    return $ip === null ? '-' : number_format($ip, 2);
}

/**
 * Memeriksa apakah sebuah jadwal boleh ditambahkan ke KRS.
 * Mengembalikan alasan penolakan, atau null jika boleh. Dipakai oleh tampilan
 * (menonaktifkan tombol) dan oleh proses_krs.php (validasi sebenarnya di server).
 */
function alasan_tolak_krs(array $jadwal, array $krs): ?string
{
    foreach ($krs as $ambil) {
        if ($ambil['jadwalId'] === $jadwal['jadwalId']) {
            return 'Kelas ini sudah diambil';
        }
    }
    foreach ($krs as $ambil) {
        if ($ambil['kodeMk'] === $jadwal['kodeMk']) {
            return 'Mata kuliah sama sudah diambil di grup ' . $ambil['grup'];
        }
    }
    foreach ($krs as $ambil) {
        if ($ambil['hari'] === $jadwal['hari'] && $ambil['waktu'] === $jadwal['waktu']) {
            return 'Bentrok dengan ' . $ambil['namaMk'];
        }
    }
    if (array_sum(array_column($krs, 'sks')) + $jadwal['sks'] > MAKS_SKS) {
        return 'Melebihi batas ' . MAKS_SKS . ' SKS';
    }
    return null;
}
