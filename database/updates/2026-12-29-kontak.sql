-- Titik peta Elvara di halaman Hubungi Kami (29 Desember 2026).
-- Aman dijalankan berulang; peta atau nama lokasi yang sudah diubah sendiri lewat admin tidak tertimpa.
SET NAMES utf8mb4;

UPDATE website_settings SET setting_value = 'https://www.google.com/maps?q=-7.278959,112.645624&z=17&hl=id&output=embed' WHERE setting_key = 'maps_embed' AND setting_value = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1979!2d112.64561!3d-7.2789576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fd760fb90039%3A0x8e6462e67e034fa5!2sPT%20Hexa%20Multi%20Energi!5e0!3m2!1sid!2sid';
INSERT IGNORE INTO website_settings (setting_key, setting_value, setting_group) VALUES ('maps_label', 'Elvara Renewable Energy Solution', 'contact');
