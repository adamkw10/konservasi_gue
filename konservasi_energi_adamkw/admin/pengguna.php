
<?php

// =============================================
// KONFIGURASI DAN AUTENTIKASI
// =============================================

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/auth.php';

wajib_role(['admin']);

$title   = 'Akun Pengguna';
$error   = '';
$success = '';


// =============================================
// PROSES MEMBUAT AKUN BARU
// =============================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $nama     = trim($_POST['nama'] ?? '');
    $level    = ucfirst(strtolower(trim($_POST['level'] ?? '')));
    $password = $_POST['password'] ?? '';

    // Validasi input
    if (
        $username === '' ||
        $nama === '' ||
        $password === '' ||
        !in_array($level, ['Admin', 'Guru', 'Siswa'], true)
    ) {
        $error = 'Semua kolom wajib diisi dengan benar.';

    } elseif (strlen($password) < 6) {
        $error = 'Password minimal terdiri dari 6 karakter.';

    } else {

        // Enkripsi password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Simpan akun ke database
        $stmt = $koneksi->prepare(
            'INSERT INTO users (username, password, nama, level)
             VALUES (?, ?, ?, ?)'
        );

        if ($stmt) {

            $stmt->bind_param(
                'ssss',
                $username,
                $hash,
                $nama,
                $level
            );

            if ($stmt->execute()) {
                $success = 'Akun berhasil dibuat.';
            } else {
                if ($stmt->errno === 1062) {
                    $error = 'Username sudah digunakan. Silakan gunakan username lain.';
                } else {
                    $error = 'Gagal membuat akun. Silakan coba kembali.';
                }
            }

            $stmt->close();

        } else {
            $error = 'Terjadi kesalahan saat menyiapkan penyimpanan akun.';
        }
    }
}


// =============================================
// MENGAMBIL DAFTAR AKUN
// =============================================

$rows = $koneksi->query(
    'SELECT id_user, username, nama, level
     FROM users
     ORDER BY level ASC, nama ASC'
);


// =============================================
// HEADER HALAMAN
// =============================================

require __DIR__ . '/../includes/header.php';

?>


<!-- =========================================
     NOTIFIKASI
========================================= -->

<?php if ($error !== ''): ?>

    <div class="alert alert-danger" role="alert">
        <?= e($error) ?>
    </div>

<?php endif; ?>


<?php if ($success !== ''): ?>

    <div class="alert alert-success" role="alert">
        <?= e($success) ?>
    </div>

<?php endif; ?>


<!-- =========================================
     FORM BUAT AKUN BARU
========================================= -->

<div class="panel mt-0">

    <h2 class="panel-title">
        Buat Akun Baru
    </h2>

    <form method="post" class="row g-3">

        <!-- Username -->
        <div class="col-md-3">

            <label for="username" class="form-label">
                Username
            </label>

            <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                maxlength="50"
                autocomplete="off"
                required
            >

        </div>


        <!-- Nama -->
        <div class="col-md-3">

            <label for="nama" class="form-label">
                Nama Lengkap
            </label>

            <input
                type="text"
                class="form-control"
                id="nama"
                name="nama"
                maxlength="100"
                required
            >

        </div>


        <!-- Level -->
        <div class="col-md-2">

            <label for="level" class="form-label">
                Level Pengguna
            </label>

            <select
                class="form-select"
                id="level"
                name="level"
                required
            >

                <option value="">Pilih Level</option>
                <option value="Admin">Admin</option>
                <option value="Guru">Guru</option>
                <option value="Siswa">Siswa</option>

            </select>

        </div>


        <!-- Password -->
        <div class="col-md-2">

            <label for="password" class="form-label">
                Password
            </label>

            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                minlength="6"
                autocomplete="new-password"
                required
            >

        </div>


        <!-- Tombol -->
        <div class="col-md-2 d-flex align-items-end">

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                <i class="bi bi-person-plus"></i>
                Buat Akun
            </button>

        </div>

    </form>

    <p class="small text-secondary mt-3 mb-0">
        Untuk akun siswa, samakan username dengan NIS dan nama akun
        dengan nama pada menu Data Siswa.
    </p>

</div>


<!-- =========================================
     TABEL DAFTAR AKUN
========================================= -->

<div class="panel">

    <h2 class="panel-title">
        Daftar Akun Pengguna
    </h2>

    <div class="table-responsive">

        <table class="js-table table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Level</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($rows && $rows->num_rows > 0): ?>

                    <?php while ($r = $rows->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?= (int) $r['id_user'] ?>
                            </td>

                            <td>
                                <?= e($r['username']) ?>
                            </td>

                            <td>
                                <?= e($r['nama']) ?>
                            </td>

                            <td>
                                <span class="badge-soft">
                                    <?= e($r['level']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty-state text-center">
                            Belum ada akun pengguna.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php

// =============================================
// FOOTER HALAMAN
// =============================================

require __DIR__ . '/../includes/footer.php';

?>
