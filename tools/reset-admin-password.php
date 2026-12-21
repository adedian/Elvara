<?php
/**
 * Reset (or create) an admin account password from the command line.
 *   php tools/reset-admin-password.php <username> [new-password]
 * With no password a strong random one is generated and printed once.
 * The account is flagged to change its password at next login.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/includes/bootstrap.php';

$username = strtolower(trim($argv[1] ?? 'admin'));
$password = $argv[2] ?? null;
if ($password === null) {
    $alphabet = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $password = '';
    for ($i = 0; $i < 14; $i++) {
        $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    $password .= 'a1A';
}
if ($err = password_policy_error($password)) {
    fwrite(STDERR, $err . "\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$user = db_one('SELECT id FROM users WHERE username = ?', [$username]);
if ($user) {
    db_exec('UPDATE users SET password_hash = ?, must_change_password = 1, is_active = 1 WHERE id = ?', [$hash, $user['id']]);
    echo "Password for '$username' has been reset.\n";
} else {
    db_insert('users', ['name' => ucfirst($username), 'username' => $username, 'email' => $username . '@elvara.local', 'password_hash' => $hash, 'role' => 'admin', 'must_change_password' => 1]);
    echo "Admin '$username' created.\n";
}
db_exec('DELETE FROM login_attempts');
echo "New password: $password\n(You will be asked to change it after logging in.)\n";
