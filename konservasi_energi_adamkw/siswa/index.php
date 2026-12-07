
<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['siswa']);

$title = 'Dashboard Siswa';

/* =========================================
   2. AMBIL DATA PROFIL SISWA
========================================= */

$username = (string) ($_SESSION['username'] ?? '');

$nis = ctype_digit($username)
    ? (int) $username
    : 0;

$profil = null;

if ($nis > 0) {
    $stmt = $koneksi->prepare(
        'SELECT nis, nama, kelas
         FROM siswa
         WHERE nis = ?
         LIMIT 1'
    );

    $stmt->bind_param('i', $nis);
    $stmt->execute();

    $profil = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}

/* =========================================
   3. HITUNG TOTAL CHECKLIST SISWA
========================================= */

$totalChecklist = 0;

if ($profil) {
    $stmt = $koneksi->prepare(
        'SELECT COUNT(*) AS total
         FROM checklist
         WHERE nis = ?'
    );

    $stmt->bind_param('i', $nis);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    $totalChecklist = (int) ($result['total'] ?? 0);

    $stmt->close();
}

/* =========================================
   4. TAMPILKAN HEADER
========================================= */

require __DIR__ . '/../includes/header.php';
?>

<!-- =========================================
     5. BANNER SELAMAT DATANG
========================================= -->

<div class="welcome-banner">

    <div>
        <h2>
            Selamat datang,
            <?= e($profil['nama'] ?? ($_SESSION['nama'] ?? 'Siswa')) ?>!
        </h2>

        <p>
            Lihat daftar perangkat dan isi checklist penggunaan
            perangkat dengan tanggal serta jam pencatatan otomatis.
        </p>
    </div>

    <div class="welcome-art">💡</div>

</div>


<!-- =========================================
     6. INFORMASI SISWA
========================================= -->

<?php if (!$profil): ?>

    <div class="alert alert-warning">
        Profil siswa tidak ditemukan.
        Pastikan username akun siswa sama dengan NIS pada tabel siswa.
    </div>

<?php else: ?>

    <div class="row g-3">

        <!-- Informasi Kelas -->

        <div class="col-md-6">
            <div class="stat-card">

                <div class="stat-icon">🧑‍🎓</div>

                <div>
                    <div class="stat-label">Kelas</div>

                    <div class="stat-number">
                        <?= e($profil['kelas']) ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Total Checklist -->

        <div class="col-md-6">
            <div class="stat-card">

                <div class="stat-icon dark">📋</div>

                <div>
                    <div class="stat-label">Checklist Tercatat</div>

                    <div class="stat-number">
                        <?= $totalChecklist ?>
                    </div>
                </div>

            </div>
        </div>

    </div>

<?php endif; ?>


<!-- =========================================
     7. MENU SISWA
========================================= -->

<div class="panel">

    <h2 class="panel-title">Menu Siswa</h2>

    <a
        href="perangkat.php"
        class="btn btn-outline-primary me-2"
    >
        Lihat Perangkat
    </a>

    <a
        href="checklist.php"
        class="btn btn-primary"
    >
        Isi Checklist
    </a>

</div>


<!-- =========================================
     8. FOOTER
========================================= -->

<?php
panel_perangkat($koneksi);
require __DIR__ . '/../includes/footer.php';
?>
