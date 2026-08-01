USE db_kebab_ana;

INSERT INTO bahan_baku (id_bahan, nama_bahan, satuan, id_supplier_utama, id_supplier_cadangan) VALUES
(1, 'Daging Kebab', 'kg', 2, NULL),
(2, 'Kulit Kebab', 'pcs', 1, NULL),
(3, 'Roti Tawar', 'pcs', 3, NULL),
(4, 'Telur', 'kg', NULL, NULL),
(5, 'Sosis', 'pcs', NULL, NULL),
(6, 'Keju', 'pcs', 4, NULL),
(7, 'Selada', 'ikat', NULL, NULL),
(8, 'Saus', 'sachet', 4, NULL),
(9, 'Margarin', 'kg', 3, NULL),
(10, 'Selai Coklat', 'kg', NULL, NULL),
(11, 'Selai Srikaya', 'kg', NULL, NULL),
(12, 'Selai Nanas', 'kg', NULL, NULL),
(13, 'Selai Strawberry', 'kg', NULL, NULL),
(14, 'Selai Blueberry', 'kg', NULL, NULL),
(15, 'Selai Kacang', 'kg', NULL, NULL);

-- Komposisi Kebab (menu 1-5)
INSERT INTO menu_bahan_baku (id_menu, id_bahan, takaran) VALUES
(1, 1, '1 porsi'), (1, 2, '1 pcs'), (1, 7, 'secukupnya'), (1, 8, '1 sachet'), (1, 9, '1 sdm'),
(2, 1, '1 porsi'), (2, 2, '1 pcs'), (2, 4, '1 butir'), (2, 7, 'secukupnya'), (2, 8, '1 sachet'), (2, 9, '1 sdm'),
(3, 1, '1 porsi'), (3, 2, '1 pcs'), (3, 5, '1 pcs'), (3, 7, 'secukupnya'), (3, 8, '1 sachet'), (3, 9, '1 sdm'),
(4, 1, '1 porsi'), (4, 2, '1 pcs'), (4, 4, '1 butir'), (4, 5, '1 pcs'), (4, 7, 'secukupnya'), (4, 8, '1 sachet'), (4, 9, '1 sdm'),
(5, 1, '1 porsi'), (5, 2, '1 pcs'), (5, 4, '1 butir'), (5, 5, '1 pcs'), (5, 6, '1 pcs'), (5, 7, 'secukupnya'), (5, 8, '1 sachet'), (5, 9, '1 sdm');

-- Komposisi Roti Bakar (menu 6-12) & Menu Special (13)
INSERT INTO menu_bahan_baku (id_menu, id_bahan, takaran) VALUES
(6, 3, '2 pcs'), (6, 9, '1 sdm'), (6, 10, 'secukupnya'), (6, 11, 'secukupnya'),
(7, 3, '2 pcs'), (7, 9, '1 sdm'), (7, 10, 'secukupnya'), (7, 12, 'secukupnya'),
(8, 3, '2 pcs'), (8, 9, '1 sdm'), (8, 10, 'secukupnya'), (8, 13, 'secukupnya'),
(9, 3, '2 pcs'), (9, 9, '1 sdm'), (9, 10, 'secukupnya'), (9, 14, 'secukupnya'),
(10, 3, '2 pcs'), (10, 9, '1 sdm'), (10, 10, 'secukupnya'), (10, 15, 'secukupnya'),
(11, 3, '2 pcs'), (11, 9, '1 sdm'), (11, 10, 'secukupnya'), (11, 6, '1 pcs'),
(12, 3, '2 pcs'), (12, 9, '1 sdm'), (12, 11, 'secukupnya'), (12, 6, '1 pcs'),
(13, 3, '2 pcs'), (13, 9, '1 sdm'), (13, 10, 'secukupnya'), (13, 6, '1 pcs');
