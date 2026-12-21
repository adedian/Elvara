<?php
/** Homepage — storytelling sequence: hero → marquee → intro → stats → services → products → why → portfolio → blog → CTA */
$siteName = setting('site_name', 'Elvara');
page_meta(['title' => '', 'nav' => 'home', 'body_class' => 'page-home']);

$services = get_services(8);
$productCats = get_product_categories();
$products = get_products(['featured' => 1], 8) ?: get_products([], 8);
$pfAll = get_portfolios(6, null, true);
$posts = get_posts([], 3);
$intro = company('home_intro');
$stats = parse_lines(company('stats')['items'], 3);
$why = company('why_elvara');
$whyItems = parse_lines($why['items'], 3);
$commit = parse_lines($intro['items'], 3);

$prodCatSlugs = array_unique(array_filter(array_column($products, 'category_slug')));
$pfCatSlugs = array_unique(array_filter(array_column($pfAll, 'category_slug')));
$chipMap = ['solar-pv-system' => 'Solar PV', 'on-grid-solar-system' => 'On-Grid', 'off-grid-solar-system' => 'Off-Grid', 'hybrid-solar-system' => 'Hybrid', 'energy-storage-solution' => 'Storage'];
$chips = [];
foreach ($services as $s) {
    if (isset($chipMap[$s['slug']])) {
        $chips[] = [$chipMap[$s['slug']], 'layanan/' . $s['slug'], $s['icon']];
    }
}
$marquee = ['Solar PV', 'EPC', 'On-Grid', 'Off-Grid', 'Hybrid', 'Energy Storage', 'Monitoring', 'Maintenance'];
require ELVARA_ROOT . '/includes/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__bg" data-hero-bg><?= img_tag(setting('hero_image'), '', ['lazy' => false, 'priority' => true, 'w' => 1920, 'h' => 1080, 'fallback' => 'assets/images/placeholders/hero-solar-farm.svg']) ?></div>
  <div class="hero__ring" aria-hidden="true"></div>
  <div class="container">
    <div class="hero__content">
      <span class="hero__eyebrow" data-hero-fade><i><?= icon('sun') ?></i> <?= e(setting('hero_eyebrow', 'Renewable Energy Solution')) ?></span>
      <h1 id="hero-title" class="h-display" data-split><?= accent_headline(setting('hero_headline', 'Powering a Sustainable Future')) ?></h1>
      <p class="hero__sub" data-hero-fade><?= e(setting('hero_subheadline')) ?></p>
      <div class="hero__cta" data-hero-fade>
        <a class="btn btn--primary" href="<?= e(url('hubungi-kami')) ?>" data-magnetic><?= e(setting('hero_cta_primary', 'Konsultasi Sekarang')) ?> <?= icon('arrow-right', '', 18) ?></a>
        <a class="btn btn--ghost-light" href="#solusi" data-scroll><?= e(setting('hero_cta_secondary', 'Jelajahi Solusi Kami')) ?> <?= icon('arrow-down', '', 18) ?></a>
      </div>
    </div>
  </div>
  <div class="hero__bottom" data-hero-fade>
    <div class="container">
      <a class="scroll-cue" href="#tentang" data-scroll><i></i> Scroll</a>
      <?php if ($chips): ?>
        <div class="hero__chips" aria-label="Pintasan layanan">
          <?php foreach ($chips as $c): ?><a href="<?= e(url($c[1])) ?>"><?= icon($c[2] ?: 'sun') ?> <?= e($c[0]) ?></a><?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============ MARQUEE ============ -->
<div class="marquee" aria-hidden="true">
  <div class="marquee__track">
    <?php for ($g = 0; $g < 2; $g++): ?>
      <div class="marquee__group">
        <?php foreach ($marquee as $m): ?><span class="marquee__item"><?= e($m) ?> <?= icon('sun') ?></span><?php endforeach; ?>
      </div>
    <?php endfor; ?>
  </div>
</div>

