<?php
/**
 * ELVARA — admin layout (sidebar, topbar, flash alerts) and small UI helpers.
 */
declare(strict_types=1);

function admin_nav_items(): array
{
    return [
        ['dashboard', 'Dashboard', 'admin/dashboard.php', 'activity', []],
        ['about', 'Tentang Kami', 'admin/about.php', 'building', []],
        ['services', 'Layanan', 'admin/services/index.php', 'sun', [['services-cat', 'Kategori Layanan', 'admin/services/categories.php']]],
        ['products', 'Produk', 'admin/products/index.php', 'box', [['products-cat', 'Kategori Produk', 'admin/products/categories.php']]],
        ['portfolio', 'Portfolio', 'admin/portfolio/index.php', 'layers', [['portfolio-cat', 'Kategori Portfolio', 'admin/portfolio/categories.php']]],
        ['blog', 'Blog', 'admin/blog/index.php', 'clipboard', [['blog-cat', 'Kategori Blog', 'admin/blog/categories.php']]],
        ['messages', 'Pesan Masuk', 'admin/messages.php', 'mail', []],
        ['settings', 'Pengaturan Website', 'admin/settings.php', 'sliders', []],
        ['account', 'Pengaturan Akun', 'admin/account.php', 'users', []],
    ];
}

