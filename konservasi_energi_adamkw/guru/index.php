
<?php

// =============================================
// KONFIGURASI DAN AUTENTIKASI
// =============================================

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['guru']);

$title = 'Dashboard Guru';


// =============================================
// MENGAMBIL DATA STATISTIK
// =============================================

// Total siswa
$resultSiswa = $koneksi->query(
    'SELECT COUNT(*) AS total FROM siswa'
);

$totalSiswa = $resultSiswa
    ? (int) $resultSiswa->fetch_assoc()['total']
    : 0;


// Total perangkat
$resultPerangkat = $koneksi->query(
    'SELECT COUNT(*) AS total FROM perangkat'
);

$totalPerangkat = $resultPerangkat
    ? (int) $resultPerangkat->fetch_assoc()['total']
    : 0;


// Total laporan checklist
$resultChecklist = $koneksi->query(
    'SELECT COUNT(*) AS total FROM checklist WHERE id_guru = ' . (int) $_SESSION['id_user']
);

$totalChecklist = $resultChecklist
    ? (int) $resultChecklist->fetch_assoc()['total']
    : 0;


// =============================================
// HEADER HALAMAN
// =============================================

require __DIR__ . '/../includes/header.php';

?>


<!-- =========================================
     BANNER SELAMAT DATANG
========================================= -->

<div class="welcome-banner">

    <div>

        <h2>
            Halo, <?= e($_SESSION['nama'] ?? 'Guru') ?>!
        </h2>

        <p>
            Selamat datang di dashboard Konservasi Energi.
            Pantau data perangkat dan riwayat checklist siswa
            untuk membantu memastikan perangkat digunakan
            dengan tertib dan hemat energi.
        </p>

    </div>

    <div class="welcome-art" aria-hidden="true">
        📋
    </div>

</div>


<!-- =========================================
     KARTU STATISTIK
========================================= -->

<div class="row g-3">

    <!-- Total Siswa -->
    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-icon" aria-hidden="true">
                🧑‍🎓
            </div>

            <div>

                <div class="stat-label">
                    Total Siswa
                </div>

                <div class="stat-number">
                    <?= $totalSiswa ?>
                </div>

            </div>

        </div>

    </div>


    <!-- Total Perangkat -->
    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-icon" aria-hidden="true">
                🔌
            </div>

            <div>

                <div class="stat-label">
                    Total Perangkat
                </div>

                <div class="stat-number">
                    <?= $totalPerangkat ?>
                </div>

            </div>

        </div>

    </div>


    <!-- Total Checklist -->
    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-icon dark" aria-hidden="true">
                📋
            </div>

            <div>

                <div class="stat-label">
                    Checklist Tercatat
                </div>

                <div class="stat-number">
                    <?= $totalChecklist ?>
                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================================
     AKSES CEPAT
========================================= -->

<div class="panel">

    <h2 class="panel-title">
        Akses Cepat
    </h2>

    <p class="text-secondary">
        Pilih menu untuk melihat perangkat atau memeriksa
        laporan checklist konservasi energi siswa.
    </p>

    <div class="d-flex flex-wrap gap-2">

        <a href="siswa.php" class="btn btn-outline-primary">Data Siswa</a>
        <a href="perangkat.php" class="btn btn-outline-primary">Edit Data Perangkat</a>
        <a href="checklist.php" class="btn btn-primary">Isi Checklist & Riwayat</a>

    </div>

</div>


<?php

// =============================================
// FOOTER HALAMAN
// =============================================

panel_perangkat($koneksi);
require __DIR__ . '/../includes/footer.php';

?>
