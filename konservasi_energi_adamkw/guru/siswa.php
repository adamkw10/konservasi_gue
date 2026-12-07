<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';
wajib_role(['guru']);
$title = 'Data Siswa';

$rows = $koneksi->query(
    'SELECT nis, nama, kelas FROM siswa ORDER BY kelas ASC, nama ASC'
);
require __DIR__ . '/../includes/header.php';
?>
<div class="panel mt-0">
    <h2 class="panel-title">Data Seluruh Siswa</h2>
    <p class="text-secondary small">Guru dapat melihat data siswa yang terdaftar.</p>
    <div class="table-responsive">
        <table class="js-table table table-hover align-middle mb-0">
            <thead><tr><th>No.</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th></tr></thead>
            <tbody>
            <?php if ($rows && $rows->num_rows > 0): $no = 1; ?>
                <?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($r['nis']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['kelas']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data siswa.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
