<?php
/** robots.txt — dynamic so the sitemap URL always matches the live domain */
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo 'Disallow: ' . BASE_PATH . "/admin/\n";
echo 'Disallow: ' . BASE_PATH . "/uploads/_private/\n\n";
echo 'Sitemap: ' . abs_url('sitemap.xml') . "\n";
