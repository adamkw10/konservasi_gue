<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/laporan.php';

wajib_role(['admin']);

$title = 'Data Checklist';

// Filter: guru (0 = semua, -1 = data lama tanpa guru, >0 = id guru) + rentang tanggal
$filter      = laporan_filter($_GET);
$filterGuru  = $filter['guru'];
$whereGuru   = laporan_where_checklist($koneksi, $filter);
$queryFilter = laporan_query($filter);
$daftarGuru  = $koneksi->query("SELECT id_user, nama FROM users WHERE level='Guru' ORDER BY nama");

/* =========================================
   3. AMBIL SELURUH DATA CHECKLIST
========================================= */

$sql = "
    SELECT
        c.id_checklist,
        c.tanggal,
        c.jam,
        u.nama AS nama_guru,
        s.nama,
        s.kelas,
        p.nama_perangkat,
        d.tahapan,
        d.kondisi,
        d.status,
        d.keterangan
    FROM checklist c
    LEFT JOIN users u
        ON u.id_user = c.id_guru
    LEFT JOIN siswa s
        ON s.nis = c.nis
    INNER JOIN detail_checklist d
        ON d.id_checklist = c.id_checklist
    INNER JOIN perangkat p
        ON p.id_perangkat = d.id_perangkat
    $whereGuru
    ORDER BY
        c.tanggal DESC,
        c.jam DESC,
        d.id_detail DESC
";

$rows = $koneksi->query($sql);

/* =========================================
   4. TAMPILKAN HEADER
========================================= */

require __DIR__ . '/../includes/header.php';
?>

<!-- =========================================
     5. TABEL RIWAYAT CHECKLIST
========================================= -->

<div class="panel mt-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <h2 class="panel-title mb-0">
            Seluruh Riwayat Checklist
        </h2>

        <?= tombol_laporan('checklist', $queryFilter) ?>

    </div>

    <form method="get" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label">Filter berdasarkan guru</label>
            <select name="guru" class="form-select" onchange="this.form.submit()">
                <option value="0">Semua guru</option>
                <option value="-1" <?= $filterGuru === -1 ? 'selected' : '' ?>>Data lama/tidak tercatat</option>
                <?php if ($daftarGuru): while ($g = $daftarGuru->fetch_assoc()): ?>
                    <option value="<?= (int) $g['id_user'] ?>" <?= $filterGuru === (int) $g['id_user'] ? 'selected' : '' ?>><?= e($g['nama']) ?></option>
                <?php endwhile; endif; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Dari tanggal</label>
            <input type="date" name="dari" class="form-control" value="<?= e($filter['dari']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" name="sampai" class="form-control" value="<?= e($filter['sampai']) ?>">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="checklist.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">

        <table class="js-table table table-hover mb-0">

            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Guru</th>
                    <th>Siswa (jika ada)</th>
                    <th>Kelas</th>
                    <th>Perangkat</th>
                    <th>Tahapan</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($rows && $rows->num_rows > 0): ?>

                    <?php while ($r = $rows->fetch_assoc()): ?>

                        <tr>

                            <!-- Waktu Checklist -->
                            <td>
                                <?= e($r['tanggal']) ?>
                                <br>
                                <small class="text-secondary">
                                    <?= e($r['jam']) ?>
                                </small>
                            </td>

                            <!-- Nama Guru -->
                            <td><?= e($r['nama_guru'] ?: 'Data lama/tidak tercatat') ?></td>

                            <!-- Nama Siswa -->
                            <td>
                                <?= e($r['nama'] ?: '-') ?>
                            </td>

                            <!-- Kelas -->
                            <td>
                                <?= e($r['kelas'] ?: '-') ?>
                            </td>

                            <!-- Nama Perangkat -->
                            <td>
                                <?= ikon_label($r['nama_perangkat']) ?>
                            </td>

                            <!-- Tahapan -->
                            <td>
                                <?= e($r['tahapan']) ?>
                            </td>

                            <!-- Kondisi -->
                            <td>
                                <?= e($r['kondisi']) ?>
                            </td>

                            <!-- Status Checklist -->
                            <td>
                                <?php if ($r['status'] === 'Ya'): ?>

                                    <span class="badge bg-success">
                                        Ya
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">
                                        Tidak
                                    </span>

                                <?php endif; ?>
                            </td>

                            <!-- Keterangan -->
                            <td>
                                <?= e($r['keterangan'] ?? '') ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="empty-state text-center">
                            Belum ada data checklist.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- =========================================
     6. FOOTER
========================================= -->

<?php
require __DIR__ . '/../includes/footer.php';
?>
