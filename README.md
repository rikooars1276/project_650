# Sistem Informasi Akademik (Jadwal Kuliah)

PHP native + MySQL (mysqli) + Bootstrap 5 + Dompdf. Butuh PHP 8.1 ke atas.

## Instalasi di XAMPP

1. Letakkan folder ini di `C:\xampp\htdocs\project_650`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Siapkan database `db_650rikoo` lewat phpMyAdmin:
   - **Jika `db_650rikoo` sudah ada**, jangan impor `database/db_650rikoo.sql`, karena berkas itu menghapus lalu membuat ulang semua tabel.
   - **Jika belum ada** (komputer lain), buat database `db_650rikoo`, lalu impor `database/db_650rikoo.sql`.
4. Semua akun login (41) sudah termasuk di dalam `db_650rikoo.sql`.
5. Buka `http://localhost/project_650`.

Jika nama folder diubah, sesuaikan `BASE_URL` di `config/helper.php`.

## Akun uji

| Role | Username | Password |
|---|---|---|
| Biro Akademik | `admin` | `admin123` |
| Dosen | NIK, mis. `20E0001` | sama dengan NIK |
| Mahasiswa | NIM, mis. `72220001` | sama dengan NIM |


## Tentang tabel `pengguna`

- Role `biro_akademik` di database disebut `akademik` di aplikasi (lihat `PETA_ROLE` di `config/helper.php`).
- Tabel ini tidak punya kolom NIK/NIM. Username dosen = NIK dan username mahasiswa = NIM.
- Tidak ada Foreign Key ke `dosen`/`mahasiswa`, jadi akun dibuat, diubah, dan dihapus oleh PHP dalam satu transaksi.

## Hak akses tiap file

| File | Role |
|---|---|
| `index.php`, `auth/*` | semua (tanpa login) |
| `dosen/*` (termasuk `form_*` dan `proses_*`) | dosen |
| `akademik/*` (termasuk `form_*`, `proses_*`, `detail_registrasi.php`) | akademik |
| `mahasiswa/*` (termasuk `proses_krs.php`) | mahasiswa |
| `laporan/cetak_matakuliah.php`, `cetak_dosen.php`, `cetak_jadwal.php` | dosen |
| `laporan/cetak_mahasiswa.php` | akademik |
| `laporan/cetak_presensi.php` | dosen (kelas sendiri), akademik |
| `laporan/cetak_krs.php`, `cetak_khs.php` | mahasiswa (milik sendiri), akademik |
| `config/`, `includes/`, `laporan/pdf_engine.php` | bukan halaman, hanya dipanggil file lain |

## Skenario uji end-to-end

Memakai data di `db_650rikoo`.

1. Login `admin` / `admin123`. Buka **Mahasiswa > Tambah Data**, isi NIM `72260001`, nama, prodi, kota, lalu simpan. Keluar.
2. Login `72260001` / `72260001`. Buka **Registrasi & KRS**, klik **Buat Registrasi Semester**.
3. Ambil 3 kelas: `MDSI01`, `MDSI07`, dan `TPSI14`. Total harus 8 SKS dan IPS masih `-`. Keluar.
4. Login `20E0001` / `20E0001`. Di **Input Nilai**, pilih kelas `MDSI01`, beri nilai **A**, simpan. Pilih kelas `MDSI07`, beri nilai **B+**, simpan. Keluar.
5. Login lagi sebagai `72260001`. Di **Lihat KRS/KHS**, IPS harus **3.58** = (2 x 4.0 + 3 x 3.3) / 5. `TPSI14` belum dinilai sehingga tidak dihitung.
6. Klik **Cetak KHS**. PDF terbuka di tab baru dengan IPS yang sama.
7. Uji penolakan:
   - Sebagai mahasiswa, buka `/dosen/jadwal.php` dan `/laporan/cetak_khs.php?noReg=999`. Keduanya harus ditolak.
   - Sebagai dosen, hapus matakuliah `MDSI01`. Harus muncul pesan bahwa data masih dipakai.

## Upload ke InfinityFree

1. Buat database di Control Panel, lalu impor `database/db_650rikoo.sql` lewat phpMyAdmin.
2. Ubah `$host`, `$user`, `$pass`, `$db` di `config/koneksi.php` sesuai menu MySQL Databases.
3. Ubah `BASE_URL` di `config/helper.php` menjadi `''` jika file diletakkan langsung di `htdocs`.
4. Upload semua file termasuk folder `vendor/`, tetapi **jangan** upload folder `database/` (berisi hash password).
5. Pilih PHP 8.1 ke atas, dan ganti password akun yang mudah ditebak.

**Periksa dulu sebelum hari presentasi:** pengguna forum InfinityFree melaporkan bahwa hosting gratisnya
mungkin tidak mendukung VIEW dan Foreign Key. Setelah impor, pastikan `view_jadwal` ada dan tabelnya InnoDB.
Tanpa view, halaman jadwal/KRS tidak jalan. Tanpa Foreign Key, data yang masih dipakai bisa terhapus.

## Mengganti logo

Ganti `assets/img/logo.png` **dan** `assets/img/logo.jpg`. Dompdf memerlukan ekstensi GD untuk membaca PNG;
jika GD tidak aktif (bawaan XAMPP), PDF memakai versi JPG.

## Isi folder `database/`

| File | Kegunaan |
|---|---|
| `db_650rikoo.sql` | ekspor lengkap database yang dipakai aplikasi (untuk komputer lain/hosting) |
| `data_sementara.sql`, `data_sementara_update.sql` | data modul (15 dosen, 25 mahasiswa, 50 matakuliah, 50 jadwal) |
| `backup_*.sql` | cadangan |
| `db_650.sql`, `akun_uji.sql` | hanya untuk database lama `db_650` |
