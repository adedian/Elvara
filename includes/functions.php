<?php
/**
 * ELVARA — shared helpers: escaping, URLs, assets, sessions, CSRF, flash, settings, media, text utilities.
 */
declare(strict_types=1);

/* ---------------------------------------------------------------- output & URLs */

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site-relative URL: url('produk') -> /Elvara/produk */
function url(string $path = ''): string
{
    return BASE_PATH . '/' . ltrim($path, '/');
}

function abs_url(string $path = ''): string
{
    return SITE_URL . '/' . ltrim($path, '/');
}

/** Versioned static asset URL (cache busting by file mtime). */
function asset(string $path): string
{
    $file = ELVARA_ROOT . '/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return url($path) . $v;
}

/** URL of a stored media path (either bundled placeholder or upload). Falls back to a neutral placeholder. */
function media(?string $path, string $fallback = 'assets/images/placeholders/banner-farm-day.svg'): string
{
    $path = trim((string)$path);
    if ($path === '' || str_contains($path, '..')) {
        $path = $fallback;
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $file = ELVARA_ROOT . '/' . ltrim($path, '/');
    if (!is_file($file)) {
        $path = $fallback;
        $file = ELVARA_ROOT . '/' . ltrim($path, '/');
    }
    return url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function media_abs(?string $path, string $fallback = 'assets/images/brand/og-default.jpg'): string
{
    $m = media($path, $fallback);
    return preg_match('#^https?://#i', $m) ? $m : SITE_ORIGIN . $m;
}

/** Request path relative to the app root, always starting with "/" (e.g. "/layanan/solar-pv"). */
function current_path(): string
{
    $p = (string)strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    if (BASE_PATH !== '' && str_starts_with($p, BASE_PATH)) {
        $p = substr($p, strlen(BASE_PATH));
    }
    return '/' . trim($p, '/');
}

function redirect(string $to, int $code = 302): never
{
    if (!preg_match('#^https?://#i', $to)) {
        $to = (str_starts_with($to, '/') ? $to : url($to));
    }
    header('Location: ' . $to, true, $code);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/* ---------------------------------------------------------------- session / flash / CSRF */

function session_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_PATH === '' ? '/' : BASE_PATH . '/',
        'secure' => IS_HTTPS,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

function flash(string $type, string $message): void
{
    session_boot();
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flash_pull(): array
{
    // Only resume a session that already exists; never create one just to read flashes.
    if (session_status() !== PHP_SESSION_ACTIVE && !isset($_COOKIE[SESSION_NAME])) {
        return [];
    }
    session_boot();
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

function csrf_token(): string
{
    session_boot();
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(?string $token = null): bool
{
    session_boot();
    $token ??= $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return !empty($_SESSION['_csrf']) && is_string($token) && hash_equals($_SESSION['_csrf'], $token);
}

function old(string $key, $default = '')
{
    return $_SESSION['_old'][$key] ?? $default;
}

function old_store(array $data): void
{
    session_boot();
    $_SESSION['_old'] = $data;
}

function old_clear(): void
{
    unset($_SESSION['_old']);
}

/* ---------------------------------------------------------------- settings & company profile */

function settings_all(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db_all('SELECT setting_key, setting_value FROM website_settings') as $r) {
                $cache[$r['setting_key']] = (string)$r['setting_value'];
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = settings_all();
    $v = $all[$key] ?? '';
    return $v !== '' ? $v : $default;
}

function setting_flush(): void
{
    // settings_all() keeps a static cache; admin pages redirect after saving so no flush is needed.
}

function company(string $key): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db_all('SELECT * FROM company_profile') as $r) {
                $cache[$r['section_key']] = $r;
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return $cache[$key] ?? ['title' => '', 'subtitle' => '', 'content' => '', 'image' => '', 'image_secondary' => '', 'items' => ''];
}

/** Parse "A | B | C" lines into arrays. */
function parse_lines(?string $text, int $cols = 2): array
{
    $out = [];
    foreach (preg_split('/\R/u', trim((string)$text)) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = array_map('trim', explode('|', $line, $cols));
        $out[] = array_pad($parts, $cols, '');
    }
    return $out;
}

function parse_list(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/u', trim((string)$text))), fn($l) => $l !== ''));
}

function wa_number(): string
{
    return preg_replace('/\D+/', '', setting('whatsapp'));
}

function wa_link(string $message = ''): string
{
    $n = wa_number();
    if ($n === '') {
        return '';
    }
    $msg = $message !== '' ? $message : setting('whatsapp_message', 'Halo Elvara, saya ingin berkonsultasi.');
    return 'https://wa.me/' . $n . '?text=' . rawurlencode($msg);
}

/* ---------------------------------------------------------------- text utilities */

function slugify(string $text): string
{
    $text = trim($text);
    if (function_exists('transliterator_transliterate')) {
        $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text) ?: $text;
    } elseif (function_exists('iconv')) {
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $text = $t !== false ? $t : $text;
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? substr($text, 0, 120) : 'item-' . substr(bin2hex(random_bytes(3)), 0, 6);
}

function unique_slug(string $table, string $base, ?int $ignoreId = null, string $column = 'slug'): string
{
    $slug = slugify($base);
    $try = $slug;
    $i = 2;
    while (true) {
        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?" . ($ignoreId ? ' AND id <> ?' : '');
        $params = $ignoreId ? [$try, $ignoreId] : [$try];
        if ((int)db_val($sql, $params) === 0) {
            return $try;
        }
        $try = $slug . '-' . $i++;
    }
}

function excerpt(?string $html, int $len = 160): string
{
    $t = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$html)));
    return mb_strlen($t) > $len ? rtrim(mb_substr($t, 0, $len - 1)) . '…' : $t;
}

function format_date_id($date, bool $short = false): string
{
    if (!$date) {
        return '';
    }
    $ts = is_numeric($date) ? (int)$date : strtotime((string)$date);
    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $mon = $months[(int)date('n', $ts)];
    return date('j', $ts) . ' ' . ($short ? mb_substr($mon, 0, 3) : $mon) . ' ' . date('Y', $ts);
}

function reading_time(?string $html): int
{
    return max(1, (int)ceil(str_word_count(strip_tags((string)$html)) / 200));
}

/** Whitelist-based HTML sanitiser for rich text coming from the admin editor. */
function sanitize_html(?string $html): string
{
    $html = trim((string)$html);
    if ($html === '') {
        return '';
    }
    $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote', 'a', 'img', 'hr', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'span', 'code', 'pre'];
    $attrs = ['a' => ['href', 'title', 'target', 'rel'], 'img' => ['src', 'alt', 'width', 'height', 'loading'], 'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan']];
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $dom->getElementById('__root');
    if (!$root) {
        return e(strip_tags($html));
    }
    $walk = function (DOMNode $node) use (&$walk, $allowed, $attrs, $dom) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_ELEMENT_NODE) {
                $tag = strtolower($child->nodeName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'math', 'link', 'meta'], true)) {
                    $node->removeChild($child);
                    continue;
                }
                if (!in_array($tag, $allowed, true)) {
                    // unwrap unknown tags but keep their text/children
                    $walk($child);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }
                foreach (iterator_to_array($child->attributes) as $a) {
                    $name = strtolower($a->nodeName);
                    $ok = in_array($name, $attrs[$tag] ?? [], true);
                    if ($ok && in_array($name, ['href', 'src'], true)) {
                        $val = trim(preg_replace('/[\x00-\x20]+/', '', $a->nodeValue));
                        if (preg_match('/^(javascript|data|vbscript):/i', $val)) {
                            $ok = false;
                        }
                    }
                    if (!$ok) {
                        $child->removeAttribute($a->nodeName);
                    }
                }
                if ($tag === 'a') {
                    $href = (string)$child->getAttribute('href');
                    if (preg_match('#^https?://#i', $href)) {
                        $child->setAttribute('rel', 'noopener noreferrer');
                        $child->setAttribute('target', '_blank');
                    }
                }
                if ($tag === 'img') {
                    $child->setAttribute('loading', 'lazy');
                }
                $walk($child);
            } elseif ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
            }
        }
    };
    $walk($root);
    $out = '';
    foreach ($root->childNodes as $c) {
        $out .= $dom->saveHTML($c);
    }
    return trim($out);
}

