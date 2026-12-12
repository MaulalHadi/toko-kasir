# Sistem Informasi Kasir & Stok Toko

Aplikasi web kasir dan pengelolaan stok toko berbasis **CodeIgniter 3.1.13**, template **Argon Dashboard**, dan **RBAC** (Role-Based Access Control) dengan tiga peran: Administrator, Kasir, dan Pemilik.

## Cara menjalankan (XAMPP / Laragon)

1. Salin folder ini ke `htdocs` (XAMPP) atau `www` (Laragon) dengan nama folder **`toko-kasir`**.
2. Jalankan Apache dan MySQL/MariaDB.
3. Buka phpMyAdmin, lalu **Import** file `database/db_kasir_toko.sql`. Database `db_kasir_toko` dibuat otomatis, lengkap dengan data contoh.
4. Cek koneksi database di `application/config/database.php` (bawaan: user `root`, tanpa password). Bisa juga lewat variabel lingkungan `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.
5. Jika nama folder bukan `toko-kasir`, ubah `base_url` di `application/config/config.php` (atau variabel lingkungan `BASE_URL`).
6. Buka `http://localhost/toko-kasir/`.

Syarat: PHP 7.4 atau lebih baru (CodeIgniter 3.1.13 resmi mendukung sampai PHP 8.1; di PHP 8.2+ notifikasi deprecated disembunyikan di `index.php`), MySQL/MariaDB dengan engine InnoDB, dan `mod_rewrite` Apache aktif (file `.htaccess` sudah disertakan).

## Akun demo

| Role | Email | Password |
| --- | --- | --- |
| Administrator | admin@toko.test | Admin123! |
| Kasir | kasir@toko.test | Kasir123! |
| Pemilik | pemilik@toko.test | Pemilik123! |

Akun ini hanya untuk demo. Ganti kata sandinya (menu Profil Saya) sebelum aplikasi dipakai sungguhan.

## Nama usaha

Nama usaha, slogan, alamat, dan telepon diatur Administrator di menu **Pengaturan Toko**. Datanya tampil di sidebar, halaman login, struk, dan kop laporan cetak.

Jika database sudah terlanjur diimpor dari versi sebelumnya, jalankan `database/update_v2_pengaturan.sql` (tidak menghapus data).

## Matriks hak akses

| Menu | URL | Administrator | Kasir | Pemilik |
| --- | --- | :-: | :-: | :-: |
| Dashboard | /dashboard | ya | ya | ya |
| Manajemen Role | /roles | ya | | |
| Manajemen User | /users | ya | | |
| Kategori | /kategori | ya | | |
| Produk | /produk | ya | | |
| Supplier | /supplier | ya | | |
| Stok Masuk | /stok_masuk | ya | | |
| Kasir | /kasir | | ya | |
| Riwayat Transaksi | /transaksi | ya (semua) | ya (milik sendiri) | |
| Laporan Penjualan | /laporan | ya | | ya |
| Laporan Stok | /laporan_stok | ya | | ya |
| Pengaturan Toko | /pengaturan | ya | | |
| Profil Saya | /profile | ya | ya | ya |

Matriks ini disimpan di tabel `role_access_menu` dan bisa diubah Administrator lewat **Manajemen Role > Hak akses**. Sidebar dan proteksi URL langsung mengikuti.

## Cara kerja RBAC

- `application/core/MY_Controller.php` adalah middleware: semua controller (kecuali `Auth`) mewarisinya. Sebelum method dijalankan, ia memeriksa sesi login, status akun aktif, lalu memanggil `check_access($role_id, $url)` (di `application/helpers/rbac_helper.php`).
- Jika role tidak punya izin untuk controller tersebut, sistem membalas **HTTP 403** (`application/views/errors/403.php`).
- Role Administrator dikunci agar tidak bisa menghapus akses atau dirinya sendiri (mencegah lockout).
- Untuk menambah modul baru: buat controller yang mewarisi `MY_Controller`, tambahkan baris di tabel `menus` (kolom `url` = nama controller huruf kecil), lalu centang di matriks hak akses.

## Struktur tabel (ERD)

- **Inti RBAC:** `roles`, `users` (FK `role_id`), `menus`, `role_access_menu` (pivot role dan menu).
- **Master:** `kategori`, `produk` (FK `kategori_id`), `supplier`.
- **Transaksi:** `stok_masuk` (FK `produk_id`, `supplier_id`, `user_id`), `transaksi` (FK `user_id`), `transaksi_detail` (FK `transaksi_id`, `produk_id`).

## Fitur utama

- **Master data:** CRUD kategori, produk (harga, stok, stok minimum), dan supplier dengan validasi.
- **Stok masuk:** mencatat barang dari supplier; stok produk bertambah otomatis dalam satu transaksi database.
- **Kasir:** keranjang, total, uang bayar, kembalian; stok berkurang otomatis, stok tidak bisa minus, struk dapat dicetak.
- **Dashboard dan laporan:** ringkasan hari ini, grafik 7 hari, produk perlu restock, laporan penjualan per periode, laporan stok.

## Catatan keamanan yang sudah diterapkan

- Kata sandi disimpan dengan Bcrypt (`password_hash`); ID sesi dibuat ulang saat login.
- Proteksi CSRF aktif; semua aksi hapus memakai metode POST.
- Output di view di-escape (`html_escape`); query memakai Query Builder/binding.
- Harga dan stok dihitung ulang di server saat transaksi (tidak mempercayai data dari browser); baris produk dikunci (`FOR UPDATE`) agar dua kasir tidak menjual stok yang sama.
- Kasir hanya bisa melihat struk miliknya sendiri.
- Folder `application`, `system`, dan `database` diblokir dari akses web lewat `.htaccess`.
- Untuk produksi: set variabel lingkungan `CI_ENV=production` agar pesan error tidak ditampilkan.

## Ikon dan aset

Template Argon Dashboard (MIT, Creative Tim) dipakai untuk tampilan. Aset lokal ada di folder `assets/`; font Open Sans dimuat dari Google Fonts.

NB :
Untuk MySql saya memakai port 3307
