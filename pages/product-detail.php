<?php
/** Produk — detail */
$p = get_product($slug);
if (!$p) {
    not_found();
}
$images = get_product_images((int)$p['id']);
if (!$images) {
    $images = [['image' => $p['image'], 'caption' => $p['name']]];
}
$specs = parse_lines($p['specifications'], 2);
$related = get_products(['category' => $p['category_slug'], 'exclude' => $p['id']], 4);
if (count($related) < 3) {
    $related = get_products(['exclude' => $p['id']], 4);
}
page_meta([
    'title' => $p['seo_title'] ?: $p['name'],
    'description' => $p['seo_description'] ?: ($p['short_description'] ?: excerpt($p['description'], 155)),
    'nav' => 'products',
    'image' => $p['image'],
    'og_type' => 'product',
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'description' => $p['short_description'],
        'image' => media_abs($p['image']), 'category' => $p['category_name'], 'url' => abs_url('produk/' . $p['slug']),
    ]],
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner($p['name'], $p['category_name'] ?: 'Produk', '', setting('banner_products'), [['Beranda', url()], ['Produk', url('produk')], [$p['name'], null]]);
$wa = wa_number() !== '';
?>
<section class="section" style="padding-top:clamp(2.5rem,5vw,4rem)">
  <div class="container">
    <div class="pd">
      <div class="gallery" data-gallery>
        <div class="gallery__main">
          <?= img_tag($images[0]['image'], $images[0]['caption'] ?: $p['name'], ['lazy' => false, 'priority' => true, 'w' => 1200, 'h' => 900, 'class' => 'js-main']) ?>
          <?= is_dummy_label($p) ?>
        </div>
        <?php if (count($images) > 1): ?>
          <div class="gallery__thumbs">
            <?php foreach ($images as $i => $im): ?>
              <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-src="<?= e(media($im['image'])) ?>" aria-label="Lihat gambar <?= $i + 1 ?>"><?= img_tag($im['image'], '', ['w' => 120, 'h' => 90]) ?></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="pd__info">
        <span class="eyebrow" data-reveal><?= e($p['category_name'] ?: 'Produk') ?></span>
        <h2 class="pd__title" data-reveal><?= e($p["name"]) ?></h2>
        <p class="lead" data-reveal><?= e($p['short_description']) ?></p>
        <?php if ($specs): ?>
          <ul class="chips" data-reveal>
            <?php foreach (array_slice($specs, 0, 4) as $sp): ?><li><?= e($sp[0]) ?>: <?= e($sp[1]) ?></li><?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <div class="pd__actions" data-reveal>
          <?= product_datasheet_link($p, 'btn btn--navy') ?>
          <a class="btn <?= $wa ? 'btn--wa' : 'btn--primary' ?>" href="<?= e(product_inquiry_url($p)) ?>"<?= $wa ? ' target="_blank" rel="noopener"' : '' ?>><?= icon($wa ? 'whatsapp' : 'message', '', 18) ?> Tanyakan produk</a>
          <a class="btn btn--outline" href="<?= e(url('hubungi-kami?produk=' . urlencode($p['slug']))) ?>">Minta penawaran <?= icon('arrow-right', '', 18) ?></a>
        </div>
        <div class="pd__note" data-reveal><?= icon('alert') ?><span>Harga dan ketersediaan tidak kami cantumkan di sini. Silakan hubungi tim kami untuk penawaran terbaru.</span></div>
      </div>
    </div>

    <div class="tabs" data-tabs>
      <div class="tabs__nav" role="tablist">
        <button type="button" role="tab" class="is-active" aria-selected="true" data-tab="desc">Deskripsi</button>
        <button type="button" role="tab" aria-selected="false" data-tab="spec">Spesifikasi</button>
      </div>
      <div class="tabs__panel" role="tabpanel" data-panel="desc"><div class="prose" style="max-width:820px"><?= $p['description'] ?></div></div>
      <div class="tabs__panel" role="tabpanel" data-panel="spec" hidden>
        <?php if ($specs): ?>
          <table class="spec-table"><tbody><?php foreach ($specs as $sp): ?><tr><th scope="row"><?= e($sp[0]) ?></th><td><?= e($sp[1]) ?></td></tr><?php endforeach; ?></tbody></table>
        <?php else: ?><p class="muted">Spesifikasi akan segera diperbarui.</p><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section section--soft">
  <div class="container">
    <div class="section-head"><span class="eyebrow" data-reveal>Produk terkait</span><h2 class="h-2" data-split>Anda mungkin juga membutuhkan</h2></div>
    <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,280px),1fr))" data-stagger>
      <?php foreach (array_slice($related, 0, 4) as $r) render_product_card($r); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
