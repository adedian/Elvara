<?php
/**
 * Generates the branded placeholder illustrations used until real photos are uploaded
 * through the admin panel. Output: assets/images/placeholders/*.svg
 * Usage: php tools/generate-placeholders.php
 */
$OUT = __DIR__ . '/../assets/images/placeholders/';
if (!is_dir($OUT)) mkdir($OUT, 0777, true);

const NAVY = '#123B5D'; const BLUE = '#1D5C87'; const SOFT = '#EAF3F8'; const LIGHT = '#D5E7F1';
const ORANGE = '#EBA64B'; const WARM = '#F3BC70';

function fmt($n) { $s = sprintf('%.1f', $n); return rtrim(rtrim($s, '0'), '.') ?: '0'; }
function rf() { return mt_rand() / mt_getrandmax(); }
function mix($a, $b, $t) {
    $a = ltrim($a, '#'); $b = ltrim($b, '#'); $r = '';
    for ($i = 0; $i < 3; $i++) { $x = hexdec(substr($a, $i * 2, 2)); $y = hexdec(substr($b, $i * 2, 2)); $r .= str_pad(dechex((int)round($x + ($y - $x) * $t)), 2, '0', STR_PAD_LEFT); }
    return '#' . $r;
}
function stops($arr) { $s = ''; foreach ($arr as $st) $s .= '<stop offset="' . $st[0] . '" stop-color="' . $st[1] . '"' . (isset($st[2]) ? ' stop-opacity="' . $st[2] . '"' : '') . '/>'; return $s; }
function lg($id, $x1, $y1, $x2, $y2, $arr, $user = false) { return '<linearGradient id="' . $id . '" x1="' . fmt($x1) . '" y1="' . fmt($y1) . '" x2="' . fmt($x2) . '" y2="' . fmt($y2) . '"' . ($user ? ' gradientUnits="userSpaceOnUse"' : '') . '>' . stops($arr) . '</linearGradient>'; }
function rg($id, $cx, $cy, $r, $arr) { return '<radialGradient id="' . $id . '" cx="' . fmt($cx) . '" cy="' . fmt($cy) . '" r="' . fmt($r) . '" gradientUnits="userSpaceOnUse">' . stops($arr) . '</radialGradient>'; }
function svg($W, $H, $defs, $body) { return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $W . ' ' . $H . '" width="' . $W . '" height="' . $H . '" preserveAspectRatio="xMidYMid slice">' . '<defs>' . $defs . '</defs>' . $body . '</svg>'; }
function save($name, $content) { global $OUT; file_put_contents($OUT . $name . '.svg', $content); echo str_pad($name, 28) . round(strlen($content) / 1024, 1) . " KB\n"; }
function poly($pts, $attr) { $p = []; foreach ($pts as $q) $p[] = fmt($q[0]) . ',' . fmt($q[1]); return '<polygon points="' . implode(' ', $p) . '" ' . $attr . '/>'; }
function bil($c, $u, $v) { // bilinear point in quad [TL,TR,BR,BL]
    return [(1 - $u) * (1 - $v) * $c[0][0] + $u * (1 - $v) * $c[1][0] + $u * $v * $c[2][0] + (1 - $u) * $v * $c[3][0],
            (1 - $u) * (1 - $v) * $c[0][1] + $u * (1 - $v) * $c[1][1] + $u * $v * $c[2][1] + (1 - $u) * $v * $c[3][1]];
}
function ridge($W, $base, $amp, $seed, $col, $op = 1, $bottom = null) {
    mt_srand($seed); $p1 = rf() * 6.28; $p2 = rf() * 6.28; $p3 = rf() * 6.28; $pts = [];
    for ($x = 0; $x <= $W; $x += 16) { $t = $x / $W; $y = $base - $amp * (0.5 * sin($t * 3.1 + $p1) + 0.3 * sin($t * 7.3 + $p2) + 0.2 * sin($t * 15.7 + $p3) + 0.6); $pts[] = fmt($x) . ',' . fmt($y); }
    $bottom = $bottom ?? $base + 300;
    return '<polygon points="' . implode(' ', $pts) . ' ' . $W . ',' . fmt($bottom) . ' 0,' . fmt($bottom) . '" fill="' . $col . '" opacity="' . $op . '"/>';
}
function tower($x, $base, $h, $col) {
    $w = $h * 0.24; $d = ''; $sw = max(1.2, $h * 0.012);
    $d .= 'M' . fmt($x - $w) . ' ' . fmt($base) . 'L' . fmt($x - $w * 0.1) . ' ' . fmt($base - $h) . 'M' . fmt($x + $w) . ' ' . fmt($base) . 'L' . fmt($x + $w * 0.1) . ' ' . fmt($base - $h);
    $levels = [0, 0.18, 0.36, 0.54, 0.72, 0.9];
    for ($i = 0; $i < count($levels) - 1; $i++) {
        $t1 = $levels[$i]; $t2 = $levels[$i + 1];
        $w1 = $w * (1 - $t1 * 0.9); $w2 = $w * (1 - $t2 * 0.9);
        $d .= 'M' . fmt($x - $w1) . ' ' . fmt($base - $h * $t1) . 'L' . fmt($x + $w2) . ' ' . fmt($base - $h * $t2) . 'M' . fmt($x + $w1) . ' ' . fmt($base - $h * $t1) . 'L' . fmt($x - $w2) . ' ' . fmt($base - $h * $t2);
        $d .= 'M' . fmt($x - $w2) . ' ' . fmt($base - $h * $t2) . 'L' . fmt($x + $w2) . ' ' . fmt($base - $h * $t2);
    }
    foreach ([[0.80, 0.95], [0.64, 0.75]] as $a) { $yy = $base - $h * $a[0]; $d .= 'M' . fmt($x - $h * 0.2 * $a[1]) . ' ' . fmt($yy) . 'L' . fmt($x + $h * 0.2 * $a[1]) . ' ' . fmt($yy); }
    return '<path d="' . $d . '" fill="none" stroke="' . $col . '" stroke-width="' . fmt($sw) . '" stroke-linecap="round"/>';
}
function wires($x, $base, $h, $W, $col) {
    $out = '';
    foreach ([0.80, 0.64] as $i => $t) {
        $yy = $base - $h * $t; $half = $h * 0.19;
        foreach ([-1, 1] as $sd) {
            $x0 = $x + $sd * $half; $edge = $sd > 0 ? $W + 20 : -20;
            $out .= '<path d="M' . fmt($x0) . ' ' . fmt($yy) . ' Q' . fmt(($x0 + $edge) / 2) . ' ' . fmt($yy + 60) . ' ' . fmt($edge) . ' ' . fmt($yy - 18) . '" fill="none" stroke="' . $col . '" stroke-width="1.2" opacity=".7"/>';
        }
    }
    return $out;
}
function worker($x, $y, $s, $col, $accent = ORANGE, $tool = false) { // silhouette standing at (x,y)=feet
    $b = '<g transform="translate(' . fmt($x) . ' ' . fmt($y) . ') scale(' . fmt($s) . ')" fill="' . $col . '">';
    $b .= '<rect x="-9" y="-44" width="7.5" height="44" rx="3"/><rect x="1.5" y="-44" width="7.5" height="44" rx="3"/>';
    $b .= '<rect x="-12" y="-86" width="24" height="46" rx="8"/>';
    $b .= '<rect x="-19" y="-84" width="8" height="34" rx="4" transform="rotate(8 -15 -84)"/><rect x="11" y="-84" width="8" height="34" rx="4" transform="rotate(-8 15 -84)"/>';
    $b .= '<circle cx="0" cy="-96" r="8.5"/>';
    $b .= '<path d="M-10.5 -98 A10.5 10 0 0 1 10.5 -98 L13 -98 L13 -95.5 L-13 -95.5 L-13 -98 Z" fill="' . $accent . '"/>';
    if ($tool) $b .= '<rect x="14" y="-70" width="16" height="11" rx="2" fill="' . $accent . '" transform="rotate(-12 14 -70)"/>';
    return $b . '</g>';
}
function cloudset($W, $hy, $H, $col, $n, $seed, $op = 0.5) {
    mt_srand($seed); $out = '';
    for ($i = 0; $i < $n; $i++) {
        $cx = rf() * $W; $cy = $hy - $H * (0.06 + rf() * 0.3); $rx = 150 + rf() * 330; $ry = 10 + rf() * 28;
        $out .= '<ellipse cx="' . fmt($cx) . '" cy="' . fmt($cy) . '" rx="' . fmt($rx) . '" ry="' . fmt($ry) . '" fill="url(#cloud)" opacity="' . fmt($op * (0.5 + rf() * 0.6)) . '"/>';
        $out .= '<ellipse cx="' . fmt($cx + $rx * 0.2) . '" cy="' . fmt($cy - $ry * 0.8) . '" rx="' . fmt($rx * 0.55) . '" ry="' . fmt($ry * 0.7) . '" fill="url(#cloud)" opacity="' . fmt($op * 0.6) . '"/>';
    }
    return $out;
}

