<?php
// Mesin PDF terpusat: semua file cetak_*.php memanggil cetak_pdf().
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Membungkus isi laporan dengan kop surat, judul, tanggal cetak, dan tanda tangan,
 * lalu menampilkannya sebagai PDF A4 di browser.
 */
function cetak_pdf(string $judul, string $htmlIsi, string $orientasi = 'portrait', string $namaFile = 'laporan.pdf'): never
{
    // Logo disisipkan langsung sebagai base64, jadi tidak bergantung pada alamat situs.
    // Dompdf butuh ekstensi GD untuk membaca PNG; tanpa GD dipakai versi JPG-nya.
    [$fileLogo, $mime] = extension_loaded('gd') ? ['logo.png', 'image/png'] : ['logo.jpg', 'image/jpeg'];
    $logo    = "data:$mime;base64," . base64_encode(file_get_contents(__DIR__ . "/../assets/img/$fileLogo"));
    $tanggal = format_tanggal(date('Y-m-d'));

    $html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>' . e($judul) . '</title><style>
        @page { margin: 1.5cm; }
        body { font-family: Helvetica, sans-serif; font-size: 10pt; color: #000; }
        .kop { width: 100%; border-bottom: 3px double #000; padding-bottom: 6px; }
        .kop td { text-align: center; vertical-align: middle; }
        .kop .univ { font-size: 15pt; font-weight: bold; }
        .kop .prodi { font-size: 12pt; font-weight: bold; }
        .kop .alamat { font-size: 9pt; }
        h1 { font-size: 13pt; text-align: center; margin: 16px 0 12px; text-transform: uppercase; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #000; padding: 4px 5px; }
        table.data th { background: #e6e6e6; }
        table.data tr { page-break-inside: avoid; }
        .tengah { text-align: center; }
        table.info { margin-bottom: 10px; }
        table.info td { padding: 1px 12px 1px 0; }
        .pengesahan { width: 100%; margin-top: 24px; page-break-inside: avoid; }
        .pengesahan td { vertical-align: top; }
    </style></head><body>
    <table class="kop"><tr>
        <td style="width: 75px"><img src="' . $logo . '" width="65" height="65"></td>
        <td>
            <div class="univ">UNIVERSITAS KRISTEN DUTA WACANA</div>
            <div class="prodi">Fakultas Teknologi Informasi - Program Studi Sistem Informasi</div>
            <div class="alamat">Jl. Dr. Wahidin Sudirohusodo No. 5-25, Yogyakarta 55224</div>
        </td>
        <td style="width: 75px"></td>
    </tr></table>
    <h1>' . e($judul) . '</h1>
    ' . $htmlIsi . '
    <table class="pengesahan"><tr>
        <td>Tanggal cetak: ' . $tanggal . '</td>
        <td style="width: 240px">Yogyakarta, ' . $tanggal . '<br>Ketua Program Studi Sistem Informasi
            <br><br><br><br><br>( ............................................ )</td>
    </tr></table>
    </body></html>';

    $opsi = new Options();
    $opsi->setIsRemoteEnabled(false); // tidak mengambil file dari internet
    $pdf = new Dompdf($opsi);
    $pdf->loadHtml($html, 'UTF-8');
    $pdf->setPaper('A4', $orientasi);
    $pdf->render();
    $pdf->stream($namaFile, ['Attachment' => false]); // false = tampil di tab, bukan langsung diunduh
    exit;
}

/**
 * Membuat tabel HTML. $kolom = judul kolom => nama field, '#' untuk nomor urut.
 * Field yang ada di $tengah ditampilkan rata tengah.
 */
function tabel_pdf(array $kolom, array $data, array $tengah = []): string
{
    $html = '<table class="data"><thead><tr>';
    foreach ($kolom as $judul => $field) {
        $html .= '<th>' . e($judul) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    foreach ($data as $i => $baris) {
        $html .= '<tr>';
        foreach ($kolom as $field) {
            $kelas = $field === '#' || in_array($field, $tengah, true) ? ' class="tengah"' : '';
            $html .= "<td$kelas>" . e($field === '#' ? $i + 1 : ($baris[$field] ?? '-')) . '</td>';
        }
        $html .= '</tr>';
    }
    if (!$data) {
        $html .= '<tr><td class="tengah" colspan="' . count($kolom) . '">Tidak ada data</td></tr>';
    }
    return $html . '</tbody></table>';
}

/** Tabel identitas dua kolom, misalnya NIM dan nama pada KRS. */
function info_pdf(array $info): string
{
    $html = '<table class="info">';
    foreach ($info as $label => $nilai) {
        $html .= '<tr><td>' . e($label) . '</td><td>: ' . e($nilai) . '</td></tr>';
    }
    return $html . '</table>';
}

/** Mengambil registrasi untuk cetak KRS/KHS; mahasiswa hanya boleh mencetak miliknya sendiri. */
function registrasi_untuk_cetak(): array
{
    $reg = ambil_registrasi((int) input_get('noReg'));
    if (!$reg || ($_SESSION['role'] === 'mahasiswa' && $reg['nim'] !== $_SESSION['nim'])) {
        flash_set('danger', 'Registrasi tidak ditemukan atau bukan milik Anda.');
        alihkan(dashboard_role());
    }
    return $reg;
}