<!-- ============ INTRO ============ -->
<section class="section" id="tentang" aria-labelledby="intro-title">
  <div class="container">
    <div class="intro">
      <div class="intro__media">
        <div class="intro__img1 img-reveal"><?= img_tag($intro['image'], 'Instalasi panel surya pada atap bangunan', ['w' => 900, 'h' => 1040]) ?></div>
        <div class="intro__img2" data-reveal="zoom"><?= img_tag($intro['image_secondary'], 'Hamparan panel surya', ['w' => 500, 'h' => 500]) ?></div>
        <div class="intro__badge" data-reveal="zoom" aria-hidden="true">
          <svg viewBox="0 0 120 120"><defs><path id="circ" d="M60,60 m-45,0 a45,45 0 1,1 90,0 a45,45 0 1,1 -90,0"/></defs><text><textPath href="#circ" textLength="278" lengthAdjust="spacing">Sustainable • Reliable • Innovative • </textPath></text></svg>
          <?= icon('sun', '', 34) ?>
        </div>
      </div>
      <div class="intro__text">
        <span class="eyebrow" data-reveal><?= e($intro['subtitle'] ?: 'Tentang Elvara') ?></span>
        <h2 id="intro-title" class="h-1" data-split><?= e($intro['title']) ?></h2>
        <div class="prose" data-reveal><?= $intro['content'] ?></div>
        <?php if ($commit): ?>
          <ul class="commit-list" data-stagger>
            <?php foreach ($commit as $c): ?>
              <li><span class="ico"><?= icon($c[2] ?: 'check', '', 24) ?></span><div><strong><?= e($c[0]) ?></strong><span><?= e($c[1]) ?></span></div></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <a class="btn btn--navy" href="<?= e(url('tentang-kami')) ?>" data-reveal data-magnetic>Selengkapnya <?= icon('arrow-right', '', 18) ?></a>
      </div>
    </div>
  </div>
</section>

