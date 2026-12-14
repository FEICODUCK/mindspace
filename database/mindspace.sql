-- MindSpace: skema database (sesuai berkas SQL yang diberikan, tidak diubah)
CREATE DATABASE IF NOT EXISTS `mindspace` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mindspace`;

CREATE TABLE IF NOT EXISTS `Pengguna` (
	`id_akun` INTEGER NOT NULL AUTO_INCREMENT,
	`password_hash` VARCHAR(255) NOT NULL,
	`tanggal_daftar` DATE NOT NULL,
	PRIMARY KEY(`id_akun`)
);


CREATE TABLE IF NOT EXISTS `Mahasiswa` (
	`id_mahasiswa` INTEGER NOT NULL AUTO_INCREMENT,
	`nim` VARCHAR(20) NOT NULL UNIQUE,
	`fakultas` VARCHAR(255) NOT NULL,
	`angkatan` YEAR NOT NULL,
	`id_akun` INTEGER NOT NULL UNIQUE,
	PRIMARY KEY(`id_mahasiswa`),
	FOREIGN KEY(`id_akun`) REFERENCES `Pengguna`(`id_akun`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Konselor` (
	`id_konselor` INTEGER NOT NULL AUTO_INCREMENT,
	`nomor_izin_praktik` VARCHAR(25) NOT NULL,
	`spesialisasi` VARCHAR(50) NOT NULL,
	`pendidikan_terakhir` VARCHAR(50) NOT NULL,
	`id_akun` INTEGER NOT NULL UNIQUE,
	PRIMARY KEY(`id_konselor`),
	FOREIGN KEY(`id_akun`) REFERENCES `Pengguna`(`id_akun`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Layanan` (
	`id_layanan` INTEGER NOT NULL AUTO_INCREMENT,
	`nama_layanan` VARCHAR(50) NOT NULL,
	`durasi_menit` INTEGER NOT NULL,
	PRIMARY KEY(`id_layanan`)
);


CREATE TABLE IF NOT EXISTS `Jadwal_Konselor` (
	`id_jadwal` INTEGER NOT NULL AUTO_INCREMENT,
	`tanggal` DATE NOT NULL,
	`jam_mulai` TIME NOT NULL,
	`jam_selesai` TIME NOT NULL,
	`id_konselor` INTEGER NOT NULL,
	PRIMARY KEY(`id_jadwal`),
	FOREIGN KEY(`id_konselor`) REFERENCES `Konselor`(`id_konselor`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Janji_Konseling` (
	`id_janji` INTEGER NOT NULL AUTO_INCREMENT,
	`tanggal_pemesanan` DATE NOT NULL,
	`keluhan_awal` VARCHAR(255) NOT NULL,
	`id_mahasiswa` INTEGER NOT NULL,
	`id_jadwal` INTEGER NOT NULL,
	`id_layanan` INTEGER NOT NULL,
	PRIMARY KEY(`id_janji`),
	FOREIGN KEY(`id_mahasiswa`) REFERENCES `Mahasiswa`(`id_mahasiswa`) ON UPDATE NO ACTION ON DELETE NO ACTION,
	FOREIGN KEY(`id_jadwal`) REFERENCES `Jadwal_Konselor`(`id_jadwal`) ON UPDATE NO ACTION ON DELETE NO ACTION,
	FOREIGN KEY(`id_layanan`) REFERENCES `Layanan`(`id_layanan`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Sesi_Konseling` (
	`id_sesi` INTEGER NOT NULL AUTO_INCREMENT,
	`waktu_mulai` TIME NOT NULL,
	`waktu_selesai` TIME NOT NULL,
	`metode_konseling` VARCHAR(50) NOT NULL,
	`id_janji` INTEGER NOT NULL UNIQUE,
	PRIMARY KEY(`id_sesi`),
	FOREIGN KEY(`id_janji`) REFERENCES `Janji_Konseling`(`id_janji`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Catatan_Konseling` (
	`id_catatan` INTEGER NOT NULL AUTO_INCREMENT,
	`isi_catatan` VARCHAR(255) NOT NULL,
	`rekomendasi` VARCHAR(255) NOT NULL,
	`tanggal_pembuatan` DATE NOT NULL,
	`id_sesi` INTEGER NOT NULL UNIQUE,
	PRIMARY KEY(`id_catatan`),
	FOREIGN KEY(`id_sesi`) REFERENCES `Sesi_Konseling`(`id_sesi`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Instrumen_Asesmen` (
	`id_instrumen` INTEGER NOT NULL AUTO_INCREMENT,
	`nama_instrumen` VARCHAR(100) NOT NULL,
	`tujuan_asesmen` VARCHAR(255) NOT NULL,
	`jenis_asesmen` VARCHAR(100) NOT NULL,
	PRIMARY KEY(`id_instrumen`)
);


CREATE TABLE IF NOT EXISTS `Soal_Asesmen` (
	`id_soal` INTEGER NOT NULL AUTO_INCREMENT,
	`nomor_urut` INTEGER NOT NULL,
	`teks_soal` VARCHAR(255) NOT NULL,
	`id_instrumen` INTEGER NOT NULL,
	PRIMARY KEY(`id_soal`),
	FOREIGN KEY(`id_instrumen`) REFERENCES `Instrumen_Asesmen`(`id_instrumen`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Jawaban_Asesmen` (
	`id_jawaban` INTEGER NOT NULL AUTO_INCREMENT,
	`tanggal_pengisian` DATE NOT NULL,
	`skor` INTEGER NOT NULL,
	`interpretasi_hasil` TEXT NOT NULL,
	`id_mahasiswa` INTEGER NOT NULL,
	`id_instrumen` INTEGER NOT NULL,
	PRIMARY KEY(`id_jawaban`),
	FOREIGN KEY(`id_mahasiswa`) REFERENCES `Mahasiswa`(`id_mahasiswa`) ON UPDATE NO ACTION ON DELETE NO ACTION,
	FOREIGN KEY(`id_instrumen`) REFERENCES `Instrumen_Asesmen`(`id_instrumen`) ON UPDATE NO ACTION ON DELETE NO ACTION
);


CREATE TABLE IF NOT EXISTS `Admin` (
	`id_admin` INTEGER NOT NULL AUTO_INCREMENT,
	`username_admin` VARCHAR(255) NOT NULL,
	`password_admin` VARCHAR(255) NOT NULL,
	`id_akun` INTEGER NOT NULL UNIQUE,
	PRIMARY KEY(`id_admin`),
	FOREIGN KEY(`id_akun`) REFERENCES `Pengguna`(`id_akun`) ON UPDATE NO ACTION ON DELETE NO ACTION
);