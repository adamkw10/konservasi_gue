<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';
wajib_role(['guru']);
$title = 'Checklist Guru';
$error = '';
$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idGuru = (int) ($_SESSION['id_user'] ?? 0); // Identitas guru dari akun login.
    $idPerangkat = (int)($_POST['id_perangkat'] ?? 0);
    $tahapan = strtoupper(trim($_POST['tahapan'] ?? ''));
    $kondisi = trim($_POST['kondisi'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tahapanValid = ['SEBELUM', 'SELAMA', 'SESUDAH', '5R'];

    if ($idGuru < 1 || $idPerangkat < 1 ||
        !in_array($tahapan, $tahapanValid, true) || $kondisi === '' ||
        mb_strlen($kondisi) > 100 || !in_array($status, ['Ya', 'Tidak'], true) ||
        mb_strlen($keterangan) > 500) {
        $error = 'Periksa kembali perangkat, tahapan, kondisi, dan status checklist.';
    } else {
        $stmt = $koneksi->prepare('SELECT id_perangkat FROM perangkat WHERE id_perangkat=? LIMIT 1');
        $stmt->bind_param('i', $idPerangkat);
        $stmt->execute();
        $perangkatAda = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if (!$perangkatAda) {
            $error = 'Perangkat tidak ditemukan.';
        } else {
            $koneksi->begin_transaction();
            try {
                $tanggal = date('Y-m-d');
                $jam = date('H:i:s');
                $stmt = $koneksi->prepare('INSERT INTO checklist (id_guru, tanggal, jam) VALUES (?, ?, ?)');
                $stmt->bind_param('iss', $idGuru, $tanggal, $jam);
                if (!$stmt->execute()) throw new Exception('Gagal menyimpan checklist.');
                $idChecklist = $koneksi->insert_id;
                $stmt->close();

                $stmt = $koneksi->prepare('INSERT INTO detail_checklist (id_checklist, id_perangkat, tahapan, kondisi, status, keterangan) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('iissss', $idChecklist, $idPerangkat, $tahapan, $kondisi, $status, $keterangan);
                if (!$stmt->execute()) throw new Exception('Gagal menyimpan detail checklist.');
                $stmt->close();
                $koneksi->commit();
                // Post-Redirect-Get: refresh halaman tidak menyimpan checklist dobel.
                $_SESSION['flash_success'] = 'Checklist berhasil disimpan atas nama ' . ($_SESSION['nama'] ?? 'Guru') . '.';
                header('Location: checklist.php');
                exit;
            } catch (Throwable $e) {
                $koneksi->rollback();
                $error = 'Checklist gagal disimpan. Periksa kembali data dan coba lagi.';
            }
        }
    }
}

$perangkat = $koneksi->query('SELECT id_perangkat, nama_perangkat, jenis FROM perangkat ORDER BY nama_perangkat');
$stmtHistory = $koneksi->prepare("
    SELECT c.tanggal, c.jam, p.nama_perangkat,
           d.tahapan, d.kondisi, d.status, d.keterangan, u.nama AS nama_guru
    FROM checklist c
    INNER JOIN detail_checklist d ON d.id_checklist=c.id_checklist
    INNER JOIN perangkat p ON p.id_perangkat=d.id_perangkat
    LEFT JOIN users u ON u.id_user=c.id_guru
    WHERE c.id_guru = ?
    ORDER BY c.tanggal DESC, c.jam DESC, d.id_detail DESC
");
$history = null;
if ($stmtHistory === false) {
    // Biasanya kolom id_guru belum ada: jalankan upgrade_guru_checklist.sql.
    $error = 'Riwayat tidak dapat dimuat: ' . $koneksi->error
           . ' (jalankan upgrade_guru_checklist.sql di phpMyAdmin).';
} else {
    $idGuruLogin = (int) $_SESSION['id_user']; // hanya riwayat milik guru yang login
    $stmtHistory->bind_param('i', $idGuruLogin);
    $stmtHistory->execute();
    $history = $stmtHistory->get_result();
}

require __DIR__ . '/../includes/header.php';
?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($success !== ''): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="panel mt-0">
    <h2 class="panel-title">Isi Checklist</h2>
    <p class="text-secondary small">Checklist otomatis tersimpan atas nama Anda (akun guru yang sedang login): <strong><?= e($_SESSION['nama'] ?? 'Guru') ?></strong>. Identitas guru tidak dapat diganti dari formulir.</p>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Perangkat</label>
            <select class="form-select" name="id_perangkat" required>
                <option value="">Pilih perangkat</option>
                <?php if ($perangkat): while ($d = $perangkat->fetch_assoc()): ?>
                    <option value="<?= (int)$d['id_perangkat'] ?>"><?= ikon_emoji($d['nama_perangkat'], $d['jenis']) ?> <?= e($d['nama_perangkat']) ?> — <?= e($d['jenis']) ?></option>
                <?php endwhile; endif; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Tahapan</label>
            <select class="form-select" name="tahapan" required>
                <option value="">Pilih tahapan</option>
                <option value="SEBELUM">Sebelum</option><option value="SELAMA">Selama</option>
                <option value="SESUDAH">Sesudah</option><option value="5R">5R</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Kondisi Perangkat</label>
            <input class="form-control" name="kondisi" maxlength="100" placeholder="Contoh: Baik, kabel terpasang" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Status Checklist</label>
            <select class="form-select" name="status" required>
                <option value="">Pilih status</option><option value="Ya">Ya</option><option value="Tidak">Tidak</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Keterangan (opsional)</label>
            <textarea class="form-control" name="keterangan" rows="2" maxlength="500"></textarea>
        </div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Simpan Checklist</button></div>
    </form>
</div>

<div class="panel">
    <h2 class="panel-title">Riwayat Checklist Saya</h2>
    <div class="table-responsive">
        <table class="js-table table table-hover align-middle mb-0">
            <thead><tr><th>Tanggal/Jam</th><th>Guru</th><th>Perangkat</th><th>Tahapan</th><th>Kondisi</th><th>Status</th><th>Keterangan</th></tr></thead>
            <tbody>
            <?php if ($history && $history->num_rows > 0): ?>
                <?php while ($r = $history->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['tanggal']) ?><br><small class="text-secondary"><?= e($r['jam']) ?></small></td>
                    <td><?= e($r['nama_guru'] ?: ($_SESSION['nama'] ?? 'Guru')) ?></td>
                    <td><?= ikon_label($r['nama_perangkat']) ?></td><td><?= e($r['tahapan']) ?></td>
                    <td><?= e($r['kondisi']) ?></td>
                    <td><span class="badge <?= $r['status'] === 'Ya' ? 'bg-success' : 'bg-danger' ?>"><?= e($r['status']) ?></span></td>
                    <td><?= e($r['keterangan'] ?: '-') ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada checklist yang tercatat.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
