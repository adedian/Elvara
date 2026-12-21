<?php
page_meta(['title' => 'Halaman tidak ditemukan', 'nav' => '', 'nav_solid' => false, 'noindex' => true]);
require ELVARA_ROOT . '/includes/header.php';
?>
<section class="nf">
  <div>
    <h1>4<span>0</span>4</h1>
    <p>Halaman yang Anda cari tidak ditemukan atau sudah dipindahkan. Mari kembali ke jalur yang benar.</p>
    <a class="btn btn--primary" href="<?= e(url()) ?>">Kembali ke Beranda <?= icon('arrow-right', '', 18) ?></a>
  </div>
</section>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
