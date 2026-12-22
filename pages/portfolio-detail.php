<?php
/** Portfolio — detail */
$p = get_portfolio($slug);
if (!$p) {
    not_found();
}
$gallery = get_portfolio_images((int)$p['id']);
[$prev, $next] = get_portfolio_neighbors($p);
$related = get_portfolios(3, $p['category_slug'], false, (int)$p['id']);
page_meta([
    'title' => $p['seo_title'] ?: $p['title'],
    'description' => $p['seo_description'] ?: ($p['short_description'] ?: excerpt($p['description'], 155)),
    'nav' => 'portfolio',
    'image' => $p['cover_image'],
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'CreativeWork', 'name' => $p['title'], 'description' => $p['short_description'],
        'image' => media_abs($p['cover_image']), 'url' => abs_url('portfolio/' . $p['slug']),
    ]],
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner($p['title'], $p['category_name'] ?: 'Portofolio', $p['short_description'], $p['cover_image'], [['Beranda', url()], ['Portofolio', url('portfolio')], [$p['title'], null]]);
?>
<section class="section" style="padding-top:0">
  <div class="container">
    <dl class="meta-bar" data-reveal>
      <div><dt><?= icon('map-pin') ?> Lokasi</dt><dd><?= e($p['location'] ?: '—') ?></dd></div>
      <div><dt><?= icon('tag') ?> Kategori</dt><dd><?= e($p['category_name'] ?: '—') ?></dd></div>
      <div><dt><?= icon('zap') ?> Kapasitas</dt><dd><?= e($p['capacity'] ?: '—') ?></dd></div>
      <div><dt><?= icon('calendar') ?> Tahun</dt><dd><?= e($p['year'] ?: '—') ?></dd></div>
      <?php if ($p['client']): ?><div><dt><?= icon('building') ?> Klien</dt><dd><?= e($p['client']) ?></dd></div><?php endif; ?>
    </dl>

    <div class="overview" style="margin-top:clamp(3rem,6vw,5rem);align-items:start">
      <div>
        <span class="eyebrow" data-reveal>Tentang proyek</span>
        <h2 class="h-2" data-split><?= e($p['title']) ?></h2>
      </div>
      <div class="prose" data-reveal><?= $p['description'] ?></div>
    </div>

    <?php if ($gallery): ?>
      <h2 class="h-3" style="margin:clamp(3rem,6vw,5rem) 0 1.6rem" data-reveal>Galeri proyek</h2>
      <div class="mosaic" data-stagger>
        <?php foreach ($gallery as $g): ?>
          <a href="<?= e(media($g['image'])) ?>" target="_blank" rel="noopener" aria-label="Buka gambar galeri"><?= img_tag($g['image'], $g['caption'] ?: $p['title']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($prev || $next): ?>
      <nav class="proj-nav" style="margin-top:clamp(3rem,6vw,5rem)" aria-label="Proyek lainnya" data-reveal>
        <?php if ($prev): ?><a href="<?= e(url('portfolio/' . $prev['slug'])) ?>"><?= icon('arrow-left', '', 22) ?><div><small>Sebelumnya</small><strong><?= e($prev['title']) ?></strong></div></a><?php endif; ?>
        <?php if ($next): ?><a class="next" href="<?= e(url('portfolio/' . $next['slug'])) ?>"><div><small>Berikutnya</small><strong><?= e($next['title']) ?></strong></div><?= icon('arrow-right', '', 22) ?></a><?php endif; ?>
      </nav>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
<section class="section section--soft">
  <div class="container">
    <div class="section-head"><span class="eyebrow" data-reveal>Proyek serupa</span><h2 class="h-2" data-split>Lihat proyek lainnya</h2></div>
    <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,320px),1fr))">
      <?php foreach ($related as $r) { echo '<div style="min-height:340px;position:relative;display:grid">'; render_portfolio_card($r); echo '</div>'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
