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
    exit('Gagal mengambil data: ' . e($koneksi->error));
}

$landscape = !empty($data['landscape']);
$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tglCetak = date('j') . ' ' . $bulan[(int) date('n')] . ' ' . date('Y');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($data['judul']) ?></title>
<style>
  @page { size: A4 <?= $landscape ? 'landscape' : 'portrait' ?>; margin: 14mm; }
  * { box-sizing: border-box; }
  body { font-family: "Segoe UI", Arial, sans-serif; color: #111; font-size: 12px; margin: 0; padding: 24px; background: #fff; }
  .toolbar { display: flex; gap: 8px; margin-bottom: 20px; }
  .toolbar button, .toolbar a { padding: 8px 16px; border-radius: 8px; border: 1px solid #0866e8; background: #0866e8; color: #fff; font-size: 13px; cursor: pointer; text-decoration: none; }
  .toolbar a { background: #fff; color: #0866e8; }
  .kop { text-align: center; border-bottom: 3px double #111; padding-bottom: 10px; margin-bottom: 14px; }
  .kop h1 { font-size: 18px; margin: 0 0 4px; }
  .kop p { margin: 0; color: #444; }
  .meta { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 11px; color: #333; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #555; padding: 5px 7px; text-align: left; vertical-align: top; }
  th { background: #e9eef6; font-size: 11px; text-transform: uppercase; }
  td.no, th.no { width: 32px; text-align: center; }
  thead { display: table-header-group; }
  tr { page-break-inside: avoid; }
  .kosong { text-align: center; padding: 24px; color: #666; }
  .ttd { margin-top: 36px; display: flex; justify-content: flex-end; page-break-inside: avoid; }
  .ttd div { width: 220px; text-align: center; }
  .ttd .space { height: 64px; }
  @media print { .toolbar { display: none; } body { padding: 0; } }
</style>
</head>
<body>
<div class="toolbar">
  <button type="button" onclick="window.print()">🖨 Cetak</button>
  <a href="javascript:window.close()">Tutup</a>
</div>

<div class="kop">
  <h1><?= e(strtoupper($data['judul'])) ?></h1>
  <p>Sistem Informasi Konservasi Energi</p>
</div>

<div class="meta">
  <div>
    <div><strong>Filter:</strong> <?= e($data['catatan']) ?></div>
    <div><strong>Total baris:</strong> <?= count($data['baris']) ?></div>
  </div>
  <div style="text-align:right">
    <div><strong>Dicetak:</strong> <?= e($tglCetak . ', ' . date('H:i')) ?> WIB</div>
    <div><strong>Oleh:</strong> <?= e($_SESSION['nama'] ?? 'Admin') ?></div>
  </div>
</div>

<table>
  <thead>
    <tr>
      <th class="no">No.</th>
      <?php foreach ($data['kolom'] as $k): ?><th><?= e($k) ?></th><?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
  <?php if ($data['baris']): $no = 1; foreach ($data['baris'] as $row): ?>
    <tr>
      <td class="no"><?= $no++ ?></td>
      <?php foreach ($row as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?>
    </tr>
  <?php endforeach; else: ?>
    <tr><td class="kosong" colspan="<?= count($data['kolom']) + 1 ?>">Tidak ada data.</td></tr>
  <?php endif; ?>
  </tbody>
</table>

<div class="ttd">
  <div>
    <div>Mengetahui,</div>
    <div>Administrator</div>
    <div class="space"></div>
    <div><strong><?= e($_SESSION['nama'] ?? 'Admin') ?></strong></div>
  </div>
</div>

<script>
  // Dialog cetak terbuka otomatis setelah halaman termuat
  window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });
</script>
</body>
</html>
