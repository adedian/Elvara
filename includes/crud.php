<?php
/**
 * ELVARA — config-driven CRUD engine for the admin panel.
 *
 * A module (services, products, …) is described by a config array and run with crud_run($cfg).
 * Supported field types: text, textarea, richtext, number, select, bool, image, document (PDF or URL), slug, datetime, icon, lines.
 */
declare(strict_types=1);

require_once ELVARA_ROOT . '/includes/admin_ui.php';

function crud_url(array $cfg, array $q = []): string
{
    return url($cfg['base']) . ($q ? '?' . http_build_query($q) : '');
}

function crud_options(array $f): array
{
    if (!empty($f['options'])) {
        return $f['options'];
    }
    if (!empty($f['options_sql'])) {
        $o = [];
        foreach (db_all($f['options_sql']) as $r) {
            $o[(string)$r['id']] = (string)$r['name'];
        }
        return $o;
    }
    if (($f['type'] ?? '') === 'icon') {
        return array_combine(icon_choices(), icon_choices());
    }
    return [];
}

function crud_run(array $cfg): void
{
    require_admin();
    $action = (string)($_GET['action'] ?? 'list');
    $id = (int)($_GET['id'] ?? 0);

    if (is_post()) {
        $op = (string)($_POST['_op'] ?? 'save');
        if ($op === 'delete') {
            crud_delete($cfg, (int)($_POST['id'] ?? 0));
        } elseif ($op === 'toggle') {
            crud_toggle($cfg, (int)($_POST['id'] ?? 0));
        } else {
            crud_save($cfg, $id);
            return; // validation failed → crud_save rendered the form
        }
    }

    if ($action === 'new' || $action === 'edit') {
        $row = null;
        if ($action === 'edit') {
            $row = db_one('SELECT * FROM `' . $cfg['table'] . '` WHERE id = ?', [$id]);
            if (!$row) {
                flash('error', 'Data tidak ditemukan.');
                redirect(crud_url($cfg));
            }
        }
        crud_form($cfg, $row ?: [], [], $row ? (int)$row['id'] : 0);
        return;
    }
    crud_list($cfg);
}

/* ------------------------------------------------------------------ list */

