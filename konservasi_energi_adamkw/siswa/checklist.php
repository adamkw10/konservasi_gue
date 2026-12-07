
<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['siswa']);

$title = 'Checklist Saya';

/* =========================================
   2. AMBIL PROFIL SISWA
========================================= */

$username = (string) ($_SESSION['username'] ?? '');
$nis = ctype_digit($username) ? (int) $username : 0;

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
   3. PROSES SIMPAN CHECKLIST
========================================= */

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$profil) {
        $error = 'Profil siswa tidak ditemukan. Hubungi admin.';
    } else {

        $idPerangkat = (int) ($_POST['id_perangkat'] ?? 0);
        $tahapan = strtoupper(trim($_POST['tahapan'] ?? ''));
        $kondisi = trim($_POST['kondisi'] ?? '');
        $status = trim($_POST['status'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        $tahapanValid = [
            'SEBELUM',
            'SELAMA',
            'SESUDAH',
            '5R'
        ];

        /* Validasi data */

        if (
            $idPerangkat < 1 ||
            !in_array($tahapan, $tahapanValid, true) ||
            $kondisi === '' ||
            mb_strlen($kondisi) > 100 ||
            !in_array($status, ['Ya', 'Tidak'], true)
        ) {
            $error = 'Lengkapi perangkat, tahapan, kondisi, dan status dengan benar.';
        } elseif (mb_strlen($keterangan) > 500) {
            $error = 'Keterangan maksimal 500 karakter.';
        } else {

            /* Periksa apakah perangkat tersedia */

            $stmt = $koneksi->prepare(
                'SELECT id_perangkat
                 FROM perangkat
                 WHERE id_perangkat = ?
                 LIMIT 1'
            );

            $stmt->bind_param('i', $idPerangkat);
            $stmt->execute();

            $perangkat = $stmt->get_result()->fetch_assoc();

            $stmt->close();

            if (!$perangkat) {
                $error = 'Perangkat yang dipilih tidak ditemukan.';
            } else {

                /* Simpan checklist dalam transaksi */

                $koneksi->begin_transaction();

                try {
                    $tanggal = date('Y-m-d');
                    $jam = date('H:i:s');

                    /* Simpan data utama checklist */

                    $stmt = $koneksi->prepare(
                        'INSERT INTO checklist (nis, tanggal, jam)
                         VALUES (?, ?, ?)'
                    );

                    $stmt->bind_param(
                        'iss',
                        $nis,
                        $tanggal,
                        $jam
                    );

                    if (!$stmt->execute()) {
                        throw new Exception('Gagal menyimpan checklist.');
                    }

                    $idChecklist = $koneksi->insert_id;

                    $stmt->close();

                    /* Simpan detail checklist */

                    $stmt = $koneksi->prepare(
                        'INSERT INTO detail_checklist
                        (
                            id_checklist,
                            id_perangkat,
                            tahapan,
                            kondisi,
                            status,
                            keterangan
                        )
                        VALUES (?, ?, ?, ?, ?, ?)'
                    );

                    $stmt->bind_param(
                        'iissss',
                        $idChecklist,
                        $idPerangkat,
                        $tahapan,
                        $kondisi,
                        $status,
                        $keterangan
                    );

                    if (!$stmt->execute()) {
                        throw new Exception('Gagal menyimpan detail checklist.');
                    }

                    $stmt->close();

                    /* Simpan transaksi */

                    $koneksi->commit();

                    $success = 'Checklist berhasil disimpan.';

                } catch (Throwable $e) {

                    $koneksi->rollback();

                    $error = 'Checklist gagal disimpan. Periksa data dan coba lagi.';
                }
            }
        }
    }
}

/* =========================================
   4. AMBIL DATA PERANGKAT
========================================= */

$devices = $koneksi->query(
    'SELECT id_perangkat, nama_perangkat, jenis
     FROM perangkat
     ORDER BY nama_perangkat ASC'
);

/* =========================================
   5. AMBIL RIWAYAT CHECKLIST SISWA
========================================= */

$history = null;

if ($profil) {

    $stmt = $koneksi->prepare(
        'SELECT
            c.id_checklist,
            c.tanggal,
            c.jam,
            p.nama_perangkat,
            d.tahapan,
            d.kondisi,
            d.status,
            d.keterangan
         FROM checklist c
         INNER JOIN detail_checklist d
            ON d.id_checklist = c.id_checklist
         INNER JOIN perangkat p
            ON p.id_perangkat = d.id_perangkat
         WHERE c.nis = ?
         ORDER BY
            c.tanggal DESC,
            c.jam DESC,
            d.id_detail DESC'
    );

    $stmt->bind_param('i', $nis);
    $stmt->execute();

    $history = $stmt->get_result();
}

/* =========================================
   6. TAMPILAN HALAMAN
========================================= */

require __DIR__ . '/../includes/header.php';
?>

<!-- Notifikasi -->

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
    <div class="alert alert-success">
        <?= e($success) ?>
    </div>
<?php endif; ?>


<?php if (!$profil): ?>

    <div class="alert alert-warning">
        Profil siswa tidak ditemukan.
        Pastikan username login sama dengan NIS di tabel siswa.
    </div>

<?php else: ?>

    <!-- Form Checklist -->

    <div class="panel mt-0">

        <h2 class="panel-title">Isi Checklist Perangkat</h2>

        <p class="text-secondary">
            Nama:
            <strong><?= e($profil['nama']) ?></strong>

            · Kelas:
            <strong><?= e($profil['kelas']) ?></strong>

            <br>

            <small>
                Tanggal dan jam dicatat otomatis saat checklist disimpan.
            </small>
        </p>

        <form method="post" class="row g-3">

            <!-- Pilih Perangkat -->

            <div class="col-md-6">
                <label class="form-label">Perangkat</label>

                <select
                    class="form-select"
                    name="id_perangkat"
                    required
                >
                    <option value="">Pilih perangkat</option>

                    <?php if ($devices): ?>
                        <?php while ($d = $devices->fetch_assoc()): ?>
                            <option value="<?= (int) $d['id_perangkat'] ?>">
                                <?= ikon_emoji($d['nama_perangkat'], $d['jenis']) ?> <?= e($d['nama_perangkat']) ?>
                                — <?= e($d['jenis']) ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </select>
            </div>

            <!-- Pilih Tahapan -->

            <div class="col-md-6">
                <label class="form-label">Tahapan</label>

                <select
                    class="form-select"
                    name="tahapan"
                    required
                >
                    <option value="">Pilih tahapan</option>
                    <option value="SEBELUM">Sebelum</option>
                    <option value="SELAMA">Selama</option>
                    <option value="SESUDAH">Sesudah</option>
                    <option value="5R">5R</option>
                </select>
            </div>

            <!-- Kondisi Perangkat -->

            <div class="col-md-6">
                <label class="form-label">Kondisi Perangkat</label>

                <input
                    type="text"
                    class="form-control"
                    name="kondisi"
                    maxlength="100"
                    placeholder="Contoh: Baik, kabel terpasang"
                    required
                >
            </div>

            <!-- Status Checklist -->

            <div class="col-md-6">
                <label class="form-label">Status Checklist</label>

                <select
                    class="form-select"
                    name="status"
                    required
                >
                    <option value="">Pilih status</option>
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                </select>
            </div>

            <!-- Keterangan -->

            <div class="col-12">
                <label class="form-label">
                    Keterangan (opsional)
                </label>

                <textarea
                    class="form-control"
                    name="keterangan"
                    rows="2"
                    maxlength="500"
                    placeholder="Tambahkan catatan jika diperlukan"
                ></textarea>
            </div>

            <!-- Tombol Simpan -->

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    Simpan Checklist
                </button>
            </div>

        </form>

    </div>


    <!-- Riwayat Checklist -->

    <div class="panel">

        <h2 class="panel-title">Riwayat Checklist Saya</h2>

        <div class="table-responsive">

            <table class="js-table table table-hover mb-0">

                <thead>
                    <tr>
                        <th>Tanggal/Jam</th>
                        <th>Perangkat</th>
                        <th>Tahapan</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($history && $history->num_rows > 0): ?>

                        <?php while ($r = $history->fetch_assoc()): ?>

                            <tr>
                                <td>
                                    <?= e($r['tanggal']) ?>
                                    <br>
                                    <small><?= e($r['jam']) ?></small>
                                </td>

                                <td>
                                    <?= ikon_label($r['nama_perangkat']) ?>
                                </td>

                                <td>
                                    <?= e($r['tahapan']) ?>
                                </td>

                                <td>
                                    <?= e($r['kondisi']) ?>
                                </td>

                                <td>
                                    <?php if ($r['status'] === 'Ya'): ?>
                                        <span class="badge bg-success">Ya</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Tidak</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= e($r['keterangan'] ?? '') ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-state text-center">
                                Belum ada checklist.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

<?php endif; ?>

<?php
require __DIR__ . '/../includes/footer.php';
?>
