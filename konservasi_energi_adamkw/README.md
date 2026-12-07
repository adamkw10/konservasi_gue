# Project Konservasi Energi — PHP Native + MySQL

## Fitur
- Login/logout untuk Admin, Guru, dan Siswa.
- Dashboard berbeda berdasarkan level.
- Admin: mengelola data siswa, perangkat, akun pengguna, dan melihat checklist.
- Guru: login dengan akun sendiri, mengisi checklist siswa (nama guru otomatis dari akun login), dan melihat riwayat checklist miliknya.
- Siswa: mengisi checklist perangkat berdasarkan tahapan SEBELUM, SELAMA, SESUDAH, dan 5R; tanggal dan jam dicatat otomatis; melihat riwayat sendiri.
- Password disimpan menggunakan `password_hash()`.

## Teknologi
- PHP 8.x
- MySQL/MariaDB
- Bootstrap 5 (CDN)
- MySQLi

## Cara menjalankan di XAMPP
1. Ekstrak folder `konservasi_energi_adamkw` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin: `http://localhost/phpmyadmin`.
4. Import file `database.sql`.
5. Periksa pengaturan database di `config/koneksi.php`.
6. Buka `http://localhost/konservasi_energi_adamkw/`.
7. Login dengan akun demo di bawah. Ganti password setelah login/pengujian.

## Akun demo
| Level | Username | Password |
|---|---|---|
| Admin | admin | password |
| Guru | guru | password |
| Siswa | 1001 | password |

Akun demo dibuat oleh `database.sql`. Untuk keamanan, ubah password demo dan jangan gunakan kredensial demo di server publik.

## Struktur folder
- `index.php`: pengalihan sesuai sesi
- `login.php`, `logout.php`
- `config/koneksi.php`: koneksi database
- `config/auth.php`: pemeriksaan autentikasi/level
- `includes/header.php`, `includes/footer.php`
- `admin/`: dashboard dan halaman pengelolaan admin
- `guru/`: dashboard guru
- `siswa/`: dashboard, form checklist, riwayat checklist
- `assets/style.css`: gaya tampilan

## Catatan skema
Skema mengikuti diagram: `siswa`, `users`, `perangkat`, `checklist`, `detail_checklist`.
Kolom `tanggal` dan `jam` disimpan terpisah sesuai diagram, tetapi keduanya dibuat otomatis saat formulir checklist dikirim. Nilai enum tahapan/status menggunakan kapitalisasi sesuai diagram.


## Pembaruan identitas guru pada checklist

Jika memasang database dari awal, impor `database.sql` seperti biasa.
Jika menggunakan database versi sebelumnya, jalankan file `upgrade_guru_checklist.sql`
satu kali melalui phpMyAdmin pada database `konservasi_energi_adamkw`.

Setelah pembaruan, setiap checklist yang dibuat dari akun Guru akan otomatis
menyimpan `id_guru` (diambil dari session login, bukan dari formulir). Guru hanya melihat riwayat checklist
milik akunnya sendiri, sedangkan Admin dapat melihat nama guru pada seluruh
riwayat dan hasil ekspor CSV. Data checklist lama tetap tersimpan, tetapi nama
guru untuk data lama tidak dapat diketahui karena versi sebelumnya belum
mencatat identitas pembuat checklist.


## Cetak & Unduh CSV (Admin)
Pada halaman Admin → Checklist (riwayat checklist) tersedia tombol **Unduh CSV** dan **Cetak**.

- `admin/export.php?jenis=checklist` — unduh CSV riwayat checklist (pemisah `;`, UTF-8 + BOM).
- `admin/cetak.php?jenis=checklist` — halaman cetak rapi (A4, kop, total baris, tanda tangan); dialog print terbuka otomatis.
- Halaman Checklist dapat difilter berdasarkan guru dan rentang tanggal; filter ikut terbawa ke CSV dan cetak.
- Logika bersama ada di `includes/laporan.php`.
