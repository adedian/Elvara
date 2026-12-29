<?php
/** Hubungi Kami — info + formulir (CSRF, honeypot, time-trap, rate limit; data stored in DB) */
session_boot();

/* ---------- optional prefill (product / service inquiry) ---------- */
$prefill = ['subject' => '', 'message' => '', 'product_id' => null];
if (!empty($_GET['produk']) && preg_match('/^[a-z0-9-]+$/', $_GET['produk'])) {
    $pr = db_one('SELECT id, name FROM products WHERE slug = ? AND is_active = 1', [$_GET['produk']]);
    if ($pr) {
        $prefill = ['subject' => 'Permintaan informasi produk: ' . $pr['name'], 'message' => 'Halo Elvara, saya ingin mengetahui informasi dan penawaran untuk produk "' . $pr['name'] . '".', 'product_id' => (int)$pr['id']];
    }
} elseif (!empty($_GET['layanan']) && preg_match('/^[a-z0-9-]+$/', $_GET['layanan'])) {
    $sv = db_one('SELECT title FROM services WHERE slug = ? AND is_active = 1', [$_GET['layanan']]);
    if ($sv) {
        $prefill = ['subject' => 'Konsultasi layanan: ' . $sv['title'], 'message' => 'Halo Elvara, saya ingin berkonsultasi mengenai layanan "' . $sv['title'] . '".', 'product_id' => null];
    }
}

