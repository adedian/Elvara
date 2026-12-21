<?php
/** sitemap.xml — dynamic */
header('Content-Type: application/xml; charset=utf-8');
$urls = [['', 1.0, null]];
foreach (['tentang-kami' => .8, 'layanan' => .9, 'produk' => .9, 'portfolio' => .8, 'blog' => .8, 'hubungi-kami' => .7, 'privacy-policy' => .2, 'terms-conditions' => .2] as $p => $prio) {
    $urls[] = [$p, $prio, null];
}
foreach (db_all('SELECT slug, updated_at FROM services WHERE is_active = 1') as $r) $urls[] = ['layanan/' . $r['slug'], .8, $r['updated_at']];
foreach (db_all('SELECT slug, updated_at FROM products WHERE is_active = 1') as $r) $urls[] = ['produk/' . $r['slug'], .7, $r['updated_at']];
foreach (db_all('SELECT slug, updated_at FROM portfolios WHERE is_published = 1') as $r) $urls[] = ['portfolio/' . $r['slug'], .7, $r['updated_at']];
foreach (db_all("SELECT slug, updated_at FROM blog_posts WHERE status = 'published' AND published_at <= NOW()") as $r) $urls[] = ['blog/' . $r['slug'], .6, $r['updated_at']];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$path, $prio, $mod]) {
    echo '  <url><loc>' . e(abs_url($path)) . '</loc>' . ($mod ? '<lastmod>' . date('c', strtotime($mod)) . '</lastmod>' : '') . '<priority>' . number_format($prio, 1) . '</priority></url>' . "\n";
}
echo '</urlset>';