function crud_list(array $cfg): void
{
    $q = trim((string)($_GET['q'] ?? ''));
    $cat = (int)($_GET['cat'] ?? 0);
    $where = [];
    $params = [];
    if ($q !== '' && !empty($cfg['search'])) {
        $like = [];
        foreach ($cfg['search'] as $col) {
            $like[] = $col . ' LIKE ?';
            $params[] = '%' . $q . '%';
        }
        $where[] = '(' . implode(' OR ', $like) . ')';
    }
    if ($cat > 0 && !empty($cfg['cat_column'])) {
        $where[] = $cfg['cat_column'] . ' = ?';
        $params[] = $cat;
    }
    $w = $where ? ' WHERE ' . implode(' AND ', $where) : '';
    $total = (int)db_val('SELECT COUNT(*) FROM ' . $cfg['from'] . $w, $params);
    $pg = paginate($total, (int)($cfg['per_page'] ?? 15), (int)($_GET['page'] ?? 1));
    $rows = db_all('SELECT ' . $cfg['select'] . ' FROM ' . $cfg['from'] . $w . ' ORDER BY ' . $cfg['order'] . ' LIMIT ' . (int)$pg['per_page'] . ' OFFSET ' . (int)$pg['offset'], $params);

    $actions = '<a class="btn btn--accent" href="' . e(crud_url($cfg, ['action' => 'new'])) . '">' . icon('plus') . ' Tambah ' . e($cfg['singular']) . '</a>';
    admin_header($cfg['title'], $cfg['menu'], ['actions' => $actions]);
    ?>
    <div class="toolbar">
      <form method="get" action="<?= e(crud_url($cfg)) ?>">
        <?php if (!empty($cfg['search'])): ?><input class="in" style="width:260px" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari…" aria-label="Cari"><?php endif; ?>
        <?php if (!empty($cfg['cat_column']) && !empty($cfg['cat_sql'])): ?>
          <select class="in" style="width:200px" name="cat" aria-label="Filter kategori"><option value="0">Semua kategori</option>
            <?php foreach (db_all($cfg['cat_sql']) as $c): ?><option value="<?= (int)$c['id'] ?>"<?= $cat === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
          </select>
        <?php endif; ?>
        <?php if (!empty($cfg['search']) || !empty($cfg['cat_column'])): ?><button class="btn btn--ghost" type="submit"><?= icon('search') ?> Cari</button><?php endif; ?>
        <?php if ($q !== '' || $cat): ?><a class="btn btn--ghost" href="<?= e(crud_url($cfg)) ?>">Reset</a><?php endif; ?>
      </form>
      <span class="muted grow" style="text-align:right"><?= (int)$total ?> data</span>
    </div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr>
          <?php foreach ($cfg['columns'] as $c): ?><th><?= e($c['label']) ?></th><?php endforeach; ?>
          <th style="text-align:right">Aksi</th>
        </tr></thead>
        <tbody>
        <?php if (!$rows): ?><tr><td class="empty-row" colspan="<?= count($cfg['columns']) + 1 ?>">Belum ada data<?= $q !== '' ? ' yang cocok dengan pencarian' : '' ?>.</td></tr><?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <?php foreach ($cfg['columns'] as $c): $v = $r[$c['key']] ?? null; ?>
              <td><?php
              switch ($c['type'] ?? 'text') {
                  case 'image': echo admin_img_preview($v, ''); break;
                  case 'title':
                      echo '<a class="title" href="' . e(crud_url($cfg, ['action' => 'edit', 'id' => $r['id']])) . '">' . e($v) . '</a>';
                      if (!empty($r['is_dummy'])) echo ' <span class="badge badge--warn" title="Konten contoh">Contoh</span>';
                      if (!empty($c['sub']) && !empty($r[$c['sub']])) echo '<div class="sub">' . e($c['sub_prefix'] ?? '') . e($r[$c['sub']]) . '</div>';
                      break;
                  case 'toggle':
                      echo '<form method="post" action="' . e(crud_url($cfg, ['page' => $_GET['page'] ?? 1, 'q' => $q, 'cat' => $cat])) . '">' . csrf_field()
                          . '<input type="hidden" name="_op" value="toggle"><input type="hidden" name="id" value="' . (int)$r['id'] . '"><input type="hidden" name="field" value="' . e($c['key']) . '">'
                          . '<label class="switch" title="Ubah status"><input type="checkbox" data-autosubmit' . ($v ? ' checked' : '') . ' aria-label="' . e($c['label']) . '"><i></i></label></form>';
                      break;
                  case 'status': echo $v === 'published' ? '<span class="badge badge--ok">Terbit</span>' : '<span class="badge badge--off">Draft</span>'; break;
                  case 'date': echo $v ? e(format_date_id($v, true)) : '<span class="muted">—</span>'; break;
                  case 'badge': echo $v !== null && $v !== '' ? '<span class="badge">' . e($v) . '</span>' : '<span class="muted">—</span>'; break;
                  default: echo $v !== null && $v !== '' ? e(mb_strimwidth((string)$v, 0, (int)($c['max'] ?? 70), '…')) : '<span class="muted">—</span>';
              }
              ?></td>
            <?php endforeach; ?>
            <td><div class="actions">
              <?php if (!empty($cfg['public_url'])): $pu = $cfg['public_url']($r); if ($pu): ?><a class="btn btn--ghost btn--sm" target="_blank" rel="noopener" href="<?= e($pu) ?>" title="Lihat di website"><?= icon('eye', '', 15) ?></a><?php endif; endif; ?>
              <a class="btn btn--ghost btn--sm" href="<?= e(crud_url($cfg, ['action' => 'edit', 'id' => $r['id']])) ?>"><?= icon('edit', '', 15) ?> Edit</a>
              <form method="post" action="<?= e(crud_url($cfg)) ?>" data-confirm="Hapus “<?= e((string)($r[$cfg['label_field']] ?? '')) ?>”? Tindakan ini tidak dapat dibatalkan.">
                <?= csrf_field() ?><input type="hidden" name="_op" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button class="btn btn--danger btn--sm" type="submit" aria-label="Hapus"><?= icon('trash', '', 15) ?></button>
              </form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= admin_pager($pg) ?>
    <?php
    admin_footer();
}

