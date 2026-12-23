<?php
/**
 * Jinko Solar modules for the seed data. Specifications come from the official Jinko datasheets (Dec 2026).
 * [name, bifacial?, short description, highlights, [power, efficiency, cells, dimensions, weight, glass, load, fuse, temp. coefficient, bifaciality, product warranty, extra lines], datasheet file on Jinko's CDN]
 */
$U = 'https://jinkosolarcdn.shwebspace.com/uploads/';

$featured = ['Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W', 'Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W']; // shown on the home page

return array_map(function ($p) use ($U, $featured) {
    [$power, $eff, $cells, $size, $weight, $glass, $load, $fuse, $temp, $bif, $warranty, $extra] = $p[4];
    $specs = "Merek | Jinko Solar\nTipe | " . ($p[1] ? 'Bifacial' : 'Monofacial') . ", N-type monokristalin\nDaya | $power Wp\nEfisiensi modul | $eff%\nJumlah sel | $cells\nDimensi | $size mm\nBerat | $weight kg\nKaca | $glass\n"
        . ($load ? "Beban statis maks. | $load\n" : '') . "Tegangan sistem maks. | " . ($p[1] || str_contains($glass, '/') ? '1500 V DC' : '1000 / 1500 V DC') . "\nSekring seri maks. | $fuse A\nKoefisien suhu Pmax | $temp%/°C"
        . ($bif ? "\nBifasialitas | $bif ± 5%" : '') . ($extra ? "\n$extra" : '') . "\nGaransi | $warranty";
    return ['category' => 'solar-panel', 'name' => $p[0], 'featured' => in_array($p[0], $featured, true), 'image' => $p[1] ? 'product-panel-bifacial' : 'product-panel-mono', 'short' => $p[2], 'points' => $p[3], 'specs' => $specs, 'datasheet' => str_starts_with($p[5], 'https://') ? $p[5] : $U . $p[5]];
}, [
    /* ---- Tiger Neo 5.0 and 3.0 */
    ['Jinko Tiger Neo 5.0 48HL6M-DB 485–510 W', false, 'Panel surya serba hitam 485–510 Wp dengan efisiensi hingga 25,52%, cocok untuk atap rumah yang luasnya terbatas.',
        ['Permukaan depan tanpa busbar, tampil hitam merata di atap', 'Koefisien suhu -0,24%/°C, daya lebih terjaga saat panas', 'Ringan untuk panel kaca ganda, hanya 22 kg'],
        ['485–510', '24,27–25,52', '96 (48 × 2)', '1762 × 1134 × 30', '22', '1,6 mm / 1,6 mm', null, 30, '-0,24', null, 'Penggantian gratis bila daya di bawah 70% (syarat Jinko berlaku)', ''], '6ad6f88a/JKM485-510T-48HL6M-DB-EN.pdf'],
    ['Jinko Tiger Neo 3.0 66QL6-BDV 650–670 W', true, 'Panel surya bifacial 650–670 Wp untuk proyek komersial dan utilitas, dengan bifasialitas 85%.',
        ['Menghasilkan energi dari sisi depan dan belakang', 'Koefisien suhu -0,26%/°C', 'Kinerja baik pada cahaya rendah'],
        ['650–670', '24,06–24,80', '264 (66 × 4)', '2382 × 1134 × 30', '32,5', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,26', 85, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM650-670N-66QL6-BDV-F4-EN.pdf'],
    ['Jinko Tiger Neo 3.0 Anti-Dust 66QL6-BDV-L 645–670 W', true, 'Panel surya bifacial 645–670 Wp untuk lokasi berdebu, dengan rangka khusus dan kaca yang lebih mudah bersih.',
        ['Rangka dan kaca dirancang mengurangi penumpukan debu', 'Bifasialitas 85%', 'Koefisien suhu -0,26%/°C'],
        ['645–670', '23,88–24,80', '264 (66 × 4)', '2382 × 1134 × 30', '32,5', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,26', 85, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM645-670N-66QL6-BDV-L-AntiDust-F1-EN.pdf'],
    ['Jinko Tiger Neo 3.0 Anti-Glare 66QL6-BDV 645–665 W', true, 'Panel surya bifacial 645–665 Wp dengan kaca antisilau untuk lokasi yang peka terhadap pantulan cahaya, seperti area bandara.',
        ['Kaca depan antisilau', 'Bifasialitas 85%', 'Koefisien suhu -0,26%/°C'],
        ['645–665', '23,88–24,62', '264 (66 × 4)', '2382 × 1134 × 30', '32,5', '2,0 mm antisilau / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,26', 85, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM645-665N-66QL6-BDV-AntiGlare-F1-EN.pdf'],
    ['Jinko Tiger Neo 3.0 Safety King 66QL6-BDX 645–670 W', true, 'Panel surya bifacial 645–670 Wp dengan ketahanan api Kelas A dan kaca lebih tebal, untuk atap komersial dan industri.',
        ['Ketahanan api Kelas A', 'Beban statis hingga 7000 Pa di sisi depan', 'Lolos uji hujan es hingga diameter 55 mm (sudut uji tertentu)'],
        ['645–670', '23,88–24,80', '264 (66 × 4)', '2382 × 1134 × 30', '40,5', '2,5 mm / 2,5 mm', '7000 Pa depan / 5000 Pa belakang', 35, '-0,26', 85, 'Produk 12 tahun, daya linear 30 tahun', 'Kelas ketahanan api | Kelas A (IEC)'], '6b29e482/JKM645-670N-66QL6-BDX-SafetyKing-F4-EN.pdf'],
    ['Jinko Tiger Neo 3.0 AIDC 66QL6-BDX 650–680 W', true, 'Panel surya bifacial 650–680 Wp yang dirancang untuk pusat data, dengan ketahanan api Kelas A.',
        ['Efisiensi hingga 25,17%', 'Ketahanan api Kelas A', 'Dirancang untuk standar hujan es IEC 45 mm'],
        ['650–680', '24,06–25,17', '264 (66 × 4)', '2382 × 1134 × 30', '40,5', '2,5 mm / 2,5 mm', '7000 Pa depan / 5000 Pa belakang', 35, '-0,26', 85, 'Produk 12 tahun, daya linear 30 tahun', 'Kelas ketahanan api | Kelas A (IEC)'], 'JKM650-680N-66QL6-BDX-AIDC-EN.pdf'],
    ['Jinko Tiger Neo 3.0 54QL6-DV 525–545 W', false, 'Panel surya kaca ganda 525–545 Wp berangka hitam untuk atap rumah dan bangunan usaha.',
        ['Efisiensi hingga 24,27%', 'Koefisien suhu -0,26%/°C', 'Garansi produk 15 tahun'],
        ['525–545', '23,38–24,27', '216 (54 × 4)', '1980 × 1134 × 30', '27,5', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 30, '-0,26', null, 'Produk 15 tahun, daya linear 30 tahun', ''], 'JKM525-545N-54QL6-DV-F1-EN.pdf'],
    /* ---- Tiger Neo, large formats */
    ['Jinko Tiger Neo 66HL5-BDV 710–735 W', true, 'Panel surya bifacial 710–735 Wp berukuran besar untuk pembangkit skala utilitas.',
        ['Daya per panel paling besar di jajaran Tiger Neo', 'Menghasilkan energi dari sisi depan dan belakang', 'Teknologi sel N-type TOPCon'],
        ['710–735', '22,86–23,66', '132 (66 × 2)', '2384 × 1303 × 33', '37,5', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,29', 80, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM710-735N-66HL5-BDV-Z6-EN.pdf'],
    ['Jinko Tiger Neo 78HL4-BDV 625–650 W', true, 'Panel surya bifacial 625–650 Wp dengan 156 sel untuk pembangkit di lahan terbuka.',
        ['Menghasilkan energi dari sisi depan dan belakang', 'Teknologi sel N-type TOPCon', 'Kaca ganda 2,0 mm'],
        ['625–650', '22,36–23,25', '156 (78 × 2)', '2465 × 1134 × 30', '34', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 30, '-0,29', 80, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM625-650N-78HL4-BDV-F10-EN.pdf'],
    ['Jinko Tiger Neo 66HL4M-BDV 625–650 W', true, 'Panel surya bifacial 625–650 Wp untuk atap industri dan pembangkit di lahan terbuka.',
        ['Efisiensi hingga 24,1%', 'Menghasilkan energi dari sisi depan dan belakang', 'Kaca ganda 2,0 mm'],
        ['625–650', '23,1–24,1', '132 (66 × 2)', '2382 × 1134 × 30', '32,4', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,29', 80, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM625-650N-66HL4M-BDV-Z4C3-EN.pdf'],
    ['Jinko Tiger Neo 66HL4M-BDV 605–630 W', true, 'Panel surya bifacial 605–630 Wp untuk proyek komersial, industri, dan utilitas.',
        ['Menghasilkan energi dari sisi depan dan belakang', 'Teknologi sel N-type TOPCon', 'Kaca ganda 2,0 mm'],
        ['605–630', '22,40–23,32', '132 (66 × 2)', '2382 × 1134 × 30', '32,4', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,29', 80, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM605-630N-66HL4M-BDV-F6-EN.pdf'],
    ['Jinko Tiger Neo 66HL4M-V 610–635 W', false, 'Panel surya monofacial 610–635 Wp untuk atap komersial dan industri.',
        ['Efisiensi hingga 23,51%', 'Lebih ringan dari versi kaca ganda, 28,2 kg', 'Teknologi sel N-type TOPCon'],
        ['610–635', '22,58–23,51', '132 (66 × 2)', '2382 × 1134 × 35', '28,2', '3,2 mm (depan)', '5400 Pa depan / 2400 Pa belakang', 30, '-0,29', null, 'Produk 12 tahun, daya linear 30 tahun', ''], 'https://www.jinkosolar.com/uploads/JKM610-635N-66HL4M-(V)-F2-EN.pdf'],
    ['Jinko Tiger Neo 72HL4-V 580–605 W', false, 'Panel surya monofacial 580–605 Wp dengan 144 sel untuk atap komersial dan industri.',
        ['Efisiensi hingga 23,42%', 'Berat 27 kg, memudahkan pemasangan di atap', 'Teknologi sel N-type TOPCon'],
        ['580–605', '22,45–23,42', '144 (72 × 2)', '2278 × 1134 × 30', '27', '3,2 mm (depan)', '5400 Pa depan / 2400 Pa belakang', 25, '-0,29', null, 'Produk 12 tahun, daya linear 30 tahun', ''], 'JKM580-605N-72HL4-(V)-F8-EN.pdf'],
    /* ---- Tiger Neo, compact formats */
    ['Jinko Tiger Neo 54HL4M-BDV 495–520 W', true, 'Panel surya bifacial 495–520 Wp berukuran ringkas untuk atap rumah dan bangunan usaha.',
        ['Menghasilkan energi dari sisi depan dan belakang', 'Kaca ganda 2,0 mm', 'Garansi produk 15 tahun'],
        ['495–520', '22,26–23,38', '108 (54 × 2)', '1961 × 1134 × 30', '27', '2,0 mm / 2,0 mm', '5400 Pa depan / 2400 Pa belakang', 35, '-0,29', 80, 'Produk 15 tahun, daya linear 30 tahun', ''], 'JKM495-520N-54HL4M-BDV-F2-EN.pdf'],
    ['Jinko Tiger Neo 48HL4M-BDV 445–470 W', true, 'Panel surya bifacial 445–470 Wp berukuran ringkas untuk atap rumah, kanopi, dan carport.',
        ['Menghasilkan energi dari sisi depan dan belakang', 'Beban statis hingga 6000 Pa di sisi depan', 'Garansi produk 15 tahun'],
        ['445–470', '22,27–23,52', '96 (48 × 2)', '1762 × 1134 × 30', '24', '2,0 mm / 2,0 mm', '6000 Pa depan / 4000 Pa belakang', 35, '-0,29', 80, 'Produk 15 tahun, daya linear 30 tahun', ''], 'JKM445-470N-48HL4M-BDV-Z2-EN.pdf'],
    ['Jinko Tiger Neo 48HL4M-DV 450–475 W', false, 'Panel surya kaca ganda 450–475 Wp berukuran ringkas untuk atap rumah.',
        ['Efisiensi hingga 23,77%', 'Tahan kabut garam dan amonia', 'Beban statis hingga 6000 Pa di sisi depan'],
        ['450–475', '22,52–23,77', '96 (48 × 2)', '1762 × 1134 × 30', '24', '2,0 mm / 2,0 mm', '6000 Pa depan / 4000 Pa belakang', 30, '-0,29', null, 'Produk 15 tahun, daya linear 30 tahun', ''], '69a16bfd/JKM450-475N-48HL4M-DV-Z4-EN.pdf'],
    ['Jinko Tiger Neo 48HL4M-DB 450–475 W', false, 'Panel surya serba hitam 450–475 Wp dengan garansi produk 25 tahun untuk atap rumah.',
        ['Tampilan serba hitam', 'Garansi produk 25 tahun', 'Tahan kabut garam dan amonia'],
        ['450–475', '22,52–23,77', '96 (48 × 2)', '1762 × 1134 × 30', '24', '2,0 mm / 2,0 mm', '6000 Pa depan / 4000 Pa belakang', 30, '-0,29', null, 'Produk 25 tahun, daya linear 30 tahun', ''], '69a16c17/JKM450-475N-48HL4M-DB-Z3-EN.pdf'],
]);