/* ============================================================ SOLAR FARM */
function scene_farm($W, $H, $o) {
    $o += ['hy' => 0.46, 'cx' => 0.5, 'sunx' => 0.7, 'sunh' => 0.1, 'sunr' => 0.05, 'sun' => WARM, 'rows' => 14, 'pow' => 2.1, 'tile' => 120, 'pitch' => 340, 'rw' => 215, 'mod' => 0.32, 'seed' => 1,
           'ground' => '#0d2c47', 'hillc' => '#25618f', 'pt' => '#2f78ab', 'pm' => '#17517f', 'pb' => '#0c2f4f', 'grid' => '#bcd9ee', 'cloud' => '#ffffff', 'cloudop' => 0.45,
           'tower' => null, 'workers' => 0, 'vig' => 0.42, 'hills' => true, 'sky' => [[0, '#0a2540'], [0.5, '#2d6a96'], [0.85, '#f1c58b'], [1, '#f6d6a6']]];
    mt_srand($o['seed']);
    $hy = $H * $o['hy']; $cx = $W * $o['cx']; $Hh = $H - $hy;
    $haze = $o['sky'][count($o['sky']) - 1][1];
    $defs = lg('sky', 0, 0, 0, 1, $o['sky']);
    $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#sky)"/>';
    $sx = $W * $o['sunx']; $sy = $hy - $H * $o['sunh']; $sr = $H * $o['sunr'];
    $defs .= rg('glow', $sx, $sy, $H * 0.8, [[0, $o['sun'], 0.9], [0.22, $o['sun'], 0.38], [1, $o['sun'], 0]]);
    $defs .= rg('disc', $sx, $sy, $sr, [[0, '#fffaf0'], [0.78, $o['sun']], [1, $o['sun'], 0]]);
    $defs .= '<radialGradient id="cloud"><stop offset="0" stop-color="' . $o['cloud'] . '" stop-opacity=".7"/><stop offset="1" stop-color="' . $o['cloud'] . '" stop-opacity="0"/></radialGradient>';
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#glow)"/>' . cloudset($W, $hy, $H, $o['cloud'], 6, $o['seed'] + 3, $o['cloudop']);
    $b .= '<circle cx="' . fmt($sx) . '" cy="' . fmt($sy) . '" r="' . fmt($sr * 1.9) . '" fill="url(#disc)"/>';
    if ($o['hills']) {
        $b .= ridge($W, $hy - 4, $H * 0.11, $o['seed'] + 11, mix($haze, $o['hillc'], 0.55), 0.92, $hy + 4);
        $b .= ridge($W, $hy + 2, $H * 0.07, $o['seed'] + 12, mix($haze, $o['hillc'], 0.82), 0.97, $hy + 4);
    }
    if ($o['tower']) {
        [$tx, $th] = $o['tower'];
        $col = mix($haze, $o['ground'], 0.55);
        $b .= wires($W * $tx, $hy + 10, $H * $th, $W, $col) . tower($W * $tx, $hy + 10, $H * $th, $col);
    }
    $defs .= lg('gnd', 0, 0, 0, 1, [[0, mix($haze, $o['ground'], 0.72)], [0.35, $o['ground']], [1, mix($o['ground'], '#000000', 0.35)]]);
    $b .= '<rect y="' . fmt($hy) . '" width="' . $W . '" height="' . fmt($Hh + 2) . '" fill="url(#gnd)"/>';
    $defs .= lg('hg', 0, 0, 0, 1, [[0, $o['sun'], 0], [0.5, $o['sun'], 0.5], [1, $o['sun'], 0]]);
    $b .= '<rect y="' . fmt($hy - 40) . '" width="' . $W . '" height="80" fill="url(#hg)"/>';
    // sun reflection on ground
    $defs .= rg('gref', $sx, $hy + $Hh * 0.2, $W * 0.4, [[0, $o['sun'], 0.4], [1, $o['sun'], 0]]);
    $b .= '<rect y="' . fmt($hy) . '" width="' . $W . '" height="' . fmt($Hh) . '" fill="url(#gref)"/>';
    // panel rows: one-point perspective, rows converge to the horizon
    $pitch = $o["pitch"]; $rw = $o["rw"]; $mod = $o["mod"]; $zfar = 70;
    $defs .= lg("pgrad", 0, $hy, 0, $H, [[0, mix($haze, "#1d5c87", 0.42)], [0.1, "#2467a0"], [0.45, "#10446f"], [1, "#0a2d4f"]], true);
    $defs .= lg("sref", $sx - $W * 0.55, 0, $sx + $W * 0.55, 0, [[0, $o["sun"], 0], [0.5, $o["sun"], 0.62], [1, $o["sun"], 0]], true);
    $dall = ""; $dl = ""; $dedge = ""; $jmax = (int)ceil(($W * 0.5 + 60) * $zfar / $pitch) + 2;
    $half = $W * 0.5 + 80;
    for ($j = -$jmax; $j <= $jmax; $j++) {
        $xl = $j * $pitch - $rw / 2; $xr = $j * $pitch + $rw / 2;
        $ex = min(abs($xl), abs($xr)); if ($xl < 0 && $xr > 0) $ex = 0;
        $zn = max(1.0, $ex / $half);
        // nearest visible depth where the far edge is inside the viewport; row spans [zn, zfar]
        if ($zn >= $zfar) continue;
        $pts = [[$xl, $zn], [$xr, $zn], [$xr, $zfar], [$xl, $zfar]]; $q = [];
        foreach ($pts as $p) $q[] = fmt($cx + $p[0] / $p[1]) . " " . fmt($hy + $Hh / $p[1]);
        $dall .= "M" . implode("L", $q) . "Z";
        if (abs($j) <= 16) {
            for ($z = 1.0; $z < 11; $z += $mod * (1 + ($z - 1) * 0.0)) { if ($z < $zn) continue;
                $dl .= "M" . fmt($cx + $xl / $z) . " " . fmt($hy + $Hh / $z) . "L" . fmt($cx + $xr / $z) . " " . fmt($hy + $Hh / $z); }
            $zm = $zn; $dl .= "M" . fmt($cx + ($xl + $rw / 2) / $zm) . " " . fmt($hy + $Hh / $zm) . "L" . fmt($cx + ($xl + $rw / 2) / $zfar) . " " . fmt($hy + $Hh / $zfar);
        }
        $dedge .= "M" . fmt($cx + $xl / $zn) . " " . fmt($hy + $Hh / $zn) . "L" . fmt($cx + $xl / $zfar) . " " . fmt($hy + $Hh / $zfar);
    }
    $defs .= "<clipPath id=\"rowsclip\"><path d=\"" . $dall . "\"/></clipPath>";
    $b .= "<path d=\"" . $dall . "\" fill=\"url(#pgrad)\"/>";
    $b .= "<path d=\"" . $dl . "\" stroke=\"" . $o["grid"] . "\" stroke-opacity=\".42\" stroke-width=\"1.1\" fill=\"none\"/>";
    $b .= "<path d=\"" . $dedge . "\" stroke=\"#ffffff\" stroke-opacity=\".34\" stroke-width=\"1.4\" fill=\"none\"/>";
    $b .= "<g clip-path=\"url(#rowsclip)\"><rect x=\"0\" y=\"" . fmt($hy) . "\" width=\"" . $W . "\" height=\"" . fmt($Hh) . "\" fill=\"url(#sref)\" opacity=\".85\"/></g>";
    $defs .= lg("hz", 0, $hy - 46, 0, $hy + $Hh * 0.28, [[0, $haze, 0], [0.16, $haze, 0.85], [0.2, $haze, 0.9], [1, $haze, 0]], true);
    $b .= "<rect y=\"" . fmt($hy - 46) . "\" width=\"" . $W . "\" height=\"" . fmt($Hh * 0.28 + 46) . "\" fill=\"url(#hz)\"/>";
    // workers
    if ($o['workers']) {
        $col = '#081b2d'; $n = $o['workers'];
        $b .= worker($W * 0.18, $H * 0.97, $H / 520, $col, ORANGE, true);
        if ($n > 1) $b .= worker($W * 0.255, $H * 0.985, $H / 480, $col, WARM);
    }
    // vignette
    $defs .= rg('vig', $W / 2, $H * 0.5, $W * 0.75, [[0.55, '#06182a', 0], [1, '#06182a', $o['vig']]]);
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#vig)"/>';
    return svg($W, $H, $defs, $b);
}