/* ---------- handle submission ---------- */
if (is_post()) {
    $errors = [];
    $in = [
        'name' => trim((string)($_POST['name'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'phone' => trim((string)($_POST['phone'] ?? '')),
        'company' => trim((string)($_POST['company'] ?? '')),
        'subject' => trim((string)($_POST['subject'] ?? '')),
        'message' => trim((string)($_POST['message'] ?? '')),
    ];
    $productId = (int)($_POST['product_id'] ?? 0) ?: null;

    if (!csrf_valid()) {
        $errors['_form'] = 'Sesi formulir kedaluwarsa. Muat ulang halaman dan coba lagi.';
    }
    // honeypot: real users never fill the hidden "website" field
    if (!empty($_POST['website'])) {
        flash('success', 'Terima kasih! Pesan Anda telah kami terima.');
        redirect(url('hubungi-kami'));
    }
    // time trap (form must have been open >= 3 seconds, signed with the CSRF token)
    $parts = explode('.', (string)($_POST['_ts'] ?? ''), 2);
    $okTs = count($parts) === 2 && ctype_digit($parts[0]) && hash_equals(hash_hmac('sha256', $parts[0], csrf_token()), $parts[1]);
    if (!$okTs || (time() - (int)$parts[0]) < 3 || (time() - (int)$parts[0]) > 7200) {
        $errors['_form'] = $errors['_form'] ?? 'Formulir dikirim terlalu cepat atau sudah kedaluwarsa. Silakan coba lagi.';
    }

    if (mb_strlen($in['name']) < 2 || mb_strlen($in['name']) > 120) $errors['name'] = 'Nama wajib diisi (2–120 karakter).';
    if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($in['email']) > 190) $errors['email'] = 'Masukkan alamat email yang valid.';
    if ($in['phone'] === '') $errors['phone'] = 'Nomor telepon wajib diisi.';
    elseif (!preg_match('/^[0-9+()\-\s.]{6,25}$/', $in['phone']) || strlen(preg_replace('/\D/', '', $in['phone'])) < 6) $errors['phone'] = 'Nomor telepon tidak valid.';
    if (mb_strlen($in['company']) > 160) $errors['company'] = 'Nama perusahaan terlalu panjang.';
    if (mb_strlen($in['subject']) < 3 || mb_strlen($in['subject']) > 200) $errors['subject'] = 'Subjek wajib diisi (3–200 karakter).';
    if (mb_strlen($in['message']) < 10 || mb_strlen($in['message']) > 5000) $errors['message'] = 'Pesan wajib diisi (10–5000 karakter).';
    if (preg_match_all('#https?://#i', $in['message']) > 3) $errors['message'] = 'Pesan mengandung terlalu banyak tautan.';

    if (!$errors) {
        $ip = client_ip();
        $recent = (int)db_val('SELECT COUNT(*) FROM contact_messages WHERE ip = ? AND created_at >= (NOW() - INTERVAL 1 HOUR)', [$ip]);
        $dup = (int)db_val('SELECT COUNT(*) FROM contact_messages WHERE email = ? AND message = ? AND created_at >= (NOW() - INTERVAL 1 DAY)', [$in['email'], $in['message']]);
        if ($recent >= 5) {
            $errors['_form'] = 'Terlalu banyak pesan dari koneksi Anda. Silakan coba lagi dalam beberapa saat.';
        } elseif ($dup > 0) {
            $errors['_form'] = 'Pesan yang sama sudah kami terima. Tim kami akan segera menghubungi Anda.';
        }
    }

    if ($errors) {
        old_store($in + ['product_id' => $productId]);
        $_SESSION['_errors'] = $errors;
        flash('error', $errors['_form'] ?? 'Mohon periksa kembali isian formulir Anda.');
        redirect(url('hubungi-kami') . '#form');
    }

    try {
        if ($productId && !db_val('SELECT id FROM products WHERE id = ?', [$productId])) {
            $productId = null;
        }
        db_insert('contact_messages', $in + [
            'product_id' => $productId, 'source' => $productId ? 'product' : 'contact',
            'ip' => client_ip(), 'user_agent' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255), 'is_read' => 0,
        ]);
        old_clear();
        unset($_SESSION['_errors']);
        $_SESSION['_lead'] = $productId ? 'product' : 'contact'; // dibaca sekali setelah redirect untuk GA4 / Meta Pixel
        flash('success', 'Terima kasih! Pesan Anda telah terkirim. Tim Elvara akan segera menghubungi Anda.');
    } catch (Throwable $e) {
        error_log('[Elvara] contact insert failed: ' . $e->getMessage());
        old_store($in + ['product_id' => $productId]);
        flash('error', 'Maaf, pesan belum dapat dikirim. Silakan coba lagi atau hubungi kami melalui kanal lain.');
    }
    redirect(url('hubungi-kami') . '#form');
}

/* ---------- render ---------- */
$errors = $_SESSION['_errors'] ?? [];
$lead = $_SESSION['_lead'] ?? '';
unset($_SESSION['_errors'], $_SESSION['_lead']);
$val = fn(string $k) => old($k, $prefill[$k] ?? '');
$productId = old('product_id', $prefill['product_id']);
$ts = (string)time();
$tsToken = $ts . '.' . hash_hmac('sha256', $ts, csrf_token());

$address = setting('address'); $email = setting('email'); $phone = setting('phone'); $hours = setting('hours'); $maps = setting('maps_embed'); $mapsLabel = setting('maps_label');
$mapsPoint = preg_match('/[?&]q=(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/', $maps, $mp) ? $mp[1] . ',' . $mp[2] : '';
$wa = wa_link();
page_meta([
    'title' => 'Hubungi Kami',
    'description' => 'Minta penawaran komponen PLTS ke Elvara: tanyakan harga dan ketersediaan solar panel, inverter, baterai, dan EV charger.',
    'nav' => 'contact',
    'image' => setting('banner_contact'),
    'track_lead' => $lead,
    'schema' => [['@context' => 'https://schema.org', '@type' => 'ContactPage', 'name' => 'Hubungi Elvara', 'url' => abs_url('hubungi-kami')]],
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner('Hubungi Kami', '', 'Tanyakan harga, ketersediaan, atau spesifikasi produk. Tim kami akan segera membalas.', setting('banner_contact'), [['Beranda', url()], ['Hubungi Kami', null]]);
$pending = '<span class="pending">Akan segera diperbarui</span>';
?>
<section class="section">
  <div class="container">
    <div class="contact">
      <div class="info-cards" data-stagger>
        <div class="info"><span class="ico"><?= icon('map-pin', '', 24) ?></span><div><h3>Alamat</h3><p><?= $address !== '' ? nl2br(e($address)) : $pending ?></p></div></div>
        <?php if ($phone !== ''): ?><div class="info"><span class="ico"><?= icon('phone', '', 24) ?></span><div><h3>Telepon</h3><p><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></p></div></div><?php endif; ?>
        <div class="info"><span class="ico"><?= icon('mail', '', 24) ?></span><div><h3>Email</h3><p><?= $email !== '' ? '<a href="mailto:' . e($email) . '">' . e($email) . '</a>' : $pending ?></p></div></div>
        <div class="info"><span class="ico"><?= icon('whatsapp', '', 24) ?></span><div><h3>WhatsApp</h3><p><?= $wa !== '' ? '<a href="' . e($wa) . '" target="_blank" rel="noopener">' . e(setting('whatsapp')) . '</a>' : $pending ?></p></div></div>
        <div class="info"><span class="ico"><?= icon('clock', '', 24) ?></span><div><h3>Jam operasional</h3><p><?= $hours !== '' ? nl2br(e($hours)) : $pending ?></p></div></div>
        <div class="map-card" data-reveal>
        <div class="map-frame">
          <?php if ($maps !== '' && preg_match('#^https://(www\.)?(google\.[a-z.]+/maps(?=[/?])|maps\.google\.[a-z.]+(?=/)|www\.openstreetmap\.org(?=/))#i', $maps)): ?>
            <iframe src="<?= e($maps) ?>" title="Lokasi <?= e($mapsLabel ?: setting('site_name', 'Elvara')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          <?php else: ?>
            <div class="map-placeholder"><div><?= icon('map-pin', '', 36) ?><p style="margin-top:.6rem">Peta lokasi akan ditampilkan setelah alamat dikonfigurasi.</p></div></div>
          <?php endif; ?>
        </div>
        <?php if ($mapsLabel !== '' || $mapsPoint !== ''): ?>
          <div class="map-info">
            <p><?= icon('map-pin', '', 20) ?><span><?= e($mapsLabel ?: setting('site_name', 'Elvara')) ?></span></p>
            <?php if ($mapsPoint !== ''): ?><a class="link-arrow" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= e($mapsPoint) ?>" target="_blank" rel="noopener">Petunjuk arah <?= icon('arrow-up-right', '', 18) ?></a><?php endif; ?>
          </div>
        <?php endif; ?>
        </div>
      </div>

      <div class="form-card" id="form" data-reveal>
        <span class="eyebrow">Kirim pesan</span>
        <h2 class="h-2">Minta harga dan ketersediaan</h2>
        <p class="muted" style="margin-top:.7rem">Tulis tipe produk dan jumlah yang Anda butuhkan. Kolom bertanda <span style="color:#d44">*</span> wajib diisi.</p>
        <?php if (!empty($errors['_form'])): ?><div class="alert alert--error" style="margin-top:1.2rem" role="alert"><?= icon('alert', '', 20) ?><span><?= e($errors['_form']) ?></span></div><?php endif; ?>
        <form method="post" action="<?= e(url('hubungi-kami')) ?>#form" novalidate data-contact-form>
          <?= csrf_field() ?>
          <input type="hidden" name="_ts" value="<?= e($tsToken) ?>">
          <input type="hidden" name="product_id" value="<?= e((string)($productId ?: '')) ?>">
          <div class="hp-field" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="form-grid form-grid--2">
            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>"><label for="f-name">Nama <span class="req">*</span></label><input id="f-name" name="name" type="text" required maxlength="120" autocomplete="name" value="<?= e($val('name')) ?>"><span class="err"><?= e($errors['name'] ?? '') ?></span></div>
            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>"><label for="f-email">Email <span class="req">*</span></label><input id="f-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e($val('email')) ?>"><span class="err"><?= e($errors['email'] ?? '') ?></span></div>
            <div class="field<?= isset($errors['phone']) ? ' has-error' : '' ?>"><label for="f-phone">Nomor telepon <span class="req">*</span></label><input id="f-phone" name="phone" type="tel" required maxlength="25" autocomplete="tel" value="<?= e($val('phone')) ?>"><span class="err"><?= e($errors['phone'] ?? '') ?></span></div>
            <div class="field<?= isset($errors['company']) ? ' has-error' : '' ?>"><label for="f-company">Perusahaan</label><input id="f-company" name="company" type="text" maxlength="160" autocomplete="organization" value="<?= e($val('company')) ?>"><span class="err"><?= e($errors['company'] ?? '') ?></span></div>
            <div class="field span-2<?= isset($errors['subject']) ? ' has-error' : '' ?>"><label for="f-subject">Subjek <span class="req">*</span></label><input id="f-subject" name="subject" type="text" required maxlength="200" placeholder="Contoh: penawaran inverter 50 kW" value="<?= e($val('subject')) ?>"><span class="err"><?= e($errors['subject'] ?? '') ?></span></div>
            <div class="field span-2<?= isset($errors['message']) ? ' has-error' : '' ?>"><label for="f-message">Pesan <span class="req">*</span></label><textarea id="f-message" name="message" required maxlength="5000" placeholder="Tipe produk, jumlah, dan lokasi pengiriman"><?= e($val('message')) ?></textarea><span class="err"><?= e($errors['message'] ?? '') ?></span></div>
            <div class="span-2"><button class="btn btn--primary" type="submit">Kirim pesan <?= icon('arrow-right', '', 18) ?></button> <span class="form-note" style="margin-left:.8rem">Data Anda hanya kami gunakan untuk membalas pesan ini.</span></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
<?php old_clear(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
