<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/ikon.php';
$pageTitle = $title ?? 'Konservasi Energi';
$currentRole = strtolower((string)($_SESSION['level'] ?? ''));
$basePrefix = '../';
$menus = [
    'admin' => [
        ['Dashboard', 'index.php', 'speedometer2'],
        ['Data Siswa', 'siswa.php', 'mortarboard-fill'],
        ['Data Perangkat', 'perangkat.php', 'pc-display'],
        ['Akun Pengguna', 'pengguna.php', 'person-gear'],
        ['Checklist', 'checklist.php', 'clipboard-check-fill'],
    ],
    'guru' => [
        ['Dashboard', 'index.php', 'speedometer2'],
        ['Data Siswa', 'siswa.php', 'mortarboard-fill'],
        ['Data Perangkat', 'perangkat.php', 'pc-display'],
        ['Checklist', 'checklist.php', 'clipboard-check-fill'],
    ],
    'siswa' => [
        ['Dashboard', 'index.php', 'speedometer2'],
        ['Lihat Perangkat', 'perangkat.php', 'pc-display'],
        ['Checklist Saya', 'checklist.php', 'clipboard-check-fill'],
    ],
];
$activeFile = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> — Konservasi Energi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">
<link href="<?= $basePrefix ?>assets/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
  <a class="side-brand" href="index.php"><span class="brand-mark small-mark">KE</span><span><strong>Konservasi Energi</strong><small>Dashboard <?= e(ucfirst($currentRole)) ?></small></span></a>
  <div class="side-label">MENU UTAMA</div>
  <nav class="side-nav">
    <?php foreach (($menus[$currentRole] ?? []) as $menu): ?>
      <a class="<?= $activeFile === $menu[1] ? 'active' : '' ?>" href="<?= e($menu[1]) ?>"><span class="nav-icon"><i class="bi bi-<?= e($menu[2]) ?>"></i></span><?= e($menu[0]) ?></a>
    <?php endforeach; ?>
  </nav>
  <a class="logout-link" href="<?= $basePrefix ?>logout.php"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>Keluar</a>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<main class="main-area">
  <header class="topbar">
    <div class="d-flex align-items-center gap-3">
    <button class="menu-toggle btn btn-light" type="button" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
    <div><span class="eyebrow">SISTEM INFORMASI</span><h1><?= e($pageTitle) ?></h1></div>
    </div>
    <div class="user-chip"><span class="avatar"><?= e(strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1))) ?></span><span><strong><?= e($_SESSION['nama'] ?? 'Pengguna') ?></strong><small><?= e(ucfirst($currentRole)) ?></small></span></div>
  </header>
  <section class="page-content">
