<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

if (admin_logged_in()) {
    redirect(url('admin/dashboard.php'));
}
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

$error = null;
$identifier = '';
if (is_post()) {
    $identifier = trim((string)($_POST['identifier'] ?? ''));
    if (!csrf_valid()) {
        $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } else {
        $res = admin_attempt_login($identifier, (string)($_POST['password'] ?? ''));
        if ($res['ok']) {
            $u = admin_user();
            redirect(url(!empty($u['must_change_password']) ? 'admin/account.php?force=1' : 'admin/dashboard.php'));
        }
        $error = $res['error'];
    }
}
$flashes = flash_pull();
$logo = media(setting('logo_light') ?: 'assets/images/brand/elvara-logo-light.png');
$favicon = media(setting('favicon') ?: 'assets/images/brand/favicon-256.png');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Masuk — Admin <?= e(setting('site_name', 'Elvara')) ?></title>
<link rel="icon" href="<?= e($favicon) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body>
<main class="login">
  <div class="login__card">
    <div class="login__logo"><img src="<?= e($logo) ?>" alt="<?= e(setting('site_name', 'Elvara')) ?>" width="190"></div>
    <h1>Masuk ke Admin Panel</h1>
    <p class="lead">Kelola konten website <?= e(setting('site_name', 'Elvara')) ?>.</p>
    <?php foreach ($flashes as $f): ?><div class="alert alert--<?= $f['type'] === 'success' ? 'success' : 'info' ?>"><span><?= e($f['message']) ?></span></div><?php endforeach; ?>
    <?php if ($error): ?><div class="alert alert--error" role="alert"><span><?= e($error) ?></span></div><?php endif; ?>
    <form method="post" action="<?= e(url('admin/login.php')) ?>" autocomplete="on">
      <?= csrf_field() ?>
      <div class="field"><label for="identifier">Username atau Email</label><input id="identifier" name="identifier" type="text" value="<?= e($identifier) ?>" required autofocus autocomplete="username"></div>
      <div class="field"><label for="password">Kata Sandi</label><div class="pw"><input id="password" name="password" type="password" required autocomplete="current-password"><button type="button">Tampilkan</button></div></div>
      <button class="btn btn--primary" type="submit">Masuk</button>
    </form>
    <p class="login__foot"><a href="<?= e(url()) ?>">&larr; Kembali ke website</a></p>
  </div>
</main>
<script src="<?= e(asset('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
