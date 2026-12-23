<?php
/**
 * ELVARA — application configuration.
 * Values come from the .env file (never committed). Safe defaults suit a local XAMPP install.
 */
declare(strict_types=1);

if (!defined('ELVARA_ROOT')) {
    define('ELVARA_ROOT', dirname(__DIR__));
}

/** Minimal .env loader (KEY=VALUE, # comments, optional quotes). */
function env_load(string $file): array
{
    $vars = [];
    if (!is_readable($file)) {
        return $vars;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val);
        if ($val !== '' && ($val[0] === '"' || $val[0] === "'")) {
            $q = $val[0];
            $end = strpos($val, $q, 1);
            $val = $end === false ? substr($val, 1) : substr($val, 1, $end - 1);
        } else {
            $val = trim(preg_replace('/(^|\s)#.*$/', '', $val));
        }
        $vars[$key] = $val;
    }
    return $vars;
}

$GLOBALS['ELVARA_ENV'] = env_load(ELVARA_ROOT . '/.env');

function env(string $key, $default = null)
{
    $v = $GLOBALS['ELVARA_ENV'][$key] ?? getenv($key);
    return ($v === false || $v === null || $v === '') ? $default : $v;
}

define('APP_ENV', (string)env('APP_ENV', 'production'));
define('APP_DEBUG', (bool)(int)env('APP_DEBUG', 0));
define('APP_TIMEZONE', (string)env('APP_TIMEZONE', 'Asia/Jakarta'));
define('SESSION_NAME', (string)env('SESSION_NAME', 'elvara_session'));
define('ADMIN_SESSION_TIMEOUT', max(5, (int)env('ADMIN_SESSION_TIMEOUT', 45)) * 60);
define('UPLOAD_MAX_BYTES', max(1, (int)env('UPLOAD_MAX_MB', 5)) * 1024 * 1024);
define('ASSET_MIN', (bool)(int)env('ASSET_MIN', 0));

/** Sub-folder the app lives in ('' when served from the web root, '/Elvara' on XAMPP). */
function detect_base_path(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    $dir = preg_replace('#/admin(/.*)?$#', '', $dir);
    return $dir === '.' ? '' : $dir;
}

define('BASE_PATH', detect_base_path());

function detect_origin(): string
{
    $fixed = (string)env('APP_URL', '');
    if ($fixed !== '') {
        $p = parse_url($fixed);
        if (!empty($p['scheme']) && !empty($p['host'])) {
            return $p['scheme'] . '://' . $p['host'] . (!empty($p['port']) ? ':' . $p['port'] : '');
        }
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^a-z0-9.\-:\[\]]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host;
}

define('SITE_ORIGIN', detect_origin());
define('SITE_URL', rtrim(SITE_ORIGIN . ((string)env('APP_URL', '') !== '' ? rtrim((string)(parse_url((string)env('APP_URL'), PHP_URL_PATH) ?? ''), '/') : BASE_PATH), '/'));
define('IS_HTTPS', strpos(SITE_ORIGIN, 'https://') === 0);

/** Size limit for product datasheets (PDF). */
const DOCUMENT_MAX_BYTES = 20 * 1024 * 1024;

/** Allowed upload types (images only). SVG is deliberately NOT accepted for uploads (XSS risk). */
const UPLOAD_ALLOWED_MIME = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
];
