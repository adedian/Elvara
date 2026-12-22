<?php
/** Layanan — detail (SEO friendly: /layanan/{slug}) */
$s = get_service($slug);
if (!$s) {
    not_found();
}
$others = get_services(null, null, (int)$s['id']);
$benefits = parse_list($s['benefits']);
$steps = parse_lines($s['process'], 2);
page_meta([
    'title' => $s['seo_title'] ?: $s['title'],
    'description' => $s['seo_description'] ?: ($s['short_description'] ?: excerpt($s['description'], 155)),
    'nav' => 'services',
    'image' => $s['image'],
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'Service', 'name' => $s['title'], 'description' => $s['short_description'],
        'provider' => ['@type' => 'Organization', 'name' => setting('site_name', 'Elvara'), 'url' => abs_url()], 'url' => abs_url('layanan/' . $s['slug']),
    ], [
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => abs_url()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Layanan', 'item' => abs_url('layanan')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $s['title'], 'item' => abs_url('layanan/' . $s['slug'])],
        ],
    ]],
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner($s['title'], $s['category_name'] ?: 'Layanan', $s['short_description'], $s['image'], [['Beranda', url()], ['Layanan', url('layanan')], [$s['title'], null]]);
$wa = wa_link('Halo Elvara, saya ingin berkonsultasi mengenai layanan: ' . $s['title']);
?>
<section class="section">
  <div class="container">
    <div class="detail">
      <div class="detail__main">
        <div class="detail__hero img-reveal"><?= img_tag($s['image'], $s['title'], ['lazy' => false, 'w' => 1200, 'h' => 675]) ?></div>
        <div class="prose" data-reveal><?= $s['description'] ?></div>

        <?php if ($benefits): ?>
          <h2 class="h-3" data-reveal>Keunggulan</h2>
          <div class="benefit-grid" data-stagger>
            <?php foreach ($benefits as $b): ?><div class="benefit"><span class="ico"><?= icon('check', '', 20) ?></span><span><?= e($b) ?></span></div><?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if ($steps): ?>
          <h2 class="h-3" data-reveal>Proses pengerjaan</h2>
          <ol class="steps" data-stagger>
            <?php foreach ($steps as $st): ?><li><div><strong><?= e($st[0]) ?></strong><?php if ($st[1] !== ''): ?><span><?= e($st[1]) ?></span><?php endif; ?></div></li><?php endforeach; ?>
          </ol>
        <?php endif; ?>
      </div>

      <aside class="detail__aside" aria-label="Informasi tambahan">
        <div class="aside-card aside-card--cta" data-reveal>
          <h3>Diskusikan kebutuhan Anda</h3>
          <p>Ceritakan kebutuhan Anda, tim kami bantu carikan solusi yang paling pas.</p>
          <a class="btn btn--primary btn--block" href="<?= e(url('hubungi-kami?layanan=' . urlencode($s['slug']))) ?>">Konsultasi sekarang <?= icon('arrow-right', '', 18) ?></a>
          <?php if ($wa): ?><a class="btn btn--ghost-light btn--block" style="margin-top:.7rem" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', '', 18) ?> WhatsApp</a><?php endif; ?>
        </div>
        <div class="aside-card" data-reveal>
          <h3>Layanan lainnya</h3>
          <ul class="aside-list">
            <?php foreach ($others as $o): ?><li><a href="<?= e(url('layanan/' . $o['slug'])) ?>"><span><?= e($o['title']) ?></span><?= icon('arrow-right') ?></a></li><?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</section>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
