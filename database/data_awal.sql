-- MindSpace: data awal untuk mencoba aplikasi. Jalankan SETELAH mindspace.sql.
-- Akun contoh:
--   Admin      : username  admin         / password  admin123
--   Konselor   : no. izin  SIPP-001      / password  konselor123
--   Mahasiswa  : NIM       2310001       / password  mahasiswa123
USE `mindspace`;

-- akun (Pengguna) untuk admin, konselor, mahasiswa
INSERT INTO Pengguna (id_akun, password_hash, tanggal_daftar) VALUES
  (1, '$2y$10$LDhFIeJNjwhDY3IeJJZErubXDKrX1czk5vJHCkoWlIxrcCzVKjmWW', CURDATE()),
  (2, '$2y$10$tbaPYd0/cUzTL/paexNU7uWBItd5KREHXh4t02m5J6w/Us1cFWpay', CURDATE()),
  (3, '$2y$10$9/NVL1bUXhnbV1t54M1Qk.hjBHNG4fC4HBUOXEzJAVLl28MMR45D.', CURDATE());

-- Admin menyimpan password di tabelnya sendiri (password_admin), isinya sama dengan akunnya
INSERT INTO Admin (id_admin, username_admin, password_admin, id_akun) VALUES
  (1, 'admin', '$2y$10$LDhFIeJNjwhDY3IeJJZErubXDKrX1czk5vJHCkoWlIxrcCzVKjmWW', 1);

INSERT INTO Konselor (id_konselor, nomor_izin_praktik, spesialisasi, pendidikan_terakhir, id_akun) VALUES
  (1, 'SIPP-001', 'Psikologi Klinis', 'S2 Psikologi Profesi', 2);

INSERT INTO Mahasiswa (id_mahasiswa, nim, fakultas, angkatan, id_akun) VALUES
  (1, '2310001', 'Fakultas Teknik', 2023, 3);

INSERT INTO Layanan (nama_layanan, durasi_menit) VALUES
  ('Layanan Reguler', 45),
  ('Layanan Premium', 90);

-- jadwal praktik konselor: dihitung dari hari ini supaya selalu ada yang tersedia
INSERT INTO Jadwal_Konselor (tanggal, jam_mulai, jam_selesai, id_konselor) VALUES
  (DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', '10:00:00', 1),
  (DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:30:00', '11:30:00', 1),
  (DATE_ADD(CURDATE(), INTERVAL 2 DAY), '13:00:00', '14:00:00', 1),
  (DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', '10:00:00', 1);

INSERT INTO Instrumen_Asesmen (id_instrumen, nama_instrumen, tujuan_asesmen, jenis_asesmen) VALUES
  (1, 'Skrining Stres Mahasiswa', 'Mengenali tingkat stres akademik dalam dua minggu terakhir.', 'Stres');

INSERT INTO Soal_Asesmen (nomor_urut, teks_soal, id_instrumen) VALUES
  (1, 'Saya merasa kewalahan dengan tugas dan kegiatan kuliah.', 1),
  (2, 'Saya sulit tidur karena memikirkan hal-hal yang harus dikerjakan.', 1),
  (3, 'Saya merasa sulit berkonsentrasi saat belajar.', 1),
  (4, 'Saya merasa mudah tersinggung atau gelisah.', 1),
  (5, 'Saya merasa lelah meskipun sudah beristirahat.', 1);
