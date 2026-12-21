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
('whatsapp_message','Halo Elvara, saya ingin berkonsultasi mengenai solusi energi terbarukan.','contact'),
('hours','08.00 - 17.00','contact'),
('maps_embed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1979!2d112.64561!3d-7.2789576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fd760fb90039%3A0x8e6462e67e034fa5!2sPT%20Hexa%20Multi%20Energi!5e0!3m2!1sid!2sid','contact'),
('facebook','','social'),
('instagram','','social'),
('linkedin','','social'),
('youtube','','social'),
('twitter','','social'),
('tiktok','','social'),
('footer_description','Elvara menghadirkan solusi energi terbarukan yang inovatif dan andal untuk masa depan yang lebih bersih, cerdas, dan berkelanjutan.','footer'),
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
('hero_eyebrow','Renewable Energy Solution','home'),
('hero_headline','Powering a Sustainable Future','home'),
('hero_subheadline','Delivering innovative renewable energy solutions for a smarter, cleaner, and more sustainable tomorrow.','home'),
('hero_cta_primary','Konsultasi Sekarang','home'),
('hero_cta_secondary','Jelajahi Solusi Kami','home'),
('hero_image','assets/images/placeholders/hero-solar-farm.svg','home'),
('cta_headline','Let''s Build a Sustainable Future Together.','home'),
('cta_text','Diskusikan kebutuhan energi Anda bersama tim Elvara. Kami siap membantu merancang solusi tenaga surya yang tepat untuk rumah, bisnis, dan industri.','home'),
('cta_image','assets/images/placeholders/cta-bg.svg','home'),
('stats_is_placeholder','1','home'),
('show_dummy_labels','1','home'),
('banner_about','assets/images/placeholders/banner-farm-dusk.svg','banner'),
('banner_services','assets/images/placeholders/banner-farm-day.svg','banner'),
('banner_products','assets/images/placeholders/banner-building.svg','banner'),
('banner_portfolio','assets/images/placeholders/banner-farm-dusk.svg','banner'),
('banner_blog','assets/images/placeholders/banner-farm-day.svg','banner'),
('banner_contact','assets/images/placeholders/banner-building.svg','banner'),
('default_meta_title','Elvara — Renewable Energy Solution','seo'),
('default_meta_description','Elvara menyediakan solusi energi terbarukan dan tenaga surya: konsultasi, engineering, pengadaan, instalasi, hingga pemeliharaan sistem PLTS untuk rumah, bisnis, dan industri.','seo'),
('og_image','assets/images/brand/og-default.jpg','seo');