function admin_header(string $title, string $active = '', array $opts = []): void
{
    $user = admin_user() ?? ['name' => 'Admin', 'email' => ''];
    $unread = 0;
    try {
        $unread = (int)db_val('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
    } catch (Throwable $e) {
        $unread = 0;
    }
    $site = setting('site_name', 'Elvara');
    $logo = media(setting('logo_light') ?: 'assets/images/brand/elvara-logo-light.png');
    $favicon = media(setting('favicon') ?: 'assets/images/brand/favicon-256.png');
    $minimal = !empty($opts['minimal']); // forced password change screen
    ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> — Admin <?= e($site) ?></title>
<link rel="icon" href="<?= e($favicon) ?>">
<link rel="preload" href="<?= e(url('assets/fonts/manrope-latin-wght.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body>
<div class="adm">
  <aside class="side" aria-label="Menu admin">
    <div class="side__brand">
      <a href="<?= e(url('admin/dashboard.php')) ?>"><img src="<?= e($logo) ?>" alt="<?= e($site) ?>" width="150"></a>
      <small>Admin Panel</small>
    </div>
    <nav>
      <?php if (!$minimal): foreach (admin_nav_items() as [$key, $label, $href, $ico, $subs]): ?>
        <a href="<?= e(url($href)) ?>" class="<?= $active === $key ? 'is-active' : '' ?>"><?= icon($ico) ?> <?= e($label) ?>
          <?php if ($key === 'messages' && $unread > 0): ?><span class="badge badge--new"><?= $unread ?></span><?php endif; ?></a>
        <?php if ($subs && (str_starts_with($active, $key))): ?>
          <div class="sub"><?php foreach ($subs as [$sk, $sl, $sh]): ?><a href="<?= e(url($sh)) ?>" class="<?= $active === $sk ? 'is-active' : '' ?>"><?= e($sl) ?></a><?php endforeach; ?></div>
        <?php endif; ?>
      <?php endforeach; ?>
        <div class="sep"></div>
        <a href="<?= e(url()) ?>" target="_blank" rel="noopener"><?= icon('globe') ?> Lihat Website</a>
      <?php endif; ?>
      <form method="post" action="<?= e(url('admin/logout.php')) ?>"><?= csrf_field() ?><button class="navlink" type="submit"><?= icon('plug') ?> Logout</button></form>
    </nav>
    <div class="side__foot"><strong><?= e($user['name']) ?></strong><?= e($user['email']) ?></div>
  </aside>
  <div class="main">
    <header class="top">
      <button class="burger" type="button" aria-label="Buka menu"><?= icon('sliders') ?></button>
      <div><h1><?= e($title) ?></h1><?php if (!empty($opts['crumb'])): ?><div class="top__crumbs"><?= e($opts['crumb']) ?></div><?php endif; ?></div>
      <div class="top__actions"><?= $opts['actions'] ?? '' ?></div>
    </header>
    <main class="content">
<?php
    foreach (flash_pull() as $f) {
        $t = in_array($f['type'], ['success', 'error', 'info', 'warn'], true) ? $f['type'] : 'info';
        echo '<div class="alert alert--' . $t . '" role="' . ($t === 'error' ? 'alert' : 'status') . '"><span>' . e($f['message']) . '</span></div>';
    }
}

function admin_footer(): void
{
    ?>
    </main>
    <footer class="foot">&copy; <?= date('Y') ?> <?= e(setting('site_name', 'Elvara')) ?> · Admin Panel</footer>
  </div>
</div>
<script src="<?= e(asset('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
<?php
}

/** Pagination links for admin tables. */
function admin_pager(array $pg): string
{
    if ($pg['pages'] <= 1) {
        return '';
    }
    $out = '<nav class="pager" aria-label="Halaman">';
    $window = [];
    for ($i = 1; $i <= $pg['pages']; $i++) {
        if ($i === 1 || $i === $pg['pages'] || abs($i - $pg['page']) <= 2) {
            $window[] = $i;
        }
    }
    $prev = 0;
    foreach ($window as $i) {
        if ($prev && $i - $prev > 1) {
            $out .= '<span class="gap">…</span>';
        }
        $out .= $i === $pg['page'] ? '<span class="cur">' . $i . '</span>' : '<a href="' . e(page_url($i)) . '">' . $i . '</a>';
        $prev = $i;
    }
    return $out . '</nav>';
}

function admin_errors_summary(array $errors): void
{
    $errors = array_filter($errors, 'is_string');
    if (!$errors) {
        return;
    }
    echo '<div class="alert alert--error" role="alert"><div><strong>Periksa kembali isian Anda:</strong><ul>';
    foreach ($errors as $m) {
        echo '<li>' . e($m) . '</li>';
    }
    echo '</ul></div></div>';
}

function admin_img_preview(?string $path, string $alt = ''): string
{
    return '<img class="thumb" src="' . e(media($path)) . '" alt="' . e($alt) . '" loading="lazy" width="64" height="46">';
}

/** Insert or update a website setting. */
function setting_set(string $key, ?string $value, string $group = 'general'): void
{
    db_exec(
        'INSERT INTO website_settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
        [$key, $value, $group]
    );
}

/** Reusable image upload field markup (used by about + settings pages). */
function admin_image_input(string $name, string $label, ?string $current, string $hint = '', string $variant = ''): void
{
    $cls = 'imgf' . ($variant === 'logo' ? ' imgf--logo' : '') . ($variant === 'logo-dark' ? ' imgf--logo imgf--logo-dark' : '');
    echo '<div class="field"><span class="lbl">' . e($label) . '</span><div class="' . $cls . '"><div class="imgf__preview">'
        . ($current ? '<img src="' . e(media($current)) . '" alt="">' : 'Belum ada gambar') . '</div>'
        . '<input type="file" name="f_' . e($name) . '" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="' . e($label) . '">'
        . ($current && str_starts_with($current, 'uploads/') ? '<label class="chk"><input type="checkbox" name="rm_' . e($name) . '" value="1"> Hapus gambar (kembali ke bawaan)</label>' : '')
        . '</div>' . ($hint ? '<div class="hint">' . e($hint) . '</div>' : '') . '</div>';
}

/**
 * Handles a file input created by admin_image_input(). Returns the new stored value (or the unchanged current one).
 * Throws RuntimeException on invalid upload. Pushes replaced upload paths into $obsolete and new ones into $uploaded.
 */
function admin_image_value(string $name, ?string $current, string $folder, array &$uploaded, array &$obsolete, array $opts = []): ?string
{
    $value = $current !== '' ? $current : null;
    if (!empty($_POST['rm_' . $name]) && $current) {
        $obsolete[] = $current;
        $value = null;
    }
    if (!empty($_FILES['f_' . $name]) && ($_FILES['f_' . $name]['error'] ?? 4) !== UPLOAD_ERR_NO_FILE) {
        $p = save_upload($_FILES['f_' . $name], $folder, $opts);
        if ($p) {
            $uploaded[] = $p;
            if ($current) {
                $obsolete[] = $current;
            }
            $value = $p;
        }
    }
    return $value;
}
