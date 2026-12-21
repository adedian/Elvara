</main>

<?php
$siteName = setting('site_name', 'Elvara');
$logoLight = setting('logo_light', 'assets/images/brand/elvara-logo-light.png');
$navServices = $navServices ?? get_services(8);
$addr = setting('address');
$mail = setting('email');
$phone = setting('phone');
$wa = wa_link();
$copy = setting('copyright_text') ?: '© ' . date('Y') . ' ' . $siteName . '. All Rights Reserved.';
$flashes = flash_pull();
$js = ASSET_MIN && is_file(ELVARA_ROOT . '/assets/dist/app.min.js') ? 'assets/dist/app.min.js' : 'assets/js/app.js';
?>
<footer class="footer">
  <div class="container footer__main">
    <div class="footer__brand">
      <a href="<?= e(url()) ?>"><img src="<?= e(media($logoLight, 'assets/images/brand/elvara-logo-light.png')) ?>" alt="<?= e($siteName) ?> — <?= e(setting('tagline', 'Renewable Energy Solution')) ?>" width="220" height="66" loading="lazy"></a>
      <p><?= e(setting('footer_description')) ?></p>
      <?php render_socials(); ?>
    </div>
    <div>
      <h4>Navigasi</h4>
      <ul class="footer__links">
        <li><a href="<?= e(url('tentang-kami')) ?>">Tentang Kami</a></li>
        <li><a href="<?= e(url('layanan')) ?>">Layanan</a></li>
        <li><a href="<?= e(url('produk')) ?>">Produk</a></li>
        <li><a href="<?= e(url('hubungi-kami')) ?>">Hubungi Kami</a></li>
        <li><a href="<?= e(url('portfolio')) ?>">Portfolio</a></li>
        <li><a href="<?= e(url('blog')) ?>">Blog</a></li>
      </ul>
    </div>
    <div>
      <h4>Layanan</h4>
      <ul class="footer__links">
        <?php foreach (array_slice($navServices, 0, 6) as $s): ?><li><a href="<?= e(url('layanan/' . $s['slug'])) ?>"><?= e($s['title']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Kontak</h4>
      <ul class="footer__contact">
        <li><?= icon('map-pin') ?><span><?= $addr !== '' ? nl2br(e($addr)) : '<span class="muted">Alamat akan segera diperbarui</span>' ?></span></li>
        <li><?= icon('mail') ?><span><?= $mail !== '' ? '<a href="mailto:' . e($mail) . '">' . e($mail) . '</a>' : '<span class="muted">Email akan segera diperbarui</span>' ?></span></li>
        <li><?= icon('phone') ?><span><?= $phone !== '' ? '<a href="tel:' . e(preg_replace('/[^\d+]/', '', $phone)) . '">' . e($phone) . '</a>' : '<span class="muted">Telepon akan segera diperbarui</span>' ?></span></li>
        <li><?= icon('whatsapp') ?><span><?= $wa !== '' ? '<a href="' . e($wa) . '" target="_blank" rel="noopener">Chat via WhatsApp</a>' : '<span class="muted">WhatsApp akan segera diperbarui</span>' ?></span></li>
      </ul>
    </div>
  </div>
  <div class="container footer__bottom">
    <p><?= e($copy) ?></p>
    <ul class="footer__legal">
      <li><a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a></li>
      <li><a href="<?= e(url('terms-conditions')) ?>">Terms &amp; Conditions</a></li>
    </ul>
  </div>
</footer>

<div class="fab">
  <?php if ($wa): ?><a class="fab__wa" href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><?= icon('whatsapp', '', 26) ?></a><?php endif; ?>
  <button class="fab__top" type="button" aria-label="Kembali ke atas"><?= icon('arrow-up', '', 22) ?></button>
</div>

<?php if ($flashes): ?>
<div class="toast-stack" role="status" aria-live="polite">
  <?php foreach ($flashes as $f): ?><div class="toast toast--<?= e($f['type']) ?>"><?= icon($f['type'] === 'success' ? 'check-circle' : 'alert', '', 22) ?><span><?= e($f['message']) ?></span></div><?php endforeach; ?>
</div>
<?php endif; ?>

<script src="<?= e(asset('assets/vendor/gsap.min.js')) ?>" defer></script>
<script src="<?= e(asset('assets/vendor/ScrollTrigger.min.js')) ?>" defer></script>
<script src="<?= e(asset('assets/vendor/lenis.min.js')) ?>" defer></script>
<script src="<?= e(asset($js)) ?>" defer></script>
</body>
</html>
