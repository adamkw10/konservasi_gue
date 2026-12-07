
<?php
/* =========================================
   1. KONFIGURASI DAN HAK AKSES
========================================= */

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['admin']);

$title = 'Data Perangkat';

$error = '';
$success = '';

$editData = null;

/* =========================================
   2. PROSES FORM
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    /* TAMBAH ATAU UPDATE PERANGKAT */

    if ($action === 'simpan') {

        $id = (int) ($_POST['id_perangkat'] ?? 0);

        $nama = trim($_POST['nama_perangkat'] ?? '');
        $jenis = trim($_POST['jenis'] ?? '');
        $ket = trim($_POST['keterangan'] ?? '');

        if ($nama === '' || $jenis === '') {

            $error = 'Nama perangkat dan jenis wajib diisi.';

        } elseif (mb_strlen($nama) > 100) {

            $error = 'Nama perangkat maksimal 100 karakter.';

        } elseif (mb_strlen($jenis) > 50) {

            $error = 'Jenis perangkat maksimal 50 karakter.';

        } elseif (mb_strlen($ket) > 500) {

            $error = 'Keterangan maksimal 500 karakter.';

        } elseif ($id > 0) {

            $stmt = $koneksi->prepare(
                'UPDATE perangkat
                 SET nama_perangkat = ?,
                     jenis = ?,
                     keterangan = ?
                 WHERE id_perangkat = ?'
            );

            $stmt->bind_param(
                'sssi',
                $nama,
                $jenis,
                $ket,
                $id
            );

            if ($stmt->execute()) {

                if ($stmt->affected_rows > 0) {

                    $success = 'Perangkat berhasil diperbarui.';

                } else {

                    $check = $koneksi->prepare(
                        'SELECT id_perangkat
                         FROM perangkat
                         WHERE id_perangkat = ?
                         LIMIT 1'
                    );

                    $check->bind_param('i', $id);
                    $check->execute();

                    $exists = $check->get_result()->num_rows > 0;

                    $check->close();

                    if ($exists) {
                        $success = 'Data perangkat tidak mengalami perubahan.';
                    } else {
                        $error = 'Perangkat yang akan diedit tidak ditemukan.';
                    }
                }

            } else {

                $error = 'Gagal memperbarui perangkat.';
            }

            $stmt->close();

        } else {

            $stmt = $koneksi->prepare(
                'INSERT INTO perangkat
                    (nama_perangkat, jenis, keterangan)
                 VALUES (?, ?, ?)'
            );

            $stmt->bind_param(
                'sss',
                $nama,
                $jenis,
                $ket
            );

            if ($stmt->execute()) {

                $success = 'Perangkat berhasil ditambahkan.';

            } else {

                $error = 'Gagal menambahkan perangkat.';
            }

            $stmt->close();
        }

    }

    /* HAPUS PERANGKAT */

    elseif ($action === 'hapus') {

        $id = (int) ($_POST['id_perangkat'] ?? 0);

        if ($id < 1) {

            $error = 'ID perangkat tidak valid.';

        } else {

            $stmt = $koneksi->prepare(
                'DELETE FROM perangkat
                 WHERE id_perangkat = ?'
            );

            $stmt->bind_param('i', $id);

            if ($stmt->execute()) {

                if ($stmt->affected_rows > 0) {

                    $success = 'Perangkat berhasil dihapus.';

                } else {

                    $error = 'Perangkat tidak ditemukan.';
                }

            } else {

                $error = 'Perangkat tidak bisa dihapus karena mungkin sudah digunakan dalam checklist.';
            }

            $stmt->close();
        }
    }
}

/* =========================================
   3. AMBIL DATA UNTUK EDIT
========================================= */

if (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {

    $idEdit = (int) $_GET['edit'];

    if ($idEdit > 0) {

        $stmt = $koneksi->prepare(
            'SELECT id_perangkat, nama_perangkat, jenis, keterangan
             FROM perangkat
             WHERE id_perangkat = ?
             LIMIT 1'
        );

        $stmt->bind_param('i', $idEdit);
        $stmt->execute();

        $editData = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$editData) {
            $error = 'Perangkat yang ingin diedit tidak ditemukan.';
        }
    }
}

/* =========================================
   4. AMBIL DATA PERANGKAT DARI DATABASE
========================================= */

$rows = $koneksi->query(
    'SELECT id_perangkat, nama_perangkat, jenis, keterangan
     FROM perangkat
     ORDER BY id_perangkat ASC'
);

if (!$rows) {
    $error = 'Gagal mengambil data perangkat dari database.';
}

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
     7. FORM TAMBAH / EDIT
========================================= -->

<div class="panel mt-0">

    <h2 class="panel-title">
        <?= $editData ? 'Edit Perangkat' : 'Tambah Perangkat' ?>
    </h2>

    <form method="post" class="row g-3">

        <input type="hidden" name="action" value="simpan">

        <input
            type="hidden"
            name="id_perangkat"
            value="<?= (int) ($editData['id_perangkat'] ?? 0) ?>"
        >

        <!-- NAMA PERANGKAT -->

        <div class="col-md-4">

            <label class="form-label">
                Nama Perangkat
            </label>

            <input
                type="text"
                class="form-control"
                name="nama_perangkat"
                maxlength="100"
                value="<?= e($editData['nama_perangkat'] ?? '') ?>"
                placeholder="Contoh: Lampu kelas"
                required
            >

        </div>

        <!-- JENIS -->

        <div class="col-md-3">

            <label class="form-label">
                Jenis
            </label>

            <input
                type="text"
                class="form-control"
                name="jenis"
                maxlength="50"
                value="<?= e($editData['jenis'] ?? '') ?>"
                placeholder="Contoh: Penerangan"
                required
            >

        </div>

        <!-- KETERANGAN -->

        <div class="col-md-3">

            <label class="form-label">
                Keterangan
            </label>

            <input
                type="text"
                class="form-control"
                name="keterangan"
                maxlength="500"
                value="<?= e($editData['keterangan'] ?? '') ?>"
                placeholder="Keterangan perangkat"
            >

        </div>

        <!-- TOMBOL -->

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

                <a href="perangkat.php" class="btn btn-outline-secondary">
                    Batal Edit
                </a>

            </div>

        <?php endif; ?>

    </form>

</div>


<!-- =========================================
     8. TABEL DAFTAR PERANGKAT
========================================= -->

<div class="panel">

    <h2 class="panel-title">
        Daftar Perangkat
    </h2>

    <div class="table-responsive">

        <table class="js-table table table-hover mb-0">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nama Perangkat</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($rows && $rows->num_rows > 0): ?>

                    <?php while ($row = $rows->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?= (int) $row['id_perangkat'] ?>
                            </td>

                            <td>
                                <?= ikon_label($row['nama_perangkat'], $row['jenis']) ?>
                            </td>

                            <td>
                                <?= e($row['jenis']) ?>
                            </td>

                            <td>
                                <?= e($row['keterangan']) ?>
                            </td>

                            <td>

                                <a
                                    href="perangkat.php?edit=<?= (int) $row['id_perangkat'] ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Edit
                                </a>

                                <form
                                    method="post"
                                    class="d-inline"
                                    data-confirm="Yakin ingin menghapus perangkat ini?"
                                >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="hapus"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_perangkat"
                                        value="<?= (int) $row['id_perangkat'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada data perangkat.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