/* ---------------------------------------------------------------- pagination */

function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    return ['total' => $total, 'per_page' => $perPage, 'pages' => $pages, 'page' => $page, 'offset' => ($page - 1) * $perPage];
}

function page_url(int $page, ?array $extra = null): string
{
    $q = $_GET;
    unset($q['route']);
    if ($extra) {
        $q = array_merge($q, $extra);
    }
    $q['page'] = $page;
    if ($page <= 1) {
        unset($q['page']);
    }
    $path = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
    return $path . ($q ? '?' . http_build_query($q) : '');
}

/* ---------------------------------------------------------------- media upload */

/**
 * Validates and stores an uploaded image (re-encoded as WebP, resized). Returns relative path ("uploads/...") or null.
 * $opts: max_w, quality, keep_format (store png/webp as-is for logos), allow_ico
 */
function save_upload(array $file, string $folder, array $opts = []): ?string
{
    $opts += ['max_w' => 1920, 'quality' => 82, 'keep_alpha' => false];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal (kode ' . (int)$file['error'] . '). Periksa ukuran file.');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Berkas upload tidak valid.');
    }
    if ($file['size'] > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('Ukuran file melebihi batas ' . round(UPLOAD_MAX_BYTES / 1048576) . ' MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset(UPLOAD_ALLOWED_MIME[$mime])) {
        throw new RuntimeException('Format tidak didukung. Gunakan JPG, PNG, WebP, atau GIF.');
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || $info[0] < 16 || $info[1] < 16 || $info[0] * $info[1] > 60000000) {
        throw new RuntimeException('Berkas bukan gambar yang valid.');
    }
    $folder = preg_replace('/[^a-z0-9_\-\/]/i', '', $folder);
    $dir = ELVARA_ROOT . '/uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Folder upload tidak dapat dibuat.');
    }
    $src = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
        'image/png' => @imagecreatefrompng($file['tmp_name']),
        'image/webp' => @imagecreatefromwebp($file['tmp_name']),
        'image/gif' => @imagecreatefromgif($file['tmp_name']),
        default => false,
    };
    if (!$src) {
        throw new RuntimeException('Gambar tidak dapat diproses.');
    }
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($file['tmp_name']);
        $o = $exif['Orientation'] ?? 1;
        $src = match ($o) { 3 => imagerotate($src, 180, 0), 6 => imagerotate($src, -90, 0), 8 => imagerotate($src, 90, 0), default => $src };
    }
    $w = imagesx($src);
    $h = imagesy($src);
    $tw = min($w, (int)$opts['max_w']);
    $th = (int)round($h * $tw / $w);
    $dst = imagecreatetruecolor($tw, $th);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 255, 255, 255, 127));
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
    $name = bin2hex(random_bytes(8)) . '.webp';
    if (!imagewebp($dst, $dir . '/' . $name, (int)$opts['quality'])) {
        throw new RuntimeException('Gambar tidak dapat disimpan.');
    }
    imagedestroy($src);
    imagedestroy($dst);
    @chmod($dir . '/' . $name, 0644);
    return 'uploads/' . $folder . '/' . $name;
}

