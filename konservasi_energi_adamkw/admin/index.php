
<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['admin']);

$title = 'Dashboard Admin';

/* =========================================
   2. FUNGSI MENGHITUNG DATA
========================================= */

function countRows(mysqli $db, string $table): int
{
    $allowedTables = [
        'siswa',
        'users',
        'perangkat',
        'checklist'
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $result = $db->query(
        "SELECT COUNT(*) AS total FROM `$table`"
    );

    if (!$result) {
        return 0;
    }

    return (int) ($result->fetch_assoc()['total'] ?? 0);
}

/* =========================================
   3. STATISTIK DASHBOARD
========================================= */

$totalSiswa = countRows($koneksi, 'siswa');

$totalGuru = 0;

$resultGuru = $koneksi->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE LOWER(level) = 'guru'"
);

if ($resultGuru) {
    $totalGuru = (int) (
        $resultGuru->fetch_assoc()['total'] ?? 0
    );
}

$totalPerangkat = countRows($koneksi, 'perangkat');

$totalChecklist = countRows($koneksi, 'checklist');

/* =========================================
   4. CHECKLIST TERBARU
========================================= */

$sqlRecent = "
    SELECT
        c.id_checklist,
        c.tanggal,
        c.jam,
        s.nama,
        s.kelas,
        u.nama AS nama_guru
    FROM checklist c
    LEFT JOIN siswa s
        ON s.nis = c.nis
    LEFT JOIN users u
        ON u.id_user = c.id_guru
    ORDER BY
        c.tanggal DESC,
        c.jam DESC,
        c.id_checklist DESC
    LIMIT 6
";

$recent = $koneksi->query($sqlRecent);

/* =========================================
   5. TAMPILKAN HEADER
========================================= */

require __DIR__ . '/../includes/header.php';
?>

<!-- =========================================
     6. BANNER SELAMAT DATANG
========================================= -->

<div class="welcome-banner">

    <div>
        <h2>
            Selamat datang,
            <?= e($_SESSION['nama'] ?? 'Admin') ?>!
        </h2>

        <p>
            Kelola data siswa, perangkat, akun pengguna,
            dan laporan checklist melalui satu dashboard
            yang praktis.
        </p>
    </div>

    <div class="welcome-art">💻 💡</div>

</div>


<!-- =========================================
     7. KARTU STATISTIK
========================================= -->

<div class="row g-3">

    <!-- Total Siswa -->

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon">🧑‍🎓</div>

            <div>
                <div class="stat-label">Total Siswa</div>

                <div class="stat-number">
                    <?= $totalSiswa ?>
                </div>

                <div class="stat-note">
                    Data siswa terdaftar
                </div>
            </div>

        </div>
    </div>


    <!-- Total Guru -->

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon dark">👥</div>

            <div>
                <div class="stat-label">Total Guru</div>

                <div class="stat-number">
                    <?= $totalGuru ?>
                </div>

                <div class="stat-note">
                    Akun guru terdaftar
                </div>
            </div>

        </div>
    </div>


    <!-- Total Perangkat -->

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon">🔌</div>

            <div>
                <div class="stat-label">Total Perangkat</div>

                <div class="stat-number">
                    <?= $totalPerangkat ?>
                </div>

                <div class="stat-note">
                    Perangkat terdata
                </div>
            </div>

        </div>
    </div>


    <!-- Total Checklist -->

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">

            <div class="stat-icon dark">📋</div>

            <div>
                <div class="stat-label">Total Checklist</div>

                <div class="stat-number">
                    <?= $totalChecklist ?>
                </div>

                <div class="stat-note">
                    Laporan tersimpan
                </div>
            </div>

        </div>
    </div>

</div>


<!-- =========================================
     8. TABEL CHECKLIST TERBARU
========================================= -->

<div class="panel">

    <h2 class="panel-title">

        <span>
            <span class="accent">📋</span>
            Checklist Terbaru
        </span>

        <a
            href="checklist.php"
            class="btn btn-sm btn-outline-primary"
        >
            Lihat Semua
        </a>

    </h2>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>ID Checklist</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recent && $recent->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($r = $recent->fetch_assoc()): ?>

                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>

                            <td>
                                <?= e($r['nama'] ?: ('Guru: ' . ($r['nama_guru'] ?: '-'))) ?>
                            </td>

                            <td>
                                <?= e($r['kelas'] ?: '-') ?>
                            </td>

                            <td>
                                <?= e($r['tanggal']) ?>
                            </td>

                            <td>
                                <?= e($r['jam']) ?>
                            </td>

                            <td>
                                #<?= (int) $r['id_checklist'] ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty-state text-center">
                            Belum ada checklist yang tercatat.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- =========================================
     9. FOOTER
========================================= -->

<?php
panel_perangkat($koneksi);
require __DIR__ . '/../includes/footer.php';
?>
