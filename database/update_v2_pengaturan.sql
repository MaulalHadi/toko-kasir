-- Pembaruan untuk database yang sudah ada (tanpa menghapus data).
-- Menambah tabel pengaturan (identitas usaha) dan menu Pengaturan Toko untuk Administrator.
-- Jalankan di phpMyAdmin: pilih database db_kasir_toko, tab SQL, tempel, lalu Kirim.
USE db_kasir_toko;

CREATE TABLE IF NOT EXISTS pengaturan (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  nama_usaha VARCHAR(60) NOT NULL,
  tagline VARCHAR(100) NULL,
  alamat VARCHAR(255) NULL,
  telepon VARCHAR(20) NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO pengaturan (id, nama_usaha, tagline, alamat, telepon)
VALUES (1, 'Toko Saya', 'Kasir dan stok dalam satu tempat', '', '');

INSERT IGNORE INTO menus (id, nama_menu, url, icon, urutan)
VALUES (13, 'Pengaturan Toko', 'pengaturan', 'ni-settings-gear-65', 13);

INSERT IGNORE INTO role_access_menu (role_id, menu_id) VALUES (1, 13);
