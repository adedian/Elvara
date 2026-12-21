<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'blog_posts', 'title' => 'Blog', 'singular' => 'Artikel', 'menu' => 'blog',
    'base' => 'admin/blog/index.php', 'folder' => 'blog', 'label_field' => 'title', 'slug_from' => 'title', 'slug_prefix' => 'blog/',
    'select' => 't.*, c.name AS category_name',
    'from' => 'blog_posts t LEFT JOIN blog_categories c ON c.id = t.category_id',
    'order' => 't.created_at DESC, t.id DESC',
    'search' => ['t.title', 't.excerpt'],
    'cat_column' => 't.category_id', 'cat_sql' => 'SELECT id, name FROM blog_categories ORDER BY name',
    'public_url' => fn($r) => $r['status'] === 'published' ? url('blog/' . $r['slug']) : null,
    'before_save' => function (array $d, ?array $old, array &$errors): array {
        if (($d['status'] ?? '') === 'published' && empty($d['published_at'])) {
            $d['published_at'] = date('Y-m-d H:i:s');
        }
        return $d;
    },
    'columns' => [
        ['key' => 'thumbnail', 'label' => 'Gambar', 'type' => 'image'],
        ['key' => 'title', 'label' => 'Artikel', 'type' => 'title', 'sub' => 'author', 'sub_prefix' => 'oleh '],
        ['key' => 'category_name', 'label' => 'Kategori', 'type' => 'badge'],
        ['key' => 'status', 'label' => 'Status', 'type' => 'status'],
        ['key' => 'published_at', 'label' => 'Tanggal', 'type' => 'date'],
        ['key' => 'views', 'label' => 'Dibaca'],
    ],
    'fields' => [
        ['name' => 'title', 'label' => 'Judul Artikel', 'type' => 'text', 'required' => true, 'max' => 220, 'group' => 'Artikel'],
        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'group' => 'Artikel'],
        ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'group' => 'Artikel', 'hint' => 'Tampil pada daftar artikel & hasil pencarian.'],
        ['name' => 'content', 'label' => 'Isi Artikel', 'type' => 'richtext', 'required' => true, 'group' => 'Artikel'],
        ['name' => 'seo_title', 'label' => 'SEO Title', 'type' => 'text', 'max' => 180, 'group' => 'SEO'],
        ['name' => 'seo_description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 3, 'max' => 320, 'group' => 'SEO'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Diterbitkan'], 'default' => 'draft', 'not_null' => true, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'datetime', 'side' => true, 'group' => 'Publikasi', 'hint' => 'Kosongkan = sekarang saat diterbitkan.'],
        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options_sql' => 'SELECT id, name FROM blog_categories ORDER BY name', 'empty' => '— Tanpa kategori —', 'int' => true, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'author', 'label' => 'Penulis', 'type' => 'text', 'max' => 120, 'default' => (admin_user()['name'] ?? ''), 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'is_dummy', 'label' => 'Tandai sebagai konten contoh', 'type' => 'bool', 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'thumbnail', 'label' => 'Thumbnail', 'type' => 'image', 'side' => true, 'group' => 'Gambar', 'hint' => 'Rasio 16:10 disarankan.'],
    ],
]);
