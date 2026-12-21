<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/admin_ui.php';
$admin = require_admin(true);
$forced = !empty($admin['must_change_password']);
$errors = [];

$user = db_one('SELECT * FROM users WHERE id = ?', [$admin['id']]);
if (!$user) {
    admin_logout(true);
    redirect(url('admin/login.php'));
}

if (is_post()) {
    $op = (string)($_POST['_op'] ?? 'password');
    if ($op === 'profile' && !$forced) {
        $name = trim((string)($_POST['name'] ?? ''));
        $username = strtolower(trim((string)($_POST['username'] ?? '')));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Nama wajib diisi (2–120 karakter).';
        if (!preg_match('/^[a-z0-9._-]{3,60}$/', $username)) $errors[] = 'Username 3–60 karakter: huruf kecil, angka, titik, minus, underscore.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'Email tidak valid.';
        if (!$errors && (int)db_val('SELECT COUNT(*) FROM users WHERE (username = ? OR email = ?) AND id <> ?', [$username, $email, $user['id']]) > 0) {
            $errors[] = 'Username atau email sudah digunakan akun lain.';
        }
        if (!$errors) {
            db_exec('UPDATE users SET name = ?, username = ?, email = ? WHERE id = ?', [$name, $username, $email, $user['id']]);
            session_boot();
            $_SESSION['admin'] = ['name' => $name, 'username' => $username, 'email' => $email] + $_SESSION['admin'];
            flash('success', 'Profil berhasil diperbarui.');
            redirect(url('admin/account.php'));
        }
        $user = ['name' => $name, 'username' => $username, 'email' => $email] + $user;
    } else {
        $cur = (string)($_POST['current_password'] ?? '');
        $new = (string)($_POST['new_password'] ?? '');
        $conf = (string)($_POST['confirm_password'] ?? '');
        if (!password_verify($cur, $user['password_hash'])) {
            $errors[] = 'Kata sandi saat ini salah.';
        }
        if ($e = password_policy_error($new)) {
            $errors[] = $e;
        }
        if ($new !== $conf) {
            $errors[] = 'Konfirmasi kata sandi tidak cocok.';
        }
        if (!$errors && hash_equals($cur, $new)) {
            $errors[] = 'Kata sandi baru harus berbeda dari yang lama.';
        }
        if (!$errors) {
            db_exec('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            session_boot();
            session_regenerate_id(true);
            $_SESSION['admin']['must_change_password'] = 0;
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
            flash('success', 'Kata sandi berhasil diubah.');
            redirect(url('admin/dashboard.php'));
        }
    }
}

admin_header($forced ? 'Ganti Kata Sandi' : 'Pengaturan Akun', 'account', ['minimal' => $forced]);
if ($forced): ?>
  <div class="alert alert--warn"><span><strong>Demi keamanan, ganti kata sandi awal Anda</strong> sebelum menggunakan admin panel.</span></div>
<?php endif;
admin_errors_summary($errors);
?>
<div style="display:grid;gap:1.2rem;max-width:760px">
  <?php if (!$forced): ?>
  <form class="card" method="post" action="<?= e(url('admin/account.php')) ?>" novalidate>
    <?= csrf_field() ?><input type="hidden" name="_op" value="profile">
    <h2 class="card__title">Profil</h2>
    <div class="field"><label for="name">Nama</label><input type="text" id="name" name="name" value="<?= e($user['name']) ?>" maxlength="120" required></div>
    <div class="two">
      <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="<?= e($user['username']) ?>" maxlength="60" required autocomplete="username"></div>
      <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($user['email']) ?>" maxlength="190" required autocomplete="email"></div>
    </div>
    <div class="form-actions"><button class="btn btn--primary" type="submit">Simpan Profil</button></div>
  </form>
  <?php endif; ?>
  <form class="card" method="post" action="<?= e(url('admin/account.php' . ($forced ? '?force=1' : ''))) ?>" novalidate autocomplete="off">
    <?= csrf_field() ?><input type="hidden" name="_op" value="password">
    <h2 class="card__title">Ubah Kata Sandi</h2>
    <div class="field"><label for="current_password">Kata sandi saat ini</label><div class="pw"><input type="password" id="current_password" name="current_password" required autocomplete="current-password"><button type="button">Tampilkan</button></div></div>
    <div class="field"><label for="new_password">Kata sandi baru</label><div class="pw"><input type="password" id="new_password" name="new_password" required autocomplete="new-password"><button type="button">Tampilkan</button></div><div class="hint">Minimal 10 karakter, kombinasi huruf besar, huruf kecil, dan angka.</div></div>
    <div class="field"><label for="confirm_password">Ulangi kata sandi baru</label><div class="pw"><input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password"><button type="button">Tampilkan</button></div></div>
    <div class="form-actions"><button class="btn btn--primary" type="submit">Ubah Kata Sandi</button></div>
  </form>
</div>
<?php admin_footer();
