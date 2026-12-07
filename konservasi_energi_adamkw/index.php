<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$level = strtolower((string)($_SESSION['level'] ?? ''));
if (!empty($_SESSION['id_user']) && in_array($level, ['admin', 'guru', 'siswa'], true)) {
    header('Location: ' . $level . '/index.php');
    exit;
}
header('Location: login.php');
exit;
