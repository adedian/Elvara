<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/admin_ui.php';
require_admin();

$counts = [
    ['Layanan', (int)db_val('SELECT COUNT(*) FROM services'), 'admin/services/index.php', 'sun'],
    ['Produk', (int)db_val('SELECT COUNT(*) FROM products'), 'admin/products/index.php', 'box'],
    ['Portfolio', (int)db_val('SELECT COUNT(*) FROM portfolios'), 'admin/portfolio/index.php', 'layers'],
    ['Artikel Blog', (int)db_val('SELECT COUNT(*) FROM blog_posts'), 'admin/blog/index.php', 'clipboard'],
    ['Pesan Masuk', (int)db_val('SELECT COUNT(*) FROM contact_messages'), 'admin/messages.php', 'mail'],
    ['Belum Dibaca', (int)db_val('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0'), 'admin/messages.php?filter=unread', 'message'],
];
$latest = db_all('SELECT id, name, subject, is_read, created_at FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT 6');
$drafts = (int)db_val("SELECT COUNT(*) FROM blog_posts WHERE status = 'draft'");
$dummy = (int)db_val('SELECT (SELECT COUNT(*) FROM services WHERE is_dummy=1) + (SELECT COUNT(*) FROM products WHERE is_dummy=1) + (SELECT COUNT(*) FROM portfolios WHERE is_dummy=1) + (SELECT COUNT(*) FROM blog_posts WHERE is_dummy=1)');
$missing = [];
foreach (['address' => 'Alamat', 'email' => 'Email', 'phone' => 'Telepon', 'whatsapp' => 'WhatsApp'] as $k => $l) {
    if (setting($k) === '') {
        $missing[] = $l;
    }
}

admin_header('Dashboard', 'dashboard', ['crumb' => 'Selamat datang, ' . (admin_user()['name'] ?? 'Admin')]);
?>
<div class="stats">
  <?php foreach ($counts as [$label, $n, $href, $ico]): ?>
    <a class="stat" href="<?= e(url($href)) ?>"><span class="ico"><?= icon($ico) ?></span><div><b><?= $n ?></b><span><?= e($label) ?></span></div></a>
  <?php endforeach; ?>
</div>

<?php if ($missing): ?>
  <div class="alert alert--warn"><div><strong>Info kontak belum lengkap:</strong> <?= e(implode(', ', $missing)) ?> belum diisi. Lengkapi di <a href="<?= e(url('admin/settings.php?tab=contact')) ?>">Pengaturan Website › Kontak</a> agar tampil di website.</div></div>
<?php endif; ?>
<?php if ($dummy > 0): ?>
  <div class="alert alert--info"><div><strong><?= $dummy ?> konten masih berstatus “Contoh”</strong> (layanan, produk, portfolio, dan artikel bawaan). Ganti dengan konten asli Anda; label “Contoh” pada website dapat dimatikan di <a href="<?= e(url('admin/settings.php?tab=home')) ?>">Pengaturan Website</a>.</div></div>
<?php endif; ?>

<div class="dash-grid">
  <section class="card">
    <h2 class="card__title">Pesan Terbaru <a class="btn btn--ghost btn--sm" style="margin-left:auto" href="<?= e(url('admin/messages.php')) ?>">Lihat semua</a></h2>
    <?php if (!$latest): ?><p class="muted">Belum ada pesan masuk.</p><?php else: ?>
      <ul class="msg-list">
        <?php foreach ($latest as $m): ?>
          <li><span class="av"><?= e(mb_strtoupper(mb_substr($m['name'], 0, 1))) ?></span>
            <div><a href="<?= e(url('admin/messages.php?view=' . $m['id'])) ?>"><?= e($m['subject']) ?></a> <?= $m['is_read'] ? '' : '<span class="badge badge--new">Baru</span>' ?>
              <small><?= e($m['name']) ?> · <?= e(format_date_id($m['created_at'], true)) ?></small></div></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
  <section class="card">
    <h2 class="card__title">Aksi Cepat</h2>
    <div class="quick">
      <a href="<?= e(url('admin/blog/index.php?action=new')) ?>"><?= icon('plus') ?> Tulis Artikel</a>
      <a href="<?= e(url('admin/products/index.php?action=new')) ?>"><?= icon('plus') ?> Tambah Produk</a>
      <a href="<?= e(url('admin/portfolio/index.php?action=new')) ?>"><?= icon('plus') ?> Tambah Proyek</a>
      <a href="<?= e(url('admin/services/index.php?action=new')) ?>"><?= icon('plus') ?> Tambah Layanan</a>
      <a href="<?= e(url('admin/about.php')) ?>"><?= icon('building') ?> Edit Tentang Kami</a>
      <a href="<?= e(url('admin/settings.php')) ?>"><?= icon('sliders') ?> Pengaturan</a>
    </div>
    <?php if ($drafts): ?><p class="muted" style="margin-top:1rem"><?= $drafts ?> artikel masih berstatus draft.</p><?php endif; ?>
  </section>
</div>
<?php admin_footer();