/* ============================================================ BUILDING WITH ROOF PANELS */
function scene_building($W, $H, $o) {
    $o += ['seed' => 4, 'sky' => [[0, '#7db3d6'], [0.6, '#cfe4f1'], [1, '#f7efe0']], 'sun' => WARM, 'sunx' => 0.2, 'bx' => 0.14, 'bw' => 0.52, 'fy' => 0.62, 'fh' => 0.22, 'dx' => 0.30, 'dy' => 0.2,
           'cols' => 14, 'rows' => 5, 'night' => false, 'battery' => false, 'tower' => false];
    mt_srand($o['seed']);
    $defs = lg('sky', 0, 0, 0, 1, $o['sky']);
    $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#sky)"/>';
    $hy = $H * 0.7; $sx = $W * $o['sunx']; $sy = $H * 0.2;
    $defs .= rg('glow', $sx, $sy, $H * 0.7, [[0, $o['sun'], 0.8], [0.3, $o['sun'], 0.25], [1, $o['sun'], 0]]);
    $defs .= '<radialGradient id="cloud"><stop offset="0" stop-color="#fff" stop-opacity=".8"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>';
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#glow)"/>' . cloudset($W, $H * 0.5, $H, '#fff', 5, $o['seed'], 0.55);
    // skyline
    $sk = mix($o['sky'][2][1], BLUE, 0.28); $x = 0;
    while ($x < $W) { $w = 40 + rf() * 90; $h = $H * (0.06 + rf() * 0.16); $b .= '<rect x="' . fmt($x) . '" y="' . fmt($hy - $h) . '" width="' . fmt($w) . '" height="' . fmt($h + 4) . '" fill="' . $sk . '" opacity=".55"/>'; $x += $w + rf() * 14; }
    $b .= ridge($W, $hy - 2, $H * 0.05, $o['seed'] + 5, mix($o['sky'][2][1], '#6a9a8c', 0.5), 0.9, $hy + 4);
    $defs .= lg('gr', 0, 0, 0, 1, [[0, '#9db9a4'], [1, '#52786a']]);
    $b .= '<rect y="' . fmt($hy) . '" width="' . $W . '" height="' . fmt($H - $hy) . '" fill="url(#gr)"/>';
    // road
    $b .= '<rect y="' . fmt($H * 0.9) . '" width="' . $W . '" height="' . fmt($H * 0.1) . '" fill="#33495c"/><rect y="' . fmt($H * 0.945) . '" width="' . $W . '" height="3" fill="#e9eef2" opacity=".5" stroke-dasharray="40 30"/>';
    // building volumes
    $bx = $W * $o['bx']; $bw = $W * $o['bw']; $fy = $H * $o['fy']; $fh = $H * $o['fh']; $dx = $W * $o['dx']; $dy = $H * $o['dy'];
    $base = $fy + $fh;
    $defs .= lg('wall', 0, 0, 1, 0, [[0, '#f3f7fa'], [1, '#d3e0e9']]);
    $defs .= lg('glass', 0, 0, 0, 1, [[0, '#7fb0d2'], [1, '#2f6a94']]);
    $defs .= lg('side', 0, 0, 1, 0, [[0, '#9fb7c7'], [1, '#7c98ac']]);
    $defs .= lg('panelf', 0, 0, 0, 1, [[0, '#2b6fa3'], [1, '#0d3354']]);
    // side face
    $b .= poly([[$bx + $bw, $fy], [$bx + $bw + $dx, $fy - $dy], [$bx + $bw + $dx, $base - $dy], [$bx + $bw, $base]], 'fill="url(#side)"');
    // front face
    $b .= '<rect x="' . fmt($bx) . '" y="' . fmt($fy) . '" width="' . fmt($bw) . '" height="' . fmt($fh) . '" fill="url(#wall)"/>';
    $wn = 8; $gap = $bw * 0.025; $ww = ($bw - $gap * ($wn + 1)) / $wn;
    for ($r = 0; $r < 2; $r++) for ($i = 0; $i < $wn; $i++) {
        $wx = $bx + $gap + $i * ($ww + $gap); $wy = $fy + $fh * (0.12 + $r * 0.46);
        $b .= '<rect x="' . fmt($wx) . '" y="' . fmt($wy) . '" width="' . fmt($ww) . '" height="' . fmt($fh * 0.34) . '" fill="url(#glass)"/>';
        if (rf() > 0.7) $b .= '<rect x="' . fmt($wx) . '" y="' . fmt($wy) . '" width="' . fmt($ww) . '" height="' . fmt($fh * 0.34) . '" fill="' . $o['sun'] . '" opacity=".4"/>';
    }
    $b .= '<rect x="' . fmt($bx - 4) . '" y="' . fmt($fy - 8) . '" width="' . fmt($bw + 8) . '" height="10" fill="#ffffff"/>';
    // roof plane
    $b .= poly([[$bx - 4, $fy - 8], [$bx + $bw + 4, $fy - 8], [$bx + $bw + $dx, $fy - $dy], [$bx + $dx, $fy - $dy]], 'fill="#c3d2dc"');
    $rb = '<g transform="matrix(' . fmt($bw) . ' 0 ' . fmt($dx) . ' ' . fmt(-($dy - 8)) . ' ' . fmt($bx) . ' ' . fmt($fy - 8) . ')">';
    $cols = $o['cols']; $rows = $o['rows']; $m = 0.05;
    $uw = (1 - 2 * $m) / $cols; $vh = (1 - 2 * $m) / $rows;
    for ($r = 0; $r < $rows; $r++) for ($c = 0; $c < $cols; $c++) {
        $u = $m + $c * $uw; $v = $m + $r * $vh;
        $rb .= '<rect x="' . fmt($u + 0.0015) . '" y="' . fmt($v + 0.006) . '" width="' . fmt($uw - 0.003) . '" height="' . fmt($vh - 0.012) . '" fill="url(#panelf)" stroke="#a9cbe4" stroke-width=".7" vector-effect="non-scaling-stroke" opacity=".96"/>';
    }
    $rb .= '</g>';
    $b .= $rb;
    $defs .= lg('rr', 0, 0, 1, 0, [[0, $o['sun'], 0], [0.5, $o['sun'], 0.4], [1, $o['sun'], 0]]);
    $b .= poly([[$bx + $bw * 0.1, $fy - 8], [$bx + $bw * 0.9 + 4, $fy - 8], [$bx + $bw * 0.9 + $dx, $fy - $dy], [$bx + $bw * 0.1 + $dx, $fy - $dy]], 'fill="url(#rr)"');
    // trees
    for ($i = 0; $i < 7; $i++) { $tx = $W * (0.04 + $i * 0.15 + rf() * 0.05); $tr = 22 + rf() * 22; $ty = $H * 0.86 - rf() * 6;
        $b .= '<rect x="' . fmt($tx - 3) . '" y="' . fmt($ty) . '" width="6" height="' . fmt($tr * 0.9) . '" fill="#3b5445"/><circle cx="' . fmt($tx) . '" cy="' . fmt($ty - $tr * 0.2) . '" r="' . fmt($tr) . '" fill="' . mix('#4d8a74', '#2d5a4a', rf()) . '"/>'; }
    if ($o['battery']) {
        $px = $W * 0.78; $py = $H * 0.86;
        for ($i = 0; $i < 3; $i++) { $b .= '<rect x="' . fmt($px + $i * 74) . '" y="' . fmt($py - 118) . '" width="66" height="118" rx="5" fill="#223c52"/><rect x="' . fmt($px + $i * 74 + 8) . '" y="' . fmt($py - 104) . '" width="50" height="6" rx="3" fill="' . ORANGE . '"/><rect x="' . fmt($px + $i * 74 + 8) . '" y="' . fmt($py - 90) . '" width="50" height="70" rx="3" fill="#2e4f6b"/>'; }
    }
    if ($o['tower']) { $col = mix($o['sky'][2][1], NAVY, 0.45); $b .= wires($W * 0.9, $hy + 8, $H * 0.34, $W, $col) . tower($W * 0.9, $hy + 8, $H * 0.34, $col); }
    $defs .= rg('vig', $W / 2, $H / 2, $W * 0.72, [[0.6, '#06182a', 0], [1, '#06182a', 0.28]]);
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#vig)"/>';
    return svg($W, $H, $defs, $b);
}

/* ============================================================ BATTERY CONTAINERS */
function scene_battery($W, $H, $o) {
    $o += ['seed' => 8, 'sky' => [[0, '#0b2a47'], [0.55, '#2b6a95'], [0.9, '#f0c48c'], [1, '#f5d3a2']], 'units' => 3];
    mt_srand($o['seed']);
    $hy = $H * 0.66; $defs = lg('sky', 0, 0, 0, 1, $o['sky']);
    $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#sky)"/>';
    $sx = $W * 0.84; $sy = $hy - $H * 0.04;
    $defs .= rg('glow', $sx, $sy, $H * 0.8, [[0, WARM, 0.9], [0.25, WARM, 0.3], [1, WARM, 0]]);
    $defs .= '<radialGradient id="cloud"><stop offset="0" stop-color="#ffe9c9" stop-opacity=".7"/><stop offset="1" stop-color="#ffe9c9" stop-opacity="0"/></radialGradient>';
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#glow)"/>' . cloudset($W, $hy, $H, '#ffe9c9', 5, 21, 0.5);
    $b .= ridge($W, $hy - 2, $H * 0.07, 33, mix('#f5d3a2', '#123B5D', 0.4), 0.9, $hy + 4);
    $defs .= lg('gnd', 0, 0, 0, 1, [[0, '#365c75'], [0.3, '#0f2f4a'], [1, '#08182a']]);
    $b .= '<rect y="' . fmt($hy) . '" width="' . $W . '" height="' . fmt($H - $hy) . '" fill="url(#gnd)"/>';
    $defs .= lg('cf', 0, 0, 1, 0, [[0, '#e9eff4'], [0.5, '#ffffff'], [1, '#cfdbe5']]);
    $defs .= lg('cs', 0, 0, 1, 0, [[0, '#8ea6b8'], [1, '#5f7a90']]);
    $defs .= lg('cr', 0, 0, 0, 1, [[0, '#f6f9fb'], [1, '#c8d6e0']]);
    $n = $o['units']; $uw = $W * 0.26; $uh = $H * 0.3; $sk = $W * 0.05; $x0 = $W * 0.06; $by = $H * 0.84;
    for ($i = 0; $i < $n; $i++) {
        $x = $x0 + $i * ($uw + $sk + $W * 0.02); $y = $by - $uh; $sc = 1 - $i * 0.0;
        $b .= '<ellipse cx="' . fmt($x + $uw / 2 + $sk / 2) . '" cy="' . fmt($by + 8) . '" rx="' . fmt($uw * 0.62) . '" ry="10" fill="#000" opacity=".35"/>';
        $b .= poly([[$x + $uw, $y], [$x + $uw + $sk, $y - $uh * 0.1], [$x + $uw + $sk, $by - $uh * 0.1], [$x + $uw, $by]], 'fill="url(#cs)"');
        $b .= poly([[$x, $y], [$x + $uw, $y], [$x + $uw + $sk, $y - $uh * 0.1], [$x + $sk, $y - $uh * 0.1]], 'fill="url(#cr)"');
        $b .= '<rect x="' . fmt($x) . '" y="' . fmt($y) . '" width="' . fmt($uw) . '" height="' . fmt($uh) . '" fill="url(#cf)"/>';
        $d = ''; for ($r = 1; $r < 16; $r++) $d .= 'M' . fmt($x + $r * $uw / 16) . ' ' . fmt($y + 4) . 'V' . fmt($by - 4);
        $b .= '<path d="' . $d . '" stroke="#9fb4c4" stroke-width="1.2" opacity=".5"/>';
        $b .= '<rect x="' . fmt($x) . '" y="' . fmt($y + $uh * 0.06) . '" width="' . fmt($uw) . '" height="6" fill="' . NAVY . '" opacity=".85"/>';
        $b .= '<rect x="' . fmt($x + $uw * 0.12) . '" y="' . fmt($y + $uh * 0.2) . '" width="' . fmt($uw * 0.35) . '" height="' . fmt($uh * 0.66) . '" rx="3" fill="none" stroke="#6f8aa0" stroke-width="1.6"/><rect x="' . fmt($x + $uw * 0.53) . '" y="' . fmt($y + $uh * 0.2) . '" width="' . fmt($uw * 0.35) . '" height="' . fmt($uh * 0.66) . '" rx="3" fill="none" stroke="#6f8aa0" stroke-width="1.6"/>';
        for ($l = 0; $l < 5; $l++) $b .= '<circle cx="' . fmt($x + $uw * 0.12 + 14 + $l * 13) . '" cy="' . fmt($y + $uh * 0.13) . '" r="3.4" fill="' . ($l < 4 ? '#63d18c' : ORANGE) . '"/>';
        $b .= '<rect x="' . fmt($x + $uw * 0.7) . '" y="' . fmt($y + $uh * 0.1) . '" width="' . fmt($uw * 0.2) . '" height="8" rx="4" fill="' . ORANGE . '"/>';
        $b .= '<rect x="' . fmt($x + $uw * 0.3) . '" y="' . fmt($y - $uh * 0.12) . '" width="' . fmt($uw * 0.4) . '" height="' . fmt($uh * 0.12) . '" rx="3" fill="#b9c9d5"/><circle cx="' . fmt($x + $uw * 0.5) . '" cy="' . fmt($y - $uh * 0.06) . '" r="' . fmt($uh * 0.045) . '" fill="#7d93a5"/>';
    }
    $defs .= rg('vig', $W / 2, $H / 2, $W * 0.75, [[0.55, '#06182a', 0], [1, '#06182a', 0.4]]);
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#vig)"/>';
    return svg($W, $H, $defs, $b);
}

