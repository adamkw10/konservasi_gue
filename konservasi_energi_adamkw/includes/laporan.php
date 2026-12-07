<?php
/* =========================================================
   Pembantu laporan: dipakai bersama oleh halaman Admin,
   export.php (CSV) dan cetak.php (Print).
   Jenis laporan: checklist (khusus Admin)
========================================================= */

const LAPORAN_JENIS = ['checklist'];

/** Ambil & validasi filter dari $_GET (khusus checklist). */
function laporan_filter(array $src): array
{
    $tgl = function ($v) {
        $v = trim((string) $v);
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : '';
    };

    return [
        'guru'   => isset($src['guru']) ? (int) $src['guru'] : 0,
        'dari'   => $tgl($src['dari'] ?? ''),
        'sampai' => $tgl($src['sampai'] ?? ''),
    ];
}

/** Query string filter, untuk disambung ke URL export/cetak. */
function laporan_query(array $filter): string
{
    return http_build_query(array_filter([
        'guru'   => $filter['guru'] ?: null,
        'dari'   => $filter['dari'] ?: null,
        'sampai' => $filter['sampai'] ?: null,
    ], fn($v) => $v !== null && $v !== ''));
}

/** WHERE untuk checklist (nilai sudah divalidasi, aman disambung). */
function laporan_where_checklist(mysqli $db, array $f): string
{
    $w = [];
    if ($f['guru'] > 0)       $w[] = 'c.id_guru = ' . (int) $f['guru'];
    elseif ($f['guru'] === -1) $w[] = 'c.id_guru IS NULL';
    if ($f['dari'] !== '')    $w[] = "c.tanggal >= '" . $db->real_escape_string($f['dari']) . "'";
    if ($f['sampai'] !== '')  $w[] = "c.tanggal <= '" . $db->real_escape_string($f['sampai']) . "'";
    return $w ? 'WHERE ' . implode(' AND ', $w) : '';
}

/** Teks ringkas filter aktif (untuk judul cetak). */
function laporan_deskripsi_filter(mysqli $db, array $f): string
{
    $parts = [];
    if ($f['guru'] > 0) {
        $s = $db->prepare('SELECT nama FROM users WHERE id_user = ?');
        $s->bind_param('i', $f['guru']);
        $s->execute();
        $n = $s->get_result()->fetch_assoc()['nama'] ?? null;
        $s->close();
        $parts[] = 'Guru: ' . ($n ?? '-');
    } elseif ($f['guru'] === -1) {
        $parts[] = 'Guru: Data lama/tidak tercatat';
    }
    if ($f['dari'] !== '')   $parts[] = 'Dari: ' . $f['dari'];
    if ($f['sampai'] !== '') $parts[] = 'Sampai: ' . $f['sampai'];
    return $parts ? implode(' | ', $parts) : 'Semua data';
}

/**
 * Kembalikan ['judul','kolom'=>[],'baris'=>[[]],'catatan'] atau null.
 */
function ambil_laporan(mysqli $db, string $jenis, array $f = []): ?array
{
    $baris = [];

    switch ($jenis) {
        case 'checklist':
            $f += ['guru' => 0, 'dari' => '', 'sampai' => ''];
            $where = laporan_where_checklist($db, $f);
            $sql = "
                SELECT c.id_checklist, c.tanggal, c.jam, u.nama AS nama_guru,
                       s.nis, s.nama, s.kelas, p.nama_perangkat,
                       d.tahapan, d.kondisi, d.status, d.keterangan
                FROM checklist c
                LEFT JOIN users u ON u.id_user = c.id_guru
                LEFT JOIN siswa s ON s.nis = c.nis
                INNER JOIN detail_checklist d ON d.id_checklist = c.id_checklist
                INNER JOIN perangkat p ON p.id_perangkat = d.id_perangkat
                $where
                ORDER BY c.id_checklist ASC, d.id_detail ASC";
            $r = $db->query($sql);
            if (!$r) return null;
            while ($x = $r->fetch_assoc()) {
                $baris[] = [
                    $x['id_checklist'], $x['tanggal'], $x['jam'],
                    $x['nama_guru'] ?? 'Data lama/tidak tercatat',
                    $x['nis'] ?? '-', $x['nama'] ?? '-', $x['kelas'] ?? '-',
                    $x['nama_perangkat'], $x['tahapan'], $x['kondisi'],
                    $x['status'], $x['keterangan'] ?? '',
                ];
            }
            return ['judul' => 'Laporan Checklist Konservasi Energi',
                    'kolom' => ['ID Checklist', 'Tanggal', 'Jam', 'Nama Guru', 'NIS', 'Nama Siswa', 'Kelas',
                                'Perangkat', 'Tahapan', 'Kondisi', 'Status', 'Keterangan'],
                    'baris' => $baris, 'catatan' => laporan_deskripsi_filter($db, $f), 'landscape' => true];
    }
    return null;
}

/** Cegah CSV/formula injection saat dibuka di Excel. */
function csv_aman($v): string
{
    $v = (string) ($v ?? '');
    if ($v !== '' && (strpbrk($v[0], "=+@\t\r") !== false || ($v[0] === '-' && strlen($v) > 1))) {
        return "'" . $v;
    }
    return $v;
}

/** Tombol Unduh CSV + Cetak untuk dipasang di halaman admin. */
function tombol_laporan(string $jenis, string $query = ''): string
{
    $q   = $query !== '' ? '&' . $query : '';
    $csv = 'export.php?jenis=' . urlencode($jenis) . $q;
    $prn = 'cetak.php?jenis='  . urlencode($jenis) . $q;
    return '<div class="d-flex gap-2 flex-wrap no-print">'
         . '<a href="' . e($csv) . '" class="btn btn-success btn-sm">⬇ Unduh CSV</a>'
         . '<a href="' . e($prn) . '" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">🖨 Cetak</a>'
         . '</div>';
}
