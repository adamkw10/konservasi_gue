
<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['admin']);

// Nama file hasil download
$filename = 'laporan_checklist_' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// BOM agar karakter terbaca dengan benar di Excel
fwrite($output, "\xEF\xBB\xBF");

// Header kolom
fputcsv($output, [
    'Tanggal',
    'Jam',
    'Nama Guru',
    'NIS',
    'Nama Siswa',
    'Kelas',
    'Perangkat',
    'Tahapan',
    'Kondisi',
    'Status',
    'Keterangan'
], ';');

// Ambil data checklist
$query = "
    SELECT
        c.tanggal,
        c.jam,
        u.nama AS nama_guru,
        s.nis,
        s.nama,
        s.kelas,
        p.nama_perangkat,
        d.tahapan,
        d.kondisi,
        d.status,
        d.keterangan
    FROM checklist c
    LEFT JOIN users u ON u.id_user = c.id_guru
    LEFT JOIN siswa s ON c.nis = s.nis
    JOIN detail_checklist d ON c.id_checklist = d.id_checklist
    JOIN perangkat p ON d.id_perangkat = p.id_perangkat
    ORDER BY c.tanggal DESC, c.jam DESC
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    fclose($output);
    die('Gagal mengambil data: ' . mysqli_error($koneksi));
}

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['tanggal'],
        $row['jam'],
        $row['nama_guru'] ?? 'Data lama/tidak tercatat',
        $row['nis'] ?? '-',
        $row['nama'] ?? '-',
        $row['kelas'] ?? '-',
        $row['nama_perangkat'],
        $row['tahapan'],
        $row['kondisi'],
        $row['status'],
        $row['keterangan']
    ], ';');
}

fclose($output);
exit;