/* ============================================================ OFF-GRID CABIN */
function scene_offgrid($W, $H) {
    mt_srand(15);
    $hy = $H * 0.62; $sky = [[0, '#0a2038'], [0.5, '#27608c'], [0.88, '#f0b98a'], [1, '#f8d4a8']];
    $defs = lg('sky', 0, 0, 0, 1, $sky); $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#sky)"/>';
    $sx = $W * 0.3; $sy = $hy - $H * 0.05;
    $defs .= rg('glow', $sx, $sy, $H * 0.85, [[0, WARM, 0.9], [0.25, WARM, 0.35], [1, WARM, 0]]);
    $defs .= '<radialGradient id="cloud"><stop offset="0" stop-color="#ffd9b0" stop-opacity=".7"/><stop offset="1" stop-color="#ffd9b0" stop-opacity="0"/></radialGradient>';
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#glow)"/>' . cloudset($W, $hy, $H, '#ffd9b0', 5, 40, 0.5);
    for ($i = 0; $i < 40; $i++) $b .= '<circle cx="' . fmt(rf() * $W) . '" cy="' . fmt(rf() * $hy * 0.55) . '" r="' . fmt(0.6 + rf() * 1.2) . '" fill="#fff" opacity="' . fmt(0.3 + rf() * 0.5) . '"/>';
    $b .= '<circle cx="' . fmt($sx) . '" cy="' . fmt($sy) . '" r="' . fmt($H * 0.07) . '" fill="url(#glow)"/>';
    $b .= ridge($W, $hy - 6, $H * 0.14, 41, '#3a5f7a', 0.85, $hy + 6) . ridge($W, $hy + 2, $H * 0.09, 42, '#1f4562', 0.95, $hy + 6) . ridge($W, $hy + 14, $H * 0.06, 43, '#123650', 1, $H);
    $defs .= lg('gnd', 0, 0, 0, 1, [[0, '#123650'], [1, '#07192a']]);
    $b .= '<rect y="' . fmt($hy + 20) . '" width="' . $W . '" height="' . fmt($H - $hy) . '" fill="url(#gnd)"/>';
    // cabin
    $cx = $W * 0.56; $cy = $H * 0.84; $cw = $W * 0.22; $ch = $H * 0.2;
    $b .= '<rect x="' . fmt($cx) . '" y="' . fmt($cy - $ch) . '" width="' . fmt($cw) . '" height="' . fmt($ch) . '" fill="#0b2237"/>';
    $b .= poly([[$cx - 14, $cy - $ch], [$cx + $cw / 2, $cy - $ch - $H * 0.12], [$cx + $cw + 14, $cy - $ch]], 'fill="#0f2c46"');
    $b .= poly([[$cx + $cw * 0.1, $cy - $ch - 4], [$cx + $cw * 0.5, $cy - $ch - $H * 0.095], [$cx + $cw * 0.55, $cy - $ch - $H * 0.085], [$cx + $cw * 0.16, $cy - $ch + 2]], 'fill="#2b6fa3"');
    $b .= '<rect x="' . fmt($cx + $cw * 0.14) . '" y="' . fmt($cy - $ch * 0.7) . '" width="' . fmt($cw * 0.22) . '" height="' . fmt($ch * 0.34) . '" fill="' . WARM . '"/><rect x="' . fmt($cx + $cw * 0.6) . '" y="' . fmt($cy - $ch * 0.7) . '" width="' . fmt($cw * 0.22) . '" height="' . fmt($ch * 0.34) . '" fill="' . WARM . '" opacity=".9"/>';
    $b .= '<ellipse cx="' . fmt($cx + $cw * 0.25) . '" cy="' . fmt($cy - $ch * 0.55) . '" rx="' . fmt($cw * 0.5) . '" ry="' . fmt($ch * 0.5) . '" fill="' . WARM . '" opacity=".08"/>';
    // ground array
    $ax = $W * 0.1; $ay = $H * 0.86;
    for ($i = 0; $i < 3; $i++) {
        $x = $ax + $i * $W * 0.1;
        $b .= poly([[$x, $ay], [$x + $W * 0.09, $ay - $H * 0.02], [$x + $W * 0.09, $ay - $H * 0.11], [$x, $ay - $H * 0.09]], 'fill="#2b6fa3" stroke="#9cc6e6" stroke-width="1"');
        $b .= '<path d="M' . fmt($x + $W * 0.03) . ' ' . fmt($ay - $H * 0.01) . 'V' . fmt($ay + $H * 0.03) . 'M' . fmt($x + $W * 0.06) . ' ' . fmt($ay - $H * 0.015) . 'V' . fmt($ay + $H * 0.03) . '" stroke="#0a1f33" stroke-width="3"/>';
    }
    // wind turbine
    $tx = $W * 0.86; $ty = $H * 0.88; $th = $H * 0.42;
    $b .= '<path d="M' . fmt($tx) . ' ' . fmt($ty) . 'L' . fmt($tx) . ' ' . fmt($ty - $th) . '" stroke="#cfe0ec" stroke-width="5" opacity=".8"/>';
    foreach ([0, 120, 240] as $a) { $b .= '<path d="M' . fmt($tx) . ' ' . fmt($ty - $th) . 'L' . fmt($tx + 95 * cos(deg2rad($a - 80))) . ' ' . fmt($ty - $th + 95 * sin(deg2rad($a - 80))) . '" stroke="#e6f0f7" stroke-width="4" stroke-linecap="round" opacity=".85"/>'; }
    $b .= '<circle cx="' . fmt($tx) . '" cy="' . fmt($ty - $th) . '" r="6" fill="' . ORANGE . '"/>';
    $defs .= rg('vig', $W / 2, $H / 2, $W * 0.75, [[0.55, '#06182a', 0], [1, '#06182a', 0.45]]);
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#vig)"/>';
    return svg($W, $H, $defs, $b);
}

/* ============================================================ BLUEPRINT (consulting / planning) */
function scene_blueprint($W, $H, $seed = 3) {
    mt_srand($seed);
    $defs = lg('bg', 0, 0, 1, 1, [[0, '#0f3350'], [1, '#164a73']]);
    $defs .= '<pattern id="g1" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="#8fc0e2" stroke-width=".6" opacity=".22"/></pattern><pattern id="g2" width="200" height="200" patternUnits="userSpaceOnUse"><path d="M200 0H0V200" fill="none" stroke="#8fc0e2" stroke-width="1.1" opacity=".26"/></pattern>';
    $defs .= rg('gl', $W * 0.8, $H * 0.25, $H * 0.7, [[0, ORANGE, 0.35], [1, ORANGE, 0]]);
    $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#bg)"/><rect width="' . $W . '" height="' . $H . '" fill="url(#g1)"/><rect width="' . $W . '" height="' . $H . '" fill="url(#g2)"/><rect width="' . $W . '" height="' . $H . '" fill="url(#gl)"/>';
    // sun rings
    foreach ([60, 100, 150] as $i => $r) $b .= '<circle cx="' . fmt($W * 0.8) . '" cy="' . fmt($H * 0.25) . '" r="' . $r . '" fill="none" stroke="' . ORANGE . '" stroke-width="' . (2 - $i * 0.5) . '" opacity="' . fmt(0.9 - $i * 0.25) . '"/>';
    $b .= '<circle cx="' . fmt($W * 0.8) . '" cy="' . fmt($H * 0.25) . '" r="34" fill="' . ORANGE . '" opacity=".9"/>';
    // building elevation outline
    $bx = $W * 0.08; $by = $H * 0.84; $bw = $W * 0.46; $bh = $H * 0.3;
    $b .= '<path d="M' . fmt($bx) . ' ' . fmt($by) . 'V' . fmt($by - $bh) . 'H' . fmt($bx + $bw) . 'V' . fmt($by) . 'Z" fill="none" stroke="#d9ecf8" stroke-width="2.4"/>';
    for ($i = 0; $i < 6; $i++) { $x = $bx + 18 + $i * ($bw - 36) / 6; $b .= '<rect x="' . fmt($x) . '" y="' . fmt($by - $bh + 22) . '" width="' . fmt(($bw - 36) / 6 - 14) . '" height="' . fmt($bh * 0.34) . '" fill="none" stroke="#9cc6e6" stroke-width="1.6"/>'; }
    for ($i = 0; $i < 6; $i++) { $x = $bx + 18 + $i * ($bw - 36) / 6; $b .= '<rect x="' . fmt($x) . '" y="' . fmt($by - $bh * 0.45) . '" width="' . fmt(($bw - 36) / 6 - 14) . '" height="' . fmt($bh * 0.34) . '" fill="none" stroke="#9cc6e6" stroke-width="1.6"/>'; }
    for ($i = 0; $i < 7; $i++) { $x = $bx + 10 + $i * ($bw - 20) / 7; $b .= poly([[$x, $by - $bh - 4], [$x + ($bw - 20) / 7 - 8, $by - $bh - 4], [$x + ($bw - 20) / 7 - 20, $by - $bh - 44], [$x - 6, $by - $bh - 44]], 'fill="' . ORANGE . '" fill-opacity=".22" stroke="' . WARM . '" stroke-width="1.6"'); }
    // dimension lines
    $b .= '<path d="M' . fmt($bx) . ' ' . fmt($by + 28) . 'H' . fmt($bx + $bw) . 'M' . fmt($bx) . ' ' . fmt($by + 20) . 'V' . fmt($by + 36) . 'M' . fmt($bx + $bw) . ' ' . fmt($by + 20) . 'V' . fmt($by + 36) . '" stroke="' . WARM . '" stroke-width="1.6"/>';
    $b .= '<rect x="' . fmt($bx + $bw / 2 - 40) . '" y="' . fmt($by + 18) . '" width="80" height="20" rx="3" fill="#123B5D" stroke="' . WARM . '" stroke-width="1.2"/>';
    // charts
    $cx = $W * 0.6; $cy = $H * 0.84; $cw = $W * 0.32; $chh = $H * 0.36;
    $b .= '<path d="M' . fmt($cx) . ' ' . fmt($cy - $chh) . 'V' . fmt($cy) . 'H' . fmt($cx + $cw) . '" stroke="#d9ecf8" stroke-width="2" fill="none"/>';
    $n = 9; $pts = [];
    for ($i = 0; $i < $n; $i++) { $h = $chh * (0.22 + 0.7 * ($i / ($n - 1)) * (0.7 + rf() * 0.4)); $x = $cx + 14 + $i * ($cw - 24) / $n; $b .= '<rect x="' . fmt($x) . '" y="' . fmt($cy - $h) . '" width="' . fmt(($cw - 24) / $n - 10) . '" height="' . fmt($h) . '" fill="#9cc6e6" opacity="' . fmt(0.35 + $i * 0.04) . '"/>'; $pts[] = fmt($x + 12) . ',' . fmt($cy - $h - 14 - $i * 4); }
    $b .= '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="' . ORANGE . '" stroke-width="3.4" stroke-linejoin="round" stroke-linecap="round"/>';
    foreach ($pts as $p) { [$px, $py] = explode(',', $p); $b .= '<circle cx="' . $px . '" cy="' . $py . '" r="5" fill="#123B5D" stroke="' . ORANGE . '" stroke-width="2.4"/>'; }
    // tag rows
    for ($i = 0; $i < 4; $i++) $b .= '<rect x="' . fmt($cx) . '" y="' . fmt($H * 0.1 + $i * 20) . '" width="' . fmt(120 + rf() * 100) . '" height="7" rx="3.5" fill="#d9ecf8" opacity=".35"/>';
    return svg($W, $H, $defs, $b);
}

