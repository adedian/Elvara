<?php
/**
 * ELVARA — reusable front-end components (return/echo HTML).
 */
declare(strict_types=1);

function img_tag(?string $path, string $alt, array $o = []): string
{
    $o += ['class' => '', 'lazy' => true, 'w' => null, 'h' => null, 'fallback' => 'assets/images/placeholders/banner-farm-day.svg', 'priority' => false, 'sizes' => ''];
    $attr = 'src="' . e(media($path, $o['fallback'])) . '" alt="' . e($alt) . '"';
    if ($o['class'] !== '') {
        $attr .= ' class="' . e($o['class']) . '"';
    }
    if ($o['w'] && $o['h']) {
        $attr .= ' width="' . (int)$o['w'] . '" height="' . (int)$o['h'] . '"';
    }
    $attr .= $o['priority'] ? ' fetchpriority="high" decoding="async"' : ($o['lazy'] ? ' loading="lazy" decoding="async"' : '');
    return '<img ' . $attr . '>';
}

/** Gambar yang diunggah lewat admin, atau '' bila masih ilustrasi bawaan. */
function custom_media(?string $path): string
{
    $path = trim((string)$path);
    return $path === '' || str_starts_with($path, 'assets/images/placeholders/') ? '' : $path;
}

/** Kotak pencarian katalog. */
function render_product_search(string $id, string $placeholder = 'Cari produk…', string $class = 'search', string $value = '', array $keep = []): void
{
    ?>
<form class="<?= e($class) ?>" action="<?= e(url('produk')) ?>" method="get" role="search">
  <?php foreach (array_filter($keep) as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
  <label class="sr-only" for="<?= e($id) ?>">Cari produk</label>
  <input id="<?= e($id) ?>" type="search" name="q" value="<?= e($value) ?>" placeholder="<?= e($placeholder) ?>" maxlength="80">
  <button type="submit" aria-label="Cari"><?= icon('search', '', 20) ?></button>
</form>
    <?php
}

function render_page_banner(string $title, string $eyebrow = '', string $sub = '', ?string $image = null, array $crumbs = []): void
{
    $crumbs = $crumbs ?: [['Beranda', url()], [$title, null]];
    ?>
<section class="banner" data-banner>
  <div class="banner__bg" data-parallax="0.12"><?= img_tag($image, '', ['lazy' => false, 'priority' => true, 'w' => 1920, 'h' => 900]) ?></div>
  <div class="container">
    <div class="banner__inner">
      <nav aria-label="Breadcrumb" data-hero-fade>
        <ol class="breadcrumb">
          <?php foreach ($crumbs as $i => [$label, $href]): ?>
            <li<?= $href === null ? ' aria-current="page"' : '' ?>><?= $href ? '<a href="' . e($href) . '">' . e($label) . '</a>' : e($label) ?></li>
          <?php endforeach; ?>
        </ol>
      </nav>
      <?php if ($eyebrow): ?><span class="eyebrow" data-hero-fade><?= e($eyebrow) ?></span><?php endif; ?>
      <h1 data-split><?= e($title) ?></h1>
      <?php if ($sub): ?><p data-hero-fade><?= e($sub) ?></p><?php endif; ?>
    </div>
  </div>
</section>
    <?php
}

function product_inquiry_url(array $p): string
{
    $msg = 'Halo Elvara, saya ingin menanyakan harga dan ketersediaan: ' . $p['name'] . ' (' . abs_url('produk/' . $p['slug']) . ')';
    $wa = wa_link($msg);
    return $wa !== '' ? $wa : url('hubungi-kami?produk=' . urlencode($p['slug']));
}

/** Public URL of a product datasheet, or '' when none is set (or the uploaded file is missing). */
function product_datasheet_url(array $p): string
{
    $d = trim((string)($p['datasheet'] ?? ''));
    if (preg_match('#^https?://#i', $d)) {
        return $d;
    }
    return str_starts_with($d, 'uploads/') && !str_contains($d, '..') && is_file(ELVARA_ROOT . '/' . $d) ? url($d) : '';
}

/** Datasheet button: downloads the PDF, or asks the team for it when the product has none yet. */
function product_datasheet_link(array $p, string $class, bool $short = false, int $size = 18): string
{
    $url = product_datasheet_url($p);
    if ($url !== '') {
        $external = (bool)preg_match('#^https?://#i', $url);
        $attr = $external ? ' target="_blank" rel="noopener"' : ' download="' . e('datasheet-' . $p['slug'] . '.pdf') . '"';
        return '<a class="' . e($class) . '" href="' . e($url) . '"' . $attr . ' aria-label="' . e('Download datasheet ' . $p['name'] . ' (PDF)') . '">'
            . icon('download', '', $size) . ($short ? ' Datasheet' : ' Download datasheet') . '</a>';
    }
    $wa = wa_link('Halo Elvara, saya ingin meminta datasheet produk: ' . $p['name'] . ' (' . abs_url('produk/' . $p['slug']) . ')');
    return '<a class="' . e($class) . '" href="' . e($wa !== '' ? $wa : url('hubungi-kami?produk=' . urlencode($p['slug']))) . '"' . ($wa !== '' ? ' target="_blank" rel="noopener"' : '') . '>'
        . icon('file-text', '', $size) . ' Minta datasheet</a>';
}

function render_product_card(array $p, array $o = []): void
{
    $brand = product_brand($p);
    $specs = array_slice(array_values(array_filter(parse_lines($p['specifications'] ?? '', 2), fn($s) => $s[0] !== 'Merek')), 0, 2);
    $wa = wa_number() !== '';
    ?>
<article class="pcard" data-cat="<?= e($p['category_slug'] ?? '') ?>">
  <a class="pcard__media" href="<?= e(url('produk/' . $p['slug'])) ?>" aria-label="<?= e($p['name']) ?>">
    <?= img_tag($p['image'], $p['name'], ['w' => 800, 'h' => 600]) ?>
  </a>
  <?= is_dummy_label($p) ?>
  <div class="pcard__body">
    <span class="pcard__cat"><?php if ($brand !== ''): ?><b><?= e($brand) ?></b><?php endif; ?><?= e($p['category_name'] ?? '') ?></span>
    <h3><a href="<?= e(url('produk/' . $p['slug'])) ?>"><?= e($p['name']) ?></a></h3>
    <?php if ($specs): ?>
      <ul class="pcard__specs"><?php foreach ($specs as $sp): ?><li><span><?= e($sp[0]) ?></span><b><?= e($sp[1]) ?></b></li><?php endforeach; ?></ul>
    <?php else: ?><p class="pcard__desc"><?= e($p['short_description']) ?></p><?php endif; ?>
    <div class="pcard__actions">
      <a class="btn btn--primary btn--sm" href="<?= e(product_inquiry_url($p)) ?>"<?= $wa ? ' target="_blank" rel="noopener"' : '' ?>><?= icon($wa ? 'whatsapp' : 'message', '', 17) ?> Tanya harga</a>
      <?= product_datasheet_link($p, 'btn btn--outline btn--sm', true, 16) ?>
    </div>
  </div>
</article>
    <?php
}

/** Alur pembelian, dipakai di beranda dan halaman kontak. */
function render_order_steps(): void
{
    $steps = [
        ['Pilih produk', 'Cari lewat kategori atau merek, lalu cek spesifikasi dan datasheet-nya.', 'search'],
        ['Kirim kebutuhan', 'Sebutkan tipe dan jumlahnya lewat WhatsApp atau formulir. Daftar material juga boleh.', 'clipboard'],
        ['Terima penawaran', 'Kami balas dengan harga dan ketersediaan barang.', 'file-text'],
        ['Pesan barang', 'Setelah cocok, kita sepakati pembayaran dan pengirimannya.', 'box'],
    ];
    ?>
<ol class="order" data-stagger>
  <?php foreach ($steps as $s): ?>
    <li><span class="ico"><?= icon($s[2], '', 24) ?></span><h3><?= e($s[0]) ?></h3><p><?= e($s[1]) ?></p></li>
  <?php endforeach; ?>
</ol>
    <?php
}

function render_portfolio_card(array $p): void
{
    ?>
<a class="pf" href="<?= e(url('portfolio/' . $p['slug'])) ?>" data-cat="<?= e($p['category_slug'] ?? '') ?>">
  <div class="pf__img"><?= img_tag($p['cover_image'], $p['title']) ?></div>
  <?= is_dummy_label($p) ?>
  <span class="pf__go"><?= icon('arrow-up-right', '', 22) ?></span>
  <div class="pf__body">
    <?php if (!empty($p['category_name'])): ?><span class="pf__cat"><?= e($p['category_name']) ?></span><?php endif; ?>
    <h3 class="pf__title"><?= e($p['title']) ?></h3>
    <ul class="pf__meta">
      <?php if ($p['location']): ?><li><?= icon('map-pin') ?> <?= e($p['location']) ?></li><?php endif; ?>
      <?php if ($p['capacity']): ?><li><?= icon('zap') ?> Kapasitas <?= e($p['capacity']) ?></li><?php endif; ?>
      <?php if ($p['year']): ?><li><?= icon('calendar') ?> <?= e($p['year']) ?></li><?php endif; ?>
    </ul>
  </div>
</a>
    <?php
}

function render_post_card(array $b, bool $feature = false): void
{
    ?>
<article class="post<?= $feature ? ' post--feature' : '' ?>">
  <a class="post__media" href="<?= e(url('blog/' . $b['slug'])) ?>" aria-label="<?= e($b['title']) ?>">
    <?= img_tag($b['thumbnail'], $b['title'], ['w' => 800, 'h' => 500]) ?>
  </a>
  <?php if (!empty($b['category_name'])): ?><span class="post__cat"><?= e($b['category_name']) ?></span><?php endif; ?>
  <?= is_dummy_label($b) ?>
  <div class="post__body">
    <div class="post__meta"><span><?= icon('calendar') ?> <?= e(format_date_id($b['published_at'])) ?></span></div>
    <h3 class="post__title"><a href="<?= e(url('blog/' . $b['slug'])) ?>"><?= e($b['title']) ?></a></h3>
    <p class="post__excerpt"><?= e($b['excerpt']) ?></p>
    <a class="link-arrow" href="<?= e(url('blog/' . $b['slug'])) ?>">Baca selengkapnya <?= icon('arrow-right', '', 18) ?></a>
  </div>
</article>
    <?php
}

/** Escapes a headline and renders its longest word as the serif "accent" word. */
function accent_headline(string $text): string
{
    $words = preg_split('/\s+/u', trim($text));
    if (count($words) < 3) {
        return e($text);
    }
    $idx = 0;
    $len = 0;
    foreach ($words as $i => $w) {
        if (mb_strlen($w) > $len) {
            $len = mb_strlen($w);
            $idx = $i;
        }
    }
    foreach ($words as $i => $w) {
        $words[$i] = $i === $idx ? '<em class="accent">' . e($w) . '</em>' : e($w);
    }
    return implode(' ', $words);
}

function render_why_section(array $why, bool $withImage = true): void
{
    $items = parse_lines($why['items'], 3);
    if (!$items) {
        return;
    }
    ?>
<section class="section section--white" aria-labelledby="why-title">
  <div class="container">
    <div class="why">
      <div class="why__side">
        <span class="eyebrow" data-reveal><?= e($why['subtitle'] ?: 'Keunggulan Kami') ?></span>
        <h2 id="why-title" class="h-1" data-split><?= e($why['title']) ?></h2>
        <p class="lead" style="margin-top:1.2rem" data-reveal><?= e($why['content']) ?></p>
        <?php if ($withImage): ?>
        <div class="why__figure img-reveal">
          <?= img_tag($why['image'], 'Rak gudang berisi komponen PLTS', ['w' => 900, 'h' => 720]) ?>
        </div>
        <?php endif; ?>
      </div>
      <ol class="why__list" data-stagger>
        <?php foreach ($items as $i => $w): ?>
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
    <?php
}

function render_cta(): void
{
    $wa = wa_link();
    ?>
<section class="cta" aria-labelledby="cta-title">
  <div class="cta__bg" data-parallax="0.1"><?= img_tag(setting('cta_image'), '', ['fallback' => 'assets/images/placeholders/warehouse-wide.svg']) ?></div>
  <div class="container">
    <div class="cta__inner">
      <div>
        <span class="eyebrow" data-reveal>Hubungi Elvara</span>
        <h2 id="cta-title" class="h-1" data-split><?= accent_headline(setting('cta_headline', 'Punya daftar material? Kirim ke kami.')) ?></h2>
      </div>
      <p class="lead" data-reveal><?= e(setting('cta_text')) ?></p>
      <div class="cta__actions" data-reveal>
        <a class="btn btn--primary" href="<?= e(url('hubungi-kami')) ?>">Minta penawaran <?= icon('arrow-right', '', 18) ?></a>
        <?php if ($wa): ?><a class="btn btn--ghost-light" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', '', 18) ?> Chat WhatsApp</a><?php endif; ?>
      </div>
    </div>
  </div>
</section>
    <?php
}

function render_pagination(array $pg): void
{
    if ($pg['pages'] <= 1) {
        return;
    }
    $p = $pg['page'];
    $from = max(1, $p - 2);
    $to = min($pg['pages'], $p + 2);
    ?>
<nav aria-label="Navigasi halaman"><ul class="pagination">
  <li><?= $p > 1 ? '<a href="' . e(page_url($p - 1)) . '" aria-label="Sebelumnya">' . icon('chevron-left', '', 18) . '</a>' : '<span class="is-disabled">' . icon('chevron-left', '', 18) . '</span>' ?></li>
  <?php if ($from > 1): ?><li><a href="<?= e(page_url(1)) ?>">1</a></li><?php if ($from > 2): ?><li><span>…</span></li><?php endif; endif; ?>
  <?php for ($i = $from; $i <= $to; $i++): ?>
    <li><?= $i === $p ? '<span class="is-current" aria-current="page">' . $i . '</span>' : '<a href="' . e(page_url($i)) . '">' . $i . '</a>' ?></li>
  <?php endfor; ?>
  <?php if ($to < $pg['pages']): ?><?php if ($to < $pg['pages'] - 1): ?><li><span>…</span></li><?php endif; ?><li><a href="<?= e(page_url($pg['pages'])) ?>"><?= $pg['pages'] ?></a></li><?php endif; ?>
  <li><?= $p < $pg['pages'] ? '<a href="' . e(page_url($p + 1)) . '" aria-label="Berikutnya">' . icon('chevron-right', '', 18) . '</a>' : '<span class="is-disabled">' . icon('chevron-right', '', 18) . '</span>' ?></li>
</ul></nav>
    <?php
}

/** Social links defined in settings -> [key => url] */
function social_links(): array
{
    $out = [];
    foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'twitter' => 'X (Twitter)', 'tiktok' => 'TikTok'] as $k => $label) {
        $u = trim(setting($k));
        if ($u !== '' && preg_match('#^https?://#i', $u)) {
            $out[$k] = ['url' => $u, 'label' => $label];
        }
    }
    return $out;
}

function render_socials(): void
{
    $s = social_links();
    if (!$s) {
        return;
    }
    echo '<ul class="socials">';
    foreach ($s as $k => $d) {
        echo '<li><a href="' . e($d['url']) . '" target="_blank" rel="noopener noreferrer" aria-label="' . e($d['label']) . '">' . icon($k, '', 20) . '</a></li>';
    }
    echo '</ul>';
}
