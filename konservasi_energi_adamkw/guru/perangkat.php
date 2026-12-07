<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';
wajib_role(['guru']);
$title = 'Data Perangkat';
$error = '';
$success = '';
$editData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id = (int)($_POST['id_perangkat'] ?? 0);
    $nama = trim($_POST['nama_perangkat'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $ket = trim($_POST['keterangan'] ?? '');

    if ($id < 1 || $nama === '' || $jenis === '') {
        $error = 'Nama, jenis, dan perangkat yang dipilih wajib valid.';
    } elseif (mb_strlen($nama) > 100 || mb_strlen($jenis) > 50 || mb_strlen($ket) > 500) {
        $error = 'Nama maksimal 100 karakter, jenis 50 karakter, dan keterangan 500 karakter.';
    } else {
        $stmt = $koneksi->prepare('UPDATE perangkat SET nama_perangkat=?, jenis=?, keterangan=? WHERE id_perangkat=?');
        $stmt->bind_param('sssi', $nama, $jenis, $ket, $id);
        if ($stmt->execute()) {
            $success = $stmt->affected_rows > 0 ? 'Data perangkat berhasil diperbarui.' : 'Tidak ada perubahan pada data perangkat.';
        } else {
            $error = 'Gagal memperbarui data perangkat.';
        }
        $stmt->close();
    }
}

if (isset($_GET['edit']) && ctype_digit((string)$_GET['edit']) && (int)$_GET['edit'] > 0) {
    $idEdit = (int)$_GET['edit'];
    $stmt = $koneksi->prepare('SELECT id_perangkat, nama_perangkat, jenis, keterangan FROM perangkat WHERE id_perangkat=? LIMIT 1');
    $stmt->bind_param('i', $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$editData) $error = 'Data perangkat tidak ditemukan.';
}

$rows = $koneksi->query('SELECT id_perangkat, nama_perangkat, jenis, keterangan FROM perangkat ORDER BY nama_perangkat ASC');
require __DIR__ . '/../includes/header.php';
?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($success !== ''): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<?php if ($editData): ?>
<div class="panel mt-0">
    <h2 class="panel-title">Edit Data Perangkat</h2>
    <form method="post" class="row g-3">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id_perangkat" value="<?= (int)$editData['id_perangkat'] ?>">
        <div class="col-md-4">
            <label class="form-label">Nama Perangkat</label>
            <input class="form-control" name="nama_perangkat" maxlength="100" required value="<?= e($editData['nama_perangkat']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Jenis</label>
            <input class="form-control" name="jenis" maxlength="50" required value="<?= e($editData['jenis']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Keterangan</label>
            <input class="form-control" name="keterangan" maxlength="500" value="<?= e($editData['keterangan']) ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Simpan Edit</button></div>
        <div class="col-12"><a href="perangkat.php" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div>
<?php endif; ?>

<div class="panel <?= $editData ? '' : 'mt-0' ?>">
    <h2 class="panel-title">Daftar Perangkat</h2>
    <p class="text-secondary small">Guru dapat mengubah informasi perangkat. Penambahan dan penghapusan perangkat tetap dikelola admin.</p>
    <div class="table-responsive">
        <table class="js-table table table-hover align-middle mb-0">
            <thead><tr><th>ID</th><th>Nama Perangkat</th><th>Jenis</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if ($rows && $rows->num_rows > 0): ?>
                <?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$r['id_perangkat'] ?></td>
                    <td><?= ikon_label($r['nama_perangkat'], $r['jenis']) ?></td>
                    <td><?= e($r['jenis']) ?></td>
                    <td><?= e($r['keterangan']) ?></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="perangkat.php?edit=<?= (int)$r['id_perangkat'] ?>">Edit</a></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada perangkat.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