/* ------------------------------------------------------------------ form */

function crud_form(array $cfg, array $values, array $errors, int $id): void
{
    $isEdit = $id > 0;
    admin_header(($isEdit ? 'Edit ' : 'Tambah ') . $cfg['singular'], $cfg['menu'], [
        'crumb' => $cfg['title'],
        'actions' => '<a class="btn btn--ghost" href="' . e(crud_url($cfg)) . '">&larr; Kembali</a>',
    ]);
    admin_errors_summary($errors);

    // group fields: main column vs side column
    $groups = ['main' => [], 'side' => []];
    foreach ($cfg['fields'] as $f) {
        $col = !empty($f['side']) ? 'side' : 'main';
        $groups[$col][$f['group'] ?? 'Umum'][] = $f;
    }
    $gallery = [];
    if (!empty($cfg['gallery']) && $isEdit) {
        $g = $cfg['gallery'];
        $gallery = db_all('SELECT * FROM `' . $g['table'] . '` WHERE `' . $g['fk'] . '` = ? ORDER BY sort_order, id', [$id]);
    }
    ?>
    <form method="post" enctype="multipart/form-data" action="<?= e(crud_url($cfg, $isEdit ? ['action' => 'edit', 'id' => $id] : ['action' => 'new'])) ?>" novalidate>
      <?= csrf_field() ?><input type="hidden" name="_op" value="save">
      <div class="form-grid">
        <div>
          <?php foreach ($groups['main'] as $gname => $fields): ?>
            <section class="card"><h2 class="card__title"><?= e($gname) ?></h2>
              <?php foreach ($fields as $f) crud_field($f, $values, $errors, $cfg); ?>
            </section>
          <?php endforeach; ?>
          <?php if (!empty($cfg['gallery'])): $g = $cfg['gallery']; ?>
            <section class="card"><h2 class="card__title"><?= e($g['label']) ?> <small>JPG, PNG, WebP, GIF · maks. <?= round(UPLOAD_MAX_BYTES / 1048576) ?> MB per file · otomatis dikonversi ke WebP</small></h2>
              <?php if ($gallery): ?>
                <div class="gal">
                  <?php foreach ($gallery as $gi): ?>
                    <div class="gal__item">
                      <img src="<?= e(media($gi['image'])) ?>" alt="" loading="lazy">
                      <input type="text" name="gcap[<?= (int)$gi['id'] ?>]" value="<?= e((string)$gi['caption']) ?>" placeholder="Keterangan gambar" maxlength="200" aria-label="Keterangan">
                      <input type="number" name="gord[<?= (int)$gi['id'] ?>]" value="<?= (int)$gi['sort_order'] ?>" aria-label="Urutan" title="Urutan">
                      <label class="chk"><input type="checkbox" name="gdel[]" value="<?= (int)$gi['id'] ?>"> Hapus</label>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="field"><label for="gallery">Tambah gambar</label>
                <input id="gallery" type="file" name="gallery[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-multi-preview>
                <div class="newprev"></div>
                <?php if (!empty($errors['gallery'])): ?><div class="err"><?= e($errors['gallery']) ?></div><?php endif; ?>
              </div>
            </section>
          <?php endif; ?>
        </div>
        <div>
          <?php foreach ($groups['side'] as $gname => $fields): ?>
            <section class="card"><h2 class="card__title"><?= e($gname) ?></h2>
              <?php foreach ($fields as $f) crud_field($f, $values, $errors, $cfg); ?>
            </section>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="form-actions sticky-actions">
        <button class="btn btn--primary" type="submit"><?= icon('check') ?> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?></button>
        <a class="btn btn--ghost" href="<?= e(crud_url($cfg)) ?>">Batal</a>
      </div>
    </form>
    <?php
    admin_footer();
}

