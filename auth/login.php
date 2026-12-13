<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
if (sudah_login()) {
    alihkan(dashboard_role());
}
$judul = 'Login';
$lama  = isian_lama();
require '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-sm-9 col-md-6 col-lg-4">
        <div class="card shadow-sm mt-4">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Logo" width="72" height="72">
                    <h1 class="h5 mt-3 mb-0">Sistem Informasi Akademik</h1>
                    <small class="text-muted">Universitas Kristen Duta Wacana</small>
                </div>
                <form method="post" action="proses_login.php">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username / NIM / NIK</label>
                        <input type="text" id="username" name="username" class="form-control" required autofocus
                               autocomplete="username" value="<?= e($lama['username'] ?? '') ?>">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php';
