<?php
/** Produk — katalog dengan pencarian, filter kategori & merek, dan urutan */
$cat = preg_match('/^[a-z0-9-]+$/', (string)($_GET['kategori'] ?? '')) ? $_GET['kategori'] : null;
$brandKey = preg_match('/^[a-z0-9-]+$/', (string)($_GET['merek'] ?? '')) ? $_GET['merek'] : null;
$q = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 80));
$sort = isset(PRODUCT_SORTS[(string)($_GET['urut'] ?? '')]) ? $_GET['urut'] : 'rekomendasi';
$cats = get_product_categories();
$brands = get_brands();
$curBrand = $brands[$brandKey] ?? null;
$brandKey = $curBrand ? $brandKey : null;
$filters = ['category' => $cat, 'brand' => $curBrand['name'] ?? null, 'q' => $q, 'sort' => $sort];
$total = count_products($filters);
$pg = paginate($total, 12, (int)($_GET['page'] ?? 1));
$products = get_products($filters, $pg['per_page'], $pg['offset']);
$curCat = null;
foreach ($cats as $c) {
    if ($c['slug'] === $cat) {
        $curCat = $c;
    }
}
/** Tautan katalog dengan sebagian filter diganti (null = dihapus); halaman kembali ke 1. */
$link = fn(array $set): string => url(rtrim('produk?' . http_build_query(array_filter(array_merge(
    ['kategori' => $cat, 'merek' => $brandKey, 'q' => $q, 'urut' => $sort === 'rekomendasi' ? null : $sort], $set))), '?'));
$heading = trim(($curCat['name'] ?? '') . ($curBrand ? ' ' . $curBrand['name'] : '')) ?: 'Katalog Produk';

page_meta([
    'title' => $heading === 'Katalog Produk' ? 'Produk' : $heading . ' — Produk',
    'description' => 'Katalog komponen PLTS Elvara: solar panel, inverter, battery energy storage, mounting system, monitoring, komponen kelistrikan, EV charging, dan solar pump.',
    'nav' => 'products',
    'image' => setting('banner_products'),
    'noindex' => $q !== '' || $pg['page'] > 1 || $sort !== 'rekomendasi',
]);
require ELVARA_ROOT . '/includes/header.php';
$crumbs = [['Beranda', url()], ['Produk', $heading === 'Katalog Produk' ? null : url('produk')]];
if ($heading !== 'Katalog Produk') {
    $crumbs[] = [$heading, null];
}
render_page_banner($heading, '', ($curCat['description'] ?? '') ?: 'Cek spesifikasi, unduh datasheet, lalu minta harga untuk produk yang Anda butuhkan.', setting('banner_products'), $crumbs);
?>
<section class="section section--shop">
  <div class="container">
    <div class="shop">
      <aside class="shop__side" aria-label="Filter produk">
        <?php render_product_search('pq', 'Cari produk…', 'search', $q, ['kategori' => $cat, 'merek' => $brandKey]); ?>
        <details class="facet" open>
          <summary>Kategori <?= icon('chevron-down', '', 16) ?></summary>
          <ul>
            <li><a class="<?= $cat ? '' : 'is-active' ?>" href="<?= e($link(['kategori' => null])) ?>">Semua kategori</a></li>
            <?php foreach ($cats as $c): ?>
              <li><a class="<?= $cat === $c['slug'] ? 'is-active' : '' ?>" href="<?= e($link(['kategori' => $c['slug']])) ?>"><?= e($c['name']) ?> <span><?= (int)$c['total'] ?></span></a></li>
            <?php endforeach; ?>
          </ul>
        </details>
        <?php if ($brands): ?>
          <details class="facet" open>
            <summary>Merek <?= icon('chevron-down', '', 16) ?></summary>
            <ul>
              <li><a class="<?= $brandKey ? '' : 'is-active' ?>" href="<?= e($link(['merek' => null])) ?>">Semua merek</a></li>
              <?php foreach ($brands as $k => $b): ?>
                <li><a class="<?= $brandKey === $k ? 'is-active' : '' ?>" href="<?= e($link(['merek' => $k])) ?>"><?= e($b['name']) ?> <span><?= (int)$b['total'] ?></span></a></li>
              <?php endforeach; ?>
            </ul>
          </details>
        <?php endif; ?>
      </aside>

      <div class="shop__main">
        <div class="shop__bar">
          <p><b><?= (int)$total ?> produk</b><?= $q !== '' ? ' untuk “' . e($q) . '”' : '' ?><?php if ($q !== '' || $cat || $brandKey): ?> <a href="<?= e(url('produk')) ?>">Hapus filter</a><?php endif; ?></p>
          <ul class="pills" aria-label="Urutkan">
            <?php foreach (PRODUCT_SORTS as $k => $s): ?><li><a class="pill<?= $sort === $k ? ' is-active' : '' ?>" href="<?= e($link(['urut' => $k === 'rekomendasi' ? null : $k])) ?>"><?= e($s[0]) ?></a></li><?php endforeach; ?>
          </ul>
        </div>

        <?php if ($products): ?>
          <div class="shop-grid" data-stagger>
            <?php foreach ($products as $p) render_product_card($p); ?>
          </div>
          <?php render_pagination($pg); ?>
        <?php elseif ($curCat && !$curCat['total']): $wa = wa_link('Halo Elvara, saya ingin menanyakan ketersediaan produk kategori ' . $curCat['name'] . '.'); ?>
          <div class="empty"><?= icon($curCat['icon'] ?: 'box') ?><h3>Katalog <?= e($curCat['name']) ?> sedang disiapkan</h3><p>Sampaikan kebutuhan Anda, tim kami akan mengecek ketersediaannya.</p>
            <a class="btn btn--primary" href="<?= e($wa ?: url('hubungi-kami')) ?>"<?= $wa ? ' target="_blank" rel="noopener"' : '' ?>>Tanyakan ketersediaan</a></div>
        <?php else: ?>
          <div class="empty"><?= icon('search') ?><h3>Produk tidak ditemukan</h3><p>Coba kata kunci lain atau hapus sebagian filter.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
