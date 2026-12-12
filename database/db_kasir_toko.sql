-- Basis data Sistem Informasi Kasir & Stok Toko (CodeIgniter 3 + RBAC)
-- Impor melalui phpMyAdmin atau: mysql -u root < database/db_kasir_toko.sql
CREATE DATABASE IF NOT EXISTS db_kasir_toko CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_kasir_toko;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pengaturan, transaksi_detail, transaksi, stok_masuk, produk, supplier, kategori, role_access_menu, menus, users, roles;
SET FOREIGN_KEY_CHECKS = 1;

-- ===== Tabel inti RBAC =====
CREATE TABLE roles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_role VARCHAR(50) NOT NULL UNIQUE,
  deskripsi VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  role_id INT UNSIGNED NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE menus (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_menu VARCHAR(60) NOT NULL,
  url VARCHAR(60) NOT NULL UNIQUE,
  icon VARCHAR(40) NOT NULL DEFAULT 'ni-app',
  urutan INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE role_access_menu (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  role_id INT UNSIGNED NOT NULL,
  menu_id INT UNSIGNED NOT NULL,
  UNIQUE KEY uq_role_menu (role_id, menu_id),
  CONSTRAINT fk_ram_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  CONSTRAINT fk_ram_menu FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pengaturan (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  nama_usaha VARCHAR(60) NOT NULL,
  tagline VARCHAR(100) NULL,
  alamat VARCHAR(255) NULL,
  telepon VARCHAR(20) NULL
) ENGINE=InnoDB;

-- ===== Tabel master =====
CREATE TABLE kategori (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE produk (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT UNSIGNED NOT NULL,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama_produk VARCHAR(120) NOT NULL,
  harga_beli INT UNSIGNED NOT NULL DEFAULT 0,
  harga_jual INT UNSIGNED NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  stok_minimum INT NOT NULL DEFAULT 5,
  CONSTRAINT chk_stok CHECK (stok >= 0),
  CONSTRAINT fk_produk_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE supplier (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_supplier VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NULL,
  alamat VARCHAR(255) NULL
) ENGINE=InnoDB;

-- ===== Tabel transaksi =====
CREATE TABLE stok_masuk (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  produk_id INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  harga_beli INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  keterangan VARCHAR(200) NULL,
  CONSTRAINT fk_sm_produk FOREIGN KEY (produk_id) REFERENCES produk(id),
  CONSTRAINT fk_sm_supplier FOREIGN KEY (supplier_id) REFERENCES supplier(id),
  CONSTRAINT fk_sm_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE transaksi (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  no_transaksi VARCHAR(30) NOT NULL UNIQUE,
  user_id INT UNSIGNED NOT NULL,
  total INT UNSIGNED NOT NULL,
  bayar INT UNSIGNED NOT NULL,
  kembalian INT UNSIGNED NOT NULL,
  tanggal DATETIME NOT NULL,
  KEY idx_trx_tanggal (tanggal),
  CONSTRAINT fk_trx_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE transaksi_detail (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  transaksi_id INT UNSIGNED NOT NULL,
  produk_id INT UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  harga INT UNSIGNED NOT NULL,
  subtotal INT UNSIGNED NOT NULL,
  CONSTRAINT fk_td_trx FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
  CONSTRAINT fk_td_produk FOREIGN KEY (produk_id) REFERENCES produk(id)
) ENGINE=InnoDB;

-- ===== Data awal: role, menu, hak akses =====
INSERT INTO roles (id, nama_role, deskripsi) VALUES
 (1,'Administrator','Mengelola seluruh konfigurasi sistem, role, hak akses menu, akun pengguna, dan master data.'),
 (2,'Kasir','Melayani transaksi penjualan harian dan melihat riwayat transaksinya sendiri.'),
 (3,'Pemilik','Memantau penjualan dan stok melalui dashboard dan laporan (hanya melihat).');

INSERT INTO menus (id, nama_menu, url, icon, urutan) VALUES
 (1,'Dashboard','dashboard','ni-tv-2',1),
 (2,'Manajemen Role','roles','ni-key-25',2),
 (3,'Manajemen User','users','ni-single-02',3),
 (4,'Kategori','kategori','ni-tag',4),
 (5,'Produk','produk','ni-box-2',5),
 (6,'Supplier','supplier','ni-delivery-fast',6),
 (7,'Stok Masuk','stok_masuk','ni-archive-2',7),
 (8,'Kasir','kasir','ni-shop',8),
 (9,'Riwayat Transaksi','transaksi','ni-collection',9),
 (10,'Laporan Penjualan','laporan','ni-chart-bar-32',10),
 (11,'Laporan Stok','laporan_stok','ni-bullet-list-67',11),
 (12,'Profil Saya','profile','ni-circle-08',12),
 (13,'Pengaturan Toko','pengaturan','ni-settings-gear-65',13);

INSERT INTO pengaturan (id, nama_usaha, tagline, alamat, telepon) VALUES
 (1,'Toko Saya','Kasir dan stok dalam satu tempat','','');

INSERT INTO role_access_menu (role_id, menu_id) VALUES
 (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,9),(1,10),(1,11),(1,12),(1,13),
 (2,1),(2,8),(2,9),(2,12),
 (3,1),(3,10),(3,11),(3,12);

INSERT INTO users (id, role_id, nama, email, password, is_active) VALUES
 (1,1,'Administrator','admin@toko.test','$2y$10$ibIFQKB2fLJYt2.Ib.ClRugfV71MOqt/J3OiDPo7uqRcU1WdQ/vWG',1),
 (2,2,'Kasir Toko','kasir@toko.test','$2y$10$O04fL8EErJsDtGD0tbbCDuxDKCWhPLu6uUAXrdSi6bU6I6IdOoLFG',1),
 (3,3,'Pemilik Toko','pemilik@toko.test','$2y$10$Y0MVg6BigAE2bHreRcwtzuUUt35kXFtzr0e319e6bRDQ1hxvFtF7y',1);

INSERT INTO kategori (id, nama_kategori) VALUES (1,'Sembako'),(2,'Minuman'),(3,'Makanan Ringan'),(4,'Kebersihan');
INSERT INTO supplier (id, nama_supplier, telepon, alamat) VALUES
 (1,'CV Sumber Pangan','0361-555-0101','Jl. Imam Bonjol, Denpasar'),
 (2,'UD Segar Jaya','0361-555-0102','Jl. Gatot Subroto, Denpasar'),
 (3,'PT Mitra Distribusi','0361-555-0103','Jl. Bypass Ngurah Rai, Badung');
INSERT INTO produk (id, kategori_id, kode, nama_produk, harga_beli, harga_jual, stok, stok_minimum) VALUES
 (1,1,'BR-005','Beras Premium 5 kg',64000,72000,21,8),
 (2,1,'MG-001','Minyak Goreng 1 L',16000,18500,34,10),
 (3,1,'GP-002','Gula Pasir 1 kg',15000,17000,18,10),
 (4,1,'TP-006','Tepung Terigu 1 kg',10000,12000,14,6),
 (5,1,'MI-004','Mie Instan Goreng',2900,3500,110,30),
 (6,2,'KP-010','Kopi Sachet',1500,2000,134,40),
 (7,2,'AM-003','Air Mineral 600 ml',2500,4000,46,20),
 (8,2,'TH-011','Teh Celup 25 pcs',5500,7000,23,8),
 (9,2,'SU-012','Susu UHT 250 ml',4500,6000,27,12),
 (10,3,'CK-013','Keripik Singkong',6000,8000,15,8),
 (11,3,'BS-014','Biskuit Kelapa',7000,9000,17,8),
 (12,4,'SB-015','Sabun Mandi',2500,3500,40,15),
 (13,4,'DT-016','Deterjen 800 g',13000,16000,8,6);
UPDATE produk SET stok = 6 WHERE kode = 'GP-002';
UPDATE produk SET stok = 0 WHERE kode = 'AM-003';
INSERT INTO stok_masuk (produk_id, supplier_id, user_id, jumlah, harga_beli, tanggal, keterangan) VALUES
 (1,1,1,30,64000,DATE_SUB(CURDATE(), INTERVAL 10 DAY),'Stok awal'),
 (2,1,1,45,16000,DATE_SUB(CURDATE(), INTERVAL 10 DAY),'Stok awal'),
 (5,2,1,120,2900,DATE_SUB(CURDATE(), INTERVAL 9 DAY),'Stok awal'),
 (6,2,1,150,1500,DATE_SUB(CURDATE(), INTERVAL 9 DAY),'Stok awal'),
 (7,3,1,60,2500,DATE_SUB(CURDATE(), INTERVAL 8 DAY),'Stok awal');
INSERT INTO transaksi (id, no_transaksi, user_id, total, bayar, kembalian, tanggal) VALUES
 (1,'TRX-SEED-00001',2,13000,20000,7000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '16:06' HOUR_MINUTE)),
 (2,'TRX-SEED-00002',2,86000,90000,4000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '14:26' HOUR_MINUTE)),
 (3,'TRX-SEED-00003',2,12000,20000,8000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '16:27' HOUR_MINUTE)),
 (4,'TRX-SEED-00004',2,8000,10000,2000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '11:40' HOUR_MINUTE)),
 (5,'TRX-SEED-00005',2,24000,30000,6000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '14:03' HOUR_MINUTE)),
 (6,'TRX-SEED-00006',2,6000,10000,4000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '12:26' HOUR_MINUTE)),
 (7,'TRX-SEED-00007',2,55000,60000,5000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '16:52' HOUR_MINUTE)),
 (8,'TRX-SEED-00008',2,79500,80000,500,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '11:23' HOUR_MINUTE)),
 (9,'TRX-SEED-00009',2,18000,20000,2000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '9:36' HOUR_MINUTE)),
 (10,'TRX-SEED-00010',2,39000,40000,1000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '13:29' HOUR_MINUTE)),
 (11,'TRX-SEED-00011',2,72500,80000,7500,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '12:33' HOUR_MINUTE)),
 (12,'TRX-SEED-00012',2,27000,30000,3000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '14:10' HOUR_MINUTE)),
 (13,'TRX-SEED-00013',2,19000,20000,1000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '9:48' HOUR_MINUTE)),
 (14,'TRX-SEED-00014',2,61000,70000,9000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '15:04' HOUR_MINUTE)),
 (15,'TRX-SEED-00015',2,7000,10000,3000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '19:42' HOUR_MINUTE)),
 (16,'TRX-SEED-00016',2,216000,220000,4000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '19:19' HOUR_MINUTE)),
 (17,'TRX-SEED-00017',2,20500,30000,9500,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '17:07' HOUR_MINUTE)),
 (18,'TRX-SEED-00018',2,24000,30000,6000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '10:47' HOUR_MINUTE)),
 (19,'TRX-SEED-00019',2,24000,30000,6000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '10:28' HOUR_MINUTE)),
 (20,'TRX-SEED-00020',2,84000,90000,6000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '13:43' HOUR_MINUTE)),
 (21,'TRX-SEED-00021',2,88000,90000,2000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '8:31' HOUR_MINUTE)),
 (22,'TRX-SEED-00022',2,19500,20000,500,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '14:34' HOUR_MINUTE)),
 (23,'TRX-SEED-00023',2,62000,70000,8000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '17:41' HOUR_MINUTE)),
 (24,'TRX-SEED-00024',2,66000,70000,4000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '15:40' HOUR_MINUTE)),
 (25,'TRX-SEED-00025',2,181500,190000,8500,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '17:03' HOUR_MINUTE)),
 (26,'TRX-SEED-00026',2,216000,220000,4000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '10:34' HOUR_MINUTE)),
 (27,'TRX-SEED-00027',2,6000,10000,4000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '8:04' HOUR_MINUTE)),
 (28,'TRX-SEED-00028',2,20000,20000,0,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '12:22' HOUR_MINUTE)),
 (29,'TRX-SEED-00029',2,58000,60000,2000,DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '15:19' HOUR_MINUTE));
