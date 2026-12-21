<?php
/** Layanan — list */
$cat = preg_match('/^[a-z0-9-]+$/', (string)($_GET['kategori'] ?? '')) ? $_GET['kategori'] : null;
$cats = get_service_categories();
$services = get_services(null, $cat);
page_meta([
    'title' => 'Layanan',
    'description' => 'Layanan Elvara: Solar PV, EPC, on-grid, off-grid, hybrid, penyimpanan energi, konsultasi, serta pemeliharaan dan dukungan teknis.',
    'nav' => 'services',
    'image' => setting('banner_services'),
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner('Layanan Kami', 'Solusi Terintegrasi', 'Dari konsultasi hingga pemeliharaan — layanan energi terbarukan yang dirancang mengikuti kebutuhan Anda.', setting('banner_services'), [['Beranda', url()], ['Layanan', null]]);
?>
<section class="section">
  <div class="container">
    <div class="toolbar" data-reveal>
      <ul class="pills" aria-label="Filter kategori layanan">
        <li><a class="pill<?= $cat ? '' : ' is-active' ?>" href="<?= e(url('layanan')) ?>">Semua</a></li>
        <?php foreach ($cats as $c): if (!$c['total']) continue; ?>
          <li><a class="pill<?= $cat === $c['slug'] ? ' is-active' : '' ?>" href="<?= e(url('layanan?kategori=' . $c['slug'])) ?>"><?= e($c['name']) ?> <span class="count"><?= (int)$c['total'] ?></span></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php if (!$services): ?>
      <div class="empty"><?= icon('search') ?><p>Belum ada layanan pada kategori ini.</p></div>
    <?php endif; ?>

    <?php foreach ($services as $i => $s): $benefits = array_slice(parse_list($s['benefits']), 0, 3); ?>
      <article class="svc-row">
        <div class="svc-row__img img-reveal">
          <?= img_tag($s['image'], $s['title'], ['w' => 1100, 'h' => 760]) ?>
          <span class="svc-row__no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <?= is_dummy_label($s) ?>
        </div>
        <div data-reveal>
          <span class="svc-row__ico"><?= icon($s['icon'] ?: 'sun', '', 28) ?></span>
          <?php if ($s['category_name']): ?><span class="eyebrow"><?= e($s['category_name']) ?></span><?php endif; ?>
          <h2 class="h-2"><?= e($s['title']) ?></h2>
          <p><?= e($s['short_description']) ?></p>
          <?php if ($benefits): ?>
            <ul class="tick-list"><?php foreach ($benefits as $b): ?><li><?= icon('check') ?><span><?= e($b) ?></span></li><?php endforeach; ?></ul>
          <?php endif; ?>
          <a class="btn btn--navy" href="<?= e(url('layanan/' . $s['slug'])) ?>">Pelajari Selengkapnya <?= icon('arrow-right', '', 18) ?></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
