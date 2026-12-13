CREATE DATABASE IF NOT EXISTS laporan_mahasiswa;
USE laporan_mahasiswa;

DROP TABLE IF EXISTS mahasiswa;

CREATE TABLE mahasiswa (
    nim           VARCHAR(10)  NOT NULL PRIMARY KEY,
    nama_lengkap  VARCHAR(100) NOT NULL,
    no_hp         VARCHAR(15)  NOT NULL,
    tanggal_lahir DATE         NOT NULL,
    prodi         VARCHAR(60)  NOT NULL,
    angkatan      SMALLINT     NOT NULL
);

INSERT INTO mahasiswa (nim, nama_lengkap, no_hp, tanggal_lahir, prodi, angkatan) VALUES
('WY25010001','Arjuna Pandawa',   '081234500001','2005-03-14','Informatika',      2025),
('WY25010002','Bima Sena',        '081234500002','2005-07-22','Teknik Komputer',  2025),
('WY25010003','Yudistira Dharma', '081234500003','2005-01-09','Sistem Informasi', 2025),
('WY25010004','Nakula Pandu',     '081234500004','2006-05-30','Informatika',      2025),
('WY25010005','Sadewa Pandu',     '081234500005','2006-05-30','Informatika',      2025),
('WY24010006','Srikandi Drupadi', '081234500006','2004-11-18','Sistem Informasi', 2024),
('WY24010007','Gatotkaca Bima',   '081234500007','2004-08-02','Teknik Komputer',  2024),
('WY24010008','Abimanyu Arjuna',  '081234500008','2004-12-25','Informatika',      2024),
('WY24010009','Kresna Wisnu',     '081234500009','2004-04-11','Sistem Informasi', 2024),
('WY24010010','Drupadi Panchali', '081234500010','2005-02-27','Sistem Informasi', 2024),
('WY23010011','Karna Radheya',    '081234500011','2003-09-16','Teknik Komputer',  2023),
('WY23010012','Semar Badranaya',  '081234500012','2003-06-05','Informatika',      2023),
('WY23010013','Petruk Kantong',   '081234500013','2003-10-31','Informatika',      2023),
('WY23010014','Gareng Nala',      '081234500014','2003-03-08','Sistem Informasi', 2023),
('WY23010015','Bagong Bawor',     '081234500015','2003-12-12','Teknik Komputer',  2023),
('WY25010016','Kunti Pritha',     '081234500016','2005-09-21','Sistem Informasi', 2025);
