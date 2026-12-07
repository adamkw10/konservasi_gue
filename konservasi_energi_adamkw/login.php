
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/koneksi.php';

$levelSession = strtolower((string) ($_SESSION['level'] ?? ''));

if (
    !empty($_SESSION['id_user']) &&
    in_array($levelSession, ['admin', 'guru', 'siswa'], true)
) {
    header('Location: ' . $levelSession . '/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($username === '' || $passwordInput === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare(
            'SELECT id_user, username, password, nama, level
             FROM users
             WHERE username = ?
             LIMIT 1'
        );

        $stmt->bind_param('s', $username);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $valid = false;
        $isHash = false;

        if ($user) {
            $stored = (string) $user['password'];
            $info = password_get_info($stored);
            $isHash = !empty($info['algo']);

            if ($isHash) {
                $valid = password_verify($passwordInput, $stored);
            } else {
                $valid = hash_equals($stored, $passwordInput);
            }
        }

        $level = strtolower((string) ($user['level'] ?? ''));

        if (
            $valid &&
            in_array($level, ['admin', 'guru', 'siswa'], true)
        ) {
            // Ubah password lama menjadi hash setelah login berhasil.
            if (!$isHash) {
                $hash = password_hash($passwordInput, PASSWORD_DEFAULT);

                $up = $koneksi->prepare(
                    'UPDATE users SET password = ? WHERE id_user = ?'
                );

                $up->bind_param('si', $hash, $user['id_user']);
                $up->execute();
                $up->close();
            }

            session_regenerate_id(true);

            $_SESSION['id_user'] = (int) $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['level'] = $level;

            header('Location: ' . $level . '/index.php');
            exit;
        }

        $error = 'Username atau password salah, atau level akun tidak valid.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Konservasi Energi</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link href="assets/style.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body.login-page {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(
                135deg,
                #eaf3ff,
                #dbeafe,
                #f8fafc
            );
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            border: none;
            border-radius: 22px;
            background: #ffffff;
            position: relative;
            z-index: 1;
            overflow: visible;
        }

        .login-card .card-body {
            padding: 40px !important;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #2563eb;
            color: #ffffff;
            font-size: 18px;
            font-weight: 800;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.2);
        }

        .login-card h1 {
            color: #111827;
            text-align: center;
        }

        .login-card form {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .login-card label {
            display: block !important;
            margin-bottom: 8px;
            color: #111827;
            font-weight: 500;
            visibility: visible !important;
        }

        .login-card input {
            display: block !important;
            width: 100% !important;
            min-height: 48px;
            margin-bottom: 18px;
            padding: 12px 14px;
            color: #111827 !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px;
            visibility: visible !important;
            opacity: 1 !important;
            position: relative;
            z-index: 2;
        }

        .login-card input:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        .login-card button {
            display: block !important;
            width: 100%;
            min-height: 48px;
            color: #ffffff !important;
            background: #2563eb !important;
            border: 1px solid #2563eb !important;
            border-radius: 10px;
            font-weight: 600;
            visibility: visible !important;
            opacity: 1 !important;
            position: relative;
            z-index: 2;
            cursor: pointer;
        }

        .login-card button:hover {
            background: #1d4ed8 !important;
        }

        @media (max-width: 480px) {
            body.login-page {
                padding: 16px;
            }

            .login-card .card-body {
                padding: 28px !important;
            }
        }
    </style>
</head>

<body class="login-page">

    <div class="login-card card shadow-lg">
        <div class="card-body">

            <div class="brand-mark">KE</div>

            <h1 class="h3 fw-bold mb-2">
                Konservasi Energi
            </h1>

            <p class="text-secondary text-center mb-4">
                Masuk sebagai Admin, Guru, atau Siswa
            </p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" autocomplete="on">

                <label class="form-label" for="username">
                    Username
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="username"
                    name="username"
                    autocomplete="username"
                    value="<?= htmlspecialchars(
                        $_POST['username'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    required
                >

                <label class="form-label" for="password">
                    Password
                </label>

                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit" class="btn btn-primary btn-lg">
                    Masuk
                </button>

            </form>

            <p class="small text-secondary text-center mt-3 mb-0">
                Akun dibuat oleh administrator.
            </p>

        </div>
    </div>

</body>
</html>
