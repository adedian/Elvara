<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/admin_ui.php';
require_admin();

/** Editable sections of the "Tentang Kami" content. type: richtext | text (plain) */
$sections = [
    'about_overview' => ['label' => 'Ringkasan Perusahaan', 'help' => 'Bagian pembuka halaman Tentang Kami.', 'content' => 'richtext', 'subtitle' => 'Label kecil (eyebrow)', 'image' => 'Gambar Utama', 'image_secondary' => 'Gambar Pendukung', 'items' => null],
    'vision' => ['label' => 'Visi', 'help' => 'Satu paragraf pernyataan visi.', 'content' => 'text', 'subtitle' => null, 'image' => null, 'image_secondary' => null, 'items' => null],
    'mission' => ['label' => 'Misi', 'help' => 'Satu butir misi per baris: Judul | Penjelasan', 'content' => null, 'subtitle' => null, 'image' => null, 'image_secondary' => null, 'items' => ['hint' => 'Format per baris: Judul | Penjelasan singkat', 'cols' => 2]],
    'core_values' => ['label' => 'Nilai-Nilai Inti', 'help' => 'Nilai perusahaan yang tampil sebagai kartu.', 'content' => 'text', 'subtitle' => 'Label kecil (eyebrow)', 'image' => null, 'image_secondary' => null, 'items' => ['hint' => 'Format per baris: Judul | Penjelasan | ikon (' . '%ICONS%' . ')', 'cols' => 3]],
    'commitment' => ['label' => 'Komitmen', 'help' => 'Komitmen perusahaan dalam setiap proyek.', 'content' => 'richtext', 'subtitle' => 'Label kecil (eyebrow)', 'image' => 'Gambar Latar', 'image_secondary' => null, 'items' => ['hint' => 'Format per baris: Judul | Penjelasan | ikon', 'cols' => 3]],
    'why_elvara' => ['label' => 'Mengapa Elvara', 'help' => 'Alasan memilih Elvara (tampil di beranda & halaman Tentang).', 'content' => 'text', 'subtitle' => 'Label kecil (eyebrow)', 'image' => 'Gambar', 'image_secondary' => null, 'items' => ['hint' => 'Format per baris: Judul | Penjelasan | ikon', 'cols' => 3]],
    'home_intro' => ['label' => 'Intro Beranda', 'help' => 'Bagian pengantar perusahaan di halaman beranda.', 'content' => 'richtext', 'subtitle' => 'Label kecil (eyebrow)', 'image' => 'Gambar Utama', 'image_secondary' => 'Gambar Pendukung', 'items' => ['hint' => 'Format per baris: Judul | Penjelasan | ikon', 'cols' => 3]],
    'stats' => ['label' => 'Statistik', 'help' => 'Angka ringkas perusahaan yang tampil di beranda (counter animasi).', 'content' => null, 'subtitle' => 'Label kecil (eyebrow)', 'image' => null, 'image_secondary' => null, 'items' => ['hint' => 'Format per baris: Label | Angka | Satuan (mis. "Total Project | 120 | +")', 'cols' => 3]],
];
$current = (string)($_GET['section'] ?? 'about_overview');
if (!isset($sections[$current])) {
    $current = 'about_overview';
}
$def = $sections[$current];
$iconHint = implode(', ', icon_choices());

$row = db_one('SELECT * FROM company_profile WHERE section_key = ?', [$current]) ?: ['title' => '', 'subtitle' => '', 'content' => '', 'image' => '', 'image_secondary' => '', 'items' => ''];
$errors = [];

