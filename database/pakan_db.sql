-- =====================================================
--  PakanKu - Sistem Informasi Toko Pakan Ternak
--  Database hasil normalisasi 3NF (9 tabel)
--  Cara pakai di HeidiSQL: File > Run SQL file...
-- =====================================================
CREATE DATABASE IF NOT EXISTS pakan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pakan_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS users, detail_pembelian, detail_penjualan, pembelian, penjualan, barang, kategori, supplier, karyawan, pelanggan;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pelanggan (
  id_pelanggan   VARCHAR(10)  NOT NULL,
  nama_pelanggan VARCHAR(100) NOT NULL,
  alamat         VARCHAR(200) NULL,
  no_hp          VARCHAR(15)  NULL,
  PRIMARY KEY (id_pelanggan)
) ENGINE=InnoDB;

CREATE TABLE karyawan (
  id_karyawan   VARCHAR(10)  NOT NULL,
  nama_karyawan VARCHAR(100) NOT NULL,
  jabatan       VARCHAR(50)  NULL,
  PRIMARY KEY (id_karyawan)
) ENGINE=InnoDB;

CREATE TABLE supplier (
  id_supplier   VARCHAR(10)  NOT NULL,
  nama_supplier VARCHAR(100) NOT NULL,
  alamat        VARCHAR(200) NULL,
  no_telp       VARCHAR(15)  NULL,
  PRIMARY KEY (id_supplier)
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id_kategori   VARCHAR(10) NOT NULL,
  nama_kategori VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_kategori)
) ENGINE=InnoDB;

