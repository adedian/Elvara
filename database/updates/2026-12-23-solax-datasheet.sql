-- Pembaruan 23 Des 2026: kategori produk baru, kolom datasheet, produk SolaX dan Jinko, serta penghapusan produk contoh.
-- Jalankan sekali pada database yang SUDAH ada (butuh MariaDB). Aman bila terjalankan dua kali.
-- Tidak diperlukan bila database diimpor baru dari elvara.sql.
SET NAMES utf8mb4;

ALTER TABLE products ADD COLUMN IF NOT EXISTS datasheet VARCHAR(255) NULL COMMENT 'PDF: uploads/... path or https:// URL' AFTER image;

UPDATE product_categories SET name='Mounting System', slug='mounting-system', description='Struktur dudukan untuk pemasangan panel surya.' WHERE slug='solar-accessories';
UPDATE product_categories SET description='Proteksi, distribusi, kabel, dan konektor.' WHERE slug='electrical-components' AND description='Proteksi dan distribusi kelistrikan.';
INSERT IGNORE INTO product_categories (name, slug, description, icon, sort_order) VALUES
('EV Charging','ev-charging','Pengisian daya untuk kendaraan listrik.','plug',7),
('Solar Pump','solar-pump','Pompa air bertenaga surya.','droplet',8);
-- Hapus 12 produk contoh bawaan. Yang sudah diganti data asli (tanda contoh dimatikan) tidak ikut terhapus.
DELETE FROM products WHERE is_dummy=1 AND slug IN ('modul-surya-monocrystalline','modul-surya-bifacial','solar-inverter-on-grid','hybrid-inverter','battery-energy-storage-rack','home-battery-storage','mounting-structure-atap','kabel-konektor-surya','monitoring-system-berbasis-web','smart-energy-meter','combiner-box-proteksi-dc','panel-distribusi-ac');

INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-HYBRID G4', 'solax-x1-hybrid-g4', 'Inverter hybrid satu fasa 3–7,5 kW untuk rumah, dengan dua MPPT dan perpindahan ke daya cadangan di bawah 10 ms.', '<p>Inverter hybrid satu fasa 3–7,5 kW untuk rumah, dengan dua MPPT dan perpindahan ke daya cadangan di bawah 10 ms.</p><ul><li>Dua MPPT dengan rentang tegangan 70–550 V</li><li>Waktu perpindahan ke daya cadangan (EPS) di bawah 10 ms</li><li>Proteksi IP65</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid satu fasa
Daya | 3 / 3,7 / 5 / 6 / 7,5 kW
Rentang MPPT | 70–550 V
Waktu perpindahan EPS | < 10 ms
Proteksi | IP65', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-hybrid-g4-datasheet-en.pdf', 1, 1, 0, 1 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-HYBRID G4', 'solax-x3-hybrid-g4', 'Inverter hybrid tiga fasa 5–15 kW untuk hunian, kompatibel dengan baterai lithium dan lead-acid.', '<p>Inverter hybrid tiga fasa 5–15 kW untuk hunian, kompatibel dengan baterai lithium dan lead-acid.</p><ul><li>Oversizing PV hingga 200%</li><li>Beban lebih EPS hingga 200% selama 10 detik (bergantung model)</li><li>Dapat diparalel on-grid dan off-grid hingga 150 kW</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid tiga fasa
Daya | 5 / 6 / 8 / 10 / 12 / 15 kW
Arus input per MPPT | Maks. 28 A
Waktu perpindahan EPS | < 10 ms
Jenis baterai | Lithium & lead-acid
Proteksi | IP65', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-hybrid-g4-datasheet-en.pdf', 0, 1, 0, 2 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-HYB-G4 PRO', 'solax-x3-hyb-g4-pro', 'Inverter hybrid tiga fasa 4–15 kW dengan tiga MPPT dan rentang MPPT lebar 110–950 V.', '<p>Inverter hybrid tiga fasa 4–15 kW dengan tiga MPPT dan rentang MPPT lebar 110–950 V.</p><ul><li>Tiga MPPT, 20 A per MPPT</li><li>Dua port baterai untuk ekspansi</li><li>Output EPS hingga 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid tiga fasa
Daya | 4 / 5 / 6 / 8 / 10 / 12 / 15 kW
Rentang MPPT | 110–950 V
Waktu perpindahan EPS | < 10 ms
Oversizing PV | 200%', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-hyb-g4-pro-datasheet-en.pdf', 0, 1, 0, 3 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-ULTRA', 'solax-x3-ultra', 'Inverter hybrid tiga fasa 15–30 kW untuk komersial dan industri, dapat diparalel hingga 10 unit.', '<p>Inverter hybrid tiga fasa 15–30 kW untuk komersial dan industri, dapat diparalel hingga 10 unit.</p><ul><li>Arus pengisian dan pengosongan baterai maks. 60 A</li><li>Paralel hingga 10 unit on-grid dan off-grid</li><li>Beban lebih EPS 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid tiga fasa (C&I)
Daya | 15 / 19,9 / 20 / 25 / 30 kW
Arus input per MPPT | Maks. 36 A
Waktu perpindahan EPS | < 10 ms
Proteksi | IP66', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-ultra-datasheet-en.pdf', 0, 1, 0, 4 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-VAST', 'solax-x1-vast', 'Inverter hybrid satu fasa 5–10 kW dengan hingga empat MPPT dan dua port baterai.', '<p>Inverter hybrid satu fasa 5–10 kW dengan hingga empat MPPT dan dua port baterai.</p><ul><li>Hingga empat MPPT, 20 A per MPPT</li><li>Tegangan mulai PV rendah, 50 V</li><li>Output EPS hingga 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid satu fasa
Daya | 5 / 6 / 8 / 10 kW
Rentang MPPT | 40–560 V
Tegangan baterai | 80–480 V
Waktu perpindahan EPS | < 10 ms
Efisiensi maks. | 97,6%', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-vast-datasheet-en.pdf', 0, 1, 0, 5 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-HYB-LV', 'solax-x1-hyb-lv', 'Inverter hybrid satu fasa tegangan rendah 3–6 kW dengan perpindahan setara UPS di bawah 4 ms.', '<p>Inverter hybrid satu fasa tegangan rendah 3–6 kW dengan perpindahan setara UPS di bawah 4 ms.</p><ul><li>Mendukung baterai lithium dan lead-acid</li><li>Paralel hingga 3 unit on-grid dan off-grid</li><li>Output EPS hingga 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid satu fasa, tegangan rendah
Daya | 3 / 3,7 / 4 / 5 / 6 kW
Tegangan baterai | 40–60 V
Waktu perpindahan EPS | < 4 ms
Efisiensi maks. | 97,6%
Proteksi | IP65', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-hybrid-lv-datasheet-en.pdf', 0, 1, 0, 6 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-LITE-LV', 'solax-x1-lite-lv', 'Inverter hybrid satu fasa tegangan rendah 8–12 kW dengan hingga tiga MPPT.', '<p>Inverter hybrid satu fasa tegangan rendah 8–12 kW dengan hingga tiga MPPT.</p><ul><li>Hingga tiga MPPT, 32 A per MPPT</li><li>Oversizing PV 200%</li><li>Paralel hingga 3 unit on-grid dan off-grid</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid satu fasa, tegangan rendah
Daya | 8 / 10 / 12 kW
Arus input per MPPT | Maks. 32 A
Waktu perpindahan EPS | < 6 ms
Proteksi | IP65', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-lite-lv-datasheet-en.pdf', 0, 1, 0, 7 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-NEO-LV', 'solax-x3-neo-lv', 'Inverter hybrid tiga fasa tegangan rendah 5–20 kW dengan perpindahan setara UPS di bawah 3 ms.', '<p>Inverter hybrid tiga fasa tegangan rendah 5–20 kW dengan perpindahan setara UPS di bawah 3 ms.</p><ul><li>Dua MPPT, maks. 36 A per MPPT</li><li>Paralel hingga 5 unit on-grid dan off-grid</li><li>Mendukung genset, AC coupling, dan turbin angin</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid tiga fasa, tegangan rendah
Daya | 5 / 8 / 10 / 12 / 15 / 20 kW
Arus input per MPPT | Maks. 36 A
Waktu perpindahan EPS | < 3 ms
Proteksi | IP65', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-neo-lv-datasheet-en.pdf', 0, 1, 0, 8 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-AELIO', 'solax-x3-aelio', 'Inverter hybrid tiga fasa 49,9–61 kW untuk komersial dan industri, dapat diparalel hingga 10 sistem.', '<p>Inverter hybrid tiga fasa 49,9–61 kW untuk komersial dan industri, dapat diparalel hingga 10 sistem.</p><ul><li>Paralel hingga 10 sistem, total hingga 600 kW</li><li>Mendukung ketidakseimbangan tiga fasa 100%</li><li>Beban lebih off-grid 150%</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Hybrid tiga fasa (C&I)
Daya | 49,9 / 50 / 60 / 61 kW
Oversizing PV | Hingga 200%
Waktu perpindahan on/off-grid | 10 ms
Jenis baterai | LFP', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-aelio-datasheet-en.pdf', 0, 1, 0, 9 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX OG Series', 'solax-og-series', 'Inverter off-grid satu fasa 5–6 kW dengan WiFi bawaan, cocok untuk lokasi tanpa jaringan listrik.', '<p>Inverter off-grid satu fasa 5–6 kW dengan WiFi bawaan, cocok untuk lokasi tanpa jaringan listrik.</p><ul><li>WiFi bawaan untuk pemantauan jarak jauh</li><li>Tetap dapat bekerja tanpa baterai</li><li>Port genset terpisah untuk manajemen beban</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Off-grid satu fasa
Daya | 5 / 6 kW
Arus input PV | Maks. 28 A
Arus isi / pakai baterai | Maks. 120 A / 140 A
Waktu perpindahan | < 4 ms
Paralel | Hingga 3 unit', 'assets/images/placeholders/product-inverter-hybrid.svg', 'https://www.solaxpower.com/uploads/file/solax-og-series-datasheet-en.pdf', 0, 1, 0, 10 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-MINI G4', 'solax-x1-mini-g4', 'Inverter on-grid satu fasa 0,6–3,3 kW yang ringkas untuk sistem atap kecil.', '<p>Inverter on-grid satu fasa 0,6–3,3 kW yang ringkas untuk sistem atap kecil.</p><ul><li>Oversizing PV 200%, arus input 16 A</li><li>Kontrol ekspor daya bawaan</li><li>Paralel hingga 5 inverter tanpa EMS eksternal</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid satu fasa
Daya | 0,6 / 0,7 / 0,8 / 1,1 / 1,5 / 2 / 2,5 / 3 / 3,3 kW
Arus input PV | 16 A
Oversizing PV | 200%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/x1-mini-g4-datasheet-en.pdf', 0, 1, 0, 11 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-BOOST G4', 'solax-x1-boost-g4', 'Inverter on-grid satu fasa 2,5–6 kW untuk rumah, dengan tegangan mulai rendah 50 V.', '<p>Inverter on-grid satu fasa 2,5–6 kW untuk rumah, dengan tegangan mulai rendah 50 V.</p><ul><li>Oversizing PV 200%, arus input 16 A</li><li>Global MPP scan bawaan</li><li>Kontrol ekspor daya bawaan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid satu fasa
Daya | 2,5 / 3 / 3,3 / 3,6 / 4,2 / 5 / 6 kW
Tegangan mulai | 50 V
Oversizing PV | 200%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-boost-g4-datasheet-en.pdf', 0, 1, 0, 12 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-SMART G2', 'solax-x1-smart-g2', 'Inverter on-grid satu fasa 5–10 kW dengan tiga MPPT untuk atap dengan banyak orientasi.', '<p>Inverter on-grid satu fasa 5–10 kW dengan tiga MPPT untuk atap dengan banyak orientasi.</p><ul><li>Tiga MPPT, arus input maks. 20 A</li><li>Beban lebih AC 110%</li><li>Paralel hingga 5 inverter tanpa EMS eksternal</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid satu fasa
Daya | 5 / 6 / 7 / 8 / 9 / 10 kW
Jumlah MPPT | 3
Arus input PV | Maks. 20 A
Oversizing PV | 200%', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-smart-g2-datasheet-en.pdf', 0, 1, 0, 13 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-MIC G2', 'solax-x3-mic-g2', 'Inverter on-grid tiga fasa 3–15 kW dengan efisiensi hingga 98,5%.', '<p>Inverter on-grid tiga fasa 3–15 kW dengan efisiensi hingga 98,5%.</p><ul><li>Oversizing DC 200% dan beban lebih AC 110%</li><li>Arus 32 A per MPPT</li><li>Kontrol ekspor daya bawaan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid tiga fasa
Daya | 3 / 4 / 5 / 6 / 8 / 10 / 12 / 15 kW
Rentang MPPT | 120–980 V
Efisiensi maks. | Hingga 98,5%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-mic-g2-datasheet-en.pdf', 1, 1, 0, 14 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-PRO G2', 'solax-x3-pro-g2', 'Inverter on-grid tiga fasa 8–30 kW untuk hunian besar dan usaha kecil.', '<p>Inverter on-grid tiga fasa 8–30 kW untuk hunian besar dan usaha kecil.</p><ul><li>Oversizing DC 150% dan beban lebih AC 110%</li><li>Arus 32 A per MPPT</li><li>Pemantauan 24 jam lewat WiFi, LAN, atau 4G</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid tiga fasa
Daya | 8 / 10 / 12 / 15 / 17 / 20 / 25 / 30 kW
Arus per MPPT | 32 A
Efisiensi maks. | Hingga 98,5%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-pro-g2-datasheet-en.pdf', 0, 1, 0, 15 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-MEGA G2', 'solax-x3-mega-g2', 'Inverter on-grid tiga fasa 40–60 kW untuk PLTS atap komersial.', '<p>Inverter on-grid tiga fasa 40–60 kW untuk PLTS atap komersial.</p><ul><li>Hingga 6 MPPT, 2 string per MPPT</li><li>Pemantauan arus tiap string</li><li>Diagnosis kurva I-V</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 40 / 50 / 60 kW
Rentang MPPT | 180–1000 V
Jumlah MPPT | Maks. 6
Efisiensi maks. | Hingga 98,4%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-mega-g2-datasheet-en.pdf', 0, 1, 0, 16 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-FORTH', 'solax-x3-forth', 'Inverter on-grid tiga fasa 75–125 kW untuk proyek komersial dan industri.', '<p>Inverter on-grid tiga fasa 75–125 kW untuk proyek komersial dan industri.</p><ul><li>Hingga 12 MPPT, 2 string per MPPT</li><li>Oversizing PV 150% dan beban lebih 110%</li><li>SPD Tipe II di sisi DC dan AC</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 75 / 80 / 100 / 110 / 120 / 125 kW
Rentang MPPT | 180–1000 V
Jumlah MPPT | Maks. 12
Efisiensi maks. | 98,6%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-forth-datasheet-en.pdf', 0, 1, 0, 17 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-FORTH PLUS', 'solax-x3-forth-plus', 'Inverter on-grid tiga fasa 120–150 kW dengan arus hingga 65 A per MPPT.', '<p>Inverter on-grid tiga fasa 120–150 kW dengan arus hingga 65 A per MPPT.</p><ul><li>6 MPPT, maks. 4 string per MPPT</li><li>Kipas dengan fungsi pembersihan mandiri</li><li>Dapat dipakai hingga ketinggian 5000 m</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 120 / 125 / 136 / 150 kW
Rentang MPPT | 180–1000 V
Jumlah MPPT | 6
Efisiensi maks. | Hingga 98,6%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-forth-plus-datasheet-en.pdf', 0, 1, 0, 18 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX FORTH G3', 'solax-forth-g3', 'Inverter on-grid tiga fasa 80–125 kW berteknologi SiC dengan efisiensi hingga 98,8%.', '<p>Inverter on-grid tiga fasa 80–125 kW berteknologi SiC dengan efisiensi hingga 98,8%.</p><ul><li>Arus input maks. 52 A per MPPT</li><li>Paralel hingga 10 unit tanpa EMS eksternal</li><li>Pemindaian kurva I-V untuk diagnosis string</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 80 / 99,9 / 100 / 110 / 125 kW
Arus input per MPPT | Maks. 52 A
Efisiensi maks. | 98,8%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-forth-g3-datasheet-en.pdf', 0, 1, 0, 19 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X3-GRAND HV', 'solax-x3-grand-hv', 'Inverter on-grid 300–350 kW untuk PLTS skala utilitas dengan efisiensi hingga 99,03%.', '<p>Inverter on-grid 300–350 kW untuk PLTS skala utilitas dengan efisiensi hingga 99,03%.</p><ul><li>6 MPPT, 5 string per MPPT</li><li>Input DC maks. 75 A per MPPT</li><li>Regulasi tegangan SVG malam hari</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | On-grid skala utilitas
Daya | 300 / 320 / 333 / 350 kW
Rentang MPPT | 500–1500 V
Jumlah MPPT | 6
Efisiensi maks. | Hingga 99,03%
Proteksi | IP66', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x3-grand-hv-datasheet-en.pdf', 0, 1, 0, 20 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-Micro 2 in 1 G2', 'solax-x1-micro-2-in-1-g2', 'Microinverter 800–1200 W untuk dua modul surya, dengan pemantauan per modul.', '<p>Microinverter 800–1200 W untuk dua modul surya, dengan pemantauan per modul.</p><ul><li>Dua kanal MPPT, arus DC maks. 18 A</li><li>WiFi bawaan</li><li>Fungsi rapid shutdown</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Microinverter
Daya | 800 / 1000 / 1200 W
Jumlah MPPT | 2
Efisiensi maks. | Hingga 97%
Proteksi | IP67', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-micro-2-in-1-g2-datasheet-en.pdf', 0, 1, 0, 21 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-Micro 4 in 1', 'solax-x1-micro-4-in-1', 'Microinverter 1300–2400 W untuk empat modul surya, mudah dipasang dan diperluas.', '<p>Microinverter 1300–2400 W untuk empat modul surya, mudah dipasang dan diperluas.</p><ul><li>Empat kanal MPPT, arus DC maks. 19,5 A</li><li>WiFi bawaan kelas industri</li><li>Mendukung AC coupling</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Microinverter
Daya | 1300 / 1500 / 1600 / 1800 / 2000 / 2200 / 2400 W
Jumlah MPPT | 4
Proteksi | IP67', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-micro-4-in-1-datasheet-en.pdf', 0, 1, 0, 22 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX X1-Micro 4 in 1 G2', 'solax-x1-micro-4-in-1-g2', 'Microinverter generasi kedua 1875–2400 W untuk empat modul surya.', '<p>Microinverter generasi kedua 1875–2400 W untuk empat modul surya.</p><ul><li>Empat kanal MPPT, arus DC maks. 18 A</li><li>Pemantauan dan kontrol per modul</li><li>Mendukung fungsi zero export</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Microinverter
Daya | 1875 / 2000 / 2250 / 2400 W
Jumlah MPPT | 4
Efisiensi maks. | Hingga 97%
Proteksi | IP67', 'assets/images/placeholders/product-inverter-string.svg', 'https://www.solaxpower.com/uploads/file/solax-x1-micro-4-in-1-g2-datasheet-en.pdf', 0, 1, 0, 23 FROM product_categories WHERE slug='solar-inverter';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX T-BAT-SYS-HV-S2.5', 'solax-t-bat-sys-hv-s2-5', 'Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 5,12–33,28 kWh.', '<p>Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 5,12–33,28 kWh.</p><ul><li>Modul dapat ditumpuk, plug and play</li><li>Pemadam aerosol di tiap modul</li><li>Pemanas baterai untuk suhu rendah</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 5,12–33,28 kWh
Arus isi / pakai | Maks. 50 A
Siklus hidup | > 6000 siklus
Proteksi | IP65', 'assets/images/placeholders/product-battery-rack.svg', 'https://www.solaxpower.com/uploads/file/solax-t-bat-sys-hv-s2.5-datasheet-en.pdf', 1, 1, 0, 24 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX T-BAT-SYS-HV-S3.6', 'solax-t-bat-sys-hv-s3-6', 'Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 7,37–47,92 kWh.', '<p>Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 7,37–47,92 kWh.</p><ul><li>Modul dapat ditumpuk, plug and play</li><li>Pemadam aerosol di tiap modul</li><li>Diagnosis dan pembaruan jarak jauh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 7,37–47,92 kWh
Arus isi / pakai | Maks. 50 A
Siklus hidup | > 6000 siklus
Proteksi | IP65', 'assets/images/placeholders/product-battery-rack.svg', 'https://www.solaxpower.com/uploads/file/solax-t-bat-sys-hv-s3.6-datasheet-en.pdf', 0, 1, 0, 25 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX T-BAT H 5.8 V3', 'solax-t-bat-h-5-8-v3', 'Baterai LFP tegangan tinggi 5,8–34,6 kWh untuk pemasangan lantai atau dinding.', '<p>Baterai LFP tegangan tinggi 5,8–34,6 kWh untuk pemasangan lantai atau dinding.</p><ul><li>Dapat diperluas hingga 6 unit per klaster</li><li>Pemadam aerosol</li><li>Pemanas baterai dua tingkat (tipe H)</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 5,8–34,6 kWh
Depth of Discharge | 95%
Siklus hidup | > 6000 siklus
Proteksi | IP66', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-t-bat-sys-hv-5.8-t58-datasheet-en.pdf', 0, 1, 0, 26 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX HS50E', 'solax-hs50e', 'Baterai LFP tegangan tinggi modular 5,1–30,7 kWh dengan pemantauan berbasis AI.', '<p>Baterai LFP tegangan tinggi modular 5,1–30,7 kWh dengan pemantauan berbasis AI.</p><ul><li>Bekerja pada suhu -30 °C hingga 53 °C dengan pemanas</li><li>Pembaruan perangkat lunak OTA</li><li>Ekspansi modular</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 5,1–30,7 kWh
Arus isi / pakai | Maks. 50 A
Siklus hidup | > 6000 siklus
Proteksi | IP66', 'assets/images/placeholders/product-battery-rack.svg', 'https://www.solaxpower.com/uploads/file/solax-hs50e-d-datasheet-en.pdf', 0, 1, 0, 27 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX TSYS-HS51', 'solax-tsys-hs51', 'Sistem baterai LFP tegangan tinggi 10,2–66,5 kWh dengan arus hingga 70 A.', '<p>Sistem baterai LFP tegangan tinggi 10,2–66,5 kWh dengan arus hingga 70 A.</p><ul><li>Ringkas dan dapat ditumpuk</li><li>Pemadam aerosol di tiap modul</li><li>Diagnosis dan pembaruan jarak jauh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 10,2–66,5 kWh
Arus isi / pakai | Maks. 70 A
Siklus hidup | > 6000 siklus
Proteksi | IP66', 'assets/images/placeholders/product-battery-rack.svg', 'https://www.solaxpower.com/uploads/file/solax-tsys-hs51-datasheet-en.pdf', 0, 1, 0, 28 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX HS160-PA', 'solax-hs160-pa', 'Sistem baterai tegangan tinggi 64–256 kWh untuk komersial dan industri.', '<p>Sistem baterai tegangan tinggi 64–256 kWh untuk komersial dan industri.</p><ul><li>4–16 pack per klaster</li><li>Pemantauan suhu dan tegangan tiap sel</li><li>Manajemen baterai berbasis AI</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan tinggi (C&I)
Kapasitas | 64–256 kWh
Laju isi / pakai | 0,5C
Siklus hidup | > 8000 siklus', 'assets/images/placeholders/product-battery-rack.svg', 'https://www.solaxpower.com/uploads/file/solax-hs160-pa-datasheet-en.pdf', 0, 1, 0, 29 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX TB-HR140', 'solax-tb-hr140', 'Modul baterai LFP 14,3 kWh untuk kabinet penyimpanan energi komersial dan industri.', '<p>Modul baterai LFP 14,3 kWh untuk kabinet penyimpanan energi komersial dan industri.</p><ul><li>Sel LFP 280 Ah</li><li>Komunikasi CAN ke PCS</li><li>Suhu kerja -20 °C hingga 53 °C</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Modul baterai LFP (C&I)
Kapasitas | 14,3 kWh
Tegangan nominal | 51,2 V
Laju isi / pakai | ≤ 0,5C
Berat | 115 kg
Proteksi | IP20', 'assets/images/placeholders/product-battery-rack.svg', 'https://www.solaxpower.com/uploads/file/solax-tb-hr140-datasheet-en-v1.3-20240701.pdf', 0, 1, 0, 30 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX T-BAT-SYS-LV D53', 'solax-t-bat-sys-lv-d53', 'Baterai LFP tegangan rendah untuk rumah, dapat diparalel hingga 16 unit.', '<p>Baterai LFP tegangan rendah untuk rumah, dapat diparalel hingga 16 unit.</p><ul><li>Pemasangan lantai atau dinding</li><li>Arus puncak 200 A selama 10 detik</li><li>Diagnosis dan pembaruan jarak jauh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Arus puncak | 200 A (10 detik)
Siklus hidup | > 5000 siklus
Paralel | Hingga 16 unit
Proteksi | IP65', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-t-bat-sys-lv-d53-datasheet-en.pdf', 0, 1, 0, 31 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX T-BAT-SYS-LV D150', 'solax-t-bat-sys-lv-d150', 'Baterai LFP tegangan rendah 15 kWh dengan arus puncak 310 A.', '<p>Baterai LFP tegangan rendah 15 kWh dengan arus puncak 310 A.</p><ul><li>Arus puncak 310 A selama 10 detik</li><li>Dapat diparalel hingga 16 unit</li><li>Pemasangan cepat dengan desain modular</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 15 kWh (314 Ah)
Tegangan nominal | 48 V
Siklus hidup | > 6000 siklus
Paralel | Hingga 16 unit
Proteksi | IP65', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-t-bat-sys-lv-d150-datasheet-en.pdf', 0, 1, 0, 32 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX LD5', 'solax-ld5', 'Baterai tegangan rendah 5,1 kWh berproteksi IP65, dapat diperluas hingga 81,9 kWh.', '<p>Baterai tegangan rendah 5,1 kWh berproteksi IP65, dapat diperluas hingga 81,9 kWh.</p><ul><li>Daya puncak 10,2 kW selama 10 detik</li><li>Desain CTP yang hemat ruang</li><li>Dapat dipasang bersama LD51</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 5,1 kWh
Arus isi / pakai | Maks. 100 A / 135 A
Paralel | Hingga 16 unit
Proteksi | IP65', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-ld5-datasheet-en.pdf', 1, 1, 0, 33 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX TSYS-LD51', 'solax-tsys-ld51', 'Baterai LFP tegangan rendah 5,1 kWh dengan layar sentuh LCD untuk pemasangan dalam ruangan.', '<p>Baterai LFP tegangan rendah 5,1 kWh dengan layar sentuh LCD untuk pemasangan dalam ruangan.</p><ul><li>Pemasangan lantai, dinding, atau ditumpuk</li><li>Layar sentuh LCD</li><li>Dapat diperluas hingga 81,9 kWh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 5,1 kWh
Arus isi / pakai | Maks. 100 A / 135 A
Siklus hidup | > 6000 siklus
Paralel | Hingga 16 unit
Proteksi | IP40', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-tsys-ld51-datasheet-en.pdf', 0, 1, 0, 34 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX TSYS-LD117', 'solax-tsys-ld117', 'Baterai LFP tegangan rendah 11,7 kWh dengan arus isi dan pakai hingga 230 A.', '<p>Baterai LFP tegangan rendah 11,7 kWh dengan arus isi dan pakai hingga 230 A.</p><ul><li>Dapat diperluas hingga 187,2 kWh</li><li>Layar sentuh LCD</li><li>Pemadam aerosol</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 11,7 kWh
Arus isi / pakai | Maks. 230 A
Siklus hidup | > 6000 siklus
Paralel | Hingga 16 unit
Proteksi | IP40', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-tsys-ld117-datasheet-en.pdf', 0, 1, 0, 35 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX LD16', 'solax-ld16', 'Baterai tegangan rendah 16 kWh beroda dengan proteksi IP65, dapat diperluas hingga 256 kWh.', '<p>Baterai tegangan rendah 16 kWh beroda dengan proteksi IP65, dapat diperluas hingga 256 kWh.</p><ul><li>Daya puncak 32,1 kW selama 3 detik</li><li>Pemadam aerosol dan detektor CO</li><li>Beroda sehingga mudah dipindahkan saat pemasangan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 16 kWh
Arus isi / pakai | Maks. 155 A / 210 A
Paralel | Hingga 16 unit
Proteksi | IP65', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-ld16-datasheet-en.pdf', 0, 1, 0, 36 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX LD32', 'solax-ld32', 'Baterai tegangan rendah 32,1 kWh beroda, dapat diperluas hingga 513,6 kWh.', '<p>Baterai tegangan rendah 32,1 kWh beroda, dapat diperluas hingga 513,6 kWh.</p><ul><li>Daya puncak 32,1 kW selama 3 detik</li><li>Pemadam aerosol dan detektor CO</li><li>Layar sentuh LCD</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 32,1 kWh
Arus isi / pakai | Maks. 210 A
Paralel | Hingga 16 unit', 'assets/images/placeholders/product-battery-home.svg', 'https://www.solaxpower.com/uploads/file/solax-ld32-datasheet-en.pdf', 0, 1, 0, 37 FROM product_categories WHERE slug='battery-energy-storage';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX Smart EV Charger', 'solax-smart-ev-charger', 'Pengisi daya kendaraan listrik AC 7,2–22 kW yang dapat memanfaatkan kelebihan energi surya.', '<p>Pengisi daya kendaraan listrik AC 7,2–22 kW yang dapat memanfaatkan kelebihan energi surya.</p><ul><li>Dapat memakai 100% energi hijau</li><li>Kontrol lewat aplikasi dan kartu RFID</li><li>Proteksi kebocoran arus 30 mA AC dan 6 mA DC</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | AC, satu / tiga fasa
Daya | 7,2 / 11 / 22 kW
Model | X1-EVC, X3-EVC
Pilihan outlet | Kabel dengan plug / soket
Pemasangan | Dalam & luar ruangan
Proteksi | IP65', 'assets/images/placeholders/product-ev-charger-ac.svg', 'https://www.solaxpower.com/uploads/file/solax-smart-ev-charger-datasheet-en.pdf', 0, 1, 0, 38 FROM product_categories WHERE slug='ev-charging';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX Smart EV Charger G2', 'solax-smart-ev-charger-g2', 'Generasi kedua pengisi daya AC SolaX, dengan perpindahan otomatis satu dan tiga fasa.', '<p>Generasi kedua pengisi daya AC SolaX, dengan perpindahan otomatis satu dan tiga fasa.</p><ul><li>Penyeimbangan beban dinamis</li><li>Autentikasi Plug & Charge, RFID, atau aplikasi</li><li>Mendukung OCPP 1.6J dan Modbus</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | AC, satu / tiga fasa
Model | X1-HAC-4 / X1-HAC-7 / X3-HAC-11 / X3-HAC-22
Daya | 1,4 hingga 22 kW (sesuai model)
Konektivitas | Wi-Fi, Ethernet, RS485, 4G (opsional)
Proteksi | IP65 (plug) / IP54 (soket)', 'assets/images/placeholders/product-ev-charger-ac.svg', 'https://www.solaxpower.com/uploads/file/solax-ev-charger-g2-datasheet-en.pdf', 1, 1, 0, 39 FROM product_categories WHERE slug='ev-charging';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX Smart EV Charger MAC Series', 'solax-smart-ev-charger-mac-series', 'Pengisi daya AC 22 kW dengan meter bersertifikat MID bawaan.', '<p>Pengisi daya AC 22 kW dengan meter bersertifikat MID bawaan.</p><ul><li>Meter MID Kelas B terintegrasi</li><li>Plug & Charge (ISO 15118), RFID, dan aplikasi</li><li>Perpindahan otomatis satu dan tiga fasa</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | AC, satu / tiga fasa
Daya | 1,4–22 kW (dapat diatur)
Arus | 6–32 A
Protokol | OCPP 1.6J, Modbus TCP/RTU
Konektivitas | Wi-Fi, Bluetooth, Ethernet, RS485', 'assets/images/placeholders/product-ev-charger-ac.svg', 'https://www.solaxpower.com/uploads/file/solax-smart-ev-charger-mac-series-datasheet-en.pdf', 0, 1, 0, 40 FROM product_categories WHERE slug='ev-charging';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'SolaX Fast DC Charger', 'solax-fast-dc-charger', 'Pengisi daya cepat DC 120–360 kW dengan konektor CCS2 ganda untuk SPKLU dan armada.', '<p>Pengisi daya cepat DC 120–360 kW dengan konektor CCS2 ganda untuk SPKLU dan armada.</p><ul><li>Layar LCD 12,1 inci</li><li>Pembagian daya cerdas antar kendaraan</li><li>Mendukung OCPP 1.6J</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>', 'Merek | SolaX Power
Tipe | DC fast charging
Daya | 120 / 180 / 240 / 300 / 360 kW
Tegangan output | 200–1000 V
Konektor | CCS2 ganda
Konektivitas | Ethernet, 4G, Wi-Fi
Proteksi | IP54', 'assets/images/placeholders/product-ev-charger-dc.svg', 'https://www.solaxpower.com/uploads/file/solax-fast-dc-charger-datasheet-en.pdf', 1, 1, 0, 41 FROM product_categories WHERE slug='ev-charging';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W', 'jinko-tiger-neo-5-0-48hl6m-db-485-510-w', 'Panel surya serba hitam 485–510 Wp dengan efisiensi hingga 25,52%, cocok untuk atap rumah yang luasnya terbatas.', '<p>Panel surya serba hitam 485–510 Wp dengan efisiensi hingga 25,52%, cocok untuk atap rumah yang luasnya terbatas.</p><ul><li>Permukaan depan tanpa busbar, tampil hitam merata di atap</li><li>Koefisien suhu -0,24%/°C, daya lebih terjaga saat panas</li><li>Ringan untuk panel kaca ganda, hanya 22 kg</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Monofacial, N-type monokristalin
Daya | 485–510 Wp
Efisiensi modul | 24,27–25,52%
Jumlah sel | 96 (48 × 2)
Dimensi | 1762 × 1134 × 30 mm
Berat | 22 kg
Kaca | 1,6 mm / 1,6 mm
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 30 A
Koefisien suhu Pmax | -0,24%/°C
Garansi | Penggantian gratis bila daya di bawah 70% (syarat Jinko berlaku)', 'assets/images/placeholders/product-panel-mono.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/6ad6f88a/JKM485-510T-48HL6M-DB-EN.pdf', 1, 1, 0, 42 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W', 'jinko-tiger-neo-3-0-66ql6-bdv-650-670-w', 'Panel surya bifacial 650–670 Wp untuk proyek komersial dan utilitas, dengan bifasialitas 85%.', '<p>Panel surya bifacial 650–670 Wp untuk proyek komersial dan utilitas, dengan bifasialitas 85%.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Koefisien suhu -0,26%/°C</li><li>Kinerja baik pada cahaya rendah</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 650–670 Wp
Efisiensi modul | 24,06–24,80%
Jumlah sel | 264 (66 × 4)
Dimensi | 2382 × 1134 × 30 mm
Berat | 32,5 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,26%/°C
Bifasialitas | 85 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM650-670N-66QL6-BDV-F4-EN.pdf', 1, 1, 0, 43 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W', 'jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w', 'Panel surya bifacial 645–670 Wp untuk lokasi berdebu, dengan rangka khusus dan kaca yang lebih mudah bersih.', '<p>Panel surya bifacial 645–670 Wp untuk lokasi berdebu, dengan rangka khusus dan kaca yang lebih mudah bersih.</p><ul><li>Rangka dan kaca dirancang mengurangi penumpukan debu</li><li>Bifasialitas 85%</li><li>Koefisien suhu -0,26%/°C</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 645–670 Wp
Efisiensi modul | 23,88–24,80%
Jumlah sel | 264 (66 × 4)
Dimensi | 2382 × 1134 × 30 mm
Berat | 32,5 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,26%/°C
Bifasialitas | 85 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM645-670N-66QL6-BDV-L-AntiDust-F1-EN.pdf', 0, 1, 0, 44 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 3.0 Anti-Glare 66QL6-BDV 645–665 W', 'jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w', 'Panel surya bifacial 645–665 Wp dengan kaca antisilau untuk lokasi yang peka terhadap pantulan cahaya, seperti area bandara.', '<p>Panel surya bifacial 645–665 Wp dengan kaca antisilau untuk lokasi yang peka terhadap pantulan cahaya, seperti area bandara.</p><ul><li>Kaca depan antisilau</li><li>Bifasialitas 85%</li><li>Koefisien suhu -0,26%/°C</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 645–665 Wp
Efisiensi modul | 23,88–24,62%
Jumlah sel | 264 (66 × 4)
Dimensi | 2382 × 1134 × 30 mm
Berat | 32,5 kg
Kaca | 2,0 mm antisilau / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,26%/°C
Bifasialitas | 85 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM645-665N-66QL6-BDV-AntiGlare-F1-EN.pdf', 0, 1, 0, 45 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 3.0 Safety King 66QL6-BDX 645–670 W', 'jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w', 'Panel surya bifacial 645–670 Wp dengan ketahanan api Kelas A dan kaca lebih tebal, untuk atap komersial dan industri.', '<p>Panel surya bifacial 645–670 Wp dengan ketahanan api Kelas A dan kaca lebih tebal, untuk atap komersial dan industri.</p><ul><li>Ketahanan api Kelas A</li><li>Beban statis hingga 7000 Pa di sisi depan</li><li>Lolos uji hujan es hingga diameter 55 mm (sudut uji tertentu)</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 645–670 Wp
Efisiensi modul | 23,88–24,80%
Jumlah sel | 264 (66 × 4)
Dimensi | 2382 × 1134 × 30 mm
Berat | 40,5 kg
Kaca | 2,5 mm / 2,5 mm
Beban statis maks. | 7000 Pa depan / 5000 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,26%/°C
Bifasialitas | 85 ± 5%
Kelas ketahanan api | Kelas A (IEC)
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/6b29e482/JKM645-670N-66QL6-BDX-SafetyKing-F4-EN.pdf', 0, 1, 0, 46 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 3.0 AIDC 66QL6-BDX 650–680 W', 'jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w', 'Panel surya bifacial 650–680 Wp yang dirancang untuk pusat data, dengan ketahanan api Kelas A.', '<p>Panel surya bifacial 650–680 Wp yang dirancang untuk pusat data, dengan ketahanan api Kelas A.</p><ul><li>Efisiensi hingga 25,17%</li><li>Ketahanan api Kelas A</li><li>Dirancang untuk standar hujan es IEC 45 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 650–680 Wp
Efisiensi modul | 24,06–25,17%
Jumlah sel | 264 (66 × 4)
Dimensi | 2382 × 1134 × 30 mm
Berat | 40,5 kg
Kaca | 2,5 mm / 2,5 mm
Beban statis maks. | 7000 Pa depan / 5000 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,26%/°C
Bifasialitas | 85 ± 5%
Kelas ketahanan api | Kelas A (IEC)
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM650-680N-66QL6-BDX-AIDC-EN.pdf', 0, 1, 0, 47 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 3.0 54QL6-DV 525–545 W', 'jinko-tiger-neo-3-0-54ql6-dv-525-545-w', 'Panel surya kaca ganda 525–545 Wp berangka hitam untuk atap rumah dan bangunan usaha.', '<p>Panel surya kaca ganda 525–545 Wp berangka hitam untuk atap rumah dan bangunan usaha.</p><ul><li>Efisiensi hingga 24,27%</li><li>Koefisien suhu -0,26%/°C</li><li>Garansi produk 15 tahun</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Monofacial, N-type monokristalin
Daya | 525–545 Wp
Efisiensi modul | 23,38–24,27%
Jumlah sel | 216 (54 × 4)
Dimensi | 1980 × 1134 × 30 mm
Berat | 27,5 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 30 A
Koefisien suhu Pmax | -0,26%/°C
Garansi | Produk 15 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-mono.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM525-545N-54QL6-DV-F1-EN.pdf', 0, 1, 0, 48 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 66HL5-BDV 710–735 W', 'jinko-tiger-neo-66hl5-bdv-710-735-w', 'Panel surya bifacial 710–735 Wp berukuran besar untuk pembangkit skala utilitas.', '<p>Panel surya bifacial 710–735 Wp berukuran besar untuk pembangkit skala utilitas.</p><ul><li>Daya per panel paling besar di jajaran Tiger Neo</li><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Teknologi sel N-type TOPCon</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 710–735 Wp
Efisiensi modul | 22,86–23,66%
Jumlah sel | 132 (66 × 2)
Dimensi | 2384 × 1303 × 33 mm
Berat | 37,5 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,29%/°C
Bifasialitas | 80 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM710-735N-66HL5-BDV-Z6-EN.pdf', 0, 1, 0, 49 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 78HL4-BDV 625–650 W', 'jinko-tiger-neo-78hl4-bdv-625-650-w', 'Panel surya bifacial 625–650 Wp dengan 156 sel untuk pembangkit di lahan terbuka.', '<p>Panel surya bifacial 625–650 Wp dengan 156 sel untuk pembangkit di lahan terbuka.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Teknologi sel N-type TOPCon</li><li>Kaca ganda 2,0 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 625–650 Wp
Efisiensi modul | 22,36–23,25%
Jumlah sel | 156 (78 × 2)
Dimensi | 2465 × 1134 × 30 mm
Berat | 34 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 30 A
Koefisien suhu Pmax | -0,29%/°C
Bifasialitas | 80 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM625-650N-78HL4-BDV-F10-EN.pdf', 0, 1, 0, 50 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 66HL4M-BDV 625–650 W', 'jinko-tiger-neo-66hl4m-bdv-625-650-w', 'Panel surya bifacial 625–650 Wp untuk atap industri dan pembangkit di lahan terbuka.', '<p>Panel surya bifacial 625–650 Wp untuk atap industri dan pembangkit di lahan terbuka.</p><ul><li>Efisiensi hingga 24,1%</li><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Kaca ganda 2,0 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 625–650 Wp
Efisiensi modul | 23,1–24,1%
Jumlah sel | 132 (66 × 2)
Dimensi | 2382 × 1134 × 30 mm
Berat | 32,4 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,29%/°C
Bifasialitas | 80 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM625-650N-66HL4M-BDV-Z4C3-EN.pdf', 0, 1, 0, 51 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 66HL4M-BDV 605–630 W', 'jinko-tiger-neo-66hl4m-bdv-605-630-w', 'Panel surya bifacial 605–630 Wp untuk proyek komersial, industri, dan utilitas.', '<p>Panel surya bifacial 605–630 Wp untuk proyek komersial, industri, dan utilitas.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Teknologi sel N-type TOPCon</li><li>Kaca ganda 2,0 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 605–630 Wp
Efisiensi modul | 22,40–23,32%
Jumlah sel | 132 (66 × 2)
Dimensi | 2382 × 1134 × 30 mm
Berat | 32,4 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,29%/°C
Bifasialitas | 80 ± 5%
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM605-630N-66HL4M-BDV-F6-EN.pdf', 0, 1, 0, 52 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 66HL4M-V 610–635 W', 'jinko-tiger-neo-66hl4m-v-610-635-w', 'Panel surya monofacial 610–635 Wp untuk atap komersial dan industri.', '<p>Panel surya monofacial 610–635 Wp untuk atap komersial dan industri.</p><ul><li>Efisiensi hingga 23,51%</li><li>Lebih ringan dari versi kaca ganda, 28,2 kg</li><li>Teknologi sel N-type TOPCon</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Monofacial, N-type monokristalin
Daya | 610–635 Wp
Efisiensi modul | 22,58–23,51%
Jumlah sel | 132 (66 × 2)
Dimensi | 2382 × 1134 × 35 mm
Berat | 28,2 kg
Kaca | 3,2 mm (depan)
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1000 / 1500 V DC
Sekring seri maks. | 30 A
Koefisien suhu Pmax | -0,29%/°C
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-mono.svg', 'https://www.jinkosolar.com/uploads/JKM610-635N-66HL4M-(V)-F2-EN.pdf', 0, 1, 0, 53 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 72HL4-V 580–605 W', 'jinko-tiger-neo-72hl4-v-580-605-w', 'Panel surya monofacial 580–605 Wp dengan 144 sel untuk atap komersial dan industri.', '<p>Panel surya monofacial 580–605 Wp dengan 144 sel untuk atap komersial dan industri.</p><ul><li>Efisiensi hingga 23,42%</li><li>Berat 27 kg, memudahkan pemasangan di atap</li><li>Teknologi sel N-type TOPCon</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Monofacial, N-type monokristalin
Daya | 580–605 Wp
Efisiensi modul | 22,45–23,42%
Jumlah sel | 144 (72 × 2)
Dimensi | 2278 × 1134 × 30 mm
Berat | 27 kg
Kaca | 3,2 mm (depan)
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1000 / 1500 V DC
Sekring seri maks. | 25 A
Koefisien suhu Pmax | -0,29%/°C
Garansi | Produk 12 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-mono.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM580-605N-72HL4-(V)-F8-EN.pdf', 0, 1, 0, 54 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 54HL4M-BDV 495–520 W', 'jinko-tiger-neo-54hl4m-bdv-495-520-w', 'Panel surya bifacial 495–520 Wp berukuran ringkas untuk atap rumah dan bangunan usaha.', '<p>Panel surya bifacial 495–520 Wp berukuran ringkas untuk atap rumah dan bangunan usaha.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Kaca ganda 2,0 mm</li><li>Garansi produk 15 tahun</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 495–520 Wp
Efisiensi modul | 22,26–23,38%
Jumlah sel | 108 (54 × 2)
Dimensi | 1961 × 1134 × 30 mm
Berat | 27 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 5400 Pa depan / 2400 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,29%/°C
Bifasialitas | 80 ± 5%
Garansi | Produk 15 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM495-520N-54HL4M-BDV-F2-EN.pdf', 0, 1, 0, 55 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 48HL4M-BDV 445–470 W', 'jinko-tiger-neo-48hl4m-bdv-445-470-w', 'Panel surya bifacial 445–470 Wp berukuran ringkas untuk atap rumah, kanopi, dan carport.', '<p>Panel surya bifacial 445–470 Wp berukuran ringkas untuk atap rumah, kanopi, dan carport.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Beban statis hingga 6000 Pa di sisi depan</li><li>Garansi produk 15 tahun</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Bifacial, N-type monokristalin
Daya | 445–470 Wp
Efisiensi modul | 22,27–23,52%
Jumlah sel | 96 (48 × 2)
Dimensi | 1762 × 1134 × 30 mm
Berat | 24 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 6000 Pa depan / 4000 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 35 A
Koefisien suhu Pmax | -0,29%/°C
Bifasialitas | 80 ± 5%
Garansi | Produk 15 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-bifacial.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/JKM445-470N-48HL4M-BDV-Z2-EN.pdf', 0, 1, 0, 56 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 48HL4M-DV 450–475 W', 'jinko-tiger-neo-48hl4m-dv-450-475-w', 'Panel surya kaca ganda 450–475 Wp berukuran ringkas untuk atap rumah.', '<p>Panel surya kaca ganda 450–475 Wp berukuran ringkas untuk atap rumah.</p><ul><li>Efisiensi hingga 23,77%</li><li>Tahan kabut garam dan amonia</li><li>Beban statis hingga 6000 Pa di sisi depan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Monofacial, N-type monokristalin
Daya | 450–475 Wp
Efisiensi modul | 22,52–23,77%
Jumlah sel | 96 (48 × 2)
Dimensi | 1762 × 1134 × 30 mm
Berat | 24 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 6000 Pa depan / 4000 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 30 A
Koefisien suhu Pmax | -0,29%/°C
Garansi | Produk 15 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-mono.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/69a16bfd/JKM450-475N-48HL4M-DV-Z4-EN.pdf', 0, 1, 0, 57 FROM product_categories WHERE slug='solar-panel';
INSERT IGNORE INTO products (category_id, name, slug, short_description, description, specifications, image, datasheet, is_featured, is_active, is_dummy, sort_order)
SELECT id, 'Jinko Tiger Neo 48HL4M-DB 450–475 W', 'jinko-tiger-neo-48hl4m-db-450-475-w', 'Panel surya serba hitam 450–475 Wp dengan garansi produk 25 tahun untuk atap rumah.', '<p>Panel surya serba hitam 450–475 Wp dengan garansi produk 25 tahun untuk atap rumah.</p><ul><li>Tampilan serba hitam</li><li>Garansi produk 25 tahun</li><li>Tahan kabut garam dan amonia</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>', 'Merek | Jinko Solar
Tipe | Monofacial, N-type monokristalin
Daya | 450–475 Wp
Efisiensi modul | 22,52–23,77%
Jumlah sel | 96 (48 × 2)
Dimensi | 1762 × 1134 × 30 mm
Berat | 24 kg
Kaca | 2,0 mm / 2,0 mm
Beban statis maks. | 6000 Pa depan / 4000 Pa belakang
Tegangan sistem maks. | 1500 V DC
Sekring seri maks. | 30 A
Koefisien suhu Pmax | -0,29%/°C
Garansi | Produk 25 tahun, daya linear 30 tahun', 'assets/images/placeholders/product-panel-mono.svg', 'https://jinkosolarcdn.shwebspace.com/uploads/69a16c17/JKM450-475N-48HL4M-DB-Z3-EN.pdf', 0, 1, 0, 58 FROM product_categories WHERE slug='solar-panel';

