-- ============================================================
-- PEMBARUAN DATA MENU sesuai foto menu asli UMKM
-- (update in-place agar relasi detail_pesanan tetap valid)
-- ============================================================
USE db_kebab_ana;

-- Kategori tambahan untuk MENU SPECIAL
INSERT INTO kategori_menu (id_kategori, nama_kategori) VALUES (3, 'Menu Special');

-- ---- KEBAB (kategori 1) ----
UPDATE menu SET nama_menu = 'Kebab Daging',                  harga = 10000 WHERE id_menu = 1;
UPDATE menu SET nama_menu = 'Kebab Daging + Telur',          harga = 13000 WHERE id_menu = 2;
UPDATE menu SET nama_menu = 'Kebab Daging + Sosis',          harga = 13000 WHERE id_menu = 3;
UPDATE menu SET nama_menu = 'Kebab Daging + Sosis + Telur',  harga = 15000 WHERE id_menu = 4;
UPDATE menu SET nama_menu = 'Kebab Daging + Sosis + Telur + Keju', harga = 18000 WHERE id_menu = 5;

-- ---- ROTI BAKAR (kategori 2) ----
UPDATE menu SET nama_menu = 'Roti Bakar Coklat Srikaya',    harga = 15000 WHERE id_menu = 6;
UPDATE menu SET nama_menu = 'Roti Bakar Coklat Nanas',      harga = 15000 WHERE id_menu = 7;
UPDATE menu SET nama_menu = 'Roti Bakar Coklat Strawberry', harga = 15000 WHERE id_menu = 8;
UPDATE menu SET nama_menu = 'Roti Bakar Coklat Blueberry',  harga = 15000 WHERE id_menu = 9;
UPDATE menu SET nama_menu = 'Roti Bakar Coklat Kacang',     harga = 15000 WHERE id_menu = 10;
UPDATE menu SET nama_menu = 'Roti Bakar Coklat Keju',       harga = 17000 WHERE id_menu = 11;
UPDATE menu SET nama_menu = 'Roti Bakar Srikaya Keju',      harga = 17000 WHERE id_menu = 12;

-- ---- MENU SPECIAL (kategori 3) ----
INSERT INTO menu (nama_menu, id_kategori, harga, status)
VALUES ('Roti Bakar Coklat Crunchy', 3, 20000, 'Aktif');

-- Pastikan semua menu aktif
UPDATE menu SET status = 'Aktif';
