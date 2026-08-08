-- ============================================================
-- SKEMA DATABASE UMKM Kebab dan Roti Bakar AnA
-- Sesuai Data Dictionary (Refined_Data_Dictionary.docx)
-- DBMS: MySQL / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_kebab_ana
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_general_ci;

USE db_kebab_ana;

-- 1. KATEGORI_MENU
CREATE TABLE IF NOT EXISTS kategori_menu (
  id_kategori   INT NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_kategori),
  UNIQUE KEY uk_kategori_nama (nama_kategori)
) ENGINE=InnoDB;

-- 2. MENU
CREATE TABLE IF NOT EXISTS menu (
  id_menu    INT NOT NULL AUTO_INCREMENT,
  nama_menu  VARCHAR(50) NOT NULL,
  id_kategori INT NOT NULL,
  harga        DECIMAL(10,2) NOT NULL,
  harga_modal  DECIMAL(10,2) NOT NULL DEFAULT 0,
  status       ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  PRIMARY KEY (id_menu),
  CONSTRAINT fk_menu_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori_menu (id_kategori) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. SUPPLIER
CREATE TABLE IF NOT EXISTS supplier (
  id_supplier    INT NOT NULL AUTO_INCREMENT,
  nama_supplier  VARCHAR(50) NOT NULL,
  jenis_pasokan  VARCHAR(50) NOT NULL,
  peran          ENUM('Utama','Cadangan') NOT NULL,
  PRIMARY KEY (id_supplier)
) ENGINE=InnoDB;

-- 4. BAHAN_BAKU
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

-- 5. MENU_BAHAN_BAKU (Pivot M:N)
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

-- 6. JABATAN
CREATE TABLE IF NOT EXISTS jabatan (
  id_jabatan   INT NOT NULL AUTO_INCREMENT,
  nama_jabatan VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_jabatan),
  UNIQUE KEY uk_jabatan_nama (nama_jabatan)
) ENGINE=InnoDB;

-- 7. KARYAWAN
CREATE TABLE IF NOT EXISTS karyawan (
  id_karyawan   INT NOT NULL AUTO_INCREMENT,
  nama_karyawan VARCHAR(50) NOT NULL,
  username      VARCHAR(50) NOT NULL,
  password      VARCHAR(255) NOT NULL,
  no_telepon    VARCHAR(20) NULL,
  PRIMARY KEY (id_karyawan),
  UNIQUE KEY uk_karyawan_username (username)
) ENGINE=InnoDB;

-- 8. KARYAWAN_JABATAN (Pivot M:N)
CREATE TABLE IF NOT EXISTS karyawan_jabatan (
  id_karyawan INT NOT NULL,
  id_jabatan  INT NOT NULL,
  PRIMARY KEY (id_karyawan, id_jabatan),
  CONSTRAINT fk_kj_karyawan FOREIGN KEY (id_karyawan)
    REFERENCES karyawan (id_karyawan) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_kj_jabatan FOREIGN KEY (id_jabatan)
    REFERENCES jabatan (id_jabatan) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- 9. PELANGGAN
CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan   INT NOT NULL AUTO_INCREMENT,
  nama_pelanggan VARCHAR(50) NOT NULL,
  no_telepon     VARCHAR(20) NULL,
  alamat         VARCHAR(150) NULL,
  jarak_meter    DECIMAL(10,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (id_pelanggan)
) ENGINE=InnoDB;

-- 10. PESANAN (Header transaksi)
CREATE TABLE IF NOT EXISTS pesanan (
  id_pesanan      INT NOT NULL AUTO_INCREMENT,
  tanggal_pesanan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_pelanggan    INT NOT NULL,
  id_karyawan     INT NOT NULL,
  jenis_pesanan   ENUM('Take Away','Delivery') NOT NULL,
  jarak_meter     INT NULL,
  status_pesanan  ENUM('Diproses','Selesai','Diantar','Dibatalkan') NOT NULL DEFAULT 'Diproses',
  PRIMARY KEY (id_pesanan),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan)
    REFERENCES pelanggan (id_pelanggan) ON UPDATE CASCADE,
  CONSTRAINT fk_pesanan_karyawan FOREIGN KEY (id_karyawan)
    REFERENCES karyawan (id_karyawan) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 11. DETAIL_PESANAN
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

-- 12. PEMBAYARAN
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
