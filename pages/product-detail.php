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
$brand = product_brand($p);
$brandKey = $brand !== '' ? trim(strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $brand)), '-') : '';
$related = get_products(['category' => $p['category_slug'], 'exclude' => $p['id']], 4);
if (count($related) < 3) {
    $related = get_products(['exclude' => $p['id']], 4);
}
page_meta([
    'title' => $p['seo_title'] ?: $p['name'],
    'description' => $p['seo_description'] ?: ($p['short_description'] ?: excerpt($p['description'], 155)),
    'nav' => 'products',
    'nav_solid' => true,
    'image' => $p['image'],
    'og_type' => 'product',
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'description' => $p['short_description'],
        'image' => media_abs($p['image']), 'brand' => $brand !== '' ? ['@type' => 'Brand', 'name' => $brand] : null, 'category' => $p['category_name'], 'url' => abs_url('produk/' . $p['slug']),
    ]],
]);
require ELVARA_ROOT . '/includes/header.php';
$wa = wa_number() !== '';
?>
<section class="section section--product">
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb breadcrumb--dark">
      <li><a href="<?= e(url()) ?>">Beranda</a></li>
      <li><a href="<?= e(url('produk')) ?>">Produk</a></li>
      <?php if ($p['category_slug']): ?><li><a href="<?= e(url('produk?kategori=' . $p['category_slug'])) ?>"><?= e($p['category_name']) ?></a></li><?php endif; ?>
      <li aria-current="page"><?= e($p['name']) ?></li>
    </ol></nav>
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
        <?php if ($brand !== ''): ?><a class="pd__brand" href="<?= e(url('produk?merek=' . $brandKey)) ?>"><?= e($brand) ?></a><?php endif; ?>
        <h1 class="pd__title"><?= e($p['name']) ?></h1>
        <p class="lead"><?= e($p['short_description']) ?></p>
        <?php if ($specs): ?>
          <dl class="pd__specs">
            <?php foreach (array_slice(array_filter($specs, fn($sp) => $sp[0] !== 'Merek'), 0, 5) as $sp): ?><div><dt><?= e($sp[0]) ?></dt><dd><?= e($sp[1]) ?></dd></div><?php endforeach; ?>
          </dl>
        <?php endif; ?>
        <div class="buybox">
          <p><strong>Harga lewat penawaran</strong>Sebutkan tipe dan jumlahnya, kami balas dengan harga dan ketersediaan terbaru.</p>
          <a class="btn <?= $wa ? 'btn--wa' : 'btn--primary' ?> btn--block" href="<?= e(product_inquiry_url($p)) ?>"<?= $wa ? ' target="_blank" rel="noopener"' : '' ?>><?= icon($wa ? 'whatsapp' : 'message', '', 18) ?> Tanya harga<?= $wa ? ' via WhatsApp' : '' ?></a>
          <div class="buybox__row">
            <?php if ($wa): ?><a class="btn btn--outline" href="<?= e(url('hubungi-kami?produk=' . urlencode($p['slug']))) ?>">Isi formulir</a><?php endif; ?>
            <?= product_datasheet_link($p, 'btn btn--outline') ?>
          </div>
        </div>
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
    <div class="section-head"><h2 class="h-2" data-split>Produk sejenis</h2></div>
    <div class="shop-grid shop-grid--4" data-stagger>
      <?php foreach (array_slice($related, 0, 4) as $r) render_product_card($r); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
