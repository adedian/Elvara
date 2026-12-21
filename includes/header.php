<?php
/** ELVARA — document head + navbar. Expects page_meta() to be populated by the page. */
$meta = page_meta();
$siteName = setting('site_name', 'Elvara');
$tagline = setting('tagline', 'Renewable Energy Solution');
$pageTitle = $meta['title'] ?? '';
$fullTitle = $pageTitle !== '' ? $pageTitle . ' — ' . $siteName : setting('default_meta_title', $siteName . ' — ' . $tagline);
$desc = $meta['description'] ?? setting('default_meta_description');
$canonical = $meta['canonical'] ?? (SITE_URL . current_path());
$ogImage = media_abs($meta['image'] ?? setting('og_image', 'assets/images/brand/og-default.jpg'));
if (str_ends_with(strtolower(parse_url($ogImage, PHP_URL_PATH) ?? ''), '.svg')) {
    $ogImage = media_abs('assets/images/brand/og-default.jpg');
}
$navKey = $meta['nav'] ?? '';
$solid = !empty($meta['nav_solid']);
$logoDark = setting('logo', 'assets/images/brand/elvara-logo.png');
$logoLight = setting('logo_light', 'assets/images/brand/elvara-logo-light.png');
$favicon = setting('favicon', 'assets/images/brand/favicon-256.png');
$css = ASSET_MIN && is_file(ELVARA_ROOT . '/assets/dist/style.min.css') ? 'assets/dist/style.min.css' : 'assets/css/style.css';
$navServices = get_services(8);
$navCats = get_product_categories();
$menu = [
    ['key' => 'about', 'label' => 'Tentang Kami', 'href' => 'tentang-kami'],
    ['key' => 'services', 'label' => 'Layanan', 'href' => 'layanan', 'dd' => 'services'],
    ['key' => 'products', 'label' => 'Produk', 'href' => 'produk', 'dd' => 'products'],
    ['key' => 'contact', 'label' => 'Hubungi Kami', 'href' => 'hubungi-kami'],
    ['key' => 'portfolio', 'label' => 'Portfolio', 'href' => 'portfolio'],
    ['key' => 'blog', 'label' => 'Blog', 'href' => 'blog'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (!empty($meta['noindex'])): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif; ?>
<meta name="theme-color" content="#123B5D">
<meta property="og:type" content="<?= e($meta['og_type'] ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="id_ID">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($fullTitle) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(media($favicon, 'assets/images/brand/favicon-32.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('assets/images/brand/apple-touch-icon.png')) ?>">
<link rel="preload" href="<?= e(url('assets/fonts/manrope-latin-wght.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset($css)) ?>">
<script>
(function(){var d=document.documentElement;d.classList.add('js');
try{if(sessionStorage.getItem('elvara_seen')){d.classList.add('no-loader')}}catch(e){d.classList.add('no-loader')}
if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('has-anim');
setTimeout(function(){if(!window.__elvara){d.classList.remove('has-anim');d.classList.add('no-loader')}},6000)}else{d.classList.add('no-loader')}})();
</script>
<?= json_ld(array_filter([
    '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $siteName, 'url' => abs_url(),
    'logo' => media_abs($logoDark), 'description' => setting('default_meta_description'),
    'email' => setting('email') ?: null, 'telephone' => setting('phone') ?: null,
    'address' => setting('address') ? ['@type' => 'PostalAddress', 'streetAddress' => setting('address')] : null,
    'sameAs' => array_values(array_map(fn($s) => $s['url'], social_links())) ?: null,
])) ?>
<?php foreach ($meta['schema'] ?? [] as $sc) { echo json_ld($sc); } ?>
</head>
<body class="<?= e($meta['body_class'] ?? '') ?>" data-base="<?= e(BASE_PATH) ?>">
<a class="skip-link" href="#main">Lewati ke konten utama</a>

<div class="loader" aria-hidden="true">
  <div class="loader__inner">
    <img class="loader__logo" src="<?= e(media($logoLight, 'assets/images/brand/elvara-logo-light.png')) ?>" alt="" width="280" height="86">
    <div class="loader__bar"><i></i></div>
  </div>
</div>
<div class="page-transition" aria-hidden="true"></div>

<header class="nav<?= $solid ? ' is-solid' : '' ?>" id="nav" data-solid="<?= $solid ? '1' : '0' ?>">
  <div class="container nav__inner">
    <a class="nav__logo" href="<?= e(url()) ?>" aria-label="<?= e($siteName) ?> — <?= e($tagline) ?>">
      <img class="logo-light" src="<?= e(media($logoLight, 'assets/images/brand/elvara-logo-light.png')) ?>" alt="<?= e($siteName) ?>" width="170" height="52">
      <img class="logo-dark" src="<?= e(media($logoDark, 'assets/images/brand/elvara-logo.png')) ?>" alt="" width="170" height="52">
    </a>
    <nav aria-label="Navigasi utama">
      <ul class="nav__menu">
        <?php foreach ($menu as $m): $active = $navKey === $m['key']; ?>
          <li class="nav__item<?= !empty($m['dd']) ? ' has-dropdown' : '' ?>">
            <a class="nav__link<?= $active ? ' is-active' : '' ?>" href="<?= e(url($m['href'])) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($m['label']) ?><?= !empty($m['dd']) ? icon('chevron-down') : '' ?></a>
            <?php if (($m['dd'] ?? '') === 'services' && $navServices): ?>
              <ul class="dropdown dropdown--wide">
                <?php foreach ($navServices as $s): ?><li><a href="<?= e(url('layanan/' . $s['slug'])) ?>"><span class="ico"><?= icon($s['icon'] ?: 'sun') ?></span><?= e($s['title']) ?></a></li><?php endforeach; ?>
              </ul>
            <?php elseif (($m['dd'] ?? '') === 'products' && $navCats): ?>
              <ul class="dropdown">
                <?php foreach ($navCats as $c): ?><li><a href="<?= e(url('produk?kategori=' . $c['slug'])) ?>"><span class="ico"><?= icon($c['icon'] ?: 'box') ?></span><?= e($c['name']) ?></a></li><?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="nav__actions">
      <a class="btn btn--primary btn--sm nav__cta" href="<?= e(url('hubungi-kami')) ?>">Konsultasi Sekarang <?= icon('arrow-right', '', 16) ?></a>
      <button class="burger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mnav"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<div class="mnav" id="mnav" aria-hidden="true">
  <a class="mnav__logo" href="<?= e(url()) ?>"><img src="<?= e(media($logoLight, 'assets/images/brand/elvara-logo-light.png')) ?>" alt="<?= e($siteName) ?>" width="150" height="46"></a>
  <ul class="mnav__list">
    <?php foreach ($menu as $i => $m): $active = $navKey === $m['key'];
        $subs = ($m['dd'] ?? '') === 'services' ? array_map(fn($s) => [$s['title'], 'layanan/' . $s['slug']], $navServices) : (($m['dd'] ?? '') === 'products' ? array_map(fn($c) => [$c['name'], 'produk?kategori=' . $c['slug']], $navCats) : []); ?>
      <li class="mnav__item">
        <div class="mnav__row">
          <a class="mnav__link<?= $active ? ' is-active' : '' ?>" style="--i:<?= $i ?>" href="<?= e(url($m['href'])) ?>"><?= e($m['label']) ?></a>
          <?php if ($subs): ?><button class="mnav__toggle" type="button" aria-label="Tampilkan submenu <?= e($m['label']) ?>" aria-expanded="false"><?= icon('chevron-down', '', 20) ?></button><?php endif; ?>
        </div>
        <?php if ($subs): ?><ul class="mnav__sub"><?php foreach ($subs as $sub): ?><li><a href="<?= e(url($sub[1])) ?>"><?= e($sub[0]) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="mnav__foot">
    <a class="btn btn--primary" href="<?= e(url('hubungi-kami')) ?>">Konsultasi Sekarang <?= icon('arrow-right', '', 18) ?></a>
    <?php render_socials(); ?>
  </div>
</div>

<main id="main">