/** Validates and stores an uploaded PDF. Returns relative path ("uploads/...") or null. */
function save_document(array $file, string $folder): ?string
{
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('Ukuran file melebihi batas server (' . ini_get('upload_max_filesize') . ').');
    }
    if ($err !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal (kode ' . (int)$err . ').');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Berkas upload tidak valid.');
    }
    if ($file['size'] > DOCUMENT_MAX_BYTES) {
        throw new RuntimeException('Ukuran file melebihi batas ' . round(DOCUMENT_MAX_BYTES / 1048576) . ' MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($mime !== 'application/pdf' || file_get_contents($file['tmp_name'], false, null, 0, 5) !== '%PDF-') {
        throw new RuntimeException('Format tidak didukung. Gunakan file PDF.');
    }
    $folder = preg_replace('/[^a-z0-9_\-\/]/i', '', $folder);
    $dir = ELVARA_ROOT . '/uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Folder upload tidak dapat dibuat.');
    }
    $base = substr(slugify(pathinfo((string)$file['name'], PATHINFO_FILENAME)), 0, 80) ?: 'datasheet';
    $name = $base . '-' . bin2hex(random_bytes(4)) . '.pdf';
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('File tidak dapat disimpan.');
    }
    @chmod($dir . '/' . $name, 0644);
    return 'uploads/' . $folder . '/' . $name;
}

/** Normalises $_FILES['x'] (single or multiple) into a flat list of file arrays. */
function files_list(string $key): array
{
    if (empty($_FILES[$key])) {
        return [];
    }
    $f = $_FILES[$key];
    if (!is_array($f['name'])) {
        return [$f];
    }
    $out = [];
    foreach ($f['name'] as $i => $n) {
        $out[] = ['name' => $n, 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $out;
}

/** Deletes a stored upload (never touches bundled assets/). */
function delete_media(?string $path): void
{
    $path = (string)$path;
    if ($path === '' || !str_starts_with($path, 'uploads/') || str_contains($path, '..')) {
        return;
    }
    $file = ELVARA_ROOT . '/' . $path;
    if (is_file($file)) {
        @unlink($file);
    }
}

/* ---------------------------------------------------------------- SEO / page meta */

/** Page meta registry used by includes/header.php */
function page_meta(?array $set = null): array
{
    static $meta = [];
    if ($set !== null) {
        $meta = array_merge($meta, $set);
    }
    return $meta;
}

function json_ld(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}

function is_dummy_label(array $row): string
{
    if (!empty($row['is_dummy']) && setting('show_dummy_labels', '1') === '1') {
        return '<span class="dummy-tag" title="Konten contoh — dapat diganti melalui admin">Contoh</span>';
    }
    return '';
}
