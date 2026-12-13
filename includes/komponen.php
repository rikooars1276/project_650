<?php
// Potongan tampilan yang dipakai berulang di halaman indeks dan form.

/** Baris judul halaman + tombol [+ Tambah Data] dan [Cetak PDF]. */
function judul_halaman(string $judul, ?string $urlTambah = null, ?string $urlCetak = null): void
{ ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0"><?= e($judul) ?></h1>
        <div class="d-flex gap-2">
            <?php if ($urlTambah): ?>
                <a href="<?= e($urlTambah) ?>" class="btn btn-<?= warna_role() ?>"><i class="bi bi-plus-lg"></i> Tambah Data</a>
            <?php endif ?>
            <?php if ($urlCetak): ?>
                <a href="<?= e($urlCetak) ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak PDF</a>
            <?php endif ?>
        </div>
    </div>
<?php }

/** Opsi <select> dari array nilai => label; nilai lama otomatis selected. */
function opsi(array $daftar, ?string $terpilih): void
{
    foreach ($daftar as $nilai => $label) {
        $selected = (string) $nilai === (string) $terpilih ? ' selected' : '';
        echo '<option value="' . e($nilai) . '"' . $selected . '>' . e($label) . '</option>';
    }
}

/** Sama seperti opsi(), untuk daftar yang nilai dan labelnya sama. */
function opsi_sama(array $daftar, ?string $terpilih): void
{
    opsi(array_combine($daftar, $daftar), $terpilih);
}

/** Kotak pencarian GET, dengan dropdown filter opsional. */
function kotak_cari(string $placeholder, ?string $namaFilter = null, array $opsiFilter = [], string $labelSemua = ''): void
{ ?>
    <form method="get" class="row g-2 mb-3">
        <div class="col-sm-6 col-lg-5">
            <input type="search" name="cari" class="form-control" placeholder="<?= e($placeholder) ?>"
                   aria-label="<?= e($placeholder) ?>" value="<?= e(input_get('cari')) ?>">
        </div>
        <?php if ($namaFilter): ?>
            <div class="col-sm-auto">
                <select name="<?= e($namaFilter) ?>" class="form-select" aria-label="<?= e($labelSemua) ?>">
                    <option value=""><?= e($labelSemua) ?></option>
                    <?php opsi($opsiFilter, input_get($namaFilter)) ?>
                </select>
            </div>
        <?php endif ?>
        <div class="col-auto">
            <button class="btn btn-secondary"><i class="bi bi-search"></i> Cari</button>
            <a href="?" class="btn btn-link">Reset</a>
        </div>
    </form>
<?php }

/** Tombol hapus berupa form POST; konfirmasinya ditangani assets/js/app.js. */
function tombol_hapus(string $urlProses, string $namaPk, $id, string $label): void
{ ?>
    <form method="post" action="<?= e($urlProses) ?>" class="d-inline" data-konfirmasi="Hapus <?= e($label) ?>?">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="<?= e($namaPk) ?>" value="<?= e($id) ?>">
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
    </form>
<?php }

/** Tombol nomor halaman; kata kunci dan filter yang sedang aktif tetap terbawa. */
function tampil_paginasi(array $hal): void
{
    echo '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">';
    echo '<small class="text-muted">Total ' . $hal['total'] . ' data</small>';
    if ($hal['jumlah'] > 1) {
        echo '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0">';
        for ($i = 1; $i <= $hal['jumlah']; $i++) {
            $url   = '?' . http_build_query(['hal' => $i] + $_GET);
            $aktif = $i === $hal['halaman'] ? ' active' : '';
            echo '<li class="page-item' . $aktif . '"><a class="page-link" href="' . e($url) . '">' . $i . '</a></li>';
        }
        echo '</ul></nav>';
    }
    echo '</div>';
}

/** Baris pengganti ketika tabel kosong. */
function baris_kosong(int $kolom, string $pesan = 'Data tidak ditemukan.'): void
{
    echo '<tr><td colspan="' . $kolom . '" class="text-center text-muted py-4">' . e($pesan) . '</td></tr>';
}

/** Kartu angka ringkasan di dashboard. */
function kartu_angka(string $label, $angka, string $ikon): void
{ ?>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100 border-start border-4 border-<?= warna_role() ?>">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small"><?= e($label) ?></div>
                    <div class="fs-3 fw-bold"><?= e($angka) ?></div>
                </div>
                <i class="bi bi-<?= e($ikon) ?> fs-2 text-<?= warna_role() ?>"></i>
            </div>
        </div>
    </div>
<?php }

/** Identitas mahasiswa + tabel KRS/KHS + total SKS dan IPS (read-only). */
function tampil_krs(array $reg, array $krs): void
{ ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-sm-6 col-lg-3"><small class="text-muted d-block">NIM</small><?= e($reg['nim']) ?></div>
                <div class="col-sm-6 col-lg-3"><small class="text-muted d-block">Nama</small><?= e($reg['nama']) ?></div>
                <div class="col-sm-6 col-lg-3"><small class="text-muted d-block">Program Studi</small><?= e($reg['prodi'] ?? '-') ?></div>
                <div class="col-sm-6 col-lg-3"><small class="text-muted d-block">Tanggal Registrasi</small><?= format_tanggal($reg['tanggal']) ?></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Grup</th><th>Jadwal</th><th>Dosen</th><th>Nilai</th></tr></thead>
                <tbody>
                <?php foreach ($krs as $i => $k): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($k['kodeMk']) ?></td>
                        <td><?= e($k['namaMk']) ?></td>
                        <td><?= e($k['sks']) ?></td>
                        <td><?= e($k['grup']) ?></td>
                        <td><?= e("{$k['hari']}, {$k['waktu']}") ?></td>
                        <td><?= e($k['namaDosen']) ?></td>
                        <td><?= $k['nilai'] === null ? '<span class="text-muted">Belum dinilai</span>' : e($k['nilai']) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if (!$krs) { baris_kosong(8, 'KRS masih kosong.'); } ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex flex-wrap gap-4">
            <span>Total SKS: <strong><?= array_sum(array_column($krs, 'sks')) ?></strong></span>
            <span>IPS: <strong><?= format_ip(hitung_ip($krs)) ?></strong></span>
        </div>
    </div>
<?php }
