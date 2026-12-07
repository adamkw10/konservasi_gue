<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function wajib_login(): void
{
    if (empty($_SESSION['id_user']) || empty($_SESSION['level'])) {
        header('Location: ../login.php');
        exit;
    }
}

function wajib_role(array $roles): void
{
    wajib_login();
    $level = strtolower((string)($_SESSION['level'] ?? ''));

    $allowed = array_map('strtolower', $roles);
    if (!in_array($level, $allowed, true)) {
        http_response_code(403);
        exit('Akses ditolak: level akun tidak memiliki izin untuk halaman ini.');
    }
}
