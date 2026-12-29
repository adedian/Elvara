<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/admin_ui.php';
require ELVARA_ROOT . '/includes/tracking.php';
require_admin();

$B = 'assets/images/placeholders/';
/** type: text | email | url | textarea | richtext | image | bool | phone | maps | code  ·  image: folder, variant, default, max_w  ·  code: pattern, example */
$tabs = [
    'general' => ['label' => 'Umum & Logo', 'group' => 'general', 'fields' => [
        'site_name' => ['Nama Perusahaan', 'text', 'max' => 120, 'required' => true],
        'tagline' => ['Tagline', 'text', 'max' => 160],
        'logo' => ['Logo (latar terang)', 'image', 'folder' => 'brand', 'variant' => 'logo', 'default' => 'assets/images/brand/elvara-logo.png', 'max_w' => 900, 'hint' => 'Dipakai di navbar saat halaman discroll & di latar putih. PNG/WebP transparan disarankan.'],
        'logo_light' => ['Logo (latar gelap)', 'image', 'folder' => 'brand', 'variant' => 'logo-dark', 'default' => 'assets/images/brand/elvara-logo-light.png', 'max_w' => 900, 'hint' => 'Dipakai di hero, footer, dan halaman login admin.'],
        'favicon' => ['Favicon', 'image', 'folder' => 'brand', 'variant' => 'logo', 'default' => 'assets/images/brand/favicon-256.png', 'max_w' => 256, 'hint' => 'Gambar persegi, minimal 128×128 px.'],
    ]],
    'contact' => ['label' => 'Kontak', 'group' => 'contact', 'fields' => [
        'address' => ['Alamat', 'textarea', 'max' => 500, 'hint' => 'Kosongkan bila belum tersedia — website menampilkan “akan segera diperbarui”.'],
        'email' => ['Email', 'email', 'max' => 190],
        'phone' => ['Telepon', 'phone', 'max' => 40, 'hint' => 'Opsional — disembunyikan dari website bila kosong.'],
        'whatsapp' => ['Nomor WhatsApp', 'phone', 'max' => 25, 'hint' => 'Format internasional, mis. 628xxxxxxxxxx. Tombol WhatsApp hanya muncul bila diisi.'],
        'whatsapp_message' => ['Pesan awal WhatsApp', 'textarea', 'max' => 300],
        'hours' => ['Jam Operasional', 'textarea', 'max' => 300],
        'maps_embed' => ['Google Maps Embed', 'maps', 'hint' => 'Tempel URL embed atau seluruh kode iframe dari Google Maps › Bagikan › Sematkan peta. Bisa juga memakai koordinat: https://www.google.com/maps?q=-7.278959,112.645624&z=17&output=embed'],
        'maps_label' => ['Nama lokasi di bawah peta', 'text', 'max' => 120, 'hint' => 'Tombol “Petunjuk arah” muncul bila URL peta memakai koordinat.'],
    ]],
    'social' => ['label' => 'Media Sosial', 'group' => 'social', 'fields' => [
        'facebook' => ['Facebook', 'url'], 'instagram' => ['Instagram', 'url'], 'linkedin' => ['LinkedIn', 'url'],
        'youtube' => ['YouTube', 'url'], 'twitter' => ['X / Twitter', 'url'], 'tiktok' => ['TikTok', 'url'],
    ]],
    'home' => ['label' => 'Beranda', 'group' => 'home', 'fields' => [
        'hero_eyebrow' => ['Hero — label kecil', 'text', 'max' => 120],
        'hero_headline' => ['Hero — judul', 'text', 'max' => 160, 'required' => true],
        'hero_subheadline' => ['Hero — deskripsi', 'textarea', 'max' => 300],
        'hero_cta_primary' => ['Hero — tombol utama', 'text', 'max' => 60],
        'hero_cta_secondary' => ['Hero — tombol kedua', 'text', 'max' => 60],
        'hero_image' => ['Hero — foto', 'image', 'folder' => 'hero', 'default' => $B . 'hero-solar-farm.svg', 'max_w' => 2200, 'hint' => 'Menggantikan foto produk di sisi kanan hero. Selama belum diunggah, hero menampilkan produk unggulan.'],
        'cta_headline' => ['CTA akhir — judul', 'text', 'max' => 200],
        'cta_text' => ['CTA akhir — deskripsi', 'textarea', 'max' => 300],
        'cta_image' => ['CTA akhir — gambar latar', 'image', 'folder' => 'hero', 'default' => $B . 'cta-bg.svg', 'max_w' => 2200],
        'show_dummy_labels' => ['Tampilkan label “Contoh” pada konten bawaan', 'bool', 'hint' => 'Matikan setelah seluruh konten contoh diganti.'],
    ]],
    'banner' => ['label' => 'Banner Halaman', 'group' => 'banner', 'fields' => [
        'banner_about' => ['Banner — Tentang Kami', 'image', 'folder' => 'banner', 'default' => $B . 'banner-farm-day.svg', 'max_w' => 2200],
        'banner_services' => ['Banner — Layanan', 'image', 'folder' => 'banner', 'default' => $B . 'banner-farm-dusk.svg', 'max_w' => 2200],
        'banner_products' => ['Banner — Produk', 'image', 'folder' => 'banner', 'default' => $B . 'banner-building.svg', 'max_w' => 2200],
        'banner_portfolio' => ['Banner — Portfolio', 'image', 'folder' => 'banner', 'default' => $B . 'banner-farm-day.svg', 'max_w' => 2200],
        'banner_blog' => ['Banner — Blog', 'image', 'folder' => 'banner', 'default' => $B . 'banner-farm-dusk.svg', 'max_w' => 2200],
        'banner_contact' => ['Banner — Hubungi Kami', 'image', 'folder' => 'banner', 'default' => $B . 'banner-building.svg', 'max_w' => 2200],
    ]],
    'seo' => ['label' => 'SEO Default', 'group' => 'seo', 'fields' => [
        'default_meta_title' => ['Meta Title default', 'text', 'max' => 180],
        'default_meta_description' => ['Meta Description default', 'textarea', 'max' => 320],
        'og_image' => ['Gambar Open Graph default', 'image', 'folder' => 'brand', 'default' => 'assets/images/brand/og-default.jpg', 'max_w' => 1200, 'hint' => 'Rasio 1200×630 untuk pratinjau media sosial.'],
    ]],
    'marketing' => ['label' => 'Marketing', 'group' => 'marketing', 'fields' => [
        'ga4_id' => ['Google Analytics 4 — Measurement ID', 'code', 'pattern' => TRACKING_PATTERNS['ga4_id'], 'example' => 'G-XXXXXXXXXX', 'hint' => 'Google Analytics › Admin › Data streams › Web. Mencatat pengunjung, klik WhatsApp/email/telepon, dan formulir terkirim.'],
        'meta_pixel_id' => ['Meta Pixel ID (Facebook & Instagram Ads)', 'code', 'pattern' => TRACKING_PATTERNS['meta_pixel_id'], 'example' => '123456789012345', 'hint' => 'Meta Events Manager › Data sources. Dipakai untuk mengukur hasil iklan Facebook dan Instagram.'],
        'google_site_verification' => ['Kode verifikasi Google Search Console', 'code', 'pattern' => TRACKING_PATTERNS['google_site_verification'], 'example' => 'kode dari metode “HTML tag”', 'hint' => 'Search Console › Verify ownership › HTML tag. Boleh tempel seluruh tag <meta>.'],
        'meta_domain_verification' => ['Kode verifikasi domain Meta', 'code', 'pattern' => TRACKING_PATTERNS['meta_domain_verification'], 'example' => 'kode dari “Add a meta-tag”', 'hint' => 'Meta Business Settings › Brand safety › Domains. Boleh tempel seluruh tag <meta>.'],
    ]],
    'footer' => ['label' => 'Footer & Legal', 'group' => 'footer', 'fields' => [
        'footer_description' => ['Deskripsi footer', 'textarea', 'max' => 400],
        'copyright_text' => ['Teks hak cipta', 'text', 'max' => 200, 'hint' => 'Kosongkan untuk teks otomatis “© tahun Elvara. All Rights Reserved.”'],
        'privacy_policy' => ['Privacy Policy', 'richtext', 'hint' => 'Templat awal hanya contoh. Sesuaikan dengan kebijakan privasi perusahaan Anda (konsultasikan dengan penasihat hukum).'],
        'terms_conditions' => ['Terms & Conditions', 'richtext', 'hint' => 'Templat awal hanya contoh. Sesuaikan dengan syarat & ketentuan perusahaan Anda.'],
    ]],
];
$tab = (string)($_GET['tab'] ?? 'general');
if (!isset($tabs[$tab])) {
    $tab = 'general';
}
$def = $tabs[$tab];
$errors = [];
$values = [];
foreach ($def['fields'] as $k => $f) {
    $values[$k] = setting($k);
}

