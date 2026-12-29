<?php
/** Beranda — etalase: hero + pencarian → kategori → produk unggulan → merek → cara pesan → keunggulan → profil → project → artikel → CTA */
page_meta(['title' => '', 'nav' => 'home', 'nav_solid' => true, 'body_class' => 'page-home']);

$productCats = get_product_categories();
$products = get_products(['featured' => 1], 8) ?: get_products([], 8);
$brands = get_brands();
$projects = array_values(array_filter(get_portfolios(null, null, true), fn($p) => empty($p['is_dummy']))); // hanya proyek asli
$projects = array_slice($projects, 0, 4);
$posts = get_posts([], 3);
$intro = company('home_intro');
$stats = setting('stats_is_placeholder', '1') === '1' ? [] : parse_lines(company('stats')['items'], 3); // angka contoh tidak ditampilkan
$why = company('why_elvara');
$whyItems = parse_lines($why['items'], 3);

// foto tiap kategori: produk unggulannya, atau produk pertama
$covers = [];
foreach ($productCats as $c) {
    if ($c['total'] > 0) {
        $covers[$c['slug']] = (get_products(['category' => $c['slug'], 'featured' => 1], 1) ?: get_products(['category' => $c['slug']], 1))[0] ?? null;
    }
}
$filled = array_filter($productCats, fn($c) => !empty($covers[$c['slug']]));
$soon = array_filter($productCats, fn($c) => empty($covers[$c['slug']]));
$showcase = array_slice(array_values(array_filter($covers)), 0, 3);
$heroPhoto = custom_media(setting('hero_image'));
$prodCatSlugs = array_unique(array_filter(array_column($products, 'category_slug')));
require ELVARA_ROOT . '/includes/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container">
    <div class="hero__grid">
      <div class="hero__text">
        <?php if ($eyebrow = trim((string) setting('hero_eyebrow'))): ?><p class="hero__eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
        <h1 id="hero-title"><?= e(setting('hero_headline', 'Solusi untuk kebutuhan komponen PLTS Anda')) ?></h1>
        <p class="hero__sub"><?= e(setting('hero_subheadline')) ?></p>
        <div class="hero__cta">
          <a class="btn btn--primary" href="<?= e(url('hubungi-kami')) ?>"><?= e(setting('hero_cta_primary', 'Minta penawaran')) ?> <?= icon('arrow-right', '', 18) ?></a>
          <a class="btn btn--outline" href="<?= e(url('produk')) ?>"><?= e(setting('hero_cta_secondary', 'Lihat katalog')) ?></a>
        </div>
      </div>
      <?php if ($heroPhoto !== ''): ?>
        <div class="hero__photo"><?= img_tag($heroPhoto, '', ['lazy' => false, 'priority' => true, 'w' => 1200, 'h' => 900]) ?></div>
      <?php elseif ($showcase): ?>
        <div class="hero__show hero__show--<?= count($showcase) ?>">
          <?php foreach ($showcase as $i => $p): ?>
            <a href="<?= e(url('produk/' . $p['slug'])) ?>">
              <?= img_tag($p['image'], $p['name'], ['lazy' => false, 'priority' => $i === 0, 'w' => 1000, 'h' => 750]) ?>
              <span><small><?= e($p['category_name']) ?></small><?= e($p['name']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="finder">
      <?php render_product_search('hero-q', 'Cari tipe atau merek, misalnya X3-MEGA', 'search finder__search'); ?>
      <ul class="pills" aria-label="Pintasan kategori">
        <?php foreach ($filled as $c): ?><li><a class="pill" href="<?= e(url('produk?kategori=' . $c['slug'])) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- ============ KATEGORI ============ -->
<section class="section" id="kategori" aria-labelledby="cat-title">
  <div class="container">
    <div class="section-head section-head--split">
      <h2 id="cat-title" class="h-1" data-split>Belanja per kategori</h2>
      <a class="link-arrow" href="<?= e(url('produk')) ?>" data-reveal>Lihat semua produk <?= icon('arrow-right', '', 18) ?></a>
    </div>
    <div class="cats" data-stagger>
      <?php foreach ($filled as $c): $cv = $covers[$c['slug']]; ?>
        <a class="cat" href="<?= e(url('produk?kategori=' . $c['slug'])) ?>">
          <span class="cat__img"><?= img_tag($cv['image'], '', ['w' => 800, 'h' => 600]) ?></span>
          <span class="cat__name"><?= e($c['name']) ?></span>
          <span class="cat__count"><?= (int)$c['total'] ?> produk</span>
        </a>
      <?php endforeach; ?>
    </div>
    <?php if ($soon): ?>
      <div class="cats-soon" data-stagger>
        <?php foreach ($soon as $c): ?>
          <a href="<?= e(url('produk?kategori=' . $c['slug'])) ?>"><span class="ico"><?= icon($c['icon'] ?: 'box', '', 22) ?></span><span><b><?= e($c['name']) ?></b><small>Tanyakan ketersediaan</small></span></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ PRODUK UNGGULAN ============ -->
<?php if ($products): ?>
<section class="section section--white" id="produk" aria-labelledby="prod-title">
  <div class="container">
    <div class="section-head section-head--split">
      <h2 id="prod-title" class="h-1" data-split>Produk unggulan</h2>
      <ul class="pills" aria-label="Filter kategori produk" data-filter="#home-products" data-reveal>
        <li><button class="pill is-active" type="button" data-filter-value="*">Semua</button></li>
        <?php foreach ($productCats as $c): if (!in_array($c['slug'], $prodCatSlugs, true)) continue; ?>
          <li><button class="pill" type="button" data-filter-value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="shop-grid shop-grid--4" id="home-products" data-stagger>
      <?php foreach ($products as $p) render_product_card($p); ?>
    </div>
    <p class="text-center" style="margin-top:2.6rem" data-reveal><a class="btn btn--navy" href="<?= e(url('produk')) ?>">Lihat semua <?= count_products() ?> produk <?= icon('arrow-right', '', 18) ?></a></p>
  </div>
</section>
<?php endif; ?>

<!-- ============ MEREK ============ -->
<?php if ($brands): ?>
<section class="section" aria-labelledby="brand-title">
  <div class="container">
    <div class="section-head"><h2 id="brand-title" class="h-1" data-split>Belanja per merek</h2></div>
    <div class="brands" data-stagger>
      <?php foreach ($brands as $k => $b): ?>
        <a class="brand" href="<?= e(url('produk?merek=' . $k)) ?>">
          <span class="brand__text">
            <strong><?= e($b['name']) ?></strong>
            <span><?= e(implode(', ', $b['categories'])) ?></span>
            <em><?= (int)$b['total'] ?> produk <?= icon('arrow-right', '', 18) ?></em>
          </span>
          <span class="brand__img"><?= img_tag($b['image'], '', ['w' => 800, 'h' => 600]) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ CARA PESAN ============ -->
<section class="section section--soft" aria-labelledby="order-title">
  <div class="container">
    <div class="section-head"><h2 id="order-title" class="h-1" data-split>Cara pesan</h2></div>
    <?php render_order_steps(); ?>
  </div>
</section>

<!-- ============ KEUNGGULAN + PROFIL ============ -->
<section class="section section--white" aria-labelledby="why-title">
  <div class="container">
    <div class="about-row">
      <div>
        <h2 id="why-title" class="h-1" data-split><?= e($intro['title']) ?></h2>
        <div class="prose" data-reveal><?= $intro['content'] ?></div>
        <?php if ($photo = custom_media($intro['image'])): ?><div class="about-row__img img-reveal"><?= img_tag($photo, '', ['w' => 900, 'h' => 600]) ?></div><?php endif; ?>
        <a class="btn btn--outline" href="<?= e(url('tentang-kami')) ?>" data-reveal>Tentang Elvara <?= icon('arrow-right', '', 18) ?></a>
      </div>
      <?php if ($whyItems): ?>
        <ul class="perks" data-stagger>
          <?php foreach ($whyItems as $w): ?><li><span class="ico"><?= icon($w[2] ?: 'check', '', 22) ?></span><div><h3><?= e($w[0]) ?></h3><p><?= e($w[1]) ?></p></div></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
    <?php if ($stats): ?>
      <div class="stats__grid" data-stagger>
        <?php foreach ($stats as $st): $num = (float)preg_replace('/[^0-9.]/', '', $st[1]); ?>
          <div class="stat">
            <div class="stat__num"><span data-count="<?= e((string)$num) ?>"><?= e($st[1]) ?></span><?php if ($st[2] !== ''): ?><sup><?= e($st[2]) ?></sup><?php endif; ?></div>
            <div class="stat__label"><?= e($st[0]) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ PROJECT PELANGGAN (tampil setelah ada proyek asli) ============ -->
<?php if ($projects): ?>
<section class="section" aria-labelledby="pf-title">
  <div class="container">
    <div class="section-head section-head--split">
      <h2 id="pf-title" class="h-1" data-split>Dipakai di proyek pelanggan</h2>
      <a class="link-arrow" href="<?= e(url('portfolio')) ?>" data-reveal>Lihat semua project <?= icon('arrow-right', '', 18) ?></a>
    </div>
    <div class="pf-grid"><?php foreach ($projects as $p) render_portfolio_card($p); ?></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ ARTIKEL ============ -->
<?php if ($posts): ?>
<section class="section" aria-labelledby="blog-title">
  <div class="container">
    <div class="section-head section-head--split">
      <h2 id="blog-title" class="h-1" data-split>Panduan memilih komponen</h2>
      <a class="link-arrow" href="<?= e(url('blog')) ?>" data-reveal>Lihat semua artikel <?= icon('arrow-right', '', 18) ?></a>
    </div>
    <div class="posts posts--home" data-stagger>
      <?php foreach ($posts as $i => $b) render_post_card($b, $i === 0); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
