CREATE DATABASE IF NOT EXISTS db_ppdb_smkn1sby CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ppdb_smkn1sby;

DROP TABLE IF EXISTS pendaftar;
DROP TABLE IF EXISTS jurusan;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE pengguna (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(30)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap  VARCHAR(100) NOT NULL,
    role          ENUM('admin','pengurus','pegawai') NOT NULL
);

CREATE TABLE jurusan (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    kode  VARCHAR(10) NOT NULL UNIQUE,
    nama  VARCHAR(80) NOT NULL,
    kuota SMALLINT    NOT NULL
);

CREATE TABLE pendaftar (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    nomor_pendaftaran VARCHAR(30)  NOT NULL UNIQUE,
    nama_lengkap      VARCHAR(100) NOT NULL,
    nisn              CHAR(10)     NOT NULL UNIQUE,
    email             VARCHAR(100) NOT NULL,
    no_hp             VARCHAR(15)  NOT NULL,
    alamat            TEXT         NOT NULL,
    tanggal_lahir     DATE         NOT NULL,
    jenis_kelamin     ENUM('Laki-laki','Perempuan') NOT NULL,
    asal_sekolah      VARCHAR(100) NOT NULL,
    jurusan_id        INT          NOT NULL,
    foto              VARCHAR(100) NULL,
    status            ENUM('menunggu','terverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
    created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id)
);

INSERT INTO pengguna (username, password_hash, nama_lengkap, role) VALUES
('admin','$2y$10$oyG0S2JshmhFBdum.d59h.Lwez3pLETFg6CMY2auI2aHNjw1zn6PG','Admin PPDB','admin'),
('pengurus','$2y$10$eKJggXJifx/X4lhPi8wb1e92mZpijOsH/dRGNej2yRBXNG5guynFO','Pengurus PPDB','pengurus'),
('pegawai','$2y$10$pQDdDxzuZpjxuygEXnsOuO74fd8JC4on8jAia0LyFa2w7Z2IGPZIK','Pegawai TU','pegawai');

INSERT INTO jurusan (kode, nama, kuota) VALUES
('RPL','Rekayasa Perangkat Lunak',36),
('TKJ','Teknik Komputer dan Jaringan',36),
('AKL','Akuntansi dan Keuangan Lembaga',36),
('MPLB','Manajemen Perkantoran dan Layanan Bisnis',36),
('BDP','Bisnis Digital dan Pemasaran',36);

INSERT INTO pendaftar (nomor_pendaftaran, nama_lengkap, nisn, email, no_hp, alamat, tanggal_lahir, jenis_kelamin, asal_sekolah, jurusan_id, foto, status, created_at) VALUES
('PPDB-2026-0001','Vida','3110000001','vida@mail.contoh','081234560001','Jl. Pandawa No. 1, Surabaya','2011-02-03','Laki-laki','SMP Negeri 2 Surabaya',2,NULL,'terverifikasi','2026-06-02 09:03:00'),
('PPDB-2026-0002','Bima','3110000002','bima@mail.contoh','081234560002','Jl. Pandawa No. 2, Surabaya','2010-03-05','Laki-laki','SMP Negeri 3 Surabaya',3,NULL,'terverifikasi','2026-06-03 09:06:00'),
('PPDB-2026-0003','Putri','3110000003','putri@mail.contoh','081234560003','Jl. Pandawa No. 3, Surabaya','2011-04-07','Laki-laki','SMP Negeri 4 Surabaya',4,NULL,'menunggu','2026-06-04 09:09:00'),
('PPDB-2026-0004','Niki','3110000004','niki@mail.contoh','081234560004','Jl. Pandawa No. 4, Surabaya','2010-05-09','Laki-laki','SMP Negeri 5 Surabaya',5,NULL,'terverifikasi','2026-06-05 09:12:00'),
('PPDB-2026-0005','Siti','3110000005','siti@mail.contoh','081234560005','Jl. Pandawa No. 5, Surabaya','2011-06-11','Laki-laki','SMP Negeri 6 Surabaya',1,NULL,'menunggu','2026-06-06 09:15:00'),
('PPDB-2026-0006','Bagas','3110000006','bagas@mail.contoh','081234560006','Jl. Pandawa No. 6, Surabaya','2010-07-13','Perempuan','SMP Negeri 7 Surabaya',2,NULL,'terverifikasi','2026-06-07 09:18:00');