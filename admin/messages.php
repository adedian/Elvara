<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/admin_ui.php';
require_admin();

$base = url('admin/messages.php');
if (is_post()) {
    $op = (string)($_POST['_op'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if ($op === 'delete' && $id) {
        db_exec('DELETE FROM contact_messages WHERE id = ?', [$id]);
        flash('success', 'Pesan dihapus.');
        redirect($base);
    } elseif ($op === 'toggle' && $id) {
        db_exec('UPDATE contact_messages SET is_read = 1 - is_read WHERE id = ?', [$id]);
        redirect($_POST['back'] === 'view' ? $base . '?view=' . $id : $base);
    } elseif ($op === 'mark_all') {
        db_exec('UPDATE contact_messages SET is_read = 1 WHERE is_read = 0');
        flash('success', 'Semua pesan ditandai sudah dibaca.');
        redirect($base);
    }
    redirect($base);
}

$view = (int)($_GET['view'] ?? 0);
if ($view) {
    $m = db_one('SELECT m.*, p.name AS product_name, p.slug AS product_slug FROM contact_messages m LEFT JOIN products p ON p.id = m.product_id WHERE m.id = ?', [$view]);
    if (!$m) {
        flash('error', 'Pesan tidak ditemukan.');
        redirect($base);
    }
    if (!$m['is_read']) {
        db_exec('UPDATE contact_messages SET is_read = 1 WHERE id = ?', [$view]);
        $m['is_read'] = 1;
    }
    admin_header('Detail Pesan', 'messages', ['crumb' => 'Pesan Masuk', 'actions' => '<a class="btn btn--ghost" href="' . e($base) . '">&larr; Kembali</a>']);
    ?>
    <section class="card">
      <h2 class="card__title"><?= e($m['subject']) ?></h2>
      <dl class="msg-meta">
        <div><dt>Nama</dt><dd><?= e($m['name']) ?></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></dd></div>
        <div><dt>Telepon</dt><dd><?= $m['phone'] ? '<a href="tel:' . e(preg_replace('/[^\d+]/', '', $m['phone'])) . '">' . e($m['phone']) . '</a>' : '—' ?></dd></div>
        <div><dt>Perusahaan</dt><dd><?= e($m['company'] ?: '—') ?></dd></div>
        <div><dt>Diterima</dt><dd><?= e(format_date_id($m['created_at'])) ?>, <?= e(date('H:i', strtotime($m['created_at']))) ?></dd></div>
        <?php if ($m['product_name']): ?><div><dt>Produk terkait</dt><dd><a href="<?= e(url('produk/' . $m['product_slug'])) ?>" target="_blank" rel="noopener"><?= e($m['product_name']) ?></a></dd></div><?php endif; ?>
      </dl>
      <div class="msg-body"><?= e($m['message']) ?></div>
      <div class="form-actions">
        <a class="btn btn--primary" href="mailto:<?= e($m['email']) ?>?subject=<?= e(rawurlencode('Re: ' . $m['subject'])) ?>"><?= icon('mail') ?> Balas via Email</a>
        <form method="post" action="<?= e($base) ?>"><?= csrf_field() ?><input type="hidden" name="_op" value="toggle"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><input type="hidden" name="back" value="view"><button class="btn btn--ghost" type="submit">Tandai belum dibaca</button></form>
        <form method="post" action="<?= e($base) ?>" data-confirm="Hapus pesan ini secara permanen?"><?= csrf_field() ?><input type="hidden" name="_op" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn--danger" type="submit"><?= icon('trash') ?> Hapus</button></form>
      </div>
    </section>
    <?php
    admin_footer();
    exit;
}

$filter = ($_GET['filter'] ?? '') === 'unread' ? 'unread' : 'all';
$q = trim((string)($_GET['q'] ?? ''));
$where = [];
$params = [];
if ($filter === 'unread') {
    $where[] = 'is_read = 0';
}
if ($q !== '') {
    $where[] = '(name LIKE ? OR email LIKE ? OR subject LIKE ? OR company LIKE ?)';
    array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
}
$w = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$total = (int)db_val('SELECT COUNT(*) FROM contact_messages' . $w, $params);
$pg = paginate($total, 15, (int)($_GET['page'] ?? 1));
$rows = db_all('SELECT * FROM contact_messages' . $w . ' ORDER BY created_at DESC, id DESC LIMIT ' . $pg['per_page'] . ' OFFSET ' . $pg['offset'], $params);

admin_header('Pesan Masuk', 'messages', ['actions' => '<form method="post" action="' . e($base) . '">' . csrf_field() . '<input type="hidden" name="_op" value="mark_all"><button class="btn btn--ghost" type="submit">Tandai semua dibaca</button></form>']);
?>
<div class="toolbar">
  <div class="tabs" style="margin:0;border:0">
    <a class="<?= $filter === 'all' ? 'on' : '' ?>" href="<?= e($base) ?>">Semua</a>
    <a class="<?= $filter === 'unread' ? 'on' : '' ?>" href="<?= e($base . '?filter=unread') ?>">Belum dibaca</a>
  </div>
  <form method="get" action="<?= e($base) ?>" class="grow" style="justify-content:flex-end">
    <?php if ($filter === 'unread'): ?><input type="hidden" name="filter" value="unread"><?php endif; ?>
    <input class="in" style="width:260px" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama, email, subjek…" aria-label="Cari pesan">
    <button class="btn btn--ghost" type="submit"><?= icon('search') ?> Cari</button>
  </form>
</div>
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>Pengirim</th><th>Subjek</th><th>Diterima</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead>
  <tbody>
  <?php if (!$rows): ?><tr><td class="empty-row" colspan="5">Belum ada pesan<?= $q !== '' || $filter === 'unread' ? ' pada filter ini' : '' ?>.</td></tr><?php endif; ?>
  <?php foreach ($rows as $m): ?>
    <tr class="<?= $m['is_read'] ? '' : 'is-unread' ?>">
      <td><a class="title" href="<?= e($base . '?view=' . $m['id']) ?>"><?= e($m['name']) ?></a><div class="sub"><?= e($m['email']) ?><?= $m['company'] ? ' · ' . e($m['company']) : '' ?></div></td>
      <td><?= e(mb_strimwidth($m['subject'], 0, 60, '…')) ?><div class="sub"><?= e(mb_strimwidth($m['message'], 0, 70, '…')) ?></div></td>
      <td><?= e(format_date_id($m['created_at'], true)) ?><div class="sub"><?= e(date('H:i', strtotime($m['created_at']))) ?></div></td>
      <td><?= $m['is_read'] ? '<span class="badge badge--off">Dibaca</span>' : '<span class="badge badge--new">Baru</span>' ?></td>
      <td><div class="actions">
        <a class="btn btn--ghost btn--sm" href="<?= e($base . '?view=' . $m['id']) ?>"><?= icon('eye', '', 15) ?> Buka</a>
        <form method="post" action="<?= e($base) ?>"><?= csrf_field() ?><input type="hidden" name="_op" value="toggle"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><input type="hidden" name="back" value="list"><button class="btn btn--ghost btn--sm" type="submit" title="Ubah status baca"><?= icon('check', '', 15) ?></button></form>
        <form method="post" action="<?= e($base) ?>" data-confirm="Hapus pesan dari <?= e($m['name']) ?>?"><?= csrf_field() ?><input type="hidden" name="_op" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn--danger btn--sm" type="submit" aria-label="Hapus"><?= icon('trash', '', 15) ?></button></form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?= admin_pager($pg) ?>
<?php admin_footer();
