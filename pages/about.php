<?php
/** Tentang Kami */
$ov = company('about_overview');
$vision = company('vision');
$mission = company('mission');
$values = company('core_values');
$commit = company('commitment');
$why = company('why_elvara');
page_meta([
    'title' => 'Tentang Kami',
    'description' => excerpt($ov['content'], 155) ?: setting('default_meta_description'),
    'nav' => 'about',
    'image' => setting('banner_about'),
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'AboutPage', 'name' => 'Tentang Elvara', 'url' => abs_url('tentang-kami'),
    ]],
]);
require ELVARA_ROOT . '/includes/header.php';
render_page_banner('Tentang Elvara', 'Tentang Kami', 'Mitra energi terbarukan yang berfokus pada solusi tenaga surya yang terencana, terukur, dan berkelanjutan.', setting('banner_about'), [['Beranda', url()], ['Tentang Kami', null]]);
$valueItems = parse_lines($values['items'], 3);
$missionItems = parse_lines($mission['items'], 2);
$commitItems = parse_lines($commit['items'], 2);
?>

<!-- Company overview -->
<section class="section" aria-labelledby="ov-title">
  <div class="container">
    <div class="overview">
      <div class="overview__img img-reveal">
        <?= img_tag($ov['image'], 'Tim engineering Elvara', ['w' => 900, 'h' => 970]) ?>
        <div class="overview__tag" data-reveal="zoom">Energi bersih, dirancang untuk bertahan lama.</div>
      </div>
      <div>
        <span class="eyebrow" data-reveal><?= e($ov['subtitle'] ?: 'Company Overview') ?></span>
        <h2 id="ov-title" class="h-1" data-split><?= e($ov['title']) ?></h2>
        <div class="prose" style="margin-top:1.6rem;color:var(--muted)" data-reveal><?= $ov['content'] ?></div>
        <p style="margin-top:2rem" data-reveal><a class="btn btn--navy" href="<?= e(url('layanan')) ?>" data-magnetic>Jelajahi Layanan <?= icon('arrow-right', '', 18) ?></a></p>
      </div>
    </div>
  </div>
</section>

<!-- Vision & Mission -->
<section class="section section--soft" aria-labelledby="vm-title">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Vision &amp; Mission</span>
      <h2 id="vm-title" class="h-1" data-split>Arah yang memandu <em class="accent">setiap</em> langkah kami</h2>
    </div>
    <div class="vm">
      <div class="vm__card vm__card--vision" data-reveal="left">
        <span class="vm__label"><?= icon('eye') ?> <?= e($vision['title'] ?: 'Visi') ?></span>
        <p><?= e($vision['content']) ?></p>
      </div>
      <div class="vm__card vm__card--mission" data-reveal="right">
        <span class="vm__label"><?= icon('target') ?> <?= e($mission['title'] ?: 'Misi') ?></span>
        <ol class="vm__list">
          <?php foreach ($missionItems as $m): ?><li><div><strong><?= e($m[0]) ?></strong><span><?= e($m[1]) ?></span></div></li><?php endforeach; ?>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- Core values -->
<?php if ($valueItems): ?>
<section class="section" aria-labelledby="val-title">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow" data-reveal><?= e($values['subtitle'] ?: 'Core Values') ?></span>
      <h2 id="val-title" class="h-1" data-split><?= e($values['title']) ?></h2>
      <p class="lead" data-reveal><?= e($values['content']) ?></p>
    </div>
    <div class="values" data-stagger>
      <?php foreach ($valueItems as $i => $v): ?>
        <article class="value">
          <span class="value__no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="ico"><?= icon($v[2] ?: 'check', '', 28) ?></span>
          <h3><?= e($v[0]) ?></h3>
          <p><?= e($v[1]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Commitment -->
<section class="commitment" aria-labelledby="cm-title">
  <div class="commitment__bg" data-parallax="0.15"><?= img_tag($commit['image'], '', ['fallback' => 'assets/images/placeholders/banner-farm-dusk.svg']) ?></div>
  <div class="container">
    <div class="commitment__grid on-dark">
      <div>
        <span class="eyebrow" data-reveal><?= e($commit['subtitle'] ?: 'Company Commitment') ?></span>
        <h2 id="cm-title" class="h-1" data-split><?= e($commit['title']) ?></h2>
        <div class="prose" style="margin-top:1.4rem;color:rgba(255,255,255,.8)" data-reveal><?= $commit['content'] ?></div>
      </div>
      <div class="commitment__items" data-stagger>
        <?php foreach ($commitItems as $c): ?>
          <div class="commit-card"><strong><?= icon('check-circle') ?> <?= e($c[0]) ?></strong><span><?= e($c[1]) ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php render_why_section($why, true); ?>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
