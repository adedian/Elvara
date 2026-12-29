-- Teks pembuka beranda (29 Desember 2026).
-- Impor setelah 2026-12-28-distributor.sql. Aman dijalankan berulang;
-- teks yang sudah diubah sendiri lewat admin tidak tertimpa.
SET NAMES utf8mb4;

UPDATE website_settings SET setting_value = 'Solusi untuk kebutuhan komponen PLTS Anda' WHERE setting_key = 'hero_headline' AND setting_value = 'Komponen PLTS untuk proyek Anda';
UPDATE website_settings SET setting_value = 'Elvara menyediakan seluruh komponen PLTS: solar panel, inverter, baterai, mounting system, sistem monitoring, komponen listrik, EV charger, dan pompa surya. Cek spesifikasinya, unduh datasheet, lalu hubungi kami segera.' WHERE setting_key = 'hero_subheadline' AND setting_value = 'Solar panel, inverter, baterai, dan EV charger dari Jinko Solar dan SolaX Power. Cek spesifikasinya, unduh datasheet, lalu minta harga.';
UPDATE website_settings SET setting_value = '' WHERE setting_key = 'hero_eyebrow' AND setting_value = 'Distributor komponen PLTS';