/* ============================================================ PRODUCT RENDERS */
function prod_bg($W, $H, $tone = SOFT, $accent = LIGHT) {
    $defs = rg('pbg', $W * 0.5, $H * 0.42, $W * 0.75, [[0, '#ffffff'], [0.65, $tone], [1, $accent]]);
    $defs .= '<radialGradient id="psh"><stop offset="0" stop-color="#123B5D" stop-opacity=".34"/><stop offset="1" stop-color="#123B5D" stop-opacity="0"/></radialGradient>';
    $defs .= lg('met', 0, 0, 0, 1, [[0, '#f4f7fa'], [0.5, '#c6d3de'], [1, '#8da3b5']]);
    $defs .= lg('metv', 0, 0, 1, 0, [[0, '#9db1c1'], [0.3, '#f2f6f9'], [0.7, '#d0dce5'], [1, '#8499ab']]);
    $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#pbg)"/>';
    $b .= '<circle cx="' . fmt($W * 0.85) . '" cy="' . fmt($H * 0.16) . '" r="' . fmt($H * 0.11) . '" fill="' . WARM . '" opacity=".28"/><circle cx="' . fmt($W * 0.85) . '" cy="' . fmt($H * 0.16) . '" r="' . fmt($H * 0.17) . '" fill="none" stroke="' . ORANGE . '" stroke-width="1.5" opacity=".35"/>';
    return [$defs, $b];
}
function floor_shadow($cx, $cy, $rx, $ry) { return '<ellipse cx="' . fmt($cx) . '" cy="' . fmt($cy) . '" rx="' . fmt($rx) . '" ry="' . fmt($ry) . '" fill="url(#psh)"/>'; }

