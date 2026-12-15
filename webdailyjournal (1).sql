CREATE DATABASE IF NOT EXISTS webdailyjournal;
USE webdailyjournal;

CREATE TABLE IF NOT EXISTS user (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password TEXT NOT NULL,
  foto TEXT NOT NULL,
  PRIMARY KEY (id)
);

-- password: 123456 (md5)
INSERT INTO user (username, password, foto)
SELECT 'admin', 'e10adc3949ba59abbe56e057f20f883e', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM user WHERE username = 'admin');

CREATE TABLE IF NOT EXISTS article (
  id INT(11) NOT NULL AUTO_INCREMENT,
  judul TEXT,
  isi TEXT,
  gambar TEXT,
  tanggal DATETIME,
  username VARCHAR(50),
  PRIMARY KEY (id)
);

INSERT IGNORE INTO article (id, judul, isi, gambar, tanggal, username) VALUES
(1, 'Pagi yang Produktif', 'Hari ini saya bangun lebih awal, olahraga ringan, lalu mulai belajar membuat website dengan Bootstrap.', 'artikel1.jpg', '2026-10-20 08:00:00', 'admin'),
(2, 'Belajar HTML & CSS', 'Membuat tampilan rapi jadi lebih mudah dengan grid dan komponen siap pakai dari Bootstrap.', 'artikel2.jpg', '2026-10-22 08:00:00', 'admin'),
(3, 'Akhir Pekan Santai', 'Menyelesaikan tugas, minum kopi, dan merencanakan kegiatan minggu depan.', 'artikel3.jpg', '2026-10-24 08:00:00', 'admin'),
(4, 'Membaca di Perpustakaan', 'Menghabiskan sore dengan membaca buku dan mencatat hal-hal menarik yang saya temukan.', 'artikel4.jpg', '2026-10-25 08:00:00', 'admin'),
(5, 'Rencana Minggu Ini', 'Menyusun daftar target yang ingin saya capai dalam seminggu ke depan.', 'artikel5.jpg', '2026-10-26 08:00:00', 'admin');