if (is_post()) {
    $uploaded = [];
    $obsolete = [];
    $new = [];
    foreach ($def['fields'] as $k => $f) {
        $type = $f[1];
        $raw = $_POST[$k] ?? '';
        $label = $f[0];
        switch ($type) {
            case 'bool':
                $new[$k] = isset($_POST[$k]) ? '1' : '0';
                break;
            case 'richtext':
                $new[$k] = sanitize_html((string)$raw);
                break;
            case 'image':
                $cur = (string)setting($k);
                try {
                    $v = admin_image_value($k, $cur, $f['folder'], $uploaded, $obsolete, ['max_w' => $f['max_w'] ?? 1920, 'quality' => 88]);
                    $new[$k] = $v ?: $f['default'];
                } catch (RuntimeException $e) {
                    $errors[] = $label . ': ' . $e->getMessage();
                    $new[$k] = $cur;
                }
                break;
            default:
                $s = trim((string)$raw);
                if (!empty($f['max']) && mb_strlen($s) > $f['max']) {
                    $errors[] = $label . ' maksimal ' . $f['max'] . ' karakter.';
                }
                if (!empty($f['required']) && $s === '') {
                    $errors[] = $label . ' wajib diisi.';
                }
                if ($type === 'email' && $s !== '' && !filter_var($s, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = $label . ' tidak valid.';
                }
                if ($type === 'url' && $s !== '' && !preg_match('#^https?://[^\s<>"]+$#i', $s)) {
                    $errors[] = $label . ' harus berupa URL lengkap (https://…).';
                }
                if ($type === 'phone' && $s !== '' && !preg_match('/^[0-9+()\-\s.]{5,30}$/', $s)) {
                    $errors[] = $label . ' hanya boleh berisi angka, spasi, +, -, ( ).';
                }
                if ($type === 'maps' && $s !== '') {
                    if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $s, $mm)) {
                        $s = html_entity_decode($mm[1]);
                    }
                    if (!preg_match('#^https://(www\.)?(google\.[a-z.]+/maps(?=[/?])|maps\.google\.[a-z.]+(?=/)|www\.openstreetmap\.org(?=/))#i', $s)) {
                        $errors[] = $label . ' harus berupa URL embed dari Google Maps atau OpenStreetMap (https).';
                    }
                }
                if ($type === 'code' && $s !== '') {
                    if (preg_match('/<meta[^>]+content=["\']([^"\']+)["\']/i', $s, $mm)) {
                        $s = trim(html_entity_decode($mm[1]));
                    }
                    if (!preg_match($f['pattern'], $s)) {
                        $errors[] = $label . ' tidak sesuai format. Contoh: ' . $f['example'] . '.';
                    }
                }
                $new[$k] = $s;
        }
    }
    if ($errors) {
        foreach ($uploaded as $p) {
            delete_media($p);
        }
        foreach ($new as $k => $v) {
            if ($def['fields'][$k][1] !== 'image') {
                $values[$k] = $v;
            }
        }
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            foreach ($new as $k => $v) {
                setting_set($k, $v, $def['group']);
            }
            $pdo->commit();
            foreach ($obsolete as $p) {
                delete_media($p);
            }
            flash('success', 'Pengaturan “' . $def['label'] . '” berhasil disimpan.');
            redirect(url('admin/settings.php?tab=' . $tab));
        } catch (Throwable $e) {
            $pdo->rollBack();
            foreach ($uploaded as $p) {
                delete_media($p);
            }
            error_log('[Elvara] settings save: ' . $e->getMessage());
            $errors[] = 'Gagal menyimpan pengaturan. Silakan coba lagi.';
        }
    }
}

