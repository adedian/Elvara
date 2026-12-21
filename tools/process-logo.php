<?php
// Generates cropped logo variants + favicons from the ORIGINAL Elvara logo (pixels only, nothing redrawn).
// light = original colours (for light backgrounds), dark = navy letters turned white (for dark backgrounds).
$base = __DIR__ . '/../assets/images/brand/';
$src = imagecreatefromwebp($base . 'elvara-logo-source.webp');
imagealphablending($src, false); imagesavealpha($src, true);
$w = imagesx($src); $h = imagesy($src);
$minx = $w; $miny = $h; $maxx = 0; $maxy = 0;
for ($y = 0; $y < $h; $y++) for ($x = 0; $x < $w; $x++) {
    $a = (imagecolorat($src, $x, $y) >> 24) & 127;
    if ($a < 100) { $minx = min($minx, $x); $maxx = max($maxx, $x); $miny = min($miny, $y); $maxy = max($maxy, $y); }
}
$pad = 14; $minx -= $pad; $miny -= $pad; $maxx += $pad; $maxy += $pad;
$cw = $maxx - $minx + 1; $ch = $maxy - $miny + 1;
echo "crop: $minx,$miny  {$cw}x{$ch}\n";
function blank($w, $h) { $im = imagecreatetruecolor($w, $h); imagealphablending($im, false); imagesavealpha($im, true); imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127)); return $im; }
$light = blank($cw, $ch); $dark = blank($cw, $ch);
for ($y = 0; $y < $ch; $y++) for ($x = 0; $x < $cw; $x++) {
    $sx = $minx + $x; $sy = $miny + $y; if ($sx < 0 || $sy < 0 || $sx >= $w || $sy >= $h) continue;
    $c = imagecolorat($src, $sx, $sy); $a = ($c >> 24) & 127; if ($a >= 126) continue;
    $r = ($c >> 16) & 255; $g = ($c >> 8) & 255; $b = $c & 255;
    imagesetpixel($light, $x, $y, $c);
    $isNavy = ($b > $r + 25);
    imagesetpixel($dark, $x, $y, $isNavy ? (($a << 24) | 0xFFFFFF) : $c);
}
function save_scaled($im, $path, $tw) {
    $w = imagesx($im); $h = imagesy($im); $th = (int)round($h * $tw / $w);
    $o = blank($tw, $th); imagecopyresampled($o, $im, 0, 0, 0, 0, $tw, $th, $w, $h);
    imagepng($o, $path, 9); echo basename($path) . " {$tw}x{$th} " . filesize($path) . "B\n";
}
save_scaled($light, $base . 'elvara-logo.png', 760);
save_scaled($dark,  $base . 'elvara-logo-light.png', 760);

// favicon: the "E" glyph (first ~17.5% of the wordmark width, top ~70% of height) on a navy rounded square
$ex0 = $pad; $ew = (int)round(($cw - 2 * $pad) * 0.168); $ey0 = $pad; $eh = (int)round(($ch - 2 * $pad) * 0.70);
function rounded_square($size, $r, $rgb) {
    $im = blank($size, $size); $col = imagecolorallocate($im, $rgb[0], $rgb[1], $rgb[2]);
    imagefilledrectangle($im, $r, 0, $size - $r - 1, $size - 1, $col); imagefilledrectangle($im, 0, $r, $size - 1, $size - $r - 1, $col);
    foreach ([[$r, $r], [$size - $r - 1, $r], [$r, $size - $r - 1], [$size - $r - 1, $size - $r - 1]] as $p) imagefilledellipse($im, $p[0], $p[1], $r * 2, $r * 2, $col);
    return $im;
}
foreach ([256 => 'favicon-256.png', 180 => 'apple-touch-icon.png', 48 => 'favicon-48.png', 32 => 'favicon-32.png'] as $size => $name) {
    $ic = rounded_square($size, (int)round($size * 0.22), [18, 59, 93]);
    $th = (int)round($size * 0.56); $tw = (int)round($th * $ew / $eh);
    imagealphablending($ic, true);
    imagecopyresampled($ic, $dark, (int)(($size - $tw) / 2), (int)(($size - $th) / 2), $ex0, $ey0, $tw, $th, $ew, $eh);
    imagealphablending($ic, false); imagesavealpha($ic, true);
    imagepng($ic, $base . $name, 9); echo "$name\n";
}
