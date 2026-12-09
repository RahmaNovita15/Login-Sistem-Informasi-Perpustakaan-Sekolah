CREATE DATABASE IF NOT EXISTS siperpus;
USE siperpus;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
    id       INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE, -- NIS untuk siswa / username untuk petugas
    password VARCHAR(255) NOT NULL,
    nama     VARCHAR(100) NOT NULL,
    role     ENUM('petugas','siswa') NOT NULL DEFAULT 'siswa',
    kelas    VARCHAR(30)  NULL,
    no_hp    VARCHAR(20)  NULL,
    alamat   VARCHAR(200) NULL,
    foto     VARCHAR(100) NULL,              -- nama file foto profil di folder uploads/
    sanksi   TINYINT(1)   NOT NULL DEFAULT 0
);

CREATE TABLE buku (
    id        INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(30)  NOT NULL UNIQUE,
    isbn      VARCHAR(30)  NULL,
    judul     VARCHAR(150) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit  VARCHAR(100) NULL,
    tahun     INT(4)       NULL,
    kategori  VARCHAR(50)  NOT NULL DEFAULT 'Umum',
    rak       VARCHAR(20)  NULL,
    stok      INT(11)      NOT NULL DEFAULT 1, -- jumlah eksemplar yang TERSEDIA
    ringkasan TEXT         NULL,
    cover     VARCHAR(100) NULL               -- nama file gambar di folder uploads/
);

CREATE TABLE peminjaman (
    id              INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi  VARCHAR(40) NOT NULL,
    id_siswa        INT(11) NOT NULL,
    id_buku         INT(11) NOT NULL,
    tgl_pinjam      DATE NOT NULL,
    tgl_jatuh_tempo DATE NOT NULL,
    tgl_kembali     DATE NULL,
    pengingat_wa    DATE NULL,
    status          ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam'
);

-- Akun: petugas admin/admin | siswa 2513025045/123 (siswa lain juga 123)
INSERT INTO user (username,password,nama,role,kelas,no_hp,alamat,foto,sanksi) VALUES
('admin',MD5('admin'),'Nike Lidiya Sari, S.Sos.','petugas',NULL,'0813-7788-9900','Perpustakaan SMA Negeri 1 Lemong',NULL,0),
('2513025045',MD5('123'),'Aisyah Putri','siswa','XI IPA 2','0812-3456-7890','Jl. Lintas Barat, Kec. Lemong',NULL,0),
('24007',MD5('123'),'Budi Santoso','siswa','XI IPA 1','0857-9876-5432','Lemong',NULL,0),
('24011',MD5('123'),'Citra Lestari','siswa','X IPS 2','0821-4455-6677','Lemong',NULL,0),
('24018',MD5('123'),'Dimas Pratama','siswa','XI IPS 1','0821-1122-3344','Lemong',NULL,0),
('24022',MD5('123'),'Eka Wulandari','siswa','X IPA 3','0813-9988-7766','Lemong',NULL,1);

INSERT INTO buku (kode_buku,isbn,judul,pengarang,penerbit,tahun,kategori,rak,stok,ringkasan) VALUES
('BK-0001','978-979-3062-79-7','Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,'Fiksi','A-1',3,'Kisah perjuangan sepuluh anak dari keluarga miskin di Pulau Belitung yang bersekolah di SD Muhammadiyah yang penuh keterbatasan namun kaya semangat belajar.'),
('BK-0002','978-979-97312-3-4','Bumi Manusia','Pramoedya Ananta Toer','Lentera Dipantara',1980,'Fiksi','A-4',0,'Kisah Minke, pribumi terpelajar pada masa kolonial yang berhadapan dengan ketidakadilan.'),
('BK-0003','978-602-282-001-1','Matematika XI','Kemendikbud','Kemendikbud',2022,'Pelajaran','B-2',5,'Buku pelajaran matematika kelas XI.'),
('BK-0004','978-602-412-018-4','Filosofi Teras','Henry Manampiring','Kompas',2018,'Nonfiksi','C-3',2,'Pengantar filsafat Stoa untuk mental yang tangguh di kehidupan modern.'),
('BK-0005','978-602-063-225-6','Atomic Habits','James Clear','Gramedia',2019,'Pengembangan Diri','C-1',0,'Cara mudah membangun kebiasaan baik dan menghilangkan kebiasaan buruk.'),
('BK-0006','978-979-22-4426-3','Negeri 5 Menara','A. Fuadi','Gramedia',2009,'Fiksi','A-2',1,'Kisah enam santri dengan mimpi besar di Pondok Madani.');

INSERT INTO peminjaman (kode_transaksi,id_siswa,id_buku,tgl_pinjam,tgl_jatuh_tempo,tgl_kembali,status) VALUES
('TRX-DEMO-001',2,5,DATE_SUB(CURDATE(),INTERVAL 10 DAY),DATE_SUB(CURDATE(),INTERVAL 3 DAY),NULL,'Dipinjam'),
('TRX-DEMO-002',2,1,DATE_SUB(CURDATE(),INTERVAL 5 DAY),DATE_ADD(CURDATE(),INTERVAL 2 DAY),NULL,'Dipinjam'),
('TRX-DEMO-003',2,3,DATE_SUB(CURDATE(),INTERVAL 1 DAY),DATE_ADD(CURDATE(),INTERVAL 6 DAY),NULL,'Dipinjam'),
('TRX-DEMO-004',3,2,DATE_SUB(CURDATE(),INTERVAL 11 DAY),DATE_SUB(CURDATE(),INTERVAL 4 DAY),NULL,'Dipinjam'),
('TRX-DEMO-005',4,2,DATE_SUB(CURDATE(),INTERVAL 5 DAY),DATE_ADD(CURDATE(),INTERVAL 2 DAY),NULL,'Dipinjam'),
('TRX-DEMO-006',5,6,DATE_SUB(CURDATE(),INTERVAL 3 DAY),DATE_ADD(CURDATE(),INTERVAL 4 DAY),NULL,'Dipinjam'),
('TRX-DEMO-007',2,6,DATE_SUB(CURDATE(),INTERVAL 60 DAY),DATE_SUB(CURDATE(),INTERVAL 53 DAY),DATE_SUB(CURDATE(),INTERVAL 55 DAY),'Dikembalikan');