INSERT INTO `company_profile` (`section_key`,`title`,`subtitle`,`content`,`image`,`image_secondary`,`items`) VALUES
('home_intro','Energi bersih yang dirancang untuk bertahan lama','Tentang Elvara','<p>Elvara adalah penyedia solusi energi terbarukan yang berfokus pada sistem tenaga surya. Kami mendampingi pelanggan mulai dari analisis kebutuhan, perancangan, pengadaan, instalasi, hingga pemeliharaan, agar setiap sistem bekerja andal dan memberi manfaat jangka panjang.</p><p>Dengan pendekatan engineering yang terukur dan komunikasi yang transparan, kami membantu rumah tangga, bisnis, dan industri melangkah ke energi yang lebih bersih dan efisien.</p>','assets/images/placeholders/about-rooftop.svg','assets/images/placeholders/about-farm.svg','Perencanaan Terukur | Setiap sistem dirancang berdasarkan analisis kebutuhan energi dan kondisi lokasi. | target
Kualitas Terjaga | Pemilihan komponen dan pekerjaan instalasi mengikuti standar teknis yang disepakati. | shield
Dukungan Berkelanjutan | Pemeliharaan dan monitoring untuk menjaga performa sistem dalam jangka panjang. | wrench'),
('about_overview','Mitra energi terbarukan dengan fokus pada solusi tenaga surya','Company Overview','<p>Elvara hadir untuk mempercepat adopsi energi terbarukan melalui solusi yang praktis, terukur, dan dapat dipertanggungjawabkan. Kami memadukan pemahaman teknis, perencanaan yang matang, dan pelaksanaan di lapangan yang rapi.</p><p>Layanan kami mencakup sistem Solar PV, on-grid, off-grid, hybrid, penyimpanan energi, hingga konsultasi dan dukungan teknis. Setiap proyek diperlakukan unik: kami mulai dari memahami kebutuhan Anda, bukan dari produk yang tersedia.</p><p><em>Catatan admin: teks ini adalah contoh. Silakan ubah melalui menu Tentang Kami.</em></p>','assets/images/placeholders/about-engineering.svg','assets/images/placeholders/about-farm.svg',''),
('vision','Visi','','Menjadi mitra tepercaya dalam transisi energi bersih melalui solusi energi terbarukan yang inovatif, andal, dan berdampak berkelanjutan.',NULL,NULL,''),
('mission','Misi','','',NULL,NULL,'Solusi yang Tepat Guna | Merancang sistem energi terbarukan yang sesuai kebutuhan dan kondisi pelanggan.
Engineering Berkualitas | Menerapkan standar teknis yang baik pada setiap tahap perencanaan hingga pelaksanaan.
Dampak Berkelanjutan | Mendorong penggunaan energi bersih yang berkontribusi pada lingkungan dan efisiensi biaya.
Hubungan Jangka Panjang | Membangun kepercayaan melalui komunikasi terbuka dan dukungan purna instalasi.'),
('core_values','Nilai-Nilai Inti','Core Values','Prinsip yang memandu cara kami bekerja bersama pelanggan dan mitra.',NULL,NULL,'Integritas | Jujur dalam rekomendasi, transparan dalam proses, dan konsisten pada komitmen. | shield
Inovasi | Terus mencari pendekatan dan teknologi yang meningkatkan efisiensi dan performa. | zap
Kualitas | Mengutamakan ketelitian pada desain, material, dan pelaksanaan. | award
Keberlanjutan | Memilih solusi yang baik bagi pelanggan hari ini dan lingkungan di masa depan. | leaf
Kolaborasi | Bekerja berdampingan dengan pelanggan dan mitra untuk hasil terbaik. | users'),
('commitment','Komitmen kami dalam setiap proyek','Company Commitment','<p>Kami berkomitmen menghadirkan sistem energi terbarukan yang aman, efisien, dan dapat diandalkan, serta mendampingi pelanggan di setiap tahap perjalanannya.</p>','assets/images/placeholders/banner-farm-dusk.svg',NULL,'Keselamatan Kerja | Mengutamakan keselamatan dalam setiap pekerjaan lapangan.
Transparansi | Informasi yang jelas mengenai lingkup, proses, dan hasil pekerjaan.
Ketepatan Komunikasi | Pembaruan progres yang terbuka kepada pelanggan.
Tanggung Jawab Lingkungan | Pemilihan solusi dan praktik kerja yang peduli lingkungan.'),
('why_elvara','Mengapa memilih Elvara','Why Elvara','Lima alasan mengapa pelanggan mempercayakan kebutuhan energi terbarukan mereka kepada kami.','assets/images/placeholders/about-engineering.svg',NULL,'Innovative Solutions | Pendekatan desain modern yang memanfaatkan teknologi surya dan penyimpanan energi terkini. | zap
Professional Engineering | Perancangan dan pelaksanaan oleh tim yang memahami aspek teknis dan keselamatan kelistrikan. | compass
Quality & Reliability | Fokus pada komponen, instalasi, dan pengujian yang menjaga sistem tetap andal. | shield
Sustainable Impact | Setiap sistem dirancang untuk mengurangi jejak karbon dan biaya energi jangka panjang. | leaf
Integrated Energy Solutions | Dari konsultasi, EPC, hingga pemeliharaan dalam satu mitra terintegrasi. | layers'),
('stats','Elvara dalam angka','Company Highlights','',NULL,NULL,'Total Project | 150 | +
Installed Capacity | 25 | MWp
Client Satisfaction | 98 | %
Renewable Energy Solutions | 8 | ');

INSERT INTO `service_categories` (`name`,`slug`,`sort_order`) VALUES
('Sistem Tenaga Surya','sistem-tenaga-surya',1),
('Rekayasa & Konstruksi','rekayasa-konstruksi',2),
('Penyimpanan & Hybrid','penyimpanan-hybrid',3),
('Konsultasi & Dukungan','konsultasi-dukungan',4);

INSERT INTO `services` (`category_id`,`title`,`slug`,`icon`,`short_description`,`description`,`image`,`benefits`,`process`,`seo_title`,`seo_description`,`sort_order`,`is_active`,`is_dummy`) VALUES
(1,'Solar PV System','solar-pv-system','sun','Perancangan dan pemasangan sistem fotovoltaik untuk rumah, bisnis, dan industri dengan konfigurasi yang disesuaikan kebutuhan energi dan karakter lokasi.','<p>Sistem Solar PV mengubah cahaya matahari menjadi listrik melalui modul surya, inverter, dan sistem proteksi yang terintegrasi. Elvara membantu Anda menentukan kapasitas, tata letak, serta komponen yang sesuai dengan profil beban dan kondisi atap atau lahan.</p><p>Setiap proyek dimulai dari survei dan analisis kebutuhan, dilanjutkan desain teknis, pemasangan, hingga uji fungsi sebelum sistem diserahterimakan.</p>','assets/images/placeholders/service-solar-pv.svg','Desain disesuaikan dengan profil konsumsi energi
Pemilihan komponen sesuai kebutuhan dan anggaran
Instalasi rapi dengan proteksi kelistrikan yang memadai
Pemantauan produksi energi untuk transparansi performa
Mengurangi ketergantungan pada energi konvensional','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,1,1,1),
(2,'Engineering, Procurement & Construction (EPC)','engineering-procurement-construction-epc','compass','Layanan terintegrasi dari rekayasa, pengadaan, hingga konstruksi proyek PLTS dalam satu tanggung jawab pelaksanaan.','<p>Melalui skema EPC, Elvara menangani seluruh rangkaian proyek: studi teknis dan desain rekayasa, pengadaan material dan peralatan, hingga konstruksi dan commissioning. Pelanggan memiliki satu mitra yang bertanggung jawab atas keseluruhan hasil.</p><p>Pendekatan ini membantu menjaga kualitas, jadwal, dan koordinasi antar disiplin pekerjaan tetap terkendali.</p>','assets/images/placeholders/service-epc.svg','Satu mitra untuk seluruh tahapan proyek
Koordinasi desain, pengadaan, dan konstruksi yang terpadu
Kontrol kualitas dan jadwal yang lebih terukur
Dokumentasi teknis yang lengkap
Pelaporan progres yang transparan','Studi & Basic Design | Kajian kelayakan teknis dan konsep desain.
Detail Engineering | Gambar kerja, perhitungan, dan spesifikasi teknis.
Procurement | Pengadaan material dan peralatan sesuai spesifikasi.
Konstruksi | Pelaksanaan pekerjaan sipil, mekanikal, dan kelistrikan.
Commissioning & Handover | Pengujian, uji kinerja, dan serah terima proyek.',NULL,NULL,2,1,1),
(1,'On-Grid Solar System','on-grid-solar-system','grid','Sistem tenaga surya yang terhubung dengan jaringan listrik untuk menekan biaya energi tanpa memerlukan baterai.','<p>Sistem on-grid bekerja berdampingan dengan jaringan listrik. Listrik dari panel surya dipakai langsung oleh beban, sementara kekurangan daya tetap dipenuhi dari jaringan. Konfigurasi ini sederhana, efisien, dan umum digunakan untuk bangunan komersial maupun rumah tinggal.</p><p>Elvara membantu menyesuaikan desain dengan ketentuan interkoneksi yang berlaku di wilayah Anda.</p>','assets/images/placeholders/service-on-grid.svg','Biaya awal relatif lebih ringan karena tanpa baterai
Operasional sederhana dan perawatan minimal
Memaksimalkan pemanfaatan energi siang hari
Cocok untuk atap bangunan komersial dan residensial
Dapat dikembangkan menjadi hybrid di kemudian hari','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,3,1,1),
(1,'Off-Grid Solar System','off-grid-solar-system','home','Sistem tenaga surya mandiri dengan penyimpanan baterai untuk lokasi tanpa jaringan listrik atau dengan jaringan yang tidak stabil.','<p>Sistem off-grid berdiri sendiri: panel surya menghasilkan listrik, baterai menyimpannya, dan inverter menyalurkannya ke beban. Solusi ini cocok untuk lokasi terpencil, fasilitas lapangan, dan area yang belum terjangkau jaringan listrik.</p><p>Kami merancang kapasitas panel dan baterai berdasarkan pola pemakaian agar pasokan tetap terjaga.</p>','assets/images/placeholders/service-off-grid.svg','Pasokan listrik mandiri di lokasi tanpa jaringan
Kapasitas dirancang sesuai pola pemakaian
Cocok untuk fasilitas terpencil dan kebutuhan darurat
Mengurangi ketergantungan pada genset
Sistem modular dan dapat diperluas','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,4,1,1),
(3,'Hybrid Solar System','hybrid-solar-system','layers','Kombinasi tenaga surya, baterai, dan jaringan listrik untuk pasokan yang lebih andal dan fleksibel.','<p>Sistem hybrid memadukan keunggulan on-grid dan off-grid. Energi surya dimanfaatkan secara maksimal, kelebihannya disimpan di baterai, dan jaringan listrik atau genset menjadi cadangan saat diperlukan.</p><p>Solusi ini ideal bagi pelanggan yang membutuhkan keandalan pasokan sekaligus efisiensi biaya energi.</p>','assets/images/placeholders/service-hybrid.svg','Cadangan daya saat gangguan jaringan
Pemanfaatan energi surya yang lebih optimal
Fleksibel untuk berbagai skenario beban
Dapat diintegrasikan dengan sistem monitoring
Siap dikembangkan seiring kebutuhan','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,5,1,1),
(3,'Energy Storage Solution','energy-storage-solution','battery','Sistem penyimpanan energi berbasis baterai untuk menjaga kontinuitas pasokan dan mengoptimalkan penggunaan energi.','<p>Penyimpanan energi memungkinkan listrik yang dihasilkan pada siang hari digunakan kapan pun dibutuhkan. Elvara merancang solusi baterai yang terintegrasi dengan sistem surya, lengkap dengan manajemen baterai dan proteksi.</p><p>Tersedia konfigurasi untuk kebutuhan residensial hingga komersial dan industri.</p>','assets/images/placeholders/service-storage.svg','Menyimpan kelebihan energi surya untuk dipakai malam hari
Membantu menjaga kontinuitas operasional
Integrasi dengan sistem on-grid, off-grid, maupun hybrid
Dilengkapi sistem manajemen baterai dan proteksi
Kapasitas dapat disesuaikan dan diperluas','Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.
Desain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.
Pelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.
Uji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.
Dukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.',NULL,NULL,6,1,1),
(4,'Renewable Energy Consulting','renewable-energy-consulting','target','Konsultasi teknis dan studi kelayakan untuk menentukan strategi energi terbarukan yang paling tepat bagi Anda.','<p>Sebelum berinvestasi, penting memahami potensi, kebutuhan, dan opsi yang tersedia. Tim kami membantu melakukan analisis konsumsi energi, studi kelayakan teknis, serta menyusun rekomendasi sistem yang realistis.</p><p>Hasilnya adalah peta jalan yang jelas, sehingga keputusan Anda berbasis data.</p>','assets/images/placeholders/service-consulting.svg','Analisis kebutuhan dan profil konsumsi energi
Studi kelayakan teknis
Rekomendasi konfigurasi sistem yang realistis
Perbandingan skenario solusi
Pendampingan hingga tahap implementasi','Pengumpulan Data | Profil beban, tagihan, dan kondisi lokasi.
Analisis | Evaluasi potensi dan skenario sistem.
Rekomendasi | Konsep solusi, estimasi, dan prioritas.
Presentasi | Pemaparan hasil dan diskusi bersama Anda.
Tindak Lanjut | Pendampingan menuju implementasi.',NULL,NULL,7,1,1),
(4,'Maintenance & Technical Support','maintenance-technical-support','wrench','Pemeliharaan berkala dan dukungan teknis agar sistem tenaga surya tetap bekerja optimal dalam jangka panjang.','<p>Sistem tenaga surya yang terawat akan bekerja lebih efisien dan tahan lama. Layanan pemeliharaan kami mencakup inspeksi rutin, pembersihan panel, pengecekan kelistrikan, serta analisis performa.</p><p>Jika terjadi kendala, tim dukungan teknis siap membantu proses diagnosis dan perbaikan.</p>','assets/images/placeholders/service-maintenance.svg','Inspeksi dan pembersihan terjadwal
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
('Solar Accessories','solar-accessories','Struktur dudukan, kabel, dan konektor.','tool',4),
('Monitoring System','monitoring-system','Pemantauan produksi dan konsumsi energi.','activity',5),
('Electrical Components','electrical-components','Proteksi dan distribusi kelistrikan.','zap',6);

INSERT INTO `products` (`category_id`,`name`,`slug`,`short_description`,`description`,`specifications`,`image`,`is_featured`,`is_active`,`is_dummy`,`sort_order`) VALUES
(1,'Modul Surya Monocrystalline','modul-surya-monocrystalline','Modul fotovoltaik monocrystalline untuk instalasi atap maupun ground-mounted.','<p>Modul surya monocrystalline dikenal efisien dan cocok untuk lahan atau atap dengan ruang terbatas. Elvara membantu memilih kelas daya dan konfigurasi yang sesuai dengan desain sistem Anda.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Teknologi Sel | Monocrystalline
Aplikasi | Residensial, komersial, industri
Daya & Dimensi | Sesuai datasheet produk
Garansi | Sesuai ketentuan produsen','assets/images/placeholders/product-panel-mono.svg',1,1,1,1),
(1,'Modul Surya Bifacial','modul-surya-bifacial','Modul bifacial yang menangkap cahaya dari dua sisi untuk potensi produksi energi lebih tinggi.','<p>Modul bifacial memanfaatkan pantulan cahaya pada sisi belakang sehingga cocok untuk instalasi ground-mounted atau atap datar dengan permukaan reflektif.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Teknologi Sel | Bifacial
Aplikasi | Solar farm, atap datar
Daya & Dimensi | Sesuai datasheet produk
Garansi | Sesuai ketentuan produsen','assets/images/placeholders/product-panel-bifacial.svg',1,1,1,2),
(2,'Solar Inverter On-Grid','solar-inverter-on-grid','Inverter string untuk sistem on-grid dengan monitoring performa.','<p>Inverter on-grid mengubah arus searah dari panel surya menjadi arus bolak-balik yang tersinkron dengan jaringan listrik. Dilengkapi proteksi dan antarmuka monitoring.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Tipe | String inverter on-grid
Aplikasi | Komersial, residensial
Kapasitas | Sesuai datasheet produk
Komunikasi | Monitoring jarak jauh','assets/images/placeholders/product-inverter-string.svg',1,1,1,3),
(2,'Hybrid Inverter','hybrid-inverter','Inverter hybrid yang mengelola panel surya, baterai, dan jaringan listrik dalam satu perangkat.','<p>Hybrid inverter memudahkan integrasi tenaga surya dengan baterai dan jaringan listrik, lengkap dengan fitur cadangan daya saat gangguan.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Tipe | Hybrid inverter
Aplikasi | Hybrid, backup daya
Kapasitas | Sesuai datasheet produk
Komunikasi | Monitoring jarak jauh','assets/images/placeholders/product-inverter-hybrid.svg',1,1,1,4),
(3,'Battery Energy Storage Rack','battery-energy-storage-rack','Rak baterai modular untuk penyimpanan energi skala komersial dan industri.','<p>Sistem baterai berformat rak yang mudah diperluas, dilengkapi manajemen baterai (BMS) untuk menjaga keamanan dan performa.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Format | Rack modular
Aplikasi | Komersial, industri
Kapasitas | Sesuai datasheet produk
Proteksi | Battery Management System (BMS)','assets/images/placeholders/product-battery-rack.svg',1,1,1,5),
(3,'Home Battery Storage','home-battery-storage','Baterai penyimpanan berformat dinding untuk rumah tinggal dan bangunan kecil.','<p>Baterai ringkas yang dapat dipasang di dinding dan terintegrasi dengan inverter hybrid untuk cadangan daya serta optimalisasi energi surya.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Format | Wall-mounted
Aplikasi | Residensial, bangunan kecil
Kapasitas | Sesuai datasheet produk
Proteksi | Battery Management System (BMS)','assets/images/placeholders/product-battery-home.svg',1,1,1,6),
(4,'Mounting Structure Atap','mounting-structure-atap','Struktur dudukan modul surya dari aluminium untuk berbagai jenis atap.','<p>Rangka dan rel pemasangan dengan klem yang dirancang agar kokoh, tahan cuaca, dan mudah dipasang pada beragam tipe atap.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Material | Aluminium & stainless steel
Aplikasi | Atap genteng, metal, beton
Beban Rancang | Sesuai datasheet produk
Komponen | Rel, klem, braket','assets/images/placeholders/product-mounting.svg',1,1,1,7),
(4,'Kabel & Konektor Surya','kabel-konektor-surya','Kabel DC dan konektor khusus sistem tenaga surya.','<p>Kabel dan konektor yang dirancang untuk aplikasi fotovoltaik di luar ruangan, tahan paparan sinar matahari dan cuaca.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Jenis | Kabel DC & konektor
Aplikasi | Interkoneksi modul dan inverter
Spesifikasi | Sesuai datasheet produk
Ketahanan | Penggunaan luar ruangan','assets/images/placeholders/product-cables.svg',1,1,1,8),
(5,'Monitoring System Berbasis Web','monitoring-system-berbasis-web','Platform pemantauan produksi energi dan status sistem secara real-time.','<p>Dasbor pemantauan yang menampilkan produksi, konsumsi, dan status peralatan sehingga performa sistem mudah dievaluasi dari mana saja.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Tipe | Monitoring berbasis web/aplikasi
Data | Produksi, konsumsi, status perangkat
Kompatibilitas | Sesuai datasheet produk
Akses | Web & mobile','assets/images/placeholders/product-monitoring.svg',0,1,1,9),
(5,'Smart Energy Meter','smart-energy-meter','Meter energi cerdas untuk mengukur dan merekam penggunaan listrik.','<p>Meter digital untuk memantau pemakaian energi dan mendukung analisis efisiensi bersama sistem monitoring.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Tipe | Meter energi digital
Fungsi | Pengukuran & pencatatan kWh
Komunikasi | Sesuai datasheet produk
Aplikasi | Residensial, komersial','assets/images/placeholders/product-meter.svg',0,1,1,10),
(6,'Combiner Box & Proteksi DC','combiner-box-proteksi-dc','Kotak penggabung string dengan proteksi arus lebih dan surge pada sisi DC.','<p>Combiner box menggabungkan beberapa string panel surya dan menyediakan perlindungan pada sisi DC sebelum masuk ke inverter.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Fungsi | Penggabung string & proteksi DC
Proteksi | Breaker, fuse, SPD
Spesifikasi | Sesuai datasheet produk
Enclosure | Tahan cuaca','assets/images/placeholders/product-combiner.svg',0,1,1,11),
(6,'Panel Distribusi AC','panel-distribusi-ac','Panel distribusi dan proteksi AC untuk integrasi sistem tenaga surya.','<p>Panel distribusi dengan MCB dan komponen proteksi untuk mengamankan sisi AC dan mendistribusikan daya ke beban.</p><p><em>Deskripsi ini adalah contoh. Ganti dengan informasi produk resmi melalui admin.</em></p>','Fungsi | Distribusi & proteksi AC
Komponen | MCB, MCCB, busbar
Spesifikasi | Sesuai datasheet produk
Aplikasi | Komersial, industri','assets/images/placeholders/product-distribution.svg',0,1,1,12);

INSERT INTO `product_images` (`product_id`,`image`,`caption`,`sort_order`) VALUES
(1,'assets/images/placeholders/product-panel-mono.svg','Modul Surya Monocrystalline',1),
(2,'assets/images/placeholders/product-panel-bifacial.svg','Modul Surya Bifacial',1),
(3,'assets/images/placeholders/product-inverter-string.svg','Solar Inverter On-Grid',1),
(4,'assets/images/placeholders/product-inverter-hybrid.svg','Hybrid Inverter',1),
(5,'assets/images/placeholders/product-battery-rack.svg','Battery Energy Storage Rack',1),
(6,'assets/images/placeholders/product-battery-home.svg','Home Battery Storage',1),
(7,'assets/images/placeholders/product-mounting.svg','Mounting Structure Atap',1),
(8,'assets/images/placeholders/product-cables.svg','Kabel & Konektor Surya',1),
(9,'assets/images/placeholders/product-monitoring.svg','Monitoring System Berbasis Web',1),
(10,'assets/images/placeholders/product-meter.svg','Smart Energy Meter',1),
(11,'assets/images/placeholders/product-combiner.svg','Combiner Box & Proteksi DC',1),
(12,'assets/images/placeholders/product-distribution.svg','Panel Distribusi AC',1);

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
(1,'Apa Itu EPC dalam Proyek PLTS dan Mengapa Penting?','apa-itu-epc-dalam-proyek-plts-dan-mengapa-penting','EPC menyatukan rekayasa, pengadaan, dan konstruksi di bawah satu tanggung jawab. Simak manfaatnya bagi proyek tenaga surya.','<p>EPC adalah singkatan dari Engineering, Procurement, and Construction. Dalam skema ini, satu kontraktor bertanggung jawab atas keseluruhan proyek, mulai dari desain hingga sistem beroperasi.</p><h2>Tiga Pilar EPC</h2><ul><li><strong>Engineering:</strong> studi teknis, desain, dan perhitungan.</li><li><strong>Procurement:</strong> pengadaan material dan peralatan sesuai spesifikasi.</li><li><strong>Construction:</strong> pelaksanaan pekerjaan, pengujian, dan commissioning.</li></ul><h2>Manfaat bagi Pemilik Proyek</h2><p>Dengan satu titik tanggung jawab, koordinasi menjadi lebih sederhana, risiko antar-pekerjaan berkurang, dan kualitas lebih mudah dikendalikan.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-2.svg','Tim Elvara','published','2026-11-26 09:00:00',NULL,NULL,0,1),
(2,'Cara Kerja Baterai Penyimpanan Energi pada Sistem Tenaga Surya','cara-kerja-baterai-penyimpanan-energi-pada-sistem-tenaga-surya','Baterai memungkinkan energi surya digunakan di luar jam matahari. Pahami prinsip kerja dan komponen pendukungnya.','<p>Panel surya hanya menghasilkan listrik saat ada cahaya matahari. Baterai menyimpan kelebihan energi tersebut agar dapat dipakai malam hari atau saat terjadi gangguan jaringan.</p><h2>Komponen Utama</h2><p>Sistem penyimpanan energi umumnya terdiri dari modul baterai, Battery Management System (BMS) yang menjaga keamanan dan umur pakai, serta inverter yang mengatur aliran daya.</p><h2>Hal yang Perlu Diperhatikan</h2><ul><li>Kapasitas penyimpanan sesuai pola pemakaian.</li><li>Kompatibilitas dengan inverter.</li><li>Kondisi lingkungan dan ventilasi pemasangan.</li><li>Proteksi dan standar keselamatan.</li></ul><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-3.svg','Tim Elvara','published','2026-11-12 09:00:00',NULL,NULL,0,1),
(3,'Panduan Perawatan Panel Surya agar Performa Tetap Optimal','panduan-perawatan-panel-surya-agar-performa-tetap-optimal','Perawatan rutin sederhana membantu menjaga produksi energi dan memperpanjang usia sistem.','<p>Sistem tenaga surya relatif minim perawatan, namun inspeksi dan pembersihan berkala tetap penting untuk menjaga performa.</p><h2>Pembersihan</h2><p>Debu, kotoran burung, dan dedaunan dapat menghalangi cahaya. Bersihkan dengan air bersih dan alat lembut sesuai petunjuk, serta hindari bahan abrasif.</p><h2>Inspeksi</h2><p>Periksa kondisi kabel, konektor, struktur dudukan, dan inverter secara berkala. Perhatikan jika produksi energi menurun tanpa sebab yang jelas.</p><h2>Keselamatan</h2><p>Pekerjaan di atap dan kelistrikan sebaiknya dilakukan oleh teknisi yang kompeten dengan perlengkapan keselamatan yang sesuai.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-4.svg','Tim Elvara','published','2026-10-29 09:00:00',NULL,NULL,0,1),
(3,'Langkah Menghitung Kebutuhan Energi Sebelum Memasang PLTS','langkah-menghitung-kebutuhan-energi-sebelum-memasang-plts','Perencanaan yang baik dimulai dari memahami pola konsumsi listrik Anda. Berikut langkah dasarnya.','<p>Sebelum menentukan kapasitas sistem, langkah pertama adalah memahami berapa banyak dan kapan listrik Anda digunakan.</p><h2>1. Kumpulkan Data Pemakaian</h2><p>Gunakan tagihan listrik beberapa bulan terakhir untuk melihat rata-rata dan pola konsumsi.</p><h2>2. Identifikasi Beban</h2><p>Catat peralatan utama beserta jam pemakaiannya, terutama beban yang berjalan pada siang hari.</p><h2>3. Evaluasi Lokasi</h2><p>Periksa luas dan orientasi atap atau lahan, bayangan, serta kondisi struktur.</p><h2>4. Tentukan Tujuan</h2><p>Apakah ingin menekan biaya, memiliki cadangan daya, atau mandiri energi? Tujuan menentukan konfigurasi yang tepat.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-5.svg','Tim Elvara','published','2026-10-15 09:00:00',NULL,NULL,0,1),
(4,'Mengapa Transisi ke Energi Terbarukan Semakin Relevan bagi Bisnis','mengapa-transisi-ke-energi-terbarukan-semakin-relevan-bagi-bisnis','Energi terbarukan bukan hanya soal lingkungan, tetapi juga efisiensi biaya dan ketahanan operasional.','<p>Semakin banyak bisnis mempertimbangkan energi terbarukan sebagai bagian dari strategi jangka panjang. Alasannya beragam, mulai dari pengendalian biaya energi hingga komitmen keberlanjutan.</p><h2>Pengendalian Biaya</h2><p>Dengan memproduksi sebagian listrik sendiri, perusahaan dapat lebih terukur dalam merencanakan biaya energi.</p><h2>Ketahanan Operasional</h2><p>Kombinasi tenaga surya dan penyimpanan energi dapat membantu menjaga kontinuitas operasional saat terjadi gangguan.</p><h2>Citra dan Keberlanjutan</h2><p>Penggunaan energi bersih mendukung target keberlanjutan dan membangun kepercayaan pemangku kepentingan.</p><p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>','assets/images/placeholders/blog-6.svg','Tim Elvara','published','2026-10-01 09:00:00',NULL,NULL,0,1);

COMMIT;
