# Tugas / Dokumentasi Project Konservasi Energi

## 1. Judul
Sistem Informasi Checklist Konservasi Energi.

## 2. Latar Belakang
Pencatatan perangkat dan checklist secara manual dapat menyulitkan pencarian riwayat serta pemantauan kondisi perangkat. Aplikasi ini menyediakan penyimpanan terpusat untuk data siswa, pengguna, perangkat, dan checklist.

## 3. Tujuan
1. Mempermudah pengelolaan data siswa.
2. Menyimpan data perangkat beserta jenis dan keterangannya.
3. Mengelola akun berdasarkan level Admin, Guru, dan Siswa.
4. Memungkinkan siswa mengisi checklist perangkat berdasarkan tahapan.
5. Mencatat tanggal dan jam pengisian secara otomatis.
6. Memudahkan guru dan admin melihat riwayat checklist.

## 4. Aktor dan Hak Akses
- **Admin:** melihat dashboard, menambah/memperbarui/menghapus data siswa, menambah/menghapus perangkat, membuat akun, dan melihat semua checklist.
- **Guru:** melihat dashboard, data perangkat, dan semua riwayat checklist.
- **Siswa:** melihat dashboard, daftar perangkat, mengirim checklist, dan melihat riwayat checklist miliknya sendiri.

## 5. Rancangan Database
- **users:** akun login, password hash, nama, dan level.
- **siswa:** NIS, nama, kelas.
- **perangkat:** identitas perangkat, jenis, keterangan.
- **checklist:** satu catatan checklist utama, NIS, tanggal, dan jam.
- **detail_checklist:** perangkat, tahapan, kondisi, status Ya/Tidak, dan keterangan.

Relasi:
- `siswa.nis` → `checklist.nis` (satu siswa dapat memiliki banyak checklist).
- `checklist.id_checklist` → `detail_checklist.id_checklist` (satu checklist utama memiliki detail).
- `perangkat.id_perangkat` → `detail_checklist.id_perangkat` (perangkat dapat muncul di banyak detail checklist).

## 6. Alur Sistem
1. Pengguna membuka halaman login dan memasukkan username serta password.
2. Sistem memverifikasi akun dan mengarahkan pengguna ke dashboard sesuai level.
3. Admin mengisi data siswa dan perangkat, serta membuat akun pengguna.
4. Siswa masuk menggunakan username yang sama dengan NIS.
5. Siswa memilih perangkat, tahapan, kondisi, dan status checklist.
6. Saat formulir disimpan, sistem merekam tanggal dan jam server secara otomatis.
7. Siswa dapat melihat riwayat miliknya; Guru dan Admin dapat melihat seluruh riwayat.

## 7. Cara Pengujian
1. Login sebagai admin; tambah siswa, perangkat, dan akun siswa.
2. Pastikan username akun siswa sama dengan NIS dan nama akun sama dengan nama siswa.
3. Logout, lalu login sebagai siswa.
4. Isi checklist dan simpan.
5. Periksa tanggal/jam serta riwayat pada halaman Checklist Saya.
6. Login sebagai guru/admin dan pastikan checklist terlihat di halaman riwayat.

## 8. Batasan
- Proyek ini merupakan contoh pembelajaran lokal untuk pencatatan checklist konservasi energi.
- Skema awal belum memiliki status persetujuan guru; guru dan admin dapat memantau laporan checklist yang sudah tersimpan.
- Tampilan Bootstrap memakai CDN, sehingga koneksi internet dibutuhkan untuk memuat Bootstrap.
- Sebelum dipakai secara publik, tambahkan perlindungan CSRF, pembatasan percobaan login, kebijakan password, dan audit keamanan.
