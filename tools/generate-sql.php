<?php
/**
 * Builds database/elvara.sql = schema.sql + seed data (all sample content is flagged is_dummy / placeholder).
 * Usage: php tools/generate-sql.php [initialAdminPassword]
 * If no password is passed, a random one is generated and printed ONCE (only its hash is written to the SQL file).
 */
$schema = file_get_contents(__DIR__ . '/../database/schema.sql');

function q($v): string
{
    if ($v === null) return 'NULL';
    if (is_int($v) || is_float($v)) return (string)$v;
    return "'" . str_replace(["\\", "'"], ["\\\\", "''"], (string)$v) . "'";
}
function ins(string $table, array $rows): string
{
    if (!$rows) return '';
    $cols = array_keys($rows[0]);
    $out = "INSERT INTO `$table` (`" . implode('`,`', $cols) . "`) VALUES\n";
    $vals = [];
    foreach ($rows as $r) $vals[] = '(' . implode(',', array_map(fn($c) => q($r[$c] ?? null), $cols)) . ')';
    return $out . implode(",\n", $vals) . ";\n\n";
}
function slugify(string $t): string
{
    $t = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $t), '-'));
    return $t;
}
$P = 'assets/images/placeholders/';

/* ------------------------------------------------------------------ admin user */
$pass = $argv[1] ?? ('Elvara-' . substr(str_shuffle('abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 10));
$users = [[
    'name' => 'Administrator', 'username' => 'admin', 'email' => 'admin@elvara.local',
    'password_hash' => password_hash($pass, PASSWORD_DEFAULT), 'role' => 'admin', 'must_change_password' => 1, 'is_active' => 1,
]];

/* ------------------------------------------------------------------ settings */
$set = fn(string $g, string $k, $v) => ['setting_key' => $k, 'setting_value' => $v, 'setting_group' => $g];
$privacy = <<<HTML
<p><em>Catatan: ini adalah templat awal. Mohon tinjau dan sesuaikan bersama penasihat hukum sebelum dipublikasikan secara resmi.</em></p>
<h2>1. Informasi yang Kami Kumpulkan</h2>
<p>Ketika Anda mengisi formulir kontak atau permintaan informasi produk, kami menerima data yang Anda berikan secara sukarela seperti nama, alamat email, nomor telepon, nama perusahaan, serta isi pesan Anda.</p>
<h2>2. Penggunaan Informasi</h2>
<p>Informasi tersebut kami gunakan untuk menanggapi pertanyaan Anda, memberikan penawaran atau konsultasi, dan meningkatkan kualitas layanan kami. Kami tidak menjual data pribadi Anda kepada pihak ketiga.</p>
<h2>3. Penyimpanan dan Keamanan</h2>
<p>Data disimpan pada sistem kami dan dilindungi dengan langkah-langkah keamanan yang wajar. Akses ke data dibatasi hanya untuk pihak yang berwenang.</p>
<h2>4. Hak Anda</h2>
<p>Anda dapat meminta akses, pembaruan, atau penghapusan data pribadi Anda dengan menghubungi kami melalui kanal kontak yang tersedia di situs ini.</p>
<h2>5. Perubahan Kebijakan</h2>
<p>Kebijakan ini dapat diperbarui sewaktu-waktu. Perubahan akan dipublikasikan pada halaman ini.</p>
HTML;
$terms = <<<HTML
<p><em>Catatan: ini adalah templat awal. Mohon tinjau dan sesuaikan bersama penasihat hukum sebelum dipublikasikan secara resmi.</em></p>
<h2>1. Penggunaan Situs</h2>
<p>Dengan mengakses situs ini, Anda setuju untuk menggunakannya sesuai hukum yang berlaku dan tidak melakukan tindakan yang dapat mengganggu fungsi situs.</p>
<h2>2. Informasi Produk dan Layanan</h2>
<p>Informasi pada situs ini bersifat umum dan dapat berubah tanpa pemberitahuan. Spesifikasi, ketersediaan, dan penawaran resmi akan disampaikan melalui komunikasi langsung dengan tim kami.</p>
<h2>3. Hak Kekayaan Intelektual</h2>
<p>Seluruh konten, logo, dan materi visual pada situs ini merupakan milik Elvara atau digunakan dengan izin, dan tidak boleh digunakan tanpa persetujuan tertulis.</p>
<h2>4. Batasan Tanggung Jawab</h2>
<p>Kami berupaya menjaga keakuratan informasi, namun tidak bertanggung jawab atas kerugian yang timbul dari penggunaan informasi pada situs ini tanpa verifikasi lebih lanjut.</p>
<h2>5. Hukum yang Berlaku</h2>
<p>Syarat dan ketentuan ini tunduk pada hukum yang berlaku di wilayah operasional perusahaan.</p>
HTML;

$settings = [
    $set('general', 'site_name', 'Elvara'),
    $set('general', 'tagline', 'Renewable Energy Solution'),
    $set('general', 'logo', 'assets/images/brand/elvara-logo.png'),
    $set('general', 'logo_light', 'assets/images/brand/elvara-logo-light.png'),
    $set('general', 'favicon', 'assets/images/brand/favicon-256.png'),
    $set('contact', 'address', 'Ruko North Junction Blok RA-25 Citraland, Jl. Taman Puspa Raya, Sambikerep, Kec. Sambikerep, Kota Surabaya, Jawa Timur 60217'), $set('contact', 'email', 'sales@elvarasolution.com'), $set('contact', 'phone', ''),
    $set('contact', 'whatsapp', '+62 8222 0333 263'), $set('contact', 'whatsapp_message', 'Halo Elvara, saya ingin menanyakan harga dan ketersediaan produk.'),
    $set('contact', 'hours', '08.00 - 17.00'), $set('contact', 'maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1979!2d112.64561!3d-7.2789576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fd760fb90039%3A0x8e6462e67e034fa5!2sPT%20Hexa%20Multi%20Energi!5e0!3m2!1sid!2sid'),
    $set('social', 'facebook', ''), $set('social', 'instagram', ''), $set('social', 'linkedin', ''),
    $set('social', 'youtube', ''), $set('social', 'twitter', ''), $set('social', 'tiktok', ''),
    $set('footer', 'footer_description', 'Elvara menjual komponen PLTS untuk kontraktor EPC, instalatir, dan perusahaan: solar panel, inverter, baterai, dan EV charger.'),
    $set('footer', 'copyright_text', ''),
    $set('footer', 'privacy_policy', $privacy), $set('footer', 'terms_conditions', $terms),
    $set('home', 'hero_eyebrow', 'Distributor komponen PLTS'),
    $set('home', 'hero_headline', 'Komponen PLTS untuk proyek Anda'),
    $set('home', 'hero_subheadline', 'Solar panel, inverter, baterai, dan EV charger dari Jinko Solar dan SolaX Power. Cek spesifikasinya, unduh datasheet, lalu minta harga.'),
    $set('home', 'hero_cta_primary', 'Minta penawaran'), $set('home', 'hero_cta_secondary', 'Lihat katalog'),
    $set('home', 'hero_image', $P . 'hero-solar-farm.svg'),
    $set('home', 'cta_headline', "Punya daftar material? Kirim ke kami."),
    $set('home', 'cta_text', 'Sebutkan tipe dan jumlah yang Anda butuhkan. Tim Elvara akan membalas dengan harga dan ketersediaan barang.'),
    $set('home', 'cta_image', $P . 'warehouse-wide.svg'),
    $set('home', 'stats_is_placeholder', '1'),
    $set('home', 'show_dummy_labels', '1'),
    $set('banner', 'banner_about', $P . 'warehouse-wide.svg'), $set('banner', 'banner_services', $P . 'banner-farm-day.svg'),
    $set('banner', 'banner_products', $P . 'warehouse-wide.svg'), $set('banner', 'banner_portfolio', $P . 'banner-farm-dusk.svg'),
    $set('banner', 'banner_blog', $P . 'banner-farm-day.svg'), $set('banner', 'banner_contact', $P . 'warehouse-wide.svg'),
    $set('seo', 'default_meta_title', 'Elvara — Distributor Komponen PLTS'),
    $set('seo', 'default_meta_description', 'Elvara menjual komponen PLTS untuk kontraktor EPC, instalatir, dan perusahaan: solar panel Jinko, inverter, baterai, dan EV charger SolaX, lengkap dengan datasheet.'),
    $set('seo', 'og_image', 'assets/images/brand/og-default.jpg'),
];

/* ------------------------------------------------------------------ company profile */
$company = [
    ['section_key' => 'home_intro', 'title' => 'Pemasok komponen, bukan kontraktor', 'subtitle' => 'Tentang Elvara',
     'content' => "<p>Elvara fokus menjual perangkat PLTS. Pembeli kami adalah kontraktor EPC, instalatir, dan perusahaan yang mencari barang untuk proyeknya.</p><p>Desain dan pemasangan tetap di tangan tim Anda. Kami mengurus sisi barangnya: tipe yang tepat, harga, dan dokumen produk.</p>",
     'image' => $P . 'about-rooftop.svg', 'image_secondary' => $P . 'about-farm.svg',
     'items' => "Pilihan tipe | Panel, inverter, dan baterai dari skala rumah sampai industri. | layers\nDokumen lengkap | Datasheet setiap produk bisa diunduh langsung dari katalog. | file-text\nTanya langsung | Harga dan ketersediaan dijawab oleh tim kami lewat WhatsApp atau email. | message"],
    ['section_key' => 'about_overview', 'title' => 'Pemasok komponen PLTS untuk proyek Anda', 'subtitle' => 'Profil Perusahaan',
     'content' => "<p>Elvara menjual komponen pembangkit listrik tenaga surya (PLTS): solar panel, inverter, baterai penyimpanan energi, dan EV charger. Pelanggan kami adalah kontraktor EPC, instalatir, dan perusahaan yang membutuhkan perangkat untuk proyeknya.</p><p>Kami fokus pada pengadaan barang. Desain sistem dan pemasangan di lapangan dikerjakan oleh EPC atau instalatir pilihan Anda, sedangkan kami membantu mencocokkan tipe, jumlah, dan dokumen produknya.</p>",
     'image' => $P . 'warehouse-tall.svg', 'image_secondary' => $P . 'about-farm.svg', 'items' => ''],
    ['section_key' => 'vision', 'title' => 'Visi', 'subtitle' => '',
     'content' => 'Menjadi pemasok komponen PLTS yang diandalkan kontraktor EPC dan instalatir di Indonesia.', 'image' => null, 'image_secondary' => null, 'items' => ''],
    ['section_key' => 'mission', 'title' => 'Misi', 'subtitle' => '',
     'content' => '', 'image' => null, 'image_secondary' => null,
     'items' => "Produk yang tepat | Membantu pelanggan menemukan tipe yang cocok dengan kebutuhan proyeknya.\nInformasi yang jelas | Menyediakan spesifikasi dan datasheet yang mudah dicari dan diunduh.\nPembelian yang mudah | Membuat proses dari tanya harga sampai pesan barang sesingkat mungkin.\nHubungan jangka panjang | Membangun kepercayaan lewat komunikasi terbuka, sebelum dan sesudah pembelian."],
    ['section_key' => 'core_values', 'title' => 'Nilai yang kami pegang', 'subtitle' => 'Nilai Kami',
     'content' => 'Prinsip yang kami bawa saat melayani pelanggan dan mitra.', 'image' => null, 'image_secondary' => null,
     'items' => "Integritas | Informasi produk yang jujur, harga yang jelas, dan janji yang ditepati. | shield\nPengetahuan produk | Mengikuti perkembangan panel, inverter, dan baterai agar saran kami tetap relevan. | zap\nKualitas | Teliti memilih merek dan memeriksa tipe barang sebelum ditawarkan. | award\nKeberlanjutan | Mendukung pemakaian energi bersih lewat perangkat yang kami jual. | leaf\nKolaborasi | Bekerja berdampingan dengan EPC, instalatir, dan produsen. | users"],
    ['section_key' => 'commitment', 'title' => 'Yang kami jaga di setiap pesanan', 'subtitle' => 'Komitmen Kami',
     'content' => '<p>Jadwal proyek Anda bergantung pada barang yang tepat. Karena itu kami ingin setiap pesanan jelas sejak penawaran pertama.</p>', 'image' => $P . 'warehouse-wide.svg', 'image_secondary' => null,
     'items' => "Barang sesuai pesanan | Tipe dan jumlah dicocokkan dengan pesanan Anda.\nPenawaran tertulis | Harga, jumlah, dan syarat pembelian tercantum dengan jelas.\nKabar yang rutin | Anda tahu perkembangan pesanan tanpa harus bertanya berulang kali.\nDokumen produk | Datasheet tersedia untuk kebutuhan teknis dan tender."],
    ['section_key' => 'why_elvara', 'title' => 'Mengapa beli di Elvara', 'subtitle' => 'Keunggulan Kami',
     'content' => 'Hal yang memudahkan Anda saat mencari komponen untuk proyek PLTS.', 'image' => $P . 'warehouse-tall.svg', 'image_secondary' => null,
     'items' => "Merek dan tipe jelas | Produk Jinko Solar dan SolaX Power dicantumkan dengan nama tipe aslinya. | award\nDatasheet siap unduh | Setiap produk di katalog punya datasheet dari produsennya. | file-text\nSatu penawaran | Panel, inverter, baterai, dan EV charger bisa diminta sekaligus. | layers\nDibantu memilih | Kirim kebutuhan Anda, kami bantu carikan tipe yang cocok. | message\nSkala rumah sampai industri | Dari inverter satu fasa untuk rumah sampai perangkat untuk proyek industri. | trending-up\nMudah dihubungi | Tanya harga lewat WhatsApp, email, atau formulir di situs ini. | phone"],
    ['section_key' => 'stats', 'title' => 'Elvara dalam angka', 'subtitle' => 'Sorotan',
     'content' => '', 'image' => null, 'image_secondary' => null,
     'items' => "Total proyek | 150 | +\nKapasitas terpasang | 25 | MWp\nKepuasan klien | 98 | %\nSolusi energi terbarukan | 8 | "],
];

/* ------------------------------------------------------------------ services */
$svcCats = [['Sistem Tenaga Surya', 1], ['Rekayasa & Konstruksi', 2], ['Penyimpanan & Hybrid', 3], ['Konsultasi & Dukungan', 4]];
$serviceCategories = [];
foreach ($svcCats as $c) $serviceCategories[] = ['name' => $c[0], 'slug' => slugify($c[0]), 'sort_order' => $c[1]];

$processDefault = "Konsultasi & Survei | Memahami kebutuhan, kondisi lokasi, dan target Anda.\nDesain & Penawaran | Perencanaan teknis serta rincian lingkup pekerjaan.\nPelaksanaan | Pengadaan dan instalasi oleh tim yang berpengalaman.\nUji & Serah Terima | Pengujian fungsi dan penyerahan sistem beserta panduan.\nDukungan Purna Instalasi | Monitoring dan bantuan teknis berkelanjutan.";
$services = [
    [1, 'Solar PV System', 'sun', 'Pemasangan panel surya untuk rumah, bisnis, dan industri, dirancang sesuai kebutuhan energi dan kondisi lokasi Anda.',
     "<p>Sistem Solar PV mengubah cahaya matahari menjadi listrik melalui modul surya, inverter, dan sistem proteksi yang terintegrasi. Elvara membantu Anda menentukan kapasitas, tata letak, serta komponen yang sesuai dengan profil beban dan kondisi atap atau lahan.</p><p>Setiap proyek dimulai dari survei dan analisis kebutuhan, dilanjutkan desain teknis, pemasangan, hingga uji fungsi sebelum sistem diserahterimakan.</p>",
     "Desain disesuaikan dengan profil konsumsi energi\nPemilihan komponen sesuai kebutuhan dan anggaran\nInstalasi rapi dengan proteksi kelistrikan yang memadai\nPemantauan produksi energi untuk transparansi performa\nMengurangi ketergantungan pada energi konvensional", $processDefault, 'service-solar-pv'],
    [2, 'Engineering, Procurement & Construction (EPC)', 'compass', 'Rekayasa, pengadaan, hingga konstruksi proyek PLTS, ditangani satu tim dari awal sampai selesai.',
     "<p>Melalui skema EPC, Elvara menangani seluruh rangkaian proyek: studi teknis dan desain rekayasa, pengadaan material dan peralatan, hingga konstruksi dan commissioning. Pelanggan memiliki satu mitra yang bertanggung jawab atas keseluruhan hasil.</p><p>Pendekatan ini membantu menjaga kualitas, jadwal, dan koordinasi antar disiplin pekerjaan tetap terkendali.</p>",
     "Satu mitra untuk seluruh tahapan proyek\nKoordinasi desain, pengadaan, dan konstruksi yang terpadu\nKontrol kualitas dan jadwal yang lebih terukur\nDokumentasi teknis yang lengkap\nPelaporan progres yang transparan",
     "Studi & Basic Design | Kajian kelayakan teknis dan konsep desain.\nDetail Engineering | Gambar kerja, perhitungan, dan spesifikasi teknis.\nProcurement | Pengadaan material dan peralatan sesuai spesifikasi.\nKonstruksi | Pelaksanaan pekerjaan sipil, mekanikal, dan kelistrikan.\nCommissioning & Handover | Pengujian, uji kinerja, dan serah terima proyek.", 'service-epc'],
    [1, 'On-Grid Solar System', 'grid', 'Panel surya yang tersambung ke jaringan listrik untuk menekan tagihan, tanpa perlu baterai.',
     "<p>Sistem on-grid bekerja berdampingan dengan jaringan listrik. Listrik dari panel surya dipakai langsung oleh beban, sementara kekurangan daya tetap dipenuhi dari jaringan. Konfigurasi ini sederhana, efisien, dan umum digunakan untuk bangunan komersial maupun rumah tinggal.</p><p>Elvara membantu menyesuaikan desain dengan ketentuan interkoneksi yang berlaku di wilayah Anda.</p>",
     "Biaya awal relatif lebih ringan karena tanpa baterai\nOperasional sederhana dan perawatan minimal\nMemaksimalkan pemanfaatan energi siang hari\nCocok untuk atap bangunan komersial dan residensial\nDapat dikembangkan menjadi hybrid di kemudian hari", $processDefault, 'service-on-grid'],
    [1, 'Off-Grid Solar System', 'home', 'Sistem mandiri dengan baterai untuk lokasi yang belum terjangkau listrik atau pasokannya belum stabil.',
     "<p>Sistem off-grid berdiri sendiri: panel surya menghasilkan listrik, baterai menyimpannya, dan inverter menyalurkannya ke beban. Solusi ini cocok untuk lokasi terpencil, fasilitas lapangan, dan area yang belum terjangkau jaringan listrik.</p><p>Kami merancang kapasitas panel dan baterai berdasarkan pola pemakaian agar pasokan tetap terjaga.</p>",
     "Pasokan listrik mandiri di lokasi tanpa jaringan\nKapasitas dirancang sesuai pola pemakaian\nCocok untuk fasilitas terpencil dan kebutuhan darurat\nMengurangi ketergantungan pada genset\nSistem modular dan dapat diperluas", $processDefault, 'service-off-grid'],
    [3, 'Hybrid Solar System', 'layers', 'Gabungan panel surya, baterai, dan jaringan listrik agar pasokan lebih andal dan fleksibel.',
     "<p>Sistem hybrid memadukan keunggulan on-grid dan off-grid. Energi surya dimanfaatkan secara maksimal, kelebihannya disimpan di baterai, dan jaringan listrik atau genset menjadi cadangan saat diperlukan.</p><p>Solusi ini ideal bagi pelanggan yang membutuhkan keandalan pasokan sekaligus efisiensi biaya energi.</p>",
     "Cadangan daya saat gangguan jaringan\nPemanfaatan energi surya yang lebih optimal\nFleksibel untuk berbagai skenario beban\nDapat diintegrasikan dengan sistem monitoring\nSiap dikembangkan seiring kebutuhan", $processDefault, 'service-hybrid'],
    [3, 'Energy Storage Solution', 'battery', 'Baterai penyimpan energi agar listrik tetap tersedia dan pemakaiannya lebih efisien.',
     "<p>Penyimpanan energi memungkinkan listrik yang dihasilkan pada siang hari digunakan kapan pun dibutuhkan. Elvara merancang solusi baterai yang terintegrasi dengan sistem surya, lengkap dengan manajemen baterai dan proteksi.</p><p>Tersedia konfigurasi untuk kebutuhan residensial hingga komersial dan industri.</p>",
     "Menyimpan kelebihan energi surya untuk dipakai malam hari\nMembantu menjaga kontinuitas operasional\nIntegrasi dengan sistem on-grid, off-grid, maupun hybrid\nDilengkapi sistem manajemen baterai dan proteksi\nKapasitas dapat disesuaikan dan diperluas", $processDefault, 'service-storage'],
    [4, 'Renewable Energy Consulting', 'target', 'Konsultasi teknis dan studi kelayakan untuk membantu Anda memilih langkah energi terbarukan yang tepat.',
     "<p>Sebelum berinvestasi, penting memahami potensi, kebutuhan, dan opsi yang tersedia. Tim kami membantu melakukan analisis konsumsi energi, studi kelayakan teknis, serta menyusun rekomendasi sistem yang realistis.</p><p>Hasilnya adalah peta jalan yang jelas, sehingga keputusan Anda berbasis data.</p>",
     "Analisis kebutuhan dan profil konsumsi energi\nStudi kelayakan teknis\nRekomendasi konfigurasi sistem yang realistis\nPerbandingan skenario solusi\nPendampingan hingga tahap implementasi",
     "Pengumpulan Data | Profil beban, tagihan, dan kondisi lokasi.\nAnalisis | Evaluasi potensi dan skenario sistem.\nRekomendasi | Konsep solusi, estimasi, dan prioritas.\nPresentasi | Pemaparan hasil dan diskusi bersama Anda.\nTindak Lanjut | Pendampingan menuju implementasi.", 'service-consulting'],
    [4, 'Maintenance & Technical Support', 'wrench', 'Perawatan berkala dan bantuan teknis agar sistem surya Anda terus bekerja optimal.',
     "<p>Sistem tenaga surya yang terawat akan bekerja lebih efisien dan tahan lama. Layanan pemeliharaan kami mencakup inspeksi rutin, pembersihan panel, pengecekan kelistrikan, serta analisis performa.</p><p>Jika terjadi kendala, tim dukungan teknis siap membantu proses diagnosis dan perbaikan.</p>",
     "Inspeksi dan pembersihan terjadwal\nPengecekan kelistrikan dan proteksi\nAnalisis performa dan pelaporan\nDukungan diagnosis serta perbaikan\nMemperpanjang usia pakai sistem",
     "Inspeksi | Pemeriksaan visual dan pengukuran kelistrikan.\nPembersihan | Perawatan panel dan area sekitar sistem.\nAnalisis Performa | Evaluasi produksi energi terhadap target.\nPerbaikan | Penanganan temuan dan penggantian komponen bila perlu.\nLaporan | Ringkasan hasil dan rekomendasi tindak lanjut.", 'service-maintenance'],
];
$serviceRows = [];
foreach ($services as $i => $s) $serviceRows[] = [
    'category_id' => $s[0], 'title' => $s[1], 'slug' => slugify($s[1]), 'icon' => $s[2], 'short_description' => $s[3], 'description' => $s[4],
    'image' => $P . $s[7] . '.svg', 'benefits' => $s[5], 'process' => $s[6], 'seo_title' => null, 'seo_description' => null,
    'sort_order' => $i + 1, 'is_active' => 1, 'is_dummy' => 1,
];

/* ------------------------------------------------------------------ products */
$prodCats = [['Solar Panel', 'sun', 'Modul surya untuk berbagai skala kebutuhan.'], ['Solar Inverter', 'cpu', 'Inverter yang mengubah arus DC menjadi AC.'], ['Battery Energy Storage', 'battery', 'Penyimpanan energi berbasis baterai.'],
             ['Mounting System', 'tool', 'Struktur dudukan untuk pemasangan panel surya.'], ['Monitoring System', 'activity', 'Pemantauan produksi dan konsumsi energi.'], ['Electrical Components', 'zap', 'Proteksi, distribusi, kabel, dan konektor.'],
             ['EV Charging', 'plug', 'Pengisian daya untuk kendaraan listrik.'], ['Solar Pump', 'droplet', 'Pompa air bertenaga surya.']];
$productCategories = [];
foreach ($prodCats as $i => $c) $productCategories[] = ['name' => $c[0], 'slug' => slugify($c[0]), 'description' => $c[2], 'icon' => $c[1], 'sort_order' => $i + 1];
$productRows = []; $productImages = [];

// SolaX and Jinko: real products, each linked to its official datasheet
$catIds = array_flip(array_column($productCategories, 'slug'));
foreach (['SolaX' => 'solax', 'Jinko' => 'jinko'] as $brand => $file) foreach (require __DIR__ . "/data/$file-products.php" as $p) {
    $productRows[] = ['category_id' => $catIds[$p['category']] + 1, 'name' => $p['name'], 'slug' => slugify($p['name']), 'short_description' => $p['short'],
        'description' => '<p>' . $p['short'] . '</p><ul><li>' . implode('</li><li>', $p['points']) . '</li></ul><p>Spesifikasi lengkap tiap model tersedia di datasheet resmi ' . $brand . '.</p>',
        'specifications' => $p['specs'], 'image' => $P . $p['image'] . '.svg', 'datasheet' => $p['datasheet'], 'is_featured' => (int)$p['featured'], 'is_active' => 1, 'is_dummy' => 0, 'sort_order' => count($productRows) + 1];
}

// photos: assets/images/products/<slug>-<n>.webp (1 = main photo); products without one keep the placeholder
foreach ($productRows as $i => &$r) {
    $photos = array_map(fn($f) => 'assets/images/products/' . basename($f), glob(__DIR__ . '/../assets/images/products/' . $r['slug'] . '-[0-9].webp') ?: []);
    $r['image'] = $photos[0] ?? $r['image'];
    foreach ($photos ?: [$r['image']] as $n => $img) $productImages[] = ['product_id' => $i + 1, 'image' => $img, 'caption' => $r['name'], 'sort_order' => $n + 1];
}
unset($r);

/* ------------------------------------------------------------------ portfolio */
$pfCats = ['Komersial & Industri', 'Utilitas', 'Residensial', 'Off-Grid & Hybrid', 'Energy Storage'];
$portfolioCategories = [];
foreach ($pfCats as $i => $c) $portfolioCategories[] = ['name' => $c, 'slug' => slugify($c), 'sort_order' => $i + 1];
$dummyNote = '<p><em>Ini adalah contoh proyek untuk keperluan tampilan. Ganti dengan data proyek Elvara yang sebenarnya melalui admin.</em></p>';
$portfolios = [
    [1, 'Proyek PLTS Atap Komersial (Contoh)', 'project-1', 'Instalasi PLTS atap pada bangunan komersial dengan sistem monitoring.', "<p>Contoh studi kasus instalasi sistem tenaga surya atap pada gedung komersial. Proyek meliputi survei struktur, desain kelistrikan, pemasangan modul, hingga commissioning dan monitoring performa.</p>$dummyNote"],
    [2, 'Solar Farm Skala Utilitas (Contoh)', 'project-2', 'Pembangkit tenaga surya ground-mounted skala besar.', "<p>Contoh proyek pembangkit tenaga surya ground-mounted yang mencakup rekayasa, pengadaan, konstruksi, dan interkoneksi ke jaringan.</p>$dummyNote"],
    [4, 'Sistem Hybrid untuk Fasilitas Terpencil (Contoh)', 'project-3', 'Sistem tenaga surya, baterai, dan cadangan untuk lokasi tanpa jaringan stabil.', "<p>Contoh penerapan sistem off-grid/hybrid untuk fasilitas di lokasi terpencil dengan kebutuhan pasokan yang andal.</p>$dummyNote"],
    [3, 'Instalasi Rooftop Residensial (Contoh)', 'project-4', 'Sistem surya atap untuk rumah tinggal dengan desain rapi.', "<p>Contoh instalasi PLTS atap pada hunian yang berfokus pada estetika, keselamatan, dan efisiensi penggunaan energi.</p>$dummyNote"],
    [5, 'Sistem Penyimpanan Energi Baterai (Contoh)', 'project-5', 'Instalasi baterai kontainer untuk penyimpanan energi skala komersial.', "<p>Contoh proyek penyimpanan energi berbasis baterai yang terintegrasi dengan sistem tenaga surya untuk menjaga kontinuitas pasokan.</p>$dummyNote"],
    [1, 'Retrofit & Monitoring Industri (Contoh)', 'project-6', 'Peningkatan sistem eksisting dengan monitoring performa terpadu.', "<p>Contoh pekerjaan retrofit pada sistem tenaga surya eksisting yang dilengkapi platform monitoring untuk analisis performa.</p>$dummyNote"],
];
$portfolioRows = []; $portfolioImages = [];
$galleryPool = ['project-gallery-1', 'project-gallery-2', 'project-gallery-3', 'project-gallery-4'];
foreach ($portfolios as $i => $p) {
    $portfolioRows[] = ['category_id' => $p[0], 'title' => $p[1], 'slug' => slugify($p[1]), 'location' => 'Lokasi proyek (placeholder)', 'client' => null, 'capacity' => 'XXX kWp', 'year' => '20XX',
        'short_description' => $p[3], 'description' => $p[4], 'cover_image' => $P . $p[2] . '.svg', 'is_featured' => $i < 4 ? 1 : 0, 'is_published' => 1, 'is_dummy' => 1, 'sort_order' => $i + 1];
    foreach ([0, 1, 2] as $g) $portfolioImages[] = ['portfolio_id' => $i + 1, 'image' => $P . $galleryPool[($i + $g) % 4] . '.svg', 'caption' => null, 'sort_order' => $g + 1];
}

/* ------------------------------------------------------------------ blog */
$blogCats = ['Edukasi', 'Teknologi', 'Tips & Panduan', 'Industri'];
$blogCategories = [];
foreach ($blogCats as $c) $blogCategories[] = ['name' => $c, 'slug' => slugify($c)];
$note = '<p><em>Artikel ini adalah contoh konten. Ganti atau hapus melalui admin.</em></p>';
$posts = [
    [1, 'Mengenal Perbedaan Sistem Solar On-Grid, Off-Grid, dan Hybrid', 'blog-1', '2026-12-10 09:00:00',
     'Tiga konfigurasi utama sistem tenaga surya memiliki karakter dan kegunaan berbeda. Kenali perbedaannya sebelum menentukan pilihan.',
     "<p>Memilih sistem tenaga surya dimulai dengan memahami tiga konfigurasi utama: on-grid, off-grid, dan hybrid. Masing-masing memiliki cara kerja, kelebihan, serta kebutuhan komponen yang berbeda.</p><h2>On-Grid</h2><p>Sistem on-grid terhubung langsung ke jaringan listrik. Listrik dari panel surya dipakai oleh beban, dan kekurangannya diambil dari jaringan. Konfigurasi ini tidak memerlukan baterai sehingga lebih sederhana.</p><h2>Off-Grid</h2><p>Sistem off-grid berdiri sendiri dan mengandalkan baterai untuk menyimpan energi. Cocok untuk lokasi yang belum terjangkau jaringan listrik atau memiliki pasokan yang tidak stabil.</p><h2>Hybrid</h2><p>Hybrid menggabungkan keduanya: terhubung ke jaringan sekaligus memiliki baterai sebagai cadangan. Pilihan ini memberi fleksibilitas dan keandalan lebih tinggi.</p><h2>Mana yang tepat?</h2><p>Jawabannya bergantung pada kebutuhan, kondisi lokasi, dan anggaran. Konsultasikan dengan tim teknis untuk mendapatkan rekomendasi yang sesuai.</p>$note"],
    [1, 'Cara Membaca Datasheet Panel Surya dan Inverter', 'blog-2', '2026-11-26 09:00:00',
     'Beberapa angka di datasheet menentukan cocok tidaknya panel dengan inverter. Ini yang perlu Anda lihat lebih dulu.',
     "<p>Datasheet memuat banyak angka, tetapi hanya sebagian yang dipakai saat mencocokkan panel dengan inverter. Bagian berikut membahas yang paling sering dibutuhkan sebelum memesan barang.</p><h2>Di datasheet panel</h2><ul><li><strong>Pmax:</strong> daya maksimum panel dalam Wp, diukur pada kondisi uji standar (STC).</li><li><strong>Voc:</strong> tegangan saat panel tidak terhubung ke beban. Nilainya naik ketika suhu turun.</li><li><strong>Isc dan Imp:</strong> arus hubung singkat dan arus pada titik daya maksimum.</li><li><strong>Dimensi dan berat:</strong> dibutuhkan untuk menghitung dudukan dan pengiriman.</li></ul><h2>Di datasheet inverter</h2><ul><li><strong>Tegangan input DC maksimum:</strong> batas yang tidak boleh dilewati oleh total Voc satu string.</li><li><strong>Rentang MPPT:</strong> tegangan kerja string sebaiknya berada di dalam rentang ini.</li><li><strong>Arus input maksimum per MPPT:</strong> bandingkan dengan arus panel dan jumlah string paralel.</li></ul><h2>Contoh pengecekan</h2><p>Kalikan Voc panel dengan jumlah panel dalam satu string, lalu beri kelonggaran untuk suhu terendah di lokasi. Hasilnya harus tetap di bawah tegangan input DC maksimum inverter. Perhitungan akhir sebaiknya diperiksa oleh perancang sistem Anda.</p>$note"],
    [2, 'Cara Kerja Baterai Penyimpanan Energi pada Sistem Tenaga Surya', 'blog-3', '2026-11-12 09:00:00',
     'Baterai memungkinkan energi surya digunakan di luar jam matahari. Pahami prinsip kerja dan komponen pendukungnya.',
     "<p>Panel surya hanya menghasilkan listrik saat ada cahaya matahari. Baterai menyimpan kelebihan energi tersebut agar dapat dipakai malam hari atau saat terjadi gangguan jaringan.</p><h2>Komponen Utama</h2><p>Sistem penyimpanan energi umumnya terdiri dari modul baterai, Battery Management System (BMS) yang menjaga keamanan dan umur pakai, serta inverter yang mengatur aliran daya.</p><h2>Hal yang Perlu Diperhatikan</h2><ul><li>Kapasitas penyimpanan sesuai pola pemakaian.</li><li>Kompatibilitas dengan inverter.</li><li>Kondisi lingkungan dan ventilasi pemasangan.</li><li>Proteksi dan standar keselamatan.</li></ul>$note"],
    [3, 'Panduan Perawatan Panel Surya agar Performa Tetap Optimal', 'blog-4', '2026-10-29 09:00:00',
     'Perawatan rutin sederhana membantu menjaga produksi energi dan memperpanjang usia sistem.',
     "<p>Sistem tenaga surya relatif minim perawatan, namun inspeksi dan pembersihan berkala tetap penting untuk menjaga performa.</p><h2>Pembersihan</h2><p>Debu, kotoran burung, dan dedaunan dapat menghalangi cahaya. Bersihkan dengan air bersih dan alat lembut sesuai petunjuk, serta hindari bahan abrasif.</p><h2>Inspeksi</h2><p>Periksa kondisi kabel, konektor, struktur dudukan, dan inverter secara berkala. Perhatikan jika produksi energi menurun tanpa sebab yang jelas.</p><h2>Keselamatan</h2><p>Pekerjaan di atap dan kelistrikan sebaiknya dilakukan oleh teknisi yang kompeten dengan perlengkapan keselamatan yang sesuai.</p>$note"],
    [3, 'Langkah Menghitung Kebutuhan Energi Sebelum Memasang PLTS', 'blog-5', '2026-10-15 09:00:00',
     'Perencanaan yang baik dimulai dari memahami pola konsumsi listrik Anda. Berikut langkah dasarnya.',
     "<p>Sebelum menentukan kapasitas sistem, langkah pertama adalah memahami berapa banyak dan kapan listrik Anda digunakan.</p><h2>1. Kumpulkan Data Pemakaian</h2><p>Gunakan tagihan listrik beberapa bulan terakhir untuk melihat rata-rata dan pola konsumsi.</p><h2>2. Identifikasi Beban</h2><p>Catat peralatan utama beserta jam pemakaiannya, terutama beban yang berjalan pada siang hari.</p><h2>3. Evaluasi Lokasi</h2><p>Periksa luas dan orientasi atap atau lahan, bayangan, serta kondisi struktur.</p><h2>4. Tentukan Tujuan</h2><p>Apakah ingin menekan biaya, memiliki cadangan daya, atau mandiri energi? Tujuan menentukan konfigurasi yang tepat.</p>$note"],
    [4, 'Mengapa Transisi ke Energi Terbarukan Semakin Relevan bagi Bisnis', 'blog-6', '2026-10-01 09:00:00',
     'Energi terbarukan bukan hanya soal lingkungan, tetapi juga efisiensi biaya dan ketahanan operasional.',
     "<p>Semakin banyak bisnis mempertimbangkan energi terbarukan sebagai bagian dari strategi jangka panjang. Alasannya beragam, mulai dari pengendalian biaya energi hingga komitmen keberlanjutan.</p><h2>Pengendalian Biaya</h2><p>Dengan memproduksi sebagian listrik sendiri, perusahaan dapat lebih terukur dalam merencanakan biaya energi.</p><h2>Ketahanan Operasional</h2><p>Kombinasi tenaga surya dan penyimpanan energi dapat membantu menjaga kontinuitas operasional saat terjadi gangguan.</p><h2>Citra dan Keberlanjutan</h2><p>Penggunaan energi bersih mendukung target keberlanjutan dan membangun kepercayaan pemangku kepentingan.</p>$note"],
];
$postRows = [];
foreach ($posts as $p) $postRows[] = ['category_id' => $p[0], 'title' => $p[1], 'slug' => slugify($p[1]), 'excerpt' => $p[4], 'content' => $p[5], 'thumbnail' => $P . $p[2] . '.svg',
    'author' => 'Tim Elvara', 'status' => 'published', 'published_at' => $p[3], 'seo_title' => null, 'seo_description' => null, 'views' => 0, 'is_dummy' => 1];

/* ------------------------------------------------------------------ write file */
$sql = $schema . "\n-- ============================================================\n-- SEED DATA — all sample content is DUMMY / PLACEHOLDER (is_dummy = 1).\n-- Replace it from the admin panel.\n-- ============================================================\nSET NAMES utf8mb4;\nSTART TRANSACTION;\n\n";
$sql .= ins('users', $users) . ins('website_settings', $settings) . ins('company_profile', $company)
    . ins('service_categories', $serviceCategories) . ins('services', $serviceRows)
    . ins('product_categories', $productCategories) . ins('products', $productRows) . ins('product_images', $productImages)
    . ins('portfolio_categories', $portfolioCategories) . ins('portfolios', $portfolioRows) . ins('portfolio_images', $portfolioImages)
    . ins('blog_categories', $blogCategories) . ins('blog_posts', $postRows);
$sql .= "COMMIT;\n";
file_put_contents(__DIR__ . '/../database/elvara.sql', $sql);
echo "database/elvara.sql written (" . round(strlen($sql) / 1024, 1) . " KB)\n";
if (!isset($argv[1])) echo "INITIAL ADMIN PASSWORD (shown once): $pass\n";
