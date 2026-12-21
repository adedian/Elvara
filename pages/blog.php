<?php
/** Blog — list with search & categories */
$cat = preg_match('/^[a-z0-9-]+$/', (string)($_GET['kategori'] ?? '')) ? $_GET['kategori'] : null;
$q = trim(mb_substr((string)($_GET['q'] ?? ''), 0, 80));
$cats = get_blog_categories();
$filters = ['category' => $cat, 'q' => $q];
$total = count_posts($filters);
$pg = paginate($total, 9, (int)($_GET['page'] ?? 1));
$posts = get_posts($filters, $pg['per_page'], $pg['offset']);
$curCat = null;
foreach ($cats as $c) {
    if ($c['slug'] === $cat) {
        $curCat = $c;
    }
}
page_meta([
    'title' => $curCat ? $curCat['name'] . ' — Blog' : 'Blog',
    'description' => 'Artikel dan wawasan seputar tenaga surya, energi terbarukan, penyimpanan energi, dan tips perawatan sistem PLTS dari Elvara.',
    'nav' => 'blog',
    'image' => setting('banner_blog'),
    'noindex' => $q !== '' || $pg['page'] > 1,
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner('Blog & Wawasan', 'Latest Insights', 'Artikel, panduan, dan kabar terbaru seputar energi terbarukan.', setting('banner_blog'), [['Beranda', url()], ['Blog', null]]);
?>
<section class="section">
  <div class="container">
    <div class="toolbar" data-reveal>
      <ul class="pills" aria-label="Kategori artikel">
        <li><a class="pill<?= $cat ? '' : ' is-active' ?>" href="<?= e(url('blog' . ($q !== '' ? '?q=' . urlencode($q) : ''))) ?>">Semua</a></li>
        <?php foreach ($cats as $c): if (!$c['total']) continue; ?>
          <li><a class="pill<?= $cat === $c['slug'] ? ' is-active' : '' ?>" href="<?= e(url('blog?kategori=' . $c['slug'] . ($q !== '' ? '&q=' . urlencode($q) : ''))) ?>"><?= e($c['name']) ?> <span class="count"><?= (int)$c['total'] ?></span></a></li>
        <?php endforeach; ?>
      </ul>
      <form class="search" action="<?= e(url('blog')) ?>" method="get" role="search">
        <?php if ($cat): ?><input type="hidden" name="kategori" value="<?= e($cat) ?>"><?php endif; ?>
        <label class="sr-only" for="bq">Cari artikel</label>
        <input id="bq" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari artikel…" maxlength="80">
        <button type="submit" aria-label="Cari"><?= icon('search', '', 20) ?></button>
      </form>
    </div>

    <?php if ($q !== ''): ?>
      <p class="muted" style="margin-bottom:1.6rem"><?= (int)$total ?> artikel ditemukan untuk “<?= e($q) ?>”. <a class="link-arrow" href="<?= e(url('blog')) ?>">Reset</a></p>
    <?php endif; ?>

    <?php if ($posts): ?>
      <div class="posts posts--grid" data-stagger>
        <?php foreach ($posts as $i => $b) render_post_card($b, $i === 0 && $pg['page'] === 1 && $q === '' && !$cat); ?>
      </div>
      <?php render_pagination($pg); ?>
    <?php else: ?>
      <div class="empty"><?= icon('search') ?><h3>Artikel tidak ditemukan</h3><p>Coba kata kunci lain atau pilih kategori berbeda.</p></div>
    <?php endif; ?>
  </div>
</section>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
