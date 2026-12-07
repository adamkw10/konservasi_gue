-- Jalankan pada database lama konservasi_energi_adamkw (XAMPP/MariaDB).
-- Kolom id_guru menyimpan akun guru yang membuat checklist.
-- Bagian 1 aman dijalankan berulang.
ALTER TABLE checklist
  ADD COLUMN IF NOT EXISTS id_guru INT(11) NULL AFTER nis,
  ADD KEY IF NOT EXISTS idx_checklist_guru (id_guru);

-- Bagian 2 (relasi ke users). Jalankan sekali; jika error karena constraint
-- sudah ada, abaikan saja.
ALTER TABLE checklist
  ADD CONSTRAINT fk_checklist_guru
    FOREIGN KEY (id_guru) REFERENCES users(id_user)
    ON UPDATE CASCADE ON DELETE SET NULL;

-- Bagian 3: checklist guru tidak terikat siswa, jadi nis boleh kosong.
-- (Checklist yang diisi siswa tetap menyimpan nis seperti biasa.)
ALTER TABLE checklist MODIFY nis INT(10) NULL;

-- Data checklist lama tetap ada, namun gurunya tampil sebagai
-- "Data lama/tidak tercatat" karena sebelumnya belum disimpan.