function prod_panel($variant = 'mono') {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $q = [[250, 200], [900, 150], [980, 640], [190, 700]];
    $b .= floor_shadow(600, 780, 430, 36);
    $th = [26, 26];
    $b .= poly([[$q[3][0], $q[3][1]], [$q[2][0], $q[2][1]], [$q[2][0] + 0, $q[2][1] + 18], [$q[3][0], $q[3][1] + 18]], 'fill="#8da3b5"');
    $b .= poly([[$q[1][0], $q[1][1]], [$q[1][0] + 16, $q[1][1] + 8], [$q[2][0] + 16, $q[2][1] + 10], [$q[2][0], $q[2][1]]], 'fill="#a9bccb"');
    $b .= poly($q, 'fill="url(#met)" stroke="#9fb3c3" stroke-width="2"');
    $in = [bil($q, 0.025, 0.035), bil($q, 0.975, 0.035), bil($q, 0.975, 0.965), bil($q, 0.025, 0.965)];
    $defs .= lg('cellg', 0, 0, 1, 1, $variant === 'bifacial' ? [[0, '#2a6aa0'], [1, '#12456f']] : [[0, '#1b4f7d'], [0.6, '#0e3355'], [1, '#09243d']]);
    $b .= poly($in, 'fill="url(#cellg)"');
    $cols = 10; $rows = 6; $d = '';
    for ($i = 0; $i <= $cols; $i++) { $a = bil($in, $i / $cols, 0); $c = bil($in, $i / $cols, 1); $d .= 'M' . fmt($a[0]) . ' ' . fmt($a[1]) . 'L' . fmt($c[0]) . ' ' . fmt($c[1]); }
    for ($j = 0; $j <= $rows; $j++) { $a = bil($in, 0, $j / $rows); $c = bil($in, 1, $j / $rows); $d .= 'M' . fmt($a[0]) . ' ' . fmt($a[1]) . 'L' . fmt($c[0]) . ' ' . fmt($c[1]); }
    $b .= '<path d="' . $d . '" stroke="#8ab9df" stroke-width="2.2" opacity=".75" fill="none"/>';
    $d = '';
    for ($i = 0; $i < $cols; $i++) foreach ([0.33, 0.66] as $t) { $a = bil($in, ($i + $t) / $cols, 0); $c = bil($in, ($i + $t) / $cols, 1); $d .= 'M' . fmt($a[0]) . ' ' . fmt($a[1]) . 'L' . fmt($c[0]) . ' ' . fmt($c[1]); }
    $b .= '<path d="' . $d . '" stroke="#b9d9f2" stroke-width="1" opacity=".28" fill="none"/>';
    $defs .= lg('glare', 0, 0, 1, 1, [[0, '#ffffff', 0], [0.35, '#ffffff', 0.38], [0.5, '#ffffff', 0.05], [1, '#ffffff', 0]]);
    $b .= poly([bil($in, 0.0, 0.0), bil($in, 0.55, 0.0), bil($in, 0.2, 1.0), bil($in, 0.0, 1.0)], 'fill="url(#glare)"');
    $b .= poly([bil($in, 0.55, 0), bil($in, 0.7, 0), bil($in, 0.36, 1), bil($in, 0.2, 1)], 'fill="' . WARM . '" opacity=".1"');
    $jb = bil($q, 0.5, 1.0); $b .= '<rect x="' . fmt($jb[0] - 28) . '" y="' . fmt($jb[1] - 4) . '" width="56" height="12" rx="3" fill="#41576a"/>';
    return svg($W, $H, $defs, $b);
}
function prod_inverter($variant = 'string') {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $navy = $variant === 'hybrid';
    $b .= floor_shadow(600, 800, 330, 30);
    $defs .= lg('body', 0, 0, 1, 1, $navy ? [[0, '#2b5a82'], [1, '#0f3556']] : [[0, '#ffffff'], [1, '#d6e3ec']]);
    $b .= '<rect x="318" y="156" width="600" height="560" rx="40" fill="#07203a" opacity=".12" transform="translate(16 18)"/>';
    $b .= '<rect x="300" y="140" width="600" height="560" rx="40" fill="url(#body)" stroke="' . ($navy ? '#0b2a47' : '#bccbd8') . '" stroke-width="2"/>';
    $b .= '<path d="M300 180a40 40 0 0 1 40-40H860a40 40 0 0 1 40 40V222H300Z" fill="' . ($navy ? '#0a2a47' : NAVY) . '"/>';
    $b .= '<rect x="340" y="170" width="86" height="12" rx="6" fill="' . ORANGE . '"/><rect x="340" y="190" width="150" height="6" rx="3" fill="#ffffff" opacity=".5"/>';
    $b .= '<rect x="372" y="262" width="456" height="170" rx="16" fill="#0a2338"/><rect x="380" y="270" width="440" height="154" rx="12" fill="#0f3250"/>';
    $d = 'M396 360'; for ($x = 0; $x <= 400; $x += 8) $d .= 'L' . fmt(396 + $x) . ' ' . fmt(350 - sin($x / 400 * 6.28 * 1.5) * 44);
    $b .= '<path d="' . $d . '" fill="none" stroke="' . ORANGE . '" stroke-width="5" stroke-linecap="round"/>';
    $b .= '<path d="M396 398H800" stroke="#8fc0e2" stroke-width="2" opacity=".5"/>';
    foreach ([0, 1, 2, 3, 4] as $i) $b .= '<rect x="' . fmt(396 + $i * 30) . '" y="' . fmt(284 + (4 - $i) * 3) . '" width="18" height="' . fmt(12 + $i * 4) . '" rx="2" fill="#63d18c" opacity=".8"/>';
    $b .= '<circle cx="420" cy="500" r="9" fill="#63d18c"/><circle cx="456" cy="500" r="9" fill="' . ORANGE . '"/><circle cx="492" cy="500" r="9" fill="' . ($navy ? '#58728a' : '#b3c3d0') . '"/>';
    $b .= '<rect x="700" y="486" width="100" height="28" rx="14" fill="' . ($navy ? '#0a2a47' : '#e2ebf2') . '"/><circle cx="716" cy="500" r="9" fill="' . ORANGE . '"/>';
    for ($i = 0; $i < 6; $i++) $b .= '<rect x="' . fmt(372 + $i * 78) . '" y="560" width="54" height="8" rx="4" fill="' . ($navy ? '#ffffff' : '#9db1c1') . '" opacity=".35"/>';
    for ($i = 0; $i < 5; $i++) $b .= '<rect x="' . fmt(372 + $i * 78) . '" y="590" width="54" height="8" rx="4" fill="' . ($navy ? '#ffffff' : '#9db1c1') . '" opacity=".25"/>';
    for ($i = 0; $i < 4; $i++) { $x = 380 + $i * 110; $b .= '<rect x="' . $x . '" y="700" width="54" height="64" rx="8" fill="url(#metv)"/><rect x="' . ($x + 12) . '" y="764" width="30" height="14" rx="4" fill="#41576a"/>'; }
    return svg($W, $H, $defs, $b);
}
function prod_rack() {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H, '#e3eef5', LIGHT);
    $b .= floor_shadow(600, 830, 300, 30);
    $defs .= lg('cab', 0, 0, 1, 0, [[0, '#33516b'], [0.5, '#223d55'], [1, '#162b3f']]);
    $b .= '<rect x="400" y="110" width="400" height="710" rx="16" fill="url(#cab)"/>';
    $b .= '<rect x="400" y="110" width="400" height="30" rx="16" fill="#0f2437"/><rect x="430" y="122" width="340" height="7" rx="3.5" fill="#587691"/>';
    for ($i = 0; $i < 5; $i++) {
        $y = 168 + $i * 116;
        $b .= '<rect x="424" y="' . $y . '" width="352" height="96" rx="10" fill="#2c4a65" stroke="#4a6a86" stroke-width="1.6"/>';
        $b .= '<rect x="446" y="' . ($y + 18) . '" width="140" height="10" rx="5" fill="#0e2133"/>';
        for ($l = 0; $l < 8; $l++) $b .= '<rect x="' . fmt(446 + $l * 18) . '" y="' . ($y + 18) . '" width="14" height="10" rx="2" fill="' . ($l < 7 - ($i % 3) ? '#63d18c' : '#2d4a63') . '"/>';
        $b .= '<rect x="446" y="' . ($y + 46) . '" width="200" height="28" rx="6" fill="#1b3750"/><rect x="654" y="' . ($y + 24) . '" width="96" height="48" rx="10" fill="#183247" stroke="#587691" stroke-width="1.4"/><rect x="680" y="' . ($y + 38) . '" width="44" height="8" rx="4" fill="' . ORANGE . '"/>';
    }
    $b .= '<rect x="380" y="820" width="440" height="22" rx="6" fill="#0f2437"/>';
    return svg($W, $H, $defs, $b);
}
function prod_wallbattery() {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $b .= floor_shadow(600, 800, 380, 26);
    $defs .= lg('wb', 0, 0, 0, 1, [[0, '#ffffff'], [1, '#d3e0ea']]);
    $defs .= lg('led', 0, 0, 1, 0, [[0, ORANGE], [1, WARM]]);
    $b .= '<rect x="196" y="236" width="820" height="400" rx="34" fill="#07203a" opacity=".13" transform="translate(14 18)"/>';
    $b .= '<rect x="180" y="220" width="820" height="400" rx="34" fill="url(#wb)" stroke="#bccbd8" stroke-width="2"/>';
    $b .= '<rect x="212" y="252" width="756" height="336" rx="22" fill="' . NAVY . '"/>';
    $b .= '<rect x="250" y="296" width="190" height="20" rx="10" fill="#ffffff" opacity=".22"/><rect x="250" y="330" width="120" height="10" rx="5" fill="#ffffff" opacity=".14"/>';
    $b .= '<rect x="250" y="450" width="680" height="30" rx="15" fill="#0a2a47"/><rect x="254" y="454" width="500" height="22" rx="11" fill="url(#led)"/>';
    $b .= '<circle cx="780" cy="352" r="48" fill="none" stroke="#2b5a82" stroke-width="10"/><path d="M780 304A48 48 0 1 1 733 366" fill="none" stroke="' . ORANGE . '" stroke-width="10" stroke-linecap="round"/>';
    foreach ([0, 1, 2] as $i) $b .= '<rect x="' . fmt(300 + $i * 140) . '" y="620" width="60" height="70" rx="8" fill="url(#metv)"/><rect x="' . fmt(314 + $i * 140) . '" y="690" width="32" height="14" rx="4" fill="#41576a"/>';
    return svg($W, $H, $defs, $b);
}
function prod_evcharger($variant = 'ac') {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $defs .= lg('ev', 0, 0, 0, 1, [[0, '#ffffff'], [1, '#d3e0ea']]) . lg('evled', 0, 0, 1, 0, [[0, ORANGE], [1, WARM]]);
    $bolt = fn($x, $y, $s) => '<path d="M13 2L3 14h9l-1 8 10-12h-9z" transform="translate(' . fmt($x) . ' ' . fmt($y) . ') scale(' . fmt($s) . ')" fill="' . ORANGE . '"/>';
    $cable = fn($d) => '<path d="' . $d . '" fill="none" stroke="#1d3246" stroke-width="22" stroke-linecap="round"/><path d="' . $d . '" fill="none" stroke="#4b6880" stroke-width="5" stroke-linecap="round" opacity=".7"/>';
    $plug = fn($x, $y) => '<rect x="' . fmt($x - 34) . '" y="' . fmt($y) . '" width="68" height="104" rx="22" fill="#24405a"/><rect x="' . fmt($x - 24) . '" y="' . fmt($y + 14) . '" width="48" height="48" rx="24" fill="#0a2a47" stroke="#6f8aa0" stroke-width="3"/><circle cx="' . fmt($x - 9) . '" cy="' . fmt($y + 38) . '" r="5" fill="#c6d3de"/><circle cx="' . fmt($x + 9) . '" cy="' . fmt($y + 38) . '" r="5" fill="#c6d3de"/>';
    if ($variant === 'dc') {
        $b .= floor_shadow(600, 806, 330, 28);
        $b .= $cable('M430 400C290 430 280 640 372 700C410 724 424 660 420 600') . $cable('M770 400C910 430 920 640 828 700C790 724 776 660 780 600');
        $b .= '<rect x="430" y="110" width="340" height="690" rx="30" fill="url(#ev)" stroke="#bccbd8" stroke-width="2"/><rect x="456" y="138" width="288" height="250" rx="18" fill="' . NAVY . '"/>';
        $b .= $bolt(546, 190, 4.6) . '<rect x="490" y="340" width="220" height="16" rx="8" fill="#0a2a47"/><rect x="492" y="342" width="150" height="12" rx="6" fill="url(#evled)"/>';
        foreach (range(0, 7) as $i) $b .= '<rect x="490" y="' . (540 + $i * 24) . '" width="220" height="9" rx="4.5" fill="#9db1c1" opacity=".65"/>';
        $b .= '<rect x="450" y="796" width="300" height="16" rx="6" fill="#41576a"/>' . $plug(420, 500) . $plug(780, 500);
    } else {
        $b .= floor_shadow(600, 806, 260, 22);
        $b .= $cable('M600 600C600 760 860 800 880 640C888 570 872 520 850 470');
        $b .= '<rect x="430" y="170" width="340" height="450" rx="58" fill="#07203a" opacity=".13" transform="translate(14 18)"/><rect x="430" y="170" width="340" height="450" rx="58" fill="url(#ev)" stroke="#bccbd8" stroke-width="2"/><rect x="466" y="206" width="268" height="268" rx="40" fill="' . NAVY . '"/>';
        $b .= $bolt(528, 268, 6) . '<rect x="500" y="520" width="200" height="18" rx="9" fill="#c6d3de"/><rect x="500" y="520" width="132" height="18" rx="9" fill="url(#evled)"/>' . $plug(850, 380);
    }
    return svg($W, $H, $defs, $b);
}
function prod_mounting() {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $b .= floor_shadow(600, 790, 440, 30);
    $rail = function ($x1, $y1, $x2, $y2, $t) {
        $dx = $x2 - $x1; $dy = $y2 - $y1; $len = sqrt($dx * $dx + $dy * $dy); $nx = -$dy / $len * $t; $ny = $dx / $len * $t;
        $o = poly([[$x1 + $nx, $y1 + $ny], [$x2 + $nx, $y2 + $ny], [$x2 - $nx, $y2 - $ny], [$x1 - $nx, $y1 - $ny]], 'fill="url(#metv)" stroke="#8da3b5" stroke-width="1.5"');
        $o .= '<path d="M' . fmt($x1) . ' ' . fmt($y1) . 'L' . fmt($x2) . ' ' . fmt($y2) . '" stroke="#6f8aa0" stroke-width="3" opacity=".7"/>';
        return $o;
    };
    $b .= $rail(180, 640, 880, 250, 22) . $rail(300, 740, 1000, 350, 22) . $rail(120, 520, 760, 170, 22);
    foreach ([[300, 575], [520, 450], [740, 330]] as $p) {
        $b .= '<rect x="' . ($p[0] - 28) . '" y="' . ($p[1] - 58) . '" width="56" height="80" rx="6" fill="#3a5470"/><rect x="' . ($p[0] - 28) . '" y="' . ($p[1] - 58) . '" width="56" height="14" rx="5" fill="#587691"/><circle cx="' . $p[0] . '" cy="' . ($p[1] - 18) . '" r="11" fill="' . ORANGE . '"/><circle cx="' . $p[0] . '" cy="' . ($p[1] - 18) . '" r="4" fill="#fff" opacity=".8"/>';
    }
    foreach ([[860, 640], [940, 700]] as $p) $b .= '<rect x="' . $p[0] . '" y="' . $p[1] . '" width="90" height="50" rx="8" fill="url(#metv)" stroke="#8da3b5" stroke-width="1.5"/><circle cx="' . ($p[0] + 45) . '" cy="' . ($p[1] + 25) . '" r="12" fill="#41576a"/>';
    return svg($W, $H, $defs, $b);
}
function prod_cables() {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $b .= floor_shadow(600, 800, 420, 30);
    foreach ([[ '#161f28', '#4a5a69', 0], ['#a3262c', '#d3646a', 40]] as [$c, $hl, $off]) {
        $path = 'M120 ' . (560 + $off) . 'C340 ' . (260 + $off) . ' 480 ' . (820 + $off) . ' 640 ' . (520 + $off) . 'S900 ' . (230 + $off) . ' 1010 ' . (480 + $off);
        $b .= '<path d="' . $path . '" fill="none" stroke="' . $c . '" stroke-width="30" stroke-linecap="round"/><path d="' . $path . '" fill="none" stroke="' . $hl . '" stroke-width="5" stroke-linecap="round" opacity=".55" transform="translate(0 -7)"/>';
    }
    foreach ([[120, 560, 0], [1010, 480, 1], [120, 600, 0], [1010, 520, 1]] as $i => $p) {
        $x = $p[0]; $y = $p[1]; $dir = $p[2] ? 1 : -1; $col = $i < 2 ? '#222d38' : '#8c1f25';
        $b .= '<rect x="' . ($dir > 0 ? $x - 4 : $x - 76) . '" y="' . ($y - 20) . '" width="80" height="40" rx="10" fill="' . $col . '" stroke="#566a7c" stroke-width="2"/>';
        $b .= '<rect x="' . ($dir > 0 ? $x + 70 : $x - 108) . '" y="' . ($y - 13) . '" width="38" height="26" rx="6" fill="#b9c9d5"/>';
    }
    return svg($W, $H, $defs, $b);
}
function prod_monitor() {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $b .= floor_shadow(600, 790, 440, 28);
    $defs .= lg('scr', 0, 0, 0, 1, [[0, '#ffffff'], [1, '#eef4f8']]);
    $defs .= lg('area', 0, 0, 0, 1, [[0, BLUE, 0.4], [1, BLUE, 0]]);
    $b .= '<rect x="170" y="150" width="860" height="560" rx="28" fill="#0e2437"/><rect x="190" y="170" width="820" height="520" rx="14" fill="url(#scr)"/>';
    $b .= '<rect x="190" y="170" width="820" height="54" rx="14" fill="' . NAVY . '"/><rect x="214" y="190" width="90" height="12" rx="6" fill="' . ORANGE . '"/><circle cx="978" cy="197" r="9" fill="#ffffff" opacity=".4"/>';
    foreach ([0, 1, 2] as $i) $b .= '<rect x="' . fmt(214 + $i * 262) . '" y="246" width="240" height="96" rx="12" fill="#ffffff" stroke="#d5e3ed"/><rect x="' . fmt(232 + $i * 262) . '" y="266" width="70" height="8" rx="4" fill="#9db1c1"/><rect x="' . fmt(232 + $i * 262) . '" y="292" width="' . (120 - $i * 10) . '" height="26" rx="5" fill="' . ($i == 1 ? ORANGE : NAVY) . '"/>';
    $b .= '<rect x="214" y="362" width="540" height="308" rx="12" fill="#ffffff" stroke="#d5e3ed"/>';
    $pts = []; for ($i = 0; $i <= 12; $i++) $pts[] = [238 + $i * 42, 620 - (sin($i * 0.55 - 0.4) * 0.5 + 0.55) * 190 - $i * 3];
    $d = 'M' . $pts[0][0] . ' ' . $pts[0][1]; foreach ($pts as $p) $d .= 'L' . fmt($p[0]) . ' ' . fmt($p[1]);
    $b .= '<path d="' . $d . 'V620H238Z" fill="url(#area)"/><path d="' . $d . '" fill="none" stroke="' . BLUE . '" stroke-width="4" stroke-linejoin="round"/>';
    $pts2 = []; foreach ($pts as $p) $pts2[] = fmt($p[0]) . ',' . fmt($p[1] + 40);
    $b .= '<polyline points="' . implode(' ', $pts2) . '" fill="none" stroke="' . ORANGE . '" stroke-width="3.4" stroke-dasharray="2 9" stroke-linecap="round"/>';
    $b .= '<rect x="778" y="362" width="208" height="308" rx="12" fill="#ffffff" stroke="#d5e3ed"/><circle cx="882" cy="480" r="62" fill="none" stroke="#d5e7f1" stroke-width="24"/><path d="M882 418A62 62 0 1 1 826 506" fill="none" stroke="' . ORANGE . '" stroke-width="24" stroke-linecap="round"/>';
    foreach ([0, 1, 2] as $i) $b .= '<rect x="806" y="' . (582 + $i * 26) . '" width="' . (150 - $i * 30) . '" height="9" rx="4.5" fill="' . ($i == 0 ? NAVY : '#bcd0de') . '"/>';
    $b .= '<path d="M470 710h260l30 40H440Z" fill="url(#met)"/>';
    return svg($W, $H, $defs, $b);
}
function prod_meter() {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $b .= floor_shadow(600, 800, 300, 26);
    $defs .= lg('mb', 0, 0, 1, 1, [[0, '#ffffff'], [1, '#d3e0ea']]);
    $b .= '<rect x="356" y="136" width="500" height="640" rx="44" fill="#07203a" opacity=".12" transform="translate(14 16)"/><rect x="340" y="120" width="500" height="640" rx="44" fill="url(#mb)" stroke="#bccbd8" stroke-width="2"/>';
    $b .= '<rect x="390" y="170" width="400" height="76" rx="12" fill="' . NAVY . '"/><rect x="418" y="196" width="76" height="12" rx="6" fill="' . ORANGE . '"/><rect x="418" y="216" width="140" height="7" rx="3" fill="#fff" opacity=".4"/>';
    $b .= '<rect x="400" y="290" width="380" height="170" rx="16" fill="#cde0cb"/><rect x="400" y="290" width="380" height="170" rx="16" fill="none" stroke="#7e957c" stroke-width="4"/>';
    $b .= '<text x="740" y="400" text-anchor="end" font-family="Courier New, monospace" font-size="96" font-weight="700" fill="#243b2c" letter-spacing="4">0284.6</text><text x="760" y="440" text-anchor="end" font-family="Courier New, monospace" font-size="30" fill="#243b2c">kWh</text>';
    $b .= '<rect x="400" y="500" width="380" height="8" rx="4" fill="#bccbd8"/>';
    foreach ([0, 1, 2] as $i) $b .= '<circle cx="' . fmt(440 + $i * 56) . '" cy="570" r="14" fill="' . ($i == 1 ? ORANGE : '#9db1c1') . '"/>';
    $b .= '<rect x="640" y="548" width="140" height="44" rx="22" fill="' . NAVY . '"/><rect x="662" y="566" width="60" height="8" rx="4" fill="#fff" opacity=".6"/>';
    foreach ([0, 1, 2, 3] as $i) $b .= '<rect x="' . fmt(420 + $i * 94) . '" y="760" width="56" height="52" rx="8" fill="url(#metv)"/>';
    return svg($W, $H, $defs, $b);
}
function prod_breakers($rows, $navy = false) {
    $W = 1200; $H = 900; [$defs, $b] = prod_bg($W, $H);
    $b .= floor_shadow(600, 820, 430, 28);
    $defs .= lg('enc', 0, 0, 0, 1, [[0, '#f4f7fa'], [1, '#c4d2de']]);
    $ey = 190; $eh = $rows > 1 ? 520 : 400;
    $b .= '<rect x="196" y="' . ($ey + 14) . '" width="820" height="' . $eh . '" rx="26" fill="#07203a" opacity=".12"/><rect x="180" y="' . $ey . '" width="840" height="' . $eh . '" rx="26" fill="url(#enc)" stroke="#a9bccb" stroke-width="2.4"/>';
    $b .= '<rect x="212" y="' . ($ey + 32) . '" width="776" height="' . ($eh - 64) . '" rx="14" fill="#e6edf3" stroke="#b5c6d4" stroke-width="1.6"/>';
    $n = 10;
    for ($r = 0; $r < $rows; $r++) {
        $ry = $ey + 90 + $r * 220;
        $b .= '<rect x="232" y="' . ($ry + 70) . '" width="736" height="14" rx="3" fill="#8da3b5"/><rect x="232" y="' . ($ry - 26) . '" width="736" height="10" rx="3" fill="#9db1c1" opacity=".6"/>';
        for ($i = 0; $i < $n; $i++) {
            $x = 244 + $i * 72; $col = $navy ? NAVY : '#f9fbfc'; $on = ($i + $r) % 3 != 0;
            $b .= '<rect x="' . $x . '" y="' . $ry . '" width="60" height="150" rx="6" fill="' . $col . '" stroke="' . ($navy ? '#0a2a47' : '#aebfcd') . '" stroke-width="1.6"/>';
            $b .= '<rect x="' . ($x + 16) . '" y="' . ($ry + ($on ? 26 : 60)) . '" width="28" height="44" rx="5" fill="' . ($on ? ORANGE : '#6f8aa0') . '"/>';
            $b .= '<rect x="' . ($x + 10) . '" y="' . ($ry + 112) . '" width="40" height="8" rx="4" fill="' . ($navy ? '#ffffff' : '#9db1c1') . '" opacity=".5"/>';
            $wc = ['#a3262c', '#161f28', '#2b5f8f'][($i + $r) % 3];
            $b .= '<path d="M' . ($x + 30) . ' ' . ($ry) . 'V' . ($ey + 34) . '" stroke="' . $wc . '" stroke-width="6" opacity=".9"/>';
        }
    }
    return svg($W, $H, $defs, $b);
}
function macro_cells($seed = 5) {
    $W = 1600; $H = 1000; mt_srand($seed);
    $defs = lg('sky', 0, 0, 0, 1, [[0, '#0a2540'], [1, '#17517f']]);
    $q = [[-200, 120], [1800, -140], [1900, 1000], [-300, 1200]];
    $defs .= lg('cellg', 0, 0, 1, 1, [[0, '#2e7ab0'], [0.5, '#17517f'], [1, '#0a2a47']]);
    $defs .= rg('sun', 1250, 230, 700, [[0, WARM, 0.75], [0.3, WARM, 0.25], [1, WARM, 0]]);
    $b = '<rect width="' . $W . '" height="' . $H . '" fill="url(#sky)"/>' . poly($q, 'fill="url(#cellg)"');
    $cols = 9; $rows = 6; $d = '';
    for ($i = 0; $i <= $cols; $i++) { $a = bil($q, $i / $cols, 0); $c = bil($q, $i / $cols, 1); $d .= 'M' . fmt($a[0]) . ' ' . fmt($a[1]) . 'L' . fmt($c[0]) . ' ' . fmt($c[1]); }
    for ($j = 0; $j <= $rows; $j++) { $a = bil($q, 0, $j / $rows); $c = bil($q, 1, $j / $rows); $d .= 'M' . fmt($a[0]) . ' ' . fmt($a[1]) . 'L' . fmt($c[0]) . ' ' . fmt($c[1]); }
    $b .= '<path d="' . $d . '" stroke="#b9d9f2" stroke-width="5" opacity=".5" fill="none"/>';
    $d = ''; for ($i = 0; $i < $cols; $i++) foreach ([0.25, 0.5, 0.75] as $t) { $a = bil($q, ($i + $t) / $cols, 0); $c = bil($q, ($i + $t) / $cols, 1); $d .= 'M' . fmt($a[0]) . ' ' . fmt($a[1]) . 'L' . fmt($c[0]) . ' ' . fmt($c[1]); }
    $b .= '<path d="' . $d . '" stroke="#b9d9f2" stroke-width="1.6" opacity=".22" fill="none"/><rect width="' . $W . '" height="' . $H . '" fill="url(#sun)"/>';
    $defs .= rg('vig', 800, 500, 1000, [[0.5, '#06182a', 0], [1, '#06182a', 0.5]]);
    $b .= '<rect width="' . $W . '" height="' . $H . '" fill="url(#vig)"/>';
    return svg($W, $H, $defs, $b);
}

