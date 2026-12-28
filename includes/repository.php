<?php
/**
 * ELVARA — data access for the public site. Everything uses prepared statements.
 */
declare(strict_types=1);

/* ---------------------------------------------------------------- services */

function get_service_categories(): array
{
    return db_all('SELECT c.*, (SELECT COUNT(*) FROM services s WHERE s.category_id = c.id AND s.is_active = 1) AS total FROM service_categories c ORDER BY c.sort_order, c.name');
}

function get_services(?int $limit = null, ?string $categorySlug = null, ?int $excludeId = null): array
{
    $sql = 'SELECT s.*, c.name AS category_name, c.slug AS category_slug FROM services s LEFT JOIN service_categories c ON c.id = s.category_id WHERE s.is_active = 1';
    $p = [];
    if ($categorySlug) {
        $sql .= ' AND c.slug = ?';
        $p[] = $categorySlug;
    }
    if ($excludeId) {
        $sql .= ' AND s.id <> ?';
        $p[] = $excludeId;
    }
    $sql .= ' ORDER BY s.sort_order, s.id';
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit;
    }
    return db_all($sql, $p);
}

function get_service(string $slug): ?array
{
    return db_one('SELECT s.*, c.name AS category_name, c.slug AS category_slug FROM services s LEFT JOIN service_categories c ON c.id = s.category_id WHERE s.slug = ? AND s.is_active = 1', [$slug]);
}

/* ---------------------------------------------------------------- products */

function get_product_categories(): array
{
    return db_all('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS total FROM product_categories c ORDER BY c.sort_order, c.name');
}

function product_filter_sql(array $f, array &$params): string
{
    $w = ' WHERE p.is_active = 1';
    if (!empty($f['category'])) {
        $w .= ' AND c.slug = ?';
        $params[] = $f['category'];
    }
    if (!empty($f['q'])) {
        $w .= ' AND (p.name LIKE ? OR p.short_description LIKE ? OR c.name LIKE ?)';
        $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $f['q']) . '%';
        array_push($params, $like, $like, $like);
    }
    if (!empty($f['brand'])) {
        $w .= ' AND p.specifications LIKE ?';
        $params[] = 'Merek | ' . str_replace(['%', '_'], ['\%', '\_'], $f['brand']) . '%';
    }
    if (!empty($f['featured'])) {
        $w .= ' AND p.is_featured = 1';
    }
    if (!empty($f['exclude'])) {
        $w .= ' AND p.id <> ?';
        $params[] = (int)$f['exclude'];
    }
    return $w;
}

/** Urutan katalog: kunci dari ?urut= => [label, ORDER BY]. */
const PRODUCT_SORTS = [
    'rekomendasi' => ['Rekomendasi', 'p.sort_order, p.id DESC'],
    'nama' => ['Nama A–Z', 'p.name'],
    'terbaru' => ['Terbaru', 'p.id DESC'],
];

function get_products(array $f = [], ?int $limit = null, int $offset = 0): array
{
    $params = [];
    $order = (PRODUCT_SORTS[$f['sort'] ?? ''] ?? PRODUCT_SORTS['rekomendasi'])[1];
    $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN product_categories c ON c.id = p.category_id' . product_filter_sql($f, $params) . ' ORDER BY ' . $order;
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;
    }
    return db_all($sql, $params);
}

function count_products(array $f = []): int
{
    $params = [];
    return (int)db_val('SELECT COUNT(*) FROM products p LEFT JOIN product_categories c ON c.id = p.category_id' . product_filter_sql($f, $params), $params);
}

function get_product(string $slug): ?array
{
    return db_one('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.is_active = 1', [$slug]);
}

/** Merek produk, dibaca dari baris pertama spesifikasi ("Merek | SolaX Power"). '' bila tidak ada. */
function product_brand(array $p): string
{
    return preg_match('/^Merek \| ([^\r\n]+)/', (string)($p['specifications'] ?? ''), $m) ? trim($m[1]) : '';
}

/** Merek yang punya produk aktif: slug => [name, total, categories, image], terbanyak lebih dulu. */
function get_brands(): array
{
    $out = [];
    foreach (get_products() as $p) {
        $name = product_brand($p);
        if ($name === '') {
            continue;
        }
        $key = trim(strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $name)), '-');
        $out[$key] ??= ['name' => $name, 'total' => 0, 'categories' => [], 'image' => null];
        $out[$key]['total']++;
        $out[$key]['categories'][$p['category_slug']] = $p['category_name'];
        if ($p['is_featured'] || !$out[$key]['image']) {
            $out[$key]['image'] = $p['image'];
        }
    }
    uasort($out, fn($a, $b) => $b['total'] <=> $a['total']);
    return $out;
}