admin_header('Pengaturan Website', 'settings');
admin_errors_summary($errors);
?>
<div class="tabs"><?php foreach ($tabs as $k => $t): ?><a class="<?= $k === $tab ? 'on' : '' ?>" href="<?= e(url('admin/settings.php?tab=' . $k)) ?>"><?= e($t['label']) ?></a><?php endforeach; ?></div>
<form method="post" enctype="multipart/form-data" action="<?= e(url('admin/settings.php?tab=' . $tab)) ?>" novalidate>
  <?= csrf_field() ?>
  <section class="card" style="max-width:920px">
    <h2 class="card__title"><?= e($def['label']) ?></h2>
    <?php if ($tab === 'marketing'): ?>
      <div class="alert alert--<?= tracking_live() ? 'info' : 'warn' ?>"><div><?= tracking_live()
          ? 'Pelacakan aktif untuk setiap ID yang diisi. Cantumkan pemakaian cookie Google dan Meta di <a href="' . e(url('admin/settings.php?tab=footer')) . '">Privacy Policy</a>.'
          : '<strong>Situs ini berjalan dalam mode lokal, jadi data belum dikirim.</strong> ID boleh diisi sekarang. Pelacakan menyala setelah situs online dengan <code>APP_ENV=production</code> di file <code>.env</code>.' ?></div></div>
    <?php endif; ?>
    <?php foreach ($def['fields'] as $k => $f): [$label, $type] = $f; $v = $values[$k]; $hint = $f['hint'] ?? ''; ?>
      <?php if ($type === 'image'): admin_image_input($k, $label, $v, $hint, $f['variant'] ?? ''); continue; endif; ?>
      <?php if ($type === 'bool'): ?>
        <div class="field field--row"><div><label for="<?= e($k) ?>"><?= e($label) ?></label><?php if ($hint): ?><div class="hint"><?= e($hint) ?></div><?php endif; ?></div>
          <span class="switch"><input type="checkbox" id="<?= e($k) ?>" name="<?= e($k) ?>" value="1"<?= $v === '1' ? ' checked' : '' ?>><i></i></span></div>
        <?php continue; endif; ?>
      <div class="field"><label for="<?= e($k) ?>"><?= e($label) ?><?= !empty($f['required']) ? ' <span class="req">*</span>' : '' ?></label>
        <?php if ($type === 'textarea' || $type === 'maps'): ?><textarea id="<?= e($k) ?>" name="<?= e($k) ?>" rows="<?= $type === 'maps' ? 3 : 3 ?>"<?= !empty($f['max']) ? ' data-counter="' . (int)$f['max'] . '"' : '' ?>><?= e($v) ?></textarea>
        <?php elseif ($type === 'richtext'): ?><textarea class="js-rte" id="<?= e($k) ?>" name="<?= e($k) ?>" rows="12"><?= e($v) ?></textarea>
        <?php else: ?><input type="<?= $type === 'email' ? 'email' : ($type === 'url' ? 'url' : ($type === 'phone' ? 'tel' : 'text')) ?>" id="<?= e($k) ?>" name="<?= e($k) ?>" value="<?= e($v) ?>"<?= !empty($f['max']) ? ' maxlength="' . (int)$f['max'] . '"' : '' ?><?= $type === 'code' ? ' placeholder="' . e($f['example']) . '" autocomplete="off" spellcheck="false"' : '' ?>><?php endif; ?>
        <?php if ($hint): ?><div class="hint"><?= e($hint) ?></div><?php endif; ?></div>
    <?php endforeach; ?>
  </section>
  <div class="form-actions"><button class="btn btn--primary" type="submit"><?= icon('check') ?> Simpan Pengaturan</button></div>
</form>
<?php admin_footer();
