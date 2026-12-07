<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['siswa']);

$title = 'Daftar Perangkat';

/* =========================================
   2. AMBIL DATA PERANGKAT
========================================= */

$rows = $koneksi->query(
    'SELECT id_perangkat, nama_perangkat, jenis, keterangan
     FROM perangkat
     ORDER BY nama_perangkat ASC'
);

$perangkat = [];
$daftarJenis = [];
while ($rows && ($r = $rows->fetch_assoc())) {
    $perangkat[] = $r;
    $daftarJenis[$r['jenis']] = true;
}
ksort($daftarJenis);

/* =========================================
   3. TAMPILKAN HEADER
========================================= */

require __DIR__ . '/../includes/header.php';
?>

<div class="panel mt-0">

    <h2 class="panel-title">
        <span><span class="accent">🔌</span>Daftar Perangkat</span>
        <span class="badge-soft"><?= count($perangkat) ?> perangkat</span>
    </h2>

    <?php if ($perangkat): ?>

        <div class="row g-3 align-items-center mb-4">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="cariPerangkat" class="form-control" placeholder="Cari nama atau keterangan perangkat...">
                </div>
            </div>
            <div class="col-md-7 chip-row" id="chipJenis">
                <button type="button" class="filter-chip active" data-jenis="">Semua</button>
                <?php foreach (array_keys($daftarJenis) as $j): ?>
                    <button type="button" class="filter-chip" data-jenis="<?= e($j) ?>">
                        <span class="chip-emoji"><?= ikon_emoji($j, $j) ?></span><span><?= e($j) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3" id="gridPerangkat">
            <?php foreach ($perangkat as $r): ?>
                <div class="col dev-col"
                     data-jenis="<?= e($r['jenis']) ?>"
                     data-teks="<?= e(mb_strtolower($r['nama_perangkat'] . ' ' . $r['jenis'] . ' ' . ($r['keterangan'] ?? ''), 'UTF-8')) ?>">
                    <div class="dev-card">
                        <div class="d-flex align-items-center gap-3">
                            <?= ikon_chip($r['nama_perangkat'], $r['jenis']) ?>
                            <div>
                                <h3><?= e($r['nama_perangkat']) ?></h3>
                                <span class="badge-soft"><?= e($r['jenis']) ?></span>
                            </div>
                        </div>
                        <p><?= e($r['keterangan'] ?: 'Tidak ada keterangan.') ?></p>
                        <span class="dev-id">ID perangkat #<?= (int) $r['id_perangkat'] ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="empty-state d-none" id="kosongPerangkat">Tidak ada perangkat yang cocok 🔍</div>

        <script>
        (function () {
            var input = document.getElementById('cariPerangkat');
            var chips = document.querySelectorAll('#chipJenis .filter-chip');
            var cards = document.querySelectorAll('#gridPerangkat .dev-col');
            var kosong = document.getElementById('kosongPerangkat');
            var jenisAktif = '';

            function terapkan() {
                var q = input.value.trim().toLowerCase();
                var tampil = 0;
                cards.forEach(function (c) {
                    var ok = (!jenisAktif || c.dataset.jenis === jenisAktif) &&
                             (!q || c.dataset.teks.indexOf(q) !== -1);
                    c.style.display = ok ? '' : 'none';
                    if (ok) tampil++;
                });
                kosong.classList.toggle('d-none', tampil !== 0);
            }

            input.addEventListener('input', terapkan);
            chips.forEach(function (b) {
                b.addEventListener('click', function () {
                    chips.forEach(function (x) { x.classList.remove('active'); });
                    b.classList.add('active');
                    jenisAktif = b.dataset.jenis;
                    terapkan();
                });
            });
        })();
        </script>

    <?php else: ?>
        <div class="empty-state">Belum ada perangkat.</div>
    <?php endif; ?>

</div>

<?php
require __DIR__ . '/../includes/footer.php';
?>