-- Foto produk: hanya mengganti ilustrasi bawaan, foto yang diunggah lewat admin tidak disentuh.
DELETE FROM product_images WHERE image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-1.webp' WHERE slug='jinko-tiger-neo-3-0-54ql6-dv-525-545-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-1.webp' WHERE slug='jinko-tiger-neo-3-0-66ql6-bdv-650-670-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-1.webp' WHERE slug='jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-1.webp' WHERE slug='jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-1.webp' WHERE slug='jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-1.webp' WHERE slug='jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-1.webp' WHERE slug='jinko-tiger-neo-48hl4m-bdv-445-470-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-1.webp' WHERE slug='jinko-tiger-neo-48hl4m-db-450-475-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-1.webp' WHERE slug='jinko-tiger-neo-48hl4m-dv-450-475-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-1.webp' WHERE slug='jinko-tiger-neo-5-0-48hl6m-db-485-510-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-1.webp' WHERE slug='jinko-tiger-neo-54hl4m-bdv-495-520-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-1.webp' WHERE slug='jinko-tiger-neo-66hl4m-bdv-605-630-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-1.webp' WHERE slug='jinko-tiger-neo-66hl4m-bdv-625-650-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-1.webp' WHERE slug='jinko-tiger-neo-66hl4m-v-610-635-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-1.webp' WHERE slug='jinko-tiger-neo-66hl5-bdv-710-735-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-1.webp' WHERE slug='jinko-tiger-neo-72hl4-v-580-605-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-1.webp' WHERE slug='jinko-tiger-neo-78hl4-bdv-625-650-w' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-fast-dc-charger-1.webp' WHERE slug='solax-fast-dc-charger' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-forth-g3-1.webp' WHERE slug='solax-forth-g3' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-hs160-pa-1.webp' WHERE slug='solax-hs160-pa' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-hs50e-1.webp' WHERE slug='solax-hs50e' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-ld16-1.webp' WHERE slug='solax-ld16' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-ld32-1.webp' WHERE slug='solax-ld32' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-ld5-1.webp' WHERE slug='solax-ld5' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-og-series-1.webp' WHERE slug='solax-og-series' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-smart-ev-charger-1.webp' WHERE slug='solax-smart-ev-charger' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-smart-ev-charger-g2-1.webp' WHERE slug='solax-smart-ev-charger-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-smart-ev-charger-mac-series-1.webp' WHERE slug='solax-smart-ev-charger-mac-series' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-t-bat-h-5-8-v3-1.webp' WHERE slug='solax-t-bat-h-5-8-v3' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-t-bat-sys-hv-s2-5-1.webp' WHERE slug='solax-t-bat-sys-hv-s2-5' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-t-bat-sys-hv-s3-6-1.webp' WHERE slug='solax-t-bat-sys-hv-s3-6' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-t-bat-sys-lv-d150-1.webp' WHERE slug='solax-t-bat-sys-lv-d150' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-t-bat-sys-lv-d53-1.webp' WHERE slug='solax-t-bat-sys-lv-d53' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-tb-hr140-1.webp' WHERE slug='solax-tb-hr140' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-tsys-hs51-1.webp' WHERE slug='solax-tsys-hs51' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-tsys-ld117-1.webp' WHERE slug='solax-tsys-ld117' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-tsys-ld51-1.webp' WHERE slug='solax-tsys-ld51' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-boost-g4-1.webp' WHERE slug='solax-x1-boost-g4' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-hyb-lv-1.webp' WHERE slug='solax-x1-hyb-lv' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-hybrid-g4-1.webp' WHERE slug='solax-x1-hybrid-g4' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-lite-lv-1.webp' WHERE slug='solax-x1-lite-lv' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-micro-2-in-1-g2-1.webp' WHERE slug='solax-x1-micro-2-in-1-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-micro-4-in-1-1.webp' WHERE slug='solax-x1-micro-4-in-1' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-micro-4-in-1-g2-1.webp' WHERE slug='solax-x1-micro-4-in-1-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-mini-g4-1.webp' WHERE slug='solax-x1-mini-g4' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-smart-g2-1.webp' WHERE slug='solax-x1-smart-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x1-vast-1.webp' WHERE slug='solax-x1-vast' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-aelio-1.webp' WHERE slug='solax-x3-aelio' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-forth-1.webp' WHERE slug='solax-x3-forth' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-forth-plus-1.webp' WHERE slug='solax-x3-forth-plus' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-grand-hv-1.webp' WHERE slug='solax-x3-grand-hv' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-hyb-g4-pro-1.webp' WHERE slug='solax-x3-hyb-g4-pro' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-hybrid-g4-1.webp' WHERE slug='solax-x3-hybrid-g4' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-mega-g2-1.webp' WHERE slug='solax-x3-mega-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-mic-g2-1.webp' WHERE slug='solax-x3-mic-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-neo-lv-1.webp' WHERE slug='solax-x3-neo-lv' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-pro-g2-1.webp' WHERE slug='solax-x3-pro-g2' AND image LIKE 'assets/images/placeholders/product-%';
UPDATE products SET image='assets/images/products/solax-x3-ultra-1.webp' WHERE slug='solax-x3-ultra' AND image LIKE 'assets/images/placeholders/product-%';
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-54ql6-dv-525-545-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-54ql6-dv-525-545-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-66ql6-bdv-650-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-66ql6-bdv-650-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-66ql6-bdv-650-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-4.webp', p.name, 4 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-48hl4m-bdv-445-470-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-48hl4m-bdv-445-470-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-48hl4m-db-450-475-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-48hl4m-db-450-475-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-48hl4m-dv-450-475-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-48hl4m-dv-450-475-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-5-0-48hl6m-db-485-510-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-5-0-48hl6m-db-485-510-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-5-0-48hl6m-db-485-510-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-4.webp', p.name, 4 FROM products p WHERE p.slug='jinko-tiger-neo-5-0-48hl6m-db-485-510-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-5.webp', p.name, 5 FROM products p WHERE p.slug='jinko-tiger-neo-5-0-48hl6m-db-485-510-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-5.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-54hl4m-bdv-495-520-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-54hl4m-bdv-495-520-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-bdv-605-630-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-bdv-605-630-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-bdv-625-650-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-bdv-625-650-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-v-610-635-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-v-610-635-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-66hl4m-v-610-635-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-66hl5-bdv-710-735-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-66hl5-bdv-710-735-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-72hl4-v-580-605-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-72hl4-v-580-605-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-72hl4-v-580-605-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-1.webp', p.name, 1 FROM products p WHERE p.slug='jinko-tiger-neo-78hl4-bdv-625-650-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-2.webp', p.name, 2 FROM products p WHERE p.slug='jinko-tiger-neo-78hl4-bdv-625-650-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-3.webp', p.name, 3 FROM products p WHERE p.slug='jinko-tiger-neo-78hl4-bdv-625-650-w' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-fast-dc-charger-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-fast-dc-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-fast-dc-charger-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-fast-dc-charger-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-fast-dc-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-fast-dc-charger-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-fast-dc-charger-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-fast-dc-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-fast-dc-charger-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-forth-g3-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-forth-g3' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-forth-g3-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-forth-g3-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-forth-g3' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-forth-g3-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-hs160-pa-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-hs160-pa' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-hs160-pa-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-hs160-pa-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-hs160-pa' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-hs160-pa-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-hs160-pa-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-hs160-pa' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-hs160-pa-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-hs50e-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-hs50e' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-hs50e-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-hs50e-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-hs50e' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-hs50e-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld16-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-ld16' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld16-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld16-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-ld16' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld16-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld16-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-ld16' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld16-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld32-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-ld32' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld32-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld32-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-ld32' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld32-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld32-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-ld32' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld32-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld5-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-ld5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld5-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld5-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-ld5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld5-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld5-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-ld5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld5-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-ld5-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-ld5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-ld5-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-og-series-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-og-series' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-og-series-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-og-series-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-og-series' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-og-series-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-og-series-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-og-series' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-og-series-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-smart-ev-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-smart-ev-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-smart-ev-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-smart-ev-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-5.webp', p.name, 5 FROM products p WHERE p.slug='solax-smart-ev-charger' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-5.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-smart-ev-charger-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-smart-ev-charger-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-g2-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-smart-ev-charger-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-g2-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-g2-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-smart-ev-charger-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-g2-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-g2-5.webp', p.name, 5 FROM products p WHERE p.slug='solax-smart-ev-charger-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-g2-5.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-g2-6.webp', p.name, 6 FROM products p WHERE p.slug='solax-smart-ev-charger-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-g2-6.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-mac-series-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-smart-ev-charger-mac-series' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-mac-series-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-mac-series-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-smart-ev-charger-mac-series' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-mac-series-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-smart-ev-charger-mac-series-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-smart-ev-charger-mac-series' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-smart-ev-charger-mac-series-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-h-5-8-v3-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-t-bat-h-5-8-v3' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-h-5-8-v3-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-h-5-8-v3-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-t-bat-h-5-8-v3' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-h-5-8-v3-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-hv-s2-5-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-t-bat-sys-hv-s2-5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-hv-s2-5-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-hv-s2-5-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-t-bat-sys-hv-s2-5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-hv-s2-5-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-hv-s2-5-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-t-bat-sys-hv-s2-5' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-hv-s2-5-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-hv-s3-6-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-t-bat-sys-hv-s3-6' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-hv-s3-6-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-hv-s3-6-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-t-bat-sys-hv-s3-6' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-hv-s3-6-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-lv-d150-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-t-bat-sys-lv-d150' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-lv-d150-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-lv-d150-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-t-bat-sys-lv-d150' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-lv-d150-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-lv-d53-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-t-bat-sys-lv-d53' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-lv-d53-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-lv-d53-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-t-bat-sys-lv-d53' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-lv-d53-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-t-bat-sys-lv-d53-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-t-bat-sys-lv-d53' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-t-bat-sys-lv-d53-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tb-hr140-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-tb-hr140' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tb-hr140-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tb-hr140-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-tb-hr140' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tb-hr140-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tb-hr140-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-tb-hr140' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tb-hr140-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tb-hr140-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-tb-hr140' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tb-hr140-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-hs51-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-tsys-hs51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-hs51-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-hs51-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-tsys-hs51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-hs51-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-hs51-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-tsys-hs51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-hs51-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-hs51-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-tsys-hs51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-hs51-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-ld117-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-tsys-ld117' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-ld117-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-ld117-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-tsys-ld117' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-ld117-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-ld51-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-tsys-ld51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-ld51-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-ld51-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-tsys-ld51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-ld51-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-tsys-ld51-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-tsys-ld51' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-tsys-ld51-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-boost-g4-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-boost-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-boost-g4-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-boost-g4-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-boost-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-boost-g4-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-boost-g4-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-boost-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-boost-g4-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-hyb-lv-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-hyb-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-hyb-lv-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-hyb-lv-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-hyb-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-hyb-lv-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-hyb-lv-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-hyb-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-hyb-lv-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-hybrid-g4-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-hybrid-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-hybrid-g4-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-hybrid-g4-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-hybrid-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-hybrid-g4-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-hybrid-g4-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-hybrid-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-hybrid-g4-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-lite-lv-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-lite-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-lite-lv-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-lite-lv-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-lite-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-lite-lv-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-lite-lv-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-lite-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-lite-lv-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-2-in-1-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-micro-2-in-1-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-2-in-1-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-2-in-1-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-micro-2-in-1-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-2-in-1-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-4-in-1-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-micro-4-in-1' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-4-in-1-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-4-in-1-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-micro-4-in-1' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-4-in-1-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-4-in-1-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-micro-4-in-1' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-4-in-1-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-4-in-1-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-micro-4-in-1-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-4-in-1-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-micro-4-in-1-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-micro-4-in-1-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-micro-4-in-1-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-mini-g4-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-mini-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-mini-g4-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-mini-g4-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-mini-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-mini-g4-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-mini-g4-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-mini-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-mini-g4-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-smart-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-smart-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-smart-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-smart-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-smart-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-smart-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-smart-g2-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-smart-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-smart-g2-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-vast-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x1-vast' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-vast-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-vast-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x1-vast' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-vast-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-vast-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x1-vast' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-vast-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-vast-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-x1-vast' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-vast-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x1-vast-5.webp', p.name, 5 FROM products p WHERE p.slug='solax-x1-vast' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x1-vast-5.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-aelio-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-aelio' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-aelio-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-aelio-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-aelio' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-aelio-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-aelio-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-aelio' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-aelio-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-forth-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-forth' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-forth-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-forth-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-forth' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-forth-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-forth-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-forth' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-forth-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-forth-plus-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-forth-plus' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-forth-plus-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-forth-plus-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-forth-plus' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-forth-plus-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-forth-plus-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-forth-plus' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-forth-plus-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-grand-hv-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-grand-hv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-grand-hv-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-grand-hv-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-grand-hv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-grand-hv-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-grand-hv-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-grand-hv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-grand-hv-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hyb-g4-pro-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-hyb-g4-pro' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hyb-g4-pro-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hyb-g4-pro-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-hyb-g4-pro' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hyb-g4-pro-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hyb-g4-pro-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-hyb-g4-pro' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hyb-g4-pro-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hyb-g4-pro-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-x3-hyb-g4-pro' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hyb-g4-pro-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hybrid-g4-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-hybrid-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hybrid-g4-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hybrid-g4-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-hybrid-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hybrid-g4-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-hybrid-g4-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-hybrid-g4' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-hybrid-g4-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-mega-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-mega-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-mega-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-mega-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-mega-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-mega-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-mega-g2-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-mega-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-mega-g2-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-mic-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-mic-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-mic-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-mic-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-mic-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-mic-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-mic-g2-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-mic-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-mic-g2-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-neo-lv-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-neo-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-neo-lv-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-neo-lv-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-neo-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-neo-lv-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-neo-lv-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-neo-lv' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-neo-lv-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-pro-g2-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-pro-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-pro-g2-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-pro-g2-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-pro-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-pro-g2-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-pro-g2-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-pro-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-pro-g2-3.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-pro-g2-4.webp', p.name, 4 FROM products p WHERE p.slug='solax-x3-pro-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-pro-g2-4.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-pro-g2-5.webp', p.name, 5 FROM products p WHERE p.slug='solax-x3-pro-g2' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-pro-g2-5.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-ultra-1.webp', p.name, 1 FROM products p WHERE p.slug='solax-x3-ultra' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-ultra-1.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-ultra-2.webp', p.name, 2 FROM products p WHERE p.slug='solax-x3-ultra' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-ultra-2.webp');
INSERT INTO product_images (product_id, image, caption, sort_order) SELECT p.id, 'assets/images/products/solax-x3-ultra-3.webp', p.name, 3 FROM products p WHERE p.slug='solax-x3-ultra' AND NOT EXISTS (SELECT 1 FROM product_images x WHERE x.product_id=p.id AND x.image='assets/images/products/solax-x3-ultra-3.webp');
