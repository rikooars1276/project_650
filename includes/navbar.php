<?php
// Menu navigasi berbeda untuk tiap role
$daftarMenu = [
    'dosen' => [
        'index.php'      => 'Dashboard',
        'matakuliah.php' => 'Matakuliah',
        'data_dosen.php' => 'Dosen',
        'jadwal.php'     => 'Jadwal',
        'nilai_krs.php'  => 'Input Nilai',
    ],
    'akademik' => [
        'index.php'      => 'Dashboard',
        'mahasiswa.php'  => 'Mahasiswa',
        'registrasi.php' => 'Registrasi',
    ],
    'mahasiswa' => [
        'index.php'          => 'Dashboard',
        'registrasi_krs.php' => 'Registrasi & KRS',
        'lihat_krs.php'      => 'Lihat KRS/KHS',
    ],
];
$role    = $_SESSION['role'];
$halaman = basename($_SERVER['SCRIPT_NAME']);
// Latar kuning (akademik) butuh teks gelap agar terbaca
$tema = $role === 'akademik' ? 'light' : 'dark';
?>
<nav class="navbar navbar-expand-lg bg-<?= warna_role() ?> shadow-sm" data-bs-theme="<?= $tema ?>">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL . '/' . dashboard_role() ?>">
            <i class="bi bi-mortarboard-fill"></i> SIA 2026
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <?php foreach ($daftarMenu[$role] as $file => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $file === $halaman ? 'active fw-semibold' : '' ?>"
                           href="<?= BASE_URL . "/$role/$file" ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach ?>
            </ul>
            <span class="navbar-text me-3"><i class="bi bi-person-circle"></i> <?= e($_SESSION['nama']) ?></span>
            <a class="btn btn-sm btn-outline-<?= $tema === 'dark' ? 'light' : 'dark' ?>" href="<?= BASE_URL ?>/auth/logout.php">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </div>
</nav>
