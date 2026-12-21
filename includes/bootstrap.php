<?php
/**
 * ELVARA — bootstrap. Loaded by every entry point (front controller + admin pages).
 */
declare(strict_types=1);

define('ELVARA_ROOT', dirname(__DIR__));
require ELVARA_ROOT . '/config/config.php';

date_default_timezone_set(APP_TIMEZONE);
mb_internal_encoding('UTF-8');

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

require ELVARA_ROOT . '/config/database.php';
require ELVARA_ROOT . '/includes/functions.php';
require ELVARA_ROOT . '/includes/icons.php';
require ELVARA_ROOT . '/includes/auth.php';

// Buffer output so sessions/cookies/redirects can still be sent late in the render cycle.
// (php.ini often sets output_buffering=4096, which flushes early, so always add an unlimited buffer.)
ob_start();

if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
