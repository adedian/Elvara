<?php
// Builds the default Open Graph image (1200x630) from the Elvara logo.
$W = 1200; $H = 630; $im = imagecreatetruecolor($W, $H);
for ($y = 0; $y < $H; $y++) { $t = $y / $H; $c = imagecolorallocate($im, (int)(18 + (29 - 18) * $t * .6), (int)(59 + (92 - 59) * $t * .6), (int)(93 + (135 - 93) * $t * .6)); imageline($im, 0, $y, $W, $y, $c); }
$o = imagecolorallocatealpha($im, 235, 166, 75, 100);
imagefilledellipse($im, 1020, 90, 520, 520, $o);
imagefilledellipse($im, 1020, 90, 300, 300, imagecolorallocatealpha($im, 243, 188, 112, 90));
$logo = imagecreatefrompng(__DIR__ . '/../assets/images/brand/elvara-logo-light.png');
$lw = 760; $lh = (int)round(imagesy($logo) * $lw / imagesx($logo));
imagealphablending($im, true);
imagecopyresampled($im, $logo, (int)(($W - $lw) / 2), (int)(($H - $lh) / 2), 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
imagejpeg($im, __DIR__ . '/../assets/images/brand/og-default.jpg', 88);
echo "og-default.jpg\n";