/* ============================================================ RENDER ALL */
$golden = [[0, '#0a2540'], [0.45, '#2d6a96'], [0.82, '#f1c58b'], [1, '#f7d8a8']];
$dayfarm = [[0, '#3f86b8'], [0.55, '#9cc7e2'], [1, '#e9f0ee']];
$dusk = [[0, '#0b1f3a'], [0.5, '#3a5f8f'], [0.85, '#e9a56f'], [1, '#f4c68e']];
$cool = [[0, '#1b4d79'], [0.6, '#6fa6c9'], [1, '#d6e7f0']];

// hero + banners + generic scenes
save('hero-solar-farm', scene_farm(1920, 1080, ['seed' => 1, 'sky' => $golden, 'rows' => 15, 'tile' => 128, 'sunx' => 0.72, 'sunh' => 0.07, 'tower' => [0.12, 0.3]]));
save('banner-farm-day', scene_farm(1920, 900, ['seed' => 2, 'sky' => $dayfarm, 'sun' => '#fff1cf', 'sunx' => 0.28, 'sunh' => 0.2, 'sunr' => 0.04, 'rows' => 13, 'tile' => 118, 'ground' => '#254b62', 'cloud' => '#ffffff', 'cloudop' => 0.7, 'vig' => 0.3]));
save('banner-farm-dusk', scene_farm(1920, 900, ['seed' => 3, 'sky' => $dusk, 'sunx' => 0.2, 'sunh' => 0.06, 'rows' => 14, 'tile' => 124, 'cx' => 0.4]));
save('banner-building', scene_building(1920, 900, ['seed' => 6, 'sunx' => 0.82]));
save('cta-bg', scene_farm(1920, 900, ['seed' => 9, 'sky' => $dusk, 'sunx' => 0.82, 'sunh' => 0.05, 'rows' => 14, 'tile' => 126, 'tower' => [0.2, 0.3], 'vig' => 0.5]));