function get_product_images(int $productId): array
{
    return db_all('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$productId]);
}

/* ---------------------------------------------------------------- portfolio */

function get_portfolio_categories(): array
{
    return db_all('SELECT c.*, (SELECT COUNT(*) FROM portfolios p WHERE p.category_id = c.id AND p.is_published = 1) AS total FROM portfolio_categories c ORDER BY c.sort_order, c.name');
}

function get_portfolios(?int $limit = null, ?string $categorySlug = null, bool $featuredFirst = false, ?int $excludeId = null): array
{
    $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM portfolios p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.is_published = 1';
    $params = [];
    if ($categorySlug) {
        $sql .= ' AND c.slug = ?';
        $params[] = $categorySlug;
    }
    if ($excludeId) {
        $sql .= ' AND p.id <> ?';
        $params[] = $excludeId;
    }
    $sql .= $featuredFirst ? ' ORDER BY p.is_featured DESC, p.sort_order, p.id DESC' : ' ORDER BY p.sort_order, p.id DESC';
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit;
    }
    return db_all($sql, $params);
}

function get_portfolio(string $slug): ?array
{
    return db_one('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM portfolios p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.is_published = 1', [$slug]);
}

function get_portfolio_images(int $id): array
{
    return db_all('SELECT * FROM portfolio_images WHERE portfolio_id = ? ORDER BY sort_order, id', [$id]);
}

/** previous / next project relative to the sort order */
function get_portfolio_neighbors(array $p): array
{
    $all = db_all('SELECT id, slug, title FROM portfolios WHERE is_published = 1 ORDER BY sort_order, id DESC');
    $prev = $next = null;
    foreach ($all as $i => $row) {
        if ((int)$row['id'] === (int)$p['id']) {
            $prev = $all[$i - 1] ?? $all[count($all) - 1];
            $next = $all[$i + 1] ?? $all[0];
            break;
        }
    }
    if ($prev && (int)$prev['id'] === (int)$p['id']) {
        $prev = $next = null;
    }
    return [$prev, $next];
}

/* ---------------------------------------------------------------- blog */

function get_blog_categories(): array
{
    return db_all("SELECT c.*, (SELECT COUNT(*) FROM blog_posts b WHERE b.category_id = c.id AND b.status = 'published' AND b.published_at <= NOW()) AS total FROM blog_categories c ORDER BY c.name");
}

function post_filter_sql(array $f, array &$params): string
{
    $w = " WHERE b.status = 'published' AND b.published_at <= NOW()";
    if (!empty($f['category'])) {
        $w .= ' AND c.slug = ?';
        $params[] = $f['category'];
    }
    if (!empty($f['q'])) {
        $w .= ' AND (b.title LIKE ? OR b.excerpt LIKE ? OR b.content LIKE ?)';
        $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $f['q']) . '%';
        array_push($params, $like, $like, $like);
    }
    if (!empty($f['exclude'])) {
        $w .= ' AND b.id <> ?';
        $params[] = (int)$f['exclude'];
    }
    return $w;
}

function get_posts(array $f = [], ?int $limit = null, int $offset = 0): array
{
    $params = [];
    $sql = 'SELECT b.id, b.title, b.slug, b.excerpt, b.thumbnail, b.author, b.published_at, b.is_dummy, b.category_id, c.name AS category_name, c.slug AS category_slug FROM blog_posts b LEFT JOIN blog_categories c ON c.id = b.category_id' . post_filter_sql($f, $params) . ' ORDER BY b.published_at DESC, b.id DESC';
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;
    }
    return db_all($sql, $params);
}

function count_posts(array $f = []): int
{
    $params = [];
    return (int)db_val('SELECT COUNT(*) FROM blog_posts b LEFT JOIN blog_categories c ON c.id = b.category_id' . post_filter_sql($f, $params), $params);
}

function get_post(string $slug): ?array
{
    return db_one("SELECT b.*, c.name AS category_name, c.slug AS category_slug FROM blog_posts b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.slug = ? AND b.status = 'published' AND b.published_at <= NOW()", [$slug]);
}

function get_related_posts(array $post, int $limit = 3): array
{
    $rel = [];
    if (!empty($post['category_id'])) {
        $rel = db_all("SELECT b.id, b.title, b.slug, b.excerpt, b.thumbnail, b.published_at, b.is_dummy, c.name AS category_name, c.slug AS category_slug FROM blog_posts b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.status = 'published' AND b.published_at <= NOW() AND b.category_id = ? AND b.id <> ? ORDER BY b.published_at DESC LIMIT " . (int)$limit, [$post['category_id'], $post['id']]);
    }
    if (count($rel) < $limit) {
        $ids = array_merge([(int)$post['id']], array_map(fn($r) => (int)$r['id'], $rel));
        $in = implode(',', array_fill(0, count($ids), '?'));
        $more = db_all("SELECT b.id, b.title, b.slug, b.excerpt, b.thumbnail, b.published_at, b.is_dummy, c.name AS category_name, c.slug AS category_slug FROM blog_posts b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.status = 'published' AND b.published_at <= NOW() AND b.id NOT IN ($in) ORDER BY b.published_at DESC LIMIT " . (int)($limit - count($rel)), $ids);
        $rel = array_merge($rel, $more);
    }
    return $rel;
}
