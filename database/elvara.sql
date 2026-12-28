-- ============================================================
-- ELVARA — Renewable Energy Solution
-- Database schema (MySQL 5.7+ / MariaDB 10.3+, InnoDB, utf8mb4)
-- Import into an EMPTY database (e.g. `elvara`). Re-importing drops existing tables.
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS contact_messages, portfolio_images, portfolios, portfolio_categories,
    blog_posts, blog_categories, product_images, products, product_categories,
    services, service_categories, company_profile, website_settings, login_attempts, users;

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','editor') NOT NULL DEFAULT 'admin',
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_attempts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ip VARCHAR(45) NOT NULL,
    identifier VARCHAR(190) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_login_ip_time (ip, created_at),
    KEY idx_login_ident_time (identifier, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE website_settings (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    setting_key VARCHAR(80) NOT NULL,
    setting_value MEDIUMTEXT NULL,
    setting_group VARCHAR(40) NOT NULL DEFAULT 'general',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_settings_key (setting_key),
    KEY idx_settings_group (setting_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE company_profile (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    section_key VARCHAR(60) NOT NULL,
    title VARCHAR(255) NULL,
    subtitle VARCHAR(400) NULL,
    content MEDIUMTEXT NULL,
    image VARCHAR(255) NULL,
    image_secondary VARCHAR(255) NULL,
    items MEDIUMTEXT NULL COMMENT 'One item per line: "Title | Description | icon"',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_company_section (section_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE service_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_service_cat_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NULL,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL,
    icon VARCHAR(40) NOT NULL DEFAULT 'sun',
    short_description VARCHAR(400) NULL,
    description MEDIUMTEXT NULL,
    image VARCHAR(255) NULL,
    benefits TEXT NULL COMMENT 'One benefit per line',
    process TEXT NULL COMMENT 'One step per line: "Title | Description"',
    seo_title VARCHAR(180) NULL,
    seo_description VARCHAR(320) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    is_dummy TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_services_slug (slug),
    KEY idx_services_active_sort (is_active, sort_order),
    KEY idx_services_title (title),
    CONSTRAINT fk_services_category FOREIGN KEY (category_id) REFERENCES service_categories (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    description VARCHAR(400) NULL,
    icon VARCHAR(40) NOT NULL DEFAULT 'box',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_product_cat_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    short_description VARCHAR(400) NULL,
    description MEDIUMTEXT NULL,
    specifications TEXT NULL COMMENT 'One spec per line: "Label | Value"',
    image VARCHAR(255) NULL,
    datasheet VARCHAR(255) NULL COMMENT 'PDF: uploads/... path or https:// URL',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    is_dummy TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    seo_title VARCHAR(180) NULL,
    seo_description VARCHAR(320) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_slug (slug),
    KEY idx_products_cat_active (category_id, is_active),
    KEY idx_products_active_sort (is_active, sort_order),
    KEY idx_products_name (name),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES product_categories (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_images (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id INT UNSIGNED NOT NULL,
    image VARCHAR(255) NOT NULL,
    caption VARCHAR(200) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_product_images_product (product_id, sort_order),
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE portfolio_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_portfolio_cat_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE portfolios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    location VARCHAR(200) NULL,
    client VARCHAR(200) NULL,
    capacity VARCHAR(60) NULL,
    year VARCHAR(10) NULL,
    short_description VARCHAR(400) NULL,
    description MEDIUMTEXT NULL,
    cover_image VARCHAR(255) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    is_dummy TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    seo_title VARCHAR(180) NULL,
    seo_description VARCHAR(320) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_portfolios_slug (slug),
    KEY idx_portfolios_cat_pub (category_id, is_published),
    KEY idx_portfolios_pub_sort (is_published, sort_order),
    KEY idx_portfolios_title (title),
    CONSTRAINT fk_portfolios_category FOREIGN KEY (category_id) REFERENCES portfolio_categories (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE portfolio_images (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    portfolio_id INT UNSIGNED NOT NULL,
    image VARCHAR(255) NOT NULL,
    caption VARCHAR(200) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_portfolio_images_portfolio (portfolio_id, sort_order),
    CONSTRAINT fk_portfolio_images_portfolio FOREIGN KEY (portfolio_id) REFERENCES portfolios (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_blog_cat_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NULL,
    title VARCHAR(220) NOT NULL,
    slug VARCHAR(240) NOT NULL,
    excerpt VARCHAR(500) NULL,
    content MEDIUMTEXT NULL,
    thumbnail VARCHAR(255) NULL,
    author VARCHAR(120) NULL,
    status ENUM('draft','published') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    seo_title VARCHAR(180) NULL,
    seo_description VARCHAR(320) NULL,
    views INT UNSIGNED NOT NULL DEFAULT 0,
    is_dummy TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_blog_slug (slug),
    KEY idx_blog_status_date (status, published_at),
    KEY idx_blog_cat_status (category_id, status),
    KEY idx_blog_title (title),
    CONSTRAINT fk_blog_category FOREIGN KEY (category_id) REFERENCES blog_categories (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(40) NULL,
    company VARCHAR(160) NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    product_id INT UNSIGNED NULL,
    source VARCHAR(40) NOT NULL DEFAULT 'contact',
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_messages_read_date (is_read, created_at),
    KEY idx_messages_ip_date (ip, created_at),
    KEY idx_messages_email (email),
    CONSTRAINT fk_messages_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SEED DATA — all sample content is DUMMY / PLACEHOLDER (is_dummy = 1).
-- Replace it from the admin panel.
-- ============================================================
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO `users` (`name`,`username`,`email`,`password_hash`,`role`,`must_change_password`,`is_active`) VALUES
('Administrator','admin','admin@elvara.local','$2y$10$DFPHyE3ImVtqlRhkOEsfMu0uEak1KwTeCHNedFLph2RYhkQs/iVRu','admin',1,1);

INSERT INTO `website_settings` (`setting_key`,`setting_value`,`setting_group`) VALUES
('site_name','Elvara','general'),
('tagline','Renewable Energy Solution','general'),
('logo','assets/images/brand/elvara-logo.png','general'),
('logo_light','assets/images/brand/elvara-logo-light.png','general'),
('favicon','assets/images/brand/favicon-256.png','general'),
('address','Ruko North Junction Blok RA-25 Citraland, Jl. Taman Puspa Raya, Sambikerep, Kec. Sambikerep, Kota Surabaya, Jawa Timur 60217','contact'),
('email','sales@elvarasolution.com','contact'),
('phone','','contact'),
('whatsapp','+62 8222 0333 263','contact'),
('whatsapp_message','Halo Elvara, saya ingin menanyakan harga dan ketersediaan produk.','contact'),
('hours','08.00 - 17.00','contact'),
('maps_embed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1979!2d112.64561!3d-7.2789576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fd760fb90039%3A0x8e6462e67e034fa5!2sPT%20Hexa%20Multi%20Energi!5e0!3m2!1sid!2sid','contact'),
('facebook','','social'),
('instagram','','social'),
('linkedin','','social'),
('youtube','','social'),
('twitter','','social'),
('tiktok','','social'),
('footer_description','Elvara menjual komponen PLTS untuk kontraktor EPC, instalatir, dan perusahaan: solar panel, inverter, baterai, dan EV charger.','footer'),
('copyright_text','','footer'),
('privacy_policy','<p><em>Catatan: ini adalah templat awal. Mohon tinjau dan sesuaikan bersama penasihat hukum sebelum dipublikasikan secara resmi.</em></p>
<h2>1. Informasi yang Kami Kumpulkan</h2>
<p>Ketika Anda mengisi formulir kontak atau permintaan informasi produk, kami menerima data yang Anda berikan secara sukarela seperti nama, alamat email, nomor telepon, nama perusahaan, serta isi pesan Anda.</p>
<h2>2. Penggunaan Informasi</h2>
<p>Informasi tersebut kami gunakan untuk menanggapi pertanyaan Anda, memberikan penawaran atau konsultasi, dan meningkatkan kualitas layanan kami. Kami tidak menjual data pribadi Anda kepada pihak ketiga.</p>
<h2>3. Penyimpanan dan Keamanan</h2>
<p>Data disimpan pada sistem kami dan dilindungi dengan langkah-langkah keamanan yang wajar. Akses ke data dibatasi hanya untuk pihak yang berwenang.</p>
<h2>4. Hak Anda</h2>
<p>Anda dapat meminta akses, pembaruan, atau penghapusan data pribadi Anda dengan menghubungi kami melalui kanal kontak yang tersedia di situs ini.</p>
<h2>5. Perubahan Kebijakan</h2>
<p>Kebijakan ini dapat diperbarui sewaktu-waktu. Perubahan akan dipublikasikan pada halaman ini.</p>','footer'),
('terms_conditions','<p><em>Catatan: ini adalah templat awal. Mohon tinjau dan sesuaikan bersama penasihat hukum sebelum dipublikasikan secara resmi.</em></p>
<h2>1. Penggunaan Situs</h2>
<p>Dengan mengakses situs ini, Anda setuju untuk menggunakannya sesuai hukum yang berlaku dan tidak melakukan tindakan yang dapat mengganggu fungsi situs.</p>
<h2>2. Informasi Produk dan Layanan</h2>
<p>Informasi pada situs ini bersifat umum dan dapat berubah tanpa pemberitahuan. Spesifikasi, ketersediaan, dan penawaran resmi akan disampaikan melalui komunikasi langsung dengan tim kami.</p>
<h2>3. Hak Kekayaan Intelektual</h2>
<p>Seluruh konten, logo, dan materi visual pada situs ini merupakan milik Elvara atau digunakan dengan izin, dan tidak boleh digunakan tanpa persetujuan tertulis.</p>
<h2>4. Batasan Tanggung Jawab</h2>
<p>Kami berupaya menjaga keakuratan informasi, namun tidak bertanggung jawab atas kerugian yang timbul dari penggunaan informasi pada situs ini tanpa verifikasi lebih lanjut.</p>
<h2>5. Hukum yang Berlaku</h2>
<p>Syarat dan ketentuan ini tunduk pada hukum yang berlaku di wilayah operasional perusahaan.</p>','footer'),
('hero_eyebrow','Distributor komponen PLTS','home'),
('hero_headline','Komponen PLTS untuk proyek Anda','home'),
('hero_subheadline','Solar panel, inverter, baterai, dan EV charger dari Jinko Solar dan SolaX Power. Cek spesifikasinya, unduh datasheet, lalu minta harga.','home'),
('hero_cta_primary','Minta penawaran','home'),
('hero_cta_secondary','Lihat katalog','home'),
('hero_image','assets/images/placeholders/hero-solar-farm.svg','home'),
('cta_headline','Punya daftar material? Kirim ke kami.','home'),
('cta_text','Sebutkan tipe dan jumlah yang Anda butuhkan. Tim Elvara akan membalas dengan harga dan ketersediaan barang.','home'),
('cta_image','assets/images/placeholders/warehouse-wide.svg','home'),
('stats_is_placeholder','1','home'),
('show_dummy_labels','1','home'),
('banner_about','assets/images/placeholders/warehouse-wide.svg','banner'),
('banner_services','assets/images/placeholders/banner-farm-day.svg','banner'),
('banner_products','assets/images/placeholders/warehouse-wide.svg','banner'),
('banner_portfolio','assets/images/placeholders/banner-farm-dusk.svg','banner'),
('banner_blog','assets/images/placeholders/banner-farm-day.svg','banner'),
('banner_contact','assets/images/placeholders/warehouse-wide.svg','banner'),
('default_meta_title','Elvara — Distributor Komponen PLTS','seo'),
('default_meta_description','Elvara menjual komponen PLTS untuk kontraktor EPC, instalatir, dan perusahaan: solar panel Jinko, inverter, baterai, dan EV charger SolaX, lengkap dengan datasheet.','seo'),
('og_image','assets/images/brand/og-default.jpg','seo');

INSERT INTO `company_profile` (`section_key`,`title`,`subtitle`,`content`,`image`,`image_secondary`,`items`) VALUES
('home_intro','Pemasok komponen, bukan kontraktor','Tentang Elvara','<p>Elvara fokus menjual perangkat PLTS. Pembeli kami adalah kontraktor EPC, instalatir, dan perusahaan yang mencari barang untuk proyeknya.</p><p>Desain dan pemasangan tetap di tangan tim Anda. Kami mengurus sisi barangnya: tipe yang tepat, harga, dan dokumen produk.</p>','assets/images/placeholders/about-rooftop.svg','assets/images/placeholders/about-farm.svg','Pilihan tipe | Panel, inverter, dan baterai dari skala rumah sampai industri. | layers
Dokumen lengkap | Datasheet setiap produk bisa diunduh langsung dari katalog. | file-text
Tanya langsung | Harga dan ketersediaan dijawab oleh tim kami lewat WhatsApp atau email. | message'),
('about_overview','Pemasok komponen PLTS untuk proyek Anda','Profil Perusahaan','<p>Elvara menjual komponen pembangkit listrik tenaga surya (PLTS): solar panel, inverter, baterai penyimpanan energi, dan EV charger. Pelanggan kami adalah kontraktor EPC, instalatir, dan perusahaan yang membutuhkan perangkat untuk proyeknya.</p><p>Kami fokus pada pengadaan barang. Desain sistem dan pemasangan di lapangan dikerjakan oleh EPC atau instalatir pilihan Anda, sedangkan kami membantu mencocokkan tipe, jumlah, dan dokumen produknya.</p>','assets/images/placeholders/warehouse-tall.svg','assets/images/placeholders/about-farm.svg',''),
('vision','Visi','','Menjadi pemasok komponen PLTS yang diandalkan kontraktor EPC dan instalatir di Indonesia.',NULL,NULL,''),
('mission','Misi','','',NULL,NULL,'Produk yang tepat | Membantu pelanggan menemukan tipe yang cocok dengan kebutuhan proyeknya.
Informasi yang jelas | Menyediakan spesifikasi dan datasheet yang mudah dicari dan diunduh.
Pembelian yang mudah | Membuat proses dari tanya harga sampai pesan barang sesingkat mungkin.
Hubungan jangka panjang | Membangun kepercayaan lewat komunikasi terbuka, sebelum dan sesudah pembelian.'),
('core_values','Nilai yang kami pegang','Nilai Kami','Prinsip yang kami bawa saat melayani pelanggan dan mitra.',NULL,NULL,'Integritas | Informasi produk yang jujur, harga yang jelas, dan janji yang ditepati. | shield
Pengetahuan produk | Mengikuti perkembangan panel, inverter, dan baterai agar saran kami tetap relevan. | zap
Kualitas | Teliti memilih merek dan memeriksa tipe barang sebelum ditawarkan. | award
Keberlanjutan | Mendukung pemakaian energi bersih lewat perangkat yang kami jual. | leaf
Kolaborasi | Bekerja berdampingan dengan EPC, instalatir, dan produsen. | users'),
('commitment','Yang kami jaga di setiap pesanan','Komitmen Kami','<p>Jadwal proyek Anda bergantung pada barang yang tepat. Karena itu kami ingin setiap pesanan jelas sejak penawaran pertama.</p>','assets/images/placeholders/warehouse-wide.svg',NULL,'Barang sesuai pesanan | Tipe dan jumlah dicocokkan dengan pesanan Anda.
Penawaran tertulis | Harga, jumlah, dan syarat pembelian tercantum dengan jelas.
Kabar yang rutin | Anda tahu perkembangan pesanan tanpa harus bertanya berulang kali.
Dokumen produk | Datasheet tersedia untuk kebutuhan teknis dan tender.'),
('why_elvara','Mengapa beli di Elvara','Keunggulan Kami','Hal yang memudahkan Anda saat mencari komponen untuk proyek PLTS.','assets/images/placeholders/warehouse-tall.svg',NULL,'Merek dan tipe jelas | Produk Jinko Solar dan SolaX Power dicantumkan dengan nama tipe aslinya. | award
Datasheet siap unduh | Setiap produk di katalog punya datasheet dari produsennya. | file-text
Satu penawaran | Panel, inverter, baterai, dan EV charger bisa diminta sekaligus. | layers
Dibantu memilih | Kirim kebutuhan Anda, kami bantu carikan tipe yang cocok. | message
Skala rumah sampai industri | Dari inverter satu fasa untuk rumah sampai perangkat untuk proyek industri. | trending-up
Mudah dihubungi | Tanya harga lewat WhatsApp, email, atau formulir di situs ini. | phone'),
('stats','Elvara dalam angka','Sorotan','',NULL,NULL,'Total proyek | 150 | +
Kapasitas terpasang | 25 | MWp
Kepuasan klien | 98 | %
Solusi energi terbarukan | 8 | ');

INSERT INTO `service_categories` (`name`,`slug`,`sort_order`) VALUES
('Sistem Tenaga Surya','sistem-tenaga-surya',1),
('Rekayasa & Konstruksi','rekayasa-konstruksi',2),
('Penyimpanan & Hybrid','penyimpanan-hybrid',3),
('Konsultasi & Dukungan','konsultasi-dukungan',4);

INSERT INTO `services` (`category_id`,`title`,`slug`,`icon`,`short_description`,`description`,`image`,`benefits`,`process`,`seo_title`,`seo_description`,`sort_order`,`is_active`,`is_dummy`) VALUES
(1,'Solar PV System','solar-pv-system','sun','Pemasangan panel surya untuk rumah, bisnis, dan industri, dirancang sesuai kebutuhan energi dan kondisi lokasi Anda.','<p>Sistem Solar PV mengubah cahaya matahari menjadi listrik melalui modul surya, inverter, dan sistem proteksi yang terintegrasi. Elvara membantu Anda menentukan kapasitas, tata letak, serta komponen yang sesuai dengan profil beban dan kondisi atap atau lahan.</p><p>Setiap proyek dimulai dari survei dan analisis kebutuhan, dilanjutkan desain teknis, pemasangan, hingga uji fungsi sebelum sistem diserahterimakan.</p>','assets/images/placeholders/service-solar-pv.svg','Desain disesuaikan dengan profil konsumsi energi
Pemilihan komponen sesuai kebutuhan dan anggaran
Instalasi rapi dengan proteksi kelistrikan yang memadai
Pemantauan produksi energi untuk transparansi performa
Mengurangi ketergantungan pada energi konvensional','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,1,1,1),
(2,'Engineering, Procurement & Construction (EPC)','engineering-procurement-construction-epc','compass','Rekayasa, pengadaan, hingga konstruksi proyek PLTS, ditangani satu tim dari awal sampai selesai.','<p>Melalui skema EPC, Elvara menangani seluruh rangkaian proyek: studi teknis dan desain rekayasa, pengadaan material dan peralatan, hingga konstruksi dan commissioning. Pelanggan memiliki satu mitra yang bertanggung jawab atas keseluruhan hasil.</p><p>Pendekatan ini membantu menjaga kualitas, jadwal, dan koordinasi antar disiplin pekerjaan tetap terkendali.</p>','assets/images/placeholders/service-epc.svg','Satu mitra untuk seluruh tahapan proyek
Koordinasi desain, pengadaan, dan konstruksi yang terpadu
Kontrol kualitas dan jadwal yang lebih terukur
Dokumentasi teknis yang lengkap
Pelaporan progres yang transparan','Studi & Basic Design | Kajian kelayakan teknis dan konsep desain.
Detail Engineering | Gambar kerja, perhitungan, dan spesifikasi teknis.
Procurement | Pengadaan material dan peralatan sesuai spesifikasi.
Konstruksi | Pelaksanaan pekerjaan sipil, mekanikal, dan kelistrikan.
Commissioning & Handover | Pengujian, uji kinerja, dan serah terima proyek.',NULL,NULL,2,1,1),
(1,'On-Grid Solar System','on-grid-solar-system','grid','Panel surya yang tersambung ke jaringan listrik untuk menekan tagihan, tanpa perlu baterai.','<p>Sistem on-grid bekerja berdampingan dengan jaringan listrik. Listrik dari panel surya dipakai langsung oleh beban, sementara kekurangan daya tetap dipenuhi dari jaringan. Konfigurasi ini sederhana, efisien, dan umum digunakan untuk bangunan komersial maupun rumah tinggal.</p><p>Elvara membantu menyesuaikan desain dengan ketentuan interkoneksi yang berlaku di wilayah Anda.</p>','assets/images/placeholders/service-on-grid.svg','Biaya awal relatif lebih ringan karena tanpa baterai
Operasional sederhana dan perawatan minimal
Memaksimalkan pemanfaatan energi siang hari
Cocok untuk atap bangunan komersial dan residensial
Dapat dikembangkan menjadi hybrid di kemudian hari','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,3,1,1),
(1,'Off-Grid Solar System','off-grid-solar-system','home','Sistem mandiri dengan baterai untuk lokasi yang belum terjangkau listrik atau pasokannya belum stabil.','<p>Sistem off-grid berdiri sendiri: panel surya menghasilkan listrik, baterai menyimpannya, dan inverter menyalurkannya ke beban. Solusi ini cocok untuk lokasi terpencil, fasilitas lapangan, dan area yang belum terjangkau jaringan listrik.</p><p>Kami merancang kapasitas panel dan baterai berdasarkan pola pemakaian agar pasokan tetap terjaga.</p>','assets/images/placeholders/service-off-grid.svg','Pasokan listrik mandiri di lokasi tanpa jaringan
Kapasitas dirancang sesuai pola pemakaian
Cocok untuk fasilitas terpencil dan kebutuhan darurat
Mengurangi ketergantungan pada genset
Sistem modular dan dapat diperluas','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,4,1,1),
(3,'Hybrid Solar System','hybrid-solar-system','layers','Gabungan panel surya, baterai, dan jaringan listrik agar pasokan lebih andal dan fleksibel.','<p>Sistem hybrid memadukan keunggulan on-grid dan off-grid. Energi surya dimanfaatkan secara maksimal, kelebihannya disimpan di baterai, dan jaringan listrik atau genset menjadi cadangan saat diperlukan.</p><p>Solusi ini ideal bagi pelanggan yang membutuhkan keandalan pasokan sekaligus efisiensi biaya energi.</p>','assets/images/placeholders/service-hybrid.svg','Cadangan daya saat gangguan jaringan
Pemanfaatan energi surya yang lebih optimal
Fleksibel untuk berbagai skenario beban
Dapat diintegrasikan dengan sistem monitoring
Siap dikembangkan seiring kebutuhan','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,5,1,1),
(3,'Energy Storage Solution','energy-storage-solution','battery','Baterai penyimpan energi agar listrik tetap tersedia dan pemakaiannya lebih efisien.','<p>Penyimpanan energi memungkinkan listrik yang dihasilkan pada siang hari digunakan kapan pun dibutuhkan. Elvara merancang solusi baterai yang terintegrasi dengan sistem surya, lengkap dengan manajemen baterai dan proteksi.</p><p>Tersedia konfigurasi untuk kebutuhan residensial hingga komersial dan industri.</p>','assets/images/placeholders/service-storage.svg','Menyimpan kelebihan energi surya untuk dipakai malam hari
Membantu menjaga kontinuitas operasional
Integrasi dengan sistem on-grid, off-grid, maupun hybrid
Dilengkapi sistem manajemen baterai dan proteksi
Kapasitas dapat disesuaikan dan diperluas','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,6,1,1),
(4,'Renewable Energy Consulting','renewable-energy-consulting','target','Konsultasi teknis dan studi kelayakan untuk membantu Anda memilih langkah energi terbarukan yang tepat.','<p>Sebelum berinvestasi, penting memahami potensi, kebutuhan, dan opsi yang tersedia. Tim kami membantu melakukan analisis konsumsi energi, studi kelayakan teknis, serta menyusun rekomendasi sistem yang realistis.</p><p>Hasilnya adalah peta jalan yang jelas, sehingga keputusan Anda berbasis data.</p>','assets/images/placeholders/service-consulting.svg','Analisis kebutuhan dan profil konsumsi energi
Studi kelayakan teknis
Rekomendasi konfigurasi sistem yang realistis
Perbandingan skenario solusi
Pendampingan hingga tahap implementasi','Pengumpulan Data | Profil beban, tagihan, dan kondisi lokasi.
Analisis | Evaluasi potensi dan skenario sistem.
Rekomendasi | Konsep solusi, estimasi, dan prioritas.
Presentasi | Pemaparan hasil dan diskusi bersama Anda.
Tindak Lanjut | Pendampingan menuju implementasi.',NULL,NULL,7,1,1),
(4,'Maintenance & Technical Support','maintenance-technical-support','wrench','Perawatan berkala dan bantuan teknis agar sistem surya Anda terus bekerja optimal.','<p>Sistem tenaga surya yang terawat akan bekerja lebih efisien dan tahan lama. Layanan pemeliharaan kami mencakup inspeksi rutin, pembersihan panel, pengecekan kelistrikan, serta analisis performa.</p><p>Jika terjadi kendala, tim dukungan teknis siap membantu proses diagnosis dan perbaikan.</p>','assets/images/placeholders/service-maintenance.svg','Inspeksi dan pembersihan terjadwal
Pengecekan kelistrikan dan proteksi
Analisis performa dan pelaporan
Dukungan diagnosis serta perbaikan
Memperpanjang usia pakai sistem','Inspeksi | Pemeriksaan visual dan pengukuran kelistrikan.
Pembersihan | Perawatan panel dan area sekitar sistem.
Analisis Performa | Evaluasi produksi energi terhadap target.
Perbaikan | Penanganan temuan dan penggantian komponen bila perlu.
Laporan | Ringkasan hasil dan rekomendasi tindak lanjut.',NULL,NULL,8,1,1);

INSERT INTO `product_categories` (`name`,`slug`,`description`,`icon`,`sort_order`) VALUES
('Solar Panel','solar-panel','Modul surya untuk berbagai skala kebutuhan.','sun',1),
('Solar Inverter','solar-inverter','Inverter yang mengubah arus DC menjadi AC.','cpu',2),
('Battery Energy Storage','battery-energy-storage','Penyimpanan energi berbasis baterai.','battery',3),
('Mounting System','mounting-system','Struktur dudukan untuk pemasangan panel surya.','tool',4),
('Monitoring System','monitoring-system','Pemantauan produksi dan konsumsi energi.','activity',5),
('Electrical Components','electrical-components','Proteksi, distribusi, kabel, dan konektor.','zap',6),
('EV Charging','ev-charging','Pengisian daya untuk kendaraan listrik.','plug',7),
('Solar Pump','solar-pump','Pompa air bertenaga surya.','droplet',8);

INSERT INTO `products` (`category_id`,`name`,`slug`,`short_description`,`description`,`specifications`,`image`,`datasheet`,`is_featured`,`is_active`,`is_dummy`,`sort_order`) VALUES
(2,'SolaX X1-HYBRID G4','solax-x1-hybrid-g4','Inverter hybrid satu fasa 3–7,5 kW untuk rumah, dengan dua MPPT dan perpindahan ke daya cadangan di bawah 10 ms.','<p>Inverter hybrid satu fasa 3–7,5 kW untuk rumah, dengan dua MPPT dan perpindahan ke daya cadangan di bawah 10 ms.</p><ul><li>Dua MPPT dengan rentang tegangan 70–550 V</li><li>Waktu perpindahan ke daya cadangan (EPS) di bawah 10 ms</li><li>Proteksi IP65</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid satu fasa
Daya | 3 / 3,7 / 5 / 6 / 7,5 kW
Rentang MPPT | 70–550 V
Waktu perpindahan EPS | < 10 ms
Proteksi | IP65','assets/images/products/solax-x1-hybrid-g4-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-hybrid-g4-datasheet-en.pdf',1,1,0,1),
(2,'SolaX X3-HYBRID G4','solax-x3-hybrid-g4','Inverter hybrid tiga fasa 5–15 kW untuk hunian, kompatibel dengan baterai lithium dan lead-acid.','<p>Inverter hybrid tiga fasa 5–15 kW untuk hunian, kompatibel dengan baterai lithium dan lead-acid.</p><ul><li>Oversizing PV hingga 200%</li><li>Beban lebih EPS hingga 200% selama 10 detik (bergantung model)</li><li>Dapat diparalel on-grid dan off-grid hingga 150 kW</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid tiga fasa
Daya | 5 / 6 / 8 / 10 / 12 / 15 kW
Arus input per MPPT | Maks. 28 A
Waktu perpindahan EPS | < 10 ms
Jenis baterai | Lithium & lead-acid
Proteksi | IP65','assets/images/products/solax-x3-hybrid-g4-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-hybrid-g4-datasheet-en.pdf',0,1,0,2),
(2,'SolaX X3-HYB-G4 PRO','solax-x3-hyb-g4-pro','Inverter hybrid tiga fasa 4–15 kW dengan tiga MPPT dan rentang MPPT lebar 110–950 V.','<p>Inverter hybrid tiga fasa 4–15 kW dengan tiga MPPT dan rentang MPPT lebar 110–950 V.</p><ul><li>Tiga MPPT, 20 A per MPPT</li><li>Dua port baterai untuk ekspansi</li><li>Output EPS hingga 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid tiga fasa
Daya | 4 / 5 / 6 / 8 / 10 / 12 / 15 kW
Rentang MPPT | 110–950 V
Waktu perpindahan EPS | < 10 ms
Oversizing PV | 200%','assets/images/products/solax-x3-hyb-g4-pro-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-hyb-g4-pro-datasheet-en.pdf',0,1,0,3),
(2,'SolaX X3-ULTRA','solax-x3-ultra','Inverter hybrid tiga fasa 15–30 kW untuk komersial dan industri, dapat diparalel hingga 10 unit.','<p>Inverter hybrid tiga fasa 15–30 kW untuk komersial dan industri, dapat diparalel hingga 10 unit.</p><ul><li>Arus pengisian dan pengosongan baterai maks. 60 A</li><li>Paralel hingga 10 unit on-grid dan off-grid</li><li>Beban lebih EPS 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid tiga fasa (C&I)
Daya | 15 / 19,9 / 20 / 25 / 30 kW
Arus input per MPPT | Maks. 36 A
Waktu perpindahan EPS | < 10 ms
Proteksi | IP66','assets/images/products/solax-x3-ultra-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-ultra-datasheet-en.pdf',0,1,0,4),
(2,'SolaX X1-VAST','solax-x1-vast','Inverter hybrid satu fasa 5–10 kW dengan hingga empat MPPT dan dua port baterai.','<p>Inverter hybrid satu fasa 5–10 kW dengan hingga empat MPPT dan dua port baterai.</p><ul><li>Hingga empat MPPT, 20 A per MPPT</li><li>Tegangan mulai PV rendah, 50 V</li><li>Output EPS hingga 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid satu fasa
Daya | 5 / 6 / 8 / 10 kW
Rentang MPPT | 40–560 V
Tegangan baterai | 80–480 V
Waktu perpindahan EPS | < 10 ms
Efisiensi maks. | 97,6%','assets/images/products/solax-x1-vast-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-vast-datasheet-en.pdf',0,1,0,5),
(2,'SolaX X1-HYB-LV','solax-x1-hyb-lv','Inverter hybrid satu fasa tegangan rendah 3–6 kW dengan perpindahan setara UPS di bawah 4 ms.','<p>Inverter hybrid satu fasa tegangan rendah 3–6 kW dengan perpindahan setara UPS di bawah 4 ms.</p><ul><li>Mendukung baterai lithium dan lead-acid</li><li>Paralel hingga 3 unit on-grid dan off-grid</li><li>Output EPS hingga 200% selama 10 detik</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid satu fasa, tegangan rendah
Daya | 3 / 3,7 / 4 / 5 / 6 kW
Tegangan baterai | 40–60 V
Waktu perpindahan EPS | < 4 ms
Efisiensi maks. | 97,6%
Proteksi | IP65','assets/images/products/solax-x1-hyb-lv-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-hybrid-lv-datasheet-en.pdf',0,1,0,6),
(2,'SolaX X1-LITE-LV','solax-x1-lite-lv','Inverter hybrid satu fasa tegangan rendah 8–12 kW dengan hingga tiga MPPT.','<p>Inverter hybrid satu fasa tegangan rendah 8–12 kW dengan hingga tiga MPPT.</p><ul><li>Hingga tiga MPPT, 32 A per MPPT</li><li>Oversizing PV 200%</li><li>Paralel hingga 3 unit on-grid dan off-grid</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid satu fasa, tegangan rendah
Daya | 8 / 10 / 12 kW
Arus input per MPPT | Maks. 32 A
Waktu perpindahan EPS | < 6 ms
Proteksi | IP65','assets/images/products/solax-x1-lite-lv-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-lite-lv-datasheet-en.pdf',0,1,0,7),
(2,'SolaX X3-NEO-LV','solax-x3-neo-lv','Inverter hybrid tiga fasa tegangan rendah 5–20 kW dengan perpindahan setara UPS di bawah 3 ms.','<p>Inverter hybrid tiga fasa tegangan rendah 5–20 kW dengan perpindahan setara UPS di bawah 3 ms.</p><ul><li>Dua MPPT, maks. 36 A per MPPT</li><li>Paralel hingga 5 unit on-grid dan off-grid</li><li>Mendukung genset, AC coupling, dan turbin angin</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid tiga fasa, tegangan rendah
Daya | 5 / 8 / 10 / 12 / 15 / 20 kW
Arus input per MPPT | Maks. 36 A
Waktu perpindahan EPS | < 3 ms
Proteksi | IP65','assets/images/products/solax-x3-neo-lv-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-neo-lv-datasheet-en.pdf',0,1,0,8),
(2,'SolaX X3-AELIO','solax-x3-aelio','Inverter hybrid tiga fasa 49,9–61 kW untuk komersial dan industri, dapat diparalel hingga 10 sistem.','<p>Inverter hybrid tiga fasa 49,9–61 kW untuk komersial dan industri, dapat diparalel hingga 10 sistem.</p><ul><li>Paralel hingga 10 sistem, total hingga 600 kW</li><li>Mendukung ketidakseimbangan tiga fasa 100%</li><li>Beban lebih off-grid 150%</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Hybrid tiga fasa (C&I)
Daya | 49,9 / 50 / 60 / 61 kW
Oversizing PV | Hingga 200%
Waktu perpindahan on/off-grid | 10 ms
Jenis baterai | LFP','assets/images/products/solax-x3-aelio-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-aelio-datasheet-en.pdf',0,1,0,9),
(2,'SolaX OG Series','solax-og-series','Inverter off-grid satu fasa 5–6 kW dengan WiFi bawaan, cocok untuk lokasi tanpa jaringan listrik.','<p>Inverter off-grid satu fasa 5–6 kW dengan WiFi bawaan, cocok untuk lokasi tanpa jaringan listrik.</p><ul><li>WiFi bawaan untuk pemantauan jarak jauh</li><li>Tetap dapat bekerja tanpa baterai</li><li>Port genset terpisah untuk manajemen beban</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Off-grid satu fasa
Daya | 5 / 6 kW
Arus input PV | Maks. 28 A
Arus isi / pakai baterai | Maks. 120 A / 140 A
Waktu perpindahan | < 4 ms
Paralel | Hingga 3 unit','assets/images/products/solax-og-series-1.webp','https://www.solaxpower.com/uploads/file/solax-og-series-datasheet-en.pdf',0,1,0,10),
(2,'SolaX X1-MINI G4','solax-x1-mini-g4','Inverter on-grid satu fasa 0,6–3,3 kW yang ringkas untuk sistem atap kecil.','<p>Inverter on-grid satu fasa 0,6–3,3 kW yang ringkas untuk sistem atap kecil.</p><ul><li>Oversizing PV 200%, arus input 16 A</li><li>Kontrol ekspor daya bawaan</li><li>Paralel hingga 5 inverter tanpa EMS eksternal</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid satu fasa
Daya | 0,6 / 0,7 / 0,8 / 1,1 / 1,5 / 2 / 2,5 / 3 / 3,3 kW
Arus input PV | 16 A
Oversizing PV | 200%
Proteksi | IP66','assets/images/products/solax-x1-mini-g4-1.webp','https://www.solaxpower.com/uploads/file/x1-mini-g4-datasheet-en.pdf',0,1,0,11),
(2,'SolaX X1-BOOST G4','solax-x1-boost-g4','Inverter on-grid satu fasa 2,5–6 kW untuk rumah, dengan tegangan mulai rendah 50 V.','<p>Inverter on-grid satu fasa 2,5–6 kW untuk rumah, dengan tegangan mulai rendah 50 V.</p><ul><li>Oversizing PV 200%, arus input 16 A</li><li>Global MPP scan bawaan</li><li>Kontrol ekspor daya bawaan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid satu fasa
Daya | 2,5 / 3 / 3,3 / 3,6 / 4,2 / 5 / 6 kW
Tegangan mulai | 50 V
Oversizing PV | 200%
Proteksi | IP66','assets/images/products/solax-x1-boost-g4-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-boost-g4-datasheet-en.pdf',0,1,0,12),
(2,'SolaX X1-SMART G2','solax-x1-smart-g2','Inverter on-grid satu fasa 5–10 kW dengan tiga MPPT untuk atap dengan banyak orientasi.','<p>Inverter on-grid satu fasa 5–10 kW dengan tiga MPPT untuk atap dengan banyak orientasi.</p><ul><li>Tiga MPPT, arus input maks. 20 A</li><li>Beban lebih AC 110%</li><li>Paralel hingga 5 inverter tanpa EMS eksternal</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid satu fasa
Daya | 5 / 6 / 7 / 8 / 9 / 10 kW
Jumlah MPPT | 3
Arus input PV | Maks. 20 A
Oversizing PV | 200%','assets/images/products/solax-x1-smart-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-smart-g2-datasheet-en.pdf',0,1,0,13),
(2,'SolaX X3-MIC G2','solax-x3-mic-g2','Inverter on-grid tiga fasa 3–15 kW dengan efisiensi hingga 98,5%.','<p>Inverter on-grid tiga fasa 3–15 kW dengan efisiensi hingga 98,5%.</p><ul><li>Oversizing DC 200% dan beban lebih AC 110%</li><li>Arus 32 A per MPPT</li><li>Kontrol ekspor daya bawaan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid tiga fasa
Daya | 3 / 4 / 5 / 6 / 8 / 10 / 12 / 15 kW
Rentang MPPT | 120–980 V
Efisiensi maks. | Hingga 98,5%
Proteksi | IP66','assets/images/products/solax-x3-mic-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-mic-g2-datasheet-en.pdf',1,1,0,14),
(2,'SolaX X3-PRO G2','solax-x3-pro-g2','Inverter on-grid tiga fasa 8–30 kW untuk hunian besar dan usaha kecil.','<p>Inverter on-grid tiga fasa 8–30 kW untuk hunian besar dan usaha kecil.</p><ul><li>Oversizing DC 150% dan beban lebih AC 110%</li><li>Arus 32 A per MPPT</li><li>Pemantauan 24 jam lewat WiFi, LAN, atau 4G</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid tiga fasa
Daya | 8 / 10 / 12 / 15 / 17 / 20 / 25 / 30 kW
Arus per MPPT | 32 A
Efisiensi maks. | Hingga 98,5%
Proteksi | IP66','assets/images/products/solax-x3-pro-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-pro-g2-datasheet-en.pdf',0,1,0,15),
(2,'SolaX X3-MEGA G2','solax-x3-mega-g2','Inverter on-grid tiga fasa 40–60 kW untuk PLTS atap komersial.','<p>Inverter on-grid tiga fasa 40–60 kW untuk PLTS atap komersial.</p><ul><li>Hingga 6 MPPT, 2 string per MPPT</li><li>Pemantauan arus tiap string</li><li>Diagnosis kurva I-V</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 40 / 50 / 60 kW
Rentang MPPT | 180–1000 V
Jumlah MPPT | Maks. 6
Efisiensi maks. | Hingga 98,4%
Proteksi | IP66','assets/images/products/solax-x3-mega-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-mega-g2-datasheet-en.pdf',0,1,0,16),
(2,'SolaX X3-FORTH','solax-x3-forth','Inverter on-grid tiga fasa 75–125 kW untuk proyek komersial dan industri.','<p>Inverter on-grid tiga fasa 75–125 kW untuk proyek komersial dan industri.</p><ul><li>Hingga 12 MPPT, 2 string per MPPT</li><li>Oversizing PV 150% dan beban lebih 110%</li><li>SPD Tipe II di sisi DC dan AC</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 75 / 80 / 100 / 110 / 120 / 125 kW
Rentang MPPT | 180–1000 V
Jumlah MPPT | Maks. 12
Efisiensi maks. | 98,6%
Proteksi | IP66','assets/images/products/solax-x3-forth-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-forth-datasheet-en.pdf',0,1,0,17),
(2,'SolaX X3-FORTH PLUS','solax-x3-forth-plus','Inverter on-grid tiga fasa 120–150 kW dengan arus hingga 65 A per MPPT.','<p>Inverter on-grid tiga fasa 120–150 kW dengan arus hingga 65 A per MPPT.</p><ul><li>6 MPPT, maks. 4 string per MPPT</li><li>Kipas dengan fungsi pembersihan mandiri</li><li>Dapat dipakai hingga ketinggian 5000 m</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 120 / 125 / 136 / 150 kW
Rentang MPPT | 180–1000 V
Jumlah MPPT | 6
Efisiensi maks. | Hingga 98,6%
Proteksi | IP66','assets/images/products/solax-x3-forth-plus-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-forth-plus-datasheet-en.pdf',0,1,0,18),
(2,'SolaX FORTH G3','solax-forth-g3','Inverter on-grid tiga fasa 80–125 kW berteknologi SiC dengan efisiensi hingga 98,8%.','<p>Inverter on-grid tiga fasa 80–125 kW berteknologi SiC dengan efisiensi hingga 98,8%.</p><ul><li>Arus input maks. 52 A per MPPT</li><li>Paralel hingga 10 unit tanpa EMS eksternal</li><li>Pemindaian kurva I-V untuk diagnosis string</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid tiga fasa (C&I)
Daya | 80 / 99,9 / 100 / 110 / 125 kW
Arus input per MPPT | Maks. 52 A
Efisiensi maks. | 98,8%
Proteksi | IP66','assets/images/products/solax-forth-g3-1.webp','https://www.solaxpower.com/uploads/file/solax-forth-g3-datasheet-en.pdf',0,1,0,19),
(2,'SolaX X3-GRAND HV','solax-x3-grand-hv','Inverter on-grid 300–350 kW untuk PLTS skala utilitas dengan efisiensi hingga 99,03%.','<p>Inverter on-grid 300–350 kW untuk PLTS skala utilitas dengan efisiensi hingga 99,03%.</p><ul><li>6 MPPT, 5 string per MPPT</li><li>Input DC maks. 75 A per MPPT</li><li>Regulasi tegangan SVG malam hari</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | On-grid skala utilitas
Daya | 300 / 320 / 333 / 350 kW
Rentang MPPT | 500–1500 V
Jumlah MPPT | 6
Efisiensi maks. | Hingga 99,03%
Proteksi | IP66','assets/images/products/solax-x3-grand-hv-1.webp','https://www.solaxpower.com/uploads/file/solax-x3-grand-hv-datasheet-en.pdf',0,1,0,20),
(2,'SolaX X1-Micro 2 in 1 G2','solax-x1-micro-2-in-1-g2','Microinverter 800–1200 W untuk dua modul surya, dengan pemantauan per modul.','<p>Microinverter 800–1200 W untuk dua modul surya, dengan pemantauan per modul.</p><ul><li>Dua kanal MPPT, arus DC maks. 18 A</li><li>WiFi bawaan</li><li>Fungsi rapid shutdown</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Microinverter
Daya | 800 / 1000 / 1200 W
Jumlah MPPT | 2
Efisiensi maks. | Hingga 97%
Proteksi | IP67','assets/images/products/solax-x1-micro-2-in-1-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-micro-2-in-1-g2-datasheet-en.pdf',0,1,0,21),
(2,'SolaX X1-Micro 4 in 1','solax-x1-micro-4-in-1','Microinverter 1300–2400 W untuk empat modul surya, mudah dipasang dan diperluas.','<p>Microinverter 1300–2400 W untuk empat modul surya, mudah dipasang dan diperluas.</p><ul><li>Empat kanal MPPT, arus DC maks. 19,5 A</li><li>WiFi bawaan kelas industri</li><li>Mendukung AC coupling</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Microinverter
Daya | 1300 / 1500 / 1600 / 1800 / 2000 / 2200 / 2400 W
Jumlah MPPT | 4
Proteksi | IP67','assets/images/products/solax-x1-micro-4-in-1-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-micro-4-in-1-datasheet-en.pdf',0,1,0,22),
(2,'SolaX X1-Micro 4 in 1 G2','solax-x1-micro-4-in-1-g2','Microinverter generasi kedua 1875–2400 W untuk empat modul surya.','<p>Microinverter generasi kedua 1875–2400 W untuk empat modul surya.</p><ul><li>Empat kanal MPPT, arus DC maks. 18 A</li><li>Pemantauan dan kontrol per modul</li><li>Mendukung fungsi zero export</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Microinverter
Daya | 1875 / 2000 / 2250 / 2400 W
Jumlah MPPT | 4
Efisiensi maks. | Hingga 97%
Proteksi | IP67','assets/images/products/solax-x1-micro-4-in-1-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-x1-micro-4-in-1-g2-datasheet-en.pdf',0,1,0,23),
(3,'SolaX T-BAT-SYS-HV-S2.5','solax-t-bat-sys-hv-s2-5','Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 5,12–33,28 kWh.','<p>Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 5,12–33,28 kWh.</p><ul><li>Modul dapat ditumpuk, plug and play</li><li>Pemadam aerosol di tiap modul</li><li>Pemanas baterai untuk suhu rendah</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 5,12–33,28 kWh
Arus isi / pakai | Maks. 50 A
Siklus hidup | > 6000 siklus
Proteksi | IP65','assets/images/products/solax-t-bat-sys-hv-s2-5-1.webp','https://www.solaxpower.com/uploads/file/solax-t-bat-sys-hv-s2.5-datasheet-en.pdf',1,1,0,24),
(3,'SolaX T-BAT-SYS-HV-S3.6','solax-t-bat-sys-hv-s3-6','Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 7,37–47,92 kWh.','<p>Sistem baterai LFP tegangan tinggi yang dapat ditumpuk, 7,37–47,92 kWh.</p><ul><li>Modul dapat ditumpuk, plug and play</li><li>Pemadam aerosol di tiap modul</li><li>Diagnosis dan pembaruan jarak jauh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 7,37–47,92 kWh
Arus isi / pakai | Maks. 50 A
Siklus hidup | > 6000 siklus
Proteksi | IP65','assets/images/products/solax-t-bat-sys-hv-s3-6-1.webp','https://www.solaxpower.com/uploads/file/solax-t-bat-sys-hv-s3.6-datasheet-en.pdf',0,1,0,25),
(3,'SolaX T-BAT H 5.8 V3','solax-t-bat-h-5-8-v3','Baterai LFP tegangan tinggi 5,8–34,6 kWh untuk pemasangan lantai atau dinding.','<p>Baterai LFP tegangan tinggi 5,8–34,6 kWh untuk pemasangan lantai atau dinding.</p><ul><li>Dapat diperluas hingga 6 unit per klaster</li><li>Pemadam aerosol</li><li>Pemanas baterai dua tingkat (tipe H)</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 5,8–34,6 kWh
Depth of Discharge | 95%
Siklus hidup | > 6000 siklus
Proteksi | IP66','assets/images/products/solax-t-bat-h-5-8-v3-1.webp','https://www.solaxpower.com/uploads/file/solax-t-bat-sys-hv-5.8-t58-datasheet-en.pdf',0,1,0,26),
(3,'SolaX HS50E','solax-hs50e','Baterai LFP tegangan tinggi modular 5,1–30,7 kWh dengan pemantauan berbasis AI.','<p>Baterai LFP tegangan tinggi modular 5,1–30,7 kWh dengan pemantauan berbasis AI.</p><ul><li>Bekerja pada suhu -30 °C hingga 53 °C dengan pemanas</li><li>Pembaruan perangkat lunak OTA</li><li>Ekspansi modular</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 5,1–30,7 kWh
Arus isi / pakai | Maks. 50 A
Siklus hidup | > 6000 siklus
Proteksi | IP66','assets/images/products/solax-hs50e-1.webp','https://www.solaxpower.com/uploads/file/solax-hs50e-d-datasheet-en.pdf',0,1,0,27),
(3,'SolaX TSYS-HS51','solax-tsys-hs51','Sistem baterai LFP tegangan tinggi 10,2–66,5 kWh dengan arus hingga 70 A.','<p>Sistem baterai LFP tegangan tinggi 10,2–66,5 kWh dengan arus hingga 70 A.</p><ul><li>Ringkas dan dapat ditumpuk</li><li>Pemadam aerosol di tiap modul</li><li>Diagnosis dan pembaruan jarak jauh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan tinggi, LFP
Kapasitas | 10,2–66,5 kWh
Arus isi / pakai | Maks. 70 A
Siklus hidup | > 6000 siklus
Proteksi | IP66','assets/images/products/solax-tsys-hs51-1.webp','https://www.solaxpower.com/uploads/file/solax-tsys-hs51-datasheet-en.pdf',0,1,0,28),
(3,'SolaX HS160-PA','solax-hs160-pa','Sistem baterai tegangan tinggi 64–256 kWh untuk komersial dan industri.','<p>Sistem baterai tegangan tinggi 64–256 kWh untuk komersial dan industri.</p><ul><li>4–16 pack per klaster</li><li>Pemantauan suhu dan tegangan tiap sel</li><li>Manajemen baterai berbasis AI</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan tinggi (C&I)
Kapasitas | 64–256 kWh
Laju isi / pakai | 0,5C
Siklus hidup | > 8000 siklus','assets/images/products/solax-hs160-pa-1.webp','https://www.solaxpower.com/uploads/file/solax-hs160-pa-datasheet-en.pdf',0,1,0,29),
(3,'SolaX TB-HR140','solax-tb-hr140','Modul baterai LFP 14,3 kWh untuk kabinet penyimpanan energi komersial dan industri.','<p>Modul baterai LFP 14,3 kWh untuk kabinet penyimpanan energi komersial dan industri.</p><ul><li>Sel LFP 280 Ah</li><li>Komunikasi CAN ke PCS</li><li>Suhu kerja -20 °C hingga 53 °C</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Modul baterai LFP (C&I)
Kapasitas | 14,3 kWh
Tegangan nominal | 51,2 V
Laju isi / pakai | ≤ 0,5C
Berat | 115 kg
Proteksi | IP20','assets/images/products/solax-tb-hr140-1.webp','https://www.solaxpower.com/uploads/file/solax-tb-hr140-datasheet-en-v1.3-20240701.pdf',0,1,0,30),
(3,'SolaX T-BAT-SYS-LV D53','solax-t-bat-sys-lv-d53','Baterai LFP tegangan rendah untuk rumah, dapat diparalel hingga 16 unit.','<p>Baterai LFP tegangan rendah untuk rumah, dapat diparalel hingga 16 unit.</p><ul><li>Pemasangan lantai atau dinding</li><li>Arus puncak 200 A selama 10 detik</li><li>Diagnosis dan pembaruan jarak jauh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Arus puncak | 200 A (10 detik)
Siklus hidup | > 5000 siklus
Paralel | Hingga 16 unit
Proteksi | IP65','assets/images/products/solax-t-bat-sys-lv-d53-1.webp','https://www.solaxpower.com/uploads/file/solax-t-bat-sys-lv-d53-datasheet-en.pdf',0,1,0,31),
(3,'SolaX T-BAT-SYS-LV D150','solax-t-bat-sys-lv-d150','Baterai LFP tegangan rendah 15 kWh dengan arus puncak 310 A.','<p>Baterai LFP tegangan rendah 15 kWh dengan arus puncak 310 A.</p><ul><li>Arus puncak 310 A selama 10 detik</li><li>Dapat diparalel hingga 16 unit</li><li>Pemasangan cepat dengan desain modular</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 15 kWh (314 Ah)
Tegangan nominal | 48 V
Siklus hidup | > 6000 siklus
Paralel | Hingga 16 unit
Proteksi | IP65','assets/images/products/solax-t-bat-sys-lv-d150-1.webp','https://www.solaxpower.com/uploads/file/solax-t-bat-sys-lv-d150-datasheet-en.pdf',0,1,0,32),
(3,'SolaX LD5','solax-ld5','Baterai tegangan rendah 5,1 kWh berproteksi IP65, dapat diperluas hingga 81,9 kWh.','<p>Baterai tegangan rendah 5,1 kWh berproteksi IP65, dapat diperluas hingga 81,9 kWh.</p><ul><li>Daya puncak 10,2 kW selama 10 detik</li><li>Desain CTP yang hemat ruang</li><li>Dapat dipasang bersama LD51</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 5,1 kWh
Arus isi / pakai | Maks. 100 A / 135 A
Paralel | Hingga 16 unit
Proteksi | IP65','assets/images/products/solax-ld5-1.webp','https://www.solaxpower.com/uploads/file/solax-ld5-datasheet-en.pdf',1,1,0,33),
(3,'SolaX TSYS-LD51','solax-tsys-ld51','Baterai LFP tegangan rendah 5,1 kWh dengan layar sentuh LCD untuk pemasangan dalam ruangan.','<p>Baterai LFP tegangan rendah 5,1 kWh dengan layar sentuh LCD untuk pemasangan dalam ruangan.</p><ul><li>Pemasangan lantai, dinding, atau ditumpuk</li><li>Layar sentuh LCD</li><li>Dapat diperluas hingga 81,9 kWh</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 5,1 kWh
Arus isi / pakai | Maks. 100 A / 135 A
Siklus hidup | > 6000 siklus
Paralel | Hingga 16 unit
Proteksi | IP40','assets/images/products/solax-tsys-ld51-1.webp','https://www.solaxpower.com/uploads/file/solax-tsys-ld51-datasheet-en.pdf',0,1,0,34),
(3,'SolaX TSYS-LD117','solax-tsys-ld117','Baterai LFP tegangan rendah 11,7 kWh dengan arus isi dan pakai hingga 230 A.','<p>Baterai LFP tegangan rendah 11,7 kWh dengan arus isi dan pakai hingga 230 A.</p><ul><li>Dapat diperluas hingga 187,2 kWh</li><li>Layar sentuh LCD</li><li>Pemadam aerosol</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 11,7 kWh
Arus isi / pakai | Maks. 230 A
Siklus hidup | > 6000 siklus
Paralel | Hingga 16 unit
Proteksi | IP40','assets/images/products/solax-tsys-ld117-1.webp','https://www.solaxpower.com/uploads/file/solax-tsys-ld117-datasheet-en.pdf',0,1,0,35),
(3,'SolaX LD16','solax-ld16','Baterai tegangan rendah 16 kWh beroda dengan proteksi IP65, dapat diperluas hingga 256 kWh.','<p>Baterai tegangan rendah 16 kWh beroda dengan proteksi IP65, dapat diperluas hingga 256 kWh.</p><ul><li>Daya puncak 32,1 kW selama 3 detik</li><li>Pemadam aerosol dan detektor CO</li><li>Beroda sehingga mudah dipindahkan saat pemasangan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 16 kWh
Arus isi / pakai | Maks. 155 A / 210 A
Paralel | Hingga 16 unit
Proteksi | IP65','assets/images/products/solax-ld16-1.webp','https://www.solaxpower.com/uploads/file/solax-ld16-datasheet-en.pdf',0,1,0,36),
(3,'SolaX LD32','solax-ld32','Baterai tegangan rendah 32,1 kWh beroda, dapat diperluas hingga 513,6 kWh.','<p>Baterai tegangan rendah 32,1 kWh beroda, dapat diperluas hingga 513,6 kWh.</p><ul><li>Daya puncak 32,1 kW selama 3 detik</li><li>Pemadam aerosol dan detektor CO</li><li>Layar sentuh LCD</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | Baterai tegangan rendah, LFP
Kapasitas | 32,1 kWh
Arus isi / pakai | Maks. 210 A
Paralel | Hingga 16 unit','assets/images/products/solax-ld32-1.webp','https://www.solaxpower.com/uploads/file/solax-ld32-datasheet-en.pdf',0,1,0,37),
(7,'SolaX Smart EV Charger','solax-smart-ev-charger','Pengisi daya kendaraan listrik AC 7,2–22 kW yang dapat memanfaatkan kelebihan energi surya.','<p>Pengisi daya kendaraan listrik AC 7,2–22 kW yang dapat memanfaatkan kelebihan energi surya.</p><ul><li>Dapat memakai 100% energi hijau</li><li>Kontrol lewat aplikasi dan kartu RFID</li><li>Proteksi kebocoran arus 30 mA AC dan 6 mA DC</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | AC, satu / tiga fasa
Daya | 7,2 / 11 / 22 kW
Model | X1-EVC, X3-EVC
Pilihan outlet | Kabel dengan plug / soket
Pemasangan | Dalam & luar ruangan
Proteksi | IP65','assets/images/products/solax-smart-ev-charger-1.webp','https://www.solaxpower.com/uploads/file/solax-smart-ev-charger-datasheet-en.pdf',0,1,0,38),
(7,'SolaX Smart EV Charger G2','solax-smart-ev-charger-g2','Generasi kedua pengisi daya AC SolaX, dengan perpindahan otomatis satu dan tiga fasa.','<p>Generasi kedua pengisi daya AC SolaX, dengan perpindahan otomatis satu dan tiga fasa.</p><ul><li>Penyeimbangan beban dinamis</li><li>Autentikasi Plug & Charge, RFID, atau aplikasi</li><li>Mendukung OCPP 1.6J dan Modbus</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | AC, satu / tiga fasa
Model | X1-HAC-4 / X1-HAC-7 / X3-HAC-11 / X3-HAC-22
Daya | 1,4 hingga 22 kW (sesuai model)
Konektivitas | Wi-Fi, Ethernet, RS485, 4G (opsional)
Proteksi | IP65 (plug) / IP54 (soket)','assets/images/products/solax-smart-ev-charger-g2-1.webp','https://www.solaxpower.com/uploads/file/solax-ev-charger-g2-datasheet-en.pdf',1,1,0,39),
(7,'SolaX Smart EV Charger MAC Series','solax-smart-ev-charger-mac-series','Pengisi daya AC 22 kW dengan meter bersertifikat MID bawaan.','<p>Pengisi daya AC 22 kW dengan meter bersertifikat MID bawaan.</p><ul><li>Meter MID Kelas B terintegrasi</li><li>Plug & Charge (ISO 15118), RFID, dan aplikasi</li><li>Perpindahan otomatis satu dan tiga fasa</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | AC, satu / tiga fasa
Daya | 1,4–22 kW (dapat diatur)
Arus | 6–32 A
Protokol | OCPP 1.6J, Modbus TCP/RTU
Konektivitas | Wi-Fi, Bluetooth, Ethernet, RS485','assets/images/products/solax-smart-ev-charger-mac-series-1.webp','https://www.solaxpower.com/uploads/file/solax-smart-ev-charger-mac-series-datasheet-en.pdf',0,1,0,40),
(7,'SolaX Fast DC Charger','solax-fast-dc-charger','Pengisi daya cepat DC 120–360 kW dengan konektor CCS2 ganda untuk SPKLU dan armada.','<p>Pengisi daya cepat DC 120–360 kW dengan konektor CCS2 ganda untuk SPKLU dan armada.</p><ul><li>Layar LCD 12,1 inci</li><li>Pembagian daya cerdas antar kendaraan</li><li>Mendukung OCPP 1.6J</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi SolaX.</p>','Merek | SolaX Power
Tipe | DC fast charging
Daya | 120 / 180 / 240 / 300 / 360 kW
Tegangan output | 200–1000 V
Konektor | CCS2 ganda
Konektivitas | Ethernet, 4G, Wi-Fi
Proteksi | IP54','assets/images/products/solax-fast-dc-charger-1.webp','https://www.solaxpower.com/uploads/file/solax-fast-dc-charger-datasheet-en.pdf',1,1,0,41),
(1,'Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W','jinko-tiger-neo-5-0-48hl6m-db-485-510-w','Panel surya serba hitam 485–510 Wp dengan efisiensi hingga 25,52%, cocok untuk atap rumah yang luasnya terbatas.','<p>Panel surya serba hitam 485–510 Wp dengan efisiensi hingga 25,52%, cocok untuk atap rumah yang luasnya terbatas.</p><ul><li>Permukaan depan tanpa busbar, tampil hitam merata di atap</li><li>Koefisien suhu -0,24%/°C, daya lebih terjaga saat panas</li><li>Ringan untuk panel kaca ganda, hanya 22 kg</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Penggantian gratis bila daya di bawah 70% (syarat Jinko berlaku)','assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/6ad6f88a/JKM485-510T-48HL6M-DB-EN.pdf',1,1,0,42),
(1,'Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W','jinko-tiger-neo-3-0-66ql6-bdv-650-670-w','Panel surya bifacial 650–670 Wp untuk proyek komersial dan utilitas, dengan bifasialitas 85%.','<p>Panel surya bifacial 650–670 Wp untuk proyek komersial dan utilitas, dengan bifasialitas 85%.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Koefisien suhu -0,26%/°C</li><li>Kinerja baik pada cahaya rendah</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM650-670N-66QL6-BDV-F4-EN.pdf',1,1,0,43),
(1,'Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W','jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w','Panel surya bifacial 645–670 Wp untuk lokasi berdebu, dengan rangka khusus dan kaca yang lebih mudah bersih.','<p>Panel surya bifacial 645–670 Wp untuk lokasi berdebu, dengan rangka khusus dan kaca yang lebih mudah bersih.</p><ul><li>Rangka dan kaca dirancang mengurangi penumpukan debu</li><li>Bifasialitas 85%</li><li>Koefisien suhu -0,26%/°C</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM645-670N-66QL6-BDV-L-AntiDust-F1-EN.pdf',0,1,0,44),
(1,'Jinko Tiger Neo 3.0 Anti-Glare 66QL6-BDV 645–665 W','jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w','Panel surya bifacial 645–665 Wp dengan kaca antisilau untuk lokasi yang peka terhadap pantulan cahaya, seperti area bandara.','<p>Panel surya bifacial 645–665 Wp dengan kaca antisilau untuk lokasi yang peka terhadap pantulan cahaya, seperti area bandara.</p><ul><li>Kaca depan antisilau</li><li>Bifasialitas 85%</li><li>Koefisien suhu -0,26%/°C</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM645-665N-66QL6-BDV-AntiGlare-F1-EN.pdf',0,1,0,45),
(1,'Jinko Tiger Neo 3.0 Safety King 66QL6-BDX 645–670 W','jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w','Panel surya bifacial 645–670 Wp dengan ketahanan api Kelas A dan kaca lebih tebal, untuk atap komersial dan industri.','<p>Panel surya bifacial 645–670 Wp dengan ketahanan api Kelas A dan kaca lebih tebal, untuk atap komersial dan industri.</p><ul><li>Ketahanan api Kelas A</li><li>Beban statis hingga 7000 Pa di sisi depan</li><li>Lolos uji hujan es hingga diameter 55 mm (sudut uji tertentu)</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/6b29e482/JKM645-670N-66QL6-BDX-SafetyKing-F4-EN.pdf',0,1,0,46),
(1,'Jinko Tiger Neo 3.0 AIDC 66QL6-BDX 650–680 W','jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w','Panel surya bifacial 650–680 Wp yang dirancang untuk pusat data, dengan ketahanan api Kelas A.','<p>Panel surya bifacial 650–680 Wp yang dirancang untuk pusat data, dengan ketahanan api Kelas A.</p><ul><li>Efisiensi hingga 25,17%</li><li>Ketahanan api Kelas A</li><li>Dirancang untuk standar hujan es IEC 45 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM650-680N-66QL6-BDX-AIDC-EN.pdf',0,1,0,47),
(1,'Jinko Tiger Neo 3.0 54QL6-DV 525–545 W','jinko-tiger-neo-3-0-54ql6-dv-525-545-w','Panel surya kaca ganda 525–545 Wp berangka hitam untuk atap rumah dan bangunan usaha.','<p>Panel surya kaca ganda 525–545 Wp berangka hitam untuk atap rumah dan bangunan usaha.</p><ul><li>Efisiensi hingga 24,27%</li><li>Koefisien suhu -0,26%/°C</li><li>Garansi produk 15 tahun</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 15 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM525-545N-54QL6-DV-F1-EN.pdf',0,1,0,48),
(1,'Jinko Tiger Neo 66HL5-BDV 710–735 W','jinko-tiger-neo-66hl5-bdv-710-735-w','Panel surya bifacial 710–735 Wp berukuran besar untuk pembangkit skala utilitas.','<p>Panel surya bifacial 710–735 Wp berukuran besar untuk pembangkit skala utilitas.</p><ul><li>Daya per panel paling besar di jajaran Tiger Neo</li><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Teknologi sel N-type TOPCon</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM710-735N-66HL5-BDV-Z6-EN.pdf',0,1,0,49),
(1,'Jinko Tiger Neo 78HL4-BDV 625–650 W','jinko-tiger-neo-78hl4-bdv-625-650-w','Panel surya bifacial 625–650 Wp dengan 156 sel untuk pembangkit di lahan terbuka.','<p>Panel surya bifacial 625–650 Wp dengan 156 sel untuk pembangkit di lahan terbuka.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Teknologi sel N-type TOPCon</li><li>Kaca ganda 2,0 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM625-650N-78HL4-BDV-F10-EN.pdf',0,1,0,50),
(1,'Jinko Tiger Neo 66HL4M-BDV 625–650 W','jinko-tiger-neo-66hl4m-bdv-625-650-w','Panel surya bifacial 625–650 Wp untuk atap industri dan pembangkit di lahan terbuka.','<p>Panel surya bifacial 625–650 Wp untuk atap industri dan pembangkit di lahan terbuka.</p><ul><li>Efisiensi hingga 24,1%</li><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Kaca ganda 2,0 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM625-650N-66HL4M-BDV-Z4C3-EN.pdf',0,1,0,51),
(1,'Jinko Tiger Neo 66HL4M-BDV 605–630 W','jinko-tiger-neo-66hl4m-bdv-605-630-w','Panel surya bifacial 605–630 Wp untuk proyek komersial, industri, dan utilitas.','<p>Panel surya bifacial 605–630 Wp untuk proyek komersial, industri, dan utilitas.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Teknologi sel N-type TOPCon</li><li>Kaca ganda 2,0 mm</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM605-630N-66HL4M-BDV-F6-EN.pdf',0,1,0,52),
(1,'Jinko Tiger Neo 66HL4M-V 610–635 W','jinko-tiger-neo-66hl4m-v-610-635-w','Panel surya monofacial 610–635 Wp untuk atap komersial dan industri.','<p>Panel surya monofacial 610–635 Wp untuk atap komersial dan industri.</p><ul><li>Efisiensi hingga 23,51%</li><li>Lebih ringan dari versi kaca ganda, 28,2 kg</li><li>Teknologi sel N-type TOPCon</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-1.webp','https://www.jinkosolar.com/uploads/JKM610-635N-66HL4M-(V)-F2-EN.pdf',0,1,0,53),
(1,'Jinko Tiger Neo 72HL4-V 580–605 W','jinko-tiger-neo-72hl4-v-580-605-w','Panel surya monofacial 580–605 Wp dengan 144 sel untuk atap komersial dan industri.','<p>Panel surya monofacial 580–605 Wp dengan 144 sel untuk atap komersial dan industri.</p><ul><li>Efisiensi hingga 23,42%</li><li>Berat 27 kg, memudahkan pemasangan di atap</li><li>Teknologi sel N-type TOPCon</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 12 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM580-605N-72HL4-(V)-F8-EN.pdf',0,1,0,54),
(1,'Jinko Tiger Neo 54HL4M-BDV 495–520 W','jinko-tiger-neo-54hl4m-bdv-495-520-w','Panel surya bifacial 495–520 Wp berukuran ringkas untuk atap rumah dan bangunan usaha.','<p>Panel surya bifacial 495–520 Wp berukuran ringkas untuk atap rumah dan bangunan usaha.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Kaca ganda 2,0 mm</li><li>Garansi produk 15 tahun</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 15 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM495-520N-54HL4M-BDV-F2-EN.pdf',0,1,0,55),
(1,'Jinko Tiger Neo 48HL4M-BDV 445–470 W','jinko-tiger-neo-48hl4m-bdv-445-470-w','Panel surya bifacial 445–470 Wp berukuran ringkas untuk atap rumah, kanopi, dan carport.','<p>Panel surya bifacial 445–470 Wp berukuran ringkas untuk atap rumah, kanopi, dan carport.</p><ul><li>Menghasilkan energi dari sisi depan dan belakang</li><li>Beban statis hingga 6000 Pa di sisi depan</li><li>Garansi produk 15 tahun</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 15 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/JKM445-470N-48HL4M-BDV-Z2-EN.pdf',0,1,0,56),
(1,'Jinko Tiger Neo 48HL4M-DV 450–475 W','jinko-tiger-neo-48hl4m-dv-450-475-w','Panel surya kaca ganda 450–475 Wp berukuran ringkas untuk atap rumah.','<p>Panel surya kaca ganda 450–475 Wp berukuran ringkas untuk atap rumah.</p><ul><li>Efisiensi hingga 23,77%</li><li>Tahan kabut garam dan amonia</li><li>Beban statis hingga 6000 Pa di sisi depan</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 15 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/69a16bfd/JKM450-475N-48HL4M-DV-Z4-EN.pdf',0,1,0,57),
(1,'Jinko Tiger Neo 48HL4M-DB 450–475 W','jinko-tiger-neo-48hl4m-db-450-475-w','Panel surya serba hitam 450–475 Wp dengan garansi produk 25 tahun untuk atap rumah.','<p>Panel surya serba hitam 450–475 Wp dengan garansi produk 25 tahun untuk atap rumah.</p><ul><li>Tampilan serba hitam</li><li>Garansi produk 25 tahun</li><li>Tahan kabut garam dan amonia</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi Jinko.</p>','Merek | Jinko Solar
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
Garansi | Produk 25 tahun, daya linear 30 tahun','assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-1.webp','https://jinkosolarcdn.shwebspace.com/uploads/69a16c17/JKM450-475N-48HL4M-DB-Z3-EN.pdf',0,1,0,58);

INSERT INTO `product_images` (`product_id`,`image`,`caption`,`sort_order`) VALUES
(1,'assets/images/products/solax-x1-hybrid-g4-1.webp','SolaX X1-HYBRID G4',1),
(1,'assets/images/products/solax-x1-hybrid-g4-2.webp','SolaX X1-HYBRID G4',2),
(1,'assets/images/products/solax-x1-hybrid-g4-3.webp','SolaX X1-HYBRID G4',3),
(2,'assets/images/products/solax-x3-hybrid-g4-1.webp','SolaX X3-HYBRID G4',1),
(2,'assets/images/products/solax-x3-hybrid-g4-2.webp','SolaX X3-HYBRID G4',2),
(2,'assets/images/products/solax-x3-hybrid-g4-3.webp','SolaX X3-HYBRID G4',3),
(3,'assets/images/products/solax-x3-hyb-g4-pro-1.webp','SolaX X3-HYB-G4 PRO',1),
(3,'assets/images/products/solax-x3-hyb-g4-pro-2.webp','SolaX X3-HYB-G4 PRO',2),
(3,'assets/images/products/solax-x3-hyb-g4-pro-3.webp','SolaX X3-HYB-G4 PRO',3),
(3,'assets/images/products/solax-x3-hyb-g4-pro-4.webp','SolaX X3-HYB-G4 PRO',4),
(4,'assets/images/products/solax-x3-ultra-1.webp','SolaX X3-ULTRA',1),
(4,'assets/images/products/solax-x3-ultra-2.webp','SolaX X3-ULTRA',2),
(4,'assets/images/products/solax-x3-ultra-3.webp','SolaX X3-ULTRA',3),
(5,'assets/images/products/solax-x1-vast-1.webp','SolaX X1-VAST',1),
(5,'assets/images/products/solax-x1-vast-2.webp','SolaX X1-VAST',2),
(5,'assets/images/products/solax-x1-vast-3.webp','SolaX X1-VAST',3),
(5,'assets/images/products/solax-x1-vast-4.webp','SolaX X1-VAST',4),
(5,'assets/images/products/solax-x1-vast-5.webp','SolaX X1-VAST',5),
(6,'assets/images/products/solax-x1-hyb-lv-1.webp','SolaX X1-HYB-LV',1),
(6,'assets/images/products/solax-x1-hyb-lv-2.webp','SolaX X1-HYB-LV',2),
(6,'assets/images/products/solax-x1-hyb-lv-3.webp','SolaX X1-HYB-LV',3),
(7,'assets/images/products/solax-x1-lite-lv-1.webp','SolaX X1-LITE-LV',1),
(7,'assets/images/products/solax-x1-lite-lv-2.webp','SolaX X1-LITE-LV',2),
(7,'assets/images/products/solax-x1-lite-lv-3.webp','SolaX X1-LITE-LV',3),
(8,'assets/images/products/solax-x3-neo-lv-1.webp','SolaX X3-NEO-LV',1),
(8,'assets/images/products/solax-x3-neo-lv-2.webp','SolaX X3-NEO-LV',2),
(8,'assets/images/products/solax-x3-neo-lv-3.webp','SolaX X3-NEO-LV',3),
(9,'assets/images/products/solax-x3-aelio-1.webp','SolaX X3-AELIO',1),
(9,'assets/images/products/solax-x3-aelio-2.webp','SolaX X3-AELIO',2),
(9,'assets/images/products/solax-x3-aelio-3.webp','SolaX X3-AELIO',3),
(10,'assets/images/products/solax-og-series-1.webp','SolaX OG Series',1),
(10,'assets/images/products/solax-og-series-2.webp','SolaX OG Series',2),
(10,'assets/images/products/solax-og-series-3.webp','SolaX OG Series',3),
(11,'assets/images/products/solax-x1-mini-g4-1.webp','SolaX X1-MINI G4',1),
(11,'assets/images/products/solax-x1-mini-g4-2.webp','SolaX X1-MINI G4',2),
(11,'assets/images/products/solax-x1-mini-g4-3.webp','SolaX X1-MINI G4',3),
(12,'assets/images/products/solax-x1-boost-g4-1.webp','SolaX X1-BOOST G4',1),
(12,'assets/images/products/solax-x1-boost-g4-2.webp','SolaX X1-BOOST G4',2),
(12,'assets/images/products/solax-x1-boost-g4-3.webp','SolaX X1-BOOST G4',3),
(13,'assets/images/products/solax-x1-smart-g2-1.webp','SolaX X1-SMART G2',1),
(13,'assets/images/products/solax-x1-smart-g2-2.webp','SolaX X1-SMART G2',2),
(13,'assets/images/products/solax-x1-smart-g2-3.webp','SolaX X1-SMART G2',3),
(14,'assets/images/products/solax-x3-mic-g2-1.webp','SolaX X3-MIC G2',1),
(14,'assets/images/products/solax-x3-mic-g2-2.webp','SolaX X3-MIC G2',2),
(14,'assets/images/products/solax-x3-mic-g2-3.webp','SolaX X3-MIC G2',3),
(15,'assets/images/products/solax-x3-pro-g2-1.webp','SolaX X3-PRO G2',1),
(15,'assets/images/products/solax-x3-pro-g2-2.webp','SolaX X3-PRO G2',2),
(15,'assets/images/products/solax-x3-pro-g2-3.webp','SolaX X3-PRO G2',3),
(15,'assets/images/products/solax-x3-pro-g2-4.webp','SolaX X3-PRO G2',4),
(15,'assets/images/products/solax-x3-pro-g2-5.webp','SolaX X3-PRO G2',5),
(16,'assets/images/products/solax-x3-mega-g2-1.webp','SolaX X3-MEGA G2',1),
(16,'assets/images/products/solax-x3-mega-g2-2.webp','SolaX X3-MEGA G2',2),
(16,'assets/images/products/solax-x3-mega-g2-3.webp','SolaX X3-MEGA G2',3),
(17,'assets/images/products/solax-x3-forth-1.webp','SolaX X3-FORTH',1),
(17,'assets/images/products/solax-x3-forth-2.webp','SolaX X3-FORTH',2),
(17,'assets/images/products/solax-x3-forth-3.webp','SolaX X3-FORTH',3),
(18,'assets/images/products/solax-x3-forth-plus-1.webp','SolaX X3-FORTH PLUS',1),
(18,'assets/images/products/solax-x3-forth-plus-2.webp','SolaX X3-FORTH PLUS',2),
(18,'assets/images/products/solax-x3-forth-plus-3.webp','SolaX X3-FORTH PLUS',3),
(19,'assets/images/products/solax-forth-g3-1.webp','SolaX FORTH G3',1),
(19,'assets/images/products/solax-forth-g3-2.webp','SolaX FORTH G3',2),
(20,'assets/images/products/solax-x3-grand-hv-1.webp','SolaX X3-GRAND HV',1),
(20,'assets/images/products/solax-x3-grand-hv-2.webp','SolaX X3-GRAND HV',2),
(20,'assets/images/products/solax-x3-grand-hv-3.webp','SolaX X3-GRAND HV',3),
(21,'assets/images/products/solax-x1-micro-2-in-1-g2-1.webp','SolaX X1-Micro 2 in 1 G2',1),
(21,'assets/images/products/solax-x1-micro-2-in-1-g2-2.webp','SolaX X1-Micro 2 in 1 G2',2),
(22,'assets/images/products/solax-x1-micro-4-in-1-1.webp','SolaX X1-Micro 4 in 1',1),
(22,'assets/images/products/solax-x1-micro-4-in-1-2.webp','SolaX X1-Micro 4 in 1',2),
(22,'assets/images/products/solax-x1-micro-4-in-1-3.webp','SolaX X1-Micro 4 in 1',3),
(23,'assets/images/products/solax-x1-micro-4-in-1-g2-1.webp','SolaX X1-Micro 4 in 1 G2',1),
(23,'assets/images/products/solax-x1-micro-4-in-1-g2-2.webp','SolaX X1-Micro 4 in 1 G2',2),
(24,'assets/images/products/solax-t-bat-sys-hv-s2-5-1.webp','SolaX T-BAT-SYS-HV-S2.5',1),
(24,'assets/images/products/solax-t-bat-sys-hv-s2-5-2.webp','SolaX T-BAT-SYS-HV-S2.5',2),
(24,'assets/images/products/solax-t-bat-sys-hv-s2-5-3.webp','SolaX T-BAT-SYS-HV-S2.5',3),
(25,'assets/images/products/solax-t-bat-sys-hv-s3-6-1.webp','SolaX T-BAT-SYS-HV-S3.6',1),
(25,'assets/images/products/solax-t-bat-sys-hv-s3-6-2.webp','SolaX T-BAT-SYS-HV-S3.6',2),
(26,'assets/images/products/solax-t-bat-h-5-8-v3-1.webp','SolaX T-BAT H 5.8 V3',1),
(26,'assets/images/products/solax-t-bat-h-5-8-v3-2.webp','SolaX T-BAT H 5.8 V3',2),
(27,'assets/images/products/solax-hs50e-1.webp','SolaX HS50E',1),
(27,'assets/images/products/solax-hs50e-2.webp','SolaX HS50E',2),
(28,'assets/images/products/solax-tsys-hs51-1.webp','SolaX TSYS-HS51',1),
(28,'assets/images/products/solax-tsys-hs51-2.webp','SolaX TSYS-HS51',2),
(28,'assets/images/products/solax-tsys-hs51-3.webp','SolaX TSYS-HS51',3),
(28,'assets/images/products/solax-tsys-hs51-4.webp','SolaX TSYS-HS51',4),
(29,'assets/images/products/solax-hs160-pa-1.webp','SolaX HS160-PA',1),
(29,'assets/images/products/solax-hs160-pa-2.webp','SolaX HS160-PA',2),
(29,'assets/images/products/solax-hs160-pa-3.webp','SolaX HS160-PA',3),
(30,'assets/images/products/solax-tb-hr140-1.webp','SolaX TB-HR140',1),
(30,'assets/images/products/solax-tb-hr140-2.webp','SolaX TB-HR140',2),
(30,'assets/images/products/solax-tb-hr140-3.webp','SolaX TB-HR140',3),
(30,'assets/images/products/solax-tb-hr140-4.webp','SolaX TB-HR140',4),
(31,'assets/images/products/solax-t-bat-sys-lv-d53-1.webp','SolaX T-BAT-SYS-LV D53',1),
(31,'assets/images/products/solax-t-bat-sys-lv-d53-2.webp','SolaX T-BAT-SYS-LV D53',2),
(31,'assets/images/products/solax-t-bat-sys-lv-d53-3.webp','SolaX T-BAT-SYS-LV D53',3),
(32,'assets/images/products/solax-t-bat-sys-lv-d150-1.webp','SolaX T-BAT-SYS-LV D150',1),
(32,'assets/images/products/solax-t-bat-sys-lv-d150-2.webp','SolaX T-BAT-SYS-LV D150',2),
(33,'assets/images/products/solax-ld5-1.webp','SolaX LD5',1),
(33,'assets/images/products/solax-ld5-2.webp','SolaX LD5',2),
(33,'assets/images/products/solax-ld5-3.webp','SolaX LD5',3),
(33,'assets/images/products/solax-ld5-4.webp','SolaX LD5',4),
(34,'assets/images/products/solax-tsys-ld51-1.webp','SolaX TSYS-LD51',1),
(34,'assets/images/products/solax-tsys-ld51-2.webp','SolaX TSYS-LD51',2),
(34,'assets/images/products/solax-tsys-ld51-3.webp','SolaX TSYS-LD51',3),
(35,'assets/images/products/solax-tsys-ld117-1.webp','SolaX TSYS-LD117',1),
(35,'assets/images/products/solax-tsys-ld117-2.webp','SolaX TSYS-LD117',2),
(36,'assets/images/products/solax-ld16-1.webp','SolaX LD16',1),
(36,'assets/images/products/solax-ld16-2.webp','SolaX LD16',2),
(36,'assets/images/products/solax-ld16-3.webp','SolaX LD16',3),
(37,'assets/images/products/solax-ld32-1.webp','SolaX LD32',1),
(37,'assets/images/products/solax-ld32-2.webp','SolaX LD32',2),
(37,'assets/images/products/solax-ld32-3.webp','SolaX LD32',3),
(38,'assets/images/products/solax-smart-ev-charger-1.webp','SolaX Smart EV Charger',1),
(38,'assets/images/products/solax-smart-ev-charger-2.webp','SolaX Smart EV Charger',2),
(38,'assets/images/products/solax-smart-ev-charger-3.webp','SolaX Smart EV Charger',3),
(38,'assets/images/products/solax-smart-ev-charger-4.webp','SolaX Smart EV Charger',4),
(38,'assets/images/products/solax-smart-ev-charger-5.webp','SolaX Smart EV Charger',5),
(39,'assets/images/products/solax-smart-ev-charger-g2-1.webp','SolaX Smart EV Charger G2',1),
(39,'assets/images/products/solax-smart-ev-charger-g2-2.webp','SolaX Smart EV Charger G2',2),
(39,'assets/images/products/solax-smart-ev-charger-g2-3.webp','SolaX Smart EV Charger G2',3),
(39,'assets/images/products/solax-smart-ev-charger-g2-4.webp','SolaX Smart EV Charger G2',4),
(39,'assets/images/products/solax-smart-ev-charger-g2-5.webp','SolaX Smart EV Charger G2',5),
(39,'assets/images/products/solax-smart-ev-charger-g2-6.webp','SolaX Smart EV Charger G2',6),
(40,'assets/images/products/solax-smart-ev-charger-mac-series-1.webp','SolaX Smart EV Charger MAC Series',1),
(40,'assets/images/products/solax-smart-ev-charger-mac-series-2.webp','SolaX Smart EV Charger MAC Series',2),
(40,'assets/images/products/solax-smart-ev-charger-mac-series-3.webp','SolaX Smart EV Charger MAC Series',3),
(41,'assets/images/products/solax-fast-dc-charger-1.webp','SolaX Fast DC Charger',1),
(41,'assets/images/products/solax-fast-dc-charger-2.webp','SolaX Fast DC Charger',2),
(41,'assets/images/products/solax-fast-dc-charger-3.webp','SolaX Fast DC Charger',3),
(42,'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-1.webp','Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W',1),
(42,'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-2.webp','Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W',2),
(42,'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-3.webp','Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W',3),
(42,'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-4.webp','Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W',4),
(42,'assets/images/products/jinko-tiger-neo-5-0-48hl6m-db-485-510-w-5.webp','Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W',5),
(43,'assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-1.webp','Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W',1),
(43,'assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-2.webp','Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W',2),
(43,'assets/images/products/jinko-tiger-neo-3-0-66ql6-bdv-650-670-w-3.webp','Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W',3),
(44,'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-1.webp','Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W',1),
(44,'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-2.webp','Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W',2),
(44,'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-3.webp','Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W',3),
(44,'assets/images/products/jinko-tiger-neo-3-0-anti-dust-66ql6-bdv-l-645-670-w-4.webp','Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W',4),
(45,'assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-1.webp','Jinko Tiger Neo 3.0 Anti-Glare 66QL6-BDV 645–665 W',1),
(45,'assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-2.webp','Jinko Tiger Neo 3.0 Anti-Glare 66QL6-BDV 645–665 W',2),
(45,'assets/images/products/jinko-tiger-neo-3-0-anti-glare-66ql6-bdv-645-665-w-3.webp','Jinko Tiger Neo 3.0 Anti-Glare 66QL6-BDV 645–665 W',3),
(46,'assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-1.webp','Jinko Tiger Neo 3.0 Safety King 66QL6-BDX 645–670 W',1),
(46,'assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-2.webp','Jinko Tiger Neo 3.0 Safety King 66QL6-BDX 645–670 W',2),
(46,'assets/images/products/jinko-tiger-neo-3-0-safety-king-66ql6-bdx-645-670-w-3.webp','Jinko Tiger Neo 3.0 Safety King 66QL6-BDX 645–670 W',3),
(47,'assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-1.webp','Jinko Tiger Neo 3.0 AIDC 66QL6-BDX 650–680 W',1),
(47,'assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-2.webp','Jinko Tiger Neo 3.0 AIDC 66QL6-BDX 650–680 W',2),
(47,'assets/images/products/jinko-tiger-neo-3-0-aidc-66ql6-bdx-650-680-w-3.webp','Jinko Tiger Neo 3.0 AIDC 66QL6-BDX 650–680 W',3),
(48,'assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-1.webp','Jinko Tiger Neo 3.0 54QL6-DV 525–545 W',1),
(48,'assets/images/products/jinko-tiger-neo-3-0-54ql6-dv-525-545-w-2.webp','Jinko Tiger Neo 3.0 54QL6-DV 525–545 W',2),
(49,'assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-1.webp','Jinko Tiger Neo 66HL5-BDV 710–735 W',1),
(49,'assets/images/products/jinko-tiger-neo-66hl5-bdv-710-735-w-2.webp','Jinko Tiger Neo 66HL5-BDV 710–735 W',2),
(50,'assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-1.webp','Jinko Tiger Neo 78HL4-BDV 625–650 W',1),
(50,'assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-2.webp','Jinko Tiger Neo 78HL4-BDV 625–650 W',2),
(50,'assets/images/products/jinko-tiger-neo-78hl4-bdv-625-650-w-3.webp','Jinko Tiger Neo 78HL4-BDV 625–650 W',3),
(51,'assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-1.webp','Jinko Tiger Neo 66HL4M-BDV 625–650 W',1),
(51,'assets/images/products/jinko-tiger-neo-66hl4m-bdv-625-650-w-2.webp','Jinko Tiger Neo 66HL4M-BDV 625–650 W',2),
(52,'assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-1.webp','Jinko Tiger Neo 66HL4M-BDV 605–630 W',1),
(52,'assets/images/products/jinko-tiger-neo-66hl4m-bdv-605-630-w-2.webp','Jinko Tiger Neo 66HL4M-BDV 605–630 W',2),
(53,'assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-1.webp','Jinko Tiger Neo 66HL4M-V 610–635 W',1),
(53,'assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-2.webp','Jinko Tiger Neo 66HL4M-V 610–635 W',2),
(53,'assets/images/products/jinko-tiger-neo-66hl4m-v-610-635-w-3.webp','Jinko Tiger Neo 66HL4M-V 610–635 W',3),
(54,'assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-1.webp','Jinko Tiger Neo 72HL4-V 580–605 W',1),
(54,'assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-2.webp','Jinko Tiger Neo 72HL4-V 580–605 W',2),
(54,'assets/images/products/jinko-tiger-neo-72hl4-v-580-605-w-3.webp','Jinko Tiger Neo 72HL4-V 580–605 W',3),
(55,'assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-1.webp','Jinko Tiger Neo 54HL4M-BDV 495–520 W',1),
(55,'assets/images/products/jinko-tiger-neo-54hl4m-bdv-495-520-w-2.webp','Jinko Tiger Neo 54HL4M-BDV 495–520 W',2),
(56,'assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-1.webp','Jinko Tiger Neo 48HL4M-BDV 445–470 W',1),
(56,'assets/images/products/jinko-tiger-neo-48hl4m-bdv-445-470-w-2.webp','Jinko Tiger Neo 48HL4M-BDV 445–470 W',2),
(57,'assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-1.webp','Jinko Tiger Neo 48HL4M-DV 450–475 W',1),
(57,'assets/images/products/jinko-tiger-neo-48hl4m-dv-450-475-w-2.webp','Jinko Tiger Neo 48HL4M-DV 450–475 W',2),
(58,'assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-1.webp','Jinko Tiger Neo 48HL4M-DB 450–475 W',1),
(58,'assets/images/products/jinko-tiger-neo-48hl4m-db-450-475-w-2.webp','Jinko Tiger Neo 48HL4M-DB 450–475 W',2);

INSERT INTO `portfolio_categories` (`name`,`slug`,`sort_order`) VALUES
('Komersial & Industri','komersial-industri',1),
('Utilitas','utilitas',2),
('Residensial','residensial',3),
('Off-Grid & Hybrid','off-grid-hybrid',4),
('Energy Storage','energy-storage',5);

INSERT INTO `portfolios` (`category_id`,`title`,`slug`,`location`,`client`,`capacity`,`year`,`short_description`,`description`,`cover_image`,`is_featured`,`is_published`,`is_dummy`,`sort_order`) VALUES
(1,'Proyek PLTS Atap Komersial (Contoh)','proyek-plts-atap-komersial-contoh','Lokasi proyek (placeholder)',NULL,'XXX kWp','20XX','Instalasi PLTS atap pada bangunan komersial dengan sistem monitoring.','<p>Contoh studi kasus instalasi sistem tenaga surya atap pada gedung komersial. Proyek meliputi survei struktur, desain kelistrikan, pemasangan modul, hingga commissioning dan monitoring performa.</p><p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>','assets/images/placeholders/project-1.svg',1,1,1,1),
(2,'Solar Farm Skala Utilitas (Contoh)','solar-farm-skala-utilitas-contoh','Lokasi proyek (placeholder)',NULL,'XXX kWp','20XX','Pembangkit tenaga surya ground-mounted skala besar.','<p>Contoh proyek pembangkit tenaga surya ground-mounted yang mencakup rekayasa, pengadaan, konstruksi, dan interkoneksi ke jaringan.</p><p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>','assets/images/placeholders/project-2.svg',1,1,1,2),
(4,'Sistem Hybrid untuk Fasilitas Terpencil (Contoh)','sistem-hybrid-untuk-fasilitas-terpencil-contoh','Lokasi proyek (placeholder)',NULL,'XXX kWp','20XX','Sistem tenaga surya, baterai, dan cadangan untuk lokasi tanpa jaringan stabil.','<p>Contoh penerapan sistem off-grid/hybrid untuk fasilitas di lokasi terpencil dengan kebutuhan pasokan yang andal.</p><p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>','assets/images/placeholders/project-3.svg',1,1,1,3),
(3,'Instalasi Rooftop Residensial (Contoh)','instalasi-rooftop-residensial-contoh','Lokasi proyek (placeholder)',NULL,'XXX kWp','20XX','Sistem surya atap untuk rumah tinggal dengan desain rapi.','<p>Contoh instalasi PLTS atap pada hunian yang berfokus pada estetika, keselamatan, dan efisiensi penggunaan energi.</p><p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>','assets/images/placeholders/project-4.svg',1,1,1,4),
(5,'Sistem Penyimpanan Energi Baterai (Contoh)','sistem-penyimpanan-energi-baterai-contoh','Lokasi proyek (placeholder)',NULL,'XXX kWp','20XX','Instalasi baterai kontainer untuk penyimpanan energi skala komersial.','<p>Contoh proyek penyimpanan energi berbasis baterai yang terintegrasi dengan sistem tenaga surya untuk menjaga kontinuitas pasokan.</p><p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>','assets/images/placeholders/project-5.svg',0,1,1,5),
(1,'Retrofit & Monitoring Industri (Contoh)','retrofit-monitoring-industri-contoh','Lokasi proyek (placeholder)',NULL,'XXX kWp','20XX','Peningkatan sistem eksisting dengan monitoring performa terpadu.','<p>Contoh pekerjaan retrofit pada sistem tenaga surya eksisting yang dilengkapi platform monitoring untuk analisis performa.</p><p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>','assets/images/placeholders/project-6.svg',0,1,1,6);

INSERT INTO `portfolio_images` (`portfolio_id`,`image`,`caption`,`sort_order`) VALUES
(1,'assets/images/placeholders/project-gallery-1.svg',NULL,1),
(1,'assets/images/placeholders/project-gallery-2.svg',NULL,2),
(1,'assets/images/placeholders/project-gallery-3.svg',NULL,3),
(2,'assets/images/placeholders/project-gallery-2.svg',NULL,1),
(2,'assets/images/placeholders/project-gallery-3.svg',NULL,2),
(2,'assets/images/placeholders/project-gallery-4.svg',NULL,3),
(3,'assets/images/placeholders/project-gallery-3.svg',NULL,1),
(3,'assets/images/placeholders/project-gallery-4.svg',NULL,2),
(3,'assets/images/placeholders/project-gallery-1.svg',NULL,3),
(4,'assets/images/placeholders/project-gallery-4.svg',NULL,1),
(4,'assets/images/placeholders/project-gallery-1.svg',NULL,2),
(4,'assets/images/placeholders/project-gallery-2.svg',NULL,3),
(5,'assets/images/placeholders/project-gallery-1.svg',NULL,1),
(5,'assets/images/placeholders/project-gallery-2.svg',NULL,2),
(5,'assets/images/placeholders/project-gallery-3.svg',NULL,3),
(6,'assets/images/placeholders/project-gallery-2.svg',NULL,1),
(6,'assets/images/placeholders/project-gallery-3.svg',NULL,2),
(6,'assets/images/placeholders/project-gallery-4.svg',NULL,3);

INSERT INTO `blog_categories` (`name`,`slug`) VALUES
('Edukasi','edukasi'),
('Teknologi','teknologi'),
('Tips & Panduan','tips-panduan'),
('Industri','industri');

INSERT INTO `blog_posts` (`category_id`,`title`,`slug`,`excerpt`,`content`,`thumbnail`,`author`,`status`,`published_at`,`seo_title`,`seo_description`,`views`,`is_dummy`) VALUES
(1,'Mengenal Perbedaan Sistem Solar On-Grid, Off-Grid, dan Hybrid','mengenal-perbedaan-sistem-solar-on-grid-off-grid-dan-hybrid','Tiga konfigurasi utama sistem tenaga surya memiliki karakter dan kegunaan berbeda. Kenali perbedaannya sebelum menentukan pilihan.','<p>Memilih sistem tenaga surya dimulai dengan memahami tiga konfigurasi utama: on-grid, off-grid, dan hybrid. Masing-masing memiliki cara kerja, kelebihan, serta kebutuhan komponen yang berbeda.</p><h2>On-Grid</h2><p>Sistem on-grid terhubung langsung ke jaringan listrik. Listrik dari panel surya dipakai oleh beban, dan kekurangannya diambil dari jaringan. Konfigurasi ini tidak memerlukan baterai sehingga lebih sederhana.</p><h2>Off-Grid</h2><p>Sistem off-grid berdiri sendiri dan mengandalkan baterai untuk menyimpan energi. Cocok untuk lokasi yang belum terjangkau jaringan listrik atau memiliki pasokan yang tidak stabil.</p><h2>Hybrid</h2><p>Hybrid menggabungkan keduanya: terhubung ke jaringan sekaligus memiliki baterai sebagai cadangan. Pilihan ini memberi fleksibilitas dan keandalan lebih tinggi.</p><h2>Mana yang tepat?</h2><p>Jawabannya bergantung pada kebutuhan, kondisi lokasi, dan anggaran. Konsultasikan dengan tim teknis untuk mendapatkan rekomendasi yang sesuai.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-1.svg','Tim Elvara','published','2026-12-10 09:00:00',NULL,NULL,0,1),
(1,'Cara Membaca Datasheet Panel Surya dan Inverter','cara-membaca-datasheet-panel-surya-dan-inverter','Beberapa angka di datasheet menentukan cocok tidaknya panel dengan inverter. Ini yang perlu Anda lihat lebih dulu.','<p>Datasheet memuat banyak angka, tetapi hanya sebagian yang dipakai saat mencocokkan panel dengan inverter. Bagian berikut membahas yang paling sering dibutuhkan sebelum memesan barang.</p><h2>Di datasheet panel</h2><ul><li><strong>Pmax:</strong> daya maksimum panel dalam Wp, diukur pada kondisi uji standar (STC).</li><li><strong>Voc:</strong> tegangan saat panel tidak terhubung ke beban. Nilainya naik ketika suhu turun.</li><li><strong>Isc dan Imp:</strong> arus hubung singkat dan arus pada titik daya maksimum.</li><li><strong>Dimensi dan berat:</strong> dibutuhkan untuk menghitung dudukan dan pengiriman.</li></ul><h2>Di datasheet inverter</h2><ul><li><strong>Tegangan input DC maksimum:</strong> batas yang tidak boleh dilewati oleh total Voc satu string.</li><li><strong>Rentang MPPT:</strong> tegangan kerja string sebaiknya berada di dalam rentang ini.</li><li><strong>Arus input maksimum per MPPT:</strong> bandingkan dengan arus panel dan jumlah string paralel.</li></ul><h2>Contoh pengecekan</h2><p>Kalikan Voc panel dengan jumlah panel dalam satu string, lalu beri kelonggaran untuk suhu terendah di lokasi. Hasilnya harus tetap di bawah tegangan input DC maksimum inverter. Perhitungan akhir sebaiknya diperiksa oleh perancang sistem Anda.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-2.svg','Tim Elvara','published','2026-11-26 09:00:00',NULL,NULL,0,1),
(2,'Cara Kerja Baterai Penyimpanan Energi pada Sistem Tenaga Surya','cara-kerja-baterai-penyimpanan-energi-pada-sistem-tenaga-surya','Baterai memungkinkan energi surya digunakan di luar jam matahari. Pahami prinsip kerja dan komponen pendukungnya.','<p>Panel surya hanya menghasilkan listrik saat ada cahaya matahari. Baterai menyimpan kelebihan energi tersebut agar dapat dipakai malam hari atau saat terjadi gangguan jaringan.</p><h2>Komponen Utama</h2><p>Sistem penyimpanan energi umumnya terdiri dari modul baterai, Battery Management System (BMS) yang menjaga keamanan dan umur pakai, serta inverter yang mengatur aliran daya.</p><h2>Hal yang Perlu Diperhatikan</h2><ul><li>Kapasitas penyimpanan sesuai pola pemakaian.</li><li>Kompatibilitas dengan inverter.</li><li>Kondisi lingkungan dan ventilasi pemasangan.</li><li>Proteksi dan standar keselamatan.</li></ul><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-3.svg','Tim Elvara','published','2026-11-12 09:00:00',NULL,NULL,0,1),
(3,'Panduan Perawatan Panel Surya agar Performa Tetap Optimal','panduan-perawatan-panel-surya-agar-performa-tetap-optimal','Perawatan rutin sederhana membantu menjaga produksi energi dan memperpanjang usia sistem.','<p>Sistem tenaga surya relatif minim perawatan, namun inspeksi dan pembersihan berkala tetap penting untuk menjaga performa.</p><h2>Pembersihan</h2><p>Debu, kotoran burung, dan dedaunan dapat menghalangi cahaya. Bersihkan dengan air bersih dan alat lembut sesuai petunjuk, serta hindari bahan abrasif.</p><h2>Inspeksi</h2><p>Periksa kondisi kabel, konektor, struktur dudukan, dan inverter secara berkala. Perhatikan jika produksi energi menurun tanpa sebab yang jelas.</p><h2>Keselamatan</h2><p>Pekerjaan di atap dan kelistrikan sebaiknya dilakukan oleh teknisi yang kompeten dengan perlengkapan keselamatan yang sesuai.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-4.svg','Tim Elvara','published','2026-10-29 09:00:00',NULL,NULL,0,1),
(3,'Langkah Menghitung Kebutuhan Energi Sebelum Memasang PLTS','langkah-menghitung-kebutuhan-energi-sebelum-memasang-plts','Perencanaan yang baik dimulai dari memahami pola konsumsi listrik Anda. Berikut langkah dasarnya.','<p>Sebelum menentukan kapasitas sistem, langkah pertama adalah memahami berapa banyak dan kapan listrik Anda digunakan.</p><h2>1. Kumpulkan Data Pemakaian</h2><p>Gunakan tagihan listrik beberapa bulan terakhir untuk melihat rata-rata dan pola konsumsi.</p><h2>2. Identifikasi Beban</h2><p>Catat peralatan utama beserta jam pemakaiannya, terutama beban yang berjalan pada siang hari.</p><h2>3. Evaluasi Lokasi</h2><p>Periksa luas dan orientasi atap atau lahan, bayangan, serta kondisi struktur.</p><h2>4. Tentukan Tujuan</h2><p>Apakah ingin menekan biaya, memiliki cadangan daya, atau mandiri energi? Tujuan menentukan konfigurasi yang tepat.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-5.svg','Tim Elvara','published','2026-10-15 09:00:00',NULL,NULL,0,1),
(4,'Mengapa Transisi ke Energi Terbarukan Semakin Relevan bagi Bisnis','mengapa-transisi-ke-energi-terbarukan-semakin-relevan-bagi-bisnis','Energi terbarukan bukan hanya soal lingkungan, tetapi juga efisiensi biaya dan ketahanan operasional.','<p>Semakin banyak bisnis mempertimbangkan energi terbarukan sebagai bagian dari strategi jangka panjang. Alasannya beragam, mulai dari pengendalian biaya energi hingga komitmen keberlanjutan.</p><h2>Pengendalian Biaya</h2><p>Dengan memproduksi sebagian listrik sendiri, perusahaan dapat lebih terukur dalam merencanakan biaya energi.</p><h2>Ketahanan Operasional</h2><p>Kombinasi tenaga surya dan penyimpanan energi dapat membantu menjaga kontinuitas operasional saat terjadi gangguan.</p><h2>Citra dan Keberlanjutan</h2><p>Penggunaan energi bersih mendukung target keberlanjutan dan membangun kepercayaan pemangku kepentingan.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-6.svg','Tim Elvara','published','2026-10-01 09:00:00',NULL,NULL,0,1);

COMMIT;