if (is_post()) {
    $uploaded = [];
    $obsolete = [];
    $data = [
        'title' => mb_substr(trim((string)($_POST['title'] ?? '')), 0, 255) ?: null,
        'subtitle' => $def['subtitle'] ? (mb_substr(trim((string)($_POST['subtitle'] ?? '')), 0, 400) ?: null) : ($row['subtitle'] ?: null),
        'content' => $def['content'] === 'richtext' ? sanitize_html((string)($_POST['content'] ?? '')) : ($def['content'] === 'text' ? trim((string)($_POST['content'] ?? '')) : ($row['content'] ?: null)),
        'items' => $def['items'] ? trim((string)($_POST['items'] ?? '')) : ($row['items'] ?: null),
        'image' => $row['image'] ?: null,
        'image_secondary' => $row['image_secondary'] ?: null,
    ];
    try {
        if ($def['image']) {
            $data['image'] = admin_image_value('image', (string)$row['image'], 'about', $uploaded, $obsolete);
        }
        if ($def['image_secondary']) {
            $data['image_secondary'] = admin_image_value('image_secondary', (string)$row['image_secondary'], 'about', $uploaded, $obsolete);
        }
    } catch (RuntimeException $e) {
        $errors[] = $e->getMessage();
    }
    if (!$errors && $data['title'] === null) {
        $errors[] = 'Judul wajib diisi.';
    }
    if ($errors) {
        foreach ($uploaded as $p) {
            delete_media($p);
        }
        $row = $data + $row;
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            db_exec(
                'INSERT INTO company_profile (section_key, title, subtitle, content, image, image_secondary, items) VALUES (:k, :title, :subtitle, :content, :image, :image_secondary, :items)
                 ON DUPLICATE KEY UPDATE title = VALUES(title), subtitle = VALUES(subtitle), content = VALUES(content), image = VALUES(image), image_secondary = VALUES(image_secondary), items = VALUES(items)',
                ['k' => $current] + $data
            );
            if ($current === 'stats') {
                setting_set('stats_is_placeholder', isset($_POST['stats_is_placeholder']) ? '1' : '0', 'home');
            }
            $pdo->commit();
            foreach ($obsolete as $p) {
                delete_media($p);
            }
            flash('success', 'Bagian “' . $def['label'] . '” berhasil disimpan.');
            redirect(url('admin/about.php?section=' . $current));
        } catch (Throwable $e) {
            $pdo->rollBack();
            foreach ($uploaded as $p) {
                delete_media($p);
            }
            error_log('[Elvara] about save: ' . $e->getMessage());
            $errors[] = 'Gagal menyimpan. Silakan coba lagi.';
            $row = $data + $row;
        }
    }
}

admin_header('Tentang Kami', 'about', ['crumb' => 'Konten perusahaan']);
admin_errors_summary($errors);
?>
<div class="tabs" role="tablist">
  <?php foreach ($sections as $k => $s): ?><a class="<?= $k === $current ? 'on' : '' ?>" href="<?= e(url('admin/about.php?section=' . $k)) ?>"><?= e($s['label']) ?></a><?php endforeach; ?>
</div>
<form method="post" enctype="multipart/form-data" action="<?= e(url('admin/about.php?section=' . $current)) ?>" novalidate>
  <?= csrf_field() ?>
  <section class="card" style="max-width:920px">
    <h2 class="card__title"><?= e($def['label']) ?> <small><?= e($def['help']) ?></small></h2>
    <div class="field"><label for="title">Judul <span class="req">*</span></label><input type="text" id="title" name="title" value="<?= e((string)$row['title']) ?>" maxlength="255"></div>
    <?php if ($def['subtitle']): ?><div class="field"><label for="subtitle"><?= e($def['subtitle']) ?></label><input type="text" id="subtitle" name="subtitle" value="<?= e((string)$row['subtitle']) ?>" maxlength="400"></div><?php endif; ?>
    <?php if ($def['content'] === 'richtext'): ?><div class="field"><label for="content">Isi</label><textarea class="js-rte" id="content" name="content" rows="10"><?= e((string)$row['content']) ?></textarea></div>
    <?php elseif ($def['content'] === 'text'): ?><div class="field"><label for="content">Isi</label><textarea id="content" name="content" rows="4"><?= e((string)$row['content']) ?></textarea></div><?php endif; ?>
    <?php if ($def['items']): ?><div class="field"><label for="items">Daftar Butir</label><textarea id="items" name="items" rows="9" style="font-family:ui-monospace,Consolas,monospace;font-size:.85rem"><?= e((string)$row['items']) ?></textarea>
      <div class="hint"><?= e(str_replace('%ICONS%', $iconHint, $def['items']['hint'])) ?></div></div><?php endif; ?>
    <?php if ($current === 'stats'): ?>
      <div class="field field--row"><div><label for="stats_is_placeholder">Tandai angka sebagai data contoh</label><div class="hint">Jika aktif, website menampilkan catatan bahwa angka belum final. Matikan setelah diisi data asli.</div></div>
        <span class="switch"><input type="checkbox" id="stats_is_placeholder" name="stats_is_placeholder" value="1"<?= setting('stats_is_placeholder', '1') === '1' ? ' checked' : '' ?>><i></i></span></div>
    <?php endif; ?>
    <?php if ($def['image'] || $def['image_secondary']): ?>
      <div class="two">
        <?php if ($def['image']) admin_image_input('image', $def['image'], (string)$row['image']); ?>
        <?php if ($def['image_secondary']) admin_image_input('image_secondary', $def['image_secondary'], (string)$row['image_secondary']); ?>
      </div>
    <?php endif; ?>
  </section>
  <div class="form-actions"><button class="btn btn--primary" type="submit"><?= icon('check') ?> Simpan Perubahan</button></div>
</form>
<?php admin_footer();
