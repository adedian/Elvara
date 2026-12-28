<?php
/** Portfolio — grid editorial + filter */
$cats = array_filter(get_portfolio_categories(), fn($c) => $c['total'] > 0);
$items = get_portfolios(null, null, true);
page_meta([
    'title' => 'Project',
    'description' => 'Contoh pemakaian komponen PLTS dari Elvara di proyek pelanggan: komersial, utilitas, residensial, off-grid, hybrid, dan penyimpanan energi.',
    'nav' => 'portfolio',
    'image' => setting('banner_portfolio'),
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner('Project Pelanggan', '', 'Proyek PLTS milik pelanggan yang memakai komponen dari Elvara.', setting('banner_portfolio'), [['Beranda', url()], ['Project', null]]);
?>
<section class="section">
  <div class="container container--wide">
    <?php if ($cats): ?>
      <ul class="pills" style="margin-bottom:2.4rem" aria-label="Filter kategori project" data-filter="#pf-all" data-filter-grid data-reveal>
        <li><button class="pill is-active" type="button" data-filter-value="*">Semua <span class="count"><?= count($items) ?></span></button></li>
        <?php foreach ($cats as $c): ?><li><button class="pill" type="button" data-filter-value="<?= e($c['slug']) ?>"><?= e($c['name']) ?> <span class="count"><?= (int)$c['total'] ?></span></button></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <?php if ($items): ?>
      <div class="pf-grid" id="pf-all"><?php foreach ($items as $p) render_portfolio_card($p); ?></div>
    <?php else: ?>
      <div class="empty"><?= icon('image') ?><p>Project akan segera diperbarui.</p></div>
    <?php endif; ?>
  </div>
</section>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
