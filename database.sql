CREATE DATABASE IF NOT EXISTS pgsd_db; USE pgsd_db;
CREATE TABLE IF NOT EXISTS dosen(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), bidang VARCHAR(100), detail TEXT);
CREATE TABLE IF NOT EXISTS kurikulum(id INT AUTO_INCREMENT PRIMARY KEY, semester INT, kode VARCHAR(20), matkul VARCHAR(150), sks INT);
CREATE TABLE IF NOT EXISTS berita(id INT AUTO_INCREMENT PRIMARY KEY, judul VARCHAR(200), isi TEXT, tanggal DATE);
CREATE TABLE IF NOT EXISTS pmb(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), hp VARCHAR(30), asal_sekolah VARCHAR(150), jurusan VARCHAR(50), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS admin(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255));
INSERT INTO admin(username,password) VALUES('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ON DUPLICATE KEY UPDATE username=username;
-- password admin = password
INSERT INTO dosen(nama,bidang,detail) VALUES('Dr. Maria, M.Pd','Pendidikan Dasar','Dosen Pendidikan Dasar & Literasi'),('Yocsan N, S.Kom., M.M.','Teknologi Pembelajaran','Dosen Teknologi & Media Pembelajaran');
INSERT INTO kurikulum(semester,kode,matkul,sks) VALUES(1,'PGSD101','Pengantar Pendidikan',3),(1,'PGSD102','Psikologi Anak',3),(2,'PGSD201','Bahasa Indonesia SD',3),(2,'PGSD202','Matematika SD',3);
INSERT INTO berita(judul,isi,tanggal) VALUES('PMB 2026 Dibuka','Penerimaan Mahasiswa Baru PGSD UNISAP Tahun 2026 resmi dibuka. Daftar sekarang!','2026-01-10'),('Mahasiswa PGSD Praktik Mengajar','Mahasiswa semester 5 melaksanakan praktik mengajar di SD mitra di Kota Kupang.','2026-02-05');