// about
save('about-rooftop', scene_building(1200, 1400, ['seed' => 10, 'bx' => 0.1, 'bw' => 0.6, 'dx' => 0.26, 'dy' => 0.16, 'fy' => 0.6, 'fh' => 0.2, 'cols' => 10, 'rows' => 4, 'sunx' => 0.2]));
save('about-farm', scene_farm(1000, 1200, ['seed' => 11, 'sky' => $cool, 'sun' => '#fff0cf', 'sunx' => 0.3, 'sunh' => 0.18, 'sunr' => 0.035, 'rows' => 12, 'tile' => 110, 'ground' => '#1c4562', 'hy' => 0.5]));
save('about-engineering', scene_farm(1200, 1200, ['seed' => 12, 'sky' => $golden, 'sunx' => 0.6, 'rows' => 11, 'tile' => 130, 'hy' => 0.5, 'workers' => 2, 'tower' => [0.82, 0.28]]));

// services
save('service-solar-pv', macro_cells(5));
save('service-epc', scene_farm(1600, 1000, ['seed' => 21, 'sky' => $golden, 'sunx' => 0.78, 'rows' => 12, 'tile' => 126, 'workers' => 2, 'tower' => [0.55, 0.32]]));
save('service-on-grid', scene_building(1600, 1000, ['seed' => 22, 'tower' => true, 'sunx' => 0.15]));
save('service-off-grid', scene_offgrid(1600, 1000));
save('service-hybrid', scene_building(1600, 1000, ['seed' => 24, 'battery' => true, 'sky' => [[0, '#2f6fa0'], [0.6, '#f0c590'], [1, '#f7e0b9']], 'sunx' => 0.78, 'bx' => 0.08, 'bw' => 0.5]));
save('service-storage', scene_battery(1600, 1000, ['seed' => 25]));
save('service-consulting', scene_blueprint(1600, 1000, 3));
save('service-maintenance', scene_farm(1600, 1000, ['seed' => 27, 'sky' => $dayfarm, 'sun' => '#fff1cf', 'sunx' => 0.62, 'sunh' => 0.15, 'rows' => 11, 'tile' => 120, 'workers' => 2, 'ground' => '#24475f', 'vig' => 0.3]));

// products
save('product-panel-mono', prod_panel('mono'));
save('product-panel-bifacial', prod_panel('bifacial'));
save('product-inverter-string', prod_inverter('string'));
save('product-inverter-hybrid', prod_inverter('hybrid'));
save('product-battery-rack', prod_rack());
save('product-battery-home', prod_wallbattery());
save('product-mounting', prod_mounting());
save('product-ev-charger-ac', prod_evcharger('ac'));
save('product-ev-charger-dc', prod_evcharger('dc'));
save('product-cables', prod_cables());
save('product-monitoring', prod_monitor());
save('product-meter', prod_meter());
save('product-combiner', prod_breakers(1, false));
save('product-distribution', prod_breakers(2, true));

// portfolio covers + gallery
save('project-1', scene_building(1600, 1100, ['seed' => 31, 'bx' => 0.1, 'bw' => 0.55, 'cols' => 16, 'rows' => 5, 'sunx' => 0.85]));
save('project-2', scene_farm(1600, 1100, ['seed' => 32, 'sky' => $golden, 'sunx' => 0.3, 'rows' => 15, 'tile' => 112, 'cx' => 0.45]));
save('project-3', scene_offgrid(1600, 1100));
save('project-4', scene_building(1200, 1500, ['seed' => 34, 'bx' => 0.14, 'bw' => 0.5, 'fh' => 0.16, 'cols' => 8, 'rows' => 3, 'sky' => [[0, '#4a8fc2'], [0.6, '#bcdcec'], [1, '#f9eed8']]]));
save('project-5', scene_battery(1600, 1100, ['seed' => 35, 'units' => 3]));
save('project-6', scene_farm(1600, 1100, ['seed' => 36, 'sky' => $dayfarm, 'sun' => '#fff1cf', 'sunx' => 0.55, 'sunh' => 0.19, 'rows' => 13, 'tile' => 116, 'tower' => [0.78, 0.3], 'ground' => '#254b62']));
save('project-gallery-1', scene_farm(1600, 1000, ['seed' => 41, 'sky' => $dusk, 'sunx' => 0.5, 'rows' => 13, 'tile' => 120]));
save('project-gallery-2', macro_cells(8));
save('project-gallery-3', scene_building(1600, 1000, ['seed' => 43, 'sunx' => 0.5, 'dx' => 0.22]));
save('project-gallery-4', scene_farm(1600, 1000, ['seed' => 44, 'sky' => $cool, 'sun' => '#fff0cf', 'sunx' => 0.4, 'sunh' => 0.16, 'rows' => 12, 'tile' => 110, 'workers' => 1]));

// blog
save('blog-1', scene_building(1600, 1000, ['seed' => 51, 'sunx' => 0.7, 'tower' => true]));
save('blog-2', scene_farm(1600, 1000, ['seed' => 52, 'sky' => $golden, 'sunx' => 0.2, 'workers' => 2, 'rows' => 12, 'tile' => 126]));
save('blog-3', scene_battery(1600, 1000, ['seed' => 53, 'units' => 2]));
save('blog-4', scene_farm(1600, 1000, ['seed' => 54, 'sky' => $dayfarm, 'sun' => '#fff1cf', 'sunx' => 0.7, 'sunh' => 0.18, 'rows' => 11, 'tile' => 116, 'workers' => 2, 'ground' => '#24475f', 'vig' => 0.3]));
save('blog-5', scene_blueprint(1600, 1000, 7));
save('blog-6', scene_farm(1600, 1000, ['seed' => 56, 'sky' => $dusk, 'sunx' => 0.4, 'rows' => 14, 'tile' => 122, 'tower' => [0.7, 0.3]]));
echo "done\n";