function crud_field(array $f, array $values, array $errors, array $cfg): void
{
    $n = $f['name'];
    $type = $f['type'] ?? 'text';
    $val = $values[$n] ?? ($f['default'] ?? '');
    $err = $errors[$n] ?? '';
    $id = 'f_' . $n;
    $req = !empty($f['required']);
    $cls = 'field' . ($err ? ' has-error' : '');
    $label = '<label for="' . $id . '">' . e($f['label']) . ($req ? ' <span class="req">*</span>' : '') . '</label>';
    $hint = !empty($f['hint']) ? '<div class="hint">' . e($f['hint']) . '</div>' : '';
    $errh = $err ? '<div class="err">' . e($err) . '</div>' : '';
    $counter = !empty($f['max']) && in_array($type, ['text', 'textarea'], true) ? ' data-counter="' . (int)$f['max'] . '"' : '';

    switch ($type) {
        case 'bool':
            echo '<div class="' . $cls . ' field--row"><div><label for="' . $id . '">' . e($f['label']) . '</label>' . ($hint ?: '') . '</div>'
                . '<span class="switch"><input type="checkbox" id="' . $id . '" name="' . $n . '" value="1"' . ((int)$val ? ' checked' : '') . '><i></i></span></div>';
            return;
        case 'image':
            $imgCls = 'imgf' . (!empty($f['logo']) ? ' imgf--logo' : '') . (($f['logo'] ?? '') === 'dark' ? ' imgf--logo-dark' : '');
            echo '<div class="' . $cls . '"><span class="lbl">' . e($f['label']) . ($req ? ' <span class="req">*</span>' : '') . '</span><div class="' . $imgCls . '"><div class="imgf__preview">'
                . ($val ? '<img src="' . e(media((string)$val)) . '" alt="">' : 'Belum ada gambar') . '</div>'
                . '<input type="file" id="' . $id . '" name="f_' . $n . '" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="' . e($f['label']) . '">'
                . ($val && str_starts_with((string)$val, 'uploads/') ? '<label class="chk"><input type="checkbox" name="rm_' . $n . '" value="1"> Hapus gambar ini</label>' : '')
                . '</div>' . $hint . $errh . '</div>';
            return;
        case 'document':
            $isUrl = (bool)preg_match('#^https?://#i', (string)$val);
            $isFile = !$isUrl && str_starts_with((string)$val, 'uploads/');
            echo '<div class="' . $cls . '"><span class="lbl">' . e($f['label']) . '</span>'
                . ($isUrl || $isFile ? '<p><a href="' . e($isUrl ? (string)$val : url((string)$val)) . '" target="_blank" rel="noopener">' . e(basename((string)parse_url((string)$val, PHP_URL_PATH))) . '</a></p>' : '')
                . '<label for="' . $id . '">Unggah PDF (maks. ' . round(DOCUMENT_MAX_BYTES / 1048576) . ' MB)</label><input type="file" id="' . $id . '" name="f_' . $n . '" accept="application/pdf">'
                . ($isFile ? '<label class="chk"><input type="checkbox" name="rm_' . $n . '" value="1"> Hapus file ini</label>' : '')
                . '<label for="' . $id . '_url" style="margin-top:.8rem">atau tautan PDF</label><input type="url" id="' . $id . '_url" name="' . $n . '" value="' . e($isFile ? '' : (string)$val) . '" maxlength="' . (int)($f['max'] ?? 255) . '" placeholder="https://…" autocomplete="off">'
                . $hint . $errh . '</div>';
            return;
        case 'richtext':
            echo '<div class="' . $cls . '">' . $label . '<textarea class="js-rte" id="' . $id . '" name="' . $n . '" rows="12">' . e((string)$val) . '</textarea>' . $hint . $errh . '</div>';
            return;
        case 'textarea':
        case 'lines':
            echo '<div class="' . $cls . '">' . $label . '<textarea id="' . $id . '" name="' . $n . '" rows="' . (int)($f['rows'] ?? 4) . '"' . $counter . (!empty($f['placeholder']) ? ' placeholder="' . e($f['placeholder']) . '"' : '') . '>' . e((string)$val) . '</textarea>' . $hint . $errh . '</div>';
            return;
        case 'select':
        case 'icon':
            $opts = crud_options($f);
            echo '<div class="' . $cls . '">' . $label . '<select id="' . $id . '" name="' . $n . '">';
            if (!empty($f['empty'])) {
                echo '<option value="">' . e($f['empty']) . '</option>';
            }
            foreach ($opts as $k => $l) {
                echo '<option value="' . e((string)$k) . '"' . ((string)$val === (string)$k ? ' selected' : '') . '>' . e((string)$l) . '</option>';
            }
            echo '</select>' . $hint . $errh . '</div>';
            return;
        case 'slug':
            echo '<div class="' . $cls . '">' . $label . '<div class="slugbox"><span>/' . e($cfg['slug_prefix'] ?? '') . '</span><input type="text" id="' . $id . '" name="' . $n . '" value="' . e((string)$val) . '" maxlength="200" data-slug-source="f_' . e($cfg['slug_from']) . '" autocomplete="off"></div>'
                . '<div class="hint">' . e($f['hint'] ?? 'Kosongkan untuk dibuat otomatis dari judul.') . '</div>' . $errh . '</div>';
            return;
        case 'datetime':
            $v = $val ? date('Y-m-d\TH:i', strtotime((string)$val)) : '';
            echo '<div class="' . $cls . '">' . $label . '<input type="datetime-local" id="' . $id . '" name="' . $n . '" value="' . e($v) . '">' . $hint . $errh . '</div>';
            return;
        case 'number':
            echo '<div class="' . $cls . '">' . $label . '<input type="number" id="' . $id . '" name="' . $n . '" value="' . e((string)$val) . '" step="1">' . $hint . $errh . '</div>';
            return;
        default:
            echo '<div class="' . $cls . '">' . $label . '<input type="text" id="' . $id . '" name="' . $n . '" value="' . e((string)$val) . '"' . (!empty($f['max']) ? ' maxlength="' . (int)$f['max'] . '"' : '') . $counter . (!empty($f['placeholder']) ? ' placeholder="' . e($f['placeholder']) . '"' : '') . ' autocomplete="off">' . $hint . $errh . '</div>';
    }
}

