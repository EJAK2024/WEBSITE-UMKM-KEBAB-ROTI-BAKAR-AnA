USE db_kebab_ana;

-- PERBARUI: tambahkan stok, stok_minimum, tanggal_kedaluwarsa ke bahan_baku
UPDATE bahan_baku SET stok = 15.00, stok_minimum = 5.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 5 DAY) WHERE id_bahan = 1;
UPDATE bahan_baku SET stok = 80.00, stok_minimum = 30.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 14 DAY) WHERE id_bahan = 2;
UPDATE bahan_baku SET stok = 60.00, stok_minimum = 20.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 7 DAY) WHERE id_bahan = 3;
UPDATE bahan_baku SET stok = 10.00, stok_minimum = 5.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 10 DAY) WHERE id_bahan = 4;
UPDATE bahan_baku SET stok = 50.00, stok_minimum = 15.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 20 DAY) WHERE id_bahan = 5;
UPDATE bahan_baku SET stok = 40.00, stok_minimum = 10.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 15 DAY) WHERE id_bahan = 6;
UPDATE bahan_baku SET stok = 20.00, stok_minimum = 8.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 2 DAY) WHERE id_bahan = 7;
UPDATE bahan_baku SET stok = 100.00, stok_minimum = 20.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 30 DAY) WHERE id_bahan = 8;
UPDATE bahan_baku SET stok = 12.00, stok_minimum = 4.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 60 DAY) WHERE id_bahan = 9;
UPDATE bahan_baku SET stok = 5.00, stok_minimum = 2.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 90 DAY) WHERE id_bahan = 10;
UPDATE bahan_baku SET stok = 3.00, stok_minimum = 2.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 90 DAY) WHERE id_bahan = 11;
UPDATE bahan_baku SET stok = 3.00, stok_minimum = 2.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 90 DAY) WHERE id_bahan = 12;
UPDATE bahan_baku SET stok = 3.00, stok_minimum = 2.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 90 DAY) WHERE id_bahan = 13;
UPDATE bahan_baku SET stok = 3.00, stok_minimum = 2.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 90 DAY) WHERE id_bahan = 14;
UPDATE bahan_baku SET stok = 4.00, stok_minimum = 2.00, tanggal_kedaluwarsa = DATE_ADD(CURDATE(), INTERVAL 90 DAY) WHERE id_bahan = 15;

-- PERBARUI: tambahkan qty_per_menu ke menu_bahan_baku
-- Kebab (menu 1-5)
UPDATE menu_bahan_baku SET qty_per_menu = 0.15 WHERE id_menu = 1 AND id_bahan = 1;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 1 AND id_bahan = 2;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 1 AND id_bahan = 7;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 1 AND id_bahan = 8;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 1 AND id_bahan = 9;

UPDATE menu_bahan_baku SET qty_per_menu = 0.15 WHERE id_menu = 2 AND id_bahan = 1;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 2 AND id_bahan = 2;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 2 AND id_bahan = 4;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 2 AND id_bahan = 7;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 2 AND id_bahan = 8;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 2 AND id_bahan = 9;

UPDATE menu_bahan_baku SET qty_per_menu = 0.15 WHERE id_menu = 3 AND id_bahan = 1;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 3 AND id_bahan = 2;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 3 AND id_bahan = 5;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 3 AND id_bahan = 7;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 3 AND id_bahan = 8;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 3 AND id_bahan = 9;

UPDATE menu_bahan_baku SET qty_per_menu = 0.15 WHERE id_menu = 4 AND id_bahan = 1;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 4 AND id_bahan = 2;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 4 AND id_bahan = 4;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 4 AND id_bahan = 5;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 4 AND id_bahan = 7;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 4 AND id_bahan = 8;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 4 AND id_bahan = 9;

UPDATE menu_bahan_baku SET qty_per_menu = 0.15 WHERE id_menu = 5 AND id_bahan = 1;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 5 AND id_bahan = 2;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 5 AND id_bahan = 4;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 5 AND id_bahan = 5;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 5 AND id_bahan = 6;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 5 AND id_bahan = 7;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 5 AND id_bahan = 8;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 5 AND id_bahan = 9;

-- Roti Bakar (menu 6-12)
UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 6 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 6 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 6 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 6 AND id_bahan = 11;

UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 7 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 7 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 7 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 7 AND id_bahan = 12;

UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 8 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 8 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 8 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 8 AND id_bahan = 13;

UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 9 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 9 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 9 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 9 AND id_bahan = 14;

UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 10 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 10 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 10 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 10 AND id_bahan = 15;

UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 11 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 11 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 11 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 11 AND id_bahan = 6;

UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 12 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 12 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 12 AND id_bahan = 11;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 12 AND id_bahan = 6;

-- Menu Special (menu 13)
UPDATE menu_bahan_baku SET qty_per_menu = 2.00 WHERE id_menu = 13 AND id_bahan = 3;
UPDATE menu_bahan_baku SET qty_per_menu = 0.02 WHERE id_menu = 13 AND id_bahan = 9;
UPDATE menu_bahan_baku SET qty_per_menu = 0.05 WHERE id_menu = 13 AND id_bahan = 10;
UPDATE menu_bahan_baku SET qty_per_menu = 1.00 WHERE id_menu = 13 AND id_bahan = 6;
