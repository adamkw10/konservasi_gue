<?php
/* =========================================================
   Ikon (emoji) perangkat.
   Emoji dipilih otomatis dari nama / jenis perangkat,
   jadi perangkat baru yang ditambah admin tetap dapat ikon.
========================================================= */
require_once __DIR__ . '/../config/auth.php';

/** Kembalikan [emoji, warna] untuk sebuah perangkat. */
function ikon_info(string $nama, string $jenis = ''): array
{
    // Urutan penting: yang lebih spesifik di atas.
    $aturan = [
        ['/laptop|notebook|chromebook/u',               '💻', 'biru'],
        ['/komputer|\bpc\b|\bcpu\b|desktop/u',          '🖥️', 'biru'],
        ['/monitor|layar/u',                            '🖥️', 'biru'],
        ['/proyektor|projector|infokus|\blcd\b/u',      '📽️', 'ungu'],
        ['/kipas|\bfan\b/u',                            '🌀', 'cyan'],
        ['/\bac\b|pendingin|air conditioner/u',         '❄️', 'cyan'],
        ['/lampu|lamp|\bled\b|penerangan|bohlam/u',     '💡', 'kuning'],
        ['/printer|cetak/u',                            '🖨️', 'abu'],
        ['/speaker|pengeras|sound/u',                   '🔊', 'ungu'],
        ['/\btv\b|televisi/u',                          '📺', 'ungu'],
        ['/dispenser|galon|air minum/u',                '🚰', 'cyan'],
        ['/kulkas|lemari es/u',                         '🧊', 'cyan'],
        ['/router|wifi|wi-fi|jaringan|access point/u',  '📡', 'biru'],
        ['/kamera|cctv/u',                              '📹', 'abu'],
        ['/mikrofon|microphone|\bmic\b/u',              '🎤', 'ungu'],
        ['/charger|pengisi|baterai|\bups\b/u',          '🔋', 'hijau'],
        ['/stop kontak|colokan|kabel|terminal/u',       '🔌', 'kuning'],
        ['/presentasi/u',                               '📽️', 'ungu'],
        ['/elektronik/u',                               '🔌', 'kuning'],
    ];

    // Cocokkan nama dulu, baru jenis.
    foreach ([$nama, $jenis] as $teks) {
        $t = mb_strtolower(trim($teks), 'UTF-8');
        if ($t === '') continue;
        foreach ($aturan as [$pola, $emoji, $warna]) {
            if (preg_match($pola, $t)) return [$emoji, $warna];
        }
    }
    return ['⚡', 'abu'];
}

function ikon_emoji(string $nama, string $jenis = ''): string
{
    return ikon_info($nama, $jenis)[0];
}

/** Kotak ikon berwarna (HTML). */
function ikon_chip(string $nama, string $jenis = '', string $extra = ''): string
{
    [$emoji, $warna] = ikon_info($nama, $jenis);
    return '<span class="dev-icon dev-' . $warna . ' ' . e($extra) . '" aria-hidden="true">' . $emoji . '</span>';
}

/** Ikon + nama perangkat (HTML, sudah aman). */
function ikon_label($nama, $jenis = ''): string
{
    $nama  = (string) ($nama ?? '');
    $jenis = (string) ($jenis ?? '');
    return '<span class="dev-label">' . ikon_chip($nama, $jenis) . '<span>' . e($nama) . '</span></span>';
}

/** Panel "Perangkat Terdaftar" untuk dashboard semua role. */
function panel_perangkat(mysqli $db, string $link = 'perangkat.php', int $batas = 8): void
{
    $r = $db->query('SELECT nama_perangkat, jenis FROM perangkat ORDER BY nama_perangkat ASC LIMIT ' . (int) $batas);
    echo '<div class="panel">';
    echo '<h2 class="panel-title"><span><span class="accent">🔌</span>Perangkat Terdaftar</span>';
    echo '<a href="' . e($link) . '" class="btn btn-outline-primary btn-sm">Lihat Semua <i class="bi bi-arrow-right"></i></a></h2>';
    if ($r && $r->num_rows > 0) {
        echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">';
        while ($p = $r->fetch_assoc()) {
            echo '<div class="col"><a class="dev-tile" href="' . e($link) . '">';
            echo ikon_chip($p['nama_perangkat'], $p['jenis'], 'dev-icon-lg');
            echo '<span class="min-w-0"><strong class="d-block text-truncate">' . e($p['nama_perangkat']) . '</strong>';
            echo '<small class="text-secondary">' . e($p['jenis']) . '</small></span></a></div>';
        }
        echo '</div>';
    } else {
        echo '<div class="empty-state">Belum ada perangkat.</div>';
    }
    echo '</div>';
}