INSERT INTO transaksi_detail (transaksi_id, produk_id, jumlah, harga, subtotal) VALUES
 (1,7,1,4000,4000),
 (1,11,1,9000,9000),
 (2,10,1,8000,8000),
 (2,1,1,72000,72000),
 (2,9,1,6000,6000),
 (3,4,1,12000,12000),
 (4,10,1,8000,8000),
 (5,10,3,8000,24000),
 (6,9,1,6000,6000),
 (7,9,3,6000,18000),
 (7,2,2,18500,37000),
 (8,2,3,18500,55500),
 (8,10,3,8000,24000),
 (9,9,3,6000,18000),
 (10,8,3,7000,21000),
 (10,11,2,9000,18000),
 (11,6,3,2000,6000),
 (11,5,1,3500,3500),
 (11,4,1,12000,12000),
 (11,3,3,17000,51000),
 (12,6,3,2000,6000),
 (12,12,1,3500,3500),
 (12,8,1,7000,7000),
 (12,5,3,3500,10500),
 (13,8,1,7000,7000),
 (13,7,3,4000,12000),
 (14,6,3,2000,6000),
 (14,12,2,3500,7000),
 (14,13,3,16000,48000),
 (15,5,2,3500,7000),
 (16,1,3,72000,216000),
 (17,5,1,3500,3500),
 (17,12,2,3500,7000),
 (17,7,2,4000,8000),
 (17,6,1,2000,2000),
 (18,4,2,12000,24000),
 (19,7,2,4000,8000),
 (19,13,1,16000,16000),
 (20,9,3,6000,18000),
 (20,5,2,3500,7000),
 (20,3,3,17000,51000),
 (20,7,2,4000,8000),
 (21,4,1,12000,12000),
 (21,3,1,17000,17000),
 (21,2,3,18500,55500),
 (21,12,1,3500,3500),
 (22,5,1,3500,3500),
 (22,13,1,16000,16000),
 (23,10,1,8000,8000),
 (23,13,3,16000,48000),
 (23,6,3,2000,6000),
 (24,13,2,16000,32000),
 (24,11,2,9000,18000),
 (24,9,2,6000,12000),
 (24,7,1,4000,4000),
 (25,1,2,72000,144000),
 (25,4,1,12000,12000),
 (25,2,1,18500,18500),
 (25,12,2,3500,7000),
 (26,1,3,72000,216000),
 (27,6,3,2000,6000),
 (28,10,1,8000,8000),
 (28,7,3,4000,12000),
 (29,8,2,7000,14000),
 (29,2,2,18500,37000),
 (29,12,2,3500,7000);