<!-- ============ STATS ============ -->
<?php if ($stats): ?>
<section class="stats" aria-label="Sorotan perusahaan">
  <div class="container">
    <div class="stats__grid" data-stagger>
      <?php foreach ($stats as $st): $num = (float)preg_replace('/[^0-9.]/', '', $st[1]); ?>
        <div class="stat">
          <div class="stat__num"><span data-count="<?= e((string)$num) ?>"><?= e($st[1]) ?></span><?php if ($st[2] !== ''): ?><sup><?= e($st[2]) ?></sup><?php endif; ?></div>
          <div class="stat__label"><?= e($st[0]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (setting('stats_is_placeholder', '1') === '1'): ?>
      <p class="stats__note" data-reveal><?= icon('alert') ?> Data contoh (placeholder) — bukan angka aktual perusahaan. Ubah melalui Admin › Tentang Kami.</p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- ============ SERVICES ============ -->
<section class="section section--white" id="solusi" aria-labelledby="svc-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow" data-reveal>Layanan Kami</span>
        <h2 id="svc-title" class="h-1" data-split>Solusi energi surya dari <em class="accent">hulu</em> ke hilir</h2>
      </div>
      <div>
        <p class="lead" data-reveal>Dari konsultasi hingga pemeliharaan, kami menghadirkan layanan terintegrasi yang dirancang mengikuti kebutuhan dan kondisi lokasi Anda.</p>
      </div>
    </div>
    <div class="bento">
      <?php foreach ($services as $i => $s) render_service_card($s, $i); ?>
    </div>
    <p class="text-center" style="margin-top:2.6rem" data-reveal><a class="btn btn--outline" href="<?= e(url('layanan')) ?>">Lihat Semua Layanan <?= icon('arrow-right', '', 18) ?></a></p>
  </div>
</section>

<!-- ============ PRODUCTS ============ -->
<?php if ($products): ?>
<section class="section section--soft" id="produk" aria-labelledby="prod-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow" data-reveal>Katalog Produk</span>
        <h2 id="prod-title" class="h-1" data-split>Perangkat andal untuk <em class="accent">sistem</em> Anda</h2>
      </div>
      <ul class="pills" role="tablist" aria-label="Filter kategori produk" data-filter="#home-products" data-reveal>
        <li><button class="pill is-active" type="button" data-filter-value="*">Semua</button></li>
        <?php foreach ($productCats as $c): if (!in_array($c['slug'], $prodCatSlugs, true)) continue; ?>
          <li><button class="pill" type="button" data-filter-value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="container">
    <div class="carousel" data-carousel>
      <div class="carousel__track" id="home-products" tabindex="0" aria-label="Daftar produk">
        <?php foreach ($products as $p) render_product_card($p); ?>
      </div>
      <div class="carousel__bar">
        <div class="carousel__progress"><i></i></div>
        <div class="carousel__nav">
          <button class="icon-btn" type="button" data-carousel-prev aria-label="Produk sebelumnya"><?= icon('arrow-left', '', 20) ?></button>
          <button class="icon-btn" type="button" data-carousel-next aria-label="Produk berikutnya"><?= icon('arrow-right', '', 20) ?></button>
        </div>
      </div>
    </div>
    <p class="text-center" style="margin-top:2.4rem" data-reveal><a class="btn btn--navy" href="<?= e(url('produk')) ?>">Lihat Semua Produk <?= icon('arrow-right', '', 18) ?></a></p>
  </div>
</section>
<?php endif; ?>

<!-- ============ WHY ELVARA ============ -->
<?php if ($whyItems): ?>
<section class="section section--white" aria-labelledby="why-title">
  <div class="container">
    <div class="why">
      <div class="why__side">
        <span class="eyebrow" data-reveal><?= e($why['subtitle'] ?: 'Why Elvara') ?></span>
        <h2 id="why-title" class="h-1" data-split><?= e($why['title']) ?></h2>
        <p class="lead" style="margin-top:1.2rem" data-reveal><?= e($why['content']) ?></p>
        <div class="why__figure img-reveal">
          <?= img_tag($why['image'], 'Tim engineering Elvara di lapangan', ['w' => 900, 'h' => 720]) ?>
          <div class="why__badge"><span class="ico"><?= icon('leaf', '', 24) ?></span><div><strong>Berkelanjutan</strong><span>Untuk masa depan lebih bersih</span></div></div>
        </div>
      </div>
      <ol class="why__list" data-stagger>
        <?php foreach ($whyItems as $i => $w): ?>
          <li class="why__row">
            <span class="why__no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <div>
              <h3><?= e($w[0]) ?> <?= icon($w[2] ?: 'arrow-up-right') ?></h3>
              <p><?= e($w[1]) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ PORTFOLIO ============ -->
<?php if ($pfAll): ?>
<section class="section" aria-labelledby="pf-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow" data-reveal>Portfolio</span>
        <h2 id="pf-title" class="h-1" data-split>Proyek yang kami <em class="accent">wujudkan</em></h2>
      </div>
      <ul class="pills" aria-label="Filter kategori portfolio" data-filter="#home-portfolio" data-filter-grid data-reveal>
        <li><button class="pill is-active" type="button" data-filter-value="*">Semua</button></li>
        <?php foreach (get_portfolio_categories() as $c): if (!in_array($c['slug'], $pfCatSlugs, true)) continue; ?>
          <li><button class="pill" type="button" data-filter-value="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="pf-grid" id="home-portfolio">
      <?php foreach ($pfAll as $p) render_portfolio_card($p); ?>
    </div>
    <p class="text-center" style="margin-top:2.6rem" data-reveal><a class="btn btn--navy" href="<?= e(url('portfolio')) ?>">Lihat Semua Portfolio <?= icon('arrow-right', '', 18) ?></a></p>
  </div>
</section>
<?php endif; ?>

<!-- ============ BLOG ============ -->
<?php if ($posts): ?>
<section class="section section--soft" aria-labelledby="blog-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <span class="eyebrow" data-reveal>Latest Insights</span>
        <h2 id="blog-title" class="h-1" data-split>Wawasan terbaru seputar <em class="accent">energi</em> surya</h2>
      </div>
      <a class="link-arrow" href="<?= e(url('blog')) ?>" data-reveal>Lihat Semua Artikel <?= icon('arrow-right', '', 18) ?></a>
    </div>
    <div class="posts posts--home" data-stagger>
      <?php foreach ($posts as $i => $b) render_post_card($b, $i === 0); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
