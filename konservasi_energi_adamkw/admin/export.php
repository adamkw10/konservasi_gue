<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/laporan.php';

wajib_role(['admin']);

$jenis = $_GET['jenis'] ?? '';
if (!in_array($jenis, LAPORAN_JENIS, true)) {
    http_response_code(400);
    exit('Jenis laporan tidak valid.');
}

$data = ambil_laporan($koneksi, $jenis, laporan_filter($_GET));
if ($data === null) {
    http_response_code(500);
    exit('Gagal mengambil data: ' . $koneksi->error);
}

$filename = 'laporan_' . $jenis . '_' . date('Y-m-d_His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
fputcsv($out, $data['kolom'], ';');
foreach ($data['baris'] as $row) {
    fputcsv($out, array_map('csv_aman', $row), ';');
}
fclose($out);
exit;
