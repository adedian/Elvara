<?php
/**
 * Production asset build (no Node required).
 *   php tools/build.php
 * Writes assets/dist/style.min.css and assets/dist/app.min.js. Enable them with ASSET_MIN=1 in .env.
 * The minifiers are intentionally conservative (whitespace/comment stripping only).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__);
@mkdir($root . '/assets/dist', 0755, true);

function min_css(string $css): string
{
    $css = preg_replace('#/\*.*?\*/#s', '', $css);
    $css = preg_replace('/\s+/', ' ', $css);
    $css = preg_replace('/\s*([{};,>])\s*/', '$1', $css);
    $css = preg_replace('/;}/', '}', $css);
    $css = preg_replace('/([a-z-]):\s+/i', '$1:', $css);
    return trim($css);
}

function min_js(string $js): string
{
    $js = preg_replace('#^\s*/\*.*?\*/\s*#s', '', $js);          // leading banner comment
    $lines = [];
    foreach (preg_split('/\R/', $js) as $line) {
        $t = trim($line);
        if ($t === '' || str_starts_with($t, '//')) {
            continue;                                              // blank / comment-only lines
        }
        $lines[] = $t;
    }
    return implode("\n", $lines);
}

$jobs = [
    ['assets/css/style.css', 'assets/dist/style.min.css', 'min_css'],
    ['assets/js/app.js', 'assets/dist/app.min.js', 'min_js'],
];
foreach ($jobs as [$in, $out, $fn]) {
    $src = file_get_contents("$root/$in");
    $min = $fn($src);
    file_put_contents("$root/$out", $min);
    printf("%-26s %7.1f KB -> %-28s %7.1f KB (%d%%)\n", $in, strlen($src) / 1024, $out, strlen($min) / 1024, round(100 * strlen($min) / max(1, strlen($src))));
}
echo "Done. Set ASSET_MIN=1 in .env to serve the minified files.\n";
