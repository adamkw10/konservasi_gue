CREATE DATABASE IF NOT EXISTS konservasi_energi_adamkw
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE konservasi_energi_adamkw;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detail_checklist;
DROP TABLE IF EXISTS checklist;
DROP TABLE IF EXISTS perangkat;
DROP TABLE IF EXISTS siswa;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id_user INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  level ENUM('Admin','Guru','Siswa') NOT NULL,
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE siswa (
  nis INT(10) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(10) NOT NULL,
  PRIMARY KEY (nis)
) ENGINE=InnoDB;

CREATE TABLE perangkat (
  id_perangkat INT(11) NOT NULL AUTO_INCREMENT,
  nama_perangkat VARCHAR(100) NOT NULL,
  jenis VARCHAR(50) NOT NULL,
  keterangan TEXT NULL,
  PRIMARY KEY (id_perangkat)
) ENGINE=InnoDB;

CREATE TABLE checklist (
  id_checklist INT(11) NOT NULL AUTO_INCREMENT,
  nis INT(10) NULL,
  id_guru INT(11) NULL,
  tanggal DATE NOT NULL,
  jam TIME NOT NULL,
  PRIMARY KEY (id_checklist),
  KEY idx_checklist_nis (nis),
  KEY idx_checklist_guru (id_guru),
  CONSTRAINT fk_checklist_guru FOREIGN KEY (id_guru)
    REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_checklist_siswa FOREIGN KEY (nis)
    REFERENCES siswa(nis) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_checklist (
  id_detail INT(11) NOT NULL AUTO_INCREMENT,
  id_checklist INT(11) NOT NULL,
  id_perangkat INT(11) NOT NULL,
  tahapan ENUM('SEBELUM','SELAMA','SESUDAH','5R') NOT NULL,
  kondisi VARCHAR(100) NOT NULL,
  status ENUM('Ya','Tidak') NOT NULL,
  keterangan TEXT NULL,
  PRIMARY KEY (id_detail),
  KEY idx_detail_checklist (id_checklist),
  KEY idx_detail_perangkat (id_perangkat),
  CONSTRAINT fk_detail_checklist FOREIGN KEY (id_checklist)
    REFERENCES checklist(id_checklist) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_perangkat FOREIGN KEY (id_perangkat)
    REFERENCES perangkat(id_perangkat) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Password demo adalah hash password "password".
INSERT INTO users (username, password, nama, level) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'Admin'),
('guru',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guru Contoh', 'Guru'),
('1001',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa Contoh', 'Siswa');

INSERT INTO siswa (nis, nama, kelas) VALUES
(1001, 'Siswa Contoh', 'X RPL 1');

INSERT INTO perangkat (nama_perangkat, jenis, keterangan) VALUES
('Laptop Lab 1', 'Komputer', 'Periksa kabel dan kondisi perangkat sebelum digunakan'),
('Proyektor Lab', 'Presentasi', 'Pastikan kabel HDMI terpasang dengan benar'),
('Kipas Ruang 1', 'Elektronik', 'Matikan setelah digunakan'),
('Lampu Ruang 1', 'Penerangan', 'Gunakan seperlunya untuk menghemat energi');