CREATE TABLE barang (
  kode_barang VARCHAR(10)  NOT NULL,
  nama_barang VARCHAR(100) NOT NULL,
  satuan      VARCHAR(20)  NOT NULL,
  harga_jual  INT          NOT NULL DEFAULT 0,
  stok        INT          NOT NULL DEFAULT 0,
  id_kategori VARCHAR(10)  NOT NULL,
  id_supplier VARCHAR(10)  NOT NULL,
  PRIMARY KEY (kode_barang),
  CONSTRAINT fk_barang_kategori FOREIGN KEY (id_kategori) REFERENCES kategori (id_kategori) ON UPDATE CASCADE,
  CONSTRAINT fk_barang_supplier FOREIGN KEY (id_supplier) REFERENCES supplier (id_supplier) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE penjualan (
  no_nota      VARCHAR(15) NOT NULL,
  tanggal      DATE        NOT NULL,
  id_pelanggan VARCHAR(10) NOT NULL,
  id_karyawan  VARCHAR(10) NOT NULL,
  PRIMARY KEY (no_nota),
  CONSTRAINT fk_penjualan_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan) ON UPDATE CASCADE,
  CONSTRAINT fk_penjualan_karyawan  FOREIGN KEY (id_karyawan)  REFERENCES karyawan (id_karyawan)  ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detail_penjualan (
  no_nota      VARCHAR(15) NOT NULL,
  kode_barang  VARCHAR(10) NOT NULL,
  jumlah       INT         NOT NULL,
  harga_satuan INT         NOT NULL,
  PRIMARY KEY (no_nota, kode_barang),
  CONSTRAINT fk_dj_nota   FOREIGN KEY (no_nota)     REFERENCES penjualan (no_nota)  ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_dj_barang FOREIGN KEY (kode_barang) REFERENCES barang (kode_barang) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pembelian (
  no_pembelian VARCHAR(15) NOT NULL,
  tanggal      DATE        NOT NULL,
  id_supplier  VARCHAR(10) NOT NULL,
  id_karyawan  VARCHAR(10) NOT NULL,
  PRIMARY KEY (no_pembelian),
  CONSTRAINT fk_pembelian_supplier FOREIGN KEY (id_supplier) REFERENCES supplier (id_supplier) ON UPDATE CASCADE,
  CONSTRAINT fk_pembelian_karyawan FOREIGN KEY (id_karyawan) REFERENCES karyawan (id_karyawan) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detail_pembelian (
  no_pembelian VARCHAR(15) NOT NULL,
  kode_barang  VARCHAR(10) NOT NULL,
  jumlah       INT         NOT NULL,
  harga_beli   INT         NOT NULL,
  PRIMARY KEY (no_pembelian, kode_barang),
  CONSTRAINT fk_db_pembelian FOREIGN KEY (no_pembelian) REFERENCES pembelian (no_pembelian) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_db_barang    FOREIGN KEY (kode_barang)  REFERENCES barang (kode_barang)      ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabel pengguna untuk login aplikasi (di luar 9 tabel hasil normalisasi)
CREATE TABLE users (
  id_user  INT          NOT NULL AUTO_INCREMENT,
  username VARCHAR(50)  NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama     VARCHAR(100) NOT NULL,
  role     ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- ===================== DATA CONTOH =====================
INSERT INTO kategori VALUES
 ('KT01','Pakan Ayam'),('KT02','Pakan Sapi'),('KT03','Pakan Ikan'),('KT04','Dedak & Bahan Baku');

INSERT INTO supplier VALUES
 ('S01','PT Charoen Pokphand','Jakarta','021-5551234'),
 ('S02','UD Tani Makmur','Jayapura','0967-531234'),
 ('S03','CV Mina Sejahtera','Makassar','0411-445566');

INSERT INTO karyawan VALUES
 ('K01','Sari Wulandari','Kasir'),
 ('K02','Rudi Hartono','Gudang');

INSERT INTO pelanggan VALUES
 ('C01','Pak Budi','Jl. Merdeka 5','081234567890'),
 ('C02','Bu Ani','Jl. Pasar 12','081355512345'),
 ('C03','Peternakan Maju Jaya','Jl. Abepura 88','082198765432'),
 ('C04','Pak Yohanes','Jl. Sentani 21','085244433221'),
 ('C05','Kelompok Tani Harapan','Kampung Yoka','081122334455');

INSERT INTO barang VALUES
 ('P01','Pakan Ayam Starter','Sak 50kg',420000,100,'KT01','S01'),
 ('P02','Pakan Ayam Layer','Sak 50kg',395000,75,'KT01','S01'),
 ('P03','Dedak Padi','Sak 25kg',180000,80,'KT04','S02'),
 ('P04','Pakan Sapi Konsentrat','Sak 50kg',350000,60,'KT02','S02'),
 ('P05','Pakan Sapi Penggemuk','Sak 50kg',365000,18,'KT02','S02'),
 ('P06','Pelet Ikan Lele','Sak 30kg',310000,45,'KT03','S03'),
 ('P07','Pelet Ikan Nila','Sak 30kg',325000,12,'KT03','S03'),
 ('P08','Jagung Giling','Sak 50kg',290000,55,'KT04','S02');

INSERT INTO penjualan VALUES
 ('N00001', DATE_SUB(CURDATE(), INTERVAL 6 DAY),'C01','K01'),
 ('N00002', DATE_SUB(CURDATE(), INTERVAL 5 DAY),'C02','K01'),
 ('N00003', DATE_SUB(CURDATE(), INTERVAL 4 DAY),'C03','K01'),
 ('N00004', DATE_SUB(CURDATE(), INTERVAL 2 DAY),'C04','K01'),
 ('N00005', DATE_SUB(CURDATE(), INTERVAL 1 DAY),'C05','K01'),
 ('N00006', CURDATE(),'C01','K01');

INSERT INTO detail_penjualan VALUES
 ('N00001','P01',5,420000),('N00001','P03',3,180000),
 ('N00002','P01',2,420000),('N00002','P04',4,350000),
 ('N00003','P02',10,395000),('N00003','P08',6,290000),
 ('N00004','P06',4,310000),
 ('N00005','P04',5,350000),('N00005','P05',3,365000),
 ('N00006','P07',2,325000),('N00006','P01',3,420000);

INSERT INTO pembelian VALUES
 ('B00001', DATE_SUB(CURDATE(), INTERVAL 10 DAY),'S01','K02'),
 ('B00002', DATE_SUB(CURDATE(), INTERVAL 8 DAY),'S02','K02'),
 ('B00003', DATE_SUB(CURDATE(), INTERVAL 3 DAY),'S03','K02');

INSERT INTO detail_pembelian VALUES
 ('B00001','P01',50,390000),('B00001','P02',40,365000),
 ('B00002','P03',40,160000),('B00002','P04',30,320000),
 ('B00003','P06',30,285000),('B00003','P07',20,295000);

-- Akun login:  admin / admin123   dan   kasir / kasir123
INSERT INTO users (username, password, nama, role) VALUES
 ('admin', '$2y$10$gEUushOLNm4TSTaBat312.bLHQZit6rzMcUSj3yGyyefWARPPJMyy', 'Administrator', 'admin'),
 ('kasir', '$2y$10$H2qDya2iphHkVy7/Yf/Tfexw5O1Cww4jPhNPiIotvEilVchrMaDZO', 'Sari Wulandari', 'kasir');
