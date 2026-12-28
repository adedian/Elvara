<?php
/**
 * ELVARA — front controller. Apache rewrites clean URLs to index.php?route=...
 */
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/repository.php';
require __DIR__ . '/includes/components.php';
require __DIR__ . '/includes/tracking.php';

function render_page(string $page, array $vars = []): never
{
    extract($vars, EXTR_SKIP);
    require ELVARA_ROOT . '/pages/' . $page . '.php';
    exit;
}

function not_found(): never
{
    http_response_code(404);
    render_page('404');
}

$route = trim(preg_replace('#/+#', '/', (string)($_GET['route'] ?? '')), '/');
$seg = $route === '' ? [] : explode('/', $route);
$first = $seg[0] ?? '';
$slug = $seg[1] ?? null;
if ($slug !== null && !preg_match('/^[a-z0-9][a-z0-9-]*$/', $slug)) {
    not_found();
}
if (count($seg) > 2) {
    not_found();
}

switch ($first) {
    case '':
        render_page('home');
    case 'tentang-kami':
        render_page('about');
    case 'layanan':
        redirect('produk'); // Elvara menjual komponen, bukan jasa pemasangan; halaman layanan lama dialihkan ke katalog
    case 'produk':
        $slug === null ? render_page('products') : render_page('product-detail', ['slug' => $slug]);
    case 'portfolio':
        $slug === null ? render_page('portfolio') : render_page('portfolio-detail', ['slug' => $slug]);
    case 'blog':
        $slug === null ? render_page('blog') : render_page('blog-detail', ['slug' => $slug]);
    case 'hubungi-kami':
        render_page('contact');
    case 'privacy-policy':
        render_page('legal', ['key' => 'privacy_policy', 'title' => 'Kebijakan Privasi']);
    case 'terms-conditions':
        render_page('legal', ['key' => 'terms_conditions', 'title' => 'Syarat & Ketentuan']);
    case 'sitemap.xml':
        render_page('sitemap');
    case 'robots.txt':
        render_page('robots');
    default:
        not_found();
}
