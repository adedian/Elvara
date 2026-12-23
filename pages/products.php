<?php
/** Produk — katalog dengan pencarian & filter kategori */
$cat = preg_match('/^[a-z0-9-]+$/', (string)($_GET['kategori'] ?? '')) ? $_GET['kategori'] : null;
$q = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 80));
$cats = get_product_categories();
$filters = ['category' => $cat, 'q' => $q];
$total = count_products($filters);
$pg = paginate($total, 9, (int)($_GET['page'] ?? 1));
$products = get_products($filters, $pg['per_page'], $pg['offset']);
$curCat = null;
foreach ($cats as $c) {
    if ($c['slug'] === $cat) {
        $curCat = $c;
    }
}
page_meta([
    'title' => $curCat ? $curCat['name'] . ' — Produk' : 'Produk',
    'description' => 'Katalog produk Elvara: solar panel, inverter, battery energy storage, mounting system, monitoring, komponen kelistrikan, EV charging, dan solar pump.',
    'nav' => 'products',
    'image' => setting('banner_products'),
    'noindex' => $q !== '' || $pg['page'] > 1,
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner('Katalog Produk', 'Produk', 'Perangkat dan komponen tenaga surya pilihan kami. Hubungi kami untuk informasi dan penawaran.', setting('banner_products'), [['Beranda', url()], ['Produk', null]]);
?>
<section class="section">
  <div class="container">
    <div class="toolbar" data-reveal>
      <ul class="pills" aria-label="Kategori produk">
        <li><a class="pill<?= $cat ? '' : ' is-active' ?>" href="<?= e(url('produk' . ($q !== '' ? '?q=' . urlencode($q) : ''))) ?>">Semua</a></li>
        <?php foreach ($cats as $c): ?>
          <li><a class="pill<?= $cat === $c['slug'] ? ' is-active' : '' ?>" href="<?= e(url('produk?kategori=' . $c['slug'] . ($q !== '' ? '&q=' . urlencode($q) : ''))) ?>"><?= e($c['name']) ?> <span class="count"><?= (int)$c['total'] ?></span></a></li>
        <?php endforeach; ?>
      </ul>
      <form class="search" action="<?= e(url('produk')) ?>" method="get" role="search">
        <?php if ($cat): ?><input type="hidden" name="kategori" value="<?= e($cat) ?>"><?php endif; ?>
        <label class="sr-only" for="pq">Cari produk</label>
        <input id="pq" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari produk…" maxlength="80">
        <button type="submit" aria-label="Cari"><?= icon('search', '', 20) ?></button>
      </form>
    </div>

    <?php if ($q !== '' || $cat): ?>
      <p class="muted" style="margin-bottom:1.6rem"><?= (int)$total ?> produk ditemukan<?= $q !== '' ? ' untuk “' . e($q) . '”' : '' ?><?= $curCat ? ' di kategori ' . e($curCat['name']) : '' ?>. <a class="link-arrow" href="<?= e(url('produk')) ?>">Reset</a></p>
    <?php endif; ?>

    <?php if ($products): ?>
      <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr))" data-stagger>
        <?php foreach ($products as $p) render_product_card($p); ?>
      </div>
      <?php render_pagination($pg); ?>
    <?php else: ?>
      <div class="empty"><?= icon('search') ?><h3>Produk tidak ditemukan</h3><p>Coba kata kunci lain atau pilih kategori yang berbeda.</p></div>
    <?php endif; ?>
  </div>
</section>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