/* ------------------------------------------------------------------ save */

function crud_save(array $cfg, int $id): void
{
    $existing = $id ? db_one('SELECT * FROM `' . $cfg['table'] . '` WHERE id = ?', [$id]) : null;
    if ($id && !$existing) {
        flash('error', 'Data tidak ditemukan.');
        redirect(crud_url($cfg));
    }
    $errors = [];
    $data = [];
    $uploaded = [];       // files saved in this request (rolled back on failure)
    $obsolete = [];       // files to delete after a successful commit

    foreach ($cfg['fields'] as $f) {
        $n = $f['name'];
        $type = $f['type'] ?? 'text';
        $raw = $_POST[$n] ?? '';
        switch ($type) {
            case 'bool':
                $data[$n] = isset($_POST[$n]) ? 1 : 0;
                break;
            case 'image':
                $cur = (string)($existing[$n] ?? '');
                $data[$n] = $cur !== '' ? $cur : null;
                if (!empty($_POST['rm_' . $n]) && $cur !== '') {
                    $obsolete[] = $cur;
                    $data[$n] = null;
                }
                if (!empty($_FILES['f_' . $n]) && ($_FILES['f_' . $n]['error'] ?? 4) !== UPLOAD_ERR_NO_FILE) {
                    try {
                        $p = save_upload($_FILES['f_' . $n], $f['folder'] ?? $cfg['folder'], ['max_w' => $f['max_w'] ?? 1920]);
                        if ($p) {
                            $uploaded[] = $p;
                            if ($cur !== '') {
                                $obsolete[] = $cur;
                            }
                            $data[$n] = $p;
                        }
                    } catch (RuntimeException $ex) {
                        $errors[$n] = $ex->getMessage();
                    }
                }
                if (!empty($f['required']) && empty($data[$n])) {
                    $errors[$n] = $f['label'] . ' wajib diunggah.';
                }
                break;
            case 'document':
                $cur = (string)($existing[$n] ?? '');
                $curFile = str_starts_with($cur, 'uploads/');
                $s = trim((string)$raw);
                $data[$n] = $curFile && empty($_POST['rm_' . $n]) ? $cur : null;
                if (!empty($_FILES['f_' . $n]) && ($_FILES['f_' . $n]['error'] ?? 4) !== UPLOAD_ERR_NO_FILE) {
                    try {
                        $p = save_document($_FILES['f_' . $n], $f['folder'] ?? $cfg['folder']);
                        $uploaded[] = $p;
                        $data[$n] = $p;
                    } catch (RuntimeException $ex) {
                        $errors[$n] = $ex->getMessage();
                    }
                } elseif ($s !== '') {
                    $data[$n] = $s;
                    if (!preg_match('#^https?://#i', $s) || !filter_var($s, FILTER_VALIDATE_URL)) {
                        $errors[$n] = 'Tautan datasheet harus berupa URL lengkap (https://…).';
                    } elseif (mb_strlen($s) > (int)($f['max'] ?? 255)) {
                        $errors[$n] = 'Tautan datasheet maksimal ' . (int)($f['max'] ?? 255) . ' karakter.';
                    }
                }
                if ($curFile && $data[$n] !== $cur) {
                    $obsolete[] = $cur;
                }
                break;
            case 'richtext':
                $data[$n] = sanitize_html((string)$raw);
                if (!empty($f['required']) && trim(strip_tags($data[$n])) === '') {
                    $errors[$n] = $f['label'] . ' wajib diisi.';
                }
                break;
            case 'number':
                $s = trim((string)$raw);
                if ($s !== '' && !preg_match('/^-?\d{1,9}$/', $s)) {
                    $errors[$n] = $f['label'] . ' harus berupa angka bulat.';
                }
                $data[$n] = $s === '' ? (int)($f['default'] ?? 0) : (int)$s;
                break;
            case 'select':
            case 'icon':
                $s = trim((string)$raw);
                $opts = crud_options($f);
                if ($s === '') {
                    if (!empty($f['required'])) {
                        $errors[$n] = $f['label'] . ' wajib dipilih.';
                    }
                    $data[$n] = !empty($f['not_null']) ? ($f['default'] ?? '') : null;
                } elseif (!array_key_exists($s, $opts)) {
                    $errors[$n] = $f['label'] . ' tidak valid.';
                } else {
                    $data[$n] = ctype_digit($s) && !empty($f['int']) ? (int)$s : $s;
                }
                break;
            case 'datetime':
                $s = trim((string)$raw);
                $ts = $s === '' ? false : strtotime($s);
                $data[$n] = $ts ? date('Y-m-d H:i:s', $ts) : null;
                break;
            case 'slug':
                $s = trim((string)$raw);
                $data[$n] = $s === '' ? '' : slugify($s);
                break;
            default:
                $s = trim((string)$raw);
                if (!empty($f['required']) && $s === '') {
                    $errors[$n] = $f['label'] . ' wajib diisi.';
                }
                if (!empty($f['max']) && mb_strlen($s) > (int)$f['max']) {
                    $errors[$n] = $f['label'] . ' maksimal ' . $f['max'] . ' karakter.';
                }
                $data[$n] = ($s === '' && empty($f['not_null'])) ? null : $s;
        }
    }

    // gallery uploads
    $newGallery = [];
    if (!empty($cfg['gallery'])) {
        foreach (files_list('gallery') as $file) {
            if (($file['error'] ?? 4) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            try {
                $p = save_upload($file, $cfg['gallery']['folder']);
                if ($p) {
                    $uploaded[] = $p;
                    $newGallery[] = $p;
                }
            } catch (RuntimeException $ex) {
                $errors['gallery'] = $ex->getMessage();
                break;
            }
        }
    }

    // hook for module-specific validation / derived values
    if (!empty($cfg['before_save'])) {
        $data = $cfg['before_save']($data, $existing, $errors);
    }

    // slug
    foreach ($cfg['fields'] as $f) {
        if (($f['type'] ?? '') === 'slug') {
            $base = $data[$f['name']] ?: slugify((string)($data[$cfg['slug_from']] ?? ''));
            if ($base === '') {
                $base = 'item';
            }
            $data[$f['name']] = unique_slug($cfg['table'], $base, $id ?: null);
        }
    }

    if ($errors) {
        foreach ($uploaded as $p) {
            delete_media($p);
        }
        // re-render with what the user typed (keep stored image paths)
        $vals = $data + ($existing ?? []);
        crud_form($cfg, $vals, $errors, $id);
        return;
    }

    $pdo = db();
    try {
        $pdo->beginTransaction();
        if ($id) {
            db_update($cfg['table'], $data, 'id = :_id', ['_id' => $id]);
        } else {
            $id = db_insert($cfg['table'], $data);
        }
        if (!empty($cfg['gallery'])) {
            $g = $cfg['gallery'];
            // deletions
            foreach ((array)($_POST['gdel'] ?? []) as $gid) {
                $row = db_one('SELECT image FROM `' . $g['table'] . '` WHERE id = ? AND `' . $g['fk'] . '` = ?', [(int)$gid, $id]);
                if ($row) {
                    $obsolete[] = $row['image'];
                    db_exec('DELETE FROM `' . $g['table'] . '` WHERE id = ?', [(int)$gid]);
                }
            }
            // captions / order of existing
            foreach ((array)($_POST['gcap'] ?? []) as $gid => $cap) {
                db_exec('UPDATE `' . $g['table'] . '` SET caption = ?, sort_order = ? WHERE id = ? AND `' . $g['fk'] . '` = ?', [
                    mb_substr(trim((string)$cap), 0, 200) ?: null, (int)($_POST['gord'][$gid] ?? 0), (int)$gid, $id,
                ]);
            }
            $next = (int)db_val('SELECT COALESCE(MAX(sort_order),0) FROM `' . $g['table'] . '` WHERE `' . $g['fk'] . '` = ?', [$id]);
            foreach ($newGallery as $p) {
                db_insert($g['table'], [$g['fk'] => $id, 'image' => $p, 'sort_order' => ++$next]);
            }
        }
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        foreach ($uploaded as $p) {
            delete_media($p);
        }
        error_log('[Elvara] crud_save failed: ' . $ex->getMessage());
        crud_form($cfg, $data + ($existing ?? []), ['_db' => 'Gagal menyimpan data. Silakan coba lagi.' . (APP_DEBUG ? ' (' . $ex->getMessage() . ')' : '')], (int)($existing['id'] ?? 0));
        return;
    }
    foreach ($obsolete as $p) {
        delete_media($p);
    }
    flash('success', $cfg['singular'] . ' berhasil disimpan.');
    redirect(crud_url($cfg));
}

/* ------------------------------------------------------------------ delete / toggle */

function crud_delete(array $cfg, int $id): void
{
    $row = $id ? db_one('SELECT * FROM `' . $cfg['table'] . '` WHERE id = ?', [$id]) : null;
    if (!$row) {
        flash('error', 'Data tidak ditemukan.');
        redirect(crud_url($cfg));
    }
    $files = [];
    foreach ($cfg['fields'] as $f) {
        if (in_array($f['type'] ?? '', ['image', 'document'], true) && !empty($row[$f['name']])) {
            $files[] = $row[$f['name']];
        }
    }
    if (!empty($cfg['gallery'])) {
        $g = $cfg['gallery'];
        foreach (db_all('SELECT image FROM `' . $g['table'] . '` WHERE `' . $g['fk'] . '` = ?', [$id]) as $gi) {
            $files[] = $gi['image'];
        }
    }
    try {
        db_exec('DELETE FROM `' . $cfg['table'] . '` WHERE id = ?', [$id]);
        foreach ($files as $p) {
            delete_media($p);
        }
        flash('success', $cfg['singular'] . ' telah dihapus.');
    } catch (Throwable $e) {
        error_log('[Elvara] crud_delete failed: ' . $e->getMessage());
        flash('error', 'Data tidak dapat dihapus.');
    }
    redirect(crud_url($cfg));
}

function crud_toggle(array $cfg, int $id): void
{
    $field = (string)($_POST['field'] ?? '');
    $allowed = array_column(array_filter($cfg['columns'], fn($c) => ($c['type'] ?? '') === 'toggle'), 'key');
    if ($id && in_array($field, $allowed, true)) {
        db_exec('UPDATE `' . $cfg['table'] . '` SET `' . $field . '` = 1 - `' . $field . '` WHERE id = ?', [$id]);
        flash('success', 'Status diperbarui.');
    }
    redirect(crud_url($cfg, array_filter(['page' => (int)($_GET['page'] ?? 0) ?: null, 'q' => $_GET['q'] ?? null])));
}
