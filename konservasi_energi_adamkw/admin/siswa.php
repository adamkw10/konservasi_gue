
<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['admin']);

$title = 'Data Siswa';

$error = '';
$success = '';
$editData = null;

/* =========================================
   2. PROSES TAMBAH, EDIT, DAN HAPUS
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    /* -------------------------------------
       TAMBAH / SIMPAN EDIT SISWA
    ------------------------------------- */

    if ($action === 'simpan') {

        $nisInput = trim((string) ($_POST['nis'] ?? ''));
        $nis = filter_var($nisInput, FILTER_VALIDATE_INT);

        $nama = trim($_POST['nama'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');

        $nisValid = $nis !== false
            && $nis !== null
            && $nis > 0
            && ctype_digit($nisInput);

        $idLamaInput = trim((string) ($_POST['nis_lama'] ?? ''));

        if (
            $nama === '' ||
            $kelas === '' ||
            !$nisValid
        ) {
            $error = 'NIS harus berupa angka positif. Nama dan kelas wajib diisi.';

        } elseif (
            mb_strlen($nama) > 100 ||
            mb_strlen($kelas) > 10
        ) {
            $error = 'Nama maksimal 100 karakter dan kelas maksimal 10 karakter.';

        } elseif ($idLamaInput !== '') {

            /* EDIT SISWA BERDASARKAN NIS LAMA */

            $nisLama = filter_var(
                $idLamaInput,
                FILTER_VALIDATE_INT
            );

            if (
                $nisLama === false ||
                $nisLama === null ||
                $nisLama <= 0 ||
                !ctype_digit($idLamaInput)
            ) {
                $error = 'NIS lama tidak valid.';
            } else {

                $stmt = $koneksi->prepare(
                    'UPDATE siswa
                     SET nis = ?, nama = ?, kelas = ?
                     WHERE nis = ?'
                );

                $stmt->bind_param(
                    'issi',
                    $nis,
                    $nama,
                    $kelas,
                    $nisLama
                );

                if ($stmt->execute()) {

                    if ($stmt->affected_rows > 0) {
                        $success = 'Data siswa berhasil diperbarui.';
                    } else {

                        $check = $koneksi->prepare(
                            'SELECT nis FROM siswa WHERE nis = ? LIMIT 1'
                        );

                        $check->bind_param('i', $nisLama);
                        $check->execute();

                        $exists = $check->get_result()->num_rows > 0;

                        $check->close();

                        if ($exists) {
                            $success = 'Data siswa tidak mengalami perubahan.';
                        } else {
                            $error = 'Data siswa tidak ditemukan.';
                        }
                    }

                } else {
                    $error = 'Gagal memperbarui data. Pastikan NIS baru belum digunakan.';
                }

                $stmt->close();
            }

        } else {

            /* TAMBAH SISWA BARU */

            $stmt = $koneksi->prepare(
                'INSERT INTO siswa (nis, nama, kelas)
                 VALUES (?, ?, ?)'
            );

            $stmt->bind_param(
                'iss',
                $nis,
                $nama,
                $kelas
            );

            if ($stmt->execute()) {
                $success = 'Data siswa berhasil ditambahkan.';
            } else {
                $error = 'Data gagal ditambahkan. Pastikan NIS belum terdaftar.';
            }

            $stmt->close();
        }

    /* -------------------------------------
       HAPUS SISWA
    ------------------------------------- */

    } elseif ($action === 'hapus') {

        $nis = filter_var(
            $_POST['nis'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($nis === false || $nis === null || $nis <= 0) {

            $error = 'NIS siswa tidak valid.';

        } else {

            $stmt = $koneksi->prepare(
                'DELETE FROM siswa WHERE nis = ?'
            );

            $stmt->bind_param('i', $nis);

            if ($stmt->execute()) {

                if ($stmt->affected_rows > 0) {
                    $success = 'Data siswa berhasil dihapus.';
                } else {
                    $error = 'Data siswa tidak ditemukan.';
                }

            } else {
                $error = 'Siswa tidak dapat dihapus karena mungkin masih memiliki checklist.';
            }

            $stmt->close();
        }
    }
}

/* =========================================
   3. AMBIL DATA SISWA UNTUK EDIT
========================================= */

if (
    isset($_GET['edit']) &&
    ctype_digit((string) $_GET['edit']) &&
    (int) $_GET['edit'] > 0
) {

    $nisEdit = (int) $_GET['edit'];

    $stmt = $koneksi->prepare(
        'SELECT nis, nama, kelas
         FROM siswa
         WHERE nis = ?
         LIMIT 1'
    );

    $stmt->bind_param('i', $nisEdit);
    $stmt->execute();

    $editData = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$editData) {
        $error = 'Data siswa yang ingin diedit tidak ditemukan.';
    }
}

/* =========================================
   4. AMBIL SELURUH DATA SISWA
========================================= */

$rows = $koneksi->query(
    'SELECT nis, nama, kelas
     FROM siswa
     ORDER BY kelas ASC, nama ASC'
);

/* =========================================
   5. HEADER
========================================= */

require __DIR__ . '/../includes/header.php';
?>

<!-- =========================================
     6. NOTIFIKASI
========================================= -->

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


<!-- =========================================
     7. FORM TAMBAH / EDIT SISWA
========================================= -->

<div class="panel mt-0">

    <h2 class="panel-title">
        <?= $editData ? 'Edit Data Siswa' : 'Tambah Siswa' ?>
    </h2>

    <form method="post" class="row g-3">

        <input type="hidden" name="action" value="simpan">

        <?php if ($editData): ?>
            <input
                type="hidden"
                name="nis_lama"
                value="<?= (int) $editData['nis'] ?>"
            >
        <?php endif; ?>

        <!-- NIS -->

        <div class="col-md-3">

            <label class="form-label">NIS</label>

            <input
                type="number"
                class="form-control"
                name="nis"
                min="1"
                value="<?= e((string) ($editData['nis'] ?? '')) ?>"
                required
            >

        </div>

        <!-- Nama -->

        <div class="col-md-5">

            <label class="form-label">Nama Siswa</label>

            <input
                type="text"
                class="form-control"
                name="nama"
                maxlength="100"
                value="<?= e($editData['nama'] ?? '') ?>"
                placeholder="Masukkan nama siswa"
                required
            >

        </div>

        <!-- Kelas -->

        <div class="col-md-2">

            <label class="form-label">Kelas</label>

            <input
                type="text"
                class="form-control"
                name="kelas"
                maxlength="10"
                value="<?= e($editData['kelas'] ?? '') ?>"
                placeholder="Contoh: XI RPL"
                required
            >

        </div>

        <!-- Tombol -->

        <div class="col-md-2 d-flex align-items-end">

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                <?= $editData ? 'Simpan Edit' : 'Tambah' ?>
            </button>

        </div>

        <?php if ($editData): ?>

            <div class="col-12">
                <a
                    href="siswa.php"
                    class="btn btn-outline-secondary"
                >
                    Batal Edit
                </a>
            </div>

        <?php endif; ?>

    </form>

</div>


<!-- =========================================
     8. TABEL DAFTAR SISWA
========================================= -->

<div class="panel">

    <h2 class="panel-title">Daftar Siswa</h2>

    <div class="table-responsive">

        <table class="js-table table table-hover mb-0">

            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($rows && $rows->num_rows > 0): ?>

                    <?php while ($r = $rows->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?= (int) $r['nis'] ?>
                            </td>

                            <td>
                                <?= e($r['nama']) ?>
                            </td>

                            <td>
                                <?= e($r['kelas']) ?>
                            </td>

                            <td class="text-nowrap">

                                <!-- Edit -->

                                <a
                                    href="siswa.php?edit=<?= (int) $r['nis'] ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <!-- Hapus -->

                                <form
                                    method="post"
                                    class="d-inline"
                                    data-confirm="Yakin ingin menghapus data siswa ini?"
                                >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="hapus"
                                    >

                                    <input
                                        type="hidden"
                                        name="nis"
                                        value="<?= (int) $r['nis'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty-state text-center">
                            Belum ada data siswa.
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
require __DIR__ . '/../includes/footer.php';
?>
