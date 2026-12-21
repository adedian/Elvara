<?php
/**
 * ELVARA — admin authentication: login throttling, session hardening, timeout, CSRF-protected POSTs.
 */
declare(strict_types=1);

const LOGIN_MAX_ATTEMPTS = 6;      // per window
const LOGIN_WINDOW_MIN = 15;

function admin_user(): ?array
{
    session_boot();
    return $_SESSION['admin'] ?? null;
}

function admin_logged_in(): bool
{
    session_boot();
    if (empty($_SESSION['admin'])) {
        return false;
    }
    $last = (int)($_SESSION['admin_last'] ?? 0);
    if ($last > 0 && (time() - $last) > ADMIN_SESSION_TIMEOUT) {
        admin_logout(false);
        return false;
    }
    // bind session to a coarse client fingerprint to make hijacking harder
    $fp = hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|elvara');
    if (!hash_equals($_SESSION['admin_fp'] ?? '', $fp)) {
        admin_logout(false);
        return false;
    }
    $_SESSION['admin_last'] = time();
    return true;
}

/** Call at the top of every admin page. Redirects to login when needed and validates CSRF on POST. */
function require_admin(bool $allowPasswordChangeOnly = false): array
{
    if (!admin_logged_in()) {
        flash('info', 'Silakan masuk untuk melanjutkan.');
        redirect(url('admin/login.php'));
    }
    $u = admin_user();
    if (!empty($u['must_change_password']) && !$allowPasswordChangeOnly) {
        redirect(url('admin/account.php?force=1'));
    }
    if (is_post() && !csrf_valid()) {
        http_response_code(403);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('X-Robots-Tag: noindex, nofollow');
    return $u;
}

function login_blocked(string $ip, string $identifier): bool
{
    $since = date('Y-m-d H:i:s', time() - LOGIN_WINDOW_MIN * 60);
    $byIp = (int)db_val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at >= ?', [$ip, $since]);
    $byId = $identifier !== '' ? (int)db_val('SELECT COUNT(*) FROM login_attempts WHERE identifier = ? AND created_at >= ?', [$identifier, $since]) : 0;
    return $byIp >= LOGIN_MAX_ATTEMPTS || $byId >= LOGIN_MAX_ATTEMPTS;
}

/** @return array{ok:bool,error:?string} */
function admin_attempt_login(string $identifier, string $password): array
{
    $identifier = mb_strtolower(trim($identifier));
    $ip = client_ip();
    if (login_blocked($ip, $identifier)) {
        return ['ok' => false, 'error' => 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . LOGIN_WINDOW_MIN . ' menit.'];
    }
    $user = db_one('SELECT * FROM users WHERE (LOWER(email) = ? OR LOWER(username) = ?) AND is_active = 1 LIMIT 1', [$identifier, $identifier]);
    // constant-ish time: always run a hash verification
    $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
    $valid = password_verify($password, $hash) && $user;
    if (!$valid) {
        db_insert('login_attempts', ['ip' => $ip, 'identifier' => mb_substr($identifier, 0, 190)]);
        return ['ok' => false, 'error' => 'Email/username atau kata sandi salah.'];
    }
    db_exec('DELETE FROM login_attempts WHERE ip = ? OR identifier = ?', [$ip, $identifier]);
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        db_exec('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }
    db_exec('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);
    session_boot();
    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id' => (int)$user['id'], 'name' => $user['name'], 'username' => $user['username'], 'email' => $user['email'],
        'role' => $user['role'], 'must_change_password' => (int)$user['must_change_password'],
    ];
    $_SESSION['admin_last'] = time();
    $_SESSION['admin_fp'] = hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|elvara');
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return ['ok' => true, 'error' => null];
}

function admin_logout(bool $destroy = true): void
{
    session_boot();
    unset($_SESSION['admin'], $_SESSION['admin_last'], $_SESSION['admin_fp']);
    if ($destroy) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}

function password_policy_error(string $pw): ?string
{
    if (mb_strlen($pw) < 10) {
        return 'Kata sandi minimal 10 karakter.';
    }
    if (!preg_match('/[a-z]/', $pw) || !preg_match('/[A-Z]/', $pw) || !preg_match('/\d/', $pw)) {
        return 'Kata sandi harus mengandung huruf besar, huruf kecil, dan angka.';
    }
    return null;
}
