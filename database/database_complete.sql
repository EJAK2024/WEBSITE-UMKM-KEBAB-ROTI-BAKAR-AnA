-- ============================================================
-- DATABASE LENGKAP UMKM Kebab dan Roti Bakar AnA
-- Jalankan seluruh file ini di phpMyAdmin SQL tab
-- ============================================================

-- 1. BUAT DATABASE
CREATE DATABASE IF NOT EXISTS db_kebab_ana
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_general_ci;

USE db_kebab_ana;

-- 2. BUAT TABEL

-- KATEGORI_MENU
CREATE TABLE IF NOT EXISTS kategori_menu (
  id_kategori   INT NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_kategori),
  UNIQUE KEY uk_kategori_nama (nama_kategori)
) ENGINE=InnoDB;

-- MENU
CREATE TABLE IF NOT EXISTS menu (
  id_menu      INT NOT NULL AUTO_INCREMENT,
  nama_menu    VARCHAR(50) NOT NULL,
  id_kategori  INT NOT NULL,
  harga        DECIMAL(10,2) NOT NULL,
  harga_modal  DECIMAL(10,2) NOT NULL DEFAULT 0,
  status       ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  PRIMARY KEY (id_menu),
  CONSTRAINT fk_menu_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori_menu (id_kategori) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- SUPPLIER
CREATE TABLE IF NOT EXISTS supplier (
  id_supplier    INT NOT NULL AUTO_INCREMENT,
  nama_supplier  VARCHAR(50) NOT NULL,
  jenis_pasokan  VARCHAR(50) NOT NULL,
  peran          ENUM('Utama','Cadangan') NOT NULL,
  PRIMARY KEY (id_supplier)
) ENGINE=InnoDB;

-- BAHAN_BAKU
CREATE TABLE IF NOT EXISTS bahan_baku (
  id_bahan             INT NOT NULL AUTO_INCREMENT,
  nama_bahan           VARCHAR(50) NOT NULL,
  satuan               VARCHAR(20) NOT NULL,
  id_supplier_utama    INT NULL,
  id_supplier_cadangan INT NULL,
  stok                DECIMAL(10,2) NOT NULL DEFAULT 0,
  stok_minimum        DECIMAL(10,2) NOT NULL DEFAULT 0,
  tanggal_kedaluwarsa DATE NULL,
  PRIMARY KEY (id_bahan),
  UNIQUE KEY uk_bahan_nama (nama_bahan),
  CONSTRAINT fk_bahan_sup_utama FOREIGN KEY (id_supplier_utama)
    REFERENCES supplier (id_supplier) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_bahan_sup_cadangan FOREIGN KEY (id_supplier_cadangan)
    REFERENCES supplier (id_supplier) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- MENU_BAHAN_BAKU (Pivot M:N)
CREATE TABLE IF NOT EXISTS menu_bahan_baku (
  id_menu      INT NOT NULL,
  id_bahan     INT NOT NULL,
  takaran      VARCHAR(20) NULL,
  qty_per_menu DECIMAL(10,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (id_menu, id_bahan),
  CONSTRAINT fk_mbb_menu FOREIGN KEY (id_menu)
    REFERENCES menu (id_menu) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_mbb_bahan FOREIGN KEY (id_bahan)
    REFERENCES bahan_baku (id_bahan) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- JABATAN
CREATE TABLE IF NOT EXISTS jabatan (
  id_jabatan   INT NOT NULL AUTO_INCREMENT,
  nama_jabatan VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_jabatan),
  UNIQUE KEY uk_jabatan_nama (nama_jabatan)
) ENGINE=InnoDB;

-- KARYAWAN
CREATE TABLE IF NOT EXISTS karyawan (
  id_karyawan   INT NOT NULL AUTO_INCREMENT,
  nama_karyawan VARCHAR(50) NOT NULL,
  username      VARCHAR(50) NOT NULL,
  password      VARCHAR(255) NOT NULL,
  no_telepon    VARCHAR(20) NULL,
  PRIMARY KEY (id_karyawan),
  UNIQUE KEY uk_karyawan_username (username)
) ENGINE=InnoDB;

-- KARYAWAN_JABATAN (Pivot M:N)
CREATE TABLE IF NOT EXISTS karyawan_jabatan (
  id_karyawan INT NOT NULL,
  id_jabatan  INT NOT NULL,
  PRIMARY KEY (id_karyawan, id_jabatan),
  CONSTRAINT fk_kj_karyawan FOREIGN KEY (id_karyawan)
    REFERENCES karyawan (id_karyawan) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_kj_jabatan FOREIGN KEY (id_jabatan)
    REFERENCES jabatan (id_jabatan) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- PELANGGAN
CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan   INT NOT NULL AUTO_INCREMENT,
  nama_pelanggan VARCHAR(50) NOT NULL,
  no_telepon     VARCHAR(20) NULL,
  alamat         VARCHAR(150) NULL,
  PRIMARY KEY (id_pelanggan)
) ENGINE=InnoDB;

-- PESANAN (Header transaksi)
CREATE TABLE IF NOT EXISTS pesanan (
  id_pesanan      INT NOT NULL AUTO_INCREMENT,
  tanggal_pesanan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_pelanggan    INT NOT NULL,
  id_karyawan     INT NOT NULL,
  jenis_pesanan   ENUM('Dine-in','Take Away','Delivery') NOT NULL,
  jarak_meter     INT NULL,
  status_pesanan  ENUM('Diproses','Selesai','Diantar','Dibatalkan') NOT NULL DEFAULT 'Diproses',
  PRIMARY KEY (id_pesanan),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan)
    REFERENCES pelanggan (id_pelanggan) ON UPDATE CASCADE,
  CONSTRAINT fk_pesanan_karyawan FOREIGN KEY (id_karyawan)
    REFERENCES karyawan (id_karyawan) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- DETAIL_PESANAN
CREATE TABLE IF NOT EXISTS detail_pesanan (
  id_detail INT NOT NULL AUTO_INCREMENT,
  id_pesanan INT NOT NULL,
  id_menu    INT NOT NULL,
  jumlah     INT NOT NULL,
  subtotal   DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id_detail),
  CONSTRAINT fk_dp_pesanan FOREIGN KEY (id_pesanan)
    REFERENCES pesanan (id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_dp_menu FOREIGN KEY (id_menu)
    REFERENCES menu (id_menu) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- PEMBAYARAN
CREATE TABLE IF NOT EXISTS pembayaran (
  id_pembayaran     INT NOT NULL AUTO_INCREMENT,
  id_pesanan        INT NOT NULL,
  metode_pembayaran ENUM('Tunai','E-wallet','Transfer') NOT NULL,
  biaya_ongkir      DECIMAL(10,2) NOT NULL DEFAULT 0,
  total_bayar       DECIMAL(10,2) NOT NULL,
  tanggal_bayar     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pembayaran),
  UNIQUE KEY uk_pembayaran_pesanan (id_pesanan),
  CONSTRAINT fk_pembayaran_pesanan FOREIGN KEY (id_pesanan)
    REFERENCES pesanan (id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;


-- ============================================================
-- SEED DATA
-- ============================================================

-- KATEGORI MENU
INSERT INTO kategori_menu (id_kategori, nama_kategori) VALUES
(1, 'Kebab'),
(2, 'Roti Bakar'),
(3, 'Menu Special');

-- SUPPLIER
INSERT INTO supplier (id_supplier, nama_supplier, jenis_pasokan, peran) VALUES
(1, 'Toko Roti Maju', 'Roti dan bakery', 'Utama'),
(2, 'Pasar Daging Segar', 'Daging segar', 'Utama'),
(3, 'Grosir Sembako Barokah', 'Mentega, tepung, dll', 'Cadangan'),
(4, 'Toko Bahan Kue Deli', 'Keju, selai, telur', 'Cadangan');

-- MENU (Kebab + Roti Bakar + Special) dengan harga_modal
INSERT INTO menu (id_menu, nama_menu, id_kategori, harga, harga_modal, status) VALUES
(1,  'Kebab Daging',                       1, 10000, 4500, 'Aktif'),
(2,  'Kebab Daging + Telur',                1, 13000, 5500, 'Aktif'),
(3,  'Kebab Daging + Sosis',                1, 13000, 5800, 'Aktif'),
(4,  'Kebab Daging + Sosis + Telur',        1, 15000, 6800, 'Aktif'),
(5,  'Kebab Daging + Sosis + Telur + Keju', 1, 18000, 8200, 'Aktif'),
(6,  'Roti Bakar Coklat Srikaya',           2, 15000, 5000, 'Aktif'),
(7,  'Roti Bakar Coklat Nanas',             2, 15000, 5000, 'Aktif'),
(8,  'Roti Bakar Coklat Strawberry',        2, 15000, 5200, 'Aktif'),
(9,  'Roti Bakar Coklat Blueberry',         2, 15000, 5200, 'Aktif'),
(10, 'Roti Bakar Coklat Kacang',            2, 15000, 5100, 'Aktif'),
(11, 'Roti Bakar Coklat Keju',              2, 17000, 6000, 'Aktif'),
(12, 'Roti Bakar Srikaya Keju',             2, 17000, 6200, 'Aktif'),
(13, 'Roti Bakar Coklat Crunchy',           3, 20000, 7500, 'Aktif');

-- BAHAN BAKU (stok awal realistis untuk demo)
INSERT INTO bahan_baku (id_bahan, nama_bahan, satuan, id_supplier_utama, id_supplier_cadangan, stok, stok_minimum, tanggal_kedaluwarsa) VALUES
(1,  'Daging Kebab',    'kg',        2, NULL,  15.00,  5.00, DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
(2,  'Kulit Kebab',     'pcs',       1, NULL,  80.00, 30.00, DATE_ADD(CURDATE(), INTERVAL 14 DAY)),
(3,  'Roti Tawar',      'pcs',       3, NULL,  60.00, 20.00, DATE_ADD(CURDATE(), INTERVAL 7 DAY)),
(4,  'Telur',           'kg',        NULL, NULL, 10.00,  5.00, DATE_ADD(CURDATE(), INTERVAL 10 DAY)),
(5,  'Sosis',           'pcs',       NULL, NULL, 50.00, 15.00, DATE_ADD(CURDATE(), INTERVAL 20 DAY)),
(6,  'Keju',            'pcs',       4, NULL,  40.00, 10.00, DATE_ADD(CURDATE(), INTERVAL 15 DAY)),
(7,  'Selada',          'ikat',      NULL, NULL, 20.00,  8.00, DATE_ADD(CURDATE(), INTERVAL 2 DAY)),
(8,  'Saus',            'sachet',    4, NULL, 100.00, 20.00, DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
(9,  'Margarin',        'kg',        3, NULL,  12.00,  4.00, DATE_ADD(CURDATE(), INTERVAL 60 DAY)),
(10, 'Selai Coklat',    'kg',        NULL, NULL,  5.00,  2.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
(11, 'Selai Srikaya',   'kg',        NULL, NULL,  3.00,  2.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
(12, 'Selai Nanas',     'kg',        NULL, NULL,  3.00,  2.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
(13, 'Selai Strawberry','kg',         NULL, NULL,  3.00,  2.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
(14, 'Selai Blueberry', 'kg',        NULL, NULL,  3.00,  2.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
(15, 'Selai Kacang',    'kg',        NULL, NULL,  4.00,  2.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY));

-- KOMPOSISI MENU (menu_bahan_baku) — qty_per_menu dalam satuan bahan per 1 porsi menu
-- Kebab (menu 1-5)
INSERT INTO menu_bahan_baku (id_menu, id_bahan, takaran, qty_per_menu) VALUES
(1,  1, '1 porsi',    0.15),
(1,  2, '1 pcs',      1.00),
(1,  7, 'secukupnya', 0.05),
(1,  8, '1 sachet',   1.00),
(1,  9, '1 sdm',      0.02),
(2,  1, '1 porsi',    0.15),
(2,  2, '1 pcs',      1.00),
(2,  4, '1 butir',    0.05),
(2,  7, 'secukupnya', 0.05),
(2,  8, '1 sachet',   1.00),
(2,  9, '1 sdm',      0.02),
(3,  1, '1 porsi',    0.15),
(3,  2, '1 pcs',      1.00),
(3,  5, '1 pcs',      1.00),
(3,  7, 'secukupnya', 0.05),
(3,  8, '1 sachet',   1.00),
(3,  9, '1 sdm',      0.02),
(4,  1, '1 porsi',    0.15),
(4,  2, '1 pcs',      1.00),
(4,  4, '1 butir',    0.05),
(4,  5, '1 pcs',      1.00),
(4,  7, 'secukupnya', 0.05),
(4,  8, '1 sachet',   1.00),
(4,  9, '1 sdm',      0.02),
(5,  1, '1 porsi',    0.15),
(5,  2, '1 pcs',      1.00),
(5,  4, '1 butir',    0.05),
(5,  5, '1 pcs',      1.00),
(5,  6, '1 pcs',      1.00),
(5,  7, 'secukupnya', 0.05),
(5,  8, '1 sachet',   1.00),
(5,  9, '1 sdm',      0.02);

-- Roti Bakar (menu 6-12)
INSERT INTO menu_bahan_baku (id_menu, id_bahan, takaran, qty_per_menu) VALUES
(6,  3,  '2 pcs',      2.00),
(6,  9,  '1 sdm',      0.02),
(6,  10, 'secukupnya', 0.05),
(6,  11, 'secukupnya', 0.05),
(7,  3,  '2 pcs',      2.00),
(7,  9,  '1 sdm',      0.02),
(7,  10, 'secukupnya', 0.05),
(7,  12, 'secukupnya', 0.05),
(8,  3,  '2 pcs',      2.00),
(8,  9,  '1 sdm',      0.02),
(8,  10, 'secukupnya', 0.05),
(8,  13, 'secukupnya', 0.05),
(9,  3,  '2 pcs',      2.00),
(9,  9,  '1 sdm',      0.02),
(9,  10, 'secukupnya', 0.05),
(9,  14, 'secukupnya', 0.05),
(10, 3,  '2 pcs',      2.00),
(10, 9,  '1 sdm',      0.02),
(10, 10, 'secukupnya', 0.05),
(10, 15, 'secukupnya', 0.05),
(11, 3,  '2 pcs',      2.00),
(11, 9,  '1 sdm',      0.02),
(11, 10, 'secukupnya', 0.05),
(11, 6,  '1 pcs',      1.00),
(12, 3,  '2 pcs',      2.00),
(12, 9,  '1 sdm',      0.02),
(12, 11, 'secukupnya', 0.05),
(12, 6,  '1 pcs',      1.00);

-- Menu Special (menu 13)
INSERT INTO menu_bahan_baku (id_menu, id_bahan, takaran, qty_per_menu) VALUES
(13, 3,  '2 pcs',      2.00),
(13, 9,  '1 sdm',      0.02),
(13, 10, 'secukupnya', 0.05),
(13, 6,  '1 pcs',      1.00);

-- JABATAN
INSERT INTO jabatan (id_jabatan, nama_jabatan) VALUES
(1, 'Owner'),
(2, 'Kasir');

-- KARYAWAN (password: owner123 & mamat123)
INSERT INTO karyawan (id_karyawan, nama_karyawan, username, password, no_telepon) VALUES
(1, 'Pemilik AnA',  'owner', '$2y$10$TRoyryIr8neL3skQAwZieODO8G6uIpAVuQb0y1vVADVazlXgVd5qq', '081234567890'),
(2, 'Mamat',         'mamat', '$2y$10$B7sDn10Re6rkP10dN2CFP.qeLo0pTAJCpnqS9s6fFyb8IhqQ3bJAK', '082345678901');

-- KARYAWAN JABATAN
INSERT INTO karyawan_jabatan (id_karyawan, id_jabatan) VALUES
(1, 1),
(2, 2);

-- PELANGGAN CONTOH
INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_telepon, alamat) VALUES
(1, 'Andi Saputra',   '083456789012', 'Jl. Merdeka No. 10, Kediri'),
(2, 'Budi Santoso',   '084567890123', 'Jl. Ahmad Yani No. 25, Kediri'),
(3, 'Citra Dewi',     '085678901234', 'Jl. Diponegoro No. 8, Kediri');
